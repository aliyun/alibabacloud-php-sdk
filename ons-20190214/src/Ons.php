<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ons\V20190214;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Ons\V20190214\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsConsumerAccumulateRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsConsumerAccumulateResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsConsumerGetConnectionRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsConsumerGetConnectionResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsConsumerResetOffsetRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsConsumerResetOffsetResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsConsumerStatusRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsConsumerStatusResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsConsumerTimeSpanRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsConsumerTimeSpanResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsDLQMessageGetByIdRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsDLQMessageGetByIdResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsDLQMessagePageQueryByGroupIdRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsDLQMessagePageQueryByGroupIdResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsDLQMessageResendByIdRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsDLQMessageResendByIdResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsGroupConsumerUpdateRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsGroupConsumerUpdateResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsGroupCreateRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsGroupCreateResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsGroupDeleteRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsGroupDeleteResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsGroupListRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsGroupListResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsGroupSubDetailRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsGroupSubDetailResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsInstanceBaseInfoRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsInstanceBaseInfoResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsInstanceCreateRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsInstanceCreateResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsInstanceDeleteRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsInstanceDeleteResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsInstanceInServiceListRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsInstanceInServiceListResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsInstanceUpdateRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsInstanceUpdateResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsMessageDetailRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsMessageDetailResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsMessageGetByKeyRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsMessageGetByKeyResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsMessageGetByMsgIdRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsMessageGetByMsgIdResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsMessagePageQueryByTopicRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsMessagePageQueryByTopicResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsMessagePushRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsMessagePushResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsMessageTraceRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsMessageTraceResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsRegionListResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTopicCreateRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTopicCreateResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTopicDeleteRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTopicDeleteResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTopicListRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTopicListResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTopicStatusRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTopicStatusResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTopicSubDetailRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTopicSubDetailResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTopicUpdateRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTopicUpdateResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTraceGetResultRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTraceGetResultResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTraceQueryByMsgIdRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTraceQueryByMsgIdResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTraceQueryByMsgKeyRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTraceQueryByMsgKeyResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTrendGroupOutputTpsRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTrendGroupOutputTpsResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTrendTopicInputTpsRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\OnsTrendTopicInputTpsResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\OpenOnsServiceResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Ons\V20190214\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Ons\V20190214\Models\UntagResourcesResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Ons extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Ons';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'ap-northeast-2-pop' => 'ons.ap-northeast-1.aliyuncs.com',
            'cn-beijing-finance-1' => 'ons.aliyuncs.com',
            'cn-beijing-finance-pop' => 'ons.aliyuncs.com',
            'cn-beijing-gov-1' => 'ons.aliyuncs.com',
            'cn-beijing-nu16-b01' => 'ons.aliyuncs.com',
            'cn-edge-1' => 'ons.aliyuncs.com',
            'cn-fujian' => 'ons.aliyuncs.com',
            'cn-haidian-cm12-c01' => 'ons.aliyuncs.com',
            'cn-hangzhou-bj-b01' => 'ons.aliyuncs.com',
            'cn-hangzhou-internal-prod-1' => 'ons.aliyuncs.com',
            'cn-hangzhou-internal-test-1' => 'ons.aliyuncs.com',
            'cn-hangzhou-internal-test-2' => 'ons.aliyuncs.com',
            'cn-hangzhou-internal-test-3' => 'ons.aliyuncs.com',
            'cn-hangzhou-test-306' => 'ons.aliyuncs.com',
            'cn-hongkong-finance-pop' => 'ons.aliyuncs.com',
            'cn-qingdao-nebula' => 'ons.aliyuncs.com',
            'cn-shanghai-et15-b01' => 'ons.aliyuncs.com',
            'cn-shanghai-et2-b01' => 'ons.aliyuncs.com',
            'cn-shanghai-inner' => 'ons.aliyuncs.com',
            'cn-shanghai-internal-test-1' => 'ons.aliyuncs.com',
            'cn-shenzhen-inner' => 'ons.aliyuncs.com',
            'cn-shenzhen-st4-d01' => 'ons.aliyuncs.com',
            'cn-shenzhen-su18-b01' => 'ons.aliyuncs.com',
            'cn-wuhan' => 'ons.aliyuncs.com',
            'cn-yushanfang' => 'ons.aliyuncs.com',
            'cn-zhangbei-na61-b01' => 'ons.aliyuncs.com',
            'cn-zhangjiakou-na62-a01' => 'ons.aliyuncs.com',
            'cn-zhengzhou-nebula-1' => 'ons.aliyuncs.com',
            'eu-west-1-oxs' => 'ons.ap-northeast-1.aliyuncs.com',
            'rus-west-1-pop' => 'ons.ap-northeast-1.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('ons', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Queries the tags bound to resources.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management and control operations used to manage and query resources of Alibaba Cloud services. Integrate these operations only into management and control links. Do not rely on OpenAPI operations in core data links for message sending and receiving. Otherwise, risks may occur in the links.</notice>
     * When you call the **ListTagResources** operation, you must specify at least one of the tag key **Tag.N.Key** and the resource ID **ResourceId.N**. You can query all tags of a resource, or query tag values and the resources bound to the tags based on a specified tag key.
     * - If you specify the tag key **Tag.N.Key**, you can query the tag value **Tag.N.Value** and the resource ID **ResourceId.N** bound to the tag.
     * - If you specify the resource ID **ResourceId.N**, you can query all tag information of the specified resource, including the tag key **Tag.N.Key** and the tag value **Tag.N.Value**.
     *
     * @param request - ListTagResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTagResourcesResponse
     *
     * @param ListTagResourcesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListTagResourcesResponse
     */
    public function listTagResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTagResources',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListTagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the tags bound to resources.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management and control operations used to manage and query resources of Alibaba Cloud services. Integrate these operations only into management and control links. Do not rely on OpenAPI operations in core data links for message sending and receiving. Otherwise, risks may occur in the links.</notice>
     * When you call the **ListTagResources** operation, you must specify at least one of the tag key **Tag.N.Key** and the resource ID **ResourceId.N**. You can query all tags of a resource, or query tag values and the resources bound to the tags based on a specified tag key.
     * - If you specify the tag key **Tag.N.Key**, you can query the tag value **Tag.N.Value** and the resource ID **ResourceId.N** bound to the tag.
     * - If you specify the resource ID **ResourceId.N**, you can query all tag information of the specified resource, including the tag key **Tag.N.Key** and the tag value **Tag.N.Value**.
     *
     * @param request - ListTagResourcesRequest
     *
     * @returns ListTagResourcesResponse
     *
     * @param ListTagResourcesRequest $request
     *
     * @return ListTagResourcesResponse
     */
    public function listTagResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listTagResourcesWithOptions($request, $runtime);
    }

    /**
     * Queries the message consumption backlog of a specified group ID, including the current number of backlogged messages and the consumption delay time.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management and control API operations used to manage and query resources of Alibaba Cloud services. Integrate these API operations only into management and control links. Do not rely on OpenAPI operations in the core data links for message sending and receiving. Otherwise, risks may occur in the links. You can query the message consumption backlog when you need to monitor the consumption progress of a group ID in a production environment. This helps you roughly estimate the message consumption and delay. You can query the message consumption backlog of all topics to which the group ID subscribes, as well as the message consumption backlog of each topic.
     *
     * @param request - OnsConsumerAccumulateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsConsumerAccumulateResponse
     *
     * @param OnsConsumerAccumulateRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return OnsConsumerAccumulateResponse
     */
    public function onsConsumerAccumulateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->detail) {
            @$query['Detail'] = $request->detail;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsConsumerAccumulate',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsConsumerAccumulateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the message consumption backlog of a specified group ID, including the current number of backlogged messages and the consumption delay time.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management and control API operations used to manage and query resources of Alibaba Cloud services. Integrate these API operations only into management and control links. Do not rely on OpenAPI operations in the core data links for message sending and receiving. Otherwise, risks may occur in the links. You can query the message consumption backlog when you need to monitor the consumption progress of a group ID in a production environment. This helps you roughly estimate the message consumption and delay. You can query the message consumption backlog of all topics to which the group ID subscribes, as well as the message consumption backlog of each topic.
     *
     * @param request - OnsConsumerAccumulateRequest
     *
     * @returns OnsConsumerAccumulateResponse
     *
     * @param OnsConsumerAccumulateRequest $request
     *
     * @return OnsConsumerAccumulateResponse
     */
    public function onsConsumerAccumulate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsConsumerAccumulateWithOptions($request, $runtime);
    }

    /**
     * Queries the connection status of current clients under a specified group ID.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI operations are management API operations used to manage and query resources of Alibaba Cloud services. Integrate these operations only into management links. Do not rely on OpenAPI operations in the core data link for message sending and receiving. Otherwise, risks may occur in the link.
     * This operation is typically used to obtain the connection information of clients under a specified group ID when consumption exceptions occur. You can view the consumer status to preliminarily diagnose the cause.
     *
     * @param request - OnsConsumerGetConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsConsumerGetConnectionResponse
     *
     * @param OnsConsumerGetConnectionRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return OnsConsumerGetConnectionResponse
     */
    public function onsConsumerGetConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsConsumerGetConnection',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsConsumerGetConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the connection status of current clients under a specified group ID.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI operations are management API operations used to manage and query resources of Alibaba Cloud services. Integrate these operations only into management links. Do not rely on OpenAPI operations in the core data link for message sending and receiving. Otherwise, risks may occur in the link.
     * This operation is typically used to obtain the connection information of clients under a specified group ID when consumption exceptions occur. You can view the consumer status to preliminarily diagnose the cause.
     *
     * @param request - OnsConsumerGetConnectionRequest
     *
     * @returns OnsConsumerGetConnectionResponse
     *
     * @param OnsConsumerGetConnectionRequest $request
     *
     * @return OnsConsumerGetConnectionResponse
     */
    public function onsConsumerGetConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsConsumerGetConnectionWithOptions($request, $runtime);
    }

    /**
     * Resets the consumption offset of a specified group ID to a specified timestamp.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI operations are management APIs used to manage and query resources of Alibaba Cloud services. We recommend that you integrate them only into management workflows. Do not rely on OpenAPI operations in core data workflows for message sending and receiving. Otherwise, risks may occur in the workflows.</notice>
     * This operation is typically used to clear accumulated messages or trace back consumption. The following two clearing methods are available:
     * - Clear all messages.
     * - Reset the consumption offset to a specified time.
     *
     * @param request - OnsConsumerResetOffsetRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsConsumerResetOffsetResponse
     *
     * @param OnsConsumerResetOffsetRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return OnsConsumerResetOffsetResponse
     */
    public function onsConsumerResetOffsetWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resetTimestamp) {
            @$query['ResetTimestamp'] = $request->resetTimestamp;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsConsumerResetOffset',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsConsumerResetOffsetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resets the consumption offset of a specified group ID to a specified timestamp.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI operations are management APIs used to manage and query resources of Alibaba Cloud services. We recommend that you integrate them only into management workflows. Do not rely on OpenAPI operations in core data workflows for message sending and receiving. Otherwise, risks may occur in the workflows.</notice>
     * This operation is typically used to clear accumulated messages or trace back consumption. The following two clearing methods are available:
     * - Clear all messages.
     * - Reset the consumption offset to a specified time.
     *
     * @param request - OnsConsumerResetOffsetRequest
     *
     * @returns OnsConsumerResetOffsetResponse
     *
     * @param OnsConsumerResetOffsetRequest $request
     *
     * @return OnsConsumerResetOffsetResponse
     */
    public function onsConsumerResetOffset($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsConsumerResetOffsetWithOptions($request, $runtime);
    }

    /**
     * Queries the detailed status data of a specified group ID, including subscription consistency check, consumption TPS statistics, load balancing status, and consumer connections.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management and control API operations used to manage and query resources of Alibaba Cloud services. Integrate these API operations only into management and control links. Do not rely on OpenAPI operations in core data links for message sending and receiving. Otherwise, risks may occur in the links.</notice>
     * - This operation is typically used to troubleshoot consumption exceptions after a rough check of message accumulation and client online status. You can use the returned results to check whether the subscription relationships of the specified group ID are consistent, whether load balancing is normal, and obtain the Jstack information of online clients.
     * - This operation calls a large number of backend API operations to aggregate data. Therefore, the query speed is slow. Do not call this operation frequently.
     *
     * @param request - OnsConsumerStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsConsumerStatusResponse
     *
     * @param OnsConsumerStatusRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return OnsConsumerStatusResponse
     */
    public function onsConsumerStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->detail) {
            @$query['Detail'] = $request->detail;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->needJstack) {
            @$query['NeedJstack'] = $request->needJstack;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsConsumerStatus',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsConsumerStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the detailed status data of a specified group ID, including subscription consistency check, consumption TPS statistics, load balancing status, and consumer connections.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management and control API operations used to manage and query resources of Alibaba Cloud services. Integrate these API operations only into management and control links. Do not rely on OpenAPI operations in core data links for message sending and receiving. Otherwise, risks may occur in the links.</notice>
     * - This operation is typically used to troubleshoot consumption exceptions after a rough check of message accumulation and client online status. You can use the returned results to check whether the subscription relationships of the specified group ID are consistent, whether load balancing is normal, and obtain the Jstack information of online clients.
     * - This operation calls a large number of backend API operations to aggregate data. Therefore, the query speed is slow. Do not call this operation frequently.
     *
     * @param request - OnsConsumerStatusRequest
     *
     * @returns OnsConsumerStatusResponse
     *
     * @param OnsConsumerStatusRequest $request
     *
     * @return OnsConsumerStatusResponse
     */
    public function onsConsumerStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsConsumerStatusWithOptions($request, $runtime);
    }

    /**
     * Queries the resettable time range of a topic, which is the production time of the earliest and latest messages stored in the topic.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI operations are management and control APIs used to manage and query resources of Alibaba Cloud services. Integrate them only into management and control workflows. Do not rely on OpenAPI operations in the core data link for message sending and receiving. Otherwise, risks may occur in the workflows.
     * You can call this operation to query the time when the earliest and latest messages of a topic are stored on the current server, and the time when the consumer last consumed messages. This operation is generally used to display an overview of the consumption progress and is used together with the **OnsConsumerAccumulate** operation.
     *
     * @param request - OnsConsumerTimeSpanRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsConsumerTimeSpanResponse
     *
     * @param OnsConsumerTimeSpanRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return OnsConsumerTimeSpanResponse
     */
    public function onsConsumerTimeSpanWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsConsumerTimeSpan',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsConsumerTimeSpanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the resettable time range of a topic, which is the production time of the earliest and latest messages stored in the topic.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI operations are management and control APIs used to manage and query resources of Alibaba Cloud services. Integrate them only into management and control workflows. Do not rely on OpenAPI operations in the core data link for message sending and receiving. Otherwise, risks may occur in the workflows.
     * You can call this operation to query the time when the earliest and latest messages of a topic are stored on the current server, and the time when the consumer last consumed messages. This operation is generally used to display an overview of the consumption progress and is used together with the **OnsConsumerAccumulate** operation.
     *
     * @param request - OnsConsumerTimeSpanRequest
     *
     * @returns OnsConsumerTimeSpanResponse
     *
     * @param OnsConsumerTimeSpanRequest $request
     *
     * @return OnsConsumerTimeSpanResponse
     */
    public function onsConsumerTimeSpan($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsConsumerTimeSpanWithOptions($request, $runtime);
    }

    /**
     * Queries a specified dead-letter message by message ID, including the storage time, message body, key, and tag.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management API operations used to manage and query resources of Alibaba Cloud services. Integrate these operations only into the management link. Do not rely on OpenAPI operations in the core data link for sending and receiving messages. Otherwise, risks may occur in the link.
     * Querying a dead-letter message by message ID is an exact query. You can obtain the message ID required for the query from the SendResult returned after a message is successfully sent, or from a batch query operation. The queried information includes property fields of the dead-letter message, such as the storage time, message body, key, and tag.
     *
     * @param request - OnsDLQMessageGetByIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsDLQMessageGetByIdResponse
     *
     * @param OnsDLQMessageGetByIdRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return OnsDLQMessageGetByIdResponse
     */
    public function onsDLQMessageGetByIdWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->msgId) {
            @$query['MsgId'] = $request->msgId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsDLQMessageGetById',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsDLQMessageGetByIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a specified dead-letter message by message ID, including the storage time, message body, key, and tag.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management API operations used to manage and query resources of Alibaba Cloud services. Integrate these operations only into the management link. Do not rely on OpenAPI operations in the core data link for sending and receiving messages. Otherwise, risks may occur in the link.
     * Querying a dead-letter message by message ID is an exact query. You can obtain the message ID required for the query from the SendResult returned after a message is successfully sent, or from a batch query operation. The queried information includes property fields of the dead-letter message, such as the storage time, message body, key, and tag.
     *
     * @param request - OnsDLQMessageGetByIdRequest
     *
     * @returns OnsDLQMessageGetByIdResponse
     *
     * @param OnsDLQMessageGetByIdRequest $request
     *
     * @return OnsDLQMessageGetByIdResponse
     */
    public function onsDLQMessageGetById($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsDLQMessageGetByIdWithOptions($request, $runtime);
    }

    /**
     * Queries all dead-letter messages that exist in memory within a specified consumer group during a specified time period by using paging.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management API operations used to manage and query resources of Alibaba Cloud services. We recommend that you integrate these operations only into management workflows. Do not rely on OpenAPI operations in the core data link for message sending and receiving. Otherwise, risks may occur in the workflows.
     * - Querying dead-letter messages by consumer group ID is a range query. Paged query results are displayed to the caller in a paginated manner. This method is applicable only to scenarios where no message ID is specified as a search condition.
     * - When you query dead-letter messages by consumer group ID, minimize paged query time range. Otherwise, too many messages may be matched, which makes troubleshooting difficult. The call procedure is as follows:
     *     1. Specify the consumer group ID, start time, end time, and number of messages per page to perform a paginated query. If messages exist, the messages on the first page, total number of pages, and query task ID are returned by default.
     *     2. Use paged query task ID returned in the result to retrieve subsequent messages. When you retrieve subsequent messages, specify paged query task ID and the current page number. The start time, end time, and number of messages per page that you specify do not take effect. The parameter values specified in the first query are used by default.
     *
     * @param request - OnsDLQMessagePageQueryByGroupIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsDLQMessagePageQueryByGroupIdResponse
     *
     * @param OnsDLQMessagePageQueryByGroupIdRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return OnsDLQMessagePageQueryByGroupIdResponse
     */
    public function onsDLQMessagePageQueryByGroupIdWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->beginTime) {
            @$query['BeginTime'] = $request->beginTime;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsDLQMessagePageQueryByGroupId',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsDLQMessagePageQueryByGroupIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries all dead-letter messages that exist in memory within a specified consumer group during a specified time period by using paging.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management API operations used to manage and query resources of Alibaba Cloud services. We recommend that you integrate these operations only into management workflows. Do not rely on OpenAPI operations in the core data link for message sending and receiving. Otherwise, risks may occur in the workflows.
     * - Querying dead-letter messages by consumer group ID is a range query. Paged query results are displayed to the caller in a paginated manner. This method is applicable only to scenarios where no message ID is specified as a search condition.
     * - When you query dead-letter messages by consumer group ID, minimize paged query time range. Otherwise, too many messages may be matched, which makes troubleshooting difficult. The call procedure is as follows:
     *     1. Specify the consumer group ID, start time, end time, and number of messages per page to perform a paginated query. If messages exist, the messages on the first page, total number of pages, and query task ID are returned by default.
     *     2. Use paged query task ID returned in the result to retrieve subsequent messages. When you retrieve subsequent messages, specify paged query task ID and the current page number. The start time, end time, and number of messages per page that you specify do not take effect. The parameter values specified in the first query are used by default.
     *
     * @param request - OnsDLQMessagePageQueryByGroupIdRequest
     *
     * @returns OnsDLQMessagePageQueryByGroupIdResponse
     *
     * @param OnsDLQMessagePageQueryByGroupIdRequest $request
     *
     * @return OnsDLQMessagePageQueryByGroupIdResponse
     */
    public function onsDLQMessagePageQueryByGroupId($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsDLQMessagePageQueryByGroupIdWithOptions($request, $runtime);
    }

    /**
     * Resends a dead-letter message with a specified message ID so that the message can be consumed again by a consumer.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management API operations used to manage and query resources of Alibaba Cloud services. Integrate these API operations only into management workflows. Do not rely on OpenAPI operations in core data flows for message sending and receiving. Otherwise, risks may occur in the flows.
     * - A dead-letter message has reached the maximum retry limit. If the message fails to be consumed again after it is resent, the number of messages with the same message ID in the dead-letter queue will increase by one. You can view the result on the query page of the dead-letter queue in the console or through a management API operation. You can determine the number of consecutive consumption failures after resending based on the number of occurrences of messages with the same message ID.
     * - A dead-letter message is a message that still fails to be consumed even after retries. This usually indicates that an issue may exist in the consumption logic. Therefore, identify the cause of multiple consumption failures before you invoke this operation to resend the message.
     * - Currently, ApsaraMQ for RocketMQ does not manage the status of dead-letter message resending. Messages that are successfully consumed after being resent are not removed from the dead-letter queue. You must manage and determine whether a message needs to be resent. Avoid unnecessary resending to prevent duplicate consumption.
     *
     * @param request - OnsDLQMessageResendByIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsDLQMessageResendByIdResponse
     *
     * @param OnsDLQMessageResendByIdRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return OnsDLQMessageResendByIdResponse
     */
    public function onsDLQMessageResendByIdWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->msgId) {
            @$query['MsgId'] = $request->msgId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsDLQMessageResendById',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsDLQMessageResendByIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resends a dead-letter message with a specified message ID so that the message can be consumed again by a consumer.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management API operations used to manage and query resources of Alibaba Cloud services. Integrate these API operations only into management workflows. Do not rely on OpenAPI operations in core data flows for message sending and receiving. Otherwise, risks may occur in the flows.
     * - A dead-letter message has reached the maximum retry limit. If the message fails to be consumed again after it is resent, the number of messages with the same message ID in the dead-letter queue will increase by one. You can view the result on the query page of the dead-letter queue in the console or through a management API operation. You can determine the number of consecutive consumption failures after resending based on the number of occurrences of messages with the same message ID.
     * - A dead-letter message is a message that still fails to be consumed even after retries. This usually indicates that an issue may exist in the consumption logic. Therefore, identify the cause of multiple consumption failures before you invoke this operation to resend the message.
     * - Currently, ApsaraMQ for RocketMQ does not manage the status of dead-letter message resending. Messages that are successfully consumed after being resent are not removed from the dead-letter queue. You must manage and determine whether a message needs to be resent. Avoid unnecessary resending to prevent duplicate consumption.
     *
     * @param request - OnsDLQMessageResendByIdRequest
     *
     * @returns OnsDLQMessageResendByIdResponse
     *
     * @param OnsDLQMessageResendByIdRequest $request
     *
     * @return OnsDLQMessageResendByIdResponse
     */
    public function onsDLQMessageResendById($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsDLQMessageResendByIdWithOptions($request, $runtime);
    }

    /**
     * Configures the message read permissions for the consumer cluster associated with a specified group ID. This operation is typically used to prohibit a specific group ID from reading messages.
     *
     * @remarks
     * <notice>The OpenAPI operations provided by Alibaba Cloud are management APIs used to manage and query resources of Alibaba Cloud services. Integrate these APIs only into management and control links. Do not rely on OpenAPI operations in the core data link for sending and receiving messages. Otherwise, risks may occur in the link.</notice>
     *
     * @param request - OnsGroupConsumerUpdateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsGroupConsumerUpdateResponse
     *
     * @param OnsGroupConsumerUpdateRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return OnsGroupConsumerUpdateResponse
     */
    public function onsGroupConsumerUpdateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->readEnable) {
            @$query['ReadEnable'] = $request->readEnable;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsGroupConsumerUpdate',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsGroupConsumerUpdateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures the message read permissions for the consumer cluster associated with a specified group ID. This operation is typically used to prohibit a specific group ID from reading messages.
     *
     * @remarks
     * <notice>The OpenAPI operations provided by Alibaba Cloud are management APIs used to manage and query resources of Alibaba Cloud services. Integrate these APIs only into management and control links. Do not rely on OpenAPI operations in the core data link for sending and receiving messages. Otherwise, risks may occur in the link.</notice>
     *
     * @param request - OnsGroupConsumerUpdateRequest
     *
     * @returns OnsGroupConsumerUpdateResponse
     *
     * @param OnsGroupConsumerUpdateRequest $request
     *
     * @return OnsGroupConsumerUpdateResponse
     */
    public function onsGroupConsumerUpdate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsGroupConsumerUpdateWithOptions($request, $runtime);
    }

    /**
     * Creates a client group ID.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI is a management API. You can use it to manage and query Alibaba Cloud service resources. Integrate this API for management purposes only. Do not use this API for core data links to send and receive messages because this can introduce security threats.This operation is typically used to create a new group for deploying new applications or implementing business logic.
     *
     * @param request - OnsGroupCreateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsGroupCreateResponse
     *
     * @param OnsGroupCreateRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return OnsGroupCreateResponse
     */
    public function onsGroupCreateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->groupType) {
            @$query['GroupType'] = $request->groupType;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsGroupCreate',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsGroupCreateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a client group ID.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI is a management API. You can use it to manage and query Alibaba Cloud service resources. Integrate this API for management purposes only. Do not use this API for core data links to send and receive messages because this can introduce security threats.This operation is typically used to create a new group for deploying new applications or implementing business logic.
     *
     * @param request - OnsGroupCreateRequest
     *
     * @returns OnsGroupCreateResponse
     *
     * @param OnsGroupCreateRequest $request
     *
     * @return OnsGroupCreateResponse
     */
    public function onsGroupCreate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsGroupCreateWithOptions($request, $runtime);
    }

    /**
     * Deletes a group.
     *
     * @remarks
     * >Notice:
     * - Alibaba Cloud OpenAPI operations are management APIs used to manage and query resources of Alibaba Cloud services. Integrate them only into management and control workflows. Do not use OpenAPI operations in the core data link for message sending and receiving. Otherwise, the data link may be exposed to risks.
     * - After a group is deleted, consumer instances identified by the group ID immediately stop accepting messages. Invoke this operation with caution.
     * This operation is typically used in resource revocation scenarios such as taking applications offline. When a group is deleted, the system performs resource revocation in the background, which is a slow process. Therefore, do not recreate the group immediately after deletion. If the deletion fails, handle the fault based on the error code.
     *
     * @param request - OnsGroupDeleteRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsGroupDeleteResponse
     *
     * @param OnsGroupDeleteRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return OnsGroupDeleteResponse
     */
    public function onsGroupDeleteWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsGroupDelete',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsGroupDeleteResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a group.
     *
     * @remarks
     * >Notice:
     * - Alibaba Cloud OpenAPI operations are management APIs used to manage and query resources of Alibaba Cloud services. Integrate them only into management and control workflows. Do not use OpenAPI operations in the core data link for message sending and receiving. Otherwise, the data link may be exposed to risks.
     * - After a group is deleted, consumer instances identified by the group ID immediately stop accepting messages. Invoke this operation with caution.
     * This operation is typically used in resource revocation scenarios such as taking applications offline. When a group is deleted, the system performs resource revocation in the background, which is a slow process. Therefore, do not recreate the group immediately after deletion. If the deletion fails, handle the fault based on the error code.
     *
     * @param request - OnsGroupDeleteRequest
     *
     * @returns OnsGroupDeleteResponse
     *
     * @param OnsGroupDeleteRequest $request
     *
     * @return OnsGroupDeleteResponse
     */
    public function onsGroupDelete($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsGroupDeleteWithOptions($request, $runtime);
    }

    /**
     * Queries the information of all group IDs in a specified instance.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management API operations used to manage and query resources of Alibaba Cloud services. We recommend that you integrate these operations only into management workflows. Do not rely on OpenAPI operations in core data links for message sending and receiving. Otherwise, risks may occur in the workflows.
     *
     * @param request - OnsGroupListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsGroupListResponse
     *
     * @param OnsGroupListRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return OnsGroupListResponse
     */
    public function onsGroupListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->groupType) {
            @$query['GroupType'] = $request->groupType;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsGroupList',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsGroupListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information of all group IDs in a specified instance.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management API operations used to manage and query resources of Alibaba Cloud services. We recommend that you integrate these operations only into management workflows. Do not rely on OpenAPI operations in core data links for message sending and receiving. Otherwise, risks may occur in the workflows.
     *
     * @param request - OnsGroupListRequest
     *
     * @returns OnsGroupListResponse
     *
     * @param OnsGroupListRequest $request
     *
     * @return OnsGroupListResponse
     */
    public function onsGroupList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsGroupListWithOptions($request, $runtime);
    }

    /**
     * Queries the topics subscribed to by a group. If the consumer instances corresponding to the group ID are offline, no data is returned.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management and control APIs used to manage and query resources of Alibaba Cloud services. Integrate these APIs only into management and control workflows. Do not rely on OpenAPI operations in the core data link for message sending and receiving. Otherwise, risks may be introduced to the workflows.
     *
     * @param request - OnsGroupSubDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsGroupSubDetailResponse
     *
     * @param OnsGroupSubDetailRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return OnsGroupSubDetailResponse
     */
    public function onsGroupSubDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsGroupSubDetail',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsGroupSubDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the topics subscribed to by a group. If the consumer instances corresponding to the group ID are offline, no data is returned.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management and control APIs used to manage and query resources of Alibaba Cloud services. Integrate these APIs only into management and control workflows. Do not rely on OpenAPI operations in the core data link for message sending and receiving. Otherwise, risks may be introduced to the workflows.
     *
     * @param request - OnsGroupSubDetailRequest
     *
     * @returns OnsGroupSubDetailResponse
     *
     * @param OnsGroupSubDetailRequest $request
     *
     * @return OnsGroupSubDetailResponse
     */
    public function onsGroupSubDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsGroupSubDetailWithOptions($request, $runtime);
    }

    /**
     * Queries the basic information and endpoints for sending and receiving messages of an instance.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management API operations used to manage and query resources of Alibaba Cloud services. Integrate these operations only into management workflows. Do not rely on OpenAPI operations in the core data link for sending and receiving messages. Otherwise, risks may occur in the workflows.</notice>
     * Clients must connect to ApsaraMQ for RocketMQ through endpoints to send and receive messages. You can invoke this operation to query the endpoints of an instance.
     *
     * @param request - OnsInstanceBaseInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsInstanceBaseInfoResponse
     *
     * @param OnsInstanceBaseInfoRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return OnsInstanceBaseInfoResponse
     */
    public function onsInstanceBaseInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsInstanceBaseInfo',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsInstanceBaseInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the basic information and endpoints for sending and receiving messages of an instance.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management API operations used to manage and query resources of Alibaba Cloud services. Integrate these operations only into management workflows. Do not rely on OpenAPI operations in the core data link for sending and receiving messages. Otherwise, risks may occur in the workflows.</notice>
     * Clients must connect to ApsaraMQ for RocketMQ through endpoints to send and receive messages. You can invoke this operation to query the endpoints of an instance.
     *
     * @param request - OnsInstanceBaseInfoRequest
     *
     * @returns OnsInstanceBaseInfoResponse
     *
     * @param OnsInstanceBaseInfoRequest $request
     *
     * @return OnsInstanceBaseInfoResponse
     */
    public function onsInstanceBaseInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsInstanceBaseInfoWithOptions($request, $runtime);
    }

    /**
     * Call the OnsInstanceCreate operation to create an instance.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI is a management API. You can use it to manage and query Alibaba Cloud service resources. Integrate OpenAPI for management purposes only. Do not use OpenAPI for core data links that send and receive messages because this can introduce security threats to your data links. An instance is a virtual machine resource for ApsaraMQ for RocketMQ that stores topic and group information. This operation is typically used to create a service resource when you publish a new service.
     * This operation supports only the creation of standard instances. It does not support Platinum instances. The ApsaraMQ for RocketMQ console supports the creation of both standard and Platinum instances. For more information, see [Instance management](https://help.aliyun.com/document_detail/200153.html).
     *
     * @param request - OnsInstanceCreateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsInstanceCreateResponse
     *
     * @param OnsInstanceCreateRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return OnsInstanceCreateResponse
     */
    public function onsInstanceCreateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsInstanceCreate',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsInstanceCreateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Call the OnsInstanceCreate operation to create an instance.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI is a management API. You can use it to manage and query Alibaba Cloud service resources. Integrate OpenAPI for management purposes only. Do not use OpenAPI for core data links that send and receive messages because this can introduce security threats to your data links. An instance is a virtual machine resource for ApsaraMQ for RocketMQ that stores topic and group information. This operation is typically used to create a service resource when you publish a new service.
     * This operation supports only the creation of standard instances. It does not support Platinum instances. The ApsaraMQ for RocketMQ console supports the creation of both standard and Platinum instances. For more information, see [Instance management](https://help.aliyun.com/document_detail/200153.html).
     *
     * @param request - OnsInstanceCreateRequest
     *
     * @returns OnsInstanceCreateResponse
     *
     * @param OnsInstanceCreateRequest $request
     *
     * @return OnsInstanceCreateResponse
     */
    public function onsInstanceCreate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsInstanceCreateWithOptions($request, $runtime);
    }

    /**
     * Call the OnsInstanceDelete operation to delete an ApsaraMQ for RocketMQ instance.
     *
     * @remarks
     * >Notice:
     * The OpenAPI provided by Alibaba Cloud is a management API. Use this API only to manage and query resources of Alibaba Cloud services. Do not use OpenAPI for core data links that send and receive messages because this can pose a threat to your data links.
     * - This operation is typically used to revoke resources when you unpublish an application. You can delete an instance only if it does not contain any topics or groups.
     * - After an instance is deleted, it cannot be recovered. Call this operation with caution.
     *
     * @param request - OnsInstanceDeleteRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsInstanceDeleteResponse
     *
     * @param OnsInstanceDeleteRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return OnsInstanceDeleteResponse
     */
    public function onsInstanceDeleteWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsInstanceDelete',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsInstanceDeleteResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Call the OnsInstanceDelete operation to delete an ApsaraMQ for RocketMQ instance.
     *
     * @remarks
     * >Notice:
     * The OpenAPI provided by Alibaba Cloud is a management API. Use this API only to manage and query resources of Alibaba Cloud services. Do not use OpenAPI for core data links that send and receive messages because this can pose a threat to your data links.
     * - This operation is typically used to revoke resources when you unpublish an application. You can delete an instance only if it does not contain any topics or groups.
     * - After an instance is deleted, it cannot be recovered. Call this operation with caution.
     *
     * @param request - OnsInstanceDeleteRequest
     *
     * @returns OnsInstanceDeleteResponse
     *
     * @param OnsInstanceDeleteRequest $request
     *
     * @return OnsInstanceDeleteResponse
     */
    public function onsInstanceDelete($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsInstanceDeleteWithOptions($request, $runtime);
    }

    /**
     * Queries the information about all ApsaraMQ for RocketMQ 4.x instances in a specified region for the current account.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management APIs used to manage and query resources of Alibaba Cloud services. Integrate these APIs only into management workflows. Do not rely on OpenAPI operations in the core data link for message sending and receiving. Otherwise, risks may occur in the link.
     *
     * @param request - OnsInstanceInServiceListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsInstanceInServiceListResponse
     *
     * @param OnsInstanceInServiceListRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return OnsInstanceInServiceListResponse
     */
    public function onsInstanceInServiceListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->needResourceInfo) {
            @$query['NeedResourceInfo'] = $request->needResourceInfo;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsInstanceInServiceList',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsInstanceInServiceListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information about all ApsaraMQ for RocketMQ 4.x instances in a specified region for the current account.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management APIs used to manage and query resources of Alibaba Cloud services. Integrate these APIs only into management workflows. Do not rely on OpenAPI operations in the core data link for message sending and receiving. Otherwise, risks may occur in the link.
     *
     * @param request - OnsInstanceInServiceListRequest
     *
     * @returns OnsInstanceInServiceListResponse
     *
     * @param OnsInstanceInServiceListRequest $request
     *
     * @return OnsInstanceInServiceListResponse
     */
    public function onsInstanceInServiceList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsInstanceInServiceListWithOptions($request, $runtime);
    }

    /**
     * You can call the OnsInstanceUpdate operation to update the name and description of an instance.
     *
     * @remarks
     * >Notice:
     * The OpenAPI provided by Alibaba Cloud is a management API. You can use this API to manage and query resources for Alibaba Cloud services. Integrate OpenAPI for management purposes only. Do not use OpenAPI for core data links that send or receive messages. This helps prevent potential threats to your data links.
     *
     * @param request - OnsInstanceUpdateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsInstanceUpdateResponse
     *
     * @param OnsInstanceUpdateRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return OnsInstanceUpdateResponse
     */
    public function onsInstanceUpdateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsInstanceUpdate',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsInstanceUpdateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * You can call the OnsInstanceUpdate operation to update the name and description of an instance.
     *
     * @remarks
     * >Notice:
     * The OpenAPI provided by Alibaba Cloud is a management API. You can use this API to manage and query resources for Alibaba Cloud services. Integrate OpenAPI for management purposes only. Do not use OpenAPI for core data links that send or receive messages. This helps prevent potential threats to your data links.
     *
     * @param request - OnsInstanceUpdateRequest
     *
     * @returns OnsInstanceUpdateResponse
     *
     * @param OnsInstanceUpdateRequest $request
     *
     * @return OnsInstanceUpdateResponse
     */
    public function onsInstanceUpdate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsInstanceUpdateWithOptions($request, $runtime);
    }

    /**
     * You can call OnsMessageDetail to query the details of a specific message.
     *
     * @remarks
     * >Notice:
     * Alibaba Cloud OpenAPI is a control-plane API. You can use it to manage and query Alibaba Cloud service resources. Do not use OpenAPI for core data links that send and receive messages because this can create threats to your data links.
     *
     * @param request - OnsMessageDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsMessageDetailResponse
     *
     * @param OnsMessageDetailRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return OnsMessageDetailResponse
     */
    public function onsMessageDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsMessageDetail',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsMessageDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * You can call OnsMessageDetail to query the details of a specific message.
     *
     * @remarks
     * >Notice:
     * Alibaba Cloud OpenAPI is a control-plane API. You can use it to manage and query Alibaba Cloud service resources. Do not use OpenAPI for core data links that send and receive messages because this can create threats to your data links.
     *
     * @param request - OnsMessageDetailRequest
     *
     * @returns OnsMessageDetailResponse
     *
     * @param OnsMessageDetailRequest $request
     *
     * @return OnsMessageDetailResponse
     */
    public function onsMessageDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsMessageDetailWithOptions($request, $runtime);
    }

    /**
     * Performs a fuzzy query for a list of messages based on a topic and a message key.
     *
     * @remarks
     * >Notice:
     * The OpenAPI provided by Alibaba Cloud is a management API. You can use it to manage and query resources of Alibaba Cloud services. We recommend that you integrate this API only into management data links. Do not use this API for core data links that send and receive messages. This can introduce security threats to your data links.
     * - This operation performs a fuzzy query for messages based on a message key. Because a message key is not always unique, the query may return multiple messages.
     * - You can use this operation when you cannot obtain a message ID. In this scenario, follow these steps:
     *   1. Call this operation to perform a fuzzy query and obtain a list of message IDs.
     *   2. Call the **OnsMessageGetByMsgId** operation to perform a term query. For more information about the **OnsMessageGetByMsgId** operation, see [OnsMessageGetByMsgId](https://help.aliyun.com/document_detail/29607.html).
     *
     * @param request - OnsMessageGetByKeyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsMessageGetByKeyResponse
     *
     * @param OnsMessageGetByKeyRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return OnsMessageGetByKeyResponse
     */
    public function onsMessageGetByKeyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->key) {
            @$query['Key'] = $request->key;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsMessageGetByKey',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsMessageGetByKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a fuzzy query for a list of messages based on a topic and a message key.
     *
     * @remarks
     * >Notice:
     * The OpenAPI provided by Alibaba Cloud is a management API. You can use it to manage and query resources of Alibaba Cloud services. We recommend that you integrate this API only into management data links. Do not use this API for core data links that send and receive messages. This can introduce security threats to your data links.
     * - This operation performs a fuzzy query for messages based on a message key. Because a message key is not always unique, the query may return multiple messages.
     * - You can use this operation when you cannot obtain a message ID. In this scenario, follow these steps:
     *   1. Call this operation to perform a fuzzy query and obtain a list of message IDs.
     *   2. Call the **OnsMessageGetByMsgId** operation to perform a term query. For more information about the **OnsMessageGetByMsgId** operation, see [OnsMessageGetByMsgId](https://help.aliyun.com/document_detail/29607.html).
     *
     * @param request - OnsMessageGetByKeyRequest
     *
     * @returns OnsMessageGetByKeyResponse
     *
     * @param OnsMessageGetByKeyRequest $request
     *
     * @return OnsMessageGetByKeyResponse
     */
    public function onsMessageGetByKey($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsMessageGetByKeyWithOptions($request, $runtime);
    }

    /**
     * Queries the information about a message by specifying the message ID and determines whether the message has been consumed.
     *
     * @remarks
     * > API operations provided by Alibaba Cloud are used to manage and query resources of Alibaba Cloud services. We recommend that you integrate these API operations only in management systems. Do not use these API operations in the core system of messaging services. Otherwise, system risks may occur.
     * *   If a message is not consumed as expected, you can call this operation to query the information about the message for troubleshooting.
     * *   This operation uses the exact match method to query a message based on the message ID. You can obtain the message ID from the SendResult parameter that is returned after the message is sent. You must store the returned information after each message is sent. The queried information about a message includes the point in time when the message was sent, the broker on which the message is stored, and the attributes of the message such as the message key and tag.
     *
     * @param request - OnsMessageGetByMsgIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsMessageGetByMsgIdResponse
     *
     * @param OnsMessageGetByMsgIdRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return OnsMessageGetByMsgIdResponse
     */
    public function onsMessageGetByMsgIdWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->msgId) {
            @$query['MsgId'] = $request->msgId;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsMessageGetByMsgId',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsMessageGetByMsgIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information about a message by specifying the message ID and determines whether the message has been consumed.
     *
     * @remarks
     * > API operations provided by Alibaba Cloud are used to manage and query resources of Alibaba Cloud services. We recommend that you integrate these API operations only in management systems. Do not use these API operations in the core system of messaging services. Otherwise, system risks may occur.
     * *   If a message is not consumed as expected, you can call this operation to query the information about the message for troubleshooting.
     * *   This operation uses the exact match method to query a message based on the message ID. You can obtain the message ID from the SendResult parameter that is returned after the message is sent. You must store the returned information after each message is sent. The queried information about a message includes the point in time when the message was sent, the broker on which the message is stored, and the attributes of the message such as the message key and tag.
     *
     * @param request - OnsMessageGetByMsgIdRequest
     *
     * @returns OnsMessageGetByMsgIdResponse
     *
     * @param OnsMessageGetByMsgIdRequest $request
     *
     * @return OnsMessageGetByMsgIdResponse
     */
    public function onsMessageGetByMsgId($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsMessageGetByMsgIdWithOptions($request, $runtime);
    }

    /**
     * Queries all messages that are stored in a specified topic within a specified time range by page.
     *
     * @remarks
     * > API operations provided by Alibaba Cloud are used to manage and query resources of Alibaba Cloud services. We recommend that you integrate these API operations only in management systems. Do not use these API operations in the core system of messaging services. Otherwise, system risks may occur.
     * *   If you do not know the ID or key of a message that you want to query, you can call this operation to query all messages that are stored in the topic within a specified time range. The results are displayed by page.
     * *   We recommend that you specify a short time range to query messages. If you specify a long time range, a large number of messages are returned. In this case, you cannot find the message that you want to query in an efficient manner. You can perform the following steps to query messages:
     *     1.  Perform a paged query by specifying the topic, start time, end time, and number of entries to return on each page. If the topic contains messages, the information about the messages on the first page, total number of pages, and task ID are returned by default.
     *     2.  Specify the task ID and a page number to call this operation again to query the messages on the specified page. The BeginTime, EndTime, and PageSize parameters do not take effect. By default, the system uses the values of these parameters that you specified in the request when you created the specified query task.
     *
     * @param request - OnsMessagePageQueryByTopicRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsMessagePageQueryByTopicResponse
     *
     * @param OnsMessagePageQueryByTopicRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return OnsMessagePageQueryByTopicResponse
     */
    public function onsMessagePageQueryByTopicWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->beginTime) {
            @$query['BeginTime'] = $request->beginTime;
        }

        if (null !== $request->currentPage) {
            @$query['CurrentPage'] = $request->currentPage;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsMessagePageQueryByTopic',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsMessagePageQueryByTopicResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries all messages that are stored in a specified topic within a specified time range by page.
     *
     * @remarks
     * > API operations provided by Alibaba Cloud are used to manage and query resources of Alibaba Cloud services. We recommend that you integrate these API operations only in management systems. Do not use these API operations in the core system of messaging services. Otherwise, system risks may occur.
     * *   If you do not know the ID or key of a message that you want to query, you can call this operation to query all messages that are stored in the topic within a specified time range. The results are displayed by page.
     * *   We recommend that you specify a short time range to query messages. If you specify a long time range, a large number of messages are returned. In this case, you cannot find the message that you want to query in an efficient manner. You can perform the following steps to query messages:
     *     1.  Perform a paged query by specifying the topic, start time, end time, and number of entries to return on each page. If the topic contains messages, the information about the messages on the first page, total number of pages, and task ID are returned by default.
     *     2.  Specify the task ID and a page number to call this operation again to query the messages on the specified page. The BeginTime, EndTime, and PageSize parameters do not take effect. By default, the system uses the values of these parameters that you specified in the request when you created the specified query task.
     *
     * @param request - OnsMessagePageQueryByTopicRequest
     *
     * @returns OnsMessagePageQueryByTopicResponse
     *
     * @param OnsMessagePageQueryByTopicRequest $request
     *
     * @return OnsMessagePageQueryByTopicResponse
     */
    public function onsMessagePageQueryByTopic($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsMessagePageQueryByTopicWithOptions($request, $runtime);
    }

    /**
     * The OnsMessagePush operation pushes a message to a specified consumer.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI is a control plane API that you can use to manage and query resources of Alibaba Cloud services. Integrate OpenAPI only on the control plane. Do not use OpenAPI for the core data link for sending and receiving messages. This practice introduces security threats to your data link.
     * This operation is primarily used for testing message consumption. The operation retrieves the body of a specified message based on its message ID, re-encapsulates the message body, and then pushes the message to a consumer. The resent message has the same content as the original message, but it is a new message with a different message ID.
     *
     * @param request - OnsMessagePushRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsMessagePushResponse
     *
     * @param OnsMessagePushRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return OnsMessagePushResponse
     */
    public function onsMessagePushWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientId) {
            @$query['ClientId'] = $request->clientId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->msgId) {
            @$query['MsgId'] = $request->msgId;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsMessagePush',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsMessagePushResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * The OnsMessagePush operation pushes a message to a specified consumer.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI is a control plane API that you can use to manage and query resources of Alibaba Cloud services. Integrate OpenAPI only on the control plane. Do not use OpenAPI for the core data link for sending and receiving messages. This practice introduces security threats to your data link.
     * This operation is primarily used for testing message consumption. The operation retrieves the body of a specified message based on its message ID, re-encapsulates the message body, and then pushes the message to a consumer. The resent message has the same content as the original message, but it is a new message with a different message ID.
     *
     * @param request - OnsMessagePushRequest
     *
     * @returns OnsMessagePushResponse
     *
     * @param OnsMessagePushRequest $request
     *
     * @return OnsMessagePushResponse
     */
    public function onsMessagePush($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsMessagePushWithOptions($request, $runtime);
    }

    /**
     * You can call the OnsMessageTrace operation to determine whether a message has been consumed based on its message ID.
     *
     * @remarks
     * >Notice:
     * Alibaba Cloud OpenAPI is a management API used to manage and query the resources of Alibaba Cloud services. Integrate this API for management purposes only. Do not use this API for core data links that send and receive messages. This can introduce threats to your data links.
     * - You can use this operation to check the consumption status of a message for preliminary troubleshooting when a consumption exception occurs.
     * - This operation is based on the internal offset mechanism of ApsaraMQ for RocketMQ. The results are reliable in most scenarios. However, if you reset offsets or purge messages, the results may be inaccurate.
     *
     * @param request - OnsMessageTraceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsMessageTraceResponse
     *
     * @param OnsMessageTraceRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return OnsMessageTraceResponse
     */
    public function onsMessageTraceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->msgId) {
            @$query['MsgId'] = $request->msgId;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsMessageTrace',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsMessageTraceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * You can call the OnsMessageTrace operation to determine whether a message has been consumed based on its message ID.
     *
     * @remarks
     * >Notice:
     * Alibaba Cloud OpenAPI is a management API used to manage and query the resources of Alibaba Cloud services. Integrate this API for management purposes only. Do not use this API for core data links that send and receive messages. This can introduce threats to your data links.
     * - You can use this operation to check the consumption status of a message for preliminary troubleshooting when a consumption exception occurs.
     * - This operation is based on the internal offset mechanism of ApsaraMQ for RocketMQ. The results are reliable in most scenarios. However, if you reset offsets or purge messages, the results may be inaccurate.
     *
     * @param request - OnsMessageTraceRequest
     *
     * @returns OnsMessageTraceResponse
     *
     * @param OnsMessageTraceRequest $request
     *
     * @return OnsMessageTraceResponse
     */
    public function onsMessageTrace($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsMessageTraceWithOptions($request, $runtime);
    }

    /**
     * Call the OnsRegionList operation to obtain a list of regions where ApsaraMQ for RocketMQ is available.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI is a control plane API that is used to manage and query resources for Alibaba Cloud services. Integrate this API only on the control plane. Do not use OpenAPI for core data links that send and receive messages. This can introduce security threats to your data links.
     * When you use a software development kit (SDK) to connect to ApsaraMQ for RocketMQ and perform control operations, you must specify information for two regions. The information for the second region is obtained by calling the OnsRegionList operation. The scenarios are as follows:
     * - Connect your application to the ApsaraMQ for RocketMQ service: Select the nearest API Gateway endpoint based on the deployment region of your application and enter the corresponding **regionId**. This **regionId** is used only to connect to the Alibaba Cloud OpenAPI gateway. ApsaraMQ for RocketMQ provides API services through the Alibaba Cloud OpenAPI platform (POP).
     * - Connect to the region for control operations: Specify the region where you want to manage ApsaraMQ for RocketMQ resources and enter the ID for that region. You can obtain this region ID by calling the **OnsRegionList** operation.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsRegionListResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return OnsRegionListResponse
     */
    public function onsRegionListWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'OnsRegionList',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsRegionListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Call the OnsRegionList operation to obtain a list of regions where ApsaraMQ for RocketMQ is available.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI is a control plane API that is used to manage and query resources for Alibaba Cloud services. Integrate this API only on the control plane. Do not use OpenAPI for core data links that send and receive messages. This can introduce security threats to your data links.
     * When you use a software development kit (SDK) to connect to ApsaraMQ for RocketMQ and perform control operations, you must specify information for two regions. The information for the second region is obtained by calling the OnsRegionList operation. The scenarios are as follows:
     * - Connect your application to the ApsaraMQ for RocketMQ service: Select the nearest API Gateway endpoint based on the deployment region of your application and enter the corresponding **regionId**. This **regionId** is used only to connect to the Alibaba Cloud OpenAPI gateway. ApsaraMQ for RocketMQ provides API services through the Alibaba Cloud OpenAPI platform (POP).
     * - Connect to the region for control operations: Specify the region where you want to manage ApsaraMQ for RocketMQ resources and enter the ID for that region. You can obtain this region ID by calling the **OnsRegionList** operation.
     *
     * @returns OnsRegionListResponse
     *
     * @return OnsRegionListResponse
     */
    public function onsRegionList()
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsRegionListWithOptions($runtime);
    }

    /**
     * You can call the OnsTopicCreate operation to create a topic.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI is a management API. You can use it to manage and query Alibaba Cloud resources. Integrate OpenAPI for management purposes only. Do not use it for core data links that send and receive messages because this can threaten the security of your data links.
     * You can call this operation to create a topic for a new application or business extension.
     *
     * @param request - OnsTopicCreateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsTopicCreateResponse
     *
     * @param OnsTopicCreateRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return OnsTopicCreateResponse
     */
    public function onsTopicCreateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->messageType) {
            @$query['MessageType'] = $request->messageType;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsTopicCreate',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsTopicCreateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * You can call the OnsTopicCreate operation to create a topic.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI is a management API. You can use it to manage and query Alibaba Cloud resources. Integrate OpenAPI for management purposes only. Do not use it for core data links that send and receive messages because this can threaten the security of your data links.
     * You can call this operation to create a topic for a new application or business extension.
     *
     * @param request - OnsTopicCreateRequest
     *
     * @returns OnsTopicCreateResponse
     *
     * @param OnsTopicCreateRequest $request
     *
     * @return OnsTopicCreateResponse
     */
    public function onsTopicCreate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsTopicCreateWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified topic.
     *
     * @remarks
     * >Notice:
     * \\- Alibaba Cloud OpenAPI is a control plane API used to manage and query resources of Alibaba Cloud services. Integrate this API only on the control plane. Do not use OpenAPI in the core data link for sending and receiving messages. This can create threats to your data link.
     * \\- Deleting a topic also deletes all of its subscription relationships. Call this operation with caution.
     * This operation is typically used for resource revocation, such as when an application is unpublished.
     * When a topic is deleted, its resources are revoked in the background. This process is slow. Do not immediately recreate a topic after deleting it. If the deletion fails, handle the error based on the error code.
     *
     * @param request - OnsTopicDeleteRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsTopicDeleteResponse
     *
     * @param OnsTopicDeleteRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return OnsTopicDeleteResponse
     */
    public function onsTopicDeleteWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsTopicDelete',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsTopicDeleteResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified topic.
     *
     * @remarks
     * >Notice:
     * \\- Alibaba Cloud OpenAPI is a control plane API used to manage and query resources of Alibaba Cloud services. Integrate this API only on the control plane. Do not use OpenAPI in the core data link for sending and receiving messages. This can create threats to your data link.
     * \\- Deleting a topic also deletes all of its subscription relationships. Call this operation with caution.
     * This operation is typically used for resource revocation, such as when an application is unpublished.
     * When a topic is deleted, its resources are revoked in the background. This process is slow. Do not immediately recreate a topic after deleting it. If the deletion fails, handle the error based on the error code.
     *
     * @param request - OnsTopicDeleteRequest
     *
     * @returns OnsTopicDeleteResponse
     *
     * @param OnsTopicDeleteRequest $request
     *
     * @return OnsTopicDeleteResponse
     */
    public function onsTopicDelete($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsTopicDeleteWithOptions($request, $runtime);
    }

    /**
     * Queries a list of all topics within the account.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management API operations used to manage and query resources of Alibaba Cloud services. We recommend that you integrate these operations only into management workflows. Do not rely on OpenAPI operations in the core data link for message sending and receiving. Otherwise, risks may occur in the link.This operation is generally used to generate a resource list and does not query specific information.
     *
     * @param request - OnsTopicListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsTopicListResponse
     *
     * @param OnsTopicListRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return OnsTopicListResponse
     */
    public function onsTopicListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsTopicList',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsTopicListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of all topics within the account.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management API operations used to manage and query resources of Alibaba Cloud services. We recommend that you integrate these operations only into management workflows. Do not rely on OpenAPI operations in the core data link for message sending and receiving. Otherwise, risks may occur in the link.This operation is generally used to generate a resource list and does not query specific information.
     *
     * @param request - OnsTopicListRequest
     *
     * @returns OnsTopicListResponse
     *
     * @param OnsTopicListRequest $request
     *
     * @return OnsTopicListResponse
     */
    public function onsTopicList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsTopicListWithOptions($request, $runtime);
    }

    /**
     * Queries the total number of messages and the status of the current topic.
     *
     * @remarks
     * >Notice: The OpenAPI operations provided by Alibaba Cloud are management API operations used to manage and query resources of Alibaba Cloud services. Integrate these operations only into management workflows. Do not rely on OpenAPI operations in the core data link for message sending and receiving. Otherwise, risks may occur in the link.This operation is generally used to determine the usage of topic resources. The response returned after you invoke this operation includes the total number of messages for the topic on the current server and the time when the last message was written.
     *
     * @param request - OnsTopicStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsTopicStatusResponse
     *
     * @param OnsTopicStatusRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return OnsTopicStatusResponse
     */
    public function onsTopicStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsTopicStatus',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsTopicStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the total number of messages and the status of the current topic.
     *
     * @remarks
     * >Notice: The OpenAPI operations provided by Alibaba Cloud are management API operations used to manage and query resources of Alibaba Cloud services. Integrate these operations only into management workflows. Do not rely on OpenAPI operations in the core data link for message sending and receiving. Otherwise, risks may occur in the link.This operation is generally used to determine the usage of topic resources. The response returned after you invoke this operation includes the total number of messages for the topic on the current server and the time when the last message was written.
     *
     * @param request - OnsTopicStatusRequest
     *
     * @returns OnsTopicStatusResponse
     *
     * @param OnsTopicStatusRequest $request
     *
     * @return OnsTopicStatusResponse
     */
    public function onsTopicStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsTopicStatusWithOptions($request, $runtime);
    }

    /**
     * Queries the online consumer groups that subscribe to a topic.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management API operations used to manage and query resources of Alibaba Cloud services. Integrate these API operations only into management workflows. Do not rely on OpenAPI operations in the core data link for message sending and receiving. Otherwise, risks may occur in the workflows.</notice> This operation queries the subscription relationship between a group and a topic. If the consumer instance corresponding to the group ID is offline, no data is returned.
     *
     * @param request - OnsTopicSubDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsTopicSubDetailResponse
     *
     * @param OnsTopicSubDetailRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return OnsTopicSubDetailResponse
     */
    public function onsTopicSubDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsTopicSubDetail',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsTopicSubDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the online consumer groups that subscribe to a topic.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management API operations used to manage and query resources of Alibaba Cloud services. Integrate these API operations only into management workflows. Do not rely on OpenAPI operations in the core data link for message sending and receiving. Otherwise, risks may occur in the workflows.</notice> This operation queries the subscription relationship between a group and a topic. If the consumer instance corresponding to the group ID is offline, no data is returned.
     *
     * @param request - OnsTopicSubDetailRequest
     *
     * @returns OnsTopicSubDetailResponse
     *
     * @param OnsTopicSubDetailRequest $request
     *
     * @return OnsTopicSubDetailResponse
     */
    public function onsTopicSubDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsTopicSubDetailWithOptions($request, $runtime);
    }

    /**
     * Calls the OnsTopicUpdate operation to configure the read and write mode of a topic.
     *
     * @remarks
     * >Notice: The OpenAPI provided by Alibaba Cloud is a management API used to manage and query resources of Alibaba Cloud services. It is only recommended for integration in management scenarios. Do not rely on OpenAPI in the core data path of message sending and receiving. Otherwise, risks may be introduced to the link.This operation is generally used in scenarios where read or write operations are prohibited.
     *
     * @deprecated OpenAPI OnsTopicUpdate is deprecated
     *
     * @param request - OnsTopicUpdateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsTopicUpdateResponse
     *
     * @param OnsTopicUpdateRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return OnsTopicUpdateResponse
     */
    public function onsTopicUpdateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->perm) {
            @$query['Perm'] = $request->perm;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsTopicUpdate',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsTopicUpdateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Calls the OnsTopicUpdate operation to configure the read and write mode of a topic.
     *
     * @remarks
     * >Notice: The OpenAPI provided by Alibaba Cloud is a management API used to manage and query resources of Alibaba Cloud services. It is only recommended for integration in management scenarios. Do not rely on OpenAPI in the core data path of message sending and receiving. Otherwise, risks may be introduced to the link.This operation is generally used in scenarios where read or write operations are prohibited.
     *
     * @deprecated OpenAPI OnsTopicUpdate is deprecated
     *
     * @param request - OnsTopicUpdateRequest
     *
     * @returns OnsTopicUpdateResponse
     *
     * @param OnsTopicUpdateRequest $request
     *
     * @return OnsTopicUpdateResponse
     */
    public function onsTopicUpdate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsTopicUpdateWithOptions($request, $runtime);
    }

    /**
     * Fetches the results of a message trace query task using its task ID.
     *
     * @remarks
     * >Notice:
     * Alibaba Cloud OpenAPI is a management API. Use it to manage and query resources for Alibaba Cloud services. Integrate this API for management purposes only. Do not use this API on the core data link for sending and receiving messages because this can create threats to your data link.
     * - After you create a message trace query task by calling the [OnsTraceQueryByMsgId](https://help.aliyun.com/document_detail/445322.html) or [OnsTraceQueryByMsgKey](https://help.aliyun.com/document_detail/445324.html) operation, you receive a task ID. You can then call this operation to retrieve the details of the message trace. The task ID is the **QueryId** that is returned by the creation operation.
     * - Message trace query tasks are time-consuming. If you call this operation immediately after creating a task, the query may return an empty result. If this occurs, wait for a short period and then retry the call.
     *
     * @param request - OnsTraceGetResultRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsTraceGetResultResponse
     *
     * @param OnsTraceGetResultRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return OnsTraceGetResultResponse
     */
    public function onsTraceGetResultWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->queryId) {
            @$query['QueryId'] = $request->queryId;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsTraceGetResult',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsTraceGetResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Fetches the results of a message trace query task using its task ID.
     *
     * @remarks
     * >Notice:
     * Alibaba Cloud OpenAPI is a management API. Use it to manage and query resources for Alibaba Cloud services. Integrate this API for management purposes only. Do not use this API on the core data link for sending and receiving messages because this can create threats to your data link.
     * - After you create a message trace query task by calling the [OnsTraceQueryByMsgId](https://help.aliyun.com/document_detail/445322.html) or [OnsTraceQueryByMsgKey](https://help.aliyun.com/document_detail/445324.html) operation, you receive a task ID. You can then call this operation to retrieve the details of the message trace. The task ID is the **QueryId** that is returned by the creation operation.
     * - Message trace query tasks are time-consuming. If you call this operation immediately after creating a task, the query may return an empty result. If this occurs, wait for a short period and then retry the call.
     *
     * @param request - OnsTraceGetResultRequest
     *
     * @returns OnsTraceGetResultResponse
     *
     * @param OnsTraceGetResultRequest $request
     *
     * @return OnsTraceGetResultResponse
     */
    public function onsTraceGetResult($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsTraceGetResultWithOptions($request, $runtime);
    }

    /**
     * Creates a trace query task based on a topic and a message ID, and returns the task ID. You can then call the OnsTraceGetResult operation with the returned task ID to retrieve the detailed message trace.
     *
     * @remarks
     * >Notice:
     * Alibaba Cloud OpenAPI are control-plane APIs for managing and querying Alibaba Cloud service resources. Integrate these APIs only on the control plane. Do not use OpenAPI in the core data link for sending and receiving messages because this can introduce threats to your data link.
     *
     * @param request - OnsTraceQueryByMsgIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsTraceQueryByMsgIdResponse
     *
     * @param OnsTraceQueryByMsgIdRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return OnsTraceQueryByMsgIdResponse
     */
    public function onsTraceQueryByMsgIdWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->beginTime) {
            @$query['BeginTime'] = $request->beginTime;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->msgId) {
            @$query['MsgId'] = $request->msgId;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsTraceQueryByMsgId',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsTraceQueryByMsgIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a trace query task based on a topic and a message ID, and returns the task ID. You can then call the OnsTraceGetResult operation with the returned task ID to retrieve the detailed message trace.
     *
     * @remarks
     * >Notice:
     * Alibaba Cloud OpenAPI are control-plane APIs for managing and querying Alibaba Cloud service resources. Integrate these APIs only on the control plane. Do not use OpenAPI in the core data link for sending and receiving messages because this can introduce threats to your data link.
     *
     * @param request - OnsTraceQueryByMsgIdRequest
     *
     * @returns OnsTraceQueryByMsgIdResponse
     *
     * @param OnsTraceQueryByMsgIdRequest $request
     *
     * @return OnsTraceQueryByMsgIdResponse
     */
    public function onsTraceQueryByMsgId($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsTraceQueryByMsgIdWithOptions($request, $runtime);
    }

    /**
     * Creates a trace query task based on a topic name and a message key and returns the ID of the query task. You must then call the OnsTraceGetResult operation and pass the returned query task ID to retrieve the detailed results of the message trace.
     *
     * @remarks
     * >Notice:
     * The OpenAPI provided by Alibaba Cloud is a control plane API used to manage and query resources for Alibaba Cloud services. Use this API for control plane integration only. Do not use OpenAPI in the core data link to send or receive messages. Otherwise, this may introduce threats to the data link.
     *
     * @param request - OnsTraceQueryByMsgKeyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsTraceQueryByMsgKeyResponse
     *
     * @param OnsTraceQueryByMsgKeyRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return OnsTraceQueryByMsgKeyResponse
     */
    public function onsTraceQueryByMsgKeyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->beginTime) {
            @$query['BeginTime'] = $request->beginTime;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->msgKey) {
            @$query['MsgKey'] = $request->msgKey;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsTraceQueryByMsgKey',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsTraceQueryByMsgKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a trace query task based on a topic name and a message key and returns the ID of the query task. You must then call the OnsTraceGetResult operation and pass the returned query task ID to retrieve the detailed results of the message trace.
     *
     * @remarks
     * >Notice:
     * The OpenAPI provided by Alibaba Cloud is a control plane API used to manage and query resources for Alibaba Cloud services. Use this API for control plane integration only. Do not use OpenAPI in the core data link to send or receive messages. Otherwise, this may introduce threats to the data link.
     *
     * @param request - OnsTraceQueryByMsgKeyRequest
     *
     * @returns OnsTraceQueryByMsgKeyResponse
     *
     * @param OnsTraceQueryByMsgKeyRequest $request
     *
     * @return OnsTraceQueryByMsgKeyResponse
     */
    public function onsTraceQueryByMsgKey($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsTraceQueryByMsgKeyWithOptions($request, $runtime);
    }

    /**
     * Queries the message consumption statistics for a specified group ID over a period of time.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI is a control plane API used to manage and query resources of Alibaba Cloud services. You can integrate OpenAPI only on the control plane. Do not use OpenAPI for the core data link of message sending and receiving because this can pose a threat to the link.When you generate consumption data reports in a production environment, you can use this operation to query the following statistics for a specified group ID over a period of time:
     * - A statistical curve of the total number of consumed messages
     * - A statistical curve of the Transaction Per Second (TPS) for message consumption
     * If your application has a small and uneven volume of messages, querying by TPS may not return meaningful data. In this case, you can query the total number of consumed messages.
     *
     * @param request - OnsTrendGroupOutputTpsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsTrendGroupOutputTpsResponse
     *
     * @param OnsTrendGroupOutputTpsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return OnsTrendGroupOutputTpsResponse
     */
    public function onsTrendGroupOutputTpsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->beginTime) {
            @$query['BeginTime'] = $request->beginTime;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsTrendGroupOutputTps',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsTrendGroupOutputTpsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the message consumption statistics for a specified group ID over a period of time.
     *
     * @remarks
     * >Notice: Alibaba Cloud OpenAPI is a control plane API used to manage and query resources of Alibaba Cloud services. You can integrate OpenAPI only on the control plane. Do not use OpenAPI for the core data link of message sending and receiving because this can pose a threat to the link.When you generate consumption data reports in a production environment, you can use this operation to query the following statistics for a specified group ID over a period of time:
     * - A statistical curve of the total number of consumed messages
     * - A statistical curve of the Transaction Per Second (TPS) for message consumption
     * If your application has a small and uneven volume of messages, querying by TPS may not return meaningful data. In this case, you can query the total number of consumed messages.
     *
     * @param request - OnsTrendGroupOutputTpsRequest
     *
     * @returns OnsTrendGroupOutputTpsResponse
     *
     * @param OnsTrendGroupOutputTpsRequest $request
     *
     * @return OnsTrendGroupOutputTpsResponse
     */
    public function onsTrendGroupOutputTps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsTrendGroupOutputTpsWithOptions($request, $runtime);
    }

    /**
     * Queries the statistics about messages that are published to a topic within a period of time.
     *
     * @remarks
     * >  API operations provided by Alibaba Cloud are used to manage and query resources of Alibaba Cloud services. We recommend that you integrate these API operations only in management systems. Do not use these API operations in the core system of messaging services. Otherwise, system risks may occur.
     * You can call this operation to query the statistics of messages that are published to a specific topic in a production environment. You can query the number of messages that are published to the topic or the transactions per second (TPS) for message publishing within a specified time range based on your business requirements.
     * If your application publishes a small number of messages and does not publish messages at specific intervals, we recommend that you query the number of messages that are published to the topic during each sampling period because the statistics of TPS may not show a clear change trend.
     *
     * @param request - OnsTrendTopicInputTpsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnsTrendTopicInputTpsResponse
     *
     * @param OnsTrendTopicInputTpsRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return OnsTrendTopicInputTpsResponse
     */
    public function onsTrendTopicInputTpsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->beginTime) {
            @$query['BeginTime'] = $request->beginTime;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->topic) {
            @$query['Topic'] = $request->topic;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnsTrendTopicInputTps',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnsTrendTopicInputTpsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the statistics about messages that are published to a topic within a period of time.
     *
     * @remarks
     * >  API operations provided by Alibaba Cloud are used to manage and query resources of Alibaba Cloud services. We recommend that you integrate these API operations only in management systems. Do not use these API operations in the core system of messaging services. Otherwise, system risks may occur.
     * You can call this operation to query the statistics of messages that are published to a specific topic in a production environment. You can query the number of messages that are published to the topic or the transactions per second (TPS) for message publishing within a specified time range based on your business requirements.
     * If your application publishes a small number of messages and does not publish messages at specific intervals, we recommend that you query the number of messages that are published to the topic during each sampling period because the statistics of TPS may not show a clear change trend.
     *
     * @param request - OnsTrendTopicInputTpsRequest
     *
     * @returns OnsTrendTopicInputTpsResponse
     *
     * @param OnsTrendTopicInputTpsRequest $request
     *
     * @return OnsTrendTopicInputTpsResponse
     */
    public function onsTrendTopicInputTps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onsTrendTopicInputTpsWithOptions($request, $runtime);
    }

    /**
     * Invokes the OpenOnsService operation to activate the ApsaraMQ for RocketMQ service.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management APIs used to manage and query Alibaba Cloud service resources. Integrate them only in management systems. Do not rely on OpenAPI operations in core data links for message sending and receiving. Otherwise, risks may occur.
     * This operation is used when you use ApsaraMQ for RocketMQ for the first time. You can use ApsaraMQ for RocketMQ only after you activate the service.
     * Currently, you can activate the ApsaraMQ for RocketMQ service only in the China (Hangzhou) region. No billing fees are incurred for activating the service.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OpenOnsServiceResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return OpenOnsServiceResponse
     */
    public function openOnsServiceWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'OpenOnsService',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OpenOnsServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Invokes the OpenOnsService operation to activate the ApsaraMQ for RocketMQ service.
     *
     * @remarks
     * >Notice: OpenAPI operations provided by Alibaba Cloud are management APIs used to manage and query Alibaba Cloud service resources. Integrate them only in management systems. Do not rely on OpenAPI operations in core data links for message sending and receiving. Otherwise, risks may occur.
     * This operation is used when you use ApsaraMQ for RocketMQ for the first time. You can use ApsaraMQ for RocketMQ only after you activate the service.
     * Currently, you can activate the ApsaraMQ for RocketMQ service only in the China (Hangzhou) region. No billing fees are incurred for activating the service.
     *
     * @returns OpenOnsServiceResponse
     *
     * @return OpenOnsServiceResponse
     */
    public function openOnsService()
    {
        $runtime = new RuntimeOptions([]);

        return $this->openOnsServiceWithOptions($runtime);
    }

    /**
     * Adds tags to a resource.
     *
     * @remarks
     * > API operations provided by Alibaba Cloud are used to manage and query resources of Alibaba Cloud services. We recommend that you integrate these API operations only in management systems. Do not use these API operations in the core system of messaging services. Otherwise, system risks may occur.
     * You can call this operation to attach tags to a source. You can use tags to classify resources in ApsaraMQ for RocketMQ. This can help you aggregate and search resources in an efficient manner.
     *
     * @param request - TagResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TagResourcesResponse
     *
     * @param TagResourcesRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return TagResourcesResponse
     */
    public function tagResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TagResources',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds tags to a resource.
     *
     * @remarks
     * > API operations provided by Alibaba Cloud are used to manage and query resources of Alibaba Cloud services. We recommend that you integrate these API operations only in management systems. Do not use these API operations in the core system of messaging services. Otherwise, system risks may occur.
     * You can call this operation to attach tags to a source. You can use tags to classify resources in ApsaraMQ for RocketMQ. This can help you aggregate and search resources in an efficient manner.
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

        return $this->tagResourcesWithOptions($request, $runtime);
    }

    /**
     * You can call UntagResources to detach and delete tags from resources.
     *
     * @remarks
     * >Notice:
     * Alibaba Cloud OpenAPI is a control-plane API. You can use it to manage and query Alibaba Cloud service resources. Integrate OpenAPI on the control plane only. Do not use OpenAPI for core data links that send and receive messages because this can introduce threats to your data links.
     *
     * @param request - UntagResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UntagResourcesResponse
     *
     * @param UntagResourcesRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return UntagResourcesResponse
     */
    public function untagResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->all) {
            @$query['All'] = $request->all;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tagKey) {
            @$query['TagKey'] = $request->tagKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UntagResources',
            'version' => '2019-02-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UntagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * You can call UntagResources to detach and delete tags from resources.
     *
     * @remarks
     * >Notice:
     * Alibaba Cloud OpenAPI is a control-plane API. You can use it to manage and query Alibaba Cloud service resources. Integrate OpenAPI on the control plane only. Do not use OpenAPI for core data links that send and receive messages because this can introduce threats to your data links.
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

        return $this->untagResourcesWithOptions($request, $runtime);
    }
}
