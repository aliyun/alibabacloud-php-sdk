<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ThirdswAicall\V20251127;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\ThirdswAicall\V20251127\Models\CreateCallOutboundInstantRequest;
use AlibabaCloud\SDK\ThirdswAicall\V20251127\Models\CreateCallOutboundInstantResponse;
use AlibabaCloud\SDK\ThirdswAicall\V20251127\Models\QueryTaskConcurrencyRequest;
use AlibabaCloud\SDK\ThirdswAicall\V20251127\Models\QueryTaskConcurrencyResponse;
use AlibabaCloud\SDK\ThirdswAicall\V20251127\Models\ReadOutboundTaskCallListRequest;
use AlibabaCloud\SDK\ThirdswAicall\V20251127\Models\ReadOutboundTaskCallListResponse;
use AlibabaCloud\SDK\ThirdswAicall\V20251127\Models\ReadOutboundTaskCallListShrinkRequest;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class ThirdswAicall extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'ThirdswAicall';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = '';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('thirdswaicall', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * 发起实时外呼
     *
     * @param request - CreateCallOutboundInstantRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCallOutboundInstantResponse
     *
     * @param CreateCallOutboundInstantRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateCallOutboundInstantResponse
     */
    public function createCallOutboundInstantWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->calledNumber) {
            @$body['CalledNumber'] = $request->calledNumber;
        }

        if (null !== $request->callerNumber) {
            @$body['CallerNumber'] = $request->callerNumber;
        }

        if (null !== $request->callerUacAccountId) {
            @$body['CallerUacAccountId'] = $request->callerUacAccountId;
        }

        if (null !== $request->currentWorkspaceCode) {
            @$body['CurrentWorkspaceCode'] = $request->currentWorkspaceCode;
        }

        if (null !== $request->currentWorkspaceId) {
            @$body['CurrentWorkspaceId'] = $request->currentWorkspaceId;
        }

        if (null !== $request->customerLineCode) {
            @$body['CustomerLineCode'] = $request->customerLineCode;
        }

        if (null !== $request->customerName) {
            @$body['CustomerName'] = $request->customerName;
        }

        if (null !== $request->encryptCall) {
            @$body['EncryptCall'] = $request->encryptCall;
        }

        if (null !== $request->outBizId) {
            @$body['OutBizId'] = $request->outBizId;
        }

        if (null !== $request->promptVariables) {
            @$body['PromptVariables'] = $request->promptVariables;
        }

        if (null !== $request->taskId) {
            @$body['TaskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateCallOutboundInstant',
            'version' => '2025-11-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCallOutboundInstantResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 发起实时外呼
     *
     * @param request - CreateCallOutboundInstantRequest
     *
     * @returns CreateCallOutboundInstantResponse
     *
     * @param CreateCallOutboundInstantRequest $request
     *
     * @return CreateCallOutboundInstantResponse
     */
    public function createCallOutboundInstant($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCallOutboundInstantWithOptions($request, $runtime);
    }

    /**
     * 查询当前任务的并发数.
     *
     * @param request - QueryTaskConcurrencyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryTaskConcurrencyResponse
     *
     * @param QueryTaskConcurrencyRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return QueryTaskConcurrencyResponse
     */
    public function queryTaskConcurrencyWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->applicationCode) {
            @$body['ApplicationCode'] = $request->applicationCode;
        }

        if (null !== $request->callerUacAccountId) {
            @$body['CallerUacAccountId'] = $request->callerUacAccountId;
        }

        if (null !== $request->currentWorkspaceCode) {
            @$body['CurrentWorkspaceCode'] = $request->currentWorkspaceCode;
        }

        if (null !== $request->currentWorkspaceId) {
            @$body['CurrentWorkspaceId'] = $request->currentWorkspaceId;
        }

        if (null !== $request->taskId) {
            @$body['TaskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryTaskConcurrency',
            'version' => '2025-11-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryTaskConcurrencyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询当前任务的并发数.
     *
     * @param request - QueryTaskConcurrencyRequest
     *
     * @returns QueryTaskConcurrencyResponse
     *
     * @param QueryTaskConcurrencyRequest $request
     *
     * @return QueryTaskConcurrencyResponse
     */
    public function queryTaskConcurrency($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryTaskConcurrencyWithOptions($request, $runtime);
    }

    /**
     * 外呼任务通话列表查询.
     *
     * @param tmpReq - ReadOutboundTaskCallListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReadOutboundTaskCallListResponse
     *
     * @param ReadOutboundTaskCallListRequest $tmpReq
     * @param RuntimeOptions                  $runtime
     *
     * @return ReadOutboundTaskCallListResponse
     */
    public function readOutboundTaskCallListWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ReadOutboundTaskCallListShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->displayStatusList) {
            $request->displayStatusListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->displayStatusList, 'DisplayStatusList', 'json');
        }

        if (null !== $tmpReq->durationRangeList) {
            $request->durationRangeListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->durationRangeList, 'DurationRangeList', 'json');
        }

        if (null !== $tmpReq->labelTags) {
            $request->labelTagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labelTags, 'LabelTags', 'json');
        }

        if (null !== $tmpReq->structuredLabelTags) {
            $request->structuredLabelTagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->structuredLabelTags, 'StructuredLabelTags', 'json');
        }

        if (null !== $tmpReq->unconnectedReasonList) {
            $request->unconnectedReasonListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->unconnectedReasonList, 'UnconnectedReasonList', 'json');
        }

        $body = [];
        if (null !== $request->callEndTimeBegin) {
            @$body['CallEndTimeBegin'] = $request->callEndTimeBegin;
        }

        if (null !== $request->callEndTimeEnd) {
            @$body['CallEndTimeEnd'] = $request->callEndTimeEnd;
        }

        if (null !== $request->callId) {
            @$body['CallId'] = $request->callId;
        }

        if (null !== $request->callStartTimeBegin) {
            @$body['CallStartTimeBegin'] = $request->callStartTimeBegin;
        }

        if (null !== $request->callStartTimeEnd) {
            @$body['CallStartTimeEnd'] = $request->callStartTimeEnd;
        }

        if (null !== $request->callerUacAccountId) {
            @$body['CallerUacAccountId'] = $request->callerUacAccountId;
        }

        if (null !== $request->current) {
            @$body['Current'] = $request->current;
        }

        if (null !== $request->currentWorkspaceCode) {
            @$body['CurrentWorkspaceCode'] = $request->currentWorkspaceCode;
        }

        if (null !== $request->currentWorkspaceId) {
            @$body['CurrentWorkspaceId'] = $request->currentWorkspaceId;
        }

        if (null !== $request->customerNameOrPhone) {
            @$body['CustomerNameOrPhone'] = $request->customerNameOrPhone;
        }

        if (null !== $request->displayStatusListShrink) {
            @$body['DisplayStatusList'] = $request->displayStatusListShrink;
        }

        if (null !== $request->durationRangeListShrink) {
            @$body['DurationRangeList'] = $request->durationRangeListShrink;
        }

        if (null !== $request->labelTagsShrink) {
            @$body['LabelTags'] = $request->labelTagsShrink;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->size) {
            @$body['Size'] = $request->size;
        }

        if (null !== $request->structuredLabelTagsShrink) {
            @$body['StructuredLabelTags'] = $request->structuredLabelTagsShrink;
        }

        if (null !== $request->taskId) {
            @$body['TaskId'] = $request->taskId;
        }

        if (null !== $request->unconnectedReasonListShrink) {
            @$body['UnconnectedReasonList'] = $request->unconnectedReasonListShrink;
        }

        if (null !== $request->userId) {
            @$body['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ReadOutboundTaskCallList',
            'version' => '2025-11-27',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReadOutboundTaskCallListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 外呼任务通话列表查询.
     *
     * @param request - ReadOutboundTaskCallListRequest
     *
     * @returns ReadOutboundTaskCallListResponse
     *
     * @param ReadOutboundTaskCallListRequest $request
     *
     * @return ReadOutboundTaskCallListResponse
     */
    public function readOutboundTaskCallList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->readOutboundTaskCallListWithOptions($request, $runtime);
    }
}
