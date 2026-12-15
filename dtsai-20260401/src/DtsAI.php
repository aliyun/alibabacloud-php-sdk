<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DtsAI\V20260401;

use AlibabaCloud\Dara\Dara;
use AlibabaCloud\Dara\Exception\DaraException;
use AlibabaCloud\Dara\Exception\DaraUnableRetryException;
use AlibabaCloud\Dara\Models\FileField;
use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Request;
use AlibabaCloud\Dara\RetryPolicy\RetryPolicyContext;
use AlibabaCloud\Dara\Util\FormUtil;
use AlibabaCloud\Dara\Util\StreamUtil;
use AlibabaCloud\Dara\Util\XML;
use AlibabaCloud\SDK\DtsAI\V20260401\Models\AuthorizeFileUploadRequest;
use AlibabaCloud\SDK\DtsAI\V20260401\Models\AuthorizeFileUploadResponse;
use AlibabaCloud\SDK\DtsAI\V20260401\Models\CreateDocParserJobAdvanceRequest;
use AlibabaCloud\SDK\DtsAI\V20260401\Models\CreateDocParserJobRequest;
use AlibabaCloud\SDK\DtsAI\V20260401\Models\CreateDocParserJobResponse;
use AlibabaCloud\SDK\DtsAI\V20260401\Models\CreateDocParserJobShrinkRequest;
use AlibabaCloud\SDK\DtsAI\V20260401\Models\DescribeDocParserJobResultRequest;
use AlibabaCloud\SDK\DtsAI\V20260401\Models\DescribeDocParserJobResultResponse;
use AlibabaCloud\SDK\DtsAI\V20260401\Models\DescribeDocParserJobStatusRequest;
use AlibabaCloud\SDK\DtsAI\V20260401\Models\DescribeDocParserJobStatusResponse;
use AlibabaCloud\SDK\DtsAI\V20260401\Models\WebFetchRequest;
use AlibabaCloud\SDK\DtsAI\V20260401\Models\WebFetchResponse;
use AlibabaCloud\SDK\DtsAI\V20260401\Models\WebFetchShrinkRequest;
use AlibabaCloud\SDK\DtsAI\V20260401\Models\WebSearchRequest;
use AlibabaCloud\SDK\DtsAI\V20260401\Models\WebSearchResponse;
use AlibabaCloud\SDK\DtsAI\V20260401\Models\WebSearchShrinkRequest;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Exceptions\ClientException;
use Darabonba\OpenApi\Models\Config;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class DtsAI extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'DtsAI';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('dtsai', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
    }

    /**
     * @param string         $bucketName
     * @param mixed[]        $form
     * @param RuntimeOptions $runtime
     *
     * @return mixed[]
     */
    public function _postOSSObject($bucketName, $form, $runtime)
    {
        $_runtime = [
            'key' => '' . ($runtime->key ?: $this->_key),
            'cert' => '' . ($runtime->cert ?: $this->_cert),
            'ca' => '' . ($runtime->ca ?: $this->_ca),
            'readTimeout' => (($runtime->readTimeout ?: $this->_readTimeout) + 0),
            'connectTimeout' => (($runtime->connectTimeout ?: $this->_connectTimeout) + 0),
            'httpProxy' => '' . ($runtime->httpProxy ?: $this->_httpProxy),
            'httpsProxy' => '' . ($runtime->httpsProxy ?: $this->_httpsProxy),
            'noProxy' => '' . ($runtime->noProxy ?: $this->_noProxy),
            'socks5Proxy' => '' . ($runtime->socks5Proxy ?: $this->_socks5Proxy),
            'socks5NetWork' => '' . ($runtime->socks5NetWork ?: $this->_socks5NetWork),
            'maxIdleConns' => (($runtime->maxIdleConns ?: $this->_maxIdleConns) + 0),
            'retryOptions' => $this->_retryOptions,
            'ignoreSSL' => (bool) (($runtime->ignoreSSL ?: false)),
            'tlsMinVersion' => $this->_tlsMinVersion,
        ];

        $_retriesAttempted = 0;
        $_lastRequest = null;
        $_lastResponse = null;
        $_context = new RetryPolicyContext([
            'retriesAttempted' => $_retriesAttempted,
        ]);
        while (Dara::shouldRetry($_runtime['retryOptions'], $_context)) {
            if ($_retriesAttempted > 0) {
                $_backoffTime = Dara::getBackoffDelay($_runtime['retryOptions'], $_context);
                if ($_backoffTime > 0) {
                    Dara::sleep($_backoffTime);
                }
            }

            ++$_retriesAttempted;

            try {
                $_request = new Request();
                $boundary = FormUtil::getBoundary();
                $tmp = '' . @$form['host'];
                $host = '' . $bucketName . '.' . $tmp . '';
                $_request->protocol = 'HTTPS';
                $_request->method = 'POST';
                $_request->pathname = '/';
                $_request->headers = [
                    'host' => $host,
                    'date' => Utils::getDateUTCString(),
                    'user-agent' => Utils::getUserAgent(''),
                ];
                @$_request->headers['content-type'] = 'multipart/form-data; boundary=' . $boundary . '';
                $_request->body = FormUtil::toFileForm($form, $boundary);
                $_lastRequest = $_request;
                $_response = Dara::send($_request, $_runtime);
                $_lastResponse = $_response;

                $respMap = null;
                $bodyStr = StreamUtil::readAsString($_response->body);
                if (($_response->statusCode >= 400) && ($_response->statusCode < 600)) {
                    $respMap = XML::parseXml($bodyStr, null);
                    $err = @$respMap['Error'];

                    throw new ClientException([
                        'code' => '' . @$err['Code'],
                        'message' => '' . @$err['Message'],
                        'data' => [
                            'httpCode' => $_response->statusCode,
                            'requestId' => '' . @$err['RequestId'],
                            'hostId' => '' . @$err['HostId'],
                        ],
                    ]);
                }

                $respMap = XML::parseXml($bodyStr, null);

                return Dara::merge([
                ], $respMap);
            } catch (DaraException $e) {
                $_context = new RetryPolicyContext([
                    'retriesAttempted' => $_retriesAttempted,
                    'lastRequest' => $_lastRequest,
                    'lastResponse' => $_lastResponse,
                    'exception' => $e,
                ]);

                continue;
            }
        }

        throw new DaraUnableRetryException($_context);
    }

    /**
     * @param string   $productId
     * @param string   $regionId
     * @param string   $endpointRule
     * @param string   $network
     * @param string   $suffix
     * @param string[] $endpointMap
     * @param string   $endpoint
     *
     * @return string
     */
    public function getEndpoint($productId, $regionId, $endpointRule, $network, $suffix, $endpointMap, $endpoint)
    {
        if (null !== $endpoint) {
            return $endpoint;
        }

        if (null !== $endpointMap && null !== @$endpointMap[$regionId]) {
            return @$endpointMap[$regionId];
        }

        return Utils::getEndpointRules($productId, $regionId, $endpointRule, $network, $suffix);
    }

    /**
     * Grants authorization for clients to upload files directly to the specified bucket and object key, and then use the object URL as OssFileUrl to create a parsing task.
     *
     * @param Request - AuthorizeFileUploadRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AuthorizeFileUploadResponse
     *
     * @param AuthorizeFileUploadRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return AuthorizeFileUploadResponse
     */
    public function authorizeFileUploadWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentName) {
            @$query['AgentName'] = $request->agentName;
        }

        if (null !== $request->batchSize) {
            @$query['BatchSize'] = $request->batchSize;
        }

        if (null !== $request->fileFormat) {
            @$query['FileFormat'] = $request->fileFormat;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AuthorizeFileUpload',
            'version' => '2026-04-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AuthorizeFileUploadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants authorization for clients to upload files directly to the specified bucket and object key, and then use the object URL as OssFileUrl to create a parsing task.
     *
     * @param Request - AuthorizeFileUploadRequest
     *
     * @returns AuthorizeFileUploadResponse
     *
     * @param AuthorizeFileUploadRequest $request
     *
     * @return AuthorizeFileUploadResponse
     */
    public function authorizeFileUpload($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->authorizeFileUploadWithOptions($request, $runtime);
    }

    /**
     * Creates a document parsing task.
     *
     * @remarks
     * - Region: Only the China (Beijing) region is supported.
     * - Billing: Free to use during the public preview. No fees are charged.
     *
     * @param tmpReq - CreateDocParserJobRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDocParserJobResponse
     *
     * @param CreateDocParserJobRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return CreateDocParserJobResponse
     */
    public function createDocParserJobWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateDocParserJobShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->reserved) {
            $request->reservedShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->reserved, 'Reserved', 'json');
        }

        $query = [];
        if (null !== $request->agentName) {
            @$query['AgentName'] = $request->agentName;
        }

        if (null !== $request->asrLanguage) {
            @$query['AsrLanguage'] = $request->asrLanguage;
        }

        if (null !== $request->audioClipOutput) {
            @$query['AudioClipOutput'] = $request->audioClipOutput;
        }

        if (null !== $request->audioWindowSeconds) {
            @$query['AudioWindowSeconds'] = $request->audioWindowSeconds;
        }

        if (null !== $request->chunkSummary) {
            @$query['ChunkSummary'] = $request->chunkSummary;
        }

        if (null !== $request->documentStructure) {
            @$query['DocumentStructure'] = $request->documentStructure;
        }

        if (null !== $request->fileFormat) {
            @$query['FileFormat'] = $request->fileFormat;
        }

        if (null !== $request->fileName) {
            @$query['FileName'] = $request->fileName;
        }

        if (null !== $request->fileUrl) {
            @$query['FileUrl'] = $request->fileUrl;
        }

        if (null !== $request->frameOutput) {
            @$query['FrameOutput'] = $request->frameOutput;
        }

        if (null !== $request->globalSummary) {
            @$query['GlobalSummary'] = $request->globalSummary;
        }

        if (null !== $request->imageMode) {
            @$query['ImageMode'] = $request->imageMode;
        }

        if (null !== $request->imageUnderstanding) {
            @$query['ImageUnderstanding'] = $request->imageUnderstanding;
        }

        if (null !== $request->mediaChunkIntervalSeconds) {
            @$query['MediaChunkIntervalSeconds'] = $request->mediaChunkIntervalSeconds;
        }

        if (null !== $request->mediaChunkStrategy) {
            @$query['MediaChunkStrategy'] = $request->mediaChunkStrategy;
        }

        if (null !== $request->mediaFramesPerMinute) {
            @$query['MediaFramesPerMinute'] = $request->mediaFramesPerMinute;
        }

        if (null !== $request->mediaMaxFrameBudget) {
            @$query['MediaMaxFrameBudget'] = $request->mediaMaxFrameBudget;
        }

        if (null !== $request->mediaMinFrameBudget) {
            @$query['MediaMinFrameBudget'] = $request->mediaMinFrameBudget;
        }

        if (null !== $request->ossFileUrl) {
            @$query['OssFileUrl'] = $request->ossFileUrl;
        }

        if (null !== $request->outputFormat) {
            @$query['OutputFormat'] = $request->outputFormat;
        }

        if (null !== $request->parseScene) {
            @$query['ParseScene'] = $request->parseScene;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->reservedShrink) {
            @$query['Reserved'] = $request->reservedShrink;
        }

        if (null !== $request->responseMode) {
            @$query['ResponseMode'] = $request->responseMode;
        }

        if (null !== $request->resultType) {
            @$query['ResultType'] = $request->resultType;
        }

        if (null !== $request->tableFormat) {
            @$query['TableFormat'] = $request->tableFormat;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDocParserJob',
            'version' => '2026-04-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDocParserJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a document parsing task.
     *
     * @remarks
     * - Region: Only the China (Beijing) region is supported.
     * - Billing: Free to use during the public preview. No fees are charged.
     *
     * @param Request - CreateDocParserJobRequest
     *
     * @returns CreateDocParserJobResponse
     *
     * @param CreateDocParserJobRequest $request
     *
     * @return CreateDocParserJobResponse
     */
    public function createDocParserJob($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDocParserJobWithOptions($request, $runtime);
    }

    /**
     * @param CreateDocParserJobAdvanceRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateDocParserJobResponse
     */
    public function createDocParserJobAdvance($request, $runtime)
    {
        // Step 0: init client
        if (null === $this->_credential) {
            throw new ClientException([
                'code' => 'InvalidCredentials',
                'message' => 'Please set up the credentials correctly. If you are setting them through environment variables, please ensure that ALIBABA_CLOUD_ACCESS_KEY_ID and ALIBABA_CLOUD_ACCESS_KEY_SECRET are set correctly. See https://help.aliyun.com/zh/sdk/developer-reference/configure-the-alibaba-cloud-accesskey-environment-variable-on-linux-macos-and-windows-systems for more details.',
            ]);
        }

        $credentialModel = $this->_credential->getCredential();
        $accessKeyId = $credentialModel->accessKeyId;
        $accessKeySecret = $credentialModel->accessKeySecret;
        $securityToken = $credentialModel->securityToken;
        $credentialType = $credentialModel->type;
        $openPlatformEndpoint = $this->_openPlatformEndpoint;
        if (null === $openPlatformEndpoint || '' == $openPlatformEndpoint) {
            $openPlatformEndpoint = 'openplatform.aliyuncs.com';
        }

        if (null === $credentialType) {
            $credentialType = 'access_key';
        }

        $authConfig = new Config([
            'accessKeyId' => $accessKeyId,
            'accessKeySecret' => $accessKeySecret,
            'securityToken' => $securityToken,
            'type' => $credentialType,
            'endpoint' => $openPlatformEndpoint,
            'protocol' => $this->_protocol,
            'regionId' => $this->_regionId,
        ]);
        $authClient = new OpenApiClient($authConfig);
        $authRequest = [
            'Product' => 'DtsAI',
            'RegionId' => $this->_regionId,
        ];
        $authReq = new OpenApiRequest([
            'query' => Utils::query($authRequest),
        ]);
        $authParams = new Params([
            'action' => 'AuthorizeFileUpload',
            'version' => '2019-12-19',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);
        $authResponse = [];
        $fileObj = new FileField([]);
        $ossHeader = [];
        $tmpBody = [];
        $useAccelerate = false;
        $authResponseBody = [];
        $createDocParserJobReq = new CreateDocParserJobRequest([]);
        Utils::convert($request, $createDocParserJobReq);
        if (null !== $request->fileUrlObject) {
            $authResponse = $authClient->callApi($authParams, $authReq, $runtime);
            $tmpBody = @$authResponse['body'];
            $useAccelerate = (bool) (@$tmpBody['UseAccelerate']);
            $authResponseBody = Utils::stringifyMapValue($tmpBody);
            $fileObj = new FileField([
                'filename' => @$authResponseBody['ObjectKey'],
                'content' => $request->fileUrlObject,
                'contentType' => '',
            ]);
            $ossHeader = [
                'host' => @$authResponseBody['Endpoint'],
                'OSSAccessKeyId' => @$authResponseBody['AccessKeyId'],
                'policy' => @$authResponseBody['EncodedPolicy'],
                'Signature' => @$authResponseBody['Signature'],
                'key' => @$authResponseBody['ObjectKey'],
                'file' => $fileObj,
                'success_action_status' => '201',
            ];
            $this->_uploadOSSObject(@$authResponseBody['Bucket'], $ossHeader, $useAccelerate, $runtime);
            $createDocParserJobReq->fileUrl = 'http://' . @$authResponseBody['Bucket'] . '.' . @$authResponseBody['Endpoint'] . '/' . @$authResponseBody['ObjectKey'] . '';
        }

        return $this->createDocParserJobWithOptions($createDocParserJobReq, $runtime);
    }

    /**
     * Retrieves the result of a document parsing task.
     *
     * @remarks
     * - Region: Only the China (Beijing) region is supported.
     * - Billing: Free to use during the public preview. No fees are charged.
     * - Call the DescribeDocParserJobResult operation to retrieve the parsing result of a document parsing task. Call this operation only after the DescribeDocParserJobStatus operation returns success for the Status parameter. The task result is retained for 72 hours and cannot be retrieved after it expires.
     *
     * @param Request - DescribeDocParserJobResultRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDocParserJobResultResponse
     *
     * @param DescribeDocParserJobResultRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeDocParserJobResultResponse
     */
    public function describeDocParserJobResultWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentName) {
            @$query['AgentName'] = $request->agentName;
        }

        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resultType) {
            @$query['ResultType'] = $request->resultType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDocParserJobResult',
            'version' => '2026-04-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDocParserJobResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the result of a document parsing task.
     *
     * @remarks
     * - Region: Only the China (Beijing) region is supported.
     * - Billing: Free to use during the public preview. No fees are charged.
     * - Call the DescribeDocParserJobResult operation to retrieve the parsing result of a document parsing task. Call this operation only after the DescribeDocParserJobStatus operation returns success for the Status parameter. The task result is retained for 72 hours and cannot be retrieved after it expires.
     *
     * @param Request - DescribeDocParserJobResultRequest
     *
     * @returns DescribeDocParserJobResultResponse
     *
     * @param DescribeDocParserJobResultRequest $request
     *
     * @return DescribeDocParserJobResultResponse
     */
    public function describeDocParserJobResult($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDocParserJobResultWithOptions($request, $runtime);
    }

    /**
     * Queries the status of a document parsing task.
     *
     * @remarks
     * - Region: Only China (Beijing) is supported.
     * - Billing: Free of charge during the public preview.
     *
     * @param Request - DescribeDocParserJobStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDocParserJobStatusResponse
     *
     * @param DescribeDocParserJobStatusRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeDocParserJobStatusResponse
     */
    public function describeDocParserJobStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentName) {
            @$query['AgentName'] = $request->agentName;
        }

        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDocParserJobStatus',
            'version' => '2026-04-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDocParserJobStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status of a document parsing task.
     *
     * @remarks
     * - Region: Only China (Beijing) is supported.
     * - Billing: Free of charge during the public preview.
     *
     * @param Request - DescribeDocParserJobStatusRequest
     *
     * @returns DescribeDocParserJobStatusResponse
     *
     * @param DescribeDocParserJobStatusRequest $request
     *
     * @return DescribeDocParserJobStatusResponse
     */
    public function describeDocParserJobStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDocParserJobStatusWithOptions($request, $runtime);
    }

    /**
     * Retrieves the content of a web page.
     *
     * @remarks
     * - Region: Supported regions are China (Beijing) (`cn-beijing`) and Hong Kong (China) (`cn-hongkong`).
     * - Billing: This feature is free of charge during the public preview.
     * General notes:
     * - WebFetch and WebSearch are AI-based automated information retrieval tools. Search keywords, target web pages, and content extraction results are automatically generated and processed by DTS based on your instructions. There may be misinterpretations, omissions, or errors.
     * - The information returned by these two features is sourced from third-party public networks. DTS does not verify, review, or endorse this information. The content does not represent the views or positions of DTS. The original sources are responsible for its authenticity, accuracy, completeness, timeliness, and legality.
     * - DTS makes no express or implied warranties regarding the accuracy, completeness, timeliness, legality, security, or fitness for a particular purpose of the search and collection results. DTS also does not guarantee that the service will always be available, uninterrupted, or error-free.
     * - You must independently assess and assume the risks of using the results. Before using the results for decision-making, citation, external publication, commercial use, or other scenarios, verify the content and comply with relevant laws, regulations, and the terms and intellectual property requirements of third-party websites. You are solely responsible for any losses or disputes arising from the use of the results.
     * - The results do not constitute professional advice or recommendations in legal, medical, financial, investment, or other professional fields. For important matters, consult qualified professionals.
     *
     * @param tmpReq - WebFetchRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns WebFetchResponse
     *
     * @param WebFetchRequest $tmpReq
     * @param RuntimeOptions  $runtime
     *
     * @return WebFetchResponse
     */
    public function webFetchWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new WebFetchShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->reserved) {
            $request->reservedShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->reserved, 'Reserved', 'json');
        }

        $query = [];
        if (null !== $request->agentName) {
            @$query['AgentName'] = $request->agentName;
        }

        if (null !== $request->includeScreenshot) {
            @$query['IncludeScreenshot'] = $request->includeScreenshot;
        }

        if (null !== $request->outputFormat) {
            @$query['OutputFormat'] = $request->outputFormat;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->reservedShrink) {
            @$query['Reserved'] = $request->reservedShrink;
        }

        if (null !== $request->url) {
            @$query['Url'] = $request->url;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'WebFetch',
            'version' => '2026-04-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return WebFetchResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the content of a web page.
     *
     * @remarks
     * - Region: Supported regions are China (Beijing) (`cn-beijing`) and Hong Kong (China) (`cn-hongkong`).
     * - Billing: This feature is free of charge during the public preview.
     * General notes:
     * - WebFetch and WebSearch are AI-based automated information retrieval tools. Search keywords, target web pages, and content extraction results are automatically generated and processed by DTS based on your instructions. There may be misinterpretations, omissions, or errors.
     * - The information returned by these two features is sourced from third-party public networks. DTS does not verify, review, or endorse this information. The content does not represent the views or positions of DTS. The original sources are responsible for its authenticity, accuracy, completeness, timeliness, and legality.
     * - DTS makes no express or implied warranties regarding the accuracy, completeness, timeliness, legality, security, or fitness for a particular purpose of the search and collection results. DTS also does not guarantee that the service will always be available, uninterrupted, or error-free.
     * - You must independently assess and assume the risks of using the results. Before using the results for decision-making, citation, external publication, commercial use, or other scenarios, verify the content and comply with relevant laws, regulations, and the terms and intellectual property requirements of third-party websites. You are solely responsible for any losses or disputes arising from the use of the results.
     * - The results do not constitute professional advice or recommendations in legal, medical, financial, investment, or other professional fields. For important matters, consult qualified professionals.
     *
     * @param Request - WebFetchRequest
     *
     * @returns WebFetchResponse
     *
     * @param WebFetchRequest $request
     *
     * @return WebFetchResponse
     */
    public function webFetch($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->webFetchWithOptions($request, $runtime);
    }

    /**
     * Searches the web.
     *
     * @remarks
     * - Region: Supports China North 2 (Beijing, `cn-beijing`) and Hong Kong (China) (`cn-hongkong`).
     * - Billing: Free during the public preview. No fees are charged.
     * - SLA: This feature is not covered by the DTS Service-Level Agreement (SLA).
     * General notes:
     * - WebFetch and WebSearch are AI-based automated information retrieval tools. Search keywords, target web pages, and content extraction results are automatically generated and processed by DTS based on your instructions. Misunderstandings, omissions, or errors may occur.
     * - The information returned by both features originates from third-party public networks. DTS does not verify, review, or endorse this information. The content does not represent the views or positions of DTS. The original sources are responsible for its authenticity, accuracy, completeness, timeliness, and legality.
     * - DTS makes no express or implied warranties regarding the accuracy, completeness, timeliness, legality, security, or fitness for a particular purpose of the search and collection results. DTS also does not guarantee that the service will always be available, uninterrupted, or error-free.
     * - You must evaluate and bear the risks of using the results. Before using the results for decision-making, citation, public release, commercial use, or other scenarios, verify the content and comply with relevant laws, regulations, and the terms and intellectual property requirements of third-party websites. You are solely responsible for any losses or disputes arising from the use of the results.
     * - The results do not constitute professional advice in legal, medical, financial, investment, or other fields. For important matters, consult qualified professionals.
     *
     * @param tmpReq - WebSearchRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns WebSearchResponse
     *
     * @param WebSearchRequest $tmpReq
     * @param RuntimeOptions   $runtime
     *
     * @return WebSearchResponse
     */
    public function webSearchWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new WebSearchShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->reserved) {
            $request->reservedShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->reserved, 'Reserved', 'json');
        }

        $query = [];
        if (null !== $request->agentName) {
            @$query['AgentName'] = $request->agentName;
        }

        if (null !== $request->includeOriginalUrl) {
            @$query['IncludeOriginalUrl'] = $request->includeOriginalUrl;
        }

        if (null !== $request->includeScreenshot) {
            @$query['IncludeScreenshot'] = $request->includeScreenshot;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->query) {
            @$query['Query'] = $request->query;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->reservedShrink) {
            @$query['Reserved'] = $request->reservedShrink;
        }

        if (null !== $request->searchEngine) {
            @$query['SearchEngine'] = $request->searchEngine;
        }

        if (null !== $request->urlScopeDomains) {
            @$query['UrlScopeDomains'] = $request->urlScopeDomains;
        }

        if (null !== $request->urlScopeMode) {
            @$query['UrlScopeMode'] = $request->urlScopeMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'WebSearch',
            'version' => '2026-04-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return WebSearchResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Searches the web.
     *
     * @remarks
     * - Region: Supports China North 2 (Beijing, `cn-beijing`) and Hong Kong (China) (`cn-hongkong`).
     * - Billing: Free during the public preview. No fees are charged.
     * - SLA: This feature is not covered by the DTS Service-Level Agreement (SLA).
     * General notes:
     * - WebFetch and WebSearch are AI-based automated information retrieval tools. Search keywords, target web pages, and content extraction results are automatically generated and processed by DTS based on your instructions. Misunderstandings, omissions, or errors may occur.
     * - The information returned by both features originates from third-party public networks. DTS does not verify, review, or endorse this information. The content does not represent the views or positions of DTS. The original sources are responsible for its authenticity, accuracy, completeness, timeliness, and legality.
     * - DTS makes no express or implied warranties regarding the accuracy, completeness, timeliness, legality, security, or fitness for a particular purpose of the search and collection results. DTS also does not guarantee that the service will always be available, uninterrupted, or error-free.
     * - You must evaluate and bear the risks of using the results. Before using the results for decision-making, citation, public release, commercial use, or other scenarios, verify the content and comply with relevant laws, regulations, and the terms and intellectual property requirements of third-party websites. You are solely responsible for any losses or disputes arising from the use of the results.
     * - The results do not constitute professional advice in legal, medical, financial, investment, or other fields. For important matters, consult qualified professionals.
     *
     * @param Request - WebSearchRequest
     *
     * @returns WebSearchResponse
     *
     * @param WebSearchRequest $request
     *
     * @return WebSearchResponse
     */
    public function webSearch($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->webSearchWithOptions($request, $runtime);
    }

    /**
     * @param string         $bucketName
     * @param mixed[]        $form
     * @param bool           $useAccelerate
     * @param RuntimeOptions $runtime
     *
     * @return mixed[]
     */
    public function _uploadOSSObject($bucketName, $form, $useAccelerate, $runtime)
    {
        $ossPrivateUrl = $this->getOSSPrivateUrl($runtime);
        if (null !== $ossPrivateUrl && '' != $ossPrivateUrl) {
            return $this->postOSSObjectWithURL($ossPrivateUrl, $bucketName, $form, $runtime);
        }

        @$form['host'] = Utils::getEndpoint('' . @$form['host'], $useAccelerate, $this->_endpointType);

        return $this->_postOSSObject($bucketName, $form, $runtime);
    }
}
