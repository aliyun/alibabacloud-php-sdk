<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Ada\V20260701\Models\BatchSaveDataPermissionCustomerIdentitiesRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\BatchSaveDataPermissionCustomerIdentitiesResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\BatchSaveDataPermissionCustomerIdentitiesShrinkRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\CancelAgentSessionRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\CancelAgentSessionResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\CancelAgentSessionShrinkRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\CancelDashboardExecutionRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\CancelDashboardExecutionResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\CancelEmbodiedOperatorTaskRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\CancelEmbodiedOperatorTaskResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\CreateAgentRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\CreateAgentResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\CreateAgentSessionRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\CreateAgentSessionResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\CreateAgentSessionShrinkRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\CreateDashboardRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\CreateDashboardResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\CreateDashboardSourceUploadRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\CreateDashboardSourceUploadResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\CreateSkillRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\CreateSkillResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\CreateTransitUploadPolicyRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\CreateTransitUploadPolicyResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\DeleteAgentRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\DeleteAgentResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\DeleteAgentSessionRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\DeleteAgentSessionResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\DeleteAgentSessionShrinkRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\DeleteDashboardRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\DeleteDashboardResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\DeleteDataPermissionGranularityRowsRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\DeleteDataPermissionGranularityRowsResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\DeleteDataPermissionGranularityRowsShrinkRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\DeleteSkillRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\DeleteSkillResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\ExecuteDashboardQueriesRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\ExecuteDashboardQueriesResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\ExecuteDashboardQueriesShrinkRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetAgentRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetAgentResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetAgentSessionModelRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetAgentSessionModelResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetAgentSessionModelShrinkRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetAgentSessionRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetAgentSessionResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetAgentSessionShrinkRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetDashboardExecutionRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetDashboardExecutionResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetDashboardExecutionResultRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetDashboardExecutionResultResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetDashboardRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetDashboardResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetEmbodiedOperatorTaskRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetEmbodiedOperatorTaskResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetSkillRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetSkillResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetTransitMetaRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetTransitMetaResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetWorkflowGlobalEnvRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetWorkflowGlobalEnvResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListAgentSessionsRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListAgentSessionsResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListAgentSessionsShrinkRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListAgentsRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListAgentsResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListDashboardsRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListDashboardsResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListDashboardVersionsRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListDashboardVersionsResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListDataPermissionCustomerIdentitiesRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListDataPermissionCustomerIdentitiesResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListDataPermissionGranularityRowsRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListDataPermissionGranularityRowsResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListEmbodiedOperatorTasksRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListEmbodiedOperatorTasksResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListModelsRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListModelsResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListSkillsRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListSkillsResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\LoadAgentSessionRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\LoadAgentSessionResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\LoadAgentSessionShrinkRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\PromptAgentSessionRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\PromptAgentSessionResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\PromptAgentSessionShrinkRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\PublishDashboardVersionRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\PublishDashboardVersionResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\ReplaceDataPermissionUserGranularityRowsRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\ReplaceDataPermissionUserGranularityRowsResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\ReplaceDataPermissionUserGranularityRowsShrinkRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\ReplyAgentSessionRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\ReplyAgentSessionResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\ReplyAgentSessionShrinkRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\RestoreDashboardVersionRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\RestoreDashboardVersionResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\SaveWorkflowGlobalEnvRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\SaveWorkflowGlobalEnvResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\SetAgentSessionModelRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\SetAgentSessionModelResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\SetAgentSessionModelShrinkRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\SubmitEmbodiedOperatorTaskRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\SubmitEmbodiedOperatorTaskResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\SubmitEmbodiedOperatorTaskShrinkRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\UpdateAgentRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\UpdateAgentResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\UpdateDashboardRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\UpdateDashboardResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\UpdateSkillRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\UpdateSkillResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\UpsertDataPermissionGranularityRowsRequest;
use AlibabaCloud\SDK\Ada\V20260701\Models\UpsertDataPermissionGranularityRowsResponse;
use AlibabaCloud\SDK\Ada\V20260701\Models\UpsertDataPermissionGranularityRowsShrinkRequest;
use Composer\InstalledVersions;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Ada extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $_endpointSource = isset($this->_endpoint) ? $this->_endpoint : null;
        $this->_productId = 'Ada';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('ada', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
        if (isset($this->_attributeMap)) {
            if (null === $this->_attributeMap->key) {
                $this->_attributeMap->key = [];
            }
            $this->_attributeMap->key['productVersion'] = 'u';
            if (class_exists('\Composer\InstalledVersions')) {
                try {
                    if (InstalledVersions::isInstalled('alibabacloud/ada-20260701')) {
                        $this->_attributeMap->key['productVersion'] = InstalledVersions::getPrettyVersion('alibabacloud/ada-20260701') ?: 'u';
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
     * Saves the business identity mappings for employees in batches.
     *
     * @remarks
     * - Saves or clears the business system user ID mappings for members under a specified data source permission integration in batches (used to bind execution RAM roles in MaxCompute or DLF scenarios), and automatically synchronizes the mappings incrementally to the managed identity mapping table of the target database.
     * - The request must provide either `IntegrationId` or `ConnectorId`. If `UserSourceId` is omitted, the mappings are written to the default business identity system of the current database by default.
     * - `Bindings` supports 1 to 500 records per request. Each record must provide exactly one of `EmployeeId`, `Email`, or `PrincipalId` (none or multiple are not allowed). Different entries in the same batch can use different identification methods.
     * - When using `EmployeeId` or `Email` for identification, `PrincipalType` can be omitted (defaults to `User`). When using `RamRole`, it can only be used with `PrincipalId` for identification.
     * - The server performs identification and uniqueness checks on the entire batch of records before writing. If any entry fails identification or is ambiguous, the entire batch is rejected, and no partial writes occur.
     * - Omitting `CustomerUserId` or passing an empty string for a record clears the binding relationship of the member in the target business identity system.
     * ## Request example
     * ```json
     * {
     *   "IntegrationId": "dpint_01j8example001",
     *   "UserSourceId": "dpus_01j8example001",
     *   "Bindings": [
     *     {
     *       "EmployeeId": "084102",
     *       "CustomerUserId": "emp_001"
     *     },
     *     {
     *       "Email": "lisi@example.com",
     *       "CustomerUserId": "emp_002"
     *     },
     *     {
     *       "PrincipalType": "User",
     *       "PrincipalId": "ada-1000000000000003",
     *       "CustomerUserId": ""
     *     }
     *   ]
     * }
     * ```
     * ## Normal response example
     * ```json
     * {
     *   "Success": true,
     *   "UpdatedCount": 2,
     *   "ClearedCount": 1,
     *   "UnchangedCount": 0,
     *   "SyncResult": {
     *     "Synced": true,
     *     "EngineUser": "",
     *     "Error": ""
     *   },
     *   "RequestId": "0A1B2C3D-4E5F-6789-ABCD-EF0123456789"
     * }
     * ```
     *
     * @param tmpReq - BatchSaveDataPermissionCustomerIdentitiesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchSaveDataPermissionCustomerIdentitiesResponse
     *
     * @param BatchSaveDataPermissionCustomerIdentitiesRequest $tmpReq
     * @param RuntimeOptions                                   $runtime
     *
     * @return BatchSaveDataPermissionCustomerIdentitiesResponse
     */
    public function batchSaveDataPermissionCustomerIdentitiesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new BatchSaveDataPermissionCustomerIdentitiesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bindings) {
            $request->bindingsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bindings, 'Bindings', 'json');
        }

        $body = [];
        if (null !== $request->bindingsShrink) {
            @$body['Bindings'] = $request->bindingsShrink;
        }

        if (null !== $request->connectorId) {
            @$body['ConnectorId'] = $request->connectorId;
        }

        if (null !== $request->integrationId) {
            @$body['IntegrationId'] = $request->integrationId;
        }

        if (null !== $request->userSourceId) {
            @$body['UserSourceId'] = $request->userSourceId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'BatchSaveDataPermissionCustomerIdentities',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchSaveDataPermissionCustomerIdentitiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Saves the business identity mappings for employees in batches.
     *
     * @remarks
     * - Saves or clears the business system user ID mappings for members under a specified data source permission integration in batches (used to bind execution RAM roles in MaxCompute or DLF scenarios), and automatically synchronizes the mappings incrementally to the managed identity mapping table of the target database.
     * - The request must provide either `IntegrationId` or `ConnectorId`. If `UserSourceId` is omitted, the mappings are written to the default business identity system of the current database by default.
     * - `Bindings` supports 1 to 500 records per request. Each record must provide exactly one of `EmployeeId`, `Email`, or `PrincipalId` (none or multiple are not allowed). Different entries in the same batch can use different identification methods.
     * - When using `EmployeeId` or `Email` for identification, `PrincipalType` can be omitted (defaults to `User`). When using `RamRole`, it can only be used with `PrincipalId` for identification.
     * - The server performs identification and uniqueness checks on the entire batch of records before writing. If any entry fails identification or is ambiguous, the entire batch is rejected, and no partial writes occur.
     * - Omitting `CustomerUserId` or passing an empty string for a record clears the binding relationship of the member in the target business identity system.
     * ## Request example
     * ```json
     * {
     *   "IntegrationId": "dpint_01j8example001",
     *   "UserSourceId": "dpus_01j8example001",
     *   "Bindings": [
     *     {
     *       "EmployeeId": "084102",
     *       "CustomerUserId": "emp_001"
     *     },
     *     {
     *       "Email": "lisi@example.com",
     *       "CustomerUserId": "emp_002"
     *     },
     *     {
     *       "PrincipalType": "User",
     *       "PrincipalId": "ada-1000000000000003",
     *       "CustomerUserId": ""
     *     }
     *   ]
     * }
     * ```
     * ## Normal response example
     * ```json
     * {
     *   "Success": true,
     *   "UpdatedCount": 2,
     *   "ClearedCount": 1,
     *   "UnchangedCount": 0,
     *   "SyncResult": {
     *     "Synced": true,
     *     "EngineUser": "",
     *     "Error": ""
     *   },
     *   "RequestId": "0A1B2C3D-4E5F-6789-ABCD-EF0123456789"
     * }
     * ```
     *
     * @param request - BatchSaveDataPermissionCustomerIdentitiesRequest
     *
     * @returns BatchSaveDataPermissionCustomerIdentitiesResponse
     *
     * @param BatchSaveDataPermissionCustomerIdentitiesRequest $request
     *
     * @return BatchSaveDataPermissionCustomerIdentitiesResponse
     */
    public function batchSaveDataPermissionCustomerIdentities($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchSaveDataPermissionCustomerIdentitiesWithOptions($request, $runtime);
    }

    /**
     * Stops a session execution or cancels a specified turn.
     *
     * @remarks
     * If `Params._meta.promptId` is provided, only that turn is canceled. If omitted, the current execution of the session is canceled. To avoid affecting other turns, use the actual `promptId` obtained from the response stream instead of the request `Id`. A cancellation receipt does not mean the turn has ended, nor does it revoke external operations that have already occurred. After calling this operation, continue reading the original response stream or resume reading through `LoadAgentSession` to confirm the desired state of the target turn. Disconnecting the stream connection cannot replace a cancellation request.
     *
     * @param tmpReq - CancelAgentSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelAgentSessionResponse
     *
     * @param CancelAgentSessionRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return CancelAgentSessionResponse
     */
    public function cancelAgentSessionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CancelAgentSessionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->params) {
            $request->paramsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->params, 'Params', 'json');
        }

        $body = [];
        if (null !== $request->id) {
            @$body['Id'] = $request->id;
        }

        if (null !== $request->jsonrpc) {
            @$body['Jsonrpc'] = $request->jsonrpc;
        }

        if (null !== $request->paramsShrink) {
            @$body['Params'] = $request->paramsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CancelAgentSession',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelAgentSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a session execution or cancels a specified turn.
     *
     * @remarks
     * If `Params._meta.promptId` is provided, only that turn is canceled. If omitted, the current execution of the session is canceled. To avoid affecting other turns, use the actual `promptId` obtained from the response stream instead of the request `Id`. A cancellation receipt does not mean the turn has ended, nor does it revoke external operations that have already occurred. After calling this operation, continue reading the original response stream or resume reading through `LoadAgentSession` to confirm the desired state of the target turn. Disconnecting the stream connection cannot replace a cancellation request.
     *
     * @param request - CancelAgentSessionRequest
     *
     * @returns CancelAgentSessionResponse
     *
     * @param CancelAgentSessionRequest $request
     *
     * @return CancelAgentSessionResponse
     */
    public function cancelAgentSession($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelAgentSessionWithOptions($request, $runtime);
    }

    /**
     * Cancels a running dashboard query job.
     *
     * @remarks
     * - Permission rules:
     *   - Users who invoke this operation with `OWNER` or `EDIT` permissions can cancel the query execute for this dashboard.
     *   - Users who invoke this operation with only `READ` permissions can only cancel the query execute that they initiated in the current published version (`PublishedVersion`). Querying or canceling the execute records of other users or non-published versions returns `404 Execution.NotFound`.
     *   - Returns `403 Forbidden.Dashboard` if the user has no access permissions to the dashboard.
     * - Cancellation results:
     *   - Returns `Status: "CANCELLED"` if the job is still in the queue and has been directly marked as canceled locally.
     *   - Returns `Status: "CANCELLING"` if the cancellation request is accepted but the stop is not yet confirmed. This includes cases where a cancellation instruction has been sent to the upstream data source, the job has entered the result writing phase, or the queue status is undergoing concurrent transitions. You can use `GetDashboardExecution` to check the final status.
     *   - Returns `Status: "ALREADY_FINISHED"` if the job reached a desired state (succeeded or failed) before cancellation.
     *
     * @param request - CancelDashboardExecutionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelDashboardExecutionResponse
     *
     * @param CancelDashboardExecutionRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CancelDashboardExecutionResponse
     */
    public function cancelDashboardExecutionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dashboardId) {
            @$body['DashboardId'] = $request->dashboardId;
        }

        if (null !== $request->executionId) {
            @$body['ExecutionId'] = $request->executionId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CancelDashboardExecution',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelDashboardExecutionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels a running dashboard query job.
     *
     * @remarks
     * - Permission rules:
     *   - Users who invoke this operation with `OWNER` or `EDIT` permissions can cancel the query execute for this dashboard.
     *   - Users who invoke this operation with only `READ` permissions can only cancel the query execute that they initiated in the current published version (`PublishedVersion`). Querying or canceling the execute records of other users or non-published versions returns `404 Execution.NotFound`.
     *   - Returns `403 Forbidden.Dashboard` if the user has no access permissions to the dashboard.
     * - Cancellation results:
     *   - Returns `Status: "CANCELLED"` if the job is still in the queue and has been directly marked as canceled locally.
     *   - Returns `Status: "CANCELLING"` if the cancellation request is accepted but the stop is not yet confirmed. This includes cases where a cancellation instruction has been sent to the upstream data source, the job has entered the result writing phase, or the queue status is undergoing concurrent transitions. You can use `GetDashboardExecution` to check the final status.
     *   - Returns `Status: "ALREADY_FINISHED"` if the job reached a desired state (succeeded or failed) before cancellation.
     *
     * @param request - CancelDashboardExecutionRequest
     *
     * @returns CancelDashboardExecutionResponse
     *
     * @param CancelDashboardExecutionRequest $request
     *
     * @return CancelDashboardExecutionResponse
     */
    public function cancelDashboardExecution($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelDashboardExecutionWithOptions($request, $runtime);
    }

    /**
     * Cancels an operator task.
     *
     * @remarks
     * - Cancels fully managed embodied operator tasks that have not reached the desired state for the current tenant.
     * - Strictly enforces tenant isolation. Returns `404 ResourceNotFound` if the task does not exist or does not belong to the current Alibaba Cloud account.
     * - Tasks in the desired state (`succeeded`, `failed`, or `cancelled`) cannot be canceled. The API returns `409 EmbodiedOperator.OperationConflict`.
     * - When a cancellation is initiated for an active task, the API returns `CancelRequested: true`. The `State` typically changes to `cancelling`, which only indicates that the cancellation request is accepted and does not mean that the remote execution has stopped immediately. Poll `GetEmbodiedOperatorTask` to confirm the desired state.
     * - Repeated cancellation calls for a task already in the `cancelling` state are idempotent and return the current state.
     *
     * @param request - CancelEmbodiedOperatorTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelEmbodiedOperatorTaskResponse
     *
     * @param CancelEmbodiedOperatorTaskRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return CancelEmbodiedOperatorTaskResponse
     */
    public function cancelEmbodiedOperatorTaskWithOptions($request, $runtime)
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
            'action' => 'CancelEmbodiedOperatorTask',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CancelEmbodiedOperatorTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels an operator task.
     *
     * @remarks
     * - Cancels fully managed embodied operator tasks that have not reached the desired state for the current tenant.
     * - Strictly enforces tenant isolation. Returns `404 ResourceNotFound` if the task does not exist or does not belong to the current Alibaba Cloud account.
     * - Tasks in the desired state (`succeeded`, `failed`, or `cancelled`) cannot be canceled. The API returns `409 EmbodiedOperator.OperationConflict`.
     * - When a cancellation is initiated for an active task, the API returns `CancelRequested: true`. The `State` typically changes to `cancelling`, which only indicates that the cancellation request is accepted and does not mean that the remote execution has stopped immediately. Poll `GetEmbodiedOperatorTask` to confirm the desired state.
     * - Repeated cancellation calls for a task already in the `cancelling` state are idempotent and return the current state.
     *
     * @param request - CancelEmbodiedOperatorTaskRequest
     *
     * @returns CancelEmbodiedOperatorTaskResponse
     *
     * @param CancelEmbodiedOperatorTaskRequest $request
     *
     * @return CancelEmbodiedOperatorTaskResponse
     */
    public function cancelEmbodiedOperatorTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cancelEmbodiedOperatorTaskWithOptions($request, $runtime);
    }

    /**
     * Creates an agent.
     *
     * @remarks
     * - `Name` is the unique identifier of the agent within the current tenant. It can only contain English letters, digits, underscores, and hyphens, and must be 1 to 128 characters in length. It cannot be modified after creation.
     * - Each agent can be bound to only one knowledge base.
     *
     * @param request - CreateAgentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAgentResponse
     *
     * @param CreateAgentRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return CreateAgentResponse
     */
    public function createAgentWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['DisplayName'] = $request->displayName;
        }

        if (null !== $request->knowledgeBases) {
            @$body['KnowledgeBases'] = $request->knowledgeBases;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->skills) {
            @$body['Skills'] = $request->skills;
        }

        if (null !== $request->systemPrompt) {
            @$body['SystemPrompt'] = $request->systemPrompt;
        }

        if (null !== $request->tools) {
            @$body['Tools'] = $request->tools;
        }

        if (null !== $request->visibility) {
            @$body['Visibility'] = $request->visibility;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAgent',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an agent.
     *
     * @remarks
     * - `Name` is the unique identifier of the agent within the current tenant. It can only contain English letters, digits, underscores, and hyphens, and must be 1 to 128 characters in length. It cannot be modified after creation.
     * - Each agent can be bound to only one knowledge base.
     *
     * @param request - CreateAgentRequest
     *
     * @returns CreateAgentResponse
     *
     * @param CreateAgentRequest $request
     *
     * @return CreateAgentResponse
     */
    public function createAgent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAgentWithOptions($request, $runtime);
    }

    /**
     * Creates a text session for a specified agent and obtains the session ID required for subsequent calls.
     *
     * @remarks
     * Before calling this operation, obtain the name of an agent accessible to the current identity. After the session is created, save `JsonRpcResponse.result.sessionId` and use it as `Params.sessionId` for subsequent operations such as `PromptAgentSession` and `LoadAgentSession`.
     * You can set the approval mode during creation. If omitted, the mode defaults to `default`. The availability of `yolo` depends on the target agent. An error is returned if it is not supported. This mode does not change the caller\\"s permissions or replace business Q&A. To retry the same creation request, reuse the same `clientToken` and the same business parameters.
     *
     * @param tmpReq - CreateAgentSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAgentSessionResponse
     *
     * @param CreateAgentSessionRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return CreateAgentSessionResponse
     */
    public function createAgentSessionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateAgentSessionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->params) {
            $request->paramsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->params, 'Params', 'json');
        }

        $body = [];
        if (null !== $request->id) {
            @$body['Id'] = $request->id;
        }

        if (null !== $request->jsonrpc) {
            @$body['Jsonrpc'] = $request->jsonrpc;
        }

        if (null !== $request->paramsShrink) {
            @$body['Params'] = $request->paramsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAgentSession',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAgentSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a text session for a specified agent and obtains the session ID required for subsequent calls.
     *
     * @remarks
     * Before calling this operation, obtain the name of an agent accessible to the current identity. After the session is created, save `JsonRpcResponse.result.sessionId` and use it as `Params.sessionId` for subsequent operations such as `PromptAgentSession` and `LoadAgentSession`.
     * You can set the approval mode during creation. If omitted, the mode defaults to `default`. The availability of `yolo` depends on the target agent. An error is returned if it is not supported. This mode does not change the caller\\"s permissions or replace business Q&A. To retry the same creation request, reuse the same `clientToken` and the same business parameters.
     *
     * @param request - CreateAgentSessionRequest
     *
     * @returns CreateAgentSessionResponse
     *
     * @param CreateAgentSessionRequest $request
     *
     * @return CreateAgentSessionResponse
     */
    public function createAgentSession($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAgentSessionWithOptions($request, $runtime);
    }

    /**
     * Creates a dashboard and saves the initial version.
     *
     * @remarks
     * - You must specify either Source or SourceUploadId, but not both. To use the upload method, first call CreateDashboardSourceUpload to obtain a ticket and upload the envelope JSON (`{"source": {...}, "filterValues"?: {...}}`), and then pass SourceUploadId.
     * - If the uploaded envelope already contains filterValues, do not pass FilterValues again in the request. If FilterValues is omitted, the server automatically populates it with the default filter values from the descriptor object.
     * - Title and Description are persisted in the dashboard body and overwrite the fields with the same names in Source.descriptor.metadata. CommitMessage similarly overwrites descriptor.commitMessage. To modify metadata later, call UpdateDashboard.
     * - Name must be unique within the current tenant. If Name is not provided, the server uses the generated DashboardId by default.
     * - Repeated calls using the same SourceUploadId are idempotent and return the same dashboard and initial version.
     * - Creation does not automatically publish the dashboard or execute queries. To publish the dashboard, first execute and automatically pin the required query results (ExecuteDashboardQueries(AutoPin=true) → poll GetDashboardExecution until Status=SUCCEEDED and AutoPinStatus=PINNED), and then call PublishDashboardVersion.
     *
     * @param request - CreateDashboardRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDashboardResponse
     *
     * @param CreateDashboardRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return CreateDashboardResponse
     */
    public function createDashboardWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->commitMessage) {
            @$body['CommitMessage'] = $request->commitMessage;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->filterValues) {
            @$body['FilterValues'] = $request->filterValues;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->source) {
            @$body['Source'] = $request->source;
        }

        if (null !== $request->sourceUploadId) {
            @$body['SourceUploadId'] = $request->sourceUploadId;
        }

        if (null !== $request->title) {
            @$body['Title'] = $request->title;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDashboard',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDashboardResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a dashboard and saves the initial version.
     *
     * @remarks
     * - You must specify either Source or SourceUploadId, but not both. To use the upload method, first call CreateDashboardSourceUpload to obtain a ticket and upload the envelope JSON (`{"source": {...}, "filterValues"?: {...}}`), and then pass SourceUploadId.
     * - If the uploaded envelope already contains filterValues, do not pass FilterValues again in the request. If FilterValues is omitted, the server automatically populates it with the default filter values from the descriptor object.
     * - Title and Description are persisted in the dashboard body and overwrite the fields with the same names in Source.descriptor.metadata. CommitMessage similarly overwrites descriptor.commitMessage. To modify metadata later, call UpdateDashboard.
     * - Name must be unique within the current tenant. If Name is not provided, the server uses the generated DashboardId by default.
     * - Repeated calls using the same SourceUploadId are idempotent and return the same dashboard and initial version.
     * - Creation does not automatically publish the dashboard or execute queries. To publish the dashboard, first execute and automatically pin the required query results (ExecuteDashboardQueries(AutoPin=true) → poll GetDashboardExecution until Status=SUCCEEDED and AutoPinStatus=PINNED), and then call PublishDashboardVersion.
     *
     * @param request - CreateDashboardRequest
     *
     * @returns CreateDashboardResponse
     *
     * @param CreateDashboardRequest $request
     *
     * @return CreateDashboardResponse
     */
    public function createDashboard($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDashboardWithOptions($request, $runtime);
    }

    /**
     * Creates a temporary upload ticket for dashboard authoring source.
     *
     * @remarks
     * - If the dashboard authoring source is large or needs to be uploaded through Object Storage Service (OSS) as an intermediary, call this operation first to obtain an upload ticket (valid for 15 minutes). Then, use an HTTP POST request with multipart/form-data to upload the envelope JSON file according to the returned FormFields and UploadUrl. Finally, pass the UploadId to the SourceUploadId parameter of CreateDashboard or UpdateDashboard.
     * - The uploaded file content must be a UTF-8 encoded JSON object envelope: `{"source": {...}, "filterValues"?: {...}}`. The actual byte length must strictly match the SizeBytes value passed in the request (1 byte to 2 MiB).
     * - UploadUrl, FormFields, and UploadId contain temporary authorization credentials and can only be used by the current caller within the validity period. Keep them secure, do not log them, and do not disclose them to third parties.
     *
     * @param request - CreateDashboardSourceUploadRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDashboardSourceUploadResponse
     *
     * @param CreateDashboardSourceUploadRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return CreateDashboardSourceUploadResponse
     */
    public function createDashboardSourceUploadWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->endpoint) {
            @$body['Endpoint'] = $request->endpoint;
        }

        if (null !== $request->purpose) {
            @$body['Purpose'] = $request->purpose;
        }

        if (null !== $request->sizeBytes) {
            @$body['SizeBytes'] = $request->sizeBytes;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDashboardSourceUpload',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDashboardSourceUploadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a temporary upload ticket for dashboard authoring source.
     *
     * @remarks
     * - If the dashboard authoring source is large or needs to be uploaded through Object Storage Service (OSS) as an intermediary, call this operation first to obtain an upload ticket (valid for 15 minutes). Then, use an HTTP POST request with multipart/form-data to upload the envelope JSON file according to the returned FormFields and UploadUrl. Finally, pass the UploadId to the SourceUploadId parameter of CreateDashboard or UpdateDashboard.
     * - The uploaded file content must be a UTF-8 encoded JSON object envelope: `{"source": {...}, "filterValues"?: {...}}`. The actual byte length must strictly match the SizeBytes value passed in the request (1 byte to 2 MiB).
     * - UploadUrl, FormFields, and UploadId contain temporary authorization credentials and can only be used by the current caller within the validity period. Keep them secure, do not log them, and do not disclose them to third parties.
     *
     * @param request - CreateDashboardSourceUploadRequest
     *
     * @returns CreateDashboardSourceUploadResponse
     *
     * @param CreateDashboardSourceUploadRequest $request
     *
     * @return CreateDashboardSourceUploadResponse
     */
    public function createDashboardSourceUpload($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDashboardSourceUploadWithOptions($request, $runtime);
    }

    /**
     * Creates a skill.
     *
     * @remarks
     * - Creation rules:
     *   - `Name` must be unique within the current tenant and cannot be the same as an official skill.
     *   - `Description` and `Metadata` are required. `Metadata` must contain one and only one valid content source. Different sources cannot be mixed.
     *   - After the skill is created, you can modify it by calling `UpdateSkill`.
     * - Content sources:
     *   - `skillMd`: Directly enter the Markdown body. No YAML front matter is required. Use `Name` and `Description` for the name and description respectively.
     *   - `transitId`: Upload and confirm a ZIP file through Transit. The call sequence is as follows:
     *     1. Call `CreateTransitUploadPolicy` and pass in `FileShowName` to obtain `TransitId`, `FilePath`, and `PolicyInfo`.
     *     2. Use `PolicyInfo` and `FilePath` to upload the ZIP file to Object Storage Service (OSS).
     *     3. Call `ConfirmTransitUpload` and pass in `TransitId`. Proceed with creation only if `Confirmed=true` is returned.
     *     4. Call `CreateSkill` and pass the confirmed `TransitId` in `Metadata.transitId`.
     *   - `bundleUrl`: Pass in a public HTTPS ZIP direct link. The platform downloads and saves it as an artifact. The original URL is not saved or echoed.
     *
     * @param request - CreateSkillRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSkillResponse
     *
     * @param CreateSkillRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return CreateSkillResponse
     */
    public function createSkillWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['DisplayName'] = $request->displayName;
        }

        if (null !== $request->metadata) {
            @$body['Metadata'] = $request->metadata;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->visibility) {
            @$body['Visibility'] = $request->visibility;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSkill',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a skill.
     *
     * @remarks
     * - Creation rules:
     *   - `Name` must be unique within the current tenant and cannot be the same as an official skill.
     *   - `Description` and `Metadata` are required. `Metadata` must contain one and only one valid content source. Different sources cannot be mixed.
     *   - After the skill is created, you can modify it by calling `UpdateSkill`.
     * - Content sources:
     *   - `skillMd`: Directly enter the Markdown body. No YAML front matter is required. Use `Name` and `Description` for the name and description respectively.
     *   - `transitId`: Upload and confirm a ZIP file through Transit. The call sequence is as follows:
     *     1. Call `CreateTransitUploadPolicy` and pass in `FileShowName` to obtain `TransitId`, `FilePath`, and `PolicyInfo`.
     *     2. Use `PolicyInfo` and `FilePath` to upload the ZIP file to Object Storage Service (OSS).
     *     3. Call `ConfirmTransitUpload` and pass in `TransitId`. Proceed with creation only if `Confirmed=true` is returned.
     *     4. Call `CreateSkill` and pass the confirmed `TransitId` in `Metadata.transitId`.
     *   - `bundleUrl`: Pass in a public HTTPS ZIP direct link. The platform downloads and saves it as an artifact. The original URL is not saved or echoed.
     *
     * @param request - CreateSkillRequest
     *
     * @returns CreateSkillResponse
     *
     * @param CreateSkillRequest $request
     *
     * @return CreateSkillResponse
     */
    public function createSkill($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createSkillWithOptions($request, $runtime);
    }

    /**
     * Generates credentials for direct file upload. Callers can use the returned upload policy to upload files directly to object storage.
     *
     * @remarks
     * - The Network parameter can be set to public or internal to generate a public network or same-region internal network upload address, respectively. The default value is public.
     * - The maximum size of a single file is 50 MiB.
     * - PolicyInfo contains short-term upload authorization information and is only used for the current file upload. Do not log, permanently store, or forward it to other users.
     * - ExpireMs specifies the validity period of the upload policy and the transit record in milliseconds, not an absolute timestamp. The default and maximum values are both 604800000 (7 days), and the minimum value is 1000 (1 second). The validity period is rounded down to the nearest whole second. For example, 1500 milliseconds takes effect as 1 second.
     * - You can call GetTransitMeta to read ExpireAt and obtain the expiration time of the transit record. Confirming the upload and querying the record do not extend its validity period.
     *
     * @param request - CreateTransitUploadPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateTransitUploadPolicyResponse
     *
     * @param CreateTransitUploadPolicyRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateTransitUploadPolicyResponse
     */
    public function createTransitUploadPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->expireMs) {
            @$body['ExpireMs'] = $request->expireMs;
        }

        if (null !== $request->fileShowName) {
            @$body['FileShowName'] = $request->fileShowName;
        }

        if (null !== $request->network) {
            @$body['Network'] = $request->network;
        }

        if (null !== $request->pathPrefix) {
            @$body['PathPrefix'] = $request->pathPrefix;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateTransitUploadPolicy',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateTransitUploadPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Generates credentials for direct file upload. Callers can use the returned upload policy to upload files directly to object storage.
     *
     * @remarks
     * - The Network parameter can be set to public or internal to generate a public network or same-region internal network upload address, respectively. The default value is public.
     * - The maximum size of a single file is 50 MiB.
     * - PolicyInfo contains short-term upload authorization information and is only used for the current file upload. Do not log, permanently store, or forward it to other users.
     * - ExpireMs specifies the validity period of the upload policy and the transit record in milliseconds, not an absolute timestamp. The default and maximum values are both 604800000 (7 days), and the minimum value is 1000 (1 second). The validity period is rounded down to the nearest whole second. For example, 1500 milliseconds takes effect as 1 second.
     * - You can call GetTransitMeta to read ExpireAt and obtain the expiration time of the transit record. Confirming the upload and querying the record do not extend its validity period.
     *
     * @param request - CreateTransitUploadPolicyRequest
     *
     * @returns CreateTransitUploadPolicyResponse
     *
     * @param CreateTransitUploadPolicyRequest $request
     *
     * @return CreateTransitUploadPolicyResponse
     */
    public function createTransitUploadPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createTransitUploadPolicyWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified agent.
     *
     * @remarks
     * - Creators can delete the agents they created.
     * - After deletion, the agent can no longer be queried, updated, or run.
     *
     * @param request - DeleteAgentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAgentResponse
     *
     * @param DeleteAgentRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return DeleteAgentResponse
     */
    public function deleteAgentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAgent',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified agent.
     *
     * @remarks
     * - Creators can delete the agents they created.
     * - After deletion, the agent can no longer be queried, updated, or run.
     *
     * @param request - DeleteAgentRequest
     *
     * @returns DeleteAgentResponse
     *
     * @param DeleteAgentRequest $request
     *
     * @return DeleteAgentResponse
     */
    public function deleteAgent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAgentWithOptions($request, $runtime);
    }

    /**
     * Deletes an idle session that is no longer needed.
     *
     * @remarks
     * A session cannot be directly deleted while it is being executed or waiting for interaction. You must first call `CancelAgentSession` and continue reading the original response stream, or resume reading through `LoadAgentSession`. Delete the session only after confirming that the target turn has ended.
     * A successful deletion indicates that the session deletion operation is complete, but it does not mean that external operations that have already occurred are rolled back. Deleting a session does not delete the associated agent or assistant.
     *
     * @param tmpReq - DeleteAgentSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAgentSessionResponse
     *
     * @param DeleteAgentSessionRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteAgentSessionResponse
     */
    public function deleteAgentSessionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteAgentSessionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->params) {
            $request->paramsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->params, 'Params', 'json');
        }

        $body = [];
        if (null !== $request->id) {
            @$body['Id'] = $request->id;
        }

        if (null !== $request->jsonrpc) {
            @$body['Jsonrpc'] = $request->jsonrpc;
        }

        if (null !== $request->paramsShrink) {
            @$body['Params'] = $request->paramsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteAgentSession',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAgentSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an idle session that is no longer needed.
     *
     * @remarks
     * A session cannot be directly deleted while it is being executed or waiting for interaction. You must first call `CancelAgentSession` and continue reading the original response stream, or resume reading through `LoadAgentSession`. Delete the session only after confirming that the target turn has ended.
     * A successful deletion indicates that the session deletion operation is complete, but it does not mean that external operations that have already occurred are rolled back. Deleting a session does not delete the associated agent or assistant.
     *
     * @param request - DeleteAgentSessionRequest
     *
     * @returns DeleteAgentSessionResponse
     *
     * @param DeleteAgentSessionRequest $request
     *
     * @return DeleteAgentSessionResponse
     */
    public function deleteAgentSession($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAgentSessionWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified dashboard.
     *
     * @remarks
     * - Only the dashboard owner (`OWNER`) can delete the dashboard. Callers with `EDIT` or `READ` permissions, or those without permissions, receive a `403 Forbidden.Dashboard` error.
     * - After deletion, the dashboard and its versions can no longer be accessed or recovered through the API. The original URL name can be reused for new dashboards.
     * - Uses `ExpectedRevision` for optimistic concurrency control. If the dashboard has been modified by another request, a `409 Conflict.ResourceVersion` error is returned.
     *
     * @param request - DeleteDashboardRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDashboardResponse
     *
     * @param DeleteDashboardRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteDashboardResponse
     */
    public function deleteDashboardWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dashboardId) {
            @$body['DashboardId'] = $request->dashboardId;
        }

        if (null !== $request->expectedRevision) {
            @$body['ExpectedRevision'] = $request->expectedRevision;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteDashboard',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDashboardResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified dashboard.
     *
     * @remarks
     * - Only the dashboard owner (`OWNER`) can delete the dashboard. Callers with `EDIT` or `READ` permissions, or those without permissions, receive a `403 Forbidden.Dashboard` error.
     * - After deletion, the dashboard and its versions can no longer be accessed or recovered through the API. The original URL name can be reused for new dashboards.
     * - Uses `ExpectedRevision` for optimistic concurrency control. If the dashboard has been modified by another request, a `409 Conflict.ResourceVersion` error is returned.
     *
     * @param request - DeleteDashboardRequest
     *
     * @returns DeleteDashboardResponse
     *
     * @param DeleteDashboardRequest $request
     *
     * @return DeleteDashboardResponse
     */
    public function deleteDashboard($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDashboardWithOptions($request, $runtime);
    }

    /**
     * Deletes authorization data for a permission granularity.
     *
     * @remarks
     * - Deletes authorization data from the managed authorization table of a specified permission granularity. You can clear all authorization rows for specific users by specifying CustomerUserIds, or delete rows individually by specifying the exact composite key (CustomerUserId, Dimensions) in Rows.
     * - You must provide at least one of CustomerUserIds and Rows, and you can provide both. A single request supports up to 1,000 user IDs and 1,000 exact deletion rows.
     * - The delete operation is idempotent. If the records to be deleted do not exist, the operation returns a success response and the records are not counted in DeletedCount.
     * - If the optional parameter IntegrationId is provided, the server additionally verifies the ownership relationship between GranularityId and the permission integration.
     * ## Additional request parameter descriptions.
     * ### Rows[].Dimensions
     * | Name | Type | Description | Example |
     * | --- | --- | --- | --- |
     * | `<Dimension code>` | any | Required. The key must correspond one-to-one with Slots[].Key in the permission granularity definition, and the value must match the target authorization row. | `"East China"` |
     * ## Sample request
     * ```json
     * {
     *   "IntegrationId": "dpint_01j8example001",
     *   "GranularityId": "dpgran_01j8example001",
     *   "CustomerUserIds": [
     *     "emp_002"
     *   ],
     *   "Rows": [
     *     {
     *       "CustomerUserId": "emp_001",
     *       "Dimensions": {
     *         "region_code": "East China",
     *         "brand_id": 1001
     *       }
     *     }
     *   ]
     * }
     * ```
     * ## Sample success response
     * ```json
     * {
     *   "Success": true,
     *   "GranularityId": "dpgran_01j8example001",
     *   "DeletedCount": 2,
     *   "TotalCount": 23,
     *   "RequestId": "0A1B2C3D-4E5F-6789-ABCD-EF0123456789"
     * }
     * ```
     *
     * @param tmpReq - DeleteDataPermissionGranularityRowsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDataPermissionGranularityRowsResponse
     *
     * @param DeleteDataPermissionGranularityRowsRequest $tmpReq
     * @param RuntimeOptions                             $runtime
     *
     * @return DeleteDataPermissionGranularityRowsResponse
     */
    public function deleteDataPermissionGranularityRowsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteDataPermissionGranularityRowsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->customerUserIds) {
            $request->customerUserIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->customerUserIds, 'CustomerUserIds', 'json');
        }

        if (null !== $tmpReq->rows) {
            $request->rowsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->rows, 'Rows', 'json');
        }

        $body = [];
        if (null !== $request->customerUserIdsShrink) {
            @$body['CustomerUserIds'] = $request->customerUserIdsShrink;
        }

        if (null !== $request->granularityId) {
            @$body['GranularityId'] = $request->granularityId;
        }

        if (null !== $request->integrationId) {
            @$body['IntegrationId'] = $request->integrationId;
        }

        if (null !== $request->rowsShrink) {
            @$body['Rows'] = $request->rowsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteDataPermissionGranularityRows',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDataPermissionGranularityRowsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes authorization data for a permission granularity.
     *
     * @remarks
     * - Deletes authorization data from the managed authorization table of a specified permission granularity. You can clear all authorization rows for specific users by specifying CustomerUserIds, or delete rows individually by specifying the exact composite key (CustomerUserId, Dimensions) in Rows.
     * - You must provide at least one of CustomerUserIds and Rows, and you can provide both. A single request supports up to 1,000 user IDs and 1,000 exact deletion rows.
     * - The delete operation is idempotent. If the records to be deleted do not exist, the operation returns a success response and the records are not counted in DeletedCount.
     * - If the optional parameter IntegrationId is provided, the server additionally verifies the ownership relationship between GranularityId and the permission integration.
     * ## Additional request parameter descriptions.
     * ### Rows[].Dimensions
     * | Name | Type | Description | Example |
     * | --- | --- | --- | --- |
     * | `<Dimension code>` | any | Required. The key must correspond one-to-one with Slots[].Key in the permission granularity definition, and the value must match the target authorization row. | `"East China"` |
     * ## Sample request
     * ```json
     * {
     *   "IntegrationId": "dpint_01j8example001",
     *   "GranularityId": "dpgran_01j8example001",
     *   "CustomerUserIds": [
     *     "emp_002"
     *   ],
     *   "Rows": [
     *     {
     *       "CustomerUserId": "emp_001",
     *       "Dimensions": {
     *         "region_code": "East China",
     *         "brand_id": 1001
     *       }
     *     }
     *   ]
     * }
     * ```
     * ## Sample success response
     * ```json
     * {
     *   "Success": true,
     *   "GranularityId": "dpgran_01j8example001",
     *   "DeletedCount": 2,
     *   "TotalCount": 23,
     *   "RequestId": "0A1B2C3D-4E5F-6789-ABCD-EF0123456789"
     * }
     * ```
     *
     * @param request - DeleteDataPermissionGranularityRowsRequest
     *
     * @returns DeleteDataPermissionGranularityRowsResponse
     *
     * @param DeleteDataPermissionGranularityRowsRequest $request
     *
     * @return DeleteDataPermissionGranularityRowsResponse
     */
    public function deleteDataPermissionGranularityRows($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDataPermissionGranularityRowsWithOptions($request, $runtime);
    }

    /**
     * Soft-deletes a skill that the current caller has permission to modify.
     *
     * @remarks
     * - Deletion permissions:
     *   - You can delete only custom skills that you have permission to modify.
     *   - You must be the creator of the skill or the root account of the tenant that has permission to manage the tenant-level skill. Official skills cannot be deleted.
     * - Deletion results:
     *   - This operation performs a soft delete. After the skill is deleted, the `GetSkill` and `ListSkills` operations no longer return the skill, and you can create a new skill with the same name.
     *   - Recovery is not supported. You cannot delete a skill multiple times or delete a non-existent skill.
     *
     * @param request - DeleteSkillRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSkillResponse
     *
     * @param DeleteSkillRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return DeleteSkillResponse
     */
    public function deleteSkillWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteSkill',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Soft-deletes a skill that the current caller has permission to modify.
     *
     * @remarks
     * - Deletion permissions:
     *   - You can delete only custom skills that you have permission to modify.
     *   - You must be the creator of the skill or the root account of the tenant that has permission to manage the tenant-level skill. Official skills cannot be deleted.
     * - Deletion results:
     *   - This operation performs a soft delete. After the skill is deleted, the `GetSkill` and `ListSkills` operations no longer return the skill, and you can create a new skill with the same name.
     *   - Recovery is not supported. You cannot delete a skill multiple times or delete a non-existent skill.
     *
     * @param request - DeleteSkillRequest
     *
     * @returns DeleteSkillResponse
     *
     * @param DeleteSkillRequest $request
     *
     * @return DeleteSkillResponse
     */
    public function deleteSkill($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteSkillWithOptions($request, $runtime);
    }

    /**
     * Asynchronously triggers the execution of one or more queries for a specified version of a dashboard.
     *
     * @remarks
     * - Permissions:
     *   - Users with the OWNER or EDIT role can execute queries on any saved version and set AutoPin=true.
     *   - Users with the READ role can only trigger query execution on the PublishedVersion for real-time queries or filter switching. They are strictly prohibited from setting AutoPin=true and cannot reuse author results. This role is subject to per-user concurrency and per-minute rate limits. Exceeding these limits returns a 429 Throttling.Dashboard error.
     * - Write operations and AutoPin semantics (RAM authorization is required for write operations):
     *   - AutoPin=true indicates that after all queries in the current batch succeed, the results are automatically and atomically pinned to the target version without incrementing the Revision. It also confirms the current FilterValues as the default filter values for the version. If the target version is published, the data visible to readers is updated immediately. AutoPin=true is only allowed for the current latest version or the published version. Calls to other historical versions return a 409 Conflict.VersionNotPinnable error.
     *   - If AutoPin=true and FilterValues change, QueryIds must cover all queries affected by the changed filters. Otherwise, a 400 InvalidParameter error is returned during the submission phase.
     *   - ReuseSucceededResults=true only reuses valid, pinned results from the current version with identical inputs. It does not reuse unpinned executions. If a previous AutoPin=true operation failed to complete pinning due to a lost background callback, resubmission may re-execute the queries.
     *   - When AutoPin=true and all queries in the batch hit REUSED, the server synchronously completes pinning with a new batch and returns the original ExecutionId. Because the original execution belongs to the old batch, subsequent polling of GetDashboardExecution may show AutoPinStatus: "SUPERSEDED". In this case, call GetDashboard with IncludeContent=true to verify the version binding results.
     * - If QueryIds is omitted, all queries declared in the target version are executed. If QueryIds is provided, only the specified queries are executed. You can specify 1 to 50 unique query IDs.
     * - This operation asynchronously returns an execution receipt containing the ExecutionId. Poll GetDashboardExecution, which is strictly read-only and includes AutoPinStatus, until the status changes to SUCCEEDED. Then, call GetDashboardExecutionResult to read the data.
     *
     * @param tmpReq - ExecuteDashboardQueriesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExecuteDashboardQueriesResponse
     *
     * @param ExecuteDashboardQueriesRequest $tmpReq
     * @param RuntimeOptions                 $runtime
     *
     * @return ExecuteDashboardQueriesResponse
     */
    public function executeDashboardQueriesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ExecuteDashboardQueriesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->queryIds) {
            $request->queryIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->queryIds, 'QueryIds', 'json');
        }

        $body = [];
        if (null !== $request->autoPin) {
            @$body['AutoPin'] = $request->autoPin;
        }

        if (null !== $request->dashboardId) {
            @$body['DashboardId'] = $request->dashboardId;
        }

        if (null !== $request->dashboardVersion) {
            @$body['DashboardVersion'] = $request->dashboardVersion;
        }

        if (null !== $request->filterValues) {
            @$body['FilterValues'] = $request->filterValues;
        }

        if (null !== $request->queryIdsShrink) {
            @$body['QueryIds'] = $request->queryIdsShrink;
        }

        if (null !== $request->reuseSucceededResults) {
            @$body['ReuseSucceededResults'] = $request->reuseSucceededResults;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ExecuteDashboardQueries',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExecuteDashboardQueriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Asynchronously triggers the execution of one or more queries for a specified version of a dashboard.
     *
     * @remarks
     * - Permissions:
     *   - Users with the OWNER or EDIT role can execute queries on any saved version and set AutoPin=true.
     *   - Users with the READ role can only trigger query execution on the PublishedVersion for real-time queries or filter switching. They are strictly prohibited from setting AutoPin=true and cannot reuse author results. This role is subject to per-user concurrency and per-minute rate limits. Exceeding these limits returns a 429 Throttling.Dashboard error.
     * - Write operations and AutoPin semantics (RAM authorization is required for write operations):
     *   - AutoPin=true indicates that after all queries in the current batch succeed, the results are automatically and atomically pinned to the target version without incrementing the Revision. It also confirms the current FilterValues as the default filter values for the version. If the target version is published, the data visible to readers is updated immediately. AutoPin=true is only allowed for the current latest version or the published version. Calls to other historical versions return a 409 Conflict.VersionNotPinnable error.
     *   - If AutoPin=true and FilterValues change, QueryIds must cover all queries affected by the changed filters. Otherwise, a 400 InvalidParameter error is returned during the submission phase.
     *   - ReuseSucceededResults=true only reuses valid, pinned results from the current version with identical inputs. It does not reuse unpinned executions. If a previous AutoPin=true operation failed to complete pinning due to a lost background callback, resubmission may re-execute the queries.
     *   - When AutoPin=true and all queries in the batch hit REUSED, the server synchronously completes pinning with a new batch and returns the original ExecutionId. Because the original execution belongs to the old batch, subsequent polling of GetDashboardExecution may show AutoPinStatus: "SUPERSEDED". In this case, call GetDashboard with IncludeContent=true to verify the version binding results.
     * - If QueryIds is omitted, all queries declared in the target version are executed. If QueryIds is provided, only the specified queries are executed. You can specify 1 to 50 unique query IDs.
     * - This operation asynchronously returns an execution receipt containing the ExecutionId. Poll GetDashboardExecution, which is strictly read-only and includes AutoPinStatus, until the status changes to SUCCEEDED. Then, call GetDashboardExecutionResult to read the data.
     *
     * @param request - ExecuteDashboardQueriesRequest
     *
     * @returns ExecuteDashboardQueriesResponse
     *
     * @param ExecuteDashboardQueriesRequest $request
     *
     * @return ExecuteDashboardQueriesResponse
     */
    public function executeDashboardQueries($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->executeDashboardQueriesWithOptions($request, $runtime);
    }

    /**
     * Queries the agents visible to the current identity by name.
     *
     * @remarks
     * - You can retrieve agents created by yourself, agents visible within the current tenant, and official agents provided by the platform.
     *
     * @param request - GetAgentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAgentResponse
     *
     * @param GetAgentRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return GetAgentResponse
     */
    public function getAgentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAgent',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the agents visible to the current identity by name.
     *
     * @remarks
     * - You can retrieve agents created by yourself, agents visible within the current tenant, and official agents provided by the platform.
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

        return $this->getAgentWithOptions($request, $runtime);
    }

    /**
     * Queries session details such as the title, associated agent, and core timestamps based on the session ID.
     *
     * @remarks
     * For `Params.sessionId`, use the session ID returned by `CreateAgentSession` or `ListAgentSessions`. The business result is located in `JsonRpcResponse.result`, which is of type `any`. The fields within the object retain their actual casing.
     * This operation provides a session summary and does not return the complete message history, pending interactions, or the final state of real-time turns. For history and disconnection recovery, use `LoadAgentSession`. For approvals and Q&A, read from the streaming notifications of `PromptAgentSession` or `LoadAgentSession`.
     *
     * @param tmpReq - GetAgentSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAgentSessionResponse
     *
     * @param GetAgentSessionRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return GetAgentSessionResponse
     */
    public function getAgentSessionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetAgentSessionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->params) {
            $request->paramsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->params, 'Params', 'json');
        }

        $query = [];
        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->jsonrpc) {
            @$query['Jsonrpc'] = $request->jsonrpc;
        }

        if (null !== $request->paramsShrink) {
            @$query['Params'] = $request->paramsShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAgentSession',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAgentSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries session details such as the title, associated agent, and core timestamps based on the session ID.
     *
     * @remarks
     * For `Params.sessionId`, use the session ID returned by `CreateAgentSession` or `ListAgentSessions`. The business result is located in `JsonRpcResponse.result`, which is of type `any`. The fields within the object retain their actual casing.
     * This operation provides a session summary and does not return the complete message history, pending interactions, or the final state of real-time turns. For history and disconnection recovery, use `LoadAgentSession`. For approvals and Q&A, read from the streaming notifications of `PromptAgentSession` or `LoadAgentSession`.
     *
     * @param request - GetAgentSessionRequest
     *
     * @returns GetAgentSessionResponse
     *
     * @param GetAgentSessionRequest $request
     *
     * @return GetAgentSessionResponse
     */
    public function getAgentSession($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAgentSessionWithOptions($request, $runtime);
    }

    /**
     * Queries the model and thinking level configurations currently used by the session.
     *
     * @remarks
     * - Use the `sessionId` returned by CreateAgentSession to query the configurations. This operation does not send messages or replay session history.
     * - Read the current model from `JsonRpcResponse.result.modelId`. To modify it, call SetAgentSessionModel.
     * - The thinking level is an optional advanced configuration. The supported levels and current values are subject to the actual response of this operation, which may vary across different agents, models, and sessions.
     *
     * @param tmpReq - GetAgentSessionModelRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAgentSessionModelResponse
     *
     * @param GetAgentSessionModelRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return GetAgentSessionModelResponse
     */
    public function getAgentSessionModelWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetAgentSessionModelShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->params) {
            $request->paramsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->params, 'Params', 'json');
        }

        $query = [];
        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->jsonrpc) {
            @$query['Jsonrpc'] = $request->jsonrpc;
        }

        if (null !== $request->paramsShrink) {
            @$query['Params'] = $request->paramsShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAgentSessionModel',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAgentSessionModelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the model and thinking level configurations currently used by the session.
     *
     * @remarks
     * - Use the `sessionId` returned by CreateAgentSession to query the configurations. This operation does not send messages or replay session history.
     * - Read the current model from `JsonRpcResponse.result.modelId`. To modify it, call SetAgentSessionModel.
     * - The thinking level is an optional advanced configuration. The supported levels and current values are subject to the actual response of this operation, which may vary across different agents, models, and sessions.
     *
     * @param request - GetAgentSessionModelRequest
     *
     * @returns GetAgentSessionModelResponse
     *
     * @param GetAgentSessionModelRequest $request
     *
     * @return GetAgentSessionModelResponse
     */
    public function getAgentSessionModel($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAgentSessionModelWithOptions($request, $runtime);
    }

    /**
     * Retrieves the metadata or unified version content of a single dashboard.
     *
     * @remarks
     * - You can query by `DashboardId` or `Name` (mutually exclusive; do not specify both). If `IncludeContent` is not specified or is set to `false`, only the lightweight `Dashboard` metadata is returned.
     * - When `IncludeContent` is set to `true`, the response parameters are filtered based on the permissions of the caller:
     *   - All authorized roles (`READ`, `EDIT`, and `OWNER`) return the server-compiled secure runtime content `Content`, host configurations (`ViewMode`, `RefreshPolicy`, `RefreshIntervalSeconds`, `TimeZone`, `Filters`, `InsightSlots`, `HasUnpublishedChanges`, `PublishedVersion`, and `DataUpdateTime`), and the binding and pinned result references for each query.
     *   - Only the `EDIT` and `OWNER` roles return edit-mode fields (`Source`, `FilterValues`, `CommitMessage`, `ChangeOrigin`, `RestoredFromVersion`, `GmtCreate`, and `ConnectorId`, `Sql`, `Dialect`, and `ExecutionConfig` for each query). These fields are strictly excluded for the `READ` role, and `HasUnpublishedChanges` is always `false`.
     * - Callers with only `READ` permissions can only read `PublishedVersion`. A `403 Forbidden.Dashboard` error is returned for unpublished versions, unauthorized access, non-existent `Name` values, or when a non-published `DashboardVersion` is specified.
     * - Data reading loop: When `ViewMode` is `SNAPSHOT`, the system preferentially calls `GetDashboardExecutionResult` by using `Queries[].PinnedExecutionId` to read pinned data in pages. When `ViewMode` is `LIVE`, the reader switches filters, or the pinned results have expired, the system calls `ExecuteDashboardQueries` for asynchronous execution, polls `GetDashboardExecution` until the status is `SUCCEEDED`, and then calls `GetDashboardExecutionResult` to read the data.
     *
     * @param request - GetDashboardRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDashboardResponse
     *
     * @param GetDashboardRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return GetDashboardResponse
     */
    public function getDashboardWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dashboardId) {
            @$body['DashboardId'] = $request->dashboardId;
        }

        if (null !== $request->dashboardVersion) {
            @$body['DashboardVersion'] = $request->dashboardVersion;
        }

        if (null !== $request->includeContent) {
            @$body['IncludeContent'] = $request->includeContent;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetDashboard',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDashboardResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the metadata or unified version content of a single dashboard.
     *
     * @remarks
     * - You can query by `DashboardId` or `Name` (mutually exclusive; do not specify both). If `IncludeContent` is not specified or is set to `false`, only the lightweight `Dashboard` metadata is returned.
     * - When `IncludeContent` is set to `true`, the response parameters are filtered based on the permissions of the caller:
     *   - All authorized roles (`READ`, `EDIT`, and `OWNER`) return the server-compiled secure runtime content `Content`, host configurations (`ViewMode`, `RefreshPolicy`, `RefreshIntervalSeconds`, `TimeZone`, `Filters`, `InsightSlots`, `HasUnpublishedChanges`, `PublishedVersion`, and `DataUpdateTime`), and the binding and pinned result references for each query.
     *   - Only the `EDIT` and `OWNER` roles return edit-mode fields (`Source`, `FilterValues`, `CommitMessage`, `ChangeOrigin`, `RestoredFromVersion`, `GmtCreate`, and `ConnectorId`, `Sql`, `Dialect`, and `ExecutionConfig` for each query). These fields are strictly excluded for the `READ` role, and `HasUnpublishedChanges` is always `false`.
     * - Callers with only `READ` permissions can only read `PublishedVersion`. A `403 Forbidden.Dashboard` error is returned for unpublished versions, unauthorized access, non-existent `Name` values, or when a non-published `DashboardVersion` is specified.
     * - Data reading loop: When `ViewMode` is `SNAPSHOT`, the system preferentially calls `GetDashboardExecutionResult` by using `Queries[].PinnedExecutionId` to read pinned data in pages. When `ViewMode` is `LIVE`, the reader switches filters, or the pinned results have expired, the system calls `ExecuteDashboardQueries` for asynchronous execution, polls `GetDashboardExecution` until the status is `SUCCEEDED`, and then calls `GetDashboardExecutionResult` to read the data.
     *
     * @param request - GetDashboardRequest
     *
     * @returns GetDashboardResponse
     *
     * @param GetDashboardRequest $request
     *
     * @return GetDashboardResponse
     */
    public function getDashboard($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDashboardWithOptions($request, $runtime);
    }

    /**
     * Queries the latest status and diagnostic information of a single dashboard query execution.
     *
     * @remarks
     * - This is a strictly read-only API operation and does not trigger any write or retroactive pinning operations.
     * - Users with the `OWNER` or `EDIT` role can query the execution records of queries in the dashboard. Users with the `READ` role can only query the execution records that they initiated in the current `PublishedVersion`.
     * - `Status` state machine description:
     *   - Non-terminal states: `QUEUED` (queued) and `RUNNING` (executing or writing results). The caller can continue to poll.
     *   - Terminal states: `SUCCEEDED` (execution succeeded, and you can call `GetDashboardExecutionResult` to read the results), `FAILED` (execution failed, see `Error` for details), `CANCELLED` (canceled), and `EXPIRED` (the execution deadline `DeadlineAt` is exceeded, and you must call `ExecuteDashboardQueries` again).
     * - If the execution is initiated by `ExecuteDashboardQueries(AutoPin=true)`, the `AutoPinStatus` parameter is additionally returned. Valid values: `PENDING` (waiting for the entire batch to complete pinning), `PINNED` (the current batch is pinned), `SUPERSEDED` (overwritten by a newer batch), and `FAILED` (a failure or timeout occurred in the batch, or the pinning validation failed).
     * - The `Error` object is returned only when the execution reaches a non-success terminal state or fails. You can use `Error.Retryable` to determine whether a retry is recommended.
     *
     * @param request - GetDashboardExecutionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDashboardExecutionResponse
     *
     * @param GetDashboardExecutionRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetDashboardExecutionResponse
     */
    public function getDashboardExecutionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dashboardId) {
            @$body['DashboardId'] = $request->dashboardId;
        }

        if (null !== $request->executionId) {
            @$body['ExecutionId'] = $request->executionId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetDashboardExecution',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDashboardExecutionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the latest status and diagnostic information of a single dashboard query execution.
     *
     * @remarks
     * - This is a strictly read-only API operation and does not trigger any write or retroactive pinning operations.
     * - Users with the `OWNER` or `EDIT` role can query the execution records of queries in the dashboard. Users with the `READ` role can only query the execution records that they initiated in the current `PublishedVersion`.
     * - `Status` state machine description:
     *   - Non-terminal states: `QUEUED` (queued) and `RUNNING` (executing or writing results). The caller can continue to poll.
     *   - Terminal states: `SUCCEEDED` (execution succeeded, and you can call `GetDashboardExecutionResult` to read the results), `FAILED` (execution failed, see `Error` for details), `CANCELLED` (canceled), and `EXPIRED` (the execution deadline `DeadlineAt` is exceeded, and you must call `ExecuteDashboardQueries` again).
     * - If the execution is initiated by `ExecuteDashboardQueries(AutoPin=true)`, the `AutoPinStatus` parameter is additionally returned. Valid values: `PENDING` (waiting for the entire batch to complete pinning), `PINNED` (the current batch is pinned), `SUPERSEDED` (overwritten by a newer batch), and `FAILED` (a failure or timeout occurred in the batch, or the pinning validation failed).
     * - The `Error` object is returned only when the execution reaches a non-success terminal state or fails. You can use `Error.Retryable` to determine whether a retry is recommended.
     *
     * @param request - GetDashboardExecutionRequest
     *
     * @returns GetDashboardExecutionResponse
     *
     * @param GetDashboardExecutionRequest $request
     *
     * @return GetDashboardExecutionResponse
     */
    public function getDashboardExecution($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDashboardExecutionWithOptions($request, $runtime);
    }

    /**
     * Retrieves the paginated tabular result data of a dashboard query execution.
     *
     * @remarks
     * - Permission rules:
     *   - Callers with only `READ` permissions can read the execution results pinned to the current published version (`PinnedExecutionId`), as well as the real-time or filter-switching query results they initiated in the current published version. Querying other execution IDs returns `404 Execution.NotFound`.
     *   - Callers with `OWNER` or `EDIT` permissions can read published results and successful trial run results that are not yet pinned.
     * - Only execution results with the `SUCCEEDED` status are readable. If the execution is not finished, `409 Execution.NotFinished` is returned. If the result has expired, `409 Execution.ResultExpired` is returned.
     * - `Rows` is a JSON string of a two-dimensional array. The elements in each row correspond one-to-one with the column order in `Columns`. Cell types can be string, number, Boolean, or `null`. `DECIMAL` values are uniformly output as strings, and `DATETIME` values are uniformly output in ISO 8601 UTC format.
     * - Use `NextToken` (an opaque pagination token returned by the server) and `MaxResults` (1 to 500 rows per page, default 100) for pagination. Do not pass `NextToken` when querying the first page. `NextToken` is empty or not returned when there are no more rows.
     *
     * @param request - GetDashboardExecutionResultRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDashboardExecutionResultResponse
     *
     * @param GetDashboardExecutionResultRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return GetDashboardExecutionResultResponse
     */
    public function getDashboardExecutionResultWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dashboardId) {
            @$body['DashboardId'] = $request->dashboardId;
        }

        if (null !== $request->executionId) {
            @$body['ExecutionId'] = $request->executionId;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetDashboardExecutionResult',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDashboardExecutionResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the paginated tabular result data of a dashboard query execution.
     *
     * @remarks
     * - Permission rules:
     *   - Callers with only `READ` permissions can read the execution results pinned to the current published version (`PinnedExecutionId`), as well as the real-time or filter-switching query results they initiated in the current published version. Querying other execution IDs returns `404 Execution.NotFound`.
     *   - Callers with `OWNER` or `EDIT` permissions can read published results and successful trial run results that are not yet pinned.
     * - Only execution results with the `SUCCEEDED` status are readable. If the execution is not finished, `409 Execution.NotFinished` is returned. If the result has expired, `409 Execution.ResultExpired` is returned.
     * - `Rows` is a JSON string of a two-dimensional array. The elements in each row correspond one-to-one with the column order in `Columns`. Cell types can be string, number, Boolean, or `null`. `DECIMAL` values are uniformly output as strings, and `DATETIME` values are uniformly output in ISO 8601 UTC format.
     * - Use `NextToken` (an opaque pagination token returned by the server) and `MaxResults` (1 to 500 rows per page, default 100) for pagination. Do not pass `NextToken` when querying the first page. `NextToken` is empty or not returned when there are no more rows.
     *
     * @param request - GetDashboardExecutionResultRequest
     *
     * @returns GetDashboardExecutionResultResponse
     *
     * @param GetDashboardExecutionResultRequest $request
     *
     * @return GetDashboardExecutionResultResponse
     */
    public function getDashboardExecutionResult($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDashboardExecutionResultWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an operator task.
     *
     * @remarks
     * - Queries the details of a fully managed embodied operator node under the current tenant by TaskId, including the execute status, normalized freeze input, effective business parameters, progress counts, error message, and the customer-accessible result folder.
     * - Enforces strict tenant isolation: returns 404 ResourceNotFound if the node does not exist or does not belong to the current primary account.
     * - When OutputUri is explicitly specified for a single-video quality inspection node, the report is written to this folder with the file name <TaskId>.json. When querying node details, OutputUri returns the folder where the report is located. If no folder is specified or batch input is used, refer to the actual result folder returned. This field is not returned for nodes that use platform-managed storage.
     * - Signed query parameters and platform-managed paths in Input are desensitized or omitted. If VersionId is omitted when committing in DATASET_VERSION pattern, the actual freeze version identity during the acceptance phase is echoed here.
     * - Progress is returned only for embodied_precheck_mc after the logical detailed list is freeze and verified. It is omitted for other operators or when the checklist is not ready.
     * - ResultStatus and ResultErrorCode independently reflect the artifact archiving status and do not override the node execute status State and the node failed code ErrorCode. If Name is not specified during creation, TaskId is returned.
     *
     * @param request - GetEmbodiedOperatorTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEmbodiedOperatorTaskResponse
     *
     * @param GetEmbodiedOperatorTaskRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetEmbodiedOperatorTaskResponse
     */
    public function getEmbodiedOperatorTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetEmbodiedOperatorTask',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetEmbodiedOperatorTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an operator task.
     *
     * @remarks
     * - Queries the details of a fully managed embodied operator node under the current tenant by TaskId, including the execute status, normalized freeze input, effective business parameters, progress counts, error message, and the customer-accessible result folder.
     * - Enforces strict tenant isolation: returns 404 ResourceNotFound if the node does not exist or does not belong to the current primary account.
     * - When OutputUri is explicitly specified for a single-video quality inspection node, the report is written to this folder with the file name <TaskId>.json. When querying node details, OutputUri returns the folder where the report is located. If no folder is specified or batch input is used, refer to the actual result folder returned. This field is not returned for nodes that use platform-managed storage.
     * - Signed query parameters and platform-managed paths in Input are desensitized or omitted. If VersionId is omitted when committing in DATASET_VERSION pattern, the actual freeze version identity during the acceptance phase is echoed here.
     * - Progress is returned only for embodied_precheck_mc after the logical detailed list is freeze and verified. It is omitted for other operators or when the checklist is not ready.
     * - ResultStatus and ResultErrorCode independently reflect the artifact archiving status and do not override the node execute status State and the node failed code ErrorCode. If Name is not specified during creation, TaskId is returned.
     *
     * @param request - GetEmbodiedOperatorTaskRequest
     *
     * @returns GetEmbodiedOperatorTaskResponse
     *
     * @param GetEmbodiedOperatorTaskRequest $request
     *
     * @return GetEmbodiedOperatorTaskResponse
     */
    public function getEmbodiedOperatorTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getEmbodiedOperatorTaskWithOptions($request, $runtime);
    }

    /**
     * Queries the skills visible to the current caller by name.
     *
     * @remarks
     * - Query target:
     *   - Queries by `Name`. Querying by `SkillId` is not supported.
     *   - Preferentially returns the skill with the same name that is visible to the caller in the current tenant. If no visible record is found, queries the official skill with the same name.
     *   - Returns the current skill if `SkillVersion` is omitted. This parameter is omitted by default.
     * - Download URL:
     *   - `Network` supports `public` and `internal`. If omitted, no download URL is generated.
     *   - If the skill has an accessible artifact, returns a temporary `DownloadUrl` and the corresponding `DownloadUrlNetwork`.
     *   - If the artifact does not exist, is inaccessible, or the URL generation fails, the skill query can still succeed, but the download URL-related fields may not be returned.
     *   - The original `bundleUrl` used during creation is not saved and is not returned by this operation.
     *
     * @param request - GetSkillRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSkillResponse
     *
     * @param GetSkillRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return GetSkillResponse
     */
    public function getSkillWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->network) {
            @$query['Network'] = $request->network;
        }

        if (null !== $request->skillVersion) {
            @$query['SkillVersion'] = $request->skillVersion;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSkill',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the skills visible to the current caller by name.
     *
     * @remarks
     * - Query target:
     *   - Queries by `Name`. Querying by `SkillId` is not supported.
     *   - Preferentially returns the skill with the same name that is visible to the caller in the current tenant. If no visible record is found, queries the official skill with the same name.
     *   - Returns the current skill if `SkillVersion` is omitted. This parameter is omitted by default.
     * - Download URL:
     *   - `Network` supports `public` and `internal`. If omitted, no download URL is generated.
     *   - If the skill has an accessible artifact, returns a temporary `DownloadUrl` and the corresponding `DownloadUrlNetwork`.
     *   - If the artifact does not exist, is inaccessible, or the URL generation fails, the skill query can still succeed, but the download URL-related fields may not be returned.
     *   - The original `bundleUrl` used during creation is not saved and is not returned by this operation.
     *
     * @param request - GetSkillRequest
     *
     * @returns GetSkillResponse
     *
     * @param GetSkillRequest $request
     *
     * @return GetSkillResponse
     */
    public function getSkill($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getSkillWithOptions($request, $runtime);
    }

    /**
     * Queries the metadata of a transit file, such as the upload status, file size, and expiration time, and retrieves a temporary download URL on demand.
     *
     * @remarks
     * - Specify at least one of TransitId and FilePath. If both are provided, TransitId takes precedence.
     * - Use the TransitId returned by CreateTransitUploadPolicy. TransitId is a temporary capability identifier in the file upload process. Do not forward it to unrelated users.
     * - FilePath is the opaque object path returned by CreateTransitUploadPolicy. Callers must use it as is. Do not parse, modify, or concatenate it.
     * - When you query by FilePath, an error is returned if the record does not exist or is inaccessible to the current caller.
     * - ExpireMs specifies the validity period of the download URL in milliseconds. The default value is 900000, which indicates 15 minutes. The validity period is rounded down to the nearest second. For example, 1500 milliseconds takes effect as 1 second.
     * - ExpireAt is the expiration time of the transit record, not the expiration time of the download URL. Querying, generating a download URL, and confirming the upload do not extend the validity period of the record.
     *
     * @param request - GetTransitMetaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTransitMetaResponse
     *
     * @param GetTransitMetaRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetTransitMetaResponse
     */
    public function getTransitMetaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->expireMs) {
            @$query['ExpireMs'] = $request->expireMs;
        }

        if (null !== $request->filePath) {
            @$query['FilePath'] = $request->filePath;
        }

        if (null !== $request->network) {
            @$query['Network'] = $request->network;
        }

        if (null !== $request->transitId) {
            @$query['TransitId'] = $request->transitId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTransitMeta',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetTransitMetaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the metadata of a transit file, such as the upload status, file size, and expiration time, and retrieves a temporary download URL on demand.
     *
     * @remarks
     * - Specify at least one of TransitId and FilePath. If both are provided, TransitId takes precedence.
     * - Use the TransitId returned by CreateTransitUploadPolicy. TransitId is a temporary capability identifier in the file upload process. Do not forward it to unrelated users.
     * - FilePath is the opaque object path returned by CreateTransitUploadPolicy. Callers must use it as is. Do not parse, modify, or concatenate it.
     * - When you query by FilePath, an error is returned if the record does not exist or is inaccessible to the current caller.
     * - ExpireMs specifies the validity period of the download URL in milliseconds. The default value is 900000, which indicates 15 minutes. The validity period is rounded down to the nearest second. For example, 1500 milliseconds takes effect as 1 second.
     * - ExpireAt is the expiration time of the transit record, not the expiration time of the download URL. Querying, generating a download URL, and confirming the upload do not extend the validity period of the record.
     *
     * @param request - GetTransitMetaRequest
     *
     * @returns GetTransitMetaResponse
     *
     * @param GetTransitMetaRequest $request
     *
     * @return GetTransitMetaResponse
     */
    public function getTransitMeta($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getTransitMetaWithOptions($request, $runtime);
    }

    /**
     * Queries the global workflow configuration.
     *
     * @remarks
     * Queries the global workflow configuration for a tenant and region. The content is sensitive information. In addition to the permissions required for this operation, the ada:DownloadFile permission is also required.
     *
     * @param request - GetWorkflowGlobalEnvRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWorkflowGlobalEnvResponse
     *
     * @param GetWorkflowGlobalEnvRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GetWorkflowGlobalEnvResponse
     */
    public function getWorkflowGlobalEnvWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'GetWorkflowGlobalEnv',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetWorkflowGlobalEnvResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the global workflow configuration.
     *
     * @remarks
     * Queries the global workflow configuration for a tenant and region. The content is sensitive information. In addition to the permissions required for this operation, the ada:DownloadFile permission is also required.
     *
     * @param request - GetWorkflowGlobalEnvRequest
     *
     * @returns GetWorkflowGlobalEnvResponse
     *
     * @param GetWorkflowGlobalEnvRequest $request
     *
     * @return GetWorkflowGlobalEnvResponse
     */
    public function getWorkflowGlobalEnv($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getWorkflowGlobalEnvWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query for session summaries, which the caller can invoke to select or resume existing sessions.
     *
     * @remarks
     * You can filter sessions by agent name. Omit `Params.NextToken` for the first page. To continue querying, keep the filter conditions and page size unchanged, and pass the `JsonRpcResponse.Result.NextToken` returned from the previous page as is to `Params.NextToken`. Pagination ends when it is not returned or is empty.
     * The list returns session summaries such as session ID, title, and time, but does not provide the final state of turn execution. After selecting a session, you can use `GetAgentSession` to query details or `LoadAgentSession` to load history.
     * `Params` in the request, and `JsonRpcResponse` and `Result` in the response are explicit objects. The pagination field `MaxResults` is of the `integer<int32>` type, and `NextToken` is of the `string` type. `SessionList` retains the `any` type. For session summary fields, see the supplementary description.
     *
     * @param tmpReq - ListAgentSessionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAgentSessionsResponse
     *
     * @param ListAgentSessionsRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return ListAgentSessionsResponse
     */
    public function listAgentSessionsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListAgentSessionsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->params) {
            $request->paramsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->params, 'Params', 'json');
        }

        $body = [];
        if (null !== $request->id) {
            @$body['Id'] = $request->id;
        }

        if (null !== $request->jsonrpc) {
            @$body['Jsonrpc'] = $request->jsonrpc;
        }

        if (null !== $request->paramsShrink) {
            @$body['Params'] = $request->paramsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListAgentSessions',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAgentSessionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query for session summaries, which the caller can invoke to select or resume existing sessions.
     *
     * @remarks
     * You can filter sessions by agent name. Omit `Params.NextToken` for the first page. To continue querying, keep the filter conditions and page size unchanged, and pass the `JsonRpcResponse.Result.NextToken` returned from the previous page as is to `Params.NextToken`. Pagination ends when it is not returned or is empty.
     * The list returns session summaries such as session ID, title, and time, but does not provide the final state of turn execution. After selecting a session, you can use `GetAgentSession` to query details or `LoadAgentSession` to load history.
     * `Params` in the request, and `JsonRpcResponse` and `Result` in the response are explicit objects. The pagination field `MaxResults` is of the `integer<int32>` type, and `NextToken` is of the `string` type. `SessionList` retains the `any` type. For session summary fields, see the supplementary description.
     *
     * @param request - ListAgentSessionsRequest
     *
     * @returns ListAgentSessionsResponse
     *
     * @param ListAgentSessionsRequest $request
     *
     * @return ListAgentSessionsResponse
     */
    public function listAgentSessions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAgentSessionsWithOptions($request, $runtime);
    }

    /**
     * Performs a paged query for agents visible to the current identity by using paging.
     *
     * @remarks
     * - By default, returns official agents provided by the platform and tenant agents visible to the current identity.
     * - If `Scope=SYSTEM`, only official agents are queried. If `Scope=CUSTOM`, only custom agents are queried.
     * - Supports both cursor-based pagination and page number-based pagination. When using cursor-based pagination, pass the `NextToken` value exactly as returned in the next request, and keep the calling identity, filter conditions, and `MaxResults` unchanged.
     *
     * @param request - ListAgentsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAgentsResponse
     *
     * @param ListAgentsRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return ListAgentsResponse
     */
    public function listAgentsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->creatorId) {
            @$query['CreatorId'] = $request->creatorId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->q) {
            @$query['Q'] = $request->q;
        }

        if (null !== $request->requiredRuntime) {
            @$query['RequiredRuntime'] = $request->requiredRuntime;
        }

        if (null !== $request->scope) {
            @$query['Scope'] = $request->scope;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->visibility) {
            @$query['Visibility'] = $request->visibility;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAgents',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAgentsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query for agents visible to the current identity by using paging.
     *
     * @remarks
     * - By default, returns official agents provided by the platform and tenant agents visible to the current identity.
     * - If `Scope=SYSTEM`, only official agents are queried. If `Scope=CUSTOM`, only custom agents are queried.
     * - Supports both cursor-based pagination and page number-based pagination. When using cursor-based pagination, pass the `NextToken` value exactly as returned in the next request, and keep the calling identity, filter conditions, and `MaxResults` unchanged.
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

        return $this->listAgentsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of historical versions of a dashboard by using paging.
     *
     * @remarks
     * - Only callers with `OWNER` or `EDIT` permissions can query the version history. Callers with `READ` or no permissions will receive a `403 Forbidden.Dashboard` error.
     * - Versions are returned in descending order of version number, with the latest version first.
     * - Cursor-based pagination is used. If the response returns a non-empty `NextToken`, use it as the `NextToken` for the next request to retrieve more results. If no more results are available, `NextToken` is empty or not returned.
     *
     * @param request - ListDashboardVersionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDashboardVersionsResponse
     *
     * @param ListDashboardVersionsRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListDashboardVersionsResponse
     */
    public function listDashboardVersionsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dashboardId) {
            @$body['DashboardId'] = $request->dashboardId;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListDashboardVersions',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDashboardVersionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of historical versions of a dashboard by using paging.
     *
     * @remarks
     * - Only callers with `OWNER` or `EDIT` permissions can query the version history. Callers with `READ` or no permissions will receive a `403 Forbidden.Dashboard` error.
     * - Versions are returned in descending order of version number, with the latest version first.
     * - Cursor-based pagination is used. If the response returns a non-empty `NextToken`, use it as the `NextToken` for the next request to retrieve more results. If no more results are available, `NextToken` is empty or not returned.
     *
     * @param request - ListDashboardVersionsRequest
     *
     * @returns ListDashboardVersionsResponse
     *
     * @param ListDashboardVersionsRequest $request
     *
     * @return ListDashboardVersionsResponse
     */
    public function listDashboardVersions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDashboardVersionsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of dashboards accessible to the current caller by using paging.
     *
     * @remarks
     * - Returns only dashboards that the current caller has permissions to access: dashboards with `OWNER` or `EDIT` permissions are visible, while dashboards with only `READ` permission are visible only if at least one version has been published.
     * - Supports exact match by `Name`, substring match by `Keyword` on the display title (or URL name if no title is set), and sorting by update time or creation time.
     * - Uses cursor-based pagination: when the response returns a non-empty `NextToken`, pass it as the `NextToken` in the next request to fetch the next page. When there are no more results, `NextToken` is empty or not returned.
     *
     * @param request - ListDashboardsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDashboardsResponse
     *
     * @param ListDashboardsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ListDashboardsResponse
     */
    public function listDashboardsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->keyword) {
            @$body['Keyword'] = $request->keyword;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->sortBy) {
            @$body['SortBy'] = $request->sortBy;
        }

        if (null !== $request->sortOrder) {
            @$body['SortOrder'] = $request->sortOrder;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListDashboards',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDashboardsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of dashboards accessible to the current caller by using paging.
     *
     * @remarks
     * - Returns only dashboards that the current caller has permissions to access: dashboards with `OWNER` or `EDIT` permissions are visible, while dashboards with only `READ` permission are visible only if at least one version has been published.
     * - Supports exact match by `Name`, substring match by `Keyword` on the display title (or URL name if no title is set), and sorting by update time or creation time.
     * - Uses cursor-based pagination: when the response returns a non-empty `NextToken`, pass it as the `NextToken` in the next request to fetch the next page. When there are no more results, `NextToken` is empty or not returned.
     *
     * @param request - ListDashboardsRequest
     *
     * @returns ListDashboardsResponse
     *
     * @param ListDashboardsRequest $request
     *
     * @return ListDashboardsResponse
     */
    public function listDashboards($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDashboardsWithOptions($request, $runtime);
    }

    /**
     * Queries the employee business identity mapping list.
     *
     * @remarks
     * - Performs a paged query to retrieve the mapping records and statistical summary of members (including platform users and RAM roles) and business system user IDs under a specified data source permission integration.
     * - You must specify either IntegrationId or ConnectorId in the request. If UserSourceId is omitted, the default business identity system of the current database is queried.
     * - Supports combined filtering by organization group (GroupId), attach status (MappingStatus), and keyword (Keyword). The results also expose the associated employee ID (EmployeeId) and corporate mailbox (Email) of the members through synchronization to facilitate automated reconciliation.
     * - When paging, pass the NextToken returned from the previous page and keep the other filter conditions unchanged. An empty character string for the returned NextToken indicates the last page.
     * ## Request example
     * ```json
     * {
     *   "IntegrationId": "dpint_01j8example001",
     *   "UserSourceId": "dpus_01j8example001",
     *   "MappingStatus": "mapped",
     *   "MaxResults": 20
     * }
     * ```
     * ## Successful response example
     * ```json
     * {
     *   "Items": [
     *     {
     *       "PrincipalType": "User",
     *       "PrincipalId": "ada-1000000000000001",
     *       "DisplayName": "Zhang San",
     *       "EmployeeId": "084102",
     *       "Email": "zhangsan@example.com",
     *       "DepartmentNames": [
     *         "East China Sales Department",
     *         "Retail Operations Group"
     *       ],
     *       "EngineUser": "ada_u_01j8example001",
     *       "UserSourceId": "dpus_01j8example001",
     *       "CustomerUserId": "emp_001",
     *       "UserSourceBindings": [
     *         {
     *           "UserSourceId": "dpus_01j8example001",
     *           "UserSourceName": "Retail ERP Account System",
     *           "CustomerUserId": "emp_001",
     *           "Revision": 3
     *         }
     *       ],
     *       "AuthorizedTableCount": 5,
     *       "Revision": 3
     *     }
     *   ],
     *   "Summary": {
     *     "TotalCount": 120,
     *     "MappedCount": 98,
     *     "UnmappedCount": 22
     *   },
     *   "MaxResults": 20,
     *   "NextToken": "",
     *   "RequestId": "0A1B2C3D-4E5F-6789-ABCD-EF0123456789"
     * }
     * ```
     *
     * @param request - ListDataPermissionCustomerIdentitiesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataPermissionCustomerIdentitiesResponse
     *
     * @param ListDataPermissionCustomerIdentitiesRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return ListDataPermissionCustomerIdentitiesResponse
     */
    public function listDataPermissionCustomerIdentitiesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->connectorId) {
            @$query['ConnectorId'] = $request->connectorId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->integrationId) {
            @$query['IntegrationId'] = $request->integrationId;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->mappingStatus) {
            @$query['MappingStatus'] = $request->mappingStatus;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->userSourceId) {
            @$query['UserSourceId'] = $request->userSourceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDataPermissionCustomerIdentities',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataPermissionCustomerIdentitiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the employee business identity mapping list.
     *
     * @remarks
     * - Performs a paged query to retrieve the mapping records and statistical summary of members (including platform users and RAM roles) and business system user IDs under a specified data source permission integration.
     * - You must specify either IntegrationId or ConnectorId in the request. If UserSourceId is omitted, the default business identity system of the current database is queried.
     * - Supports combined filtering by organization group (GroupId), attach status (MappingStatus), and keyword (Keyword). The results also expose the associated employee ID (EmployeeId) and corporate mailbox (Email) of the members through synchronization to facilitate automated reconciliation.
     * - When paging, pass the NextToken returned from the previous page and keep the other filter conditions unchanged. An empty character string for the returned NextToken indicates the last page.
     * ## Request example
     * ```json
     * {
     *   "IntegrationId": "dpint_01j8example001",
     *   "UserSourceId": "dpus_01j8example001",
     *   "MappingStatus": "mapped",
     *   "MaxResults": 20
     * }
     * ```
     * ## Successful response example
     * ```json
     * {
     *   "Items": [
     *     {
     *       "PrincipalType": "User",
     *       "PrincipalId": "ada-1000000000000001",
     *       "DisplayName": "Zhang San",
     *       "EmployeeId": "084102",
     *       "Email": "zhangsan@example.com",
     *       "DepartmentNames": [
     *         "East China Sales Department",
     *         "Retail Operations Group"
     *       ],
     *       "EngineUser": "ada_u_01j8example001",
     *       "UserSourceId": "dpus_01j8example001",
     *       "CustomerUserId": "emp_001",
     *       "UserSourceBindings": [
     *         {
     *           "UserSourceId": "dpus_01j8example001",
     *           "UserSourceName": "Retail ERP Account System",
     *           "CustomerUserId": "emp_001",
     *           "Revision": 3
     *         }
     *       ],
     *       "AuthorizedTableCount": 5,
     *       "Revision": 3
     *     }
     *   ],
     *   "Summary": {
     *     "TotalCount": 120,
     *     "MappedCount": 98,
     *     "UnmappedCount": 22
     *   },
     *   "MaxResults": 20,
     *   "NextToken": "",
     *   "RequestId": "0A1B2C3D-4E5F-6789-ABCD-EF0123456789"
     * }
     * ```
     *
     * @param request - ListDataPermissionCustomerIdentitiesRequest
     *
     * @returns ListDataPermissionCustomerIdentitiesResponse
     *
     * @param ListDataPermissionCustomerIdentitiesRequest $request
     *
     * @return ListDataPermissionCustomerIdentitiesResponse
     */
    public function listDataPermissionCustomerIdentities($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataPermissionCustomerIdentitiesWithOptions($request, $runtime);
    }

    /**
     * Queries the authorization data list for a permission granularity.
     *
     * @remarks
     * - Performs a paged query to retrieve the authorization data details for a specified permission granularity in the managed authorization table of the destination database, and returns the permission dimension definitions (`Slots`), managed table name (`ManagedTableName`), and total row count (`TotalCount`) for the granularity.
     * - Supports exact filtering by `CustomerUserId` or fuzzy search by `Keyword` across business system user IDs, dimension values, and remarks.
     * - When paginating, pass the `NextToken` returned from the previous page and keep the filter conditions unchanged. An empty string for `NextToken` indicates that the last page is reached.
     * ## Additional response parameter descriptions
     * ### `Rows[].Dimensions`
     * | Name | Type | Description | Example |
     * | --- | --- | --- | --- |
     * | `<Dimension code>` | any | The key corresponds one-to-one with `Slots[].Key` of the current granularity. The value is text (`DataType=text`, which can be `*` when `AllowWildcard=true` is enabled) or a 64-bit integer (`DataType=bigint`). | `"East China"` |
     * ## Request example
     * ```json
     * {
     *   "GranularityId": "dpgran_01j8example001",
     *   "CustomerUserId": "emp_001",
     *   "MaxResults": 20
     * }
     * ```
     * ## Sample success response
     * ```json
     * {
     *   "GranularityId": "dpgran_01j8example001",
     *   "ManagedTableName": "ada_security.perm_dpgran_01j8example001",
     *   "Slots": [
     *     {
     *       "Key": "region_code",
     *       "Label": "Sales region",
     *       "DataType": "text",
     *       "AllowWildcard": true
     *     },
     *     {
     *       "Key": "brand_id",
     *       "Label": "Brand ID",
     *       "DataType": "bigint",
     *       "AllowWildcard": false
     *     }
     *   ],
     *   "Rows": [
     *     {
     *       "CustomerUserId": "emp_001",
     *       "MatchedPrincipals": [
     *         {
     *           "PrincipalType": "User",
     *           "PrincipalId": "ada-1000000000000001",
     *           "DisplayName": "Zhang San"
     *         }
     *       ],
     *       "Dimensions": {
     *         "region_code": "East China",
     *         "brand_id": 1001
     *       },
     *       "Remark": "Store authorization for the East China region",
     *       "LastRequestId": "0A1B2C3D-4E5F-6789-ABCD-EF0123456789",
     *       "UpdatedAtMs": 1788332400000
     *     }
     *   ],
     *   "TotalCount": 1,
     *   "MaxResults": 20,
     *   "NextToken": "",
     *   "RequestId": "0A1B2C3D-4E5F-6789-ABCD-EF0123456789"
     * }
     * ```
     *
     * @param request - ListDataPermissionGranularityRowsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataPermissionGranularityRowsResponse
     *
     * @param ListDataPermissionGranularityRowsRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return ListDataPermissionGranularityRowsResponse
     */
    public function listDataPermissionGranularityRowsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customerUserId) {
            @$query['CustomerUserId'] = $request->customerUserId;
        }

        if (null !== $request->granularityId) {
            @$query['GranularityId'] = $request->granularityId;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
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
            'action' => 'ListDataPermissionGranularityRows',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataPermissionGranularityRowsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the authorization data list for a permission granularity.
     *
     * @remarks
     * - Performs a paged query to retrieve the authorization data details for a specified permission granularity in the managed authorization table of the destination database, and returns the permission dimension definitions (`Slots`), managed table name (`ManagedTableName`), and total row count (`TotalCount`) for the granularity.
     * - Supports exact filtering by `CustomerUserId` or fuzzy search by `Keyword` across business system user IDs, dimension values, and remarks.
     * - When paginating, pass the `NextToken` returned from the previous page and keep the filter conditions unchanged. An empty string for `NextToken` indicates that the last page is reached.
     * ## Additional response parameter descriptions
     * ### `Rows[].Dimensions`
     * | Name | Type | Description | Example |
     * | --- | --- | --- | --- |
     * | `<Dimension code>` | any | The key corresponds one-to-one with `Slots[].Key` of the current granularity. The value is text (`DataType=text`, which can be `*` when `AllowWildcard=true` is enabled) or a 64-bit integer (`DataType=bigint`). | `"East China"` |
     * ## Request example
     * ```json
     * {
     *   "GranularityId": "dpgran_01j8example001",
     *   "CustomerUserId": "emp_001",
     *   "MaxResults": 20
     * }
     * ```
     * ## Sample success response
     * ```json
     * {
     *   "GranularityId": "dpgran_01j8example001",
     *   "ManagedTableName": "ada_security.perm_dpgran_01j8example001",
     *   "Slots": [
     *     {
     *       "Key": "region_code",
     *       "Label": "Sales region",
     *       "DataType": "text",
     *       "AllowWildcard": true
     *     },
     *     {
     *       "Key": "brand_id",
     *       "Label": "Brand ID",
     *       "DataType": "bigint",
     *       "AllowWildcard": false
     *     }
     *   ],
     *   "Rows": [
     *     {
     *       "CustomerUserId": "emp_001",
     *       "MatchedPrincipals": [
     *         {
     *           "PrincipalType": "User",
     *           "PrincipalId": "ada-1000000000000001",
     *           "DisplayName": "Zhang San"
     *         }
     *       ],
     *       "Dimensions": {
     *         "region_code": "East China",
     *         "brand_id": 1001
     *       },
     *       "Remark": "Store authorization for the East China region",
     *       "LastRequestId": "0A1B2C3D-4E5F-6789-ABCD-EF0123456789",
     *       "UpdatedAtMs": 1788332400000
     *     }
     *   ],
     *   "TotalCount": 1,
     *   "MaxResults": 20,
     *   "NextToken": "",
     *   "RequestId": "0A1B2C3D-4E5F-6789-ABCD-EF0123456789"
     * }
     * ```
     *
     * @param request - ListDataPermissionGranularityRowsRequest
     *
     * @returns ListDataPermissionGranularityRowsResponse
     *
     * @param ListDataPermissionGranularityRowsRequest $request
     *
     * @return ListDataPermissionGranularityRowsResponse
     */
    public function listDataPermissionGranularityRows($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataPermissionGranularityRowsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of operator tasks.
     *
     * @remarks
     * - Performs a paged query for the summary of embodied operator nodes under the current tenant. The results are sorted in descending order by acceptance time.
     * - Supports combined filtering by `OperatorId`, `Keyword`, and `Statuses`. All filters are applied before paging. Omit the corresponding parameters if filtering is not required.
     * - The `NextToken` is attached to the current invoke operation and the set of filter conditions. You can adjust `MaxResults` when fetching the next page, but changing any filter condition invalidates the original token and returns a `400 InvalidNextToken` error.
     * - The default value of `MaxResults` is `20`. If you pass `0`, the default value is used. If you pass a value greater than `100`, it is processed as `100`.
     * - If undeclared or duplicate query parameters are passed, a `400 InvalidParameter` error is returned.
     *
     * @param request - ListEmbodiedOperatorTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEmbodiedOperatorTasksResponse
     *
     * @param ListEmbodiedOperatorTasksRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ListEmbodiedOperatorTasksResponse
     */
    public function listEmbodiedOperatorTasksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->operatorId) {
            @$query['OperatorId'] = $request->operatorId;
        }

        if (null !== $request->statuses) {
            @$query['Statuses'] = $request->statuses;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEmbodiedOperatorTasks',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListEmbodiedOperatorTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of operator tasks.
     *
     * @remarks
     * - Performs a paged query for the summary of embodied operator nodes under the current tenant. The results are sorted in descending order by acceptance time.
     * - Supports combined filtering by `OperatorId`, `Keyword`, and `Statuses`. All filters are applied before paging. Omit the corresponding parameters if filtering is not required.
     * - The `NextToken` is attached to the current invoke operation and the set of filter conditions. You can adjust `MaxResults` when fetching the next page, but changing any filter condition invalidates the original token and returns a `400 InvalidNextToken` error.
     * - The default value of `MaxResults` is `20`. If you pass `0`, the default value is used. If you pass a value greater than `100`, it is processed as `100`.
     * - If undeclared or duplicate query parameters are passed, a `400 InvalidParameter` error is returned.
     *
     * @param request - ListEmbodiedOperatorTasksRequest
     *
     * @returns ListEmbodiedOperatorTasksResponse
     *
     * @param ListEmbodiedOperatorTasksRequest $request
     *
     * @return ListEmbodiedOperatorTasksResponse
     */
    public function listEmbodiedOperatorTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listEmbodiedOperatorTasksWithOptions($request, $runtime);
    }

    /**
     * Queries the text models visible to the current caller for selection when setting a session model.
     *
     * @remarks
     * - For text sessions, pass `ModelType=text` and use `MaxResults` and `NextToken` for paging. Obtain the model identifier from `Models[].Id` and pass it as `Params.modelId` to SetAgentSessionModel.
     * - Visibility in the model catalog does not mean the target session supports the model. After setting the model, refer to the return value of SetAgentSessionModel or the query result of GetAgentSessionModel.
     * - `ThinkingLevels` and `ThinkingLevel` are used for optional thinking level configurations and do not affect the integration flow for selecting a model only.
     *
     * @param request - ListModelsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListModelsResponse
     *
     * @param ListModelsRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return ListModelsResponse
     */
    public function listModelsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->modelType) {
            @$query['ModelType'] = $request->modelType;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListModels',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListModelsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the text models visible to the current caller for selection when setting a session model.
     *
     * @remarks
     * - For text sessions, pass `ModelType=text` and use `MaxResults` and `NextToken` for paging. Obtain the model identifier from `Models[].Id` and pass it as `Params.modelId` to SetAgentSessionModel.
     * - Visibility in the model catalog does not mean the target session supports the model. After setting the model, refer to the return value of SetAgentSessionModel or the query result of GetAgentSessionModel.
     * - `ThinkingLevels` and `ThinkingLevel` are used for optional thinking level configurations and do not affect the integration flow for selecting a model only.
     *
     * @param request - ListModelsRequest
     *
     * @returns ListModelsResponse
     *
     * @param ListModelsRequest $request
     *
     * @return ListModelsResponse
     */
    public function listModels($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listModelsWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query for skills visible to the current invoker.
     *
     * @remarks
     * - Query and filter:
     *     - `Scope=SYSTEM` queries only official skills, and `Scope=CUSTOM` queries only custom skills. If omitted, both are queried.
     *     - Custom skills with `user` visibility are visible only to the creator, while skills with `tenant` visibility are visible to the current tenant.
     *     - Supports filtering by `CreatorId`, `Q`, and `Visibility`. `Q` performs a fuzzy match on the skill name or description.
     *     - Results are sorted by update time in descending order by default.
     * - Pagination:
     *     - Cursor-based pagination uses `MaxResults` and `NextToken`. Do not pass `NextToken` for the first query. For subsequent pages, use the token from the previous response. When using `NextToken` for subsequent pages, `CreatorId`, `Q`, `Visibility`, `Scope`, and `MaxResults` must remain the same as the previous page. If you modify the query conditions, you must restart the query from the first page.
     *     - Page number-based pagination uses `PageNumber` and `PageSize`. If `MaxResults` is explicitly passed, cursor-based pagination takes precedence. If `NextToken` is passed, `PageNumber` is ignored.
     * - Returned content:
     *     - This operation returns only skill summaries and does not generate bundle download URLs. To obtain a download URL, call `GetSkill` and specify `Network`.
     *
     * @param request - ListSkillsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSkillsResponse
     *
     * @param ListSkillsRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return ListSkillsResponse
     */
    public function listSkillsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->creatorId) {
            @$query['CreatorId'] = $request->creatorId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->q) {
            @$query['Q'] = $request->q;
        }

        if (null !== $request->scope) {
            @$query['Scope'] = $request->scope;
        }

        if (null !== $request->visibility) {
            @$query['Visibility'] = $request->visibility;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSkills',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListSkillsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query for skills visible to the current invoker.
     *
     * @remarks
     * - Query and filter:
     *     - `Scope=SYSTEM` queries only official skills, and `Scope=CUSTOM` queries only custom skills. If omitted, both are queried.
     *     - Custom skills with `user` visibility are visible only to the creator, while skills with `tenant` visibility are visible to the current tenant.
     *     - Supports filtering by `CreatorId`, `Q`, and `Visibility`. `Q` performs a fuzzy match on the skill name or description.
     *     - Results are sorted by update time in descending order by default.
     * - Pagination:
     *     - Cursor-based pagination uses `MaxResults` and `NextToken`. Do not pass `NextToken` for the first query. For subsequent pages, use the token from the previous response. When using `NextToken` for subsequent pages, `CreatorId`, `Q`, `Visibility`, `Scope`, and `MaxResults` must remain the same as the previous page. If you modify the query conditions, you must restart the query from the first page.
     *     - Page number-based pagination uses `PageNumber` and `PageSize`. If `MaxResults` is explicitly passed, cursor-based pagination takes precedence. If `NextToken` is passed, `PageNumber` is ignored.
     * - Returned content:
     *     - This operation returns only skill summaries and does not generate bundle download URLs. To obtain a download URL, call `GetSkill` and specify `Network`.
     *
     * @param request - ListSkillsRequest
     *
     * @returns ListSkillsResponse
     *
     * @param ListSkillsRequest $request
     *
     * @return ListSkillsResponse
     */
    public function listSkills($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listSkillsWithOptions($request, $runtime);
    }

    /**
     * Loads session history, receives subsequent output, or resumes Server-Sent Events (SSE) from a saved read position.
     *
     * @remarks
     * - A standard load requires only the session ID. It returns the configuration, history, and output to be continuously received. The response is SSE, not a standard JSON message list.
     * - When resuming from a disconnection, pass back the actually received cursor, event epoch, and turn ID. History and increments may be returned simultaneously. Existing pages should be rebuilt or deduplicated based on the confirmed cursor. Do not directly append all returned data.
     * - During the load process, you may receive pending approvals or questions again. Use the interaction notification that is still valid for this session to call ReplyAgentSession.
     * - For an idle session, `stopReason=end_turn` may only indicate the end of the current load. It cannot be used to determine the success of a previously interrupted turn. You must associate it with the actual desired state of the target turn. If it cannot be determined, keep the result for verification.
     *
     * @param tmpReq - LoadAgentSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns LoadAgentSessionResponse
     *
     * @param LoadAgentSessionRequest $tmpReq
     * @param RuntimeOptions          $runtime
     *
     * @return LoadAgentSessionResponse
     */
    public function loadAgentSessionWithSSE($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new LoadAgentSessionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->params) {
            $request->paramsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->params, 'Params', 'json');
        }

        $body = [];
        if (null !== $request->id) {
            @$body['Id'] = $request->id;
        }

        if (null !== $request->jsonrpc) {
            @$body['Jsonrpc'] = $request->jsonrpc;
        }

        if (null !== $request->paramsShrink) {
            @$body['Params'] = $request->paramsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'LoadAgentSession',
            'version' => '2026-07-01',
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

                yield LoadAgentSessionResponse::fromMap([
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
     * Loads session history, receives subsequent output, or resumes Server-Sent Events (SSE) from a saved read position.
     *
     * @remarks
     * - A standard load requires only the session ID. It returns the configuration, history, and output to be continuously received. The response is SSE, not a standard JSON message list.
     * - When resuming from a disconnection, pass back the actually received cursor, event epoch, and turn ID. History and increments may be returned simultaneously. Existing pages should be rebuilt or deduplicated based on the confirmed cursor. Do not directly append all returned data.
     * - During the load process, you may receive pending approvals or questions again. Use the interaction notification that is still valid for this session to call ReplyAgentSession.
     * - For an idle session, `stopReason=end_turn` may only indicate the end of the current load. It cannot be used to determine the success of a previously interrupted turn. You must associate it with the actual desired state of the target turn. If it cannot be determined, keep the result for verification.
     *
     * @param tmpReq - LoadAgentSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns LoadAgentSessionResponse
     *
     * @param LoadAgentSessionRequest $tmpReq
     * @param RuntimeOptions          $runtime
     *
     * @return LoadAgentSessionResponse
     */
    public function loadAgentSessionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new LoadAgentSessionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->params) {
            $request->paramsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->params, 'Params', 'json');
        }

        $body = [];
        if (null !== $request->id) {
            @$body['Id'] = $request->id;
        }

        if (null !== $request->jsonrpc) {
            @$body['Jsonrpc'] = $request->jsonrpc;
        }

        if (null !== $request->paramsShrink) {
            @$body['Params'] = $request->paramsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'LoadAgentSession',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return LoadAgentSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Loads session history, receives subsequent output, or resumes Server-Sent Events (SSE) from a saved read position.
     *
     * @remarks
     * - A standard load requires only the session ID. It returns the configuration, history, and output to be continuously received. The response is SSE, not a standard JSON message list.
     * - When resuming from a disconnection, pass back the actually received cursor, event epoch, and turn ID. History and increments may be returned simultaneously. Existing pages should be rebuilt or deduplicated based on the confirmed cursor. Do not directly append all returned data.
     * - During the load process, you may receive pending approvals or questions again. Use the interaction notification that is still valid for this session to call ReplyAgentSession.
     * - For an idle session, `stopReason=end_turn` may only indicate the end of the current load. It cannot be used to determine the success of a previously interrupted turn. You must associate it with the actual desired state of the target turn. If it cannot be determined, keep the result for verification.
     *
     * @param request - LoadAgentSessionRequest
     *
     * @returns LoadAgentSessionResponse
     *
     * @param LoadAgentSessionRequest $request
     *
     * @return LoadAgentSessionResponse
     */
    public function loadAgentSession($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->loadAgentSessionWithOptions($request, $runtime);
    }

    /**
     * Sends text to an existing session and continuously receives agent output over Server-Sent Events (SSE).
     *
     * @remarks
     * - Pass the session ID returned by CreateAgentSession to Params.sessionId and place the user text in Params.prompt.
     * - If an execution or pending interaction is already in progress, the default call path rejects new prompts. After receiving an approval or Q&A notification, submit the selection or answer through ReplyAgentSession before you continue reading the original stream.
     * - A connection interruption does not cancel the execution. If the result is unknown, call LoadAgentSession to resume reading. Submitting a prompt repeatedly may generate new messages. Duplicate Id values are not deduplicated.
     *
     * @param tmpReq - PromptAgentSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PromptAgentSessionResponse
     *
     * @param PromptAgentSessionRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return PromptAgentSessionResponse
     */
    public function promptAgentSessionWithSSE($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new PromptAgentSessionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->params) {
            $request->paramsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->params, 'Params', 'json');
        }

        $body = [];
        if (null !== $request->id) {
            @$body['Id'] = $request->id;
        }

        if (null !== $request->jsonrpc) {
            @$body['Jsonrpc'] = $request->jsonrpc;
        }

        if (null !== $request->paramsShrink) {
            @$body['Params'] = $request->paramsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PromptAgentSession',
            'version' => '2026-07-01',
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

                yield PromptAgentSessionResponse::fromMap([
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
     * Sends text to an existing session and continuously receives agent output over Server-Sent Events (SSE).
     *
     * @remarks
     * - Pass the session ID returned by CreateAgentSession to Params.sessionId and place the user text in Params.prompt.
     * - If an execution or pending interaction is already in progress, the default call path rejects new prompts. After receiving an approval or Q&A notification, submit the selection or answer through ReplyAgentSession before you continue reading the original stream.
     * - A connection interruption does not cancel the execution. If the result is unknown, call LoadAgentSession to resume reading. Submitting a prompt repeatedly may generate new messages. Duplicate Id values are not deduplicated.
     *
     * @param tmpReq - PromptAgentSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PromptAgentSessionResponse
     *
     * @param PromptAgentSessionRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return PromptAgentSessionResponse
     */
    public function promptAgentSessionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new PromptAgentSessionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->params) {
            $request->paramsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->params, 'Params', 'json');
        }

        $body = [];
        if (null !== $request->id) {
            @$body['Id'] = $request->id;
        }

        if (null !== $request->jsonrpc) {
            @$body['Jsonrpc'] = $request->jsonrpc;
        }

        if (null !== $request->paramsShrink) {
            @$body['Params'] = $request->paramsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PromptAgentSession',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PromptAgentSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends text to an existing session and continuously receives agent output over Server-Sent Events (SSE).
     *
     * @remarks
     * - Pass the session ID returned by CreateAgentSession to Params.sessionId and place the user text in Params.prompt.
     * - If an execution or pending interaction is already in progress, the default call path rejects new prompts. After receiving an approval or Q&A notification, submit the selection or answer through ReplyAgentSession before you continue reading the original stream.
     * - A connection interruption does not cancel the execution. If the result is unknown, call LoadAgentSession to resume reading. Submitting a prompt repeatedly may generate new messages. Duplicate Id values are not deduplicated.
     *
     * @param request - PromptAgentSessionRequest
     *
     * @returns PromptAgentSessionResponse
     *
     * @param PromptAgentSessionRequest $request
     *
     * @return PromptAgentSessionResponse
     */
    public function promptAgentSession($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->promptAgentSessionWithOptions($request, $runtime);
    }

    /**
     * Publishes a specified version of a dashboard as a publicly visible version.
     *
     * @remarks
     * - Requires OWNER or EDIT permissions. Returns 403 Forbidden.Dashboard if you lack the required permissions.
     * - When the target version is in snapshot pattern (viewMode: "snapshot"), all queries in the version must have been executed by using ExecuteDashboardQueries (Settings: AutoPin=true) and their valid results must be automatically pinned. The results must also meet the output contract and budget limits. Returns 409 Dashboard.ResultsNotPinned if any query lacks pinned valid results, and returns 400 InvalidParameter if the pinned results do not meet the output contract or budget limits. In real-time mode (viewMode: "live"), query results do not need to be pinned in advance.
     * - Blank HTML dashboards (with no valid display content and no query definitions) cannot be published. The invoke returns 409 Conflict.
     * - Uses ExpectedRevision for optimistic concurrent control. Returns 409 Conflict.ResourceVersion if the dashboard has been modified by another request.
     * - After a successful publish, invokers with only READ permissions can read the published version and its compiled runtime content by using GetDashboard (Settings: IncludeContent=true).
     *
     * @param request - PublishDashboardVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PublishDashboardVersionResponse
     *
     * @param PublishDashboardVersionRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return PublishDashboardVersionResponse
     */
    public function publishDashboardVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dashboardId) {
            @$body['DashboardId'] = $request->dashboardId;
        }

        if (null !== $request->dashboardVersion) {
            @$body['DashboardVersion'] = $request->dashboardVersion;
        }

        if (null !== $request->expectedRevision) {
            @$body['ExpectedRevision'] = $request->expectedRevision;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PublishDashboardVersion',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PublishDashboardVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Publishes a specified version of a dashboard as a publicly visible version.
     *
     * @remarks
     * - Requires OWNER or EDIT permissions. Returns 403 Forbidden.Dashboard if you lack the required permissions.
     * - When the target version is in snapshot pattern (viewMode: "snapshot"), all queries in the version must have been executed by using ExecuteDashboardQueries (Settings: AutoPin=true) and their valid results must be automatically pinned. The results must also meet the output contract and budget limits. Returns 409 Dashboard.ResultsNotPinned if any query lacks pinned valid results, and returns 400 InvalidParameter if the pinned results do not meet the output contract or budget limits. In real-time mode (viewMode: "live"), query results do not need to be pinned in advance.
     * - Blank HTML dashboards (with no valid display content and no query definitions) cannot be published. The invoke returns 409 Conflict.
     * - Uses ExpectedRevision for optimistic concurrent control. Returns 409 Conflict.ResourceVersion if the dashboard has been modified by another request.
     * - After a successful publish, invokers with only READ permissions can read the published version and its compiled runtime content by using GetDashboard (Settings: IncludeContent=true).
     *
     * @param request - PublishDashboardVersionRequest
     *
     * @returns PublishDashboardVersionResponse
     *
     * @param PublishDashboardVersionRequest $request
     *
     * @return PublishDashboardVersionResponse
     */
    public function publishDashboardVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->publishDashboardVersionWithOptions($request, $runtime);
    }

    /**
     * Overwrites the authorization data for a user at a specified permission granularity.
     *
     * @remarks
     * - Overwrites all authorization data for a specified business system user ID (`CustomerUserId`) at the permission granularity with the target full set. This is applicable to scenarios such as employee transfers, permission changes, or permission revocation upon resignation.
     * - `Rows` supports 0 to 2,000 rows per request. Passing an empty array `[]` clears all authorization data for the user at this permission granularity.
     * - The `Dimensions` of each row must contain all dimension codes defined for the permission granularity, and the value types and wildcard configurations must meet the granularity definition. If any row fails validation, the entire overwrite operation is rejected, and the original authorization data remains unchanged.
     * - If the optional parameter `IntegrationId` is provided, the server additionally verifies the ownership relationship between `GranularityId` and the permission integration.
     * ## Additional request parameter descriptions.
     * ### `Rows[].Dimensions`
     * | Name | Type | Description | Example |
     * | --- | --- | --- | --- |
     * | `<Dimension code>` | any | Required. The key must correspond one-to-one with `Slots[].Key` in the permission granularity definition. For `text` dimensions, pass a non-empty string (pass `*` when wildcards are enabled). For `bigint` dimensions, pass a 64-bit integer. | `"East China"` |
     * ## Sample request
     * ```json
     * {
     *   "IntegrationId": "dpint_01j8example001",
     *   "GranularityId": "dpgran_01j8example001",
     *   "CustomerUserId": "emp_001",
     *   "Rows": [
     *     {
     *       "Dimensions": {
     *         "region_code": "East China",
     *         "brand_id": 1001
     *       },
     *       "Remark": "All brands in East China region"
     *     },
     *     {
     *       "Dimensions": {
     *         "region_code": "South China",
     *         "brand_id": 1002
     *       },
     *       "Remark": "South China region collaboration"
     *     }
     *   ]
     * }
     * ```
     * ## Sample success response
     * ```json
     * {
     *   "Success": true,
     *   "GranularityId": "dpgran_01j8example001",
     *   "CustomerUserId": "emp_001",
     *   "PreviousRowCount": 1,
     *   "CurrentRowCount": 2,
     *   "AddedCount": 1,
     *   "RemovedCount": 0,
     *   "RequestId": "0A1B2C3D-4E5F-6789-ABCD-EF0123456789"
     * }
     * ```
     *
     * @param tmpReq - ReplaceDataPermissionUserGranularityRowsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReplaceDataPermissionUserGranularityRowsResponse
     *
     * @param ReplaceDataPermissionUserGranularityRowsRequest $tmpReq
     * @param RuntimeOptions                                  $runtime
     *
     * @return ReplaceDataPermissionUserGranularityRowsResponse
     */
    public function replaceDataPermissionUserGranularityRowsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ReplaceDataPermissionUserGranularityRowsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->rows) {
            $request->rowsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->rows, 'Rows', 'json');
        }

        $body = [];
        if (null !== $request->customerUserId) {
            @$body['CustomerUserId'] = $request->customerUserId;
        }

        if (null !== $request->granularityId) {
            @$body['GranularityId'] = $request->granularityId;
        }

        if (null !== $request->integrationId) {
            @$body['IntegrationId'] = $request->integrationId;
        }

        if (null !== $request->rowsShrink) {
            @$body['Rows'] = $request->rowsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ReplaceDataPermissionUserGranularityRows',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReplaceDataPermissionUserGranularityRowsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Overwrites the authorization data for a user at a specified permission granularity.
     *
     * @remarks
     * - Overwrites all authorization data for a specified business system user ID (`CustomerUserId`) at the permission granularity with the target full set. This is applicable to scenarios such as employee transfers, permission changes, or permission revocation upon resignation.
     * - `Rows` supports 0 to 2,000 rows per request. Passing an empty array `[]` clears all authorization data for the user at this permission granularity.
     * - The `Dimensions` of each row must contain all dimension codes defined for the permission granularity, and the value types and wildcard configurations must meet the granularity definition. If any row fails validation, the entire overwrite operation is rejected, and the original authorization data remains unchanged.
     * - If the optional parameter `IntegrationId` is provided, the server additionally verifies the ownership relationship between `GranularityId` and the permission integration.
     * ## Additional request parameter descriptions.
     * ### `Rows[].Dimensions`
     * | Name | Type | Description | Example |
     * | --- | --- | --- | --- |
     * | `<Dimension code>` | any | Required. The key must correspond one-to-one with `Slots[].Key` in the permission granularity definition. For `text` dimensions, pass a non-empty string (pass `*` when wildcards are enabled). For `bigint` dimensions, pass a 64-bit integer. | `"East China"` |
     * ## Sample request
     * ```json
     * {
     *   "IntegrationId": "dpint_01j8example001",
     *   "GranularityId": "dpgran_01j8example001",
     *   "CustomerUserId": "emp_001",
     *   "Rows": [
     *     {
     *       "Dimensions": {
     *         "region_code": "East China",
     *         "brand_id": 1001
     *       },
     *       "Remark": "All brands in East China region"
     *     },
     *     {
     *       "Dimensions": {
     *         "region_code": "South China",
     *         "brand_id": 1002
     *       },
     *       "Remark": "South China region collaboration"
     *     }
     *   ]
     * }
     * ```
     * ## Sample success response
     * ```json
     * {
     *   "Success": true,
     *   "GranularityId": "dpgran_01j8example001",
     *   "CustomerUserId": "emp_001",
     *   "PreviousRowCount": 1,
     *   "CurrentRowCount": 2,
     *   "AddedCount": 1,
     *   "RemovedCount": 0,
     *   "RequestId": "0A1B2C3D-4E5F-6789-ABCD-EF0123456789"
     * }
     * ```
     *
     * @param request - ReplaceDataPermissionUserGranularityRowsRequest
     *
     * @returns ReplaceDataPermissionUserGranularityRowsResponse
     *
     * @param ReplaceDataPermissionUserGranularityRowsRequest $request
     *
     * @return ReplaceDataPermissionUserGranularityRowsResponse
     */
    public function replaceDataPermissionUserGranularityRows($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->replaceDataPermissionUserGranularityRowsWithOptions($request, $runtime);
    }

    /**
     * Submits the approval choice or question answer for the current pending interaction.
     *
     * @remarks
     * - Read `data.sessionId`, `data.requestId`, and `data.options` from the `permission_request` notification of PromptAgentSession or LoadAgentSession. This operation uses the interaction ID, not the tool invocation ID or the server-side RequestId.
     * - When selecting an action, use the `optionId` actually provided in the notification. For Q&A scenarios, you must also write the question key and answer text into `answers`. Do not pass this field for regular tool approvals.
     * - `accepted=true` only indicates that the reply has been accepted. Subsequent output is still read through Prompt/Load. `false` indicates that the reply is not adopted this time. You should reload the current interaction and not automatically change to approve other requests.
     *
     * @param tmpReq - ReplyAgentSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReplyAgentSessionResponse
     *
     * @param ReplyAgentSessionRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return ReplyAgentSessionResponse
     */
    public function replyAgentSessionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ReplyAgentSessionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->params) {
            $request->paramsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->params, 'Params', 'json');
        }

        $body = [];
        if (null !== $request->id) {
            @$body['Id'] = $request->id;
        }

        if (null !== $request->jsonrpc) {
            @$body['Jsonrpc'] = $request->jsonrpc;
        }

        if (null !== $request->paramsShrink) {
            @$body['Params'] = $request->paramsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ReplyAgentSession',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReplyAgentSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits the approval choice or question answer for the current pending interaction.
     *
     * @remarks
     * - Read `data.sessionId`, `data.requestId`, and `data.options` from the `permission_request` notification of PromptAgentSession or LoadAgentSession. This operation uses the interaction ID, not the tool invocation ID or the server-side RequestId.
     * - When selecting an action, use the `optionId` actually provided in the notification. For Q&A scenarios, you must also write the question key and answer text into `answers`. Do not pass this field for regular tool approvals.
     * - `accepted=true` only indicates that the reply has been accepted. Subsequent output is still read through Prompt/Load. `false` indicates that the reply is not adopted this time. You should reload the current interaction and not automatically change to approve other requests.
     *
     * @param request - ReplyAgentSessionRequest
     *
     * @returns ReplyAgentSessionResponse
     *
     * @param ReplyAgentSessionRequest $request
     *
     * @return ReplyAgentSessionResponse
     */
    public function replyAgentSession($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->replyAgentSessionWithOptions($request, $runtime);
    }

    /**
     * Restores a dashboard to a specified historical version and generates a new version.
     *
     * @remarks
     * - The restoration does not overwrite or delete historical versions. Instead, it creates a new incremented version based on the author source, filter values, and valid query bindings of the target historical version. The `ChangeOrigin` of the new version is recorded as `MANUAL`, and the `RestoredFromVersion` is recorded as the source version number.
     * - You must have `OWNER` or `EDIT` permissions. If you do not have the required permissions, a `403 Forbidden.Dashboard` error is returned.
     * - Optimistic concurrency control is implemented by using `ExpectedRevision`. If the dashboard has been modified by another request, a `409 Conflict.ResourceVersion` error is returned.
     * - The new version generated by the restoration is not automatically published. To make it take effect, call `PublishDashboardVersion`.
     *
     * @param request - RestoreDashboardVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RestoreDashboardVersionResponse
     *
     * @param RestoreDashboardVersionRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return RestoreDashboardVersionResponse
     */
    public function restoreDashboardVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dashboardId) {
            @$body['DashboardId'] = $request->dashboardId;
        }

        if (null !== $request->dashboardVersion) {
            @$body['DashboardVersion'] = $request->dashboardVersion;
        }

        if (null !== $request->expectedRevision) {
            @$body['ExpectedRevision'] = $request->expectedRevision;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RestoreDashboardVersion',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RestoreDashboardVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Restores a dashboard to a specified historical version and generates a new version.
     *
     * @remarks
     * - The restoration does not overwrite or delete historical versions. Instead, it creates a new incremented version based on the author source, filter values, and valid query bindings of the target historical version. The `ChangeOrigin` of the new version is recorded as `MANUAL`, and the `RestoredFromVersion` is recorded as the source version number.
     * - You must have `OWNER` or `EDIT` permissions. If you do not have the required permissions, a `403 Forbidden.Dashboard` error is returned.
     * - Optimistic concurrency control is implemented by using `ExpectedRevision`. If the dashboard has been modified by another request, a `409 Conflict.ResourceVersion` error is returned.
     * - The new version generated by the restoration is not automatically published. To make it take effect, call `PublishDashboardVersion`.
     *
     * @param request - RestoreDashboardVersionRequest
     *
     * @returns RestoreDashboardVersionResponse
     *
     * @param RestoreDashboardVersionRequest $request
     *
     * @return RestoreDashboardVersionResponse
     */
    public function restoreDashboardVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->restoreDashboardVersionWithOptions($request, $runtime);
    }

    /**
     * Saves the global workflow configuration.
     *
     * @remarks
     * Saves or queries the global workflow configuration by tenant and region. The content is sensitive information.
     *
     * @param request - SaveWorkflowGlobalEnvRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SaveWorkflowGlobalEnvResponse
     *
     * @param SaveWorkflowGlobalEnvRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return SaveWorkflowGlobalEnvResponse
     */
    public function saveWorkflowGlobalEnvWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->content) {
            @$body['Content'] = $request->content;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SaveWorkflowGlobalEnv',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SaveWorkflowGlobalEnvResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Saves the global workflow configuration.
     *
     * @remarks
     * Saves or queries the global workflow configuration by tenant and region. The content is sensitive information.
     *
     * @param request - SaveWorkflowGlobalEnvRequest
     *
     * @returns SaveWorkflowGlobalEnvResponse
     *
     * @param SaveWorkflowGlobalEnvRequest $request
     *
     * @return SaveWorkflowGlobalEnvResponse
     */
    public function saveWorkflowGlobalEnv($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->saveWorkflowGlobalEnvWithOptions($request, $runtime);
    }

    /**
     * Sets the model used by a session and optionally configures the thinking level.
     *
     * @remarks
     * - Pass the `sessionId` returned by CreateAgentSession and the `Models[].Id` returned by ListModels as `Params.sessionId` and `Params.modelId`, respectively. The visibility of a model in the model catalog does not mean that the target session supports the model. The final validation is performed by the target session.
     * - `modelId` is required. When you only modify the model, you can omit `thinkingLevel`. For more information about how to configure the thinking level, see the supplementary description of request parameters.
     * - This operation only modifies the target session and does not modify the global default model of the agent or account. The session may deny configuration modifications during execution, and switching during runtime is not guaranteed to be supported.
     * - The model and thinking level settings are applied step by step. If the call fails, the model may have already been changed, and an overall rollback is not guaranteed. You should call GetAgentSessionModel to query the current configuration before deciding on subsequent operations. After a successful call, you can read the actual effective values from the returned result.
     *
     * @param tmpReq - SetAgentSessionModelRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetAgentSessionModelResponse
     *
     * @param SetAgentSessionModelRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return SetAgentSessionModelResponse
     */
    public function setAgentSessionModelWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SetAgentSessionModelShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->params) {
            $request->paramsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->params, 'Params', 'json');
        }

        $body = [];
        if (null !== $request->id) {
            @$body['Id'] = $request->id;
        }

        if (null !== $request->jsonrpc) {
            @$body['Jsonrpc'] = $request->jsonrpc;
        }

        if (null !== $request->paramsShrink) {
            @$body['Params'] = $request->paramsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SetAgentSessionModel',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetAgentSessionModelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the model used by a session and optionally configures the thinking level.
     *
     * @remarks
     * - Pass the `sessionId` returned by CreateAgentSession and the `Models[].Id` returned by ListModels as `Params.sessionId` and `Params.modelId`, respectively. The visibility of a model in the model catalog does not mean that the target session supports the model. The final validation is performed by the target session.
     * - `modelId` is required. When you only modify the model, you can omit `thinkingLevel`. For more information about how to configure the thinking level, see the supplementary description of request parameters.
     * - This operation only modifies the target session and does not modify the global default model of the agent or account. The session may deny configuration modifications during execution, and switching during runtime is not guaranteed to be supported.
     * - The model and thinking level settings are applied step by step. If the call fails, the model may have already been changed, and an overall rollback is not guaranteed. You should call GetAgentSessionModel to query the current configuration before deciding on subsequent operations. After a successful call, you can read the actual effective values from the returned result.
     *
     * @param request - SetAgentSessionModelRequest
     *
     * @returns SetAgentSessionModelResponse
     *
     * @param SetAgentSessionModelRequest $request
     *
     * @return SetAgentSessionModelResponse
     */
    public function setAgentSessionModel($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setAgentSessionModelWithOptions($request, $runtime);
    }

    /**
     * Submits an operator task.
     *
     * @remarks
     * - Submits a fully managed embodied operator task. Currently, `embodied_precheck_mc` (post-collection video quality check, default version `v1.0.0`) is publicly available.
     * - A successful acceptance only indicates that the task has been created and a `TaskId` and an initial `State` (typically `accepted`) are returned. It does not mean that the remote execution is complete. Use `GetEmbodiedOperatorTask` to query the execution status, progress, and actual result directory.
     * - `ClientToken` provides idempotency protection at the main account and caller dimension. Replaying a request with the same business parameters returns the original task. Reusing the same token with different business parameters returns `409 EmbodiedOperator.IdempotencyConflict`.
     * - The task creation operation verifies the operator access permissions for the main account. If the account is not in the whitelist, `403 EmbodiedOperator.AccessDenied` is returned. The system also verifies the commercial activation and readiness status of the MaxCompute operator in the current region. If the operator is not activated, suspended, or not ready, `409 McOperatorProductNotOpened`, `McOperatorProductInactive`, or `EmbodiedOperator.McProductNotReady` is returned, respectively.
     * - `TargetSourceId` is only allowed for native OSS HTTPS signed videos (`OSS_VIDEO` without `SourceId`) or read-only public datasets (`DATASET_VERSION`) of `embodied_precheck_mc`. It is used to write outputs to a writable OSS data source owned by the customer. Passing this parameter for other input patterns returns `400 InvalidParameter`. For the preceding two input types, if only the customer `OutputUri` is specified without `TargetSourceId`, `403 Forbidden` is returned. After `TargetSourceId` is specified, the platform also stages the input video to the target customer OSS. Evaluate the storage usage and write permissions accordingly.
     * - For a single-video quality check task (`OSS_VIDEO`), if `OutputUri` is explicitly specified, the report is written to this directory with the file name `<TaskId>.json`. If no directory is specified or batch input (`OSS_PATH` or `DATASET_VERSION`) is used, refer to the actual result directory returned by `GetEmbodiedOperatorTask`. `OutputUri` must be within the scope of an authorized writable data source and must not overlap with the input path or a registered dataset directory.
     * - In `DATASET_VERSION` mode, if `VersionId` is omitted or an empty string is passed, the system automatically parses and freezes the latest published version during the acceptance phase. Subsequent retries with the same `ClientToken` will not drift due to the release of a new version.
     *
     * @param tmpReq - SubmitEmbodiedOperatorTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitEmbodiedOperatorTaskResponse
     *
     * @param SubmitEmbodiedOperatorTaskRequest $tmpReq
     * @param RuntimeOptions                    $runtime
     *
     * @return SubmitEmbodiedOperatorTaskResponse
     */
    public function submitEmbodiedOperatorTaskWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SubmitEmbodiedOperatorTaskShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->input) {
            $request->inputShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->input, 'Input', 'json');
        }

        if (null !== $tmpReq->parameters) {
            $request->parametersShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->parameters, 'Parameters', 'json');
        }

        $body = [];
        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->inputShrink) {
            @$body['Input'] = $request->inputShrink;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->operatorId) {
            @$body['OperatorId'] = $request->operatorId;
        }

        if (null !== $request->operatorVersion) {
            @$body['OperatorVersion'] = $request->operatorVersion;
        }

        if (null !== $request->outputUri) {
            @$body['OutputUri'] = $request->outputUri;
        }

        if (null !== $request->parametersShrink) {
            @$body['Parameters'] = $request->parametersShrink;
        }

        if (null !== $request->targetSourceId) {
            @$body['TargetSourceId'] = $request->targetSourceId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SubmitEmbodiedOperatorTask',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitEmbodiedOperatorTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits an operator task.
     *
     * @remarks
     * - Submits a fully managed embodied operator task. Currently, `embodied_precheck_mc` (post-collection video quality check, default version `v1.0.0`) is publicly available.
     * - A successful acceptance only indicates that the task has been created and a `TaskId` and an initial `State` (typically `accepted`) are returned. It does not mean that the remote execution is complete. Use `GetEmbodiedOperatorTask` to query the execution status, progress, and actual result directory.
     * - `ClientToken` provides idempotency protection at the main account and caller dimension. Replaying a request with the same business parameters returns the original task. Reusing the same token with different business parameters returns `409 EmbodiedOperator.IdempotencyConflict`.
     * - The task creation operation verifies the operator access permissions for the main account. If the account is not in the whitelist, `403 EmbodiedOperator.AccessDenied` is returned. The system also verifies the commercial activation and readiness status of the MaxCompute operator in the current region. If the operator is not activated, suspended, or not ready, `409 McOperatorProductNotOpened`, `McOperatorProductInactive`, or `EmbodiedOperator.McProductNotReady` is returned, respectively.
     * - `TargetSourceId` is only allowed for native OSS HTTPS signed videos (`OSS_VIDEO` without `SourceId`) or read-only public datasets (`DATASET_VERSION`) of `embodied_precheck_mc`. It is used to write outputs to a writable OSS data source owned by the customer. Passing this parameter for other input patterns returns `400 InvalidParameter`. For the preceding two input types, if only the customer `OutputUri` is specified without `TargetSourceId`, `403 Forbidden` is returned. After `TargetSourceId` is specified, the platform also stages the input video to the target customer OSS. Evaluate the storage usage and write permissions accordingly.
     * - For a single-video quality check task (`OSS_VIDEO`), if `OutputUri` is explicitly specified, the report is written to this directory with the file name `<TaskId>.json`. If no directory is specified or batch input (`OSS_PATH` or `DATASET_VERSION`) is used, refer to the actual result directory returned by `GetEmbodiedOperatorTask`. `OutputUri` must be within the scope of an authorized writable data source and must not overlap with the input path or a registered dataset directory.
     * - In `DATASET_VERSION` mode, if `VersionId` is omitted or an empty string is passed, the system automatically parses and freezes the latest published version during the acceptance phase. Subsequent retries with the same `ClientToken` will not drift due to the release of a new version.
     *
     * @param request - SubmitEmbodiedOperatorTaskRequest
     *
     * @returns SubmitEmbodiedOperatorTaskResponse
     *
     * @param SubmitEmbodiedOperatorTaskRequest $request
     *
     * @return SubmitEmbodiedOperatorTaskResponse
     */
    public function submitEmbodiedOperatorTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitEmbodiedOperatorTaskWithOptions($request, $runtime);
    }

    /**
     * Updates the configuration of an agent.
     *
     * @remarks
     * - `Name` is used only to locate the agent and cannot be modified after creation.
     * - Each agent can be bound to only one knowledge base.
     * - `Tools` is updated according to the rules below. If `Skills` or `KnowledgeBases` is not passed, the original value is retained. If a non-empty array is passed, it replaces the original value entirely. If an empty array is passed, the corresponding binding is removed. Other optional fields retain their original values if not passed.
     *
     * @param request - UpdateAgentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAgentResponse
     *
     * @param UpdateAgentRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return UpdateAgentResponse
     */
    public function updateAgentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $body = [];
        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['DisplayName'] = $request->displayName;
        }

        if (null !== $request->expectedVersion) {
            @$body['ExpectedVersion'] = $request->expectedVersion;
        }

        if (null !== $request->knowledgeBases) {
            @$body['KnowledgeBases'] = $request->knowledgeBases;
        }

        if (null !== $request->skills) {
            @$body['Skills'] = $request->skills;
        }

        if (null !== $request->systemPrompt) {
            @$body['SystemPrompt'] = $request->systemPrompt;
        }

        if (null !== $request->tools) {
            @$body['Tools'] = $request->tools;
        }

        if (null !== $request->visibility) {
            @$body['Visibility'] = $request->visibility;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAgent',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the configuration of an agent.
     *
     * @remarks
     * - `Name` is used only to locate the agent and cannot be modified after creation.
     * - Each agent can be bound to only one knowledge base.
     * - `Tools` is updated according to the rules below. If `Skills` or `KnowledgeBases` is not passed, the original value is retained. If a non-empty array is passed, it replaces the original value entirely. If an empty array is passed, the corresponding binding is removed. Other optional fields retain their original values if not passed.
     *
     * @param request - UpdateAgentRequest
     *
     * @returns UpdateAgentResponse
     *
     * @param UpdateAgentRequest $request
     *
     * @return UpdateAgentResponse
     */
    public function updateAgent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAgentWithOptions($request, $runtime);
    }

    /**
     * Updates dashboard metadata or creates a new version based on source code or a partial patch.
     *
     * @remarks
     * - Supports two types of updates (both protected by the `ExpectedRevision` optimistic concurrency lock):
     *   - **Metadata-only update**: Pass only `Name`, `Title`, or `Description` (at least one is required). This does not create a new version or change the currently published version number. `FilterValues` or `CommitMessage` cannot be passed alone.
     *   - **Content version update**: Pass `Source`, `SourceUploadId`, or `Patch` (choose one; can be combined with `Name`, `Title`, `Description`, `FilterValues`, or `CommitMessage`). The server performs static compilation and security validation, creates a new version, and returns the `Version` and the latest `Revision`. The `Patch` size is limited to 64 KiB and only allows partial merging of `meta`, `filters`, and `queries` (direct modification of HTML is not supported).
     * - Requires `OWNER` or `EDIT` permissions for the dashboard. Returns `403 Forbidden.Dashboard` if you do not have the required permissions.
     * - Returns `409 Conflict.ResourceVersion` on optimistic concurrency conflicts. The caller should call `GetDashboard` to obtain the latest `Revision` and then retry.
     *
     * @param request - UpdateDashboardRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDashboardResponse
     *
     * @param UpdateDashboardRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateDashboardResponse
     */
    public function updateDashboardWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->commitMessage) {
            @$body['CommitMessage'] = $request->commitMessage;
        }

        if (null !== $request->dashboardId) {
            @$body['DashboardId'] = $request->dashboardId;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->expectedRevision) {
            @$body['ExpectedRevision'] = $request->expectedRevision;
        }

        if (null !== $request->filterValues) {
            @$body['FilterValues'] = $request->filterValues;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->patch) {
            @$body['Patch'] = $request->patch;
        }

        if (null !== $request->source) {
            @$body['Source'] = $request->source;
        }

        if (null !== $request->sourceUploadId) {
            @$body['SourceUploadId'] = $request->sourceUploadId;
        }

        if (null !== $request->thumbnailUploadId) {
            @$body['ThumbnailUploadId'] = $request->thumbnailUploadId;
        }

        if (null !== $request->thumbnailVersion) {
            @$body['ThumbnailVersion'] = $request->thumbnailVersion;
        }

        if (null !== $request->title) {
            @$body['Title'] = $request->title;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDashboard',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDashboardResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates dashboard metadata or creates a new version based on source code or a partial patch.
     *
     * @remarks
     * - Supports two types of updates (both protected by the `ExpectedRevision` optimistic concurrency lock):
     *   - **Metadata-only update**: Pass only `Name`, `Title`, or `Description` (at least one is required). This does not create a new version or change the currently published version number. `FilterValues` or `CommitMessage` cannot be passed alone.
     *   - **Content version update**: Pass `Source`, `SourceUploadId`, or `Patch` (choose one; can be combined with `Name`, `Title`, `Description`, `FilterValues`, or `CommitMessage`). The server performs static compilation and security validation, creates a new version, and returns the `Version` and the latest `Revision`. The `Patch` size is limited to 64 KiB and only allows partial merging of `meta`, `filters`, and `queries` (direct modification of HTML is not supported).
     * - Requires `OWNER` or `EDIT` permissions for the dashboard. Returns `403 Forbidden.Dashboard` if you do not have the required permissions.
     * - Returns `409 Conflict.ResourceVersion` on optimistic concurrency conflicts. The caller should call `GetDashboard` to obtain the latest `Revision` and then retry.
     *
     * @param request - UpdateDashboardRequest
     *
     * @returns UpdateDashboardResponse
     *
     * @param UpdateDashboardRequest $request
     *
     * @return UpdateDashboardResponse
     */
    public function updateDashboard($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDashboardWithOptions($request, $runtime);
    }

    /**
     * Updates a skill.
     *
     * @remarks
     * - Update rules:
     *   - `Name` is used only to locate the skill and cannot be modified.
     *   - The caller must be the creator of the skill or the root account of the tenant that has permissions to manage the tenant-level skill.
     * - Replacement rules:
     *   - If `Description` and `Visibility` are omitted, their original values are retained. Passing `null` is treated as omission and cannot be used to clear the original values.
     *   - `Metadata` is replaced as a whole, not merged incrementally. If `Metadata` is omitted, the original content is retained. If it is passed, old fields not included in the new object are deleted.
     *   - When modifying only `Description` or `Visibility`, do not pass `Metadata` or an empty object `{}`. An empty object replaces the original metadata with an empty object.
     * - Content sources:
     *   - When replacing the body or bundle, you must choose exactly one of `skillMd`, `transitId`, or `bundleUrl`.
     *   - For the field formats of the three sources, the Transit upload confirmation process, and the `bundleUrl` restrictions, refer to CreateSkill. Pass the selected source in `UpdateSkill.Metadata`.
     *
     * @param request - UpdateSkillRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSkillResponse
     *
     * @param UpdateSkillRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return UpdateSkillResponse
     */
    public function updateSkillWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $body = [];
        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['DisplayName'] = $request->displayName;
        }

        if (null !== $request->expectedVersion) {
            @$body['ExpectedVersion'] = $request->expectedVersion;
        }

        if (null !== $request->metadata) {
            @$body['Metadata'] = $request->metadata;
        }

        if (null !== $request->visibility) {
            @$body['Visibility'] = $request->visibility;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateSkill',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a skill.
     *
     * @remarks
     * - Update rules:
     *   - `Name` is used only to locate the skill and cannot be modified.
     *   - The caller must be the creator of the skill or the root account of the tenant that has permissions to manage the tenant-level skill.
     * - Replacement rules:
     *   - If `Description` and `Visibility` are omitted, their original values are retained. Passing `null` is treated as omission and cannot be used to clear the original values.
     *   - `Metadata` is replaced as a whole, not merged incrementally. If `Metadata` is omitted, the original content is retained. If it is passed, old fields not included in the new object are deleted.
     *   - When modifying only `Description` or `Visibility`, do not pass `Metadata` or an empty object `{}`. An empty object replaces the original metadata with an empty object.
     * - Content sources:
     *   - When replacing the body or bundle, you must choose exactly one of `skillMd`, `transitId`, or `bundleUrl`.
     *   - For the field formats of the three sources, the Transit upload confirmation process, and the `bundleUrl` restrictions, refer to CreateSkill. Pass the selected source in `UpdateSkill.Metadata`.
     *
     * @param request - UpdateSkillRequest
     *
     * @returns UpdateSkillResponse
     *
     * @param UpdateSkillRequest $request
     *
     * @return UpdateSkillResponse
     */
    public function updateSkill($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateSkillWithOptions($request, $runtime);
    }

    /**
     * Incrementally writes authorization data for a permission granularity.
     *
     * @remarks
     * - Incrementally inserts or updates authorization data rows in the managed authorization table for a specified permission granularity. The write operation is idempotent based on the composite key of `CustomerUserId` and all permission dimension values.
     * - The `Rows` parameter supports 1 to 1,000 rows per request. The `Dimensions` field in each row must contain all dimension codes defined for the permission granularity, and the value types must match the dimension definitions. Pass a string for `text` dimensions and a 64-bit integer for `bigint` dimensions. You can pass `*` only for `text` dimensions where `AllowWildcard` is set to `true`.
     * - If the optional `IntegrationId` parameter is provided, the server additionally verifies the ownership relationship between the `GranularityId` and the permission integration.
     * - If any row has a missing dimension, a type mismatch, or a `*` value for a dimension where wildcards are not enabled, the entire batch request returns a parameter error and no data is written to the database.
     * ## Additional request parameter descriptions.
     * ### `Rows[].Dimensions`
     * | Name | Type | Description | Example |
     * | --- | --- | --- | --- |
     * | `<Dimension code>` | any | Required. The key must correspond one-to-one with `Slots[].Key` in the permission granularity definition. Pass a non-empty string for `text` dimensions (you can pass `*` if wildcards are enabled) and a 64-bit integer for `bigint` dimensions. | `"East China"` |
     * ## Request example
     * ```json
     * {
     *   "IntegrationId": "dpint_01j8example001",
     *   "GranularityId": "dpgran_01j8example001",
     *   "Rows": [
     *     {
     *       "CustomerUserId": "emp_001",
     *       "Dimensions": {
     *         "region_code": "East China",
     *         "brand_id": 1001
     *       },
     *       "Remark": "Store authorization for the East China region"
     *     },
     *     {
     *       "CustomerUserId": "emp_002",
     *       "Dimensions": {
     *         "region_code": "*",
     *         "brand_id": 1002
     *       },
     *       "Remark": "Brand manager for all regions"
     *     }
     *   ]
     * }
     * ```
     * ## Success response example
     * ```json
     * {
     *   "Success": true,
     *   "GranularityId": "dpgran_01j8example001",
     *   "UpsertedCount": 2,
     *   "TotalCount": 25,
     *   "RequestId": "0A1B2C3D-4E5F-6789-ABCD-EF0123456789"
     * }
     * ```
     *
     * @param tmpReq - UpsertDataPermissionGranularityRowsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpsertDataPermissionGranularityRowsResponse
     *
     * @param UpsertDataPermissionGranularityRowsRequest $tmpReq
     * @param RuntimeOptions                             $runtime
     *
     * @return UpsertDataPermissionGranularityRowsResponse
     */
    public function upsertDataPermissionGranularityRowsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpsertDataPermissionGranularityRowsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->rows) {
            $request->rowsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->rows, 'Rows', 'json');
        }

        $body = [];
        if (null !== $request->granularityId) {
            @$body['GranularityId'] = $request->granularityId;
        }

        if (null !== $request->integrationId) {
            @$body['IntegrationId'] = $request->integrationId;
        }

        if (null !== $request->rowsShrink) {
            @$body['Rows'] = $request->rowsShrink;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpsertDataPermissionGranularityRows',
            'version' => '2026-07-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpsertDataPermissionGranularityRowsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Incrementally writes authorization data for a permission granularity.
     *
     * @remarks
     * - Incrementally inserts or updates authorization data rows in the managed authorization table for a specified permission granularity. The write operation is idempotent based on the composite key of `CustomerUserId` and all permission dimension values.
     * - The `Rows` parameter supports 1 to 1,000 rows per request. The `Dimensions` field in each row must contain all dimension codes defined for the permission granularity, and the value types must match the dimension definitions. Pass a string for `text` dimensions and a 64-bit integer for `bigint` dimensions. You can pass `*` only for `text` dimensions where `AllowWildcard` is set to `true`.
     * - If the optional `IntegrationId` parameter is provided, the server additionally verifies the ownership relationship between the `GranularityId` and the permission integration.
     * - If any row has a missing dimension, a type mismatch, or a `*` value for a dimension where wildcards are not enabled, the entire batch request returns a parameter error and no data is written to the database.
     * ## Additional request parameter descriptions.
     * ### `Rows[].Dimensions`
     * | Name | Type | Description | Example |
     * | --- | --- | --- | --- |
     * | `<Dimension code>` | any | Required. The key must correspond one-to-one with `Slots[].Key` in the permission granularity definition. Pass a non-empty string for `text` dimensions (you can pass `*` if wildcards are enabled) and a 64-bit integer for `bigint` dimensions. | `"East China"` |
     * ## Request example
     * ```json
     * {
     *   "IntegrationId": "dpint_01j8example001",
     *   "GranularityId": "dpgran_01j8example001",
     *   "Rows": [
     *     {
     *       "CustomerUserId": "emp_001",
     *       "Dimensions": {
     *         "region_code": "East China",
     *         "brand_id": 1001
     *       },
     *       "Remark": "Store authorization for the East China region"
     *     },
     *     {
     *       "CustomerUserId": "emp_002",
     *       "Dimensions": {
     *         "region_code": "*",
     *         "brand_id": 1002
     *       },
     *       "Remark": "Brand manager for all regions"
     *     }
     *   ]
     * }
     * ```
     * ## Success response example
     * ```json
     * {
     *   "Success": true,
     *   "GranularityId": "dpgran_01j8example001",
     *   "UpsertedCount": 2,
     *   "TotalCount": 25,
     *   "RequestId": "0A1B2C3D-4E5F-6789-ABCD-EF0123456789"
     * }
     * ```
     *
     * @param request - UpsertDataPermissionGranularityRowsRequest
     *
     * @returns UpsertDataPermissionGranularityRowsResponse
     *
     * @param UpsertDataPermissionGranularityRowsRequest $request
     *
     * @return UpsertDataPermissionGranularityRowsResponse
     */
    public function upsertDataPermissionGranularityRows($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->upsertDataPermissionGranularityRowsWithOptions($request, $runtime);
    }
}
