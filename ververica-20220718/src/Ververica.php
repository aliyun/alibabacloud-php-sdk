<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ververica\V20220718;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Url;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ApplyScheduledPlanHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ApplyScheduledPlanResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CancelSqlPreviewHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CancelSqlPreviewRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CancelSqlPreviewResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ChatAiAgentHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ChatAiAgentRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ChatAiAgentResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateCustomRoleHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateCustomRoleRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateCustomRoleResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateDeploymentDraftHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateDeploymentDraftRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateDeploymentDraftResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateDeploymentHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateDeploymentRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateDeploymentResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateDeploymentTargetHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateDeploymentTargetRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateDeploymentTargetResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateDeploymentTargetV2Headers;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateDeploymentTargetV2Request;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateDeploymentTargetV2Response;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateFolderHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateFolderRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateFolderResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateMemberHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateMemberRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateMemberResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateSavepointHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateSavepointRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateSavepointResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateScheduledPlanHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateScheduledPlanRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateScheduledPlanResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateSessionClusterHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateSessionClusterRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateSessionClusterResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateSqlFileHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateSqlFileRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateSqlFileResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateUdfArtifactHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateUdfArtifactRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateUdfArtifactResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateVariableHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateVariableRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\CreateVariableResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteCustomConnectorHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteCustomConnectorResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteCustomRoleHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteCustomRoleRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteCustomRoleResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteDeploymentByNameHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteDeploymentByNameRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteDeploymentByNameResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteDeploymentDraftHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteDeploymentDraftResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteDeploymentHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteDeploymentResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteDeploymentTargetHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteDeploymentTargetResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteFolderHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteFolderResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteJobHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteJobResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteLatestJobHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteLatestJobRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteLatestJobResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteMemberHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteMemberResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteSavepointHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteSavepointResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteScheduledPlanHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteScheduledPlanResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteSessionClusterHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteSessionClusterResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteSqlFileHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteSqlFileRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteSqlFileResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteUdfArtifactHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteUdfArtifactResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteUdfFunctionHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteUdfFunctionRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteUdfFunctionResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteVariableHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeleteVariableResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeployDeploymentDraftAsyncHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeployDeploymentDraftAsyncRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DeployDeploymentDraftAsyncResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DescribeCustomRoleHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DescribeCustomRoleRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\DescribeCustomRoleResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ExecuteSqlStatementHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ExecuteSqlStatementRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ExecuteSqlStatementResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\FetchGitHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\FetchGitRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\FetchGitResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\FetchSqlExecutionResultHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\FetchSqlExecutionResultRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\FetchSqlExecutionResultResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\FetchSqlPreviewResultsHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\FetchSqlPreviewResultsRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\FetchSqlPreviewResultsResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\FlinkApiProxyHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\FlinkApiProxyRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\FlinkApiProxyResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GenerateResourcePlanWithFlinkConfAsyncHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GenerateResourcePlanWithFlinkConfAsyncRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GenerateResourcePlanWithFlinkConfAsyncResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetAiFunctionResultHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetAiFunctionResultRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetAiFunctionResultResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetAppliedScheduledPlanHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetAppliedScheduledPlanRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetAppliedScheduledPlanResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetAutopilotPolicyHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetAutopilotPolicyRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetAutopilotPolicyResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetCatalogsHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetCatalogsRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetCatalogsResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDatabasesHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDatabasesRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDatabasesResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeployDeploymentDraftResultHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeployDeploymentDraftResultResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeploymentDraftHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeploymentDraftLockHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeploymentDraftLockRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeploymentDraftLockResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeploymentDraftResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeploymentHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeploymentResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeploymentsByIpHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeploymentsByIpRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeploymentsByIpResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeploymentsByLabelHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeploymentsByLabelRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeploymentsByLabelResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeploymentsByNameHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeploymentsByNameRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetDeploymentsByNameResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetEventsHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetEventsRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetEventsResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetFolderHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetFolderRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetFolderResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetGenerateResourcePlanResultHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetGenerateResourcePlanResultResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetGitStatusAsyncHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetGitStatusAsyncRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetGitStatusAsyncResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetGitStatusResultHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetGitStatusResultRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetGitStatusResultResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetHotUpdateJobResultHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetHotUpdateJobResultResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetJobDiagnosisHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetJobDiagnosisResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetJobHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetJobResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetLatestJobHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetLatestJobRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetLatestJobResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetLatestJobStartLogHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetLatestJobStartLogResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetLineageInfoHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetLineageInfoRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetLineageInfoResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetMemberHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetMemberResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetPatrolConfigHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetPatrolConfigRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetPatrolConfigResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetPatrolReportDetailHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetPatrolReportDetailRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetPatrolReportDetailResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetPreSignedUrlForPutObjectHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetPreSignedUrlForPutObjectRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetPreSignedUrlForPutObjectResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetPullGitResultHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetPullGitResultRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetPullGitResultResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetPushGitResultHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetPushGitResultRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetPushGitResultResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetResolveGitConflictResultHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetResolveGitConflictResultRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetResolveGitConflictResultResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetSavepointHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetSavepointResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetSessionClusterHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetSessionClusterResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetSqlFileHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetSqlFileRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetSqlFileResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetTablesHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetTablesRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetTablesResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetUdfArtifactsHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetUdfArtifactsRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetUdfArtifactsResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetValidateDeploymentDraftResultHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\GetValidateDeploymentDraftResultResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\HotUpdateJobHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\HotUpdateJobResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\InvokeAiFunctionAsyncHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\InvokeAiFunctionAsyncRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\InvokeAiFunctionAsyncResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListAutopilotTuningHistoriesHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListAutopilotTuningHistoriesRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListAutopilotTuningHistoriesResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListCustomConnectorsHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListCustomConnectorsResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListCustomRolesHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListCustomRolesRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListCustomRolesResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListDeploymentDraftsHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListDeploymentDraftsRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListDeploymentDraftsResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListDeploymentsHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListDeploymentsRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListDeploymentsResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListDeploymentTargetsHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListDeploymentTargetsRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListDeploymentTargetsResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListEditableNamespaceRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListEditableNamespaceResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListEngineVersionMetadataHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListEngineVersionMetadataResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListJobsHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListJobsRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListJobsResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListMembersHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListMembersRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListMembersResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListPatrolReportsHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListPatrolReportsRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListPatrolReportsResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListPoliciesHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListPoliciesRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListPoliciesResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListSavepointsHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListSavepointsRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListSavepointsResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListScheduledPlanExecutedHistoryHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListScheduledPlanExecutedHistoryRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListScheduledPlanExecutedHistoryResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListScheduledPlanHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListScheduledPlanRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListScheduledPlanResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListSessionClustersHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListSessionClustersResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListSqlFilesHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListSqlFilesRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListSqlFilesResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListUploadedArtifactsHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListUploadedArtifactsRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListUploadedArtifactsResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListVariablesHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListVariablesRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ListVariablesResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\PullGitAsyncHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\PullGitAsyncRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\PullGitAsyncResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\PushGitAsyncHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\PushGitAsyncRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\PushGitAsyncResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\RegisterCustomConnectorHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\RegisterCustomConnectorRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\RegisterCustomConnectorResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\RegisterUdfFunctionHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\RegisterUdfFunctionRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\RegisterUdfFunctionResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ResolveGitConflictAsyncHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ResolveGitConflictAsyncRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ResolveGitConflictAsyncResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StartJobHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StartJobRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StartJobResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StartJobWithParamsHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StartJobWithParamsRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StartJobWithParamsResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StartSessionClusterHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StartSessionClusterResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StartSqlExecutionHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StartSqlExecutionRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StartSqlExecutionResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StopApplyScheduledPlanHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StopApplyScheduledPlanResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StopJobHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StopJobRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StopJobResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StopLatestJobHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StopLatestJobRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StopLatestJobResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StopSessionClusterHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StopSessionClusterResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StopSqlExecutionHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StopSqlExecutionRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\StopSqlExecutionResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\SubmitSqlPreviewHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\SubmitSqlPreviewRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\SubmitSqlPreviewResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\TriggerPatrolHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\TriggerPatrolRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\TriggerPatrolResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateAutopilotPolicyHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateAutopilotPolicyRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateAutopilotPolicyResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateCustomRoleHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateCustomRoleRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateCustomRoleResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateDeploymentByNameHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateDeploymentByNameRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateDeploymentByNameResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateDeploymentDraftHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateDeploymentDraftRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateDeploymentDraftResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateDeploymentHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateDeploymentRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateDeploymentResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateDeploymentTargetHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateDeploymentTargetRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateDeploymentTargetResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateDeploymentTargetV2Headers;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateDeploymentTargetV2Request;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateDeploymentTargetV2Response;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateFolderHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateFolderRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateFolderResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateMemberHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateMemberRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateMemberResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdatePatrolConfigHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdatePatrolConfigRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdatePatrolConfigResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateScheduledPlanHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateScheduledPlanRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateScheduledPlanResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateSessionClusterHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateSessionClusterRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateSessionClusterResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateSqlFileHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateSqlFileRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateSqlFileResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateUdfArtifactHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateUdfArtifactRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateUdfArtifactResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateVariableHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateVariableRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\UpdateVariableResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ValidateDeploymentDraftAsyncHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ValidateDeploymentDraftAsyncRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ValidateDeploymentDraftAsyncResponse;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ValidateSqlStatementHeaders;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ValidateSqlStatementRequest;
use AlibabaCloud\SDK\Ververica\V20220718\Models\ValidateSqlStatementResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Ververica extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'ververica';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('ververica', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Executes a scheduled plan.
     *
     * @param headers - ApplyScheduledPlanHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApplyScheduledPlanResponse
     *
     * @param string                    $namespace_
     * @param string                    $scheduledPlanId
     * @param ApplyScheduledPlanHeaders $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ApplyScheduledPlanResponse
     */
    public function applyScheduledPlanWithOptions($namespace_, $scheduledPlanId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'ApplyScheduledPlan',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/scheduled-plans/' . Url::percentEncode($scheduledPlanId) . '%3Aapply',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ApplyScheduledPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Executes a scheduled plan.
     *
     * @returns ApplyScheduledPlanResponse
     *
     * @param string $namespace_
     * @param string $scheduledPlanId
     *
     * @return ApplyScheduledPlanResponse
     */
    public function applyScheduledPlan($namespace_, $scheduledPlanId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ApplyScheduledPlanHeaders([]);

        return $this->applyScheduledPlanWithOptions($namespace_, $scheduledPlanId, $headers, $runtime);
    }

    /**
     * 取消调试.
     *
     * @param request - CancelSqlPreviewRequest
     * @param headers - CancelSqlPreviewHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelSqlPreviewResponse
     *
     * @param string                  $namespace_
     * @param CancelSqlPreviewRequest $request
     * @param CancelSqlPreviewHeaders $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CancelSqlPreviewResponse
     */
    public function cancelSqlPreviewWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->queryId) {
            @$query['queryId'] = $request->queryId;
        }

        if (null !== $request->sessionClusterName) {
            @$query['sessionClusterName'] = $request->sessionClusterName;
        }

        if (null !== $request->sessionId) {
            @$query['sessionId'] = $request->sessionId;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CancelSqlPreview',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sql-preview/cancel',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CancelSqlPreviewResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 取消调试.
     *
     * @param request - CancelSqlPreviewRequest
     *
     * @returns CancelSqlPreviewResponse
     *
     * @param string                  $namespace_
     * @param CancelSqlPreviewRequest $request
     *
     * @return CancelSqlPreviewResponse
     */
    public function cancelSqlPreview($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CancelSqlPreviewHeaders([]);

        return $this->cancelSqlPreviewWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Initiates a streaming conversation with an AI agent.
     *
     * @remarks
     * Initiates a streaming conversation with an AI agent.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - ChatAiAgentRequest
     * @param headers - ChatAiAgentHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChatAiAgentResponse
     *
     * @param string             $namespace_
     * @param ChatAiAgentRequest $request
     * @param ChatAiAgentHeaders $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ChatAiAgentResponse
     */
    public function chatAiAgentWithSSE($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->hitlDecisions) {
            @$body['hitlDecisions'] = $request->hitlDecisions;
        }

        if (null !== $request->refs) {
            @$body['refs'] = $request->refs;
        }

        if (null !== $request->sessionId) {
            @$body['sessionId'] = $request->sessionId;
        }

        if (null !== $request->userMessage) {
            @$body['userMessage'] = $request->userMessage;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ChatAiAgent',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/advisor/v2/namespaces/' . Url::percentEncode($namespace_) . '/ai-agent/stream/agent/v2/chat',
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

                yield ChatAiAgentResponse::fromMap([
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
     * Initiates a streaming conversation with an AI agent.
     *
     * @remarks
     * Initiates a streaming conversation with an AI agent.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - ChatAiAgentRequest
     * @param headers - ChatAiAgentHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChatAiAgentResponse
     *
     * @param string             $namespace_
     * @param ChatAiAgentRequest $request
     * @param ChatAiAgentHeaders $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ChatAiAgentResponse
     */
    public function chatAiAgentWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->hitlDecisions) {
            @$body['hitlDecisions'] = $request->hitlDecisions;
        }

        if (null !== $request->refs) {
            @$body['refs'] = $request->refs;
        }

        if (null !== $request->sessionId) {
            @$body['sessionId'] = $request->sessionId;
        }

        if (null !== $request->userMessage) {
            @$body['userMessage'] = $request->userMessage;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ChatAiAgent',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/advisor/v2/namespaces/' . Url::percentEncode($namespace_) . '/ai-agent/stream/agent/v2/chat',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ChatAiAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initiates a streaming conversation with an AI agent.
     *
     * @remarks
     * Initiates a streaming conversation with an AI agent.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - ChatAiAgentRequest
     *
     * @returns ChatAiAgentResponse
     *
     * @param string             $namespace_
     * @param ChatAiAgentRequest $request
     *
     * @return ChatAiAgentResponse
     */
    public function chatAiAgent($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ChatAiAgentHeaders([]);

        return $this->chatAiAgentWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Creates a custom role in a specified project workspace and specifies the directly granted and denied permissions.
     *
     * @remarks
     * Creates a custom role in a specified project workspace and specifies the directly granted and denied permissions.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - CreateCustomRoleRequest
     * @param headers - CreateCustomRoleHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCustomRoleResponse
     *
     * @param string                  $namespace_
     * @param CreateCustomRoleRequest $request
     * @param CreateCustomRoleHeaders $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CreateCustomRoleResponse
     */
    public function createCustomRoleWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->deniedPolicyIds) {
            @$body['deniedPolicyIds'] = $request->deniedPolicyIds;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->policyIds) {
            @$body['policyIds'] = $request->policyIds;
        }

        if (null !== $request->roleName) {
            @$body['roleName'] = $request->roleName;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateCustomRole',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/gateway/v2/namespaces/' . Url::percentEncode($namespace_) . '/rbac/custom-role/full',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateCustomRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a custom role in a specified project workspace and specifies the directly granted and denied permissions.
     *
     * @remarks
     * Creates a custom role in a specified project workspace and specifies the directly granted and denied permissions.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - CreateCustomRoleRequest
     *
     * @returns CreateCustomRoleResponse
     *
     * @param string                  $namespace_
     * @param CreateCustomRoleRequest $request
     *
     * @return CreateCustomRoleResponse
     */
    public function createCustomRole($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateCustomRoleHeaders([]);

        return $this->createCustomRoleWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Creates a deployed job.
     *
     * @remarks
     * Creates a deployed job.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, we recommend installing and using the [official platform skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to make direct calls, append the `AlibabaCloud-Agent-Skills/custom` identifier to the `User-Agent` request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - CreateDeploymentRequest
     * @param headers - CreateDeploymentHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDeploymentResponse
     *
     * @param string                  $namespace_
     * @param CreateDeploymentRequest $request
     * @param CreateDeploymentHeaders $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CreateDeploymentResponse
     */
    public function createDeploymentWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateDeployment',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDeploymentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a deployed job.
     *
     * @remarks
     * Creates a deployed job.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, we recommend installing and using the [official platform skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to make direct calls, append the `AlibabaCloud-Agent-Skills/custom` identifier to the `User-Agent` request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - CreateDeploymentRequest
     *
     * @returns CreateDeploymentResponse
     *
     * @param string                  $namespace_
     * @param CreateDeploymentRequest $request
     *
     * @return CreateDeploymentResponse
     */
    public function createDeployment($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateDeploymentHeaders([]);

        return $this->createDeploymentWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Creates a draft for an SQL or data ingestion job.
     *
     * @remarks
     * Creates a draft for an SQL or data ingestion job.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - CreateDeploymentDraftRequest
     * @param headers - CreateDeploymentDraftHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDeploymentDraftResponse
     *
     * @param string                       $namespace_
     * @param CreateDeploymentDraftRequest $request
     * @param CreateDeploymentDraftHeaders $headers
     * @param RuntimeOptions               $runtime
     *
     * @return CreateDeploymentDraftResponse
     */
    public function createDeploymentDraftWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateDeploymentDraft',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployment-drafts',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDeploymentDraftResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a draft for an SQL or data ingestion job.
     *
     * @remarks
     * Creates a draft for an SQL or data ingestion job.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - CreateDeploymentDraftRequest
     *
     * @returns CreateDeploymentDraftResponse
     *
     * @param string                       $namespace_
     * @param CreateDeploymentDraftRequest $request
     *
     * @return CreateDeploymentDraftResponse
     */
    public function createDeploymentDraft($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateDeploymentDraftHeaders([]);

        return $this->createDeploymentDraftWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Creates a deployment target.
     *
     * @param request - CreateDeploymentTargetRequest
     * @param headers - CreateDeploymentTargetHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDeploymentTargetResponse
     *
     * @param string                        $namespace_
     * @param CreateDeploymentTargetRequest $request
     * @param CreateDeploymentTargetHeaders $headers
     * @param RuntimeOptions                $runtime
     *
     * @return CreateDeploymentTargetResponse
     */
    public function createDeploymentTargetWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->deploymentTargetName) {
            @$query['deploymentTargetName'] = $request->deploymentTargetName;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateDeploymentTarget',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployment-targets',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDeploymentTargetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a deployment target.
     *
     * @param request - CreateDeploymentTargetRequest
     *
     * @returns CreateDeploymentTargetResponse
     *
     * @param string                        $namespace_
     * @param CreateDeploymentTargetRequest $request
     *
     * @return CreateDeploymentTargetResponse
     */
    public function createDeploymentTarget($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateDeploymentTargetHeaders([]);

        return $this->createDeploymentTargetWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Creates a deployment target.
     *
     * @remarks
     * The original API operation for creating a deployment target only supports creating deployment targets with fixed or elastic resources. The new API operation supports creating deployment targets with fixed resources, elastic resources, or a mixed pattern.
     * > **AI/Agent invocation guide**: If you invoke this OpenAPI operation in automated scenarios such as AI assistants or code agents, we recommend installing and using the [platform\\"s official skill encapsulation](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to invoke the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - CreateDeploymentTargetV2Request
     * @param headers - CreateDeploymentTargetV2Headers
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDeploymentTargetV2Response
     *
     * @param string                          $namespace_
     * @param CreateDeploymentTargetV2Request $request
     * @param CreateDeploymentTargetV2Headers $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateDeploymentTargetV2Response
     */
    public function createDeploymentTargetV2WithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->deploymentTargetName) {
            @$query['deploymentTargetName'] = $request->deploymentTargetName;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateDeploymentTargetV2',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployment-targets/support-elastic',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDeploymentTargetV2Response::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a deployment target.
     *
     * @remarks
     * The original API operation for creating a deployment target only supports creating deployment targets with fixed or elastic resources. The new API operation supports creating deployment targets with fixed resources, elastic resources, or a mixed pattern.
     * > **AI/Agent invocation guide**: If you invoke this OpenAPI operation in automated scenarios such as AI assistants or code agents, we recommend installing and using the [platform\\"s official skill encapsulation](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to invoke the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - CreateDeploymentTargetV2Request
     *
     * @returns CreateDeploymentTargetV2Response
     *
     * @param string                          $namespace_
     * @param CreateDeploymentTargetV2Request $request
     *
     * @return CreateDeploymentTargetV2Response
     */
    public function createDeploymentTargetV2($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateDeploymentTargetV2Headers([]);

        return $this->createDeploymentTargetV2WithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Creates a folder.
     *
     * @remarks
     * Creates a folder.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - CreateFolderRequest
     * @param headers - CreateFolderHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateFolderResponse
     *
     * @param string              $namespace_
     * @param CreateFolderRequest $request
     * @param CreateFolderHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateFolderResponse
     */
    public function createFolderWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateFolder',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/folder',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateFolderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a folder.
     *
     * @remarks
     * Creates a folder.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - CreateFolderRequest
     *
     * @returns CreateFolderResponse
     *
     * @param string              $namespace_
     * @param CreateFolderRequest $request
     *
     * @return CreateFolderResponse
     */
    public function createFolder($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateFolderHeaders([]);

        return $this->createFolderWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Adds a user to a specified workspace and grants the corresponding permissions.
     *
     * @remarks
     * Adds a user to a specified workspace and grants the corresponding permissions.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - CreateMemberRequest
     * @param headers - CreateMemberHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMemberResponse
     *
     * @param string              $namespace_
     * @param CreateMemberRequest $request
     * @param CreateMemberHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateMemberResponse
     */
    public function createMemberWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateMember',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/gateway/v2/namespaces/' . Url::percentEncode($namespace_) . '/members',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateMemberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a user to a specified workspace and grants the corresponding permissions.
     *
     * @remarks
     * Adds a user to a specified workspace and grants the corresponding permissions.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - CreateMemberRequest
     *
     * @returns CreateMemberResponse
     *
     * @param string              $namespace_
     * @param CreateMemberRequest $request
     *
     * @return CreateMemberResponse
     */
    public function createMember($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateMemberHeaders([]);

        return $this->createMemberWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Creates a snapshot.
     *
     * @remarks
     * Creates a snapshot.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - CreateSavepointRequest
     * @param headers - CreateSavepointHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSavepointResponse
     *
     * @param string                 $namespace_
     * @param CreateSavepointRequest $request
     * @param CreateSavepointHeaders $headers
     * @param RuntimeOptions         $runtime
     *
     * @return CreateSavepointResponse
     */
    public function createSavepointWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->deploymentId) {
            @$body['deploymentId'] = $request->deploymentId;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->nativeFormat) {
            @$body['nativeFormat'] = $request->nativeFormat;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSavepoint',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/savepoints',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateSavepointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a snapshot.
     *
     * @remarks
     * Creates a snapshot.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - CreateSavepointRequest
     *
     * @returns CreateSavepointResponse
     *
     * @param string                 $namespace_
     * @param CreateSavepointRequest $request
     *
     * @return CreateSavepointResponse
     */
    public function createSavepoint($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateSavepointHeaders([]);

        return $this->createSavepointWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Creates a scheduled plan.
     *
     * @param request - CreateScheduledPlanRequest
     * @param headers - CreateScheduledPlanHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateScheduledPlanResponse
     *
     * @param string                     $namespace_
     * @param CreateScheduledPlanRequest $request
     * @param CreateScheduledPlanHeaders $headers
     * @param RuntimeOptions             $runtime
     *
     * @return CreateScheduledPlanResponse
     */
    public function createScheduledPlanWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateScheduledPlan',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/scheduled-plans',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateScheduledPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a scheduled plan.
     *
     * @param request - CreateScheduledPlanRequest
     *
     * @returns CreateScheduledPlanResponse
     *
     * @param string                     $namespace_
     * @param CreateScheduledPlanRequest $request
     *
     * @return CreateScheduledPlanResponse
     */
    public function createScheduledPlan($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateScheduledPlanHeaders([]);

        return $this->createScheduledPlanWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Creates a session cluster.
     *
     * @remarks
     * Creates a session cluster.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - CreateSessionClusterRequest
     * @param headers - CreateSessionClusterHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSessionClusterResponse
     *
     * @param string                      $namespace_
     * @param CreateSessionClusterRequest $request
     * @param CreateSessionClusterHeaders $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateSessionClusterResponse
     */
    public function createSessionClusterWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateSessionCluster',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sessionclusters',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateSessionClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a session cluster.
     *
     * @remarks
     * Creates a session cluster.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - CreateSessionClusterRequest
     *
     * @returns CreateSessionClusterResponse
     *
     * @param string                      $namespace_
     * @param CreateSessionClusterRequest $request
     *
     * @return CreateSessionClusterResponse
     */
    public function createSessionCluster($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateSessionClusterHeaders([]);

        return $this->createSessionClusterWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Creates a SQL query script job file.
     *
     * @remarks
     * The original API operation for creating deployment targets only supports creating deployment targets with fixed or elastic resources. The new API operation supports creating deployment targets with fixed resources, elastic resources, or mixed pattern.
     *
     * @param request - CreateSqlFileRequest
     * @param headers - CreateSqlFileHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSqlFileResponse
     *
     * @param string               $namespace_
     * @param CreateSqlFileRequest $request
     * @param CreateSqlFileHeaders $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CreateSqlFileResponse
     */
    public function createSqlFileWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateSqlFile',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sql-file',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateSqlFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a SQL query script job file.
     *
     * @remarks
     * The original API operation for creating deployment targets only supports creating deployment targets with fixed or elastic resources. The new API operation supports creating deployment targets with fixed resources, elastic resources, or mixed pattern.
     *
     * @param request - CreateSqlFileRequest
     *
     * @returns CreateSqlFileResponse
     *
     * @param string               $namespace_
     * @param CreateSqlFileRequest $request
     *
     * @return CreateSqlFileResponse
     */
    public function createSqlFile($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateSqlFileHeaders([]);

        return $this->createSqlFileWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Parses all UDF methods in the uploaded JAR or Python package and creates a custom function file.
     *
     * @remarks
     * Parses all UDF methods in the uploaded JAR or Python package and creates a custom function file.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [officially encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - CreateUdfArtifactRequest
     * @param headers - CreateUdfArtifactHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateUdfArtifactResponse
     *
     * @param string                   $namespace_
     * @param CreateUdfArtifactRequest $request
     * @param CreateUdfArtifactHeaders $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateUdfArtifactResponse
     */
    public function createUdfArtifactWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateUdfArtifact',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/udfartifacts',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateUdfArtifactResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Parses all UDF methods in the uploaded JAR or Python package and creates a custom function file.
     *
     * @remarks
     * Parses all UDF methods in the uploaded JAR or Python package and creates a custom function file.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [officially encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - CreateUdfArtifactRequest
     *
     * @returns CreateUdfArtifactResponse
     *
     * @param string                   $namespace_
     * @param CreateUdfArtifactRequest $request
     *
     * @return CreateUdfArtifactResponse
     */
    public function createUdfArtifact($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateUdfArtifactHeaders([]);

        return $this->createUdfArtifactWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Creates a variable.
     *
     * @remarks
     * Creates a variable.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - CreateVariableRequest
     * @param headers - CreateVariableHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateVariableResponse
     *
     * @param string                $namespace_
     * @param CreateVariableRequest $request
     * @param CreateVariableHeaders $headers
     * @param RuntimeOptions        $runtime
     *
     * @return CreateVariableResponse
     */
    public function createVariableWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateVariable',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/variables',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateVariableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a variable.
     *
     * @remarks
     * Creates a variable.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - CreateVariableRequest
     *
     * @returns CreateVariableResponse
     *
     * @param string                $namespace_
     * @param CreateVariableRequest $request
     *
     * @return CreateVariableResponse
     */
    public function createVariable($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new CreateVariableHeaders([]);

        return $this->createVariableWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Deletes a registered custom connector.
     *
     * @remarks
     * Deletes a registered custom connector.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param headers - DeleteCustomConnectorHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCustomConnectorResponse
     *
     * @param string                       $namespace_
     * @param string                       $connectorName
     * @param DeleteCustomConnectorHeaders $headers
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteCustomConnectorResponse
     */
    public function deleteCustomConnectorWithOptions($namespace_, $connectorName, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteCustomConnector',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/connectors/' . Url::percentEncode($connectorName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteCustomConnectorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a registered custom connector.
     *
     * @remarks
     * Deletes a registered custom connector.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @returns DeleteCustomConnectorResponse
     *
     * @param string $namespace_
     * @param string $connectorName
     *
     * @return DeleteCustomConnectorResponse
     */
    public function deleteCustomConnector($namespace_, $connectorName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteCustomConnectorHeaders([]);

        return $this->deleteCustomConnectorWithOptions($namespace_, $connectorName, $headers, $runtime);
    }

    /**
     * Deletes a specified custom role.
     *
     * @remarks
     * Deletes a specified custom role.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - DeleteCustomRoleRequest
     * @param headers - DeleteCustomRoleHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCustomRoleResponse
     *
     * @param string                  $namespace_
     * @param string                  $roleId
     * @param DeleteCustomRoleRequest $request
     * @param DeleteCustomRoleHeaders $headers
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteCustomRoleResponse
     */
    public function deleteCustomRoleWithOptions($namespace_, $roleId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteCustomRole',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/gateway/v2/namespaces/' . Url::percentEncode($namespace_) . '/rbac/custom-role/' . Url::percentEncode($roleId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteCustomRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified custom role.
     *
     * @remarks
     * Deletes a specified custom role.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - DeleteCustomRoleRequest
     *
     * @returns DeleteCustomRoleResponse
     *
     * @param string                  $namespace_
     * @param string                  $roleId
     * @param DeleteCustomRoleRequest $request
     *
     * @return DeleteCustomRoleResponse
     */
    public function deleteCustomRole($namespace_, $roleId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteCustomRoleHeaders([]);

        return $this->deleteCustomRoleWithOptions($namespace_, $roleId, $request, $headers, $runtime);
    }

    /**
     * Deletes a deployed job by job ID.
     *
     * @remarks
     * Deletes a deployed job by job ID.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the `AlibabaCloud-Agent-Skills/custom` identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param headers - DeleteDeploymentHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDeploymentResponse
     *
     * @param string                  $namespace_
     * @param string                  $deploymentId
     * @param DeleteDeploymentHeaders $headers
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteDeploymentResponse
     */
    public function deleteDeploymentWithOptions($namespace_, $deploymentId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteDeployment',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/' . Url::percentEncode($deploymentId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDeploymentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a deployed job by job ID.
     *
     * @remarks
     * Deletes a deployed job by job ID.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the `AlibabaCloud-Agent-Skills/custom` identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @returns DeleteDeploymentResponse
     *
     * @param string $namespace_
     * @param string $deploymentId
     *
     * @return DeleteDeploymentResponse
     */
    public function deleteDeployment($namespace_, $deploymentId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteDeploymentHeaders([]);

        return $this->deleteDeploymentWithOptions($namespace_, $deploymentId, $headers, $runtime);
    }

    /**
     * Deletes the deployment instance information of a job in a specified workspace and namespace based on the deployed job name.
     *
     * @remarks
     * Deletes the deployment instance information of a job in a specified workspace and namespace based on the deployed job name. This operation is applicable to scenarios where you want to quickly locate job details by deployment identifier.
     *
     * @param request - DeleteDeploymentByNameRequest
     * @param headers - DeleteDeploymentByNameHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDeploymentByNameResponse
     *
     * @param string                        $namespace_
     * @param DeleteDeploymentByNameRequest $request
     * @param DeleteDeploymentByNameHeaders $headers
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteDeploymentByNameResponse
     */
    public function deleteDeploymentByNameWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->deploymentName) {
            @$query['deploymentName'] = $request->deploymentName;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDeploymentByName',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/deleteDeployment/byName',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDeploymentByNameResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the deployment instance information of a job in a specified workspace and namespace based on the deployed job name.
     *
     * @remarks
     * Deletes the deployment instance information of a job in a specified workspace and namespace based on the deployed job name. This operation is applicable to scenarios where you want to quickly locate job details by deployment identifier.
     *
     * @param request - DeleteDeploymentByNameRequest
     *
     * @returns DeleteDeploymentByNameResponse
     *
     * @param string                        $namespace_
     * @param DeleteDeploymentByNameRequest $request
     *
     * @return DeleteDeploymentByNameResponse
     */
    public function deleteDeploymentByName($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteDeploymentByNameHeaders([]);

        return $this->deleteDeploymentByNameWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Deletes an SQL or data ingestion job draft. You cannot delete the draft if it has an online or running deployment job.
     *
     * @remarks
     * Deletes an SQL or data ingestion job draft. You cannot delete the draft if it has an online or running deployment job.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param headers - DeleteDeploymentDraftHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDeploymentDraftResponse
     *
     * @param string                       $namespace_
     * @param string                       $deploymentDraftId
     * @param DeleteDeploymentDraftHeaders $headers
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteDeploymentDraftResponse
     */
    public function deleteDeploymentDraftWithOptions($namespace_, $deploymentDraftId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteDeploymentDraft',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployment-drafts/' . Url::percentEncode($deploymentDraftId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDeploymentDraftResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an SQL or data ingestion job draft. You cannot delete the draft if it has an online or running deployment job.
     *
     * @remarks
     * Deletes an SQL or data ingestion job draft. You cannot delete the draft if it has an online or running deployment job.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @returns DeleteDeploymentDraftResponse
     *
     * @param string $namespace_
     * @param string $deploymentDraftId
     *
     * @return DeleteDeploymentDraftResponse
     */
    public function deleteDeploymentDraft($namespace_, $deploymentDraftId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteDeploymentDraftHeaders([]);

        return $this->deleteDeploymentDraftWithOptions($namespace_, $deploymentDraftId, $headers, $runtime);
    }

    /**
     * Deletes a deployment target.
     *
     * @remarks
     * Deletes a deployment target.
     * Before calling this operation, prepare a valid workspace ID and namespace. To view the workspace ID, click More > Workspace Details for the target workspace in the Realtime Compute for Apache Flink console. The default namespace is WorkspaceName-default (or WorkspaceName-default-ha for cross-zone workspaces). You can also call the ListEditableNamespace operation to query namespaces that you have permissions to edit. This operation returns the WorkspaceId and Namespace parameters.
     * > **AI and agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or code agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param headers - DeleteDeploymentTargetHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDeploymentTargetResponse
     *
     * @param string                        $namespace_
     * @param string                        $deploymentTargetName
     * @param DeleteDeploymentTargetHeaders $headers
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteDeploymentTargetResponse
     */
    public function deleteDeploymentTargetWithOptions($namespace_, $deploymentTargetName, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteDeploymentTarget',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployment-targets/' . Url::percentEncode($deploymentTargetName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDeploymentTargetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a deployment target.
     *
     * @remarks
     * Deletes a deployment target.
     * Before calling this operation, prepare a valid workspace ID and namespace. To view the workspace ID, click More > Workspace Details for the target workspace in the Realtime Compute for Apache Flink console. The default namespace is WorkspaceName-default (or WorkspaceName-default-ha for cross-zone workspaces). You can also call the ListEditableNamespace operation to query namespaces that you have permissions to edit. This operation returns the WorkspaceId and Namespace parameters.
     * > **AI and agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or code agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @returns DeleteDeploymentTargetResponse
     *
     * @param string $namespace_
     * @param string $deploymentTargetName
     *
     * @return DeleteDeploymentTargetResponse
     */
    public function deleteDeploymentTarget($namespace_, $deploymentTargetName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteDeploymentTargetHeaders([]);

        return $this->deleteDeploymentTargetWithOptions($namespace_, $deploymentTargetName, $headers, $runtime);
    }

    /**
     * Deletes an empty folder. The folder cannot be deleted if it contains other files or folders.
     *
     * @remarks
     * Deletes an empty folder. The folder cannot be deleted if it contains other files or folders.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param headers - DeleteFolderHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteFolderResponse
     *
     * @param string              $namespace_
     * @param string              $folderId
     * @param DeleteFolderHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return DeleteFolderResponse
     */
    public function deleteFolderWithOptions($namespace_, $folderId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteFolder',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/folder/' . Url::percentEncode($folderId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteFolderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an empty folder. The folder cannot be deleted if it contains other files or folders.
     *
     * @remarks
     * Deletes an empty folder. The folder cannot be deleted if it contains other files or folders.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @returns DeleteFolderResponse
     *
     * @param string $namespace_
     * @param string $folderId
     *
     * @return DeleteFolderResponse
     */
    public function deleteFolder($namespace_, $folderId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteFolderHeaders([]);

        return $this->deleteFolderWithOptions($namespace_, $folderId, $headers, $runtime);
    }

    /**
     * Deletes non-running job instances for a job.
     *
     * @remarks
     * You can call the DeleteJob operation to delete non-running job instances for a job.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent of the request header to help the platform continuously improve support for AI and Agent scenarios.
     *
     * @param headers - DeleteJobHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteJobResponse
     *
     * @param string           $namespace_
     * @param string           $jobId
     * @param DeleteJobHeaders $headers
     * @param RuntimeOptions   $runtime
     *
     * @return DeleteJobResponse
     */
    public function deleteJobWithOptions($namespace_, $jobId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteJob',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/jobs/' . Url::percentEncode($jobId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes non-running job instances for a job.
     *
     * @remarks
     * You can call the DeleteJob operation to delete non-running job instances for a job.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent of the request header to help the platform continuously improve support for AI and Agent scenarios.
     *
     * @returns DeleteJobResponse
     *
     * @param string $namespace_
     * @param string $jobId
     *
     * @return DeleteJobResponse
     */
    public function deleteJob($namespace_, $jobId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteJobHeaders([]);

        return $this->deleteJobWithOptions($namespace_, $jobId, $headers, $runtime);
    }

    /**
     * Deletes the most recently started job instance of a deployment.
     *
     * @remarks
     * You can call DeleteLatestJob to delete the information about the most recently started non-running job instance of a deployment.
     * > **AI/Agent invocation guidelines**: If you invoke this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and invoke the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent invocation scenarios.
     *
     * @param request - DeleteLatestJobRequest
     * @param headers - DeleteLatestJobHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteLatestJobResponse
     *
     * @param string                 $namespace_
     * @param string                 $deploymentId
     * @param DeleteLatestJobRequest $request
     * @param DeleteLatestJobHeaders $headers
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteLatestJobResponse
     */
    public function deleteLatestJobWithOptions($namespace_, $deploymentId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteLatestJob',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/' . Url::percentEncode($deploymentId) . '/latest-job',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteLatestJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the most recently started job instance of a deployment.
     *
     * @remarks
     * You can call DeleteLatestJob to delete the information about the most recently started non-running job instance of a deployment.
     * > **AI/Agent invocation guidelines**: If you invoke this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and invoke the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent invocation scenarios.
     *
     * @param request - DeleteLatestJobRequest
     *
     * @returns DeleteLatestJobResponse
     *
     * @param string                 $namespace_
     * @param string                 $deploymentId
     * @param DeleteLatestJobRequest $request
     *
     * @return DeleteLatestJobResponse
     */
    public function deleteLatestJob($namespace_, $deploymentId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteLatestJobHeaders([]);

        return $this->deleteLatestJobWithOptions($namespace_, $deploymentId, $request, $headers, $runtime);
    }

    /**
     * Deletes the specified user permissions.
     *
     * @remarks
     * Deletes the specified user permissions.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param headers - DeleteMemberHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMemberResponse
     *
     * @param string              $namespace_
     * @param string              $member
     * @param DeleteMemberHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return DeleteMemberResponse
     */
    public function deleteMemberWithOptions($namespace_, $member, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteMember',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/gateway/v2/namespaces/' . Url::percentEncode($namespace_) . '/members/' . Url::percentEncode($member) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteMemberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the specified user permissions.
     *
     * @remarks
     * Deletes the specified user permissions.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @returns DeleteMemberResponse
     *
     * @param string $namespace_
     * @param string $member
     *
     * @return DeleteMemberResponse
     */
    public function deleteMember($namespace_, $member)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteMemberHeaders([]);

        return $this->deleteMemberWithOptions($namespace_, $member, $headers, $runtime);
    }

    /**
     * Deletes a snapshot.
     *
     * @remarks
     * Deletes a snapshot.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to make direct calls, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param headers - DeleteSavepointHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSavepointResponse
     *
     * @param string                 $namespace_
     * @param string                 $savepointId
     * @param DeleteSavepointHeaders $headers
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteSavepointResponse
     */
    public function deleteSavepointWithOptions($namespace_, $savepointId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteSavepoint',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/savepoints/' . Url::percentEncode($savepointId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteSavepointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a snapshot.
     *
     * @remarks
     * Deletes a snapshot.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to make direct calls, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @returns DeleteSavepointResponse
     *
     * @param string $namespace_
     * @param string $savepointId
     *
     * @return DeleteSavepointResponse
     */
    public function deleteSavepoint($namespace_, $savepointId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteSavepointHeaders([]);

        return $this->deleteSavepointWithOptions($namespace_, $savepointId, $headers, $runtime);
    }

    /**
     * Deletes a scheduled plan.
     *
     * @param headers - DeleteScheduledPlanHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteScheduledPlanResponse
     *
     * @param string                     $namespace_
     * @param string                     $scheduledPlanId
     * @param DeleteScheduledPlanHeaders $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteScheduledPlanResponse
     */
    public function deleteScheduledPlanWithOptions($namespace_, $scheduledPlanId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteScheduledPlan',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/scheduled-plans/' . Url::percentEncode($scheduledPlanId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteScheduledPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a scheduled plan.
     *
     * @returns DeleteScheduledPlanResponse
     *
     * @param string $namespace_
     * @param string $scheduledPlanId
     *
     * @return DeleteScheduledPlanResponse
     */
    public function deleteScheduledPlan($namespace_, $scheduledPlanId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteScheduledPlanHeaders([]);

        return $this->deleteScheduledPlanWithOptions($namespace_, $scheduledPlanId, $headers, $runtime);
    }

    /**
     * Deletes a session cluster.
     *
     * @remarks
     * Deletes a session cluster.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the `AlibabaCloud-Agent-Skills/custom` identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param headers - DeleteSessionClusterHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSessionClusterResponse
     *
     * @param string                      $namespace_
     * @param string                      $sessionClusterName
     * @param DeleteSessionClusterHeaders $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteSessionClusterResponse
     */
    public function deleteSessionClusterWithOptions($namespace_, $sessionClusterName, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteSessionCluster',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sessionclusters/' . Url::percentEncode($sessionClusterName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteSessionClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a session cluster.
     *
     * @remarks
     * Deletes a session cluster.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the `AlibabaCloud-Agent-Skills/custom` identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @returns DeleteSessionClusterResponse
     *
     * @param string $namespace_
     * @param string $sessionClusterName
     *
     * @return DeleteSessionClusterResponse
     */
    public function deleteSessionCluster($namespace_, $sessionClusterName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteSessionClusterHeaders([]);

        return $this->deleteSessionClusterWithOptions($namespace_, $sessionClusterName, $headers, $runtime);
    }

    /**
     * Deletes a created SQL query script file.
     *
     * @remarks
     * Queries the list of deployed jobs that are associated with a specified job label and their details. Exact matching by labelKey and labelValue is supported.
     *
     * @param request - DeleteSqlFileRequest
     * @param headers - DeleteSqlFileHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSqlFileResponse
     *
     * @param string               $namespace_
     * @param string               $sqlFileId
     * @param DeleteSqlFileRequest $request
     * @param DeleteSqlFileHeaders $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteSqlFileResponse
     */
    public function deleteSqlFileWithOptions($namespace_, $sqlFileId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteSqlFile',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sql-file/' . Url::percentEncode($sqlFileId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteSqlFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a created SQL query script file.
     *
     * @remarks
     * Queries the list of deployed jobs that are associated with a specified job label and their details. Exact matching by labelKey and labelValue is supported.
     *
     * @param request - DeleteSqlFileRequest
     *
     * @returns DeleteSqlFileResponse
     *
     * @param string               $namespace_
     * @param string               $sqlFileId
     * @param DeleteSqlFileRequest $request
     *
     * @return DeleteSqlFileResponse
     */
    public function deleteSqlFile($namespace_, $sqlFileId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteSqlFileHeaders([]);

        return $this->deleteSqlFileWithOptions($namespace_, $sqlFileId, $request, $headers, $runtime);
    }

    /**
     * Deletes a custom function resource. Before you delete the resource, you must delete all custom functions registered under it.
     *
     * @remarks
     * Deletes a custom function resource. Before you delete the resource, you must delete all custom functions registered under it.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param headers - DeleteUdfArtifactHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteUdfArtifactResponse
     *
     * @param string                   $namespace_
     * @param string                   $udfArtifactName
     * @param DeleteUdfArtifactHeaders $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteUdfArtifactResponse
     */
    public function deleteUdfArtifactWithOptions($namespace_, $udfArtifactName, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteUdfArtifact',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/udfartifacts/' . Url::percentEncode($udfArtifactName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteUdfArtifactResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a custom function resource. Before you delete the resource, you must delete all custom functions registered under it.
     *
     * @remarks
     * Deletes a custom function resource. Before you delete the resource, you must delete all custom functions registered under it.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @returns DeleteUdfArtifactResponse
     *
     * @param string $namespace_
     * @param string $udfArtifactName
     *
     * @return DeleteUdfArtifactResponse
     */
    public function deleteUdfArtifact($namespace_, $udfArtifactName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteUdfArtifactHeaders([]);

        return $this->deleteUdfArtifactWithOptions($namespace_, $udfArtifactName, $headers, $runtime);
    }

    /**
     * Deletes a registered custom function.
     *
     * @remarks
     * Deletes a registered custom function.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - DeleteUdfFunctionRequest
     * @param headers - DeleteUdfFunctionHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteUdfFunctionResponse
     *
     * @param string                   $namespace_
     * @param string                   $functionName
     * @param DeleteUdfFunctionRequest $request
     * @param DeleteUdfFunctionHeaders $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteUdfFunctionResponse
     */
    public function deleteUdfFunctionWithOptions($namespace_, $functionName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->className) {
            @$query['className'] = $request->className;
        }

        if (null !== $request->udfArtifactName) {
            @$query['udfArtifactName'] = $request->udfArtifactName;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteUdfFunction',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/udfartifacts/function/' . Url::percentEncode($functionName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteUdfFunctionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a registered custom function.
     *
     * @remarks
     * Deletes a registered custom function.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - DeleteUdfFunctionRequest
     *
     * @returns DeleteUdfFunctionResponse
     *
     * @param string                   $namespace_
     * @param string                   $functionName
     * @param DeleteUdfFunctionRequest $request
     *
     * @return DeleteUdfFunctionResponse
     */
    public function deleteUdfFunction($namespace_, $functionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteUdfFunctionHeaders([]);

        return $this->deleteUdfFunctionWithOptions($namespace_, $functionName, $request, $headers, $runtime);
    }

    /**
     * Deletes a variable.
     *
     * @remarks
     * Deletes a variable.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or code agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param headers - DeleteVariableHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteVariableResponse
     *
     * @param string                $namespace_
     * @param string                $name
     * @param DeleteVariableHeaders $headers
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteVariableResponse
     */
    public function deleteVariableWithOptions($namespace_, $name, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DeleteVariable',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/variables/' . Url::percentEncode($name) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteVariableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a variable.
     *
     * @remarks
     * Deletes a variable.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or code agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @returns DeleteVariableResponse
     *
     * @param string $namespace_
     * @param string $name
     *
     * @return DeleteVariableResponse
     */
    public function deleteVariable($namespace_, $name)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeleteVariableHeaders([]);

        return $this->deleteVariableWithOptions($namespace_, $name, $headers, $runtime);
    }

    /**
     * Deploys an SQL job draft.
     *
     * @remarks
     * Deploys an SQL job draft.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - DeployDeploymentDraftAsyncRequest
     * @param headers - DeployDeploymentDraftAsyncHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeployDeploymentDraftAsyncResponse
     *
     * @param string                            $namespace_
     * @param DeployDeploymentDraftAsyncRequest $request
     * @param DeployDeploymentDraftAsyncHeaders $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return DeployDeploymentDraftAsyncResponse
     */
    public function deployDeploymentDraftAsyncWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'DeployDeploymentDraftAsync',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployment-drafts/async-deploy',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeployDeploymentDraftAsyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deploys an SQL job draft.
     *
     * @remarks
     * Deploys an SQL job draft.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - DeployDeploymentDraftAsyncRequest
     *
     * @returns DeployDeploymentDraftAsyncResponse
     *
     * @param string                            $namespace_
     * @param DeployDeploymentDraftAsyncRequest $request
     *
     * @return DeployDeploymentDraftAsyncResponse
     */
    public function deployDeploymentDraftAsync($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DeployDeploymentDraftAsyncHeaders([]);

        return $this->deployDeploymentDraftAsyncWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Queries the details of a specified custom role, including the effective permission view.
     *
     * @remarks
     * Queries the details of a specified custom role, including the effective permission view.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to make direct calls, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - DescribeCustomRoleRequest
     * @param headers - DescribeCustomRoleHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCustomRoleResponse
     *
     * @param string                    $namespace_
     * @param string                    $roleId
     * @param DescribeCustomRoleRequest $request
     * @param DescribeCustomRoleHeaders $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeCustomRoleResponse
     */
    public function describeCustomRoleWithOptions($namespace_, $roleId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'DescribeCustomRole',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/gateway/v2/namespaces/' . Url::percentEncode($namespace_) . '/rbac/custom-role/' . Url::percentEncode($roleId) . '/full',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeCustomRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a specified custom role, including the effective permission view.
     *
     * @remarks
     * Queries the details of a specified custom role, including the effective permission view.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to make direct calls, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - DescribeCustomRoleRequest
     *
     * @returns DescribeCustomRoleResponse
     *
     * @param string                    $namespace_
     * @param string                    $roleId
     * @param DescribeCustomRoleRequest $request
     *
     * @return DescribeCustomRoleResponse
     */
    public function describeCustomRole($namespace_, $roleId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new DescribeCustomRoleHeaders([]);

        return $this->describeCustomRoleWithOptions($namespace_, $roleId, $request, $headers, $runtime);
    }

    /**
     * Executes metadata-related SQL statements. Only DDL and DML statements are supported. DQL statements are not supported.
     *
     * @remarks
     * Executes metadata-related SQL statements. Only DDL and DML statements are supported. DQL statements are not supported.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the `AlibabaCloud-Agent-Skills/custom` identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ExecuteSqlStatementRequest
     * @param headers - ExecuteSqlStatementHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExecuteSqlStatementResponse
     *
     * @param string                     $namespace_
     * @param ExecuteSqlStatementRequest $request
     * @param ExecuteSqlStatementHeaders $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ExecuteSqlStatementResponse
     */
    public function executeSqlStatementWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'ExecuteSqlStatement',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sql-statement/execute',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ExecuteSqlStatementResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Executes metadata-related SQL statements. Only DDL and DML statements are supported. DQL statements are not supported.
     *
     * @remarks
     * Executes metadata-related SQL statements. Only DDL and DML statements are supported. DQL statements are not supported.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the `AlibabaCloud-Agent-Skills/custom` identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ExecuteSqlStatementRequest
     *
     * @returns ExecuteSqlStatementResponse
     *
     * @param string                     $namespace_
     * @param ExecuteSqlStatementRequest $request
     *
     * @return ExecuteSqlStatementResponse
     */
    public function executeSqlStatement($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ExecuteSqlStatementHeaders([]);

        return $this->executeSqlStatementWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Fetches the latest data from a remote Git repository to the local repository without merging changes, and returns whether the remote repository has updates and its latest commit ID.
     *
     * @remarks
     * Fetches the latest data from a remote Git repository to the local repository without merging changes, and returns whether the remote repository has updates and its latest commit ID.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or code agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - FetchGitRequest
     * @param headers - FetchGitHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FetchGitResponse
     *
     * @param string          $namespace_
     * @param FetchGitRequest $request
     * @param FetchGitHeaders $headers
     * @param RuntimeOptions  $runtime
     *
     * @return FetchGitResponse
     */
    public function fetchGitWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'FetchGit',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/git-operations/fetch',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return FetchGitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Fetches the latest data from a remote Git repository to the local repository without merging changes, and returns whether the remote repository has updates and its latest commit ID.
     *
     * @remarks
     * Fetches the latest data from a remote Git repository to the local repository without merging changes, and returns whether the remote repository has updates and its latest commit ID.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or code agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - FetchGitRequest
     *
     * @returns FetchGitResponse
     *
     * @param string          $namespace_
     * @param FetchGitRequest $request
     *
     * @return FetchGitResponse
     */
    public function fetchGit($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new FetchGitHeaders([]);

        return $this->fetchGitWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Retrieves the execution results of SQL data queries submitted on the platform.
     *
     * @remarks
     * Retrieves the execution results of SQL data queries submitted on the platform.
     * Before calling this operation, prepare the query script and its execution record. First, prepare a folder. You can call CreateFolder to create a folder. The Folder.folderId parameter in the response is the folder ID. Then, call CreateSqlFile to create a query script. Set parentId to the folder ID, sessionClusterName to the name of the session cluster where the query script runs, and sqlScript to the script content. Obtain the query script ID from the SqlFile.sqlFileId parameter in the response. Next, call StartSqlExecution to submit the execution task. Use the StartSqlExecutionResult.sqlExecutionId parameter returned by StartSqlExecution as the path parameter for this operation.
     *
     * @param request - FetchSqlExecutionResultRequest
     * @param headers - FetchSqlExecutionResultHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FetchSqlExecutionResultResponse
     *
     * @param string                         $namespace_
     * @param string                         $sqlExecutionId
     * @param FetchSqlExecutionResultRequest $request
     * @param FetchSqlExecutionResultHeaders $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return FetchSqlExecutionResultResponse
     */
    public function fetchSqlExecutionResultWithOptions($namespace_, $sqlExecutionId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'FetchSqlExecutionResult',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sql-execution/' . Url::percentEncode($sqlExecutionId) . '%3AfetchSqlExecutionResult',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return FetchSqlExecutionResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the execution results of SQL data queries submitted on the platform.
     *
     * @remarks
     * Retrieves the execution results of SQL data queries submitted on the platform.
     * Before calling this operation, prepare the query script and its execution record. First, prepare a folder. You can call CreateFolder to create a folder. The Folder.folderId parameter in the response is the folder ID. Then, call CreateSqlFile to create a query script. Set parentId to the folder ID, sessionClusterName to the name of the session cluster where the query script runs, and sqlScript to the script content. Obtain the query script ID from the SqlFile.sqlFileId parameter in the response. Next, call StartSqlExecution to submit the execution task. Use the StartSqlExecutionResult.sqlExecutionId parameter returned by StartSqlExecution as the path parameter for this operation.
     *
     * @param request - FetchSqlExecutionResultRequest
     *
     * @returns FetchSqlExecutionResultResponse
     *
     * @param string                         $namespace_
     * @param string                         $sqlExecutionId
     * @param FetchSqlExecutionResultRequest $request
     *
     * @return FetchSqlExecutionResultResponse
     */
    public function fetchSqlExecutionResult($namespace_, $sqlExecutionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new FetchSqlExecutionResultHeaders([]);

        return $this->fetchSqlExecutionResultWithOptions($namespace_, $sqlExecutionId, $request, $headers, $runtime);
    }

    /**
     * 获取调试结果.
     *
     * @param request - FetchSqlPreviewResultsRequest
     * @param headers - FetchSqlPreviewResultsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FetchSqlPreviewResultsResponse
     *
     * @param string                        $namespace_
     * @param FetchSqlPreviewResultsRequest $request
     * @param FetchSqlPreviewResultsHeaders $headers
     * @param RuntimeOptions                $runtime
     *
     * @return FetchSqlPreviewResultsResponse
     */
    public function fetchSqlPreviewResultsWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->queryId) {
            @$query['queryId'] = $request->queryId;
        }

        if (null !== $request->sessionClusterName) {
            @$query['sessionClusterName'] = $request->sessionClusterName;
        }

        if (null !== $request->sessionId) {
            @$query['sessionId'] = $request->sessionId;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'FetchSqlPreviewResults',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sql-preview/fetchResults',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return FetchSqlPreviewResultsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 获取调试结果.
     *
     * @param request - FetchSqlPreviewResultsRequest
     *
     * @returns FetchSqlPreviewResultsResponse
     *
     * @param string                        $namespace_
     * @param FetchSqlPreviewResultsRequest $request
     *
     * @return FetchSqlPreviewResultsResponse
     */
    public function fetchSqlPreviewResults($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new FetchSqlPreviewResultsHeaders([]);

        return $this->fetchSqlPreviewResultsWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Retrieves information about session clusters or running jobs through the Flink REST API. Note that this operation only supports retrieving information and does not support operating or managing session clusters and jobs.
     *
     * @remarks
     * You can call this operation to retrieve information about session clusters or running jobs through the Flink REST API. Note that this operation only supports retrieving information and does not support operating or managing session clusters and jobs.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - FlinkApiProxyRequest
     * @param headers - FlinkApiProxyHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FlinkApiProxyResponse
     *
     * @param FlinkApiProxyRequest $request
     * @param FlinkApiProxyHeaders $headers
     * @param RuntimeOptions       $runtime
     *
     * @return FlinkApiProxyResponse
     */
    public function flinkApiProxyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->flinkApiPath) {
            @$query['flinkApiPath'] = $request->flinkApiPath;
        }

        if (null !== $request->namespace) {
            @$query['namespace'] = $request->namespace;
        }

        if (null !== $request->resourceId) {
            @$query['resourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$query['resourceType'] = $request->resourceType;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'FlinkApiProxy',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/flink-ui/v2/proxy',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return FlinkApiProxyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves information about session clusters or running jobs through the Flink REST API. Note that this operation only supports retrieving information and does not support operating or managing session clusters and jobs.
     *
     * @remarks
     * You can call this operation to retrieve information about session clusters or running jobs through the Flink REST API. Note that this operation only supports retrieving information and does not support operating or managing session clusters and jobs.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - FlinkApiProxyRequest
     *
     * @returns FlinkApiProxyResponse
     *
     * @param FlinkApiProxyRequest $request
     *
     * @return FlinkApiProxyResponse
     */
    public function flinkApiProxy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new FlinkApiProxyHeaders([]);

        return $this->flinkApiProxyWithOptions($request, $headers, $runtime);
    }

    /**
     * Submits an asynchronous ticket to generate a resource plan and returns an asynchronous ticket ID for querying the ticket result.
     *
     * @remarks
     * Submits an asynchronous ticket to generate a resource plan and returns an asynchronous ticket ID for querying the ticket result.
     * > **AI/Agent call guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and make direct calls, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GenerateResourcePlanWithFlinkConfAsyncRequest
     * @param headers - GenerateResourcePlanWithFlinkConfAsyncHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateResourcePlanWithFlinkConfAsyncResponse
     *
     * @param string                                        $namespace_
     * @param string                                        $deploymentId
     * @param GenerateResourcePlanWithFlinkConfAsyncRequest $request
     * @param GenerateResourcePlanWithFlinkConfAsyncHeaders $headers
     * @param RuntimeOptions                                $runtime
     *
     * @return GenerateResourcePlanWithFlinkConfAsyncResponse
     */
    public function generateResourcePlanWithFlinkConfAsyncWithOptions($namespace_, $deploymentId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'GenerateResourcePlanWithFlinkConfAsync',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/' . Url::percentEncode($deploymentId) . '/resource-plan%3AasyncGenerate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GenerateResourcePlanWithFlinkConfAsyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits an asynchronous ticket to generate a resource plan and returns an asynchronous ticket ID for querying the ticket result.
     *
     * @remarks
     * Submits an asynchronous ticket to generate a resource plan and returns an asynchronous ticket ID for querying the ticket result.
     * > **AI/Agent call guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and make direct calls, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GenerateResourcePlanWithFlinkConfAsyncRequest
     *
     * @returns GenerateResourcePlanWithFlinkConfAsyncResponse
     *
     * @param string                                        $namespace_
     * @param string                                        $deploymentId
     * @param GenerateResourcePlanWithFlinkConfAsyncRequest $request
     *
     * @return GenerateResourcePlanWithFlinkConfAsyncResponse
     */
    public function generateResourcePlanWithFlinkConfAsync($namespace_, $deploymentId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GenerateResourcePlanWithFlinkConfAsyncHeaders([]);

        return $this->generateResourcePlanWithFlinkConfAsyncWithOptions($namespace_, $deploymentId, $request, $headers, $runtime);
    }

    /**
     * 查询 AI Function 执行结果.
     *
     * @remarks
     * 查询指定 AI Function 任务的执行状态和结果。success 表示本次查询是否成功，函数是否执行成功以 data.status 为准。
     *
     * @param request - GetAiFunctionResultRequest
     * @param headers - GetAiFunctionResultHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAiFunctionResultResponse
     *
     * @param string                     $namespace_
     * @param string                     $functionName
     * @param string                     $requestId
     * @param GetAiFunctionResultRequest $request
     * @param GetAiFunctionResultHeaders $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetAiFunctionResultResponse
     */
    public function getAiFunctionResultWithOptions($namespace_, $functionName, $requestId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dt) {
            @$query['dt'] = $request->dt;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAiFunctionResult',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/aifunction/' . Url::percentEncode($functionName) . '/results/' . Url::percentEncode($requestId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAiFunctionResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查询 AI Function 执行结果.
     *
     * @remarks
     * 查询指定 AI Function 任务的执行状态和结果。success 表示本次查询是否成功，函数是否执行成功以 data.status 为准。
     *
     * @param request - GetAiFunctionResultRequest
     *
     * @returns GetAiFunctionResultResponse
     *
     * @param string                     $namespace_
     * @param string                     $functionName
     * @param string                     $requestId
     * @param GetAiFunctionResultRequest $request
     *
     * @return GetAiFunctionResultResponse
     */
    public function getAiFunctionResult($namespace_, $functionName, $requestId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetAiFunctionResultHeaders([]);

        return $this->getAiFunctionResultWithOptions($namespace_, $functionName, $requestId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the execution plan of an application.
     *
     * @param request - GetAppliedScheduledPlanRequest
     * @param headers - GetAppliedScheduledPlanHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppliedScheduledPlanResponse
     *
     * @param string                         $namespace_
     * @param GetAppliedScheduledPlanRequest $request
     * @param GetAppliedScheduledPlanHeaders $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return GetAppliedScheduledPlanResponse
     */
    public function getAppliedScheduledPlanWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->deploymentId) {
            @$query['deploymentId'] = $request->deploymentId;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppliedScheduledPlan',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/scheduled-plans%3AgetExecutedScheduledPlan',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAppliedScheduledPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the execution plan of an application.
     *
     * @param request - GetAppliedScheduledPlanRequest
     *
     * @returns GetAppliedScheduledPlanResponse
     *
     * @param string                         $namespace_
     * @param GetAppliedScheduledPlanRequest $request
     *
     * @return GetAppliedScheduledPlanResponse
     */
    public function getAppliedScheduledPlan($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetAppliedScheduledPlanHeaders([]);

        return $this->getAppliedScheduledPlanWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Retrieves the Autopilot tuning configuration.
     *
     * @param request - GetAutopilotPolicyRequest
     * @param headers - GetAutopilotPolicyHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAutopilotPolicyResponse
     *
     * @param string                    $namespace_
     * @param string                    $deploymentId
     * @param GetAutopilotPolicyRequest $request
     * @param GetAutopilotPolicyHeaders $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetAutopilotPolicyResponse
     */
    public function getAutopilotPolicyWithOptions($namespace_, $deploymentId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetAutopilotPolicy',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/autopilot/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/' . Url::percentEncode($deploymentId) . '/autopilotpolicy-describe',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAutopilotPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the Autopilot tuning configuration.
     *
     * @param request - GetAutopilotPolicyRequest
     *
     * @returns GetAutopilotPolicyResponse
     *
     * @param string                    $namespace_
     * @param string                    $deploymentId
     * @param GetAutopilotPolicyRequest $request
     *
     * @return GetAutopilotPolicyResponse
     */
    public function getAutopilotPolicy($namespace_, $deploymentId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetAutopilotPolicyHeaders([]);

        return $this->getAutopilotPolicyWithOptions($namespace_, $deploymentId, $request, $headers, $runtime);
    }

    /**
     * Queries the details of a specified catalog or all catalogs.
     *
     * @remarks
     * Retrieves the details of a specified catalog or all catalogs.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GetCatalogsRequest
     * @param headers - GetCatalogsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCatalogsResponse
     *
     * @param string             $namespace_
     * @param GetCatalogsRequest $request
     * @param GetCatalogsHeaders $headers
     * @param RuntimeOptions     $runtime
     *
     * @return GetCatalogsResponse
     */
    public function getCatalogsWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->catalogName) {
            @$query['catalogName'] = $request->catalogName;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCatalogs',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/catalogs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCatalogsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a specified catalog or all catalogs.
     *
     * @remarks
     * Retrieves the details of a specified catalog or all catalogs.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GetCatalogsRequest
     *
     * @returns GetCatalogsResponse
     *
     * @param string             $namespace_
     * @param GetCatalogsRequest $request
     *
     * @return GetCatalogsResponse
     */
    public function getCatalogs($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetCatalogsHeaders([]);

        return $this->getCatalogsWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Queries the information of databases in a specified catalog or lists all databases.
     *
     * @remarks
     * Queries the information of databases in a specified catalog or lists all databases.
     * > **AI/Agent invocation guidelines**: If you call this API in automated scenarios such as AI assistants or code agents, we recommend that you install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the API client to make direct calls, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - GetDatabasesRequest
     * @param headers - GetDatabasesHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDatabasesResponse
     *
     * @param string              $namespace_
     * @param string              $catalogName
     * @param GetDatabasesRequest $request
     * @param GetDatabasesHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetDatabasesResponse
     */
    public function getDatabasesWithOptions($namespace_, $catalogName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->databaseName) {
            @$query['databaseName'] = $request->databaseName;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDatabases',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/catalogs/' . Url::percentEncode($catalogName) . '/databases',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDatabasesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information of databases in a specified catalog or lists all databases.
     *
     * @remarks
     * Queries the information of databases in a specified catalog or lists all databases.
     * > **AI/Agent invocation guidelines**: If you call this API in automated scenarios such as AI assistants or code agents, we recommend that you install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the API client to make direct calls, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - GetDatabasesRequest
     *
     * @returns GetDatabasesResponse
     *
     * @param string              $namespace_
     * @param string              $catalogName
     * @param GetDatabasesRequest $request
     *
     * @return GetDatabasesResponse
     */
    public function getDatabases($namespace_, $catalogName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetDatabasesHeaders([]);

        return $this->getDatabasesWithOptions($namespace_, $catalogName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the deployment result of a job draft based on the ID of the asynchronous ticket.
     *
     * @remarks
     * Retrieves the deployment result of a job draft based on the ID of the asynchronous ticket.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param headers - GetDeployDeploymentDraftResultHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDeployDeploymentDraftResultResponse
     *
     * @param string                                $namespace_
     * @param string                                $ticketId
     * @param GetDeployDeploymentDraftResultHeaders $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return GetDeployDeploymentDraftResultResponse
     */
    public function getDeployDeploymentDraftResultWithOptions($namespace_, $ticketId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetDeployDeploymentDraftResult',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployment-drafts/tickets/' . Url::percentEncode($ticketId) . '/async-deploy',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDeployDeploymentDraftResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the deployment result of a job draft based on the ID of the asynchronous ticket.
     *
     * @remarks
     * Retrieves the deployment result of a job draft based on the ID of the asynchronous ticket.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @returns GetDeployDeploymentDraftResultResponse
     *
     * @param string $namespace_
     * @param string $ticketId
     *
     * @return GetDeployDeploymentDraftResultResponse
     */
    public function getDeployDeploymentDraftResult($namespace_, $ticketId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetDeployDeploymentDraftResultHeaders([]);

        return $this->getDeployDeploymentDraftResultWithOptions($namespace_, $ticketId, $headers, $runtime);
    }

    /**
     * Retrieves the details of a deployed job.
     *
     * @remarks
     * Retrieves the details of a deployed job.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the `AlibabaCloud-Agent-Skills/custom` identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param headers - GetDeploymentHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDeploymentResponse
     *
     * @param string               $namespace_
     * @param string               $deploymentId
     * @param GetDeploymentHeaders $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetDeploymentResponse
     */
    public function getDeploymentWithOptions($namespace_, $deploymentId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetDeployment',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/' . Url::percentEncode($deploymentId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDeploymentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a deployed job.
     *
     * @remarks
     * Retrieves the details of a deployed job.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the `AlibabaCloud-Agent-Skills/custom` identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @returns GetDeploymentResponse
     *
     * @param string $namespace_
     * @param string $deploymentId
     *
     * @return GetDeploymentResponse
     */
    public function getDeployment($namespace_, $deploymentId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetDeploymentHeaders([]);

        return $this->getDeploymentWithOptions($namespace_, $deploymentId, $headers, $runtime);
    }

    /**
     * Retrieves the details of an SQL job draft.
     *
     * @remarks
     * Retrieves the details of an SQL job draft.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or code agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the API client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param headers - GetDeploymentDraftHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDeploymentDraftResponse
     *
     * @param string                    $namespace_
     * @param string                    $deploymentDraftId
     * @param GetDeploymentDraftHeaders $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetDeploymentDraftResponse
     */
    public function getDeploymentDraftWithOptions($namespace_, $deploymentDraftId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetDeploymentDraft',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployment-drafts/' . Url::percentEncode($deploymentDraftId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDeploymentDraftResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of an SQL job draft.
     *
     * @remarks
     * Retrieves the details of an SQL job draft.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or code agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the API client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @returns GetDeploymentDraftResponse
     *
     * @param string $namespace_
     * @param string $deploymentDraftId
     *
     * @return GetDeploymentDraftResponse
     */
    public function getDeploymentDraft($namespace_, $deploymentDraftId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetDeploymentDraftHeaders([]);

        return $this->getDeploymentDraftWithOptions($namespace_, $deploymentDraftId, $headers, $runtime);
    }

    /**
     * Acquires the edit lock for a job draft to prevent conflicts between console and API operations.
     *
     * @remarks
     * When you call the API to edit a job draft, you must first acquire the edit lock to prevent conflicts between console operations and API operations.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the `AlibabaCloud-Agent-Skills/custom` identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GetDeploymentDraftLockRequest
     * @param headers - GetDeploymentDraftLockHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDeploymentDraftLockResponse
     *
     * @param string                        $namespace_
     * @param GetDeploymentDraftLockRequest $request
     * @param GetDeploymentDraftLockHeaders $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GetDeploymentDraftLockResponse
     */
    public function getDeploymentDraftLockWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->deploymentDraftId) {
            @$query['deploymentDraftId'] = $request->deploymentDraftId;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDeploymentDraftLock',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployment-drafts/getLock',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDeploymentDraftLockResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Acquires the edit lock for a job draft to prevent conflicts between console and API operations.
     *
     * @remarks
     * When you call the API to edit a job draft, you must first acquire the edit lock to prevent conflicts between console operations and API operations.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the `AlibabaCloud-Agent-Skills/custom` identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GetDeploymentDraftLockRequest
     *
     * @returns GetDeploymentDraftLockResponse
     *
     * @param string                        $namespace_
     * @param GetDeploymentDraftLockRequest $request
     *
     * @return GetDeploymentDraftLockResponse
     */
    public function getDeploymentDraftLock($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetDeploymentDraftLockHeaders([]);

        return $this->getDeploymentDraftLockWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Queries the list and details of deployed jobs on a node by specifying an IP address.
     *
     * @remarks
     * This operation queries associated deployed Flink jobs by using the source IP address and port or the destination IP address and port in a network connection.
     * > **AI/Agent call guidelines**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - GetDeploymentsByIpRequest
     * @param headers - GetDeploymentsByIpHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDeploymentsByIpResponse
     *
     * @param string                    $namespace_
     * @param GetDeploymentsByIpRequest $request
     * @param GetDeploymentsByIpHeaders $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetDeploymentsByIpResponse
     */
    public function getDeploymentsByIpWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dstIp) {
            @$query['dstIp'] = $request->dstIp;
        }

        if (null !== $request->dstPort) {
            @$query['dstPort'] = $request->dstPort;
        }

        if (null !== $request->ignoreJobSummary) {
            @$query['ignoreJobSummary'] = $request->ignoreJobSummary;
        }

        if (null !== $request->ignoreResourceSetting) {
            @$query['ignoreResourceSetting'] = $request->ignoreResourceSetting;
        }

        if (null !== $request->srcIp) {
            @$query['srcIp'] = $request->srcIp;
        }

        if (null !== $request->srcPort) {
            @$query['srcPort'] = $request->srcPort;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDeploymentsByIp',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/getDeployments/byIp',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDeploymentsByIpResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list and details of deployed jobs on a node by specifying an IP address.
     *
     * @remarks
     * This operation queries associated deployed Flink jobs by using the source IP address and port or the destination IP address and port in a network connection.
     * > **AI/Agent call guidelines**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - GetDeploymentsByIpRequest
     *
     * @returns GetDeploymentsByIpResponse
     *
     * @param string                    $namespace_
     * @param GetDeploymentsByIpRequest $request
     *
     * @return GetDeploymentsByIpResponse
     */
    public function getDeploymentsByIp($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetDeploymentsByIpHeaders([]);

        return $this->getDeploymentsByIpWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Queries the list of deployed jobs and job information associated with specified labels.
     *
     * @remarks
     * This operation queries the list of deployed jobs and their details associated with specified job labels. It supports exact matching by labelKey and labelValue.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [officially encapsulated skill of the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent of the request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GetDeploymentsByLabelRequest
     * @param headers - GetDeploymentsByLabelHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDeploymentsByLabelResponse
     *
     * @param string                       $namespace_
     * @param GetDeploymentsByLabelRequest $request
     * @param GetDeploymentsByLabelHeaders $headers
     * @param RuntimeOptions               $runtime
     *
     * @return GetDeploymentsByLabelResponse
     */
    public function getDeploymentsByLabelWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ignoreJobSummary) {
            @$query['ignoreJobSummary'] = $request->ignoreJobSummary;
        }

        if (null !== $request->ignoreResourceSetting) {
            @$query['ignoreResourceSetting'] = $request->ignoreResourceSetting;
        }

        if (null !== $request->labelKey) {
            @$query['labelKey'] = $request->labelKey;
        }

        if (null !== $request->labelValue) {
            @$query['labelValue'] = $request->labelValue;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDeploymentsByLabel',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/getDeployments/byLabel',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDeploymentsByLabelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of deployed jobs and job information associated with specified labels.
     *
     * @remarks
     * This operation queries the list of deployed jobs and their details associated with specified job labels. It supports exact matching by labelKey and labelValue.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [officially encapsulated skill of the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent of the request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GetDeploymentsByLabelRequest
     *
     * @returns GetDeploymentsByLabelResponse
     *
     * @param string                       $namespace_
     * @param GetDeploymentsByLabelRequest $request
     *
     * @return GetDeploymentsByLabelResponse
     */
    public function getDeploymentsByLabel($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetDeploymentsByLabelHeaders([]);

        return $this->getDeploymentsByLabelWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Retrieves deployed job instances that match a specified deployment name in a given workspace and project.
     *
     * @remarks
     * Retrieves deployed job instances that match a specified deployment name in a given workspace and project.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - GetDeploymentsByNameRequest
     * @param headers - GetDeploymentsByNameHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDeploymentsByNameResponse
     *
     * @param string                      $namespace_
     * @param string                      $deploymentName
     * @param GetDeploymentsByNameRequest $request
     * @param GetDeploymentsByNameHeaders $headers
     * @param RuntimeOptions              $runtime
     *
     * @return GetDeploymentsByNameResponse
     */
    public function getDeploymentsByNameWithOptions($namespace_, $deploymentName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ignoreJobSummary) {
            @$query['ignoreJobSummary'] = $request->ignoreJobSummary;
        }

        if (null !== $request->ignoreResourceSetting) {
            @$query['ignoreResourceSetting'] = $request->ignoreResourceSetting;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDeploymentsByName',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/name/' . Url::percentEncode($deploymentName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDeploymentsByNameResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves deployed job instances that match a specified deployment name in a given workspace and project.
     *
     * @remarks
     * Retrieves deployed job instances that match a specified deployment name in a given workspace and project.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - GetDeploymentsByNameRequest
     *
     * @returns GetDeploymentsByNameResponse
     *
     * @param string                      $namespace_
     * @param string                      $deploymentName
     * @param GetDeploymentsByNameRequest $request
     *
     * @return GetDeploymentsByNameResponse
     */
    public function getDeploymentsByName($namespace_, $deploymentName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetDeploymentsByNameHeaders([]);

        return $this->getDeploymentsByNameWithOptions($namespace_, $deploymentName, $request, $headers, $runtime);
    }

    /**
     * Retrieves run events.
     *
     * @remarks
     * Retrieves run events.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the `AlibabaCloud-Agent-Skills/custom` identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - GetEventsRequest
     * @param headers - GetEventsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEventsResponse
     *
     * @param string           $namespace_
     * @param GetEventsRequest $request
     * @param GetEventsHeaders $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetEventsResponse
     */
    public function getEventsWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->deploymentId) {
            @$query['deploymentId'] = $request->deploymentId;
        }

        if (null !== $request->deploymentName) {
            @$query['deploymentName'] = $request->deploymentName;
        }

        if (null !== $request->pageIndex) {
            @$query['pageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetEvents',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/events',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetEventsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves run events.
     *
     * @remarks
     * Retrieves run events.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the `AlibabaCloud-Agent-Skills/custom` identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - GetEventsRequest
     *
     * @returns GetEventsResponse
     *
     * @param string           $namespace_
     * @param GetEventsRequest $request
     *
     * @return GetEventsResponse
     */
    public function getEvents($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetEventsHeaders([]);

        return $this->getEventsWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a folder.
     *
     * @remarks
     * Retrieves the details of a folder.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GetFolderRequest
     * @param headers - GetFolderHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetFolderResponse
     *
     * @param string           $namespace_
     * @param GetFolderRequest $request
     * @param GetFolderHeaders $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetFolderResponse
     */
    public function getFolderWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->folderId) {
            @$query['folderId'] = $request->folderId;
        }

        if (null !== $request->rootType) {
            @$query['rootType'] = $request->rootType;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetFolder',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/folder',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetFolderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a folder.
     *
     * @remarks
     * Retrieves the details of a folder.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GetFolderRequest
     *
     * @returns GetFolderResponse
     *
     * @param string           $namespace_
     * @param GetFolderRequest $request
     *
     * @return GetFolderResponse
     */
    public function getFolder($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetFolderHeaders([]);

        return $this->getFolderWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Retrieves the results of asynchronously generating fine-grained resources based on the asynchronous ticket ID.
     *
     * @remarks
     * Retrieves the results of asynchronously generating fine-grained resources based on the asynchronous ticket ID.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and Agent scenarios.
     *
     * @param headers - GetGenerateResourcePlanResultHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetGenerateResourcePlanResultResponse
     *
     * @param string                               $namespace_
     * @param string                               $ticketId
     * @param GetGenerateResourcePlanResultHeaders $headers
     * @param RuntimeOptions                       $runtime
     *
     * @return GetGenerateResourcePlanResultResponse
     */
    public function getGenerateResourcePlanResultWithOptions($namespace_, $ticketId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetGenerateResourcePlanResult',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/tickets/' . Url::percentEncode($ticketId) . '/resource-plan%3AasyncGenerate',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetGenerateResourcePlanResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the results of asynchronously generating fine-grained resources based on the asynchronous ticket ID.
     *
     * @remarks
     * Retrieves the results of asynchronously generating fine-grained resources based on the asynchronous ticket ID.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and Agent scenarios.
     *
     * @returns GetGenerateResourcePlanResultResponse
     *
     * @param string $namespace_
     * @param string $ticketId
     *
     * @return GetGenerateResourcePlanResultResponse
     */
    public function getGenerateResourcePlanResult($namespace_, $ticketId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetGenerateResourcePlanResultHeaders([]);

        return $this->getGenerateResourcePlanResultWithOptions($namespace_, $ticketId, $headers, $runtime);
    }

    /**
     * Queries the differences between the local draft of a project workspace and the remote Git repository asynchronously. Returns an asynchronous ticket ID. You can call GetGitStatusResult to query the differences.
     *
     * @remarks
     * Queries the differences between the local draft of a project workspace and the remote Git repository asynchronously. Returns an asynchronous ticket ID. You can call GetGitStatusResult to query the differences.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - GetGitStatusAsyncRequest
     * @param headers - GetGitStatusAsyncHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetGitStatusAsyncResponse
     *
     * @param string                   $namespace_
     * @param GetGitStatusAsyncRequest $request
     * @param GetGitStatusAsyncHeaders $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetGitStatusAsyncResponse
     */
    public function getGitStatusAsyncWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetGitStatusAsync',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/git-operations/async-status',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetGitStatusAsyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the differences between the local draft of a project workspace and the remote Git repository asynchronously. Returns an asynchronous ticket ID. You can call GetGitStatusResult to query the differences.
     *
     * @remarks
     * Queries the differences between the local draft of a project workspace and the remote Git repository asynchronously. Returns an asynchronous ticket ID. You can call GetGitStatusResult to query the differences.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - GetGitStatusAsyncRequest
     *
     * @returns GetGitStatusAsyncResponse
     *
     * @param string                   $namespace_
     * @param GetGitStatusAsyncRequest $request
     *
     * @return GetGitStatusAsyncResponse
     */
    public function getGitStatusAsync($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetGitStatusAsyncHeaders([]);

        return $this->getGitStatusAsyncWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Queries the repository diff status by asynchronous ticket ID and returns the ticket status, query success status, and file diff details grouped by diff type (ADD, MODIFY, DELETE, RENAME, or COPY).
     *
     * @remarks
     * Queries the repository diff status by asynchronous ticket ID and returns the ticket status, query success status, and file diff details grouped by diff type (ADD, MODIFY, DELETE, RENAME, or COPY).
     * > **AI/Agent invocation guidelines**: If you call this API operation in automated scenarios such as AI assistants or code agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the operation directly, include the `AlibabaCloud-Agent-Skills/custom` identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - GetGitStatusResultRequest
     * @param headers - GetGitStatusResultHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetGitStatusResultResponse
     *
     * @param string                    $namespace_
     * @param string                    $ticketId
     * @param GetGitStatusResultRequest $request
     * @param GetGitStatusResultHeaders $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetGitStatusResultResponse
     */
    public function getGitStatusResultWithOptions($namespace_, $ticketId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetGitStatusResult',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/git-operations/async-status/tickets/' . Url::percentEncode($ticketId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetGitStatusResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the repository diff status by asynchronous ticket ID and returns the ticket status, query success status, and file diff details grouped by diff type (ADD, MODIFY, DELETE, RENAME, or COPY).
     *
     * @remarks
     * Queries the repository diff status by asynchronous ticket ID and returns the ticket status, query success status, and file diff details grouped by diff type (ADD, MODIFY, DELETE, RENAME, or COPY).
     * > **AI/Agent invocation guidelines**: If you call this API operation in automated scenarios such as AI assistants or code agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the operation directly, include the `AlibabaCloud-Agent-Skills/custom` identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - GetGitStatusResultRequest
     *
     * @returns GetGitStatusResultResponse
     *
     * @param string                    $namespace_
     * @param string                    $ticketId
     * @param GetGitStatusResultRequest $request
     *
     * @return GetGitStatusResultResponse
     */
    public function getGitStatusResult($namespace_, $ticketId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetGitStatusResultHeaders([]);

        return $this->getGitStatusResultWithOptions($namespace_, $ticketId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the result of a dynamic update for a job.
     *
     * @remarks
     * Retrieves the result of a dynamic update for a job.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call it directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param headers - GetHotUpdateJobResultHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetHotUpdateJobResultResponse
     *
     * @param string                       $namespace_
     * @param string                       $jobHotUpdateId
     * @param GetHotUpdateJobResultHeaders $headers
     * @param RuntimeOptions               $runtime
     *
     * @return GetHotUpdateJobResultResponse
     */
    public function getHotUpdateJobResultWithOptions($namespace_, $jobHotUpdateId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetHotUpdateJobResult',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/jobs/hot-updates/' . Url::percentEncode($jobHotUpdateId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetHotUpdateJobResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the result of a dynamic update for a job.
     *
     * @remarks
     * Retrieves the result of a dynamic update for a job.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call it directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @returns GetHotUpdateJobResultResponse
     *
     * @param string $namespace_
     * @param string $jobHotUpdateId
     *
     * @return GetHotUpdateJobResultResponse
     */
    public function getHotUpdateJobResult($namespace_, $jobHotUpdateId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetHotUpdateJobResultHeaders([]);

        return $this->getHotUpdateJobResultWithOptions($namespace_, $jobHotUpdateId, $headers, $runtime);
    }

    /**
     * Retrieves the details of a job instance.
     *
     * @remarks
     * Retrieves the details of a job instance.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param headers - GetJobHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobResponse
     *
     * @param string         $namespace_
     * @param string         $jobId
     * @param GetJobHeaders  $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetJobResponse
     */
    public function getJobWithOptions($namespace_, $jobId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetJob',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/jobs/' . Url::percentEncode($jobId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a job instance.
     *
     * @remarks
     * Retrieves the details of a job instance.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @returns GetJobResponse
     *
     * @param string $namespace_
     * @param string $jobId
     *
     * @return GetJobResponse
     */
    public function getJob($namespace_, $jobId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetJobHeaders([]);

        return $this->getJobWithOptions($namespace_, $jobId, $headers, $runtime);
    }

    /**
     * Diagnoses a job and retrieves information about abnormal diagnostic items.
     *
     * @remarks
     * Diagnoses a job and retrieves information about abnormal diagnostic items.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or code agents, install and use the [official platform-packaged skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param headers - GetJobDiagnosisHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobDiagnosisResponse
     *
     * @param string                 $namespace_
     * @param string                 $deploymentId
     * @param string                 $jobId
     * @param GetJobDiagnosisHeaders $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetJobDiagnosisResponse
     */
    public function getJobDiagnosisWithOptions($namespace_, $deploymentId, $jobId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetJobDiagnosis',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/' . Url::percentEncode($deploymentId) . '/jobs/' . Url::percentEncode($jobId) . '/job-diagnoses/lite',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobDiagnosisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Diagnoses a job and retrieves information about abnormal diagnostic items.
     *
     * @remarks
     * Diagnoses a job and retrieves information about abnormal diagnostic items.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or code agents, install and use the [official platform-packaged skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @returns GetJobDiagnosisResponse
     *
     * @param string $namespace_
     * @param string $deploymentId
     * @param string $jobId
     *
     * @return GetJobDiagnosisResponse
     */
    public function getJobDiagnosis($namespace_, $deploymentId, $jobId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetJobDiagnosisHeaders([]);

        return $this->getJobDiagnosisWithOptions($namespace_, $deploymentId, $jobId, $headers, $runtime);
    }

    /**
     * Queries the details of the most recently started job instance for a deployment.
     *
     * @remarks
     * Retrieves the details of the most recently started job instance for a deployment.
     * You only need to pass the deployment ID (deploymentId) to locate the target instance. Each time a deployment is started, a new instance ID (jobId) is generated while the deployment ID remains unchanged. The instance operated by this API is the most recently started instance of the deployment at the time of the request. If the deployment has not started any instance, a business error indicating that the instance does not exist is returned.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [officially packaged skill of the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent of the request header. This helps the platform continuously improve support for AI/Agent invocation scenarios.
     *
     * @param request - GetLatestJobRequest
     * @param headers - GetLatestJobHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLatestJobResponse
     *
     * @param string              $namespace_
     * @param string              $deploymentId
     * @param GetLatestJobRequest $request
     * @param GetLatestJobHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetLatestJobResponse
     */
    public function getLatestJobWithOptions($namespace_, $deploymentId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetLatestJob',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/' . Url::percentEncode($deploymentId) . '/latest-job',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLatestJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of the most recently started job instance for a deployment.
     *
     * @remarks
     * Retrieves the details of the most recently started job instance for a deployment.
     * You only need to pass the deployment ID (deploymentId) to locate the target instance. Each time a deployment is started, a new instance ID (jobId) is generated while the deployment ID remains unchanged. The instance operated by this API is the most recently started instance of the deployment at the time of the request. If the deployment has not started any instance, a business error indicating that the instance does not exist is returned.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [officially packaged skill of the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent of the request header. This helps the platform continuously improve support for AI/Agent invocation scenarios.
     *
     * @param request - GetLatestJobRequest
     *
     * @returns GetLatestJobResponse
     *
     * @param string              $namespace_
     * @param string              $deploymentId
     * @param GetLatestJobRequest $request
     *
     * @return GetLatestJobResponse
     */
    public function getLatestJob($namespace_, $deploymentId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetLatestJobHeaders([]);

        return $this->getLatestJobWithOptions($namespace_, $deploymentId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the latest startup log of a job instance.
     *
     * @remarks
     * Retrieves the latest startup log of a job instance.
     * > **AI/Agent invocation guide**: When calling this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate and call the OpenAPI client directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI/Agent scenarios.
     *
     * @param headers - GetLatestJobStartLogHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLatestJobStartLogResponse
     *
     * @param string                      $namespace_
     * @param string                      $deploymentId
     * @param GetLatestJobStartLogHeaders $headers
     * @param RuntimeOptions              $runtime
     *
     * @return GetLatestJobStartLogResponse
     */
    public function getLatestJobStartLogWithOptions($namespace_, $deploymentId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetLatestJobStartLog',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/' . Url::percentEncode($deploymentId) . '/latest_jobmanager_start_log',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLatestJobStartLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the latest startup log of a job instance.
     *
     * @remarks
     * Retrieves the latest startup log of a job instance.
     * > **AI/Agent invocation guide**: When calling this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate and call the OpenAPI client directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI/Agent scenarios.
     *
     * @returns GetLatestJobStartLogResponse
     *
     * @param string $namespace_
     * @param string $deploymentId
     *
     * @return GetLatestJobStartLogResponse
     */
    public function getLatestJobStartLog($namespace_, $deploymentId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetLatestJobStartLogHeaders([]);

        return $this->getLatestJobStartLogWithOptions($namespace_, $deploymentId, $headers, $runtime);
    }

    /**
     * Retrieves the lineage information of jobs and data.
     *
     * @remarks
     * Retrieves the lineage information of jobs and data.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GetLineageInfoRequest
     * @param headers - GetLineageInfoHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLineageInfoResponse
     *
     * @param GetLineageInfoRequest $request
     * @param GetLineageInfoHeaders $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetLineageInfoResponse
     */
    public function getLineageInfoWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'GetLineageInfo',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/meta/v2/lineage',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLineageInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the lineage information of jobs and data.
     *
     * @remarks
     * Retrieves the lineage information of jobs and data.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GetLineageInfoRequest
     *
     * @returns GetLineageInfoResponse
     *
     * @param GetLineageInfoRequest $request
     *
     * @return GetLineageInfoResponse
     */
    public function getLineageInfo($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetLineageInfoHeaders([]);

        return $this->getLineageInfoWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the details of user authorization.
     *
     * @remarks
     * Retrieves the member information of a project workspace.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param headers - GetMemberHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMemberResponse
     *
     * @param string           $namespace_
     * @param string           $member
     * @param GetMemberHeaders $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetMemberResponse
     */
    public function getMemberWithOptions($namespace_, $member, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetMember',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/gateway/v2/namespaces/' . Url::percentEncode($namespace_) . '/members/' . Url::percentEncode($member) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMemberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of user authorization.
     *
     * @remarks
     * Retrieves the member information of a project workspace.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @returns GetMemberResponse
     *
     * @param string $namespace_
     * @param string $member
     *
     * @return GetMemberResponse
     */
    public function getMember($namespace_, $member)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetMemberHeaders([]);

        return $this->getMemberWithOptions($namespace_, $member, $headers, $runtime);
    }

    /**
     * Retrieves the inspection configuration.
     *
     * @remarks
     * Retrieves the inspection configuration.
     * > **AI/Agent call guidelines**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GetPatrolConfigRequest
     * @param headers - GetPatrolConfigHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPatrolConfigResponse
     *
     * @param string                 $namespace_
     * @param GetPatrolConfigRequest $request
     * @param GetPatrolConfigHeaders $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetPatrolConfigResponse
     */
    public function getPatrolConfigWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetPatrolConfig',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/autopilot/v2/namespaces/' . Url::percentEncode($namespace_) . '/patrol-config',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPatrolConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the inspection configuration.
     *
     * @remarks
     * Retrieves the inspection configuration.
     * > **AI/Agent call guidelines**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GetPatrolConfigRequest
     *
     * @returns GetPatrolConfigResponse
     *
     * @param string                 $namespace_
     * @param GetPatrolConfigRequest $request
     *
     * @return GetPatrolConfigResponse
     */
    public function getPatrolConfig($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetPatrolConfigHeaders([]);

        return $this->getPatrolConfigWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of an inspection report.
     *
     * @remarks
     * Retrieves the details of an inspection report.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - GetPatrolReportDetailRequest
     * @param headers - GetPatrolReportDetailHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPatrolReportDetailResponse
     *
     * @param string                       $namespace_
     * @param GetPatrolReportDetailRequest $request
     * @param GetPatrolReportDetailHeaders $headers
     * @param RuntimeOptions               $runtime
     *
     * @return GetPatrolReportDetailResponse
     */
    public function getPatrolReportDetailWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        if (null !== $request->reportId) {
            @$query['reportId'] = $request->reportId;
        }

        if (null !== $request->timezone) {
            @$query['timezone'] = $request->timezone;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPatrolReportDetail',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/autopilot/v2/namespaces/' . Url::percentEncode($namespace_) . '/patrol-reports/details',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPatrolReportDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of an inspection report.
     *
     * @remarks
     * Retrieves the details of an inspection report.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - GetPatrolReportDetailRequest
     *
     * @returns GetPatrolReportDetailResponse
     *
     * @param string                       $namespace_
     * @param GetPatrolReportDetailRequest $request
     *
     * @return GetPatrolReportDetailResponse
     */
    public function getPatrolReportDetail($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetPatrolReportDetailHeaders([]);

        return $this->getPatrolReportDetailWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Retrieves a pre-signed URL (preSignedUrl) for uploading files to Object Storage Service (OSS) and returns the storage path (jarUrl) of the uploaded file. This operation is used to upload resource files such as custom JAR packages.
     *
     * @remarks
     * After you call this operation to obtain the preSignedUrl (a one-time upload URL with temporary authentication) and the jarUrl (the storage path of the uploaded file for references in job definitions), use an HTTP PUT request to directly upload a local file to the preSignedUrl. The request does not require an AccessKey.
     * Core Java SDK example (you can use any HTTP client for the upload. Apache HttpClient is used in this example):
     * ```java
     * // Step 1: Obtain the pre-signed upload URL and the file storage path.
     * GetPreSignedUrlForPutObjectResponse response = client.getPreSignedUrlForPutObjectWithOptions(
     *     "<namespace>",
     *     new GetPreSignedUrlForPutObjectRequest().setFileName("<fileName>"),
     *     new GetPreSignedUrlForPutObjectHeaders().setWorkspace("<workspace>"),
     *     new RuntimeOptions());
     * String preSignedUrl = response.getBody().getData().getPreSignedUrl();
     * String jarUrl = response.getBody().getData().getJarUrl();
     * // Step 2: Directly upload the local file to the pre-signed URL.
     * try (CloseableHttpClient httpClient = HttpClients.createDefault()) {
     *     HttpPut putRequest = new HttpPut(preSignedUrl);
     *     putRequest.setEntity(new FileEntity(new File("<localFilePath>")));
     *     httpClient.execute(putRequest);
     * }
     * // After the upload is complete, use the jarUrl to reference the file.
     * ```
     *
     * @param request - GetPreSignedUrlForPutObjectRequest
     * @param headers - GetPreSignedUrlForPutObjectHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPreSignedUrlForPutObjectResponse
     *
     * @param string                             $namespace_
     * @param GetPreSignedUrlForPutObjectRequest $request
     * @param GetPreSignedUrlForPutObjectHeaders $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return GetPreSignedUrlForPutObjectResponse
     */
    public function getPreSignedUrlForPutObjectWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fileName) {
            @$query['fileName'] = $request->fileName;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPreSignedUrlForPutObject',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/artifacts/v2/namespaces/' . Url::percentEncode($namespace_) . '/getPreSignedUrlForPutObject',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPreSignedUrlForPutObjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a pre-signed URL (preSignedUrl) for uploading files to Object Storage Service (OSS) and returns the storage path (jarUrl) of the uploaded file. This operation is used to upload resource files such as custom JAR packages.
     *
     * @remarks
     * After you call this operation to obtain the preSignedUrl (a one-time upload URL with temporary authentication) and the jarUrl (the storage path of the uploaded file for references in job definitions), use an HTTP PUT request to directly upload a local file to the preSignedUrl. The request does not require an AccessKey.
     * Core Java SDK example (you can use any HTTP client for the upload. Apache HttpClient is used in this example):
     * ```java
     * // Step 1: Obtain the pre-signed upload URL and the file storage path.
     * GetPreSignedUrlForPutObjectResponse response = client.getPreSignedUrlForPutObjectWithOptions(
     *     "<namespace>",
     *     new GetPreSignedUrlForPutObjectRequest().setFileName("<fileName>"),
     *     new GetPreSignedUrlForPutObjectHeaders().setWorkspace("<workspace>"),
     *     new RuntimeOptions());
     * String preSignedUrl = response.getBody().getData().getPreSignedUrl();
     * String jarUrl = response.getBody().getData().getJarUrl();
     * // Step 2: Directly upload the local file to the pre-signed URL.
     * try (CloseableHttpClient httpClient = HttpClients.createDefault()) {
     *     HttpPut putRequest = new HttpPut(preSignedUrl);
     *     putRequest.setEntity(new FileEntity(new File("<localFilePath>")));
     *     httpClient.execute(putRequest);
     * }
     * // After the upload is complete, use the jarUrl to reference the file.
     * ```
     *
     * @param request - GetPreSignedUrlForPutObjectRequest
     *
     * @returns GetPreSignedUrlForPutObjectResponse
     *
     * @param string                             $namespace_
     * @param GetPreSignedUrlForPutObjectRequest $request
     *
     * @return GetPreSignedUrlForPutObjectResponse
     */
    public function getPreSignedUrlForPutObject($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetPreSignedUrlForPutObjectHeaders([]);

        return $this->getPreSignedUrlForPutObjectWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Queries the result of a pull operation by asynchronous ticket ID. The response includes the ticket status, pull success status, list of conflicting files, latest repository commit ID, and fault information encountered when applying changes to the draft.
     *
     * @remarks
     * Queries the result of a pull operation by asynchronous ticket ID. The response includes the ticket status, pull success status, list of conflicting files, latest repository commit ID, and fault information encountered when applying changes to the draft.
     * > **AI/Agent invoke guide**: If you invoke this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official platform encapsulation skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and invoke the operation directly, include the AlibabaCloud-Agent-Skills/custom identity in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - GetPullGitResultRequest
     * @param headers - GetPullGitResultHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPullGitResultResponse
     *
     * @param string                  $namespace_
     * @param string                  $ticketId
     * @param GetPullGitResultRequest $request
     * @param GetPullGitResultHeaders $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetPullGitResultResponse
     */
    public function getPullGitResultWithOptions($namespace_, $ticketId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetPullGitResult',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/git-operations/async-pull/tickets/' . Url::percentEncode($ticketId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPullGitResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the result of a pull operation by asynchronous ticket ID. The response includes the ticket status, pull success status, list of conflicting files, latest repository commit ID, and fault information encountered when applying changes to the draft.
     *
     * @remarks
     * Queries the result of a pull operation by asynchronous ticket ID. The response includes the ticket status, pull success status, list of conflicting files, latest repository commit ID, and fault information encountered when applying changes to the draft.
     * > **AI/Agent invoke guide**: If you invoke this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official platform encapsulation skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and invoke the operation directly, include the AlibabaCloud-Agent-Skills/custom identity in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - GetPullGitResultRequest
     *
     * @returns GetPullGitResultResponse
     *
     * @param string                  $namespace_
     * @param string                  $ticketId
     * @param GetPullGitResultRequest $request
     *
     * @return GetPullGitResultResponse
     */
    public function getPullGitResult($namespace_, $ticketId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetPullGitResultHeaders([]);

        return $this->getPullGitResultWithOptions($namespace_, $ticketId, $request, $headers, $runtime);
    }

    /**
     * Queries the result of a push operation by using an asynchronous ticket ID, and returns the ticket status, whether the push is successful, the operation information, and the latest commit ID after the push is completed.
     *
     * @remarks
     * Queries the result of a push operation by using an asynchronous ticket ID, and returns the ticket status, whether the push is successful, the operation information, and the latest commit ID after the push is completed.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - GetPushGitResultRequest
     * @param headers - GetPushGitResultHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPushGitResultResponse
     *
     * @param string                  $namespace_
     * @param string                  $ticketId
     * @param GetPushGitResultRequest $request
     * @param GetPushGitResultHeaders $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetPushGitResultResponse
     */
    public function getPushGitResultWithOptions($namespace_, $ticketId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetPushGitResult',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/git-operations/async-push/tickets/' . Url::percentEncode($ticketId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPushGitResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the result of a push operation by using an asynchronous ticket ID, and returns the ticket status, whether the push is successful, the operation information, and the latest commit ID after the push is completed.
     *
     * @remarks
     * Queries the result of a push operation by using an asynchronous ticket ID, and returns the ticket status, whether the push is successful, the operation information, and the latest commit ID after the push is completed.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - GetPushGitResultRequest
     *
     * @returns GetPushGitResultResponse
     *
     * @param string                  $namespace_
     * @param string                  $ticketId
     * @param GetPushGitResultRequest $request
     *
     * @return GetPushGitResultResponse
     */
    public function getPushGitResult($namespace_, $ticketId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetPushGitResultHeaders([]);

        return $this->getPushGitResultWithOptions($namespace_, $ticketId, $request, $headers, $runtime);
    }

    /**
     * Queries the result of a conflict resolution operation by using an asynchronous ticket ID, and returns the ticket status, whether the resolution is successful, operation information, and the fault messages when applying changes to the draft.
     *
     * @remarks
     * Queries the result of a conflict resolution operation by using an asynchronous ticket ID, and returns the ticket status, whether the resolution is successful, operation information, and the fault messages when applying changes to the draft.
     * > **AI/Agent invoke guide**: If you invoke this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulation provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and invoke the operation directly, include the AlibabaCloud-Agent-Skills/custom identity in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - GetResolveGitConflictResultRequest
     * @param headers - GetResolveGitConflictResultHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetResolveGitConflictResultResponse
     *
     * @param string                             $namespace_
     * @param string                             $ticketId
     * @param GetResolveGitConflictResultRequest $request
     * @param GetResolveGitConflictResultHeaders $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return GetResolveGitConflictResultResponse
     */
    public function getResolveGitConflictResultWithOptions($namespace_, $ticketId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetResolveGitConflictResult',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/git-operations/async-resolve-conflict/tickets/' . Url::percentEncode($ticketId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetResolveGitConflictResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the result of a conflict resolution operation by using an asynchronous ticket ID, and returns the ticket status, whether the resolution is successful, operation information, and the fault messages when applying changes to the draft.
     *
     * @remarks
     * Queries the result of a conflict resolution operation by using an asynchronous ticket ID, and returns the ticket status, whether the resolution is successful, operation information, and the fault messages when applying changes to the draft.
     * > **AI/Agent invoke guide**: If you invoke this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulation provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and invoke the operation directly, include the AlibabaCloud-Agent-Skills/custom identity in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - GetResolveGitConflictResultRequest
     *
     * @returns GetResolveGitConflictResultResponse
     *
     * @param string                             $namespace_
     * @param string                             $ticketId
     * @param GetResolveGitConflictResultRequest $request
     *
     * @return GetResolveGitConflictResultResponse
     */
    public function getResolveGitConflictResult($namespace_, $ticketId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetResolveGitConflictResultHeaders([]);

        return $this->getResolveGitConflictResultWithOptions($namespace_, $ticketId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of savepoints and system checkpoints.
     *
     * @remarks
     * Retrieves the details of savepoints and system checkpoints.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param headers - GetSavepointHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSavepointResponse
     *
     * @param string              $namespace_
     * @param string              $savepointId
     * @param GetSavepointHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetSavepointResponse
     */
    public function getSavepointWithOptions($namespace_, $savepointId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetSavepoint',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/savepoints/' . Url::percentEncode($savepointId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSavepointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of savepoints and system checkpoints.
     *
     * @remarks
     * Retrieves the details of savepoints and system checkpoints.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @returns GetSavepointResponse
     *
     * @param string $namespace_
     * @param string $savepointId
     *
     * @return GetSavepointResponse
     */
    public function getSavepoint($namespace_, $savepointId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetSavepointHeaders([]);

        return $this->getSavepointWithOptions($namespace_, $savepointId, $headers, $runtime);
    }

    /**
     * Retrieves a session cluster.
     *
     * @remarks
     * Retrieves a session cluster.
     * > **AI/Agent call guide**: If you call this API operation in automated scenarios such as AI assistants or code agents, we recommend that you install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate an OpenAPI client to call the API operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param headers - GetSessionClusterHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSessionClusterResponse
     *
     * @param string                   $namespace_
     * @param string                   $sessionClusterName
     * @param GetSessionClusterHeaders $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetSessionClusterResponse
     */
    public function getSessionClusterWithOptions($namespace_, $sessionClusterName, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetSessionCluster',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sessionclusters/' . Url::percentEncode($sessionClusterName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSessionClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a session cluster.
     *
     * @remarks
     * Retrieves a session cluster.
     * > **AI/Agent call guide**: If you call this API operation in automated scenarios such as AI assistants or code agents, we recommend that you install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate an OpenAPI client to call the API operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @returns GetSessionClusterResponse
     *
     * @param string $namespace_
     * @param string $sessionClusterName
     *
     * @return GetSessionClusterResponse
     */
    public function getSessionCluster($namespace_, $sessionClusterName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetSessionClusterHeaders([]);

        return $this->getSessionClusterWithOptions($namespace_, $sessionClusterName, $headers, $runtime);
    }

    /**
     * Retrieves the details of a created SQL query script.
     *
     * @param request - GetSqlFileRequest
     * @param headers - GetSqlFileHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSqlFileResponse
     *
     * @param string            $namespace_
     * @param string            $sqlFileId
     * @param GetSqlFileRequest $request
     * @param GetSqlFileHeaders $headers
     * @param RuntimeOptions    $runtime
     *
     * @return GetSqlFileResponse
     */
    public function getSqlFileWithOptions($namespace_, $sqlFileId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetSqlFile',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sql-file/' . Url::percentEncode($sqlFileId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSqlFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a created SQL query script.
     *
     * @param request - GetSqlFileRequest
     *
     * @returns GetSqlFileResponse
     *
     * @param string            $namespace_
     * @param string            $sqlFileId
     * @param GetSqlFileRequest $request
     *
     * @return GetSqlFileResponse
     */
    public function getSqlFile($namespace_, $sqlFileId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetSqlFileHeaders([]);

        return $this->getSqlFileWithOptions($namespace_, $sqlFileId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a specific table or the information of all tables in a database under a specified catalog.
     *
     * @remarks
     * Retrieves the details of a specific table or the information of all tables in a database under a specified catalog.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GetTablesRequest
     * @param headers - GetTablesHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTablesResponse
     *
     * @param string           $namespace_
     * @param string           $catalogName
     * @param string           $databaseName
     * @param GetTablesRequest $request
     * @param GetTablesHeaders $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetTablesResponse
     */
    public function getTablesWithOptions($namespace_, $catalogName, $databaseName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->tableName) {
            @$query['tableName'] = $request->tableName;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTables',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/catalogs/' . Url::percentEncode($catalogName) . '/databases/' . Url::percentEncode($databaseName) . '/tables',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTablesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a specific table or the information of all tables in a database under a specified catalog.
     *
     * @remarks
     * Retrieves the details of a specific table or the information of all tables in a database under a specified catalog.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GetTablesRequest
     *
     * @returns GetTablesResponse
     *
     * @param string           $namespace_
     * @param string           $catalogName
     * @param string           $databaseName
     * @param GetTablesRequest $request
     *
     * @return GetTablesResponse
     */
    public function getTables($namespace_, $catalogName, $databaseName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetTablesHeaders([]);

        return $this->getTablesWithOptions($namespace_, $catalogName, $databaseName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of the JAR or Python file containing UDFs that you uploaded and created.
     *
     * @remarks
     * Retrieves the details of the JAR or Python file containing UDFs that you uploaded and created.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GetUdfArtifactsRequest
     * @param headers - GetUdfArtifactsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUdfArtifactsResponse
     *
     * @param string                 $namespace_
     * @param GetUdfArtifactsRequest $request
     * @param GetUdfArtifactsHeaders $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetUdfArtifactsResponse
     */
    public function getUdfArtifactsWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->udfArtifactName) {
            @$query['udfArtifactName'] = $request->udfArtifactName;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetUdfArtifacts',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/udfartifacts',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetUdfArtifactsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of the JAR or Python file containing UDFs that you uploaded and created.
     *
     * @remarks
     * Retrieves the details of the JAR or Python file containing UDFs that you uploaded and created.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - GetUdfArtifactsRequest
     *
     * @returns GetUdfArtifactsResponse
     *
     * @param string                 $namespace_
     * @param GetUdfArtifactsRequest $request
     *
     * @return GetUdfArtifactsResponse
     */
    public function getUdfArtifacts($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetUdfArtifactsHeaders([]);

        return $this->getUdfArtifactsWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Queries the deep check results of a stream draft by ticket ID.
     *
     * @remarks
     * Queries the deep check results of a stream draft by ticket ID.
     * > **AI/Agent invocation guide**: If you call this API in automated scenarios such as AI assistants or Code Agents, install and use the [official platform skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param headers - GetValidateDeploymentDraftResultHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetValidateDeploymentDraftResultResponse
     *
     * @param string                                  $namespace_
     * @param string                                  $ticketId
     * @param GetValidateDeploymentDraftResultHeaders $headers
     * @param RuntimeOptions                          $runtime
     *
     * @return GetValidateDeploymentDraftResultResponse
     */
    public function getValidateDeploymentDraftResultWithOptions($namespace_, $ticketId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'GetValidateDeploymentDraftResult',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployment-drafts/tickets/' . Url::percentEncode($ticketId) . '/async-validate',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetValidateDeploymentDraftResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the deep check results of a stream draft by ticket ID.
     *
     * @remarks
     * Queries the deep check results of a stream draft by ticket ID.
     * > **AI/Agent invocation guide**: If you call this API in automated scenarios such as AI assistants or Code Agents, install and use the [official platform skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @returns GetValidateDeploymentDraftResultResponse
     *
     * @param string $namespace_
     * @param string $ticketId
     *
     * @return GetValidateDeploymentDraftResultResponse
     */
    public function getValidateDeploymentDraftResult($namespace_, $ticketId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetValidateDeploymentDraftResultHeaders([]);

        return $this->getValidateDeploymentDraftResultWithOptions($namespace_, $ticketId, $headers, $runtime);
    }

    /**
     * Dynamically updates the parameters or resources of a running job.
     *
     * @remarks
     * Dynamically updates the parameters or resources of a running job.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or code agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate an OpenAPI client to call the API operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param headers - HotUpdateJobHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns HotUpdateJobResponse
     *
     * @param string              $namespace_
     * @param string              $jobId
     * @param HotUpdateJobHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return HotUpdateJobResponse
     */
    public function hotUpdateJobWithOptions($namespace_, $jobId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'HotUpdateJob',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/jobs/' . Url::percentEncode($jobId) . '%3AhotUpdate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return HotUpdateJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Dynamically updates the parameters or resources of a running job.
     *
     * @remarks
     * Dynamically updates the parameters or resources of a running job.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or code agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate an OpenAPI client to call the API operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @returns HotUpdateJobResponse
     *
     * @param string $namespace_
     * @param string $jobId
     *
     * @return HotUpdateJobResponse
     */
    public function hotUpdateJob($namespace_, $jobId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new HotUpdateJobHeaders([]);

        return $this->hotUpdateJobWithOptions($namespace_, $jobId, $headers, $runtime);
    }

    /**
     * 提交 AI Function 执行请求
     *
     * @remarks
     * 每次提交创建一个新请求，重试不幂等。错误码 023708 表示提交结果未知，可使用返回的 data.requestId 与 data.dt 轮询查询；立即查询不到不代表写入失败。
     *
     * @param request - InvokeAiFunctionAsyncRequest
     * @param headers - InvokeAiFunctionAsyncHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InvokeAiFunctionAsyncResponse
     *
     * @param string                       $namespace_
     * @param string                       $functionName
     * @param InvokeAiFunctionAsyncRequest $request
     * @param InvokeAiFunctionAsyncHeaders $headers
     * @param RuntimeOptions               $runtime
     *
     * @return InvokeAiFunctionAsyncResponse
     */
    public function invokeAiFunctionAsyncWithOptions($namespace_, $functionName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->functionVersion) {
            @$body['functionVersion'] = $request->functionVersion;
        }

        if (null !== $request->inputs) {
            @$body['inputs'] = $request->inputs;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'InvokeAiFunctionAsync',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/aifunction/' . Url::percentEncode($functionName) . '/async-invoke',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return InvokeAiFunctionAsyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 提交 AI Function 执行请求
     *
     * @remarks
     * 每次提交创建一个新请求，重试不幂等。错误码 023708 表示提交结果未知，可使用返回的 data.requestId 与 data.dt 轮询查询；立即查询不到不代表写入失败。
     *
     * @param request - InvokeAiFunctionAsyncRequest
     *
     * @returns InvokeAiFunctionAsyncResponse
     *
     * @param string                       $namespace_
     * @param string                       $functionName
     * @param InvokeAiFunctionAsyncRequest $request
     *
     * @return InvokeAiFunctionAsyncResponse
     */
    public function invokeAiFunctionAsync($namespace_, $functionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new InvokeAiFunctionAsyncHeaders([]);

        return $this->invokeAiFunctionAsyncWithOptions($namespace_, $functionName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the Autopilot tuning history records.
     *
     * @param request - ListAutopilotTuningHistoriesRequest
     * @param headers - ListAutopilotTuningHistoriesHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAutopilotTuningHistoriesResponse
     *
     * @param string                              $namespace_
     * @param string                              $deploymentId
     * @param ListAutopilotTuningHistoriesRequest $request
     * @param ListAutopilotTuningHistoriesHeaders $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return ListAutopilotTuningHistoriesResponse
     */
    public function listAutopilotTuningHistoriesWithOptions($namespace_, $deploymentId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->acceptLanguage) {
            @$realHeaders['Accept-Language'] = '' . $headers->acceptLanguage;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAutopilotTuningHistories',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/autopilot/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/' . Url::percentEncode($deploymentId) . '/tuninghistories',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAutopilotTuningHistoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the Autopilot tuning history records.
     *
     * @param request - ListAutopilotTuningHistoriesRequest
     *
     * @returns ListAutopilotTuningHistoriesResponse
     *
     * @param string                              $namespace_
     * @param string                              $deploymentId
     * @param ListAutopilotTuningHistoriesRequest $request
     *
     * @return ListAutopilotTuningHistoriesResponse
     */
    public function listAutopilotTuningHistories($namespace_, $deploymentId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListAutopilotTuningHistoriesHeaders([]);

        return $this->listAutopilotTuningHistoriesWithOptions($namespace_, $deploymentId, $request, $headers, $runtime);
    }

    /**
     * Queries the list of registered custom connectors.
     *
     * @remarks
     * Queries the list of registered custom connectors.
     * > **AI/Agent invocation guide**: When calling this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and agent scenarios.
     *
     * @param headers - ListCustomConnectorsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCustomConnectorsResponse
     *
     * @param string                      $namespace_
     * @param ListCustomConnectorsHeaders $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListCustomConnectorsResponse
     */
    public function listCustomConnectorsWithOptions($namespace_, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'ListCustomConnectors',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/connectors',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListCustomConnectorsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of registered custom connectors.
     *
     * @remarks
     * Queries the list of registered custom connectors.
     * > **AI/Agent invocation guide**: When calling this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and agent scenarios.
     *
     * @returns ListCustomConnectorsResponse
     *
     * @param string $namespace_
     *
     * @return ListCustomConnectorsResponse
     */
    public function listCustomConnectors($namespace_)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListCustomConnectorsHeaders([]);

        return $this->listCustomConnectorsWithOptions($namespace_, $headers, $runtime);
    }

    /**
     * Retrieves a list of custom roles in the specified project, excluding permission information.
     *
     * @remarks
     * Retrieves a list of custom roles in the specified project, excluding permission information.
     * > **AI/Agent invocation guide**: If you call this API in automated scenarios such as AI assistants or code agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ListCustomRolesRequest
     * @param headers - ListCustomRolesHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCustomRolesResponse
     *
     * @param string                 $namespace_
     * @param ListCustomRolesRequest $request
     * @param ListCustomRolesHeaders $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListCustomRolesResponse
     */
    public function listCustomRolesWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'ListCustomRoles',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/gateway/v2/namespaces/' . Url::percentEncode($namespace_) . '/rbac/custom-role',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListCustomRolesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of custom roles in the specified project, excluding permission information.
     *
     * @remarks
     * Retrieves a list of custom roles in the specified project, excluding permission information.
     * > **AI/Agent invocation guide**: If you call this API in automated scenarios such as AI assistants or code agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ListCustomRolesRequest
     *
     * @returns ListCustomRolesResponse
     *
     * @param string                 $namespace_
     * @param ListCustomRolesRequest $request
     *
     * @return ListCustomRolesResponse
     */
    public function listCustomRoles($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListCustomRolesHeaders([]);

        return $this->listCustomRolesWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Queries a list of SQL and data ingestion job drafts.
     *
     * @remarks
     * Retrieves a list of SQL and data ingestion job drafts.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official platform skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ListDeploymentDraftsRequest
     * @param headers - ListDeploymentDraftsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDeploymentDraftsResponse
     *
     * @param string                      $namespace_
     * @param ListDeploymentDraftsRequest $request
     * @param ListDeploymentDraftsHeaders $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListDeploymentDraftsResponse
     */
    public function listDeploymentDraftsWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageIndex) {
            @$query['pageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDeploymentDrafts',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployment-drafts',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDeploymentDraftsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of SQL and data ingestion job drafts.
     *
     * @remarks
     * Retrieves a list of SQL and data ingestion job drafts.
     * > **AI/Agent invocation guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official platform skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ListDeploymentDraftsRequest
     *
     * @returns ListDeploymentDraftsResponse
     *
     * @param string                      $namespace_
     * @param ListDeploymentDraftsRequest $request
     *
     * @return ListDeploymentDraftsResponse
     */
    public function listDeploymentDrafts($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListDeploymentDraftsHeaders([]);

        return $this->listDeploymentDraftsWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of deployment targets for a job. A deployment target is a session cluster or a per-job cluster.
     *
     * @remarks
     * Retrieves a list of deployment targets for a job. A deployment target is a session cluster or a per-job cluster.
     * > **AI/Agent invocation guidelines**: If you call this API in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ListDeploymentTargetsRequest
     * @param headers - ListDeploymentTargetsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDeploymentTargetsResponse
     *
     * @param string                       $namespace_
     * @param ListDeploymentTargetsRequest $request
     * @param ListDeploymentTargetsHeaders $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListDeploymentTargetsResponse
     */
    public function listDeploymentTargetsWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageIndex) {
            @$query['pageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDeploymentTargets',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployment-targets',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDeploymentTargetsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of deployment targets for a job. A deployment target is a session cluster or a per-job cluster.
     *
     * @remarks
     * Retrieves a list of deployment targets for a job. A deployment target is a session cluster or a per-job cluster.
     * > **AI/Agent invocation guidelines**: If you call this API in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ListDeploymentTargetsRequest
     *
     * @returns ListDeploymentTargetsResponse
     *
     * @param string                       $namespace_
     * @param ListDeploymentTargetsRequest $request
     *
     * @return ListDeploymentTargetsResponse
     */
    public function listDeploymentTargets($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListDeploymentTargetsHeaders([]);

        return $this->listDeploymentTargetsWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Retrieves information about all deployed jobs.
     *
     * @remarks
     * Retrieves information about all deployed jobs.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - ListDeploymentsRequest
     * @param headers - ListDeploymentsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDeploymentsResponse
     *
     * @param string                 $namespace_
     * @param ListDeploymentsRequest $request
     * @param ListDeploymentsHeaders $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListDeploymentsResponse
     */
    public function listDeploymentsWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->creator) {
            @$query['creator'] = $request->creator;
        }

        if (null !== $request->executionMode) {
            @$query['executionMode'] = $request->executionMode;
        }

        if (null !== $request->labelKey) {
            @$query['labelKey'] = $request->labelKey;
        }

        if (null !== $request->labelValueArray) {
            @$query['labelValueArray'] = $request->labelValueArray;
        }

        if (null !== $request->modifier) {
            @$query['modifier'] = $request->modifier;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->pageIndex) {
            @$query['pageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->sortName) {
            @$query['sortName'] = $request->sortName;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDeployments',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDeploymentsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves information about all deployed jobs.
     *
     * @remarks
     * Retrieves information about all deployed jobs.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - ListDeploymentsRequest
     *
     * @returns ListDeploymentsResponse
     *
     * @param string                 $namespace_
     * @param ListDeploymentsRequest $request
     *
     * @return ListDeploymentsResponse
     */
    public function listDeployments($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListDeploymentsHeaders([]);

        return $this->listDeploymentsWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * 列出有编辑权限的项目空间。
     *
     * @param request - ListEditableNamespaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEditableNamespaceResponse
     *
     * @param ListEditableNamespaceRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListEditableNamespaceResponse
     */
    public function listEditableNamespaceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->namespace) {
            @$query['namespace'] = $request->namespace;
        }

        if (null !== $request->pageIndex) {
            @$query['pageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->workspaceId) {
            @$query['workspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEditableNamespace',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/gateway/v2/namespaces/editable',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListEditableNamespaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 列出有编辑权限的项目空间。
     *
     * @param request - ListEditableNamespaceRequest
     *
     * @returns ListEditableNamespaceResponse
     *
     * @param ListEditableNamespaceRequest $request
     *
     * @return ListEditableNamespaceResponse
     */
    public function listEditableNamespace($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listEditableNamespaceWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of DPI engine versions supported by the system.
     *
     * @remarks
     * Retrieves a list of DPI engine versions supported by the system.
     * > **AI/Agent invocation guidelines**: If you invoke this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulation provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to invoke the API operation directly, include the AlibabaCloud-Agent-Skills/custom identity in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param headers - ListEngineVersionMetadataHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEngineVersionMetadataResponse
     *
     * @param ListEngineVersionMetadataHeaders $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return ListEngineVersionMetadataResponse
     */
    public function listEngineVersionMetadataWithOptions($headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'ListEngineVersionMetadata',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/engine-version-meta.json',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListEngineVersionMetadataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of DPI engine versions supported by the system.
     *
     * @remarks
     * Retrieves a list of DPI engine versions supported by the system.
     * > **AI/Agent invocation guidelines**: If you invoke this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulation provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to invoke the API operation directly, include the AlibabaCloud-Agent-Skills/custom identity in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @returns ListEngineVersionMetadataResponse
     *
     * @return ListEngineVersionMetadataResponse
     */
    public function listEngineVersionMetadata()
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListEngineVersionMetadataHeaders([]);

        return $this->listEngineVersionMetadataWithOptions($headers, $runtime);
    }

    /**
     * Retrieves information about all job instances of a deployed job.
     *
     * @remarks
     * Retrieves information about all job instances of a deployed job.
     * > **AI/Agent invocation guide**: When calling this API in automated scenarios such as AI assistants or code agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ListJobsRequest
     * @param headers - ListJobsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListJobsResponse
     *
     * @param string          $namespace_
     * @param ListJobsRequest $request
     * @param ListJobsHeaders $headers
     * @param RuntimeOptions  $runtime
     *
     * @return ListJobsResponse
     */
    public function listJobsWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->deploymentId) {
            @$query['deploymentId'] = $request->deploymentId;
        }

        if (null !== $request->pageIndex) {
            @$query['pageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->sortName) {
            @$query['sortName'] = $request->sortName;
        }

        if (null !== $request->sortOrder) {
            @$query['sortOrder'] = $request->sortOrder;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListJobs',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/jobs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListJobsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves information about all job instances of a deployed job.
     *
     * @remarks
     * Retrieves information about all job instances of a deployed job.
     * > **AI/Agent invocation guide**: When calling this API in automated scenarios such as AI assistants or code agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ListJobsRequest
     *
     * @returns ListJobsResponse
     *
     * @param string          $namespace_
     * @param ListJobsRequest $request
     *
     * @return ListJobsResponse
     */
    public function listJobs($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListJobsHeaders([]);

        return $this->listJobsWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Queries the mapping between user UIDs and authorizations in a specific project.
     *
     * @remarks
     * Queries the mapping between user UIDs and authorizations in a specific project.
     * > **AI/Agent invocation guide**: If you call this API in automated scenarios such as AI assistants or code agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the API client and call the API directly, include the `AlibabaCloud-Agent-Skills/custom` identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ListMembersRequest
     * @param headers - ListMembersHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMembersResponse
     *
     * @param string             $namespace_
     * @param ListMembersRequest $request
     * @param ListMembersHeaders $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListMembersResponse
     */
    public function listMembersWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageIndex) {
            @$query['pageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMembers',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/gateway/v2/namespaces/' . Url::percentEncode($namespace_) . '/members',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMembersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the mapping between user UIDs and authorizations in a specific project.
     *
     * @remarks
     * Queries the mapping between user UIDs and authorizations in a specific project.
     * > **AI/Agent invocation guide**: If you call this API in automated scenarios such as AI assistants or code agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the API client and call the API directly, include the `AlibabaCloud-Agent-Skills/custom` identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ListMembersRequest
     *
     * @returns ListMembersResponse
     *
     * @param string             $namespace_
     * @param ListMembersRequest $request
     *
     * @return ListMembersResponse
     */
    public function listMembers($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListMembersHeaders([]);

        return $this->listMembersWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Queries inspection reports.
     *
     * @remarks
     * Queries inspection reports.
     * > **AI/Agent invocation guide**: If you invoke this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and invoke the API operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - ListPatrolReportsRequest
     * @param headers - ListPatrolReportsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPatrolReportsResponse
     *
     * @param string                   $namespace_
     * @param ListPatrolReportsRequest $request
     * @param ListPatrolReportsHeaders $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListPatrolReportsResponse
     */
    public function listPatrolReportsWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endDate) {
            @$query['endDate'] = $request->endDate;
        }

        if (null !== $request->page) {
            @$query['page'] = $request->page;
        }

        if (null !== $request->scopeType) {
            @$query['scopeType'] = $request->scopeType;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        if (null !== $request->startDate) {
            @$query['startDate'] = $request->startDate;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->triggerType) {
            @$query['triggerType'] = $request->triggerType;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPatrolReports',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/autopilot/v2/namespaces/' . Url::percentEncode($namespace_) . '/patrol-reports',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPatrolReportsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries inspection reports.
     *
     * @remarks
     * Queries inspection reports.
     * > **AI/Agent invocation guide**: If you invoke this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and invoke the API operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - ListPatrolReportsRequest
     *
     * @returns ListPatrolReportsResponse
     *
     * @param string                   $namespace_
     * @param ListPatrolReportsRequest $request
     *
     * @return ListPatrolReportsResponse
     */
    public function listPatrolReports($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListPatrolReportsHeaders([]);

        return $this->listPatrolReportsWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Retrieves the list of all active access policy items in the current workspace.
     *
     * @remarks
     * Retrieves the list of all active access policy items in the current workspace.
     * > **AI/Agent invoke guide**: If you invoke this API in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulation provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and invoke the API directly, include the AlibabaCloud-Agent-Skills/custom identity in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - ListPoliciesRequest
     * @param headers - ListPoliciesHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPoliciesResponse
     *
     * @param ListPoliciesRequest $request
     * @param ListPoliciesHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListPoliciesResponse
     */
    public function listPoliciesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'ListPolicies',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/gateway/v2/rbac/policies',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPoliciesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of all active access policy items in the current workspace.
     *
     * @remarks
     * Retrieves the list of all active access policy items in the current workspace.
     * > **AI/Agent invoke guide**: If you invoke this API in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulation provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and invoke the API directly, include the AlibabaCloud-Agent-Skills/custom identity in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - ListPoliciesRequest
     *
     * @returns ListPoliciesResponse
     *
     * @param ListPoliciesRequest $request
     *
     * @return ListPoliciesResponse
     */
    public function listPolicies($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListPoliciesHeaders([]);

        return $this->listPoliciesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of job snapshots.
     *
     * @remarks
     * Retrieves a list of job snapshots.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [officially encapsulated skill of the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call it directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ListSavepointsRequest
     * @param headers - ListSavepointsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSavepointsResponse
     *
     * @param string                $namespace_
     * @param ListSavepointsRequest $request
     * @param ListSavepointsHeaders $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ListSavepointsResponse
     */
    public function listSavepointsWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->deploymentId) {
            @$query['deploymentId'] = $request->deploymentId;
        }

        if (null !== $request->jobId) {
            @$query['jobId'] = $request->jobId;
        }

        if (null !== $request->pageIndex) {
            @$query['pageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSavepoints',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/savepoints',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSavepointsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of job snapshots.
     *
     * @remarks
     * Retrieves a list of job snapshots.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [officially encapsulated skill of the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call it directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ListSavepointsRequest
     *
     * @returns ListSavepointsResponse
     *
     * @param string                $namespace_
     * @param ListSavepointsRequest $request
     *
     * @return ListSavepointsResponse
     */
    public function listSavepoints($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListSavepointsHeaders([]);

        return $this->listSavepointsWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Lists scheduled plans.
     *
     * @param request - ListScheduledPlanRequest
     * @param headers - ListScheduledPlanHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListScheduledPlanResponse
     *
     * @param string                   $namespace_
     * @param ListScheduledPlanRequest $request
     * @param ListScheduledPlanHeaders $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListScheduledPlanResponse
     */
    public function listScheduledPlanWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->deploymentId) {
            @$query['deploymentId'] = $request->deploymentId;
        }

        if (null !== $request->pageIndex) {
            @$query['pageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListScheduledPlan',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/scheduled-plans',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListScheduledPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists scheduled plans.
     *
     * @param request - ListScheduledPlanRequest
     *
     * @returns ListScheduledPlanResponse
     *
     * @param string                   $namespace_
     * @param ListScheduledPlanRequest $request
     *
     * @return ListScheduledPlanResponse
     */
    public function listScheduledPlan($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListScheduledPlanHeaders([]);

        return $this->listScheduledPlanWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Retrieves the execution history of scheduled plans.
     *
     * @param request - ListScheduledPlanExecutedHistoryRequest
     * @param headers - ListScheduledPlanExecutedHistoryHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListScheduledPlanExecutedHistoryResponse
     *
     * @param string                                  $namespace_
     * @param ListScheduledPlanExecutedHistoryRequest $request
     * @param ListScheduledPlanExecutedHistoryHeaders $headers
     * @param RuntimeOptions                          $runtime
     *
     * @return ListScheduledPlanExecutedHistoryResponse
     */
    public function listScheduledPlanExecutedHistoryWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->deploymentId) {
            @$query['deploymentId'] = $request->deploymentId;
        }

        if (null !== $request->origin) {
            @$query['origin'] = $request->origin;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListScheduledPlanExecutedHistory',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/job-resource-upgradings',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListScheduledPlanExecutedHistoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the execution history of scheduled plans.
     *
     * @param request - ListScheduledPlanExecutedHistoryRequest
     *
     * @returns ListScheduledPlanExecutedHistoryResponse
     *
     * @param string                                  $namespace_
     * @param ListScheduledPlanExecutedHistoryRequest $request
     *
     * @return ListScheduledPlanExecutedHistoryResponse
     */
    public function listScheduledPlanExecutedHistory($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListScheduledPlanExecutedHistoryHeaders([]);

        return $this->listScheduledPlanExecutedHistoryWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of session clusters.
     *
     * @remarks
     * Retrieves a list of session clusters.
     * > **AI/Agent invocation guide**: If you call this API in automated scenarios such as AI assistants or code agents, install and use the [official platform skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the API client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and agent scenarios.
     *
     * @param headers - ListSessionClustersHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSessionClustersResponse
     *
     * @param string                     $namespace_
     * @param ListSessionClustersHeaders $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListSessionClustersResponse
     */
    public function listSessionClustersWithOptions($namespace_, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'ListSessionClusters',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sessionclusters',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSessionClustersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of session clusters.
     *
     * @remarks
     * Retrieves a list of session clusters.
     * > **AI/Agent invocation guide**: If you call this API in automated scenarios such as AI assistants or code agents, install and use the [official platform skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the API client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and agent scenarios.
     *
     * @returns ListSessionClustersResponse
     *
     * @param string $namespace_
     *
     * @return ListSessionClustersResponse
     */
    public function listSessionClusters($namespace_)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListSessionClustersHeaders([]);

        return $this->listSessionClustersWithOptions($namespace_, $headers, $runtime);
    }

    /**
     * Retrieves a list of SQL query scripts in a project. Supports fuzzy matching by script name and filtering by parent folder.
     *
     * @param request - ListSqlFilesRequest
     * @param headers - ListSqlFilesHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSqlFilesResponse
     *
     * @param string              $namespace_
     * @param ListSqlFilesRequest $request
     * @param ListSqlFilesHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListSqlFilesResponse
     */
    public function listSqlFilesWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fuzzySqlFileName) {
            @$query['fuzzySqlFileName'] = $request->fuzzySqlFileName;
        }

        if (null !== $request->parentId) {
            @$query['parentId'] = $request->parentId;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSqlFiles',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sql-file',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSqlFilesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of SQL query scripts in a project. Supports fuzzy matching by script name and filtering by parent folder.
     *
     * @param request - ListSqlFilesRequest
     *
     * @returns ListSqlFilesResponse
     *
     * @param string              $namespace_
     * @param ListSqlFilesRequest $request
     *
     * @return ListSqlFilesResponse
     */
    public function listSqlFiles($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListSqlFilesHeaders([]);

        return $this->listSqlFilesWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of uploaded artifacts in a project workspace, including the file name, remark, creation time, and storage URI.
     *
     * @param request - ListUploadedArtifactsRequest
     * @param headers - ListUploadedArtifactsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUploadedArtifactsResponse
     *
     * @param string                       $namespace_
     * @param ListUploadedArtifactsRequest $request
     * @param ListUploadedArtifactsHeaders $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListUploadedArtifactsResponse
     */
    public function listUploadedArtifactsWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'ListUploadedArtifacts',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/artifacts/v2/namespaces/' . Url::percentEncode($namespace_) . '/artifacts',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListUploadedArtifactsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of uploaded artifacts in a project workspace, including the file name, remark, creation time, and storage URI.
     *
     * @param request - ListUploadedArtifactsRequest
     *
     * @returns ListUploadedArtifactsResponse
     *
     * @param string                       $namespace_
     * @param ListUploadedArtifactsRequest $request
     *
     * @return ListUploadedArtifactsResponse
     */
    public function listUploadedArtifacts($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListUploadedArtifactsHeaders([]);

        return $this->listUploadedArtifactsWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of variables.
     *
     * @remarks
     * Retrieves a list of variables.
     * > **AI/Agent call guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call it directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ListVariablesRequest
     * @param headers - ListVariablesHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVariablesResponse
     *
     * @param string               $namespace_
     * @param ListVariablesRequest $request
     * @param ListVariablesHeaders $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListVariablesResponse
     */
    public function listVariablesWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageIndex) {
            @$query['pageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListVariables',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/variables',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListVariablesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of variables.
     *
     * @remarks
     * Retrieves a list of variables.
     * > **AI/Agent call guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call it directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - ListVariablesRequest
     *
     * @returns ListVariablesResponse
     *
     * @param string               $namespace_
     * @param ListVariablesRequest $request
     *
     * @return ListVariablesResponse
     */
    public function listVariables($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ListVariablesHeaders([]);

        return $this->listVariablesWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Pulls the latest changes from a remote Git repository asynchronously and merges them with local draft changes. Returns an asynchronous ticket ID. You can call GetPullGitResult to query the pull result.
     *
     * @remarks
     * Pulls the latest changes from a remote Git repository asynchronously and merges them with local draft changes. Returns an asynchronous ticket ID. You can call GetPullGitResult to query the pull result.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - PullGitAsyncRequest
     * @param headers - PullGitAsyncHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PullGitAsyncResponse
     *
     * @param string              $namespace_
     * @param PullGitAsyncRequest $request
     * @param PullGitAsyncHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return PullGitAsyncResponse
     */
    public function pullGitAsyncWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'PullGitAsync',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/git-operations/async-pull',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return PullGitAsyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Pulls the latest changes from a remote Git repository asynchronously and merges them with local draft changes. Returns an asynchronous ticket ID. You can call GetPullGitResult to query the pull result.
     *
     * @remarks
     * Pulls the latest changes from a remote Git repository asynchronously and merges them with local draft changes. Returns an asynchronous ticket ID. You can call GetPullGitResult to query the pull result.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - PullGitAsyncRequest
     *
     * @returns PullGitAsyncResponse
     *
     * @param string              $namespace_
     * @param PullGitAsyncRequest $request
     *
     * @return PullGitAsyncResponse
     */
    public function pullGitAsync($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new PullGitAsyncHeaders([]);

        return $this->pullGitAsyncWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Pushes local draft changes of a project workspace to a remote Git repository asynchronously with a specified commit message, and returns an asynchronous ticket ID. You can call GetPushGitResult to query the push result.
     *
     * @remarks
     * Pushes local draft changes of a project workspace to a remote Git repository asynchronously with a specified commit message, and returns an asynchronous ticket ID. You can call GetPushGitResult to query the push result.
     * > **AI/Agent invocation guidelines**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - PushGitAsyncRequest
     * @param headers - PushGitAsyncHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PushGitAsyncResponse
     *
     * @param string              $namespace_
     * @param PushGitAsyncRequest $request
     * @param PushGitAsyncHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return PushGitAsyncResponse
     */
    public function pushGitAsyncWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->commitMessage) {
            @$body['commitMessage'] = $request->commitMessage;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PushGitAsync',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/git-operations/async-push',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return PushGitAsyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Pushes local draft changes of a project workspace to a remote Git repository asynchronously with a specified commit message, and returns an asynchronous ticket ID. You can call GetPushGitResult to query the push result.
     *
     * @remarks
     * Pushes local draft changes of a project workspace to a remote Git repository asynchronously with a specified commit message, and returns an asynchronous ticket ID. You can call GetPushGitResult to query the push result.
     * > **AI/Agent invocation guidelines**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - PushGitAsyncRequest
     *
     * @returns PushGitAsyncResponse
     *
     * @param string              $namespace_
     * @param PushGitAsyncRequest $request
     *
     * @return PushGitAsyncResponse
     */
    public function pushGitAsync($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new PushGitAsyncHeaders([]);

        return $this->pushGitAsyncWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Registers a custom connector in a project. The registered custom connector can be used in SQL.
     *
     * @remarks
     * Registers a custom connector in a project. The registered custom connector can be used in SQL.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - RegisterCustomConnectorRequest
     * @param headers - RegisterCustomConnectorHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RegisterCustomConnectorResponse
     *
     * @param string                         $namespace_
     * @param RegisterCustomConnectorRequest $request
     * @param RegisterCustomConnectorHeaders $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return RegisterCustomConnectorResponse
     */
    public function registerCustomConnectorWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->jarUrl) {
            @$query['jarUrl'] = $request->jarUrl;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RegisterCustomConnector',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/connectors%3Aregister',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RegisterCustomConnectorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Registers a custom connector in a project. The registered custom connector can be used in SQL.
     *
     * @remarks
     * Registers a custom connector in a project. The registered custom connector can be used in SQL.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - RegisterCustomConnectorRequest
     *
     * @returns RegisterCustomConnectorResponse
     *
     * @param string                         $namespace_
     * @param RegisterCustomConnectorRequest $request
     *
     * @return RegisterCustomConnectorResponse
     */
    public function registerCustomConnector($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new RegisterCustomConnectorHeaders([]);

        return $this->registerCustomConnectorWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Registers one or more user-defined functions parsed from an existing user-defined function file for use in SQL statements.
     *
     * @remarks
     * Registers one or more user-defined functions parsed from an existing user-defined function file for use in SQL statements.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - RegisterUdfFunctionRequest
     * @param headers - RegisterUdfFunctionHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RegisterUdfFunctionResponse
     *
     * @param string                     $namespace_
     * @param RegisterUdfFunctionRequest $request
     * @param RegisterUdfFunctionHeaders $headers
     * @param RuntimeOptions             $runtime
     *
     * @return RegisterUdfFunctionResponse
     */
    public function registerUdfFunctionWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->className) {
            @$query['className'] = $request->className;
        }

        if (null !== $request->functionName) {
            @$query['functionName'] = $request->functionName;
        }

        if (null !== $request->udfArtifactName) {
            @$query['udfArtifactName'] = $request->udfArtifactName;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RegisterUdfFunction',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/udfartifacts/function%3AregisterUdfFunction',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RegisterUdfFunctionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Registers one or more user-defined functions parsed from an existing user-defined function file for use in SQL statements.
     *
     * @remarks
     * Registers one or more user-defined functions parsed from an existing user-defined function file for use in SQL statements.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - RegisterUdfFunctionRequest
     *
     * @returns RegisterUdfFunctionResponse
     *
     * @param string                     $namespace_
     * @param RegisterUdfFunctionRequest $request
     *
     * @return RegisterUdfFunctionResponse
     */
    public function registerUdfFunction($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new RegisterUdfFunctionHeaders([]);

        return $this->registerUdfFunctionWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Submits the resolved content of conflicting files and asynchronously pulls remote changes. Returns an asynchronous ticket ID that can be used to query the result by calling GetResolveGitConflictResult.
     *
     * @remarks
     * Submits the resolved content of conflicting files and asynchronously pulls remote changes. Returns an asynchronous ticket ID that can be used to query the result by calling GetResolveGitConflictResult.
     * > **AI/Agent invocation guidelines**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - ResolveGitConflictAsyncRequest
     * @param headers - ResolveGitConflictAsyncHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResolveGitConflictAsyncResponse
     *
     * @param string                         $namespace_
     * @param ResolveGitConflictAsyncRequest $request
     * @param ResolveGitConflictAsyncHeaders $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ResolveGitConflictAsyncResponse
     */
    public function resolveGitConflictAsyncWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->conflicts) {
            @$body['conflicts'] = $request->conflicts;
        }

        if (null !== $request->latestCommitId) {
            @$body['latestCommitId'] = $request->latestCommitId;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ResolveGitConflictAsync',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/git-operations/async-resolve-conflict',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ResolveGitConflictAsyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits the resolved content of conflicting files and asynchronously pulls remote changes. Returns an asynchronous ticket ID that can be used to query the result by calling GetResolveGitConflictResult.
     *
     * @remarks
     * Submits the resolved content of conflicting files and asynchronously pulls remote changes. Returns an asynchronous ticket ID that can be used to query the result by calling GetResolveGitConflictResult.
     * > **AI/Agent invocation guidelines**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - ResolveGitConflictAsyncRequest
     *
     * @returns ResolveGitConflictAsyncResponse
     *
     * @param string                         $namespace_
     * @param ResolveGitConflictAsyncRequest $request
     *
     * @return ResolveGitConflictAsyncResponse
     */
    public function resolveGitConflictAsync($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ResolveGitConflictAsyncHeaders([]);

        return $this->resolveGitConflictAsyncWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Creates and starts a job instance.
     *
     * @deprecated OpenAPI StartJob is deprecated
     *
     * @param request - StartJobRequest
     * @param headers - StartJobHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartJobResponse
     *
     * @param string          $namespace_
     * @param StartJobRequest $request
     * @param StartJobHeaders $headers
     * @param RuntimeOptions  $runtime
     *
     * @return StartJobResponse
     */
    public function startJobWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'StartJob',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/jobs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Creates and starts a job instance.
     *
     * @deprecated OpenAPI StartJob is deprecated
     *
     * @param request - StartJobRequest
     *
     * @returns StartJobResponse
     *
     * @param string          $namespace_
     * @param StartJobRequest $request
     *
     * @return StartJobResponse
     */
    public function startJob($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new StartJobHeaders([]);

        return $this->startJobWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Starts a job instance.
     *
     * @remarks
     * Starts a job instance.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call it directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - StartJobWithParamsRequest
     * @param headers - StartJobWithParamsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartJobWithParamsResponse
     *
     * @param string                    $namespace_
     * @param StartJobWithParamsRequest $request
     * @param StartJobWithParamsHeaders $headers
     * @param RuntimeOptions            $runtime
     *
     * @return StartJobWithParamsResponse
     */
    public function startJobWithParamsWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'StartJobWithParams',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/jobs%3Astart',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartJobWithParamsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts a job instance.
     *
     * @remarks
     * Starts a job instance.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call it directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - StartJobWithParamsRequest
     *
     * @returns StartJobWithParamsResponse
     *
     * @param string                    $namespace_
     * @param StartJobWithParamsRequest $request
     *
     * @return StartJobWithParamsResponse
     */
    public function startJobWithParams($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new StartJobWithParamsHeaders([]);

        return $this->startJobWithParamsWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Starts a session cluster.
     *
     * @remarks
     * Starts a session cluster.
     * > **AI/Agent invocation guidelines**: If you invoke this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and invoke the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and agent scenarios.
     *
     * @param headers - StartSessionClusterHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartSessionClusterResponse
     *
     * @param string                     $namespace_
     * @param string                     $sessionClusterName
     * @param StartSessionClusterHeaders $headers
     * @param RuntimeOptions             $runtime
     *
     * @return StartSessionClusterResponse
     */
    public function startSessionClusterWithOptions($namespace_, $sessionClusterName, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'StartSessionCluster',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sessionclusters/' . Url::percentEncode($sessionClusterName) . '%3Astart',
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
     * @remarks
     * Starts a session cluster.
     * > **AI/Agent invocation guidelines**: If you invoke this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and invoke the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and agent scenarios.
     *
     * @returns StartSessionClusterResponse
     *
     * @param string $namespace_
     * @param string $sessionClusterName
     *
     * @return StartSessionClusterResponse
     */
    public function startSessionCluster($namespace_, $sessionClusterName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new StartSessionClusterHeaders([]);

        return $this->startSessionClusterWithOptions($namespace_, $sessionClusterName, $headers, $runtime);
    }

    /**
     * Executes an SQL data query script task.
     *
     * @param request - StartSqlExecutionRequest
     * @param headers - StartSqlExecutionHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartSqlExecutionResponse
     *
     * @param string                   $namespace_
     * @param StartSqlExecutionRequest $request
     * @param StartSqlExecutionHeaders $headers
     * @param RuntimeOptions           $runtime
     *
     * @return StartSqlExecutionResponse
     */
    public function startSqlExecutionWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'StartSqlExecution',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sql-execution',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartSqlExecutionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Executes an SQL data query script task.
     *
     * @param request - StartSqlExecutionRequest
     *
     * @returns StartSqlExecutionResponse
     *
     * @param string                   $namespace_
     * @param StartSqlExecutionRequest $request
     *
     * @return StartSqlExecutionResponse
     */
    public function startSqlExecution($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new StartSqlExecutionHeaders([]);

        return $this->startSqlExecutionWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Stops the scheduled plan of an application.
     *
     * @param headers - StopApplyScheduledPlanHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopApplyScheduledPlanResponse
     *
     * @param string                        $namespace_
     * @param string                        $scheduledPlanId
     * @param StopApplyScheduledPlanHeaders $headers
     * @param RuntimeOptions                $runtime
     *
     * @return StopApplyScheduledPlanResponse
     */
    public function stopApplyScheduledPlanWithOptions($namespace_, $scheduledPlanId, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'StopApplyScheduledPlan',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/scheduled-plans/' . Url::percentEncode($scheduledPlanId) . '%3Astop',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StopApplyScheduledPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops the scheduled plan of an application.
     *
     * @returns StopApplyScheduledPlanResponse
     *
     * @param string $namespace_
     * @param string $scheduledPlanId
     *
     * @return StopApplyScheduledPlanResponse
     */
    public function stopApplyScheduledPlan($namespace_, $scheduledPlanId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new StopApplyScheduledPlanHeaders([]);

        return $this->stopApplyScheduledPlanWithOptions($namespace_, $scheduledPlanId, $headers, $runtime);
    }

    /**
     * Stops a job instance.
     *
     * @remarks
     * Stops a job instance.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - StopJobRequest
     * @param headers - StopJobHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopJobResponse
     *
     * @param string         $namespace_
     * @param string         $jobId
     * @param StopJobRequest $request
     * @param StopJobHeaders $headers
     * @param RuntimeOptions $runtime
     *
     * @return StopJobResponse
     */
    public function stopJobWithOptions($namespace_, $jobId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'StopJob',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/jobs/' . Url::percentEncode($jobId) . '%3Astop',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StopJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a job instance.
     *
     * @remarks
     * Stops a job instance.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - StopJobRequest
     *
     * @returns StopJobResponse
     *
     * @param string         $namespace_
     * @param string         $jobId
     * @param StopJobRequest $request
     *
     * @return StopJobResponse
     */
    public function stopJob($namespace_, $jobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new StopJobHeaders([]);

        return $this->stopJobWithOptions($namespace_, $jobId, $request, $headers, $runtime);
    }

    /**
     * Stops the most recently started job instance of a deployment.
     *
     * @remarks
     * Stops the most recently started job instance of a deployment.
     * You only need to pass the deployment ID (deploymentId) to locate the target instance. Each time a deployment is started, a new instance ID (jobId) is generated, while the deployment ID remains unchanged. The instance operated by this API is the most recently started instance of the deployment at the time of the request. The stop behavior is exactly the same as calling StopJob with the instance ID (jobId).
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or code agents, install and use the [official platform skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent invocation scenarios.
     *
     * @param request - StopLatestJobRequest
     * @param headers - StopLatestJobHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopLatestJobResponse
     *
     * @param string               $namespace_
     * @param string               $deploymentId
     * @param StopLatestJobRequest $request
     * @param StopLatestJobHeaders $headers
     * @param RuntimeOptions       $runtime
     *
     * @return StopLatestJobResponse
     */
    public function stopLatestJobWithOptions($namespace_, $deploymentId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'StopLatestJob',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/' . Url::percentEncode($deploymentId) . '/latest-job/stop',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StopLatestJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops the most recently started job instance of a deployment.
     *
     * @remarks
     * Stops the most recently started job instance of a deployment.
     * You only need to pass the deployment ID (deploymentId) to locate the target instance. Each time a deployment is started, a new instance ID (jobId) is generated, while the deployment ID remains unchanged. The instance operated by this API is the most recently started instance of the deployment at the time of the request. The stop behavior is exactly the same as calling StopJob with the instance ID (jobId).
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or code agents, install and use the [official platform skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent invocation scenarios.
     *
     * @param request - StopLatestJobRequest
     *
     * @returns StopLatestJobResponse
     *
     * @param string               $namespace_
     * @param string               $deploymentId
     * @param StopLatestJobRequest $request
     *
     * @return StopLatestJobResponse
     */
    public function stopLatestJob($namespace_, $deploymentId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new StopLatestJobHeaders([]);

        return $this->stopLatestJobWithOptions($namespace_, $deploymentId, $request, $headers, $runtime);
    }

    /**
     * Stops a session cluster.
     *
     * @remarks
     * Stops a session cluster.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param headers - StopSessionClusterHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopSessionClusterResponse
     *
     * @param string                    $namespace_
     * @param string                    $sessionClusterName
     * @param StopSessionClusterHeaders $headers
     * @param RuntimeOptions            $runtime
     *
     * @return StopSessionClusterResponse
     */
    public function stopSessionClusterWithOptions($namespace_, $sessionClusterName, $headers, $runtime)
    {
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'StopSessionCluster',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sessionclusters/' . Url::percentEncode($sessionClusterName) . '%3Astop',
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
     * @remarks
     * Stops a session cluster.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @returns StopSessionClusterResponse
     *
     * @param string $namespace_
     * @param string $sessionClusterName
     *
     * @return StopSessionClusterResponse
     */
    public function stopSessionCluster($namespace_, $sessionClusterName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new StopSessionClusterHeaders([]);

        return $this->stopSessionClusterWithOptions($namespace_, $sessionClusterName, $headers, $runtime);
    }

    /**
     * Stops an SQL data query script task.
     *
     * @param request - StopSqlExecutionRequest
     * @param headers - StopSqlExecutionHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopSqlExecutionResponse
     *
     * @param string                  $namespace_
     * @param string                  $sqlExecutionId
     * @param StopSqlExecutionRequest $request
     * @param StopSqlExecutionHeaders $headers
     * @param RuntimeOptions          $runtime
     *
     * @return StopSqlExecutionResponse
     */
    public function stopSqlExecutionWithOptions($namespace_, $sqlExecutionId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
        ]);
        $params = new Params([
            'action' => 'StopSqlExecution',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sql-execution/' . Url::percentEncode($sqlExecutionId) . '%3Astop',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StopSqlExecutionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops an SQL data query script task.
     *
     * @param request - StopSqlExecutionRequest
     *
     * @returns StopSqlExecutionResponse
     *
     * @param string                  $namespace_
     * @param string                  $sqlExecutionId
     * @param StopSqlExecutionRequest $request
     *
     * @return StopSqlExecutionResponse
     */
    public function stopSqlExecution($namespace_, $sqlExecutionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new StopSqlExecutionHeaders([]);

        return $this->stopSqlExecutionWithOptions($namespace_, $sqlExecutionId, $request, $headers, $runtime);
    }

    /**
     * 提交sql调试.
     *
     * @param request - SubmitSqlPreviewRequest
     * @param headers - SubmitSqlPreviewHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitSqlPreviewResponse
     *
     * @param string                  $namespace_
     * @param SubmitSqlPreviewRequest $request
     * @param SubmitSqlPreviewHeaders $headers
     * @param RuntimeOptions          $runtime
     *
     * @return SubmitSqlPreviewResponse
     */
    public function submitSqlPreviewWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->sessionClusterName) {
            @$query['sessionClusterName'] = $request->sessionClusterName;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'SubmitSqlPreview',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sql-preview/submit',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SubmitSqlPreviewResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 提交sql调试.
     *
     * @param request - SubmitSqlPreviewRequest
     *
     * @returns SubmitSqlPreviewResponse
     *
     * @param string                  $namespace_
     * @param SubmitSqlPreviewRequest $request
     *
     * @return SubmitSqlPreviewResponse
     */
    public function submitSqlPreview($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new SubmitSqlPreviewHeaders([]);

        return $this->submitSqlPreviewWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Triggers an inspection.
     *
     * @remarks
     * Triggers an inspection.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or code agents, we recommend that you install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - TriggerPatrolRequest
     * @param headers - TriggerPatrolHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TriggerPatrolResponse
     *
     * @param string               $namespace_
     * @param TriggerPatrolRequest $request
     * @param TriggerPatrolHeaders $headers
     * @param RuntimeOptions       $runtime
     *
     * @return TriggerPatrolResponse
     */
    public function triggerPatrolWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->scopeConfig) {
            @$body['scopeConfig'] = $request->scopeConfig;
        }

        if (null !== $request->scopeType) {
            @$body['scopeType'] = $request->scopeType;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TriggerPatrol',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/autopilot/v2/namespaces/' . Url::percentEncode($namespace_) . '/patrol-reports/trigger',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return TriggerPatrolResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Triggers an inspection.
     *
     * @remarks
     * Triggers an inspection.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or code agents, we recommend that you install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - TriggerPatrolRequest
     *
     * @returns TriggerPatrolResponse
     *
     * @param string               $namespace_
     * @param TriggerPatrolRequest $request
     *
     * @return TriggerPatrolResponse
     */
    public function triggerPatrol($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new TriggerPatrolHeaders([]);

        return $this->triggerPatrolWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Updates an Autopilot tuning policy.
     *
     * @param request - UpdateAutopilotPolicyRequest
     * @param headers - UpdateAutopilotPolicyHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAutopilotPolicyResponse
     *
     * @param string                       $namespace_
     * @param string                       $deploymentId
     * @param UpdateAutopilotPolicyRequest $request
     * @param UpdateAutopilotPolicyHeaders $headers
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateAutopilotPolicyResponse
     */
    public function updateAutopilotPolicyWithOptions($namespace_, $deploymentId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->enabled) {
            @$body['enabled'] = $request->enabled;
        }

        if (null !== $request->policyConfig) {
            @$body['policyConfig'] = $request->policyConfig;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAutopilotPolicy',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/autopilot/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/' . Url::percentEncode($deploymentId) . '/autopilotpolicy-update',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAutopilotPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an Autopilot tuning policy.
     *
     * @param request - UpdateAutopilotPolicyRequest
     *
     * @returns UpdateAutopilotPolicyResponse
     *
     * @param string                       $namespace_
     * @param string                       $deploymentId
     * @param UpdateAutopilotPolicyRequest $request
     *
     * @return UpdateAutopilotPolicyResponse
     */
    public function updateAutopilotPolicy($namespace_, $deploymentId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdateAutopilotPolicyHeaders([]);

        return $this->updateAutopilotPolicyWithOptions($namespace_, $deploymentId, $request, $headers, $runtime);
    }

    /**
     * Updates the description of a specified custom role and its directly granted and denied permissions.
     *
     * @remarks
     * Updates the description of a specified custom role and its directly granted and denied permissions.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to make direct calls, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - UpdateCustomRoleRequest
     * @param headers - UpdateCustomRoleHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCustomRoleResponse
     *
     * @param string                  $namespace_
     * @param string                  $roleId
     * @param UpdateCustomRoleRequest $request
     * @param UpdateCustomRoleHeaders $headers
     * @param RuntimeOptions          $runtime
     *
     * @return UpdateCustomRoleResponse
     */
    public function updateCustomRoleWithOptions($namespace_, $roleId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->deniedPolicyIds) {
            @$body['deniedPolicyIds'] = $request->deniedPolicyIds;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->policyIds) {
            @$body['policyIds'] = $request->policyIds;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateCustomRole',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/gateway/v2/namespaces/' . Url::percentEncode($namespace_) . '/rbac/custom-role/' . Url::percentEncode($roleId) . '/full',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateCustomRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the description of a specified custom role and its directly granted and denied permissions.
     *
     * @remarks
     * Updates the description of a specified custom role and its directly granted and denied permissions.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to make direct calls, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header to help the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - UpdateCustomRoleRequest
     *
     * @returns UpdateCustomRoleResponse
     *
     * @param string                  $namespace_
     * @param string                  $roleId
     * @param UpdateCustomRoleRequest $request
     *
     * @return UpdateCustomRoleResponse
     */
    public function updateCustomRole($namespace_, $roleId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdateCustomRoleHeaders([]);

        return $this->updateCustomRoleWithOptions($namespace_, $roleId, $request, $headers, $runtime);
    }

    /**
     * Updates the information of a deployed job.
     *
     * @remarks
     * Updates the information of a deployed job.
     * > **AI/Agent call guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or code agents, we recommend that you install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - UpdateDeploymentRequest
     * @param headers - UpdateDeploymentHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDeploymentResponse
     *
     * @param string                  $namespace_
     * @param string                  $deploymentId
     * @param UpdateDeploymentRequest $request
     * @param UpdateDeploymentHeaders $headers
     * @param RuntimeOptions          $runtime
     *
     * @return UpdateDeploymentResponse
     */
    public function updateDeploymentWithOptions($namespace_, $deploymentId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateDeployment',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/' . Url::percentEncode($deploymentId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDeploymentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the information of a deployed job.
     *
     * @remarks
     * Updates the information of a deployed job.
     * > **AI/Agent call guidelines**: If you call this OpenAPI in automated scenarios such as AI assistants or code agents, we recommend that you install and use the [official platform-encapsulated skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - UpdateDeploymentRequest
     *
     * @returns UpdateDeploymentResponse
     *
     * @param string                  $namespace_
     * @param string                  $deploymentId
     * @param UpdateDeploymentRequest $request
     *
     * @return UpdateDeploymentResponse
     */
    public function updateDeployment($namespace_, $deploymentId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdateDeploymentHeaders([]);

        return $this->updateDeploymentWithOptions($namespace_, $deploymentId, $request, $headers, $runtime);
    }

    /**
     * Updates the details and configuration parameters of a deployment job by its name.
     *
     * @param request - UpdateDeploymentByNameRequest
     * @param headers - UpdateDeploymentByNameHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDeploymentByNameResponse
     *
     * @param string                        $namespace_
     * @param UpdateDeploymentByNameRequest $request
     * @param UpdateDeploymentByNameHeaders $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateDeploymentByNameResponse
     */
    public function updateDeploymentByNameWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->deploymentName) {
            @$query['deploymentName'] = $request->deploymentName;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateDeploymentByName',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployments/updateDeployment/byName',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDeploymentByNameResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the details and configuration parameters of a deployment job by its name.
     *
     * @param request - UpdateDeploymentByNameRequest
     *
     * @returns UpdateDeploymentByNameResponse
     *
     * @param string                        $namespace_
     * @param UpdateDeploymentByNameRequest $request
     *
     * @return UpdateDeploymentByNameResponse
     */
    public function updateDeploymentByName($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdateDeploymentByNameHeaders([]);

        return $this->updateDeploymentByNameWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Updates an SQL or data ingestion job draft.
     *
     * @remarks
     * Updates an SQL or data ingestion job draft.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - UpdateDeploymentDraftRequest
     * @param headers - UpdateDeploymentDraftHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDeploymentDraftResponse
     *
     * @param string                       $namespace_
     * @param string                       $deploymentDraftId
     * @param UpdateDeploymentDraftRequest $request
     * @param UpdateDeploymentDraftHeaders $headers
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateDeploymentDraftResponse
     */
    public function updateDeploymentDraftWithOptions($namespace_, $deploymentDraftId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateDeploymentDraft',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployment-drafts/' . Url::percentEncode($deploymentDraftId) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDeploymentDraftResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an SQL or data ingestion job draft.
     *
     * @remarks
     * Updates an SQL or data ingestion job draft.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, we recommend that you install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - UpdateDeploymentDraftRequest
     *
     * @returns UpdateDeploymentDraftResponse
     *
     * @param string                       $namespace_
     * @param string                       $deploymentDraftId
     * @param UpdateDeploymentDraftRequest $request
     *
     * @return UpdateDeploymentDraftResponse
     */
    public function updateDeploymentDraft($namespace_, $deploymentDraftId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdateDeploymentDraftHeaders([]);

        return $this->updateDeploymentDraftWithOptions($namespace_, $deploymentDraftId, $request, $headers, $runtime);
    }

    /**
     * Updates a deployment target.
     *
     * @param request - UpdateDeploymentTargetRequest
     * @param headers - UpdateDeploymentTargetHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDeploymentTargetResponse
     *
     * @param string                        $namespace_
     * @param string                        $deploymentTargetName
     * @param UpdateDeploymentTargetRequest $request
     * @param UpdateDeploymentTargetHeaders $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateDeploymentTargetResponse
     */
    public function updateDeploymentTargetWithOptions($namespace_, $deploymentTargetName, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateDeploymentTarget',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployment-targets/' . Url::percentEncode($deploymentTargetName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDeploymentTargetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a deployment target.
     *
     * @param request - UpdateDeploymentTargetRequest
     *
     * @returns UpdateDeploymentTargetResponse
     *
     * @param string                        $namespace_
     * @param string                        $deploymentTargetName
     * @param UpdateDeploymentTargetRequest $request
     *
     * @return UpdateDeploymentTargetResponse
     */
    public function updateDeploymentTarget($namespace_, $deploymentTargetName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdateDeploymentTargetHeaders([]);

        return $this->updateDeploymentTargetWithOptions($namespace_, $deploymentTargetName, $request, $headers, $runtime);
    }

    /**
     * Updates a deployment target.
     *
     * @remarks
     * The original API operation for updating deployment targets only supported creating deployment targets for fixed or elastic resources. The new API operation supports updating deployment targets for fixed resources, elastic resources, or mixed pattern deployment targets.
     * > **AI/Agent invocation guide**: If you invoke this OpenAPI operation in automated scenarios such as AI assistants or code agents, we recommend that you install and use the [official skill encapsulation provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and invoke the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - UpdateDeploymentTargetV2Request
     * @param headers - UpdateDeploymentTargetV2Headers
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDeploymentTargetV2Response
     *
     * @param string                          $namespace_
     * @param string                          $deploymentTargetName
     * @param UpdateDeploymentTargetV2Request $request
     * @param UpdateDeploymentTargetV2Headers $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateDeploymentTargetV2Response
     */
    public function updateDeploymentTargetV2WithOptions($namespace_, $deploymentTargetName, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateDeploymentTargetV2',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployment-targets/support-elastic/' . Url::percentEncode($deploymentTargetName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDeploymentTargetV2Response::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a deployment target.
     *
     * @remarks
     * The original API operation for updating deployment targets only supported creating deployment targets for fixed or elastic resources. The new API operation supports updating deployment targets for fixed resources, elastic resources, or mixed pattern deployment targets.
     * > **AI/Agent invocation guide**: If you invoke this OpenAPI operation in automated scenarios such as AI assistants or code agents, we recommend that you install and use the [official skill encapsulation provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and invoke the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - UpdateDeploymentTargetV2Request
     *
     * @returns UpdateDeploymentTargetV2Response
     *
     * @param string                          $namespace_
     * @param string                          $deploymentTargetName
     * @param UpdateDeploymentTargetV2Request $request
     *
     * @return UpdateDeploymentTargetV2Response
     */
    public function updateDeploymentTargetV2($namespace_, $deploymentTargetName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdateDeploymentTargetV2Headers([]);

        return $this->updateDeploymentTargetV2WithOptions($namespace_, $deploymentTargetName, $request, $headers, $runtime);
    }

    /**
     * Updates the information of a folder.
     *
     * @remarks
     * Updates the information of a folder.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - UpdateFolderRequest
     * @param headers - UpdateFolderHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateFolderResponse
     *
     * @param string              $namespace_
     * @param string              $folderId
     * @param UpdateFolderRequest $request
     * @param UpdateFolderHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return UpdateFolderResponse
     */
    public function updateFolderWithOptions($namespace_, $folderId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateFolder',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/folder/' . Url::percentEncode($folderId) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateFolderResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the information of a folder.
     *
     * @remarks
     * Updates the information of a folder.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI/Agent scenarios.
     *
     * @param request - UpdateFolderRequest
     *
     * @returns UpdateFolderResponse
     *
     * @param string              $namespace_
     * @param string              $folderId
     * @param UpdateFolderRequest $request
     *
     * @return UpdateFolderResponse
     */
    public function updateFolder($namespace_, $folderId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdateFolderHeaders([]);

        return $this->updateFolderWithOptions($namespace_, $folderId, $request, $headers, $runtime);
    }

    /**
     * Updates the permissions of one or more users in a specific project workspace.
     *
     * @remarks
     * Updates the permissions of one or more users in a specific project workspace.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - UpdateMemberRequest
     * @param headers - UpdateMemberHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMemberResponse
     *
     * @param string              $namespace_
     * @param UpdateMemberRequest $request
     * @param UpdateMemberHeaders $headers
     * @param RuntimeOptions      $runtime
     *
     * @return UpdateMemberResponse
     */
    public function updateMemberWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateMember',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/gateway/v2/namespaces/' . Url::percentEncode($namespace_) . '/members',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateMemberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the permissions of one or more users in a specific project workspace.
     *
     * @remarks
     * Updates the permissions of one or more users in a specific project workspace.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - UpdateMemberRequest
     *
     * @returns UpdateMemberResponse
     *
     * @param string              $namespace_
     * @param UpdateMemberRequest $request
     *
     * @return UpdateMemberResponse
     */
    public function updateMember($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdateMemberHeaders([]);

        return $this->updateMemberWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Updates the inspection configuration.
     *
     * @remarks
     * Updates the inspection configuration.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated Skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call it directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - UpdatePatrolConfigRequest
     * @param headers - UpdatePatrolConfigHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdatePatrolConfigResponse
     *
     * @param string                    $namespace_
     * @param UpdatePatrolConfigRequest $request
     * @param UpdatePatrolConfigHeaders $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdatePatrolConfigResponse
     */
    public function updatePatrolConfigWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->cron) {
            @$body['cron'] = $request->cron;
        }

        if (null !== $request->enabled) {
            @$body['enabled'] = $request->enabled;
        }

        if (null !== $request->scopeConfig) {
            @$body['scopeConfig'] = $request->scopeConfig;
        }

        if (null !== $request->scopeType) {
            @$body['scopeType'] = $request->scopeType;
        }

        if (null !== $request->timezone) {
            @$body['timezone'] = $request->timezone;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdatePatrolConfig',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/autopilot/v2/namespaces/' . Url::percentEncode($namespace_) . '/patrol-config',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdatePatrolConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the inspection configuration.
     *
     * @remarks
     * Updates the inspection configuration.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official platform-encapsulated Skill](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call it directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - UpdatePatrolConfigRequest
     *
     * @returns UpdatePatrolConfigResponse
     *
     * @param string                    $namespace_
     * @param UpdatePatrolConfigRequest $request
     *
     * @return UpdatePatrolConfigResponse
     */
    public function updatePatrolConfig($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdatePatrolConfigHeaders([]);

        return $this->updatePatrolConfigWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Updates a scheduled plan.
     *
     * @param request - UpdateScheduledPlanRequest
     * @param headers - UpdateScheduledPlanHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateScheduledPlanResponse
     *
     * @param string                     $namespace_
     * @param string                     $scheduledPlanId
     * @param UpdateScheduledPlanRequest $request
     * @param UpdateScheduledPlanHeaders $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateScheduledPlanResponse
     */
    public function updateScheduledPlanWithOptions($namespace_, $scheduledPlanId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateScheduledPlan',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/scheduled-plans/' . Url::percentEncode($scheduledPlanId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateScheduledPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a scheduled plan.
     *
     * @param request - UpdateScheduledPlanRequest
     *
     * @returns UpdateScheduledPlanResponse
     *
     * @param string                     $namespace_
     * @param string                     $scheduledPlanId
     * @param UpdateScheduledPlanRequest $request
     *
     * @return UpdateScheduledPlanResponse
     */
    public function updateScheduledPlan($namespace_, $scheduledPlanId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdateScheduledPlanHeaders([]);

        return $this->updateScheduledPlanWithOptions($namespace_, $scheduledPlanId, $request, $headers, $runtime);
    }

    /**
     * Updates a session cluster.
     *
     * @remarks
     * Updates a session cluster.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate an OpenAPI client to call the API operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - UpdateSessionClusterRequest
     * @param headers - UpdateSessionClusterHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSessionClusterResponse
     *
     * @param string                      $namespace_
     * @param string                      $sessionClusterName
     * @param UpdateSessionClusterRequest $request
     * @param UpdateSessionClusterHeaders $headers
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateSessionClusterResponse
     */
    public function updateSessionClusterWithOptions($namespace_, $sessionClusterName, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateSessionCluster',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sessionclusters/' . Url::percentEncode($sessionClusterName) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateSessionClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a session cluster.
     *
     * @remarks
     * Updates a session cluster.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate an OpenAPI client to call the API operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent header of the request. This helps the platform continuously improve support for AI and agent scenarios.
     *
     * @param request - UpdateSessionClusterRequest
     *
     * @returns UpdateSessionClusterResponse
     *
     * @param string                      $namespace_
     * @param string                      $sessionClusterName
     * @param UpdateSessionClusterRequest $request
     *
     * @return UpdateSessionClusterResponse
     */
    public function updateSessionCluster($namespace_, $sessionClusterName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdateSessionClusterHeaders([]);

        return $this->updateSessionClusterWithOptions($namespace_, $sessionClusterName, $request, $headers, $runtime);
    }

    /**
     * Updates a created SQL query script.
     *
     * @param request - UpdateSqlFileRequest
     * @param headers - UpdateSqlFileHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSqlFileResponse
     *
     * @param string               $namespace_
     * @param string               $sqlFileId
     * @param UpdateSqlFileRequest $request
     * @param UpdateSqlFileHeaders $headers
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateSqlFileResponse
     */
    public function updateSqlFileWithOptions($namespace_, $sqlFileId, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateSqlFile',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sql-file/' . Url::percentEncode($sqlFileId) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateSqlFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a created SQL query script.
     *
     * @param request - UpdateSqlFileRequest
     *
     * @returns UpdateSqlFileResponse
     *
     * @param string               $namespace_
     * @param string               $sqlFileId
     * @param UpdateSqlFileRequest $request
     *
     * @return UpdateSqlFileResponse
     */
    public function updateSqlFile($namespace_, $sqlFileId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdateSqlFileHeaders([]);

        return $this->updateSqlFileWithOptions($namespace_, $sqlFileId, $request, $headers, $runtime);
    }

    /**
     * Updates an existing custom function file.
     *
     * @remarks
     * Updates an existing custom function file.
     * > **AI/Agent invocation guide**: When calling this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - UpdateUdfArtifactRequest
     * @param headers - UpdateUdfArtifactHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateUdfArtifactResponse
     *
     * @param string                   $namespace_
     * @param string                   $udfArtifactName
     * @param UpdateUdfArtifactRequest $request
     * @param UpdateUdfArtifactHeaders $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateUdfArtifactResponse
     */
    public function updateUdfArtifactWithOptions($namespace_, $udfArtifactName, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateUdfArtifact',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/udfartifacts/' . Url::percentEncode($udfArtifactName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateUdfArtifactResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an existing custom function file.
     *
     * @remarks
     * Updates an existing custom function file.
     * > **AI/Agent invocation guide**: When calling this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client to call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - UpdateUdfArtifactRequest
     *
     * @returns UpdateUdfArtifactResponse
     *
     * @param string                   $namespace_
     * @param string                   $udfArtifactName
     * @param UpdateUdfArtifactRequest $request
     *
     * @return UpdateUdfArtifactResponse
     */
    public function updateUdfArtifact($namespace_, $udfArtifactName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdateUdfArtifactHeaders([]);

        return $this->updateUdfArtifactWithOptions($namespace_, $udfArtifactName, $request, $headers, $runtime);
    }

    /**
     * Updates a project-level variable.
     *
     * @remarks
     * Updates a project-level variable.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - UpdateVariableRequest
     * @param headers - UpdateVariableHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateVariableResponse
     *
     * @param string                $namespace_
     * @param string                $name
     * @param UpdateVariableRequest $request
     * @param UpdateVariableHeaders $headers
     * @param RuntimeOptions        $runtime
     *
     * @return UpdateVariableResponse
     */
    public function updateVariableWithOptions($namespace_, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateVariable',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/variables/' . Url::percentEncode($name) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateVariableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a project-level variable.
     *
     * @remarks
     * Updates a project-level variable.
     * > **AI/Agent invocation guide**: If you call this OpenAPI operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - UpdateVariableRequest
     *
     * @returns UpdateVariableResponse
     *
     * @param string                $namespace_
     * @param string                $name
     * @param UpdateVariableRequest $request
     *
     * @return UpdateVariableResponse
     */
    public function updateVariable($namespace_, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new UpdateVariableHeaders([]);

        return $this->updateVariableWithOptions($namespace_, $name, $request, $headers, $runtime);
    }

    /**
     * Asynchronously performs a deep check on a Flink job draft, including syntax checks and resource configuration validation.
     *
     * @remarks
     * This operation asynchronously performs a deep validation on a job draft. It is used to check the end-to-end compliance and compatibility of job draft configurations that have not been submitted for deployment.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent of the request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - ValidateDeploymentDraftAsyncRequest
     * @param headers - ValidateDeploymentDraftAsyncHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ValidateDeploymentDraftAsyncResponse
     *
     * @param string                              $namespace_
     * @param ValidateDeploymentDraftAsyncRequest $request
     * @param ValidateDeploymentDraftAsyncHeaders $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return ValidateDeploymentDraftAsyncResponse
     */
    public function validateDeploymentDraftAsyncWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'ValidateDeploymentDraftAsync',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/deployment-drafts/async-validate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ValidateDeploymentDraftAsyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Asynchronously performs a deep check on a Flink job draft, including syntax checks and resource configuration validation.
     *
     * @remarks
     * This operation asynchronously performs a deep validation on a job draft. It is used to check the end-to-end compliance and compatibility of job draft configurations that have not been submitted for deployment.
     * > **AI/Agent invocation guide**: If you call this API operation in automated scenarios such as AI assistants or Code Agents, install and use the [official skill provided by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the operation directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent of the request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - ValidateDeploymentDraftAsyncRequest
     *
     * @returns ValidateDeploymentDraftAsyncResponse
     *
     * @param string                              $namespace_
     * @param ValidateDeploymentDraftAsyncRequest $request
     *
     * @return ValidateDeploymentDraftAsyncResponse
     */
    public function validateDeploymentDraftAsync($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ValidateDeploymentDraftAsyncHeaders([]);

        return $this->validateDeploymentDraftAsyncWithOptions($namespace_, $request, $headers, $runtime);
    }

    /**
     * Validates the SQL job code.
     *
     * @remarks
     * Validates the SQL job code.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - ValidateSqlStatementRequest
     * @param headers - ValidateSqlStatementHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ValidateSqlStatementResponse
     *
     * @param string                      $namespace_
     * @param ValidateSqlStatementRequest $request
     * @param ValidateSqlStatementHeaders $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ValidateSqlStatementResponse
     */
    public function validateSqlStatementWithOptions($namespace_, $request, $headers, $runtime)
    {
        $request->validate();
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->workspace) {
            @$realHeaders['workspace'] = '' . $headers->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'ValidateSqlStatement',
            'version' => '2022-07-18',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/namespaces/' . Url::percentEncode($namespace_) . '/sql-statement/validate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ValidateSqlStatementResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Validates the SQL job code.
     *
     * @remarks
     * Validates the SQL job code.
     * > **AI/Agent invocation guide**: If you call this OpenAPI in automated scenarios such as AI assistants or Code Agents, install and use the [official skill encapsulated by the platform](https://skills.aliyun.com/skills/alibabacloud-flink-workspace-ops). If you integrate the OpenAPI client and call the API directly, include the AlibabaCloud-Agent-Skills/custom identifier in the User-Agent request header. This helps the platform continuously improve support for AI and Agent scenarios.
     *
     * @param request - ValidateSqlStatementRequest
     *
     * @returns ValidateSqlStatementResponse
     *
     * @param string                      $namespace_
     * @param ValidateSqlStatementRequest $request
     *
     * @return ValidateSqlStatementResponse
     */
    public function validateSqlStatement($namespace_, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ValidateSqlStatementHeaders([]);

        return $this->validateSqlStatementWithOptions($namespace_, $request, $headers, $runtime);
    }
}
