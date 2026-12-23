<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Nis\V20211216;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Nis\V20211216\Models\AddNisTrafficAnalyzerDataMappingRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\AddNisTrafficAnalyzerDataMappingResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\CreateAndAnalyzeNetworkPathRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\CreateAndAnalyzeNetworkPathResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\CreateNetworkPathRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\CreateNetworkPathResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\CreateNetworkReachableAnalysisRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\CreateNetworkReachableAnalysisResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\DeleteNetworkPathRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\DeleteNetworkPathResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\DeleteNetworkPathShrinkRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\DeleteNetworkReachableAnalysisRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\DeleteNetworkReachableAnalysisResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\DeleteNetworkReachableAnalysisShrinkRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\DeleteNisInspectionReportRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\DeleteNisInspectionReportResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\DeleteNisInspectionTaskRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\DeleteNisInspectionTaskResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\DescribeNisInspectionRecommendationResourcesRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\DescribeNisInspectionRecommendationResourcesResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\DescribeNisInspectionReportCheckItemsRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\DescribeNisInspectionReportCheckItemsResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\DescribeNisInspectionReportCheckItemsShrinkRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\DescribeNisInspectionReportStatusRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\DescribeNisInspectionReportStatusResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\DescribeNisInspectionReportSummaryRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\DescribeNisInspectionReportSummaryResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\DescribeNisInspectionTaskRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\DescribeNisInspectionTaskResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\DescribeNisTrafficRankingRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\DescribeNisTrafficRankingResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetInternetTupleRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetInternetTupleResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetInternetTupleShrinkRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetNatTopNRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetNatTopNResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetNetworkReachableAnalysisRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetNetworkReachableAnalysisResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetNisNetworkMetricsRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetNisNetworkMetricsResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetNisNetworkMetricsShrinkRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetNisNetworkRankingRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetNisNetworkRankingResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetNisNetworkRankingShrinkRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetNisTrafficMetricsRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetNisTrafficMetricsResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetNisTrafficMetricsShrinkRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetTransitRouterFlowTopNRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetTransitRouterFlowTopNResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetTransitRouterFlowTopNShrinkRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetVbrFlowTopNRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetVbrFlowTopNResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\GetVbrFlowTopNShrinkRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\ListNisInspectionResourceTypeResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\ListNisInspectionTaskReportsRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\ListNisInspectionTaskReportsResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\ListNisInspectionTasksRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\ListNisInspectionTasksResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\ListNisTrafficAnalyzerDataMappingsRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\ListNisTrafficAnalyzerDataMappingsResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\ModifyNisTrafficAnalyzerDataMappingRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\ModifyNisTrafficAnalyzerDataMappingResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\RemoveNisTrafficAnalyzerDataMappingRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\RemoveNisTrafficAnalyzerDataMappingResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\SendNapalStreamMessageRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\SendNapalStreamMessageResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\SendNapalStreamMessageShrinkRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\StartNisInspectionTaskRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\StartNisInspectionTaskResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\StartNisTrafficRankingRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\StartNisTrafficRankingResponse;
use AlibabaCloud\SDK\Nis\V20211216\Models\StartNisTrafficRankingShrinkRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\UpdateNisInspectionTaskRequest;
use AlibabaCloud\SDK\Nis\V20211216\Models\UpdateNisInspectionTaskResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Nis extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'nis';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'cn-shanghai' => 'nis.aliyuncs.com',
            'ap-southeast-1' => 'nis-intl.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('nis', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * 将已有数据源关联到指定流量分析器，返回新建映射的 ID、名称和分析器 ID。
     *
     * @remarks
     * 调用本接口，将已有数据源关联到指定流量分析器。
     * 调用前请确保：
     * - 流量分析器存在、属于当前调用账号，且处于允许添加数据源的状态。
     * - 数据源存在，类型、地域、版本和状态满足接入要求。
     * - 数据源的聚合间隔不大于流量分析器配置中的最小统计间隔。
     * - 数据源尚未建立映射。同一数据源不能重复关联，也不能同时关联到多个流量分析器。
     * 类型相关限制：
     * - `TrFlowlog`：流日志版本需要不低于 3，分析器不能仅配置一元组分析。
     * - `CbwpMetric`：分析器需要包含一元组分析配置。
     * 接口返回成功表示映射已创建，不能据此判断分析结果已产生。请调用 `ListNisTrafficAnalyzerDataMappings` 核对映射。
     * 如需预检查，将 `DryRun` 设置为 `true`。收到 `DryRunOperation` 表示预检查通过，本次未创建映射；实际创建时再提交 `DryRun=false` 的请求。若返回 `DuplicatedParam.DataSourceId`，请先查询已有映射，避免重复添加。
     *
     * @param request - AddNisTrafficAnalyzerDataMappingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddNisTrafficAnalyzerDataMappingResponse
     *
     * @param AddNisTrafficAnalyzerDataMappingRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return AddNisTrafficAnalyzerDataMappingResponse
     */
    public function addNisTrafficAnalyzerDataMappingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dataSourceId) {
            @$query['DataSourceId'] = $request->dataSourceId;
        }

        if (null !== $request->dataSourceOwnerId) {
            @$query['DataSourceOwnerId'] = $request->dataSourceOwnerId;
        }

        if (null !== $request->dataSourceRegionId) {
            @$query['DataSourceRegionId'] = $request->dataSourceRegionId;
        }

        if (null !== $request->dataSourceType) {
            @$query['DataSourceType'] = $request->dataSourceType;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->mappingName) {
            @$query['MappingName'] = $request->mappingName;
        }

        if (null !== $request->trafficAnalyzerId) {
            @$query['TrafficAnalyzerId'] = $request->trafficAnalyzerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddNisTrafficAnalyzerDataMapping',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddNisTrafficAnalyzerDataMappingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 将已有数据源关联到指定流量分析器，返回新建映射的 ID、名称和分析器 ID。
     *
     * @remarks
     * 调用本接口，将已有数据源关联到指定流量分析器。
     * 调用前请确保：
     * - 流量分析器存在、属于当前调用账号，且处于允许添加数据源的状态。
     * - 数据源存在，类型、地域、版本和状态满足接入要求。
     * - 数据源的聚合间隔不大于流量分析器配置中的最小统计间隔。
     * - 数据源尚未建立映射。同一数据源不能重复关联，也不能同时关联到多个流量分析器。
     * 类型相关限制：
     * - `TrFlowlog`：流日志版本需要不低于 3，分析器不能仅配置一元组分析。
     * - `CbwpMetric`：分析器需要包含一元组分析配置。
     * 接口返回成功表示映射已创建，不能据此判断分析结果已产生。请调用 `ListNisTrafficAnalyzerDataMappings` 核对映射。
     * 如需预检查，将 `DryRun` 设置为 `true`。收到 `DryRunOperation` 表示预检查通过，本次未创建映射；实际创建时再提交 `DryRun=false` 的请求。若返回 `DuplicatedParam.DataSourceId`，请先查询已有映射，避免重复添加。
     *
     * @param request - AddNisTrafficAnalyzerDataMappingRequest
     *
     * @returns AddNisTrafficAnalyzerDataMappingResponse
     *
     * @param AddNisTrafficAnalyzerDataMappingRequest $request
     *
     * @return AddNisTrafficAnalyzerDataMappingResponse
     */
    public function addNisTrafficAnalyzerDataMapping($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addNisTrafficAnalyzerDataMappingWithOptions($request, $runtime);
    }

    /**
     * Initiates a network reachability analysis task.
     *
     * @remarks
     * This operation initiates a reachability analysis task directly based on the specified source and destination information without creating a network analysis path. The analysis results are not recorded in the system. To retain the network path or reachability analysis task results in Network Intelligence Service (NIS), use the **CreateNetworkReachableAnalysis** operation.
     *
     * @param request - CreateAndAnalyzeNetworkPathRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAndAnalyzeNetworkPathResponse
     *
     * @param CreateAndAnalyzeNetworkPathRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return CreateAndAnalyzeNetworkPathResponse
     */
    public function createAndAnalyzeNetworkPathWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAndAnalyzeNetworkPath',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAndAnalyzeNetworkPathResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initiates a network reachability analysis task.
     *
     * @remarks
     * This operation initiates a reachability analysis task directly based on the specified source and destination information without creating a network analysis path. The analysis results are not recorded in the system. To retain the network path or reachability analysis task results in Network Intelligence Service (NIS), use the **CreateNetworkReachableAnalysis** operation.
     *
     * @param request - CreateAndAnalyzeNetworkPathRequest
     *
     * @returns CreateAndAnalyzeNetworkPathResponse
     *
     * @param CreateAndAnalyzeNetworkPathRequest $request
     *
     * @return CreateAndAnalyzeNetworkPathResponse
     */
    public function createAndAnalyzeNetworkPath($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAndAnalyzeNetworkPathWithOptions($request, $runtime);
    }

    /**
     * Creates a network analysis path for reachability analysis of cloud network paths.
     *
     * @remarks
     * - The **CreateNetworkPath** operation supports path creation across various networking scenarios and between multiple resources. After a path is created, its parameters are saved for repeated analysis.
     * - A single Alibaba Cloud account supports a maximum of 100 paths.
     *
     * @param request - CreateNetworkPathRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNetworkPathResponse
     *
     * @param CreateNetworkPathRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateNetworkPathResponse
     */
    public function createNetworkPathWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->networkPathDescription) {
            @$query['NetworkPathDescription'] = $request->networkPathDescription;
        }

        if (null !== $request->networkPathName) {
            @$query['NetworkPathName'] = $request->networkPathName;
        }

        if (null !== $request->protocol) {
            @$query['Protocol'] = $request->protocol;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->sourceAliUid) {
            @$query['SourceAliUid'] = $request->sourceAliUid;
        }

        if (null !== $request->sourceId) {
            @$query['SourceId'] = $request->sourceId;
        }

        if (null !== $request->sourceIpAddress) {
            @$query['SourceIpAddress'] = $request->sourceIpAddress;
        }

        if (null !== $request->sourcePort) {
            @$query['SourcePort'] = $request->sourcePort;
        }

        if (null !== $request->sourceType) {
            @$query['SourceType'] = $request->sourceType;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->targetAliUid) {
            @$query['TargetAliUid'] = $request->targetAliUid;
        }

        if (null !== $request->targetId) {
            @$query['TargetId'] = $request->targetId;
        }

        if (null !== $request->targetIpAddress) {
            @$query['TargetIpAddress'] = $request->targetIpAddress;
        }

        if (null !== $request->targetPort) {
            @$query['TargetPort'] = $request->targetPort;
        }

        if (null !== $request->targetType) {
            @$query['TargetType'] = $request->targetType;
        }

        if (null !== $request->useMultiAccount) {
            @$query['UseMultiAccount'] = $request->useMultiAccount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateNetworkPath',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateNetworkPathResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a network analysis path for reachability analysis of cloud network paths.
     *
     * @remarks
     * - The **CreateNetworkPath** operation supports path creation across various networking scenarios and between multiple resources. After a path is created, its parameters are saved for repeated analysis.
     * - A single Alibaba Cloud account supports a maximum of 100 paths.
     *
     * @param request - CreateNetworkPathRequest
     *
     * @returns CreateNetworkPathResponse
     *
     * @param CreateNetworkPathRequest $request
     *
     * @return CreateNetworkPathResponse
     */
    public function createNetworkPath($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createNetworkPathWithOptions($request, $runtime);
    }

    /**
     * Creates a network reachability analysis task.
     *
     * @remarks
     * - The **CreateNetworkReachableAnalysis** operation creates a reachability analysis task for the network path returned by the **CreateNetworkPath** operation and records the analysis results.
     *  - The **CreateNetworkReachableAnalysis** operation supports multiple analyses on the same network path.
     *  - An Alibaba Cloud account can create up to 1,000 reachability analysis records.
     *
     * @param request - CreateNetworkReachableAnalysisRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNetworkReachableAnalysisResponse
     *
     * @param CreateNetworkReachableAnalysisRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return CreateNetworkReachableAnalysisResponse
     */
    public function createNetworkReachableAnalysisWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->networkPathId) {
            @$query['NetworkPathId'] = $request->networkPathId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateNetworkReachableAnalysis',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateNetworkReachableAnalysisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a network reachability analysis task.
     *
     * @remarks
     * - The **CreateNetworkReachableAnalysis** operation creates a reachability analysis task for the network path returned by the **CreateNetworkPath** operation and records the analysis results.
     *  - The **CreateNetworkReachableAnalysis** operation supports multiple analyses on the same network path.
     *  - An Alibaba Cloud account can create up to 1,000 reachability analysis records.
     *
     * @param request - CreateNetworkReachableAnalysisRequest
     *
     * @returns CreateNetworkReachableAnalysisResponse
     *
     * @param CreateNetworkReachableAnalysisRequest $request
     *
     * @return CreateNetworkReachableAnalysisResponse
     */
    public function createNetworkReachableAnalysis($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createNetworkReachableAnalysisWithOptions($request, $runtime);
    }

    /**
     * Deletes a network analysis path.
     *
     * @param tmpReq - DeleteNetworkPathRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNetworkPathResponse
     *
     * @param DeleteNetworkPathRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteNetworkPathResponse
     */
    public function deleteNetworkPathWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteNetworkPathShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->networkPathIds) {
            $request->networkPathIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->networkPathIds, 'NetworkPathIds', 'json');
        }

        $query = [];
        if (null !== $request->networkPathIdsShrink) {
            @$query['NetworkPathIds'] = $request->networkPathIdsShrink;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteNetworkPath',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNetworkPathResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a network analysis path.
     *
     * @param request - DeleteNetworkPathRequest
     *
     * @returns DeleteNetworkPathResponse
     *
     * @param DeleteNetworkPathRequest $request
     *
     * @return DeleteNetworkPathResponse
     */
    public function deleteNetworkPath($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNetworkPathWithOptions($request, $runtime);
    }

    /**
     * Deletes a network reachability analysis task.
     *
     * @param tmpReq - DeleteNetworkReachableAnalysisRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNetworkReachableAnalysisResponse
     *
     * @param DeleteNetworkReachableAnalysisRequest $tmpReq
     * @param RuntimeOptions                        $runtime
     *
     * @return DeleteNetworkReachableAnalysisResponse
     */
    public function deleteNetworkReachableAnalysisWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteNetworkReachableAnalysisShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->networkReachableAnalysisIds) {
            $request->networkReachableAnalysisIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->networkReachableAnalysisIds, 'NetworkReachableAnalysisIds', 'json');
        }

        $query = [];
        if (null !== $request->networkReachableAnalysisIdsShrink) {
            @$query['NetworkReachableAnalysisIds'] = $request->networkReachableAnalysisIdsShrink;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteNetworkReachableAnalysis',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNetworkReachableAnalysisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a network reachability analysis task.
     *
     * @param request - DeleteNetworkReachableAnalysisRequest
     *
     * @returns DeleteNetworkReachableAnalysisResponse
     *
     * @param DeleteNetworkReachableAnalysisRequest $request
     *
     * @return DeleteNetworkReachableAnalysisResponse
     */
    public function deleteNetworkReachableAnalysis($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNetworkReachableAnalysisWithOptions($request, $runtime);
    }

    /**
     * Deletes an inspection report.
     *
     * @param request - DeleteNisInspectionReportRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNisInspectionReportResponse
     *
     * @param DeleteNisInspectionReportRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DeleteNisInspectionReportResponse
     */
    public function deleteNisInspectionReportWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->inspectionReportId) {
            @$query['InspectionReportId'] = $request->inspectionReportId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteNisInspectionReport',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNisInspectionReportResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an inspection report.
     *
     * @param request - DeleteNisInspectionReportRequest
     *
     * @returns DeleteNisInspectionReportResponse
     *
     * @param DeleteNisInspectionReportRequest $request
     *
     * @return DeleteNisInspectionReportResponse
     */
    public function deleteNisInspectionReport($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNisInspectionReportWithOptions($request, $runtime);
    }

    /**
     * Deletes an inspection task.
     *
     * @param request - DeleteNisInspectionTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNisInspectionTaskResponse
     *
     * @param DeleteNisInspectionTaskRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteNisInspectionTaskResponse
     */
    public function deleteNisInspectionTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->inspectionTaskId) {
            @$query['InspectionTaskId'] = $request->inspectionTaskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteNisInspectionTask',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteNisInspectionTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an inspection task.
     *
     * @param request - DeleteNisInspectionTaskRequest
     *
     * @returns DeleteNisInspectionTaskResponse
     *
     * @param DeleteNisInspectionTaskRequest $request
     *
     * @return DeleteNisInspectionTaskResponse
     */
    public function deleteNisInspectionTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteNisInspectionTaskWithOptions($request, $runtime);
    }

    /**
     * Queries the list of instances with exceptions in an inspection report.
     *
     * @param request - DescribeNisInspectionRecommendationResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNisInspectionRecommendationResourcesResponse
     *
     * @param DescribeNisInspectionRecommendationResourcesRequest $request
     * @param RuntimeOptions                                      $runtime
     *
     * @return DescribeNisInspectionRecommendationResourcesResponse
     */
    public function describeNisInspectionRecommendationResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->inspectionReportId) {
            @$query['InspectionReportId'] = $request->inspectionReportId;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->recommendationCode) {
            @$query['RecommendationCode'] = $request->recommendationCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeNisInspectionRecommendationResources',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNisInspectionRecommendationResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of instances with exceptions in an inspection report.
     *
     * @param request - DescribeNisInspectionRecommendationResourcesRequest
     *
     * @returns DescribeNisInspectionRecommendationResourcesResponse
     *
     * @param DescribeNisInspectionRecommendationResourcesRequest $request
     *
     * @return DescribeNisInspectionRecommendationResourcesResponse
     */
    public function describeNisInspectionRecommendationResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNisInspectionRecommendationResourcesWithOptions($request, $runtime);
    }

    /**
     * Queries the details of check items in an inspection report.
     *
     * @param tmpReq - DescribeNisInspectionReportCheckItemsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNisInspectionReportCheckItemsResponse
     *
     * @param DescribeNisInspectionReportCheckItemsRequest $tmpReq
     * @param RuntimeOptions                               $runtime
     *
     * @return DescribeNisInspectionReportCheckItemsResponse
     */
    public function describeNisInspectionReportCheckItemsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DescribeNisInspectionReportCheckItemsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->resourceType) {
            $request->resourceTypeShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceType, 'ResourceType', 'json');
        }

        if (null !== $tmpReq->riskLevel) {
            $request->riskLevelShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->riskLevel, 'RiskLevel', 'json');
        }

        $query = [];
        if (null !== $request->categoryCode) {
            @$query['CategoryCode'] = $request->categoryCode;
        }

        if (null !== $request->inspectionReportId) {
            @$query['InspectionReportId'] = $request->inspectionReportId;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceTypeShrink) {
            @$query['ResourceType'] = $request->resourceTypeShrink;
        }

        if (null !== $request->riskLevelShrink) {
            @$query['RiskLevel'] = $request->riskLevelShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeNisInspectionReportCheckItems',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNisInspectionReportCheckItemsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of check items in an inspection report.
     *
     * @param request - DescribeNisInspectionReportCheckItemsRequest
     *
     * @returns DescribeNisInspectionReportCheckItemsResponse
     *
     * @param DescribeNisInspectionReportCheckItemsRequest $request
     *
     * @return DescribeNisInspectionReportCheckItemsResponse
     */
    public function describeNisInspectionReportCheckItems($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNisInspectionReportCheckItemsWithOptions($request, $runtime);
    }

    /**
     * Queries the status of an inspection report.
     *
     * @param request - DescribeNisInspectionReportStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNisInspectionReportStatusResponse
     *
     * @param DescribeNisInspectionReportStatusRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return DescribeNisInspectionReportStatusResponse
     */
    public function describeNisInspectionReportStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->inspectionReportId) {
            @$query['InspectionReportId'] = $request->inspectionReportId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeNisInspectionReportStatus',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNisInspectionReportStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status of an inspection report.
     *
     * @param request - DescribeNisInspectionReportStatusRequest
     *
     * @returns DescribeNisInspectionReportStatusResponse
     *
     * @param DescribeNisInspectionReportStatusRequest $request
     *
     * @return DescribeNisInspectionReportStatusResponse
     */
    public function describeNisInspectionReportStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNisInspectionReportStatusWithOptions($request, $runtime);
    }

    /**
     * Queries the summary of an inspection report.
     *
     * @param request - DescribeNisInspectionReportSummaryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNisInspectionReportSummaryResponse
     *
     * @param DescribeNisInspectionReportSummaryRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return DescribeNisInspectionReportSummaryResponse
     */
    public function describeNisInspectionReportSummaryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->inspectionReportId) {
            @$query['InspectionReportId'] = $request->inspectionReportId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeNisInspectionReportSummary',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNisInspectionReportSummaryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the summary of an inspection report.
     *
     * @param request - DescribeNisInspectionReportSummaryRequest
     *
     * @returns DescribeNisInspectionReportSummaryResponse
     *
     * @param DescribeNisInspectionReportSummaryRequest $request
     *
     * @return DescribeNisInspectionReportSummaryResponse
     */
    public function describeNisInspectionReportSummary($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNisInspectionReportSummaryWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an inspection task.
     *
     * @param request - DescribeNisInspectionTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNisInspectionTaskResponse
     *
     * @param DescribeNisInspectionTaskRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeNisInspectionTaskResponse
     */
    public function describeNisInspectionTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->inspectionTaskId) {
            @$query['InspectionTaskId'] = $request->inspectionTaskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeNisInspectionTask',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNisInspectionTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an inspection task.
     *
     * @param request - DescribeNisInspectionTaskRequest
     *
     * @returns DescribeNisInspectionTaskResponse
     *
     * @param DescribeNisInspectionTaskRequest $request
     *
     * @return DescribeNisInspectionTaskResponse
     */
    public function describeNisInspectionTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNisInspectionTaskWithOptions($request, $runtime);
    }

    /**
     * Queries the NIS traffic ranking analysis results.
     *
     * @remarks
     * [Make sure that you fully understand the billing methods and pricing of NIS Traffic Analysis before you call this operation.](https://www.alibabacloud.com/help/en/nis/product-overview/billing-method-new-version)
     * Supported analysis scenarios:
     * - All VPC flow log network traffic analysis
     * - Public network VPC flow log network traffic analysis
     * - All TR flow log network traffic analysis
     * - Internet Shared Bandwidth metric analysis
     * ## VPC flow logs - All VPC flow log query and analysis results
     * ### Request parameters
     * | Name                | Type    | Required | Description                                                                 | Example                                      | Valid values |
     * |---------------------|---------|------|----------------------------------------------------------------------|---------------------------------------------|--------|
     * | NisTrafficRankingId | string  | Yes   | The ID of the network traffic analysis result.                                               | task-6462a7b4c4a54b****                     |        |
     * | NextToken           | string  | No   | The paging token. Set the value to the NextToken value returned from the previous API call.   | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                             | 20                                          |        |
     * ### Response parameters
     * | Name                | Type    | Description                                           | Example                                      | Valid values |
     * |---------------------|---------|------------------------------------------------|---------------------------------------------|--------|
     * | -                   | object  | The RPC response.                                    |                                             |        |
     * | RequestId           | string  | The request ID.                                       | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941        |        |
     * | NisTrafficRankingId | string  | The ID of the network traffic analysis result.                           | task-7619ecb1db9148bab9f4                   |        |
     * | Status              | string  | The running status of the node.                                 | Complete                                    |        |
     * | NextToken           | string  | The paging token for the next query.                       | LoeJLhK0fsDqYoXkXieZUqB2vWnccJtVnsyKu9KxFFOMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | The paging size. Valid values: 1 to 100. Default value: 20.       | 20                                          |        |
     * | TotalCount          | integer | The total number of returned entries.                               | 72                                          |        |
     * | FlowRankingList     | array   | The list of network traffic analysis results.                         |                                             |        |
     * #### FlowRankingList element structure
     * | Name               | Type   | Description                                                                                       | Example             | Valid values   |
     * |--------------------|--------|--------------------------------------------------------------------------------------------|--------------------|----------|
     * | RegionId           | string | The region where the flow log resides.                                                                           | cn-hangzhou        |          |
     * | VpcId              | string | The virtual private cloud (VPC) ID.                                                                        | vpc-m5ec6i0h5xss*** |         |
     * | VSwitchId          | string | The vSwitch ID.                                                                                | vsw-2zeekevlh****  |          |
     * | NetworkInterfaceId | string | The elastic network interface controller (NIC) ID.                                                                              | eni-8vbf2jxul***   |          |
     * | EcsId              | string | The ID of the management node ECS instance.                                                                     | i-uf6i1zi6yhq7h*** |          |
     * | TrafficPath        | string | The traffic path.                                                                                 | all                |          |
     * | Direction          | string | The traffic direction based on Alibaba Cloud network resource instances. Valid values:
     * ● in: inbound traffic.
     * ● out: outbound traffic.             | in                 | -in / -out |
     * | SourceIp           | string | The source IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                           | 47.92.245.***      |          |
     * | SourcePort         | string | The source port.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | 5432               |          |
     * | DestinationIp      | string | The destination IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                         | 192.168.***.0      |          |
     * | DestinationPort    | string | The destination port.
     * ● This field is returned only when 5-tuple statistics are collected.                                        | 23                 |          |
     * | Protocol           | string | The network protocol.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | TCP                |          |
     * | Bytes              | number | The bandwidth.                                                                                     | 100                |          |
     * | Packets            | number | The number of packets.                                                                                     | 100                |          |
     * | RoundTripTime      | number | The TCP round-trip time (RTT).                                                                                  | 2                  |          |
     * | BytesRate          | number | The traffic proportion.                                                                                 | 0.2                |          |
     * ---
     * ## VPC flow logs - Public network VPC flow log query and analysis results
     * ### Request parameters
     * | Name                | Type    | Required | Description                                                                 | Example                                      | Valid values |
     * |---------------------|---------|------|----------------------------------------------------------------------|---------------------------------------------|--------|
     * | NisTrafficRankingId | string  | Yes   | The ID of the network traffic analysis result.                                               | task-6462a7b4c4a54b****                     |        |
     * | NextToken           | string  | No   | The paging token. Set the value to the NextToken value returned from the previous API call.   | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                             | 20                                          |        |
     * ### Response parameters
     * | Name                | Type    | Description                                           | Example                                      | Valid values |
     * |---------------------|---------|------------------------------------------------|---------------------------------------------|--------|
     * | -                   | object  | The RPC response.                                    |                                             |        |
     * | RequestId           | string  | The request ID.                                       | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941        |        |
     * | NisTrafficRankingId | string  | The ID of the network traffic analysis result.                           | task-7619ecb1db9148bab9f4                   |        |
     * | Status              | string  | The running status of the node.                                 | Complete                                    |        |
     * | NextToken           | string  | The paging token for the next query.                       | LoeJLhK0fsDqYoXkXieZUqB2vWnccJtVnsyKu9KxFFOMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | The paging size. Valid values: 1 to 100. Default value: 20.       | 20                                          |        |
     * | TotalCount          | integer | The total number of returned entries.                               | 72                                          |        |
     * | FlowRankingList     | array   | The list of network traffic analysis results.                         |                                             |        |
     * #### FlowRankingList element structure
     * | Name               | Type   | Description                                                                                       | Example                 | Valid values   |
     * |--------------------|--------|--------------------------------------------------------------------------------------------|------------------------|----------|
     * | RegionId           | string | The region where the flow log resides.                                                                           | cn-hangzhou            |          |
     * | VpcId              | string | The virtual private cloud (VPC) ID.                                                                        | vpc-m5ec6i0h5xss***    |          |
     * | VSwitchId          | string | The vSwitch ID.                                                                                | vsw-2zeekevlh****      |          |
     * | NetworkInterfaceId | string | The elastic network interface controller (NIC) ID.                                                                              | eni-8vbf2jxul***       |          |
     * | EcsId              | string | The ID of the management node ECS instance.                                                                     | i-uf6i1zi6yhq7h***     |          |
     * | TrafficPath        | string | The traffic path.                                                                                 | all                    |          |
     * | Direction          | string | The traffic direction based on Alibaba Cloud network resource instances. Valid values:
     * ● in: inbound traffic.
     * ● out: outbound traffic.             | in                     | -in / -out |
     * | SourceIp           | string | The source IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                           | 47.92.245.***          |          |
     * | SourcePort         | string | The source port.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | 5432                   |          |
     * | DestinationIp      | string | The destination IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                         | 192.168.***.0          |          |
     * | DestinationPort    | string | The destination port.
     * ● This field is returned only when 5-tuple statistics are collected.                                        | 23                     |          |
     * | Protocol           | string | The network protocol.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | TCP                    |          |
     * | ClientCountry      | string | The country or region of the client.                                                                     | China                   |          |
     * | ClientProvince     | string | The province of the client.                                                                           | Hong Kong SAR         |          |
     * | ClientCity         | string | The city of the client.                                                                           | Kowloon                   |          |
     * | ClientIsp          | string | The Internet service provider (ISP).                                                                           | Alibaba Cloud                 |          |
     * | ClientAsn          | string | The autonomous system number (ASN).                                                                             | 45102                  |          |
     * | Bytes              | number | The bandwidth.                                                                                     | 100                    |          |
     * | Packets            | number | The number of packets.                                                                                     | 100                    |          |
     * | RoundTripTime      | number | The TCP round-trip time (RTT).                                                                                  | 2                      |          |
     * | BytesRate          | number | The traffic proportion.                                                                                 | 0.2                    |          |
     * ---
     * ## TR flow logs - TR cross-region scenario analysis results.
     * ### Request parameters
     * | Name                | Type    | Required | Description                                                                 | Example                                      | Valid values |
     * |---------------------|---------|------|----------------------------------------------------------------------|---------------------------------------------|--------|
     * | NisTrafficRankingId | string  | Yes   | The ID of the network traffic analysis result.                                               | task-6462a7b4c4a54b****                     |        |
     * | NextToken           | string  | No   | The paging token. Set the value to the NextToken value returned from the previous API call.   | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                             | 20                                          |        |
     * ### Response parameters
     * | Name                | Type    | Description                                           | Example                                      | Valid values |
     * |---------------------|---------|------------------------------------------------|---------------------------------------------|--------|
     * | -                   | object  | The RPC response.                                    |                                             |        |
     * | RequestId           | string  | The request ID.                                       | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941        |        |
     * | NisTrafficRankingId | string  | The ID of the network traffic analysis result.                           | task-7619ecb1db9148bab9f4                   |        |
     * | Status              | string  | The running status of the node.                                 | Complete                                    |        |
     * | NextToken           | string  | The paging token for the next query.                       | LoeJLhK0fsDqYoXkXieZUqB2vWnccJtVnsyKu9KxFFOMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | The paging size. Valid values: 1 to 100. Default value: 20.       | 20                                          |        |
     * | TotalCount          | integer | The total number of returned entries.                               | 72                                          |        |
     * | FlowRankingList     | array   | The list of network traffic analysis results.                         |                                             |        |
     * #### FlowRankingList element structure
     * | Name                      | Type   | Description                                                                                       | Example                  | Valid values   |
     * |---------------------------|--------|--------------------------------------------------------------------------------------------|-------------------------|----------|
     * | Direction                 | string | The traffic direction based on Alibaba Cloud network resource instances. Valid values:
     * ● in: inbound traffic.
     * ● out: outbound traffic.             | in                      | -in / -out |
     * | SourceIp                  | string | The source IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                           | 47.92.245.***           |          |
     * | SourcePort                | string | The source port.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | 5432                    |          |
     * | DestinationIp             | string | The destination IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                         | 192.168.***.0           |          |
     * | DestinationPort           | string | The destination port.
     * ● This field is returned only when 5-tuple statistics are collected.                                        | 23                      |          |
     * | Protocol                  | string | The network protocol.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | TCP                     |          |
     * | Dscp                      | string | The differentiated services code point (DSCP).                                                                           | 0                       |          |
     * | DestinationRegionNo       | string | The destination region ID.                                                                            | cn-hangzhou             |          |
     * | SourceRegionNo            | string | The source region ID.                                                                               | cn-hangzhou             |          |
     * | TransitRouterAttachmentId | string | The network instance connection ID.                                                                          | tr-attach-bfde1cd4cj*** |          |
     * | TransitRouterId           | string | The forward router instance ID.                                                                        | tr-2zefvwy2fz3444***    |          |
     * | TransitRouterPairAttachmentId | string | The forward router peer connection instance ID.                                                              | tr-attach-okvj1cd4cjp*** |         |
     * | Bytes                     | number | The bandwidth.                                                                                     | 100                     |          |
     * | Packets                   | number | The number of packets.                                                                                     | 100                     |          |
     * | BytesRate                 | number | The traffic proportion.                                                                                 | 0.2                     |          |
     * | PacketsLostNoRoute        | number | The packet loss due to no routing.                                                                             | 2                       |          |
     * | PacketsLostBlackhole      | number | The packet loss due to blackhole routing.                                                                           | 4                       |          |
     * | PacketsLostTTLExpired     | number | The packet loss due to TTL timeout.                                                                           | 7                       |          |
     * ---
     * ## TR flow logs - VPC connection traffic scenario analysis results.
     * ### Request parameters
     * | Name                | Type    | Required | Description                                                                 | Example                                      | Valid values |
     * |---------------------|---------|------|----------------------------------------------------------------------|---------------------------------------------|--------|
     * | NisTrafficRankingId | string  | Yes   | The ID of the network traffic analysis result.                                               | task-6462a7b4c4a54b****                     |        |
     * | NextToken           | string  | No   | The paging token. Set the value to the NextToken value returned from the previous API call.   | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                             | 20                                          |        |
     * ### Response parameters
     * | Name                | Type    | Description                                           | Example                                      | Valid values |
     * |---------------------|---------|------------------------------------------------|---------------------------------------------|--------|
     * | -                   | object  | The RPC response.                                    |                                             |        |
     * | RequestId           | string  | The request ID.                                       | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941        |        |
     * | NisTrafficRankingId | string  | The ID of the network traffic analysis result.                           | task-7619ecb1db9148bab9f4                   |        |
     * | Status              | string  | The running status of the node.                                 | Complete                                    |        |
     * | NextToken           | string  | The paging token for the next query.                       | LoeJLhK0fsDqYoXkXieZUqB2vWnccJtVnsyKu9KxFFOMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | The paging size. Valid values: 1 to 100. Default value: 20.       | 20                                          |        |
     * | TotalCount          | integer | The total number of returned entries.                               | 72                                          |        |
     * | FlowRankingList     | array   | The list of network traffic analysis results.                         |                                             |        |
     * #### FlowRankingList element structure
     * | Name                                   | Type   | Description                                                                                       | Example value                          | Enum values   |
     * |----------------------------------------|--------|--------------------------------------------------------------------------------------------|---------------------------------|----------|
     * | Direction                              | string | The traffic direction based on the Alibaba Cloud network resource instance. Valid values:
     * ● in: inbound traffic.
     * ● out: outbound traffic.             | in                              | -in / -out |
     * | SourceIp                               | string | The source IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                           | 47.92.245.***                   |          |
     * | SourcePort                             | string | The source port.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | 5432                            |          |
     * | DestinationIp                          | string | The destination IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                         | 192.168.***.0                   |          |
     * | DestinationPort                        | string | The destination port.
     * ● This field is returned only when 5-tuple statistics are collected.                                        | 23                              |          |
     * | Protocol                               | string | The network protocol.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | TCP                             |          |
     * | Dscp                                   | string | The differentiated services code point.                                                                           | 0                               |          |
     * | DestinationRegionNo                    | string | The destination region ID.                                                                            | cn-hangzhou                     |          |
     * | SourceRegionNo                         | string | The source region ID.                                                                               | cn-hangzhou                     |          |
     * | TransitRouterAttachmentId              | string | The ID of the network instance connection.                                                                          | tr-attach-bfde1cd4cj***         |          |
     * | TransitRouterId                        | string | The ID of the transit router instance.                                                                        | tr-2zefvwy2fz3444***            |          |
     * | TransitRouterPairAttachmentId          | string | The ID of the transit router peering connection.                                                                | tr-attach-okvj1cd4cjp***        |          |
     * | TransitRouterSourceResourceId          | string | The ID of the source network instance.                                                                            | tr-attach-hvve1cd4cjpj***       |          |
     * | TransitRouterSourceAccountId           | string | The account ID of the source network instance.                                                                         | 1906814138***                   |          |
     * | TransitRouterSourceVSwitchId           | string | The ID of the vSwitch to which the source transit router ENI belongs.                                                                 | vsw-ikfdkevlhxpqxuz****         |          |
     * | TransitRouterSourceNetworkInterface    | string | The source transit router ENI.                                                                                 | eni-8vbf2jxulma***              |          |
     * | TransitRouterSourceAvailableZone       | string | The source zone ID.                                                                                  | cn-hangzhou-j                   |          |
     * | TransitRouterDestinationResourceId     | string | The ID of the destination network instance.                                                                          | tr-attach-bfve1cd4cjp****       |          |
     * | TransitRouterDestinationAccountId      | string | The account ID of the destination network instance.                                                                       | 1906814138***                   |          |
     * | TransitRouterDestinationVSwitchId      | string | The ID of the vSwitch to which the destination transit router ENI belongs.                                                               | vsw-ikfdkevlhxpqxuz****         |          |
     * | TransitRouterDestinationNetworkInterface | string | The destination transit router ENI.                                                                              | eni-7kcf2jxulma***              |          |
     * | TransitRouterDestinationAvailableZone  | string | The destination zone ID.                                                                                | cn-hangzhou-j                   |          |
     * | Bytes                                  | number | The bandwidth.                                                                                     | 100                             |          |
     * | Packets                                | number | The number of packets.                                                                                     | 100                             |          |
     * | BytesRate                              | number | The traffic proportion.                                                                                 | 0.2                             |          |
     * | PacketsLostNoRoute                     | number | The packet loss count due to no routing.                                                                             | 2                               |          |
     * | PacketsLostBlackhole                   | number | The packet loss count due to blackhole routing.                                                                           | 4                               |          |
     * | PacketsLostTTLExpired                  | number | The packet loss count due to TTL timeout.                                                                           | 7                               |          |
     * ---
     * ## TR flow log - VBR access traffic scenario analysis results.
     * ### Request parameters
     * | Name                | Type    | Required | Description                                                                 | Example value                                      | Enum values |
     * |---------------------|---------|------|----------------------------------------------------------------------|---------------------------------------------|--------|
     * | NisTrafficRankingId | string  | Yes   | The ID of the network traffic analysis result.                                               | task-6462a7b4c4a54b****                     |        |
     * | NextToken           | string  | No   | The query token. The value is the NextToken parameter value returned by the previous API call.   | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                             | 20                                          |        |
     * ### Response parameters
     * | Name                | Type    | Description                                           | Example value                                      | Enum values |
     * |---------------------|---------|------------------------------------------------|---------------------------------------------|--------|
     * | -                   | object  | RpcResponse                                    |                                             |        |
     * | RequestId           | string  | The request ID.                                       | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941        |        |
     * | NisTrafficRankingId | string  | The ID of the network traffic analysis result.                           | task-7619ecb1db9148bab9f4                   |        |
     * | Status              | string  | The running status of the node.                                 | Complete                                    |        |
     * | NextToken           | string  | The token for the next query.                       | LoeJLhK0fsDqYoXkXieZUqB2vWnccJtVnsyKu9KxFFOMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | The paging size. Valid values: 1 to 100. Default value: 20.       | 20                                          |        |
     * | TotalCount          | integer | The total number of returned entries.                               | 72                                          |        |
     * | FlowRankingList     | array   | The list of network traffic analysis results.                         |                                             |        |
     * #### FlowRankingList element structure
     * | Name                              | Type   | Description                                                                                       | Example value                          | Enum values   |
     * |-----------------------------------|--------|--------------------------------------------------------------------------------------------|---------------------------------|----------|
     * | Direction                         | string | The traffic direction based on the Alibaba Cloud network resource instance. Valid values:
     * ● in: inbound traffic.
     * ● out: outbound traffic.             | in                              | -in / -out |
     * | SourceIp                          | string | The source IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                           | 47.92.245.***                   |          |
     * | SourcePort                        | string | The source port.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | 5432                            |          |
     * | DestinationIp                     | string | The destination IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                         | 192.168.***.0                   |          |
     * | DestinationPort                   | string | The destination port.
     * ● This field is returned only when 5-tuple statistics are collected.                                        | 23                              |          |
     * | Protocol                          | string | The network protocol.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | TCP                             |          |
     * | Dscp                              | string | The differentiated services code point.                                                                           | 0                               |          |
     * | DestinationRegionNo               | string | The destination region ID.                                                                            | cn-hangzhou                     |          |
     * | SourceRegionNo                    | string | The source region ID.                                                                               | cn-hangzhou                     |          |
     * | TransitRouterAttachmentId         | string | The ID of the network instance connection.                                                                          | tr-attach-bfde1cd4cj***         |          |
     * | TransitRouterId                   | string | The ID of the transit router instance.                                                                        | tr-2zefvwy2fz3444***            |          |
     * | TransitRouterPairAttachmentId     | string | The ID of the transit router peering connection.                                                                | tr-attach-okvj1cd4cjp***        |          |
     * | TransitRouterSourceResourceId     | string | The ID of the source network instance.                                                                            | tr-attach-hvve1cd4cjpj***       |          |
     * | TransitRouterSourceAccountId      | string | The account ID of the source network instance.                                                                         | 1906814138***                   |          |
     * | TransitRouterDestinationResourceId| string | The ID of the destination network instance.                                                                          | tr-attach-bfve1cd4cjp****       |          |
     * | TransitRouterDestinationAccountId | string | The account ID of the destination network instance.                                                                       | 1906814138***                   |          |
     * | Bytes                             | number | The bandwidth.                                                                                     | 100                             |          |
     * | Packets                           | number | The number of packets.                                                                                     | 100                             |          |
     * | BytesRate                         | number | The traffic proportion.                                                                                 | 0.2                             |          |
     * | PacketsLostNoRoute                | number | The packet loss count due to no routing.                                                                             | 2                               |          |
     * | PacketsLostBlackhole              | number | The packet loss count due to blackhole routing.                                                                           | 4                               |          |
     * | PacketsLostTTLExpired             | number | The packet loss count due to TTL timeout.                                                                           | 7                               |          |
     * ---
     * ## TR flow log - ECR access traffic scenario analysis results.
     * ### Request parameters
     * | Name                | Type    | Required | Description                                                                 | Example value                                      | Enum values |
     * |---------------------|---------|------|----------------------------------------------------------------------|---------------------------------------------|--------|
     * | NisTrafficRankingId | string  | Yes   | The ID of the network traffic analysis result.                                               | task-6462a7b4c4a54b****                     |        |
     * | NextToken           | string  | No   | The query token. The value is the NextToken parameter value returned by the previous API call.   | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                             | 20                                          |        |
     * ### Response parameters
     * | Name                | Type    | Description                                           | Example value                                      | Enum values |
     * |---------------------|---------|------------------------------------------------|---------------------------------------------|--------|
     * | -                   | object  | RpcResponse                                    |                                             |        |
     * | RequestId           | string  | The request ID.                                       | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941        |        |
     * | NisTrafficRankingId | string  | The ID of the network traffic analysis result.                           | task-7619ecb1db9148bab9f4                   |        |
     * | Status              | string  | The running status of the node.                                 | Complete                                    |        |
     * | NextToken           | string  | The token for the next query.                       | LoeJLhK0fsDqYoXkXieZUqB2vWnccJtVnsyKu9KxFFOMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | The paging size. Valid values: 1 to 100. Default value: 20.       | 20                                          |        |
     * | TotalCount          | integer | The total number of returned entries.                               | 72                                          |        |
     * | FlowRankingList     | array   | The list of network traffic analysis results.                         |                                             |        |
     * #### FlowRankingList element structure
     * | Name                              | Type   | Description                                                                                       | Example value                          | Enum values   |
     * |-----------------------------------|--------|--------------------------------------------------------------------------------------------|---------------------------------|----------|
     * | Direction                         | string | The traffic direction based on the Alibaba Cloud network resource instance. Valid values:
     * ● in: inbound traffic.
     * ● out: outbound traffic.             | in                              | -in / -out |
     * | SourceIp                          | string | The source IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                           | 47.92.245.***                   |          |
     * | SourcePort                        | string | The source port.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | 5432                            |          |
     * | DestinationIp                     | string | The destination IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                         | 192.168.***.0                   |          |
     * | DestinationPort                   | string | The destination port.
     * ● This field is returned only when 5-tuple statistics are collected.                                        | 23                              |          |
     * | Protocol                          | string | The network protocol.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | TCP                             |          |
     * | Dscp                              | string | The differentiated services code point.                                                                           | 0                               |          |
     * | DestinationRegionNo               | string | The destination region ID.                                                                            | cn-hangzhou                     |          |
     * | SourceRegionNo                    | string | The source region ID.                                                                               | cn-hangzhou                     |          |
     * | TransitRouterAttachmentId         | string | The ID of the network instance connection.                                                                          | tr-attach-bfde1cd4cj***         |          |
     * | TransitRouterId                   | string | The ID of the transit router instance.                                                                        | tr-2zefvwy2fz3444***            |          |
     * | TransitRouterPairAttachmentId     | string | The ID of the transit router peering connection.                                                                | tr-attach-okvj1cd4cjp***        |          |
     * | TransitRouterSourceResourceId     | string | The ID of the source network instance.                                                                            | tr-attach-hvve1cd4cjpj***       |          |
     * | TransitRouterSourceAccountId      | string | The account ID of the source network instance.                                                                         | 1906814138***                   |          |
     * | TransitRouterDestinationResourceId| string | The ID of the destination network instance.                                                                          | tr-attach-bfve1cd4cjp****       |          |
     * | TransitRouterDestinationAccountId | string | The account ID of the destination network instance.                                                                       | 1906814138***                   |          |
     * | Bytes                             | number | The bandwidth.                                                                                     | 100                             |          |
     * | Packets                           | number | The number of packets.                                                                                     | 100                             |          |
     * | BytesRate                         | number | The traffic proportion.                                                                                 | 0.2                             |          |
     * | PacketsLostNoRoute                | number | The packet loss count due to no routing.                                                                             | 2                               |          |
     * | PacketsLostBlackhole              | number | The packet loss count due to blackhole routing.                                                                           | 4                               |          |
     * | PacketsLostTTLExpired             | number | The packet loss count due to TTL timeout.                                                                           | 7                               |          |
     * ---
     * ## TR flow log - VPN access traffic scenario analysis results.
     * ### Request parameters
     * | Name                | Type    | Required | Description                                                                 | Example value                                      | Enum values |
     * |---------------------|---------|------|----------------------------------------------------------------------|---------------------------------------------|--------|
     * | NisTrafficRankingId | string  | Yes   | The ID of the network traffic analysis result.                                               | task-6462a7b4c4a54b****                     |        |
     * | NextToken           | string  | No   | The query token. The value is the NextToken parameter value returned by the previous API call.   | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                             | 20                                          |        |
     * ### Response parameters
     * | Name                | Type    | Description                                           | Example                                      | Valid values |
     * |---------------------|---------|------------------------------------------------|---------------------------------------------|--------|
     * | -                   | object  | RpcResponse                                    |                                             |        |
     * | RequestId           | string  | The request ID.                                       | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941        |        |
     * | NisTrafficRankingId | string  | The ID of the network traffic analysis result.                           | task-7619ecb1db9148bab9f4                   |        |
     * | Status              | string  | The status of the node.                                 | Complete                                    |        |
     * | NextToken           | string  | The token for the next query.                       | LoeJLhK0fsDqYoXkXieZUqB2vWnccJtVnsyKu9KxFFOMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | The paging size. Valid values: 1 to 100. Default value: 20.       | 20                                          |        |
     * | TotalCount          | integer | The total number of returned entries.                               | 72                                          |        |
     * | FlowRankingList     | array   | The list of network traffic analysis results.                         |                                             |        |
     * #### FlowRankingList element structure
     * | Name                              | Type   | Description                                                                                       | Example                          | Valid values   |
     * |-----------------------------------|--------|--------------------------------------------------------------------------------------------|---------------------------------|----------|
     * | Direction                         | string | The traffic direction based on the Alibaba Cloud network resource instance. Valid values:
     * ● in: Inbound traffic.
     * ● out: Outbound traffic.             | in                              | -in / -out |
     * | SourceIp                          | string | The source IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                           | 47.92.245.***                   |          |
     * | SourcePort                        | string | The source port.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | 5432                            |          |
     * | DestinationIp                     | string | The destination IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                         | 192.168.***.0                   |          |
     * | DestinationPort                   | string | The destination port.
     * ● This field is returned only when 5-tuple statistics are collected.                                        | 23                              |          |
     * | Protocol                          | string | The network protocol.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | TCP                             |          |
     * | Dscp                              | string | The differentiated services code point (DSCP).                                                                           | 0                               |          |
     * | DestinationRegionNo               | string | The destination region ID.                                                                            | cn-hangzhou                     |          |
     * | SourceRegionNo                    | string | The source region ID.                                                                               | cn-hangzhou                     |          |
     * | TransitRouterAttachmentId         | string | The network instance connection ID.                                                                          | tr-attach-bfde1cd4cj***         |          |
     * | TransitRouterId                   | string | The ID of the transit router instance used for forward routing.                                                                        | tr-2zefvwy2fz3444***            |          |
     * | TransitRouterPairAttachmentId     | string | The ID of the transit router peering connection used for forward routing.                                                                | tr-attach-okvj1cd4cjp***        |          |
     * | TransitRouterSourceResourceId     | string | The source network instance ID.                                                                            | tr-attach-hvve1cd4cjpj***       |          |
     * | TransitRouterSourceAccountId      | string | The account ID of the source network instance.                                                                         | 1906814138***                   |          |
     * | TransitRouterDestinationResourceId| string | The destination network instance ID.                                                                          | tr-attach-bfve1cd4cjp****       |          |
     * | TransitRouterDestinationAccountId | string | The account ID of the destination network instance.                                                                       | 1906814138***                   |          |
     * | Bytes                             | number | The bandwidth.                                                                                     | 100                             |          |
     * | Packets                           | number | The number of packets.                                                                                     | 100                             |          |
     * | BytesRate                         | number | The traffic proportion.                                                                                 | 0.2                             |          |
     * | PacketsLostNoRoute                | number | The packet loss count due to no route.                                                                             | 2                               |          |
     * | PacketsLostBlackhole              | number | The packet loss count due to blackhole routing.                                                                           | 4                               |          |
     * | PacketsLostTTLExpired             | number | The packet loss count due to TTL timeout.                                                                           | 7                               |          |
     * ---
     * ## Internet Shared Bandwidth metric analysis (CBWP metric analysis)
     * ### Request parameters
     * | Name                | Type    | Required | Description                                                                 | Example                                      | Valid values |
     * |---------------------|---------|------|----------------------------------------------------------------------|---------------------------------------------|--------|
     * | NisTrafficRankingId | string  | Yes   | The ID of the network traffic analysis result.                                               | task-6462a7b4c4a54b****                     |        |
     * | NextToken           | string  | No   | The query token. The value is the NextToken parameter returned by the previous API call.   | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                             | 20                                          |        |
     * ### Response parameters
     * | Name                | Type    | Description                                           | Example                                      | Valid values |
     * |---------------------|---------|------------------------------------------------|---------------------------------------------|--------|
     * | -                   | object  | RpcResponse                                    |                                             |        |
     * | RequestId           | string  | The request ID.                                       | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941        |        |
     * | NisTrafficRankingId | string  | The ID of the network traffic analysis result.                           | task-7619ecb1db9148bab9f4                   |        |
     * | Status              | string  | The status of the node.                                 | Complete                                    |        |
     * | NextToken           | string  | The token for the next query.                       | LoeJLhK0fsDqYoXkXieZUqB2vWnccJtVnsyKu9KxFFOMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | The paging size. Valid values: 1 to 100. Default value: 20.       | 20                                          |        |
     * | TotalCount          | integer | The total number of returned entries.                               | 72                                          |        |
     * | FlowRankingList     | array   | The list of network traffic analysis results.                         |                                             |        |
     * #### FlowRankingList element structure
     * | Name               | Type   | Description                                                                                               | Example                | Valid values                                                                 |
     * |--------------------|--------|----------------------------------------------------------------------------------------------------|-----------------------|------------------------------------------------------------------------|
     * | Direction          | string | The traffic direction based on the Alibaba Cloud network resource instance. Valid values:
     * ● in: Inbound traffic.
     * ● out: Outbound traffic.                     | in                    | -in / -out                                                             |
     * | PublicIpAddress    | string | The public IP address of the attached EIP.                                                                        | 118.31.***.86         |                                                                        |
     * | InstanceId         | string | The EIP ID attached to the Internet Shared Bandwidth.                                                                          | eip-fb6wzjl9hm****    |                                                                        |
     * | BindingResourceType| string | The type of the instance resource attached to the EIP.
     * ● Valid values:
     *   ○ EIP_ECS: ECS instance
     *   ○ EIP_ENI: Server Load Balancer (SLB) instance
     *   ○ EIP_NAT: NAT gateway
     *   ○ EIP_SLB: elastic network interface controller (NIC) instance
     *   ○ HAVIP_ECS: high-availability (active) virtual IP
     *   ○ TARGET_IP: IP address | EIP_NAT               | EIP_ECS / EIP_ENI / EIP_NAT / EIP_SLB / HAVIP_ECS / TARGET_IP         |
     * | BindingResourceId  | string | The instance resource attached to the EIP.                                                                             | ngw-ufwerthgvc*****   |                                                                        |
     * | Bytes              | number | The bandwidth.                                                                                             | 100                   |                                                                        |
     * | Packets            | number | The number of packets.                                                                                             | 100                   |                                                                        |
     *
     * @param request - DescribeNisTrafficRankingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNisTrafficRankingResponse
     *
     * @param DescribeNisTrafficRankingRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeNisTrafficRankingResponse
     */
    public function describeNisTrafficRankingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->nisTrafficRankingId) {
            @$query['NisTrafficRankingId'] = $request->nisTrafficRankingId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeNisTrafficRanking',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNisTrafficRankingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the NIS traffic ranking analysis results.
     *
     * @remarks
     * [Make sure that you fully understand the billing methods and pricing of NIS Traffic Analysis before you call this operation.](https://www.alibabacloud.com/help/en/nis/product-overview/billing-method-new-version)
     * Supported analysis scenarios:
     * - All VPC flow log network traffic analysis
     * - Public network VPC flow log network traffic analysis
     * - All TR flow log network traffic analysis
     * - Internet Shared Bandwidth metric analysis
     * ## VPC flow logs - All VPC flow log query and analysis results
     * ### Request parameters
     * | Name                | Type    | Required | Description                                                                 | Example                                      | Valid values |
     * |---------------------|---------|------|----------------------------------------------------------------------|---------------------------------------------|--------|
     * | NisTrafficRankingId | string  | Yes   | The ID of the network traffic analysis result.                                               | task-6462a7b4c4a54b****                     |        |
     * | NextToken           | string  | No   | The paging token. Set the value to the NextToken value returned from the previous API call.   | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                             | 20                                          |        |
     * ### Response parameters
     * | Name                | Type    | Description                                           | Example                                      | Valid values |
     * |---------------------|---------|------------------------------------------------|---------------------------------------------|--------|
     * | -                   | object  | The RPC response.                                    |                                             |        |
     * | RequestId           | string  | The request ID.                                       | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941        |        |
     * | NisTrafficRankingId | string  | The ID of the network traffic analysis result.                           | task-7619ecb1db9148bab9f4                   |        |
     * | Status              | string  | The running status of the node.                                 | Complete                                    |        |
     * | NextToken           | string  | The paging token for the next query.                       | LoeJLhK0fsDqYoXkXieZUqB2vWnccJtVnsyKu9KxFFOMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | The paging size. Valid values: 1 to 100. Default value: 20.       | 20                                          |        |
     * | TotalCount          | integer | The total number of returned entries.                               | 72                                          |        |
     * | FlowRankingList     | array   | The list of network traffic analysis results.                         |                                             |        |
     * #### FlowRankingList element structure
     * | Name               | Type   | Description                                                                                       | Example             | Valid values   |
     * |--------------------|--------|--------------------------------------------------------------------------------------------|--------------------|----------|
     * | RegionId           | string | The region where the flow log resides.                                                                           | cn-hangzhou        |          |
     * | VpcId              | string | The virtual private cloud (VPC) ID.                                                                        | vpc-m5ec6i0h5xss*** |         |
     * | VSwitchId          | string | The vSwitch ID.                                                                                | vsw-2zeekevlh****  |          |
     * | NetworkInterfaceId | string | The elastic network interface controller (NIC) ID.                                                                              | eni-8vbf2jxul***   |          |
     * | EcsId              | string | The ID of the management node ECS instance.                                                                     | i-uf6i1zi6yhq7h*** |          |
     * | TrafficPath        | string | The traffic path.                                                                                 | all                |          |
     * | Direction          | string | The traffic direction based on Alibaba Cloud network resource instances. Valid values:
     * ● in: inbound traffic.
     * ● out: outbound traffic.             | in                 | -in / -out |
     * | SourceIp           | string | The source IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                           | 47.92.245.***      |          |
     * | SourcePort         | string | The source port.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | 5432               |          |
     * | DestinationIp      | string | The destination IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                         | 192.168.***.0      |          |
     * | DestinationPort    | string | The destination port.
     * ● This field is returned only when 5-tuple statistics are collected.                                        | 23                 |          |
     * | Protocol           | string | The network protocol.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | TCP                |          |
     * | Bytes              | number | The bandwidth.                                                                                     | 100                |          |
     * | Packets            | number | The number of packets.                                                                                     | 100                |          |
     * | RoundTripTime      | number | The TCP round-trip time (RTT).                                                                                  | 2                  |          |
     * | BytesRate          | number | The traffic proportion.                                                                                 | 0.2                |          |
     * ---
     * ## VPC flow logs - Public network VPC flow log query and analysis results
     * ### Request parameters
     * | Name                | Type    | Required | Description                                                                 | Example                                      | Valid values |
     * |---------------------|---------|------|----------------------------------------------------------------------|---------------------------------------------|--------|
     * | NisTrafficRankingId | string  | Yes   | The ID of the network traffic analysis result.                                               | task-6462a7b4c4a54b****                     |        |
     * | NextToken           | string  | No   | The paging token. Set the value to the NextToken value returned from the previous API call.   | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                             | 20                                          |        |
     * ### Response parameters
     * | Name                | Type    | Description                                           | Example                                      | Valid values |
     * |---------------------|---------|------------------------------------------------|---------------------------------------------|--------|
     * | -                   | object  | The RPC response.                                    |                                             |        |
     * | RequestId           | string  | The request ID.                                       | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941        |        |
     * | NisTrafficRankingId | string  | The ID of the network traffic analysis result.                           | task-7619ecb1db9148bab9f4                   |        |
     * | Status              | string  | The running status of the node.                                 | Complete                                    |        |
     * | NextToken           | string  | The paging token for the next query.                       | LoeJLhK0fsDqYoXkXieZUqB2vWnccJtVnsyKu9KxFFOMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | The paging size. Valid values: 1 to 100. Default value: 20.       | 20                                          |        |
     * | TotalCount          | integer | The total number of returned entries.                               | 72                                          |        |
     * | FlowRankingList     | array   | The list of network traffic analysis results.                         |                                             |        |
     * #### FlowRankingList element structure
     * | Name               | Type   | Description                                                                                       | Example                 | Valid values   |
     * |--------------------|--------|--------------------------------------------------------------------------------------------|------------------------|----------|
     * | RegionId           | string | The region where the flow log resides.                                                                           | cn-hangzhou            |          |
     * | VpcId              | string | The virtual private cloud (VPC) ID.                                                                        | vpc-m5ec6i0h5xss***    |          |
     * | VSwitchId          | string | The vSwitch ID.                                                                                | vsw-2zeekevlh****      |          |
     * | NetworkInterfaceId | string | The elastic network interface controller (NIC) ID.                                                                              | eni-8vbf2jxul***       |          |
     * | EcsId              | string | The ID of the management node ECS instance.                                                                     | i-uf6i1zi6yhq7h***     |          |
     * | TrafficPath        | string | The traffic path.                                                                                 | all                    |          |
     * | Direction          | string | The traffic direction based on Alibaba Cloud network resource instances. Valid values:
     * ● in: inbound traffic.
     * ● out: outbound traffic.             | in                     | -in / -out |
     * | SourceIp           | string | The source IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                           | 47.92.245.***          |          |
     * | SourcePort         | string | The source port.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | 5432                   |          |
     * | DestinationIp      | string | The destination IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                         | 192.168.***.0          |          |
     * | DestinationPort    | string | The destination port.
     * ● This field is returned only when 5-tuple statistics are collected.                                        | 23                     |          |
     * | Protocol           | string | The network protocol.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | TCP                    |          |
     * | ClientCountry      | string | The country or region of the client.                                                                     | China                   |          |
     * | ClientProvince     | string | The province of the client.                                                                           | Hong Kong SAR         |          |
     * | ClientCity         | string | The city of the client.                                                                           | Kowloon                   |          |
     * | ClientIsp          | string | The Internet service provider (ISP).                                                                           | Alibaba Cloud                 |          |
     * | ClientAsn          | string | The autonomous system number (ASN).                                                                             | 45102                  |          |
     * | Bytes              | number | The bandwidth.                                                                                     | 100                    |          |
     * | Packets            | number | The number of packets.                                                                                     | 100                    |          |
     * | RoundTripTime      | number | The TCP round-trip time (RTT).                                                                                  | 2                      |          |
     * | BytesRate          | number | The traffic proportion.                                                                                 | 0.2                    |          |
     * ---
     * ## TR flow logs - TR cross-region scenario analysis results.
     * ### Request parameters
     * | Name                | Type    | Required | Description                                                                 | Example                                      | Valid values |
     * |---------------------|---------|------|----------------------------------------------------------------------|---------------------------------------------|--------|
     * | NisTrafficRankingId | string  | Yes   | The ID of the network traffic analysis result.                                               | task-6462a7b4c4a54b****                     |        |
     * | NextToken           | string  | No   | The paging token. Set the value to the NextToken value returned from the previous API call.   | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                             | 20                                          |        |
     * ### Response parameters
     * | Name                | Type    | Description                                           | Example                                      | Valid values |
     * |---------------------|---------|------------------------------------------------|---------------------------------------------|--------|
     * | -                   | object  | The RPC response.                                    |                                             |        |
     * | RequestId           | string  | The request ID.                                       | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941        |        |
     * | NisTrafficRankingId | string  | The ID of the network traffic analysis result.                           | task-7619ecb1db9148bab9f4                   |        |
     * | Status              | string  | The running status of the node.                                 | Complete                                    |        |
     * | NextToken           | string  | The paging token for the next query.                       | LoeJLhK0fsDqYoXkXieZUqB2vWnccJtVnsyKu9KxFFOMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | The paging size. Valid values: 1 to 100. Default value: 20.       | 20                                          |        |
     * | TotalCount          | integer | The total number of returned entries.                               | 72                                          |        |
     * | FlowRankingList     | array   | The list of network traffic analysis results.                         |                                             |        |
     * #### FlowRankingList element structure
     * | Name                      | Type   | Description                                                                                       | Example                  | Valid values   |
     * |---------------------------|--------|--------------------------------------------------------------------------------------------|-------------------------|----------|
     * | Direction                 | string | The traffic direction based on Alibaba Cloud network resource instances. Valid values:
     * ● in: inbound traffic.
     * ● out: outbound traffic.             | in                      | -in / -out |
     * | SourceIp                  | string | The source IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                           | 47.92.245.***           |          |
     * | SourcePort                | string | The source port.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | 5432                    |          |
     * | DestinationIp             | string | The destination IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                         | 192.168.***.0           |          |
     * | DestinationPort           | string | The destination port.
     * ● This field is returned only when 5-tuple statistics are collected.                                        | 23                      |          |
     * | Protocol                  | string | The network protocol.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | TCP                     |          |
     * | Dscp                      | string | The differentiated services code point (DSCP).                                                                           | 0                       |          |
     * | DestinationRegionNo       | string | The destination region ID.                                                                            | cn-hangzhou             |          |
     * | SourceRegionNo            | string | The source region ID.                                                                               | cn-hangzhou             |          |
     * | TransitRouterAttachmentId | string | The network instance connection ID.                                                                          | tr-attach-bfde1cd4cj*** |          |
     * | TransitRouterId           | string | The forward router instance ID.                                                                        | tr-2zefvwy2fz3444***    |          |
     * | TransitRouterPairAttachmentId | string | The forward router peer connection instance ID.                                                              | tr-attach-okvj1cd4cjp*** |         |
     * | Bytes                     | number | The bandwidth.                                                                                     | 100                     |          |
     * | Packets                   | number | The number of packets.                                                                                     | 100                     |          |
     * | BytesRate                 | number | The traffic proportion.                                                                                 | 0.2                     |          |
     * | PacketsLostNoRoute        | number | The packet loss due to no routing.                                                                             | 2                       |          |
     * | PacketsLostBlackhole      | number | The packet loss due to blackhole routing.                                                                           | 4                       |          |
     * | PacketsLostTTLExpired     | number | The packet loss due to TTL timeout.                                                                           | 7                       |          |
     * ---
     * ## TR flow logs - VPC connection traffic scenario analysis results.
     * ### Request parameters
     * | Name                | Type    | Required | Description                                                                 | Example                                      | Valid values |
     * |---------------------|---------|------|----------------------------------------------------------------------|---------------------------------------------|--------|
     * | NisTrafficRankingId | string  | Yes   | The ID of the network traffic analysis result.                                               | task-6462a7b4c4a54b****                     |        |
     * | NextToken           | string  | No   | The paging token. Set the value to the NextToken value returned from the previous API call.   | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                             | 20                                          |        |
     * ### Response parameters
     * | Name                | Type    | Description                                           | Example                                      | Valid values |
     * |---------------------|---------|------------------------------------------------|---------------------------------------------|--------|
     * | -                   | object  | The RPC response.                                    |                                             |        |
     * | RequestId           | string  | The request ID.                                       | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941        |        |
     * | NisTrafficRankingId | string  | The ID of the network traffic analysis result.                           | task-7619ecb1db9148bab9f4                   |        |
     * | Status              | string  | The running status of the node.                                 | Complete                                    |        |
     * | NextToken           | string  | The paging token for the next query.                       | LoeJLhK0fsDqYoXkXieZUqB2vWnccJtVnsyKu9KxFFOMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | The paging size. Valid values: 1 to 100. Default value: 20.       | 20                                          |        |
     * | TotalCount          | integer | The total number of returned entries.                               | 72                                          |        |
     * | FlowRankingList     | array   | The list of network traffic analysis results.                         |                                             |        |
     * #### FlowRankingList element structure
     * | Name                                   | Type   | Description                                                                                       | Example value                          | Enum values   |
     * |----------------------------------------|--------|--------------------------------------------------------------------------------------------|---------------------------------|----------|
     * | Direction                              | string | The traffic direction based on the Alibaba Cloud network resource instance. Valid values:
     * ● in: inbound traffic.
     * ● out: outbound traffic.             | in                              | -in / -out |
     * | SourceIp                               | string | The source IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                           | 47.92.245.***                   |          |
     * | SourcePort                             | string | The source port.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | 5432                            |          |
     * | DestinationIp                          | string | The destination IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                         | 192.168.***.0                   |          |
     * | DestinationPort                        | string | The destination port.
     * ● This field is returned only when 5-tuple statistics are collected.                                        | 23                              |          |
     * | Protocol                               | string | The network protocol.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | TCP                             |          |
     * | Dscp                                   | string | The differentiated services code point.                                                                           | 0                               |          |
     * | DestinationRegionNo                    | string | The destination region ID.                                                                            | cn-hangzhou                     |          |
     * | SourceRegionNo                         | string | The source region ID.                                                                               | cn-hangzhou                     |          |
     * | TransitRouterAttachmentId              | string | The ID of the network instance connection.                                                                          | tr-attach-bfde1cd4cj***         |          |
     * | TransitRouterId                        | string | The ID of the transit router instance.                                                                        | tr-2zefvwy2fz3444***            |          |
     * | TransitRouterPairAttachmentId          | string | The ID of the transit router peering connection.                                                                | tr-attach-okvj1cd4cjp***        |          |
     * | TransitRouterSourceResourceId          | string | The ID of the source network instance.                                                                            | tr-attach-hvve1cd4cjpj***       |          |
     * | TransitRouterSourceAccountId           | string | The account ID of the source network instance.                                                                         | 1906814138***                   |          |
     * | TransitRouterSourceVSwitchId           | string | The ID of the vSwitch to which the source transit router ENI belongs.                                                                 | vsw-ikfdkevlhxpqxuz****         |          |
     * | TransitRouterSourceNetworkInterface    | string | The source transit router ENI.                                                                                 | eni-8vbf2jxulma***              |          |
     * | TransitRouterSourceAvailableZone       | string | The source zone ID.                                                                                  | cn-hangzhou-j                   |          |
     * | TransitRouterDestinationResourceId     | string | The ID of the destination network instance.                                                                          | tr-attach-bfve1cd4cjp****       |          |
     * | TransitRouterDestinationAccountId      | string | The account ID of the destination network instance.                                                                       | 1906814138***                   |          |
     * | TransitRouterDestinationVSwitchId      | string | The ID of the vSwitch to which the destination transit router ENI belongs.                                                               | vsw-ikfdkevlhxpqxuz****         |          |
     * | TransitRouterDestinationNetworkInterface | string | The destination transit router ENI.                                                                              | eni-7kcf2jxulma***              |          |
     * | TransitRouterDestinationAvailableZone  | string | The destination zone ID.                                                                                | cn-hangzhou-j                   |          |
     * | Bytes                                  | number | The bandwidth.                                                                                     | 100                             |          |
     * | Packets                                | number | The number of packets.                                                                                     | 100                             |          |
     * | BytesRate                              | number | The traffic proportion.                                                                                 | 0.2                             |          |
     * | PacketsLostNoRoute                     | number | The packet loss count due to no routing.                                                                             | 2                               |          |
     * | PacketsLostBlackhole                   | number | The packet loss count due to blackhole routing.                                                                           | 4                               |          |
     * | PacketsLostTTLExpired                  | number | The packet loss count due to TTL timeout.                                                                           | 7                               |          |
     * ---
     * ## TR flow log - VBR access traffic scenario analysis results.
     * ### Request parameters
     * | Name                | Type    | Required | Description                                                                 | Example value                                      | Enum values |
     * |---------------------|---------|------|----------------------------------------------------------------------|---------------------------------------------|--------|
     * | NisTrafficRankingId | string  | Yes   | The ID of the network traffic analysis result.                                               | task-6462a7b4c4a54b****                     |        |
     * | NextToken           | string  | No   | The query token. The value is the NextToken parameter value returned by the previous API call.   | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                             | 20                                          |        |
     * ### Response parameters
     * | Name                | Type    | Description                                           | Example value                                      | Enum values |
     * |---------------------|---------|------------------------------------------------|---------------------------------------------|--------|
     * | -                   | object  | RpcResponse                                    |                                             |        |
     * | RequestId           | string  | The request ID.                                       | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941        |        |
     * | NisTrafficRankingId | string  | The ID of the network traffic analysis result.                           | task-7619ecb1db9148bab9f4                   |        |
     * | Status              | string  | The running status of the node.                                 | Complete                                    |        |
     * | NextToken           | string  | The token for the next query.                       | LoeJLhK0fsDqYoXkXieZUqB2vWnccJtVnsyKu9KxFFOMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | The paging size. Valid values: 1 to 100. Default value: 20.       | 20                                          |        |
     * | TotalCount          | integer | The total number of returned entries.                               | 72                                          |        |
     * | FlowRankingList     | array   | The list of network traffic analysis results.                         |                                             |        |
     * #### FlowRankingList element structure
     * | Name                              | Type   | Description                                                                                       | Example value                          | Enum values   |
     * |-----------------------------------|--------|--------------------------------------------------------------------------------------------|---------------------------------|----------|
     * | Direction                         | string | The traffic direction based on the Alibaba Cloud network resource instance. Valid values:
     * ● in: inbound traffic.
     * ● out: outbound traffic.             | in                              | -in / -out |
     * | SourceIp                          | string | The source IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                           | 47.92.245.***                   |          |
     * | SourcePort                        | string | The source port.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | 5432                            |          |
     * | DestinationIp                     | string | The destination IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                         | 192.168.***.0                   |          |
     * | DestinationPort                   | string | The destination port.
     * ● This field is returned only when 5-tuple statistics are collected.                                        | 23                              |          |
     * | Protocol                          | string | The network protocol.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | TCP                             |          |
     * | Dscp                              | string | The differentiated services code point.                                                                           | 0                               |          |
     * | DestinationRegionNo               | string | The destination region ID.                                                                            | cn-hangzhou                     |          |
     * | SourceRegionNo                    | string | The source region ID.                                                                               | cn-hangzhou                     |          |
     * | TransitRouterAttachmentId         | string | The ID of the network instance connection.                                                                          | tr-attach-bfde1cd4cj***         |          |
     * | TransitRouterId                   | string | The ID of the transit router instance.                                                                        | tr-2zefvwy2fz3444***            |          |
     * | TransitRouterPairAttachmentId     | string | The ID of the transit router peering connection.                                                                | tr-attach-okvj1cd4cjp***        |          |
     * | TransitRouterSourceResourceId     | string | The ID of the source network instance.                                                                            | tr-attach-hvve1cd4cjpj***       |          |
     * | TransitRouterSourceAccountId      | string | The account ID of the source network instance.                                                                         | 1906814138***                   |          |
     * | TransitRouterDestinationResourceId| string | The ID of the destination network instance.                                                                          | tr-attach-bfve1cd4cjp****       |          |
     * | TransitRouterDestinationAccountId | string | The account ID of the destination network instance.                                                                       | 1906814138***                   |          |
     * | Bytes                             | number | The bandwidth.                                                                                     | 100                             |          |
     * | Packets                           | number | The number of packets.                                                                                     | 100                             |          |
     * | BytesRate                         | number | The traffic proportion.                                                                                 | 0.2                             |          |
     * | PacketsLostNoRoute                | number | The packet loss count due to no routing.                                                                             | 2                               |          |
     * | PacketsLostBlackhole              | number | The packet loss count due to blackhole routing.                                                                           | 4                               |          |
     * | PacketsLostTTLExpired             | number | The packet loss count due to TTL timeout.                                                                           | 7                               |          |
     * ---
     * ## TR flow log - ECR access traffic scenario analysis results.
     * ### Request parameters
     * | Name                | Type    | Required | Description                                                                 | Example value                                      | Enum values |
     * |---------------------|---------|------|----------------------------------------------------------------------|---------------------------------------------|--------|
     * | NisTrafficRankingId | string  | Yes   | The ID of the network traffic analysis result.                                               | task-6462a7b4c4a54b****                     |        |
     * | NextToken           | string  | No   | The query token. The value is the NextToken parameter value returned by the previous API call.   | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                             | 20                                          |        |
     * ### Response parameters
     * | Name                | Type    | Description                                           | Example value                                      | Enum values |
     * |---------------------|---------|------------------------------------------------|---------------------------------------------|--------|
     * | -                   | object  | RpcResponse                                    |                                             |        |
     * | RequestId           | string  | The request ID.                                       | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941        |        |
     * | NisTrafficRankingId | string  | The ID of the network traffic analysis result.                           | task-7619ecb1db9148bab9f4                   |        |
     * | Status              | string  | The running status of the node.                                 | Complete                                    |        |
     * | NextToken           | string  | The token for the next query.                       | LoeJLhK0fsDqYoXkXieZUqB2vWnccJtVnsyKu9KxFFOMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | The paging size. Valid values: 1 to 100. Default value: 20.       | 20                                          |        |
     * | TotalCount          | integer | The total number of returned entries.                               | 72                                          |        |
     * | FlowRankingList     | array   | The list of network traffic analysis results.                         |                                             |        |
     * #### FlowRankingList element structure
     * | Name                              | Type   | Description                                                                                       | Example value                          | Enum values   |
     * |-----------------------------------|--------|--------------------------------------------------------------------------------------------|---------------------------------|----------|
     * | Direction                         | string | The traffic direction based on the Alibaba Cloud network resource instance. Valid values:
     * ● in: inbound traffic.
     * ● out: outbound traffic.             | in                              | -in / -out |
     * | SourceIp                          | string | The source IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                           | 47.92.245.***                   |          |
     * | SourcePort                        | string | The source port.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | 5432                            |          |
     * | DestinationIp                     | string | The destination IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                         | 192.168.***.0                   |          |
     * | DestinationPort                   | string | The destination port.
     * ● This field is returned only when 5-tuple statistics are collected.                                        | 23                              |          |
     * | Protocol                          | string | The network protocol.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | TCP                             |          |
     * | Dscp                              | string | The differentiated services code point.                                                                           | 0                               |          |
     * | DestinationRegionNo               | string | The destination region ID.                                                                            | cn-hangzhou                     |          |
     * | SourceRegionNo                    | string | The source region ID.                                                                               | cn-hangzhou                     |          |
     * | TransitRouterAttachmentId         | string | The ID of the network instance connection.                                                                          | tr-attach-bfde1cd4cj***         |          |
     * | TransitRouterId                   | string | The ID of the transit router instance.                                                                        | tr-2zefvwy2fz3444***            |          |
     * | TransitRouterPairAttachmentId     | string | The ID of the transit router peering connection.                                                                | tr-attach-okvj1cd4cjp***        |          |
     * | TransitRouterSourceResourceId     | string | The ID of the source network instance.                                                                            | tr-attach-hvve1cd4cjpj***       |          |
     * | TransitRouterSourceAccountId      | string | The account ID of the source network instance.                                                                         | 1906814138***                   |          |
     * | TransitRouterDestinationResourceId| string | The ID of the destination network instance.                                                                          | tr-attach-bfve1cd4cjp****       |          |
     * | TransitRouterDestinationAccountId | string | The account ID of the destination network instance.                                                                       | 1906814138***                   |          |
     * | Bytes                             | number | The bandwidth.                                                                                     | 100                             |          |
     * | Packets                           | number | The number of packets.                                                                                     | 100                             |          |
     * | BytesRate                         | number | The traffic proportion.                                                                                 | 0.2                             |          |
     * | PacketsLostNoRoute                | number | The packet loss count due to no routing.                                                                             | 2                               |          |
     * | PacketsLostBlackhole              | number | The packet loss count due to blackhole routing.                                                                           | 4                               |          |
     * | PacketsLostTTLExpired             | number | The packet loss count due to TTL timeout.                                                                           | 7                               |          |
     * ---
     * ## TR flow log - VPN access traffic scenario analysis results.
     * ### Request parameters
     * | Name                | Type    | Required | Description                                                                 | Example value                                      | Enum values |
     * |---------------------|---------|------|----------------------------------------------------------------------|---------------------------------------------|--------|
     * | NisTrafficRankingId | string  | Yes   | The ID of the network traffic analysis result.                                               | task-6462a7b4c4a54b****                     |        |
     * | NextToken           | string  | No   | The query token. The value is the NextToken parameter value returned by the previous API call.   | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                             | 20                                          |        |
     * ### Response parameters
     * | Name                | Type    | Description                                           | Example                                      | Valid values |
     * |---------------------|---------|------------------------------------------------|---------------------------------------------|--------|
     * | -                   | object  | RpcResponse                                    |                                             |        |
     * | RequestId           | string  | The request ID.                                       | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941        |        |
     * | NisTrafficRankingId | string  | The ID of the network traffic analysis result.                           | task-7619ecb1db9148bab9f4                   |        |
     * | Status              | string  | The status of the node.                                 | Complete                                    |        |
     * | NextToken           | string  | The token for the next query.                       | LoeJLhK0fsDqYoXkXieZUqB2vWnccJtVnsyKu9KxFFOMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | The paging size. Valid values: 1 to 100. Default value: 20.       | 20                                          |        |
     * | TotalCount          | integer | The total number of returned entries.                               | 72                                          |        |
     * | FlowRankingList     | array   | The list of network traffic analysis results.                         |                                             |        |
     * #### FlowRankingList element structure
     * | Name                              | Type   | Description                                                                                       | Example                          | Valid values   |
     * |-----------------------------------|--------|--------------------------------------------------------------------------------------------|---------------------------------|----------|
     * | Direction                         | string | The traffic direction based on the Alibaba Cloud network resource instance. Valid values:
     * ● in: Inbound traffic.
     * ● out: Outbound traffic.             | in                              | -in / -out |
     * | SourceIp                          | string | The source IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                           | 47.92.245.***                   |          |
     * | SourcePort                        | string | The source port.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | 5432                            |          |
     * | DestinationIp                     | string | The destination IP address.
     * ● This field is returned only when 2-tuple statistics are collected.                                         | 192.168.***.0                   |          |
     * | DestinationPort                   | string | The destination port.
     * ● This field is returned only when 5-tuple statistics are collected.                                        | 23                              |          |
     * | Protocol                          | string | The network protocol.
     * ● This field is returned only when 5-tuple statistics are collected.                                          | TCP                             |          |
     * | Dscp                              | string | The differentiated services code point (DSCP).                                                                           | 0                               |          |
     * | DestinationRegionNo               | string | The destination region ID.                                                                            | cn-hangzhou                     |          |
     * | SourceRegionNo                    | string | The source region ID.                                                                               | cn-hangzhou                     |          |
     * | TransitRouterAttachmentId         | string | The network instance connection ID.                                                                          | tr-attach-bfde1cd4cj***         |          |
     * | TransitRouterId                   | string | The ID of the transit router instance used for forward routing.                                                                        | tr-2zefvwy2fz3444***            |          |
     * | TransitRouterPairAttachmentId     | string | The ID of the transit router peering connection used for forward routing.                                                                | tr-attach-okvj1cd4cjp***        |          |
     * | TransitRouterSourceResourceId     | string | The source network instance ID.                                                                            | tr-attach-hvve1cd4cjpj***       |          |
     * | TransitRouterSourceAccountId      | string | The account ID of the source network instance.                                                                         | 1906814138***                   |          |
     * | TransitRouterDestinationResourceId| string | The destination network instance ID.                                                                          | tr-attach-bfve1cd4cjp****       |          |
     * | TransitRouterDestinationAccountId | string | The account ID of the destination network instance.                                                                       | 1906814138***                   |          |
     * | Bytes                             | number | The bandwidth.                                                                                     | 100                             |          |
     * | Packets                           | number | The number of packets.                                                                                     | 100                             |          |
     * | BytesRate                         | number | The traffic proportion.                                                                                 | 0.2                             |          |
     * | PacketsLostNoRoute                | number | The packet loss count due to no route.                                                                             | 2                               |          |
     * | PacketsLostBlackhole              | number | The packet loss count due to blackhole routing.                                                                           | 4                               |          |
     * | PacketsLostTTLExpired             | number | The packet loss count due to TTL timeout.                                                                           | 7                               |          |
     * ---
     * ## Internet Shared Bandwidth metric analysis (CBWP metric analysis)
     * ### Request parameters
     * | Name                | Type    | Required | Description                                                                 | Example                                      | Valid values |
     * |---------------------|---------|------|----------------------------------------------------------------------|---------------------------------------------|--------|
     * | NisTrafficRankingId | string  | Yes   | The ID of the network traffic analysis result.                                               | task-6462a7b4c4a54b****                     |        |
     * | NextToken           | string  | No   | The query token. The value is the NextToken parameter returned by the previous API call.   | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                             | 20                                          |        |
     * ### Response parameters
     * | Name                | Type    | Description                                           | Example                                      | Valid values |
     * |---------------------|---------|------------------------------------------------|---------------------------------------------|--------|
     * | -                   | object  | RpcResponse                                    |                                             |        |
     * | RequestId           | string  | The request ID.                                       | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941        |        |
     * | NisTrafficRankingId | string  | The ID of the network traffic analysis result.                           | task-7619ecb1db9148bab9f4                   |        |
     * | Status              | string  | The status of the node.                                 | Complete                                    |        |
     * | NextToken           | string  | The token for the next query.                       | LoeJLhK0fsDqYoXkXieZUqB2vWnccJtVnsyKu9KxFFOMQxtV8XckOg5lk7F2bhC+ |        |
     * | MaxResults          | integer | The paging size. Valid values: 1 to 100. Default value: 20.       | 20                                          |        |
     * | TotalCount          | integer | The total number of returned entries.                               | 72                                          |        |
     * | FlowRankingList     | array   | The list of network traffic analysis results.                         |                                             |        |
     * #### FlowRankingList element structure
     * | Name               | Type   | Description                                                                                               | Example                | Valid values                                                                 |
     * |--------------------|--------|----------------------------------------------------------------------------------------------------|-----------------------|------------------------------------------------------------------------|
     * | Direction          | string | The traffic direction based on the Alibaba Cloud network resource instance. Valid values:
     * ● in: Inbound traffic.
     * ● out: Outbound traffic.                     | in                    | -in / -out                                                             |
     * | PublicIpAddress    | string | The public IP address of the attached EIP.                                                                        | 118.31.***.86         |                                                                        |
     * | InstanceId         | string | The EIP ID attached to the Internet Shared Bandwidth.                                                                          | eip-fb6wzjl9hm****    |                                                                        |
     * | BindingResourceType| string | The type of the instance resource attached to the EIP.
     * ● Valid values:
     *   ○ EIP_ECS: ECS instance
     *   ○ EIP_ENI: Server Load Balancer (SLB) instance
     *   ○ EIP_NAT: NAT gateway
     *   ○ EIP_SLB: elastic network interface controller (NIC) instance
     *   ○ HAVIP_ECS: high-availability (active) virtual IP
     *   ○ TARGET_IP: IP address | EIP_NAT               | EIP_ECS / EIP_ENI / EIP_NAT / EIP_SLB / HAVIP_ECS / TARGET_IP         |
     * | BindingResourceId  | string | The instance resource attached to the EIP.                                                                             | ngw-ufwerthgvc*****   |                                                                        |
     * | Bytes              | number | The bandwidth.                                                                                             | 100                   |                                                                        |
     * | Packets            | number | The number of packets.                                                                                             | 100                   |                                                                        |
     *
     * @param request - DescribeNisTrafficRankingRequest
     *
     * @returns DescribeNisTrafficRankingResponse
     *
     * @param DescribeNisTrafficRankingRequest $request
     *
     * @return DescribeNisTrafficRankingResponse
     */
    public function describeNisTrafficRanking($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNisTrafficRankingWithOptions($request, $runtime);
    }

    /**
     * Retrieves the ranking of public network traffic details at 1-tuple, 2-tuple, and 5-tuple granularities, and supports sorting by metrics such as traffic volume and packet count.
     *
     * @deprecated openAPI GetInternetTuple is deprecated, please use nis::2021-12-16::GetNisNetworkRanking instead
     *
     * @param tmpReq - GetInternetTupleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetInternetTupleResponse
     *
     * @param GetInternetTupleRequest $tmpReq
     * @param RuntimeOptions          $runtime
     *
     * @return GetInternetTupleResponse
     */
    public function getInternetTupleWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetInternetTupleShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->cloudIpList) {
            $request->cloudIpListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->cloudIpList, 'CloudIpList', 'json');
        }

        if (null !== $tmpReq->instanceList) {
            $request->instanceListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->instanceList, 'InstanceList', 'json');
        }

        $query = [];
        if (null !== $request->accountIds) {
            @$query['AccountIds'] = $request->accountIds;
        }

        if (null !== $request->beginTime) {
            @$query['BeginTime'] = $request->beginTime;
        }

        if (null !== $request->cloudIp) {
            @$query['CloudIp'] = $request->cloudIp;
        }

        if (null !== $request->cloudIpListShrink) {
            @$query['CloudIpList'] = $request->cloudIpListShrink;
        }

        if (null !== $request->cloudIsp) {
            @$query['CloudIsp'] = $request->cloudIsp;
        }

        if (null !== $request->cloudPort) {
            @$query['CloudPort'] = $request->cloudPort;
        }

        if (null !== $request->direction) {
            @$query['Direction'] = $request->direction;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceListShrink) {
            @$query['InstanceList'] = $request->instanceListShrink;
        }

        if (null !== $request->orderBy) {
            @$query['OrderBy'] = $request->orderBy;
        }

        if (null !== $request->otherCity) {
            @$query['OtherCity'] = $request->otherCity;
        }

        if (null !== $request->otherCountry) {
            @$query['OtherCountry'] = $request->otherCountry;
        }

        if (null !== $request->otherIp) {
            @$query['OtherIp'] = $request->otherIp;
        }

        if (null !== $request->otherIsp) {
            @$query['OtherIsp'] = $request->otherIsp;
        }

        if (null !== $request->otherPort) {
            @$query['OtherPort'] = $request->otherPort;
        }

        if (null !== $request->protocol) {
            @$query['Protocol'] = $request->protocol;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->sort) {
            @$query['Sort'] = $request->sort;
        }

        if (null !== $request->topN) {
            @$query['TopN'] = $request->topN;
        }

        if (null !== $request->tupleType) {
            @$query['TupleType'] = $request->tupleType;
        }

        if (null !== $request->useMultiAccount) {
            @$query['UseMultiAccount'] = $request->useMultiAccount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetInternetTuple',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetInternetTupleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Retrieves the ranking of public network traffic details at 1-tuple, 2-tuple, and 5-tuple granularities, and supports sorting by metrics such as traffic volume and packet count.
     *
     * @deprecated openAPI GetInternetTuple is deprecated, please use nis::2021-12-16::GetNisNetworkRanking instead
     *
     * @param request - GetInternetTupleRequest
     *
     * @returns GetInternetTupleResponse
     *
     * @param GetInternetTupleRequest $request
     *
     * @return GetInternetTupleResponse
     */
    public function getInternetTuple($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getInternetTupleWithOptions($request, $runtime);
    }

    /**
     * Retrieves the real-time SNAT forwarding data rankings for a NAT gateway.
     *
     * @deprecated openAPI GetNatTopN is deprecated, please use nis::2021-12-16::GetNisNetworkRanking instead
     *
     * @param request - GetNatTopNRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetNatTopNResponse
     *
     * @param GetNatTopNRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return GetNatTopNResponse
     */
    public function getNatTopNWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->beginTime) {
            @$query['BeginTime'] = $request->beginTime;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->ip) {
            @$query['Ip'] = $request->ip;
        }

        if (null !== $request->natGatewayId) {
            @$query['NatGatewayId'] = $request->natGatewayId;
        }

        if (null !== $request->orderBy) {
            @$query['OrderBy'] = $request->orderBy;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->topN) {
            @$query['TopN'] = $request->topN;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetNatTopN',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetNatTopNResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Retrieves the real-time SNAT forwarding data rankings for a NAT gateway.
     *
     * @deprecated openAPI GetNatTopN is deprecated, please use nis::2021-12-16::GetNisNetworkRanking instead
     *
     * @param request - GetNatTopNRequest
     *
     * @returns GetNatTopNResponse
     *
     * @param GetNatTopNRequest $request
     *
     * @return GetNatTopNResponse
     */
    public function getNatTopN($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getNatTopNWithOptions($request, $runtime);
    }

    /**
     * Calls the GetNetworkReachableAnalysis operation to obtain the results of a network reachability analysis task.
     *
     * @remarks
     * *GetNetworkReachableAnalysis** is an asynchronous operation. The system returns a task ID, but the network reachability analysis result has not been obtained yet because the background task is still in progress. You can query the status of the network reachability analysis task:
     * - When the network reachability analysis task is in the **init** state, the task is in progress.
     * - When the network reachability analysis task is in the **finish** state, the task is complete and you can obtain the results.
     *
     * @param request - GetNetworkReachableAnalysisRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetNetworkReachableAnalysisResponse
     *
     * @param GetNetworkReachableAnalysisRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return GetNetworkReachableAnalysisResponse
     */
    public function getNetworkReachableAnalysisWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->networkReachableAnalysisId) {
            @$query['NetworkReachableAnalysisId'] = $request->networkReachableAnalysisId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetNetworkReachableAnalysis',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetNetworkReachableAnalysisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the GetNetworkReachableAnalysis operation to obtain the results of a network reachability analysis task.
     *
     * @remarks
     * *GetNetworkReachableAnalysis** is an asynchronous operation. The system returns a task ID, but the network reachability analysis result has not been obtained yet because the background task is still in progress. You can query the status of the network reachability analysis task:
     * - When the network reachability analysis task is in the **init** state, the task is in progress.
     * - When the network reachability analysis task is in the **finish** state, the task is complete and you can obtain the results.
     *
     * @param request - GetNetworkReachableAnalysisRequest
     *
     * @returns GetNetworkReachableAnalysisResponse
     *
     * @param GetNetworkReachableAnalysisRequest $request
     *
     * @return GetNetworkReachableAnalysisResponse
     */
    public function getNetworkReachableAnalysis($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getNetworkReachableAnalysisWithOptions($request, $runtime);
    }

    /**
     * Retrieves detailed metric trends for monitoring metrics in specified Network Intelligence Service (NIS) network analysis scenarios, including metric trends for traffic metrics in network traffic analysis scenarios and metric trends for performance metrics in performance observation scenarios.
     *
     * @remarks
     * Synchronization description for data query results:
     * - API data is synchronized every 6 hours. Current network analysis data can be queried only after 6 hours.
     * Supported analysis scenarios:
     * - Cross-zone internal network performance observation dashboard scenario
     * - Cross-region internal network performance observation dashboard scenario
     * ## Cross-zone internal network performance observation dashboard scenario
     * **Description**
     * -   If the query time span exceeds 5 days, the query result returns one data point per day.
     *
     * -   If the query time span exceeds 1 day, the query result returns one data point per hour.
     *
     * -   If the query time span is less than 1 day, the query result returns one data point every 5 minutes.
     * ### **Request parameters**
     * | **Name** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | RegionNo | string | Yes | The Alibaba Cloud region. |
     * | ResourceType | string | Yes | Set the value to **IntranetProbing**, which specifies that cross-zone performance monitoring trends are queried. |
     * | MetricName | string | Yes | The metric whose trends you want to query. Set the value to **rtt**, which specifies the round-trip time (RTT) of the probe. |
     * | Dimensions | object[\\] | Yes | The filter conditions. |
     * | \\-Name | string | Yes | The filter condition. Valid values:
     *  - **SourceZone**: the source zone of the probe. This parameter is required.
     *  - **DestinationZone**: the destination zone of the probe. This parameter is required. |
     * | \\-Value | string | Yes | The value of the filter condition. Examples:
     *  - SourceZone: cn-hangzhou-j
     *  - DestinationZone: cn-hangzhou-k |
     * ### **Response parameters**
     * | **Name** | **Type** | **Description** |
     * | --- | --- | --- |
     * | RequestId | string | The request ID. |
     * | Data | object | The cloud network metric trends data object. |
     * | Metrics | array | The metric trends collection. |
     * | \\-TimeStamp | long | The UNIX timestamp in milliseconds. |
     * | \\-Value | double | The metric value corresponding to the **MetricName** request parameter. |
     * | Unit | String | The unit of the **Value** parameter. |
     * ## **Cross-region internal network performance observation dashboard scenario**
     * **Description**
     * -   If the query time span exceeds 5 days, the query result returns one data point per day.
     *
     * -   If the query time span exceeds 1 day, the query result returns one data point per hour.
     *
     * -   If the query time span is less than 1 day, the query result returns one data point every 5 minutes.
     * ### **Request parameters**
     * | **Name** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | RegionNo | string | Yes | The Alibaba Cloud region. |
     * | ResourceType | string | Yes | Set the value to **IntranetProbing**, which specifies that cross-region performance observation rankings are queried. |
     * | Direction | string | Yes | The probe direction. Valid values:
     *  - **in**: probes destined for the region specified by RegionNo.
     *  - **out**: probes originating from the region specified by RegionNo. |
     * | MetricName | string | Yes | The metric whose trends you want to query. Set the value to **rtt**, which specifies the round-trip time (RTT) of the probe. |
     * | Dimensions | object[\\] | No | The filter conditions. |
     * | \\-Name | string | No | The filter condition. Set the value to **DestinationRegionNo**, which specifies the destination region of the probe. This parameter is required. |
     * | \\-Value | string | No | The ID of the destination region. Example: DestinationRegionNo: cn-shenzhen. |
     * ### **Response parameters**
     * | **Name** | **Type** | **Description** |
     * | --- | --- | --- |
     * | RequestId | string | The request ID. |
     * | Data | object | The cloud network metric trends data object. |
     * | Metrics | array | The metric trends collection. |
     * | \\-TimeStamp | long | The UNIX timestamp in milliseconds. |
     * | \\-Value | double | The metric value corresponding to the **MetricName** request parameter. |
     * | Unit | String | The unit of the **Value** parameter. |
     *
     * @param tmpReq - GetNisNetworkMetricsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetNisNetworkMetricsResponse
     *
     * @param GetNisNetworkMetricsRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return GetNisNetworkMetricsResponse
     */
    public function getNisNetworkMetricsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetNisNetworkMetricsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->dimensions) {
            $request->dimensionsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dimensions, 'Dimensions', 'json');
        }

        $query = [];
        if (null !== $request->accountIds) {
            @$query['AccountIds'] = $request->accountIds;
        }

        if (null !== $request->beginTime) {
            @$query['BeginTime'] = $request->beginTime;
        }

        if (null !== $request->dimensionsShrink) {
            @$query['Dimensions'] = $request->dimensionsShrink;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->regionNo) {
            @$query['RegionNo'] = $request->regionNo;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->scanBy) {
            @$query['ScanBy'] = $request->scanBy;
        }

        if (null !== $request->stepMinutes) {
            @$query['StepMinutes'] = $request->stepMinutes;
        }

        if (null !== $request->useCrossAccount) {
            @$query['UseCrossAccount'] = $request->useCrossAccount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetNisNetworkMetrics',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetNisNetworkMetricsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves detailed metric trends for monitoring metrics in specified Network Intelligence Service (NIS) network analysis scenarios, including metric trends for traffic metrics in network traffic analysis scenarios and metric trends for performance metrics in performance observation scenarios.
     *
     * @remarks
     * Synchronization description for data query results:
     * - API data is synchronized every 6 hours. Current network analysis data can be queried only after 6 hours.
     * Supported analysis scenarios:
     * - Cross-zone internal network performance observation dashboard scenario
     * - Cross-region internal network performance observation dashboard scenario
     * ## Cross-zone internal network performance observation dashboard scenario
     * **Description**
     * -   If the query time span exceeds 5 days, the query result returns one data point per day.
     *
     * -   If the query time span exceeds 1 day, the query result returns one data point per hour.
     *
     * -   If the query time span is less than 1 day, the query result returns one data point every 5 minutes.
     * ### **Request parameters**
     * | **Name** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | RegionNo | string | Yes | The Alibaba Cloud region. |
     * | ResourceType | string | Yes | Set the value to **IntranetProbing**, which specifies that cross-zone performance monitoring trends are queried. |
     * | MetricName | string | Yes | The metric whose trends you want to query. Set the value to **rtt**, which specifies the round-trip time (RTT) of the probe. |
     * | Dimensions | object[\\] | Yes | The filter conditions. |
     * | \\-Name | string | Yes | The filter condition. Valid values:
     *  - **SourceZone**: the source zone of the probe. This parameter is required.
     *  - **DestinationZone**: the destination zone of the probe. This parameter is required. |
     * | \\-Value | string | Yes | The value of the filter condition. Examples:
     *  - SourceZone: cn-hangzhou-j
     *  - DestinationZone: cn-hangzhou-k |
     * ### **Response parameters**
     * | **Name** | **Type** | **Description** |
     * | --- | --- | --- |
     * | RequestId | string | The request ID. |
     * | Data | object | The cloud network metric trends data object. |
     * | Metrics | array | The metric trends collection. |
     * | \\-TimeStamp | long | The UNIX timestamp in milliseconds. |
     * | \\-Value | double | The metric value corresponding to the **MetricName** request parameter. |
     * | Unit | String | The unit of the **Value** parameter. |
     * ## **Cross-region internal network performance observation dashboard scenario**
     * **Description**
     * -   If the query time span exceeds 5 days, the query result returns one data point per day.
     *
     * -   If the query time span exceeds 1 day, the query result returns one data point per hour.
     *
     * -   If the query time span is less than 1 day, the query result returns one data point every 5 minutes.
     * ### **Request parameters**
     * | **Name** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | RegionNo | string | Yes | The Alibaba Cloud region. |
     * | ResourceType | string | Yes | Set the value to **IntranetProbing**, which specifies that cross-region performance observation rankings are queried. |
     * | Direction | string | Yes | The probe direction. Valid values:
     *  - **in**: probes destined for the region specified by RegionNo.
     *  - **out**: probes originating from the region specified by RegionNo. |
     * | MetricName | string | Yes | The metric whose trends you want to query. Set the value to **rtt**, which specifies the round-trip time (RTT) of the probe. |
     * | Dimensions | object[\\] | No | The filter conditions. |
     * | \\-Name | string | No | The filter condition. Set the value to **DestinationRegionNo**, which specifies the destination region of the probe. This parameter is required. |
     * | \\-Value | string | No | The ID of the destination region. Example: DestinationRegionNo: cn-shenzhen. |
     * ### **Response parameters**
     * | **Name** | **Type** | **Description** |
     * | --- | --- | --- |
     * | RequestId | string | The request ID. |
     * | Data | object | The cloud network metric trends data object. |
     * | Metrics | array | The metric trends collection. |
     * | \\-TimeStamp | long | The UNIX timestamp in milliseconds. |
     * | \\-Value | double | The metric value corresponding to the **MetricName** request parameter. |
     * | Unit | String | The unit of the **Value** parameter. |
     *
     * @param request - GetNisNetworkMetricsRequest
     *
     * @returns GetNisNetworkMetricsResponse
     *
     * @param GetNisNetworkMetricsRequest $request
     *
     * @return GetNisNetworkMetricsResponse
     */
    public function getNisNetworkMetrics($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getNisNetworkMetricsWithOptions($request, $runtime);
    }

    /**
     * Ranks and analyzes traffic flowing through different cloud network resources and sorts probing metrics for Alibaba Cloud performance observability by using sorting algorithms and data processing capabilities to help you quickly identify network bottlenecks, optimize resource allocation, and improve overall network efficiency.
     *
     * @remarks
     * Supported analysis scenarios:
     * - Internet performance observability dashboard scenario
     * - Cross-zone internal network performance observability dashboard scenario
     * - Cross-region internal network performance observability dashboard scenario
     * ## Internet performance observability dashboard scenario
     * **Note**
     * You do not need to specify a time. The latest probing results are queried.
     * ### **Request parameters**
     * | **Name** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | RegionNo | string | Yes | The Alibaba Cloud region where the probing source is located. |
     * | ResourceType | string | Yes | Set the value to **InternetProbing**, which indicates querying the Internet performance observability rankings. |
     * | Direction | string | Yes | Set the value to **out**, which indicates that the probing direction is outbound traffic. |
     * | GroupBy | string | Yes | The dimension for metric ranking. Valid values: - **Country**: the probed country. - **CountryIsp**: the probed country and ISP. - **Province**: the probed province. - **ProvinceIsp**: the probed province and ISP. |
     * | OrderBy | string | Yes | The metric to be ranked. Set the value to **rtt**, which indicates the probed round-trip time (RTT). |
     * | Filter | object[\\] | No | The filter conditions. |
     * | \\-Name | string | No | The filter condition. Valid values:
     *  - **Country**: the probed country.
     *  - **Province**: the probed province.
     * - **Isp**: the probed ISP. |
     * | \\-Value | string | No | The value of the filter condition. |
     * ### **Response parameters**
     * | **Name** | **Type** | **Description** |
     * | --- | --- | --- |
     * | RequestId | string | The request ID. |
     * | Data | array | The collection of cloud network metric ranking data. |
     * | Country | string | The probed country. |
     * | Province | string | The probed province. |
     * | Isp | string | The probed ISP. |
     * | RTT | double | The probed RTT. Unit: ms. |
     * ## Cross-zone internal network performance observability dashboard scenario
     * **Note**
     * The maximum query time span is 1 hour.
     * ### **Request parameters**
     * | **Name** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | RegionNo | string | Yes | The Alibaba Cloud region. |
     * | ResourceType | string | Yes | Set the value to **IntranetProbing**, which indicates querying the cross-zone performance observability rankings. |
     * | Direction | string | Yes | Because the probing source or destination must be specified in the **Filter** parameter, the direction is already determined. Therefore, specifying **in** or **out** has no effect. |
     * | GroupBy | string | Yes | The dimension for metric ranking. Set the value to **ZonePair**, which indicates aggregation and analysis by zone pair. |
     * | OrderBy | string | Yes | The metric to be ranked. Set the value to **rtt**, which indicates the probed RTT. |
     * | Filter | object[\\] | Yes | The filter conditions. |
     * | \\-Name | string | Yes | The filter condition. Valid values:
     *  - **SourceZone**: the source zone for probing.
     *  - **DestinationZone**: the destination zone for probing.
     *  **Note:** You must specify at least one of **SourceZone** and **DestinationZone**. |
     * | \\-Value | string | Yes | The value of the filter condition. |
     * ### **Response parameters**
     * | **Name** | **Type** | **Description** |
     * | --- | --- | --- |
     * | RequestId | string | The request ID. |
     * | Data | array | The collection of cloud network metric ranking data. |
     * | SourceZone | string | The source zone for probing. |
     * | DestinationZone | string | The destination zone for probing. |
     * | RTT | double | The probed RTT. Unit: ms. |
     * ## **Cross-region internal network performance observability dashboard scenario**
     * **Note**
     * The maximum query time span is 24 hours. If no time span is specified, the data of the last 1 hour is queried by default.
     * ### **Request parameters**
     * | **Name** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | RegionNo | string | Yes | The Alibaba Cloud region. |
     * | ResourceType | string | Yes | Set the value to **IntranetProbing**, which indicates querying the cross-region performance observability rankings. |
     * | Direction | string | Yes | The probing direction. Valid values: - **in**: probing with RegionNo as the destination. - **out**: probing with RegionNo as the source. |
     * | GroupBy | string | Yes | The dimension for metric ranking. Set the value to **RegionPair**, which indicates aggregation and analysis by region pair. |
     * | OrderBy | string | Yes | The metric to be ranked. Set the value to **rtt**, which indicates the probed RTT. |
     * | Filter | object[\\] | No | The filter conditions. |
     * | \\-Name | string | No | The filter condition. Set the value to **DestinationRegionNo**. When **Direction** is set to **out**, you can specify this parameter to indicate the destination region for probing. |
     * | \\-Value | string | No | The destination region. |
     * ### **Response parameters**
     * | **Name** | **Type** | **Description** |
     * | --- | --- | --- |
     * | RequestId | string | The request ID. |
     * | Data | array | The collection of cloud network metric ranking data. |
     * | RegionNo | string | The source region for probing. |
     * | DestinationRegionNo | string | The destination region for probing. |
     * | RTT | double | The probed RTT. Unit: ms. |
     *
     * @param tmpReq - GetNisNetworkRankingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetNisNetworkRankingResponse
     *
     * @param GetNisNetworkRankingRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return GetNisNetworkRankingResponse
     */
    public function getNisNetworkRankingWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetNisNetworkRankingShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filter) {
            $request->filterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filter, 'Filter', 'json');
        }

        $query = [];
        if (null !== $request->accountIds) {
            @$query['AccountIds'] = $request->accountIds;
        }

        if (null !== $request->beginTime) {
            @$query['BeginTime'] = $request->beginTime;
        }

        if (null !== $request->direction) {
            @$query['Direction'] = $request->direction;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->filterShrink) {
            @$query['Filter'] = $request->filterShrink;
        }

        if (null !== $request->groupBy) {
            @$query['GroupBy'] = $request->groupBy;
        }

        if (null !== $request->orderBy) {
            @$query['OrderBy'] = $request->orderBy;
        }

        if (null !== $request->regionNo) {
            @$query['RegionNo'] = $request->regionNo;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->sort) {
            @$query['Sort'] = $request->sort;
        }

        if (null !== $request->topN) {
            @$query['TopN'] = $request->topN;
        }

        if (null !== $request->useCrossAccount) {
            @$query['UseCrossAccount'] = $request->useCrossAccount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetNisNetworkRanking',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetNisNetworkRankingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Ranks and analyzes traffic flowing through different cloud network resources and sorts probing metrics for Alibaba Cloud performance observability by using sorting algorithms and data processing capabilities to help you quickly identify network bottlenecks, optimize resource allocation, and improve overall network efficiency.
     *
     * @remarks
     * Supported analysis scenarios:
     * - Internet performance observability dashboard scenario
     * - Cross-zone internal network performance observability dashboard scenario
     * - Cross-region internal network performance observability dashboard scenario
     * ## Internet performance observability dashboard scenario
     * **Note**
     * You do not need to specify a time. The latest probing results are queried.
     * ### **Request parameters**
     * | **Name** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | RegionNo | string | Yes | The Alibaba Cloud region where the probing source is located. |
     * | ResourceType | string | Yes | Set the value to **InternetProbing**, which indicates querying the Internet performance observability rankings. |
     * | Direction | string | Yes | Set the value to **out**, which indicates that the probing direction is outbound traffic. |
     * | GroupBy | string | Yes | The dimension for metric ranking. Valid values: - **Country**: the probed country. - **CountryIsp**: the probed country and ISP. - **Province**: the probed province. - **ProvinceIsp**: the probed province and ISP. |
     * | OrderBy | string | Yes | The metric to be ranked. Set the value to **rtt**, which indicates the probed round-trip time (RTT). |
     * | Filter | object[\\] | No | The filter conditions. |
     * | \\-Name | string | No | The filter condition. Valid values:
     *  - **Country**: the probed country.
     *  - **Province**: the probed province.
     * - **Isp**: the probed ISP. |
     * | \\-Value | string | No | The value of the filter condition. |
     * ### **Response parameters**
     * | **Name** | **Type** | **Description** |
     * | --- | --- | --- |
     * | RequestId | string | The request ID. |
     * | Data | array | The collection of cloud network metric ranking data. |
     * | Country | string | The probed country. |
     * | Province | string | The probed province. |
     * | Isp | string | The probed ISP. |
     * | RTT | double | The probed RTT. Unit: ms. |
     * ## Cross-zone internal network performance observability dashboard scenario
     * **Note**
     * The maximum query time span is 1 hour.
     * ### **Request parameters**
     * | **Name** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | RegionNo | string | Yes | The Alibaba Cloud region. |
     * | ResourceType | string | Yes | Set the value to **IntranetProbing**, which indicates querying the cross-zone performance observability rankings. |
     * | Direction | string | Yes | Because the probing source or destination must be specified in the **Filter** parameter, the direction is already determined. Therefore, specifying **in** or **out** has no effect. |
     * | GroupBy | string | Yes | The dimension for metric ranking. Set the value to **ZonePair**, which indicates aggregation and analysis by zone pair. |
     * | OrderBy | string | Yes | The metric to be ranked. Set the value to **rtt**, which indicates the probed RTT. |
     * | Filter | object[\\] | Yes | The filter conditions. |
     * | \\-Name | string | Yes | The filter condition. Valid values:
     *  - **SourceZone**: the source zone for probing.
     *  - **DestinationZone**: the destination zone for probing.
     *  **Note:** You must specify at least one of **SourceZone** and **DestinationZone**. |
     * | \\-Value | string | Yes | The value of the filter condition. |
     * ### **Response parameters**
     * | **Name** | **Type** | **Description** |
     * | --- | --- | --- |
     * | RequestId | string | The request ID. |
     * | Data | array | The collection of cloud network metric ranking data. |
     * | SourceZone | string | The source zone for probing. |
     * | DestinationZone | string | The destination zone for probing. |
     * | RTT | double | The probed RTT. Unit: ms. |
     * ## **Cross-region internal network performance observability dashboard scenario**
     * **Note**
     * The maximum query time span is 24 hours. If no time span is specified, the data of the last 1 hour is queried by default.
     * ### **Request parameters**
     * | **Name** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | RegionNo | string | Yes | The Alibaba Cloud region. |
     * | ResourceType | string | Yes | Set the value to **IntranetProbing**, which indicates querying the cross-region performance observability rankings. |
     * | Direction | string | Yes | The probing direction. Valid values: - **in**: probing with RegionNo as the destination. - **out**: probing with RegionNo as the source. |
     * | GroupBy | string | Yes | The dimension for metric ranking. Set the value to **RegionPair**, which indicates aggregation and analysis by region pair. |
     * | OrderBy | string | Yes | The metric to be ranked. Set the value to **rtt**, which indicates the probed RTT. |
     * | Filter | object[\\] | No | The filter conditions. |
     * | \\-Name | string | No | The filter condition. Set the value to **DestinationRegionNo**. When **Direction** is set to **out**, you can specify this parameter to indicate the destination region for probing. |
     * | \\-Value | string | No | The destination region. |
     * ### **Response parameters**
     * | **Name** | **Type** | **Description** |
     * | --- | --- | --- |
     * | RequestId | string | The request ID. |
     * | Data | array | The collection of cloud network metric ranking data. |
     * | RegionNo | string | The source region for probing. |
     * | DestinationRegionNo | string | The destination region for probing. |
     * | RTT | double | The probed RTT. Unit: ms. |
     *
     * @param request - GetNisNetworkRankingRequest
     *
     * @returns GetNisNetworkRankingResponse
     *
     * @param GetNisNetworkRankingRequest $request
     *
     * @return GetNisNetworkRankingResponse
     */
    public function getNisNetworkRanking($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getNisNetworkRankingWithOptions($request, $runtime);
    }

    /**
     * Retrieves the metric trends of network traffic analysis.
     *
     * @param tmpReq - GetNisTrafficMetricsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetNisTrafficMetricsResponse
     *
     * @param GetNisTrafficMetricsRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return GetNisTrafficMetricsResponse
     */
    public function getNisTrafficMetricsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetNisTrafficMetricsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filter) {
            $request->filterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filter, 'Filter', 'json');
        }

        $query = [];
        if (null !== $request->beginTime) {
            @$query['BeginTime'] = $request->beginTime;
        }

        if (null !== $request->direction) {
            @$query['Direction'] = $request->direction;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->filterShrink) {
            @$query['Filter'] = $request->filterShrink;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionNo) {
            @$query['RegionNo'] = $request->regionNo;
        }

        if (null !== $request->scanBy) {
            @$query['ScanBy'] = $request->scanBy;
        }

        if (null !== $request->stepMinutes) {
            @$query['StepMinutes'] = $request->stepMinutes;
        }

        if (null !== $request->storageInterval) {
            @$query['StorageInterval'] = $request->storageInterval;
        }

        if (null !== $request->trafficAnalyzerId) {
            @$query['TrafficAnalyzerId'] = $request->trafficAnalyzerId;
        }

        if (null !== $request->trafficScenario) {
            @$query['TrafficScenario'] = $request->trafficScenario;
        }

        if (null !== $request->tupleDimension) {
            @$query['TupleDimension'] = $request->tupleDimension;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetNisTrafficMetrics',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetNisTrafficMetricsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the metric trends of network traffic analysis.
     *
     * @param request - GetNisTrafficMetricsRequest
     *
     * @returns GetNisTrafficMetricsResponse
     *
     * @param GetNisTrafficMetricsRequest $request
     *
     * @return GetNisTrafficMetricsResponse
     */
    public function getNisTrafficMetrics($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getNisTrafficMetricsWithOptions($request, $runtime);
    }

    /**
     * Queries the ranking of cross-region traffic details. The query covers 1-tuple, 2-tuple, and 5-tuple granularities and supports sorting by metrics such as traffic volume and packet count.
     *
     * @deprecated openAPI GetTransitRouterFlowTopN is deprecated, please use nis::2021-12-16::GetNisNetworkRanking instead
     *
     * @param tmpReq - GetTransitRouterFlowTopNRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTransitRouterFlowTopNResponse
     *
     * @param GetTransitRouterFlowTopNRequest $tmpReq
     * @param RuntimeOptions                  $runtime
     *
     * @return GetTransitRouterFlowTopNResponse
     */
    public function getTransitRouterFlowTopNWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetTransitRouterFlowTopNShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->accountIds) {
            $request->accountIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->accountIds, 'AccountIds', 'json');
        }

        $query = [];
        if (null !== $request->accountIdsShrink) {
            @$query['AccountIds'] = $request->accountIdsShrink;
        }

        if (null !== $request->bandwithPackageId) {
            @$query['BandwithPackageId'] = $request->bandwithPackageId;
        }

        if (null !== $request->beginTime) {
            @$query['BeginTime'] = $request->beginTime;
        }

        if (null !== $request->cenId) {
            @$query['CenId'] = $request->cenId;
        }

        if (null !== $request->direction) {
            @$query['Direction'] = $request->direction;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->groupBy) {
            @$query['GroupBy'] = $request->groupBy;
        }

        if (null !== $request->orderBy) {
            @$query['OrderBy'] = $request->orderBy;
        }

        if (null !== $request->otherIp) {
            @$query['OtherIp'] = $request->otherIp;
        }

        if (null !== $request->otherPort) {
            @$query['OtherPort'] = $request->otherPort;
        }

        if (null !== $request->otherRegion) {
            @$query['OtherRegion'] = $request->otherRegion;
        }

        if (null !== $request->protocol) {
            @$query['Protocol'] = $request->protocol;
        }

        if (null !== $request->sort) {
            @$query['Sort'] = $request->sort;
        }

        if (null !== $request->thisIp) {
            @$query['ThisIp'] = $request->thisIp;
        }

        if (null !== $request->thisPort) {
            @$query['ThisPort'] = $request->thisPort;
        }

        if (null !== $request->thisRegion) {
            @$query['ThisRegion'] = $request->thisRegion;
        }

        if (null !== $request->topN) {
            @$query['TopN'] = $request->topN;
        }

        if (null !== $request->useMultiAccount) {
            @$query['UseMultiAccount'] = $request->useMultiAccount;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTransitRouterFlowTopN',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetTransitRouterFlowTopNResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Queries the ranking of cross-region traffic details. The query covers 1-tuple, 2-tuple, and 5-tuple granularities and supports sorting by metrics such as traffic volume and packet count.
     *
     * @deprecated openAPI GetTransitRouterFlowTopN is deprecated, please use nis::2021-12-16::GetNisNetworkRanking instead
     *
     * @param request - GetTransitRouterFlowTopNRequest
     *
     * @returns GetTransitRouterFlowTopNResponse
     *
     * @param GetTransitRouterFlowTopNRequest $request
     *
     * @return GetTransitRouterFlowTopNResponse
     */
    public function getTransitRouterFlowTopN($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getTransitRouterFlowTopNWithOptions($request, $runtime);
    }

    /**
     * Queries the ranking of hybrid cloud traffic details. The ranking covers 1-tuple, 2-tuple, and 5-tuple granularities and supports sorting by metrics such as traffic volume and packet count.
     *
     * @deprecated openAPI GetVbrFlowTopN is deprecated, please use nis::2021-12-16::GetNisNetworkRanking instead
     *
     * @param tmpReq - GetVbrFlowTopNRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetVbrFlowTopNResponse
     *
     * @param GetVbrFlowTopNRequest $tmpReq
     * @param RuntimeOptions        $runtime
     *
     * @return GetVbrFlowTopNResponse
     */
    public function getVbrFlowTopNWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetVbrFlowTopNShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->accountIds) {
            $request->accountIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->accountIds, 'AccountIds', 'json');
        }

        $query = [];
        if (null !== $request->accountIdsShrink) {
            @$query['AccountIds'] = $request->accountIdsShrink;
        }

        if (null !== $request->attachmentId) {
            @$query['AttachmentId'] = $request->attachmentId;
        }

        if (null !== $request->beginTime) {
            @$query['BeginTime'] = $request->beginTime;
        }

        if (null !== $request->cenId) {
            @$query['CenId'] = $request->cenId;
        }

        if (null !== $request->cloudIp) {
            @$query['CloudIp'] = $request->cloudIp;
        }

        if (null !== $request->cloudPort) {
            @$query['CloudPort'] = $request->cloudPort;
        }

        if (null !== $request->direction) {
            @$query['Direction'] = $request->direction;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->groupBy) {
            @$query['GroupBy'] = $request->groupBy;
        }

        if (null !== $request->orderBy) {
            @$query['OrderBy'] = $request->orderBy;
        }

        if (null !== $request->otherIp) {
            @$query['OtherIp'] = $request->otherIp;
        }

        if (null !== $request->otherPort) {
            @$query['OtherPort'] = $request->otherPort;
        }

        if (null !== $request->protocol) {
            @$query['Protocol'] = $request->protocol;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->sort) {
            @$query['Sort'] = $request->sort;
        }

        if (null !== $request->topN) {
            @$query['TopN'] = $request->topN;
        }

        if (null !== $request->useMultiAccount) {
            @$query['UseMultiAccount'] = $request->useMultiAccount;
        }

        if (null !== $request->virtualBorderRouterId) {
            @$query['VirtualBorderRouterId'] = $request->virtualBorderRouterId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetVbrFlowTopN',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetVbrFlowTopNResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Queries the ranking of hybrid cloud traffic details. The ranking covers 1-tuple, 2-tuple, and 5-tuple granularities and supports sorting by metrics such as traffic volume and packet count.
     *
     * @deprecated openAPI GetVbrFlowTopN is deprecated, please use nis::2021-12-16::GetNisNetworkRanking instead
     *
     * @param request - GetVbrFlowTopNRequest
     *
     * @returns GetVbrFlowTopNResponse
     *
     * @param GetVbrFlowTopNRequest $request
     *
     * @return GetVbrFlowTopNResponse
     */
    public function getVbrFlowTopN($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getVbrFlowTopNWithOptions($request, $runtime);
    }

    /**
     * Queries the list of product types for inspection objects.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNisInspectionResourceTypeResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return ListNisInspectionResourceTypeResponse
     */
    public function listNisInspectionResourceTypeWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'ListNisInspectionResourceType',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNisInspectionResourceTypeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of product types for inspection objects.
     *
     * @returns ListNisInspectionResourceTypeResponse
     *
     * @return ListNisInspectionResourceTypeResponse
     */
    public function listNisInspectionResourceType()
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNisInspectionResourceTypeWithOptions($runtime);
    }

    /**
     * Queries inspection task reports.
     *
     * @param request - ListNisInspectionTaskReportsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNisInspectionTaskReportsResponse
     *
     * @param ListNisInspectionTaskReportsRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return ListNisInspectionTaskReportsResponse
     */
    public function listNisInspectionTaskReportsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->inspectionTaskId) {
            @$query['InspectionTaskId'] = $request->inspectionTaskId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListNisInspectionTaskReports',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNisInspectionTaskReportsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries inspection task reports.
     *
     * @param request - ListNisInspectionTaskReportsRequest
     *
     * @returns ListNisInspectionTaskReportsResponse
     *
     * @param ListNisInspectionTaskReportsRequest $request
     *
     * @return ListNisInspectionTaskReportsResponse
     */
    public function listNisInspectionTaskReports($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNisInspectionTaskReportsWithOptions($request, $runtime);
    }

    /**
     * Lists network inspection tasks.
     *
     * @param request - ListNisInspectionTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNisInspectionTasksResponse
     *
     * @param ListNisInspectionTasksRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ListNisInspectionTasksResponse
     */
    public function listNisInspectionTasksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->inspectionName) {
            @$query['InspectionName'] = $request->inspectionName;
        }

        if (null !== $request->inspectionProject) {
            @$query['InspectionProject'] = $request->inspectionProject;
        }

        if (null !== $request->inspectionTaskId) {
            @$query['InspectionTaskId'] = $request->inspectionTaskId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListNisInspectionTasks',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNisInspectionTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists network inspection tasks.
     *
     * @param request - ListNisInspectionTasksRequest
     *
     * @returns ListNisInspectionTasksResponse
     *
     * @param ListNisInspectionTasksRequest $request
     *
     * @return ListNisInspectionTasksResponse
     */
    public function listNisInspectionTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNisInspectionTasksWithOptions($request, $runtime);
    }

    /**
     * 查询数据源信息.
     *
     * @remarks
     * 调用本接口，查询当前账号下指定分析器或数据源的映射信息。
     * `TrafficAnalyzerId` 和 `DataSourceId` 至少填写一个。即使指定了 `MappingId` 或 `MappingName`，也需要满足这一条件。
     * 多个有效筛选条件按“且”的关系组合，ID、地域、类型及映射名称使用完整值匹配。可选筛选条件不使用时请省略，不要传入空字符串。
     * 按数据源 ID 查询时，如果该数据源没有映射，可能返回 `ResourceNotFound.DataSourceId`。查询某个分析器下是否存在映射，建议传入分析器 ID，并使用 `MappingId` 进一步筛选。
     * 首次查询不传 `NextToken`。如响应包含非空令牌，将其原样传入下一次请求并保持查询条件一致，一直查询到不再返回有效令牌。不要仅根据本页记录数量判断是否还有下一页。
     *
     * @param request - ListNisTrafficAnalyzerDataMappingsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNisTrafficAnalyzerDataMappingsResponse
     *
     * @param ListNisTrafficAnalyzerDataMappingsRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return ListNisTrafficAnalyzerDataMappingsResponse
     */
    public function listNisTrafficAnalyzerDataMappingsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dataSourceId) {
            @$query['DataSourceId'] = $request->dataSourceId;
        }

        if (null !== $request->dataSourceRegionId) {
            @$query['DataSourceRegionId'] = $request->dataSourceRegionId;
        }

        if (null !== $request->dataSourceType) {
            @$query['DataSourceType'] = $request->dataSourceType;
        }

        if (null !== $request->mappingId) {
            @$query['MappingId'] = $request->mappingId;
        }

        if (null !== $request->mappingName) {
            @$query['MappingName'] = $request->mappingName;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->trafficAnalyzerId) {
            @$query['TrafficAnalyzerId'] = $request->trafficAnalyzerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListNisTrafficAnalyzerDataMappings',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListNisTrafficAnalyzerDataMappingsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询数据源信息.
     *
     * @remarks
     * 调用本接口，查询当前账号下指定分析器或数据源的映射信息。
     * `TrafficAnalyzerId` 和 `DataSourceId` 至少填写一个。即使指定了 `MappingId` 或 `MappingName`，也需要满足这一条件。
     * 多个有效筛选条件按“且”的关系组合，ID、地域、类型及映射名称使用完整值匹配。可选筛选条件不使用时请省略，不要传入空字符串。
     * 按数据源 ID 查询时，如果该数据源没有映射，可能返回 `ResourceNotFound.DataSourceId`。查询某个分析器下是否存在映射，建议传入分析器 ID，并使用 `MappingId` 进一步筛选。
     * 首次查询不传 `NextToken`。如响应包含非空令牌，将其原样传入下一次请求并保持查询条件一致，一直查询到不再返回有效令牌。不要仅根据本页记录数量判断是否还有下一页。
     *
     * @param request - ListNisTrafficAnalyzerDataMappingsRequest
     *
     * @returns ListNisTrafficAnalyzerDataMappingsResponse
     *
     * @param ListNisTrafficAnalyzerDataMappingsRequest $request
     *
     * @return ListNisTrafficAnalyzerDataMappingsResponse
     */
    public function listNisTrafficAnalyzerDataMappings($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listNisTrafficAnalyzerDataMappingsWithOptions($request, $runtime);
    }

    /**
     * Modifies the name of an existing data source mapping.
     *
     * @remarks
     * Modifies the name of an existing data source mapping.
     * This operation does not change the analyzer, data source, or region associated with the mapping. If `MappingName` is omitted, is an empty string, or contains only whitespace characters, the original name remains unchanged. You cannot use these values to clear the name.
     * After the modification, you can call `ListNisTrafficAnalyzerDataMappings` and specify the analyzer ID and mapping ID to verify the new name.
     *
     * @param request - ModifyNisTrafficAnalyzerDataMappingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyNisTrafficAnalyzerDataMappingResponse
     *
     * @param ModifyNisTrafficAnalyzerDataMappingRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return ModifyNisTrafficAnalyzerDataMappingResponse
     */
    public function modifyNisTrafficAnalyzerDataMappingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->mappingId) {
            @$query['MappingId'] = $request->mappingId;
        }

        if (null !== $request->mappingName) {
            @$query['MappingName'] = $request->mappingName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyNisTrafficAnalyzerDataMapping',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyNisTrafficAnalyzerDataMappingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the name of an existing data source mapping.
     *
     * @remarks
     * Modifies the name of an existing data source mapping.
     * This operation does not change the analyzer, data source, or region associated with the mapping. If `MappingName` is omitted, is an empty string, or contains only whitespace characters, the original name remains unchanged. You cannot use these values to clear the name.
     * After the modification, you can call `ListNisTrafficAnalyzerDataMappings` and specify the analyzer ID and mapping ID to verify the new name.
     *
     * @param request - ModifyNisTrafficAnalyzerDataMappingRequest
     *
     * @returns ModifyNisTrafficAnalyzerDataMappingResponse
     *
     * @param ModifyNisTrafficAnalyzerDataMappingRequest $request
     *
     * @return ModifyNisTrafficAnalyzerDataMappingResponse
     */
    public function modifyNisTrafficAnalyzerDataMapping($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyNisTrafficAnalyzerDataMappingWithOptions($request, $runtime);
    }

    /**
     * 解绑数据源信息.
     *
     * @remarks
     * 调用本接口，移除数据源与流量分析器之间的映射。
     * 本接口操作对象为映射关系，不用于删除流量分析器或原始流日志资源。对于转发路由器流日志，解除关联还涉及数据源侧状态同步，接口成功不代表所有下游同步已即时完成。
     * 映射不存在或已被移除时，再次调用可能返回 `ResourceNotFound.MappingId`。如需确认映射是否已移除，可调用 `ListNisTrafficAnalyzerDataMappings`，传入原分析器 ID 和映射 ID，检查返回列表。
     * 执行前可设置 `DryRun=true` 预检查。收到 `DryRunOperation` 表示预检查通过，本次未移除映射；实际移除时设置 `DryRun=false`。
     *
     * @param request - RemoveNisTrafficAnalyzerDataMappingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveNisTrafficAnalyzerDataMappingResponse
     *
     * @param RemoveNisTrafficAnalyzerDataMappingRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return RemoveNisTrafficAnalyzerDataMappingResponse
     */
    public function removeNisTrafficAnalyzerDataMappingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->mappingId) {
            @$query['MappingId'] = $request->mappingId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveNisTrafficAnalyzerDataMapping',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveNisTrafficAnalyzerDataMappingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 解绑数据源信息.
     *
     * @remarks
     * 调用本接口，移除数据源与流量分析器之间的映射。
     * 本接口操作对象为映射关系，不用于删除流量分析器或原始流日志资源。对于转发路由器流日志，解除关联还涉及数据源侧状态同步，接口成功不代表所有下游同步已即时完成。
     * 映射不存在或已被移除时，再次调用可能返回 `ResourceNotFound.MappingId`。如需确认映射是否已移除，可调用 `ListNisTrafficAnalyzerDataMappings`，传入原分析器 ID 和映射 ID，检查返回列表。
     * 执行前可设置 `DryRun=true` 预检查。收到 `DryRunOperation` 表示预检查通过，本次未移除映射；实际移除时设置 `DryRun=false`。
     *
     * @param request - RemoveNisTrafficAnalyzerDataMappingRequest
     *
     * @returns RemoveNisTrafficAnalyzerDataMappingResponse
     *
     * @param RemoveNisTrafficAnalyzerDataMappingRequest $request
     *
     * @return RemoveNisTrafficAnalyzerDataMappingResponse
     */
    public function removeNisTrafficAnalyzerDataMapping($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeNisTrafficAnalyzerDataMappingWithOptions($request, $runtime);
    }

    /**
     * Sends an A2A streaming message.
     *
     * @param tmpReq - SendNapalStreamMessageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendNapalStreamMessageResponse
     *
     * @param SendNapalStreamMessageRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return SendNapalStreamMessageResponse
     */
    public function sendNapalStreamMessageWithSSE($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SendNapalStreamMessageShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->configuration) {
            $request->configurationShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->configuration, 'Configuration', 'json');
        }

        if (null !== $tmpReq->message) {
            $request->messageShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->message, 'Message', 'json');
        }

        if (null !== $tmpReq->metadata) {
            $request->metadataShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->metadata, 'Metadata', 'json');
        }

        $body = [];
        if (null !== $request->configurationShrink) {
            @$body['Configuration'] = $request->configurationShrink;
        }

        if (null !== $request->messageShrink) {
            @$body['Message'] = $request->messageShrink;
        }

        if (null !== $request->metadataShrink) {
            @$body['Metadata'] = $request->metadataShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SendNapalStreamMessage',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);
        $sseResp = $this->callSSEApi($params, $req, $runtime);

        foreach ($sseResp as $resp) {
            if (null !== $resp->event && null !== $resp->event->data) {
                $data = json_decode($resp->event->data, true);

                yield SendNapalStreamMessageResponse::fromMap([
                    'statusCode' => $resp->statusCode,
                    'headers' => $resp->headers,
                    'id' => $resp->event->id,
                    'event' => $resp->event->event,
                    'body' => $data,
                ]);
            }
        }
    }

    /**
     * Sends an A2A streaming message.
     *
     * @param tmpReq - SendNapalStreamMessageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendNapalStreamMessageResponse
     *
     * @param SendNapalStreamMessageRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return SendNapalStreamMessageResponse
     */
    public function sendNapalStreamMessageWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SendNapalStreamMessageShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->configuration) {
            $request->configurationShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->configuration, 'Configuration', 'json');
        }

        if (null !== $tmpReq->message) {
            $request->messageShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->message, 'Message', 'json');
        }

        if (null !== $tmpReq->metadata) {
            $request->metadataShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->metadata, 'Metadata', 'json');
        }

        $body = [];
        if (null !== $request->configurationShrink) {
            @$body['Configuration'] = $request->configurationShrink;
        }

        if (null !== $request->messageShrink) {
            @$body['Message'] = $request->messageShrink;
        }

        if (null !== $request->metadataShrink) {
            @$body['Metadata'] = $request->metadataShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SendNapalStreamMessage',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendNapalStreamMessageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends an A2A streaming message.
     *
     * @param request - SendNapalStreamMessageRequest
     *
     * @returns SendNapalStreamMessageResponse
     *
     * @param SendNapalStreamMessageRequest $request
     *
     * @return SendNapalStreamMessageResponse
     */
    public function sendNapalStreamMessage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendNapalStreamMessageWithOptions($request, $runtime);
    }

    /**
     * Triggers an inspection task to generate an inspection report.
     *
     * @param request - StartNisInspectionTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartNisInspectionTaskResponse
     *
     * @param StartNisInspectionTaskRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return StartNisInspectionTaskResponse
     */
    public function startNisInspectionTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->inspectionTaskId) {
            @$query['InspectionTaskId'] = $request->inspectionTaskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartNisInspectionTask',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StartNisInspectionTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Triggers an inspection task to generate an inspection report.
     *
     * @param request - StartNisInspectionTaskRequest
     *
     * @returns StartNisInspectionTaskResponse
     *
     * @param StartNisInspectionTaskRequest $request
     *
     * @return StartNisInspectionTaskResponse
     */
    public function startNisInspectionTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->startNisInspectionTaskWithOptions($request, $runtime);
    }

    /**
     * Triggers Network Intelligence Service (NIS) network traffic analysis to execute a traffic sorting node within a specified scope.
     *
     * @remarks
     * [Make sure that you fully understand the billing methods and pricing of NIS Traffic Analyzer before you call this operation.](https://www.alibabacloud.com/help/en/nis/product-overview/billing-method-new-version)
     * Before you call this operation, you must create a traffic analyzer and add a data source.
     * [Create a traffic analyzer](https://www.alibabacloud.com/help/en/nis/user-guide/traffic-analyzer-management#39d1693bce6yp)
     * [Add a data source](https://www.alibabacloud.com/help/en/nis/user-guide/data-source-management#73845748bfstv)
     * Supported analysis scenarios:
     * - All VPC network traffic analysis
     * - Internet VPC network traffic analysis
     * - All transit router network traffic analysis
     * - Internet Shared Bandwidth metric analysis
     * ## All VPC flow log analysis.
     * ### Request parameters
     * | Name              | Type     | Required | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Example                                     | Valid values                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
     * |-------------------|----------|------|---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|------------------------------------------|--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
     * | RegionNo          | string   | Yes   | The region where the resource is located.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | cn-shanghai                              | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | TrafficAnalyzerId | string   | Yes   | The network traffic analysis ID.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       | nta-262****ca07f                         | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | TrafficScenario   | string   | Yes   | The supported analysis scenario:
     * ● All VPC flow log analysis                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | Fixed value: VpcFlowLogAll                    | VpcFlowLogAll                                                                                                                                                                                                                                                                                                                                                                                                                                         |
     * | Direction         | string   | Yes   | The network traffic direction based on Alibaba Cloud resources. ● In: inbound traffic to the elastic network interface (ENI).
     * ● Out: outbound traffic from the ENI.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | In                         |  - In
     * - Out                                                                                                                                                                                                                                                                                                                                                                                                                                            |
     * | TupleDimension    | string   | Yes   | The aggregation dimension for traffic storage.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     | Tuple1                 | - Tuple1
     * - Tuple2
     * - Tuple5                                                                                                                                                                                                                                                                                                                                                                                                                              |
     * | GroupBy           | array    | No   | The dimensions for traffic aggregation and sorting.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |  | -                                                                                                                                                                                                                                                                                                                                                                                                                                                  |
     * |                   | string   | No   | Specifies the traffic aggregation dimension based on the TupleDimension field. Valid values:
     * When TupleDimension is set to Tuple1, the following values are supported:
     *  VpcId: the VPC ID.
     *  VSwitchId: the vSwitch (branch) ID.
     *  NetworkInterfaceId: the elastic network interface controller (NIC) ID.
     *  EcsId: the cloud server ECS ID.
     *  CloudIp: the cloud IP address.
     * When TupleDimension is set to Tuple2, the following values are supported:
     *  VpcId: the VPC ID.
     *  VSwitchId: the vSwitch (branch) ID.
     *  NetworkInterfaceId: the elastic network interface controller (NIC) ID.
     *  EcsId: the cloud server ECS ID.
     *  SourceIp: the source IP address.
     *  DestinationIp: the destination IP address.
     *  TrafficPath: the traffic path.
     * When TupleDimension is set to Tuple5, the following values are supported:
     *  VpcId: the VPC ID.
     *  VSwitchId: the vSwitch (branch) ID.
     *  NetworkInterfaceId: the elastic network interface controller (NIC) ID.
     *  EcsId: the cloud server ECS ID.
     *  SourceIp: the source IP address.
     *  DestinationIp: the destination IP address.
     *  TrafficPath: the traffic path.
     *  SourcePort: the source port.
     *  DestinationPort: the destination port.
     *  Protocol: the network protocol. | ["VpcId"]                                | - VpcId
     * - VSwitchId
     * - CloudIp
     * - SourceIp
     * - DestinationIp
     * - Protocol
     * - SourcePort
     * - DestinationPort
     * - TrafficPath
     * - Country
     * - Province
     * - City
     * - Isp
     * - Asn                                                                                                                                                                                                                                          |
     * | OrderBy           | string   | Yes   | Specifies the metric for sorting traffic based on the TrafficScenario field. Valid values:
     * When TrafficScenario is set to VpcFlowLogAll or VpcFlowLogInternet (VPC flow log scenario):
     * Bytes: the bandwidth.
     * Packets: the number of packets.
     * RoundTripTime: the TCP round-trip time (RTT).                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | Bytes                                    | - Bytes
     * - Packets
     * - RoundTripTime                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | Filter            | array    | No   | Specifies the conditional filters for traffic to perform focused network traffic analysis.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                          | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * |                   | object   | No   | The key-value-operator object that specifies the conditional filters for traffic.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |                                          | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | key               | string   | No   | The conditional label key for filtering. Valid values:
     * When TupleDimension is set to a 1-tuple:
     *  FlowAction: the action type to execute on the traffic after it matches a rule or policy. (**Required**. Only one value is supported.)
     *  VpcId: the VPC ID. (Multiple values are supported.)
     *  VSwitchId: the vSwitch (branch) ID. (Multiple values are supported.)
     *  NetworkInterfaceId: the elastic network interface controller (NIC) ID. (Multiple values are supported.)
     *  EcsId: the cloud server ECS ID. (Multiple values are supported.)
     *  CloudIp: the cloud IP address. (Multiple values are supported.)
     * When TupleDimension is set to a 2-tuple:
     *  FlowAction: the action type to execute on the traffic after it matches a rule or policy. (**Required**. Only one value is supported.)
     *  VpcId: the VPC ID. (Multiple values are supported.)
     *  VSwitchId: the vSwitch (branch) ID. (Multiple values are supported.)
     *  NetworkInterfaceId: the elastic network interface controller (NIC) ID. (Multiple values are supported.)
     *  EcsId: the cloud server ECS ID. (Multiple values are supported.)
     *  SourceIp: the source IP address. (Multiple values are supported.)
     *  DestinationIp: the destination IP address. (Multiple values are supported.)
     *  TrafficPath: the traffic path. (Multiple values are supported.)
     * When TupleDimension is set to a 5-tuple:
     *  FlowAction: the action type to execute on the traffic after it matches a rule or policy. (**Required**. Only one value is supported.)
     *  VpcId: the VPC ID. (Multiple values are supported.)
     *  VSwitchId: the vSwitch (branch) ID. (Multiple values are supported.)
     *  NetworkInterfaceId: the elastic network interface controller (NIC) ID. (Multiple values are supported.)
     *  EcsId: the cloud server ECS ID. (Multiple values are supported.)
     *  SourceIp: the source IP address.
     *  DestinationIp: the destination IP address.
     *  TrafficPath: the traffic path. (Multiple values are supported.)
     *  SourcePort: the source port. (Multiple values are supported.)
     *  DestinationPort: the destination port. (Multiple values are supported.)
     *  Protocol: the network protocol. (Multiple values are supported.)
     * In VPC scenarios, you can also filter by traffic metrics:
     *  MinBytes: the minimum traffic volume for sorting, in bytes. (Only one value is supported.)
     *  MaxBytes: the maximum traffic volume for sorting, in bytes. (Only one value is supported.)
     *  MinRoundTripTime: the minimum RTT for sorting, in milliseconds. (Only one value is supported.)
     *  MaxRoundTripTime: the maximum RTT for sorting, in milliseconds. (Only one value is supported.)
     *  MinPackages: the minimum number of packets for sorting. (Only one value is supported.)
     *  MaxPackages: the maximum number of packets for sorting. (Only one value is supported.) | FlowAction                               | - FlowAction
     * - VpcId
     * - VSwitchId
     * - NetworkInterfaceId
     * - CloudIp
     * - DestinationIp
     * - SourceIp
     * - EcsId
     * - TrafficPath
     * - SourcePort
     * - DestinationPort
     * - Protocol
     * - MinBytes
     * - MaxBytes
     * - MinRoundTripTime
     * - MaxRoundTripTime
     * - MinPackages
     * - MaxPackages                                                                                                                |
     * | value             | array    | No   | The values of the conditional filter.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |                                          | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * |                   | string   | No   | The conditional filter value corresponding to the key type.
     * When the key is FlowAction, valid values are:
     *  ACCEPT (default value: Accept): the traffic allowed by security groups and network ACLs.
     *  REJECT: traffic that security groups and network ACLs deny.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              | Accept                                   | When the key is FlowAction: ACCEPT or REJECT.                                                                                                                                                                                                                                                                                                                                                                                                              |
     * | Operator          | string   | No   | The operator used for character string matching on the specified value based on the key type. Default value: in. Valid values:
     * in: equal to.
     * not in: not equal to.
     * like: contains.
     * The support for the like operator depends on the TupleDimension and TrafficScenario fields:
     * When TrafficScenario is set to VpcFlowLogAll or VpcFlowLogInternet (VPC flow log scenario):
     * The like operator is supported when the key is set to one of the following fields:
     *  CloudIp
     *  SourceIp
     *  DestinationIp
     * For other fields, only the in and not in operators are supported.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | in                                       | - not in
     * - in
     * - like                                                                                                                                                                                                                                                                                                                                                                                                                                   |
     * | BeginTime         | long     | Yes   | The start time of the query. The value is a UNIX timestamp in milliseconds.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | 1638239092000                            | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | EndTime           | long     | Yes   | The millisecond timestamp of the end time of the query.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | 1684373700099                            | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | Sort              | string   | No   | The sorting method for traffic analysis. Valid values:
     * ● ASC: sorts in ascending order.
     * ● DESC: sorts in descending order.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     | Desc                                     | - Desc
     * - Asc                                                                                                                                                                                                                                                                                                                                                                                                                                           |
     * | TopN              | integer  | No   | The number of entries to return for the traffic sorting query.
     * You can specify a custom number. If you do not specify this parameter, all traffic data is sorted and analyzed based on the specified conditions within the performance limits of network traffic analysis data.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | 10                                       | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | Language          | string   | No   | The language. Valid values: zh-CN and en-US.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              | zh-CN                                    | - zh-CN
     * - en-US                                                                                                                                                                                                                                                                                                                                                                                                                                        |
     * | NextToken         | string   | No   | The token used to start the next query. Leave this parameter empty for the first query or when no subsequent query is required. For subsequent queries, set this parameter to the NextToken value returned by the previous API call.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | MaxResults        | integer  | No   | The number of entries per page. Valid values: 1 to 100. Default value: 20.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | 20                                       |                                                                                                                                                                                                                                                                                                                                                                                                                                         |
     * | StorageInterval   | integer  | No   | The precision of the storage bucket.
     * The storage bucket precision is used to query data for a specified storage aggregation period. It supports high precision (such as 1 minute) or long periods (such as 1 day). The specific precision is determined by network traffic analysis sampling interval for high-precision traffic statistics or long-period traffic statistics when you create or edit a traffic analyzer.
     * - The storage precision supported by the tuples of the traffic analyzer includes:
     *   - `1`: 1 minute
     *   - `10`: 10 minutes
     *   - `60`: 60 minutes (1 hour)
     *   - `1440`: 1440 minutes (1 day)
     * - The storage bucket precision can be used for two typical purposes:
     *   - High-precision traffic statistics: such as 1-minute, 10-minute, or 60-minute aggregation.
     *   - Long-period traffic statistics: such as 1440-minute (1-day) aggregation.
     * - Specify a value for this parameter in a query to specify the storage aggregation period. Examples:
     *   - Set to `10`: queries short-period data aggregated at a 10-minute granularity.
     *   - Set to `1440`: queries long-period data aggregated at a 1-day granularity. | 10                                       | - 1
     * - 10
     * - 60
     * - 1440                                                                                                                                                                                                                                                                                                                                                                                                                                   |
     * ### Response parameters
     * | Parameter           | Type   | Description                                                                                       | Example                    | Valid values |
     * |---------------------|--------|--------------------------------------------------------------------------------------------|---------------------------|--------|
     * |       | object | RpcResponse <ArrayList>                                                                    |                           | -      |
     * | RequestId           | string | The request ID.                                                                                   | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941 | -      |
     * | NisTrafficRankingId | string | The ID of the result for the current traffic sorting analysis. You must call the DescribeNisTrafficRanking operation to obtain the final analysis result.    | task-6462a7b4c4a54b****   | -      |
     * ## Internet VPC flow log analysis.
     * ### Request parameters
     * | Name | Type | Required | Description | Example | Valid values |
     * |---|---|---|---|---|---|
     * | RegionNo | string | Yes | The region where the resource is located. | cn-shanghai | - |
     * | TrafficAnalyzerId | string | Yes | The network traffic analysis ID. | nta-262****ca07f | - |
     * | TrafficScenario | string | Yes | The supported analysis scenario:
     * ● VPC flow log analysis for the Internet | Fixed value: VpcFlowLogInternet | VpcFlowLogInternet |
     * | Direction | string | Yes | The traffic direction based on Alibaba Cloud resources.
     * ● In: inbound traffic to the ENI.
     * ● Out: outbound traffic from the ENI. | In | - In
     * - Out |
     * | TupleDimension | string | Yes | The aggregation dimension for traffic storage. | Tuple1 | - Tuple1
     * - Tuple2
     * - Tuple5 |
     * | GroupBy | array | No | The traffic dimensions used for aggregation and sorting. | | - |
     * | | string | No | The aggregation dimensions for traffic. The valid values vary based on the TupleDimension parameter:
     * ● If TupleDimension is set to Tuple1, valid values are:
     *  ■ VpcId: the VPC ID.
     *  ■ VSwitchId: the vSwitch ID.
     *  ■ NetworkInterfaceId: the ID of the elastic network interface controller (NIC).
     *  ■ EcsId: the ECS server ID.
     *  ■ CloudIp: the cloud IP address.
     * ● If TupleDimension is set to Tuple2, valid values are:
     *  ■ VpcId: the VPC ID.
     *  ■ VSwitchId: the vSwitch ID.
     *  ■ NetworkInterfaceId: the ID of the elastic network interface controller (NIC).
     *  ■ EcsId: the ECS server ID.
     *  ■ SourceIp: the source IP address.
     *  ■ DestinationIp: the destination IP address.
     *  ■ TrafficPath: the traffic path.
     *  ■ `Country`: the country of the client.
     *  ■ `Province`: the province of the client.
     *  ■ `City`: the city of the client.
     *  ■ `Isp`: the ISP.
     *  ■ `Asn`: the autonomous system number.
     * ● If TupleDimension is set to Tuple5, valid values are:
     *  ■ VpcId: the VPC ID.
     *  ■ VSwitchId: the vSwitch ID.
     *  ■ NetworkInterfaceId: the ID of the elastic network interface controller (NIC).
     *  ■ EcsId: the ECS server ID.
     *  ■ SourceIp: the source IP address.
     *  ■ DestinationIp: the destination IP address.
     *  ■ TrafficPath: the traffic path.
     *  ■ SourcePort: the source port.
     *  ■ DestinationPort: the destination port.
     *  ■ Protocol: the network protocol.
     *  ■ Country: the country of the client.
     *  ■ Province: the province of the client.
     *  ■ City: the city of the client.
     *  ■ Isp: the ISP.
     *  ■ Asn: the autonomous system number. | ["VpcId"] | - VpcId
     * - VSwitchId
     * - CloudIp
     * - SourceIp
     * - DestinationIp
     * - Protocol
     * - SourcePort
     * - DestinationPort
     * - TrafficPath
     * - Country
     * - Province
     * - City
     * - Isp
     * - Asn |
     * | OrderBy | string | Yes | The metric used to rank traffic. Valid values: Bytes, Packets, and RoundTripTime. | Bytes | - Bytes
     * - Packets
     * - RoundTripTime |
     * | Filter            | array   | No   | The filters for focused network traffic analysis.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |                                          | -                                                                                                                                                                                                                                                                                                                |
     * |                   | object  | No   | The Key-Value-Operator object that specifies the filtering criteria for traffic.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |                                          | -                                                                                                                                                                                                                                                                                                                |
     * | key               | string  | No   | The condition label key for filtering. Valid values:
     * - When `TupleDimension` is 1-tuple:
     *  - `FlowAction`: the action type to execute on the traffic after it matches the corresponding rule or policy. This parameter is required and does not support multiple values.
     *  - `VpcId`: the VPC ID. Multiple values are supported.
     *  - `VSwitchId`: the vSwitch ID. Multiple values are supported.
     *  - `NetworkInterfaceId`: the ID of the ENI. Multiple values are supported.
     *  - `EcsId`: the cloud server ECS ID. Multiple values are supported.
     *  - `CloudIp`: the cloud IP address. Multiple values are supported.
     * - When `TupleDimension` is 2-tuple:
     *  - `FlowAction`: the action type to execute on the traffic after it matches the corresponding rule or policy. This parameter is required and does not support multiple values.
     *  - `VpcId`: the VPC ID. Multiple values are supported.
     *  - `VSwitchId`: the vSwitch ID. Multiple values are supported.
     *  - `NetworkInterfaceId`: the ID of the ENI. Multiple values are supported.
     *  - `EcsId`: the cloud server ECS ID. Multiple values are supported.
     *  - `SourceIp`: the source IP address. Multiple values are supported.
     *  - `DestinationIp`: the destination IP address. Multiple values are supported.
     *  - `TrafficPath`: the traffic path. Multiple values are supported.
     *  - `ClientCountry`: filters network traffic analysis scope by country. Multiple values are supported.
     *  - `ClientCity`: filters network traffic analysis scope by city. Multiple values are supported.
     *  - `ClientAsn`: filters network traffic analysis scope by ASN. Multiple values are supported.
     *  - `ClientIsp`: filters network traffic analysis scope by client ISP. Multiple values are supported.
     * - When `TupleDimension` is 5-tuple:
     *  - `FlowAction`: the action type to execute on the traffic after it matches the corresponding rule or policy. This parameter is required and does not support multiple values.
     *  - `VpcId`: the VPC ID. Multiple values are supported.
     *  - `VSwitchId`: the vSwitch ID. Multiple values are supported.
     *  - `NetworkInterfaceId`: the ID of the ENI. Multiple values are supported.
     *  - `EcsId`: the cloud server ECS ID. Multiple values are supported.
     *  - `SourceIp`: the source IP address.
     *  - `DestinationIp`: the destination IP address.
     *  - `TrafficPath`: the traffic path. Multiple values are supported.
     *  - `SourcePort`: the source port. Multiple values are supported.
     *  - `DestinationPort`: the destination port. Multiple values are supported.
     *  - `Protocol`: the network protocol. Multiple values are supported.
     *  - `ClientCountry`: filters network traffic analysis scope by country. Multiple values are supported.
     *  - `ClientCity`: filters network traffic analysis scope by city. Multiple values are supported.
     *  - `ClientAsn`: filters network traffic analysis scope by ASN. Multiple values are supported.
     *  - `ClientIsp`: filters network traffic analysis scope by client ISP. Multiple values are supported.
     * - In VPC scenarios, you can also filter by traffic metrics:
     *  - `MinBytes`: the minimum traffic volume for sorting, in bytes. Does not support multiple values.
     *  - `MaxBytes`: the maximum traffic volume for sorting, in bytes. Does not support multiple values.
     *  - `MinRoundTripTime`: the minimum RTT for sorting, in milliseconds. Does not support multiple values.
     *  - `MaxRoundTripTime`: the maximum RTT for sorting, in milliseconds. Does not support multiple values.
     *  - `MinPackages`: the minimum number of packets for sorting. Does not support multiple values.
     *  - `MaxPackages`: the maximum number of packets for sorting. Does not support multiple values. | FlowAction                               | - FlowAction
     * - VpcId
     * - VSwitchId
     * - NetworkInterfaceId
     * - CloudIp
     * - DestinationIp
     * - SourceIp
     * - EcsId
     * - TrafficPath
     * - ClientCountry
     * - ClientCity
     * - ClientAsn
     * - ClientIsp
     * - SourcePort
     * - DestinationPort
     * - Protocol
     * - MinBytes
     * - MaxBytes
     * - MinRoundTripTime
     * - MaxRoundTripTime
     * - MinPackages
     * - MaxPackages |
     * | value             | array   | No   | The values of the filter.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |                                          | -                                                                                                                                                                                                                                                                                                                |
     * |                   | string  | No   | The filter value corresponding to the filter key type.
     *  - When the key is `FlowAction`, valid values are:
     *  - `ACCEPT` (default value is `Accept`): traffic allowed by security groups and network ACLs.
     *  - `REJECT`: traffic that security groups and network ACLs deny.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | Accept                                   | -                                                                                                                                                                                                                                                                                                                |
     * | Operator          | string  | No   | The operator used for character string matching on the specified value based on the key type. Valid values (default value: in):
     * ● in: equal to.
     * ● not in: not equal to.
     * ● like: contains.
     * ● The `like` operator is supported only when the key is one of the following fields:
     *  ○ CloudIp
     *  ○ SourceIp
     *  ○ DestinationIp
     * Other fields support only the `in` and `not in` operators.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | in                                       | -  not in
     *   - in
     *  - like                                                                                                                                                                                                                                                                                                     |
     * | BeginTime         | long    | Yes  | The start time of the query. The value is a UNIX timestamp in milliseconds.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       | 1638239092000                            | -                                                                                                                                                                                                                                                                                                                |
     * | EndTime           | long    | Yes  | The end time of the query. The value is a UNIX timestamp in milliseconds.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       | 1684373700099                            | -                                                                                                                                                                                                                                                                                                                |
     * | Sort              | string  | No   | The sorting method for network traffic analysis. Valid values:
     * ● ASC: ascending order.
     * ● DESC: descending order.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | Desc                                     | - Desc
     * - Asc                                                                                                                                                                                                                                                                                                   |
     * | TopN              | integer | No   | The number of entries to return for the traffic sorting query. You can specify a custom number. If this parameter is not specified, all traffic data that meets the specified conditions is sorted and analyzed within the performance limits of the network traffic analysis feature.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | 10                                       | -                                                                                                                                                                                                                                                                                                                |
     * | Language          | string  | No   | The language. Valid values: zh-CN and en-US.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | zh-CN                                    | - zh-CN
     * - en-US                                                                                                                                                                                                                                                                                               |
     * | NextToken         | string  | No   | The token for the next query. If this is the first query or no subsequent query is required, you do not need to specify this parameter. If a subsequent query is required, set this parameter to the NextToken value returned from the previous API call.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ | -                                                                                                                                                                                                                                                                                                                |
     * | MaxResults        | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | 20                                       | -                                                                                                                                                                                                                                                                                                                |
     * | StorageInterval   | integer | No   | The storage bucket precision property.
     * The storage bucket precision is used to query the specified storage aggregation epoch. It supports high precision (such as 1 minute) or long epochs (such as 1 day). The specific precision is determined by the traffic analysis sampling interval for high-precision traffic statistics or long-epoch traffic statistics when you create or edit a network traffic analysis analyzer.
     * - The storage precisions supported by the tuples of the network traffic analysis analyzer are:
     *  - `1`: 1 minute.
     *  - `10`: 10 minutes.
     *  - `60`: 60 minutes (1 hour).
     *  - `1440`: 1440 minutes (1 day).
     * - The storage bucket precision can be used for two typical purposes:
     *  - High-precision traffic statistics: such as 1-minute, 10-minute, or 60-minute aggregation.
     *  - Long-epoch traffic statistics: such as 1440-minute (1-day) aggregation.
     * - You can specify a value for this parameter during a query to specify the storage aggregation epoch to query. Examples:
     *  - Set the value to `10` to query short-epoch data aggregated at a 10-minute granularity.
     *  - Set the value to `1440` to query long-epoch data aggregated at a 1-day granularity. | 10                                       | - 1
     * - 10
     * - 60
     * - 1440                                                                                                                                                                                                                                                                                       |
     * ### Response elements
     * | Name                | Type   | Description                                                                                   | Example                    | Enum values |
     * |---------------------|--------|-----------------------------------------------------------------------------------------------|----------------------------|-------------|
     * |                     | object | RpcResponse<ArrayList>                                                                        |                            | -           |
     * | RequestId           | string | The request ID.                                                                               |                            | -           |
     * | NisTrafficRankingId | string | The ID of the result for the current traffic ranking analysis. You must call the DescribeNisTrafficRanking operation to obtain the final analysis result. | task-6462a7b4c4a54b****   | -           |
     * ## All TR flow log analysis - cross-region TR.
     * ### Request parameters
     * | Name              | Type    | Required | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Example                                     | Enum values                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |
     * |-------------------|---------|----------|------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|---------------------------------------------|----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
     * | RegionNo          | string  | Yes      | The region where the resource resides.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | cn-shanghai                                 | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |
     * | TrafficAnalyzerId | string  | Yes      | The ID of the network traffic analysis.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | nta-262****ca07f                            | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |
     * | TrafficScenario   | string  | Yes      | The supported analysis scenario:
     * ● All TR flow log analysis                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Fixed value: TRFlowLog                      | TRFlowLog                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * | Direction         | string  | Yes      | The traffic direction based on Alibaba Cloud resources. Valid values:
     * ● In: inbound traffic to the transit router (TR).
     * ● Out: outbound traffic from the TR.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              | In                                          | - In
     * - Out                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
     * | TupleDimension    | string  | No       | The aggregation dimension for traffic storage.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Tuple2                                      | - Tuple2
     * - Tuple5                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          |
     * | GroupBy           | array   | No   | Specifies the traffic dimensions for aggregation and sorting.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |                                          | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * |                   | string  | No   | (In the forwarding router (TR) flow log scenario with adaptive tuples, `TupleDimension` is not required.) Valid values:
     * - `TransitRouterAttachmentId`: the ID of the network instance connection. This parameter is required.
     *   - `TransitRouterId`: the ID of the forwarding router instance.
     *   - `SourceIp`: the source IP address.
     *   - `DestinationIp`: the destination IP address.
     *   - `Dscp`: the Differentiated Services Code Point (DSCP).
     *   - `Protocol`: the network protocol.
     *   - `SourcePort`: the source port.
     *   - `DestinationPort`: the destination port.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | ["TransitRouterAttachmentId"]            |  - TransitRouterAttachmentId
     *   - TransitRouterId
     *   - SourceIp
     *   - DestinationIp
     *   - Dscp
     *   - Protocol
     *   - SourcePort
     *   - DestinationPort                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |
     * | OrderBy           | string  | Yes   | Specifies the metric used to rank traffic. Valid values:
     *  - `Bytes`: bandwidth.
     *   - `Packets`: number of packets.
     *   - `PacketsLostNoRoute`: packet loss due to no route.
     *   - `PacketsLostBlackhole`: packet loss due to blackhole route.
     *   - `PacketsLostTTLExpired`: packet loss due to TTL timeout.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     | Bytes                                    | - Bytes
     * - Packets
     * - PacketsLostNoRoute
     * - PacketsLostBlackhole
     * - PacketsLostTTLExpired                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | Filter            | array   | No   | Specifies the filter conditions for traffic to perform focused network traffic analysis.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                          | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * |                   | object  | No   | Specifies the filter conditions for traffic as a Key-Value-Operator object.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |                                          | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * | key               | string  | No   | The conditional label key used for filtering. Valid values:
     * - When querying 2-tuples or when adaptive tuples resolve to 2-tuples, the following keys are supported:
     *     - `TransitRouterAttachmentId`: the ID of the network instance connection. This parameter is required. Multiple values are not supported.
     *     - `TransitRouterPairAttachmentId`: the ID of the peer forwarding router connection. Multiple values are supported.
     *     - `TransitRouterId`: the ID of the forwarding router instance. Multiple values are supported.
     *     - `SourceIp`: the source IP address. If Operator is set to like, multiple values are not supported. If Operator is not set to like, multiple values are supported.
     *     - `DestinationIp`: the destination IP address. If Operator is set to like, multiple values are not supported. If Operator is not set to like, multiple values are supported.
     *     - `Dscp`: the Differentiated Services Code Point (DSCP). Multiple values are supported.
     *   - When querying 5-tuples or when adaptive tuples resolve to 5-tuples, the following keys are supported in addition to the 2-tuple keys:
     *     - `Protocol`: the network protocol. Multiple values are supported.
     *     - `SourcePort`: the source port. Multiple values are supported.
     *     - `DestinationPort`: the destination port. Multiple values are supported.
     *  - In the forwarding router scenario, you can also filter by traffic metrics:
     *     - `MinBytes`: the minimum traffic volume for sorting, in bytes. Multiple values are not supported.
     *     - `MaxBytes`: the maximum traffic volume for sorting, in bytes. Multiple values are not supported.
     *     - `MinPackages`: the minimum number of packets for sorting. Multiple values are not supported.
     *     - `MaxPackages`: the maximum number of packets for sorting. Multiple values are not supported.
     *     - `MinPacketsLostNoRoute`: minimum packet loss due to no route. Multiple values are not supported.
     *     - `MinPacketsLostBlackhole`: minimum packet loss due to blackhole route. Multiple values are not supported.
     *     - `MinPacketsLostTTLExpired`: minimum packet loss due to TTL timeout. Multiple values are not supported.
     *     - `MaxPacketsLostNoRoute`: maximum packet loss due to no route. Multiple values are not supported.
     *     - `MaxPacketsLostBlackhole`: maximum packet loss due to blackhole route. Multiple values are not supported.
     *     - `MaxPacketsLostTTLExpired`: maximum packet loss due to TTL timeout. Multiple values are not supported. | TransitRouterAttachmentId                | - TransitRouterAttachmentId
     * - TransitRouterPairAttachmentId
     * - TransitRouterId
     * - SourceIp
     * - DestinationIp
     * - Dscp
     * - Protocol
     * - SourcePort
     * - DestinationPort
     * - MinBytes
     * - MaxBytes
     * - MinPackages
     * - MaxPackages
     * - MinPacketsLostBlackhole
     * - MaxPacketsLostBlackhole
     * - MinPacketsLostNoRoute
     * - MaxPacketsLostNoRoute
     * - MinPacketsLostTTLExpired
     * - MaxPacketsLostTTLExpired |
     * | value             | array   | No   | The conditional value.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |                                          | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * |                   | string  | No   | The filter value corresponding to the filter key.
     * If the key is set to TransitRouterAttachmentId, this parameter is required, and the corresponding value is also required.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | tr-attach-dsvbe32hr***                   | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * | Operator          | string  | No   | Specifies the operator used for character string matching on the specified value based on the key type. Some keys support operators. Valid values (default value: in):
     * ● in: equal to
     * ● not in: not equal to
     * ● like: contains
     * ● The like operator is supported only when the key is one of the following fields:
     *   ○ SourceIp
     *   ○ DestinationIp
     * Other fields support only the in and not in operators.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | in                                       | - not in
     * - in
     * - like                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
     * | BeginTime         | long    | Yes   | The millisecond UNIX timestamp of the start time for the query.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | 1638239092000                            | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * | EndTime           | long    | Yes   | The millisecond UNIX timestamp of the end time for the query.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | 1684373700099                            | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * | Sort              | string  | No   | Specifies the sorting order for network traffic analysis.
     * ● ASC: ascending order.
     * ● DESC: descending order.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Desc                                     | - Desc
     * - Asc                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
     * | TopN              | integer | No   | Specifies the number of entries to return for the traffic sorting query.
     * You can specify a custom number. If this parameter is not specified, all traffic data that meets the specified conditions is sorted and analyzed within the performance limits of the network traffic analysis feature.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | 10                                       | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * | Language          | string  | No   | The language. Valid values: zh-CN and en-US.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              | zh-CN                                    | - zh-CN
     * - en-US                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | NextToken         | string  | No   | The token for the next query. If this is the first query or no subsequent query is required, you do not need to specify this parameter. If a subsequent query is required, set this parameter to the NextToken value returned in the previous API call.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * | MaxResults        | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | 20                                       | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * | StorageInterval   | integer | No   | The storage bucket precision property.
     * The storage bucket precision is used to query data aggregated over a specified storage epoch. Two precision levels are supported: high precision (for example, 1 minute) and long epoch (for example, 1 day). The specific precision is determined by the network traffic analysis sampling interval configured for high-precision or long-epoch traffic statistics when you create or edit a traffic analyzer.
     * - The storage precisions supported by the tuples of a traffic analyzer are:
     *   - `1`: 1 minute
     *   - `10`: 10 minutes
     *   - `60`: 60 minutes (1 hour)
     *   - `1440`: 1440 minutes (1 day)
     * - The storage bucket precision is active for two typical purposes:
     *   - High-precision traffic statistics: aggregation over 1 minute, 10 minutes, or 60 minutes.
     *   - Long-epoch traffic statistics: aggregation over 1440 minutes (1 day).
     * - You can specify a value for this parameter in a query to define the storage aggregation epoch. Examples:
     *   - Set the value to `10` to query short-epoch data aggregated at a 10-minute granularity.
     *   - Set the value to `1440` to query long-epoch data aggregated at a 1-day granularity. | 10                                       | - 1
     * - 10
     * - 60
     * - 1440                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |
     * ### Response parameters
     * | Name                | Type   | Description                                                                                   | Example                    | Valid values |
     * |---------------------|--------|----------------------------------------------------------------------------------------|---------------------------|--------|
     * |       | object | RpcResponse<ArrayList>                                                                |                           | -      |
     * | RequestId           | string | The request ID.                                                                              |                           | -      |
     * | NisTrafficRankingId | string | The ID of the traffic sorting analysis result. You must call the DescribeNisTrafficRanking operation to obtain the final analysis result. | task-6462a7b4c4a54b****   | -      |
     * ## Internet Shared Bandwidth metric analysis.
     * ### Request parameters
     * | Name              | Type    | Required | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | Example                                     | Valid values                                                                                                                                                                  |
     * |-------------------|---------|------|------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|------------------------------------------|-------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
     * | RegionNo          | string  | Yes   | The region where the resource is located.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | cn-shanghai                              | -                                                                                                                                                                       |
     * | TrafficAnalyzerId | string  | Yes   | The ID of the traffic analyzer.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | nta-262****ca07f                         | -                                                                                                                                                                       |
     * | TrafficScenario   | string  | Yes   | The supported analysis scenarios:
     * ● Shared bandwidth metric analysis.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | Fixed value: CbwpMetric                       | CbwpMetric                                                                                                                                                              |
     * | Direction         | string  | Yes   | The traffic direction based on Alibaba Cloud resources.
     * ● In: inbound traffic to the EIP.
     * ● Out: outbound traffic from the EIP.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              | In                                       | -In
     * -Out                                                                                                                                                            |
     * | TupleDimension    | string  | No   | The traffic storage aggregation dimension.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | Tuple1                                   | -Tuple1                                                                                                                                                                 |
     * | GroupBy           | array   | No   | Supports aggregation and sorting based on multiple specified traffic dimensions.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |                                          | -                                                                                                                                                                       |
     * |                   | string  | No   | In the CBWP metric analysis scenario (where `TupleDimension` is not required), the following dimensions are supported:
     *   - `PublicIpAddress`: the public IP address of the attached EIP.
     *   - `BindingResourceType`: the type of the instance resource attached to the EIP.
     *   - `BindingResourceId`: the ID of the instance resource attached to the EIP.
     *   - `CbwpId`: the ID of the Internet Shared Bandwidth instance.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     | ["BindingResourceId"]                    | - BindingResourceId
     * - BindingResourceType
     * - CbwpId
     * - PublicIpAddress                                                                                           |
     * | OrderBy           | string  | Yes   | Supports ranking traffic by the following metrics:
     *  - `Bytes`: bandwidth
     *   - `Packets`: number of packets                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | Bytes                                    | - Bytes
     * - Packets                                                                                                                                                    |
     * | Filter            | array   | No   | Specifies further filtering conditions for traffic to perform focused network traffic analysis.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          |                                          | -                                                                                                                                                                       |
     * |                   | object  | No   | The filtering conditions for traffic, which is a Key-Value-Operator object.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |                                          | -                                                                                                                                                                       |
     * | key               | string  | No   | The supported condition label keys for filtering are as follows:
     *   - Filter by condition. Supported keys:
     *     - `PublicIpAddress`: the public IP address of the attached EIP. If Operator is set to like, you can specify only one value. If Operator is not set to like, you can specify multiple values.
     *     - `BindingResourceType`: the type of the instance resource attached to the EIP. You can specify multiple values.
     *     - `BindingResourceId`: the ID of the instance resource attached to the EIP. You can specify multiple values.
     *     - `CbwpId`: the ID of the Internet Shared Bandwidth instance. This key is required. You can specify only one value.
     *     - `InstanceId`: the ID of the EIP attached to the Internet Shared Bandwidth instance. You can specify multiple values.
     *   - In the CBWP scenario, you can also filter by traffic metrics:
     *     - `MinBytes`: the minimum traffic volume for sorting, in bytes. You can specify only one value.
     *     - `MaxBytes`: the maximum traffic volume for sorting, in bytes. You can specify only one value.
     *     - `MinPackages`: the minimum number of packets for sorting. You can specify only one value.
     *     - `MaxPackages`: the maximum number of packets for sorting. You can specify only one value. | CbwpId                                   | - PublicIpAddress
     * - InstanceId
     * - BindingResourceType
     * - BindingResourceId
     * - CbwpId
     * - MinBytes
     * - MaxBytes
     * - MinPackages
     * - MaxPackages             |
     * | value             | array   | No   | The values of the filter condition.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |                                          | -                                                                                                                                                                       |
     * |                   | string  | No   | The filter value that corresponds to the filter key.
     *  This parameter is required when the key is `CbwpId`. In this case, the value is also required and specifies the ID of a specific Internet Shared Bandwidth instance.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | cbwp-advb35j2jn3***                      | -                                                                                                                                                                       |
     * | Operator          | string  | No   | The operator used for string matching on the specified value based on the key type. Some keys support specific operators. Default value: in.
     * ● in: equal to
     * ● not in: not equal to
     * ● like: contains
     * ● The `like` operator is supported only when the key is one of the following fields:
     *     - `PublicIpAddress`
     * Other fields support only the `in` and `not in` operators.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | in                                       | - not in
     * - in
     * - like                                                                                                                                              |
     * | BeginTime         | long    | Yes  | The start time of the query. The value is a UNIX timestamp in milliseconds.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | 1638239092000                            | -                                                                                                                                                                       |
     * | EndTime           | long    | Yes  | The end time of the query. The value is a UNIX timestamp in milliseconds.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | 1684373700099                            | -                                                                                                                                                                       |
     * | Sort              | string  | No   | The sorting order for traffic analysis.
     * ● ASC: ascending order.
     * ● DESC: descending order.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Desc                                     | - Desc
     * - Asc                                                                                                                                                         |
     * | TopN              | integer | No   | The number of entries to return for the traffic sorting query.
     * You can specify a custom number. If this parameter is not specified, all traffic data that meets the specified conditions is sorted and analyzed within the performance limits of network traffic analysis feature.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | 10                                       | -                                                                                                                                                                       |
     * | Language          | string  | No   | The language. Valid values: zh-CN and en-US.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       | zh-CN                                    | - zh-CN
     * - en-US                                                                                                                                                      |
     * | NextToken         | string  | No   | The token for the next query. If this is the first query or no subsequent query is required, you do not need to specify this parameter. If a subsequent query is required, set this parameter to the NextToken value returned by the previous API call.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ | -                                                                                                                                                                       |
     * | MaxResults        | integer | No   | The number of entries per page. Valid values: 1 to 100. Default value: 20.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | 20                                       | -                                                                                                                                                                       |
     * | StorageInterval   | integer | No   | The storage bucket precision.
     * The storage bucket precision is used to query data within a specified storage aggregation period. Two precision levels are supported: high precision (for example, 1 minute) and long period (for example, 1 day). The specific precision is determined by network traffic analysis sampling interval configured for high-precision or long-period traffic statistics when you create or modify a traffic analyzer.
     * - The supported storage precisions for the tuples of a traffic analyzer are:
     *   - `1`: 1 minute
     *   - `10`: 10 minutes
     *   - `60`: 60 minutes (1 hour)
     *   - `1440`: 1440 minutes (1 day)
     * - The storage bucket precision is typically used in the following two scenarios:
     *   - High-precision traffic statistics: aggregation by 1 minute, 10 minutes, or 60 minutes.
     *   - Long-period traffic statistics: aggregation by 1440 minutes (1 day).
     * - You can specify a value for this parameter in a query to define the storage aggregation period. Examples:
     *   - Set the value to `10` to query short-period data aggregated by 10 minutes.
     *   - Set the value to `1440` to query long-period data aggregated by 1 day. | 10                                       | - 1
     * - 10
     * - 60
     * - 1440                                                                                                                                        |
     * ### Response parameters
     * | Name                | Type   | Description                                                                            | Example                   | Valid values |
     * |---------------------|--------|----------------------------------------------------------------------------------------|---------------------------|--------|
     * |       | object | RpcResponse<ArrayList>                                                                |                           | -      |
     * | RequestId           | string | The request ID.                                                                       |                           | -      |
     * | NisTrafficRankingId | string | The ID of the traffic ranking analysis result. You must call the DescribeNisTrafficRanking operation to obtain the final analysis result. | task-6462a7b4c4a54b****   | -      |
     *
     * @param tmpReq - StartNisTrafficRankingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartNisTrafficRankingResponse
     *
     * @param StartNisTrafficRankingRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return StartNisTrafficRankingResponse
     */
    public function startNisTrafficRankingWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new StartNisTrafficRankingShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filter) {
            $request->filterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filter, 'Filter', 'json');
        }

        if (null !== $tmpReq->groupBy) {
            $request->groupByShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->groupBy, 'GroupBy', 'json');
        }

        $query = [];
        if (null !== $request->beginTime) {
            @$query['BeginTime'] = $request->beginTime;
        }

        if (null !== $request->direction) {
            @$query['Direction'] = $request->direction;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->filterShrink) {
            @$query['Filter'] = $request->filterShrink;
        }

        if (null !== $request->groupByShrink) {
            @$query['GroupBy'] = $request->groupByShrink;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderBy) {
            @$query['OrderBy'] = $request->orderBy;
        }

        if (null !== $request->regionNo) {
            @$query['RegionNo'] = $request->regionNo;
        }

        if (null !== $request->sort) {
            @$query['Sort'] = $request->sort;
        }

        if (null !== $request->storageInterval) {
            @$query['StorageInterval'] = $request->storageInterval;
        }

        if (null !== $request->topN) {
            @$query['TopN'] = $request->topN;
        }

        if (null !== $request->trafficAnalyzerId) {
            @$query['TrafficAnalyzerId'] = $request->trafficAnalyzerId;
        }

        if (null !== $request->trafficScenario) {
            @$query['TrafficScenario'] = $request->trafficScenario;
        }

        if (null !== $request->tupleDimension) {
            @$query['TupleDimension'] = $request->tupleDimension;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartNisTrafficRanking',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StartNisTrafficRankingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Triggers Network Intelligence Service (NIS) network traffic analysis to execute a traffic sorting node within a specified scope.
     *
     * @remarks
     * [Make sure that you fully understand the billing methods and pricing of NIS Traffic Analyzer before you call this operation.](https://www.alibabacloud.com/help/en/nis/product-overview/billing-method-new-version)
     * Before you call this operation, you must create a traffic analyzer and add a data source.
     * [Create a traffic analyzer](https://www.alibabacloud.com/help/en/nis/user-guide/traffic-analyzer-management#39d1693bce6yp)
     * [Add a data source](https://www.alibabacloud.com/help/en/nis/user-guide/data-source-management#73845748bfstv)
     * Supported analysis scenarios:
     * - All VPC network traffic analysis
     * - Internet VPC network traffic analysis
     * - All transit router network traffic analysis
     * - Internet Shared Bandwidth metric analysis
     * ## All VPC flow log analysis.
     * ### Request parameters
     * | Name              | Type     | Required | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Example                                     | Valid values                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
     * |-------------------|----------|------|---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|------------------------------------------|--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
     * | RegionNo          | string   | Yes   | The region where the resource is located.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | cn-shanghai                              | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | TrafficAnalyzerId | string   | Yes   | The network traffic analysis ID.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       | nta-262****ca07f                         | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | TrafficScenario   | string   | Yes   | The supported analysis scenario:
     * ● All VPC flow log analysis                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | Fixed value: VpcFlowLogAll                    | VpcFlowLogAll                                                                                                                                                                                                                                                                                                                                                                                                                                         |
     * | Direction         | string   | Yes   | The network traffic direction based on Alibaba Cloud resources. ● In: inbound traffic to the elastic network interface (ENI).
     * ● Out: outbound traffic from the ENI.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | In                         |  - In
     * - Out                                                                                                                                                                                                                                                                                                                                                                                                                                            |
     * | TupleDimension    | string   | Yes   | The aggregation dimension for traffic storage.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     | Tuple1                 | - Tuple1
     * - Tuple2
     * - Tuple5                                                                                                                                                                                                                                                                                                                                                                                                                              |
     * | GroupBy           | array    | No   | The dimensions for traffic aggregation and sorting.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |  | -                                                                                                                                                                                                                                                                                                                                                                                                                                                  |
     * |                   | string   | No   | Specifies the traffic aggregation dimension based on the TupleDimension field. Valid values:
     * When TupleDimension is set to Tuple1, the following values are supported:
     *  VpcId: the VPC ID.
     *  VSwitchId: the vSwitch (branch) ID.
     *  NetworkInterfaceId: the elastic network interface controller (NIC) ID.
     *  EcsId: the cloud server ECS ID.
     *  CloudIp: the cloud IP address.
     * When TupleDimension is set to Tuple2, the following values are supported:
     *  VpcId: the VPC ID.
     *  VSwitchId: the vSwitch (branch) ID.
     *  NetworkInterfaceId: the elastic network interface controller (NIC) ID.
     *  EcsId: the cloud server ECS ID.
     *  SourceIp: the source IP address.
     *  DestinationIp: the destination IP address.
     *  TrafficPath: the traffic path.
     * When TupleDimension is set to Tuple5, the following values are supported:
     *  VpcId: the VPC ID.
     *  VSwitchId: the vSwitch (branch) ID.
     *  NetworkInterfaceId: the elastic network interface controller (NIC) ID.
     *  EcsId: the cloud server ECS ID.
     *  SourceIp: the source IP address.
     *  DestinationIp: the destination IP address.
     *  TrafficPath: the traffic path.
     *  SourcePort: the source port.
     *  DestinationPort: the destination port.
     *  Protocol: the network protocol. | ["VpcId"]                                | - VpcId
     * - VSwitchId
     * - CloudIp
     * - SourceIp
     * - DestinationIp
     * - Protocol
     * - SourcePort
     * - DestinationPort
     * - TrafficPath
     * - Country
     * - Province
     * - City
     * - Isp
     * - Asn                                                                                                                                                                                                                                          |
     * | OrderBy           | string   | Yes   | Specifies the metric for sorting traffic based on the TrafficScenario field. Valid values:
     * When TrafficScenario is set to VpcFlowLogAll or VpcFlowLogInternet (VPC flow log scenario):
     * Bytes: the bandwidth.
     * Packets: the number of packets.
     * RoundTripTime: the TCP round-trip time (RTT).                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | Bytes                                    | - Bytes
     * - Packets
     * - RoundTripTime                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | Filter            | array    | No   | Specifies the conditional filters for traffic to perform focused network traffic analysis.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                          | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * |                   | object   | No   | The key-value-operator object that specifies the conditional filters for traffic.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |                                          | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | key               | string   | No   | The conditional label key for filtering. Valid values:
     * When TupleDimension is set to a 1-tuple:
     *  FlowAction: the action type to execute on the traffic after it matches a rule or policy. (**Required**. Only one value is supported.)
     *  VpcId: the VPC ID. (Multiple values are supported.)
     *  VSwitchId: the vSwitch (branch) ID. (Multiple values are supported.)
     *  NetworkInterfaceId: the elastic network interface controller (NIC) ID. (Multiple values are supported.)
     *  EcsId: the cloud server ECS ID. (Multiple values are supported.)
     *  CloudIp: the cloud IP address. (Multiple values are supported.)
     * When TupleDimension is set to a 2-tuple:
     *  FlowAction: the action type to execute on the traffic after it matches a rule or policy. (**Required**. Only one value is supported.)
     *  VpcId: the VPC ID. (Multiple values are supported.)
     *  VSwitchId: the vSwitch (branch) ID. (Multiple values are supported.)
     *  NetworkInterfaceId: the elastic network interface controller (NIC) ID. (Multiple values are supported.)
     *  EcsId: the cloud server ECS ID. (Multiple values are supported.)
     *  SourceIp: the source IP address. (Multiple values are supported.)
     *  DestinationIp: the destination IP address. (Multiple values are supported.)
     *  TrafficPath: the traffic path. (Multiple values are supported.)
     * When TupleDimension is set to a 5-tuple:
     *  FlowAction: the action type to execute on the traffic after it matches a rule or policy. (**Required**. Only one value is supported.)
     *  VpcId: the VPC ID. (Multiple values are supported.)
     *  VSwitchId: the vSwitch (branch) ID. (Multiple values are supported.)
     *  NetworkInterfaceId: the elastic network interface controller (NIC) ID. (Multiple values are supported.)
     *  EcsId: the cloud server ECS ID. (Multiple values are supported.)
     *  SourceIp: the source IP address.
     *  DestinationIp: the destination IP address.
     *  TrafficPath: the traffic path. (Multiple values are supported.)
     *  SourcePort: the source port. (Multiple values are supported.)
     *  DestinationPort: the destination port. (Multiple values are supported.)
     *  Protocol: the network protocol. (Multiple values are supported.)
     * In VPC scenarios, you can also filter by traffic metrics:
     *  MinBytes: the minimum traffic volume for sorting, in bytes. (Only one value is supported.)
     *  MaxBytes: the maximum traffic volume for sorting, in bytes. (Only one value is supported.)
     *  MinRoundTripTime: the minimum RTT for sorting, in milliseconds. (Only one value is supported.)
     *  MaxRoundTripTime: the maximum RTT for sorting, in milliseconds. (Only one value is supported.)
     *  MinPackages: the minimum number of packets for sorting. (Only one value is supported.)
     *  MaxPackages: the maximum number of packets for sorting. (Only one value is supported.) | FlowAction                               | - FlowAction
     * - VpcId
     * - VSwitchId
     * - NetworkInterfaceId
     * - CloudIp
     * - DestinationIp
     * - SourceIp
     * - EcsId
     * - TrafficPath
     * - SourcePort
     * - DestinationPort
     * - Protocol
     * - MinBytes
     * - MaxBytes
     * - MinRoundTripTime
     * - MaxRoundTripTime
     * - MinPackages
     * - MaxPackages                                                                                                                |
     * | value             | array    | No   | The values of the conditional filter.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |                                          | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * |                   | string   | No   | The conditional filter value corresponding to the key type.
     * When the key is FlowAction, valid values are:
     *  ACCEPT (default value: Accept): the traffic allowed by security groups and network ACLs.
     *  REJECT: traffic that security groups and network ACLs deny.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              | Accept                                   | When the key is FlowAction: ACCEPT or REJECT.                                                                                                                                                                                                                                                                                                                                                                                                              |
     * | Operator          | string   | No   | The operator used for character string matching on the specified value based on the key type. Default value: in. Valid values:
     * in: equal to.
     * not in: not equal to.
     * like: contains.
     * The support for the like operator depends on the TupleDimension and TrafficScenario fields:
     * When TrafficScenario is set to VpcFlowLogAll or VpcFlowLogInternet (VPC flow log scenario):
     * The like operator is supported when the key is set to one of the following fields:
     *  CloudIp
     *  SourceIp
     *  DestinationIp
     * For other fields, only the in and not in operators are supported.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | in                                       | - not in
     * - in
     * - like                                                                                                                                                                                                                                                                                                                                                                                                                                   |
     * | BeginTime         | long     | Yes   | The start time of the query. The value is a UNIX timestamp in milliseconds.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | 1638239092000                            | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | EndTime           | long     | Yes   | The millisecond timestamp of the end time of the query.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | 1684373700099                            | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | Sort              | string   | No   | The sorting method for traffic analysis. Valid values:
     * ● ASC: sorts in ascending order.
     * ● DESC: sorts in descending order.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     | Desc                                     | - Desc
     * - Asc                                                                                                                                                                                                                                                                                                                                                                                                                                           |
     * | TopN              | integer  | No   | The number of entries to return for the traffic sorting query.
     * You can specify a custom number. If you do not specify this parameter, all traffic data is sorted and analyzed based on the specified conditions within the performance limits of network traffic analysis data.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | 10                                       | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | Language          | string   | No   | The language. Valid values: zh-CN and en-US.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              | zh-CN                                    | - zh-CN
     * - en-US                                                                                                                                                                                                                                                                                                                                                                                                                                        |
     * | NextToken         | string   | No   | The token used to start the next query. Leave this parameter empty for the first query or when no subsequent query is required. For subsequent queries, set this parameter to the NextToken value returned by the previous API call.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ | -                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | MaxResults        | integer  | No   | The number of entries per page. Valid values: 1 to 100. Default value: 20.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | 20                                       |                                                                                                                                                                                                                                                                                                                                                                                                                                         |
     * | StorageInterval   | integer  | No   | The precision of the storage bucket.
     * The storage bucket precision is used to query data for a specified storage aggregation period. It supports high precision (such as 1 minute) or long periods (such as 1 day). The specific precision is determined by network traffic analysis sampling interval for high-precision traffic statistics or long-period traffic statistics when you create or edit a traffic analyzer.
     * - The storage precision supported by the tuples of the traffic analyzer includes:
     *   - `1`: 1 minute
     *   - `10`: 10 minutes
     *   - `60`: 60 minutes (1 hour)
     *   - `1440`: 1440 minutes (1 day)
     * - The storage bucket precision can be used for two typical purposes:
     *   - High-precision traffic statistics: such as 1-minute, 10-minute, or 60-minute aggregation.
     *   - Long-period traffic statistics: such as 1440-minute (1-day) aggregation.
     * - Specify a value for this parameter in a query to specify the storage aggregation period. Examples:
     *   - Set to `10`: queries short-period data aggregated at a 10-minute granularity.
     *   - Set to `1440`: queries long-period data aggregated at a 1-day granularity. | 10                                       | - 1
     * - 10
     * - 60
     * - 1440                                                                                                                                                                                                                                                                                                                                                                                                                                   |
     * ### Response parameters
     * | Parameter           | Type   | Description                                                                                       | Example                    | Valid values |
     * |---------------------|--------|--------------------------------------------------------------------------------------------|---------------------------|--------|
     * |       | object | RpcResponse <ArrayList>                                                                    |                           | -      |
     * | RequestId           | string | The request ID.                                                                                   | 4DAC4BE1-BEEA-5D84-BE06-E1B796F3B941 | -      |
     * | NisTrafficRankingId | string | The ID of the result for the current traffic sorting analysis. You must call the DescribeNisTrafficRanking operation to obtain the final analysis result.    | task-6462a7b4c4a54b****   | -      |
     * ## Internet VPC flow log analysis.
     * ### Request parameters
     * | Name | Type | Required | Description | Example | Valid values |
     * |---|---|---|---|---|---|
     * | RegionNo | string | Yes | The region where the resource is located. | cn-shanghai | - |
     * | TrafficAnalyzerId | string | Yes | The network traffic analysis ID. | nta-262****ca07f | - |
     * | TrafficScenario | string | Yes | The supported analysis scenario:
     * ● VPC flow log analysis for the Internet | Fixed value: VpcFlowLogInternet | VpcFlowLogInternet |
     * | Direction | string | Yes | The traffic direction based on Alibaba Cloud resources.
     * ● In: inbound traffic to the ENI.
     * ● Out: outbound traffic from the ENI. | In | - In
     * - Out |
     * | TupleDimension | string | Yes | The aggregation dimension for traffic storage. | Tuple1 | - Tuple1
     * - Tuple2
     * - Tuple5 |
     * | GroupBy | array | No | The traffic dimensions used for aggregation and sorting. | | - |
     * | | string | No | The aggregation dimensions for traffic. The valid values vary based on the TupleDimension parameter:
     * ● If TupleDimension is set to Tuple1, valid values are:
     *  ■ VpcId: the VPC ID.
     *  ■ VSwitchId: the vSwitch ID.
     *  ■ NetworkInterfaceId: the ID of the elastic network interface controller (NIC).
     *  ■ EcsId: the ECS server ID.
     *  ■ CloudIp: the cloud IP address.
     * ● If TupleDimension is set to Tuple2, valid values are:
     *  ■ VpcId: the VPC ID.
     *  ■ VSwitchId: the vSwitch ID.
     *  ■ NetworkInterfaceId: the ID of the elastic network interface controller (NIC).
     *  ■ EcsId: the ECS server ID.
     *  ■ SourceIp: the source IP address.
     *  ■ DestinationIp: the destination IP address.
     *  ■ TrafficPath: the traffic path.
     *  ■ `Country`: the country of the client.
     *  ■ `Province`: the province of the client.
     *  ■ `City`: the city of the client.
     *  ■ `Isp`: the ISP.
     *  ■ `Asn`: the autonomous system number.
     * ● If TupleDimension is set to Tuple5, valid values are:
     *  ■ VpcId: the VPC ID.
     *  ■ VSwitchId: the vSwitch ID.
     *  ■ NetworkInterfaceId: the ID of the elastic network interface controller (NIC).
     *  ■ EcsId: the ECS server ID.
     *  ■ SourceIp: the source IP address.
     *  ■ DestinationIp: the destination IP address.
     *  ■ TrafficPath: the traffic path.
     *  ■ SourcePort: the source port.
     *  ■ DestinationPort: the destination port.
     *  ■ Protocol: the network protocol.
     *  ■ Country: the country of the client.
     *  ■ Province: the province of the client.
     *  ■ City: the city of the client.
     *  ■ Isp: the ISP.
     *  ■ Asn: the autonomous system number. | ["VpcId"] | - VpcId
     * - VSwitchId
     * - CloudIp
     * - SourceIp
     * - DestinationIp
     * - Protocol
     * - SourcePort
     * - DestinationPort
     * - TrafficPath
     * - Country
     * - Province
     * - City
     * - Isp
     * - Asn |
     * | OrderBy | string | Yes | The metric used to rank traffic. Valid values: Bytes, Packets, and RoundTripTime. | Bytes | - Bytes
     * - Packets
     * - RoundTripTime |
     * | Filter            | array   | No   | The filters for focused network traffic analysis.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |                                          | -                                                                                                                                                                                                                                                                                                                |
     * |                   | object  | No   | The Key-Value-Operator object that specifies the filtering criteria for traffic.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |                                          | -                                                                                                                                                                                                                                                                                                                |
     * | key               | string  | No   | The condition label key for filtering. Valid values:
     * - When `TupleDimension` is 1-tuple:
     *  - `FlowAction`: the action type to execute on the traffic after it matches the corresponding rule or policy. This parameter is required and does not support multiple values.
     *  - `VpcId`: the VPC ID. Multiple values are supported.
     *  - `VSwitchId`: the vSwitch ID. Multiple values are supported.
     *  - `NetworkInterfaceId`: the ID of the ENI. Multiple values are supported.
     *  - `EcsId`: the cloud server ECS ID. Multiple values are supported.
     *  - `CloudIp`: the cloud IP address. Multiple values are supported.
     * - When `TupleDimension` is 2-tuple:
     *  - `FlowAction`: the action type to execute on the traffic after it matches the corresponding rule or policy. This parameter is required and does not support multiple values.
     *  - `VpcId`: the VPC ID. Multiple values are supported.
     *  - `VSwitchId`: the vSwitch ID. Multiple values are supported.
     *  - `NetworkInterfaceId`: the ID of the ENI. Multiple values are supported.
     *  - `EcsId`: the cloud server ECS ID. Multiple values are supported.
     *  - `SourceIp`: the source IP address. Multiple values are supported.
     *  - `DestinationIp`: the destination IP address. Multiple values are supported.
     *  - `TrafficPath`: the traffic path. Multiple values are supported.
     *  - `ClientCountry`: filters network traffic analysis scope by country. Multiple values are supported.
     *  - `ClientCity`: filters network traffic analysis scope by city. Multiple values are supported.
     *  - `ClientAsn`: filters network traffic analysis scope by ASN. Multiple values are supported.
     *  - `ClientIsp`: filters network traffic analysis scope by client ISP. Multiple values are supported.
     * - When `TupleDimension` is 5-tuple:
     *  - `FlowAction`: the action type to execute on the traffic after it matches the corresponding rule or policy. This parameter is required and does not support multiple values.
     *  - `VpcId`: the VPC ID. Multiple values are supported.
     *  - `VSwitchId`: the vSwitch ID. Multiple values are supported.
     *  - `NetworkInterfaceId`: the ID of the ENI. Multiple values are supported.
     *  - `EcsId`: the cloud server ECS ID. Multiple values are supported.
     *  - `SourceIp`: the source IP address.
     *  - `DestinationIp`: the destination IP address.
     *  - `TrafficPath`: the traffic path. Multiple values are supported.
     *  - `SourcePort`: the source port. Multiple values are supported.
     *  - `DestinationPort`: the destination port. Multiple values are supported.
     *  - `Protocol`: the network protocol. Multiple values are supported.
     *  - `ClientCountry`: filters network traffic analysis scope by country. Multiple values are supported.
     *  - `ClientCity`: filters network traffic analysis scope by city. Multiple values are supported.
     *  - `ClientAsn`: filters network traffic analysis scope by ASN. Multiple values are supported.
     *  - `ClientIsp`: filters network traffic analysis scope by client ISP. Multiple values are supported.
     * - In VPC scenarios, you can also filter by traffic metrics:
     *  - `MinBytes`: the minimum traffic volume for sorting, in bytes. Does not support multiple values.
     *  - `MaxBytes`: the maximum traffic volume for sorting, in bytes. Does not support multiple values.
     *  - `MinRoundTripTime`: the minimum RTT for sorting, in milliseconds. Does not support multiple values.
     *  - `MaxRoundTripTime`: the maximum RTT for sorting, in milliseconds. Does not support multiple values.
     *  - `MinPackages`: the minimum number of packets for sorting. Does not support multiple values.
     *  - `MaxPackages`: the maximum number of packets for sorting. Does not support multiple values. | FlowAction                               | - FlowAction
     * - VpcId
     * - VSwitchId
     * - NetworkInterfaceId
     * - CloudIp
     * - DestinationIp
     * - SourceIp
     * - EcsId
     * - TrafficPath
     * - ClientCountry
     * - ClientCity
     * - ClientAsn
     * - ClientIsp
     * - SourcePort
     * - DestinationPort
     * - Protocol
     * - MinBytes
     * - MaxBytes
     * - MinRoundTripTime
     * - MaxRoundTripTime
     * - MinPackages
     * - MaxPackages |
     * | value             | array   | No   | The values of the filter.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |                                          | -                                                                                                                                                                                                                                                                                                                |
     * |                   | string  | No   | The filter value corresponding to the filter key type.
     *  - When the key is `FlowAction`, valid values are:
     *  - `ACCEPT` (default value is `Accept`): traffic allowed by security groups and network ACLs.
     *  - `REJECT`: traffic that security groups and network ACLs deny.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | Accept                                   | -                                                                                                                                                                                                                                                                                                                |
     * | Operator          | string  | No   | The operator used for character string matching on the specified value based on the key type. Valid values (default value: in):
     * ● in: equal to.
     * ● not in: not equal to.
     * ● like: contains.
     * ● The `like` operator is supported only when the key is one of the following fields:
     *  ○ CloudIp
     *  ○ SourceIp
     *  ○ DestinationIp
     * Other fields support only the `in` and `not in` operators.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | in                                       | -  not in
     *   - in
     *  - like                                                                                                                                                                                                                                                                                                     |
     * | BeginTime         | long    | Yes  | The start time of the query. The value is a UNIX timestamp in milliseconds.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       | 1638239092000                            | -                                                                                                                                                                                                                                                                                                                |
     * | EndTime           | long    | Yes  | The end time of the query. The value is a UNIX timestamp in milliseconds.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       | 1684373700099                            | -                                                                                                                                                                                                                                                                                                                |
     * | Sort              | string  | No   | The sorting method for network traffic analysis. Valid values:
     * ● ASC: ascending order.
     * ● DESC: descending order.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | Desc                                     | - Desc
     * - Asc                                                                                                                                                                                                                                                                                                   |
     * | TopN              | integer | No   | The number of entries to return for the traffic sorting query. You can specify a custom number. If this parameter is not specified, all traffic data that meets the specified conditions is sorted and analyzed within the performance limits of the network traffic analysis feature.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | 10                                       | -                                                                                                                                                                                                                                                                                                                |
     * | Language          | string  | No   | The language. Valid values: zh-CN and en-US.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | zh-CN                                    | - zh-CN
     * - en-US                                                                                                                                                                                                                                                                                               |
     * | NextToken         | string  | No   | The token for the next query. If this is the first query or no subsequent query is required, you do not need to specify this parameter. If a subsequent query is required, set this parameter to the NextToken value returned from the previous API call.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ | -                                                                                                                                                                                                                                                                                                                |
     * | MaxResults        | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | 20                                       | -                                                                                                                                                                                                                                                                                                                |
     * | StorageInterval   | integer | No   | The storage bucket precision property.
     * The storage bucket precision is used to query the specified storage aggregation epoch. It supports high precision (such as 1 minute) or long epochs (such as 1 day). The specific precision is determined by the traffic analysis sampling interval for high-precision traffic statistics or long-epoch traffic statistics when you create or edit a network traffic analysis analyzer.
     * - The storage precisions supported by the tuples of the network traffic analysis analyzer are:
     *  - `1`: 1 minute.
     *  - `10`: 10 minutes.
     *  - `60`: 60 minutes (1 hour).
     *  - `1440`: 1440 minutes (1 day).
     * - The storage bucket precision can be used for two typical purposes:
     *  - High-precision traffic statistics: such as 1-minute, 10-minute, or 60-minute aggregation.
     *  - Long-epoch traffic statistics: such as 1440-minute (1-day) aggregation.
     * - You can specify a value for this parameter during a query to specify the storage aggregation epoch to query. Examples:
     *  - Set the value to `10` to query short-epoch data aggregated at a 10-minute granularity.
     *  - Set the value to `1440` to query long-epoch data aggregated at a 1-day granularity. | 10                                       | - 1
     * - 10
     * - 60
     * - 1440                                                                                                                                                                                                                                                                                       |
     * ### Response elements
     * | Name                | Type   | Description                                                                                   | Example                    | Enum values |
     * |---------------------|--------|-----------------------------------------------------------------------------------------------|----------------------------|-------------|
     * |                     | object | RpcResponse<ArrayList>                                                                        |                            | -           |
     * | RequestId           | string | The request ID.                                                                               |                            | -           |
     * | NisTrafficRankingId | string | The ID of the result for the current traffic ranking analysis. You must call the DescribeNisTrafficRanking operation to obtain the final analysis result. | task-6462a7b4c4a54b****   | -           |
     * ## All TR flow log analysis - cross-region TR.
     * ### Request parameters
     * | Name              | Type    | Required | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Example                                     | Enum values                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |
     * |-------------------|---------|----------|------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|---------------------------------------------|----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
     * | RegionNo          | string  | Yes      | The region where the resource resides.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | cn-shanghai                                 | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |
     * | TrafficAnalyzerId | string  | Yes      | The ID of the network traffic analysis.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | nta-262****ca07f                            | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |
     * | TrafficScenario   | string  | Yes      | The supported analysis scenario:
     * ● All TR flow log analysis                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Fixed value: TRFlowLog                      | TRFlowLog                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * | Direction         | string  | Yes      | The traffic direction based on Alibaba Cloud resources. Valid values:
     * ● In: inbound traffic to the transit router (TR).
     * ● Out: outbound traffic from the TR.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              | In                                          | - In
     * - Out                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
     * | TupleDimension    | string  | No       | The aggregation dimension for traffic storage.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Tuple2                                      | - Tuple2
     * - Tuple5                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          |
     * | GroupBy           | array   | No   | Specifies the traffic dimensions for aggregation and sorting.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |                                          | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * |                   | string  | No   | (In the forwarding router (TR) flow log scenario with adaptive tuples, `TupleDimension` is not required.) Valid values:
     * - `TransitRouterAttachmentId`: the ID of the network instance connection. This parameter is required.
     *   - `TransitRouterId`: the ID of the forwarding router instance.
     *   - `SourceIp`: the source IP address.
     *   - `DestinationIp`: the destination IP address.
     *   - `Dscp`: the Differentiated Services Code Point (DSCP).
     *   - `Protocol`: the network protocol.
     *   - `SourcePort`: the source port.
     *   - `DestinationPort`: the destination port.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | ["TransitRouterAttachmentId"]            |  - TransitRouterAttachmentId
     *   - TransitRouterId
     *   - SourceIp
     *   - DestinationIp
     *   - Dscp
     *   - Protocol
     *   - SourcePort
     *   - DestinationPort                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |
     * | OrderBy           | string  | Yes   | Specifies the metric used to rank traffic. Valid values:
     *  - `Bytes`: bandwidth.
     *   - `Packets`: number of packets.
     *   - `PacketsLostNoRoute`: packet loss due to no route.
     *   - `PacketsLostBlackhole`: packet loss due to blackhole route.
     *   - `PacketsLostTTLExpired`: packet loss due to TTL timeout.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     | Bytes                                    | - Bytes
     * - Packets
     * - PacketsLostNoRoute
     * - PacketsLostBlackhole
     * - PacketsLostTTLExpired                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | Filter            | array   | No   | Specifies the filter conditions for traffic to perform focused network traffic analysis.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                          | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * |                   | object  | No   | Specifies the filter conditions for traffic as a Key-Value-Operator object.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |                                          | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * | key               | string  | No   | The conditional label key used for filtering. Valid values:
     * - When querying 2-tuples or when adaptive tuples resolve to 2-tuples, the following keys are supported:
     *     - `TransitRouterAttachmentId`: the ID of the network instance connection. This parameter is required. Multiple values are not supported.
     *     - `TransitRouterPairAttachmentId`: the ID of the peer forwarding router connection. Multiple values are supported.
     *     - `TransitRouterId`: the ID of the forwarding router instance. Multiple values are supported.
     *     - `SourceIp`: the source IP address. If Operator is set to like, multiple values are not supported. If Operator is not set to like, multiple values are supported.
     *     - `DestinationIp`: the destination IP address. If Operator is set to like, multiple values are not supported. If Operator is not set to like, multiple values are supported.
     *     - `Dscp`: the Differentiated Services Code Point (DSCP). Multiple values are supported.
     *   - When querying 5-tuples or when adaptive tuples resolve to 5-tuples, the following keys are supported in addition to the 2-tuple keys:
     *     - `Protocol`: the network protocol. Multiple values are supported.
     *     - `SourcePort`: the source port. Multiple values are supported.
     *     - `DestinationPort`: the destination port. Multiple values are supported.
     *  - In the forwarding router scenario, you can also filter by traffic metrics:
     *     - `MinBytes`: the minimum traffic volume for sorting, in bytes. Multiple values are not supported.
     *     - `MaxBytes`: the maximum traffic volume for sorting, in bytes. Multiple values are not supported.
     *     - `MinPackages`: the minimum number of packets for sorting. Multiple values are not supported.
     *     - `MaxPackages`: the maximum number of packets for sorting. Multiple values are not supported.
     *     - `MinPacketsLostNoRoute`: minimum packet loss due to no route. Multiple values are not supported.
     *     - `MinPacketsLostBlackhole`: minimum packet loss due to blackhole route. Multiple values are not supported.
     *     - `MinPacketsLostTTLExpired`: minimum packet loss due to TTL timeout. Multiple values are not supported.
     *     - `MaxPacketsLostNoRoute`: maximum packet loss due to no route. Multiple values are not supported.
     *     - `MaxPacketsLostBlackhole`: maximum packet loss due to blackhole route. Multiple values are not supported.
     *     - `MaxPacketsLostTTLExpired`: maximum packet loss due to TTL timeout. Multiple values are not supported. | TransitRouterAttachmentId                | - TransitRouterAttachmentId
     * - TransitRouterPairAttachmentId
     * - TransitRouterId
     * - SourceIp
     * - DestinationIp
     * - Dscp
     * - Protocol
     * - SourcePort
     * - DestinationPort
     * - MinBytes
     * - MaxBytes
     * - MinPackages
     * - MaxPackages
     * - MinPacketsLostBlackhole
     * - MaxPacketsLostBlackhole
     * - MinPacketsLostNoRoute
     * - MaxPacketsLostNoRoute
     * - MinPacketsLostTTLExpired
     * - MaxPacketsLostTTLExpired |
     * | value             | array   | No   | The conditional value.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |                                          | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * |                   | string  | No   | The filter value corresponding to the filter key.
     * If the key is set to TransitRouterAttachmentId, this parameter is required, and the corresponding value is also required.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | tr-attach-dsvbe32hr***                   | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * | Operator          | string  | No   | Specifies the operator used for character string matching on the specified value based on the key type. Some keys support operators. Valid values (default value: in):
     * ● in: equal to
     * ● not in: not equal to
     * ● like: contains
     * ● The like operator is supported only when the key is one of the following fields:
     *   ○ SourceIp
     *   ○ DestinationIp
     * Other fields support only the in and not in operators.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | in                                       | - not in
     * - in
     * - like                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
     * | BeginTime         | long    | Yes   | The millisecond UNIX timestamp of the start time for the query.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | 1638239092000                            | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * | EndTime           | long    | Yes   | The millisecond UNIX timestamp of the end time for the query.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | 1684373700099                            | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * | Sort              | string  | No   | Specifies the sorting order for network traffic analysis.
     * ● ASC: ascending order.
     * ● DESC: descending order.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Desc                                     | - Desc
     * - Asc                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
     * | TopN              | integer | No   | Specifies the number of entries to return for the traffic sorting query.
     * You can specify a custom number. If this parameter is not specified, all traffic data that meets the specified conditions is sorted and analyzed within the performance limits of the network traffic analysis feature.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | 10                                       | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * | Language          | string  | No   | The language. Valid values: zh-CN and en-US.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              | zh-CN                                    | - zh-CN
     * - en-US                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
     * | NextToken         | string  | No   | The token for the next query. If this is the first query or no subsequent query is required, you do not need to specify this parameter. If a subsequent query is required, set this parameter to the NextToken value returned in the previous API call.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * | MaxResults        | integer | No   | The paging size. Valid values: 1 to 100. Default value: 20.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | 20                                       | -                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |
     * | StorageInterval   | integer | No   | The storage bucket precision property.
     * The storage bucket precision is used to query data aggregated over a specified storage epoch. Two precision levels are supported: high precision (for example, 1 minute) and long epoch (for example, 1 day). The specific precision is determined by the network traffic analysis sampling interval configured for high-precision or long-epoch traffic statistics when you create or edit a traffic analyzer.
     * - The storage precisions supported by the tuples of a traffic analyzer are:
     *   - `1`: 1 minute
     *   - `10`: 10 minutes
     *   - `60`: 60 minutes (1 hour)
     *   - `1440`: 1440 minutes (1 day)
     * - The storage bucket precision is active for two typical purposes:
     *   - High-precision traffic statistics: aggregation over 1 minute, 10 minutes, or 60 minutes.
     *   - Long-epoch traffic statistics: aggregation over 1440 minutes (1 day).
     * - You can specify a value for this parameter in a query to define the storage aggregation epoch. Examples:
     *   - Set the value to `10` to query short-epoch data aggregated at a 10-minute granularity.
     *   - Set the value to `1440` to query long-epoch data aggregated at a 1-day granularity. | 10                                       | - 1
     * - 10
     * - 60
     * - 1440                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |
     * ### Response parameters
     * | Name                | Type   | Description                                                                                   | Example                    | Valid values |
     * |---------------------|--------|----------------------------------------------------------------------------------------|---------------------------|--------|
     * |       | object | RpcResponse<ArrayList>                                                                |                           | -      |
     * | RequestId           | string | The request ID.                                                                              |                           | -      |
     * | NisTrafficRankingId | string | The ID of the traffic sorting analysis result. You must call the DescribeNisTrafficRanking operation to obtain the final analysis result. | task-6462a7b4c4a54b****   | -      |
     * ## Internet Shared Bandwidth metric analysis.
     * ### Request parameters
     * | Name              | Type    | Required | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | Example                                     | Valid values                                                                                                                                                                  |
     * |-------------------|---------|------|------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|------------------------------------------|-------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
     * | RegionNo          | string  | Yes   | The region where the resource is located.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | cn-shanghai                              | -                                                                                                                                                                       |
     * | TrafficAnalyzerId | string  | Yes   | The ID of the traffic analyzer.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | nta-262****ca07f                         | -                                                                                                                                                                       |
     * | TrafficScenario   | string  | Yes   | The supported analysis scenarios:
     * ● Shared bandwidth metric analysis.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | Fixed value: CbwpMetric                       | CbwpMetric                                                                                                                                                              |
     * | Direction         | string  | Yes   | The traffic direction based on Alibaba Cloud resources.
     * ● In: inbound traffic to the EIP.
     * ● Out: outbound traffic from the EIP.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              | In                                       | -In
     * -Out                                                                                                                                                            |
     * | TupleDimension    | string  | No   | The traffic storage aggregation dimension.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | Tuple1                                   | -Tuple1                                                                                                                                                                 |
     * | GroupBy           | array   | No   | Supports aggregation and sorting based on multiple specified traffic dimensions.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |                                          | -                                                                                                                                                                       |
     * |                   | string  | No   | In the CBWP metric analysis scenario (where `TupleDimension` is not required), the following dimensions are supported:
     *   - `PublicIpAddress`: the public IP address of the attached EIP.
     *   - `BindingResourceType`: the type of the instance resource attached to the EIP.
     *   - `BindingResourceId`: the ID of the instance resource attached to the EIP.
     *   - `CbwpId`: the ID of the Internet Shared Bandwidth instance.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     | ["BindingResourceId"]                    | - BindingResourceId
     * - BindingResourceType
     * - CbwpId
     * - PublicIpAddress                                                                                           |
     * | OrderBy           | string  | Yes   | Supports ranking traffic by the following metrics:
     *  - `Bytes`: bandwidth
     *   - `Packets`: number of packets                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | Bytes                                    | - Bytes
     * - Packets                                                                                                                                                    |
     * | Filter            | array   | No   | Specifies further filtering conditions for traffic to perform focused network traffic analysis.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          |                                          | -                                                                                                                                                                       |
     * |                   | object  | No   | The filtering conditions for traffic, which is a Key-Value-Operator object.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |                                          | -                                                                                                                                                                       |
     * | key               | string  | No   | The supported condition label keys for filtering are as follows:
     *   - Filter by condition. Supported keys:
     *     - `PublicIpAddress`: the public IP address of the attached EIP. If Operator is set to like, you can specify only one value. If Operator is not set to like, you can specify multiple values.
     *     - `BindingResourceType`: the type of the instance resource attached to the EIP. You can specify multiple values.
     *     - `BindingResourceId`: the ID of the instance resource attached to the EIP. You can specify multiple values.
     *     - `CbwpId`: the ID of the Internet Shared Bandwidth instance. This key is required. You can specify only one value.
     *     - `InstanceId`: the ID of the EIP attached to the Internet Shared Bandwidth instance. You can specify multiple values.
     *   - In the CBWP scenario, you can also filter by traffic metrics:
     *     - `MinBytes`: the minimum traffic volume for sorting, in bytes. You can specify only one value.
     *     - `MaxBytes`: the maximum traffic volume for sorting, in bytes. You can specify only one value.
     *     - `MinPackages`: the minimum number of packets for sorting. You can specify only one value.
     *     - `MaxPackages`: the maximum number of packets for sorting. You can specify only one value. | CbwpId                                   | - PublicIpAddress
     * - InstanceId
     * - BindingResourceType
     * - BindingResourceId
     * - CbwpId
     * - MinBytes
     * - MaxBytes
     * - MinPackages
     * - MaxPackages             |
     * | value             | array   | No   | The values of the filter condition.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |                                          | -                                                                                                                                                                       |
     * |                   | string  | No   | The filter value that corresponds to the filter key.
     *  This parameter is required when the key is `CbwpId`. In this case, the value is also required and specifies the ID of a specific Internet Shared Bandwidth instance.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | cbwp-advb35j2jn3***                      | -                                                                                                                                                                       |
     * | Operator          | string  | No   | The operator used for string matching on the specified value based on the key type. Some keys support specific operators. Default value: in.
     * ● in: equal to
     * ● not in: not equal to
     * ● like: contains
     * ● The `like` operator is supported only when the key is one of the following fields:
     *     - `PublicIpAddress`
     * Other fields support only the `in` and `not in` operators.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | in                                       | - not in
     * - in
     * - like                                                                                                                                              |
     * | BeginTime         | long    | Yes  | The start time of the query. The value is a UNIX timestamp in milliseconds.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | 1638239092000                            | -                                                                                                                                                                       |
     * | EndTime           | long    | Yes  | The end time of the query. The value is a UNIX timestamp in milliseconds.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | 1684373700099                            | -                                                                                                                                                                       |
     * | Sort              | string  | No   | The sorting order for traffic analysis.
     * ● ASC: ascending order.
     * ● DESC: descending order.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Desc                                     | - Desc
     * - Asc                                                                                                                                                         |
     * | TopN              | integer | No   | The number of entries to return for the traffic sorting query.
     * You can specify a custom number. If this parameter is not specified, all traffic data that meets the specified conditions is sorted and analyzed within the performance limits of network traffic analysis feature.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | 10                                       | -                                                                                                                                                                       |
     * | Language          | string  | No   | The language. Valid values: zh-CN and en-US.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       | zh-CN                                    | - zh-CN
     * - en-US                                                                                                                                                      |
     * | NextToken         | string  | No   | The token for the next query. If this is the first query or no subsequent query is required, you do not need to specify this parameter. If a subsequent query is required, set this parameter to the NextToken value returned by the previous API call.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | 2A07PfBPlzmmNi/75Qca9SK73UfY48/+WBiREjfVfXqMQxtV8XckOg5lk7F2bhC+ | -                                                                                                                                                                       |
     * | MaxResults        | integer | No   | The number of entries per page. Valid values: 1 to 100. Default value: 20.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | 20                                       | -                                                                                                                                                                       |
     * | StorageInterval   | integer | No   | The storage bucket precision.
     * The storage bucket precision is used to query data within a specified storage aggregation period. Two precision levels are supported: high precision (for example, 1 minute) and long period (for example, 1 day). The specific precision is determined by network traffic analysis sampling interval configured for high-precision or long-period traffic statistics when you create or modify a traffic analyzer.
     * - The supported storage precisions for the tuples of a traffic analyzer are:
     *   - `1`: 1 minute
     *   - `10`: 10 minutes
     *   - `60`: 60 minutes (1 hour)
     *   - `1440`: 1440 minutes (1 day)
     * - The storage bucket precision is typically used in the following two scenarios:
     *   - High-precision traffic statistics: aggregation by 1 minute, 10 minutes, or 60 minutes.
     *   - Long-period traffic statistics: aggregation by 1440 minutes (1 day).
     * - You can specify a value for this parameter in a query to define the storage aggregation period. Examples:
     *   - Set the value to `10` to query short-period data aggregated by 10 minutes.
     *   - Set the value to `1440` to query long-period data aggregated by 1 day. | 10                                       | - 1
     * - 10
     * - 60
     * - 1440                                                                                                                                        |
     * ### Response parameters
     * | Name                | Type   | Description                                                                            | Example                   | Valid values |
     * |---------------------|--------|----------------------------------------------------------------------------------------|---------------------------|--------|
     * |       | object | RpcResponse<ArrayList>                                                                |                           | -      |
     * | RequestId           | string | The request ID.                                                                       |                           | -      |
     * | NisTrafficRankingId | string | The ID of the traffic ranking analysis result. You must call the DescribeNisTrafficRanking operation to obtain the final analysis result. | task-6462a7b4c4a54b****   | -      |
     *
     * @param request - StartNisTrafficRankingRequest
     *
     * @returns StartNisTrafficRankingResponse
     *
     * @param StartNisTrafficRankingRequest $request
     *
     * @return StartNisTrafficRankingResponse
     */
    public function startNisTrafficRanking($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->startNisTrafficRankingWithOptions($request, $runtime);
    }

    /**
     * Updates an inspection task.
     *
     * @param request - UpdateNisInspectionTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateNisInspectionTaskResponse
     *
     * @param UpdateNisInspectionTaskRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateNisInspectionTaskResponse
     */
    public function updateNisInspectionTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->inspectionTaskId) {
            @$query['InspectionTaskId'] = $request->inspectionTaskId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateNisInspectionTask',
            'version' => '2021-12-16',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateNisInspectionTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an inspection task.
     *
     * @param request - UpdateNisInspectionTaskRequest
     *
     * @returns UpdateNisInspectionTaskResponse
     *
     * @param UpdateNisInspectionTaskRequest $request
     *
     * @return UpdateNisInspectionTaskResponse
     */
    public function updateNisInspectionTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateNisInspectionTaskWithOptions($request, $runtime);
    }
}
