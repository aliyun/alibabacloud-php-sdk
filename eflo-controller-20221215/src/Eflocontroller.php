<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Eflocontroller\V20221215;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ApproveOperationRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ApproveOperationResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ChangeNodeGroupRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ChangeNodeGroupResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ChangeNodeGroupShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ChangeNodeTypesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ChangeNodeTypesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ChangeNodeTypesShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ChangeResourceGroupRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ChangeResourceGroupResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CloseSessionRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CloseSessionResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CreateClusterRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CreateClusterResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CreateClusterShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CreateDiagnosticTaskRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CreateDiagnosticTaskResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CreateDiagnosticTaskShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CreateNetTestTaskRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CreateNetTestTaskResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CreateNetTestTaskShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CreateNodeGroupRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CreateNodeGroupResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CreateNodeGroupShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CreateSessionRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CreateSessionResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CreateVscRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\CreateVscResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DeleteClusterRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DeleteClusterResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DeleteHyperNodeRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DeleteHyperNodeResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DeleteNodeGroupRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DeleteNodeGroupResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DeleteNodeRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DeleteNodeResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DeleteVscRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DeleteVscResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeClusterRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeClusterResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeDiagnosticResultRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeDiagnosticResultResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeFaultReportRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeFaultReportResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeHyperNodeRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeHyperNodeResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeInvocationsRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeInvocationsResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeNetTestResultRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeNetTestResultResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeNodeGroupRefreshTaskRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeNodeGroupRefreshTaskResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeNodeGroupRefreshTaskShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeNodeGroupRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeNodeGroupResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeNodeRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeNodeResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeNodeTypeRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeNodeTypeResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeRegionsRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeSendFileResultsRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeSendFileResultsResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeTaskRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeTaskResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeVscRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeVscResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeZonesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\DescribeZonesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ExtendClusterRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ExtendClusterResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ExtendClusterShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListClusterHyperNodesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListClusterHyperNodesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListClusterNodesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListClusterNodesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListClustersRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListClustersResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListDiagnosticResultsRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListDiagnosticResultsResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListFaultReportsRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListFaultReportsResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListFaultReportsShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListFreeHyperNodesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListFreeHyperNodesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListFreeNodesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListFreeNodesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListHyperNodesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListHyperNodesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListHyperNodesShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListImagesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListImagesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListMachineNetworkInfoRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListMachineNetworkInfoResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListMachineNetworkInfoShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListMachineTypesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListMachineTypesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListNetTestResultsRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListNetTestResultsResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListNodeGroupDriftedNodesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListNodeGroupDriftedNodesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListNodeGroupDriftedNodesShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListNodeGroupRefreshTasksRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListNodeGroupRefreshTasksResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListNodeGroupRefreshTasksShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListNodeGroupsRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListNodeGroupsResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListSyslogsRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListSyslogsResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListUserClusterTypesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListVscsRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListVscsResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ListVscsShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\RebootNodesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\RebootNodesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\RebootNodesShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\RefreshNodeGroupNodesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\RefreshNodeGroupNodesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\RefreshNodeGroupNodesShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ReimageNodesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ReimageNodesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ReimageNodesShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ReportNodesStatusRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ReportNodesStatusResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ReportNodesStatusShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ReportNodeStatusRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ReportNodeStatusResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\RunCommandRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\RunCommandResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\RunCommandShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\SendFileRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\SendFileResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\SendFileShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ShrinkClusterRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ShrinkClusterResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\ShrinkClusterShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\StopInvocationRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\StopInvocationResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\StopInvocationShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\StopNodeDiagnosticRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\StopNodeDiagnosticResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\StopNodesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\StopNodesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\StopNodesShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\UpdateNodeAttributeRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\UpdateNodeAttributeResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\UpdateNodeAttributeShrinkRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\UpdateNodeGroupRequest;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\UpdateNodeGroupResponse;
use AlibabaCloud\SDK\Eflocontroller\V20221215\Models\UpdateNodeGroupShrinkRequest;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Eflocontroller extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'eflo-controller';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('eflo-controller', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Approves O&M operations.
     *
     * @param request - ApproveOperationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApproveOperationResponse
     *
     * @param ApproveOperationRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ApproveOperationResponse
     */
    public function approveOperationWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->nodeId) {
            @$body['NodeId'] = $request->nodeId;
        }

        if (null !== $request->operationType) {
            @$body['OperationType'] = $request->operationType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ApproveOperation',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ApproveOperationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Approves O&M operations.
     *
     * @param request - ApproveOperationRequest
     *
     * @returns ApproveOperationResponse
     *
     * @param ApproveOperationRequest $request
     *
     * @return ApproveOperationResponse
     */
    public function approveOperation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->approveOperationWithOptions($request, $runtime);
    }

    /**
     * Modifies the node group of nodes.
     *
     * @remarks
     * Creates a session, returns the frontend endpoint, and starts a periodic task to track the session status.
     *
     * @param tmpReq - ChangeNodeGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChangeNodeGroupResponse
     *
     * @param ChangeNodeGroupRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return ChangeNodeGroupResponse
     */
    public function changeNodeGroupWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ChangeNodeGroupShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->nodes) {
            $request->nodesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodes, 'Nodes', 'json');
        }

        $query = [];
        if (null !== $request->ignoreFailedNodeTasks) {
            @$query['IgnoreFailedNodeTasks'] = $request->ignoreFailedNodeTasks;
        }

        if (null !== $request->targetNodeGroupId) {
            @$query['TargetNodeGroupId'] = $request->targetNodeGroupId;
        }

        $body = [];
        if (null !== $request->nodesShrink) {
            @$body['Nodes'] = $request->nodesShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ChangeNodeGroup',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChangeNodeGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the node group of nodes.
     *
     * @remarks
     * Creates a session, returns the frontend endpoint, and starts a periodic task to track the session status.
     *
     * @param request - ChangeNodeGroupRequest
     *
     * @returns ChangeNodeGroupResponse
     *
     * @param ChangeNodeGroupRequest $request
     *
     * @return ChangeNodeGroupResponse
     */
    public function changeNodeGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->changeNodeGroupWithOptions($request, $runtime);
    }

    /**
     * Upgrades or downgrades the specifications of one or more nodes. Before you change the specifications, ensure that the node resources meet the requirements of the target specifications. If a node does not meet the new specification requirements, the task reports success, but the specifications are not changed. Therefore, do not rely on the task status. To confirm a successful change, query the node after the task is complete and check the returned specifications.
     *
     * @param tmpReq - ChangeNodeTypesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChangeNodeTypesResponse
     *
     * @param ChangeNodeTypesRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return ChangeNodeTypesResponse
     */
    public function changeNodeTypesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ChangeNodeTypesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->nodeIds) {
            $request->nodeIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodeIds, 'NodeIds', 'json');
        }

        $body = [];
        if (null !== $request->nodeIdsShrink) {
            @$body['NodeIds'] = $request->nodeIdsShrink;
        }

        if (null !== $request->nodeType) {
            @$body['NodeType'] = $request->nodeType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ChangeNodeTypes',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChangeNodeTypesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Upgrades or downgrades the specifications of one or more nodes. Before you change the specifications, ensure that the node resources meet the requirements of the target specifications. If a node does not meet the new specification requirements, the task reports success, but the specifications are not changed. Therefore, do not rely on the task status. To confirm a successful change, query the node after the task is complete and check the returned specifications.
     *
     * @param request - ChangeNodeTypesRequest
     *
     * @returns ChangeNodeTypesResponse
     *
     * @param ChangeNodeTypesRequest $request
     *
     * @return ChangeNodeTypesResponse
     */
    public function changeNodeTypes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->changeNodeTypesWithOptions($request, $runtime);
    }

    /**
     * Changes the resource group of a resource.
     *
     * @param request - ChangeResourceGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChangeResourceGroupResponse
     *
     * @param ChangeResourceGroupRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ChangeResourceGroupResponse
     */
    public function changeResourceGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceId) {
            @$query['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceRegionId) {
            @$query['ResourceRegionId'] = $request->resourceRegionId;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChangeResourceGroup',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChangeResourceGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Changes the resource group of a resource.
     *
     * @param request - ChangeResourceGroupRequest
     *
     * @returns ChangeResourceGroupResponse
     *
     * @param ChangeResourceGroupRequest $request
     *
     * @return ChangeResourceGroupResponse
     */
    public function changeResourceGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->changeResourceGroupWithOptions($request, $runtime);
    }

    /**
     * Disconnect Connection.
     *
     * @remarks
     * An interface for creating a session, returning the front-end EndPoint, and initiating a periodic task to track the session status
     *
     * @param request - CloseSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CloseSessionResponse
     *
     * @param CloseSessionRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return CloseSessionResponse
     */
    public function closeSessionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->sessionId) {
            @$body['SessionId'] = $request->sessionId;
        }

        if (null !== $request->sessionToken) {
            @$body['SessionToken'] = $request->sessionToken;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CloseSession',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CloseSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disconnect Connection.
     *
     * @remarks
     * An interface for creating a session, returning the front-end EndPoint, and initiating a periodic task to track the session status
     *
     * @param request - CloseSessionRequest
     *
     * @returns CloseSessionResponse
     *
     * @param CloseSessionRequest $request
     *
     * @return CloseSessionResponse
     */
    public function closeSession($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->closeSessionWithOptions($request, $runtime);
    }

    /**
     * Creates a Lingjun cluster.
     *
     * @remarks
     * Closes a remote session.
     *
     * @param tmpReq - CreateClusterRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateClusterResponse
     *
     * @param CreateClusterRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return CreateClusterResponse
     */
    public function createClusterWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateClusterShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->components) {
            $request->componentsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->components, 'Components', 'json');
        }

        if (null !== $tmpReq->networks) {
            $request->networksShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->networks, 'Networks', 'json');
        }

        if (null !== $tmpReq->nimizVSwitches) {
            $request->nimizVSwitchesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nimizVSwitches, 'NimizVSwitches', 'json');
        }

        if (null !== $tmpReq->nodeGroups) {
            $request->nodeGroupsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodeGroups, 'NodeGroups', 'json');
        }

        $query = [];
        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $body = [];
        if (null !== $request->clusterDescription) {
            @$body['ClusterDescription'] = $request->clusterDescription;
        }

        if (null !== $request->clusterName) {
            @$body['ClusterName'] = $request->clusterName;
        }

        if (null !== $request->clusterType) {
            @$body['ClusterType'] = $request->clusterType;
        }

        if (null !== $request->componentsShrink) {
            @$body['Components'] = $request->componentsShrink;
        }

        if (null !== $request->hpnZone) {
            @$body['HpnZone'] = $request->hpnZone;
        }

        if (null !== $request->ignoreFailedNodeTasks) {
            @$body['IgnoreFailedNodeTasks'] = $request->ignoreFailedNodeTasks;
        }

        if (null !== $request->networksShrink) {
            @$body['Networks'] = $request->networksShrink;
        }

        if (null !== $request->nimizVSwitchesShrink) {
            @$body['NimizVSwitches'] = $request->nimizVSwitchesShrink;
        }

        if (null !== $request->nodeGroupsShrink) {
            @$body['NodeGroups'] = $request->nodeGroupsShrink;
        }

        if (null !== $request->openEniJumboFrame) {
            @$body['OpenEniJumboFrame'] = $request->openEniJumboFrame;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateCluster',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Lingjun cluster.
     *
     * @remarks
     * Closes a remote session.
     *
     * @param request - CreateClusterRequest
     *
     * @returns CreateClusterResponse
     *
     * @param CreateClusterRequest $request
     *
     * @return CreateClusterResponse
     */
    public function createCluster($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createClusterWithOptions($request, $runtime);
    }

    /**
     * Creates a diagnostics task.
     *
     * @param tmpReq - CreateDiagnosticTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDiagnosticTaskResponse
     *
     * @param CreateDiagnosticTaskRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return CreateDiagnosticTaskResponse
     */
    public function createDiagnosticTaskWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateDiagnosticTaskShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->aiJobLogInfo) {
            $request->aiJobLogInfoShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->aiJobLogInfo, 'AiJobLogInfo', 'json');
        }

        if (null !== $tmpReq->nodeIds) {
            $request->nodeIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodeIds, 'NodeIds', 'simple');
        }

        $body = [];
        if (null !== $request->aiJobLogInfoShrink) {
            @$body['AiJobLogInfo'] = $request->aiJobLogInfoShrink;
        }

        if (null !== $request->clusterId) {
            @$body['ClusterId'] = $request->clusterId;
        }

        if (null !== $request->diagnosticType) {
            @$body['DiagnosticType'] = $request->diagnosticType;
        }

        if (null !== $request->nodeIdsShrink) {
            @$body['NodeIds'] = $request->nodeIdsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDiagnosticTask',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDiagnosticTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a diagnostics task.
     *
     * @param request - CreateDiagnosticTaskRequest
     *
     * @returns CreateDiagnosticTaskResponse
     *
     * @param CreateDiagnosticTaskRequest $request
     *
     * @return CreateDiagnosticTaskResponse
     */
    public function createDiagnosticTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDiagnosticTaskWithOptions($request, $runtime);
    }

    /**
     * Creates a network test task.
     *
     * @param tmpReq - CreateNetTestTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNetTestTaskResponse
     *
     * @param CreateNetTestTaskRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return CreateNetTestTaskResponse
     */
    public function createNetTestTaskWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateNetTestTaskShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->commTest) {
            $request->commTestShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->commTest, 'CommTest', 'json');
        }

        if (null !== $tmpReq->delayTest) {
            $request->delayTestShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->delayTest, 'DelayTest', 'json');
        }

        if (null !== $tmpReq->trafficTest) {
            $request->trafficTestShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->trafficTest, 'TrafficTest', 'json');
        }

        $body = [];
        if (null !== $request->clusterId) {
            @$body['ClusterId'] = $request->clusterId;
        }

        if (null !== $request->clusterName) {
            @$body['ClusterName'] = $request->clusterName;
        }

        if (null !== $request->commTestShrink) {
            @$body['CommTest'] = $request->commTestShrink;
        }

        if (null !== $request->delayTestShrink) {
            @$body['DelayTest'] = $request->delayTestShrink;
        }

        if (null !== $request->netTestType) {
            @$body['NetTestType'] = $request->netTestType;
        }

        if (null !== $request->networkMode) {
            @$body['NetworkMode'] = $request->networkMode;
        }

        if (null !== $request->port) {
            @$body['Port'] = $request->port;
        }

        if (null !== $request->trafficTestShrink) {
            @$body['TrafficTest'] = $request->trafficTestShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateNetTestTask',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateNetTestTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a network test task.
     *
     * @param request - CreateNetTestTaskRequest
     *
     * @returns CreateNetTestTaskResponse
     *
     * @param CreateNetTestTaskRequest $request
     *
     * @return CreateNetTestTaskResponse
     */
    public function createNetTestTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createNetTestTaskWithOptions($request, $runtime);
    }

    /**
     * Creates a node group in a cluster.
     *
     * @remarks
     * Creates a session, returns the frontend endpoint, and starts a periodic task to track the session status.
     *
     * @param tmpReq - CreateNodeGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNodeGroupResponse
     *
     * @param CreateNodeGroupRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return CreateNodeGroupResponse
     */
    public function createNodeGroupWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateNodeGroupShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->nodeGroup) {
            $request->nodeGroupShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodeGroup, 'NodeGroup', 'json');
        }

        if (null !== $tmpReq->nodeUnit) {
            $request->nodeUnitShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodeUnit, 'NodeUnit', 'json');
        }

        $body = [];
        if (null !== $request->clusterId) {
            @$body['ClusterId'] = $request->clusterId;
        }

        if (null !== $request->nodeGroupShrink) {
            @$body['NodeGroup'] = $request->nodeGroupShrink;
        }

        if (null !== $request->nodeUnitShrink) {
            @$body['NodeUnit'] = $request->nodeUnitShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateNodeGroup',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateNodeGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a node group in a cluster.
     *
     * @remarks
     * Creates a session, returns the frontend endpoint, and starts a periodic task to track the session status.
     *
     * @param request - CreateNodeGroupRequest
     *
     * @returns CreateNodeGroupResponse
     *
     * @param CreateNodeGroupRequest $request
     *
     * @return CreateNodeGroupResponse
     */
    public function createNodeGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createNodeGroupWithOptions($request, $runtime);
    }

    /**
     * Creates a Web Terminal session.
     *
     * @remarks
     * Creates a session, returns the frontend endpoint, and starts a periodic task to track the session status.
     *
     * @param request - CreateSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSessionResponse
     *
     * @param CreateSessionRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return CreateSessionResponse
     */
    public function createSessionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->nodeId) {
            @$body['NodeId'] = $request->nodeId;
        }

        if (null !== $request->sessionType) {
            @$body['SessionType'] = $request->sessionType;
        }

        if (null !== $request->startTime) {
            @$body['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSession',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Web Terminal session.
     *
     * @remarks
     * Creates a session, returns the frontend endpoint, and starts a periodic task to track the session status.
     *
     * @param request - CreateSessionRequest
     *
     * @returns CreateSessionResponse
     *
     * @param CreateSessionRequest $request
     *
     * @return CreateSessionResponse
     */
    public function createSession($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSessionWithOptions($request, $runtime);
    }

    /**
     * Creates a VSC.
     *
     * @param request - CreateVscRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateVscResponse
     *
     * @param CreateVscRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return CreateVscResponse
     */
    public function createVscWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->nodeId) {
            @$body['NodeId'] = $request->nodeId;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tag) {
            @$body['Tag'] = $request->tag;
        }

        if (null !== $request->vscName) {
            @$body['VscName'] = $request->vscName;
        }

        if (null !== $request->vscType) {
            @$body['VscType'] = $request->vscType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateVsc',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateVscResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a VSC.
     *
     * @param request - CreateVscRequest
     *
     * @returns CreateVscResponse
     *
     * @param CreateVscRequest $request
     *
     * @return CreateVscResponse
     */
    public function createVsc($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createVscWithOptions($request, $runtime);
    }

    /**
     * Deletes a Lingjun cluster.
     *
     * @param request - DeleteClusterRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteClusterResponse
     *
     * @param DeleteClusterRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteClusterResponse
     */
    public function deleteClusterWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clusterId) {
            @$body['ClusterId'] = $request->clusterId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteCluster',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Lingjun cluster.
     *
     * @param request - DeleteClusterRequest
     *
     * @returns DeleteClusterResponse
     *
     * @param DeleteClusterRequest $request
     *
     * @return DeleteClusterResponse
     */
    public function deleteCluster($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteClusterWithOptions($request, $runtime);
    }

    /**
     * Deletes an unused hyper node.
     *
     * @param request - DeleteHyperNodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteHyperNodeResponse
     *
     * @param DeleteHyperNodeRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteHyperNodeResponse
     */
    public function deleteHyperNodeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->hyperNodeId) {
            @$body['HyperNodeId'] = $request->hyperNodeId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteHyperNode',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteHyperNodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an unused hyper node.
     *
     * @param request - DeleteHyperNodeRequest
     *
     * @returns DeleteHyperNodeResponse
     *
     * @param DeleteHyperNodeRequest $request
     *
     * @return DeleteHyperNodeResponse
     */
    public function deleteHyperNode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteHyperNodeWithOptions($request, $runtime);
    }

    /**
     * Releases a pay-as-you-go node.
     *
     * @param request - DeleteNodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNodeResponse
     *
     * @param DeleteNodeRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return DeleteNodeResponse
     */
    public function deleteNodeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->nodeId) {
            @$body['NodeId'] = $request->nodeId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteNode',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Releases a pay-as-you-go node.
     *
     * @param request - DeleteNodeRequest
     *
     * @returns DeleteNodeResponse
     *
     * @param DeleteNodeRequest $request
     *
     * @return DeleteNodeResponse
     */
    public function deleteNode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNodeWithOptions($request, $runtime);
    }

    /**
     * Delete Node Group.
     *
     * @param request - DeleteNodeGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNodeGroupResponse
     *
     * @param DeleteNodeGroupRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteNodeGroupResponse
     */
    public function deleteNodeGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clusterId) {
            @$body['ClusterId'] = $request->clusterId;
        }

        if (null !== $request->nodeGroupId) {
            @$body['NodeGroupId'] = $request->nodeGroupId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteNodeGroup',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNodeGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Delete Node Group.
     *
     * @param request - DeleteNodeGroupRequest
     *
     * @returns DeleteNodeGroupResponse
     *
     * @param DeleteNodeGroupRequest $request
     *
     * @return DeleteNodeGroupResponse
     */
    public function deleteNodeGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNodeGroupWithOptions($request, $runtime);
    }

    /**
     * Deletes a VSC.
     *
     * @param request - DeleteVscRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteVscResponse
     *
     * @param DeleteVscRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return DeleteVscResponse
     */
    public function deleteVscWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->vscId) {
            @$body['VscId'] = $request->vscId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteVsc',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteVscResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a VSC.
     *
     * @param request - DeleteVscRequest
     *
     * @returns DeleteVscResponse
     *
     * @param DeleteVscRequest $request
     *
     * @return DeleteVscResponse
     */
    public function deleteVsc($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteVscWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a Lingjun AI Computing Service cluster.
     *
     * @remarks
     * Closes a remote session.
     *
     * @param request - DescribeClusterRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeClusterResponse
     *
     * @param DescribeClusterRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeClusterResponse
     */
    public function describeClusterWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clusterId) {
            @$body['ClusterId'] = $request->clusterId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeCluster',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a Lingjun AI Computing Service cluster.
     *
     * @remarks
     * Closes a remote session.
     *
     * @param request - DescribeClusterRequest
     *
     * @returns DescribeClusterResponse
     *
     * @param DescribeClusterRequest $request
     *
     * @return DescribeClusterResponse
     */
    public function describeCluster($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeClusterWithOptions($request, $runtime);
    }

    /**
     * Queries diagnostic task results.
     *
     * @param request - DescribeDiagnosticResultRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDiagnosticResultResponse
     *
     * @param DescribeDiagnosticResultRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeDiagnosticResultResponse
     */
    public function describeDiagnosticResultWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->diagnosticId) {
            @$body['DiagnosticId'] = $request->diagnosticId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeDiagnosticResult',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDiagnosticResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries diagnostic task results.
     *
     * @param request - DescribeDiagnosticResultRequest
     *
     * @returns DescribeDiagnosticResultResponse
     *
     * @param DescribeDiagnosticResultRequest $request
     *
     * @return DescribeDiagnosticResultResponse
     */
    public function describeDiagnosticResult($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDiagnosticResultWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a fault report.
     *
     * @remarks
     * Queries the details of a fault report. After you call ReportNodeStatus to report a fault, you can obtain the fault report ID from the ReportId response parameter. You can also call ListFaultReports to query existing fault reports and obtain the ReportId.
     *
     * @param request - DescribeFaultReportRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeFaultReportResponse
     *
     * @param DescribeFaultReportRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeFaultReportResponse
     */
    public function describeFaultReportWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->reportId) {
            @$body['ReportId'] = $request->reportId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeFaultReport',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeFaultReportResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a fault report.
     *
     * @remarks
     * Queries the details of a fault report. After you call ReportNodeStatus to report a fault, you can obtain the fault report ID from the ReportId response parameter. You can also call ListFaultReports to query existing fault reports and obtain the ReportId.
     *
     * @param request - DescribeFaultReportRequest
     *
     * @returns DescribeFaultReportResponse
     *
     * @param DescribeFaultReportRequest $request
     *
     * @return DescribeFaultReportResponse
     */
    public function describeFaultReport($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeFaultReportWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a supernode.
     *
     * @remarks
     * Queries the details of a supernode.
     *
     * @param request - DescribeHyperNodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeHyperNodeResponse
     *
     * @param DescribeHyperNodeRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DescribeHyperNodeResponse
     */
    public function describeHyperNodeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->hyperNodeId) {
            @$body['HyperNodeId'] = $request->hyperNodeId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeHyperNode',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeHyperNodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a supernode.
     *
     * @remarks
     * Queries the details of a supernode.
     *
     * @param request - DescribeHyperNodeRequest
     *
     * @returns DescribeHyperNodeResponse
     *
     * @param DescribeHyperNodeRequest $request
     *
     * @return DescribeHyperNodeResponse
     */
    public function describeHyperNode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeHyperNodeWithOptions($request, $runtime);
    }

    /**
     * Queries the execution list and status of O&M Assistant commands.
     *
     * @param request - DescribeInvocationsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeInvocationsResponse
     *
     * @param DescribeInvocationsRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeInvocationsResponse
     */
    public function describeInvocationsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->contentEncoding) {
            @$body['ContentEncoding'] = $request->contentEncoding;
        }

        if (null !== $request->includeOutput) {
            @$body['IncludeOutput'] = $request->includeOutput;
        }

        if (null !== $request->invokeId) {
            @$body['InvokeId'] = $request->invokeId;
        }

        if (null !== $request->nodeId) {
            @$body['NodeId'] = $request->nodeId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeInvocations',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeInvocationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the execution list and status of O&M Assistant commands.
     *
     * @param request - DescribeInvocationsRequest
     *
     * @returns DescribeInvocationsResponse
     *
     * @param DescribeInvocationsRequest $request
     *
     * @return DescribeInvocationsResponse
     */
    public function describeInvocations($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeInvocationsWithOptions($request, $runtime);
    }

    /**
     * Queries network test results.
     *
     * @param request - DescribeNetTestResultRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNetTestResultResponse
     *
     * @param DescribeNetTestResultRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeNetTestResultResponse
     */
    public function describeNetTestResultWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->testId) {
            @$body['TestId'] = $request->testId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeNetTestResult',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNetTestResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries network test results.
     *
     * @param request - DescribeNetTestResultRequest
     *
     * @returns DescribeNetTestResultResponse
     *
     * @param DescribeNetTestResultRequest $request
     *
     * @return DescribeNetTestResultResponse
     */
    public function describeNetTestResult($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNetTestResultWithOptions($request, $runtime);
    }

    /**
     * Queries the list of nodes.
     *
     * @remarks
     * Queries the details of supernodes.
     *
     * @param request - DescribeNodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNodeResponse
     *
     * @param DescribeNodeRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return DescribeNodeResponse
     */
    public function describeNodeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->nodeId) {
            @$body['NodeId'] = $request->nodeId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeNode',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of nodes.
     *
     * @remarks
     * Queries the details of supernodes.
     *
     * @param request - DescribeNodeRequest
     *
     * @returns DescribeNodeResponse
     *
     * @param DescribeNodeRequest $request
     *
     * @return DescribeNodeResponse
     */
    public function describeNode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNodeWithOptions($request, $runtime);
    }

    /**
     * Queries node groups.
     *
     * @remarks
     * Queries the details of a supernode.
     *
     * @param request - DescribeNodeGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNodeGroupResponse
     *
     * @param DescribeNodeGroupRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DescribeNodeGroupResponse
     */
    public function describeNodeGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->nodeGroupId) {
            @$body['NodeGroupId'] = $request->nodeGroupId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeNodeGroup',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNodeGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries node groups.
     *
     * @remarks
     * Queries the details of a supernode.
     *
     * @param request - DescribeNodeGroupRequest
     *
     * @returns DescribeNodeGroupResponse
     *
     * @param DescribeNodeGroupRequest $request
     *
     * @return DescribeNodeGroupResponse
     */
    public function describeNodeGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNodeGroupWithOptions($request, $runtime);
    }

    /**
     * Queries the detailed progress of a node group configuration refresh task. Returns the actual execution result for each node, including refreshed properties, properties skipped because they exceeded the MaxDisruptiveAction constraint, and failure reasons.
     *
     * @remarks
     * The returned results include the following:
     * - The processing status of each node with configuration drift.
     * - The processing result, status, and reason for each node.
     * - The refreshed and skipped properties for each node.
     *
     * @param tmpReq - DescribeNodeGroupRefreshTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNodeGroupRefreshTaskResponse
     *
     * @param DescribeNodeGroupRefreshTaskRequest $tmpReq
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeNodeGroupRefreshTaskResponse
     */
    public function describeNodeGroupRefreshTaskWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DescribeNodeGroupRefreshTaskShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->nodeStatuses) {
            $request->nodeStatusesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodeStatuses, 'NodeStatuses', 'json');
        }

        $body = [];
        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->nodeGroupRefreshTaskId) {
            @$body['NodeGroupRefreshTaskId'] = $request->nodeGroupRefreshTaskId;
        }

        if (null !== $request->nodeStatusesShrink) {
            @$body['NodeStatuses'] = $request->nodeStatusesShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeNodeGroupRefreshTask',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNodeGroupRefreshTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the detailed progress of a node group configuration refresh task. Returns the actual execution result for each node, including refreshed properties, properties skipped because they exceeded the MaxDisruptiveAction constraint, and failure reasons.
     *
     * @remarks
     * The returned results include the following:
     * - The processing status of each node with configuration drift.
     * - The processing result, status, and reason for each node.
     * - The refreshed and skipped properties for each node.
     *
     * @param request - DescribeNodeGroupRefreshTaskRequest
     *
     * @returns DescribeNodeGroupRefreshTaskResponse
     *
     * @param DescribeNodeGroupRefreshTaskRequest $request
     *
     * @return DescribeNodeGroupRefreshTaskResponse
     */
    public function describeNodeGroupRefreshTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNodeGroupRefreshTaskWithOptions($request, $runtime);
    }

    /**
     * Queries the constraints for a node type.
     *
     * @param request - DescribeNodeTypeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNodeTypeResponse
     *
     * @param DescribeNodeTypeRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DescribeNodeTypeResponse
     */
    public function describeNodeTypeWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->nodeType) {
            @$body['NodeType'] = $request->nodeType;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeNodeType',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNodeTypeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the constraints for a node type.
     *
     * @param request - DescribeNodeTypeRequest
     *
     * @returns DescribeNodeTypeResponse
     *
     * @param DescribeNodeTypeRequest $request
     *
     * @return DescribeNodeTypeResponse
     */
    public function describeNodeType($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNodeTypeWithOptions($request, $runtime);
    }

    /**
     * Queries the list of region information.
     *
     * @param request - DescribeRegionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRegionsResponse
     *
     * @param DescribeRegionsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeRegionsResponse
     */
    public function describeRegionsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->acceptLanguage) {
            @$body['AcceptLanguage'] = $request->acceptLanguage;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeRegions',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of region information.
     *
     * @param request - DescribeRegionsRequest
     *
     * @returns DescribeRegionsResponse
     *
     * @param DescribeRegionsRequest $request
     *
     * @return DescribeRegionsResponse
     */
    public function describeRegions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeRegionsWithOptions($request, $runtime);
    }

    /**
     * Queries the list and status of files sent by O&M Assistant.
     *
     * @param request - DescribeSendFileResultsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSendFileResultsResponse
     *
     * @param DescribeSendFileResultsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeSendFileResultsResponse
     */
    public function describeSendFileResultsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->invokeId) {
            @$body['InvokeId'] = $request->invokeId;
        }

        if (null !== $request->nodeId) {
            @$body['NodeId'] = $request->nodeId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeSendFileResults',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSendFileResultsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list and status of files sent by O&M Assistant.
     *
     * @param request - DescribeSendFileResultsRequest
     *
     * @returns DescribeSendFileResultsResponse
     *
     * @param DescribeSendFileResultsRequest $request
     *
     * @return DescribeSendFileResultsResponse
     */
    public function describeSendFileResults($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSendFileResultsWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a node.
     *
     * @param request - DescribeTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeTaskResponse
     *
     * @param DescribeTaskRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return DescribeTaskResponse
     */
    public function describeTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->taskId) {
            @$body['TaskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeTask',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a node.
     *
     * @param request - DescribeTaskRequest
     *
     * @returns DescribeTaskResponse
     *
     * @param DescribeTaskRequest $request
     *
     * @return DescribeTaskResponse
     */
    public function describeTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeTaskWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a specific virtual switch controller (Vsc).
     *
     * @param request - DescribeVscRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeVscResponse
     *
     * @param DescribeVscRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return DescribeVscResponse
     */
    public function describeVscWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->vscId) {
            @$body['VscId'] = $request->vscId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeVsc',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeVscResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a specific virtual switch controller (Vsc).
     *
     * @param request - DescribeVscRequest
     *
     * @returns DescribeVscResponse
     *
     * @param DescribeVscRequest $request
     *
     * @return DescribeVscResponse
     */
    public function describeVsc($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeVscWithOptions($request, $runtime);
    }

    /**
     * Queries the list of zones.
     *
     * @param request - DescribeZonesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeZonesResponse
     *
     * @param DescribeZonesRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DescribeZonesResponse
     */
    public function describeZonesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->acceptLanguage) {
            @$body['AcceptLanguage'] = $request->acceptLanguage;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeZones',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeZonesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of zones.
     *
     * @param request - DescribeZonesRequest
     *
     * @returns DescribeZonesResponse
     *
     * @param DescribeZonesRequest $request
     *
     * @return DescribeZonesResponse
     */
    public function describeZones($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeZonesWithOptions($request, $runtime);
    }

    /**
     * Scales out a cluster.
     *
     * @remarks
     * Closes a remote session.
     *
     * @param tmpReq - ExtendClusterRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExtendClusterResponse
     *
     * @param ExtendClusterRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return ExtendClusterResponse
     */
    public function extendClusterWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ExtendClusterShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->ipAllocationPolicy) {
            $request->ipAllocationPolicyShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->ipAllocationPolicy, 'IpAllocationPolicy', 'json');
        }

        if (null !== $tmpReq->nodeGroups) {
            $request->nodeGroupsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodeGroups, 'NodeGroups', 'json');
        }

        if (null !== $tmpReq->vpdSubnets) {
            $request->vpdSubnetsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->vpdSubnets, 'VpdSubnets', 'json');
        }

        $body = [];
        if (null !== $request->clusterId) {
            @$body['ClusterId'] = $request->clusterId;
        }

        if (null !== $request->ignoreFailedNodeTasks) {
            @$body['IgnoreFailedNodeTasks'] = $request->ignoreFailedNodeTasks;
        }

        if (null !== $request->ipAllocationPolicyShrink) {
            @$body['IpAllocationPolicy'] = $request->ipAllocationPolicyShrink;
        }

        if (null !== $request->nodeGroupsShrink) {
            @$body['NodeGroups'] = $request->nodeGroupsShrink;
        }

        if (null !== $request->vSwitchZoneId) {
            @$body['VSwitchZoneId'] = $request->vSwitchZoneId;
        }

        if (null !== $request->vpdSubnetsShrink) {
            @$body['VpdSubnets'] = $request->vpdSubnetsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ExtendCluster',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExtendClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Scales out a cluster.
     *
     * @remarks
     * Closes a remote session.
     *
     * @param request - ExtendClusterRequest
     *
     * @returns ExtendClusterResponse
     *
     * @param ExtendClusterRequest $request
     *
     * @return ExtendClusterResponse
     */
    public function extendCluster($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->extendClusterWithOptions($request, $runtime);
    }

    /**
     * Queries the node groups in a cluster and the hypernodes in each group.
     *
     * @param request - ListClusterHyperNodesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListClusterHyperNodesResponse
     *
     * @param ListClusterHyperNodesRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListClusterHyperNodesResponse
     */
    public function listClusterHyperNodesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        $body = [];
        if (null !== $request->clusterId) {
            @$body['ClusterId'] = $request->clusterId;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->nodeGroupId) {
            @$body['NodeGroupId'] = $request->nodeGroupId;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListClusterHyperNodes',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListClusterHyperNodesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the node groups in a cluster and the hypernodes in each group.
     *
     * @param request - ListClusterHyperNodesRequest
     *
     * @returns ListClusterHyperNodesResponse
     *
     * @param ListClusterHyperNodesRequest $request
     *
     * @return ListClusterHyperNodesResponse
     */
    public function listClusterHyperNodes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listClusterHyperNodesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of nodes in a cluster.
     *
     * @param request - ListClusterNodesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListClusterNodesResponse
     *
     * @param ListClusterNodesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListClusterNodesResponse
     */
    public function listClusterNodesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        $body = [];
        if (null !== $request->clusterId) {
            @$body['ClusterId'] = $request->clusterId;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->nodeGroupId) {
            @$body['NodeGroupId'] = $request->nodeGroupId;
        }

        if (null !== $request->operatingStates) {
            @$body['OperatingStates'] = $request->operatingStates;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListClusterNodes',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListClusterNodesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of nodes in a cluster.
     *
     * @param request - ListClusterNodesRequest
     *
     * @returns ListClusterNodesResponse
     *
     * @param ListClusterNodesRequest $request
     *
     * @return ListClusterNodesResponse
     */
    public function listClusterNodes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listClusterNodesWithOptions($request, $runtime);
    }

    /**
     * Queries a list of cluster instances.
     *
     * @param request - ListClustersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListClustersResponse
     *
     * @param ListClustersRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return ListClustersResponse
     */
    public function listClustersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        $body = [];
        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListClusters',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListClustersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of cluster instances.
     *
     * @param request - ListClustersRequest
     *
     * @returns ListClustersResponse
     *
     * @param ListClustersRequest $request
     *
     * @return ListClustersResponse
     */
    public function listClusters($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listClustersWithOptions($request, $runtime);
    }

    /**
     * Lists diagnostic tasks.
     *
     * @param request - ListDiagnosticResultsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDiagnosticResultsResponse
     *
     * @param ListDiagnosticResultsRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListDiagnosticResultsResponse
     */
    public function listDiagnosticResultsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->diagType) {
            @$body['DiagType'] = $request->diagType;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListDiagnosticResults',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDiagnosticResultsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists diagnostic tasks.
     *
     * @param request - ListDiagnosticResultsRequest
     *
     * @returns ListDiagnosticResultsResponse
     *
     * @param ListDiagnosticResultsRequest $request
     *
     * @return ListDiagnosticResultsResponse
     */
    public function listDiagnosticResults($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDiagnosticResultsWithOptions($request, $runtime);
    }

    /**
     * Queries historical fault reports.
     *
     * @remarks
     * Creates a session, returns the frontend endpoint, and starts a periodic task to track the session status.
     *
     * @param tmpReq - ListFaultReportsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFaultReportsResponse
     *
     * @param ListFaultReportsRequest $tmpReq
     * @param RuntimeOptions          $runtime
     *
     * @return ListFaultReportsResponse
     */
    public function listFaultReportsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListFaultReportsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->nodes) {
            $request->nodesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodes, 'Nodes', 'json');
        }

        $body = [];
        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->nodesShrink) {
            @$body['Nodes'] = $request->nodesShrink;
        }

        if (null !== $request->status) {
            @$body['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListFaultReports',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListFaultReportsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries historical fault reports.
     *
     * @remarks
     * Creates a session, returns the frontend endpoint, and starts a periodic task to track the session status.
     *
     * @param request - ListFaultReportsRequest
     *
     * @returns ListFaultReportsResponse
     *
     * @param ListFaultReportsRequest $request
     *
     * @return ListFaultReportsResponse
     */
    public function listFaultReports($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listFaultReportsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of available rack physical machines.
     *
     * @param request - ListFreeHyperNodesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFreeHyperNodesResponse
     *
     * @param ListFreeHyperNodesRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListFreeHyperNodesResponse
     */
    public function listFreeHyperNodesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->hpnZone) {
            @$body['HpnZone'] = $request->hpnZone;
        }

        if (null !== $request->machineType) {
            @$body['MachineType'] = $request->machineType;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->status) {
            @$body['Status'] = $request->status;
        }

        if (null !== $request->tags) {
            @$body['Tags'] = $request->tags;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListFreeHyperNodes',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListFreeHyperNodesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of available rack physical machines.
     *
     * @param request - ListFreeHyperNodesRequest
     *
     * @returns ListFreeHyperNodesResponse
     *
     * @param ListFreeHyperNodesRequest $request
     *
     * @return ListFreeHyperNodesResponse
     */
    public function listFreeHyperNodes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listFreeHyperNodesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of unused nodes.
     *
     * @param request - ListFreeNodesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFreeNodesResponse
     *
     * @param ListFreeNodesRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ListFreeNodesResponse
     */
    public function listFreeNodesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        $body = [];
        if (null !== $request->hpnZone) {
            @$body['HpnZone'] = $request->hpnZone;
        }

        if (null !== $request->machineType) {
            @$body['MachineType'] = $request->machineType;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->operatingStates) {
            @$body['OperatingStates'] = $request->operatingStates;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListFreeNodes',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListFreeNodesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of unused nodes.
     *
     * @param request - ListFreeNodesRequest
     *
     * @returns ListFreeNodesResponse
     *
     * @param ListFreeNodesRequest $request
     *
     * @return ListFreeNodesResponse
     */
    public function listFreeNodes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listFreeNodesWithOptions($request, $runtime);
    }

    /**
     * Queries a list of hypernodes.
     *
     * @remarks
     * Queries the details of hypernodes.
     *
     * @param tmpReq - ListHyperNodesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListHyperNodesResponse
     *
     * @param ListHyperNodesRequest $tmpReq
     * @param RuntimeOptions        $runtime
     *
     * @return ListHyperNodesResponse
     */
    public function listHyperNodesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListHyperNodesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->hyperNodeIds) {
            $request->hyperNodeIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->hyperNodeIds, 'HyperNodeIds', 'json');
        }

        if (null !== $tmpReq->operatingStates) {
            $request->operatingStatesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->operatingStates, 'OperatingStates', 'json');
        }

        $query = [];
        if (null !== $request->commodityCode) {
            @$query['CommodityCode'] = $request->commodityCode;
        }

        if (null !== $request->hyperNodeIdsShrink) {
            @$query['HyperNodeIds'] = $request->hyperNodeIdsShrink;
        }

        if (null !== $request->operatingStatesShrink) {
            @$query['OperatingStates'] = $request->operatingStatesShrink;
        }

        $body = [];
        if (null !== $request->clusterName) {
            @$body['ClusterName'] = $request->clusterName;
        }

        if (null !== $request->hpnZone) {
            @$body['HpnZone'] = $request->hpnZone;
        }

        if (null !== $request->hyperNodeId) {
            @$body['HyperNodeId'] = $request->hyperNodeId;
        }

        if (null !== $request->machineType) {
            @$body['MachineType'] = $request->machineType;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->nodeGroupName) {
            @$body['NodeGroupName'] = $request->nodeGroupName;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tags) {
            @$body['Tags'] = $request->tags;
        }

        if (null !== $request->zoneId) {
            @$body['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListHyperNodes',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListHyperNodesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of hypernodes.
     *
     * @remarks
     * Queries the details of hypernodes.
     *
     * @param request - ListHyperNodesRequest
     *
     * @returns ListHyperNodesResponse
     *
     * @param ListHyperNodesRequest $request
     *
     * @return ListHyperNodesResponse
     */
    public function listHyperNodes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listHyperNodesWithOptions($request, $runtime);
    }

    /**
     * Lists available images.
     *
     * @param request - ListImagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListImagesResponse
     *
     * @param ListImagesRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return ListImagesResponse
     */
    public function listImagesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->architecture) {
            @$body['Architecture'] = $request->architecture;
        }

        if (null !== $request->imageVersion) {
            @$body['ImageVersion'] = $request->imageVersion;
        }

        if (null !== $request->platform) {
            @$body['Platform'] = $request->platform;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListImages',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListImagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists available images.
     *
     * @param request - ListImagesRequest
     *
     * @returns ListImagesResponse
     *
     * @param ListImagesRequest $request
     *
     * @return ListImagesResponse
     */
    public function listImages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listImagesWithOptions($request, $runtime);
    }

    /**
     * Queries the network configurations for machine types.
     *
     * @param tmpReq - ListMachineNetworkInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMachineNetworkInfoResponse
     *
     * @param ListMachineNetworkInfoRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return ListMachineNetworkInfoResponse
     */
    public function listMachineNetworkInfoWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListMachineNetworkInfoShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->machineHpnInfo) {
            $request->machineHpnInfoShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->machineHpnInfo, 'MachineHpnInfo', 'json');
        }

        $body = [];
        if (null !== $request->machineHpnInfoShrink) {
            @$body['MachineHpnInfo'] = $request->machineHpnInfoShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListMachineNetworkInfo',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListMachineNetworkInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the network configurations for machine types.
     *
     * @param request - ListMachineNetworkInfoRequest
     *
     * @returns ListMachineNetworkInfoResponse
     *
     * @param ListMachineNetworkInfoRequest $request
     *
     * @return ListMachineNetworkInfoResponse
     */
    public function listMachineNetworkInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listMachineNetworkInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the list of available machine types.
     *
     * @param request - ListMachineTypesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMachineTypesResponse
     *
     * @param ListMachineTypesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListMachineTypesResponse
     */
    public function listMachineTypesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListMachineTypes',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListMachineTypesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of available machine types.
     *
     * @param request - ListMachineTypesRequest
     *
     * @returns ListMachineTypesResponse
     *
     * @param ListMachineTypesRequest $request
     *
     * @return ListMachineTypesResponse
     */
    public function listMachineTypes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listMachineTypesWithOptions($request, $runtime);
    }

    /**
     * Lists network tests.
     *
     * @param request - ListNetTestResultsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNetTestResultsResponse
     *
     * @param ListNetTestResultsRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListNetTestResultsResponse
     */
    public function listNetTestResultsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->netTestType) {
            @$body['NetTestType'] = $request->netTestType;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListNetTestResults',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNetTestResultsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists network tests.
     *
     * @param request - ListNetTestResultsRequest
     *
     * @returns ListNetTestResultsResponse
     *
     * @param ListNetTestResultsRequest $request
     *
     * @return ListNetTestResultsResponse
     */
    public function listNetTestResults($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNetTestResultsWithOptions($request, $runtime);
    }

    /**
     * Queries nodes with configuration drift within a node group and the drift details.
     *
     * @remarks
     * Compares the node group configuration template with the actual configuration of each node, and returns all nodes with configuration inconsistencies, along with the drift type, before-and-after values, and the required action level for refreshing each inconsistent property. This is a read-only operation.
     *
     * @param tmpReq - ListNodeGroupDriftedNodesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNodeGroupDriftedNodesResponse
     *
     * @param ListNodeGroupDriftedNodesRequest $tmpReq
     * @param RuntimeOptions                   $runtime
     *
     * @return ListNodeGroupDriftedNodesResponse
     */
    public function listNodeGroupDriftedNodesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListNodeGroupDriftedNodesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->nodeIds) {
            $request->nodeIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodeIds, 'NodeIds', 'json');
        }

        $body = [];
        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->nodeGroupId) {
            @$body['NodeGroupId'] = $request->nodeGroupId;
        }

        if (null !== $request->nodeIdsShrink) {
            @$body['NodeIds'] = $request->nodeIdsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListNodeGroupDriftedNodes',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNodeGroupDriftedNodesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries nodes with configuration drift within a node group and the drift details.
     *
     * @remarks
     * Compares the node group configuration template with the actual configuration of each node, and returns all nodes with configuration inconsistencies, along with the drift type, before-and-after values, and the required action level for refreshing each inconsistent property. This is a read-only operation.
     *
     * @param request - ListNodeGroupDriftedNodesRequest
     *
     * @returns ListNodeGroupDriftedNodesResponse
     *
     * @param ListNodeGroupDriftedNodesRequest $request
     *
     * @return ListNodeGroupDriftedNodesResponse
     */
    public function listNodeGroupDriftedNodes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNodeGroupDriftedNodesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of node group configuration refresh tasks by paging.
     *
     * @remarks
     * If you do not know which node group has refresh tasks, you can use conditional query. The task list contains only summary information. To query task details, use the DescribeNodeGroupRefreshTask operation.
     *
     * @param tmpReq - ListNodeGroupRefreshTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNodeGroupRefreshTasksResponse
     *
     * @param ListNodeGroupRefreshTasksRequest $tmpReq
     * @param RuntimeOptions                   $runtime
     *
     * @return ListNodeGroupRefreshTasksResponse
     */
    public function listNodeGroupRefreshTasksWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListNodeGroupRefreshTasksShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->statuses) {
            $request->statusesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->statuses, 'Statuses', 'json');
        }

        $body = [];
        if (null !== $request->clusterId) {
            @$body['ClusterId'] = $request->clusterId;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->nodeGroupId) {
            @$body['NodeGroupId'] = $request->nodeGroupId;
        }

        if (null !== $request->statusesShrink) {
            @$body['Statuses'] = $request->statusesShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListNodeGroupRefreshTasks',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNodeGroupRefreshTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of node group configuration refresh tasks by paging.
     *
     * @remarks
     * If you do not know which node group has refresh tasks, you can use conditional query. The task list contains only summary information. To query task details, use the DescribeNodeGroupRefreshTask operation.
     *
     * @param request - ListNodeGroupRefreshTasksRequest
     *
     * @returns ListNodeGroupRefreshTasksResponse
     *
     * @param ListNodeGroupRefreshTasksRequest $request
     *
     * @return ListNodeGroupRefreshTasksResponse
     */
    public function listNodeGroupRefreshTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNodeGroupRefreshTasksWithOptions($request, $runtime);
    }

    /**
     * Queries the node group information in a cluster.
     *
     * @param request - ListNodeGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNodeGroupsResponse
     *
     * @param ListNodeGroupsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ListNodeGroupsResponse
     */
    public function listNodeGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clusterId) {
            @$body['ClusterId'] = $request->clusterId;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->nodeGroupId) {
            @$body['NodeGroupId'] = $request->nodeGroupId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListNodeGroups',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNodeGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the node group information in a cluster.
     *
     * @param request - ListNodeGroupsRequest
     *
     * @returns ListNodeGroupsResponse
     *
     * @param ListNodeGroupsRequest $request
     *
     * @return ListNodeGroupsResponse
     */
    public function listNodeGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNodeGroupsWithOptions($request, $runtime);
    }

    /**
     * Queries system logs.
     *
     * @param request - ListSyslogsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSyslogsResponse
     *
     * @param ListSyslogsRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return ListSyslogsResponse
     */
    public function listSyslogsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->fromTime) {
            @$body['FromTime'] = $request->fromTime;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->nodeId) {
            @$body['NodeId'] = $request->nodeId;
        }

        if (null !== $request->query) {
            @$body['Query'] = $request->query;
        }

        if (null !== $request->reverse) {
            @$body['Reverse'] = $request->reverse;
        }

        if (null !== $request->toTime) {
            @$body['ToTime'] = $request->toTime;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListSyslogs',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListSyslogsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries system logs.
     *
     * @param request - ListSyslogsRequest
     *
     * @returns ListSyslogsResponse
     *
     * @param ListSyslogsRequest $request
     *
     * @return ListSyslogsResponse
     */
    public function listSyslogs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listSyslogsWithOptions($request, $runtime);
    }

    /**
     * Queries the tags that are attached to resources.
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
        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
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
            'version' => '2022-12-15',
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
     * Queries the tags that are attached to resources.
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
     * Query the cluster types available to the user.
     *
     * @remarks
     * An interface for creating a session, which returns the front-end EndPoint and initiates a periodic task to track the session status
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUserClusterTypesResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return ListUserClusterTypesResponse
     */
    public function listUserClusterTypesWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'ListUserClusterTypes',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListUserClusterTypesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Query the cluster types available to the user.
     *
     * @remarks
     * An interface for creating a session, which returns the front-end EndPoint and initiates a periodic task to track the session status
     *
     * @returns ListUserClusterTypesResponse
     *
     * @return ListUserClusterTypesResponse
     */
    public function listUserClusterTypes()
    {
        $runtime = new RuntimeOptions([]);

        return $this->listUserClusterTypesWithOptions($runtime);
    }

    /**
     * Queries a list of VSCs.
     *
     * @param tmpReq - ListVscsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVscsResponse
     *
     * @param ListVscsRequest $tmpReq
     * @param RuntimeOptions  $runtime
     *
     * @return ListVscsResponse
     */
    public function listVscsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListVscsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->nodeIds) {
            $request->nodeIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodeIds, 'NodeIds', 'json');
        }

        $query = [];
        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $body = [];
        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->nodeIdsShrink) {
            @$body['NodeIds'] = $request->nodeIdsShrink;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->vscName) {
            @$body['VscName'] = $request->vscName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListVscs',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListVscsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of VSCs.
     *
     * @param request - ListVscsRequest
     *
     * @returns ListVscsResponse
     *
     * @param ListVscsRequest $request
     *
     * @return ListVscsResponse
     */
    public function listVscs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listVscsWithOptions($request, $runtime);
    }

    /**
     * Restarts or starts a machine.
     *
     * @param tmpReq - RebootNodesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RebootNodesResponse
     *
     * @param RebootNodesRequest $tmpReq
     * @param RuntimeOptions     $runtime
     *
     * @return RebootNodesResponse
     */
    public function rebootNodesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new RebootNodesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->nodes) {
            $request->nodesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodes, 'Nodes', 'json');
        }

        $body = [];
        if (null !== $request->clusterId) {
            @$body['ClusterId'] = $request->clusterId;
        }

        if (null !== $request->ignoreFailedNodeTasks) {
            @$body['IgnoreFailedNodeTasks'] = $request->ignoreFailedNodeTasks;
        }

        if (null !== $request->nodesShrink) {
            @$body['Nodes'] = $request->nodesShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RebootNodes',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RebootNodesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Restarts or starts a machine.
     *
     * @param request - RebootNodesRequest
     *
     * @returns RebootNodesResponse
     *
     * @param RebootNodesRequest $request
     *
     * @return RebootNodesResponse
     */
    public function rebootNodes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->rebootNodesWithOptions($request, $runtime);
    }

    /**
     * Refreshes node group configurations to existing nodes. Manually triggers the node group configuration to take effect on existing nodes. After node group properties are changed, existing nodes do not perform automatic synchronization by default, which causes configuration drift. You can call this operation to refresh node properties. The operation returns an asynchronous refresh task ID, and the result can be queried through DescribeNodeGroupRefreshTask.
     *
     * @remarks
     * Manually triggers the node group configuration to take effect on existing nodes. After node group properties are changed, existing nodes do not perform automatic synchronization by default, which causes configuration drift. You can call this operation to refresh node properties. The operation returns an asynchronous refresh task ID, and the result can be queried through DescribeNodeGroupRefreshTask.
     * Limits:
     * - A node group can have only one running node group configuration refresh task at a time.
     * - When the asynchronous task executes the refresh, if a node is not in the "In Use" state, the refresh of that node is failed.
     * <warning>Currently, only the RamRoleName property is supported for refresh.</warning>
     *
     * @param tmpReq - RefreshNodeGroupNodesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RefreshNodeGroupNodesResponse
     *
     * @param RefreshNodeGroupNodesRequest $tmpReq
     * @param RuntimeOptions               $runtime
     *
     * @return RefreshNodeGroupNodesResponse
     */
    public function refreshNodeGroupNodesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new RefreshNodeGroupNodesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->nodeIds) {
            $request->nodeIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodeIds, 'NodeIds', 'json');
        }

        $body = [];
        if (null !== $request->maxDisruptiveAction) {
            @$body['MaxDisruptiveAction'] = $request->maxDisruptiveAction;
        }

        if (null !== $request->nodeGroupId) {
            @$body['NodeGroupId'] = $request->nodeGroupId;
        }

        if (null !== $request->nodeIdsShrink) {
            @$body['NodeIds'] = $request->nodeIdsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RefreshNodeGroupNodes',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RefreshNodeGroupNodesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Refreshes node group configurations to existing nodes. Manually triggers the node group configuration to take effect on existing nodes. After node group properties are changed, existing nodes do not perform automatic synchronization by default, which causes configuration drift. You can call this operation to refresh node properties. The operation returns an asynchronous refresh task ID, and the result can be queried through DescribeNodeGroupRefreshTask.
     *
     * @remarks
     * Manually triggers the node group configuration to take effect on existing nodes. After node group properties are changed, existing nodes do not perform automatic synchronization by default, which causes configuration drift. You can call this operation to refresh node properties. The operation returns an asynchronous refresh task ID, and the result can be queried through DescribeNodeGroupRefreshTask.
     * Limits:
     * - A node group can have only one running node group configuration refresh task at a time.
     * - When the asynchronous task executes the refresh, if a node is not in the "In Use" state, the refresh of that node is failed.
     * <warning>Currently, only the RamRoleName property is supported for refresh.</warning>
     *
     * @param request - RefreshNodeGroupNodesRequest
     *
     * @returns RefreshNodeGroupNodesResponse
     *
     * @param RefreshNodeGroupNodesRequest $request
     *
     * @return RefreshNodeGroupNodesResponse
     */
    public function refreshNodeGroupNodes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->refreshNodeGroupNodesWithOptions($request, $runtime);
    }

    /**
     * Reinstalls machines.
     *
     * @param tmpReq - ReimageNodesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReimageNodesResponse
     *
     * @param ReimageNodesRequest $tmpReq
     * @param RuntimeOptions      $runtime
     *
     * @return ReimageNodesResponse
     */
    public function reimageNodesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ReimageNodesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->nodes) {
            $request->nodesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodes, 'Nodes', 'json');
        }

        $body = [];
        if (null !== $request->clusterId) {
            @$body['ClusterId'] = $request->clusterId;
        }

        if (null !== $request->ignoreFailedNodeTasks) {
            @$body['IgnoreFailedNodeTasks'] = $request->ignoreFailedNodeTasks;
        }

        if (null !== $request->nodesShrink) {
            @$body['Nodes'] = $request->nodesShrink;
        }

        if (null !== $request->userData) {
            @$body['UserData'] = $request->userData;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ReimageNodes',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReimageNodesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Reinstalls machines.
     *
     * @param request - ReimageNodesRequest
     *
     * @returns ReimageNodesResponse
     *
     * @param ReimageNodesRequest $request
     *
     * @return ReimageNodesResponse
     */
    public function reimageNodes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->reimageNodesWithOptions($request, $runtime);
    }

    /**
     * Reports faults for abnormal nodes.
     *
     * @remarks
     * 1. Creates a session, returns the frontend endpoint, and starts a periodic task to track the session status.
     * 2. When multiple nodes are reported at a time, the entire batch is processed within the same transaction. If any node fails the validation, the entire batch fails. Partial acceptance or partial failure does not occur.
     *
     * @param request - ReportNodeStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReportNodeStatusResponse
     *
     * @param ReportNodeStatusRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ReportNodeStatusResponse
     */
    public function reportNodeStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->diagnosisType) {
            @$body['DiagnosisType'] = $request->diagnosisType;
        }

        if (null !== $request->nodeId) {
            @$body['NodeId'] = $request->nodeId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ReportNodeStatus',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReportNodeStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Reports faults for abnormal nodes.
     *
     * @remarks
     * 1. Creates a session, returns the frontend endpoint, and starts a periodic task to track the session status.
     * 2. When multiple nodes are reported at a time, the entire batch is processed within the same transaction. If any node fails the validation, the entire batch fails. Partial acceptance or partial failure does not occur.
     *
     * @param request - ReportNodeStatusRequest
     *
     * @returns ReportNodeStatusResponse
     *
     * @param ReportNodeStatusRequest $request
     *
     * @return ReportNodeStatusResponse
     */
    public function reportNodeStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->reportNodeStatusWithOptions($request, $runtime);
    }

    /**
     * Reports node exceptions.
     *
     * @remarks
     * Creates a session, returns the frontend endpoint, and starts a periodic task to track the session status.
     *
     * @param tmpReq - ReportNodesStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReportNodesStatusResponse
     *
     * @param ReportNodesStatusRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return ReportNodesStatusResponse
     */
    public function reportNodesStatusWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ReportNodesStatusShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->nodes) {
            $request->nodesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodes, 'Nodes', 'json');
        }

        $body = [];
        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->endTime) {
            @$body['EndTime'] = $request->endTime;
        }

        if (null !== $request->issueCategory) {
            @$body['IssueCategory'] = $request->issueCategory;
        }

        if (null !== $request->nodesShrink) {
            @$body['Nodes'] = $request->nodesShrink;
        }

        if (null !== $request->reason) {
            @$body['Reason'] = $request->reason;
        }

        if (null !== $request->startTime) {
            @$body['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ReportNodesStatus',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReportNodesStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Reports node exceptions.
     *
     * @remarks
     * Creates a session, returns the frontend endpoint, and starts a periodic task to track the session status.
     *
     * @param request - ReportNodesStatusRequest
     *
     * @returns ReportNodesStatusResponse
     *
     * @param ReportNodesStatusRequest $request
     *
     * @return ReportNodesStatusResponse
     */
    public function reportNodesStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->reportNodesStatusWithOptions($request, $runtime);
    }

    /**
     * Executes a shell script on one or more Lingjun nodes.
     *
     * @param tmpReq - RunCommandRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RunCommandResponse
     *
     * @param RunCommandRequest $tmpReq
     * @param RuntimeOptions    $runtime
     *
     * @return RunCommandResponse
     */
    public function runCommandWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new RunCommandShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->nodeIdList) {
            $request->nodeIdListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodeIdList, 'NodeIdList', 'json');
        }

        if (null !== $tmpReq->parameters) {
            $request->parametersShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->parameters, 'Parameters', 'json');
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->commandContent) {
            @$body['CommandContent'] = $request->commandContent;
        }

        if (null !== $request->commandId) {
            @$body['CommandId'] = $request->commandId;
        }

        if (null !== $request->contentEncoding) {
            @$body['ContentEncoding'] = $request->contentEncoding;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->enableParameter) {
            @$body['EnableParameter'] = $request->enableParameter;
        }

        if (null !== $request->frequency) {
            @$body['Frequency'] = $request->frequency;
        }

        if (null !== $request->launcher) {
            @$body['Launcher'] = $request->launcher;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->nodeIdListShrink) {
            @$body['NodeIdList'] = $request->nodeIdListShrink;
        }

        if (null !== $request->parametersShrink) {
            @$body['Parameters'] = $request->parametersShrink;
        }

        if (null !== $request->repeatMode) {
            @$body['RepeatMode'] = $request->repeatMode;
        }

        if (null !== $request->terminationMode) {
            @$body['TerminationMode'] = $request->terminationMode;
        }

        if (null !== $request->timeout) {
            @$body['Timeout'] = $request->timeout;
        }

        if (null !== $request->username) {
            @$body['Username'] = $request->username;
        }

        if (null !== $request->workingDir) {
            @$body['WorkingDir'] = $request->workingDir;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RunCommand',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RunCommandResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Executes a shell script on one or more Lingjun nodes.
     *
     * @param request - RunCommandRequest
     *
     * @returns RunCommandResponse
     *
     * @param RunCommandRequest $request
     *
     * @return RunCommandResponse
     */
    public function runCommand($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->runCommandWithOptions($request, $runtime);
    }

    /**
     * Delivers a remote file to one or more Lingjun nodes.
     *
     * @param tmpReq - SendFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendFileResponse
     *
     * @param SendFileRequest $tmpReq
     * @param RuntimeOptions  $runtime
     *
     * @return SendFileResponse
     */
    public function sendFileWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SendFileShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->nodeIdList) {
            $request->nodeIdListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodeIdList, 'NodeIdList', 'json');
        }

        $body = [];
        if (null !== $request->content) {
            @$body['Content'] = $request->content;
        }

        if (null !== $request->contentType) {
            @$body['ContentType'] = $request->contentType;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->fileGroup) {
            @$body['FileGroup'] = $request->fileGroup;
        }

        if (null !== $request->fileMode) {
            @$body['FileMode'] = $request->fileMode;
        }

        if (null !== $request->fileOwner) {
            @$body['FileOwner'] = $request->fileOwner;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->nodeIdListShrink) {
            @$body['NodeIdList'] = $request->nodeIdListShrink;
        }

        if (null !== $request->overwrite) {
            @$body['Overwrite'] = $request->overwrite;
        }

        if (null !== $request->targetDir) {
            @$body['TargetDir'] = $request->targetDir;
        }

        if (null !== $request->timeout) {
            @$body['Timeout'] = $request->timeout;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SendFile',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Delivers a remote file to one or more Lingjun nodes.
     *
     * @param request - SendFileRequest
     *
     * @returns SendFileResponse
     *
     * @param SendFileRequest $request
     *
     * @return SendFileResponse
     */
    public function sendFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendFileWithOptions($request, $runtime);
    }

    /**
     * Scales in a Lingjun cluster.
     *
     * @param tmpReq - ShrinkClusterRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ShrinkClusterResponse
     *
     * @param ShrinkClusterRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return ShrinkClusterResponse
     */
    public function shrinkClusterWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ShrinkClusterShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->nodeGroups) {
            $request->nodeGroupsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodeGroups, 'NodeGroups', 'json');
        }

        $body = [];
        if (null !== $request->clusterId) {
            @$body['ClusterId'] = $request->clusterId;
        }

        if (null !== $request->ignoreFailedNodeTasks) {
            @$body['IgnoreFailedNodeTasks'] = $request->ignoreFailedNodeTasks;
        }

        if (null !== $request->nodeGroupsShrink) {
            @$body['NodeGroups'] = $request->nodeGroupsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ShrinkCluster',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ShrinkClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Scales in a Lingjun cluster.
     *
     * @param request - ShrinkClusterRequest
     *
     * @returns ShrinkClusterResponse
     *
     * @param ShrinkClusterRequest $request
     *
     * @return ShrinkClusterResponse
     */
    public function shrinkCluster($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->shrinkClusterWithOptions($request, $runtime);
    }

    /**
     * Stops the O\\\\\\&M assistant command execution.
     *
     * @param tmpReq - StopInvocationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopInvocationResponse
     *
     * @param StopInvocationRequest $tmpReq
     * @param RuntimeOptions        $runtime
     *
     * @return StopInvocationResponse
     */
    public function stopInvocationWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new StopInvocationShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->nodeIdList) {
            $request->nodeIdListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodeIdList, 'NodeIdList', 'json');
        }

        $body = [];
        if (null !== $request->invokeId) {
            @$body['InvokeId'] = $request->invokeId;
        }

        if (null !== $request->nodeIdListShrink) {
            @$body['NodeIdList'] = $request->nodeIdListShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'StopInvocation',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StopInvocationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops the O\\\\\\&M assistant command execution.
     *
     * @param request - StopInvocationRequest
     *
     * @returns StopInvocationResponse
     *
     * @param StopInvocationRequest $request
     *
     * @return StopInvocationResponse
     */
    public function stopInvocation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->stopInvocationWithOptions($request, $runtime);
    }

    /**
     * Stops an ongoing fault reporting diagnostics process after a user initiates a fault report.
     *
     * @remarks
     * Stops an ongoing fault reporting diagnostics process. Before calling this operation, initiate a fault report for the abnormal node by calling ReportNodeStatus, and use the returned ReportId as the ReportId for this operation.
     *
     * @param request - StopNodeDiagnosticRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopNodeDiagnosticResponse
     *
     * @param StopNodeDiagnosticRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return StopNodeDiagnosticResponse
     */
    public function stopNodeDiagnosticWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->reportId) {
            @$body['ReportId'] = $request->reportId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'StopNodeDiagnostic',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StopNodeDiagnosticResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops an ongoing fault reporting diagnostics process after a user initiates a fault report.
     *
     * @remarks
     * Stops an ongoing fault reporting diagnostics process. Before calling this operation, initiate a fault report for the abnormal node by calling ReportNodeStatus, and use the returned ReportId as the ReportId for this operation.
     *
     * @param request - StopNodeDiagnosticRequest
     *
     * @returns StopNodeDiagnosticResponse
     *
     * @param StopNodeDiagnosticRequest $request
     *
     * @return StopNodeDiagnosticResponse
     */
    public function stopNodeDiagnostic($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->stopNodeDiagnosticWithOptions($request, $runtime);
    }

    /**
     * Stops nodes.
     *
     * @param tmpReq - StopNodesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopNodesResponse
     *
     * @param StopNodesRequest $tmpReq
     * @param RuntimeOptions   $runtime
     *
     * @return StopNodesResponse
     */
    public function stopNodesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new StopNodesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->nodes) {
            $request->nodesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodes, 'Nodes', 'json');
        }

        $body = [];
        if (null !== $request->ignoreFailedNodeTasks) {
            @$body['IgnoreFailedNodeTasks'] = $request->ignoreFailedNodeTasks;
        }

        if (null !== $request->nodesShrink) {
            @$body['Nodes'] = $request->nodesShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'StopNodes',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StopNodesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops nodes.
     *
     * @param request - StopNodesRequest
     *
     * @returns StopNodesResponse
     *
     * @param StopNodesRequest $request
     *
     * @return StopNodesResponse
     */
    public function stopNodes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->stopNodesWithOptions($request, $runtime);
    }

    /**
     * Applies tags to resources.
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
        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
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
            'version' => '2022-12-15',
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
     * Applies tags to resources.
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
     * Removes custom tags from resources.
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

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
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
            'version' => '2022-12-15',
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
     * Removes custom tags from resources.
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

    /**
     * Modifies the attributes of nodes.
     *
     * @param tmpReq - UpdateNodeAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateNodeAttributeResponse
     *
     * @param UpdateNodeAttributeRequest $tmpReq
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateNodeAttributeResponse
     */
    public function updateNodeAttributeWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateNodeAttributeShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->networkOptions) {
            $request->networkOptionsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->networkOptions, 'NetworkOptions', 'json');
        }

        if (null !== $tmpReq->nodeIds) {
            $request->nodeIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->nodeIds, 'NodeIds', 'json');
        }

        $query = [];
        if (null !== $request->ignoreFailedNodeTasks) {
            @$query['IgnoreFailedNodeTasks'] = $request->ignoreFailedNodeTasks;
        }

        $body = [];
        if (null !== $request->keyPairName) {
            @$body['KeyPairName'] = $request->keyPairName;
        }

        if (null !== $request->loginPassword) {
            @$body['LoginPassword'] = $request->loginPassword;
        }

        if (null !== $request->networkOptionsShrink) {
            @$body['NetworkOptions'] = $request->networkOptionsShrink;
        }

        if (null !== $request->nodeIdsShrink) {
            @$body['NodeIds'] = $request->nodeIdsShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateNodeAttribute',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateNodeAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the attributes of nodes.
     *
     * @param request - UpdateNodeAttributeRequest
     *
     * @returns UpdateNodeAttributeResponse
     *
     * @param UpdateNodeAttributeRequest $request
     *
     * @return UpdateNodeAttributeResponse
     */
    public function updateNodeAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateNodeAttributeWithOptions($request, $runtime);
    }

    /**
     * Updates a node group.
     *
     * @remarks
     * Creates a session, returns the frontend endpoint, and starts a periodic task to track the session status.
     *
     * @param tmpReq - UpdateNodeGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateNodeGroupResponse
     *
     * @param UpdateNodeGroupRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateNodeGroupResponse
     */
    public function updateNodeGroupWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateNodeGroupShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->networkOptions) {
            $request->networkOptionsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->networkOptions, 'NetworkOptions', 'json');
        }

        if (null !== $tmpReq->systemDisk) {
            $request->systemDiskShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->systemDisk, 'SystemDisk', 'json');
        }

        $body = [];
        if (null !== $request->fileSystemMountEnabled) {
            @$body['FileSystemMountEnabled'] = $request->fileSystemMountEnabled;
        }

        if (null !== $request->imageId) {
            @$body['ImageId'] = $request->imageId;
        }

        if (null !== $request->keyPairName) {
            @$body['KeyPairName'] = $request->keyPairName;
        }

        if (null !== $request->loginPassword) {
            @$body['LoginPassword'] = $request->loginPassword;
        }

        if (null !== $request->networkOptionsShrink) {
            @$body['NetworkOptions'] = $request->networkOptionsShrink;
        }

        if (null !== $request->newNodeGroupName) {
            @$body['NewNodeGroupName'] = $request->newNodeGroupName;
        }

        if (null !== $request->nodeGroupId) {
            @$body['NodeGroupId'] = $request->nodeGroupId;
        }

        if (null !== $request->ramRoleName) {
            @$body['RamRoleName'] = $request->ramRoleName;
        }

        if (null !== $request->systemDiskShrink) {
            @$body['SystemDisk'] = $request->systemDiskShrink;
        }

        if (null !== $request->userData) {
            @$body['UserData'] = $request->userData;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateNodeGroup',
            'version' => '2022-12-15',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateNodeGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a node group.
     *
     * @remarks
     * Creates a session, returns the frontend endpoint, and starts a periodic task to track the session status.
     *
     * @param request - UpdateNodeGroupRequest
     *
     * @returns UpdateNodeGroupResponse
     *
     * @param UpdateNodeGroupRequest $request
     *
     * @return UpdateNodeGroupResponse
     */
    public function updateNodeGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateNodeGroupWithOptions($request, $runtime);
    }
}
