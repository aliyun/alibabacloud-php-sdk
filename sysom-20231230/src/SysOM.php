<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SysOM\V20231230;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Url;
use AlibabaCloud\SDK\SysOM\V20231230\Models\AuthDiagnosisRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\AuthDiagnosisResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CheckAgentConfigSupportedRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CheckAgentConfigSupportedResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CheckInstanceSupportRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CheckInstanceSupportResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CpuHighAgentStreamResponseRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CpuHighAgentStreamResponseResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CreateAgentConfigRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CreateAgentConfigResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CreateAlertDestinationRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CreateAlertDestinationResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CreateAlertStrategyRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CreateAlertStrategyResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CreateClusterVpcEndpointConnectionRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CreateClusterVpcEndpointConnectionResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CreateCopilotSessionRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CreateCopilotSessionResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CreateInstanceInspectionRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CreateInstanceInspectionResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CreateVmcoreDiagnosisTaskRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\CreateVmcoreDiagnosisTaskResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\DeleteAgentConfigRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\DeleteAgentConfigResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\DeleteAlertDestinationRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\DeleteAlertDestinationResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\DeleteAlertStrategyRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\DeleteAlertStrategyResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\DeleteCopilotSessionRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\DeleteCopilotSessionResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\DescribeMetricListRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\DescribeMetricListResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GenerateCopilotResponseRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GenerateCopilotResponseResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GenerateCopilotStreamResponseRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GenerateCopilotStreamResponseResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAbnormalEventsCountRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAbnormalEventsCountResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAgentConfigRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAgentConfigResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAgentRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAgentResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAgentTaskRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAgentTaskResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAifgResultRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAifgResultResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAifgUrlRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAifgUrlResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAIQueryResultRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAIQueryResultResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAlertDestinationRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAlertDestinationResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAlertStrategyRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetAlertStrategyResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetConfigByNameRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetConfigByNameResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetCopilotHistoryRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetCopilotHistoryResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetCopilotSessionRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetCopilotSessionResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetCveHotfixRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetCveHotfixResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetDiagnosisResultRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetDiagnosisResultResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetGpuClusterArgsOptionsRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetGpuClusterArgsOptionsResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetGpuClusterListAlarmRecordRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetGpuClusterListAlarmRecordResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetGpuClusterTopologyRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetGpuClusterTopologyResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHealthPercentageRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHealthPercentageResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHostCountRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHostCountResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotfixTaskRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotfixTaskResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotspotAnalysisRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotspotAnalysisResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotspotCompareRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotspotCompareResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotspotInstanceListRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotspotInstanceListResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotspotPidListRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotspotPidListResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotspotTrackingRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotspotTrackingResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotSpotUniqListRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotSpotUniqListResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetInspectionReportRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetInspectionReportResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetInstantScoreRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetInstantScoreResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetListGpuClusterRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetListGpuClusterResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetListRecordRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetListRecordResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetProblemPercentageRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetProblemPercentageResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetRangeScoreRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetRangeScoreResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetResourcesRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetResourcesResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetServiceFuncStatusRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetServiceFuncStatusResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetServiceFuncStatusShrinkRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetVmcoreDiagnosisTaskRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\GetVmcoreDiagnosisTaskResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\InitialSysomRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\InitialSysomResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\InstallAgentForClusterRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\InstallAgentForClusterResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\InstallAgentRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\InstallAgentResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\InstallAgentWithTypeRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\InstallAgentWithTypeResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\InstallHotfixRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\InstallHotfixResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\InvokeAnomalyDiagnosisRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\InvokeAnomalyDiagnosisResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\InvokeDiagnosisRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\InvokeDiagnosisResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListAbnormalyEventsRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListAbnormalyEventsResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListAgentInstallRecordsRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListAgentInstallRecordsResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListAgentsRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListAgentsResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListAifgJobsRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListAifgJobsResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListAlertDestinationsRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListAlertDestinationsResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListAlertItemsResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListAlertStrategiesRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListAlertStrategiesResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListAllInstancesRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListAllInstancesResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListClusterAgentInstallRecordsRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListClusterAgentInstallRecordsResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListClustersRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListClustersResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListCopilotSessionMessagesRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListCopilotSessionMessagesResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListCopilotSessionsRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListCopilotSessionsResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListDiagnosisRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListDiagnosisResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListInstanceHealthRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListInstanceHealthResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListInstanceInfoRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListInstanceInfoResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListInstancesEcsInfoListRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListInstancesEcsInfoListResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListInstancesRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListInstancesResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListInstanceStatusRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListInstanceStatusResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListInstancesWithEcsInfoRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListInstancesWithEcsInfoResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListInstancesWithEcsInfoShrinkRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListPluginsInstancesRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListPluginsInstancesResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListPodsOfInstanceRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListPodsOfInstanceResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListRegionsResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListVmcoreDiagnosisTaskRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\ListVmcoreDiagnosisTaskResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\QueryHotfixStatusRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\QueryHotfixStatusResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\StartAIAnalysisRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\StartAIAnalysisResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\StartAIDiffAnalysisRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\StartAIDiffAnalysisResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\StartAifgAnalysisRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\StartAifgAnalysisResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UninstallAgentForClusterRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UninstallAgentForClusterResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UninstallAgentRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UninstallAgentResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UninstallAgentWithTypeRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UninstallAgentWithTypeResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UninstallHotfixRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UninstallHotfixResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateAgentConfigRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateAgentConfigResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateAlertDestinationRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateAlertDestinationResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateAlertEnabledRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateAlertEnabledResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateAlertStrategyRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateAlertStrategyResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateClusterAgentConfigRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateClusterAgentConfigResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateCopilotSessionRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateCopilotSessionResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateEventsAttentionRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateEventsAttentionResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateFuncSwitchRecordRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateFuncSwitchRecordResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateFuncSwitchRecordShrinkRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateInstanceAgentConfigRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpdateInstanceAgentConfigResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpgradeAgentForClusterRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpgradeAgentForClusterResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpgradeAgentRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpgradeAgentResponse;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpgradeAgentWithTypeRequest;
use AlibabaCloud\SDK\SysOM\V20231230\Models\UpgradeAgentWithTypeResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class SysOM extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'SysOM';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('sysom', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Authorizes SysOM to diagnose ECS instances within the current account. You can call the InvokeDiagnosis operation to initiate a diagnosis for a specific ECS instance only after you call this operation to grant the authorization.
     *
     * @remarks
     * >Notice: The diagnosis feature requires a service-linked role to be created for the Resource Access Management (RAM) user. When you call this operation, the system automatically checks whether the service-linked role is created. If the service-linked role does not exist, the system automatically creates it. This requires the RAM user that calls this operation to have the ram:CreateServiceLinkedRole permission.</notice>
     * Take note of the following items when you call this operation to authorize SysOM to diagnose ECS instances:
     * - Each authorization is valid for 7 days. After 7 days, the authorization expires, and you must call this operation again to grant the authorization.
     * - If the SysOM service-linked role (AliyunServiceRoleForSysom) does not exist when you call this operation to grant the authorization, the system automatically creates it. This requires the RAM user that calls this operation to have the `ram:CreateServiceLinkedRole` permission.
     * - When you call this operation to authorize the diagnosis for a specific instance, the system automatically adds the `sysom:diagnosis` tag to the destination ECS instance. SysOM can diagnose only instances that have this tag.
     *
     * @param request - AuthDiagnosisRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AuthDiagnosisResponse
     *
     * @param AuthDiagnosisRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return AuthDiagnosisResponse
     */
    public function authDiagnosisWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->autoCreateRole) {
            @$body['autoCreateRole'] = $request->autoCreateRole;
        }

        if (null !== $request->autoInstallAgent) {
            @$body['autoInstallAgent'] = $request->autoInstallAgent;
        }

        if (null !== $request->instances) {
            @$body['instances'] = $request->instances;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AuthDiagnosis',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/diagnosis/auth',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return AuthDiagnosisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Authorizes SysOM to diagnose ECS instances within the current account. You can call the InvokeDiagnosis operation to initiate a diagnosis for a specific ECS instance only after you call this operation to grant the authorization.
     *
     * @remarks
     * >Notice: The diagnosis feature requires a service-linked role to be created for the Resource Access Management (RAM) user. When you call this operation, the system automatically checks whether the service-linked role is created. If the service-linked role does not exist, the system automatically creates it. This requires the RAM user that calls this operation to have the ram:CreateServiceLinkedRole permission.</notice>
     * Take note of the following items when you call this operation to authorize SysOM to diagnose ECS instances:
     * - Each authorization is valid for 7 days. After 7 days, the authorization expires, and you must call this operation again to grant the authorization.
     * - If the SysOM service-linked role (AliyunServiceRoleForSysom) does not exist when you call this operation to grant the authorization, the system automatically creates it. This requires the RAM user that calls this operation to have the `ram:CreateServiceLinkedRole` permission.
     * - When you call this operation to authorize the diagnosis for a specific instance, the system automatically adds the `sysom:diagnosis` tag to the destination ECS instance. SysOM can diagnose only instances that have this tag.
     *
     * @param request - AuthDiagnosisRequest
     *
     * @returns AuthDiagnosisResponse
     *
     * @param AuthDiagnosisRequest $request
     *
     * @return AuthDiagnosisResponse
     */
    public function authDiagnosis($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->authDiagnosisWithOptions($request, $headers, $runtime);
    }

    /**
     * Checks whether resources (clusters and nodes) support the current configuration.
     *
     * @remarks
     * The instance list retrieved by this operation contains only machines managed by SysOM. If an ECS instance exists but is not managed by SysOM, it does not appear in the list.
     *
     * @param request - CheckAgentConfigSupportedRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckAgentConfigSupportedResponse
     *
     * @param CheckAgentConfigSupportedRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return CheckAgentConfigSupportedResponse
     */
    public function checkAgentConfigSupportedWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentId) {
            @$query['agentId'] = $request->agentId;
        }

        if (null !== $request->checkType) {
            @$query['checkType'] = $request->checkType;
        }

        if (null !== $request->clusters) {
            @$query['clusters'] = $request->clusters;
        }

        if (null !== $request->configId) {
            @$query['configId'] = $request->configId;
        }

        if (null !== $request->content) {
            @$query['content'] = $request->content;
        }

        if (null !== $request->instances) {
            @$query['instances'] = $request->instances;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckAgentConfigSupported',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/checkAgentConfigSupported',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CheckAgentConfigSupportedResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether resources (clusters and nodes) support the current configuration.
     *
     * @remarks
     * The instance list retrieved by this operation contains only machines managed by SysOM. If an ECS instance exists but is not managed by SysOM, it does not appear in the list.
     *
     * @param request - CheckAgentConfigSupportedRequest
     *
     * @returns CheckAgentConfigSupportedResponse
     *
     * @param CheckAgentConfigSupportedRequest $request
     *
     * @return CheckAgentConfigSupportedResponse
     */
    public function checkAgentConfigSupported($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->checkAgentConfigSupportedWithOptions($request, $headers, $runtime);
    }

    /**
     * Checks whether the target instance is supported by SysOM.
     *
     * @remarks
     * The instance list obtained by this operation contains only machines managed by SysOM. If an ECS instance exists but is not managed by SysOM, it does not appear in the list.
     *
     * @param request - CheckInstanceSupportRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckInstanceSupportResponse
     *
     * @param CheckInstanceSupportRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CheckInstanceSupportResponse
     */
    public function checkInstanceSupportWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->instances) {
            @$body['instances'] = $request->instances;
        }

        if (null !== $request->region) {
            @$body['region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CheckInstanceSupport',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/supportInstanceList/checkInstanceSupport',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CheckInstanceSupportResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether the target instance is supported by SysOM.
     *
     * @remarks
     * The instance list obtained by this operation contains only machines managed by SysOM. If an ECS instance exists but is not managed by SysOM, it does not appear in the list.
     *
     * @param request - CheckInstanceSupportRequest
     *
     * @returns CheckInstanceSupportResponse
     *
     * @param CheckInstanceSupportRequest $request
     *
     * @return CheckInstanceSupportResponse
     */
    public function checkInstanceSupport($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->checkInstanceSupportWithOptions($request, $headers, $runtime);
    }

    /**
     * Streams responses from the high CPU agent.
     *
     * @param request - CpuHighAgentStreamResponseRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CpuHighAgentStreamResponseResponse
     *
     * @param CpuHighAgentStreamResponseRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return CpuHighAgentStreamResponseResponse
     */
    public function cpuHighAgentStreamResponseWithSSE($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->llmParamString) {
            @$body['llmParamString'] = $request->llmParamString;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CpuHighAgentStreamResponse',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/highCpuAgent/streamResponse',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);
        $sseResp = $this->callSSEApi($params, $req, $runtime);

        foreach ($sseResp as $resp) {
            if (null !== $resp->event && null !== $resp->event->data) {
                $data = json_decode($resp->event->data, true);

                yield CpuHighAgentStreamResponseResponse::fromMap([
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
     * Streams responses from the high CPU agent.
     *
     * @param request - CpuHighAgentStreamResponseRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CpuHighAgentStreamResponseResponse
     *
     * @param CpuHighAgentStreamResponseRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return CpuHighAgentStreamResponseResponse
     */
    public function cpuHighAgentStreamResponseWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->llmParamString) {
            @$body['llmParamString'] = $request->llmParamString;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CpuHighAgentStreamResponse',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/highCpuAgent/streamResponse',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CpuHighAgentStreamResponseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Streams responses from the high CPU agent.
     *
     * @param request - CpuHighAgentStreamResponseRequest
     *
     * @returns CpuHighAgentStreamResponseResponse
     *
     * @param CpuHighAgentStreamResponseRequest $request
     *
     * @return CpuHighAgentStreamResponseResponse
     */
    public function cpuHighAgentStreamResponse($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->cpuHighAgentStreamResponseWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a component configuration.
     *
     * @param request - CreateAgentConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAgentConfigResponse
     *
     * @param CreateAgentConfigRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateAgentConfigResponse
     */
    public function createAgentConfigWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentId) {
            @$body['agentId'] = $request->agentId;
        }

        if (null !== $request->configName) {
            @$body['configName'] = $request->configName;
        }

        if (null !== $request->content) {
            @$body['content'] = $request->content;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAgentConfig',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/createAgentConfig',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateAgentConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a component configuration.
     *
     * @param request - CreateAgentConfigRequest
     *
     * @returns CreateAgentConfigResponse
     *
     * @param CreateAgentConfigRequest $request
     *
     * @return CreateAgentConfigResponse
     */
    public function createAgentConfig($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAgentConfigWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a contact for alert notifications.
     *
     * @param request - CreateAlertDestinationRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAlertDestinationResponse
     *
     * @param CreateAlertDestinationRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return CreateAlertDestinationResponse
     */
    public function createAlertDestinationWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->appId) {
            @$body['app_id'] = $request->appId;
        }

        if (null !== $request->appSecret) {
            @$body['app_secret'] = $request->appSecret;
        }

        if (null !== $request->groupId) {
            @$body['group_id'] = $request->groupId;
        }

        if (null !== $request->imbot) {
            @$body['imbot'] = $request->imbot;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->params) {
            @$body['params'] = $request->params;
        }

        if (null !== $request->source) {
            @$body['source'] = $request->source;
        }

        if (null !== $request->target) {
            @$body['target'] = $request->target;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAlertDestination',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/alertPusher/alert/createDestination',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateAlertDestinationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a contact for alert notifications.
     *
     * @param request - CreateAlertDestinationRequest
     *
     * @returns CreateAlertDestinationResponse
     *
     * @param CreateAlertDestinationRequest $request
     *
     * @return CreateAlertDestinationResponse
     */
    public function createAlertDestination($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAlertDestinationWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an alert push policy.
     *
     * @param request - CreateAlertStrategyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAlertStrategyResponse
     *
     * @param CreateAlertStrategyRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return CreateAlertStrategyResponse
     */
    public function createAlertStrategyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->enabled) {
            @$body['enabled'] = $request->enabled;
        }

        if (null !== $request->k8sLabel) {
            @$body['k8sLabel'] = $request->k8sLabel;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->strategy) {
            @$body['strategy'] = $request->strategy;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAlertStrategy',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/alertPusher/alert/createStrategy',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateAlertStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an alert push policy.
     *
     * @param request - CreateAlertStrategyRequest
     *
     * @returns CreateAlertStrategyResponse
     *
     * @param CreateAlertStrategyRequest $request
     *
     * @return CreateAlertStrategyResponse
     */
    public function createAlertStrategy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAlertStrategyWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a VPC endpoint connection for a cluster.
     *
     * @remarks
     * - Must be used with the call_sseapi operation in the aliyun-tea-openapi-inner package.
     * - Populate the parameters according to the input parameters of the general LLM service, convert the parameters to a string, and assign the string to llmParamString.
     * - Convert the returned string to a dictionary before use. Refer to the response format of the general LLM service.
     *
     * @param request - CreateClusterVpcEndpointConnectionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateClusterVpcEndpointConnectionResponse
     *
     * @param CreateClusterVpcEndpointConnectionRequest $request
     * @param string[]                                  $headers
     * @param RuntimeOptions                            $runtime
     *
     * @return CreateClusterVpcEndpointConnectionResponse
     */
    public function createClusterVpcEndpointConnectionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clusterId) {
            @$body['clusterId'] = $request->clusterId;
        }

        if (null !== $request->dryRun) {
            @$body['dryRun'] = $request->dryRun;
        }

        if (null !== $request->region) {
            @$body['region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateClusterVpcEndpointConnection',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/k8sProxy/access/createClusterVpcEndpointConnection',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateClusterVpcEndpointConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a VPC endpoint connection for a cluster.
     *
     * @remarks
     * - Must be used with the call_sseapi operation in the aliyun-tea-openapi-inner package.
     * - Populate the parameters according to the input parameters of the general LLM service, convert the parameters to a string, and assign the string to llmParamString.
     * - Convert the returned string to a dictionary before use. Refer to the response format of the general LLM service.
     *
     * @param request - CreateClusterVpcEndpointConnectionRequest
     *
     * @returns CreateClusterVpcEndpointConnectionResponse
     *
     * @param CreateClusterVpcEndpointConnectionRequest $request
     *
     * @return CreateClusterVpcEndpointConnectionResponse
     */
    public function createClusterVpcEndpointConnection($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createClusterVpcEndpointConnectionWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a Copilot session.
     *
     * @remarks
     * - This operation only creates a session. It does not send messages or trigger agent execution.
     * - After the session is created, use the returned sessionId to call GenerateCopilotStreamResponse to send messages.
     * - The session ID is generated by the server and cannot be specified by the caller.
     * - Each successful call creates an independent session. This operation does not provide client-side idempotency parameters. Repeated calls may create multiple sessions.
     *
     * @param request - CreateCopilotSessionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCopilotSessionResponse
     *
     * @param CreateCopilotSessionRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateCopilotSessionResponse
     */
    public function createCopilotSessionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateCopilotSession',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/copilot/sessions',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateCopilotSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Copilot session.
     *
     * @remarks
     * - This operation only creates a session. It does not send messages or trigger agent execution.
     * - After the session is created, use the returned sessionId to call GenerateCopilotStreamResponse to send messages.
     * - The session ID is generated by the server and cannot be specified by the caller.
     * - Each successful call creates an independent session. This operation does not provide client-side idempotency parameters. Repeated calls may create multiple sessions.
     *
     * @param request - CreateCopilotSessionRequest
     *
     * @returns CreateCopilotSessionResponse
     *
     * @param CreateCopilotSessionRequest $request
     *
     * @return CreateCopilotSessionResponse
     */
    public function createCopilotSession($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createCopilotSessionWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a SysOM instance inspection.
     *
     * @param request - CreateInstanceInspectionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateInstanceInspectionResponse
     *
     * @param CreateInstanceInspectionRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateInstanceInspectionResponse
     */
    public function createInstanceInspectionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->instance) {
            @$body['instance'] = $request->instance;
        }

        if (null !== $request->items) {
            @$body['items'] = $request->items;
        }

        if (null !== $request->metricSource) {
            @$body['metricSource'] = $request->metricSource;
        }

        if (null !== $request->region) {
            @$body['region'] = $request->region;
        }

        if (null !== $request->source) {
            @$body['source'] = $request->source;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateInstanceInspection',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/inspection/createInstanceInspection',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateInstanceInspectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a SysOM instance inspection.
     *
     * @param request - CreateInstanceInspectionRequest
     *
     * @returns CreateInstanceInspectionResponse
     *
     * @param CreateInstanceInspectionRequest $request
     *
     * @return CreateInstanceInspectionResponse
     */
    public function createInstanceInspection($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createInstanceInspectionWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an intelligent breakdown diagnostic task to diagnose the vmcore or dmesg log files specified in the parameters.
     *
     * @param request - CreateVmcoreDiagnosisTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateVmcoreDiagnosisTaskResponse
     *
     * @param CreateVmcoreDiagnosisTaskRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateVmcoreDiagnosisTaskResponse
     */
    public function createVmcoreDiagnosisTaskWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->debuginfoCommonUrl) {
            @$body['debuginfoCommonUrl'] = $request->debuginfoCommonUrl;
        }

        if (null !== $request->debuginfoUrl) {
            @$body['debuginfoUrl'] = $request->debuginfoUrl;
        }

        if (null !== $request->dmesgUrl) {
            @$body['dmesgUrl'] = $request->dmesgUrl;
        }

        if (null !== $request->taskType) {
            @$body['taskType'] = $request->taskType;
        }

        if (null !== $request->vmcoreUrl) {
            @$body['vmcoreUrl'] = $request->vmcoreUrl;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateVmcoreDiagnosisTask',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/crashAgent/diagnosis/createDiagnosisTask',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateVmcoreDiagnosisTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an intelligent breakdown diagnostic task to diagnose the vmcore or dmesg log files specified in the parameters.
     *
     * @param request - CreateVmcoreDiagnosisTaskRequest
     *
     * @returns CreateVmcoreDiagnosisTaskResponse
     *
     * @param CreateVmcoreDiagnosisTaskRequest $request
     *
     * @return CreateVmcoreDiagnosisTaskResponse
     */
    public function createVmcoreDiagnosisTask($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createVmcoreDiagnosisTaskWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes a component configuration.
     *
     * @param request - DeleteAgentConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAgentConfigResponse
     *
     * @param DeleteAgentConfigRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteAgentConfigResponse
     */
    public function deleteAgentConfigWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentId) {
            @$query['agentId'] = $request->agentId;
        }

        if (null !== $request->configId) {
            @$query['configId'] = $request->configId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAgentConfig',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/deleteAgentConfig',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteAgentConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a component configuration.
     *
     * @param request - DeleteAgentConfigRequest
     *
     * @returns DeleteAgentConfigResponse
     *
     * @param DeleteAgentConfigRequest $request
     *
     * @return DeleteAgentConfigResponse
     */
    public function deleteAgentConfig($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAgentConfigWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes an alert contact.
     *
     * @param request - DeleteAlertDestinationRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAlertDestinationResponse
     *
     * @param DeleteAlertDestinationRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteAlertDestinationResponse
     */
    public function deleteAlertDestinationWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->id) {
            @$query['id'] = $request->id;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAlertDestination',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/alertPusher/alert/deleteDestination',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteAlertDestinationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an alert contact.
     *
     * @param request - DeleteAlertDestinationRequest
     *
     * @returns DeleteAlertDestinationResponse
     *
     * @param DeleteAlertDestinationRequest $request
     *
     * @return DeleteAlertDestinationResponse
     */
    public function deleteAlertDestination($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAlertDestinationWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes an alert push policy.
     *
     * @param request - DeleteAlertStrategyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAlertStrategyResponse
     *
     * @param DeleteAlertStrategyRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteAlertStrategyResponse
     */
    public function deleteAlertStrategyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->id) {
            @$query['id'] = $request->id;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAlertStrategy',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/alertPusher/alert/deleteStrategy',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteAlertStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an alert push policy.
     *
     * @param request - DeleteAlertStrategyRequest
     *
     * @returns DeleteAlertStrategyResponse
     *
     * @param DeleteAlertStrategyRequest $request
     *
     * @return DeleteAlertStrategyResponse
     */
    public function deleteAlertStrategy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAlertStrategyWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes a specified Copilot session.
     *
     * @remarks
     * - You can only delete sessions that belong to the current user.
     * - You cannot delete a session if it has an ongoing execution. Send `action=stop` by calling the GenerateCopilotStreamResponse operation first, and delete the session after you confirm that the execution has ended.
     * - After a session is deleted, you can no longer retrieve the session or its history by calling session query operations.
     * - An error is returned if the session does not exist or does not belong to the current user. Success is not guaranteed for repeated deletions of the same session.
     * - Deleting a session does not revoke executed operations or delete the scheduled task that created the session.
     *
     * @param request - DeleteCopilotSessionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCopilotSessionResponse
     *
     * @param DeleteCopilotSessionRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteCopilotSessionResponse
     */
    public function deleteCopilotSessionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentId) {
            @$query['agentId'] = $request->agentId;
        }

        if (null !== $request->sessionId) {
            @$query['sessionId'] = $request->sessionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCopilotSession',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/copilot/delete-session',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteCopilotSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified Copilot session.
     *
     * @remarks
     * - You can only delete sessions that belong to the current user.
     * - You cannot delete a session if it has an ongoing execution. Send `action=stop` by calling the GenerateCopilotStreamResponse operation first, and delete the session after you confirm that the execution has ended.
     * - After a session is deleted, you can no longer retrieve the session or its history by calling session query operations.
     * - An error is returned if the session does not exist or does not belong to the current user. Success is not guaranteed for repeated deletions of the same session.
     * - Deleting a session does not revoke executed operations or delete the scheduled task that created the session.
     *
     * @param request - DeleteCopilotSessionRequest
     *
     * @returns DeleteCopilotSessionResponse
     *
     * @param DeleteCopilotSessionRequest $request
     *
     * @return DeleteCopilotSessionResponse
     */
    public function deleteCopilotSession($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteCopilotSessionWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries metrics.
     *
     * @remarks
     * The instance list obtained by this API operation contains only the machines managed by SysOM. If an ECS instance exists but is not managed by SysOM, it does not appear in the list.
     *
     * @param request - DescribeMetricListRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMetricListResponse
     *
     * @param DescribeMetricListRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeMetricListResponse
     */
    public function describeMetricListWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->instance) {
            @$query['instance'] = $request->instance;
        }

        if (null !== $request->metricName) {
            @$query['metricName'] = $request->metricName;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMetricList',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/proxy/get/describeMetricList',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeMetricListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries metrics.
     *
     * @remarks
     * The instance list obtained by this API operation contains only the machines managed by SysOM. If an ECS instance exists but is not managed by SysOM, it does not appear in the list.
     *
     * @param request - DescribeMetricListRequest
     *
     * @returns DescribeMetricListResponse
     *
     * @param DescribeMetricListRequest $request
     *
     * @return DescribeMetricListResponse
     */
    public function describeMetricList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeMetricListWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the response from the Copilot service.
     *
     * @remarks
     * - Populate the parameters according to the standard LLM service input parameters, convert them to a string, and assign the string to llmParamString.
     * - Convert the returned string data to a dictionary before use. Refer to the standard LLM service response format.
     *
     * @param request - GenerateCopilotResponseRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateCopilotResponseResponse
     *
     * @param GenerateCopilotResponseRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return GenerateCopilotResponseResponse
     */
    public function generateCopilotResponseWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->llmParamString) {
            @$body['llmParamString'] = $request->llmParamString;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GenerateCopilotResponse',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/copilot/generate_copilot_response',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GenerateCopilotResponseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the response from the Copilot service.
     *
     * @remarks
     * - Populate the parameters according to the standard LLM service input parameters, convert them to a string, and assign the string to llmParamString.
     * - Convert the returned string data to a dictionary before use. Refer to the standard LLM service response format.
     *
     * @param request - GenerateCopilotResponseRequest
     *
     * @returns GenerateCopilotResponseResponse
     *
     * @param GenerateCopilotResponseRequest $request
     *
     * @return GenerateCopilotResponseResponse
     */
    public function generateCopilotResponse($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->generateCopilotResponseWithOptions($request, $headers, $runtime);
    }

    /**
     * Calls the streaming Copilot service API.
     *
     * @remarks
     * - Must be used in conjunction with the call_sseapi method of the aliyun-tea-openapi-inner package.
     * - Populate the parameters based on the standard LLM service input parameters, convert them to a string, and assign the string to llmParamString.
     * - Convert the returned string data to a dictionary before use. Refer to the standard LLM service response format.
     *
     * @param request - GenerateCopilotStreamResponseRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateCopilotStreamResponseResponse
     *
     * @param GenerateCopilotStreamResponseRequest $request
     * @param string[]                             $headers
     * @param RuntimeOptions                       $runtime
     *
     * @return GenerateCopilotStreamResponseResponse
     */
    public function generateCopilotStreamResponseWithSSE($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->llmParamString) {
            @$body['llmParamString'] = $request->llmParamString;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GenerateCopilotStreamResponse',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/copilot/generate_copilot_stream_response',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);
        $sseResp = $this->callSSEApi($params, $req, $runtime);

        foreach ($sseResp as $resp) {
            if (null !== $resp->event && null !== $resp->event->data) {
                $data = json_decode($resp->event->data, true);

                yield GenerateCopilotStreamResponseResponse::fromMap([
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
     * Calls the streaming Copilot service API.
     *
     * @remarks
     * - Must be used in conjunction with the call_sseapi method of the aliyun-tea-openapi-inner package.
     * - Populate the parameters based on the standard LLM service input parameters, convert them to a string, and assign the string to llmParamString.
     * - Convert the returned string data to a dictionary before use. Refer to the standard LLM service response format.
     *
     * @param request - GenerateCopilotStreamResponseRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateCopilotStreamResponseResponse
     *
     * @param GenerateCopilotStreamResponseRequest $request
     * @param string[]                             $headers
     * @param RuntimeOptions                       $runtime
     *
     * @return GenerateCopilotStreamResponseResponse
     */
    public function generateCopilotStreamResponseWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->llmParamString) {
            @$body['llmParamString'] = $request->llmParamString;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GenerateCopilotStreamResponse',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/copilot/generate_copilot_stream_response',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GenerateCopilotStreamResponseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the streaming Copilot service API.
     *
     * @remarks
     * - Must be used in conjunction with the call_sseapi method of the aliyun-tea-openapi-inner package.
     * - Populate the parameters based on the standard LLM service input parameters, convert them to a string, and assign the string to llmParamString.
     * - Convert the returned string data to a dictionary before use. Refer to the standard LLM service response format.
     *
     * @param request - GenerateCopilotStreamResponseRequest
     *
     * @returns GenerateCopilotStreamResponseResponse
     *
     * @param GenerateCopilotStreamResponseRequest $request
     *
     * @return GenerateCopilotStreamResponseResponse
     */
    public function generateCopilotStreamResponse($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->generateCopilotStreamResponseWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the AI Infra analysis results.
     *
     * @param request - GetAIQueryResultRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAIQueryResultResponse
     *
     * @param GetAIQueryResultRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetAIQueryResultResponse
     */
    public function getAIQueryResultWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->analysisId) {
            @$body['analysisId'] = $request->analysisId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetAIQueryResult',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/app_observ/aiAnalysis/query_result',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAIQueryResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the AI Infra analysis results.
     *
     * @param request - GetAIQueryResultRequest
     *
     * @returns GetAIQueryResultResponse
     *
     * @param GetAIQueryResultRequest $request
     *
     * @return GetAIQueryResultResponse
     */
    public function getAIQueryResult($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAIQueryResultWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the number of unhandled (undiagnosed) anomaly events at different levels for nodes or pods.
     *
     * @param request - GetAbnormalEventsCountRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAbnormalEventsCountResponse
     *
     * @param GetAbnormalEventsCountRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GetAbnormalEventsCountResponse
     */
    public function getAbnormalEventsCountWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cluster) {
            @$query['cluster'] = $request->cluster;
        }

        if (null !== $request->end) {
            @$query['end'] = $request->end;
        }

        if (null !== $request->instance) {
            @$query['instance'] = $request->instance;
        }

        if (null !== $request->level) {
            @$query['level'] = $request->level;
        }

        if (null !== $request->namespace) {
            @$query['namespace'] = $request->namespace;
        }

        if (null !== $request->pod) {
            @$query['pod'] = $request->pod;
        }

        if (null !== $request->showPod) {
            @$query['showPod'] = $request->showPod;
        }

        if (null !== $request->start) {
            @$query['start'] = $request->start;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAbnormalEventsCount',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/cluster_health/range/abnormaly_events_count',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAbnormalEventsCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the number of unhandled (undiagnosed) anomaly events at different levels for nodes or pods.
     *
     * @param request - GetAbnormalEventsCountRequest
     *
     * @returns GetAbnormalEventsCountResponse
     *
     * @param GetAbnormalEventsCountRequest $request
     *
     * @return GetAbnormalEventsCountResponse
     */
    public function getAbnormalEventsCount($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAbnormalEventsCountWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a specific component.
     *
     * @param request - GetAgentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAgentResponse
     *
     * @param GetAgentRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return GetAgentResponse
     */
    public function getAgentWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentId) {
            @$query['agent_id'] = $request->agentId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAgent',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/get_agent',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a specific component.
     *
     * @param request - GetAgentRequest
     *
     * @returns GetAgentResponse
     *
     * @param GetAgentRequest $request
     *
     * @return GetAgentResponse
     */
    public function getAgent($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAgentWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the component configuration.
     *
     * @param request - GetAgentConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAgentConfigResponse
     *
     * @param GetAgentConfigRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetAgentConfigResponse
     */
    public function getAgentConfigWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentId) {
            @$query['agentId'] = $request->agentId;
        }

        if (null !== $request->configId) {
            @$query['configId'] = $request->configId;
        }

        if (null !== $request->configName) {
            @$query['configName'] = $request->configName;
        }

        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAgentConfig',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/getAgentConfig',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAgentConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the component configuration.
     *
     * @param request - GetAgentConfigRequest
     *
     * @returns GetAgentConfigResponse
     *
     * @param GetAgentConfigRequest $request
     *
     * @return GetAgentConfigResponse
     */
    public function getAgentConfig($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAgentConfigWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the execution status of an agent installation task.
     *
     * @param request - GetAgentTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAgentTaskResponse
     *
     * @param GetAgentTaskRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetAgentTaskResponse
     */
    public function getAgentTaskWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->taskId) {
            @$query['task_id'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAgentTask',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/get_agent_task',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAgentTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the execution status of an agent installation task.
     *
     * @param request - GetAgentTaskRequest
     *
     * @returns GetAgentTaskResponse
     *
     * @param GetAgentTaskRequest $request
     *
     * @return GetAgentTaskResponse
     */
    public function getAgentTask($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAgentTaskWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the diagnostic results.
     *
     * @remarks
     * The diagnostic process is asynchronous. Therefore, when you call this operation, the diagnosis may still be in progress. You can check the `data.status` field in the response to determine the status. If `data.status` is `Success`, the diagnosis is successful, and you can read the diagnostic results from `data.result`.
     *
     * @param request - GetAifgResultRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAifgResultResponse
     *
     * @param GetAifgResultRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetAifgResultResponse
     */
    public function getAifgResultWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->taskId) {
            @$query['taskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAifgResult',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/aifg/getAifgResult',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAifgResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the diagnostic results.
     *
     * @remarks
     * The diagnostic process is asynchronous. Therefore, when you call this operation, the diagnosis may still be in progress. You can check the `data.status` field in the response to determine the status. If `data.status` is `Success`, the diagnosis is successful, and you can read the diagnostic results from `data.result`.
     *
     * @param request - GetAifgResultRequest
     *
     * @returns GetAifgResultResponse
     *
     * @param GetAifgResultRequest $request
     *
     * @return GetAifgResultResponse
     */
    public function getAifgResult($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAifgResultWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the URL of the diagnostic result.
     *
     * @remarks
     * The diagnostic process is asynchronous. Therefore, when you call this operation, the diagnosis may still be in progress. You can check the `data.status` field in the response to determine the status. If `data.status == Success`, the diagnosis is successful, and you can read the diagnostic result from `data.result`.
     *
     * @param request - GetAifgUrlRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAifgUrlResponse
     *
     * @param GetAifgUrlRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return GetAifgUrlResponse
     */
    public function getAifgUrlWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->taskId) {
            @$query['taskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAifgUrl',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/aifg/getAifgUrl',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAifgUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the URL of the diagnostic result.
     *
     * @remarks
     * The diagnostic process is asynchronous. Therefore, when you call this operation, the diagnosis may still be in progress. You can check the `data.status` field in the response to determine the status. If `data.status == Success`, the diagnosis is successful, and you can read the diagnostic result from `data.result`.
     *
     * @param request - GetAifgUrlRequest
     *
     * @returns GetAifgUrlResponse
     *
     * @param GetAifgUrlRequest $request
     *
     * @return GetAifgUrlResponse
     */
    public function getAifgUrl($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAifgUrlWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the information about a specified alert contact.
     *
     * @param request - GetAlertDestinationRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAlertDestinationResponse
     *
     * @param GetAlertDestinationRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetAlertDestinationResponse
     */
    public function getAlertDestinationWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->id) {
            @$query['id'] = $request->id;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAlertDestination',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/alertPusher/alert/getDestination',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAlertDestinationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the information about a specified alert contact.
     *
     * @param request - GetAlertDestinationRequest
     *
     * @returns GetAlertDestinationResponse
     *
     * @param GetAlertDestinationRequest $request
     *
     * @return GetAlertDestinationResponse
     */
    public function getAlertDestination($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAlertDestinationWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves an alert policy for a user based on the policy ID.
     *
     * @param request - GetAlertStrategyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAlertStrategyResponse
     *
     * @param GetAlertStrategyRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetAlertStrategyResponse
     */
    public function getAlertStrategyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->id) {
            @$query['id'] = $request->id;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAlertStrategy',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/alertPusher/alert/getStrategy',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAlertStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves an alert policy for a user based on the policy ID.
     *
     * @param request - GetAlertStrategyRequest
     *
     * @returns GetAlertStrategyResponse
     *
     * @param GetAlertStrategyRequest $request
     *
     * @return GetAlertStrategyResponse
     */
    public function getAlertStrategy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAlertStrategyWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the configuration information based on the configuration name.
     *
     * @param request - GetConfigByNameRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetConfigByNameResponse
     *
     * @param GetConfigByNameRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetConfigByNameResponse
     */
    public function getConfigByNameWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->configName) {
            @$query['configName'] = $request->configName;
        }

        if (null !== $request->configType) {
            @$query['configType'] = $request->configType;
        }

        if (null !== $request->entityId) {
            @$query['entityId'] = $request->entityId;
        }

        if (null !== $request->useGlobalUid) {
            @$query['useGlobalUid'] = $request->useGlobalUid;
        }

        if (null !== $request->versionId) {
            @$query['versionId'] = $request->versionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetConfigByName',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/configManage/config/getConfigByName',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetConfigByNameResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the configuration information based on the configuration name.
     *
     * @param request - GetConfigByNameRequest
     *
     * @returns GetConfigByNameResponse
     *
     * @param GetConfigByNameRequest $request
     *
     * @return GetConfigByNameResponse
     */
    public function getConfigByName($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getConfigByNameWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the historical chat records of Copilot.
     *
     * @param request - GetCopilotHistoryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCopilotHistoryResponse
     *
     * @param GetCopilotHistoryRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetCopilotHistoryResponse
     */
    public function getCopilotHistoryWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->count) {
            @$body['count'] = $request->count;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetCopilotHistory',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/copilot/get_copilot_history',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCopilotHistoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the historical chat records of Copilot.
     *
     * @param request - GetCopilotHistoryRequest
     *
     * @returns GetCopilotHistoryResponse
     *
     * @param GetCopilotHistoryRequest $request
     *
     * @return GetCopilotHistoryResponse
     */
    public function getCopilotHistory($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCopilotHistoryWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the Copilot session and execution status.
     *
     * @remarks
     * - You can only query sessions of the current user, one session at a time.
     * - Returns session details and execution summaries, but does not return chat content. To query historical messages and events, call ListCopilotSessionMessages.
     * - The status of the session indicates whether it is archived. To determine whether it is being executed, read activeTurn.
     * - lastTurn indicates the most recent execution, which may not have finished. During execution, activeTurn and lastTurn can point to the same execution turn.
     * - An error is returned if the session does not exist, has been deleted, or does not belong to the current user.
     *
     * @param request - GetCopilotSessionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCopilotSessionResponse
     *
     * @param string                   $sessionId
     * @param GetCopilotSessionRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetCopilotSessionResponse
     */
    public function getCopilotSessionWithOptions($sessionId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetCopilotSession',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/copilot/sessions/' . Url::percentEncode($sessionId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCopilotSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the Copilot session and execution status.
     *
     * @remarks
     * - You can only query sessions of the current user, one session at a time.
     * - Returns session details and execution summaries, but does not return chat content. To query historical messages and events, call ListCopilotSessionMessages.
     * - The status of the session indicates whether it is archived. To determine whether it is being executed, read activeTurn.
     * - lastTurn indicates the most recent execution, which may not have finished. During execution, activeTurn and lastTurn can point to the same execution turn.
     * - An error is returned if the session does not exist, has been deleted, or does not belong to the current user.
     *
     * @param request - GetCopilotSessionRequest
     *
     * @returns GetCopilotSessionResponse
     *
     * @param string                   $sessionId
     * @param GetCopilotSessionRequest $request
     *
     * @return GetCopilotSessionResponse
     */
    public function getCopilotSession($sessionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCopilotSessionWithOptions($sessionId, $request, $headers, $runtime);
    }

    /**
     * Queries the hotfixes and compatible packages for CVEs.
     *
     * @remarks
     * Queries published hotfixes in batches by CVE ID. You can filter the results by full kernel version.
     *
     * @param request - GetCveHotfixRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCveHotfixResponse
     *
     * @param GetCveHotfixRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetCveHotfixResponse
     */
    public function getCveHotfixWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->cveIds) {
            @$body['cveIds'] = $request->cveIds;
        }

        if (null !== $request->kernelVersions) {
            @$body['kernelVersions'] = $request->kernelVersions;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetCveHotfix',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/hotfixManager/hotfixes/cve',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCveHotfixResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the hotfixes and compatible packages for CVEs.
     *
     * @remarks
     * Queries published hotfixes in batches by CVE ID. You can filter the results by full kernel version.
     *
     * @param request - GetCveHotfixRequest
     *
     * @returns GetCveHotfixResponse
     *
     * @param GetCveHotfixRequest $request
     *
     * @return GetCveHotfixResponse
     */
    public function getCveHotfix($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCveHotfixWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the diagnostic results.
     *
     * @remarks
     * The diagnostic process is asynchronous. Therefore, when you call this operation, the diagnosis may still be running. You can check the data.status field in the response to determine the status. If data.status is Success, the diagnosis is successful, and you can read the diagnostic results from data.result.
     *
     * @param request - GetDiagnosisResultRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDiagnosisResultResponse
     *
     * @param GetDiagnosisResultRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetDiagnosisResultResponse
     */
    public function getDiagnosisResultWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->taskId) {
            @$query['task_id'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDiagnosisResult',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/diagnosis/get_diagnosis_results',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDiagnosisResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the diagnostic results.
     *
     * @remarks
     * The diagnostic process is asynchronous. Therefore, when you call this operation, the diagnosis may still be running. You can check the data.status field in the response to determine the status. If data.status is Success, the diagnosis is successful, and you can read the diagnostic results from data.result.
     *
     * @param request - GetDiagnosisResultRequest
     *
     * @returns GetDiagnosisResultResponse
     *
     * @param GetDiagnosisResultRequest $request
     *
     * @return GetDiagnosisResultResponse
     */
    public function getDiagnosisResult($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDiagnosisResultWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the list of parameters for a GPU cluster.
     *
     * @remarks
     * After the component is installed for the target ACK cluster:
     * 1. Upon initial management of the cluster, the component is installed on all ECS instances currently in the cluster. If the cluster contains more than 50 nodes, only 50 nodes are processed in the first batch.
     * 2. The operating system console periodically checks the scaling status of the managed cluster. When a new ECS instance is added to the cluster, the console automatically installs the component on the instance without user intervention.
     *
     * @param request - GetGpuClusterArgsOptionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetGpuClusterArgsOptionsResponse
     *
     * @param GetGpuClusterArgsOptionsRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return GetGpuClusterArgsOptionsResponse
     */
    public function getGpuClusterArgsOptionsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->filterType) {
            @$query['filterType'] = $request->filterType;
        }

        if (null !== $request->filterValues) {
            @$query['filterValues'] = $request->filterValues;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetGpuClusterArgsOptions',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/aiTopology/topology/listClusterTopologyOptions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetGpuClusterArgsOptionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of parameters for a GPU cluster.
     *
     * @remarks
     * After the component is installed for the target ACK cluster:
     * 1. Upon initial management of the cluster, the component is installed on all ECS instances currently in the cluster. If the cluster contains more than 50 nodes, only 50 nodes are processed in the first batch.
     * 2. The operating system console periodically checks the scaling status of the managed cluster. When a new ECS instance is added to the cluster, the console automatically installs the component on the instance without user intervention.
     *
     * @param request - GetGpuClusterArgsOptionsRequest
     *
     * @returns GetGpuClusterArgsOptionsResponse
     *
     * @param GetGpuClusterArgsOptionsRequest $request
     *
     * @return GetGpuClusterArgsOptionsResponse
     */
    public function getGpuClusterArgsOptions($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getGpuClusterArgsOptionsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of GPU cluster alerts.
     *
     * @remarks
     * After the component is installed for the target ACK cluster:
     * 1. When the cluster is initially managed, the component is installed on all existing ECS instances in the cluster. If the cluster contains more than 50 nodes, the component is installed on only 50 nodes in the first batch.
     * 2. The operating system console periodically checks the scaling status of the managed cluster. When new ECS instances are added to the cluster, the console automatically installs the component on them without user intervention.
     *
     * @param request - GetGpuClusterListAlarmRecordRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetGpuClusterListAlarmRecordResponse
     *
     * @param GetGpuClusterListAlarmRecordRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return GetGpuClusterListAlarmRecordResponse
     */
    public function getGpuClusterListAlarmRecordWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alarmCluster) {
            @$query['alarmCluster'] = $request->alarmCluster;
        }

        if (null !== $request->alarmExtInfo) {
            @$query['alarmExtInfo'] = $request->alarmExtInfo;
        }

        if (null !== $request->alarmTask) {
            @$query['alarmTask'] = $request->alarmTask;
        }

        if (null !== $request->alarmTime) {
            @$query['alarmTime'] = $request->alarmTime;
        }

        if (null !== $request->alarmType) {
            @$query['alarmType'] = $request->alarmType;
        }

        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetGpuClusterListAlarmRecord',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/aiTopology/topology/listAlarmRecord',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetGpuClusterListAlarmRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of GPU cluster alerts.
     *
     * @remarks
     * After the component is installed for the target ACK cluster:
     * 1. When the cluster is initially managed, the component is installed on all existing ECS instances in the cluster. If the cluster contains more than 50 nodes, the component is installed on only 50 nodes in the first batch.
     * 2. The operating system console periodically checks the scaling status of the managed cluster. When new ECS instances are added to the cluster, the console automatically installs the component on them without user intervention.
     *
     * @param request - GetGpuClusterListAlarmRecordRequest
     *
     * @returns GetGpuClusterListAlarmRecordResponse
     *
     * @param GetGpuClusterListAlarmRecordRequest $request
     *
     * @return GetGpuClusterListAlarmRecordResponse
     */
    public function getGpuClusterListAlarmRecord($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getGpuClusterListAlarmRecordWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the topology of a GPU cluster.
     *
     * @remarks
     * After you install the component for the target ACK cluster:
     * 1. When the cluster is managed for the first time, the component is installed on all existing ECS instances in the cluster. If the cluster has more than 50 nodes, only 50 nodes are installed in the first batch.
     * 2. The operating system console periodically checks the scaling status of the managed cluster. When a new ECS instance is added to the cluster, the operating system console automatically installs the component on the instance without user intervention.
     *
     * @param request - GetGpuClusterTopologyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetGpuClusterTopologyResponse
     *
     * @param GetGpuClusterTopologyRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return GetGpuClusterTopologyResponse
     */
    public function getGpuClusterTopologyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->channelId) {
            @$query['channelId'] = $request->channelId;
        }

        if (null !== $request->clusterId) {
            @$query['clusterId'] = $request->clusterId;
        }

        if (null !== $request->communicationId) {
            @$query['communicationId'] = $request->communicationId;
        }

        if (null !== $request->instanceIdList) {
            @$query['instanceIdList'] = $request->instanceIdList;
        }

        if (null !== $request->podList) {
            @$query['podList'] = $request->podList;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        if (null !== $request->taskIdList) {
            @$query['taskIdList'] = $request->taskIdList;
        }

        if (null !== $request->topoType) {
            @$query['topoType'] = $request->topoType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetGpuClusterTopology',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/aiTopology/topology/clusterTopology',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetGpuClusterTopologyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the topology of a GPU cluster.
     *
     * @remarks
     * After you install the component for the target ACK cluster:
     * 1. When the cluster is managed for the first time, the component is installed on all existing ECS instances in the cluster. If the cluster has more than 50 nodes, only 50 nodes are installed in the first batch.
     * 2. The operating system console periodically checks the scaling status of the managed cluster. When a new ECS instance is added to the cluster, the operating system console automatically installs the component on the instance without user intervention.
     *
     * @param request - GetGpuClusterTopologyRequest
     *
     * @returns GetGpuClusterTopologyResponse
     *
     * @param GetGpuClusterTopologyRequest $request
     *
     * @return GetGpuClusterTopologyResponse
     */
    public function getGpuClusterTopology($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getGpuClusterTopologyWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the proportion of node and Pod health statuses over a specified period.
     *
     * @param request - GetHealthPercentageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetHealthPercentageResponse
     *
     * @param GetHealthPercentageRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetHealthPercentageResponse
     */
    public function getHealthPercentageWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cluster) {
            @$query['cluster'] = $request->cluster;
        }

        if (null !== $request->end) {
            @$query['end'] = $request->end;
        }

        if (null !== $request->instance) {
            @$query['instance'] = $request->instance;
        }

        if (null !== $request->start) {
            @$query['start'] = $request->start;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetHealthPercentage',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/cluster_health/range/health_percentage',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetHealthPercentageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the proportion of node and Pod health statuses over a specified period.
     *
     * @param request - GetHealthPercentageRequest
     *
     * @returns GetHealthPercentageResponse
     *
     * @param GetHealthPercentageRequest $request
     *
     * @return GetHealthPercentageResponse
     */
    public function getHealthPercentage($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getHealthPercentageWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the number of nodes or pods in a cluster.
     *
     * @param request - GetHostCountRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetHostCountResponse
     *
     * @param GetHostCountRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetHostCountResponse
     */
    public function getHostCountWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cluster) {
            @$query['cluster'] = $request->cluster;
        }

        if (null !== $request->end) {
            @$query['end'] = $request->end;
        }

        if (null !== $request->instance) {
            @$query['instance'] = $request->instance;
        }

        if (null !== $request->start) {
            @$query['start'] = $request->start;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetHostCount',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/cluster_health/range/host_count',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetHostCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the number of nodes or pods in a cluster.
     *
     * @param request - GetHostCountRequest
     *
     * @returns GetHostCountResponse
     *
     * @param GetHostCountRequest $request
     *
     * @return GetHostCountResponse
     */
    public function getHostCount($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getHostCountWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of fields for an instance.
     *
     * @param request - GetHotSpotUniqListRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetHotSpotUniqListResponse
     *
     * @param GetHotSpotUniqListRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetHotSpotUniqListResponse
     */
    public function getHotSpotUniqListWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->begEnd) {
            @$body['beg_end'] = $request->begEnd;
        }

        if (null !== $request->begStart) {
            @$body['beg_start'] = $request->begStart;
        }

        if (null !== $request->instance) {
            @$body['instance'] = $request->instance;
        }

        if (null !== $request->pid) {
            @$body['pid'] = $request->pid;
        }

        if (null !== $request->table) {
            @$body['table'] = $request->table;
        }

        if (null !== $request->uniq) {
            @$body['uniq'] = $request->uniq;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetHotSpotUniqList',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/livetrace_proxy/hotspot_uniq_list',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetHotSpotUniqListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of fields for an instance.
     *
     * @param request - GetHotSpotUniqListRequest
     *
     * @returns GetHotSpotUniqListResponse
     *
     * @param GetHotSpotUniqListRequest $request
     *
     * @return GetHotSpotUniqListResponse
     */
    public function getHotSpotUniqList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getHotSpotUniqListWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the status of an asynchronous CVE hotfix task.
     *
     * @remarks
     * The hotfix task process is asynchronous. When you call this operation, the task may still be running. You can check the `data.status` field in the response to determine the task status. If `data.status` is `Success`, the task succeeded, and you can obtain the task result from the `data.result` field.
     *
     * @param request - GetHotfixTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetHotfixTaskResponse
     *
     * @param GetHotfixTaskRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetHotfixTaskResponse
     */
    public function getHotfixTaskWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->taskId) {
            @$query['taskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetHotfixTask',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/hotfix_manager/task/get',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetHotfixTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status of an asynchronous CVE hotfix task.
     *
     * @remarks
     * The hotfix task process is asynchronous. When you call this operation, the task may still be running. You can check the `data.status` field in the response to determine the task status. If `data.status` is `Success`, the task succeeded, and you can obtain the task result from the `data.result` field.
     *
     * @param request - GetHotfixTaskRequest
     *
     * @returns GetHotfixTaskResponse
     *
     * @param GetHotfixTaskRequest $request
     *
     * @return GetHotfixTaskResponse
     */
    public function getHotfixTask($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getHotfixTaskWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves hotspot analysis results.
     *
     * @param request - GetHotspotAnalysisRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetHotspotAnalysisResponse
     *
     * @param GetHotspotAnalysisRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetHotspotAnalysisResponse
     */
    public function getHotspotAnalysisWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->appType) {
            @$body['appType'] = $request->appType;
        }

        if (null !== $request->begEnd) {
            @$body['beg_end'] = $request->begEnd;
        }

        if (null !== $request->begStart) {
            @$body['beg_start'] = $request->begStart;
        }

        if (null !== $request->instance) {
            @$body['instance'] = $request->instance;
        }

        if (null !== $request->pid) {
            @$body['pid'] = $request->pid;
        }

        if (null !== $request->table) {
            @$body['table'] = $request->table;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetHotspotAnalysis',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/proxy/post/livetrace_hotspot_analysis',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetHotspotAnalysisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves hotspot analysis results.
     *
     * @param request - GetHotspotAnalysisRequest
     *
     * @returns GetHotspotAnalysisResponse
     *
     * @param GetHotspotAnalysisRequest $request
     *
     * @return GetHotspotAnalysisResponse
     */
    public function getHotspotAnalysis($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getHotspotAnalysisWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the hot spot comparison tracking results.
     *
     * @param request - GetHotspotCompareRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetHotspotCompareResponse
     *
     * @param GetHotspotCompareRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetHotspotCompareResponse
     */
    public function getHotspotCompareWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->beg1End) {
            @$body['beg1_end'] = $request->beg1End;
        }

        if (null !== $request->beg1Start) {
            @$body['beg1_start'] = $request->beg1Start;
        }

        if (null !== $request->beg2End) {
            @$body['beg2_end'] = $request->beg2End;
        }

        if (null !== $request->beg2Start) {
            @$body['beg2_start'] = $request->beg2Start;
        }

        if (null !== $request->hotType) {
            @$body['hot_type'] = $request->hotType;
        }

        if (null !== $request->instance1) {
            @$body['instance1'] = $request->instance1;
        }

        if (null !== $request->instance2) {
            @$body['instance2'] = $request->instance2;
        }

        if (null !== $request->pid1) {
            @$body['pid1'] = $request->pid1;
        }

        if (null !== $request->pid2) {
            @$body['pid2'] = $request->pid2;
        }

        if (null !== $request->table) {
            @$body['table'] = $request->table;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetHotspotCompare',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/proxy/post/livetrace_hotspot_compare',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetHotspotCompareResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the hot spot comparison tracking results.
     *
     * @param request - GetHotspotCompareRequest
     *
     * @returns GetHotspotCompareResponse
     *
     * @param GetHotspotCompareRequest $request
     *
     * @return GetHotspotCompareResponse
     */
    public function getHotspotCompare($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getHotspotCompareWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of hot spot instances.
     *
     * @param request - GetHotspotInstanceListRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetHotspotInstanceListResponse
     *
     * @param GetHotspotInstanceListRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GetHotspotInstanceListResponse
     */
    public function getHotspotInstanceListWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->begEnd) {
            @$body['beg_end'] = $request->begEnd;
        }

        if (null !== $request->begStart) {
            @$body['beg_start'] = $request->begStart;
        }

        if (null !== $request->table) {
            @$body['table'] = $request->table;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetHotspotInstanceList',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/proxy/post/livetrace_hotspot_instance_list',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetHotspotInstanceListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of hot spot instances.
     *
     * @param request - GetHotspotInstanceListRequest
     *
     * @returns GetHotspotInstanceListResponse
     *
     * @param GetHotspotInstanceListRequest $request
     *
     * @return GetHotspotInstanceListResponse
     */
    public function getHotspotInstanceList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getHotspotInstanceListWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the list of PIDs for an instance.
     *
     * @param request - GetHotspotPidListRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetHotspotPidListResponse
     *
     * @param GetHotspotPidListRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetHotspotPidListResponse
     */
    public function getHotspotPidListWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->begEnd) {
            @$body['beg_end'] = $request->begEnd;
        }

        if (null !== $request->begStart) {
            @$body['beg_start'] = $request->begStart;
        }

        if (null !== $request->instance) {
            @$body['instance'] = $request->instance;
        }

        if (null !== $request->table) {
            @$body['table'] = $request->table;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetHotspotPidList',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/proxy/post/livetrace_hotspot_pid_list',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetHotspotPidListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of PIDs for an instance.
     *
     * @param request - GetHotspotPidListRequest
     *
     * @returns GetHotspotPidListResponse
     *
     * @param GetHotspotPidListRequest $request
     *
     * @return GetHotspotPidListResponse
     */
    public function getHotspotPidList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getHotspotPidListWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves hot spot tracking results.
     *
     * @param request - GetHotspotTrackingRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetHotspotTrackingResponse
     *
     * @param GetHotspotTrackingRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetHotspotTrackingResponse
     */
    public function getHotspotTrackingWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->begEnd) {
            @$body['beg_end'] = $request->begEnd;
        }

        if (null !== $request->begStart) {
            @$body['beg_start'] = $request->begStart;
        }

        if (null !== $request->hotType) {
            @$body['hot_type'] = $request->hotType;
        }

        if (null !== $request->instance) {
            @$body['instance'] = $request->instance;
        }

        if (null !== $request->pid) {
            @$body['pid'] = $request->pid;
        }

        if (null !== $request->table) {
            @$body['table'] = $request->table;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetHotspotTracking',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/proxy/post/livetrace_hotspot_tracking',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetHotspotTrackingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves hot spot tracking results.
     *
     * @param request - GetHotspotTrackingRequest
     *
     * @returns GetHotspotTrackingResponse
     *
     * @param GetHotspotTrackingRequest $request
     *
     * @return GetHotspotTrackingResponse
     */
    public function getHotspotTracking($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getHotspotTrackingWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the SysOM inspection report.
     *
     * @param request - GetInspectionReportRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetInspectionReportResponse
     *
     * @param GetInspectionReportRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetInspectionReportResponse
     */
    public function getInspectionReportWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->reportId) {
            @$query['reportId'] = $request->reportId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetInspectionReport',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/inspection/getInspectionReport',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetInspectionReportResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the SysOM inspection report.
     *
     * @param request - GetInspectionReportRequest
     *
     * @returns GetInspectionReportResponse
     *
     * @param GetInspectionReportRequest $request
     *
     * @return GetInspectionReportResponse
     */
    public function getInspectionReport($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getInspectionReportWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the real-time health score of a cluster or node.
     *
     * @param request - GetInstantScoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetInstantScoreResponse
     *
     * @param GetInstantScoreRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetInstantScoreResponse
     */
    public function getInstantScoreWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cluster) {
            @$query['cluster'] = $request->cluster;
        }

        if (null !== $request->instance) {
            @$query['instance'] = $request->instance;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetInstantScore',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/cluster_health/instant/score',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetInstantScoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the real-time health score of a cluster or node.
     *
     * @param request - GetInstantScoreRequest
     *
     * @returns GetInstantScoreResponse
     *
     * @param GetInstantScoreRequest $request
     *
     * @return GetInstantScoreResponse
     */
    public function getInstantScore($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getInstantScoreWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of GPU clusters.
     *
     * @remarks
     * After you install the component for the target ACK cluster:
     * 1. When the cluster is managed for the first time, the component is installed on all existing ECS instances in the cluster. If the cluster has more than 50 nodes, the component is installed on only 50 nodes in the first batch.
     * 2. The operating system console periodically checks the scaling status of the managed cluster. If a new ECS instance is added to the cluster, the operating system console automatically installs the component on the instance without user intervention.
     *
     * @param request - GetListGpuClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetListGpuClusterResponse
     *
     * @param GetListGpuClusterRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetListGpuClusterResponse
     */
    public function getListGpuClusterWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->timeRegion) {
            @$query['timeRegion'] = $request->timeRegion;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetListGpuCluster',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/aiTopology/topology/listCluster',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetListGpuClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of GPU clusters.
     *
     * @remarks
     * After you install the component for the target ACK cluster:
     * 1. When the cluster is managed for the first time, the component is installed on all existing ECS instances in the cluster. If the cluster has more than 50 nodes, the component is installed on only 50 nodes in the first batch.
     * 2. The operating system console periodically checks the scaling status of the managed cluster. If a new ECS instance is added to the cluster, the operating system console automatically installs the component on the instance without user intervention.
     *
     * @param request - GetListGpuClusterRequest
     *
     * @returns GetListGpuClusterResponse
     *
     * @param GetListGpuClusterRequest $request
     *
     * @return GetListGpuClusterResponse
     */
    public function getListGpuCluster($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getListGpuClusterWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of AI Infra analysis records.
     *
     * @remarks
     * After you install the component for the target ACK cluster:
     * 1. When the cluster is managed for the first time, the component is installed on all existing ECS instances in the cluster. If the cluster has more than 50 nodes, the component is installed on only 50 nodes in the first batch.
     * 2. The operating system console periodically checks the scaling status of the managed cluster. If a new ECS instance is added to the cluster, the console automatically installs the component on the instance without user intervention.
     *
     * @param request - GetListRecordRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetListRecordResponse
     *
     * @param GetListRecordRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetListRecordResponse
     */
    public function getListRecordWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->analysisId) {
            @$query['analysisId'] = $request->analysisId;
        }

        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->customId) {
            @$query['customId'] = $request->customId;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetListRecord',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/app_observ/aiAnalysis/list_record',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetListRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of AI Infra analysis records.
     *
     * @remarks
     * After you install the component for the target ACK cluster:
     * 1. When the cluster is managed for the first time, the component is installed on all existing ECS instances in the cluster. If the cluster has more than 50 nodes, the component is installed on only 50 nodes in the first batch.
     * 2. The operating system console periodically checks the scaling status of the managed cluster. If a new ECS instance is added to the cluster, the console automatically installs the component on the instance without user intervention.
     *
     * @param request - GetListRecordRequest
     *
     * @returns GetListRecordResponse
     *
     * @param GetListRecordRequest $request
     *
     * @return GetListRecordResponse
     */
    public function getListRecord($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getListRecordWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the proportion of node or pod anomalies in a cluster within a specified time range.
     *
     * @param request - GetProblemPercentageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetProblemPercentageResponse
     *
     * @param GetProblemPercentageRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return GetProblemPercentageResponse
     */
    public function getProblemPercentageWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cluster) {
            @$query['cluster'] = $request->cluster;
        }

        if (null !== $request->end) {
            @$query['end'] = $request->end;
        }

        if (null !== $request->instance) {
            @$query['instance'] = $request->instance;
        }

        if (null !== $request->start) {
            @$query['start'] = $request->start;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetProblemPercentage',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/cluster_health/range/problem_percentage',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetProblemPercentageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the proportion of node or pod anomalies in a cluster within a specified time range.
     *
     * @param request - GetProblemPercentageRequest
     *
     * @returns GetProblemPercentageResponse
     *
     * @param GetProblemPercentageRequest $request
     *
     * @return GetProblemPercentageResponse
     */
    public function getProblemPercentage($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getProblemPercentageWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the health score trend.
     *
     * @param request - GetRangeScoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRangeScoreResponse
     *
     * @param GetRangeScoreRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetRangeScoreResponse
     */
    public function getRangeScoreWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cluster) {
            @$query['cluster'] = $request->cluster;
        }

        if (null !== $request->end) {
            @$query['end'] = $request->end;
        }

        if (null !== $request->instance) {
            @$query['instance'] = $request->instance;
        }

        if (null !== $request->start) {
            @$query['start'] = $request->start;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetRangeScore',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/cluster_health/range/score',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRangeScoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the health score trend.
     *
     * @param request - GetRangeScoreRequest
     *
     * @returns GetRangeScoreResponse
     *
     * @param GetRangeScoreRequest $request
     *
     * @return GetRangeScoreResponse
     */
    public function getRangeScore($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRangeScoreWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the real-time resource usage of a cluster or node.
     *
     * @param request - GetResourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetResourcesResponse
     *
     * @param GetResourcesRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetResourcesResponse
     */
    public function getResourcesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cluster) {
            @$query['cluster'] = $request->cluster;
        }

        if (null !== $request->instance) {
            @$query['instance'] = $request->instance;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetResources',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/cluster_health/instant/resource',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the real-time resource usage of a cluster or node.
     *
     * @param request - GetResourcesRequest
     *
     * @returns GetResourcesResponse
     *
     * @param GetResourcesRequest $request
     *
     * @return GetResourcesResponse
     */
    public function getResources($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getResourcesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the configuration of feature modules.
     *
     * @remarks
     * This operation retrieves the service configuration status.
     *
     * @param tmpReq - GetServiceFuncStatusRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetServiceFuncStatusResponse
     *
     * @param GetServiceFuncStatusRequest $tmpReq
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return GetServiceFuncStatusResponse
     */
    public function getServiceFuncStatusWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GetServiceFuncStatusShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->params) {
            $request->paramsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->params, 'params', 'json');
        }

        $query = [];
        if (null !== $request->channel) {
            @$query['channel'] = $request->channel;
        }

        if (null !== $request->paramsShrink) {
            @$query['params'] = $request->paramsShrink;
        }

        if (null !== $request->serviceName) {
            @$query['service_name'] = $request->serviceName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetServiceFuncStatus',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/func-switch/get-service-func-status',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetServiceFuncStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the configuration of feature modules.
     *
     * @remarks
     * This operation retrieves the service configuration status.
     *
     * @param request - GetServiceFuncStatusRequest
     *
     * @returns GetServiceFuncStatusResponse
     *
     * @param GetServiceFuncStatusRequest $request
     *
     * @return GetServiceFuncStatusResponse
     */
    public function getServiceFuncStatus($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getServiceFuncStatusWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the execution status and diagnostic results of a task based on the task ID.
     *
     * @param request - GetVmcoreDiagnosisTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetVmcoreDiagnosisTaskResponse
     *
     * @param GetVmcoreDiagnosisTaskRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GetVmcoreDiagnosisTaskResponse
     */
    public function getVmcoreDiagnosisTaskWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->taskId) {
            @$query['taskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetVmcoreDiagnosisTask',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/crashAgent/diagnosis/queryTask',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetVmcoreDiagnosisTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the execution status and diagnostic results of a task based on the task ID.
     *
     * @param request - GetVmcoreDiagnosisTaskRequest
     *
     * @returns GetVmcoreDiagnosisTaskResponse
     *
     * @param GetVmcoreDiagnosisTaskRequest $request
     *
     * @return GetVmcoreDiagnosisTaskResponse
     */
    public function getVmcoreDiagnosisTask($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getVmcoreDiagnosisTaskWithOptions($request, $headers, $runtime);
    }

    /**
     * Initializes SysOM to ensure that the service-linked role exists.
     *
     * @remarks
     * Some SysOM API operations require role assumption based on the `AliyunServiceRoleForSysom` service-linked role. Therefore, you must call this operation to perform initialization and ensure that the service-linked role is created before you use SysOM features.
     * - `check_only`: If this parameter is set to true, the operation only checks whether the service-linked role exists and does not create it. If this parameter is set to false or left empty, the operation performs automatic creation of the service-linked role if it does not exist.
     * >
     * > Note: When you initialize the role by calling the API operation, you are deemed to have agreed to the user agreement of the operating system console by default. For more information, refer to [Operating system console overview](https://www.alibabacloud.com/help/en/alinux/product-overview/os-console-overview) and [Alibaba Cloud service trial terms](https://terms.aliyun.com/legal-agreement/terms/suit_bu1_ali_cloud/suit_bu1_ali_cloud202001091714_51956.html).
     *
     * @param request - InitialSysomRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InitialSysomResponse
     *
     * @param InitialSysomRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return InitialSysomResponse
     */
    public function initialSysomWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->checkOnly) {
            @$body['check_only'] = $request->checkOnly;
        }

        if (null !== $request->source) {
            @$body['source'] = $request->source;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'InitialSysom',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/initial',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return InitialSysomResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initializes SysOM to ensure that the service-linked role exists.
     *
     * @remarks
     * Some SysOM API operations require role assumption based on the `AliyunServiceRoleForSysom` service-linked role. Therefore, you must call this operation to perform initialization and ensure that the service-linked role is created before you use SysOM features.
     * - `check_only`: If this parameter is set to true, the operation only checks whether the service-linked role exists and does not create it. If this parameter is set to false or left empty, the operation performs automatic creation of the service-linked role if it does not exist.
     * >
     * > Note: When you initialize the role by calling the API operation, you are deemed to have agreed to the user agreement of the operating system console by default. For more information, refer to [Operating system console overview](https://www.alibabacloud.com/help/en/alinux/product-overview/os-console-overview) and [Alibaba Cloud service trial terms](https://terms.aliyun.com/legal-agreement/terms/suit_bu1_ali_cloud/suit_bu1_ali_cloud202001091714_51956.html).
     *
     * @param request - InitialSysomRequest
     *
     * @returns InitialSysomResponse
     *
     * @param InitialSysomRequest $request
     *
     * @return InitialSysomResponse
     */
    public function initialSysom($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->initialSysomWithOptions($request, $headers, $runtime);
    }

    /**
     * Installs an agent on specified instances.
     *
     * @remarks
     * Calling this API operation to install an agent is asynchronous. After you call this operation, a task_id is returned. You can use this ID to call the GetAgentTask operation to query the execution status of the task.
     *
     * @param request - InstallAgentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InstallAgentResponse
     *
     * @param InstallAgentRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return InstallAgentResponse
     */
    public function installAgentWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentId) {
            @$body['agent_id'] = $request->agentId;
        }

        if (null !== $request->agentVersion) {
            @$body['agent_version'] = $request->agentVersion;
        }

        if (null !== $request->installType) {
            @$body['install_type'] = $request->installType;
        }

        if (null !== $request->instances) {
            @$body['instances'] = $request->instances;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'InstallAgent',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/install_agent',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return InstallAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Installs an agent on specified instances.
     *
     * @remarks
     * Calling this API operation to install an agent is asynchronous. After you call this operation, a task_id is returned. You can use this ID to call the GetAgentTask operation to query the execution status of the task.
     *
     * @param request - InstallAgentRequest
     *
     * @returns InstallAgentResponse
     *
     * @param InstallAgentRequest $request
     *
     * @return InstallAgentResponse
     */
    public function installAgent($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->installAgentWithOptions($request, $headers, $runtime);
    }

    /**
     * Installs a component for a cluster.
     *
     * @remarks
     * After you install a component for a target ACK cluster:
     * 1. When the cluster is managed for the first time, the component is installed on all existing ECS instances in the cluster. If the cluster has more than 50 nodes, the component is installed on only 50 nodes in the first batch.
     * 2. The operating system console periodically checks the scaling status of the managed cluster. When a new ECS instance is added to the cluster, the operating system console automatically installs the component on the instance without user intervention.
     *
     * @param request - InstallAgentForClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InstallAgentForClusterResponse
     *
     * @param InstallAgentForClusterRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return InstallAgentForClusterResponse
     */
    public function installAgentForClusterWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentId) {
            @$body['agent_id'] = $request->agentId;
        }

        if (null !== $request->agentVersion) {
            @$body['agent_version'] = $request->agentVersion;
        }

        if (null !== $request->clusterId) {
            @$body['cluster_id'] = $request->clusterId;
        }

        if (null !== $request->configId) {
            @$body['config_id'] = $request->configId;
        }

        if (null !== $request->grayscaleConfig) {
            @$body['grayscale_config'] = $request->grayscaleConfig;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'InstallAgentForCluster',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/install_agent_by_cluster',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return InstallAgentForClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Installs a component for a cluster.
     *
     * @remarks
     * After you install a component for a target ACK cluster:
     * 1. When the cluster is managed for the first time, the component is installed on all existing ECS instances in the cluster. If the cluster has more than 50 nodes, the component is installed on only 50 nodes in the first batch.
     * 2. The operating system console periodically checks the scaling status of the managed cluster. When a new ECS instance is added to the cluster, the operating system console automatically installs the component on the instance without user intervention.
     *
     * @param request - InstallAgentForClusterRequest
     *
     * @returns InstallAgentForClusterResponse
     *
     * @param InstallAgentForClusterRequest $request
     *
     * @return InstallAgentForClusterResponse
     */
    public function installAgentForCluster($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->installAgentForClusterWithOptions($request, $headers, $runtime);
    }

    /**
     * Installs an agent on a specified instance.
     *
     * @remarks
     * Installs an agent asynchronously. After the operation is called, a task ID is returned. You can use this ID to call the GetAgentTask operation to query the execution status of the task.
     *
     * @param request - InstallAgentWithTypeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InstallAgentWithTypeResponse
     *
     * @param InstallAgentWithTypeRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return InstallAgentWithTypeResponse
     */
    public function installAgentWithTypeWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->tag) {
            @$body['Tag'] = $request->tag;
        }

        if (null !== $request->agentId) {
            @$body['agentId'] = $request->agentId;
        }

        if (null !== $request->agentVersion) {
            @$body['agentVersion'] = $request->agentVersion;
        }

        if (null !== $request->configId) {
            @$body['configId'] = $request->configId;
        }

        if (null !== $request->instanceType) {
            @$body['instanceType'] = $request->instanceType;
        }

        if (null !== $request->instances) {
            @$body['instances'] = $request->instances;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'InstallAgentWithType',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/installAgent',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return InstallAgentWithTypeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Installs an agent on a specified instance.
     *
     * @remarks
     * Installs an agent asynchronously. After the operation is called, a task ID is returned. You can use this ID to call the GetAgentTask operation to query the execution status of the task.
     *
     * @param request - InstallAgentWithTypeRequest
     *
     * @returns InstallAgentWithTypeResponse
     *
     * @param InstallAgentWithTypeRequest $request
     *
     * @return InstallAgentWithTypeResponse
     */
    public function installAgentWithType($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->installAgentWithTypeWithOptions($request, $headers, $runtime);
    }

    /**
     * Installs CVE hotfixes asynchronously on specified instances.
     *
     * @remarks
     * The call to this API operation to install the agent is asynchronous. After the call, a task_id is returned. You can use this ID to call the GetHotfixTask operation to query the execution status of the task.
     *
     * @param request - InstallHotfixRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InstallHotfixResponse
     *
     * @param InstallHotfixRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return InstallHotfixResponse
     */
    public function installHotfixWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->cveId) {
            @$body['cveId'] = $request->cveId;
        }

        if (null !== $request->instances) {
            @$body['instances'] = $request->instances;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'InstallHotfix',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/hotfix_manager/hotfix/install',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return InstallHotfixResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Installs CVE hotfixes asynchronously on specified instances.
     *
     * @remarks
     * The call to this API operation to install the agent is asynchronous. After the call, a task_id is returned. You can use this ID to call the GetHotfixTask operation to query the execution status of the task.
     *
     * @param request - InstallHotfixRequest
     *
     * @returns InstallHotfixResponse
     *
     * @param InstallHotfixRequest $request
     *
     * @return InstallHotfixResponse
     */
    public function installHotfix($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->installHotfixWithOptions($request, $headers, $runtime);
    }

    /**
     * Initiates diagnostics for exception items.
     *
     * @param request - InvokeAnomalyDiagnosisRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InvokeAnomalyDiagnosisResponse
     *
     * @param InvokeAnomalyDiagnosisRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return InvokeAnomalyDiagnosisResponse
     */
    public function invokeAnomalyDiagnosisWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->uuid) {
            @$query['uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'InvokeAnomalyDiagnosis',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/cluster_health/diagnosis/invoke_anomaly_diagnose',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return InvokeAnomalyDiagnosisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initiates diagnostics for exception items.
     *
     * @param request - InvokeAnomalyDiagnosisRequest
     *
     * @returns InvokeAnomalyDiagnosisResponse
     *
     * @param InvokeAnomalyDiagnosisRequest $request
     *
     * @return InvokeAnomalyDiagnosisResponse
     */
    public function invokeAnomalyDiagnosis($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->invokeAnomalyDiagnosisWithOptions($request, $headers, $runtime);
    }

    /**
     * Initiates a diagnosis.
     *
     * @remarks
     * The following requirements apply to diagnosing a target ECS instance:
     * - The target ECS instance must be in the Running state.
     * - Cloud Assistant must be installed on the target ECS instance. If it is not installed, refer to [Install the Cloud Assistant Agent](https://www.alibabacloud.com/help/en/ecs/user-guide/install-the-cloud-assistant-agent) to install it.
     * - You must call the AuthDiagnosis operation to authorize SysOM to diagnose the target ECS instance. If authorization is not granted, this operation directly fails.
     * - This operation depends on the SysOM service-linked role (AliyunServiceRoleForSysom) being created. This operation does not automatically create the service-linked role. If the role does not exist, you must first call AuthDiagnosis to grant authorization, which creates the service-linked role.
     *
     * @param request - InvokeDiagnosisRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InvokeDiagnosisResponse
     *
     * @param InvokeDiagnosisRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return InvokeDiagnosisResponse
     */
    public function invokeDiagnosisWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->channel) {
            @$body['channel'] = $request->channel;
        }

        if (null !== $request->params) {
            @$body['params'] = $request->params;
        }

        if (null !== $request->serviceName) {
            @$body['service_name'] = $request->serviceName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'InvokeDiagnosis',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/diagnosis/invoke_diagnosis',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return InvokeDiagnosisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initiates a diagnosis.
     *
     * @remarks
     * The following requirements apply to diagnosing a target ECS instance:
     * - The target ECS instance must be in the Running state.
     * - Cloud Assistant must be installed on the target ECS instance. If it is not installed, refer to [Install the Cloud Assistant Agent](https://www.alibabacloud.com/help/en/ecs/user-guide/install-the-cloud-assistant-agent) to install it.
     * - You must call the AuthDiagnosis operation to authorize SysOM to diagnose the target ECS instance. If authorization is not granted, this operation directly fails.
     * - This operation depends on the SysOM service-linked role (AliyunServiceRoleForSysom) being created. This operation does not automatically create the service-linked role. If the role does not exist, you must first call AuthDiagnosis to grant authorization, which creates the service-linked role.
     *
     * @param request - InvokeDiagnosisRequest
     *
     * @returns InvokeDiagnosisResponse
     *
     * @param InvokeDiagnosisRequest $request
     *
     * @return InvokeDiagnosisResponse
     */
    public function invokeDiagnosis($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->invokeDiagnosisWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the anomaly event information of a cluster, node, or Pod within a specified time period.
     *
     * @param request - ListAbnormalyEventsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAbnormalyEventsResponse
     *
     * @param ListAbnormalyEventsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListAbnormalyEventsResponse
     */
    public function listAbnormalyEventsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cluster) {
            @$query['cluster'] = $request->cluster;
        }

        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->end) {
            @$query['end'] = $request->end;
        }

        if (null !== $request->event) {
            @$query['event'] = $request->event;
        }

        if (null !== $request->instance) {
            @$query['instance'] = $request->instance;
        }

        if (null !== $request->level) {
            @$query['level'] = $request->level;
        }

        if (null !== $request->namespace) {
            @$query['namespace'] = $request->namespace;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->pod) {
            @$query['pod'] = $request->pod;
        }

        if (null !== $request->showPod) {
            @$query['showPod'] = $request->showPod;
        }

        if (null !== $request->start) {
            @$query['start'] = $request->start;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAbnormalyEvents',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/cluster_health/range/abnormaly_events',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAbnormalyEventsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the anomaly event information of a cluster, node, or Pod within a specified time period.
     *
     * @param request - ListAbnormalyEventsRequest
     *
     * @returns ListAbnormalyEventsResponse
     *
     * @param ListAbnormalyEventsRequest $request
     *
     * @return ListAbnormalyEventsResponse
     */
    public function listAbnormalyEvents($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAbnormalyEventsWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists the installation records of agents.
     *
     * @param request - ListAgentInstallRecordsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAgentInstallRecordsResponse
     *
     * @param ListAgentInstallRecordsRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ListAgentInstallRecordsResponse
     */
    public function listAgentInstallRecordsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->instanceId) {
            @$query['instance_id'] = $request->instanceId;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->pluginId) {
            @$query['plugin_id'] = $request->pluginId;
        }

        if (null !== $request->pluginVersion) {
            @$query['plugin_version'] = $request->pluginVersion;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAgentInstallRecords',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/list_agent_install_list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAgentInstallRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the installation records of agents.
     *
     * @param request - ListAgentInstallRecordsRequest
     *
     * @returns ListAgentInstallRecordsResponse
     *
     * @param ListAgentInstallRecordsRequest $request
     *
     * @return ListAgentInstallRecordsResponse
     */
    public function listAgentInstallRecords($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAgentInstallRecordsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of agents.
     *
     * @param request - ListAgentsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAgentsResponse
     *
     * @param ListAgentsRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return ListAgentsResponse
     */
    public function listAgentsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAgents',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/list_agents',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAgentsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of agents.
     *
     * @param request - ListAgentsRequest
     *
     * @returns ListAgentsResponse
     *
     * @param ListAgentsRequest $request
     *
     * @return ListAgentsResponse
     */
    public function listAgents($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAgentsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries a list of diagnostic tasks.
     *
     * @remarks
     * This operation retrieves a list of regions where the current user has machines managed by SysOM. If a user has ECS instances in a region but they are not managed by SysOM, the region will not appear in the API response.
     *
     * @param request - ListAifgJobsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAifgJobsResponse
     *
     * @param ListAifgJobsRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListAifgJobsResponse
     */
    public function listAifgJobsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->serviceName) {
            @$query['serviceName'] = $request->serviceName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAifgJobs',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/aifg/listAifgJobs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAifgJobsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of diagnostic tasks.
     *
     * @remarks
     * This operation retrieves a list of regions where the current user has machines managed by SysOM. If a user has ECS instances in a region but they are not managed by SysOM, the region will not appear in the API response.
     *
     * @param request - ListAifgJobsRequest
     *
     * @returns ListAifgJobsResponse
     *
     * @param ListAifgJobsRequest $request
     *
     * @return ListAifgJobsResponse
     */
    public function listAifgJobs($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAifgJobsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the list of alert contacts.
     *
     * @param request - ListAlertDestinationsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertDestinationsResponse
     *
     * @param ListAlertDestinationsRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListAlertDestinationsResponse
     */
    public function listAlertDestinationsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAlertDestinations',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/alertPusher/alert/listDestinations',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAlertDestinationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of alert contacts.
     *
     * @param request - ListAlertDestinationsRequest
     *
     * @returns ListAlertDestinationsResponse
     *
     * @param ListAlertDestinationsRequest $request
     *
     * @return ListAlertDestinationsResponse
     */
    public function listAlertDestinations($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAlertDestinationsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves all alert metrics.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertItemsResponse
     *
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ListAlertItemsResponse
     */
    public function listAlertItemsWithOptions($headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListAlertItems',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/alertPusher/alert/listItems',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAlertItemsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves all alert metrics.
     *
     * @returns ListAlertItemsResponse
     *
     * @return ListAlertItemsResponse
     */
    public function listAlertItems()
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAlertItemsWithOptions($headers, $runtime);
    }

    /**
     * Retrieves all alert notification policies for the user.
     *
     * @param request - ListAlertStrategiesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertStrategiesResponse
     *
     * @param ListAlertStrategiesRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListAlertStrategiesResponse
     */
    public function listAlertStrategiesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAlertStrategies',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/alertPusher/alert/listStrategies',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAlertStrategiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves all alert notification policies for the user.
     *
     * @param request - ListAlertStrategiesRequest
     *
     * @returns ListAlertStrategiesResponse
     *
     * @param ListAlertStrategiesRequest $request
     *
     * @return ListAlertStrategiesResponse
     */
    public function listAlertStrategies($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAlertStrategiesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of managed and unmanaged instances along with their details.
     *
     * @param request - ListAllInstancesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAllInstancesResponse
     *
     * @param ListAllInstancesRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListAllInstancesResponse
     */
    public function listAllInstancesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->filters) {
            @$query['filters'] = $request->filters;
        }

        if (null !== $request->instanceType) {
            @$query['instanceType'] = $request->instanceType;
        }

        if (null !== $request->managedType) {
            @$query['managedType'] = $request->managedType;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->pluginId) {
            @$query['pluginId'] = $request->pluginId;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAllInstances',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/instance/listAllInstances',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAllInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of managed and unmanaged instances along with their details.
     *
     * @param request - ListAllInstancesRequest
     *
     * @returns ListAllInstancesResponse
     *
     * @param ListAllInstancesRequest $request
     *
     * @return ListAllInstancesResponse
     */
    public function listAllInstances($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAllInstancesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the installation records of cluster components.
     *
     * @param request - ListClusterAgentInstallRecordsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListClusterAgentInstallRecordsResponse
     *
     * @param ListClusterAgentInstallRecordsRequest $request
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return ListClusterAgentInstallRecordsResponse
     */
    public function listClusterAgentInstallRecordsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentConfigId) {
            @$query['agent_config_id'] = $request->agentConfigId;
        }

        if (null !== $request->clusterId) {
            @$query['cluster_id'] = $request->clusterId;
        }

        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->pluginId) {
            @$query['plugin_id'] = $request->pluginId;
        }

        if (null !== $request->pluginVersion) {
            @$query['plugin_version'] = $request->pluginVersion;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListClusterAgentInstallRecords',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/list_cluster_agent_install_list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListClusterAgentInstallRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the installation records of cluster components.
     *
     * @param request - ListClusterAgentInstallRecordsRequest
     *
     * @returns ListClusterAgentInstallRecordsResponse
     *
     * @param ListClusterAgentInstallRecordsRequest $request
     *
     * @return ListClusterAgentInstallRecordsResponse
     */
    public function listClusterAgentInstallRecords($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listClusterAgentInstallRecordsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries all managed clusters of the current user.
     *
     * @param request - ListClustersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListClustersResponse
     *
     * @param ListClustersRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListClustersResponse
     */
    public function listClustersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clusterId) {
            @$query['cluster_id'] = $request->clusterId;
        }

        if (null !== $request->clusterStatus) {
            @$query['cluster_status'] = $request->clusterStatus;
        }

        if (null !== $request->clusterType) {
            @$query['cluster_type'] = $request->clusterType;
        }

        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->id) {
            @$query['id'] = $request->id;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListClusters',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/cluster/list_clusters',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListClustersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries all managed clusters of the current user.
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
        $headers = [];

        return $this->listClustersWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paging query for the persisted historical messages and events in a specified session.
     *
     * @remarks
     * - Only sessions of the current user are supported.
     * - The history is returned in chronological order of events. A record may be a user message, text chunk, thought, or an event to invoke a tool, and does not necessarily correspond to a complete chat message.
     *
     * @param request - ListCopilotSessionMessagesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCopilotSessionMessagesResponse
     *
     * @param ListCopilotSessionMessagesRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return ListCopilotSessionMessagesResponse
     */
    public function listCopilotSessionMessagesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentId) {
            @$query['agentId'] = $request->agentId;
        }

        if (null !== $request->limit) {
            @$query['limit'] = $request->limit;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->sessionId) {
            @$query['sessionId'] = $request->sessionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCopilotSessionMessages',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/copilot/session-messages',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListCopilotSessionMessagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query for the persisted historical messages and events in a specified session.
     *
     * @remarks
     * - Only sessions of the current user are supported.
     * - The history is returned in chronological order of events. A record may be a user message, text chunk, thought, or an event to invoke a tool, and does not necessarily correspond to a complete chat message.
     *
     * @param request - ListCopilotSessionMessagesRequest
     *
     * @returns ListCopilotSessionMessagesResponse
     *
     * @param ListCopilotSessionMessagesRequest $request
     *
     * @return ListCopilotSessionMessagesResponse
     */
    public function listCopilotSessionMessages($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listCopilotSessionMessagesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the sessions of the current user, and supports filtering by session source or scheduled task.
     *
     * @remarks
     * - Sessions are returned in descending order of update time. If the update time is the same, sessions are returned in descending order of session ID.
     * - If agentId is not specified, the system queries the aggregated sessions of the current user.
     * - Filters are applied before pagination. When you change the filters, clear nextToken and query the first page again.
     * - The status of a session indicates whether it is archived. To determine whether a session has an active execution, read activeTurn.
     * - Each trigger of a scheduled task creates an independent session. You can use scheduledTask.taskId to associate the session with the task, and use scheduledTask.runId to distinguish each trigger.
     *
     * @param request - ListCopilotSessionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCopilotSessionsResponse
     *
     * @param ListCopilotSessionsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListCopilotSessionsResponse
     */
    public function listCopilotSessionsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentId) {
            @$query['agentId'] = $request->agentId;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->scheduledTaskId) {
            @$query['scheduledTaskId'] = $request->scheduledTaskId;
        }

        if (null !== $request->sessionType) {
            @$query['sessionType'] = $request->sessionType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCopilotSessions',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/copilot/sessions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListCopilotSessionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the sessions of the current user, and supports filtering by session source or scheduled task.
     *
     * @remarks
     * - Sessions are returned in descending order of update time. If the update time is the same, sessions are returned in descending order of session ID.
     * - If agentId is not specified, the system queries the aggregated sessions of the current user.
     * - Filters are applied before pagination. When you change the filters, clear nextToken and query the first page again.
     * - The status of a session indicates whether it is archived. To determine whether a session has an active execution, read activeTurn.
     * - Each trigger of a scheduled task creates an independent session. You can use scheduledTask.taskId to associate the session with the task, and use scheduledTask.runId to distinguish each trigger.
     *
     * @param request - ListCopilotSessionsRequest
     *
     * @returns ListCopilotSessionsResponse
     *
     * @param ListCopilotSessionsRequest $request
     *
     * @return ListCopilotSessionsResponse
     */
    public function listCopilotSessions($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listCopilotSessionsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of diagnostic history records.
     *
     * @param request - ListDiagnosisRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDiagnosisResponse
     *
     * @param ListDiagnosisRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListDiagnosisResponse
     */
    public function listDiagnosisWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->params) {
            @$query['params'] = $request->params;
        }

        if (null !== $request->serviceName) {
            @$query['service_name'] = $request->serviceName;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDiagnosis',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/diagnosis/list_diagnosis',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDiagnosisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of diagnostic history records.
     *
     * @param request - ListDiagnosisRequest
     *
     * @returns ListDiagnosisResponse
     *
     * @param ListDiagnosisRequest $request
     *
     * @return ListDiagnosisResponse
     */
    public function listDiagnosis($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDiagnosisWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the health status list of cluster nodes and pods within a specified time period.
     *
     * @param request - ListInstanceHealthRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListInstanceHealthResponse
     *
     * @param ListInstanceHealthRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListInstanceHealthResponse
     */
    public function listInstanceHealthWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cluster) {
            @$query['cluster'] = $request->cluster;
        }

        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->end) {
            @$query['end'] = $request->end;
        }

        if (null !== $request->instance) {
            @$query['instance'] = $request->instance;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->start) {
            @$query['start'] = $request->start;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListInstanceHealth',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/cluster_health/range/instance_health_list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListInstanceHealthResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the health status list of cluster nodes and pods within a specified time period.
     *
     * @param request - ListInstanceHealthRequest
     *
     * @returns ListInstanceHealthResponse
     *
     * @param ListInstanceHealthRequest $request
     *
     * @return ListInstanceHealthResponse
     */
    public function listInstanceHealth($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listInstanceHealthWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves all values of a specified instance information type.
     *
     * @param request - ListInstanceInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListInstanceInfoResponse
     *
     * @param ListInstanceInfoRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListInstanceInfoResponse
     */
    public function listInstanceInfoWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->infoType) {
            @$query['infoType'] = $request->infoType;
        }

        if (null !== $request->instanceType) {
            @$query['instanceType'] = $request->instanceType;
        }

        if (null !== $request->managedType) {
            @$query['managedType'] = $request->managedType;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->pluginId) {
            @$query['pluginId'] = $request->pluginId;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListInstanceInfo',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/instance/listInstanceInfo',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListInstanceInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves all values of a specified instance information type.
     *
     * @param request - ListInstanceInfoRequest
     *
     * @returns ListInstanceInfoResponse
     *
     * @param ListInstanceInfoRequest $request
     *
     * @return ListInstanceInfoResponse
     */
    public function listInstanceInfo($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listInstanceInfoWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the instance status.
     *
     * @remarks
     * This operation retrieves the list of machines managed by SysOM.
     *
     * @param request - ListInstanceStatusRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListInstanceStatusResponse
     *
     * @param ListInstanceStatusRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListInstanceStatusResponse
     */
    public function listInstanceStatusWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->instance) {
            @$query['instance'] = $request->instance;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListInstanceStatus',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/instance/list_instance_status',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListInstanceStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the instance status.
     *
     * @remarks
     * This operation retrieves the list of machines managed by SysOM.
     *
     * @param request - ListInstanceStatusRequest
     *
     * @returns ListInstanceStatusResponse
     *
     * @param ListInstanceStatusRequest $request
     *
     * @return ListInstanceStatusResponse
     */
    public function listInstanceStatus($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listInstanceStatusWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of instances.
     *
     * @remarks
     * The instance list retrieved by this operation contains only machines managed by SysOM. If an ECS instance exists but is not managed by SysOM, it does not appear in the list.
     *
     * @param request - ListInstancesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListInstancesResponse
     *
     * @param ListInstancesRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListInstancesResponse
     */
    public function listInstancesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clusterId) {
            @$query['cluster_id'] = $request->clusterId;
        }

        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->instance) {
            @$query['instance'] = $request->instance;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListInstances',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/instance/list_instances',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of instances.
     *
     * @remarks
     * The instance list retrieved by this operation contains only machines managed by SysOM. If an ECS instance exists but is not managed by SysOM, it does not appear in the list.
     *
     * @param request - ListInstancesRequest
     *
     * @returns ListInstancesResponse
     *
     * @param ListInstancesRequest $request
     *
     * @return ListInstancesResponse
     */
    public function listInstances($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listInstancesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of ECS information, such as tags and public IP addresses.
     *
     * @remarks
     * The instance list retrieved by this API operation contains only machines managed by SysOM. If an ECS instance exists but is not managed by SysOM, it does not appear in the list.
     *
     * @param request - ListInstancesEcsInfoListRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListInstancesEcsInfoListResponse
     *
     * @param ListInstancesEcsInfoListRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return ListInstancesEcsInfoListResponse
     */
    public function listInstancesEcsInfoListWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->infoType) {
            @$query['info_type'] = $request->infoType;
        }

        if (null !== $request->instanceId) {
            @$query['instance_id'] = $request->instanceId;
        }

        if (null !== $request->managedType) {
            @$query['managed_type'] = $request->managedType;
        }

        if (null !== $request->pluginId) {
            @$query['plugin_id'] = $request->pluginId;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListInstancesEcsInfoList',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/instance/listInstancesEcsInfoList',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListInstancesEcsInfoListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of ECS information, such as tags and public IP addresses.
     *
     * @remarks
     * The instance list retrieved by this API operation contains only machines managed by SysOM. If an ECS instance exists but is not managed by SysOM, it does not appear in the list.
     *
     * @param request - ListInstancesEcsInfoListRequest
     *
     * @returns ListInstancesEcsInfoListResponse
     *
     * @param ListInstancesEcsInfoListRequest $request
     *
     * @return ListInstancesEcsInfoListResponse
     */
    public function listInstancesEcsInfoList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listInstancesEcsInfoListWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves information about managed and unmanaged instances, including ECS instance details.
     *
     * @remarks
     * The instance list retrieved by this API contains only machines managed by SysOM. If an ECS instance exists but is not managed by SysOM, it does not appear in the list.
     *
     * @deprecated OpenAPI ListInstancesWithEcsInfo is deprecated
     *
     * @param tmpReq - ListInstancesWithEcsInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListInstancesWithEcsInfoResponse
     *
     * @param ListInstancesWithEcsInfoRequest $tmpReq
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return ListInstancesWithEcsInfoResponse
     */
    public function listInstancesWithEcsInfoWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListInstancesWithEcsInfoShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->instanceTag) {
            $request->instanceTagShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->instanceTag, 'instance_tag', 'json');
        }

        $query = [];
        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->healthStatus) {
            @$query['health_status'] = $request->healthStatus;
        }

        if (null !== $request->instanceId) {
            @$query['instance_id'] = $request->instanceId;
        }

        if (null !== $request->instanceIdName) {
            @$query['instance_id_name'] = $request->instanceIdName;
        }

        if (null !== $request->instanceName) {
            @$query['instance_name'] = $request->instanceName;
        }

        if (null !== $request->instanceTagShrink) {
            @$query['instance_tag'] = $request->instanceTagShrink;
        }

        if (null !== $request->isManaged) {
            @$query['is_managed'] = $request->isManaged;
        }

        if (null !== $request->osName) {
            @$query['os_name'] = $request->osName;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->privateIp) {
            @$query['private_ip'] = $request->privateIp;
        }

        if (null !== $request->publicIp) {
            @$query['public_ip'] = $request->publicIp;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->resourceGroupId) {
            @$query['resource_group_id'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceGroupIdName) {
            @$query['resource_group_id_name'] = $request->resourceGroupIdName;
        }

        if (null !== $request->resourceGroupName) {
            @$query['resource_group_name'] = $request->resourceGroupName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListInstancesWithEcsInfo',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/instance/listInstancesWithEcsInfo',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListInstancesWithEcsInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Retrieves information about managed and unmanaged instances, including ECS instance details.
     *
     * @remarks
     * The instance list retrieved by this API contains only machines managed by SysOM. If an ECS instance exists but is not managed by SysOM, it does not appear in the list.
     *
     * @deprecated OpenAPI ListInstancesWithEcsInfo is deprecated
     *
     * @param request - ListInstancesWithEcsInfoRequest
     *
     * @returns ListInstancesWithEcsInfoResponse
     *
     * @param ListInstancesWithEcsInfoRequest $request
     *
     * @return ListInstancesWithEcsInfoResponse
     */
    public function listInstancesWithEcsInfo($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listInstancesWithEcsInfoWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of instances for plugin installation, update, or uninstallation.
     *
     * @remarks
     * The instance list retrieved by this operation contains only machines managed by SysOM. If an ECS instance exists but is not managed by SysOM, it does not appear in the list.
     *
     * @param request - ListPluginsInstancesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPluginsInstancesResponse
     *
     * @param ListPluginsInstancesRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListPluginsInstancesResponse
     */
    public function listPluginsInstancesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->instanceIdName) {
            @$query['instance_id_name'] = $request->instanceIdName;
        }

        if (null !== $request->instanceTag) {
            @$query['instance_tag'] = $request->instanceTag;
        }

        if (null !== $request->operationType) {
            @$query['operation_type'] = $request->operationType;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->pluginId) {
            @$query['plugin_id'] = $request->pluginId;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPluginsInstances',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/listPluginsInstances',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPluginsInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of instances for plugin installation, update, or uninstallation.
     *
     * @remarks
     * The instance list retrieved by this operation contains only machines managed by SysOM. If an ECS instance exists but is not managed by SysOM, it does not appear in the list.
     *
     * @param request - ListPluginsInstancesRequest
     *
     * @returns ListPluginsInstancesResponse
     *
     * @param ListPluginsInstancesRequest $request
     *
     * @return ListPluginsInstancesResponse
     */
    public function listPluginsInstances($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPluginsInstancesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the pods in a cluster or an instance.
     *
     * @param request - ListPodsOfInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPodsOfInstanceResponse
     *
     * @param ListPodsOfInstanceRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListPodsOfInstanceResponse
     */
    public function listPodsOfInstanceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clusterId) {
            @$query['cluster_id'] = $request->clusterId;
        }

        if (null !== $request->current) {
            @$query['current'] = $request->current;
        }

        if (null !== $request->instance) {
            @$query['instance'] = $request->instance;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPodsOfInstance',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/instance/list_pod_of_instance',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPodsOfInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the pods in a cluster or an instance.
     *
     * @param request - ListPodsOfInstanceRequest
     *
     * @returns ListPodsOfInstanceResponse
     *
     * @param ListPodsOfInstanceRequest $request
     *
     * @return ListPodsOfInstanceResponse
     */
    public function listPodsOfInstance($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPodsOfInstanceWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists all regions with managed instances.
     *
     * @remarks
     * This operation retrieves a list of regions where the current user has instances managed by SysOM. If the user has ECS instances in a region but they are not managed by SysOM, the region is not included in the response.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRegionsResponse
     *
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ListRegionsResponse
     */
    public function listRegionsWithOptions($headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListRegions',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/instance/list_regions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists all regions with managed instances.
     *
     * @remarks
     * This operation retrieves a list of regions where the current user has instances managed by SysOM. If the user has ECS instances in a region but they are not managed by SysOM, the region is not included in the response.
     *
     * @returns ListRegionsResponse
     *
     * @return ListRegionsResponse
     */
    public function listRegions()
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listRegionsWithOptions($headers, $runtime);
    }

    /**
     * Queries the list of historical downtime diagnostics.
     *
     * @param request - ListVmcoreDiagnosisTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVmcoreDiagnosisTaskResponse
     *
     * @param ListVmcoreDiagnosisTaskRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ListVmcoreDiagnosisTaskResponse
     */
    public function listVmcoreDiagnosisTaskWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->days) {
            @$query['days'] = $request->days;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListVmcoreDiagnosisTask',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/crashAgent/diagnosis/queryTaskList',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListVmcoreDiagnosisTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of historical downtime diagnostics.
     *
     * @param request - ListVmcoreDiagnosisTaskRequest
     *
     * @returns ListVmcoreDiagnosisTaskResponse
     *
     * @param ListVmcoreDiagnosisTaskRequest $request
     *
     * @return ListVmcoreDiagnosisTaskResponse
     */
    public function listVmcoreDiagnosisTask($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listVmcoreDiagnosisTaskWithOptions($request, $headers, $runtime);
    }

    /**
     * Asynchronously queries the CVE hotfix status on the specified instances.
     *
     * @remarks
     * Calling this API operation to install the agent is asynchronous. After the operation is called, a task_id is returned. You can use this ID to call the GetHotfixTask operation to query the execution status of the task.
     *
     * @param request - QueryHotfixStatusRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryHotfixStatusResponse
     *
     * @param QueryHotfixStatusRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return QueryHotfixStatusResponse
     */
    public function queryHotfixStatusWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->cveId) {
            @$body['cveId'] = $request->cveId;
        }

        if (null !== $request->instances) {
            @$body['instances'] = $request->instances;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryHotfixStatus',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/hotfix_manager/hotfix/query_status',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return QueryHotfixStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Asynchronously queries the CVE hotfix status on the specified instances.
     *
     * @remarks
     * Calling this API operation to install the agent is asynchronous. After the operation is called, a task_id is returned. You can use this ID to call the GetHotfixTask operation to query the execution status of the task.
     *
     * @param request - QueryHotfixStatusRequest
     *
     * @returns QueryHotfixStatusResponse
     *
     * @param QueryHotfixStatusRequest $request
     *
     * @return QueryHotfixStatusResponse
     */
    public function queryHotfixStatus($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryHotfixStatusWithOptions($request, $headers, $runtime);
    }

    /**
     * Starts AI job analysis.
     *
     * @param request - StartAIAnalysisRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartAIAnalysisResponse
     *
     * @param StartAIAnalysisRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return StartAIAnalysisResponse
     */
    public function startAIAnalysisWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->analysisTool) {
            @$body['analysisTool'] = $request->analysisTool;
        }

        if (null !== $request->analysisParams) {
            @$body['analysis_params'] = $request->analysisParams;
        }

        if (null !== $request->channel) {
            @$body['channel'] = $request->channel;
        }

        if (null !== $request->comms) {
            @$body['comms'] = $request->comms;
        }

        if (null !== $request->createdBy) {
            @$body['created_by'] = $request->createdBy;
        }

        if (null !== $request->instance) {
            @$body['instance'] = $request->instance;
        }

        if (null !== $request->instanceType) {
            @$body['instance_type'] = $request->instanceType;
        }

        if (null !== $request->iterationFunc) {
            @$body['iteration_func'] = $request->iterationFunc;
        }

        if (null !== $request->iterationMod) {
            @$body['iteration_mod'] = $request->iterationMod;
        }

        if (null !== $request->iterationRange) {
            @$body['iteration_range'] = $request->iterationRange;
        }

        if (null !== $request->pids) {
            @$body['pids'] = $request->pids;
        }

        if (null !== $request->region) {
            @$body['region'] = $request->region;
        }

        if (null !== $request->timeout) {
            @$body['timeout'] = $request->timeout;
        }

        if (null !== $request->uid) {
            @$body['uid'] = $request->uid;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'StartAIAnalysis',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/proxy/post/start_ai_analysis',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartAIAnalysisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts AI job analysis.
     *
     * @param request - StartAIAnalysisRequest
     *
     * @returns StartAIAnalysisResponse
     *
     * @param StartAIAnalysisRequest $request
     *
     * @return StartAIAnalysisResponse
     */
    public function startAIAnalysis($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startAIAnalysisWithOptions($request, $headers, $runtime);
    }

    /**
     * Initiates AI Infra differential analysis.
     *
     * @remarks
     * Currently supports comparative analysis of the same process ID across different steps within a single AI Infra analysis record.
     *
     * @param request - StartAIDiffAnalysisRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartAIDiffAnalysisResponse
     *
     * @param StartAIDiffAnalysisRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return StartAIDiffAnalysisResponse
     */
    public function startAIDiffAnalysisWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->task1) {
            @$body['task1'] = $request->task1;
        }

        if (null !== $request->task2) {
            @$body['task2'] = $request->task2;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'StartAIDiffAnalysis',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/appObserv/aiAnalysis/diffAnalysis',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartAIDiffAnalysisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initiates AI Infra differential analysis.
     *
     * @remarks
     * Currently supports comparative analysis of the same process ID across different steps within a single AI Infra analysis record.
     *
     * @param request - StartAIDiffAnalysisRequest
     *
     * @returns StartAIDiffAnalysisResponse
     *
     * @param StartAIDiffAnalysisRequest $request
     *
     * @return StartAIDiffAnalysisResponse
     */
    public function startAIDiffAnalysis($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startAIDiffAnalysisWithOptions($request, $headers, $runtime);
    }

    /**
     * Triggers AI application diagnostics.
     *
     * @remarks
     * Currently, only comparative analysis of the same PID across different steps under the same AI Infra analysis record is supported.
     *
     * @param request - StartAifgAnalysisRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartAifgAnalysisResponse
     *
     * @param StartAifgAnalysisRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return StartAifgAnalysisResponse
     */
    public function startAifgAnalysisWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->channel) {
            @$body['channel'] = $request->channel;
        }

        if (null !== $request->params) {
            @$body['params'] = $request->params;
        }

        if (null !== $request->region) {
            @$body['region'] = $request->region;
        }

        if (null !== $request->serviceName) {
            @$body['serviceName'] = $request->serviceName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'StartAifgAnalysis',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/aifg/startAifgAnalysis',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartAifgAnalysisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Triggers AI application diagnostics.
     *
     * @remarks
     * Currently, only comparative analysis of the same PID across different steps under the same AI Infra analysis record is supported.
     *
     * @param request - StartAifgAnalysisRequest
     *
     * @returns StartAifgAnalysisResponse
     *
     * @param StartAifgAnalysisRequest $request
     *
     * @return StartAifgAnalysisResponse
     */
    public function startAifgAnalysis($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startAifgAnalysisWithOptions($request, $headers, $runtime);
    }

    /**
     * Uninstalls a component of a specified version.
     *
     * @remarks
     * Calling this API operation to uninstall an agent is an asynchronous process. After the call, a task_id is returned. You can use this ID to call the GetAgentTask operation to query the execution status of the task.
     *
     * @param request - UninstallAgentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UninstallAgentResponse
     *
     * @param UninstallAgentRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return UninstallAgentResponse
     */
    public function uninstallAgentWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentId) {
            @$body['agent_id'] = $request->agentId;
        }

        if (null !== $request->agentVersion) {
            @$body['agent_version'] = $request->agentVersion;
        }

        if (null !== $request->instances) {
            @$body['instances'] = $request->instances;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UninstallAgent',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/uninstall_agent',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UninstallAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uninstalls a component of a specified version.
     *
     * @remarks
     * Calling this API operation to uninstall an agent is an asynchronous process. After the call, a task_id is returned. You can use this ID to call the GetAgentTask operation to query the execution status of the task.
     *
     * @param request - UninstallAgentRequest
     *
     * @returns UninstallAgentResponse
     *
     * @param UninstallAgentRequest $request
     *
     * @return UninstallAgentResponse
     */
    public function uninstallAgent($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->uninstallAgentWithOptions($request, $headers, $runtime);
    }

    /**
     * Uninstalls a component from a cluster.
     *
     * @param request - UninstallAgentForClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UninstallAgentForClusterResponse
     *
     * @param UninstallAgentForClusterRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return UninstallAgentForClusterResponse
     */
    public function uninstallAgentForClusterWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentId) {
            @$body['agent_id'] = $request->agentId;
        }

        if (null !== $request->agentVersion) {
            @$body['agent_version'] = $request->agentVersion;
        }

        if (null !== $request->clusterId) {
            @$body['cluster_id'] = $request->clusterId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UninstallAgentForCluster',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/uninstall_agent_by_cluster',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UninstallAgentForClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uninstalls a component from a cluster.
     *
     * @param request - UninstallAgentForClusterRequest
     *
     * @returns UninstallAgentForClusterResponse
     *
     * @param UninstallAgentForClusterRequest $request
     *
     * @return UninstallAgentForClusterResponse
     */
    public function uninstallAgentForCluster($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->uninstallAgentForClusterWithOptions($request, $headers, $runtime);
    }

    /**
     * Uninstalls the specified version of a component.
     *
     * @remarks
     * Uninstalling an agent by calling this operation is asynchronous. A task ID is returned after the call. You can use this ID to call the GetAgentTask operation to query the execution status of the task.
     *
     * @param request - UninstallAgentWithTypeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UninstallAgentWithTypeResponse
     *
     * @param UninstallAgentWithTypeRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UninstallAgentWithTypeResponse
     */
    public function uninstallAgentWithTypeWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentId) {
            @$body['agentId'] = $request->agentId;
        }

        if (null !== $request->agentVersion) {
            @$body['agentVersion'] = $request->agentVersion;
        }

        if (null !== $request->instanceType) {
            @$body['instanceType'] = $request->instanceType;
        }

        if (null !== $request->instances) {
            @$body['instances'] = $request->instances;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UninstallAgentWithType',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/uninstallAgent',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UninstallAgentWithTypeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uninstalls the specified version of a component.
     *
     * @remarks
     * Uninstalling an agent by calling this operation is asynchronous. A task ID is returned after the call. You can use this ID to call the GetAgentTask operation to query the execution status of the task.
     *
     * @param request - UninstallAgentWithTypeRequest
     *
     * @returns UninstallAgentWithTypeResponse
     *
     * @param UninstallAgentWithTypeRequest $request
     *
     * @return UninstallAgentWithTypeResponse
     */
    public function uninstallAgentWithType($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->uninstallAgentWithTypeWithOptions($request, $headers, $runtime);
    }

    /**
     * Asynchronously uninstalls CVE hotfixes from specified instances.
     *
     * @remarks
     * Calls to this API operation to install the agent are asynchronous. After you call this operation, a task_id is returned. You can use this ID to call the GetHotfixTask operation to query the task execution status.
     *
     * @param request - UninstallHotfixRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UninstallHotfixResponse
     *
     * @param UninstallHotfixRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return UninstallHotfixResponse
     */
    public function uninstallHotfixWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->cveId) {
            @$body['cveId'] = $request->cveId;
        }

        if (null !== $request->instances) {
            @$body['instances'] = $request->instances;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UninstallHotfix',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/hotfix_manager/hotfix/uninstall',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UninstallHotfixResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Asynchronously uninstalls CVE hotfixes from specified instances.
     *
     * @remarks
     * Calls to this API operation to install the agent are asynchronous. After you call this operation, a task_id is returned. You can use this ID to call the GetHotfixTask operation to query the task execution status.
     *
     * @param request - UninstallHotfixRequest
     *
     * @returns UninstallHotfixResponse
     *
     * @param UninstallHotfixRequest $request
     *
     * @return UninstallHotfixResponse
     */
    public function uninstallHotfix($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->uninstallHotfixWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates the component configuration.
     *
     * @remarks
     * After the configuration is updated, the new configuration is delivered to all resources that use this configuration.
     *
     * @param request - UpdateAgentConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAgentConfigResponse
     *
     * @param UpdateAgentConfigRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateAgentConfigResponse
     */
    public function updateAgentConfigWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentId) {
            @$body['agentId'] = $request->agentId;
        }

        if (null !== $request->configId) {
            @$body['configId'] = $request->configId;
        }

        if (null !== $request->content) {
            @$body['content'] = $request->content;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAgentConfig',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/updateAgentConfig',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAgentConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the component configuration.
     *
     * @remarks
     * After the configuration is updated, the new configuration is delivered to all resources that use this configuration.
     *
     * @param request - UpdateAgentConfigRequest
     *
     * @returns UpdateAgentConfigResponse
     *
     * @param UpdateAgentConfigRequest $request
     *
     * @return UpdateAgentConfigResponse
     */
    public function updateAgentConfig($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAgentConfigWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates an alert contact.
     *
     * @remarks
     * 、
     *
     * @param request - UpdateAlertDestinationRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAlertDestinationResponse
     *
     * @param UpdateAlertDestinationRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateAlertDestinationResponse
     */
    public function updateAlertDestinationWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->appId) {
            @$body['app_id'] = $request->appId;
        }

        if (null !== $request->appSecret) {
            @$body['app_secret'] = $request->appSecret;
        }

        if (null !== $request->groupId) {
            @$body['group_id'] = $request->groupId;
        }

        if (null !== $request->id) {
            @$body['id'] = $request->id;
        }

        if (null !== $request->imbot) {
            @$body['imbot'] = $request->imbot;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->params) {
            @$body['params'] = $request->params;
        }

        if (null !== $request->source) {
            @$body['source'] = $request->source;
        }

        if (null !== $request->target) {
            @$body['target'] = $request->target;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAlertDestination',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/alertPusher/alert/updateDestination',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAlertDestinationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an alert contact.
     *
     * @remarks
     * 、
     *
     * @param request - UpdateAlertDestinationRequest
     *
     * @returns UpdateAlertDestinationResponse
     *
     * @param UpdateAlertDestinationRequest $request
     *
     * @return UpdateAlertDestinationResponse
     */
    public function updateAlertDestination($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAlertDestinationWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates the status of an alert push policy.
     *
     * @param request - UpdateAlertEnabledRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAlertEnabledResponse
     *
     * @param UpdateAlertEnabledRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateAlertEnabledResponse
     */
    public function updateAlertEnabledWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->enabled) {
            @$body['enabled'] = $request->enabled;
        }

        if (null !== $request->id) {
            @$body['id'] = $request->id;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAlertEnabled',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/alertPusher/alert/updateEnabled',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAlertEnabledResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the status of an alert push policy.
     *
     * @param request - UpdateAlertEnabledRequest
     *
     * @returns UpdateAlertEnabledResponse
     *
     * @param UpdateAlertEnabledRequest $request
     *
     * @return UpdateAlertEnabledResponse
     */
    public function updateAlertEnabled($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAlertEnabledWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates a push alert policy.
     *
     * @param request - UpdateAlertStrategyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAlertStrategyResponse
     *
     * @param UpdateAlertStrategyRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateAlertStrategyResponse
     */
    public function updateAlertStrategyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->enabled) {
            @$body['enabled'] = $request->enabled;
        }

        if (null !== $request->id) {
            @$body['id'] = $request->id;
        }

        if (null !== $request->k8sLabel) {
            @$body['k8sLabel'] = $request->k8sLabel;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->strategy) {
            @$body['strategy'] = $request->strategy;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAlertStrategy',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/alertPusher/alert/updateStrategy',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAlertStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a push alert policy.
     *
     * @param request - UpdateAlertStrategyRequest
     *
     * @returns UpdateAlertStrategyResponse
     *
     * @param UpdateAlertStrategyRequest $request
     *
     * @return UpdateAlertStrategyResponse
     */
    public function updateAlertStrategy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAlertStrategyWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates the component configuration of a cluster.
     *
     * @param request - UpdateClusterAgentConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateClusterAgentConfigResponse
     *
     * @param UpdateClusterAgentConfigRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateClusterAgentConfigResponse
     */
    public function updateClusterAgentConfigWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentId) {
            @$body['agentId'] = $request->agentId;
        }

        if (null !== $request->clusterId) {
            @$body['clusterId'] = $request->clusterId;
        }

        if (null !== $request->configId) {
            @$body['configId'] = $request->configId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateClusterAgentConfig',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/updateClusterAgentConfig',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateClusterAgentConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the component configuration of a cluster.
     *
     * @param request - UpdateClusterAgentConfigRequest
     *
     * @returns UpdateClusterAgentConfigResponse
     *
     * @param UpdateClusterAgentConfigRequest $request
     *
     * @return UpdateClusterAgentConfigResponse
     */
    public function updateClusterAgentConfig($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateClusterAgentConfigWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates the title or archive status of a specified session.
     *
     * @remarks
     * - Only sessions of the current user can be modified.
     * - You must provide a non-null value for at least one of the name and status parameters. Fields that are not provided remain unchanged.
     * - You can modify the title when an active execution is in progress, but you cannot modify the session status.
     * - Archiving retains the history. After a session is restored, you can continue to send messages.
     *
     * @param request - UpdateCopilotSessionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCopilotSessionResponse
     *
     * @param string                      $sessionId
     * @param UpdateCopilotSessionRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateCopilotSessionResponse
     */
    public function updateCopilotSessionWithOptions($sessionId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateCopilotSession',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/copilot/sessions/' . Url::percentEncode($sessionId) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateCopilotSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the title or archive status of a specified session.
     *
     * @remarks
     * - Only sessions of the current user can be modified.
     * - You must provide a non-null value for at least one of the name and status parameters. Fields that are not provided remain unchanged.
     * - You can modify the title when an active execution is in progress, but you cannot modify the session status.
     * - Archiving retains the history. After a session is restored, you can continue to send messages.
     *
     * @param request - UpdateCopilotSessionRequest
     *
     * @returns UpdateCopilotSessionResponse
     *
     * @param string                      $sessionId
     * @param UpdateCopilotSessionRequest $request
     *
     * @return UpdateCopilotSessionResponse
     */
    public function updateCopilotSession($sessionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateCopilotSessionWithOptions($sessionId, $request, $headers, $runtime);
    }

    /**
     * Updates the attention level of an anomaly item to adjust the sensitivity of the anomaly detection algorithm.
     *
     * @param request - UpdateEventsAttentionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateEventsAttentionResponse
     *
     * @param UpdateEventsAttentionRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateEventsAttentionResponse
     */
    public function updateEventsAttentionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->mode) {
            @$body['mode'] = $request->mode;
        }

        if (null !== $request->range) {
            @$body['range'] = $request->range;
        }

        if (null !== $request->uuid) {
            @$body['uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateEventsAttention',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/openapi/proxy/post/cluster_update_events_attention',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateEventsAttentionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the attention level of an anomaly item to adjust the sensitivity of the anomaly detection algorithm.
     *
     * @param request - UpdateEventsAttentionRequest
     *
     * @returns UpdateEventsAttentionResponse
     *
     * @param UpdateEventsAttentionRequest $request
     *
     * @return UpdateEventsAttentionResponse
     */
    public function updateEventsAttention($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateEventsAttentionWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates the configuration of a service feature module.
     *
     * @remarks
     * - Populate the parameters according to the input parameters of the general LLM service, convert them to a string, and assign the string to llmParamString.
     * - Convert the returned string data to a dictionary before use. Refer to the return format of the general LLM service.
     *
     * @param tmpReq - UpdateFuncSwitchRecordRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateFuncSwitchRecordResponse
     *
     * @param UpdateFuncSwitchRecordRequest $tmpReq
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateFuncSwitchRecordResponse
     */
    public function updateFuncSwitchRecordWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateFuncSwitchRecordShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->params) {
            $request->paramsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->params, 'params', 'json');
        }

        $query = [];
        if (null !== $request->channel) {
            @$query['channel'] = $request->channel;
        }

        if (null !== $request->paramsShrink) {
            @$query['params'] = $request->paramsShrink;
        }

        if (null !== $request->serviceName) {
            @$query['service_name'] = $request->serviceName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateFuncSwitchRecord',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/func-switch/update-service-func-switch',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateFuncSwitchRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the configuration of a service feature module.
     *
     * @remarks
     * - Populate the parameters according to the input parameters of the general LLM service, convert them to a string, and assign the string to llmParamString.
     * - Convert the returned string data to a dictionary before use. Refer to the return format of the general LLM service.
     *
     * @param request - UpdateFuncSwitchRecordRequest
     *
     * @returns UpdateFuncSwitchRecordResponse
     *
     * @param UpdateFuncSwitchRecordRequest $request
     *
     * @return UpdateFuncSwitchRecordResponse
     */
    public function updateFuncSwitchRecord($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateFuncSwitchRecordWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates the component configuration of an instance.
     *
     * @param request - UpdateInstanceAgentConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateInstanceAgentConfigResponse
     *
     * @param UpdateInstanceAgentConfigRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return UpdateInstanceAgentConfigResponse
     */
    public function updateInstanceAgentConfigWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentId) {
            @$body['agentId'] = $request->agentId;
        }

        if (null !== $request->configId) {
            @$body['configId'] = $request->configId;
        }

        if (null !== $request->instances) {
            @$body['instances'] = $request->instances;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateInstanceAgentConfig',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/updateInstanceAgentConfig',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateInstanceAgentConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the component configuration of an instance.
     *
     * @param request - UpdateInstanceAgentConfigRequest
     *
     * @returns UpdateInstanceAgentConfigResponse
     *
     * @param UpdateInstanceAgentConfigRequest $request
     *
     * @return UpdateInstanceAgentConfigResponse
     */
    public function updateInstanceAgentConfig($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateInstanceAgentConfigWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates the version of an installed component to a specified version.
     *
     * @remarks
     * Calls to this API operation to update an agent are asynchronous. After you call this operation, a task_id is returned. You can use this ID to call the GetAgentTask operation to query the task execution status.
     *
     * @param request - UpgradeAgentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpgradeAgentResponse
     *
     * @param UpgradeAgentRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return UpgradeAgentResponse
     */
    public function upgradeAgentWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentId) {
            @$body['agent_id'] = $request->agentId;
        }

        if (null !== $request->agentVersion) {
            @$body['agent_version'] = $request->agentVersion;
        }

        if (null !== $request->instances) {
            @$body['instances'] = $request->instances;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpgradeAgent',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/upgrade_agent',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpgradeAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the version of an installed component to a specified version.
     *
     * @remarks
     * Calls to this API operation to update an agent are asynchronous. After you call this operation, a task_id is returned. You can use this ID to call the GetAgentTask operation to query the task execution status.
     *
     * @param request - UpgradeAgentRequest
     *
     * @returns UpgradeAgentResponse
     *
     * @param UpgradeAgentRequest $request
     *
     * @return UpgradeAgentResponse
     */
    public function upgradeAgent($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->upgradeAgentWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates a component for a cluster.
     *
     * @param request - UpgradeAgentForClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpgradeAgentForClusterResponse
     *
     * @param UpgradeAgentForClusterRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpgradeAgentForClusterResponse
     */
    public function upgradeAgentForClusterWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentId) {
            @$body['agent_id'] = $request->agentId;
        }

        if (null !== $request->agentVersion) {
            @$body['agent_version'] = $request->agentVersion;
        }

        if (null !== $request->clusterId) {
            @$body['cluster_id'] = $request->clusterId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpgradeAgentForCluster',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/upgrade_agent_by_cluster',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpgradeAgentForClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a component for a cluster.
     *
     * @param request - UpgradeAgentForClusterRequest
     *
     * @returns UpgradeAgentForClusterResponse
     *
     * @param UpgradeAgentForClusterRequest $request
     *
     * @return UpgradeAgentForClusterResponse
     */
    public function upgradeAgentForCluster($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->upgradeAgentForClusterWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates the version of an installed component to the specified version.
     *
     * @remarks
     * This API operation updates an agent asynchronously. After you call this operation, a task_id is returned. You can use this ID to call the GetAgentTask operation to query the execution status of the task.
     *
     * @param request - UpgradeAgentWithTypeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpgradeAgentWithTypeResponse
     *
     * @param UpgradeAgentWithTypeRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return UpgradeAgentWithTypeResponse
     */
    public function upgradeAgentWithTypeWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentId) {
            @$body['agentId'] = $request->agentId;
        }

        if (null !== $request->agentVersion) {
            @$body['agentVersion'] = $request->agentVersion;
        }

        if (null !== $request->instanceType) {
            @$body['instanceType'] = $request->instanceType;
        }

        if (null !== $request->instances) {
            @$body['instances'] = $request->instances;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpgradeAgentWithType',
            'version' => '2023-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/am/agent/upgradeAgent',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpgradeAgentWithTypeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the version of an installed component to the specified version.
     *
     * @remarks
     * This API operation updates an agent asynchronously. After you call this operation, a task_id is returned. You can use this ID to call the GetAgentTask operation to query the execution status of the task.
     *
     * @param request - UpgradeAgentWithTypeRequest
     *
     * @returns UpgradeAgentWithTypeResponse
     *
     * @param UpgradeAgentWithTypeRequest $request
     *
     * @return UpgradeAgentWithTypeResponse
     */
    public function upgradeAgentWithType($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->upgradeAgentWithTypeWithOptions($request, $headers, $runtime);
    }
}
