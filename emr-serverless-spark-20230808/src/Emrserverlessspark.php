<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Emrserverlessspark\V20230808;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Url;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ActivateAICenterRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ActivateAICenterResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\AddMembersRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\AddMembersResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CancelJobRunRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CancelJobRunResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CancelKyuubiSparkApplicationRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CancelKyuubiSparkApplicationResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CancelRayJobRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CancelRayJobResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ChangeResourceGroupRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ChangeResourceGroupResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateKyuubiServiceRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateKyuubiServiceResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateKyuubiTokenRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateKyuubiTokenResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateLivyComputeRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateLivyComputeResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateLivyComputeTokenRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateLivyComputeTokenResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateNetworkServiceRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateNetworkServiceResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateProcessDefinitionWithScheduleRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateProcessDefinitionWithScheduleResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateProcessDefinitionWithScheduleShrinkRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateRayClusterRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateRayClusterResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateSecretValueRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateSecretValueResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateSessionClusterRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateSessionClusterResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateSqlStatementRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateSqlStatementResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateWorkspaceQueueRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateWorkspaceQueueResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateWorkspaceRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\CreateWorkspaceResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\DeleteKyuubiServiceResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\DeleteKyuubiTokenRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\DeleteKyuubiTokenResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\DeleteLivyComputeRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\DeleteLivyComputeResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\DeleteLivyComputeTokenRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\DeleteLivyComputeTokenResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\DeleteRayClusterResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\DeleteSecretValueRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\DeleteSecretValueResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\DeleteWorkspaceQueueRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\DeleteWorkspaceQueueResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\DeleteWorkspaceRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\DeleteWorkspaceResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\EditWorkspaceQueueRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\EditWorkspaceQueueResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GenerateTaskCodesRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GenerateTaskCodesResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetAICenterStateRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetAICenterStateResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetCacheClusterRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetCacheClusterResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetCuHoursRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetCuHoursResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetDoctorApplicationRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetDoctorApplicationResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetJobRunRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetJobRunResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetKyuubiServiceResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetKyuubiTokenRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetKyuubiTokenResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetLivyComputeRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetLivyComputeResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetLivyComputeTokenRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetLivyComputeTokenResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetRayClusterResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetRayJobRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetRayJobResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetRayLogRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetRayLogResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetRunConfigurationRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetRunConfigurationResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetSessionClusterRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetSessionClusterResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetSqlStatementRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetSqlStatementResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetTemplateRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetTemplateResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetWorkspaceOperationRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetWorkspaceOperationResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetWorkspaceRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetWorkspaceResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GrantRoleToUsersRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GrantRoleToUsersResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListCatalogsRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListCatalogsResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListExecutorLogsRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListExecutorLogsResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListJobExecutorsRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListJobExecutorsResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListJobRunsRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListJobRunsResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListJobRunsShrinkRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListKyuubiServicesRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListKyuubiServicesResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListKyuubiSparkApplicationsRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListKyuubiSparkApplicationsResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListKyuubiSparkApplicationsShrinkRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListKyuubiTokenRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListKyuubiTokenResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListLivyComputeRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListLivyComputeResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListLivyComputeSessionsRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListLivyComputeSessionsResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListLivyComputeTokenRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListLivyComputeTokenResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListLogContentsRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListLogContentsResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListMembersRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListMembersResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListNetworkServicesRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListNetworkServicesResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListQueueTopJobsRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListQueueTopJobsResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListRayClusterRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListRayClusterResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListRayJobRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListRayJobResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListRayJobShrinkRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListRayLogsRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListRayLogsResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListRegionsRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListRegionsResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListReleaseVersionsRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListReleaseVersionsResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListSecretValueRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListSecretValueResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListSessionClustersRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListSessionClustersResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListSqlStatementContentsRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListSqlStatementContentsResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListTagResourcesShrinkRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListTemplateRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListTemplateResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListWorkspaceQueuesRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListWorkspaceQueuesResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListWorkspacesRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListWorkspacesResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\ListWorkspacesShrinkRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\QueryApmGrafanaDataRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\QueryApmGrafanaDataResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\QueryApmGrafanaDataShrinkRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\RefreshLivyComputeTokenRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\RefreshLivyComputeTokenResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\RemoveMemberRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\RemoveMemberResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\RevokeRoleFromUsersRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\RevokeRoleFromUsersResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StartCacheClusterRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StartCacheClusterResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StartJobRunRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StartJobRunResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StartKyuubiServiceResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StartLivyComputeRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StartLivyComputeResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StartProcessInstanceRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StartProcessInstanceResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StartRayClusterRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StartRayClusterResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StartSessionClusterRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StartSessionClusterResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StopCacheClusterRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StopCacheClusterResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StopKyuubiServiceResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StopLivyComputeRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StopLivyComputeResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StopRayClusterRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StopRayClusterResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StopSessionClusterRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\StopSessionClusterResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\SubmitRayJobRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\SubmitRayJobResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\TerminateSqlStatementRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\TerminateSqlStatementResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\UntagResourcesShrinkRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\UpdateKyuubiServiceRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\UpdateKyuubiServiceResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\UpdateKyuubiTokenRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\UpdateKyuubiTokenResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\UpdateLivyComputeRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\UpdateLivyComputeResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\UpdateProcessDefinitionWithScheduleRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\UpdateProcessDefinitionWithScheduleResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\UpdateProcessDefinitionWithScheduleShrinkRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\UpdateRayClusterRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\UpdateRayClusterResponse;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\UpdateWorkspaceRequest;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\UpdateWorkspaceResponse;
use Composer\InstalledVersions;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Emrserverlessspark extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $_endpointSource = isset($this->_endpoint) ? $this->_endpoint : null;
        $this->_productId = 'emr-serverless-spark';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('emr-serverless-spark', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
        if (isset($this->_attributeMap)) {
            if (null === $this->_attributeMap->key) {
                $this->_attributeMap->key = [];
            }
            $this->_attributeMap->key['productVersion'] = 'u';
            if (class_exists('\Composer\InstalledVersions')) {
                try {
                    if (InstalledVersions::isInstalled('alibabacloud/emr-serverless-spark-20230808')) {
                        $this->_attributeMap->key['productVersion'] = InstalledVersions::getPrettyVersion('alibabacloud/emr-serverless-spark-20230808') ?: 'u';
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
     * Activates the AI center.
     *
     * @param request - ActivateAICenterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ActivateAICenterResponse
     *
     * @param string                  $workspaceId
     * @param ActivateAICenterRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ActivateAICenterResponse
     */
    public function activateAICenterWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ActivateAICenter',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/activateaicenter',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ActivateAICenterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Activates the AI center.
     *
     * @param request - ActivateAICenterRequest
     *
     * @returns ActivateAICenterResponse
     *
     * @param string                  $workspaceId
     * @param ActivateAICenterRequest $request
     *
     * @return ActivateAICenterResponse
     */
    public function activateAICenter($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->activateAICenterWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Invokes AddMembers to add Resource Access Management (RAM) users or RAM roles to a workspace as new members.
     *
     * @param request - AddMembersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddMembersResponse
     *
     * @param AddMembersRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return AddMembersResponse
     */
    public function addMembersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->memberArns) {
            @$body['memberArns'] = $request->memberArns;
        }

        if (null !== $request->workspaceId) {
            @$body['workspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddMembers',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/auth/members',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return AddMembersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Invokes AddMembers to add Resource Access Management (RAM) users or RAM roles to a workspace as new members.
     *
     * @param request - AddMembersRequest
     *
     * @returns AddMembersResponse
     *
     * @param AddMembersRequest $request
     *
     * @return AddMembersResponse
     */
    public function addMembers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->addMembersWithOptions($request, $headers, $runtime);
    }

    /**
     * Terminates a running Spark job.
     *
     * @param request - CancelJobRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelJobRunResponse
     *
     * @param string              $workspaceId
     * @param string              $jobRunId
     * @param CancelJobRunRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CancelJobRunResponse
     */
    public function cancelJobRunWithOptions($workspaceId, $jobRunId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelJobRun',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/jobRuns/' . Url::percentEncode($jobRunId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CancelJobRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Terminates a running Spark job.
     *
     * @param request - CancelJobRunRequest
     *
     * @returns CancelJobRunResponse
     *
     * @param string              $workspaceId
     * @param string              $jobRunId
     * @param CancelJobRunRequest $request
     *
     * @return CancelJobRunResponse
     */
    public function cancelJobRun($workspaceId, $jobRunId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->cancelJobRunWithOptions($workspaceId, $jobRunId, $request, $headers, $runtime);
    }

    /**
     * Cancels a Spark application submitted by Kyuubi.
     *
     * @param request - CancelKyuubiSparkApplicationRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelKyuubiSparkApplicationResponse
     *
     * @param string                              $workspaceId
     * @param string                              $kyuubiServiceId
     * @param string                              $applicationId
     * @param CancelKyuubiSparkApplicationRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return CancelKyuubiSparkApplicationResponse
     */
    public function cancelKyuubiSparkApplicationWithOptions($workspaceId, $kyuubiServiceId, $applicationId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelKyuubiSparkApplication',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/kyuubi/' . Url::percentEncode($workspaceId) . '/' . Url::percentEncode($kyuubiServiceId) . '/application/' . Url::percentEncode($applicationId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CancelKyuubiSparkApplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels a Spark application submitted by Kyuubi.
     *
     * @param request - CancelKyuubiSparkApplicationRequest
     *
     * @returns CancelKyuubiSparkApplicationResponse
     *
     * @param string                              $workspaceId
     * @param string                              $kyuubiServiceId
     * @param string                              $applicationId
     * @param CancelKyuubiSparkApplicationRequest $request
     *
     * @return CancelKyuubiSparkApplicationResponse
     */
    public function cancelKyuubiSparkApplication($workspaceId, $kyuubiServiceId, $applicationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->cancelKyuubiSparkApplicationWithOptions($workspaceId, $kyuubiServiceId, $applicationId, $request, $headers, $runtime);
    }

    /**
     * Stops a Ray job.
     *
     * @param request - CancelRayJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelRayJobResponse
     *
     * @param string              $workspaceId
     * @param string              $submissionId
     * @param CancelRayJobRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CancelRayJobResponse
     */
    public function cancelRayJobWithOptions($workspaceId, $submissionId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'CancelRayJob',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/rayJob/' . Url::percentEncode($submissionId) . '/cancel',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CancelRayJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a Ray job.
     *
     * @param request - CancelRayJobRequest
     *
     * @returns CancelRayJobResponse
     *
     * @param string              $workspaceId
     * @param string              $submissionId
     * @param CancelRayJobRequest $request
     *
     * @return CancelRayJobResponse
     */
    public function cancelRayJob($workspaceId, $submissionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->cancelRayJobWithOptions($workspaceId, $submissionId, $request, $headers, $runtime);
    }

    /**
     * Updates the resource group of an instance.
     *
     * @param request - ChangeResourceGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChangeResourceGroupResponse
     *
     * @param ChangeResourceGroupRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ChangeResourceGroupResponse
     */
    public function changeResourceGroupWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceId) {
            @$query['resourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['resourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChangeResourceGroup',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/changeResourceGroup',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ChangeResourceGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the resource group of an instance.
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
        $headers = [];

        return $this->changeResourceGroupWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a Kyuubi Gateway.
     *
     * @param request - CreateKyuubiServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateKyuubiServiceResponse
     *
     * @param string                     $workspaceId
     * @param CreateKyuubiServiceRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return CreateKyuubiServiceResponse
     */
    public function createKyuubiServiceWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->computeInstance) {
            @$body['computeInstance'] = $request->computeInstance;
        }

        if (null !== $request->kyuubiConfigs) {
            @$body['kyuubiConfigs'] = $request->kyuubiConfigs;
        }

        if (null !== $request->kyuubiReleaseVersion) {
            @$body['kyuubiReleaseVersion'] = $request->kyuubiReleaseVersion;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->publicEndpointEnabled) {
            @$body['publicEndpointEnabled'] = $request->publicEndpointEnabled;
        }

        if (null !== $request->queue) {
            @$body['queue'] = $request->queue;
        }

        if (null !== $request->releaseVersion) {
            @$body['releaseVersion'] = $request->releaseVersion;
        }

        if (null !== $request->replica) {
            @$body['replica'] = $request->replica;
        }

        if (null !== $request->sparkConfigs) {
            @$body['sparkConfigs'] = $request->sparkConfigs;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateKyuubiService',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/kyuubi/' . Url::percentEncode($workspaceId) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateKyuubiServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Kyuubi Gateway.
     *
     * @param request - CreateKyuubiServiceRequest
     *
     * @returns CreateKyuubiServiceResponse
     *
     * @param string                     $workspaceId
     * @param CreateKyuubiServiceRequest $request
     *
     * @return CreateKyuubiServiceResponse
     */
    public function createKyuubiService($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createKyuubiServiceWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Creates a Kyuubi Gateway authentication token.
     *
     * @param request - CreateKyuubiTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateKyuubiTokenResponse
     *
     * @param string                   $workspaceId
     * @param string                   $kyuubiServiceId
     * @param CreateKyuubiTokenRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateKyuubiTokenResponse
     */
    public function createKyuubiTokenWithOptions($workspaceId, $kyuubiServiceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->autoExpireConfiguration) {
            @$body['autoExpireConfiguration'] = $request->autoExpireConfiguration;
        }

        if (null !== $request->memberArns) {
            @$body['memberArns'] = $request->memberArns;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->sparkRole) {
            @$body['sparkRole'] = $request->sparkRole;
        }

        if (null !== $request->token) {
            @$body['token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateKyuubiToken',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/kyuubiService/' . Url::percentEncode($kyuubiServiceId) . '/token',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateKyuubiTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Kyuubi Gateway authentication token.
     *
     * @param request - CreateKyuubiTokenRequest
     *
     * @returns CreateKyuubiTokenResponse
     *
     * @param string                   $workspaceId
     * @param string                   $kyuubiServiceId
     * @param CreateKyuubiTokenRequest $request
     *
     * @return CreateKyuubiTokenResponse
     */
    public function createKyuubiToken($workspaceId, $kyuubiServiceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createKyuubiTokenWithOptions($workspaceId, $kyuubiServiceId, $request, $headers, $runtime);
    }

    /**
     * Creates a Livy compute.
     *
     * @param request - CreateLivyComputeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLivyComputeResponse
     *
     * @param string                   $workspaceBizId
     * @param CreateLivyComputeRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateLivyComputeResponse
     */
    public function createLivyComputeWithOptions($workspaceBizId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->authType) {
            @$body['authType'] = $request->authType;
        }

        if (null !== $request->autoStartConfiguration) {
            @$body['autoStartConfiguration'] = $request->autoStartConfiguration;
        }

        if (null !== $request->autoStopConfiguration) {
            @$body['autoStopConfiguration'] = $request->autoStopConfiguration;
        }

        if (null !== $request->cpuLimit) {
            @$body['cpuLimit'] = $request->cpuLimit;
        }

        if (null !== $request->displayReleaseVersion) {
            @$body['displayReleaseVersion'] = $request->displayReleaseVersion;
        }

        if (null !== $request->enablePublic) {
            @$body['enablePublic'] = $request->enablePublic;
        }

        if (null !== $request->environmentId) {
            @$body['environmentId'] = $request->environmentId;
        }

        if (null !== $request->fusion) {
            @$body['fusion'] = $request->fusion;
        }

        if (null !== $request->livyReleaseVersion) {
            @$body['livyReleaseVersion'] = $request->livyReleaseVersion;
        }

        if (null !== $request->livyServerConf) {
            @$body['livyServerConf'] = $request->livyServerConf;
        }

        if (null !== $request->livyVersion) {
            @$body['livyVersion'] = $request->livyVersion;
        }

        if (null !== $request->memoryLimit) {
            @$body['memoryLimit'] = $request->memoryLimit;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->networkName) {
            @$body['networkName'] = $request->networkName;
        }

        if (null !== $request->queueName) {
            @$body['queueName'] = $request->queueName;
        }

        if (null !== $request->releaseVersion) {
            @$body['releaseVersion'] = $request->releaseVersion;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateLivyCompute',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceBizId) . '/livycompute',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateLivyComputeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Livy compute.
     *
     * @param request - CreateLivyComputeRequest
     *
     * @returns CreateLivyComputeResponse
     *
     * @param string                   $workspaceBizId
     * @param CreateLivyComputeRequest $request
     *
     * @return CreateLivyComputeResponse
     */
    public function createLivyCompute($workspaceBizId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createLivyComputeWithOptions($workspaceBizId, $request, $headers, $runtime);
    }

    /**
     * Creates a token for Livy Gateway.
     *
     * @param request - CreateLivyComputeTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLivyComputeTokenResponse
     *
     * @param string                        $workspaceBizId
     * @param string                        $livyComputeId
     * @param CreateLivyComputeTokenRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return CreateLivyComputeTokenResponse
     */
    public function createLivyComputeTokenWithOptions($workspaceBizId, $livyComputeId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->autoExpireConfiguration) {
            @$body['autoExpireConfiguration'] = $request->autoExpireConfiguration;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->token) {
            @$body['token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateLivyComputeToken',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceBizId) . '/livycompute/' . Url::percentEncode($livyComputeId) . '/token',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateLivyComputeTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a token for Livy Gateway.
     *
     * @param request - CreateLivyComputeTokenRequest
     *
     * @returns CreateLivyComputeTokenResponse
     *
     * @param string                        $workspaceBizId
     * @param string                        $livyComputeId
     * @param CreateLivyComputeTokenRequest $request
     *
     * @return CreateLivyComputeTokenResponse
     */
    public function createLivyComputeToken($workspaceBizId, $livyComputeId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createLivyComputeTokenWithOptions($workspaceBizId, $livyComputeId, $request, $headers, $runtime);
    }

    /**
     * Creates network connectivity.
     *
     * @param request - CreateNetworkServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNetworkServiceResponse
     *
     * @param string                      $workspaceId
     * @param CreateNetworkServiceRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateNetworkServiceResponse
     */
    public function createNetworkServiceWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['clientToken'] = $request->clientToken;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->securityGroupId) {
            @$body['securityGroupId'] = $request->securityGroupId;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        if (null !== $request->vpcId) {
            @$body['vpcId'] = $request->vpcId;
        }

        if (null !== $request->vswitchIds) {
            @$body['vswitchIds'] = $request->vswitchIds;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateNetworkService',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/networkServices',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateNetworkServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates network connectivity.
     *
     * @param request - CreateNetworkServiceRequest
     *
     * @returns CreateNetworkServiceResponse
     *
     * @param string                      $workspaceId
     * @param CreateNetworkServiceRequest $request
     *
     * @return CreateNetworkServiceResponse
     */
    public function createNetworkService($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createNetworkServiceWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Creates a workflow definition.
     *
     * @param tmpReq - CreateProcessDefinitionWithScheduleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateProcessDefinitionWithScheduleResponse
     *
     * @param string                                     $bizId
     * @param CreateProcessDefinitionWithScheduleRequest $tmpReq
     * @param string[]                                   $headers
     * @param RuntimeOptions                             $runtime
     *
     * @return CreateProcessDefinitionWithScheduleResponse
     */
    public function createProcessDefinitionWithScheduleWithOptions($bizId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateProcessDefinitionWithScheduleShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->globalParams) {
            $request->globalParamsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->globalParams, 'globalParams', 'json');
        }

        if (null !== $tmpReq->schedule) {
            $request->scheduleShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->schedule, 'schedule', 'json');
        }

        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'tags', 'json');
        }

        if (null !== $tmpReq->taskDefinitionJson) {
            $request->taskDefinitionJsonShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->taskDefinitionJson, 'taskDefinitionJson', 'json');
        }

        if (null !== $tmpReq->taskRelationJson) {
            $request->taskRelationJsonShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->taskRelationJson, 'taskRelationJson', 'json');
        }

        $query = [];
        if (null !== $request->alertEmailAddress) {
            @$query['alertEmailAddress'] = $request->alertEmailAddress;
        }

        if (null !== $request->description) {
            @$query['description'] = $request->description;
        }

        if (null !== $request->executionType) {
            @$query['executionType'] = $request->executionType;
        }

        if (null !== $request->globalParamsShrink) {
            @$query['globalParams'] = $request->globalParamsShrink;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->productNamespace) {
            @$query['productNamespace'] = $request->productNamespace;
        }

        if (null !== $request->publish) {
            @$query['publish'] = $request->publish;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->resourceQueue) {
            @$query['resourceQueue'] = $request->resourceQueue;
        }

        if (null !== $request->retryTimes) {
            @$query['retryTimes'] = $request->retryTimes;
        }

        if (null !== $request->runAs) {
            @$query['runAs'] = $request->runAs;
        }

        if (null !== $request->scheduleShrink) {
            @$query['schedule'] = $request->scheduleShrink;
        }

        if (null !== $request->tagsShrink) {
            @$query['tags'] = $request->tagsShrink;
        }

        if (null !== $request->taskDefinitionJsonShrink) {
            @$query['taskDefinitionJson'] = $request->taskDefinitionJsonShrink;
        }

        if (null !== $request->taskParallelism) {
            @$query['taskParallelism'] = $request->taskParallelism;
        }

        if (null !== $request->taskRelationJsonShrink) {
            @$query['taskRelationJson'] = $request->taskRelationJsonShrink;
        }

        if (null !== $request->timeout) {
            @$query['timeout'] = $request->timeout;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateProcessDefinitionWithSchedule',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/dolphinscheduler/projects/' . Url::percentEncode($bizId) . '/process-definition',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateProcessDefinitionWithScheduleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a workflow definition.
     *
     * @param request - CreateProcessDefinitionWithScheduleRequest
     *
     * @returns CreateProcessDefinitionWithScheduleResponse
     *
     * @param string                                     $bizId
     * @param CreateProcessDefinitionWithScheduleRequest $request
     *
     * @return CreateProcessDefinitionWithScheduleResponse
     */
    public function createProcessDefinitionWithSchedule($bizId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createProcessDefinitionWithScheduleWithOptions($bizId, $request, $headers, $runtime);
    }

    /**
     * Creates a Ray cluster.
     *
     * @param request - CreateRayClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRayClusterResponse
     *
     * @param string                  $workspaceId
     * @param CreateRayClusterRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CreateRayClusterResponse
     */
    public function createRayClusterWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayReleaseVersion) {
            @$body['displayReleaseVersion'] = $request->displayReleaseVersion;
        }

        if (null !== $request->enableMetricsUpload) {
            @$body['enableMetricsUpload'] = $request->enableMetricsUpload;
        }

        if (null !== $request->extraParam) {
            @$body['extraParam'] = $request->extraParam;
        }

        if (null !== $request->headSpec) {
            @$body['headSpec'] = $request->headSpec;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->networkServiceName) {
            @$body['networkServiceName'] = $request->networkServiceName;
        }

        if (null !== $request->slsLogStore) {
            @$body['slsLogStore'] = $request->slsLogStore;
        }

        if (null !== $request->slsProject) {
            @$body['slsProject'] = $request->slsProject;
        }

        if (null !== $request->volumeIds) {
            @$body['volumeIds'] = $request->volumeIds;
        }

        if (null !== $request->workerSpec) {
            @$body['workerSpec'] = $request->workerSpec;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateRayCluster',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/rayCluster',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateRayClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Ray cluster.
     *
     * @param request - CreateRayClusterRequest
     *
     * @returns CreateRayClusterResponse
     *
     * @param string                  $workspaceId
     * @param CreateRayClusterRequest $request
     *
     * @return CreateRayClusterResponse
     */
    public function createRayCluster($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createRayClusterWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Creates a ciphertext.
     *
     * @param request - CreateSecretValueRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSecretValueResponse
     *
     * @param string                   $workspaceId
     * @param CreateSecretValueRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateSecretValueResponse
     */
    public function createSecretValueWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->comment) {
            @$body['comment'] = $request->comment;
        }

        if (null !== $request->content) {
            @$body['content'] = $request->content;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSecretValue',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/secret',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateSecretValueResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a ciphertext.
     *
     * @param request - CreateSecretValueRequest
     *
     * @returns CreateSecretValueResponse
     *
     * @param string                   $workspaceId
     * @param CreateSecretValueRequest $request
     *
     * @return CreateSecretValueResponse
     */
    public function createSecretValue($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createSecretValueWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Creates a session.
     *
     * @param request - CreateSessionClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSessionClusterResponse
     *
     * @param string                      $workspaceId
     * @param CreateSessionClusterRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateSessionClusterResponse
     */
    public function createSessionClusterWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->applicationConfigs) {
            @$body['applicationConfigs'] = $request->applicationConfigs;
        }

        if (null !== $request->autoStartConfiguration) {
            @$body['autoStartConfiguration'] = $request->autoStartConfiguration;
        }

        if (null !== $request->autoStopConfiguration) {
            @$body['autoStopConfiguration'] = $request->autoStopConfiguration;
        }

        if (null !== $request->clientToken) {
            @$body['clientToken'] = $request->clientToken;
        }

        if (null !== $request->displayReleaseVersion) {
            @$body['displayReleaseVersion'] = $request->displayReleaseVersion;
        }

        if (null !== $request->envId) {
            @$body['envId'] = $request->envId;
        }

        if (null !== $request->fusion) {
            @$body['fusion'] = $request->fusion;
        }

        if (null !== $request->kind) {
            @$body['kind'] = $request->kind;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->publicEndpointEnabled) {
            @$body['publicEndpointEnabled'] = $request->publicEndpointEnabled;
        }

        if (null !== $request->queueName) {
            @$body['queueName'] = $request->queueName;
        }

        if (null !== $request->releaseVersion) {
            @$body['releaseVersion'] = $request->releaseVersion;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSessionCluster',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/sessionClusters',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateSessionClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a session.
     *
     * @param request - CreateSessionClusterRequest
     *
     * @returns CreateSessionClusterResponse
     *
     * @param string                      $workspaceId
     * @param CreateSessionClusterRequest $request
     *
     * @return CreateSessionClusterResponse
     */
    public function createSessionCluster($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createSessionClusterWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Creates a SQL query.
     *
     * @param request - CreateSqlStatementRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSqlStatementResponse
     *
     * @param string                    $workspaceId
     * @param CreateSqlStatementRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateSqlStatementResponse
     */
    public function createSqlStatementWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->codeContent) {
            @$body['codeContent'] = $request->codeContent;
        }

        if (null !== $request->defaultCatalog) {
            @$body['defaultCatalog'] = $request->defaultCatalog;
        }

        if (null !== $request->defaultDatabase) {
            @$body['defaultDatabase'] = $request->defaultDatabase;
        }

        if (null !== $request->limit) {
            @$body['limit'] = $request->limit;
        }

        if (null !== $request->sqlComputeId) {
            @$body['sqlComputeId'] = $request->sqlComputeId;
        }

        if (null !== $request->taskBizId) {
            @$body['taskBizId'] = $request->taskBizId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSqlStatement',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceId) . '/statement',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateSqlStatementResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a SQL query.
     *
     * @param request - CreateSqlStatementRequest
     *
     * @returns CreateSqlStatementResponse
     *
     * @param string                    $workspaceId
     * @param CreateSqlStatementRequest $request
     *
     * @return CreateSqlStatementResponse
     */
    public function createSqlStatement($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createSqlStatementWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Creates a workspace.
     *
     * @param request - CreateWorkspaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateWorkspaceResponse
     *
     * @param CreateWorkspaceRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return CreateWorkspaceResponse
     */
    public function createWorkspaceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->autoRenew) {
            @$body['autoRenew'] = $request->autoRenew;
        }

        if (null !== $request->autoRenewPeriod) {
            @$body['autoRenewPeriod'] = $request->autoRenewPeriod;
        }

        if (null !== $request->autoRenewPeriodUnit) {
            @$body['autoRenewPeriodUnit'] = $request->autoRenewPeriodUnit;
        }

        if (null !== $request->autoStartSessionCluster) {
            @$body['autoStartSessionCluster'] = $request->autoStartSessionCluster;
        }

        if (null !== $request->clientToken) {
            @$body['clientToken'] = $request->clientToken;
        }

        if (null !== $request->dlfCatalogId) {
            @$body['dlfCatalogId'] = $request->dlfCatalogId;
        }

        if (null !== $request->dlfType) {
            @$body['dlfType'] = $request->dlfType;
        }

        if (null !== $request->duration) {
            @$body['duration'] = $request->duration;
        }

        if (null !== $request->gpuSpec) {
            @$body['gpuSpec'] = $request->gpuSpec;
        }

        if (null !== $request->ossBucket) {
            @$body['ossBucket'] = $request->ossBucket;
        }

        if (null !== $request->paymentDurationUnit) {
            @$body['paymentDurationUnit'] = $request->paymentDurationUnit;
        }

        if (null !== $request->paymentType) {
            @$body['paymentType'] = $request->paymentType;
        }

        if (null !== $request->promotionOptionNo) {
            @$body['promotionOptionNo'] = $request->promotionOptionNo;
        }

        if (null !== $request->ramRoleName) {
            @$body['ramRoleName'] = $request->ramRoleName;
        }

        if (null !== $request->releaseType) {
            @$body['releaseType'] = $request->releaseType;
        }

        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceSpec) {
            @$body['resourceSpec'] = $request->resourceSpec;
        }

        if (null !== $request->tag) {
            @$body['tag'] = $request->tag;
        }

        if (null !== $request->workspaceName) {
            @$body['workspaceName'] = $request->workspaceName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateWorkspace',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a workspace.
     *
     * @param request - CreateWorkspaceRequest
     *
     * @returns CreateWorkspaceResponse
     *
     * @param CreateWorkspaceRequest $request
     *
     * @return CreateWorkspaceResponse
     */
    public function createWorkspace($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createWorkspaceWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a workspace queue.
     *
     * @remarks
     * Creates a queue in a specified workspace. You can use resourceSpec.exclusive and resourceSpec.minCu to declare exclusivity and reserved capacity for a CPU sub-queue.
     *
     * @param request - CreateWorkspaceQueueRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateWorkspaceQueueResponse
     *
     * @param CreateWorkspaceQueueRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateWorkspaceQueueResponse
     */
    public function createWorkspaceQueueWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->gpuSpec) {
            @$body['gpuSpec'] = $request->gpuSpec;
        }

        if (null !== $request->instanceId) {
            @$body['instanceId'] = $request->instanceId;
        }

        if (null !== $request->paymentType) {
            @$body['paymentType'] = $request->paymentType;
        }

        if (null !== $request->preheat) {
            @$body['preheat'] = $request->preheat;
        }

        if (null !== $request->queueCategory) {
            @$body['queueCategory'] = $request->queueCategory;
        }

        if (null !== $request->resourceSpec) {
            @$body['resourceSpec'] = $request->resourceSpec;
        }

        if (null !== $request->workspaceId) {
            @$body['workspaceId'] = $request->workspaceId;
        }

        if (null !== $request->workspaceQueueName) {
            @$body['workspaceQueueName'] = $request->workspaceQueueName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateWorkspaceQueue',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/queues',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateWorkspaceQueueResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a workspace queue.
     *
     * @remarks
     * Creates a queue in a specified workspace. You can use resourceSpec.exclusive and resourceSpec.minCu to declare exclusivity and reserved capacity for a CPU sub-queue.
     *
     * @param request - CreateWorkspaceQueueRequest
     *
     * @returns CreateWorkspaceQueueResponse
     *
     * @param CreateWorkspaceQueueRequest $request
     *
     * @return CreateWorkspaceQueueResponse
     */
    public function createWorkspaceQueue($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createWorkspaceQueueWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes a Kyuubi gateway.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteKyuubiServiceResponse
     *
     * @param string         $workspaceId
     * @param string         $kyuubiServiceId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteKyuubiServiceResponse
     */
    public function deleteKyuubiServiceWithOptions($workspaceId, $kyuubiServiceId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteKyuubiService',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/kyuubi/' . Url::percentEncode($workspaceId) . '/' . Url::percentEncode($kyuubiServiceId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteKyuubiServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Kyuubi gateway.
     *
     * @returns DeleteKyuubiServiceResponse
     *
     * @param string $workspaceId
     * @param string $kyuubiServiceId
     *
     * @return DeleteKyuubiServiceResponse
     */
    public function deleteKyuubiService($workspaceId, $kyuubiServiceId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteKyuubiServiceWithOptions($workspaceId, $kyuubiServiceId, $headers, $runtime);
    }

    /**
     * Deletes the Kyuubi Gateway authentication token.
     *
     * @param request - DeleteKyuubiTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteKyuubiTokenResponse
     *
     * @param string                   $workspaceId
     * @param string                   $kyuubiServiceId
     * @param string                   $tokenId
     * @param DeleteKyuubiTokenRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteKyuubiTokenResponse
     */
    public function deleteKyuubiTokenWithOptions($workspaceId, $kyuubiServiceId, $tokenId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteKyuubiToken',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/kyuubiService/' . Url::percentEncode($kyuubiServiceId) . '/token/' . Url::percentEncode($tokenId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteKyuubiTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the Kyuubi Gateway authentication token.
     *
     * @param request - DeleteKyuubiTokenRequest
     *
     * @returns DeleteKyuubiTokenResponse
     *
     * @param string                   $workspaceId
     * @param string                   $kyuubiServiceId
     * @param string                   $tokenId
     * @param DeleteKyuubiTokenRequest $request
     *
     * @return DeleteKyuubiTokenResponse
     */
    public function deleteKyuubiToken($workspaceId, $kyuubiServiceId, $tokenId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteKyuubiTokenWithOptions($workspaceId, $kyuubiServiceId, $tokenId, $request, $headers, $runtime);
    }

    /**
     * Deletes a Livy gateway.
     *
     * @param request - DeleteLivyComputeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteLivyComputeResponse
     *
     * @param string                   $workspaceBizId
     * @param string                   $livyComputeId
     * @param DeleteLivyComputeRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteLivyComputeResponse
     */
    public function deleteLivyComputeWithOptions($workspaceBizId, $livyComputeId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteLivyCompute',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceBizId) . '/livycompute/' . Url::percentEncode($livyComputeId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteLivyComputeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Livy gateway.
     *
     * @param request - DeleteLivyComputeRequest
     *
     * @returns DeleteLivyComputeResponse
     *
     * @param string                   $workspaceBizId
     * @param string                   $livyComputeId
     * @param DeleteLivyComputeRequest $request
     *
     * @return DeleteLivyComputeResponse
     */
    public function deleteLivyCompute($workspaceBizId, $livyComputeId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteLivyComputeWithOptions($workspaceBizId, $livyComputeId, $request, $headers, $runtime);
    }

    /**
     * Deletes a Livy Gateway token.
     *
     * @param request - DeleteLivyComputeTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteLivyComputeTokenResponse
     *
     * @param string                        $workspaceBizId
     * @param string                        $livyComputeId
     * @param string                        $tokenId
     * @param DeleteLivyComputeTokenRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteLivyComputeTokenResponse
     */
    public function deleteLivyComputeTokenWithOptions($workspaceBizId, $livyComputeId, $tokenId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteLivyComputeToken',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceBizId) . '/livycompute/' . Url::percentEncode($livyComputeId) . '/token/' . Url::percentEncode($tokenId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteLivyComputeTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Livy Gateway token.
     *
     * @param request - DeleteLivyComputeTokenRequest
     *
     * @returns DeleteLivyComputeTokenResponse
     *
     * @param string                        $workspaceBizId
     * @param string                        $livyComputeId
     * @param string                        $tokenId
     * @param DeleteLivyComputeTokenRequest $request
     *
     * @return DeleteLivyComputeTokenResponse
     */
    public function deleteLivyComputeToken($workspaceBizId, $livyComputeId, $tokenId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteLivyComputeTokenWithOptions($workspaceBizId, $livyComputeId, $tokenId, $request, $headers, $runtime);
    }

    /**
     * Deletes a Ray cluster.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteRayClusterResponse
     *
     * @param string         $workspaceId
     * @param string         $clusterId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteRayClusterResponse
     */
    public function deleteRayClusterWithOptions($workspaceId, $clusterId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteRayCluster',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/rayCluster/' . Url::percentEncode($clusterId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteRayClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Ray cluster.
     *
     * @returns DeleteRayClusterResponse
     *
     * @param string $workspaceId
     * @param string $clusterId
     *
     * @return DeleteRayClusterResponse
     */
    public function deleteRayCluster($workspaceId, $clusterId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteRayClusterWithOptions($workspaceId, $clusterId, $headers, $runtime);
    }

    /**
     * Deletes the ciphertext.
     *
     * @param request - DeleteSecretValueRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSecretValueResponse
     *
     * @param string                   $workspaceId
     * @param string                   $secretId
     * @param DeleteSecretValueRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteSecretValueResponse
     */
    public function deleteSecretValueWithOptions($workspaceId, $secretId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteSecretValue',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/secret/' . Url::percentEncode($secretId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteSecretValueResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the ciphertext.
     *
     * @param request - DeleteSecretValueRequest
     *
     * @returns DeleteSecretValueResponse
     *
     * @param string                   $workspaceId
     * @param string                   $secretId
     * @param DeleteSecretValueRequest $request
     *
     * @return DeleteSecretValueResponse
     */
    public function deleteSecretValue($workspaceId, $secretId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteSecretValueWithOptions($workspaceId, $secretId, $request, $headers, $runtime);
    }

    /**
     * Deletes a workspace.
     *
     * @param request - DeleteWorkspaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteWorkspaceResponse
     *
     * @param string                 $workspaceId
     * @param DeleteWorkspaceRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteWorkspaceResponse
     */
    public function deleteWorkspaceWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteWorkspace',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a workspace.
     *
     * @param request - DeleteWorkspaceRequest
     *
     * @returns DeleteWorkspaceResponse
     *
     * @param string                 $workspaceId
     * @param DeleteWorkspaceRequest $request
     *
     * @return DeleteWorkspaceResponse
     */
    public function deleteWorkspace($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteWorkspaceWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Deletes a workspace queue.
     *
     * @param request - DeleteWorkspaceQueueRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteWorkspaceQueueResponse
     *
     * @param string                      $workspaceId
     * @param string                      $workspaceQueueName
     * @param DeleteWorkspaceQueueRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteWorkspaceQueueResponse
     */
    public function deleteWorkspaceQueueWithOptions($workspaceId, $workspaceQueueName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteWorkspaceQueue',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/queues/' . Url::percentEncode($workspaceQueueName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteWorkspaceQueueResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a workspace queue.
     *
     * @param request - DeleteWorkspaceQueueRequest
     *
     * @returns DeleteWorkspaceQueueResponse
     *
     * @param string                      $workspaceId
     * @param string                      $workspaceQueueName
     * @param DeleteWorkspaceQueueRequest $request
     *
     * @return DeleteWorkspaceQueueResponse
     */
    public function deleteWorkspaceQueue($workspaceId, $workspaceQueueName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteWorkspaceQueueWithOptions($workspaceId, $workspaceQueueName, $request, $headers, $runtime);
    }

    /**
     * Modifies a workspace queue.
     *
     * @remarks
     * Modifies the queue of a specified workspace. Submit only the fields that need to be changed. Unsubmitted exclusive-related fields retain their original values.
     *
     * @param request - EditWorkspaceQueueRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EditWorkspaceQueueResponse
     *
     * @param EditWorkspaceQueueRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return EditWorkspaceQueueResponse
     */
    public function editWorkspaceQueueWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->environments) {
            @$body['environments'] = $request->environments;
        }

        if (null !== $request->gpuSpec) {
            @$body['gpuSpec'] = $request->gpuSpec;
        }

        if (null !== $request->instanceId) {
            @$body['instanceId'] = $request->instanceId;
        }

        if (null !== $request->resourceSpec) {
            @$body['resourceSpec'] = $request->resourceSpec;
        }

        if (null !== $request->workspaceId) {
            @$body['workspaceId'] = $request->workspaceId;
        }

        if (null !== $request->workspaceQueueName) {
            @$body['workspaceQueueName'] = $request->workspaceQueueName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'EditWorkspaceQueue',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/queues/action/edit',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return EditWorkspaceQueueResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies a workspace queue.
     *
     * @remarks
     * Modifies the queue of a specified workspace. Submit only the fields that need to be changed. Unsubmitted exclusive-related fields retain their original values.
     *
     * @param request - EditWorkspaceQueueRequest
     *
     * @returns EditWorkspaceQueueResponse
     *
     * @param EditWorkspaceQueueRequest $request
     *
     * @return EditWorkspaceQueueResponse
     */
    public function editWorkspaceQueue($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->editWorkspaceQueueWithOptions($request, $headers, $runtime);
    }

    /**
     * Publishes a workflow and its schedule.
     *
     * @param request - GenerateTaskCodesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateTaskCodesResponse
     *
     * @param string                   $bizId
     * @param GenerateTaskCodesRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GenerateTaskCodesResponse
     */
    public function generateTaskCodesWithOptions($bizId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->genNum) {
            @$query['genNum'] = $request->genNum;
        }

        if (null !== $request->productNamespace) {
            @$query['productNamespace'] = $request->productNamespace;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GenerateTaskCodes',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/dolphinscheduler/projects/' . Url::percentEncode($bizId) . '/task-definition/gen-task-codes',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GenerateTaskCodesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Publishes a workflow and its schedule.
     *
     * @param request - GenerateTaskCodesRequest
     *
     * @returns GenerateTaskCodesResponse
     *
     * @param string                   $bizId
     * @param GenerateTaskCodesRequest $request
     *
     * @return GenerateTaskCodesResponse
     */
    public function generateTaskCodes($bizId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->generateTaskCodesWithOptions($bizId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the status of AI Hub.
     *
     * @param request - GetAICenterStateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAICenterStateResponse
     *
     * @param string                  $workspaceId
     * @param GetAICenterStateRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetAICenterStateResponse
     */
    public function getAICenterStateWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetAICenterState',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/aicenter',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAICenterStateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the status of AI Hub.
     *
     * @param request - GetAICenterStateRequest
     *
     * @returns GetAICenterStateResponse
     *
     * @param string                  $workspaceId
     * @param GetAICenterStateRequest $request
     *
     * @return GetAICenterStateResponse
     */
    public function getAICenterState($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAICenterStateWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a cache cluster.
     *
     * @param request - GetCacheClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCacheClusterResponse
     *
     * @param string                 $cacheClusterId
     * @param GetCacheClusterRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetCacheClusterResponse
     */
    public function getCacheClusterWithOptions($cacheClusterId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCacheCluster',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/cache/' . Url::percentEncode($cacheClusterId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCacheClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a cache cluster.
     *
     * @param request - GetCacheClusterRequest
     *
     * @returns GetCacheClusterResponse
     *
     * @param string                 $cacheClusterId
     * @param GetCacheClusterRequest $request
     *
     * @return GetCacheClusterResponse
     */
    public function getCacheCluster($cacheClusterId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCacheClusterWithOptions($cacheClusterId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the CU hours of a workspace queue.
     *
     * @param request - GetCuHoursRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCuHoursResponse
     *
     * @param string            $workspaceId
     * @param string            $queue
     * @param GetCuHoursRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return GetCuHoursResponse
     */
    public function getCuHoursWithOptions($workspaceId, $queue, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCuHours',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/metric/cuHours/' . Url::percentEncode($queue) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCuHoursResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the CU hours of a workspace queue.
     *
     * @param request - GetCuHoursRequest
     *
     * @returns GetCuHoursResponse
     *
     * @param string            $workspaceId
     * @param string            $queue
     * @param GetCuHoursRequest $request
     *
     * @return GetCuHoursResponse
     */
    public function getCuHours($workspaceId, $queue, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCuHoursWithOptions($workspaceId, $queue, $request, $headers, $runtime);
    }

    /**
     * Retrieves the diagnostic information for a Serverless Spark job.
     *
     * @param request - GetDoctorApplicationRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDoctorApplicationResponse
     *
     * @param string                      $workspaceId
     * @param string                      $runId
     * @param GetDoctorApplicationRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return GetDoctorApplicationResponse
     */
    public function getDoctorApplicationWithOptions($workspaceId, $runId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->locale) {
            @$query['locale'] = $request->locale;
        }

        if (null !== $request->queryTime) {
            @$query['queryTime'] = $request->queryTime;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDoctorApplication',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/runs/' . Url::percentEncode($runId) . '/action/getDoctorApplication',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDoctorApplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the diagnostic information for a Serverless Spark job.
     *
     * @param request - GetDoctorApplicationRequest
     *
     * @returns GetDoctorApplicationResponse
     *
     * @param string                      $workspaceId
     * @param string                      $runId
     * @param GetDoctorApplicationRequest $request
     *
     * @return GetDoctorApplicationResponse
     */
    public function getDoctorApplication($workspaceId, $runId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDoctorApplicationWithOptions($workspaceId, $runId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a job run.
     *
     * @param request - GetJobRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobRunResponse
     *
     * @param string           $workspaceId
     * @param string           $jobRunId
     * @param GetJobRunRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetJobRunResponse
     */
    public function getJobRunWithOptions($workspaceId, $jobRunId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetJobRun',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/jobRuns/' . Url::percentEncode($jobRunId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a job run.
     *
     * @param request - GetJobRunRequest
     *
     * @returns GetJobRunResponse
     *
     * @param string           $workspaceId
     * @param string           $jobRunId
     * @param GetJobRunRequest $request
     *
     * @return GetJobRunResponse
     */
    public function getJobRun($workspaceId, $jobRunId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobRunWithOptions($workspaceId, $jobRunId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the Kyuubi Gateway.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetKyuubiServiceResponse
     *
     * @param string         $workspaceId
     * @param string         $kyuubiServiceId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetKyuubiServiceResponse
     */
    public function getKyuubiServiceWithOptions($workspaceId, $kyuubiServiceId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetKyuubiService',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/kyuubi/' . Url::percentEncode($workspaceId) . '/' . Url::percentEncode($kyuubiServiceId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetKyuubiServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the Kyuubi Gateway.
     *
     * @returns GetKyuubiServiceResponse
     *
     * @param string $workspaceId
     * @param string $kyuubiServiceId
     *
     * @return GetKyuubiServiceResponse
     */
    public function getKyuubiService($workspaceId, $kyuubiServiceId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getKyuubiServiceWithOptions($workspaceId, $kyuubiServiceId, $headers, $runtime);
    }

    /**
     * Retrieves the Kyuubi Gateway authentication token.
     *
     * @param request - GetKyuubiTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetKyuubiTokenResponse
     *
     * @param string                $workspaceId
     * @param string                $kyuubiServiceId
     * @param string                $tokenId
     * @param GetKyuubiTokenRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetKyuubiTokenResponse
     */
    public function getKyuubiTokenWithOptions($workspaceId, $kyuubiServiceId, $tokenId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetKyuubiToken',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/kyuubiService/' . Url::percentEncode($kyuubiServiceId) . '/token/' . Url::percentEncode($tokenId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetKyuubiTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the Kyuubi Gateway authentication token.
     *
     * @param request - GetKyuubiTokenRequest
     *
     * @returns GetKyuubiTokenResponse
     *
     * @param string                $workspaceId
     * @param string                $kyuubiServiceId
     * @param string                $tokenId
     * @param GetKyuubiTokenRequest $request
     *
     * @return GetKyuubiTokenResponse
     */
    public function getKyuubiToken($workspaceId, $kyuubiServiceId, $tokenId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getKyuubiTokenWithOptions($workspaceId, $kyuubiServiceId, $tokenId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a Livy gateway.
     *
     * @param request - GetLivyComputeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLivyComputeResponse
     *
     * @param string                $workspaceBizId
     * @param string                $livyComputeId
     * @param GetLivyComputeRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetLivyComputeResponse
     */
    public function getLivyComputeWithOptions($workspaceBizId, $livyComputeId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetLivyCompute',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceBizId) . '/livycompute/' . Url::percentEncode($livyComputeId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLivyComputeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a Livy gateway.
     *
     * @param request - GetLivyComputeRequest
     *
     * @returns GetLivyComputeResponse
     *
     * @param string                $workspaceBizId
     * @param string                $livyComputeId
     * @param GetLivyComputeRequest $request
     *
     * @return GetLivyComputeResponse
     */
    public function getLivyCompute($workspaceBizId, $livyComputeId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getLivyComputeWithOptions($workspaceBizId, $livyComputeId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the token for the Livy Gateway.
     *
     * @param request - GetLivyComputeTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLivyComputeTokenResponse
     *
     * @param string                     $workspaceBizId
     * @param string                     $livyComputeId
     * @param string                     $tokenId
     * @param GetLivyComputeTokenRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetLivyComputeTokenResponse
     */
    public function getLivyComputeTokenWithOptions($workspaceBizId, $livyComputeId, $tokenId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetLivyComputeToken',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceBizId) . '/livycompute/' . Url::percentEncode($livyComputeId) . '/token/' . Url::percentEncode($tokenId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLivyComputeTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the token for the Livy Gateway.
     *
     * @param request - GetLivyComputeTokenRequest
     *
     * @returns GetLivyComputeTokenResponse
     *
     * @param string                     $workspaceBizId
     * @param string                     $livyComputeId
     * @param string                     $tokenId
     * @param GetLivyComputeTokenRequest $request
     *
     * @return GetLivyComputeTokenResponse
     */
    public function getLivyComputeToken($workspaceBizId, $livyComputeId, $tokenId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getLivyComputeTokenWithOptions($workspaceBizId, $livyComputeId, $tokenId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a Ray cluster.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRayClusterResponse
     *
     * @param string         $workspaceId
     * @param string         $clusterId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetRayClusterResponse
     */
    public function getRayClusterWithOptions($workspaceId, $clusterId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetRayCluster',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/rayCluster/' . Url::percentEncode($clusterId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRayClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a Ray cluster.
     *
     * @returns GetRayClusterResponse
     *
     * @param string $workspaceId
     * @param string $clusterId
     *
     * @return GetRayClusterResponse
     */
    public function getRayCluster($workspaceId, $clusterId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRayClusterWithOptions($workspaceId, $clusterId, $headers, $runtime);
    }

    /**
     * Retrieves Ray job information.
     *
     * @param request - GetRayJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRayJobResponse
     *
     * @param string           $workspaceId
     * @param string           $submissionId
     * @param GetRayJobRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetRayJobResponse
     */
    public function getRayJobWithOptions($workspaceId, $submissionId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetRayJob',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/rayJob/' . Url::percentEncode($submissionId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRayJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves Ray job information.
     *
     * @param request - GetRayJobRequest
     *
     * @returns GetRayJobResponse
     *
     * @param string           $workspaceId
     * @param string           $submissionId
     * @param GetRayJobRequest $request
     *
     * @return GetRayJobResponse
     */
    public function getRayJob($workspaceId, $submissionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRayJobWithOptions($workspaceId, $submissionId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the log of a Ray job.
     *
     * @param request - GetRayLogRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRayLogResponse
     *
     * @param string           $workspaceId
     * @param string           $instanceId
     * @param GetRayLogRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetRayLogResponse
     */
    public function getRayLogWithOptions($workspaceId, $instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bucketName) {
            @$query['bucketName'] = $request->bucketName;
        }

        if (null !== $request->path) {
            @$query['path'] = $request->path;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetRayLog',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceId) . '/ray/' . Url::percentEncode($instanceId) . '/log',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRayLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the log of a Ray job.
     *
     * @param request - GetRayLogRequest
     *
     * @returns GetRayLogResponse
     *
     * @param string           $workspaceId
     * @param string           $instanceId
     * @param GetRayLogRequest $request
     *
     * @return GetRayLogResponse
     */
    public function getRayLog($workspaceId, $instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRayLogWithOptions($workspaceId, $instanceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the configuration of a Spark task.
     *
     * @param request - GetRunConfigurationRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRunConfigurationResponse
     *
     * @param string                     $workspaceId
     * @param string                     $runId
     * @param GetRunConfigurationRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetRunConfigurationResponse
     */
    public function getRunConfigurationWithOptions($workspaceId, $runId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetRunConfiguration',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/runs/' . Url::percentEncode($runId) . '/action/getRunConfiguration',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRunConfigurationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the configuration of a Spark task.
     *
     * @param request - GetRunConfigurationRequest
     *
     * @returns GetRunConfigurationResponse
     *
     * @param string                     $workspaceId
     * @param string                     $runId
     * @param GetRunConfigurationRequest $request
     *
     * @return GetRunConfigurationResponse
     */
    public function getRunConfiguration($workspaceId, $runId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRunConfigurationWithOptions($workspaceId, $runId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a session.
     *
     * @param request - GetSessionClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSessionClusterResponse
     *
     * @param string                   $workspaceId
     * @param string                   $sessionClusterId
     * @param GetSessionClusterRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetSessionClusterResponse
     */
    public function getSessionClusterWithOptions($workspaceId, $sessionClusterId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSessionCluster',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/sessionClusters/' . Url::percentEncode($sessionClusterId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSessionClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a session.
     *
     * @param request - GetSessionClusterRequest
     *
     * @returns GetSessionClusterResponse
     *
     * @param string                   $workspaceId
     * @param string                   $sessionClusterId
     * @param GetSessionClusterRequest $request
     *
     * @return GetSessionClusterResponse
     */
    public function getSessionCluster($workspaceId, $sessionClusterId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSessionClusterWithOptions($workspaceId, $sessionClusterId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of an SQL query.
     *
     * @param request - GetSqlStatementRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSqlStatementResponse
     *
     * @param string                 $workspaceId
     * @param string                 $statementId
     * @param GetSqlStatementRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetSqlStatementResponse
     */
    public function getSqlStatementWithOptions($workspaceId, $statementId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSqlStatement',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceId) . '/statement/' . Url::percentEncode($statementId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSqlStatementResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of an SQL query.
     *
     * @param request - GetSqlStatementRequest
     *
     * @returns GetSqlStatementResponse
     *
     * @param string                 $workspaceId
     * @param string                 $statementId
     * @param GetSqlStatementRequest $request
     *
     * @return GetSqlStatementResponse
     */
    public function getSqlStatement($workspaceId, $statementId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSqlStatementWithOptions($workspaceId, $statementId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a task template.
     *
     * @param request - GetTemplateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTemplateResponse
     *
     * @param string             $workspaceBizId
     * @param GetTemplateRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return GetTemplateResponse
     */
    public function getTemplateWithOptions($workspaceBizId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->templateBizId) {
            @$query['templateBizId'] = $request->templateBizId;
        }

        if (null !== $request->templateType) {
            @$query['templateType'] = $request->templateType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTemplate',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceBizId) . '/template',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a task template.
     *
     * @param request - GetTemplateRequest
     *
     * @returns GetTemplateResponse
     *
     * @param string             $workspaceBizId
     * @param GetTemplateRequest $request
     *
     * @return GetTemplateResponse
     */
    public function getTemplate($workspaceBizId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTemplateWithOptions($workspaceBizId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a workspace.
     *
     * @param request - GetWorkspaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWorkspaceResponse
     *
     * @param string              $workspaceId
     * @param GetWorkspaceRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetWorkspaceResponse
     */
    public function getWorkspaceWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetWorkspace',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a workspace.
     *
     * @param request - GetWorkspaceRequest
     *
     * @returns GetWorkspaceResponse
     *
     * @param string              $workspaceId
     * @param GetWorkspaceRequest $request
     *
     * @return GetWorkspaceResponse
     */
    public function getWorkspace($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getWorkspaceWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a workspace operation.
     *
     * @param request - GetWorkspaceOperationRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWorkspaceOperationResponse
     *
     * @param string                       $workspaceId
     * @param GetWorkspaceOperationRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return GetWorkspaceOperationResponse
     */
    public function getWorkspaceOperationWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->operationId) {
            @$query['operationId'] = $request->operationId;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetWorkspaceOperation',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/action/getWorkspaceOperation',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetWorkspaceOperationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a workspace operation.
     *
     * @param request - GetWorkspaceOperationRequest
     *
     * @returns GetWorkspaceOperationResponse
     *
     * @param string                       $workspaceId
     * @param GetWorkspaceOperationRequest $request
     *
     * @return GetWorkspaceOperationResponse
     */
    public function getWorkspaceOperation($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getWorkspaceOperationWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Grants the specified role permissions to users.
     *
     * @param request - GrantRoleToUsersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GrantRoleToUsersResponse
     *
     * @param GrantRoleToUsersRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GrantRoleToUsersResponse
     */
    public function grantRoleToUsersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->roleArn) {
            @$body['roleArn'] = $request->roleArn;
        }

        if (null !== $request->userArns) {
            @$body['userArns'] = $request->userArns;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GrantRoleToUsers',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/auth/roles/grant',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GrantRoleToUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants the specified role permissions to users.
     *
     * @param request - GrantRoleToUsersRequest
     *
     * @returns GrantRoleToUsersResponse
     *
     * @param GrantRoleToUsersRequest $request
     *
     * @return GrantRoleToUsersResponse
     */
    public function grantRoleToUsers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->grantRoleToUsersWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of data catalogs.
     *
     * @param request - ListCatalogsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCatalogsResponse
     *
     * @param string              $workspaceId
     * @param ListCatalogsRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListCatalogsResponse
     */
    public function listCatalogsWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->environment) {
            @$query['environment'] = $request->environment;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCatalogs',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/catalogs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListCatalogsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of data catalogs.
     *
     * @param request - ListCatalogsRequest
     *
     * @returns ListCatalogsResponse
     *
     * @param string              $workspaceId
     * @param ListCatalogsRequest $request
     *
     * @return ListCatalogsResponse
     */
    public function listCatalogs($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listCatalogsWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Lists the log files of a job executor.
     *
     * @param request - ListExecutorLogsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListExecutorLogsResponse
     *
     * @param string                  $workspaceId
     * @param string                  $jobRunId
     * @param string                  $executorId
     * @param ListExecutorLogsRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListExecutorLogsResponse
     */
    public function listExecutorLogsWithOptions($workspaceId, $jobRunId, $executorId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->logType) {
            @$query['logType'] = $request->logType;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListExecutorLogs',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/jobRuns/' . Url::percentEncode($jobRunId) . '/executors/' . Url::percentEncode($executorId) . '/logs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListExecutorLogsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the log files of a job executor.
     *
     * @param request - ListExecutorLogsRequest
     *
     * @returns ListExecutorLogsResponse
     *
     * @param string                  $workspaceId
     * @param string                  $jobRunId
     * @param string                  $executorId
     * @param ListExecutorLogsRequest $request
     *
     * @return ListExecutorLogsResponse
     */
    public function listExecutorLogs($workspaceId, $jobRunId, $executorId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listExecutorLogsWithOptions($workspaceId, $jobRunId, $executorId, $request, $headers, $runtime);
    }

    /**
     * Lists the executors of a job.
     *
     * @param request - ListJobExecutorsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListJobExecutorsResponse
     *
     * @param string                  $workspaceId
     * @param string                  $jobRunId
     * @param ListJobExecutorsRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListJobExecutorsResponse
     */
    public function listJobExecutorsWithOptions($workspaceId, $jobRunId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->executorType) {
            @$query['executorType'] = $request->executorType;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListJobExecutors',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/jobRuns/' . Url::percentEncode($jobRunId) . '/executors',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListJobExecutorsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the executors of a job.
     *
     * @param request - ListJobExecutorsRequest
     *
     * @returns ListJobExecutorsResponse
     *
     * @param string                  $workspaceId
     * @param string                  $jobRunId
     * @param ListJobExecutorsRequest $request
     *
     * @return ListJobExecutorsResponse
     */
    public function listJobExecutors($workspaceId, $jobRunId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listJobExecutorsWithOptions($workspaceId, $jobRunId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of Spark job runs.
     *
     * @param tmpReq - ListJobRunsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListJobRunsResponse
     *
     * @param string             $workspaceId
     * @param ListJobRunsRequest $tmpReq
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListJobRunsResponse
     */
    public function listJobRunsWithOptions($workspaceId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListJobRunsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->endTime) {
            $request->endTimeShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->endTime, 'endTime', 'json');
        }

        if (null !== $tmpReq->startTime) {
            $request->startTimeShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->startTime, 'startTime', 'json');
        }

        if (null !== $tmpReq->states) {
            $request->statesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->states, 'states', 'json');
        }

        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'tags', 'json');
        }

        $query = [];
        if (null !== $request->applicationConfigs) {
            @$query['applicationConfigs'] = $request->applicationConfigs;
        }

        if (null !== $request->creator) {
            @$query['creator'] = $request->creator;
        }

        if (null !== $request->endTimeShrink) {
            @$query['endTime'] = $request->endTimeShrink;
        }

        if (null !== $request->groupByState) {
            @$query['groupByState'] = $request->groupByState;
        }

        if (null !== $request->isWorkflow) {
            @$query['isWorkflow'] = $request->isWorkflow;
        }

        if (null !== $request->jobRunDeploymentId) {
            @$query['jobRunDeploymentId'] = $request->jobRunDeploymentId;
        }

        if (null !== $request->jobRunId) {
            @$query['jobRunId'] = $request->jobRunId;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->minDuration) {
            @$query['minDuration'] = $request->minDuration;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->resourceQueueId) {
            @$query['resourceQueueId'] = $request->resourceQueueId;
        }

        if (null !== $request->runtimeConfigs) {
            @$query['runtimeConfigs'] = $request->runtimeConfigs;
        }

        if (null !== $request->startTimeShrink) {
            @$query['startTime'] = $request->startTimeShrink;
        }

        if (null !== $request->statesShrink) {
            @$query['states'] = $request->statesShrink;
        }

        if (null !== $request->tagsShrink) {
            @$query['tags'] = $request->tagsShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListJobRuns',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/jobRuns',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListJobRunsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of Spark job runs.
     *
     * @param request - ListJobRunsRequest
     *
     * @returns ListJobRunsResponse
     *
     * @param string             $workspaceId
     * @param ListJobRunsRequest $request
     *
     * @return ListJobRunsResponse
     */
    public function listJobRuns($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listJobRunsWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Lists Kyuubi Gateways.
     *
     * @param request - ListKyuubiServicesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListKyuubiServicesResponse
     *
     * @param string                    $workspaceId
     * @param ListKyuubiServicesRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListKyuubiServicesResponse
     */
    public function listKyuubiServicesWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->token) {
            @$query['token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListKyuubiServices',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/kyuubi/' . Url::percentEncode($workspaceId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListKyuubiServicesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists Kyuubi Gateways.
     *
     * @param request - ListKyuubiServicesRequest
     *
     * @returns ListKyuubiServicesResponse
     *
     * @param string                    $workspaceId
     * @param ListKyuubiServicesRequest $request
     *
     * @return ListKyuubiServicesResponse
     */
    public function listKyuubiServices($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listKyuubiServicesWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of Spark applications submitted by Kyuubi.
     *
     * @param tmpReq - ListKyuubiSparkApplicationsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListKyuubiSparkApplicationsResponse
     *
     * @param string                             $workspaceId
     * @param string                             $kyuubiServiceId
     * @param ListKyuubiSparkApplicationsRequest $tmpReq
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return ListKyuubiSparkApplicationsResponse
     */
    public function listKyuubiSparkApplicationsWithOptions($workspaceId, $kyuubiServiceId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListKyuubiSparkApplicationsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->endTime) {
            $request->endTimeShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->endTime, 'endTime', 'json');
        }

        if (null !== $tmpReq->orderBy) {
            $request->orderByShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->orderBy, 'orderBy', 'json');
        }

        if (null !== $tmpReq->startTime) {
            $request->startTimeShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->startTime, 'startTime', 'json');
        }

        $query = [];
        if (null !== $request->applicationId) {
            @$query['applicationId'] = $request->applicationId;
        }

        if (null !== $request->applicationName) {
            @$query['applicationName'] = $request->applicationName;
        }

        if (null !== $request->endTimeShrink) {
            @$query['endTime'] = $request->endTimeShrink;
        }

        if (null !== $request->latestSqlStatementStatuses) {
            @$query['latestSqlStatementStatuses'] = $request->latestSqlStatementStatuses;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->minDuration) {
            @$query['minDuration'] = $request->minDuration;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->orderByShrink) {
            @$query['orderBy'] = $request->orderByShrink;
        }

        if (null !== $request->resourceQueueId) {
            @$query['resourceQueueId'] = $request->resourceQueueId;
        }

        if (null !== $request->sort) {
            @$query['sort'] = $request->sort;
        }

        if (null !== $request->startTimeShrink) {
            @$query['startTime'] = $request->startTimeShrink;
        }

        if (null !== $request->states) {
            @$query['states'] = $request->states;
        }

        if (null !== $request->userName) {
            @$query['userName'] = $request->userName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListKyuubiSparkApplications',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/kyuubi/' . Url::percentEncode($workspaceId) . '/' . Url::percentEncode($kyuubiServiceId) . '/applications',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListKyuubiSparkApplicationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of Spark applications submitted by Kyuubi.
     *
     * @param request - ListKyuubiSparkApplicationsRequest
     *
     * @returns ListKyuubiSparkApplicationsResponse
     *
     * @param string                             $workspaceId
     * @param string                             $kyuubiServiceId
     * @param ListKyuubiSparkApplicationsRequest $request
     *
     * @return ListKyuubiSparkApplicationsResponse
     */
    public function listKyuubiSparkApplications($workspaceId, $kyuubiServiceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listKyuubiSparkApplicationsWithOptions($workspaceId, $kyuubiServiceId, $request, $headers, $runtime);
    }

    /**
     * Lists the authentication tokens for Kyuubi Server.
     *
     * @param request - ListKyuubiTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListKyuubiTokenResponse
     *
     * @param string                 $workspaceId
     * @param string                 $kyuubiServiceId
     * @param ListKyuubiTokenRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListKyuubiTokenResponse
     */
    public function listKyuubiTokenWithOptions($workspaceId, $kyuubiServiceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListKyuubiToken',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/kyuubiService/' . Url::percentEncode($kyuubiServiceId) . '/token',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListKyuubiTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the authentication tokens for Kyuubi Server.
     *
     * @param request - ListKyuubiTokenRequest
     *
     * @returns ListKyuubiTokenResponse
     *
     * @param string                 $workspaceId
     * @param string                 $kyuubiServiceId
     * @param ListKyuubiTokenRequest $request
     *
     * @return ListKyuubiTokenResponse
     */
    public function listKyuubiToken($workspaceId, $kyuubiServiceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listKyuubiTokenWithOptions($workspaceId, $kyuubiServiceId, $request, $headers, $runtime);
    }

    /**
     * Lists Livy gateways.
     *
     * @param request - ListLivyComputeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListLivyComputeResponse
     *
     * @param string                 $workspaceBizId
     * @param ListLivyComputeRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListLivyComputeResponse
     */
    public function listLivyComputeWithOptions($workspaceBizId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->environmentId) {
            @$query['environmentId'] = $request->environmentId;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListLivyCompute',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceBizId) . '/livycompute',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListLivyComputeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists Livy gateways.
     *
     * @param request - ListLivyComputeRequest
     *
     * @returns ListLivyComputeResponse
     *
     * @param string                 $workspaceBizId
     * @param ListLivyComputeRequest $request
     *
     * @return ListLivyComputeResponse
     */
    public function listLivyCompute($workspaceBizId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listLivyComputeWithOptions($workspaceBizId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the historical sessions of a Livy gateway.
     *
     * @param request - ListLivyComputeSessionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListLivyComputeSessionsResponse
     *
     * @param string                         $workspaceId
     * @param string                         $livyComputeId
     * @param ListLivyComputeSessionsRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ListLivyComputeSessionsResponse
     */
    public function listLivyComputeSessionsWithOptions($workspaceId, $livyComputeId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNum) {
            @$query['pageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListLivyComputeSessions',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/livycompute/' . Url::percentEncode($livyComputeId) . '/session',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListLivyComputeSessionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the historical sessions of a Livy gateway.
     *
     * @param request - ListLivyComputeSessionsRequest
     *
     * @returns ListLivyComputeSessionsResponse
     *
     * @param string                         $workspaceId
     * @param string                         $livyComputeId
     * @param ListLivyComputeSessionsRequest $request
     *
     * @return ListLivyComputeSessionsResponse
     */
    public function listLivyComputeSessions($workspaceId, $livyComputeId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listLivyComputeSessionsWithOptions($workspaceId, $livyComputeId, $request, $headers, $runtime);
    }

    /**
     * Lists the tokens of Livy Gateway.
     *
     * @param request - ListLivyComputeTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListLivyComputeTokenResponse
     *
     * @param string                      $workspaceBizId
     * @param string                      $livyComputeId
     * @param ListLivyComputeTokenRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListLivyComputeTokenResponse
     */
    public function listLivyComputeTokenWithOptions($workspaceBizId, $livyComputeId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListLivyComputeToken',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceBizId) . '/livycompute/' . Url::percentEncode($livyComputeId) . '/token',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListLivyComputeTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the tokens of Livy Gateway.
     *
     * @param request - ListLivyComputeTokenRequest
     *
     * @returns ListLivyComputeTokenResponse
     *
     * @param string                      $workspaceBizId
     * @param string                      $livyComputeId
     * @param ListLivyComputeTokenRequest $request
     *
     * @return ListLivyComputeTokenResponse
     */
    public function listLivyComputeToken($workspaceBizId, $livyComputeId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listLivyComputeTokenWithOptions($workspaceBizId, $livyComputeId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the log content.
     *
     * @param request - ListLogContentsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListLogContentsResponse
     *
     * @param string                 $workspaceId
     * @param ListLogContentsRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListLogContentsResponse
     */
    public function listLogContentsWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fileName) {
            @$query['fileName'] = $request->fileName;
        }

        if (null !== $request->length) {
            @$query['length'] = $request->length;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListLogContents',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/action/listLogContents',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListLogContentsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the log content.
     *
     * @param request - ListLogContentsRequest
     *
     * @returns ListLogContentsResponse
     *
     * @param string                 $workspaceId
     * @param ListLogContentsRequest $request
     *
     * @return ListLogContentsResponse
     */
    public function listLogContents($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listLogContentsWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Queries the members of a workspace.
     *
     * @param request - ListMembersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMembersResponse
     *
     * @param string             $workspaceId
     * @param ListMembersRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListMembersResponse
     */
    public function listMembersWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMembers',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/auth/' . Url::percentEncode($workspaceId) . '/members',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMembersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the members of a workspace.
     *
     * @param request - ListMembersRequest
     *
     * @returns ListMembersResponse
     *
     * @param string             $workspaceId
     * @param ListMembersRequest $request
     *
     * @return ListMembersResponse
     */
    public function listMembers($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMembersWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of network connectivity.
     *
     * @param request - ListNetworkServicesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNetworkServicesResponse
     *
     * @param string                     $workspaceId
     * @param ListNetworkServicesRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListNetworkServicesResponse
     */
    public function listNetworkServicesWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListNetworkServices',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/networkServices',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListNetworkServicesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of network connectivity.
     *
     * @param request - ListNetworkServicesRequest
     *
     * @returns ListNetworkServicesResponse
     *
     * @param string                     $workspaceId
     * @param ListNetworkServicesRequest $request
     *
     * @return ListNetworkServicesResponse
     */
    public function listNetworkServices($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listNetworkServicesWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Queries the jobs with the highest CU usage in a queue.
     *
     * @param request - ListQueueTopJobsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListQueueTopJobsResponse
     *
     * @param string                  $workspaceId
     * @param string                  $queueName
     * @param ListQueueTopJobsRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListQueueTopJobsResponse
     */
    public function listQueueTopJobsWithOptions($workspaceId, $queueName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->topN) {
            @$query['topN'] = $request->topN;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListQueueTopJobs',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/queues/' . Url::percentEncode($queueName) . '/topJobs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListQueueTopJobsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the jobs with the highest CU usage in a queue.
     *
     * @param request - ListQueueTopJobsRequest
     *
     * @returns ListQueueTopJobsResponse
     *
     * @param string                  $workspaceId
     * @param string                  $queueName
     * @param ListQueueTopJobsRequest $request
     *
     * @return ListQueueTopJobsResponse
     */
    public function listQueueTopJobs($workspaceId, $queueName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listQueueTopJobsWithOptions($workspaceId, $queueName, $request, $headers, $runtime);
    }

    /**
     * Lists Ray clusters.
     *
     * @param request - ListRayClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRayClusterResponse
     *
     * @param string                $workspaceId
     * @param ListRayClusterRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ListRayClusterResponse
     */
    public function listRayClusterWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNum) {
            @$query['pageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRayCluster',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/rayCluster',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListRayClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists Ray clusters.
     *
     * @param request - ListRayClusterRequest
     *
     * @returns ListRayClusterResponse
     *
     * @param string                $workspaceId
     * @param ListRayClusterRequest $request
     *
     * @return ListRayClusterResponse
     */
    public function listRayCluster($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listRayClusterWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Lists Ray job information.
     *
     * @param tmpReq - ListRayJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRayJobResponse
     *
     * @param string            $workspaceId
     * @param ListRayJobRequest $tmpReq
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return ListRayJobResponse
     */
    public function listRayJobWithOptions($workspaceId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListRayJobShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->submitTime) {
            $request->submitTimeShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->submitTime, 'submitTime', 'json');
        }

        $query = [];
        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->pageNum) {
            @$query['pageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->submissionId) {
            @$query['submissionId'] = $request->submissionId;
        }

        if (null !== $request->submitTimeShrink) {
            @$query['submitTime'] = $request->submitTimeShrink;
        }

        if (null !== $request->taskBizId) {
            @$query['taskBizId'] = $request->taskBizId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRayJob',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/rayJob',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListRayJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists Ray job information.
     *
     * @param request - ListRayJobRequest
     *
     * @returns ListRayJobResponse
     *
     * @param string            $workspaceId
     * @param ListRayJobRequest $request
     *
     * @return ListRayJobResponse
     */
    public function listRayJob($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listRayJobWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Lists Ray logs.
     *
     * @param request - ListRayLogsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRayLogsResponse
     *
     * @param string             $workspaceId
     * @param string             $instanceId
     * @param ListRayLogsRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListRayLogsResponse
     */
    public function listRayLogsWithOptions($workspaceId, $instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bucketName) {
            @$query['bucketName'] = $request->bucketName;
        }

        if (null !== $request->delimiter) {
            @$query['delimiter'] = $request->delimiter;
        }

        if (null !== $request->marker) {
            @$query['marker'] = $request->marker;
        }

        if (null !== $request->maxKeys) {
            @$query['maxKeys'] = $request->maxKeys;
        }

        if (null !== $request->prefix) {
            @$query['prefix'] = $request->prefix;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRayLogs',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceId) . '/ray/' . Url::percentEncode($instanceId) . '/logs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListRayLogsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists Ray logs.
     *
     * @param request - ListRayLogsRequest
     *
     * @returns ListRayLogsResponse
     *
     * @param string             $workspaceId
     * @param string             $instanceId
     * @param ListRayLogsRequest $request
     *
     * @return ListRayLogsResponse
     */
    public function listRayLogs($workspaceId, $instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listRayLogsWithOptions($workspaceId, $instanceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the list of available regions.
     *
     * @param request - ListRegionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRegionsResponse
     *
     * @param ListRegionsRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListRegionsResponse
     */
    public function listRegionsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRegions',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/action/listRegions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of available regions.
     *
     * @param request - ListRegionsRequest
     *
     * @returns ListRegionsResponse
     *
     * @param ListRegionsRequest $request
     *
     * @return ListRegionsResponse
     */
    public function listRegions($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listRegionsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of release versions.
     *
     * @param request - ListReleaseVersionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListReleaseVersionsResponse
     *
     * @param ListReleaseVersionsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListReleaseVersionsResponse
     */
    public function listReleaseVersionsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->releaseType) {
            @$query['releaseType'] = $request->releaseType;
        }

        if (null !== $request->releaseVersion) {
            @$query['releaseVersion'] = $request->releaseVersion;
        }

        if (null !== $request->releaseVersionStatus) {
            @$query['releaseVersionStatus'] = $request->releaseVersionStatus;
        }

        if (null !== $request->serviceFilter) {
            @$query['serviceFilter'] = $request->serviceFilter;
        }

        if (null !== $request->workspaceId) {
            @$query['workspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListReleaseVersions',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/releaseVersions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListReleaseVersionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of release versions.
     *
     * @param request - ListReleaseVersionsRequest
     *
     * @returns ListReleaseVersionsResponse
     *
     * @param ListReleaseVersionsRequest $request
     *
     * @return ListReleaseVersionsResponse
     */
    public function listReleaseVersions($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listReleaseVersionsWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists ciphertexts.
     *
     * @param request - ListSecretValueRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSecretValueResponse
     *
     * @param string                 $workspaceId
     * @param ListSecretValueRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListSecretValueResponse
     */
    public function listSecretValueWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListSecretValue',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/secret',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSecretValueResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists ciphertexts.
     *
     * @param request - ListSecretValueRequest
     *
     * @returns ListSecretValueResponse
     *
     * @param string                 $workspaceId
     * @param ListSecretValueRequest $request
     *
     * @return ListSecretValueResponse
     */
    public function listSecretValue($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSecretValueWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of sessions.
     *
     * @param request - ListSessionClustersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSessionClustersResponse
     *
     * @param string                     $workspaceId
     * @param ListSessionClustersRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListSessionClustersResponse
     */
    public function listSessionClustersWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->kind) {
            @$query['kind'] = $request->kind;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->queueName) {
            @$query['queueName'] = $request->queueName;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->sessionClusterId) {
            @$query['sessionClusterId'] = $request->sessionClusterId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSessionClusters',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/sessionClusters',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSessionClustersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of sessions.
     *
     * @param request - ListSessionClustersRequest
     *
     * @returns ListSessionClustersResponse
     *
     * @param string                     $workspaceId
     * @param ListSessionClustersRequest $request
     *
     * @return ListSessionClustersResponse
     */
    public function listSessionClusters($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSessionClustersWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the content of SQL statements.
     *
     * @param request - ListSqlStatementContentsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSqlStatementContentsResponse
     *
     * @param string                          $workspaceId
     * @param ListSqlStatementContentsRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return ListSqlStatementContentsResponse
     */
    public function listSqlStatementContentsWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fileName) {
            @$query['fileName'] = $request->fileName;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSqlStatementContents',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/action/listSqlStatementContents',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSqlStatementContentsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the content of SQL statements.
     *
     * @param request - ListSqlStatementContentsRequest
     *
     * @returns ListSqlStatementContentsResponse
     *
     * @param string                          $workspaceId
     * @param ListSqlStatementContentsRequest $request
     *
     * @return ListSqlStatementContentsResponse
     */
    public function listSqlStatementContents($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSqlStatementContentsWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Queries tags.
     *
     * @param tmpReq - ListTagResourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTagResourcesResponse
     *
     * @param ListTagResourcesRequest $tmpReq
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListTagResourcesResponse
     */
    public function listTagResourcesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListTagResourcesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->resourceId) {
            $request->resourceIdShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceId, 'resourceId', 'json');
        }

        if (null !== $tmpReq->tag) {
            $request->tagShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tag, 'tag', 'json');
        }

        $query = [];
        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->resourceIdShrink) {
            @$query['resourceId'] = $request->resourceIdShrink;
        }

        if (null !== $request->resourceType) {
            @$query['resourceType'] = $request->resourceType;
        }

        if (null !== $request->tagShrink) {
            @$query['tag'] = $request->tagShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTagResources',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tags',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries tags.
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
        $headers = [];

        return $this->listTagResourcesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of task templates.
     *
     * @param request - ListTemplateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTemplateResponse
     *
     * @param string              $workspaceBizId
     * @param ListTemplateRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListTemplateResponse
     */
    public function listTemplateWithOptions($workspaceBizId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTemplate',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceBizId) . '/template/listing',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of task templates.
     *
     * @param request - ListTemplateRequest
     *
     * @returns ListTemplateResponse
     *
     * @param string              $workspaceBizId
     * @param ListTemplateRequest $request
     *
     * @return ListTemplateResponse
     */
    public function listTemplate($workspaceBizId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listTemplateWithOptions($workspaceBizId, $request, $headers, $runtime);
    }

    /**
     * Queries the list of queues in a workspace.
     *
     * @remarks
     * Queries the list of queues in a specified workspace and returns the exclusive flag and resource specifications of the queues.
     *
     * @param request - ListWorkspaceQueuesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListWorkspaceQueuesResponse
     *
     * @param string                     $workspaceId
     * @param ListWorkspaceQueuesRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListWorkspaceQueuesResponse
     */
    public function listWorkspaceQueuesWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->environment) {
            @$query['environment'] = $request->environment;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListWorkspaceQueues',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/queues',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListWorkspaceQueuesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of queues in a workspace.
     *
     * @remarks
     * Queries the list of queues in a specified workspace and returns the exclusive flag and resource specifications of the queues.
     *
     * @param request - ListWorkspaceQueuesRequest
     *
     * @returns ListWorkspaceQueuesResponse
     *
     * @param string                     $workspaceId
     * @param ListWorkspaceQueuesRequest $request
     *
     * @return ListWorkspaceQueuesResponse
     */
    public function listWorkspaceQueues($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listWorkspaceQueuesWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of workspaces.
     *
     * @param tmpReq - ListWorkspacesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListWorkspacesResponse
     *
     * @param ListWorkspacesRequest $tmpReq
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ListWorkspacesResponse
     */
    public function listWorkspacesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListWorkspacesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tag) {
            $request->tagShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tag, 'tag', 'json');
        }

        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->state) {
            @$query['state'] = $request->state;
        }

        if (null !== $request->tagShrink) {
            @$query['tag'] = $request->tagShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListWorkspaces',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListWorkspacesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of workspaces.
     *
     * @param request - ListWorkspacesRequest
     *
     * @returns ListWorkspacesResponse
     *
     * @param ListWorkspacesRequest $request
     *
     * @return ListWorkspacesResponse
     */
    public function listWorkspaces($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listWorkspacesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries APM Grafana panel data for Serverless Spark.
     *
     * @param tmpReq - QueryApmGrafanaDataRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryApmGrafanaDataResponse
     *
     * @param QueryApmGrafanaDataRequest $tmpReq
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return QueryApmGrafanaDataResponse
     */
    public function queryApmGrafanaDataWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new QueryApmGrafanaDataShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->queryParams) {
            $request->queryParamsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->queryParams, 'queryParams', 'json');
        }

        $query = [];
        if (null !== $request->componentName) {
            @$query['componentName'] = $request->componentName;
        }

        if (null !== $request->dashboardId) {
            @$query['dashboardId'] = $request->dashboardId;
        }

        if (null !== $request->end) {
            @$query['end'] = $request->end;
        }

        if (null !== $request->provider) {
            @$query['provider'] = $request->provider;
        }

        if (null !== $request->query) {
            @$query['query'] = $request->query;
        }

        if (null !== $request->queryParamsShrink) {
            @$query['queryParams'] = $request->queryParamsShrink;
        }

        if (null !== $request->queryUrl) {
            @$query['queryUrl'] = $request->queryUrl;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->start) {
            @$query['start'] = $request->start;
        }

        if (null !== $request->step) {
            @$query['step'] = $request->step;
        }

        if (null !== $request->time) {
            @$query['time'] = $request->time;
        }

        if (null !== $request->variables) {
            @$query['variables'] = $request->variables;
        }

        if (null !== $request->workspaceId) {
            @$query['workspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryApmGrafanaData',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/apm/action/queryApmGrafanaData',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return QueryApmGrafanaDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries APM Grafana panel data for Serverless Spark.
     *
     * @param request - QueryApmGrafanaDataRequest
     *
     * @returns QueryApmGrafanaDataResponse
     *
     * @param QueryApmGrafanaDataRequest $request
     *
     * @return QueryApmGrafanaDataResponse
     */
    public function queryApmGrafanaData($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryApmGrafanaDataWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates the token of a Livy gateway.
     *
     * @param request - RefreshLivyComputeTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RefreshLivyComputeTokenResponse
     *
     * @param string                         $workspaceBizId
     * @param string                         $livyComputeId
     * @param string                         $tokenId
     * @param RefreshLivyComputeTokenRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return RefreshLivyComputeTokenResponse
     */
    public function refreshLivyComputeTokenWithOptions($workspaceBizId, $livyComputeId, $tokenId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->autoExpireConfiguration) {
            @$body['autoExpireConfiguration'] = $request->autoExpireConfiguration;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->token) {
            @$body['token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RefreshLivyComputeToken',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceBizId) . '/livycompute/' . Url::percentEncode($livyComputeId) . '/token/' . Url::percentEncode($tokenId) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RefreshLivyComputeTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the token of a Livy gateway.
     *
     * @param request - RefreshLivyComputeTokenRequest
     *
     * @returns RefreshLivyComputeTokenResponse
     *
     * @param string                         $workspaceBizId
     * @param string                         $livyComputeId
     * @param string                         $tokenId
     * @param RefreshLivyComputeTokenRequest $request
     *
     * @return RefreshLivyComputeTokenResponse
     */
    public function refreshLivyComputeToken($workspaceBizId, $livyComputeId, $tokenId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->refreshLivyComputeTokenWithOptions($workspaceBizId, $livyComputeId, $tokenId, $request, $headers, $runtime);
    }

    /**
     * Deletes a user.
     *
     * @param request - RemoveMemberRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveMemberResponse
     *
     * @param RemoveMemberRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return RemoveMemberResponse
     */
    public function removeMemberWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->memberArn) {
            @$query['memberArn'] = $request->memberArn;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveMember',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/auth/member',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RemoveMemberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a user.
     *
     * @param request - RemoveMemberRequest
     *
     * @returns RemoveMemberResponse
     *
     * @param RemoveMemberRequest $request
     *
     * @return RemoveMemberResponse
     */
    public function removeMember($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->removeMemberWithOptions($request, $headers, $runtime);
    }

    /**
     * Revokes a list of roles from a user.
     *
     * @param request - RevokeRoleFromUsersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeRoleFromUsersResponse
     *
     * @param RevokeRoleFromUsersRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return RevokeRoleFromUsersResponse
     */
    public function revokeRoleFromUsersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->roleArn) {
            @$body['roleArn'] = $request->roleArn;
        }

        if (null !== $request->userArns) {
            @$body['userArns'] = $request->userArns;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RevokeRoleFromUsers',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/auth/roles/revoke',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RevokeRoleFromUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes a list of roles from a user.
     *
     * @param request - RevokeRoleFromUsersRequest
     *
     * @returns RevokeRoleFromUsersResponse
     *
     * @param RevokeRoleFromUsersRequest $request
     *
     * @return RevokeRoleFromUsersResponse
     */
    public function revokeRoleFromUsers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->revokeRoleFromUsersWithOptions($request, $headers, $runtime);
    }

    /**
     * Starts a cache cluster.
     *
     * @param request - StartCacheClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartCacheClusterResponse
     *
     * @param string                   $cacheClusterId
     * @param StartCacheClusterRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return StartCacheClusterResponse
     */
    public function startCacheClusterWithOptions($cacheClusterId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartCacheCluster',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/cache/' . Url::percentEncode($cacheClusterId) . '/start',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartCacheClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts a cache cluster.
     *
     * @param request - StartCacheClusterRequest
     *
     * @returns StartCacheClusterResponse
     *
     * @param string                   $cacheClusterId
     * @param StartCacheClusterRequest $request
     *
     * @return StartCacheClusterResponse
     */
    public function startCacheCluster($cacheClusterId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startCacheClusterWithOptions($cacheClusterId, $request, $headers, $runtime);
    }

    /**
     * Starts a Spark job.
     *
     * @param request - StartJobRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartJobRunResponse
     *
     * @param string             $workspaceId
     * @param StartJobRunRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return StartJobRunResponse
     */
    public function startJobRunWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['clientToken'] = $request->clientToken;
        }

        if (null !== $request->codeType) {
            @$body['codeType'] = $request->codeType;
        }

        if (null !== $request->configurationOverrides) {
            @$body['configurationOverrides'] = $request->configurationOverrides;
        }

        if (null !== $request->displayReleaseVersion) {
            @$body['displayReleaseVersion'] = $request->displayReleaseVersion;
        }

        if (null !== $request->executionTimeoutSeconds) {
            @$body['executionTimeoutSeconds'] = $request->executionTimeoutSeconds;
        }

        if (null !== $request->fusion) {
            @$body['fusion'] = $request->fusion;
        }

        if (null !== $request->jobDriver) {
            @$body['jobDriver'] = $request->jobDriver;
        }

        if (null !== $request->jobId) {
            @$body['jobId'] = $request->jobId;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->releaseVersion) {
            @$body['releaseVersion'] = $request->releaseVersion;
        }

        if (null !== $request->resourceQueueId) {
            @$body['resourceQueueId'] = $request->resourceQueueId;
        }

        if (null !== $request->tags) {
            @$body['tags'] = $request->tags;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'StartJobRun',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/jobRuns',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartJobRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts a Spark job.
     *
     * @param request - StartJobRunRequest
     *
     * @returns StartJobRunResponse
     *
     * @param string             $workspaceId
     * @param StartJobRunRequest $request
     *
     * @return StartJobRunResponse
     */
    public function startJobRun($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startJobRunWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Starts Kyuubi Gateway.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartKyuubiServiceResponse
     *
     * @param string         $workspaceId
     * @param string         $kyuubiServiceId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StartKyuubiServiceResponse
     */
    public function startKyuubiServiceWithOptions($workspaceId, $kyuubiServiceId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StartKyuubiService',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/kyuubi/' . Url::percentEncode($workspaceId) . '/' . Url::percentEncode($kyuubiServiceId) . '/start',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartKyuubiServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts Kyuubi Gateway.
     *
     * @returns StartKyuubiServiceResponse
     *
     * @param string $workspaceId
     * @param string $kyuubiServiceId
     *
     * @return StartKyuubiServiceResponse
     */
    public function startKyuubiService($workspaceId, $kyuubiServiceId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startKyuubiServiceWithOptions($workspaceId, $kyuubiServiceId, $headers, $runtime);
    }

    /**
     * Starts Livy Gateway.
     *
     * @param request - StartLivyComputeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartLivyComputeResponse
     *
     * @param string                  $workspaceBizId
     * @param string                  $livyComputeId
     * @param StartLivyComputeRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return StartLivyComputeResponse
     */
    public function startLivyComputeWithOptions($workspaceBizId, $livyComputeId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartLivyCompute',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceBizId) . '/livycompute/' . Url::percentEncode($livyComputeId) . '/start',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartLivyComputeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts Livy Gateway.
     *
     * @param request - StartLivyComputeRequest
     *
     * @returns StartLivyComputeResponse
     *
     * @param string                  $workspaceBizId
     * @param string                  $livyComputeId
     * @param StartLivyComputeRequest $request
     *
     * @return StartLivyComputeResponse
     */
    public function startLivyCompute($workspaceBizId, $livyComputeId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startLivyComputeWithOptions($workspaceBizId, $livyComputeId, $request, $headers, $runtime);
    }

    /**
     * Manually runs a workflow.
     *
     * @param request - StartProcessInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartProcessInstanceResponse
     *
     * @param string                      $bizId
     * @param StartProcessInstanceRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return StartProcessInstanceResponse
     */
    public function startProcessInstanceWithOptions($bizId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->action) {
            @$query['action'] = $request->action;
        }

        if (null !== $request->comments) {
            @$query['comments'] = $request->comments;
        }

        if (null !== $request->email) {
            @$query['email'] = $request->email;
        }

        if (null !== $request->expectedParallelismNumber) {
            @$query['expectedParallelismNumber'] = $request->expectedParallelismNumber;
        }

        if (null !== $request->interval) {
            @$query['interval'] = $request->interval;
        }

        if (null !== $request->isProd) {
            @$query['isProd'] = $request->isProd;
        }

        if (null !== $request->processDefinitionCode) {
            @$query['processDefinitionCode'] = $request->processDefinitionCode;
        }

        if (null !== $request->productNamespace) {
            @$query['productNamespace'] = $request->productNamespace;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->runMode) {
            @$query['runMode'] = $request->runMode;
        }

        if (null !== $request->runtimeQueue) {
            @$query['runtimeQueue'] = $request->runtimeQueue;
        }

        if (null !== $request->versionHashCode) {
            @$query['versionHashCode'] = $request->versionHashCode;
        }

        if (null !== $request->versionNumber) {
            @$query['versionNumber'] = $request->versionNumber;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartProcessInstance',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/dolphinscheduler/projects/' . Url::percentEncode($bizId) . '/executors/start-process-instance',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartProcessInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Manually runs a workflow.
     *
     * @param request - StartProcessInstanceRequest
     *
     * @returns StartProcessInstanceResponse
     *
     * @param string                      $bizId
     * @param StartProcessInstanceRequest $request
     *
     * @return StartProcessInstanceResponse
     */
    public function startProcessInstance($bizId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startProcessInstanceWithOptions($bizId, $request, $headers, $runtime);
    }

    /**
     * Starts a Ray cluster.
     *
     * @param request - StartRayClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartRayClusterResponse
     *
     * @param string                 $workspaceId
     * @param string                 $clusterId
     * @param StartRayClusterRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return StartRayClusterResponse
     */
    public function startRayClusterWithOptions($workspaceId, $clusterId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['clientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'StartRayCluster',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/rayCluster/' . Url::percentEncode($clusterId) . '/start',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartRayClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts a Ray cluster.
     *
     * @param request - StartRayClusterRequest
     *
     * @returns StartRayClusterResponse
     *
     * @param string                 $workspaceId
     * @param string                 $clusterId
     * @param StartRayClusterRequest $request
     *
     * @return StartRayClusterResponse
     */
    public function startRayCluster($workspaceId, $clusterId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startRayClusterWithOptions($workspaceId, $clusterId, $request, $headers, $runtime);
    }

    /**
     * Starts a session cluster.
     *
     * @param request - StartSessionClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartSessionClusterResponse
     *
     * @param string                     $workspaceId
     * @param StartSessionClusterRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return StartSessionClusterResponse
     */
    public function startSessionClusterWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->queueName) {
            @$body['queueName'] = $request->queueName;
        }

        if (null !== $request->sessionClusterId) {
            @$body['sessionClusterId'] = $request->sessionClusterId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'StartSessionCluster',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/sessionClusters/action/startSessionCluster',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartSessionClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts a session cluster.
     *
     * @param request - StartSessionClusterRequest
     *
     * @returns StartSessionClusterResponse
     *
     * @param string                     $workspaceId
     * @param StartSessionClusterRequest $request
     *
     * @return StartSessionClusterResponse
     */
    public function startSessionCluster($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startSessionClusterWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Stops a cache cluster.
     *
     * @param request - StopCacheClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopCacheClusterResponse
     *
     * @param string                  $cacheClusterId
     * @param StopCacheClusterRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return StopCacheClusterResponse
     */
    public function stopCacheClusterWithOptions($cacheClusterId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StopCacheCluster',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/cache/' . Url::percentEncode($cacheClusterId) . '/stop',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StopCacheClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a cache cluster.
     *
     * @param request - StopCacheClusterRequest
     *
     * @returns StopCacheClusterResponse
     *
     * @param string                  $cacheClusterId
     * @param StopCacheClusterRequest $request
     *
     * @return StopCacheClusterResponse
     */
    public function stopCacheCluster($cacheClusterId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopCacheClusterWithOptions($cacheClusterId, $request, $headers, $runtime);
    }

    /**
     * Stops Kyuubi Gateway.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopKyuubiServiceResponse
     *
     * @param string         $workspaceId
     * @param string         $kyuubiServiceId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StopKyuubiServiceResponse
     */
    public function stopKyuubiServiceWithOptions($workspaceId, $kyuubiServiceId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StopKyuubiService',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/kyuubi/' . Url::percentEncode($workspaceId) . '/' . Url::percentEncode($kyuubiServiceId) . '/stop',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StopKyuubiServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops Kyuubi Gateway.
     *
     * @returns StopKyuubiServiceResponse
     *
     * @param string $workspaceId
     * @param string $kyuubiServiceId
     *
     * @return StopKyuubiServiceResponse
     */
    public function stopKyuubiService($workspaceId, $kyuubiServiceId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopKyuubiServiceWithOptions($workspaceId, $kyuubiServiceId, $headers, $runtime);
    }

    /**
     * Stops the Livy Gateway.
     *
     * @param request - StopLivyComputeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopLivyComputeResponse
     *
     * @param string                 $workspaceBizId
     * @param string                 $livyComputeId
     * @param StopLivyComputeRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return StopLivyComputeResponse
     */
    public function stopLivyComputeWithOptions($workspaceBizId, $livyComputeId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StopLivyCompute',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceBizId) . '/livycompute/' . Url::percentEncode($livyComputeId) . '/stop',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StopLivyComputeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops the Livy Gateway.
     *
     * @param request - StopLivyComputeRequest
     *
     * @returns StopLivyComputeResponse
     *
     * @param string                 $workspaceBizId
     * @param string                 $livyComputeId
     * @param StopLivyComputeRequest $request
     *
     * @return StopLivyComputeResponse
     */
    public function stopLivyCompute($workspaceBizId, $livyComputeId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopLivyComputeWithOptions($workspaceBizId, $livyComputeId, $request, $headers, $runtime);
    }

    /**
     * Stops a Ray cluster.
     *
     * @param request - StopRayClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopRayClusterResponse
     *
     * @param string                $workspaceId
     * @param string                $clusterId
     * @param StopRayClusterRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return StopRayClusterResponse
     */
    public function stopRayClusterWithOptions($workspaceId, $clusterId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->instanceId) {
            @$body['instanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'StopRayCluster',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/rayCluster/' . Url::percentEncode($clusterId) . '/stop',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StopRayClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a Ray cluster.
     *
     * @param request - StopRayClusterRequest
     *
     * @returns StopRayClusterResponse
     *
     * @param string                $workspaceId
     * @param string                $clusterId
     * @param StopRayClusterRequest $request
     *
     * @return StopRayClusterResponse
     */
    public function stopRayCluster($workspaceId, $clusterId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopRayClusterWithOptions($workspaceId, $clusterId, $request, $headers, $runtime);
    }

    /**
     * Stops a session cluster.
     *
     * @param request - StopSessionClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopSessionClusterResponse
     *
     * @param string                    $workspaceId
     * @param StopSessionClusterRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return StopSessionClusterResponse
     */
    public function stopSessionClusterWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->queueName) {
            @$body['queueName'] = $request->queueName;
        }

        if (null !== $request->sessionClusterId) {
            @$body['sessionClusterId'] = $request->sessionClusterId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'StopSessionCluster',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/sessionClusters/action/stopSessionCluster',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StopSessionClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a session cluster.
     *
     * @param request - StopSessionClusterRequest
     *
     * @returns StopSessionClusterResponse
     *
     * @param string                    $workspaceId
     * @param StopSessionClusterRequest $request
     *
     * @return StopSessionClusterResponse
     */
    public function stopSessionCluster($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopSessionClusterWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Submits a Ray job.
     *
     * @param request - SubmitRayJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitRayJobResponse
     *
     * @param string              $workspaceId
     * @param SubmitRayJobRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return SubmitRayJobResponse
     */
    public function submitRayJobWithOptions($workspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->activeDeadlineSeconds) {
            @$body['activeDeadlineSeconds'] = $request->activeDeadlineSeconds;
        }

        if (null !== $request->clusterId) {
            @$body['clusterId'] = $request->clusterId;
        }

        if (null !== $request->displayReleaseVersion) {
            @$body['displayReleaseVersion'] = $request->displayReleaseVersion;
        }

        if (null !== $request->entrypoint) {
            @$body['entrypoint'] = $request->entrypoint;
        }

        if (null !== $request->entrypointMemory) {
            @$body['entrypointMemory'] = $request->entrypointMemory;
        }

        if (null !== $request->entrypointNumCpus) {
            @$body['entrypointNumCpus'] = $request->entrypointNumCpus;
        }

        if (null !== $request->entrypointNumGpus) {
            @$body['entrypointNumGpus'] = $request->entrypointNumGpus;
        }

        if (null !== $request->entrypointResources) {
            @$body['entrypointResources'] = $request->entrypointResources;
        }

        if (null !== $request->extraParam) {
            @$body['extraParam'] = $request->extraParam;
        }

        if (null !== $request->headSpec) {
            @$body['headSpec'] = $request->headSpec;
        }

        if (null !== $request->metadataJson) {
            @$body['metadataJson'] = $request->metadataJson;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->networkServiceName) {
            @$body['networkServiceName'] = $request->networkServiceName;
        }

        if (null !== $request->runtimeEnvJson) {
            @$body['runtimeEnvJson'] = $request->runtimeEnvJson;
        }

        if (null !== $request->shutdownAfterJobFinishes) {
            @$body['shutdownAfterJobFinishes'] = $request->shutdownAfterJobFinishes;
        }

        if (null !== $request->submissionMode) {
            @$body['submissionMode'] = $request->submissionMode;
        }

        if (null !== $request->tags) {
            @$body['tags'] = $request->tags;
        }

        if (null !== $request->ttlSecondsAfterFinished) {
            @$body['ttlSecondsAfterFinished'] = $request->ttlSecondsAfterFinished;
        }

        if (null !== $request->volumeIds) {
            @$body['volumeIds'] = $request->volumeIds;
        }

        if (null !== $request->workerSpec) {
            @$body['workerSpec'] = $request->workerSpec;
        }

        if (null !== $request->workingDir) {
            @$body['workingDir'] = $request->workingDir;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SubmitRayJob',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/rayJob',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SubmitRayJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a Ray job.
     *
     * @param request - SubmitRayJobRequest
     *
     * @returns SubmitRayJobResponse
     *
     * @param string              $workspaceId
     * @param SubmitRayJobRequest $request
     *
     * @return SubmitRayJobResponse
     */
    public function submitRayJob($workspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->submitRayJobWithOptions($workspaceId, $request, $headers, $runtime);
    }

    /**
     * Tags resources.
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
            @$body['regionId'] = $request->regionId;
        }

        if (null !== $request->resourceId) {
            @$body['resourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$body['resourceType'] = $request->resourceType;
        }

        if (null !== $request->tag) {
            @$body['tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TagResources',
            'version' => '2023-08-08',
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
     * Tags resources.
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
     * Terminates an SQL query task.
     *
     * @param request - TerminateSqlStatementRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TerminateSqlStatementResponse
     *
     * @param string                       $workspaceId
     * @param string                       $statementId
     * @param TerminateSqlStatementRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return TerminateSqlStatementResponse
     */
    public function terminateSqlStatementWithOptions($workspaceId, $statementId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TerminateSqlStatement',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceId) . '/statement/' . Url::percentEncode($statementId) . '/terminate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return TerminateSqlStatementResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Terminates an SQL query task.
     *
     * @param request - TerminateSqlStatementRequest
     *
     * @returns TerminateSqlStatementResponse
     *
     * @param string                       $workspaceId
     * @param string                       $statementId
     * @param TerminateSqlStatementRequest $request
     *
     * @return TerminateSqlStatementResponse
     */
    public function terminateSqlStatement($workspaceId, $statementId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->terminateSqlStatementWithOptions($workspaceId, $statementId, $request, $headers, $runtime);
    }

    /**
     * Deletes tags.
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
            $request->resourceIdShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceId, 'resourceId', 'json');
        }

        if (null !== $tmpReq->tagKey) {
            $request->tagKeyShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tagKey, 'tagKey', 'json');
        }

        $query = [];
        if (null !== $request->all) {
            @$query['all'] = $request->all;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->resourceIdShrink) {
            @$query['resourceId'] = $request->resourceIdShrink;
        }

        if (null !== $request->resourceType) {
            @$query['resourceType'] = $request->resourceType;
        }

        if (null !== $request->tagKeyShrink) {
            @$query['tagKey'] = $request->tagKeyShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UntagResources',
            'version' => '2023-08-08',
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
     * Deletes tags.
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
     * Updates Kyuubi Gateway.
     *
     * @param request - UpdateKyuubiServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateKyuubiServiceResponse
     *
     * @param string                     $workspaceId
     * @param string                     $kyuubiServiceId
     * @param UpdateKyuubiServiceRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateKyuubiServiceResponse
     */
    public function updateKyuubiServiceWithOptions($workspaceId, $kyuubiServiceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->computeInstance) {
            @$body['computeInstance'] = $request->computeInstance;
        }

        if (null !== $request->expectedReplica) {
            @$body['expectedReplica'] = $request->expectedReplica;
        }

        if (null !== $request->kyuubiConfigs) {
            @$body['kyuubiConfigs'] = $request->kyuubiConfigs;
        }

        if (null !== $request->kyuubiReleaseVersion) {
            @$body['kyuubiReleaseVersion'] = $request->kyuubiReleaseVersion;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->publicEndpointEnabled) {
            @$body['publicEndpointEnabled'] = $request->publicEndpointEnabled;
        }

        if (null !== $request->queue) {
            @$body['queue'] = $request->queue;
        }

        if (null !== $request->refresh) {
            @$body['refresh'] = $request->refresh;
        }

        if (null !== $request->releaseVersion) {
            @$body['releaseVersion'] = $request->releaseVersion;
        }

        if (null !== $request->replica) {
            @$body['replica'] = $request->replica;
        }

        if (null !== $request->restart) {
            @$body['restart'] = $request->restart;
        }

        if (null !== $request->scale) {
            @$body['scale'] = $request->scale;
        }

        if (null !== $request->sparkConfigs) {
            @$body['sparkConfigs'] = $request->sparkConfigs;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateKyuubiService',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/kyuubi/' . Url::percentEncode($workspaceId) . '/' . Url::percentEncode($kyuubiServiceId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateKyuubiServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates Kyuubi Gateway.
     *
     * @param request - UpdateKyuubiServiceRequest
     *
     * @returns UpdateKyuubiServiceResponse
     *
     * @param string                     $workspaceId
     * @param string                     $kyuubiServiceId
     * @param UpdateKyuubiServiceRequest $request
     *
     * @return UpdateKyuubiServiceResponse
     */
    public function updateKyuubiService($workspaceId, $kyuubiServiceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateKyuubiServiceWithOptions($workspaceId, $kyuubiServiceId, $request, $headers, $runtime);
    }

    /**
     * Updates the authentication token for Kyuubi Gateway.
     *
     * @param request - UpdateKyuubiTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateKyuubiTokenResponse
     *
     * @param string                   $workspaceId
     * @param string                   $kyuubiServiceId
     * @param string                   $tokenId
     * @param UpdateKyuubiTokenRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateKyuubiTokenResponse
     */
    public function updateKyuubiTokenWithOptions($workspaceId, $kyuubiServiceId, $tokenId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->autoExpireConfiguration) {
            @$body['autoExpireConfiguration'] = $request->autoExpireConfiguration;
        }

        if (null !== $request->memberArns) {
            @$body['memberArns'] = $request->memberArns;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->sparkRole) {
            @$body['sparkRole'] = $request->sparkRole;
        }

        if (null !== $request->token) {
            @$body['token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateKyuubiToken',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/kyuubiService/' . Url::percentEncode($kyuubiServiceId) . '/token/' . Url::percentEncode($tokenId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateKyuubiTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the authentication token for Kyuubi Gateway.
     *
     * @param request - UpdateKyuubiTokenRequest
     *
     * @returns UpdateKyuubiTokenResponse
     *
     * @param string                   $workspaceId
     * @param string                   $kyuubiServiceId
     * @param string                   $tokenId
     * @param UpdateKyuubiTokenRequest $request
     *
     * @return UpdateKyuubiTokenResponse
     */
    public function updateKyuubiToken($workspaceId, $kyuubiServiceId, $tokenId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateKyuubiTokenWithOptions($workspaceId, $kyuubiServiceId, $tokenId, $request, $headers, $runtime);
    }

    /**
     * Updates a Livy gateway.
     *
     * @param request - UpdateLivyComputeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateLivyComputeResponse
     *
     * @param string                   $workspaceBizId
     * @param string                   $livyComputeId
     * @param UpdateLivyComputeRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateLivyComputeResponse
     */
    public function updateLivyComputeWithOptions($workspaceBizId, $livyComputeId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->authType) {
            @$body['authType'] = $request->authType;
        }

        if (null !== $request->autoStartConfiguration) {
            @$body['autoStartConfiguration'] = $request->autoStartConfiguration;
        }

        if (null !== $request->autoStopConfiguration) {
            @$body['autoStopConfiguration'] = $request->autoStopConfiguration;
        }

        if (null !== $request->cpuLimit) {
            @$body['cpuLimit'] = $request->cpuLimit;
        }

        if (null !== $request->displayReleaseVersion) {
            @$body['displayReleaseVersion'] = $request->displayReleaseVersion;
        }

        if (null !== $request->enablePublic) {
            @$body['enablePublic'] = $request->enablePublic;
        }

        if (null !== $request->environmentId) {
            @$body['environmentId'] = $request->environmentId;
        }

        if (null !== $request->fusion) {
            @$body['fusion'] = $request->fusion;
        }

        if (null !== $request->livyReleaseVersion) {
            @$body['livyReleaseVersion'] = $request->livyReleaseVersion;
        }

        if (null !== $request->livyServerConf) {
            @$body['livyServerConf'] = $request->livyServerConf;
        }

        if (null !== $request->livyVersion) {
            @$body['livyVersion'] = $request->livyVersion;
        }

        if (null !== $request->memoryLimit) {
            @$body['memoryLimit'] = $request->memoryLimit;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->networkName) {
            @$body['networkName'] = $request->networkName;
        }

        if (null !== $request->queueName) {
            @$body['queueName'] = $request->queueName;
        }

        if (null !== $request->releaseVersion) {
            @$body['releaseVersion'] = $request->releaseVersion;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateLivyCompute',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/interactive/v1/workspace/' . Url::percentEncode($workspaceBizId) . '/livycompute/' . Url::percentEncode($livyComputeId) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateLivyComputeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a Livy gateway.
     *
     * @param request - UpdateLivyComputeRequest
     *
     * @returns UpdateLivyComputeResponse
     *
     * @param string                   $workspaceBizId
     * @param string                   $livyComputeId
     * @param UpdateLivyComputeRequest $request
     *
     * @return UpdateLivyComputeResponse
     */
    public function updateLivyCompute($workspaceBizId, $livyComputeId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateLivyComputeWithOptions($workspaceBizId, $livyComputeId, $request, $headers, $runtime);
    }

    /**
     * Updates a workflow definition and scheduling.
     *
     * @param tmpReq - UpdateProcessDefinitionWithScheduleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateProcessDefinitionWithScheduleResponse
     *
     * @param string                                     $bizId
     * @param string                                     $code
     * @param UpdateProcessDefinitionWithScheduleRequest $tmpReq
     * @param string[]                                   $headers
     * @param RuntimeOptions                             $runtime
     *
     * @return UpdateProcessDefinitionWithScheduleResponse
     */
    public function updateProcessDefinitionWithScheduleWithOptions($bizId, $code, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateProcessDefinitionWithScheduleShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->globalParams) {
            $request->globalParamsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->globalParams, 'globalParams', 'json');
        }

        if (null !== $tmpReq->schedule) {
            $request->scheduleShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->schedule, 'schedule', 'json');
        }

        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'tags', 'json');
        }

        if (null !== $tmpReq->taskDefinitionJson) {
            $request->taskDefinitionJsonShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->taskDefinitionJson, 'taskDefinitionJson', 'json');
        }

        if (null !== $tmpReq->taskRelationJson) {
            $request->taskRelationJsonShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->taskRelationJson, 'taskRelationJson', 'json');
        }

        $query = [];
        if (null !== $request->alertEmailAddress) {
            @$query['alertEmailAddress'] = $request->alertEmailAddress;
        }

        if (null !== $request->description) {
            @$query['description'] = $request->description;
        }

        if (null !== $request->executionType) {
            @$query['executionType'] = $request->executionType;
        }

        if (null !== $request->globalParamsShrink) {
            @$query['globalParams'] = $request->globalParamsShrink;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->productNamespace) {
            @$query['productNamespace'] = $request->productNamespace;
        }

        if (null !== $request->publish) {
            @$query['publish'] = $request->publish;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->releaseState) {
            @$query['releaseState'] = $request->releaseState;
        }

        if (null !== $request->resourceQueue) {
            @$query['resourceQueue'] = $request->resourceQueue;
        }

        if (null !== $request->retryTimes) {
            @$query['retryTimes'] = $request->retryTimes;
        }

        if (null !== $request->runAs) {
            @$query['runAs'] = $request->runAs;
        }

        if (null !== $request->scheduleShrink) {
            @$query['schedule'] = $request->scheduleShrink;
        }

        if (null !== $request->tagsShrink) {
            @$query['tags'] = $request->tagsShrink;
        }

        if (null !== $request->taskDefinitionJsonShrink) {
            @$query['taskDefinitionJson'] = $request->taskDefinitionJsonShrink;
        }

        if (null !== $request->taskParallelism) {
            @$query['taskParallelism'] = $request->taskParallelism;
        }

        if (null !== $request->taskRelationJsonShrink) {
            @$query['taskRelationJson'] = $request->taskRelationJsonShrink;
        }

        if (null !== $request->timeout) {
            @$query['timeout'] = $request->timeout;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateProcessDefinitionWithSchedule',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/dolphinscheduler/projects/' . Url::percentEncode($bizId) . '/process-definition/' . Url::percentEncode($code) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateProcessDefinitionWithScheduleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a workflow definition and scheduling.
     *
     * @param request - UpdateProcessDefinitionWithScheduleRequest
     *
     * @returns UpdateProcessDefinitionWithScheduleResponse
     *
     * @param string                                     $bizId
     * @param string                                     $code
     * @param UpdateProcessDefinitionWithScheduleRequest $request
     *
     * @return UpdateProcessDefinitionWithScheduleResponse
     */
    public function updateProcessDefinitionWithSchedule($bizId, $code, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateProcessDefinitionWithScheduleWithOptions($bizId, $code, $request, $headers, $runtime);
    }

    /**
     * Updates a Ray cluster.
     *
     * @param request - UpdateRayClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateRayClusterResponse
     *
     * @param string                  $workspaceId
     * @param string                  $clusterId
     * @param UpdateRayClusterRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return UpdateRayClusterResponse
     */
    public function updateRayClusterWithOptions($workspaceId, $clusterId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayReleaseVersion) {
            @$body['displayReleaseVersion'] = $request->displayReleaseVersion;
        }

        if (null !== $request->enableMetricsUpload) {
            @$body['enableMetricsUpload'] = $request->enableMetricsUpload;
        }

        if (null !== $request->extraParam) {
            @$body['extraParam'] = $request->extraParam;
        }

        if (null !== $request->headSpec) {
            @$body['headSpec'] = $request->headSpec;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->networkServiceName) {
            @$body['networkServiceName'] = $request->networkServiceName;
        }

        if (null !== $request->slsLogStore) {
            @$body['slsLogStore'] = $request->slsLogStore;
        }

        if (null !== $request->slsProject) {
            @$body['slsProject'] = $request->slsProject;
        }

        if (null !== $request->volumeIds) {
            @$body['volumeIds'] = $request->volumeIds;
        }

        if (null !== $request->workerSpec) {
            @$body['workerSpec'] = $request->workerSpec;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateRayCluster',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($workspaceId) . '/rayCluster/' . Url::percentEncode($clusterId) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateRayClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a Ray cluster.
     *
     * @param request - UpdateRayClusterRequest
     *
     * @returns UpdateRayClusterResponse
     *
     * @param string                  $workspaceId
     * @param string                  $clusterId
     * @param UpdateRayClusterRequest $request
     *
     * @return UpdateRayClusterResponse
     */
    public function updateRayCluster($workspaceId, $clusterId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateRayClusterWithOptions($workspaceId, $clusterId, $request, $headers, $runtime);
    }

    /**
     * Updates the attributes of a workspace.
     *
     * @param request - UpdateWorkspaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateWorkspaceResponse
     *
     * @param UpdateWorkspaceRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateWorkspaceResponse
     */
    public function updateWorkspaceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $body = [];
        if (null !== $request->cu) {
            @$body['cu'] = $request->cu;
        }

        if (null !== $request->gpu) {
            @$body['gpu'] = $request->gpu;
        }

        if (null !== $request->gpuSpec) {
            @$body['gpuSpec'] = $request->gpuSpec;
        }

        if (null !== $request->gpuSubscription) {
            @$body['gpuSubscription'] = $request->gpuSubscription;
        }

        if (null !== $request->ipWhiteList) {
            @$body['ipWhiteList'] = $request->ipWhiteList;
        }

        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->subscription) {
            @$body['subscription'] = $request->subscription;
        }

        if (null !== $request->workspaceId) {
            @$body['workspaceId'] = $request->workspaceId;
        }

        if (null !== $request->workspaceName) {
            @$body['workspaceName'] = $request->workspaceName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateWorkspace',
            'version' => '2023-08-08',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/update',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the attributes of a workspace.
     *
     * @param request - UpdateWorkspaceRequest
     *
     * @returns UpdateWorkspaceResponse
     *
     * @param UpdateWorkspaceRequest $request
     *
     * @return UpdateWorkspaceResponse
     */
    public function updateWorkspace($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateWorkspaceWithOptions($request, $headers, $runtime);
    }
}
