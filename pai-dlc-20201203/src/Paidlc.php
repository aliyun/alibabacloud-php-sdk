<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Paidlc\V20201203;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Url;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\CreateJobRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\CreateJobResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\CreateJobTemplateRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\CreateJobTemplateResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\CreateRayHistoryServerRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\CreateRayHistoryServerResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\CreateSignalRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\CreateSignalResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\CreateTensorboardRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\CreateTensorboardResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\DeleteJobResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\DeleteJobTemplateRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\DeleteJobTemplateResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\DeleteRayHistoryServerRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\DeleteRayHistoryServerResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\DeleteTensorboardRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\DeleteTensorboardResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetDashboardRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetDashboardResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetJobEventsRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetJobEventsResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetJobMetricsRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetJobMetricsResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetJobPagedEventsRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetJobPagedEventsResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetJobPagedLogsRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetJobPagedLogsResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetJobRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetJobResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetJobSanityCheckResultRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetJobSanityCheckResultResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetJobTemplateRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetJobTemplateResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetMetricsRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetMetricsResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetPodContextEventsRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetPodContextEventsResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetPodContextLogsRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetPodContextLogsResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetPodEventsRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetPodEventsResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetPodLogsRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetPodLogsResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetPodPagedEventsRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetPodPagedEventsResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetPodPagedLogsRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetPodPagedLogsResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetRayDashboardRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetRayDashboardResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetRayHistoryServerRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetRayHistoryServerResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetRLFlowAnalysisRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetRLFlowAnalysisResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetRLLogContextRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetRLLogContextResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetRLSampleRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetRLSampleResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetRLTrainingProgressRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetRLTrainingProgressResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetRLTrajectoryRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetRLTrajectoryResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetSignalRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetSignalResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetTensorboardRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetTensorboardResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetTensorboardSharedUrlRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetTensorboardSharedUrlResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetTokenRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetTokenResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetWebTerminalRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\GetWebTerminalResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListEcsSpecsRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListEcsSpecsResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListJobSanityCheckResultsRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListJobSanityCheckResultsResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListJobsRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListJobsResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListJobsShrinkRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListJobTemplatesRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListJobTemplatesResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListRayHistoryServersRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListRayHistoryServersResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListRLSamplesRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListRLSamplesResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListRLTrajectoriesRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListRLTrajectoriesResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListSignalsRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListSignalsResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListTensorboardsRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\ListTensorboardsResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\RestartJobRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\RestartJobResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\SetJobTemplateDefaultVersionRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\SetJobTemplateDefaultVersionResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\StartRayHistoryServerRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\StartRayHistoryServerResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\StartTensorboardRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\StartTensorboardResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\StopJobResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\StopRayHistoryServerRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\StopRayHistoryServerResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\StopTensorboardRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\StopTensorboardResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\UntagResourcesShrinkRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\UpdateJobRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\UpdateJobResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\UpdateJobTemplateRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\UpdateJobTemplateResponse;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\UpdateTensorboardRequest;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\UpdateTensorboardResponse;
use Composer\InstalledVersions;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Paidlc extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $_endpointSource = isset($this->_endpoint) ? $this->_endpoint : null;
        $this->_productId = 'pai-dlc';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'ap-northeast-2-pop' => 'pai-dlc.aliyuncs.com',
            'ap-south-1' => 'pai-dlc.aliyuncs.com',
            'ap-southeast-2' => 'pai-dlc.aliyuncs.com',
            'cn-beijing-finance-1' => 'pai-dlc.aliyuncs.com',
            'cn-beijing-finance-pop' => 'pai-dlc.aliyuncs.com',
            'cn-beijing-gov-1' => 'pai-dlc.aliyuncs.com',
            'cn-beijing-nu16-b01' => 'pai-dlc.aliyuncs.com',
            'cn-chengdu' => 'pai-dlc.aliyuncs.com',
            'cn-edge-1' => 'pai-dlc.aliyuncs.com',
            'cn-fujian' => 'pai-dlc.aliyuncs.com',
            'cn-haidian-cm12-c01' => 'pai-dlc.aliyuncs.com',
            'cn-hangzhou-bj-b01' => 'pai-dlc.aliyuncs.com',
            'cn-hangzhou-finance' => 'pai-dlc.aliyuncs.com',
            'cn-hangzhou-internal-prod-1' => 'pai-dlc.aliyuncs.com',
            'cn-hangzhou-internal-test-1' => 'pai-dlc.aliyuncs.com',
            'cn-hangzhou-internal-test-2' => 'pai-dlc.aliyuncs.com',
            'cn-hangzhou-internal-test-3' => 'pai-dlc.aliyuncs.com',
            'cn-hangzhou-test-306' => 'pai-dlc.aliyuncs.com',
            'cn-hongkong-finance-pop' => 'pai-dlc.aliyuncs.com',
            'cn-huhehaote' => 'pai-dlc.aliyuncs.com',
            'cn-huhehaote-nebula-1' => 'pai-dlc.aliyuncs.com',
            'cn-north-2-gov-1' => 'pai-dlc.aliyuncs.com',
            'cn-qingdao' => 'pai-dlc.aliyuncs.com',
            'cn-qingdao-nebula' => 'pai-dlc.aliyuncs.com',
            'cn-shanghai-et15-b01' => 'pai-dlc.aliyuncs.com',
            'cn-shanghai-et2-b01' => 'pai-dlc.aliyuncs.com',
            'cn-shanghai-inner' => 'pai-dlc.aliyuncs.com',
            'cn-shanghai-internal-test-1' => 'pai-dlc.aliyuncs.com',
            'cn-shenzhen-finance-1' => 'pai-dlc.aliyuncs.com',
            'cn-shenzhen-inner' => 'pai-dlc.aliyuncs.com',
            'cn-shenzhen-st4-d01' => 'pai-dlc.aliyuncs.com',
            'cn-shenzhen-su18-b01' => 'pai-dlc.aliyuncs.com',
            'cn-wuhan' => 'pai-dlc.aliyuncs.com',
            'cn-yushanfang' => 'pai-dlc.aliyuncs.com',
            'cn-zhangbei' => 'pai-dlc.aliyuncs.com',
            'cn-zhangbei-na61-b01' => 'pai-dlc.aliyuncs.com',
            'cn-zhangjiakou' => 'pai-dlc.aliyuncs.com',
            'cn-zhangjiakou-na62-a01' => 'pai-dlc.aliyuncs.com',
            'cn-zhengzhou-nebula-1' => 'pai-dlc.aliyuncs.com',
            'eu-west-1' => 'pai-dlc.aliyuncs.com',
            'eu-west-1-oxs' => 'pai-dlc.aliyuncs.com',
            'me-east-1' => 'pai-dlc.aliyuncs.com',
            'rus-west-1-pop' => 'pai-dlc.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('pai-dlc', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
        if (isset($this->_attributeMap)) {
            if (null === $this->_attributeMap->key) {
                $this->_attributeMap->key = [];
            }
            $this->_attributeMap->key['productVersion'] = 'u';
            if (class_exists('\Composer\InstalledVersions')) {
                try {
                    if (InstalledVersions::isInstalled('alibabacloud/pai-dlc-20201203')) {
                        $this->_attributeMap->key['productVersion'] = InstalledVersions::getPrettyVersion('alibabacloud/pai-dlc-20201203') ?: 'u';
                    }
                } catch (\Exception $e) {
                }
            }
            if (!isset($this->_endpoint) || !$this->_endpoint) {
                $this->_attributeMap->key['endpointSource'] = 'u';
            } elseif ($this->_endpoint !== $_endpointSource) {
                $this->_attributeMap->key['endpointSource'] = 'l';
            } else {
                $this->_attributeMap->key['endpointSource'] = 'p';
            }
        }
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
     * Creates a job to run in a cluster. You can specify configurations such as data source configurations, code sources, startup commands, and compute resources for each node where the job runs.
     *
     * @remarks
     * Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC before you call this operation.
     * >Notice: The total length of the CreateJob request parameters, including system-generated parameters, cannot exceed 65,536 bytes.
     *
     * @param request - CreateJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateJobResponse
     *
     * @param CreateJobRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return CreateJobResponse
     */
    public function createJobWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accessibility) {
            @$body['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->codeSource) {
            @$body['CodeSource'] = $request->codeSource;
        }

        if (null !== $request->credentialConfig) {
            @$body['CredentialConfig'] = $request->credentialConfig;
        }

        if (null !== $request->customEnvs) {
            @$body['CustomEnvs'] = $request->customEnvs;
        }

        if (null !== $request->dataSources) {
            @$body['DataSources'] = $request->dataSources;
        }

        if (null !== $request->debuggerConfigContent) {
            @$body['DebuggerConfigContent'] = $request->debuggerConfigContent;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['DisplayName'] = $request->displayName;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->elasticSpec) {
            @$body['ElasticSpec'] = $request->elasticSpec;
        }

        if (null !== $request->envs) {
            @$body['Envs'] = $request->envs;
        }

        if (null !== $request->jobMaxRunningTimeMinutes) {
            @$body['JobMaxRunningTimeMinutes'] = $request->jobMaxRunningTimeMinutes;
        }

        if (null !== $request->jobSpecs) {
            @$body['JobSpecs'] = $request->jobSpecs;
        }

        if (null !== $request->jobType) {
            @$body['JobType'] = $request->jobType;
        }

        if (null !== $request->options) {
            @$body['Options'] = $request->options;
        }

        if (null !== $request->priority) {
            @$body['Priority'] = $request->priority;
        }

        if (null !== $request->profileSpec) {
            @$body['ProfileSpec'] = $request->profileSpec;
        }

        if (null !== $request->resourceId) {
            @$body['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->schedulingStrategy) {
            @$body['SchedulingStrategy'] = $request->schedulingStrategy;
        }

        if (null !== $request->settings) {
            @$body['Settings'] = $request->settings;
        }

        if (null !== $request->successPolicy) {
            @$body['SuccessPolicy'] = $request->successPolicy;
        }

        if (null !== $request->templateId) {
            @$body['TemplateId'] = $request->templateId;
        }

        if (null !== $request->templateVersion) {
            @$body['TemplateVersion'] = $request->templateVersion;
        }

        if (null !== $request->thirdpartyLibDir) {
            @$body['ThirdpartyLibDir'] = $request->thirdpartyLibDir;
        }

        if (null !== $request->thirdpartyLibs) {
            @$body['ThirdpartyLibs'] = $request->thirdpartyLibs;
        }

        if (null !== $request->userCommand) {
            @$body['UserCommand'] = $request->userCommand;
        }

        if (null !== $request->userVpc) {
            @$body['UserVpc'] = $request->userVpc;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateJob',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a job to run in a cluster. You can specify configurations such as data source configurations, code sources, startup commands, and compute resources for each node where the job runs.
     *
     * @remarks
     * Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC before you call this operation.
     * >Notice: The total length of the CreateJob request parameters, including system-generated parameters, cannot exceed 65,536 bytes.
     *
     * @param request - CreateJobRequest
     *
     * @returns CreateJobResponse
     *
     * @param CreateJobRequest $request
     *
     * @return CreateJobResponse
     */
    public function createJob($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createJobWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a task template.
     *
     * @param request - CreateJobTemplateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateJobTemplateResponse
     *
     * @param CreateJobTemplateRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateJobTemplateResponse
     */
    public function createJobTemplateWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->constraints) {
            @$body['Constraints'] = $request->constraints;
        }

        if (null !== $request->content) {
            @$body['Content'] = $request->content;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->metadata) {
            @$body['Metadata'] = $request->metadata;
        }

        if (null !== $request->templateName) {
            @$body['TemplateName'] = $request->templateName;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateJobTemplate',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobtemplates',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateJobTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a task template.
     *
     * @param request - CreateJobTemplateRequest
     *
     * @returns CreateJobTemplateResponse
     *
     * @param CreateJobTemplateRequest $request
     *
     * @return CreateJobTemplateResponse
     */
    public function createJobTemplate($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createJobTemplateWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a Ray History Server.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC.>Notice: The total length of the parameters for the CreateJob operation, including system-generated parameters, cannot exceed 65,536 bytes.
     *
     * @param request - CreateRayHistoryServerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRayHistoryServerResponse
     *
     * @param CreateRayHistoryServerRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return CreateRayHistoryServerResponse
     */
    public function createRayHistoryServerWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accessibility) {
            @$body['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->displayName) {
            @$body['DisplayName'] = $request->displayName;
        }

        if (null !== $request->ecsSpec) {
            @$body['EcsSpec'] = $request->ecsSpec;
        }

        if (null !== $request->maxRuntimeMinutes) {
            @$body['MaxRuntimeMinutes'] = $request->maxRuntimeMinutes;
        }

        if (null !== $request->resourceId) {
            @$body['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->storagePath) {
            @$body['StoragePath'] = $request->storagePath;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateRayHistoryServer',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/rayhistoryservers',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateRayHistoryServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Ray History Server.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC.>Notice: The total length of the parameters for the CreateJob operation, including system-generated parameters, cannot exceed 65,536 bytes.
     *
     * @param request - CreateRayHistoryServerRequest
     *
     * @returns CreateRayHistoryServerResponse
     *
     * @param CreateRayHistoryServerRequest $request
     *
     * @return CreateRayHistoryServerResponse
     */
    public function createRayHistoryServer($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createRayHistoryServerWithOptions($request, $headers, $runtime);
    }

    /**
     * Sends a signal to the pods of a specified job and retrieves the signal ID.
     *
     * @remarks
     * ## Request description
     * - This API operation sends a specific signal to one or more pods of a specified job.
     * - After the signal is sent, the API operation immediately returns a `SignalId`. The actual signal delivery is processed by background workers.
     * - You can query the signal status by calling the `GetSignal` or `ListSignals` operation.
     *
     * @param request - CreateSignalRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSignalResponse
     *
     * @param string              $JobId
     * @param CreateSignalRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateSignalResponse
     */
    public function createSignalWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->signal) {
            @$body['Signal'] = $request->signal;
        }

        if (null !== $request->target) {
            @$body['Target'] = $request->target;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSignal',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/signals',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateSignalResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends a signal to the pods of a specified job and retrieves the signal ID.
     *
     * @remarks
     * ## Request description
     * - This API operation sends a specific signal to one or more pods of a specified job.
     * - After the signal is sent, the API operation immediately returns a `SignalId`. The actual signal delivery is processed by background workers.
     * - You can query the signal status by calling the `GetSignal` or `ListSignals` operation.
     *
     * @param request - CreateSignalRequest
     *
     * @returns CreateSignalResponse
     *
     * @param string              $JobId
     * @param CreateSignalRequest $request
     *
     * @return CreateSignalResponse
     */
    public function createSignal($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createSignalWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Creates a TensorBoard instance by using a node or a specified datasource config.
     *
     * @param request - CreateTensorboardRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateTensorboardResponse
     *
     * @param CreateTensorboardRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateTensorboardResponse
     */
    public function createTensorboardWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accessibility) {
            @$body['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->cpu) {
            @$body['Cpu'] = $request->cpu;
        }

        if (null !== $request->dataSourceId) {
            @$body['DataSourceId'] = $request->dataSourceId;
        }

        if (null !== $request->dataSourceType) {
            @$body['DataSourceType'] = $request->dataSourceType;
        }

        if (null !== $request->dataSources) {
            @$body['DataSources'] = $request->dataSources;
        }

        if (null !== $request->displayName) {
            @$body['DisplayName'] = $request->displayName;
        }

        if (null !== $request->jobId) {
            @$body['JobId'] = $request->jobId;
        }

        if (null !== $request->maxRunningTimeMinutes) {
            @$body['MaxRunningTimeMinutes'] = $request->maxRunningTimeMinutes;
        }

        if (null !== $request->memory) {
            @$body['Memory'] = $request->memory;
        }

        if (null !== $request->options) {
            @$body['Options'] = $request->options;
        }

        if (null !== $request->priority) {
            @$body['Priority'] = $request->priority;
        }

        if (null !== $request->quotaId) {
            @$body['QuotaId'] = $request->quotaId;
        }

        if (null !== $request->sourceId) {
            @$body['SourceId'] = $request->sourceId;
        }

        if (null !== $request->sourceType) {
            @$body['SourceType'] = $request->sourceType;
        }

        if (null !== $request->summaryPath) {
            @$body['SummaryPath'] = $request->summaryPath;
        }

        if (null !== $request->summaryRelativePath) {
            @$body['SummaryRelativePath'] = $request->summaryRelativePath;
        }

        if (null !== $request->tensorboardDataSources) {
            @$body['TensorboardDataSources'] = $request->tensorboardDataSources;
        }

        if (null !== $request->tensorboardSpec) {
            @$body['TensorboardSpec'] = $request->tensorboardSpec;
        }

        if (null !== $request->uri) {
            @$body['Uri'] = $request->uri;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateTensorboard',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tensorboards',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateTensorboardResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a TensorBoard instance by using a node or a specified datasource config.
     *
     * @param request - CreateTensorboardRequest
     *
     * @returns CreateTensorboardResponse
     *
     * @param CreateTensorboardRequest $request
     *
     * @return CreateTensorboardResponse
     */
    public function createTensorboard($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createTensorboardWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes a job that has completed or been stopped.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteJobResponse
     *
     * @param string         $JobId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteJobResponse
     */
    public function deleteJobWithOptions($JobId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteJob',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a job that has completed or been stopped.
     *
     * @returns DeleteJobResponse
     *
     * @param string $JobId
     *
     * @return DeleteJobResponse
     */
    public function deleteJob($JobId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteJobWithOptions($JobId, $headers, $runtime);
    }

    /**
     * Deletes an unused task template. You cannot delete a template that is already used by a task.
     *
     * @param request - DeleteJobTemplateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteJobTemplateResponse
     *
     * @param string                   $TemplateId
     * @param DeleteJobTemplateRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteJobTemplateResponse
     */
    public function deleteJobTemplateWithOptions($TemplateId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteJobTemplate',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobtemplates/' . Url::percentEncode($TemplateId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteJobTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an unused task template. You cannot delete a template that is already used by a task.
     *
     * @param request - DeleteJobTemplateRequest
     *
     * @returns DeleteJobTemplateResponse
     *
     * @param string                   $TemplateId
     * @param DeleteJobTemplateRequest $request
     *
     * @return DeleteJobTemplateResponse
     */
    public function deleteJobTemplate($TemplateId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteJobTemplateWithOptions($TemplateId, $request, $headers, $runtime);
    }

    /**
     * Deletes a Ray History Server.
     *
     * @remarks
     * Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC before you call this operation.
     * >Notice: The total length of the request parameters for the CreateJob operation, including system-generated parameters, cannot exceed 65,536 bytes.
     *
     * @param request - DeleteRayHistoryServerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteRayHistoryServerResponse
     *
     * @param string                        $RayHistoryServerId
     * @param DeleteRayHistoryServerRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteRayHistoryServerResponse
     */
    public function deleteRayHistoryServerWithOptions($RayHistoryServerId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteRayHistoryServer',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/rayhistoryservers/' . Url::percentEncode($RayHistoryServerId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteRayHistoryServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Ray History Server.
     *
     * @remarks
     * Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC before you call this operation.
     * >Notice: The total length of the request parameters for the CreateJob operation, including system-generated parameters, cannot exceed 65,536 bytes.
     *
     * @param request - DeleteRayHistoryServerRequest
     *
     * @returns DeleteRayHistoryServerResponse
     *
     * @param string                        $RayHistoryServerId
     * @param DeleteRayHistoryServerRequest $request
     *
     * @return DeleteRayHistoryServerResponse
     */
    public function deleteRayHistoryServer($RayHistoryServerId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteRayHistoryServerWithOptions($RayHistoryServerId, $request, $headers, $runtime);
    }

    /**
     * Deletes a stopped Tensorboard.
     *
     * @param request - DeleteTensorboardRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteTensorboardResponse
     *
     * @param string                   $TensorboardId
     * @param DeleteTensorboardRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteTensorboardResponse
     */
    public function deleteTensorboardWithOptions($TensorboardId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteTensorboard',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tensorboards/' . Url::percentEncode($TensorboardId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteTensorboardResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a stopped Tensorboard.
     *
     * @param request - DeleteTensorboardRequest
     *
     * @returns DeleteTensorboardResponse
     *
     * @param string                   $TensorboardId
     * @param DeleteTensorboardRequest $request
     *
     * @return DeleteTensorboardResponse
     */
    public function deleteTensorboard($TensorboardId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteTensorboardWithOptions($TensorboardId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the dashboard URL of a DLC job, if it exists.
     *
     * @remarks
     * Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC before you call this operation.
     *
     * @param request - GetDashboardRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDashboardResponse
     *
     * @param string              $jobId
     * @param GetDashboardRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetDashboardResponse
     */
    public function getDashboardWithOptions($jobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->isShared) {
            @$query['isShared'] = $request->isShared;
        }

        if (null !== $request->token) {
            @$query['token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDashboard',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($jobId) . '/dashboard',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDashboardResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the dashboard URL of a DLC job, if it exists.
     *
     * @remarks
     * Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC before you call this operation.
     *
     * @param request - GetDashboardRequest
     *
     * @returns GetDashboardResponse
     *
     * @param string              $jobId
     * @param GetDashboardRequest $request
     *
     * @return GetDashboardResponse
     */
    public function getDashboard($jobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDashboardWithOptions($jobId, $request, $headers, $runtime);
    }

    /**
     * Queries the detailed configuration and runtime information of a job.
     *
     * @param request - GetJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobResponse
     *
     * @param string         $JobId
     * @param GetJobRequest  $request
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetJobResponse
     */
    public function getJobWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->needDetail) {
            @$query['NeedDetail'] = $request->needDetail;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetJob',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the detailed configuration and runtime information of a job.
     *
     * @param request - GetJobRequest
     *
     * @returns GetJobResponse
     *
     * @param string        $JobId
     * @param GetJobRequest $request
     *
     * @return GetJobResponse
     */
    public function getJob($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the system events of a job.
     *
     * @param request - GetJobEventsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobEventsResponse
     *
     * @param string              $JobId
     * @param GetJobEventsRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetJobEventsResponse
     */
    public function getJobEventsWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->maxEventsNum) {
            @$query['MaxEventsNum'] = $request->maxEventsNum;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetJobEvents',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/events',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobEventsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the system events of a job.
     *
     * @param request - GetJobEventsRequest
     *
     * @returns GetJobEventsResponse
     *
     * @param string              $JobId
     * @param GetJobEventsRequest $request
     *
     * @return GetJobEventsResponse
     */
    public function getJobEvents($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobEventsWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the monitoring data of a node, including the CPU, GPU, and memory usage, as well as the network and disk read and write rates.
     * ⚠️ Note: Except for pay-as-you-go nodes based on general computing resources, all other node types are integrated with CloudMonitor. To invoke related monitoring, use CloudMonitor API operations. Any feature overwrite in the original API operations will no longer be maintained. For more information, see [Training monitoring and alerting](https://www.alibabacloud.com/help/zh/pai/user-guide/training-monitoring-and-alerting).
     *
     * @param request - GetJobMetricsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobMetricsResponse
     *
     * @param string               $JobId
     * @param GetJobMetricsRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetJobMetricsResponse
     */
    public function getJobMetricsWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->metricType) {
            @$query['MetricType'] = $request->metricType;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->timeStep) {
            @$query['TimeStep'] = $request->timeStep;
        }

        if (null !== $request->token) {
            @$query['Token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetJobMetrics',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/metrics',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobMetricsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the monitoring data of a node, including the CPU, GPU, and memory usage, as well as the network and disk read and write rates.
     * ⚠️ Note: Except for pay-as-you-go nodes based on general computing resources, all other node types are integrated with CloudMonitor. To invoke related monitoring, use CloudMonitor API operations. Any feature overwrite in the original API operations will no longer be maintained. For more information, see [Training monitoring and alerting](https://www.alibabacloud.com/help/zh/pai/user-guide/training-monitoring-and-alerting).
     *
     * @param request - GetJobMetricsRequest
     *
     * @returns GetJobMetricsResponse
     *
     * @param string               $JobId
     * @param GetJobMetricsRequest $request
     *
     * @return GetJobMetricsResponse
     */
    public function getJobMetrics($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobMetricsWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the system events of a task with pagination.
     *
     * @param request - GetJobPagedEventsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobPagedEventsResponse
     *
     * @param string                   $JobId
     * @param GetJobPagedEventsRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetJobPagedEventsResponse
     */
    public function getJobPagedEventsWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->keyWords) {
            @$query['KeyWords'] = $request->keyWords;
        }

        if (null !== $request->maxLines) {
            @$query['MaxLines'] = $request->maxLines;
        }

        if (null !== $request->offset) {
            @$query['Offset'] = $request->offset;
        }

        if (null !== $request->pods) {
            @$query['Pods'] = $request->pods;
        }

        if (null !== $request->reverse) {
            @$query['Reverse'] = $request->reverse;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->token) {
            @$query['Token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetJobPagedEvents',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/pagedevents',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobPagedEventsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the system events of a task with pagination.
     *
     * @param request - GetJobPagedEventsRequest
     *
     * @returns GetJobPagedEventsResponse
     *
     * @param string                   $JobId
     * @param GetJobPagedEventsRequest $request
     *
     * @return GetJobPagedEventsResponse
     */
    public function getJobPagedEvents($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobPagedEventsWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Retrieves paginated task-level aggregated logs.
     *
     * @remarks
     * Before calling this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC.
     * >Notice: The total length of parameters in the CreateJob operation, including system-generated parameters, cannot exceed 65,536 bytes.
     *
     * @param request - GetJobPagedLogsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobPagedLogsResponse
     *
     * @param string                 $JobId
     * @param GetJobPagedLogsRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetJobPagedLogsResponse
     */
    public function getJobPagedLogsWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->containers) {
            @$query['Containers'] = $request->containers;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->ignoreTruncate) {
            @$query['IgnoreTruncate'] = $request->ignoreTruncate;
        }

        if (null !== $request->keyWords) {
            @$query['KeyWords'] = $request->keyWords;
        }

        if (null !== $request->maxLines) {
            @$query['MaxLines'] = $request->maxLines;
        }

        if (null !== $request->offset) {
            @$query['Offset'] = $request->offset;
        }

        if (null !== $request->pods) {
            @$query['Pods'] = $request->pods;
        }

        if (null !== $request->reverse) {
            @$query['Reverse'] = $request->reverse;
        }

        if (null !== $request->source) {
            @$query['Source'] = $request->source;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->token) {
            @$query['Token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetJobPagedLogs',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/pagedlogs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobPagedLogsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves paginated task-level aggregated logs.
     *
     * @remarks
     * Before calling this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC.
     * >Notice: The total length of parameters in the CreateJob operation, including system-generated parameters, cannot exceed 65,536 bytes.
     *
     * @param request - GetJobPagedLogsRequest
     *
     * @returns GetJobPagedLogsResponse
     *
     * @param string                 $JobId
     * @param GetJobPagedLogsRequest $request
     *
     * @return GetJobPagedLogsResponse
     */
    public function getJobPagedLogs($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobPagedLogsWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a specific computing power health check result for a DLC job.
     *
     * @param request - GetJobSanityCheckResultRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobSanityCheckResultResponse
     *
     * @param string                         $JobId
     * @param GetJobSanityCheckResultRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return GetJobSanityCheckResultResponse
     */
    public function getJobSanityCheckResultWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->sanityCheckNumber) {
            @$query['SanityCheckNumber'] = $request->sanityCheckNumber;
        }

        if (null !== $request->sanityCheckPhase) {
            @$query['SanityCheckPhase'] = $request->sanityCheckPhase;
        }

        if (null !== $request->token) {
            @$query['Token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetJobSanityCheckResult',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/sanitycheckresult',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobSanityCheckResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a specific computing power health check result for a DLC job.
     *
     * @param request - GetJobSanityCheckResultRequest
     *
     * @returns GetJobSanityCheckResultResponse
     *
     * @param string                         $JobId
     * @param GetJobSanityCheckResultRequest $request
     *
     * @return GetJobSanityCheckResultResponse
     */
    public function getJobSanityCheckResult($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobSanityCheckResultWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a task template.
     *
     * @param request - GetJobTemplateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobTemplateResponse
     *
     * @param string                $TemplateId
     * @param GetJobTemplateRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetJobTemplateResponse
     */
    public function getJobTemplateWithOptions($TemplateId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->version) {
            @$query['Version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetJobTemplate',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobtemplates/' . Url::percentEncode($TemplateId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a task template.
     *
     * @param request - GetJobTemplateRequest
     *
     * @returns GetJobTemplateResponse
     *
     * @param string                $TemplateId
     * @param GetJobTemplateRequest $request
     *
     * @return GetJobTemplateResponse
     */
    public function getJobTemplate($TemplateId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobTemplateWithOptions($TemplateId, $request, $headers, $runtime);
    }

    /**
     * Retrieves metrics data.
     *
     * @remarks
     * ## Request description
     * - This operation queries the monitoring metrics for a specific job (JobId) or dimension (Dimensions) under a specified namespace.
     * - Supports a custom query time range. The default is the data from the last hour.
     * - You can select different time intervals (Period) to obtain data points with finer or coarser granularity.
     * - If you need to retrieve a large amount of data through paging, you can use the `NextToken` parameter for paging.
     * - `MetricName` is required and specifies the name of the specific monitoring metrics to query.
     * - For advanced features or specific types of monitoring metrics, refer to the relevant documentation for more information.
     *
     * @param request - GetMetricsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMetricsResponse
     *
     * @param GetMetricsRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return GetMetricsResponse
     */
    public function getMetricsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dimensions) {
            @$query['Dimensions'] = $request->dimensions;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->length) {
            @$query['Length'] = $request->length;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->token) {
            @$query['Token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMetrics',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/cms/metrics',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMetricsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves metrics data.
     *
     * @remarks
     * ## Request description
     * - This operation queries the monitoring metrics for a specific job (JobId) or dimension (Dimensions) under a specified namespace.
     * - Supports a custom query time range. The default is the data from the last hour.
     * - You can select different time intervals (Period) to obtain data points with finer or coarser granularity.
     * - If you need to retrieve a large amount of data through paging, you can use the `NextToken` parameter for paging.
     * - `MetricName` is required and specifies the name of the specific monitoring metrics to query.
     * - For advanced features or specific types of monitoring metrics, refer to the relevant documentation for more information.
     *
     * @param request - GetMetricsRequest
     *
     * @returns GetMetricsResponse
     *
     * @param GetMetricsRequest $request
     *
     * @return GetMetricsResponse
     */
    public function getMetrics($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMetricsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the context of a specific event.
     *
     * @param request - GetPodContextEventsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPodContextEventsResponse
     *
     * @param string                     $JobId
     * @param string                     $PodId
     * @param GetPodContextEventsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetPodContextEventsResponse
     */
    public function getPodContextEventsWithOptions($JobId, $PodId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backLines) {
            @$query['BackLines'] = $request->backLines;
        }

        if (null !== $request->forwardLines) {
            @$query['ForwardLines'] = $request->forwardLines;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->token) {
            @$query['Token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPodContextEvents',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/pods/' . Url::percentEncode($PodId) . '/contextevents',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPodContextEventsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the context of a specific event.
     *
     * @param request - GetPodContextEventsRequest
     *
     * @returns GetPodContextEventsResponse
     *
     * @param string                     $JobId
     * @param string                     $PodId
     * @param GetPodContextEventsRequest $request
     *
     * @return GetPodContextEventsResponse
     */
    public function getPodContextEvents($JobId, $PodId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPodContextEventsWithOptions($JobId, $PodId, $request, $headers, $runtime);
    }

    /**
     * Queries the context logs of a specified log entry.
     *
     * @param request - GetPodContextLogsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPodContextLogsResponse
     *
     * @param string                   $JobId
     * @param string                   $PodId
     * @param GetPodContextLogsRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetPodContextLogsResponse
     */
    public function getPodContextLogsWithOptions($JobId, $PodId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backLines) {
            @$query['BackLines'] = $request->backLines;
        }

        if (null !== $request->forwardLines) {
            @$query['ForwardLines'] = $request->forwardLines;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->ignoreTruncate) {
            @$query['IgnoreTruncate'] = $request->ignoreTruncate;
        }

        if (null !== $request->token) {
            @$query['Token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPodContextLogs',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/pods/' . Url::percentEncode($PodId) . '/contextlogs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPodContextLogsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the context logs of a specified log entry.
     *
     * @param request - GetPodContextLogsRequest
     *
     * @returns GetPodContextLogsResponse
     *
     * @param string                   $JobId
     * @param string                   $PodId
     * @param GetPodContextLogsRequest $request
     *
     * @return GetPodContextLogsResponse
     */
    public function getPodContextLogs($JobId, $PodId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPodContextLogsWithOptions($JobId, $PodId, $request, $headers, $runtime);
    }

    /**
     * Retrieves system events of a specific node in a job to locate and troubleshoot issues.
     *
     * @param request - GetPodEventsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPodEventsResponse
     *
     * @param string              $JobId
     * @param string              $PodId
     * @param GetPodEventsRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetPodEventsResponse
     */
    public function getPodEventsWithOptions($JobId, $PodId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->maxEventsNum) {
            @$query['MaxEventsNum'] = $request->maxEventsNum;
        }

        if (null !== $request->podUid) {
            @$query['PodUid'] = $request->podUid;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPodEvents',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/pods/' . Url::percentEncode($PodId) . '/events',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPodEventsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves system events of a specific node in a job to locate and troubleshoot issues.
     *
     * @param request - GetPodEventsRequest
     *
     * @returns GetPodEventsResponse
     *
     * @param string              $JobId
     * @param string              $PodId
     * @param GetPodEventsRequest $request
     *
     * @return GetPodEventsResponse
     */
    public function getPodEvents($JobId, $PodId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPodEventsWithOptions($JobId, $PodId, $request, $headers, $runtime);
    }

    /**
     * Retrieves or downloads the logs of a node in a job. The logs are collected from the standard output (stdout) and standard error (stderr) of the system and user scripts.
     *
     * @param request - GetPodLogsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPodLogsResponse
     *
     * @param string            $JobId
     * @param string            $PodId
     * @param GetPodLogsRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return GetPodLogsResponse
     */
    public function getPodLogsWithOptions($JobId, $PodId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->containers) {
            @$query['Containers'] = $request->containers;
        }

        if (null !== $request->downloadToFile) {
            @$query['DownloadToFile'] = $request->downloadToFile;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->maxLines) {
            @$query['MaxLines'] = $request->maxLines;
        }

        if (null !== $request->podUid) {
            @$query['PodUid'] = $request->podUid;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPodLogs',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/pods/' . Url::percentEncode($PodId) . '/logs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPodLogsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves or downloads the logs of a node in a job. The logs are collected from the standard output (stdout) and standard error (stderr) of the system and user scripts.
     *
     * @param request - GetPodLogsRequest
     *
     * @returns GetPodLogsResponse
     *
     * @param string            $JobId
     * @param string            $PodId
     * @param GetPodLogsRequest $request
     *
     * @return GetPodLogsResponse
     */
    public function getPodLogs($JobId, $PodId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPodLogsWithOptions($JobId, $PodId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the system events of a specific node in a job by page.
     *
     * @param request - GetPodPagedEventsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPodPagedEventsResponse
     *
     * @param string                   $JobId
     * @param string                   $PodId
     * @param GetPodPagedEventsRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetPodPagedEventsResponse
     */
    public function getPodPagedEventsWithOptions($JobId, $PodId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->keyWords) {
            @$query['KeyWords'] = $request->keyWords;
        }

        if (null !== $request->maxLines) {
            @$query['MaxLines'] = $request->maxLines;
        }

        if (null !== $request->offset) {
            @$query['Offset'] = $request->offset;
        }

        if (null !== $request->podUids) {
            @$query['PodUids'] = $request->podUids;
        }

        if (null !== $request->reverse) {
            @$query['Reverse'] = $request->reverse;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->token) {
            @$query['Token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPodPagedEvents',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/pods/' . Url::percentEncode($PodId) . '/pagedevents',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPodPagedEventsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the system events of a specific node in a job by page.
     *
     * @param request - GetPodPagedEventsRequest
     *
     * @returns GetPodPagedEventsResponse
     *
     * @param string                   $JobId
     * @param string                   $PodId
     * @param GetPodPagedEventsRequest $request
     *
     * @return GetPodPagedEventsResponse
     */
    public function getPodPagedEvents($JobId, $PodId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPodPagedEventsWithOptions($JobId, $PodId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a segment of logs for a specified pod in a paginated manner.
     *
     * @param request - GetPodPagedLogsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPodPagedLogsResponse
     *
     * @param string                 $JobId
     * @param string                 $PodId
     * @param GetPodPagedLogsRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetPodPagedLogsResponse
     */
    public function getPodPagedLogsWithOptions($JobId, $PodId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->containers) {
            @$query['Containers'] = $request->containers;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->ignoreTruncate) {
            @$query['IgnoreTruncate'] = $request->ignoreTruncate;
        }

        if (null !== $request->keyWords) {
            @$query['KeyWords'] = $request->keyWords;
        }

        if (null !== $request->maxLines) {
            @$query['MaxLines'] = $request->maxLines;
        }

        if (null !== $request->offset) {
            @$query['Offset'] = $request->offset;
        }

        if (null !== $request->podUids) {
            @$query['PodUids'] = $request->podUids;
        }

        if (null !== $request->reverse) {
            @$query['Reverse'] = $request->reverse;
        }

        if (null !== $request->source) {
            @$query['Source'] = $request->source;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->token) {
            @$query['Token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPodPagedLogs',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/pods/' . Url::percentEncode($PodId) . '/pagedlogs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPodPagedLogsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a segment of logs for a specified pod in a paginated manner.
     *
     * @param request - GetPodPagedLogsRequest
     *
     * @returns GetPodPagedLogsResponse
     *
     * @param string                 $JobId
     * @param string                 $PodId
     * @param GetPodPagedLogsRequest $request
     *
     * @return GetPodPagedLogsResponse
     */
    public function getPodPagedLogs($JobId, $PodId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPodPagedLogsWithOptions($JobId, $PodId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the reinforcement learning (RL) trajectory flow analysis for a Deep Learning Containers (DLC) job.
     *
     * @remarks
     * Retrieves the reinforcement learning (RL) trajectory flow analysis for a Deep Learning Containers (DLC) job.
     *
     * @param request - GetRLFlowAnalysisRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRLFlowAnalysisResponse
     *
     * @param string                   $JobId
     * @param GetRLFlowAnalysisRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetRLFlowAnalysisResponse
     */
    public function getRLFlowAnalysisWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->trajectoryKind) {
            @$query['TrajectoryKind'] = $request->trajectoryKind;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetRLFlowAnalysis',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/rltrace/flowanalysis',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRLFlowAnalysisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the reinforcement learning (RL) trajectory flow analysis for a Deep Learning Containers (DLC) job.
     *
     * @remarks
     * Retrieves the reinforcement learning (RL) trajectory flow analysis for a Deep Learning Containers (DLC) job.
     *
     * @param request - GetRLFlowAnalysisRequest
     *
     * @returns GetRLFlowAnalysisResponse
     *
     * @param string                   $JobId
     * @param GetRLFlowAnalysisRequest $request
     *
     * @return GetRLFlowAnalysisResponse
     */
    public function getRLFlowAnalysis($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRLFlowAnalysisWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the context of a specific exception log for a DLC job.
     *
     * @remarks
     * Retrieves the context of a specific exception log for a DLC job.
     *
     * @param request - GetRLLogContextRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRLLogContextResponse
     *
     * @param string                 $JobId
     * @param GetRLLogContextRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetRLLogContextResponse
     */
    public function getRLLogContextWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->anchorMessage) {
            @$query['AnchorMessage'] = $request->anchorMessage;
        }

        if (null !== $request->anchorTime) {
            @$query['AnchorTime'] = $request->anchorTime;
        }

        if (null !== $request->collectTime) {
            @$query['CollectTime'] = $request->collectTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetRLLogContext',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/rltrace/logcontext',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRLLogContextResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the context of a specific exception log for a DLC job.
     *
     * @remarks
     * Retrieves the context of a specific exception log for a DLC job.
     *
     * @param request - GetRLLogContextRequest
     *
     * @returns GetRLLogContextResponse
     *
     * @param string                 $JobId
     * @param GetRLLogContextRequest $request
     *
     * @return GetRLLogContextResponse
     */
    public function getRLLogContext($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRLLogContextWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Queries a single RL trajectory and sample-level events of the same sample based on JobId, PromptUid, and SampleIndex, and returns an event stream sorted by event time and collection time.
     *
     * @remarks
     * Queries a single RL trajectory and sample-level events of the same sample based on JobId, PromptUid, and SampleIndex, and returns an event stream sorted by event time and collection time.
     *
     * @param request - GetRLSampleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRLSampleResponse
     *
     * @param string             $JobId
     * @param GetRLSampleRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return GetRLSampleResponse
     */
    public function getRLSampleWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->promptUid) {
            @$query['PromptUid'] = $request->promptUid;
        }

        if (null !== $request->sampleIndex) {
            @$query['SampleIndex'] = $request->sampleIndex;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetRLSample',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/rltrace/sample',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRLSampleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a single RL trajectory and sample-level events of the same sample based on JobId, PromptUid, and SampleIndex, and returns an event stream sorted by event time and collection time.
     *
     * @remarks
     * Queries a single RL trajectory and sample-level events of the same sample based on JobId, PromptUid, and SampleIndex, and returns an event stream sorted by event time and collection time.
     *
     * @param request - GetRLSampleRequest
     *
     * @returns GetRLSampleResponse
     *
     * @param string             $JobId
     * @param GetRLSampleRequest $request
     *
     * @return GetRLSampleResponse
     */
    public function getRLSample($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRLSampleWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the reinforcement learning (RL) training progress of a Deep Learning Containers (DLC) job.
     *
     * @remarks
     * Retrieves the RL training progress of a DLC job.
     *
     * @param request - GetRLTrainingProgressRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRLTrainingProgressResponse
     *
     * @param string                       $JobId
     * @param GetRLTrainingProgressRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return GetRLTrainingProgressResponse
     */
    public function getRLTrainingProgressWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetRLTrainingProgress',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/rltrace/progress',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRLTrainingProgressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the reinforcement learning (RL) training progress of a Deep Learning Containers (DLC) job.
     *
     * @remarks
     * Retrieves the RL training progress of a DLC job.
     *
     * @param request - GetRLTrainingProgressRequest
     *
     * @returns GetRLTrainingProgressResponse
     *
     * @param string                       $JobId
     * @param GetRLTrainingProgressRequest $request
     *
     * @return GetRLTrainingProgressResponse
     */
    public function getRLTrainingProgress($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRLTrainingProgressWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the multi-turn generation details of a single RL trajectory for a DLC job.
     *
     * @remarks
     * Retrieves the multi-turn generation details of a single RL trajectory for a DLC job.
     *
     * @param request - GetRLTrajectoryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRLTrajectoryResponse
     *
     * @param string                 $JobId
     * @param GetRLTrajectoryRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetRLTrajectoryResponse
     */
    public function getRLTrajectoryWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->promptUid) {
            @$query['PromptUid'] = $request->promptUid;
        }

        if (null !== $request->sampleIndex) {
            @$query['SampleIndex'] = $request->sampleIndex;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetRLTrajectory',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/rltrace/trajectory',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRLTrajectoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the multi-turn generation details of a single RL trajectory for a DLC job.
     *
     * @remarks
     * Retrieves the multi-turn generation details of a single RL trajectory for a DLC job.
     *
     * @param request - GetRLTrajectoryRequest
     *
     * @returns GetRLTrajectoryResponse
     *
     * @param string                 $JobId
     * @param GetRLTrajectoryRequest $request
     *
     * @return GetRLTrajectoryResponse
     */
    public function getRLTrajectory($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRLTrajectoryWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the Ray Dashboard URL.
     *
     * @remarks
     * Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC before you call this operation.
     *
     * @param request - GetRayDashboardRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRayDashboardResponse
     *
     * @param string                 $jobId
     * @param GetRayDashboardRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetRayDashboardResponse
     */
    public function getRayDashboardWithOptions($jobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->isShared) {
            @$query['isShared'] = $request->isShared;
        }

        if (null !== $request->token) {
            @$query['token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetRayDashboard',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($jobId) . '/rayDashboard',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRayDashboardResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the Ray Dashboard URL.
     *
     * @remarks
     * Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC before you call this operation.
     *
     * @param request - GetRayDashboardRequest
     *
     * @returns GetRayDashboardResponse
     *
     * @param string                 $jobId
     * @param GetRayDashboardRequest $request
     *
     * @return GetRayDashboardResponse
     */
    public function getRayDashboard($jobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRayDashboardWithOptions($jobId, $request, $headers, $runtime);
    }

    /**
     * Queries a Ray history server.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC.>Notice: The total length of parameters for the CreateJob operation, including system-generated parameters, cannot exceed 65,536 bytes.
     *
     * @param request - GetRayHistoryServerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRayHistoryServerResponse
     *
     * @param string                     $RayHistoryServerId
     * @param GetRayHistoryServerRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetRayHistoryServerResponse
     */
    public function getRayHistoryServerWithOptions($RayHistoryServerId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetRayHistoryServer',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/rayhistoryservers/' . Url::percentEncode($RayHistoryServerId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRayHistoryServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a Ray history server.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC.>Notice: The total length of parameters for the CreateJob operation, including system-generated parameters, cannot exceed 65,536 bytes.
     *
     * @param request - GetRayHistoryServerRequest
     *
     * @returns GetRayHistoryServerResponse
     *
     * @param string                     $RayHistoryServerId
     * @param GetRayHistoryServerRequest $request
     *
     * @return GetRayHistoryServerResponse
     */
    public function getRayHistoryServer($RayHistoryServerId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRayHistoryServerWithOptions($RayHistoryServerId, $request, $headers, $runtime);
    }

    /**
     * Queries the details of a specific signal under a specified job.
     *
     * @remarks
     * ## Request description
     * This API allows you to retrieve the details of a signal specified by `JobId` and `SignalId`, including the signal status and delivery scope. Note that the returned result no longer contains the raw result structure for each pod. Instead, it uses the `Status`, `Reason`, and `Message` fields to indicate the overall signal processing status.
     *
     * @param request - GetSignalRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSignalResponse
     *
     * @param string           $JobId
     * @param string           $SignalId
     * @param GetSignalRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetSignalResponse
     */
    public function getSignalWithOptions($JobId, $SignalId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->token) {
            @$query['Token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSignal',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/signals/' . Url::percentEncode($SignalId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSignalResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a specific signal under a specified job.
     *
     * @remarks
     * ## Request description
     * This API allows you to retrieve the details of a signal specified by `JobId` and `SignalId`, including the signal status and delivery scope. Note that the returned result no longer contains the raw result structure for each pod. Instead, it uses the `Status`, `Reason`, and `Message` fields to indicate the overall signal processing status.
     *
     * @param request - GetSignalRequest
     *
     * @returns GetSignalResponse
     *
     * @param string           $JobId
     * @param string           $SignalId
     * @param GetSignalRequest $request
     *
     * @return GetSignalResponse
     */
    public function getSignal($JobId, $SignalId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSignalWithOptions($JobId, $SignalId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a TensorBoard.
     *
     * @param request - GetTensorboardRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTensorboardResponse
     *
     * @param string                $TensorboardId
     * @param GetTensorboardRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetTensorboardResponse
     */
    public function getTensorboardWithOptions($TensorboardId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jodId) {
            @$query['JodId'] = $request->jodId;
        }

        if (null !== $request->token) {
            @$query['Token'] = $request->token;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTensorboard',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tensorboards/' . Url::percentEncode($TensorboardId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTensorboardResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a TensorBoard.
     *
     * @param request - GetTensorboardRequest
     *
     * @returns GetTensorboardResponse
     *
     * @param string                $TensorboardId
     * @param GetTensorboardRequest $request
     *
     * @return GetTensorboardResponse
     */
    public function getTensorboard($TensorboardId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTensorboardWithOptions($TensorboardId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the sharing link for a TensorBoard task. The link contains a digital token. You can use the sharing link to access the shared TensorBoard task.
     *
     * @param request - GetTensorboardSharedUrlRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTensorboardSharedUrlResponse
     *
     * @param string                         $TensorboardId
     * @param GetTensorboardSharedUrlRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return GetTensorboardSharedUrlResponse
     */
    public function getTensorboardSharedUrlWithOptions($TensorboardId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->expireTimeSeconds) {
            @$query['ExpireTimeSeconds'] = $request->expireTimeSeconds;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTensorboardSharedUrl',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tensorboards/' . Url::percentEncode($TensorboardId) . '/sharedurl',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTensorboardSharedUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the sharing link for a TensorBoard task. The link contains a digital token. You can use the sharing link to access the shared TensorBoard task.
     *
     * @param request - GetTensorboardSharedUrlRequest
     *
     * @returns GetTensorboardSharedUrlResponse
     *
     * @param string                         $TensorboardId
     * @param GetTensorboardSharedUrlRequest $request
     *
     * @return GetTensorboardSharedUrlResponse
     */
    public function getTensorboardSharedUrl($TensorboardId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTensorboardSharedUrlWithOptions($TensorboardId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the sharing token for a DLC job to view information about the shared job.
     *
     * @param request - GetTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTokenResponse
     *
     * @param GetTokenRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return GetTokenResponse
     */
    public function getTokenWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->expireTime) {
            @$query['ExpireTime'] = $request->expireTime;
        }

        if (null !== $request->targetId) {
            @$query['TargetId'] = $request->targetId;
        }

        if (null !== $request->targetType) {
            @$query['TargetType'] = $request->targetType;
        }

        if (null !== $request->tokenSettings) {
            @$query['TokenSettings'] = $request->tokenSettings;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetToken',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tokens',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the sharing token for a DLC job to view information about the shared job.
     *
     * @param request - GetTokenRequest
     *
     * @returns GetTokenResponse
     *
     * @param GetTokenRequest $request
     *
     * @return GetTokenResponse
     */
    public function getToken($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTokenWithOptions($request, $headers, $runtime);
    }

    /**
     * Provides the methods and steps to obtain the HTTP link for container access.
     *
     * @param request - GetWebTerminalRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWebTerminalResponse
     *
     * @param string                $JobId
     * @param string                $PodId
     * @param GetWebTerminalRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetWebTerminalResponse
     */
    public function getWebTerminalWithOptions($JobId, $PodId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->containerName) {
            @$query['ContainerName'] = $request->containerName;
        }

        if (null !== $request->isShared) {
            @$query['IsShared'] = $request->isShared;
        }

        if (null !== $request->podUid) {
            @$query['PodUid'] = $request->podUid;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetWebTerminal',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/pods/' . Url::percentEncode($PodId) . '/webterminal',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetWebTerminalResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Provides the methods and steps to obtain the HTTP link for container access.
     *
     * @param request - GetWebTerminalRequest
     *
     * @returns GetWebTerminalResponse
     *
     * @param string                $JobId
     * @param string                $PodId
     * @param GetWebTerminalRequest $request
     *
     * @return GetWebTerminalResponse
     */
    public function getWebTerminal($JobId, $PodId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getWebTerminalWithOptions($JobId, $PodId, $request, $headers, $runtime);
    }

    /**
     * Queries the list of supported machine resource configurations.
     *
     * @param request - ListEcsSpecsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEcsSpecsResponse
     *
     * @param ListEcsSpecsRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListEcsSpecsResponse
     */
    public function listEcsSpecsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->acceleratorType) {
            @$query['AcceleratorType'] = $request->acceleratorType;
        }

        if (null !== $request->instanceTypes) {
            @$query['InstanceTypes'] = $request->instanceTypes;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEcsSpecs',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/ecsspecs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListEcsSpecsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of supported machine resource configurations.
     *
     * @param request - ListEcsSpecsRequest
     *
     * @returns ListEcsSpecsResponse
     *
     * @param ListEcsSpecsRequest $request
     *
     * @return ListEcsSpecsResponse
     */
    public function listEcsSpecs($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listEcsSpecsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves all computing power health check results for a specific DLC job.
     *
     * @param request - ListJobSanityCheckResultsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListJobSanityCheckResultsResponse
     *
     * @param string                           $JobId
     * @param ListJobSanityCheckResultsRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return ListJobSanityCheckResultsResponse
     */
    public function listJobSanityCheckResultsWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListJobSanityCheckResults',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/sanitycheckresults',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListJobSanityCheckResultsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves all computing power health check results for a specific DLC job.
     *
     * @param request - ListJobSanityCheckResultsRequest
     *
     * @returns ListJobSanityCheckResultsResponse
     *
     * @param string                           $JobId
     * @param ListJobSanityCheckResultsRequest $request
     *
     * @return ListJobSanityCheckResultsResponse
     */
    public function listJobSanityCheckResults($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listJobSanityCheckResultsWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Lists task templates in a workspace with support for pagination and sorting, and allows filtering by creator, template ID, or template name.
     *
     * @param request - ListJobTemplatesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListJobTemplatesResponse
     *
     * @param ListJobTemplatesRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListJobTemplatesResponse
     */
    public function listJobTemplatesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->templateId) {
            @$query['TemplateId'] = $request->templateId;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListJobTemplates',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobtemplates',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListJobTemplatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists task templates in a workspace with support for pagination and sorting, and allows filtering by creator, template ID, or template name.
     *
     * @param request - ListJobTemplatesRequest
     *
     * @returns ListJobTemplatesResponse
     *
     * @param ListJobTemplatesRequest $request
     *
     * @return ListJobTemplatesResponse
     */
    public function listJobTemplates($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listJobTemplatesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries a list of jobs with support for pagination, sorting, and conditional filtering.
     *
     * @param tmpReq - ListJobsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListJobsResponse
     *
     * @param ListJobsRequest $tmpReq
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return ListJobsResponse
     */
    public function listJobsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListJobsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'Tags', 'json');
        }

        $query = [];
        if (null !== $request->accessibility) {
            @$query['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->businessUserId) {
            @$query['BusinessUserId'] = $request->businessUserId;
        }

        if (null !== $request->caller) {
            @$query['Caller'] = $request->caller;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$query['DisplayName'] = $request->displayName;
        }

        if (null !== $request->displayNameSearchMode) {
            @$query['DisplayNameSearchMode'] = $request->displayNameSearchMode;
        }

        if (null !== $request->enableAssignNode) {
            @$query['EnableAssignNode'] = $request->enableAssignNode;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->fromAllWorkspaces) {
            @$query['FromAllWorkspaces'] = $request->fromAllWorkspaces;
        }

        if (null !== $request->imageSearch) {
            @$query['ImageSearch'] = $request->imageSearch;
        }

        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->jobIds) {
            @$query['JobIds'] = $request->jobIds;
        }

        if (null !== $request->jobType) {
            @$query['JobType'] = $request->jobType;
        }

        if (null !== $request->numericRangeField) {
            @$query['NumericRangeField'] = $request->numericRangeField;
        }

        if (null !== $request->numericRangeMax) {
            @$query['NumericRangeMax'] = $request->numericRangeMax;
        }

        if (null !== $request->numericRangeMin) {
            @$query['NumericRangeMin'] = $request->numericRangeMin;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->oversoldInfo) {
            @$query['OversoldInfo'] = $request->oversoldInfo;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->paymentType) {
            @$query['PaymentType'] = $request->paymentType;
        }

        if (null !== $request->pipelineId) {
            @$query['PipelineId'] = $request->pipelineId;
        }

        if (null !== $request->reasonSearch) {
            @$query['ReasonSearch'] = $request->reasonSearch;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceIds) {
            @$query['ResourceIds'] = $request->resourceIds;
        }

        if (null !== $request->resourceQuotaName) {
            @$query['ResourceQuotaName'] = $request->resourceQuotaName;
        }

        if (null !== $request->showOwn) {
            @$query['ShowOwn'] = $request->showOwn;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->tagsShrink) {
            @$query['Tags'] = $request->tagsShrink;
        }

        if (null !== $request->templateId) {
            @$query['TemplateId'] = $request->templateId;
        }

        if (null !== $request->timeRangeField) {
            @$query['TimeRangeField'] = $request->timeRangeField;
        }

        if (null !== $request->userCommandSearch) {
            @$query['UserCommandSearch'] = $request->userCommandSearch;
        }

        if (null !== $request->userIdForFilter) {
            @$query['UserIdForFilter'] = $request->userIdForFilter;
        }

        if (null !== $request->username) {
            @$query['Username'] = $request->username;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListJobs',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListJobsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of jobs with support for pagination, sorting, and conditional filtering.
     *
     * @param request - ListJobsRequest
     *
     * @returns ListJobsResponse
     *
     * @param ListJobsRequest $request
     *
     * @return ListJobsResponse
     */
    public function listJobs($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listJobsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a paginated list of reinforcement learning (RL) trajectory samples for a Deep Learning Containers (DLC) job.
     *
     * @remarks
     * Retrieves a paginated list of reinforcement learning (RL) trajectory samples for a Deep Learning Containers (DLC) job.
     *
     * @param request - ListRLSamplesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRLSamplesResponse
     *
     * @param string               $JobId
     * @param ListRLSamplesRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListRLSamplesResponse
     */
    public function listRLSamplesWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->globalStep) {
            @$query['GlobalStep'] = $request->globalStep;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->task) {
            @$query['Task'] = $request->task;
        }

        if (null !== $request->trajectoryKind) {
            @$query['TrajectoryKind'] = $request->trajectoryKind;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRLSamples',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/rltrace/samples',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListRLSamplesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a paginated list of reinforcement learning (RL) trajectory samples for a Deep Learning Containers (DLC) job.
     *
     * @remarks
     * Retrieves a paginated list of reinforcement learning (RL) trajectory samples for a Deep Learning Containers (DLC) job.
     *
     * @param request - ListRLSamplesRequest
     *
     * @returns ListRLSamplesResponse
     *
     * @param string               $JobId
     * @param ListRLSamplesRequest $request
     *
     * @return ListRLSamplesResponse
     */
    public function listRLSamples($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listRLSamplesWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a paginated list of RL trajectories for a specified sample UID in a DLC job.
     *
     * @remarks
     * Retrieves a paginated list of RL trajectories for a specified sample UID in a DLC job.
     *
     * @param request - ListRLTrajectoriesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRLTrajectoriesResponse
     *
     * @param string                    $JobId
     * @param ListRLTrajectoriesRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListRLTrajectoriesResponse
     */
    public function listRLTrajectoriesWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->promptUid) {
            @$query['PromptUid'] = $request->promptUid;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRLTrajectories',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/rltrace/trajectories',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListRLTrajectoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a paginated list of RL trajectories for a specified sample UID in a DLC job.
     *
     * @remarks
     * Retrieves a paginated list of RL trajectories for a specified sample UID in a DLC job.
     *
     * @param request - ListRLTrajectoriesRequest
     *
     * @returns ListRLTrajectoriesResponse
     *
     * @param string                    $JobId
     * @param ListRLTrajectoriesRequest $request
     *
     * @return ListRLTrajectoriesResponse
     */
    public function listRLTrajectories($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listRLTrajectoriesWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Lists RayHistoryServer resources.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC.>Notice: The total length of parameters for the CreateJob operation, including system-generated parameters, cannot exceed 65,536 bytes.
     *
     * @param request - ListRayHistoryServersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRayHistoryServersResponse
     *
     * @param ListRayHistoryServersRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListRayHistoryServersResponse
     */
    public function listRayHistoryServersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->displayName) {
            @$query['DisplayName'] = $request->displayName;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->idPrefix) {
            @$query['IdPrefix'] = $request->idPrefix;
        }

        if (null !== $request->modifiedAfter) {
            @$query['ModifiedAfter'] = $request->modifiedAfter;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->paymentType) {
            @$query['PaymentType'] = $request->paymentType;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->showOwn) {
            @$query['ShowOwn'] = $request->showOwn;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->storagePath) {
            @$query['StoragePath'] = $request->storagePath;
        }

        if (null !== $request->userIdForFilter) {
            @$query['UserIdForFilter'] = $request->userIdForFilter;
        }

        if (null !== $request->username) {
            @$query['Username'] = $request->username;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRayHistoryServers',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/rayhistoryservers',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListRayHistoryServersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists RayHistoryServer resources.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC.>Notice: The total length of parameters for the CreateJob operation, including system-generated parameters, cannot exceed 65,536 bytes.
     *
     * @param request - ListRayHistoryServersRequest
     *
     * @returns ListRayHistoryServersResponse
     *
     * @param ListRayHistoryServersRequest $request
     *
     * @return ListRayHistoryServersResponse
     */
    public function listRayHistoryServers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listRayHistoryServersWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries all signal records of a specified job.
     *
     * @remarks
     * ## Operation description
     * You can use this API to retrieve the details of all signal records for a specific job, including the signal ID, status, and creation time. You can also use query parameters to further filter or sort the results.
     *
     * @param request - ListSignalsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSignalsResponse
     *
     * @param string             $JobId
     * @param ListSignalsRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListSignalsResponse
     */
    public function listSignalsWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->token) {
            @$query['Token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSignals',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/signals',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSignalsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries all signal records of a specified job.
     *
     * @remarks
     * ## Operation description
     * You can use this API to retrieve the details of all signal records for a specific job, including the signal ID, status, and creation time. You can also use query parameters to further filter or sort the results.
     *
     * @param request - ListSignalsRequest
     *
     * @returns ListSignalsResponse
     *
     * @param string             $JobId
     * @param ListSignalsRequest $request
     *
     * @return ListSignalsResponse
     */
    public function listSignals($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSignalsWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Queries a list of created Tensorboards.
     *
     * @param request - ListTensorboardsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTensorboardsResponse
     *
     * @param ListTensorboardsRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListTensorboardsResponse
     */
    public function listTensorboardsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessibility) {
            @$query['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->displayName) {
            @$query['DisplayName'] = $request->displayName;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->jobId) {
            @$query['JobId'] = $request->jobId;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->paymentType) {
            @$query['PaymentType'] = $request->paymentType;
        }

        if (null !== $request->quotaId) {
            @$query['QuotaId'] = $request->quotaId;
        }

        if (null !== $request->showOwn) {
            @$query['ShowOwn'] = $request->showOwn;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->sourceId) {
            @$query['SourceId'] = $request->sourceId;
        }

        if (null !== $request->sourceType) {
            @$query['SourceType'] = $request->sourceType;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->tensorboardId) {
            @$query['TensorboardId'] = $request->tensorboardId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        if (null !== $request->username) {
            @$query['Username'] = $request->username;
        }

        if (null !== $request->verbose) {
            @$query['Verbose'] = $request->verbose;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTensorboards',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tensorboards',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTensorboardsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of created Tensorboards.
     *
     * @param request - ListTensorboardsRequest
     *
     * @returns ListTensorboardsResponse
     *
     * @param ListTensorboardsRequest $request
     *
     * @return ListTensorboardsResponse
     */
    public function listTensorboards($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listTensorboardsWithOptions($request, $headers, $runtime);
    }

    /**
     * Restarts a DLC job in place.
     *
     * @param request - RestartJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RestartJobResponse
     *
     * @param RestartJobRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return RestartJobResponse
     */
    public function restartJobWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->jobId) {
            @$body['JobId'] = $request->jobId;
        }

        if (null !== $request->reason) {
            @$body['Reason'] = $request->reason;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RestartJob',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/restart',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RestartJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Restarts a DLC job in place.
     *
     * @param request - RestartJobRequest
     *
     * @returns RestartJobResponse
     *
     * @param RestartJobRequest $request
     *
     * @return RestartJobResponse
     */
    public function restartJob($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->restartJobWithOptions($request, $headers, $runtime);
    }

    /**
     * Sets the default version of a template.
     *
     * @param request - SetJobTemplateDefaultVersionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetJobTemplateDefaultVersionResponse
     *
     * @param string                              $TemplateId
     * @param SetJobTemplateDefaultVersionRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return SetJobTemplateDefaultVersionResponse
     */
    public function setJobTemplateDefaultVersionWithOptions($TemplateId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->version) {
            @$body['Version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SetJobTemplateDefaultVersion',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobtemplates/' . Url::percentEncode($TemplateId) . '/defaultversion',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SetJobTemplateDefaultVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the default version of a template.
     *
     * @param request - SetJobTemplateDefaultVersionRequest
     *
     * @returns SetJobTemplateDefaultVersionResponse
     *
     * @param string                              $TemplateId
     * @param SetJobTemplateDefaultVersionRequest $request
     *
     * @return SetJobTemplateDefaultVersionResponse
     */
    public function setJobTemplateDefaultVersion($TemplateId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->setJobTemplateDefaultVersionWithOptions($TemplateId, $request, $headers, $runtime);
    }

    /**
     * Starts a Ray History Server.
     *
     * @remarks
     * Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC before you call this operation.
     * >Notice: The total length of the request parameters for the CreateJob operation, including system-generated parameters, cannot exceed 65,536 bytes.
     *
     * @param request - StartRayHistoryServerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartRayHistoryServerResponse
     *
     * @param string                       $RayHistoryServerId
     * @param StartRayHistoryServerRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return StartRayHistoryServerResponse
     */
    public function startRayHistoryServerWithOptions($RayHistoryServerId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StartRayHistoryServer',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/rayhistoryservers/' . Url::percentEncode($RayHistoryServerId) . '/start',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartRayHistoryServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts a Ray History Server.
     *
     * @remarks
     * Make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC before you call this operation.
     * >Notice: The total length of the request parameters for the CreateJob operation, including system-generated parameters, cannot exceed 65,536 bytes.
     *
     * @param request - StartRayHistoryServerRequest
     *
     * @returns StartRayHistoryServerResponse
     *
     * @param string                       $RayHistoryServerId
     * @param StartRayHistoryServerRequest $request
     *
     * @return StartRayHistoryServerResponse
     */
    public function startRayHistoryServer($RayHistoryServerId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startRayHistoryServerWithOptions($RayHistoryServerId, $request, $headers, $runtime);
    }

    /**
     * Starts a TensorBoard.
     *
     * @param request - StartTensorboardRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartTensorboardResponse
     *
     * @param string                  $TensorboardId
     * @param StartTensorboardRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return StartTensorboardResponse
     */
    public function startTensorboardWithOptions($TensorboardId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartTensorboard',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tensorboards/' . Url::percentEncode($TensorboardId) . '/start',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartTensorboardResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts a TensorBoard.
     *
     * @param request - StartTensorboardRequest
     *
     * @returns StartTensorboardResponse
     *
     * @param string                  $TensorboardId
     * @param StartTensorboardRequest $request
     *
     * @return StartTensorboardResponse
     */
    public function startTensorboard($TensorboardId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startTensorboardWithOptions($TensorboardId, $request, $headers, $runtime);
    }

    /**
     * Stops a running job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopJobResponse
     *
     * @param string         $JobId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StopJobResponse
     */
    public function stopJobWithOptions($JobId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StopJob',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '/stop',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StopJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a running job.
     *
     * @returns StopJobResponse
     *
     * @param string $JobId
     *
     * @return StopJobResponse
     */
    public function stopJob($JobId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopJobWithOptions($JobId, $headers, $runtime);
    }

    /**
     * Stops a Ray History Server.
     *
     * @remarks
     * Before calling this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC.
     * >Notice: The total length of the parameters for the CreateJob operation, including system-generated parameters, cannot exceed 65,536 bytes.
     *
     * @param request - StopRayHistoryServerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopRayHistoryServerResponse
     *
     * @param string                      $RayHistoryServerId
     * @param StopRayHistoryServerRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return StopRayHistoryServerResponse
     */
    public function stopRayHistoryServerWithOptions($RayHistoryServerId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StopRayHistoryServer',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/rayhistoryservers/' . Url::percentEncode($RayHistoryServerId) . '/stop',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StopRayHistoryServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a Ray History Server.
     *
     * @remarks
     * Before calling this operation, make sure that you fully understand the billing methods and [pricing](https://help.aliyun.com/document_detail/171758.html) of PAI-DLC.
     * >Notice: The total length of the parameters for the CreateJob operation, including system-generated parameters, cannot exceed 65,536 bytes.
     *
     * @param request - StopRayHistoryServerRequest
     *
     * @returns StopRayHistoryServerResponse
     *
     * @param string                      $RayHistoryServerId
     * @param StopRayHistoryServerRequest $request
     *
     * @return StopRayHistoryServerResponse
     */
    public function stopRayHistoryServer($RayHistoryServerId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopRayHistoryServerWithOptions($RayHistoryServerId, $request, $headers, $runtime);
    }

    /**
     * Stops a TensorBoard.
     *
     * @param request - StopTensorboardRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopTensorboardResponse
     *
     * @param string                 $TensorboardId
     * @param StopTensorboardRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return StopTensorboardResponse
     */
    public function stopTensorboardWithOptions($TensorboardId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StopTensorboard',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tensorboards/' . Url::percentEncode($TensorboardId) . '/stop',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StopTensorboardResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a TensorBoard.
     *
     * @param request - StopTensorboardRequest
     *
     * @returns StopTensorboardResponse
     *
     * @param string                 $TensorboardId
     * @param StopTensorboardRequest $request
     *
     * @return StopTensorboardResponse
     */
    public function stopTensorboard($TensorboardId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopTensorboardWithOptions($TensorboardId, $request, $headers, $runtime);
    }

    /**
     * Creates and attaches tags to resources.
     *
     * @remarks
     * Before attaching tags, Alibaba Cloud checks the number of existing tags on the resources. If the limit is exceeded, an error message is returned.
     *
     * @param request - TagResourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TagResourcesResponse
     *
     * @param TagResourcesRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return TagResourcesResponse
     */
    public function tagResourcesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceId) {
            @$body['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$body['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tag) {
            @$body['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TagResources',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tags',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return TagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates and attaches tags to resources.
     *
     * @remarks
     * Before attaching tags, Alibaba Cloud checks the number of existing tags on the resources. If the limit is exceeded, an error message is returned.
     *
     * @param request - TagResourcesRequest
     *
     * @returns TagResourcesResponse
     *
     * @param TagResourcesRequest $request
     *
     * @return TagResourcesResponse
     */
    public function tagResources($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->tagResourcesWithOptions($request, $headers, $runtime);
    }

    /**
     * Removes tags from a specified list of resources.
     *
     * @param tmpReq - UntagResourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UntagResourcesResponse
     *
     * @param UntagResourcesRequest $tmpReq
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return UntagResourcesResponse
     */
    public function untagResourcesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new UntagResourcesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->resourceId) {
            $request->resourceIdShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceId, 'ResourceId', 'json');
        }

        if (null !== $tmpReq->tagKey) {
            $request->tagKeyShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tagKey, 'TagKey', 'json');
        }

        $query = [];
        if (null !== $request->all) {
            @$query['All'] = $request->all;
        }

        if (null !== $request->resourceIdShrink) {
            @$query['ResourceId'] = $request->resourceIdShrink;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tagKeyShrink) {
            @$query['TagKey'] = $request->tagKeyShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UntagResources',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tags',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UntagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes tags from a specified list of resources.
     *
     * @param request - UntagResourcesRequest
     *
     * @returns UntagResourcesResponse
     *
     * @param UntagResourcesRequest $request
     *
     * @return UntagResourcesResponse
     */
    public function untagResources($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->untagResourcesWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates the configuration of a job, such as modifying the priority of a queued job.
     *
     * @param request - UpdateJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateJobResponse
     *
     * @param string           $JobId
     * @param UpdateJobRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return UpdateJobResponse
     */
    public function updateJobWithOptions($JobId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accessibility) {
            @$body['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->hotReplaceSpec) {
            @$body['HotReplaceSpec'] = $request->hotReplaceSpec;
        }

        if (null !== $request->jobSpecs) {
            @$body['JobSpecs'] = $request->jobSpecs;
        }

        if (null !== $request->priority) {
            @$body['Priority'] = $request->priority;
        }

        if (null !== $request->userCommand) {
            @$body['UserCommand'] = $request->userCommand;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateJob',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($JobId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the configuration of a job, such as modifying the priority of a queued job.
     *
     * @param request - UpdateJobRequest
     *
     * @returns UpdateJobResponse
     *
     * @param string           $JobId
     * @param UpdateJobRequest $request
     *
     * @return UpdateJobResponse
     */
    public function updateJob($JobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateJobWithOptions($JobId, $request, $headers, $runtime);
    }

    /**
     * Updates a task template.
     *
     * @param request - UpdateJobTemplateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateJobTemplateResponse
     *
     * @param string                   $TemplateId
     * @param UpdateJobTemplateRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateJobTemplateResponse
     */
    public function updateJobTemplateWithOptions($TemplateId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->constraints) {
            @$body['Constraints'] = $request->constraints;
        }

        if (null !== $request->content) {
            @$body['Content'] = $request->content;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->metadata) {
            @$body['Metadata'] = $request->metadata;
        }

        if (null !== $request->setAsDefault) {
            @$body['SetAsDefault'] = $request->setAsDefault;
        }

        if (null !== $request->templateName) {
            @$body['TemplateName'] = $request->templateName;
        }

        if (null !== $request->version) {
            @$body['version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateJobTemplate',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobtemplates/' . Url::percentEncode($TemplateId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateJobTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a task template.
     *
     * @param request - UpdateJobTemplateRequest
     *
     * @returns UpdateJobTemplateResponse
     *
     * @param string                   $TemplateId
     * @param UpdateJobTemplateRequest $request
     *
     * @return UpdateJobTemplateResponse
     */
    public function updateJobTemplate($TemplateId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateJobTemplateWithOptions($TemplateId, $request, $headers, $runtime);
    }

    /**
     * Updates a TensorBoard.
     *
     * @param request - UpdateTensorboardRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateTensorboardResponse
     *
     * @param string                   $TensorboardId
     * @param UpdateTensorboardRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateTensorboardResponse
     */
    public function updateTensorboardWithOptions($TensorboardId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessibility) {
            @$query['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->maxRunningTimeMinutes) {
            @$query['MaxRunningTimeMinutes'] = $request->maxRunningTimeMinutes;
        }

        if (null !== $request->priority) {
            @$query['Priority'] = $request->priority;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateTensorboard',
            'version' => '2020-12-03',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tensorboards/' . Url::percentEncode($TensorboardId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateTensorboardResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a TensorBoard.
     *
     * @param request - UpdateTensorboardRequest
     *
     * @returns UpdateTensorboardResponse
     *
     * @param string                   $TensorboardId
     * @param UpdateTensorboardRequest $request
     *
     * @return UpdateTensorboardResponse
     */
    public function updateTensorboard($TensorboardId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateTensorboardWithOptions($TensorboardId, $request, $headers, $runtime);
    }
}
