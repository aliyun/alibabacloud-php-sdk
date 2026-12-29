<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Url;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\AddAuditConversionSourceRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\AddAuditConversionSourceResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\AddDatasetDataRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\AddDatasetDataResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CancelPipelineRunRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CancelPipelineRunResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateAgentSpaceRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateAgentSpaceResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateChatRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateChatResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateContextStoreAPIKeyRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateContextStoreAPIKeyResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateContextStoreRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateContextStoreResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateDatasetRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateDatasetResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateDatasetVersionRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateDatasetVersionResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateEvaluationTaskRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateEvaluationTaskResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateEvaluatorRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateEvaluatorResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateEvaluatorSkillRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateEvaluatorSkillResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateExperimentPlanRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateExperimentPlanResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateExperimentRunRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateExperimentRunResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateGymRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateGymResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateLoopieAgentRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateLoopieAgentResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateLoopieArtifactUploadTokenRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateLoopieArtifactUploadTokenResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateLoopieThreadRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateLoopieThreadResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateMultiModalTaskRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateMultiModalTaskResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateOptimizationProjectRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateOptimizationProjectResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateOptimizeRunRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateOptimizeRunResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateOptimizeTaskRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreateOptimizeTaskResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreatePipelineRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\CreatePipelineResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteAgentSpaceRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteAgentSpaceResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteContextStoreAPIKeyRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteContextStoreAPIKeyResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteContextStoreRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteContextStoreResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteDatasetRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteDatasetResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteDatasetVersionRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteDatasetVersionResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteEvaluationRunRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteEvaluationRunResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteEvaluationTaskRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteEvaluationTaskResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteEvaluatorRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteEvaluatorResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteEvaluatorSkillRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteEvaluatorSkillResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteExperimentPlanRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteExperimentPlanResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteExperimentRunRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteExperimentRunResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteGymRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteGymResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteOptimizationProjectRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteOptimizationProjectResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteOptimizeTaskRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeleteOptimizeTaskResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeletePipelineDraftRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeletePipelineDraftResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeletePipelineRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DeletePipelineResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DescribeRegionsRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ExecuteQueryRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ExecuteQueryResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetAgentSpaceRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetAgentSpaceResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetAuditConversionSourceRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetAuditConversionSourceResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetContextStoreAPIKeyRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetContextStoreAPIKeyResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetContextStoreRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetContextStoreResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetDatasetRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetDatasetResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetEvaluationRunRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetEvaluationRunResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetEvaluationTaskRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetEvaluationTaskResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetEvaluatorRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetEvaluatorResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetEvaluatorSkillRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetEvaluatorSkillResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetExperimentPlanRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetExperimentPlanResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetExperimentRunRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetExperimentRunResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetGymRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetGymResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetLoopieAgentRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetLoopieAgentResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetLoopieArtifactDownloadUrlRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetLoopieArtifactDownloadUrlResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetLoopieThreadDataRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetLoopieThreadDataResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetLoopieThreadRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetLoopieThreadResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetOptimizationProjectRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetOptimizationProjectResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetOptimizeRunRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetOptimizeRunResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetOptimizeTaskRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetOptimizeTaskResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetPipelineDraftRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetPipelineDraftResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetPipelineRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetPipelineResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetPipelineRunRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetPipelineRunResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetPipelineStatsRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetPipelineStatsResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\InvokeGymActionRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\InvokeGymActionResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListAgentSpacesRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListAgentSpacesResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListAgentSpacesShrinkRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListContextStoreAPIKeysRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListContextStoreAPIKeysResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListContextStoresRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListContextStoresResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListDatasetsRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListDatasetsResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListDatasetsShrinkRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListDatasetVersionsRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListDatasetVersionsResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListEvaluationRunsRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListEvaluationRunsResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListEvaluationTasksRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListEvaluationTasksResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListEvaluatorSkillsRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListEvaluatorSkillsResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListEvaluatorsRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListEvaluatorsResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListExperimentPlansRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListExperimentPlansResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListExperimentRunsRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListExperimentRunsResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListGymsRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListGymsResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListLoopieArtifactsRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListLoopieArtifactsResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListLoopieThreadsRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListLoopieThreadsResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListOptimizationProjectsRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListOptimizationProjectsResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListOptimizeRunsRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListOptimizeRunsResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListOptimizeRunsShrinkRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListOptimizeTasksRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListOptimizeTasksResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListPipelineDraftsRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListPipelineDraftsResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListPipelineRunsRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListPipelineRunsResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListPipelinesRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListPipelinesResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListTagResourcesShrinkRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\PausePipelineRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\PausePipelineResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\PreviewPipelineRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\PreviewPipelineResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\PutPipelineDraftRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\PutPipelineDraftResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\RemoveAuditConversionSourceRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\RemoveAuditConversionSourceResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ResumePipelineRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ResumePipelineResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\RunPipelineRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\RunPipelineResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\SearchContextRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\SearchContextResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\TagResourcesRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\TagResourcesResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\TerminatePipelineRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\TerminatePipelineResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UntagResourcesShrinkRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateAgentSpaceRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateAgentSpaceResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateContextStoreRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateContextStoreResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateDatasetRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateDatasetResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateEvaluationRunRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateEvaluationRunResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateEvaluationTaskRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateEvaluationTaskResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateEvaluatorRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateEvaluatorResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateEvaluatorSkillRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateEvaluatorSkillResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateEvaluatorVersionStatusRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateEvaluatorVersionStatusResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateExperimentPlanRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateExperimentPlanResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateExperimentRunRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateExperimentRunResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateGymRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateGymResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateOptimizationProjectRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateOptimizationProjectResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateOptimizeRunRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateOptimizeRunResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateOptimizeTaskRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdateOptimizeTaskResponse;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdatePipelineRequest;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\UpdatePipelineResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class AgentLoop extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'AgentLoop';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('agentloop', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Adds an audit transformation object to the list.
     *
     * @remarks
     * ## Request description
     * - PUT /agentspace/{agentSpace}/audit/sources/{type}/{instanceID} contains only three required path parameters. It does not include a JSON request body or query parameters.
     * - Isolation is based on the complete tenant key consisting of user_id, agent_space, and region_id. The agentSpace parameter is obtained from the path. The user ID and region are obtained from the trusted identity headers of the gateway. The region header is X-Acs-System-Region-Id and cannot be overridden by the request body or query parameters. The service verifies the access permissions and region matching for the AgentSpace.
     * - If type is set to gateway, only configJson.audit_enabled_gateway_instances is modified. If type is set to trace, only configJson.audit_enabled_trace_apps is modified. Other fields in the configuration are retained.
     * - Each list can contain up to 100 different objects. The total number of UTF-8 bytes for all IDs after normalization cannot exceed 8,192. If the list limit is exceeded after the addition, a 400 InvalidParameter.Config error is returned. These limits are verified by the backend.
     * - An HTTP 204 response with no response body indicates that the member is already in the selected state. The configuration is written upon the first addition. Repeated additions also return 204 without duplicate writes.
     * - The addition only modifies the list membership and does not indicate the synchronous start of a transformation task. The coordinator subsequently processes task changes asynchronously. A 204 response does not mean that the task has started or is running normally.
     * - The error response is an ErrorResponse object containing requestId (the value of the request ID header, which may be an empty string if missing), code, and message. Error HTTP status codes and response bodies are passed through as-is from the backend.
     *
     * @param request - AddAuditConversionSourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddAuditConversionSourceResponse
     *
     * @param string                          $agentSpace
     * @param string                          $type
     * @param string                          $instanceID
     * @param AddAuditConversionSourceRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return AddAuditConversionSourceResponse
     */
    public function addAuditConversionSourceWithOptions($agentSpace, $type, $instanceID, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'AddAuditConversionSource',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/audit/sources/' . Url::percentEncode($type) . '/' . Url::percentEncode($instanceID) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return AddAuditConversionSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds an audit transformation object to the list.
     *
     * @remarks
     * ## Request description
     * - PUT /agentspace/{agentSpace}/audit/sources/{type}/{instanceID} contains only three required path parameters. It does not include a JSON request body or query parameters.
     * - Isolation is based on the complete tenant key consisting of user_id, agent_space, and region_id. The agentSpace parameter is obtained from the path. The user ID and region are obtained from the trusted identity headers of the gateway. The region header is X-Acs-System-Region-Id and cannot be overridden by the request body or query parameters. The service verifies the access permissions and region matching for the AgentSpace.
     * - If type is set to gateway, only configJson.audit_enabled_gateway_instances is modified. If type is set to trace, only configJson.audit_enabled_trace_apps is modified. Other fields in the configuration are retained.
     * - Each list can contain up to 100 different objects. The total number of UTF-8 bytes for all IDs after normalization cannot exceed 8,192. If the list limit is exceeded after the addition, a 400 InvalidParameter.Config error is returned. These limits are verified by the backend.
     * - An HTTP 204 response with no response body indicates that the member is already in the selected state. The configuration is written upon the first addition. Repeated additions also return 204 without duplicate writes.
     * - The addition only modifies the list membership and does not indicate the synchronous start of a transformation task. The coordinator subsequently processes task changes asynchronously. A 204 response does not mean that the task has started or is running normally.
     * - The error response is an ErrorResponse object containing requestId (the value of the request ID header, which may be an empty string if missing), code, and message. Error HTTP status codes and response bodies are passed through as-is from the backend.
     *
     * @param request - AddAuditConversionSourceRequest
     *
     * @returns AddAuditConversionSourceResponse
     *
     * @param string                          $agentSpace
     * @param string                          $type
     * @param string                          $instanceID
     * @param AddAuditConversionSourceRequest $request
     *
     * @return AddAuditConversionSourceResponse
     */
    public function addAuditConversionSource($agentSpace, $type, $instanceID, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->addAuditConversionSourceWithOptions($agentSpace, $type, $instanceID, $request, $headers, $runtime);
    }

    /**
     * Appends structured data rows to a specified dataset without requiring the client to construct SQL statements.
     *
     * @param request - AddDatasetDataRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddDatasetDataResponse
     *
     * @param string                $agentSpace
     * @param string                $datasetName
     * @param AddDatasetDataRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return AddDatasetDataResponse
     */
    public function addDatasetDataWithOptions($agentSpace, $datasetName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->dataArray) {
            @$body['dataArray'] = $request->dataArray;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddDatasetData',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/dataset/' . Url::percentEncode($datasetName) . '/rows',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return AddDatasetDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Appends structured data rows to a specified dataset without requiring the client to construct SQL statements.
     *
     * @param request - AddDatasetDataRequest
     *
     * @returns AddDatasetDataResponse
     *
     * @param string                $agentSpace
     * @param string                $datasetName
     * @param AddDatasetDataRequest $request
     *
     * @return AddDatasetDataResponse
     */
    public function addDatasetData($agentSpace, $datasetName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->addDatasetDataWithOptions($agentSpace, $datasetName, $request, $headers, $runtime);
    }

    /**
     * Cancels a pipeline run.
     *
     * @param request - CancelPipelineRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelPipelineRunResponse
     *
     * @param string                   $agentSpace
     * @param string                   $pipelineName
     * @param string                   $runId
     * @param CancelPipelineRunRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CancelPipelineRunResponse
     */
    public function cancelPipelineRunWithOptions($agentSpace, $pipelineName, $runId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'CancelPipelineRun',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline/' . Url::percentEncode($pipelineName) . '/runs/' . Url::percentEncode($runId) . '/cancel',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CancelPipelineRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels a pipeline run.
     *
     * @param request - CancelPipelineRunRequest
     *
     * @returns CancelPipelineRunResponse
     *
     * @param string                   $agentSpace
     * @param string                   $pipelineName
     * @param string                   $runId
     * @param CancelPipelineRunRequest $request
     *
     * @return CancelPipelineRunResponse
     */
    public function cancelPipelineRun($agentSpace, $pipelineName, $runId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->cancelPipelineRunWithOptions($agentSpace, $pipelineName, $runId, $request, $headers, $runtime);
    }

    /**
     * Creates an AgentSpace.
     *
     * @param request - CreateAgentSpaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAgentSpaceResponse
     *
     * @param CreateAgentSpaceRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CreateAgentSpaceResponse
     */
    public function createAgentSpaceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->agentSpace) {
            @$body['agentSpace'] = $request->agentSpace;
        }

        if (null !== $request->cmsWorkspace) {
            @$body['cmsWorkspace'] = $request->cmsWorkspace;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->mseNamespaceId) {
            @$body['mseNamespaceId'] = $request->mseNamespaceId;
        }

        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->trajectoryEmbeddingEnabled) {
            @$body['trajectoryEmbeddingEnabled'] = $request->trajectoryEmbeddingEnabled;
        }

        if (null !== $request->trajectoryStoreEnabled) {
            @$body['trajectoryStoreEnabled'] = $request->trajectoryStoreEnabled;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAgentSpace',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateAgentSpaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an AgentSpace.
     *
     * @param request - CreateAgentSpaceRequest
     *
     * @returns CreateAgentSpaceResponse
     *
     * @param CreateAgentSpaceRequest $request
     *
     * @return CreateAgentSpaceResponse
     */
    public function createAgentSpace($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAgentSpaceWithOptions($request, $headers, $runtime);
    }

    /**
     * Sends a message to a Loopie session and receives responses through Server-Sent Events (SSE).
     *
     * @remarks
     * Before calling this operation, initialize `agentloop_bot` by using `CreateLoopieAgent` and call `CreateLoopieThread` to obtain the `threadId`. Use `action=create` for both the first question and follow-up questions. Read SSE events one by one, parse the JSON in `data`, and concatenate the text fragments in `messages[].contents[]` in order. Failures before the stream starts are returned as HTTP error responses. After the stream starts, you must handle `error` events.
     * Sending concurrent `create` requests in the same session aborts the previous generation. Disconnecting does not actively stop the conversation. To reconnect, set the action to `reconnect`. To stop, set the action to `stop`.
     *
     * @param request - CreateChatRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateChatResponse
     *
     * @param CreateChatRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return CreateChatResponse
     */
    public function createChatWithSSE($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->action) {
            @$body['action'] = $request->action;
        }

        if (null !== $request->digitalEmployeeName) {
            @$body['digitalEmployeeName'] = $request->digitalEmployeeName;
        }

        if (null !== $request->messages) {
            @$body['messages'] = $request->messages;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->threadId) {
            @$body['threadId'] = $request->threadId;
        }

        if (null !== $request->variables) {
            @$body['variables'] = $request->variables;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateChat',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/chat',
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

                yield CreateChatResponse::fromMap([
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
     * Sends a message to a Loopie session and receives responses through Server-Sent Events (SSE).
     *
     * @remarks
     * Before calling this operation, initialize `agentloop_bot` by using `CreateLoopieAgent` and call `CreateLoopieThread` to obtain the `threadId`. Use `action=create` for both the first question and follow-up questions. Read SSE events one by one, parse the JSON in `data`, and concatenate the text fragments in `messages[].contents[]` in order. Failures before the stream starts are returned as HTTP error responses. After the stream starts, you must handle `error` events.
     * Sending concurrent `create` requests in the same session aborts the previous generation. Disconnecting does not actively stop the conversation. To reconnect, set the action to `reconnect`. To stop, set the action to `stop`.
     *
     * @param request - CreateChatRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateChatResponse
     *
     * @param CreateChatRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return CreateChatResponse
     */
    public function createChatWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->action) {
            @$body['action'] = $request->action;
        }

        if (null !== $request->digitalEmployeeName) {
            @$body['digitalEmployeeName'] = $request->digitalEmployeeName;
        }

        if (null !== $request->messages) {
            @$body['messages'] = $request->messages;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->threadId) {
            @$body['threadId'] = $request->threadId;
        }

        if (null !== $request->variables) {
            @$body['variables'] = $request->variables;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateChat',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/chat',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateChatResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends a message to a Loopie session and receives responses through Server-Sent Events (SSE).
     *
     * @remarks
     * Before calling this operation, initialize `agentloop_bot` by using `CreateLoopieAgent` and call `CreateLoopieThread` to obtain the `threadId`. Use `action=create` for both the first question and follow-up questions. Read SSE events one by one, parse the JSON in `data`, and concatenate the text fragments in `messages[].contents[]` in order. Failures before the stream starts are returned as HTTP error responses. After the stream starts, you must handle `error` events.
     * Sending concurrent `create` requests in the same session aborts the previous generation. Disconnecting does not actively stop the conversation. To reconnect, set the action to `reconnect`. To stop, set the action to `stop`.
     *
     * @param request - CreateChatRequest
     *
     * @returns CreateChatResponse
     *
     * @param CreateChatRequest $request
     *
     * @return CreateChatResponse
     */
    public function createChat($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createChatWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a context store.
     *
     * @param request - CreateContextStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateContextStoreResponse
     *
     * @param string                    $agentSpace
     * @param CreateContextStoreRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateContextStoreResponse
     */
    public function createContextStoreWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->contextStoreName) {
            @$body['contextStoreName'] = $request->contextStoreName;
        }

        if (null !== $request->contextType) {
            @$body['contextType'] = $request->contextType;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateContextStore',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/contextstore',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateContextStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a context store.
     *
     * @param request - CreateContextStoreRequest
     *
     * @returns CreateContextStoreResponse
     *
     * @param string                    $agentSpace
     * @param CreateContextStoreRequest $request
     *
     * @return CreateContextStoreResponse
     */
    public function createContextStore($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createContextStoreWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Creates an API key.
     *
     * @param request - CreateContextStoreAPIKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateContextStoreAPIKeyResponse
     *
     * @param string                          $agentSpace
     * @param string                          $contextStoreName
     * @param CreateContextStoreAPIKeyRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateContextStoreAPIKeyResponse
     */
    public function createContextStoreAPIKeyWithOptions($agentSpace, $contextStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateContextStoreAPIKey',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '/apikey',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateContextStoreAPIKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an API key.
     *
     * @param request - CreateContextStoreAPIKeyRequest
     *
     * @returns CreateContextStoreAPIKeyResponse
     *
     * @param string                          $agentSpace
     * @param string                          $contextStoreName
     * @param CreateContextStoreAPIKeyRequest $request
     *
     * @return CreateContextStoreAPIKeyResponse
     */
    public function createContextStoreAPIKey($agentSpace, $contextStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createContextStoreAPIKeyWithOptions($agentSpace, $contextStoreName, $request, $headers, $runtime);
    }

    /**
     * Creates a dataset and its field structure in a specified AgentSpace.
     *
     * @param request - CreateDatasetRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDatasetResponse
     *
     * @param string               $agentSpace
     * @param CreateDatasetRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CreateDatasetResponse
     */
    public function createDatasetWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->datasetName) {
            @$body['datasetName'] = $request->datasetName;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->schema) {
            @$body['schema'] = $request->schema;
        }

        if (null !== $request->ttlDays) {
            @$body['ttlDays'] = $request->ttlDays;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDataset',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/dataset',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDatasetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a dataset and its field structure in a specified AgentSpace.
     *
     * @param request - CreateDatasetRequest
     *
     * @returns CreateDatasetResponse
     *
     * @param string               $agentSpace
     * @param CreateDatasetRequest $request
     *
     * @return CreateDatasetResponse
     */
    public function createDataset($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDatasetWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Creates a named historical version for a dataset in a specified agent workspace to preserve the historical state of the dataset. You can call ListDatasetVersions to query version information. When a version is no longer needed, you can call DeleteDatasetVersion to delete it.
     *
     * @param request - CreateDatasetVersionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDatasetVersionResponse
     *
     * @param string                      $agentSpace
     * @param string                      $datasetName
     * @param CreateDatasetVersionRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateDatasetVersionResponse
     */
    public function createDatasetVersionWithOptions($agentSpace, $datasetName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->version) {
            @$body['version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDatasetVersion',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/dataset/' . Url::percentEncode($datasetName) . '/version',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDatasetVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a named historical version for a dataset in a specified agent workspace to preserve the historical state of the dataset. You can call ListDatasetVersions to query version information. When a version is no longer needed, you can call DeleteDatasetVersion to delete it.
     *
     * @param request - CreateDatasetVersionRequest
     *
     * @returns CreateDatasetVersionResponse
     *
     * @param string                      $agentSpace
     * @param string                      $datasetName
     * @param CreateDatasetVersionRequest $request
     *
     * @return CreateDatasetVersionResponse
     */
    public function createDatasetVersion($agentSpace, $datasetName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDatasetVersionWithOptions($agentSpace, $datasetName, $request, $headers, $runtime);
    }

    /**
     * Creates an evaluation task.
     *
     * @remarks
     * Calls CreateEvaluationTask to create an evaluation task in a specified AgentSpace. The server verifies AgentSpace permissions, initializes evaluation result storage, checks the uniqueness of the task name, and asynchronously creates and executes an EvaluationRun based on taskMode and runStrategies.
     * This operation is applicable for running built-in or custom evaluators on Trace, Dataset, or SLS Log data. It supports two execution strategies: historical backfill and continuous evaluation.
     *
     * @param request - CreateEvaluationTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateEvaluationTaskResponse
     *
     * @param string                      $agentSpace
     * @param CreateEvaluationTaskRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateEvaluationTaskResponse
     */
    public function createEvaluationTaskWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->channel) {
            @$body['channel'] = $request->channel;
        }

        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->dataFilter) {
            @$body['dataFilter'] = $request->dataFilter;
        }

        if (null !== $request->dataType) {
            @$body['dataType'] = $request->dataType;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->evaluators) {
            @$body['evaluators'] = $request->evaluators;
        }

        if (null !== $request->runStrategies) {
            @$body['runStrategies'] = $request->runStrategies;
        }

        if (null !== $request->tags) {
            @$body['tags'] = $request->tags;
        }

        if (null !== $request->taskMode) {
            @$body['taskMode'] = $request->taskMode;
        }

        if (null !== $request->taskName) {
            @$body['taskName'] = $request->taskName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateEvaluationTask',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluation-task/' . Url::percentEncode($agentSpace) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateEvaluationTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an evaluation task.
     *
     * @remarks
     * Calls CreateEvaluationTask to create an evaluation task in a specified AgentSpace. The server verifies AgentSpace permissions, initializes evaluation result storage, checks the uniqueness of the task name, and asynchronously creates and executes an EvaluationRun based on taskMode and runStrategies.
     * This operation is applicable for running built-in or custom evaluators on Trace, Dataset, or SLS Log data. It supports two execution strategies: historical backfill and continuous evaluation.
     *
     * @param request - CreateEvaluationTaskRequest
     *
     * @returns CreateEvaluationTaskResponse
     *
     * @param string                      $agentSpace
     * @param CreateEvaluationTaskRequest $request
     *
     * @return CreateEvaluationTaskResponse
     */
    public function createEvaluationTask($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createEvaluationTaskWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Creates an evaluator.
     *
     * @param request - CreateEvaluatorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateEvaluatorResponse
     *
     * @param string                 $agentSpace
     * @param CreateEvaluatorRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return CreateEvaluatorResponse
     */
    public function createEvaluatorWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->annotations) {
            @$body['annotations'] = $request->annotations;
        }

        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->metricName) {
            @$body['metricName'] = $request->metricName;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->properties) {
            @$body['properties'] = $request->properties;
        }

        if (null !== $request->skills) {
            @$body['skills'] = $request->skills;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        if (null !== $request->version) {
            @$body['version'] = $request->version;
        }

        if (null !== $request->versionDescription) {
            @$body['versionDescription'] = $request->versionDescription;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateEvaluator',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluators/' . Url::percentEncode($agentSpace) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateEvaluatorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an evaluator.
     *
     * @param request - CreateEvaluatorRequest
     *
     * @returns CreateEvaluatorResponse
     *
     * @param string                 $agentSpace
     * @param CreateEvaluatorRequest $request
     *
     * @return CreateEvaluatorResponse
     */
    public function createEvaluator($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createEvaluatorWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Creates an evaluator skill.
     *
     * @param request - CreateEvaluatorSkillRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateEvaluatorSkillResponse
     *
     * @param string                      $name
     * @param CreateEvaluatorSkillRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateEvaluatorSkillResponse
     */
    public function createEvaluatorSkillWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentSpace) {
            @$query['agentSpace'] = $request->agentSpace;
        }

        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->enable) {
            @$body['enable'] = $request->enable;
        }

        if (null !== $request->evaluatorVersion) {
            @$body['evaluatorVersion'] = $request->evaluatorVersion;
        }

        if (null !== $request->files) {
            @$body['files'] = $request->files;
        }

        if (null !== $request->skillName) {
            @$body['skillName'] = $request->skillName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateEvaluatorSkill',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluator/' . Url::percentEncode($name) . '/skill',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateEvaluatorSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an evaluator skill.
     *
     * @param request - CreateEvaluatorSkillRequest
     *
     * @returns CreateEvaluatorSkillResponse
     *
     * @param string                      $name
     * @param CreateEvaluatorSkillRequest $request
     *
     * @return CreateEvaluatorSkillResponse
     */
    public function createEvaluatorSkill($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createEvaluatorSkillWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Creates an experiment plan.
     *
     * @remarks
     * Calls CreateExperimentPlan to create an experiment plan in a specified AgentSpace. This operation is used to define the configuration for an offline or online experiment, including the data source, optional evaluators, and experiment groups required for online experiments. After the plan is created, call CreateExperimentRun to initiate the execution.
     *
     * @param request - CreateExperimentPlanRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateExperimentPlanResponse
     *
     * @param string                      $agentSpace
     * @param CreateExperimentPlanRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateExperimentPlanResponse
     */
    public function createExperimentPlanWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->datasetId) {
            @$body['datasetId'] = $request->datasetId;
        }

        if (null !== $request->datasetVersion) {
            @$body['datasetVersion'] = $request->datasetVersion;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->evaluators) {
            @$body['evaluators'] = $request->evaluators;
        }

        if (null !== $request->experimentType) {
            @$body['experimentType'] = $request->experimentType;
        }

        if (null !== $request->experiments) {
            @$body['experiments'] = $request->experiments;
        }

        if (null !== $request->input) {
            @$body['input'] = $request->input;
        }

        if (null !== $request->pipelineName) {
            @$body['pipelineName'] = $request->pipelineName;
        }

        if (null !== $request->planName) {
            @$body['planName'] = $request->planName;
        }

        if (null !== $request->querySql) {
            @$body['querySql'] = $request->querySql;
        }

        if (null !== $request->selectedItemIds) {
            @$body['selectedItemIds'] = $request->selectedItemIds;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateExperimentPlan',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experiments/' . Url::percentEncode($agentSpace) . '/plans',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateExperimentPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an experiment plan.
     *
     * @remarks
     * Calls CreateExperimentPlan to create an experiment plan in a specified AgentSpace. This operation is used to define the configuration for an offline or online experiment, including the data source, optional evaluators, and experiment groups required for online experiments. After the plan is created, call CreateExperimentRun to initiate the execution.
     *
     * @param request - CreateExperimentPlanRequest
     *
     * @returns CreateExperimentPlanResponse
     *
     * @param string                      $agentSpace
     * @param CreateExperimentPlanRequest $request
     *
     * @return CreateExperimentPlanResponse
     */
    public function createExperimentPlan($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createExperimentPlanWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Executes an experiment.
     *
     * @remarks
     * Calls CreateExperimentRun to initiate an experiment run based on an existing experiment plan. For online experiments, you typically only need to pass `experimentPlanId`. For offline experiments, you must pass `offlineExperiments` (1 to 5).
     *
     * @param request - CreateExperimentRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateExperimentRunResponse
     *
     * @param string                     $agentSpace
     * @param CreateExperimentRunRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return CreateExperimentRunResponse
     */
    public function createExperimentRunWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->completedAt) {
            @$body['completedAt'] = $request->completedAt;
        }

        if (null !== $request->completedTasks) {
            @$body['completedTasks'] = $request->completedTasks;
        }

        if (null !== $request->executedAt) {
            @$body['executedAt'] = $request->executedAt;
        }

        if (null !== $request->experimentPlanId) {
            @$body['experimentPlanId'] = $request->experimentPlanId;
        }

        if (null !== $request->failedTasks) {
            @$body['failedTasks'] = $request->failedTasks;
        }

        if (null !== $request->offlineExperiments) {
            @$body['offlineExperiments'] = $request->offlineExperiments;
        }

        if (null !== $request->recordName) {
            @$body['recordName'] = $request->recordName;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        if (null !== $request->totalTasks) {
            @$body['totalTasks'] = $request->totalTasks;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateExperimentRun',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experimentruns/' . Url::percentEncode($agentSpace) . '/execute',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateExperimentRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Executes an experiment.
     *
     * @remarks
     * Calls CreateExperimentRun to initiate an experiment run based on an existing experiment plan. For online experiments, you typically only need to pass `experimentPlanId`. For offline experiments, you must pass `offlineExperiments` (1 to 5).
     *
     * @param request - CreateExperimentRunRequest
     *
     * @returns CreateExperimentRunResponse
     *
     * @param string                     $agentSpace
     * @param CreateExperimentRunRequest $request
     *
     * @return CreateExperimentRunResponse
     */
    public function createExperimentRun($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createExperimentRunWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Creates a gym.
     *
     * @param request - CreateGymRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGymResponse
     *
     * @param string           $agentSpace
     * @param CreateGymRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return CreateGymResponse
     */
    public function createGymWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->gymId) {
            @$body['gymId'] = $request->gymId;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateGym',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/gyms',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateGymResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a gym.
     *
     * @param request - CreateGymRequest
     *
     * @returns CreateGymResponse
     *
     * @param string           $agentSpace
     * @param CreateGymRequest $request
     *
     * @return CreateGymResponse
     */
    public function createGym($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createGymWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Creates a Loopie agent for the current Alibaba Cloud account.
     *
     * @remarks
     * Call this operation once before using the global assistant for the first time, and set name to agentloop_bot. Repeatedly creating an agent with the same name under the same Alibaba Cloud account returns a success response and retains the existing configurations. After creation, you can call GetLoopieAgent to query the agent or call CreateLoopieThread to create a session.
     *
     * @param request - CreateLoopieAgentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLoopieAgentResponse
     *
     * @param CreateLoopieAgentRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateLoopieAgentResponse
     */
    public function createLoopieAgentWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateLoopieAgent',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/agents',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateLoopieAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Loopie agent for the current Alibaba Cloud account.
     *
     * @remarks
     * Call this operation once before using the global assistant for the first time, and set name to agentloop_bot. Repeatedly creating an agent with the same name under the same Alibaba Cloud account returns a success response and retains the existing configurations. After creation, you can call GetLoopieAgent to query the agent or call CreateLoopieThread to create a session.
     *
     * @param request - CreateLoopieAgentRequest
     *
     * @returns CreateLoopieAgentResponse
     *
     * @param CreateLoopieAgentRequest $request
     *
     * @return CreateLoopieAgentResponse
     */
    public function createLoopieAgent($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createLoopieAgentWithOptions($request, $headers, $runtime);
    }

    /**
     * Requests temporary upload credentials to directly upload files to the Loopie artifact directory.
     *
     * @remarks
     * Before the expire time, submit a form to the host by using OSS PostObject in multipart/form-data format, and ensure that the file field is placed at the end. The form key is the dir concatenated with the file name. The artifact path used for subsequent queries and downloads is the artifactPath concatenated with the file name. The file size cannot exceed maxSize. Files with the same name in the same directory are overwritten. Use a unique subdirectory or file name, keep the upload credentials secure, and do not write them to logs.
     *
     * @param request - CreateLoopieArtifactUploadTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLoopieArtifactUploadTokenResponse
     *
     * @param CreateLoopieArtifactUploadTokenRequest $request
     * @param string[]                               $headers
     * @param RuntimeOptions                         $runtime
     *
     * @return CreateLoopieArtifactUploadTokenResponse
     */
    public function createLoopieArtifactUploadTokenWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->artifactPath) {
            @$body['artifactPath'] = $request->artifactPath;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateLoopieArtifactUploadToken',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/agent/artifact/uploadToken',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateLoopieArtifactUploadTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Requests temporary upload credentials to directly upload files to the Loopie artifact directory.
     *
     * @remarks
     * Before the expire time, submit a form to the host by using OSS PostObject in multipart/form-data format, and ensure that the file field is placed at the end. The form key is the dir concatenated with the file name. The artifact path used for subsequent queries and downloads is the artifactPath concatenated with the file name. The file size cannot exceed maxSize. Files with the same name in the same directory are overwritten. Use a unique subdirectory or file name, keep the upload credentials secure, and do not write them to logs.
     *
     * @param request - CreateLoopieArtifactUploadTokenRequest
     *
     * @returns CreateLoopieArtifactUploadTokenResponse
     *
     * @param CreateLoopieArtifactUploadTokenRequest $request
     *
     * @return CreateLoopieArtifactUploadTokenResponse
     */
    public function createLoopieArtifactUploadToken($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createLoopieArtifactUploadTokenWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a Loopie session and returns the session ID used to send messages and query history.
     *
     * @remarks
     * Before using this operation for the first time, call `CreateLoopieAgent` to initialize `agentloop_bot`. In `attributes`, `agentspace`, `entry_type` (fixed to `global_assistant`), and `business_region` are required. Save the returned `threadId` and reuse it in subsequent conversations. Repeated calls create multiple sessions.
     *
     * @param request - CreateLoopieThreadRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLoopieThreadResponse
     *
     * @param string                    $name
     * @param CreateLoopieThreadRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateLoopieThreadResponse
     */
    public function createLoopieThreadWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentspace) {
            @$body['agentspace'] = $request->agentspace;
        }

        if (null !== $request->attributes) {
            @$body['attributes'] = $request->attributes;
        }

        if (null !== $request->title) {
            @$body['title'] = $request->title;
        }

        if (null !== $request->variables) {
            @$body['variables'] = $request->variables;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateLoopieThread',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/agents/' . Url::percentEncode($name) . '/threads',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateLoopieThreadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Loopie session and returns the session ID used to send messages and query history.
     *
     * @remarks
     * Before using this operation for the first time, call `CreateLoopieAgent` to initialize `agentloop_bot`. In `attributes`, `agentspace`, `entry_type` (fixed to `global_assistant`), and `business_region` are required. Save the returned `threadId` and reuse it in subsequent conversations. Repeated calls create multiple sessions.
     *
     * @param request - CreateLoopieThreadRequest
     *
     * @returns CreateLoopieThreadResponse
     *
     * @param string                    $name
     * @param CreateLoopieThreadRequest $request
     *
     * @return CreateLoopieThreadResponse
     */
    public function createLoopieThread($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createLoopieThreadWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Performs a synchronous multimodal evaluation on a single image or audio/video file and directly returns the score.
     *
     * @param request - CreateMultiModalTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMultiModalTaskResponse
     *
     * @param CreateMultiModalTaskRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateMultiModalTaskResponse
     */
    public function createMultiModalTaskWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentSpace) {
            @$body['agentSpace'] = $request->agentSpace;
        }

        if (null !== $request->args) {
            @$body['args'] = $request->args;
        }

        if (null !== $request->arn) {
            @$body['arn'] = $request->arn;
        }

        if (null !== $request->evaluatorRef) {
            @$body['evaluatorRef'] = $request->evaluatorRef;
        }

        if (null !== $request->ossRegion) {
            @$body['ossRegion'] = $request->ossRegion;
        }

        if (null !== $request->prompt) {
            @$body['prompt'] = $request->prompt;
        }

        if (null !== $request->taskName) {
            @$body['taskName'] = $request->taskName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateMultiModalTask',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/media-processings',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateMultiModalTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a synchronous multimodal evaluation on a single image or audio/video file and directly returns the score.
     *
     * @param request - CreateMultiModalTaskRequest
     *
     * @returns CreateMultiModalTaskResponse
     *
     * @param CreateMultiModalTaskRequest $request
     *
     * @return CreateMultiModalTaskResponse
     */
    public function createMultiModalTask($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createMultiModalTaskWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an optimization project.
     *
     * @remarks
     * Creates an optimization project and prepares associated resources. Returns 400 InvalidParameter if a parameter is invalid, 404 AgentSpaceNotExist if the space does not exist, and 409 OptimizationProjectAlreadyExist if the name or canonicalized dataset key is already in use. Returns 409 IdempotentParameterMismatch if the same token is used for different requests. Returns 409 OptimizationProjectConflict if a resource status conflict occurs, and 409 AgentSpaceOperationInProgress if the AgentSpace is processing other resource operations. The error response includes requestId, code, and message.
     *
     * @param request - CreateOptimizationProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOptimizationProjectResponse
     *
     * @param string                           $agentSpace
     * @param CreateOptimizationProjectRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateOptimizationProjectResponse
     */
    public function createOptimizationProjectWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->projectName) {
            @$body['projectName'] = $request->projectName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateOptimizationProject',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/optimizationprojects',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateOptimizationProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an optimization project.
     *
     * @remarks
     * Creates an optimization project and prepares associated resources. Returns 400 InvalidParameter if a parameter is invalid, 404 AgentSpaceNotExist if the space does not exist, and 409 OptimizationProjectAlreadyExist if the name or canonicalized dataset key is already in use. Returns 409 IdempotentParameterMismatch if the same token is used for different requests. Returns 409 OptimizationProjectConflict if a resource status conflict occurs, and 409 AgentSpaceOperationInProgress if the AgentSpace is processing other resource operations. The error response includes requestId, code, and message.
     *
     * @param request - CreateOptimizationProjectRequest
     *
     * @returns CreateOptimizationProjectResponse
     *
     * @param string                           $agentSpace
     * @param CreateOptimizationProjectRequest $request
     *
     * @return CreateOptimizationProjectResponse
     */
    public function createOptimizationProject($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createOptimizationProjectWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Creates a run for the specified optimization task and returns the run ID. When preview is set to true, an independent preview run is executed to generate candidate results and evidence. The preview run does not publish candidate artifacts or advance the formal run history.
     *
     * @param request - CreateOptimizeRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOptimizeRunResponse
     *
     * @param string                   $agentSpace
     * @param string                   $optimizeTaskName
     * @param CreateOptimizeRunRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateOptimizeRunResponse
     */
    public function createOptimizeRunWithOptions($agentSpace, $optimizeTaskName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->input) {
            @$body['input'] = $request->input;
        }

        if (null !== $request->preview) {
            @$body['preview'] = $request->preview;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateOptimizeRun',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/optimizetasks/' . Url::percentEncode($optimizeTaskName) . '/runs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateOptimizeRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a run for the specified optimization task and returns the run ID. When preview is set to true, an independent preview run is executed to generate candidate results and evidence. The preview run does not publish candidate artifacts or advance the formal run history.
     *
     * @param request - CreateOptimizeRunRequest
     *
     * @returns CreateOptimizeRunResponse
     *
     * @param string                   $agentSpace
     * @param string                   $optimizeTaskName
     * @param CreateOptimizeRunRequest $request
     *
     * @return CreateOptimizeRunResponse
     */
    public function createOptimizeRun($agentSpace, $optimizeTaskName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createOptimizeRunWithOptions($agentSpace, $optimizeTaskName, $request, $headers, $runtime);
    }

    /**
     * Creates an optimization task in a specified AgentSpace, and configures the task type, status, and type-specific parameters. Optional prompts only support inline Markdown.
     *
     * @param request - CreateOptimizeTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOptimizeTaskResponse
     *
     * @param string                    $agentSpace
     * @param CreateOptimizeTaskRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateOptimizeTaskResponse
     */
    public function createOptimizeTaskWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->optimizeTaskName) {
            @$body['optimizeTaskName'] = $request->optimizeTaskName;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateOptimizeTask',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/optimizetasks',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateOptimizeTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an optimization task in a specified AgentSpace, and configures the task type, status, and type-specific parameters. Optional prompts only support inline Markdown.
     *
     * @param request - CreateOptimizeTaskRequest
     *
     * @returns CreateOptimizeTaskResponse
     *
     * @param string                    $agentSpace
     * @param CreateOptimizeTaskRequest $request
     *
     * @return CreateOptimizeTaskResponse
     */
    public function createOptimizeTask($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createOptimizeTaskWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Creates a pipeline. When an OSS data source is used, an import task is asynchronously executed after the pipeline is created.
     *
     * @remarks
     * ## OSS import
     * - Set `source.type` to `oss`, and specify `format`, `region`, `roleArn`, and `uri` in `source.oss`. Omit `source.inputFields`. For `formatOptions`, you can only omit it or pass an empty object `{}`.
     * - Valid values for `format`: `media` (audio and video), `mcap` (MCAP), and `lerobot` (LeRobot). To import data directly, set `pipeline.nodes` to `[]`. Audio and video (`media`) and MCAP (`mcap`) only support the `where`, `extend`, and `project` row-by-row processing nodes. The `id` of each node must be non-empty and unique within the same pipeline.
     * - Set `sink.type` to `dataset`, and specify an existing dataset in the same agent space by using `sink.dataset`. The destination dataset must contain all output fields, and the field types must be compatible. You can call `PreviewPipeline` to view the output fields first.
     * - Set `executePolicy.mode` to `RunOnce`. You can omit `runOnce`. OSS import ignores time windows. If a time field is passed, the value must be an integer.
     * - The import scope is re-determined upon submission. During formal execution, the service first checks whether the audio, video, and MCAP files exist, are non-empty, and are readable, and then processes each record. A successful preview does not guarantee that the files can be imported.
     * - A successful creation indicates that the asynchronous task has been accepted. Use the pipeline name to call `ListPipelineRuns` to query the import progress and results.
     * ### Sample OSS creation request
     * ```json
     * {
     *   "pipelineName": "robot_import_example",
     *   "pipeline": {"nodes": []},
     *   "source": {"type": "oss", "oss": {"format": "lerobot", "region": "cn-beijing", "roleArn": "acs:ram::1234567890123456:role/oss-reader", "uri": "oss://example-bucket/robot-datasets/"}},
     *   "sink": {"type": "dataset", "dataset": {"agentSpace": "my-agent-space", "dataset": "robot-import-target"}},
     *   "executePolicy": {"mode": "RunOnce"}
     * }
     * ```
     *
     * @param request - CreatePipelineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePipelineResponse
     *
     * @param string                $agentSpace
     * @param CreatePipelineRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return CreatePipelineResponse
     */
    public function createPipelineWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->executePolicy) {
            @$body['executePolicy'] = $request->executePolicy;
        }

        if (null !== $request->pipeline) {
            @$body['pipeline'] = $request->pipeline;
        }

        if (null !== $request->pipelineKind) {
            @$body['pipelineKind'] = $request->pipelineKind;
        }

        if (null !== $request->pipelineName) {
            @$body['pipelineName'] = $request->pipelineName;
        }

        if (null !== $request->sink) {
            @$body['sink'] = $request->sink;
        }

        if (null !== $request->source) {
            @$body['source'] = $request->source;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreatePipeline',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreatePipelineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a pipeline. When an OSS data source is used, an import task is asynchronously executed after the pipeline is created.
     *
     * @remarks
     * ## OSS import
     * - Set `source.type` to `oss`, and specify `format`, `region`, `roleArn`, and `uri` in `source.oss`. Omit `source.inputFields`. For `formatOptions`, you can only omit it or pass an empty object `{}`.
     * - Valid values for `format`: `media` (audio and video), `mcap` (MCAP), and `lerobot` (LeRobot). To import data directly, set `pipeline.nodes` to `[]`. Audio and video (`media`) and MCAP (`mcap`) only support the `where`, `extend`, and `project` row-by-row processing nodes. The `id` of each node must be non-empty and unique within the same pipeline.
     * - Set `sink.type` to `dataset`, and specify an existing dataset in the same agent space by using `sink.dataset`. The destination dataset must contain all output fields, and the field types must be compatible. You can call `PreviewPipeline` to view the output fields first.
     * - Set `executePolicy.mode` to `RunOnce`. You can omit `runOnce`. OSS import ignores time windows. If a time field is passed, the value must be an integer.
     * - The import scope is re-determined upon submission. During formal execution, the service first checks whether the audio, video, and MCAP files exist, are non-empty, and are readable, and then processes each record. A successful preview does not guarantee that the files can be imported.
     * - A successful creation indicates that the asynchronous task has been accepted. Use the pipeline name to call `ListPipelineRuns` to query the import progress and results.
     * ### Sample OSS creation request
     * ```json
     * {
     *   "pipelineName": "robot_import_example",
     *   "pipeline": {"nodes": []},
     *   "source": {"type": "oss", "oss": {"format": "lerobot", "region": "cn-beijing", "roleArn": "acs:ram::1234567890123456:role/oss-reader", "uri": "oss://example-bucket/robot-datasets/"}},
     *   "sink": {"type": "dataset", "dataset": {"agentSpace": "my-agent-space", "dataset": "robot-import-target"}},
     *   "executePolicy": {"mode": "RunOnce"}
     * }
     * ```
     *
     * @param request - CreatePipelineRequest
     *
     * @returns CreatePipelineResponse
     *
     * @param string                $agentSpace
     * @param CreatePipelineRequest $request
     *
     * @return CreatePipelineResponse
     */
    public function createPipeline($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createPipelineWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Deletes an AgentSpace.
     *
     * @param request - DeleteAgentSpaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAgentSpaceResponse
     *
     * @param string                  $agentSpace
     * @param DeleteAgentSpaceRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteAgentSpaceResponse
     */
    public function deleteAgentSpaceWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->deleteCmsWorkspace) {
            @$query['deleteCmsWorkspace'] = $request->deleteCmsWorkspace;
        }

        if (null !== $request->deleteMseNamespace) {
            @$query['deleteMseNamespace'] = $request->deleteMseNamespace;
        }

        if (null !== $request->deleteSlsProject) {
            @$query['deleteSlsProject'] = $request->deleteSlsProject;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAgentSpace',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteAgentSpaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an AgentSpace.
     *
     * @param request - DeleteAgentSpaceRequest
     *
     * @returns DeleteAgentSpaceResponse
     *
     * @param string                  $agentSpace
     * @param DeleteAgentSpaceRequest $request
     *
     * @return DeleteAgentSpaceResponse
     */
    public function deleteAgentSpace($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAgentSpaceWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Deletes a context store.
     *
     * @param request - DeleteContextStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteContextStoreResponse
     *
     * @param string                    $agentSpace
     * @param string                    $contextStoreName
     * @param DeleteContextStoreRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteContextStoreResponse
     */
    public function deleteContextStoreWithOptions($agentSpace, $contextStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->deleteOutputDataset) {
            @$query['deleteOutputDataset'] = $request->deleteOutputDataset;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteContextStore',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteContextStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a context store.
     *
     * @param request - DeleteContextStoreRequest
     *
     * @returns DeleteContextStoreResponse
     *
     * @param string                    $agentSpace
     * @param string                    $contextStoreName
     * @param DeleteContextStoreRequest $request
     *
     * @return DeleteContextStoreResponse
     */
    public function deleteContextStore($agentSpace, $contextStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteContextStoreWithOptions($agentSpace, $contextStoreName, $request, $headers, $runtime);
    }

    /**
     * Delete an API key.
     *
     * @param request - DeleteContextStoreAPIKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteContextStoreAPIKeyResponse
     *
     * @param string                          $agentSpace
     * @param string                          $contextStoreName
     * @param string                          $name
     * @param DeleteContextStoreAPIKeyRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteContextStoreAPIKeyResponse
     */
    public function deleteContextStoreAPIKeyWithOptions($agentSpace, $contextStoreName, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteContextStoreAPIKey',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '/apikey/' . Url::percentEncode($name) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteContextStoreAPIKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Delete an API key.
     *
     * @param request - DeleteContextStoreAPIKeyRequest
     *
     * @returns DeleteContextStoreAPIKeyResponse
     *
     * @param string                          $agentSpace
     * @param string                          $contextStoreName
     * @param string                          $name
     * @param DeleteContextStoreAPIKeyRequest $request
     *
     * @return DeleteContextStoreAPIKeyResponse
     */
    public function deleteContextStoreAPIKey($agentSpace, $contextStoreName, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteContextStoreAPIKeyWithOptions($agentSpace, $contextStoreName, $name, $request, $headers, $runtime);
    }

    /**
     * Deletes a dataset.
     *
     * @param request - DeleteDatasetRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDatasetResponse
     *
     * @param string               $agentSpace
     * @param string               $datasetName
     * @param DeleteDatasetRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteDatasetResponse
     */
    public function deleteDatasetWithOptions($agentSpace, $datasetName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDataset',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/dataset/' . Url::percentEncode($datasetName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDatasetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a dataset.
     *
     * @param request - DeleteDatasetRequest
     *
     * @returns DeleteDatasetResponse
     *
     * @param string               $agentSpace
     * @param string               $datasetName
     * @param DeleteDatasetRequest $request
     *
     * @return DeleteDatasetResponse
     */
    public function deleteDataset($agentSpace, $datasetName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDatasetWithOptions($agentSpace, $datasetName, $request, $headers, $runtime);
    }

    /**
     * Deletes a historical version of a dataset in a specified agent space. After the deletion, the version no longer appears in the list returned by ListDatasetVersions. This operation does not delete the dataset itself, current data, or other historical versions.
     *
     * @param request - DeleteDatasetVersionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDatasetVersionResponse
     *
     * @param string                      $agentSpace
     * @param string                      $datasetName
     * @param string                      $version
     * @param DeleteDatasetVersionRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteDatasetVersionResponse
     */
    public function deleteDatasetVersionWithOptions($agentSpace, $datasetName, $version, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDatasetVersion',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/dataset/' . Url::percentEncode($datasetName) . '/version/' . Url::percentEncode($version) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDatasetVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a historical version of a dataset in a specified agent space. After the deletion, the version no longer appears in the list returned by ListDatasetVersions. This operation does not delete the dataset itself, current data, or other historical versions.
     *
     * @param request - DeleteDatasetVersionRequest
     *
     * @returns DeleteDatasetVersionResponse
     *
     * @param string                      $agentSpace
     * @param string                      $datasetName
     * @param string                      $version
     * @param DeleteDatasetVersionRequest $request
     *
     * @return DeleteDatasetVersionResponse
     */
    public function deleteDatasetVersion($agentSpace, $datasetName, $version, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDatasetVersionWithOptions($agentSpace, $datasetName, $version, $request, $headers, $runtime);
    }

    /**
     * Deletes an evaluation run.
     *
     * @param request - DeleteEvaluationRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEvaluationRunResponse
     *
     * @param string                     $agentSpace
     * @param string                     $taskId
     * @param string                     $runId
     * @param DeleteEvaluationRunRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteEvaluationRunResponse
     */
    public function deleteEvaluationRunWithOptions($agentSpace, $taskId, $runId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteEvaluationRun',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluation-task/' . Url::percentEncode($agentSpace) . '/' . Url::percentEncode($taskId) . '/run/' . Url::percentEncode($runId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteEvaluationRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an evaluation run.
     *
     * @param request - DeleteEvaluationRunRequest
     *
     * @returns DeleteEvaluationRunResponse
     *
     * @param string                     $agentSpace
     * @param string                     $taskId
     * @param string                     $runId
     * @param DeleteEvaluationRunRequest $request
     *
     * @return DeleteEvaluationRunResponse
     */
    public function deleteEvaluationRun($agentSpace, $taskId, $runId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteEvaluationRunWithOptions($agentSpace, $taskId, $runId, $request, $headers, $runtime);
    }

    /**
     * Deletes an evaluation task.
     *
     * @param request - DeleteEvaluationTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEvaluationTaskResponse
     *
     * @param string                      $agentSpace
     * @param string                      $taskId
     * @param DeleteEvaluationTaskRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteEvaluationTaskResponse
     */
    public function deleteEvaluationTaskWithOptions($agentSpace, $taskId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteEvaluationTask',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluation-task/' . Url::percentEncode($agentSpace) . '/' . Url::percentEncode($taskId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteEvaluationTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an evaluation task.
     *
     * @param request - DeleteEvaluationTaskRequest
     *
     * @returns DeleteEvaluationTaskResponse
     *
     * @param string                      $agentSpace
     * @param string                      $taskId
     * @param DeleteEvaluationTaskRequest $request
     *
     * @return DeleteEvaluationTaskResponse
     */
    public function deleteEvaluationTask($agentSpace, $taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteEvaluationTaskWithOptions($agentSpace, $taskId, $request, $headers, $runtime);
    }

    /**
     * Deletes an evaluator.
     *
     * @param request - DeleteEvaluatorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEvaluatorResponse
     *
     * @param string                 $agentSpace
     * @param string                 $name
     * @param DeleteEvaluatorRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteEvaluatorResponse
     */
    public function deleteEvaluatorWithOptions($agentSpace, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->version) {
            @$query['version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteEvaluator',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluators/' . Url::percentEncode($agentSpace) . '/' . Url::percentEncode($name) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteEvaluatorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an evaluator.
     *
     * @param request - DeleteEvaluatorRequest
     *
     * @returns DeleteEvaluatorResponse
     *
     * @param string                 $agentSpace
     * @param string                 $name
     * @param DeleteEvaluatorRequest $request
     *
     * @return DeleteEvaluatorResponse
     */
    public function deleteEvaluator($agentSpace, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteEvaluatorWithOptions($agentSpace, $name, $request, $headers, $runtime);
    }

    /**
     * Deletes an evaluator skill.
     *
     * @param request - DeleteEvaluatorSkillRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEvaluatorSkillResponse
     *
     * @param string                      $name
     * @param string                      $skillName
     * @param DeleteEvaluatorSkillRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteEvaluatorSkillResponse
     */
    public function deleteEvaluatorSkillWithOptions($name, $skillName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentSpace) {
            @$query['agentSpace'] = $request->agentSpace;
        }

        if (null !== $request->evaluatorVersion) {
            @$query['evaluatorVersion'] = $request->evaluatorVersion;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteEvaluatorSkill',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluator/' . Url::percentEncode($name) . '/skill/' . Url::percentEncode($skillName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteEvaluatorSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an evaluator skill.
     *
     * @param request - DeleteEvaluatorSkillRequest
     *
     * @returns DeleteEvaluatorSkillResponse
     *
     * @param string                      $name
     * @param string                      $skillName
     * @param DeleteEvaluatorSkillRequest $request
     *
     * @return DeleteEvaluatorSkillResponse
     */
    public function deleteEvaluatorSkill($name, $skillName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteEvaluatorSkillWithOptions($name, $skillName, $request, $headers, $runtime);
    }

    /**
     * Deletes an experiment plan.
     *
     * @remarks
     * Calls DeleteExperimentPlan to delete a specified experiment plan. After deletion, no new executions can be initiated based on this plan. Existing experiment records can still be queried.
     *
     * @param request - DeleteExperimentPlanRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteExperimentPlanResponse
     *
     * @param string                      $agentSpace
     * @param string                      $planId
     * @param DeleteExperimentPlanRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteExperimentPlanResponse
     */
    public function deleteExperimentPlanWithOptions($agentSpace, $planId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteExperimentPlan',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experiments/' . Url::percentEncode($agentSpace) . '/plans/' . Url::percentEncode($planId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteExperimentPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an experiment plan.
     *
     * @remarks
     * Calls DeleteExperimentPlan to delete a specified experiment plan. After deletion, no new executions can be initiated based on this plan. Existing experiment records can still be queried.
     *
     * @param request - DeleteExperimentPlanRequest
     *
     * @returns DeleteExperimentPlanResponse
     *
     * @param string                      $agentSpace
     * @param string                      $planId
     * @param DeleteExperimentPlanRequest $request
     *
     * @return DeleteExperimentPlanResponse
     */
    public function deleteExperimentPlan($agentSpace, $planId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteExperimentPlanWithOptions($agentSpace, $planId, $request, $headers, $runtime);
    }

    /**
     * Deletes an experiment record.
     *
     * @remarks
     * Calls DeleteExperimentRun to delete a specified experiment run record. Deleting a record does not delete the experiment plan to which it belongs.
     *
     * @param request - DeleteExperimentRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteExperimentRunResponse
     *
     * @param string                     $agentSpace
     * @param string                     $recordId
     * @param DeleteExperimentRunRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteExperimentRunResponse
     */
    public function deleteExperimentRunWithOptions($agentSpace, $recordId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteExperimentRun',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experimentruns/' . Url::percentEncode($agentSpace) . '/records/' . Url::percentEncode($recordId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteExperimentRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an experiment record.
     *
     * @remarks
     * Calls DeleteExperimentRun to delete a specified experiment run record. Deleting a record does not delete the experiment plan to which it belongs.
     *
     * @param request - DeleteExperimentRunRequest
     *
     * @returns DeleteExperimentRunResponse
     *
     * @param string                     $agentSpace
     * @param string                     $recordId
     * @param DeleteExperimentRunRequest $request
     *
     * @return DeleteExperimentRunResponse
     */
    public function deleteExperimentRun($agentSpace, $recordId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteExperimentRunWithOptions($agentSpace, $recordId, $request, $headers, $runtime);
    }

    /**
     * Deletes a gym.
     *
     * @param request - DeleteGymRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGymResponse
     *
     * @param string           $agentSpace
     * @param string           $gymId
     * @param DeleteGymRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return DeleteGymResponse
     */
    public function deleteGymWithOptions($agentSpace, $gymId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->force) {
            @$query['force'] = $request->force;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteGym',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/gyms/' . Url::percentEncode($gymId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteGymResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a gym.
     *
     * @param request - DeleteGymRequest
     *
     * @returns DeleteGymResponse
     *
     * @param string           $agentSpace
     * @param string           $gymId
     * @param DeleteGymRequest $request
     *
     * @return DeleteGymResponse
     */
    public function deleteGym($agentSpace, $gymId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteGymWithOptions($agentSpace, $gymId, $request, $headers, $runtime);
    }

    /**
     * Deletes an optimization project.
     *
     * @remarks
     * Deletes a project and its self-managed exclusive nodes by name. By default, self-managed exclusive datasets are also deleted. External or shared resources are retained. If a project with the same name is recreated, subsequent requests apply to the new project. Returns deleted=true even if the project is already deleted or does not exist. Returns 404 AgentSpaceNotExist if the AgentSpace does not exist. Returns 409 OptimizationProjectConflict if a resource status conflict occurs, or 409 AgentSpaceOperationInProgress if the AgentSpace is processing other resource operations. The error response includes requestId, code, and message.
     *
     * @param request - DeleteOptimizationProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteOptimizationProjectResponse
     *
     * @param string                           $agentSpace
     * @param string                           $projectName
     * @param DeleteOptimizationProjectRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return DeleteOptimizationProjectResponse
     */
    public function deleteOptimizationProjectWithOptions($agentSpace, $projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->retainData) {
            @$query['retainData'] = $request->retainData;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteOptimizationProject',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/optimizationprojects/' . Url::percentEncode($projectName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteOptimizationProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an optimization project.
     *
     * @remarks
     * Deletes a project and its self-managed exclusive nodes by name. By default, self-managed exclusive datasets are also deleted. External or shared resources are retained. If a project with the same name is recreated, subsequent requests apply to the new project. Returns deleted=true even if the project is already deleted or does not exist. Returns 404 AgentSpaceNotExist if the AgentSpace does not exist. Returns 409 OptimizationProjectConflict if a resource status conflict occurs, or 409 AgentSpaceOperationInProgress if the AgentSpace is processing other resource operations. The error response includes requestId, code, and message.
     *
     * @param request - DeleteOptimizationProjectRequest
     *
     * @returns DeleteOptimizationProjectResponse
     *
     * @param string                           $agentSpace
     * @param string                           $projectName
     * @param DeleteOptimizationProjectRequest $request
     *
     * @return DeleteOptimizationProjectResponse
     */
    public function deleteOptimizationProject($agentSpace, $projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteOptimizationProjectWithOptions($agentSpace, $projectName, $request, $headers, $runtime);
    }

    /**
     * Deletes an optimization task in a specified AgentSpace.
     *
     * @param request - DeleteOptimizeTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteOptimizeTaskResponse
     *
     * @param string                    $agentSpace
     * @param string                    $optimizeTaskName
     * @param DeleteOptimizeTaskRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteOptimizeTaskResponse
     */
    public function deleteOptimizeTaskWithOptions($agentSpace, $optimizeTaskName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteOptimizeTask',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/optimizetasks/' . Url::percentEncode($optimizeTaskName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteOptimizeTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an optimization task in a specified AgentSpace.
     *
     * @param request - DeleteOptimizeTaskRequest
     *
     * @returns DeleteOptimizeTaskResponse
     *
     * @param string                    $agentSpace
     * @param string                    $optimizeTaskName
     * @param DeleteOptimizeTaskRequest $request
     *
     * @return DeleteOptimizeTaskResponse
     */
    public function deleteOptimizeTask($agentSpace, $optimizeTaskName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteOptimizeTaskWithOptions($agentSpace, $optimizeTaskName, $request, $headers, $runtime);
    }

    /**
     * Deletes a pipeline.
     *
     * @param request - DeletePipelineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeletePipelineResponse
     *
     * @param string                $agentSpace
     * @param string                $pipelineName
     * @param DeletePipelineRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return DeletePipelineResponse
     */
    public function deletePipelineWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeletePipeline',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline/' . Url::percentEncode($pipelineName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeletePipelineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a pipeline.
     *
     * @param request - DeletePipelineRequest
     *
     * @returns DeletePipelineResponse
     *
     * @param string                $agentSpace
     * @param string                $pipelineName
     * @param DeletePipelineRequest $request
     *
     * @return DeletePipelineResponse
     */
    public function deletePipeline($agentSpace, $pipelineName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deletePipelineWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime);
    }

    /**
     * Deletes a historical user pipeline draft.
     *
     * @remarks
     * Deletes a single draft or published snapshot of a specified AgentSpace by draft ID. If the draft does not exist, the operation still returns a success response, and the deleted field indicates whether a record was actually deleted.
     *
     * @param request - DeletePipelineDraftRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeletePipelineDraftResponse
     *
     * @param string                     $agentSpace
     * @param string                     $draftId
     * @param DeletePipelineDraftRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DeletePipelineDraftResponse
     */
    public function deletePipelineDraftWithOptions($agentSpace, $draftId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeletePipelineDraft',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline-drafts/' . Url::percentEncode($draftId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeletePipelineDraftResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a historical user pipeline draft.
     *
     * @remarks
     * Deletes a single draft or published snapshot of a specified AgentSpace by draft ID. If the draft does not exist, the operation still returns a success response, and the deleted field indicates whether a record was actually deleted.
     *
     * @param request - DeletePipelineDraftRequest
     *
     * @returns DeletePipelineDraftResponse
     *
     * @param string                     $agentSpace
     * @param string                     $draftId
     * @param DeletePipelineDraftRequest $request
     *
     * @return DeletePipelineDraftResponse
     */
    public function deletePipelineDraft($agentSpace, $draftId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deletePipelineDraftWithOptions($agentSpace, $draftId, $request, $headers, $runtime);
    }

    /**
     * Queries regions.
     *
     * @param request - DescribeRegionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeRegionsResponse
     *
     * @param DescribeRegionsRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return DescribeRegionsResponse
     */
    public function describeRegionsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->language) {
            @$query['language'] = $request->language;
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
            'action' => 'DescribeRegions',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/regions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries regions.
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
        $headers = [];

        return $this->describeRegionsWithOptions($request, $headers, $runtime);
    }

    /**
     * Executes a query statement.
     *
     * @remarks
     * Calls CreateEvaluationTask to create an evaluation task in a specified AgentSpace. The server validates AgentSpace permissions, initializes evaluation result storage, checks task name uniqueness, and asynchronously creates and executes an EvaluationRun based on `taskMode` and `runStrategies`.
     * This operation is applicable to running built-in or custom evaluators on Trace, Dataset, or SLS Log data. It supports two execution strategies: historical backfill and continuous evaluation.
     *
     * @param request - ExecuteQueryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExecuteQueryResponse
     *
     * @param string              $agentSpace
     * @param string              $datasetName
     * @param ExecuteQueryRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ExecuteQueryResponse
     */
    public function executeQueryWithOptions($agentSpace, $datasetName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->annotationFilter) {
            @$body['annotationFilter'] = $request->annotationFilter;
        }

        if (null !== $request->from) {
            @$body['from'] = $request->from;
        }

        if (null !== $request->length) {
            @$body['length'] = $request->length;
        }

        if (null !== $request->maxOutputLength) {
            @$body['maxOutputLength'] = $request->maxOutputLength;
        }

        if (null !== $request->offset) {
            @$body['offset'] = $request->offset;
        }

        if (null !== $request->query) {
            @$body['query'] = $request->query;
        }

        if (null !== $request->to) {
            @$body['to'] = $request->to;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        if (null !== $request->version) {
            @$body['version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ExecuteQuery',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/dataset/' . Url::percentEncode($datasetName) . '/query',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ExecuteQueryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Executes a query statement.
     *
     * @remarks
     * Calls CreateEvaluationTask to create an evaluation task in a specified AgentSpace. The server validates AgentSpace permissions, initializes evaluation result storage, checks task name uniqueness, and asynchronously creates and executes an EvaluationRun based on `taskMode` and `runStrategies`.
     * This operation is applicable to running built-in or custom evaluators on Trace, Dataset, or SLS Log data. It supports two execution strategies: historical backfill and continuous evaluation.
     *
     * @param request - ExecuteQueryRequest
     *
     * @returns ExecuteQueryResponse
     *
     * @param string              $agentSpace
     * @param string              $datasetName
     * @param ExecuteQueryRequest $request
     *
     * @return ExecuteQueryResponse
     */
    public function executeQuery($agentSpace, $datasetName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->executeQueryWithOptions($agentSpace, $datasetName, $request, $headers, $runtime);
    }

    /**
     * Queries an AgentSpace.
     *
     * @param request - GetAgentSpaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAgentSpaceResponse
     *
     * @param string               $agentSpace
     * @param GetAgentSpaceRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetAgentSpaceResponse
     */
    public function getAgentSpaceWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetAgentSpace',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAgentSpaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries an AgentSpace.
     *
     * @param request - GetAgentSpaceRequest
     *
     * @returns GetAgentSpaceResponse
     *
     * @param string               $agentSpace
     * @param GetAgentSpaceRequest $request
     *
     * @return GetAgentSpaceResponse
     */
    public function getAgentSpace($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAgentSpaceWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Queries whether an audit conversion object is selected.
     *
     * @remarks
     * ## Request description
     * - GET /agentspace/{agentSpace}/audit/sources/{type}/{instanceID} contains only three required path parameters. It does not include a JSON request body or query parameters.
     * - Isolates data by the complete tenant key consisting of user_id, agent_space, and region_id. The agentSpace parameter is obtained from the path. The user ID and region are obtained from the trusted identity headers of the gateway. The region header is X-Acs-System-Region-Id and cannot be overridden by the request body or query parameters. The service verifies the access permissions and region matching for the AgentSpace.
     * - Reads only the conversion list of the corresponding type. It does not create audit configurations or check whether the conversion object is online or the conversion task is healthy.
     * - An HTTP 200 response returns the id and selected fields, excluding requestId. If the object is not selected or the current AgentSpace does not have an audit configuration, selected is set to false instead of returning a 404 error.
     * - An error response is an ErrorResponse object that includes requestId (the value of the request ID header, which may be an empty string if missing), code, and message. Error HTTP status codes and response bodies are passed through as-is from the backend.
     *
     * @param request - GetAuditConversionSourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAuditConversionSourceResponse
     *
     * @param string                          $agentSpace
     * @param string                          $type
     * @param string                          $instanceID
     * @param GetAuditConversionSourceRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return GetAuditConversionSourceResponse
     */
    public function getAuditConversionSourceWithOptions($agentSpace, $type, $instanceID, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetAuditConversionSource',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/audit/sources/' . Url::percentEncode($type) . '/' . Url::percentEncode($instanceID) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAuditConversionSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries whether an audit conversion object is selected.
     *
     * @remarks
     * ## Request description
     * - GET /agentspace/{agentSpace}/audit/sources/{type}/{instanceID} contains only three required path parameters. It does not include a JSON request body or query parameters.
     * - Isolates data by the complete tenant key consisting of user_id, agent_space, and region_id. The agentSpace parameter is obtained from the path. The user ID and region are obtained from the trusted identity headers of the gateway. The region header is X-Acs-System-Region-Id and cannot be overridden by the request body or query parameters. The service verifies the access permissions and region matching for the AgentSpace.
     * - Reads only the conversion list of the corresponding type. It does not create audit configurations or check whether the conversion object is online or the conversion task is healthy.
     * - An HTTP 200 response returns the id and selected fields, excluding requestId. If the object is not selected or the current AgentSpace does not have an audit configuration, selected is set to false instead of returning a 404 error.
     * - An error response is an ErrorResponse object that includes requestId (the value of the request ID header, which may be an empty string if missing), code, and message. Error HTTP status codes and response bodies are passed through as-is from the backend.
     *
     * @param request - GetAuditConversionSourceRequest
     *
     * @returns GetAuditConversionSourceResponse
     *
     * @param string                          $agentSpace
     * @param string                          $type
     * @param string                          $instanceID
     * @param GetAuditConversionSourceRequest $request
     *
     * @return GetAuditConversionSourceResponse
     */
    public function getAuditConversionSource($agentSpace, $type, $instanceID, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAuditConversionSourceWithOptions($agentSpace, $type, $instanceID, $request, $headers, $runtime);
    }

    /**
     * Queries the context store.
     *
     * @param request - GetContextStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetContextStoreResponse
     *
     * @param string                 $agentSpace
     * @param string                 $contextStoreName
     * @param GetContextStoreRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetContextStoreResponse
     */
    public function getContextStoreWithOptions($agentSpace, $contextStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetContextStore',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetContextStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the context store.
     *
     * @param request - GetContextStoreRequest
     *
     * @returns GetContextStoreResponse
     *
     * @param string                 $agentSpace
     * @param string                 $contextStoreName
     * @param GetContextStoreRequest $request
     *
     * @return GetContextStoreResponse
     */
    public function getContextStore($agentSpace, $contextStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getContextStoreWithOptions($agentSpace, $contextStoreName, $request, $headers, $runtime);
    }

    /**
     * Retrieves an API key.
     *
     * @param request - GetContextStoreAPIKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetContextStoreAPIKeyResponse
     *
     * @param string                       $agentSpace
     * @param string                       $contextStoreName
     * @param string                       $name
     * @param GetContextStoreAPIKeyRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return GetContextStoreAPIKeyResponse
     */
    public function getContextStoreAPIKeyWithOptions($agentSpace, $contextStoreName, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetContextStoreAPIKey',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '/apikey/' . Url::percentEncode($name) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetContextStoreAPIKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves an API key.
     *
     * @param request - GetContextStoreAPIKeyRequest
     *
     * @returns GetContextStoreAPIKeyResponse
     *
     * @param string                       $agentSpace
     * @param string                       $contextStoreName
     * @param string                       $name
     * @param GetContextStoreAPIKeyRequest $request
     *
     * @return GetContextStoreAPIKeyResponse
     */
    public function getContextStoreAPIKey($agentSpace, $contextStoreName, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getContextStoreAPIKeyWithOptions($agentSpace, $contextStoreName, $name, $request, $headers, $runtime);
    }

    /**
     * Queries the description, field structure, labels, and favorite status of a dataset.
     *
     * @remarks
     * If no version is specified, this operation queries the current dataset. If a created version number is provided, it queries the corresponding historical version. You can obtain the version list by calling ListDatasetVersions. The returned schema describes the field structure of the dataset. To read the data content, call ExecuteQuery.
     *
     * @param request - GetDatasetRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDatasetResponse
     *
     * @param string            $agentSpace
     * @param string            $datasetName
     * @param GetDatasetRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return GetDatasetResponse
     */
    public function getDatasetWithOptions($agentSpace, $datasetName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->version) {
            @$query['version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDataset',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/dataset/' . Url::percentEncode($datasetName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDatasetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the description, field structure, labels, and favorite status of a dataset.
     *
     * @remarks
     * If no version is specified, this operation queries the current dataset. If a created version number is provided, it queries the corresponding historical version. You can obtain the version list by calling ListDatasetVersions. The returned schema describes the field structure of the dataset. To read the data content, call ExecuteQuery.
     *
     * @param request - GetDatasetRequest
     *
     * @returns GetDatasetResponse
     *
     * @param string            $agentSpace
     * @param string            $datasetName
     * @param GetDatasetRequest $request
     *
     * @return GetDatasetResponse
     */
    public function getDataset($agentSpace, $datasetName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDatasetWithOptions($agentSpace, $datasetName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of an evaluation run.
     *
     * @param request - GetEvaluationRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEvaluationRunResponse
     *
     * @param string                  $agentSpace
     * @param string                  $taskId
     * @param string                  $runId
     * @param GetEvaluationRunRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetEvaluationRunResponse
     */
    public function getEvaluationRunWithOptions($agentSpace, $taskId, $runId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetEvaluationRun',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluation-task/' . Url::percentEncode($agentSpace) . '/' . Url::percentEncode($taskId) . '/run/' . Url::percentEncode($runId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetEvaluationRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of an evaluation run.
     *
     * @param request - GetEvaluationRunRequest
     *
     * @returns GetEvaluationRunResponse
     *
     * @param string                  $agentSpace
     * @param string                  $taskId
     * @param string                  $runId
     * @param GetEvaluationRunRequest $request
     *
     * @return GetEvaluationRunResponse
     */
    public function getEvaluationRun($agentSpace, $taskId, $runId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getEvaluationRunWithOptions($agentSpace, $taskId, $runId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of an evaluation task.
     *
     * @param request - GetEvaluationTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEvaluationTaskResponse
     *
     * @param string                   $agentSpace
     * @param string                   $taskId
     * @param GetEvaluationTaskRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetEvaluationTaskResponse
     */
    public function getEvaluationTaskWithOptions($agentSpace, $taskId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetEvaluationTask',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluation-task/' . Url::percentEncode($agentSpace) . '/' . Url::percentEncode($taskId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetEvaluationTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of an evaluation task.
     *
     * @param request - GetEvaluationTaskRequest
     *
     * @returns GetEvaluationTaskResponse
     *
     * @param string                   $agentSpace
     * @param string                   $taskId
     * @param GetEvaluationTaskRequest $request
     *
     * @return GetEvaluationTaskResponse
     */
    public function getEvaluationTask($agentSpace, $taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getEvaluationTaskWithOptions($agentSpace, $taskId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of an evaluator.
     *
     * @param request - GetEvaluatorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEvaluatorResponse
     *
     * @param string              $agentSpace
     * @param string              $name
     * @param GetEvaluatorRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetEvaluatorResponse
     */
    public function getEvaluatorWithOptions($agentSpace, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->version) {
            @$query['version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetEvaluator',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluators/' . Url::percentEncode($agentSpace) . '/' . Url::percentEncode($name) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetEvaluatorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of an evaluator.
     *
     * @param request - GetEvaluatorRequest
     *
     * @returns GetEvaluatorResponse
     *
     * @param string              $agentSpace
     * @param string              $name
     * @param GetEvaluatorRequest $request
     *
     * @return GetEvaluatorResponse
     */
    public function getEvaluator($agentSpace, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getEvaluatorWithOptions($agentSpace, $name, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of an evaluator skill.
     *
     * @param request - GetEvaluatorSkillRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEvaluatorSkillResponse
     *
     * @param string                   $name
     * @param string                   $skillName
     * @param GetEvaluatorSkillRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetEvaluatorSkillResponse
     */
    public function getEvaluatorSkillWithOptions($name, $skillName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentSpace) {
            @$query['agentSpace'] = $request->agentSpace;
        }

        if (null !== $request->evaluatorVersion) {
            @$query['evaluatorVersion'] = $request->evaluatorVersion;
        }

        if (null !== $request->version) {
            @$query['version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetEvaluatorSkill',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluator/' . Url::percentEncode($name) . '/skill/' . Url::percentEncode($skillName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetEvaluatorSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of an evaluator skill.
     *
     * @param request - GetEvaluatorSkillRequest
     *
     * @returns GetEvaluatorSkillResponse
     *
     * @param string                   $name
     * @param string                   $skillName
     * @param GetEvaluatorSkillRequest $request
     *
     * @return GetEvaluatorSkillResponse
     */
    public function getEvaluatorSkill($name, $skillName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getEvaluatorSkillWithOptions($name, $skillName, $request, $headers, $runtime);
    }

    /**
     * Queries an experiment plan.
     *
     * @remarks
     * Retrieves the complete configuration of a specified experiment plan, including experiment groups, data sources, evaluators, and timestamps.
     *
     * @param request - GetExperimentPlanRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetExperimentPlanResponse
     *
     * @param string                   $agentSpace
     * @param string                   $planId
     * @param GetExperimentPlanRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetExperimentPlanResponse
     */
    public function getExperimentPlanWithOptions($agentSpace, $planId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetExperimentPlan',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experiments/' . Url::percentEncode($agentSpace) . '/plans/' . Url::percentEncode($planId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetExperimentPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries an experiment plan.
     *
     * @remarks
     * Retrieves the complete configuration of a specified experiment plan, including experiment groups, data sources, evaluators, and timestamps.
     *
     * @param request - GetExperimentPlanRequest
     *
     * @returns GetExperimentPlanResponse
     *
     * @param string                   $agentSpace
     * @param string                   $planId
     * @param GetExperimentPlanRequest $request
     *
     * @return GetExperimentPlanResponse
     */
    public function getExperimentPlan($agentSpace, $planId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getExperimentPlanWithOptions($agentSpace, $planId, $request, $headers, $runtime);
    }

    /**
     * Queries the details of an experiment run.
     *
     * @remarks
     * Calls GetExperimentRun to query the details of an experiment run, including the status, progress, configuration snapshot, and associated evaluation task ID.
     *
     * @param request - GetExperimentRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetExperimentRunResponse
     *
     * @param string                  $agentSpace
     * @param string                  $recordId
     * @param GetExperimentRunRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetExperimentRunResponse
     */
    public function getExperimentRunWithOptions($agentSpace, $recordId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetExperimentRun',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experimentruns/' . Url::percentEncode($agentSpace) . '/records/' . Url::percentEncode($recordId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetExperimentRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an experiment run.
     *
     * @remarks
     * Calls GetExperimentRun to query the details of an experiment run, including the status, progress, configuration snapshot, and associated evaluation task ID.
     *
     * @param request - GetExperimentRunRequest
     *
     * @returns GetExperimentRunResponse
     *
     * @param string                  $agentSpace
     * @param string                  $recordId
     * @param GetExperimentRunRequest $request
     *
     * @return GetExperimentRunResponse
     */
    public function getExperimentRun($agentSpace, $recordId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getExperimentRunWithOptions($agentSpace, $recordId, $request, $headers, $runtime);
    }

    /**
     * Queries the details of a gym.
     *
     * @param request - GetGymRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetGymResponse
     *
     * @param string         $agentSpace
     * @param string         $gymId
     * @param GetGymRequest  $request
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetGymResponse
     */
    public function getGymWithOptions($agentSpace, $gymId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->includeAssets) {
            @$query['includeAssets'] = $request->includeAssets;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetGym',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/gyms/' . Url::percentEncode($gymId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetGymResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a gym.
     *
     * @param request - GetGymRequest
     *
     * @returns GetGymResponse
     *
     * @param string        $agentSpace
     * @param string        $gymId
     * @param GetGymRequest $request
     *
     * @return GetGymResponse
     */
    public function getGym($agentSpace, $gymId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getGymWithOptions($agentSpace, $gymId, $request, $headers, $runtime);
    }

    /**
     * Queries the Loopie agent of the current Alibaba Cloud account by business name.
     *
     * @remarks
     * Currently, the `name` parameter is fixed to `agentloop_bot`. Call `CreateLoopieAgent` to initialize the agent before the first use.
     *
     * @param request - GetLoopieAgentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLoopieAgentResponse
     *
     * @param string                $name
     * @param GetLoopieAgentRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetLoopieAgentResponse
     */
    public function getLoopieAgentWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetLoopieAgent',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/agents/' . Url::percentEncode($name) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLoopieAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Loopie agent of the current Alibaba Cloud account by business name.
     *
     * @remarks
     * Currently, the `name` parameter is fixed to `agentloop_bot`. Call `CreateLoopieAgent` to initialize the agent before the first use.
     *
     * @param request - GetLoopieAgentRequest
     *
     * @returns GetLoopieAgentResponse
     *
     * @param string                $name
     * @param GetLoopieAgentRequest $request
     *
     * @return GetLoopieAgentResponse
     */
    public function getLoopieAgent($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getLoopieAgentWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Generates a temporary download URL for a specified Loopie artifact file.
     *
     * @remarks
     * Use the download URL before the returned `expire` time. The `artifactPath` must point to a specific file and cannot end with a slash (`/`). The URL contains signature information. Do not write it to logs or forward it to unauthorized personnel. If the URL expires, you can request a new one.
     *
     * @param request - GetLoopieArtifactDownloadUrlRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLoopieArtifactDownloadUrlResponse
     *
     * @param GetLoopieArtifactDownloadUrlRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return GetLoopieArtifactDownloadUrlResponse
     */
    public function getLoopieArtifactDownloadUrlWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->artifactPath) {
            @$query['artifactPath'] = $request->artifactPath;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetLoopieArtifactDownloadUrl',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/agent/artifact/downloadUrl',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLoopieArtifactDownloadUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Generates a temporary download URL for a specified Loopie artifact file.
     *
     * @remarks
     * Use the download URL before the returned `expire` time. The `artifactPath` must point to a specific file and cannot end with a slash (`/`). The URL contains signature information. Do not write it to logs or forward it to unauthorized personnel. If the URL expires, you can request a new one.
     *
     * @param request - GetLoopieArtifactDownloadUrlRequest
     *
     * @returns GetLoopieArtifactDownloadUrlResponse
     *
     * @param GetLoopieArtifactDownloadUrlRequest $request
     *
     * @return GetLoopieArtifactDownloadUrlResponse
     */
    public function getLoopieArtifactDownloadUrl($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getLoopieArtifactDownloadUrlWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the title, status, and context of a Loopie thread based on the thread ID.
     *
     * @remarks
     * Obtain the threadId from CreateLoopieThread or ListLoopieThreads. To read historical messages, call GetLoopieThreadData.
     *
     * @param request - GetLoopieThreadRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLoopieThreadResponse
     *
     * @param string                 $name
     * @param string                 $threadId
     * @param GetLoopieThreadRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetLoopieThreadResponse
     */
    public function getLoopieThreadWithOptions($name, $threadId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetLoopieThread',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/agents/' . Url::percentEncode($name) . '/threads/' . Url::percentEncode($threadId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLoopieThreadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the title, status, and context of a Loopie thread based on the thread ID.
     *
     * @remarks
     * Obtain the threadId from CreateLoopieThread or ListLoopieThreads. To read historical messages, call GetLoopieThreadData.
     *
     * @param request - GetLoopieThreadRequest
     *
     * @returns GetLoopieThreadResponse
     *
     * @param string                 $name
     * @param string                 $threadId
     * @param GetLoopieThreadRequest $request
     *
     * @return GetLoopieThreadResponse
     */
    public function getLoopieThread($name, $threadId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getLoopieThreadWithOptions($name, $threadId, $request, $headers, $runtime);
    }

    /**
     * Queries the historical messages of a Loopie session by session ID by using paging.
     *
     * @remarks
     * Use the `threadId` returned by `CreateLoopieThread` or `ListLoopieThreads`. Omit `nextToken` in the first request. If a non-empty `nextToken` is returned, use it to query the next page of the same session. The structure of a single message is consistent with the `CreateChat` response. The text of a user\\"s historical message may start with the `<entry_context>...</entry_context>` system context tag, which can be stripped during display as needed.
     *
     * @param request - GetLoopieThreadDataRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLoopieThreadDataResponse
     *
     * @param string                     $name
     * @param string                     $threadId
     * @param GetLoopieThreadDataRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetLoopieThreadDataResponse
     */
    public function getLoopieThreadDataWithOptions($name, $threadId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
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
            'action' => 'GetLoopieThreadData',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/agents/' . Url::percentEncode($name) . '/threads/' . Url::percentEncode($threadId) . '/data',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLoopieThreadDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the historical messages of a Loopie session by session ID by using paging.
     *
     * @remarks
     * Use the `threadId` returned by `CreateLoopieThread` or `ListLoopieThreads`. Omit `nextToken` in the first request. If a non-empty `nextToken` is returned, use it to query the next page of the same session. The structure of a single message is consistent with the `CreateChat` response. The text of a user\\"s historical message may start with the `<entry_context>...</entry_context>` system context tag, which can be stripped during display as needed.
     *
     * @param request - GetLoopieThreadDataRequest
     *
     * @returns GetLoopieThreadDataResponse
     *
     * @param string                     $name
     * @param string                     $threadId
     * @param GetLoopieThreadDataRequest $request
     *
     * @return GetLoopieThreadDataResponse
     */
    public function getLoopieThreadData($name, $threadId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getLoopieThreadDataWithOptions($name, $threadId, $request, $headers, $runtime);
    }

    /**
     * Queries an optimization project.
     *
     * @remarks
     * Queries a specified optimization project and its associated datasets, nodes, and evaluation configurations. If the workspace or project does not exist, the system returns a 404 AgentSpaceNotExist or 404 OptimizationProjectNotExist error, respectively. The error response includes the requestId, code, and message.
     *
     * @param request - GetOptimizationProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOptimizationProjectResponse
     *
     * @param string                        $agentSpace
     * @param string                        $projectName
     * @param GetOptimizationProjectRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GetOptimizationProjectResponse
     */
    public function getOptimizationProjectWithOptions($agentSpace, $projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetOptimizationProject',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/optimizationprojects/' . Url::percentEncode($projectName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetOptimizationProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries an optimization project.
     *
     * @remarks
     * Queries a specified optimization project and its associated datasets, nodes, and evaluation configurations. If the workspace or project does not exist, the system returns a 404 AgentSpaceNotExist or 404 OptimizationProjectNotExist error, respectively. The error response includes the requestId, code, and message.
     *
     * @param request - GetOptimizationProjectRequest
     *
     * @returns GetOptimizationProjectResponse
     *
     * @param string                        $agentSpace
     * @param string                        $projectName
     * @param GetOptimizationProjectRequest $request
     *
     * @return GetOptimizationProjectResponse
     */
    public function getOptimizationProject($agentSpace, $projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getOptimizationProjectWithOptions($agentSpace, $projectName, $request, $headers, $runtime);
    }

    /**
     * Queries the status, errors, execution progress, type-related results, and artifact references of a specified run.
     *
     * @param request - GetOptimizeRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOptimizeRunResponse
     *
     * @param string                $agentSpace
     * @param string                $optimizeTaskName
     * @param string                $optimizeRunId
     * @param GetOptimizeRunRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetOptimizeRunResponse
     */
    public function getOptimizeRunWithOptions($agentSpace, $optimizeTaskName, $optimizeRunId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetOptimizeRun',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/optimizetasks/' . Url::percentEncode($optimizeTaskName) . '/runs/' . Url::percentEncode($optimizeRunId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetOptimizeRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status, errors, execution progress, type-related results, and artifact references of a specified run.
     *
     * @param request - GetOptimizeRunRequest
     *
     * @returns GetOptimizeRunResponse
     *
     * @param string                $agentSpace
     * @param string                $optimizeTaskName
     * @param string                $optimizeRunId
     * @param GetOptimizeRunRequest $request
     *
     * @return GetOptimizeRunResponse
     */
    public function getOptimizeRun($agentSpace, $optimizeTaskName, $optimizeRunId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getOptimizeRunWithOptions($agentSpace, $optimizeTaskName, $optimizeRunId, $request, $headers, $runtime);
    }

    /**
     * Queries the type, status, configuration, and scheduling checkpoint of a specified optimization task.
     *
     * @param request - GetOptimizeTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOptimizeTaskResponse
     *
     * @param string                 $agentSpace
     * @param string                 $optimizeTaskName
     * @param GetOptimizeTaskRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetOptimizeTaskResponse
     */
    public function getOptimizeTaskWithOptions($agentSpace, $optimizeTaskName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetOptimizeTask',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/optimizetasks/' . Url::percentEncode($optimizeTaskName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetOptimizeTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the type, status, configuration, and scheduling checkpoint of a specified optimization task.
     *
     * @param request - GetOptimizeTaskRequest
     *
     * @returns GetOptimizeTaskResponse
     *
     * @param string                 $agentSpace
     * @param string                 $optimizeTaskName
     * @param GetOptimizeTaskRequest $request
     *
     * @return GetOptimizeTaskResponse
     */
    public function getOptimizeTask($agentSpace, $optimizeTaskName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getOptimizeTaskWithOptions($agentSpace, $optimizeTaskName, $request, $headers, $runtime);
    }

    /**
     * Queries a pipeline.
     *
     * @param request - GetPipelineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPipelineResponse
     *
     * @param string             $agentSpace
     * @param string             $pipelineName
     * @param GetPipelineRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return GetPipelineResponse
     */
    public function getPipelineWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetPipeline',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline/' . Url::percentEncode($pipelineName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPipelineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a pipeline.
     *
     * @param request - GetPipelineRequest
     *
     * @returns GetPipelineResponse
     *
     * @param string             $agentSpace
     * @param string             $pipelineName
     * @param GetPipelineRequest $request
     *
     * @return GetPipelineResponse
     */
    public function getPipeline($agentSpace, $pipelineName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPipelineWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a single pipeline draft, including the full payload.
     *
     * @remarks
     * Queries a single draft or published snapshot in a specified AgentSpace by draft ID, and returns the summary and full draft content. Returns a 404 error if the draft does not exist.
     *
     * @param request - GetPipelineDraftRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPipelineDraftResponse
     *
     * @param string                  $agentSpace
     * @param string                  $draftId
     * @param GetPipelineDraftRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetPipelineDraftResponse
     */
    public function getPipelineDraftWithOptions($agentSpace, $draftId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetPipelineDraft',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline-drafts/' . Url::percentEncode($draftId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPipelineDraftResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a single pipeline draft, including the full payload.
     *
     * @remarks
     * Queries a single draft or published snapshot in a specified AgentSpace by draft ID, and returns the summary and full draft content. Returns a 404 error if the draft does not exist.
     *
     * @param request - GetPipelineDraftRequest
     *
     * @returns GetPipelineDraftResponse
     *
     * @param string                  $agentSpace
     * @param string                  $draftId
     * @param GetPipelineDraftRequest $request
     *
     * @return GetPipelineDraftResponse
     */
    public function getPipelineDraft($agentSpace, $draftId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPipelineDraftWithOptions($agentSpace, $draftId, $request, $headers, $runtime);
    }

    /**
     * Queries the details of a single run, including the data window, execute status, retry information, run statistics, and error message of the fault.
     *
     * @remarks
     * Invoke GetPipelineRun to query the details of a single pipeline run, including the data window, execute status, retry information, run statistics, and error message of the fault.
     * - For OSS imports, use `status` to query the run status, and use `work_total`, `work_success`, `work_failed`, and `work_skipped` under `stats` to view the processed row counts and results.
     * - When an import fails, check `errorCode` and `errorMessage`. The `errorMessage` can contain the package path or object path, the cause, and up to three failure examples. In the case of package-level failures only, `work_failed` can still be 0.
     *
     * @param request - GetPipelineRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPipelineRunResponse
     *
     * @param string                $agentSpace
     * @param string                $pipelineName
     * @param string                $runId
     * @param GetPipelineRunRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetPipelineRunResponse
     */
    public function getPipelineRunWithOptions($agentSpace, $pipelineName, $runId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetPipelineRun',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline/' . Url::percentEncode($pipelineName) . '/runs/' . Url::percentEncode($runId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPipelineRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a single run, including the data window, execute status, retry information, run statistics, and error message of the fault.
     *
     * @remarks
     * Invoke GetPipelineRun to query the details of a single pipeline run, including the data window, execute status, retry information, run statistics, and error message of the fault.
     * - For OSS imports, use `status` to query the run status, and use `work_total`, `work_success`, `work_failed`, and `work_skipped` under `stats` to view the processed row counts and results.
     * - When an import fails, check `errorCode` and `errorMessage`. The `errorMessage` can contain the package path or object path, the cause, and up to three failure examples. In the case of package-level failures only, `work_failed` can still be 0.
     *
     * @param request - GetPipelineRunRequest
     *
     * @returns GetPipelineRunResponse
     *
     * @param string                $agentSpace
     * @param string                $pipelineName
     * @param string                $runId
     * @param GetPipelineRunRequest $request
     *
     * @return GetPipelineRunResponse
     */
    public function getPipelineRun($agentSpace, $pipelineName, $runId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPipelineRunWithOptions($agentSpace, $pipelineName, $runId, $request, $headers, $runtime);
    }

    /**
     * Queries pipeline run statistics.
     *
     * @param request - GetPipelineStatsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPipelineStatsResponse
     *
     * @param string                  $agentSpace
     * @param string                  $pipelineName
     * @param GetPipelineStatsRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetPipelineStatsResponse
     */
    public function getPipelineStatsWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->granularity) {
            @$query['granularity'] = $request->granularity;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPipelineStats',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline/' . Url::percentEncode($pipelineName) . '/stats',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPipelineStatsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries pipeline run statistics.
     *
     * @param request - GetPipelineStatsRequest
     *
     * @returns GetPipelineStatsResponse
     *
     * @param string                  $agentSpace
     * @param string                  $pipelineName
     * @param GetPipelineStatsRequest $request
     *
     * @return GetPipelineStatsResponse
     */
    public function getPipelineStats($agentSpace, $pipelineName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPipelineStatsWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime);
    }

    /**
     * Invoke a gym action.
     *
     * @param request - InvokeGymActionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InvokeGymActionResponse
     *
     * @param string                 $agentSpace
     * @param string                 $gymId
     * @param InvokeGymActionRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return InvokeGymActionResponse
     */
    public function invokeGymActionWithOptions($agentSpace, $gymId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->action) {
            @$body['action'] = $request->action;
        }

        if (null !== $request->params) {
            @$body['params'] = $request->params;
        }

        if (null !== $request->triggerId) {
            @$body['triggerId'] = $request->triggerId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'InvokeGymAction',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/gyms/' . Url::percentEncode($gymId) . '/actions',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return InvokeGymActionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Invoke a gym action.
     *
     * @param request - InvokeGymActionRequest
     *
     * @returns InvokeGymActionResponse
     *
     * @param string                 $agentSpace
     * @param string                 $gymId
     * @param InvokeGymActionRequest $request
     *
     * @return InvokeGymActionResponse
     */
    public function invokeGymAction($agentSpace, $gymId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->invokeGymActionWithOptions($agentSpace, $gymId, $request, $headers, $runtime);
    }

    /**
     * Queries a list of AgentSpaces.
     *
     * @remarks
     * Supports filtering by region.
     *
     * @param tmpReq - ListAgentSpacesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAgentSpacesResponse
     *
     * @param ListAgentSpacesRequest $tmpReq
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListAgentSpacesResponse
     */
    public function listAgentSpacesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListAgentSpacesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tag) {
            $request->tagShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tag, 'tag', 'json');
        }

        $query = [];
        if (null !== $request->agentSpace) {
            @$query['agentSpace'] = $request->agentSpace;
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

        if (null !== $request->resourceGroupId) {
            @$query['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tagShrink) {
            @$query['tag'] = $request->tagShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAgentSpaces',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAgentSpacesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of AgentSpaces.
     *
     * @remarks
     * Supports filtering by region.
     *
     * @param request - ListAgentSpacesRequest
     *
     * @returns ListAgentSpacesResponse
     *
     * @param ListAgentSpacesRequest $request
     *
     * @return ListAgentSpacesResponse
     */
    public function listAgentSpaces($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAgentSpacesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of API keys.
     *
     * @param request - ListContextStoreAPIKeysRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListContextStoreAPIKeysResponse
     *
     * @param string                         $agentSpace
     * @param string                         $contextStoreName
     * @param ListContextStoreAPIKeysRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ListContextStoreAPIKeysResponse
     */
    public function listContextStoreAPIKeysWithOptions($agentSpace, $contextStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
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
            'action' => 'ListContextStoreAPIKeys',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '/apikey',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListContextStoreAPIKeysResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of API keys.
     *
     * @param request - ListContextStoreAPIKeysRequest
     *
     * @returns ListContextStoreAPIKeysResponse
     *
     * @param string                         $agentSpace
     * @param string                         $contextStoreName
     * @param ListContextStoreAPIKeysRequest $request
     *
     * @return ListContextStoreAPIKeysResponse
     */
    public function listContextStoreAPIKeys($agentSpace, $contextStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listContextStoreAPIKeysWithOptions($agentSpace, $contextStoreName, $request, $headers, $runtime);
    }

    /**
     * Queries a list of context stores.
     *
     * @param request - ListContextStoresRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListContextStoresResponse
     *
     * @param string                   $agentSpace
     * @param ListContextStoresRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListContextStoresResponse
     */
    public function listContextStoresWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contextStoreName) {
            @$query['contextStoreName'] = $request->contextStoreName;
        }

        if (null !== $request->contextType) {
            @$query['contextType'] = $request->contextType;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->sourceType) {
            @$query['sourceType'] = $request->sourceType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListContextStores',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/contextstore',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListContextStoresResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of context stores.
     *
     * @param request - ListContextStoresRequest
     *
     * @returns ListContextStoresResponse
     *
     * @param string                   $agentSpace
     * @param ListContextStoresRequest $request
     *
     * @return ListContextStoresResponse
     */
    public function listContextStores($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listContextStoresWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Performs a paged query to retrieve the historical versions of a dataset in a specified agent space and returns the version names, descriptions, and creation time. Deleted versions are not returned in the list. Do not specify nextToken in the first request. For subsequent requests, use the nextToken from the previous response to continue paging.
     *
     * @param request - ListDatasetVersionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDatasetVersionsResponse
     *
     * @param string                     $agentSpace
     * @param string                     $datasetName
     * @param ListDatasetVersionsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListDatasetVersionsResponse
     */
    public function listDatasetVersionsWithOptions($agentSpace, $datasetName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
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
            'action' => 'ListDatasetVersions',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/dataset/' . Url::percentEncode($datasetName) . '/version',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDatasetVersionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query to retrieve the historical versions of a dataset in a specified agent space and returns the version names, descriptions, and creation time. Deleted versions are not returned in the list. Do not specify nextToken in the first request. For subsequent requests, use the nextToken from the previous response to continue paging.
     *
     * @param request - ListDatasetVersionsRequest
     *
     * @returns ListDatasetVersionsResponse
     *
     * @param string                     $agentSpace
     * @param string                     $datasetName
     * @param ListDatasetVersionsRequest $request
     *
     * @return ListDatasetVersionsResponse
     */
    public function listDatasetVersions($agentSpace, $datasetName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDatasetVersionsWithOptions($agentSpace, $datasetName, $request, $headers, $runtime);
    }

    /**
     * Performs a paged query for datasets in a specified AgentSpace.
     *
     * @remarks
     * You can filter datasets by a substring of the dataset name and by labels. The results prioritize favorited datasets and are sorted in descending order of creation time. Do not pass nextToken in the first request. For subsequent requests, use the nextToken returned in the response and keep the filter conditions and page size consistent. Pagination ends when an empty token is returned.
     *
     * @param tmpReq - ListDatasetsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDatasetsResponse
     *
     * @param string              $agentSpace
     * @param ListDatasetsRequest $tmpReq
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListDatasetsResponse
     */
    public function listDatasetsWithOptions($agentSpace, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListDatasetsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->labels) {
            $request->labelsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labels, 'labels', 'json');
        }

        $query = [];
        if (null !== $request->datasetName) {
            @$query['datasetName'] = $request->datasetName;
        }

        if (null !== $request->labelsShrink) {
            @$query['labels'] = $request->labelsShrink;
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
            'action' => 'ListDatasets',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/dataset',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDatasetsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query for datasets in a specified AgentSpace.
     *
     * @remarks
     * You can filter datasets by a substring of the dataset name and by labels. The results prioritize favorited datasets and are sorted in descending order of creation time. Do not pass nextToken in the first request. For subsequent requests, use the nextToken returned in the response and keep the filter conditions and page size consistent. Pagination ends when an empty token is returned.
     *
     * @param request - ListDatasetsRequest
     *
     * @returns ListDatasetsResponse
     *
     * @param string              $agentSpace
     * @param ListDatasetsRequest $request
     *
     * @return ListDatasetsResponse
     */
    public function listDatasets($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDatasetsWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Queries the list of evaluation runs.
     *
     * @param request - ListEvaluationRunsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEvaluationRunsResponse
     *
     * @param string                    $agentSpace
     * @param string                    $taskId
     * @param ListEvaluationRunsRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListEvaluationRunsResponse
     */
    public function listEvaluationRunsWithOptions($agentSpace, $taskId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->runType) {
            @$query['runType'] = $request->runType;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEvaluationRuns',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluation-task/' . Url::percentEncode($agentSpace) . '/' . Url::percentEncode($taskId) . '/runs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListEvaluationRunsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of evaluation runs.
     *
     * @param request - ListEvaluationRunsRequest
     *
     * @returns ListEvaluationRunsResponse
     *
     * @param string                    $agentSpace
     * @param string                    $taskId
     * @param ListEvaluationRunsRequest $request
     *
     * @return ListEvaluationRunsResponse
     */
    public function listEvaluationRuns($agentSpace, $taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listEvaluationRunsWithOptions($agentSpace, $taskId, $request, $headers, $runtime);
    }

    /**
     * Queries the evaluation task list.
     *
     * @param request - ListEvaluationTasksRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEvaluationTasksResponse
     *
     * @param ListEvaluationTasksRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListEvaluationTasksResponse
     */
    public function listEvaluationTasksWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentSpace) {
            @$query['agentSpace'] = $request->agentSpace;
        }

        if (null !== $request->channel) {
            @$query['channel'] = $request->channel;
        }

        if (null !== $request->dataType) {
            @$query['dataType'] = $request->dataType;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->taskMode) {
            @$query['taskMode'] = $request->taskMode;
        }

        if (null !== $request->taskName) {
            @$query['taskName'] = $request->taskName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEvaluationTasks',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluation-tasks',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListEvaluationTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the evaluation task list.
     *
     * @param request - ListEvaluationTasksRequest
     *
     * @returns ListEvaluationTasksResponse
     *
     * @param ListEvaluationTasksRequest $request
     *
     * @return ListEvaluationTasksResponse
     */
    public function listEvaluationTasks($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listEvaluationTasksWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of evaluator skills.
     *
     * @param request - ListEvaluatorSkillsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEvaluatorSkillsResponse
     *
     * @param string                     $name
     * @param ListEvaluatorSkillsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListEvaluatorSkillsResponse
     */
    public function listEvaluatorSkillsWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentSpace) {
            @$query['agentSpace'] = $request->agentSpace;
        }

        if (null !== $request->evaluatorVersion) {
            @$query['evaluatorVersion'] = $request->evaluatorVersion;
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
            'action' => 'ListEvaluatorSkills',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluator/' . Url::percentEncode($name) . '/skills',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListEvaluatorSkillsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of evaluator skills.
     *
     * @param request - ListEvaluatorSkillsRequest
     *
     * @returns ListEvaluatorSkillsResponse
     *
     * @param string                     $name
     * @param ListEvaluatorSkillsRequest $request
     *
     * @return ListEvaluatorSkillsResponse
     */
    public function listEvaluatorSkills($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listEvaluatorSkillsWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Queries the list of evaluators.
     *
     * @param request - ListEvaluatorsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEvaluatorsResponse
     *
     * @param ListEvaluatorsRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ListEvaluatorsResponse
     */
    public function listEvaluatorsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentSpace) {
            @$query['agentSpace'] = $request->agentSpace;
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

        if (null !== $request->source) {
            @$query['source'] = $request->source;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEvaluators',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluators',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListEvaluatorsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of evaluators.
     *
     * @param request - ListEvaluatorsRequest
     *
     * @returns ListEvaluatorsResponse
     *
     * @param ListEvaluatorsRequest $request
     *
     * @return ListEvaluatorsResponse
     */
    public function listEvaluators($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listEvaluatorsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of experiment plans.
     *
     * @remarks
     * Calls ListExperimentPlans to query the list of experiment plans under a specified AgentSpace for the current account. This operation supports fuzzy match by plan name, filtering by status, and pagination by using `offset` and `limit`.
     *
     * @param request - ListExperimentPlansRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListExperimentPlansResponse
     *
     * @param string                     $agentSpace
     * @param ListExperimentPlansRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListExperimentPlansResponse
     */
    public function listExperimentPlansWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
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

        if (null !== $request->planName) {
            @$query['planName'] = $request->planName;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListExperimentPlans',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experiments/' . Url::percentEncode($agentSpace) . '/plans',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListExperimentPlansResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of experiment plans.
     *
     * @remarks
     * Calls ListExperimentPlans to query the list of experiment plans under a specified AgentSpace for the current account. This operation supports fuzzy match by plan name, filtering by status, and pagination by using `offset` and `limit`.
     *
     * @param request - ListExperimentPlansRequest
     *
     * @returns ListExperimentPlansResponse
     *
     * @param string                     $agentSpace
     * @param ListExperimentPlansRequest $request
     *
     * @return ListExperimentPlansResponse
     */
    public function listExperimentPlans($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listExperimentPlansWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Queries the list of experiment runs.
     *
     * @remarks
     * Calls ListExperimentRuns to query the experiment execution records of the current account in a specified AgentSpace. You can filter records by status, dataset, plan name, and experiment name, and use `page` and `pageSize` for pagination.
     *
     * @param request - ListExperimentRunsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListExperimentRunsResponse
     *
     * @param string                    $agentSpace
     * @param ListExperimentRunsRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListExperimentRunsResponse
     */
    public function listExperimentRunsWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->datasetId) {
            @$query['datasetId'] = $request->datasetId;
        }

        if (null !== $request->experimentName) {
            @$query['experimentName'] = $request->experimentName;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->page) {
            @$query['page'] = $request->page;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->planName) {
            @$query['planName'] = $request->planName;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListExperimentRuns',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experimentruns/' . Url::percentEncode($agentSpace) . '/records',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListExperimentRunsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of experiment runs.
     *
     * @remarks
     * Calls ListExperimentRuns to query the experiment execution records of the current account in a specified AgentSpace. You can filter records by status, dataset, plan name, and experiment name, and use `page` and `pageSize` for pagination.
     *
     * @param request - ListExperimentRunsRequest
     *
     * @returns ListExperimentRunsResponse
     *
     * @param string                    $agentSpace
     * @param ListExperimentRunsRequest $request
     *
     * @return ListExperimentRunsResponse
     */
    public function listExperimentRuns($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listExperimentRunsWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Queries a list of gyms.
     *
     * @param request - ListGymsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListGymsResponse
     *
     * @param string          $agentSpace
     * @param ListGymsRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return ListGymsResponse
     */
    public function listGymsWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->desiredState) {
            @$query['desiredState'] = $request->desiredState;
        }

        if (null !== $request->keyword) {
            @$query['keyword'] = $request->keyword;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListGyms',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/gyms',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListGymsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of gyms.
     *
     * @param request - ListGymsRequest
     *
     * @returns ListGymsResponse
     *
     * @param string          $agentSpace
     * @param ListGymsRequest $request
     *
     * @return ListGymsResponse
     */
    public function listGyms($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listGymsWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Queries the Loopie artifact files and subdirectory in a specified folder by using paging.
     *
     * @remarks
     * The session artifact directory uses `threads/{threadId}/`, and the upload directory uses `upload/` (replace the placeholder with the actual session ID). The path must not contain `..`, backslashes, or control characters. When downloading a file, pass the returned file `path` to `GetLoopieArtifactDownloadUrl`.
     *
     * @param request - ListLoopieArtifactsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListLoopieArtifactsResponse
     *
     * @param string                     $name
     * @param ListLoopieArtifactsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListLoopieArtifactsResponse
     */
    public function listLoopieArtifactsWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->artifactPath) {
            @$query['artifactPath'] = $request->artifactPath;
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
            'action' => 'ListLoopieArtifacts',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/agents/' . Url::percentEncode($name) . '/artifacts',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListLoopieArtifactsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Loopie artifact files and subdirectory in a specified folder by using paging.
     *
     * @remarks
     * The session artifact directory uses `threads/{threadId}/`, and the upload directory uses `upload/` (replace the placeholder with the actual session ID). The path must not contain `..`, backslashes, or control characters. When downloading a file, pass the returned file `path` to `GetLoopieArtifactDownloadUrl`.
     *
     * @param request - ListLoopieArtifactsRequest
     *
     * @returns ListLoopieArtifactsResponse
     *
     * @param string                     $name
     * @param ListLoopieArtifactsRequest $request
     *
     * @return ListLoopieArtifactsResponse
     */
    public function listLoopieArtifacts($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listLoopieArtifactsWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Queries the Loopie session list by paging to retrieve information such as session IDs, titles, and statuses.
     *
     * @remarks
     * Omit nextToken in the first request. If a non-empty nextToken is returned, continue pagination with the same filter conditions, even if the threads array on the current page is empty. When filtering for global assistant sessions, filter by attributes.entry_type equal to global_assistant in the returned items.
     *
     * @param request - ListLoopieThreadsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListLoopieThreadsResponse
     *
     * @param string                   $name
     * @param ListLoopieThreadsRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListLoopieThreadsResponse
     */
    public function listLoopieThreadsWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentspace) {
            @$query['agentspace'] = $request->agentspace;
        }

        if (null !== $request->includeMission) {
            @$query['includeMission'] = $request->includeMission;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->objectId) {
            @$query['objectId'] = $request->objectId;
        }

        if (null !== $request->objectType) {
            @$query['objectType'] = $request->objectType;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->threadId) {
            @$query['threadId'] = $request->threadId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListLoopieThreads',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/agents/' . Url::percentEncode($name) . '/threads',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListLoopieThreadsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Loopie session list by paging to retrieve information such as session IDs, titles, and statuses.
     *
     * @remarks
     * Omit nextToken in the first request. If a non-empty nextToken is returned, continue pagination with the same filter conditions, even if the threads array on the current page is empty. When filtering for global assistant sessions, filter by attributes.entry_type equal to global_assistant in the returned items.
     *
     * @param request - ListLoopieThreadsRequest
     *
     * @returns ListLoopieThreadsResponse
     *
     * @param string                   $name
     * @param ListLoopieThreadsRequest $request
     *
     * @return ListLoopieThreadsResponse
     */
    public function listLoopieThreads($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listLoopieThreadsWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Lists optimization projects.
     *
     * @remarks
     * Performs a paged query of optimization projects in the Active state within an AgentSpace in ascending order by project name. Returns a 400 InvalidParameter fault if the paging parameters are invalid, and a 404 AgentSpaceNotExist fault if the space does not exist. The fault response includes the requestId, code, and message.
     *
     * @param request - ListOptimizationProjectsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOptimizationProjectsResponse
     *
     * @param string                          $agentSpace
     * @param ListOptimizationProjectsRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return ListOptimizationProjectsResponse
     */
    public function listOptimizationProjectsWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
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
            'action' => 'ListOptimizationProjects',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/optimizationprojects',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListOptimizationProjectsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists optimization projects.
     *
     * @remarks
     * Performs a paged query of optimization projects in the Active state within an AgentSpace in ascending order by project name. Returns a 400 InvalidParameter fault if the paging parameters are invalid, and a 404 AgentSpaceNotExist fault if the space does not exist. The fault response includes the requestId, code, and message.
     *
     * @param request - ListOptimizationProjectsRequest
     *
     * @returns ListOptimizationProjectsResponse
     *
     * @param string                          $agentSpace
     * @param ListOptimizationProjectsRequest $request
     *
     * @return ListOptimizationProjectsResponse
     */
    public function listOptimizationProjects($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listOptimizationProjectsWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Performs a paging query on the run records of a specified optimization task. Full result references and frozen outputs are queried by calling GetOptimizeRun.
     *
     * @param tmpReq - ListOptimizeRunsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOptimizeRunsResponse
     *
     * @param string                  $agentSpace
     * @param string                  $optimizeTaskName
     * @param ListOptimizeRunsRequest $tmpReq
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListOptimizeRunsResponse
     */
    public function listOptimizeRunsWithOptions($agentSpace, $optimizeTaskName, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListOptimizeRunsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filters) {
            $request->filtersShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filters, 'filters', 'json');
        }

        $query = [];
        if (null !== $request->filtersShrink) {
            @$query['filters'] = $request->filtersShrink;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->windowStartTimeBegin) {
            @$query['windowStartTimeBegin'] = $request->windowStartTimeBegin;
        }

        if (null !== $request->windowStartTimeEnd) {
            @$query['windowStartTimeEnd'] = $request->windowStartTimeEnd;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOptimizeRuns',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/optimizetasks/' . Url::percentEncode($optimizeTaskName) . '/runs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListOptimizeRunsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query on the run records of a specified optimization task. Full result references and frozen outputs are queried by calling GetOptimizeRun.
     *
     * @param request - ListOptimizeRunsRequest
     *
     * @returns ListOptimizeRunsResponse
     *
     * @param string                  $agentSpace
     * @param string                  $optimizeTaskName
     * @param ListOptimizeRunsRequest $request
     *
     * @return ListOptimizeRunsResponse
     */
    public function listOptimizeRuns($agentSpace, $optimizeTaskName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listOptimizeRunsWithOptions($agentSpace, $optimizeTaskName, $request, $headers, $runtime);
    }

    /**
     * Performs a paging query for optimization tasks in a specified AgentSpace and returns the task status, configuration, and scheduling checkpoints.
     *
     * @param request - ListOptimizeTasksRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOptimizeTasksResponse
     *
     * @param string                   $agentSpace
     * @param ListOptimizeTasksRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListOptimizeTasksResponse
     */
    public function listOptimizeTasksWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->hasActiveRun) {
            @$query['hasActiveRun'] = $request->hasActiveRun;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->namePrefix) {
            @$query['namePrefix'] = $request->namePrefix;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOptimizeTasks',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/optimizetasks',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListOptimizeTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query for optimization tasks in a specified AgentSpace and returns the task status, configuration, and scheduling checkpoints.
     *
     * @param request - ListOptimizeTasksRequest
     *
     * @returns ListOptimizeTasksResponse
     *
     * @param string                   $agentSpace
     * @param ListOptimizeTasksRequest $request
     *
     * @return ListOptimizeTasksResponse
     */
    public function listOptimizeTasks($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listOptimizeTasksWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Queries a list of pipeline draft summaries. Supports filtering by associated pipeline name and draft type.
     *
     * @remarks
     * Queries draft or published snapshot summaries for a specified AgentSpace by associated pipeline name and draft type. The list does not return the full draft content.
     *
     * @param request - ListPipelineDraftsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPipelineDraftsResponse
     *
     * @param string                    $agentSpace
     * @param ListPipelineDraftsRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListPipelineDraftsResponse
     */
    public function listPipelineDraftsWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->draftType) {
            @$query['draftType'] = $request->draftType;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->pipelineName) {
            @$query['pipelineName'] = $request->pipelineName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPipelineDrafts',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline-drafts',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPipelineDraftsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of pipeline draft summaries. Supports filtering by associated pipeline name and draft type.
     *
     * @remarks
     * Queries draft or published snapshot summaries for a specified AgentSpace by associated pipeline name and draft type. The list does not return the full draft content.
     *
     * @param request - ListPipelineDraftsRequest
     *
     * @returns ListPipelineDraftsResponse
     *
     * @param string                    $agentSpace
     * @param ListPipelineDraftsRequest $request
     *
     * @return ListPipelineDraftsResponse
     */
    public function listPipelineDrafts($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPipelineDraftsWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Queries the pipeline run history. This operation supports filtering by status, trigger type, and time range, and uses cursor-based pagination.
     *
     * @remarks
     * Calls the ListPipelineRuns operation to query the pipeline run history. You can filter the results by status, trigger type, and time range, and use cursor-based pagination.
     *
     * @param request - ListPipelineRunsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPipelineRunsResponse
     *
     * @param string                  $agentSpace
     * @param string                  $pipelineName
     * @param ListPipelineRunsRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListPipelineRunsResponse
     */
    public function listPipelineRunsWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->triggerType) {
            @$query['triggerType'] = $request->triggerType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPipelineRuns',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline/' . Url::percentEncode($pipelineName) . '/runs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPipelineRunsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the pipeline run history. This operation supports filtering by status, trigger type, and time range, and uses cursor-based pagination.
     *
     * @remarks
     * Calls the ListPipelineRuns operation to query the pipeline run history. You can filter the results by status, trigger type, and time range, and use cursor-based pagination.
     *
     * @param request - ListPipelineRunsRequest
     *
     * @returns ListPipelineRunsResponse
     *
     * @param string                  $agentSpace
     * @param string                  $pipelineName
     * @param ListPipelineRunsRequest $request
     *
     * @return ListPipelineRunsResponse
     */
    public function listPipelineRuns($agentSpace, $pipelineName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPipelineRunsWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime);
    }

    /**
     * Queries a list of pipelines. Supports filtering by name, schedule type, and schedule status, and uses cursor-based pagination.
     *
     * @remarks
     * Calls ListPipelines to query a list of pipelines. Supports filtering by name, schedule type, and schedule status, and uses cursor-based pagination.
     *
     * @param request - ListPipelinesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPipelinesResponse
     *
     * @param string               $agentSpace
     * @param ListPipelinesRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListPipelinesResponse
     */
    public function listPipelinesWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->pipelineKind) {
            @$query['pipelineKind'] = $request->pipelineKind;
        }

        if (null !== $request->pipelineName) {
            @$query['pipelineName'] = $request->pipelineName;
        }

        if (null !== $request->scheduleStatus) {
            @$query['scheduleStatus'] = $request->scheduleStatus;
        }

        if (null !== $request->scheduleType) {
            @$query['scheduleType'] = $request->scheduleType;
        }

        if (null !== $request->sinkName) {
            @$query['sinkName'] = $request->sinkName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPipelines',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPipelinesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of pipelines. Supports filtering by name, schedule type, and schedule status, and uses cursor-based pagination.
     *
     * @remarks
     * Calls ListPipelines to query a list of pipelines. Supports filtering by name, schedule type, and schedule status, and uses cursor-based pagination.
     *
     * @param request - ListPipelinesRequest
     *
     * @returns ListPipelinesResponse
     *
     * @param string               $agentSpace
     * @param ListPipelinesRequest $request
     *
     * @return ListPipelinesResponse
     */
    public function listPipelines($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPipelinesWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Lists the resources associated with tags.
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
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/tags',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the resources associated with tags.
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
     * Pauses a pipeline.
     *
     * @param request - PausePipelineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PausePipelineResponse
     *
     * @param string               $agentSpace
     * @param string               $pipelineName
     * @param PausePipelineRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return PausePipelineResponse
     */
    public function pausePipelineWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->reason) {
            @$body['reason'] = $request->reason;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PausePipeline',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline/' . Url::percentEncode($pipelineName) . '/pause',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return PausePipelineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Pauses a pipeline.
     *
     * @param request - PausePipelineRequest
     *
     * @returns PausePipelineResponse
     *
     * @param string               $agentSpace
     * @param string               $pipelineName
     * @param PausePipelineRequest $request
     *
     * @return PausePipelineResponse
     */
    public function pausePipeline($agentSpace, $pipelineName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->pausePipelineWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime);
    }

    /**
     * Previews a pipeline. Runs a trial query based on the specified data source, node orchestration, and time range without creating pipeline resources, and returns a small amount of sample data to authenticate parameter settings and preview processing results.
     *
     * @remarks
     * ## Request description
     * - agentSpace must be an AgentSpace created under the current account.
     * - source.type supports `logstore`, `dataset`, `trace`, and `oss`. If you select `logstore`, the project and Logstore used must be authorized in the AgentSpace and reside in the same region.
     * - If you select `oss`, specify source.oss and omit source.inputFields. The server infers the input fields and ignores fromTime and toTime. To preview directly, set pipeline.nodes to `[]`. Audio, video (`media`), and MCAP (`mcap`) support only the `where`, `extend`, and `project` row-by-row processing nodes. The id of each node must be non-empty and unique within the same pipeline.
     * - When previewing audio, video, and MCAP, the directory still lists objects, but no HEAD requests are sent to candidate files. A successful preview does not guarantee that the files can be imported. During formal execution, the service checks whether the files exist, are non-empty, and are readable before processing records.
     * - For other sources, you must pass a non-empty pipeline.nodes array and provide fromTime and toTime in Unix seconds. fromTime must be less than toTime.
     * - The preview returns up to 5 samples and filters out internal fields of the data source. OSS tries up to 5 candidate records per batch. Records that fail to be processed or are filtered out also count towards the limit, and no additional samples are provided. If the sample is empty but the schema can be inferred, meta.schema is still returned.
     *
     * @param request - PreviewPipelineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PreviewPipelineResponse
     *
     * @param string                 $agentSpace
     * @param PreviewPipelineRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return PreviewPipelineResponse
     */
    public function previewPipelineWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->fromTime) {
            @$body['fromTime'] = $request->fromTime;
        }

        if (null !== $request->pipeline) {
            @$body['pipeline'] = $request->pipeline;
        }

        if (null !== $request->source) {
            @$body['source'] = $request->source;
        }

        if (null !== $request->toTime) {
            @$body['toTime'] = $request->toTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PreviewPipeline',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline/preview',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return PreviewPipelineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Previews a pipeline. Runs a trial query based on the specified data source, node orchestration, and time range without creating pipeline resources, and returns a small amount of sample data to authenticate parameter settings and preview processing results.
     *
     * @remarks
     * ## Request description
     * - agentSpace must be an AgentSpace created under the current account.
     * - source.type supports `logstore`, `dataset`, `trace`, and `oss`. If you select `logstore`, the project and Logstore used must be authorized in the AgentSpace and reside in the same region.
     * - If you select `oss`, specify source.oss and omit source.inputFields. The server infers the input fields and ignores fromTime and toTime. To preview directly, set pipeline.nodes to `[]`. Audio, video (`media`), and MCAP (`mcap`) support only the `where`, `extend`, and `project` row-by-row processing nodes. The id of each node must be non-empty and unique within the same pipeline.
     * - When previewing audio, video, and MCAP, the directory still lists objects, but no HEAD requests are sent to candidate files. A successful preview does not guarantee that the files can be imported. During formal execution, the service checks whether the files exist, are non-empty, and are readable before processing records.
     * - For other sources, you must pass a non-empty pipeline.nodes array and provide fromTime and toTime in Unix seconds. fromTime must be less than toTime.
     * - The preview returns up to 5 samples and filters out internal fields of the data source. OSS tries up to 5 candidate records per batch. Records that fail to be processed or are filtered out also count towards the limit, and no additional samples are provided. If the sample is empty but the schema can be inferred, meta.schema is still returned.
     *
     * @param request - PreviewPipelineRequest
     *
     * @returns PreviewPipelineResponse
     *
     * @param string                 $agentSpace
     * @param PreviewPipelineRequest $request
     *
     * @return PreviewPipelineResponse
     */
    public function previewPipeline($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->previewPipelineWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Saves or updates a single pipeline draft or published snapshot.
     *
     * @remarks
     * Creates or updates a draft by draft ID in the specified AgentSpace. To save a published snapshot, provide the pipeline name and use published:<pipelineName> as the draft ID.
     *
     * @param request - PutPipelineDraftRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutPipelineDraftResponse
     *
     * @param string                  $agentSpace
     * @param string                  $draftId
     * @param PutPipelineDraftRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return PutPipelineDraftResponse
     */
    public function putPipelineDraftWithOptions($agentSpace, $draftId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->draftType) {
            @$body['draftType'] = $request->draftType;
        }

        if (null !== $request->payload) {
            @$body['payload'] = $request->payload;
        }

        if (null !== $request->pipelineName) {
            @$body['pipelineName'] = $request->pipelineName;
        }

        if (null !== $request->summary) {
            @$body['summary'] = $request->summary;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PutPipelineDraft',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline-drafts/' . Url::percentEncode($draftId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return PutPipelineDraftResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Saves or updates a single pipeline draft or published snapshot.
     *
     * @remarks
     * Creates or updates a draft by draft ID in the specified AgentSpace. To save a published snapshot, provide the pipeline name and use published:<pipelineName> as the draft ID.
     *
     * @param request - PutPipelineDraftRequest
     *
     * @returns PutPipelineDraftResponse
     *
     * @param string                  $agentSpace
     * @param string                  $draftId
     * @param PutPipelineDraftRequest $request
     *
     * @return PutPipelineDraftResponse
     */
    public function putPipelineDraft($agentSpace, $draftId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->putPipelineDraftWithOptions($agentSpace, $draftId, $request, $headers, $runtime);
    }

    /**
     * Removes an audit transformation object from the list.
     *
     * @remarks
     * ## Request description
     * - DELETE /agentspace/{agentSpace}/audit/sources/{type}/{instanceID} includes only three required path parameters and does not include a JSON request body or query parameters.
     * - Data is isolated by the complete tenant key consisting of user_id, agent_space, and region_id. The agentSpace parameter is obtained from the path. The user ID and region are obtained from the trusted identity headers of the gateway. The region header is X-Acs-System-Region-Id and cannot be overridden by the request body or query parameters. The service verifies the access permissions and region matching for the AgentSpace.
     * - If type is set to gateway, only the ID in configJson.audit_enabled_gateway_instances is removed. If type is set to trace, only the ID in configJson.audit_enabled_trace_apps is removed. Other configuration fields are retained.
     * - An HTTP 204 response with no response body indicates that the member is already in the unselected state. Repeated calls when the member is unselected also return 204 instead of 404. If the current AgentSpace does not have an audit configuration, a new configuration is not created for the delete operation.
     * - The removal operation only modifies the list membership and does not synchronously stop the transformation task. After the change takes effect, the coordinator asynchronously processes the task changes.
     * - The error response is an ErrorResponse object that includes requestId (the value of the request ID header, which may be an empty string if missing), code, and message. Error HTTP status codes and response bodies are passed through from the backend as-is.
     *
     * @param request - RemoveAuditConversionSourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveAuditConversionSourceResponse
     *
     * @param string                             $agentSpace
     * @param string                             $type
     * @param string                             $instanceID
     * @param RemoveAuditConversionSourceRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return RemoveAuditConversionSourceResponse
     */
    public function removeAuditConversionSourceWithOptions($agentSpace, $type, $instanceID, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'RemoveAuditConversionSource',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/audit/sources/' . Url::percentEncode($type) . '/' . Url::percentEncode($instanceID) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return RemoveAuditConversionSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes an audit transformation object from the list.
     *
     * @remarks
     * ## Request description
     * - DELETE /agentspace/{agentSpace}/audit/sources/{type}/{instanceID} includes only three required path parameters and does not include a JSON request body or query parameters.
     * - Data is isolated by the complete tenant key consisting of user_id, agent_space, and region_id. The agentSpace parameter is obtained from the path. The user ID and region are obtained from the trusted identity headers of the gateway. The region header is X-Acs-System-Region-Id and cannot be overridden by the request body or query parameters. The service verifies the access permissions and region matching for the AgentSpace.
     * - If type is set to gateway, only the ID in configJson.audit_enabled_gateway_instances is removed. If type is set to trace, only the ID in configJson.audit_enabled_trace_apps is removed. Other configuration fields are retained.
     * - An HTTP 204 response with no response body indicates that the member is already in the unselected state. Repeated calls when the member is unselected also return 204 instead of 404. If the current AgentSpace does not have an audit configuration, a new configuration is not created for the delete operation.
     * - The removal operation only modifies the list membership and does not synchronously stop the transformation task. After the change takes effect, the coordinator asynchronously processes the task changes.
     * - The error response is an ErrorResponse object that includes requestId (the value of the request ID header, which may be an empty string if missing), code, and message. Error HTTP status codes and response bodies are passed through from the backend as-is.
     *
     * @param request - RemoveAuditConversionSourceRequest
     *
     * @returns RemoveAuditConversionSourceResponse
     *
     * @param string                             $agentSpace
     * @param string                             $type
     * @param string                             $instanceID
     * @param RemoveAuditConversionSourceRequest $request
     *
     * @return RemoveAuditConversionSourceResponse
     */
    public function removeAuditConversionSource($agentSpace, $type, $instanceID, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->removeAuditConversionSourceWithOptions($agentSpace, $type, $instanceID, $request, $headers, $runtime);
    }

    /**
     * Resumes a pipeline.
     *
     * @param request - ResumePipelineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResumePipelineResponse
     *
     * @param string                $agentSpace
     * @param string                $pipelineName
     * @param ResumePipelineRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ResumePipelineResponse
     */
    public function resumePipelineWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ResumePipeline',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline/' . Url::percentEncode($pipelineName) . '/resume',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ResumePipelineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resumes a pipeline.
     *
     * @param request - ResumePipelineRequest
     *
     * @returns ResumePipelineResponse
     *
     * @param string                $agentSpace
     * @param string                $pipelineName
     * @param ResumePipelineRequest $request
     *
     * @return ResumePipelineResponse
     */
    public function resumePipeline($agentSpace, $pipelineName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->resumePipelineWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime);
    }

    /**
     * Manually triggers a pipeline execution.
     *
     * @param request - RunPipelineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RunPipelineResponse
     *
     * @param string             $agentSpace
     * @param string             $pipelineName
     * @param RunPipelineRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return RunPipelineResponse
     */
    public function runPipelineWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->backfill) {
            @$body['backfill'] = $request->backfill;
        }

        if (null !== $request->fromTime) {
            @$body['fromTime'] = $request->fromTime;
        }

        if (null !== $request->output) {
            @$body['output'] = $request->output;
        }

        if (null !== $request->toTime) {
            @$body['toTime'] = $request->toTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RunPipeline',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline/' . Url::percentEncode($pipelineName) . '/run',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RunPipelineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Manually triggers a pipeline execution.
     *
     * @param request - RunPipelineRequest
     *
     * @returns RunPipelineResponse
     *
     * @param string             $agentSpace
     * @param string             $pipelineName
     * @param RunPipelineRequest $request
     *
     * @return RunPipelineResponse
     */
    public function runPipeline($agentSpace, $pipelineName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->runPipelineWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime);
    }

    /**
     * Searches the context.
     *
     * @param request - SearchContextRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SearchContextResponse
     *
     * @param string               $agentSpace
     * @param string               $contextStoreName
     * @param SearchContextRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return SearchContextResponse
     */
    public function searchContextWithOptions($agentSpace, $contextStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->filter) {
            @$body['filter'] = $request->filter;
        }

        if (null !== $request->formatted) {
            @$body['formatted'] = $request->formatted;
        }

        if (null !== $request->includeInactive) {
            @$body['includeInactive'] = $request->includeInactive;
        }

        if (null !== $request->limit) {
            @$body['limit'] = $request->limit;
        }

        if (null !== $request->query) {
            @$body['query'] = $request->query;
        }

        if (null !== $request->retrievalOption) {
            @$body['retrievalOption'] = $request->retrievalOption;
        }

        if (null !== $request->scope) {
            @$body['scope'] = $request->scope;
        }

        if (null !== $request->strategyIds) {
            @$body['strategyIds'] = $request->strategyIds;
        }

        if (null !== $request->threshold) {
            @$body['threshold'] = $request->threshold;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SearchContext',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '/context/search',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SearchContextResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Searches the context.
     *
     * @param request - SearchContextRequest
     *
     * @returns SearchContextResponse
     *
     * @param string               $agentSpace
     * @param string               $contextStoreName
     * @param SearchContextRequest $request
     *
     * @return SearchContextResponse
     */
    public function searchContext($agentSpace, $contextStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->searchContextWithOptions($agentSpace, $contextStoreName, $request, $headers, $runtime);
    }

    /**
     * Adds or updates tags.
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
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/tags',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return TagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds or updates tags.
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
     * Terminates a pipeline.
     *
     * @param request - TerminatePipelineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TerminatePipelineResponse
     *
     * @param string                   $agentSpace
     * @param string                   $pipelineName
     * @param TerminatePipelineRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return TerminatePipelineResponse
     */
    public function terminatePipelineWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->reason) {
            @$body['reason'] = $request->reason;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TerminatePipeline',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline/' . Url::percentEncode($pipelineName) . '/terminate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return TerminatePipelineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Terminates a pipeline.
     *
     * @param request - TerminatePipelineRequest
     *
     * @returns TerminatePipelineResponse
     *
     * @param string                   $agentSpace
     * @param string                   $pipelineName
     * @param TerminatePipelineRequest $request
     *
     * @return TerminatePipelineResponse
     */
    public function terminatePipeline($agentSpace, $pipelineName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->terminatePipelineWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime);
    }

    /**
     * Disassociates tags.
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
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/tags',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UntagResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disassociates tags.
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
     * Updates an AgentSpace.
     *
     * @param request - UpdateAgentSpaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAgentSpaceResponse
     *
     * @param string                  $agentSpace
     * @param UpdateAgentSpaceRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return UpdateAgentSpaceResponse
     */
    public function updateAgentSpaceWithOptions($agentSpace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->cmsWorkspace) {
            @$body['cmsWorkspace'] = $request->cmsWorkspace;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAgentSpace',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAgentSpaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an AgentSpace.
     *
     * @param request - UpdateAgentSpaceRequest
     *
     * @returns UpdateAgentSpaceResponse
     *
     * @param string                  $agentSpace
     * @param UpdateAgentSpaceRequest $request
     *
     * @return UpdateAgentSpaceResponse
     */
    public function updateAgentSpace($agentSpace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAgentSpaceWithOptions($agentSpace, $request, $headers, $runtime);
    }

    /**
     * Updates the context store configuration.
     *
     * @param request - UpdateContextStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateContextStoreResponse
     *
     * @param string                    $agentSpace
     * @param string                    $contextStoreName
     * @param UpdateContextStoreRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateContextStoreResponse
     */
    public function updateContextStoreWithOptions($agentSpace, $contextStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->changeNote) {
            @$body['changeNote'] = $request->changeNote;
        }

        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->contextType) {
            @$body['contextType'] = $request->contextType;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->expectedRuntimeRecallRevision) {
            @$body['expectedRuntimeRecallRevision'] = $request->expectedRuntimeRecallRevision;
        }

        if (null !== $request->reason) {
            @$body['reason'] = $request->reason;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateContextStore',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateContextStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the context store configuration.
     *
     * @param request - UpdateContextStoreRequest
     *
     * @returns UpdateContextStoreResponse
     *
     * @param string                    $agentSpace
     * @param string                    $contextStoreName
     * @param UpdateContextStoreRequest $request
     *
     * @return UpdateContextStoreResponse
     */
    public function updateContextStore($agentSpace, $contextStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateContextStoreWithOptions($agentSpace, $contextStoreName, $request, $headers, $runtime);
    }

    /**
     * Updates the description of a dataset and adds, renames, or deletes fields based on the target schema.
     *
     * @param request - UpdateDatasetRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDatasetResponse
     *
     * @param string               $agentSpace
     * @param string               $datasetName
     * @param UpdateDatasetRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateDatasetResponse
     */
    public function updateDatasetWithOptions($agentSpace, $datasetName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->renames) {
            @$body['renames'] = $request->renames;
        }

        if (null !== $request->schema) {
            @$body['schema'] = $request->schema;
        }

        if (null !== $request->ttlDays) {
            @$body['ttlDays'] = $request->ttlDays;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDataset',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/dataset/' . Url::percentEncode($datasetName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDatasetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the description of a dataset and adds, renames, or deletes fields based on the target schema.
     *
     * @param request - UpdateDatasetRequest
     *
     * @returns UpdateDatasetResponse
     *
     * @param string               $agentSpace
     * @param string               $datasetName
     * @param UpdateDatasetRequest $request
     *
     * @return UpdateDatasetResponse
     */
    public function updateDataset($agentSpace, $datasetName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDatasetWithOptions($agentSpace, $datasetName, $request, $headers, $runtime);
    }

    /**
     * Updates an evaluation run.
     *
     * @param request - UpdateEvaluationRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateEvaluationRunResponse
     *
     * @param string                     $agentSpace
     * @param string                     $taskId
     * @param string                     $runId
     * @param UpdateEvaluationRunRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateEvaluationRunResponse
     */
    public function updateEvaluationRunWithOptions($agentSpace, $taskId, $runId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateEvaluationRun',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluation-task/' . Url::percentEncode($agentSpace) . '/' . Url::percentEncode($taskId) . '/run/' . Url::percentEncode($runId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateEvaluationRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an evaluation run.
     *
     * @param request - UpdateEvaluationRunRequest
     *
     * @returns UpdateEvaluationRunResponse
     *
     * @param string                     $agentSpace
     * @param string                     $taskId
     * @param string                     $runId
     * @param UpdateEvaluationRunRequest $request
     *
     * @return UpdateEvaluationRunResponse
     */
    public function updateEvaluationRun($agentSpace, $taskId, $runId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateEvaluationRunWithOptions($agentSpace, $taskId, $runId, $request, $headers, $runtime);
    }

    /**
     * Updates an evaluation task.
     *
     * @param request - UpdateEvaluationTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateEvaluationTaskResponse
     *
     * @param string                      $agentSpace
     * @param string                      $taskId
     * @param UpdateEvaluationTaskRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateEvaluationTaskResponse
     */
    public function updateEvaluationTaskWithOptions($agentSpace, $taskId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->dataFilter) {
            @$body['dataFilter'] = $request->dataFilter;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->evaluators) {
            @$body['evaluators'] = $request->evaluators;
        }

        if (null !== $request->runStrategies) {
            @$body['runStrategies'] = $request->runStrategies;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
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
            'action' => 'UpdateEvaluationTask',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluation-task/' . Url::percentEncode($agentSpace) . '/' . Url::percentEncode($taskId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateEvaluationTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an evaluation task.
     *
     * @param request - UpdateEvaluationTaskRequest
     *
     * @returns UpdateEvaluationTaskResponse
     *
     * @param string                      $agentSpace
     * @param string                      $taskId
     * @param UpdateEvaluationTaskRequest $request
     *
     * @return UpdateEvaluationTaskResponse
     */
    public function updateEvaluationTask($agentSpace, $taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateEvaluationTaskWithOptions($agentSpace, $taskId, $request, $headers, $runtime);
    }

    /**
     * Updates an evaluator.
     *
     * @param request - UpdateEvaluatorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateEvaluatorResponse
     *
     * @param string                 $agentSpace
     * @param string                 $name
     * @param UpdateEvaluatorRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateEvaluatorResponse
     */
    public function updateEvaluatorWithOptions($agentSpace, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->annotations) {
            @$body['annotations'] = $request->annotations;
        }

        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->createVersion) {
            @$body['createVersion'] = $request->createVersion;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->properties) {
            @$body['properties'] = $request->properties;
        }

        if (null !== $request->skills) {
            @$body['skills'] = $request->skills;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        if (null !== $request->version) {
            @$body['version'] = $request->version;
        }

        if (null !== $request->versionDescription) {
            @$body['versionDescription'] = $request->versionDescription;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateEvaluator',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluators/' . Url::percentEncode($agentSpace) . '/' . Url::percentEncode($name) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateEvaluatorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an evaluator.
     *
     * @param request - UpdateEvaluatorRequest
     *
     * @returns UpdateEvaluatorResponse
     *
     * @param string                 $agentSpace
     * @param string                 $name
     * @param UpdateEvaluatorRequest $request
     *
     * @return UpdateEvaluatorResponse
     */
    public function updateEvaluator($agentSpace, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateEvaluatorWithOptions($agentSpace, $name, $request, $headers, $runtime);
    }

    /**
     * Updates an evaluator skill.
     *
     * @param request - UpdateEvaluatorSkillRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateEvaluatorSkillResponse
     *
     * @param string                      $name
     * @param string                      $skillName
     * @param UpdateEvaluatorSkillRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateEvaluatorSkillResponse
     */
    public function updateEvaluatorSkillWithOptions($name, $skillName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentSpace) {
            @$query['agentSpace'] = $request->agentSpace;
        }

        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->enable) {
            @$body['enable'] = $request->enable;
        }

        if (null !== $request->evaluatorVersion) {
            @$body['evaluatorVersion'] = $request->evaluatorVersion;
        }

        if (null !== $request->files) {
            @$body['files'] = $request->files;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateEvaluatorSkill',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluator/' . Url::percentEncode($name) . '/skill/' . Url::percentEncode($skillName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateEvaluatorSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an evaluator skill.
     *
     * @param request - UpdateEvaluatorSkillRequest
     *
     * @returns UpdateEvaluatorSkillResponse
     *
     * @param string                      $name
     * @param string                      $skillName
     * @param UpdateEvaluatorSkillRequest $request
     *
     * @return UpdateEvaluatorSkillResponse
     */
    public function updateEvaluatorSkill($name, $skillName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateEvaluatorSkillWithOptions($name, $skillName, $request, $headers, $runtime);
    }

    /**
     * Updates the status of an evaluator version.
     *
     * @remarks
     * Publishes a saved evaluator draft, takes a published version offline, or brings an offline version back online.
     *
     * @param request - UpdateEvaluatorVersionStatusRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateEvaluatorVersionStatusResponse
     *
     * @param string                              $agentSpace
     * @param string                              $name
     * @param UpdateEvaluatorVersionStatusRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return UpdateEvaluatorVersionStatusResponse
     */
    public function updateEvaluatorVersionStatusWithOptions($agentSpace, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->expectedStatus) {
            @$body['expectedStatus'] = $request->expectedStatus;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        if (null !== $request->version) {
            @$body['version'] = $request->version;
        }

        if (null !== $request->versionDescription) {
            @$body['versionDescription'] = $request->versionDescription;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateEvaluatorVersionStatus',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluators/' . Url::percentEncode($agentSpace) . '/' . Url::percentEncode($name) . '/version-status',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateEvaluatorVersionStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the status of an evaluator version.
     *
     * @remarks
     * Publishes a saved evaluator draft, takes a published version offline, or brings an offline version back online.
     *
     * @param request - UpdateEvaluatorVersionStatusRequest
     *
     * @returns UpdateEvaluatorVersionStatusResponse
     *
     * @param string                              $agentSpace
     * @param string                              $name
     * @param UpdateEvaluatorVersionStatusRequest $request
     *
     * @return UpdateEvaluatorVersionStatusResponse
     */
    public function updateEvaluatorVersionStatus($agentSpace, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateEvaluatorVersionStatusWithOptions($agentSpace, $name, $request, $headers, $runtime);
    }

    /**
     * Updates an experiment plan.
     *
     * @remarks
     * Updates a specified experiment plan by calling UpdateExperimentPlan. Unpassed fields remain unchanged. Only plans created by the current account can be updated.
     *
     * @param request - UpdateExperimentPlanRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateExperimentPlanResponse
     *
     * @param string                      $agentSpace
     * @param string                      $planId
     * @param UpdateExperimentPlanRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateExperimentPlanResponse
     */
    public function updateExperimentPlanWithOptions($agentSpace, $planId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->datasetId) {
            @$body['datasetId'] = $request->datasetId;
        }

        if (null !== $request->datasetProject) {
            @$body['datasetProject'] = $request->datasetProject;
        }

        if (null !== $request->datasetVersion) {
            @$body['datasetVersion'] = $request->datasetVersion;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->evaluators) {
            @$body['evaluators'] = $request->evaluators;
        }

        if (null !== $request->experimentType) {
            @$body['experimentType'] = $request->experimentType;
        }

        if (null !== $request->experiments) {
            @$body['experiments'] = $request->experiments;
        }

        if (null !== $request->input) {
            @$body['input'] = $request->input;
        }

        if (null !== $request->pipelineName) {
            @$body['pipelineName'] = $request->pipelineName;
        }

        if (null !== $request->planName) {
            @$body['planName'] = $request->planName;
        }

        if (null !== $request->querySql) {
            @$body['querySql'] = $request->querySql;
        }

        if (null !== $request->selectedItemIds) {
            @$body['selectedItemIds'] = $request->selectedItemIds;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateExperimentPlan',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experiments/' . Url::percentEncode($agentSpace) . '/plans/' . Url::percentEncode($planId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateExperimentPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an experiment plan.
     *
     * @remarks
     * Updates a specified experiment plan by calling UpdateExperimentPlan. Unpassed fields remain unchanged. Only plans created by the current account can be updated.
     *
     * @param request - UpdateExperimentPlanRequest
     *
     * @returns UpdateExperimentPlanResponse
     *
     * @param string                      $agentSpace
     * @param string                      $planId
     * @param UpdateExperimentPlanRequest $request
     *
     * @return UpdateExperimentPlanResponse
     */
    public function updateExperimentPlan($agentSpace, $planId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateExperimentPlanWithOptions($agentSpace, $planId, $request, $headers, $runtime);
    }

    /**
     * Updates an experiment run.
     *
     * @remarks
     * Calls UpdateExperimentRun to update the name, status, and task counts of an experiment record. Fields that are not specified remain unchanged. Typical sequence for an offline experiment: running → progress writeback → completed.
     *
     * @param request - UpdateExperimentRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateExperimentRunResponse
     *
     * @param string                     $agentSpace
     * @param string                     $recordId
     * @param UpdateExperimentRunRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateExperimentRunResponse
     */
    public function updateExperimentRunWithOptions($agentSpace, $recordId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->completedAt) {
            @$body['completedAt'] = $request->completedAt;
        }

        if (null !== $request->completedTasks) {
            @$body['completedTasks'] = $request->completedTasks;
        }

        if (null !== $request->executedAt) {
            @$body['executedAt'] = $request->executedAt;
        }

        if (null !== $request->failedTasks) {
            @$body['failedTasks'] = $request->failedTasks;
        }

        if (null !== $request->recordName) {
            @$body['recordName'] = $request->recordName;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        if (null !== $request->totalTasks) {
            @$body['totalTasks'] = $request->totalTasks;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateExperimentRun',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experimentruns/' . Url::percentEncode($agentSpace) . '/records/' . Url::percentEncode($recordId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateExperimentRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an experiment run.
     *
     * @remarks
     * Calls UpdateExperimentRun to update the name, status, and task counts of an experiment record. Fields that are not specified remain unchanged. Typical sequence for an offline experiment: running → progress writeback → completed.
     *
     * @param request - UpdateExperimentRunRequest
     *
     * @returns UpdateExperimentRunResponse
     *
     * @param string                     $agentSpace
     * @param string                     $recordId
     * @param UpdateExperimentRunRequest $request
     *
     * @return UpdateExperimentRunResponse
     */
    public function updateExperimentRun($agentSpace, $recordId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateExperimentRunWithOptions($agentSpace, $recordId, $request, $headers, $runtime);
    }

    /**
     * Updates a gym.
     *
     * @param request - UpdateGymRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateGymResponse
     *
     * @param string           $agentSpace
     * @param string           $gymId
     * @param UpdateGymRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return UpdateGymResponse
     */
    public function updateGymWithOptions($agentSpace, $gymId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->desiredState) {
            @$body['desiredState'] = $request->desiredState;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateGym',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/gyms/' . Url::percentEncode($gymId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateGymResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a gym.
     *
     * @param request - UpdateGymRequest
     *
     * @returns UpdateGymResponse
     *
     * @param string           $agentSpace
     * @param string           $gymId
     * @param UpdateGymRequest $request
     *
     * @return UpdateGymResponse
     */
    public function updateGym($agentSpace, $gymId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateGymWithOptions($agentSpace, $gymId, $request, $headers, $runtime);
    }

    /**
     * Updates an optimization project.
     *
     * @remarks
     * Updates the configurations explicitly passed in the request body and synchronizes only the task policies affected by the changes. Returns 400 InvalidParameter if a parameter is invalid. Returns 404 AgentSpaceNotExist or 404 OptimizationProjectNotExist if the space or project does not exist. Returns 409 IdempotentParameterMismatch if the same token is used for different requests. Returns 409 OptimizationProjectConflict if a resource status conflict occurs. Returns 409 AgentSpaceOperationInProgress if the AgentSpace is processing other resource operations. The error response includes requestId, code, and message.
     *
     * @param request - UpdateOptimizationProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateOptimizationProjectResponse
     *
     * @param string                           $agentSpace
     * @param string                           $projectName
     * @param UpdateOptimizationProjectRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return UpdateOptimizationProjectResponse
     */
    public function updateOptimizationProjectWithOptions($agentSpace, $projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateOptimizationProject',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/optimizationprojects/' . Url::percentEncode($projectName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateOptimizationProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an optimization project.
     *
     * @remarks
     * Updates the configurations explicitly passed in the request body and synchronizes only the task policies affected by the changes. Returns 400 InvalidParameter if a parameter is invalid. Returns 404 AgentSpaceNotExist or 404 OptimizationProjectNotExist if the space or project does not exist. Returns 409 IdempotentParameterMismatch if the same token is used for different requests. Returns 409 OptimizationProjectConflict if a resource status conflict occurs. Returns 409 AgentSpaceOperationInProgress if the AgentSpace is processing other resource operations. The error response includes requestId, code, and message.
     *
     * @param request - UpdateOptimizationProjectRequest
     *
     * @returns UpdateOptimizationProjectResponse
     *
     * @param string                           $agentSpace
     * @param string                           $projectName
     * @param UpdateOptimizationProjectRequest $request
     *
     * @return UpdateOptimizationProjectResponse
     */
    public function updateOptimizationProject($agentSpace, $projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateOptimizationProjectWithOptions($agentSpace, $projectName, $request, $headers, $runtime);
    }

    /**
     * Cancels a run by setting status to Cancelled, or retries a failed artifact application by setting extra.application.action to retry without specifying status.
     *
     * @param request - UpdateOptimizeRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateOptimizeRunResponse
     *
     * @param string                   $agentSpace
     * @param string                   $optimizeTaskName
     * @param string                   $optimizeRunId
     * @param UpdateOptimizeRunRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateOptimizeRunResponse
     */
    public function updateOptimizeRunWithOptions($agentSpace, $optimizeTaskName, $optimizeRunId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->extra) {
            @$body['extra'] = $request->extra;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateOptimizeRun',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/optimizetasks/' . Url::percentEncode($optimizeTaskName) . '/runs/' . Url::percentEncode($optimizeRunId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateOptimizeRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels a run by setting status to Cancelled, or retries a failed artifact application by setting extra.application.action to retry without specifying status.
     *
     * @param request - UpdateOptimizeRunRequest
     *
     * @returns UpdateOptimizeRunResponse
     *
     * @param string                   $agentSpace
     * @param string                   $optimizeTaskName
     * @param string                   $optimizeRunId
     * @param UpdateOptimizeRunRequest $request
     *
     * @return UpdateOptimizeRunResponse
     */
    public function updateOptimizeRun($agentSpace, $optimizeTaskName, $optimizeRunId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateOptimizeRunWithOptions($agentSpace, $optimizeTaskName, $optimizeRunId, $request, $headers, $runtime);
    }

    /**
     * Updates the status and type-specific configurations of a specified optimization task.
     *
     * @param request - UpdateOptimizeTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateOptimizeTaskResponse
     *
     * @param string                    $agentSpace
     * @param string                    $optimizeTaskName
     * @param UpdateOptimizeTaskRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateOptimizeTaskResponse
     */
    public function updateOptimizeTaskWithOptions($agentSpace, $optimizeTaskName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->expectedUpdateTime) {
            @$body['expectedUpdateTime'] = $request->expectedUpdateTime;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateOptimizeTask',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/optimizetasks/' . Url::percentEncode($optimizeTaskName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateOptimizeTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the status and type-specific configurations of a specified optimization task.
     *
     * @param request - UpdateOptimizeTaskRequest
     *
     * @returns UpdateOptimizeTaskResponse
     *
     * @param string                    $agentSpace
     * @param string                    $optimizeTaskName
     * @param UpdateOptimizeTaskRequest $request
     *
     * @return UpdateOptimizeTaskResponse
     */
    public function updateOptimizeTask($agentSpace, $optimizeTaskName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateOptimizeTaskWithOptions($agentSpace, $optimizeTaskName, $request, $headers, $runtime);
    }

    /**
     * Updates a pipeline.
     *
     * @param request - UpdatePipelineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdatePipelineResponse
     *
     * @param string                $agentSpace
     * @param string                $pipelineName
     * @param UpdatePipelineRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return UpdatePipelineResponse
     */
    public function updatePipelineWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->executePolicy) {
            @$body['executePolicy'] = $request->executePolicy;
        }

        if (null !== $request->pipeline) {
            @$body['pipeline'] = $request->pipeline;
        }

        if (null !== $request->sink) {
            @$body['sink'] = $request->sink;
        }

        if (null !== $request->source) {
            @$body['source'] = $request->source;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdatePipeline',
            'version' => '2026-05-20',
            'protocol' => 'HTTPS',
            'pathname' => '/agentspace/' . Url::percentEncode($agentSpace) . '/pipeline/' . Url::percentEncode($pipelineName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdatePipelineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a pipeline.
     *
     * @param request - UpdatePipelineRequest
     *
     * @returns UpdatePipelineResponse
     *
     * @param string                $agentSpace
     * @param string                $pipelineName
     * @param UpdatePipelineRequest $request
     *
     * @return UpdatePipelineResponse
     */
    public function updatePipeline($agentSpace, $pipelineName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updatePipelineWithOptions($agentSpace, $pipelineName, $request, $headers, $runtime);
    }
}
