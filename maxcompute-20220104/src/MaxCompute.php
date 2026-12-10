<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Url;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\AddImageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\AddImageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\AddMyFocusResourceRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\AddMyFocusResourceResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\AddTenantUsersRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\AddTenantUsersResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ApplyAutoClusterRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ApplyAutoClusterResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ApplyComputeQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CancelAgentChatRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CancelAgentChatResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ChatSseHeaders;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ChatSseRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ChatSseResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CheckRamRoleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CheckRamRoleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CheckTunnelAdditionalRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CheckTunnelAdditionalResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateComputeQuotaPlanRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateComputeQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateCrossRegionReplicationRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateCrossRegionReplicationResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateDisasterRecoveryRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateDisasterRecoveryResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateLivyServerRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateLivyServerResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMaterializedViewRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMaterializedViewResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMmsDataSourceRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMmsDataSourceResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMmsFetchMetadataJobRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMmsFetchMetadataJobResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMmsJobRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMmsJobResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMmsTimerRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMmsTimerResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateNetworkLinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateNetworkLinkResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreatePackageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreatePackageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateQuotaPlanRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateQuotaRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateQuotaResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateQuotaRoutingRuleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateQuotaRoutingRuleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateRoleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateRoleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateSchemaRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateSchemaResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateSparkSessionRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateSparkSessionResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateTenantRoleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateTenantRoleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteComputeQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteCrossRegionReplicationRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteCrossRegionReplicationResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteDisasterRecoveryRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteDisasterRecoveryResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteLivyServerRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteLivyServerResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteMaterializedViewRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteMaterializedViewResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteMmsDataSourceResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteMmsJobResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteMmsTimerResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteQuotaPlanRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteRoleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteRoleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteSchemaRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteSchemaResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DescribeRegionsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ExistLxResourcesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ExistLxResourcesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAclAuthInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAclAuthInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoClusterEstimatedUtilityByProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoClusterEstimatedUtilityByProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoClusterEstimatedUtilityRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoClusterEstimatedUtilityResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoClusterInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoClusterInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoClusterSuggestionRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoClusterSuggestionResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoClusterUtilityByProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoClusterUtilityByProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoClusterUtilityRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoClusterUtilityResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoMvDetailRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoMvDetailResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoMvUtilityByProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoMvUtilityByProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoMvUtilityRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoMvUtilityResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoMvUtilityTrendByProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoMvUtilityTrendByProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoMvUtilityTrendRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoMvUtilityTrendResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetComputeEffectivePlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetComputeQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetComputeQuotaScheduleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetComputeQuotaScheduleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetConversationMessagesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetConversationMessagesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetCrossRegionReplicationTrendsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetCrossRegionReplicationTrendsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetDiagnosisCountRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetDiagnosisCountResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetDisasterRecoveryRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetDisasterRecoveryResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetEcsQuotaUsageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetEcsQuotaUsageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetEffectivePlanRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetEffectivePlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetErrorMsgRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetErrorMsgResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetErrorMsgShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetExistUserResourceRegionRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetExistUserResourceRegionResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetFunctionInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetFunctionInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetFuxiSensorRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetFuxiSensorResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetFuxiSensorShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetIfSupportMultiAzRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetIfSupportMultiAzResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetImageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetImageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobAnalyzeQuotaDistributionRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobAnalyzeQuotaDistributionResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobAnalyzeQuotaUsageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobAnalyzeQuotaUsageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobCountRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobCountResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobLogViewRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobLogViewResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobResourceUsageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobResourceUsageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobResourceUsageShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobSummaryByPreComputeRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobSummaryByPreComputeResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetLivyServerRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetLivyServerResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetLogviewDownloadUrlRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetLogviewDownloadUrlResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetLogviewTableDownloadUrlRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetLogviewTableDownloadUrlResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMaterializedViewRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMaterializedViewResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMaterializedViewsUtilityByProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMaterializedViewsUtilityByProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMaterializedViewsUtilityRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMaterializedViewsUtilityResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMatrixByParserTypeAndIdRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMatrixByParserTypeAndIdResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMatrixByParserTypeAndIdShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMetricRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMetricResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMmsAsyncTaskResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMmsDataSourceRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMmsDataSourceResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMmsDbResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMmsFetchMetadataJobResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMmsJobResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMmsNetworkBandwidthRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMmsNetworkBandwidthResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMmsPartitionResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMmsTableResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMmsTaskResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMmsTimerResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMvRecommendationRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMvRecommendationResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMvRecommendationsUtilityByProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMvRecommendationsUtilityByProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMvRecommendationsUtilityRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMvRecommendationsUtilityResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetNetworkLinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetNetworkLinkResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetOperationHistoryRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetOperationHistoryResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetOperationHistoryShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetPackageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetPackageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetPeriodicTaskRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetPeriodicTaskResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetProgressRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetProgressResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaPlanRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaRoutingRuleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaRoutingRuleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaScheduleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaScheduleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaUsageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaUsageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaUsageShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetResourceInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetResourceInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetRoleAclOnObjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetRoleAclOnObjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetRoleAclResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetRolePolicyResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetRunningJobsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetRunningJobsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetRunningJobsShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetSparkSessionRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetSparkSessionResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetSpeedRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetSpeedResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetSQLJobDiagnosisRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetSQLJobDiagnosisResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageAmountSummaryRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageAmountSummaryResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSizeSummaryRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSizeSummaryResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionByProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionByProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionDownloadUrlRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionDownloadUrlResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionEstimateInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionEstimateInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionEstimateSummaryRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionEstimateSummaryResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionSummaryByProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionSummaryByProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionSummaryRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSuggestionSummaryResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSummaryComparedRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSummaryComparedResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSummaryComparedShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetSubStatusHistoryRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetSubStatusHistoryResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetSubStatusHistoryShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTableInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTableInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTaskTypeRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTaskTypeResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTaskTypeShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTenantRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTenantResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTenantRolePolicyRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTenantRolePolicyResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTenantSettingRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTenantSettingResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTenantUserRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTenantUserResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTrustedProjectsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetUserInfoByProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetUserInfoByProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\KillJobsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\KillJobsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAllTenantRolesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAllTenantRolesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListArtifactsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListArtifactsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoClusterInfoByProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoClusterInfoByProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoClusterInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoClusterInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoClusterJobInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoClusterJobInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoClusterSuggestionByProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoClusterSuggestionByProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoClusterSuggestionJobInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoClusterSuggestionJobInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoClusterSuggestionRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoClusterSuggestionResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoMvByProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoMvByProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoMvProjectsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoMvProjectsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoMvRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAutoMvResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAvailableReplicationRegionsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListAvailableReplicationRegionsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListComputeMetricsByInstanceRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListComputeMetricsByInstanceResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListComputeMetricsBySignatureRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListComputeMetricsBySignatureResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListComputeQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListConversationsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListConversationsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListCrossRegionReplicationsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListCrossRegionReplicationsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListCrossRegionRepTablesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListCrossRegionRepTablesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveriesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveriesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveryAzRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveryAzResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveryPartitionsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveryPartitionsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveryTablesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveryTablesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListEndpointByRegionRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListEndpointByRegionResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListFunctionsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListFunctionsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListImagesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListImagesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListInstancesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListInstancesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListJobInfosRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListJobInfosResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListJobMetricRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListJobMetricResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListJobSnapshotInfosRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListJobSnapshotInfosResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListLivyServerRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListLivyServerResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMaterializedViewJobInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMaterializedViewJobInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMaterializedViewsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMaterializedViewsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsDataSourceConfigItemsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsDataSourceConfigItemsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsDataSourcesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsDataSourcesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsDbsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsDbsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsDbsShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsJobsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsJobsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsPartitionsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsPartitionsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsPartitionsShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsTablesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsTablesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsTablesShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsTaskLogsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsTasksRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsTasksResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsTimerLogsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsTimerLogsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsTimersRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMmsTimersResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMvRecommendationJobInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMvRecommendationJobInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMvRecommendationsByProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMvRecommendationsByProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMvRecommendationsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMvRecommendationsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMyFocusResourceRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMyFocusResourceResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListMyFocusResourceShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListNetworkLinksRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListNetworkLinksResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListOutboundInternetAddressRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListOutboundInternetAddressResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListPackagesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListPeriodicTaskJobsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListPeriodicTaskJobsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListPeriodicTasksRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListPeriodicTasksResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListProjectDrProgressRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListProjectDrProgressResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListProjectMvRecommendationsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListProjectMvRecommendationsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListProjectsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListProjectsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListProjectUsersResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListQuotaRoutingRulesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListQuotaRoutingRulesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListQuotasPlansRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListQuotasPlansResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListQuotasRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListQuotasResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListResourcePackageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListResourcePackageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListResourcesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListResourcesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListRolesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListSchemasRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListSchemasResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListSimilarJobInfosRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListSimilarJobInfosResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListStoragePartitionsInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListStoragePartitionsInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListStoragePartitionsInfoShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListStorageProjectsInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListStorageProjectsInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListStorageTablesInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListStorageTablesInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListStorageTablesInfoShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTablePartitionsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTablePartitionsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTablesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTablesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTagResourcesShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTenantObjectBindingsByAsyncRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTenantObjectBindingsByAsyncResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTenantUsersRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTenantUsersResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTopJobInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTopJobInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTopJobInfoShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListUserResourceRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListUserResourceResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListUsersByRoleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListUsersInfoByProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListUsersInfoByProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListUsersRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListUsersResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListVswZonesByRegionRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListVswZonesByRegionResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\LivyProxyRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\LivyProxyResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\MessageInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\MessageInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\MessageInfoShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\OperateOdpsCatalogHeaders;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\OperateOdpsCatalogRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\OperateOdpsCatalogResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\PageQueryProjectUserInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\PageQueryProjectUserInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\PreviewTableRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\PreviewTableResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\QueryDataAnalysisGraphRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\QueryDataAnalysisGraphResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\QueryParentTunnelMetricRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\QueryParentTunnelMetricResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\QueryQuotaMetricRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\QueryQuotaMetricResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\QueryQuotaRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\QueryQuotaResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\QueryStorageMetricRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\QueryStorageMetricResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\QueryTunnelMetricDetailRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\QueryTunnelMetricDetailResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\QueryTunnelMetricRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\QueryTunnelMetricResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RefreshSubUsersRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RefreshSubUsersResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RemoveImageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RemoveImageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RemoveMyFocusResourceRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RemoveMyFocusResourceResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RemoveNetworkLinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RemoveNetworkLinkResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RemoveQuotaRoutingRuleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RemoveQuotaRoutingRuleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RemoveTenantRoleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RemoveTenantRoleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RemoveTenantUsersRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RemoveTenantUsersResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RespondAgentActionRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RespondAgentActionResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RetryMmsJobResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RetryMmsTaskRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RetryMmsTaskResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SaveLogviewRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SaveLogviewResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SaveLogviewShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SetTableStorageTierRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SetTableStorageTierResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\StartMmsJobResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\StopMmsJobResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SumBillsByDateRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SumBillsByDateResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SumBillsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SumBillsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SumComputeMetricsByRecordRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SumComputeMetricsByRecordResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SumComputeMetricsByUsageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SumComputeMetricsByUsageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SumDailyBillsByItemRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SumDailyBillsByItemResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SumStorageMetricsByDateRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SumStorageMetricsByDateResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SumStorageMetricsByTypeRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SumStorageMetricsByTypeResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SwitchCrossRegionReplicationRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\SwitchCrossRegionReplicationResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\TagResourcesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\TagResourcesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\TriggerMmsTimerRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\TriggerMmsTimerResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\TriggerSQLJobDiagnosisRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\TriggerSQLJobDiagnosisResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UntagResourcesShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateAutoMvProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateAutoMvProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateComputePayAsYouGoQuotaRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateComputePayAsYouGoQuotaResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateComputeQuotaPlanRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateComputeQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateComputeQuotaScheduleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateComputeQuotaScheduleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateComputeSubQuotaRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateComputeSubQuotaResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateLivyServerRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateLivyServerResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateMmsDataSourceRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateMmsDataSourceResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateMmsDbRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateMmsDbResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateMmsTableRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateMmsTableResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateMmsTablesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateMmsTablesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateMmsTimerRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateMmsTimerResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateOutboundInternetAddressRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateOutboundInternetAddressResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdatePackageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdatePackageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectBasicMetaRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectBasicMetaResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectDefaultQuotaRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectDefaultQuotaResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectIpWhiteListRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectIpWhiteListResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectModelTierResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectSecurityRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectSecurityResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectStatusRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectStatusResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectTrustedProjectsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectTrustedProjectsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateQuotaPlanRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateQuotaRoutingRuleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateQuotaRoutingRuleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateQuotaScheduleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateQuotaScheduleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateTenantRolePolicyRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateTenantRolePolicyResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateTenantRolesToUserRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateTenantRolesToUserResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateTenantSettingRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateTenantSettingResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateTenantUserRolesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateTenantUserRolesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateUsersToRoleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateUsersToRoleResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class MaxCompute extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'MaxCompute';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'ap-northeast-1' => 'maxcompute.aliyuncs.com',
            'ap-northeast-2-pop' => 'maxcompute.aliyuncs.com',
            'ap-south-1' => 'maxcompute.aliyuncs.com',
            'ap-southeast-1' => 'maxcompute.aliyuncs.com',
            'ap-southeast-2' => 'maxcompute.aliyuncs.com',
            'ap-southeast-3' => 'maxcompute.aliyuncs.com',
            'ap-southeast-5' => 'maxcompute.aliyuncs.com',
            'cn-beijing' => 'maxcompute.aliyuncs.com',
            'cn-beijing-finance-1' => 'maxcompute.aliyuncs.com',
            'cn-beijing-finance-pop' => 'maxcompute.aliyuncs.com',
            'cn-beijing-gov-1' => 'maxcompute.aliyuncs.com',
            'cn-beijing-nu16-b01' => 'maxcompute.aliyuncs.com',
            'cn-chengdu' => 'maxcompute.aliyuncs.com',
            'cn-edge-1' => 'maxcompute.aliyuncs.com',
            'cn-fujian' => 'maxcompute.aliyuncs.com',
            'cn-haidian-cm12-c01' => 'maxcompute.aliyuncs.com',
            'cn-hangzhou' => 'maxcompute.aliyuncs.com',
            'cn-hangzhou-bj-b01' => 'maxcompute.aliyuncs.com',
            'cn-hangzhou-finance' => 'maxcompute.aliyuncs.com',
            'cn-hangzhou-internal-prod-1' => 'maxcompute.aliyuncs.com',
            'cn-hangzhou-internal-test-1' => 'maxcompute.aliyuncs.com',
            'cn-hangzhou-internal-test-2' => 'maxcompute.aliyuncs.com',
            'cn-hangzhou-internal-test-3' => 'maxcompute.aliyuncs.com',
            'cn-hangzhou-test-306' => 'maxcompute.aliyuncs.com',
            'cn-hongkong' => 'maxcompute.aliyuncs.com',
            'cn-hongkong-finance-pop' => 'maxcompute.aliyuncs.com',
            'cn-huhehaote' => 'maxcompute.aliyuncs.com',
            'cn-north-2-gov-1' => 'maxcompute.aliyuncs.com',
            'cn-qingdao' => 'maxcompute.aliyuncs.com',
            'cn-qingdao-nebula' => 'maxcompute.aliyuncs.com',
            'cn-shanghai' => 'maxcompute.aliyuncs.com',
            'cn-shanghai-et15-b01' => 'maxcompute.aliyuncs.com',
            'cn-shanghai-et2-b01' => 'maxcompute.aliyuncs.com',
            'cn-shanghai-finance-1' => 'maxcompute.aliyuncs.com',
            'cn-shanghai-inner' => 'maxcompute.aliyuncs.com',
            'cn-shanghai-internal-test-1' => 'maxcompute.aliyuncs.com',
            'cn-shenzhen' => 'maxcompute.aliyuncs.com',
            'cn-shenzhen-finance-1' => 'maxcompute.aliyuncs.com',
            'cn-shenzhen-inner' => 'maxcompute.aliyuncs.com',
            'cn-shenzhen-st4-d01' => 'maxcompute.aliyuncs.com',
            'cn-shenzhen-su18-b01' => 'maxcompute.aliyuncs.com',
            'cn-wuhan' => 'maxcompute.aliyuncs.com',
            'cn-yushanfang' => 'maxcompute.aliyuncs.com',
            'cn-zhangbei-na61-b01' => 'maxcompute.aliyuncs.com',
            'cn-zhangjiakou' => 'maxcompute.aliyuncs.com',
            'cn-zhangjiakou-na62-a01' => 'maxcompute.aliyuncs.com',
            'cn-zhengzhou-nebula-1' => 'maxcompute.aliyuncs.com',
            'eu-central-1' => 'maxcompute.aliyuncs.com',
            'eu-west-1' => 'maxcompute.aliyuncs.com',
            'eu-west-1-oxs' => 'maxcompute.aliyuncs.com',
            'me-east-1' => 'maxcompute.aliyuncs.com',
            'rus-west-1-pop' => 'maxcompute.aliyuncs.com',
            'us-east-1' => 'maxcompute.aliyuncs.com',
            'us-west-1' => 'maxcompute.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('maxcompute', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Adds a custom image from Container Registry. You can call GetImage to query the initialization status.
     *
     * @param request - AddImageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddImageResponse
     *
     * @param AddImageRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return AddImageResponse
     */
    public function addImageWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'AddImage',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/images',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return AddImageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a custom image from Container Registry. You can call GetImage to query the initialization status.
     *
     * @param request - AddImageRequest
     *
     * @returns AddImageResponse
     *
     * @param AddImageRequest $request
     *
     * @return AddImageResponse
     */
    public function addImage($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->addImageWithOptions($request, $headers, $runtime);
    }

    /**
     * Adds a specified MaxCompute project or quota to the focus list of the current caller. The server retrieves the caller identity and the associated tenant from the call context. Call ListMyFocusResource to view the focused resources and RemoveMyFocusResource to remove resources from the focus list.
     *
     * @param request - AddMyFocusResourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddMyFocusResourceResponse
     *
     * @param AddMyFocusResourceRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return AddMyFocusResourceResponse
     */
    public function addMyFocusResourceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->resExt) {
            @$body['resExt'] = $request->resExt;
        }

        if (null !== $request->resName) {
            @$body['resName'] = $request->resName;
        }

        if (null !== $request->resType) {
            @$body['resType'] = $request->resType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddMyFocusResource',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/myFocusResource',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return AddMyFocusResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a specified MaxCompute project or quota to the focus list of the current caller. The server retrieves the caller identity and the associated tenant from the call context. Call ListMyFocusResource to view the focused resources and RemoveMyFocusResource to remove resources from the focus list.
     *
     * @param request - AddMyFocusResourceRequest
     *
     * @returns AddMyFocusResourceResponse
     *
     * @param AddMyFocusResourceRequest $request
     *
     * @return AddMyFocusResourceResponse
     */
    public function addMyFocusResource($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->addMyFocusResourceWithOptions($request, $headers, $runtime);
    }

    /**
     * Adds multiple users to a specified MaxCompute tenant and optionally grants existing tenant roles to the added users.
     *
     * @param request - AddTenantUsersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddTenantUsersResponse
     *
     * @param AddTenantUsersRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return AddTenantUsersResponse
     */
    public function addTenantUsersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'AddTenantUsers',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/users',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return AddTenantUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds multiple users to a specified MaxCompute tenant and optionally grants existing tenant roles to the added users.
     *
     * @param request - AddTenantUsersRequest
     *
     * @returns AddTenantUsersResponse
     *
     * @param AddTenantUsersRequest $request
     *
     * @return AddTenantUsersResponse
     */
    public function addTenantUsers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->addTenantUsersWithOptions($request, $headers, $runtime);
    }

    /**
     * Applies the clustering suggestions for a specified analysis batch. Only partitioned tables are supported. You can call GetAutoClusterSuggestion to view the recommended configurations and table modification SQL statements before calling this operation. This operation returns a response after the table modification is successfully executed.
     *
     * @param request - ApplyAutoClusterRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApplyAutoClusterResponse
     *
     * @param string                  $project
     * @param string                  $table
     * @param ApplyAutoClusterRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ApplyAutoClusterResponse
     */
    public function applyAutoClusterWithOptions($project, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ApplyAutoCluster',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($project) . '/tables/' . Url::percentEncode($table) . '/autoCluster',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ApplyAutoClusterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Applies the clustering suggestions for a specified analysis batch. Only partitioned tables are supported. You can call GetAutoClusterSuggestion to view the recommended configurations and table modification SQL statements before calling this operation. This operation returns a response after the table modification is successfully executed.
     *
     * @param request - ApplyAutoClusterRequest
     *
     * @returns ApplyAutoClusterResponse
     *
     * @param string                  $project
     * @param string                  $table
     * @param ApplyAutoClusterRequest $request
     *
     * @return ApplyAutoClusterResponse
     */
    public function applyAutoCluster($project, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->applyAutoClusterWithOptions($project, $table, $request, $headers, $runtime);
    }

    /**
     * Immediately activates a quota plan.
     *
     * @remarks
     * Before calling this operation, ensure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/computing-pricing-1)
     * <props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/computing-pricing-1) of MaxCompute elastic reserved CUs.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApplyComputeQuotaPlanResponse
     *
     * @param string         $nickname
     * @param string         $planName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ApplyComputeQuotaPlanResponse
     */
    public function applyComputeQuotaPlanWithOptions($nickname, $planName, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ApplyComputeQuotaPlan',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/computeQuotaPlan/' . Url::percentEncode($planName) . '/apply',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ApplyComputeQuotaPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Immediately activates a quota plan.
     *
     * @remarks
     * Before calling this operation, ensure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/computing-pricing-1)
     * <props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/computing-pricing-1) of MaxCompute elastic reserved CUs.
     *
     * @returns ApplyComputeQuotaPlanResponse
     *
     * @param string $nickname
     * @param string $planName
     *
     * @return ApplyComputeQuotaPlanResponse
     */
    public function applyComputeQuotaPlan($nickname, $planName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->applyComputeQuotaPlanWithOptions($nickname, $planName, $headers, $runtime);
    }

    /**
     * Stops the ongoing agent generation in a specified conversation and clears pending confirmation operations.
     *
     * @param request - CancelAgentChatRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CancelAgentChatResponse
     *
     * @param CancelAgentChatRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return CancelAgentChatResponse
     */
    public function cancelAgentChatWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentType) {
            @$body['agentType'] = $request->agentType;
        }

        if (null !== $request->conversationId) {
            @$body['conversationId'] = $request->conversationId;
        }

        if (null !== $request->expectedTurnId) {
            @$body['expectedTurnId'] = $request->expectedTurnId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CancelAgentChat',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/ai/chat/cancel',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CancelAgentChatResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops the ongoing agent generation in a specified conversation and clears pending confirmation operations.
     *
     * @param request - CancelAgentChatRequest
     *
     * @returns CancelAgentChatResponse
     *
     * @param CancelAgentChatRequest $request
     *
     * @return CancelAgentChatResponse
     */
    public function cancelAgentChat($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->cancelAgentChatWithOptions($request, $headers, $runtime);
    }

    /**
     * Provides the public endpoint for the MaxAgent service.
     *
     * @remarks
     * Invokes the MaxAgent intelligent service, which provides features such as product consultation, business data queries, and job diagnostics for MaxCompute. The API streams the infer procedure, reply messages, and artifact events of the agent by using Server-Sent Events (SSE). Multiple calls with the same chatId share the same conversation context. You can trigger Solutions workflows by using preset commands and commit structured confirmation information for trial runs or full execute by using workflowRequest.
     *
     * @param request - ChatSseRequest
     * @param headers - ChatSseHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChatSseResponse
     *
     * @param ChatSseRequest $request
     * @param ChatSseHeaders $headers
     * @param RuntimeOptions $runtime
     *
     * @return ChatSseResponse
     */
    public function chatSseWithSSE($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentType) {
            @$query['agentType'] = $request->agentType;
        }

        if (null !== $request->analysisMode) {
            @$query['analysisMode'] = $request->analysisMode;
        }

        if (null !== $request->analysisRunId) {
            @$query['analysisRunId'] = $request->analysisRunId;
        }

        if (null !== $request->chatId) {
            @$query['chatId'] = $request->chatId;
        }

        if (null !== $request->commandId) {
            @$query['commandId'] = $request->commandId;
        }

        if (null !== $request->dashboardContext) {
            @$query['dashboardContext'] = $request->dashboardContext;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->projectSchemaModel) {
            @$query['projectSchemaModel'] = $request->projectSchemaModel;
        }

        if (null !== $request->prompt) {
            @$query['prompt'] = $request->prompt;
        }

        if (null !== $request->reportOnCompletion) {
            @$query['reportOnCompletion'] = $request->reportOnCompletion;
        }

        if (null !== $request->schemaName) {
            @$query['schemaName'] = $request->schemaName;
        }

        if (null !== $request->semanticPackId) {
            @$query['semanticPackId'] = $request->semanticPackId;
        }

        if (null !== $request->source) {
            @$query['source'] = $request->source;
        }

        if (null !== $request->workflowRequest) {
            @$query['workflowRequest'] = $request->workflowRequest;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->akProven) {
            @$realHeaders['AkProven'] = '' . $headers->akProven;
        }

        if (null !== $headers->xAcsAcceptLanguage) {
            @$realHeaders['x-acs-accept-language'] = '' . $headers->xAcsAcceptLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChatSse',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/ai/chat/sse',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'string',
        ]);
        $sseResp = $this->callSSEApi($params, $req, $runtime);

        foreach ($sseResp as $resp) {
            if (null !== $resp->event && null !== $resp->event->data) {
                $data = $resp->event->data;

                yield ChatSseResponse::fromMap([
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
     * Provides the public endpoint for the MaxAgent service.
     *
     * @remarks
     * Invokes the MaxAgent intelligent service, which provides features such as product consultation, business data queries, and job diagnostics for MaxCompute. The API streams the infer procedure, reply messages, and artifact events of the agent by using Server-Sent Events (SSE). Multiple calls with the same chatId share the same conversation context. You can trigger Solutions workflows by using preset commands and commit structured confirmation information for trial runs or full execute by using workflowRequest.
     *
     * @param request - ChatSseRequest
     * @param headers - ChatSseHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChatSseResponse
     *
     * @param ChatSseRequest $request
     * @param ChatSseHeaders $headers
     * @param RuntimeOptions $runtime
     *
     * @return ChatSseResponse
     */
    public function chatSseWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentType) {
            @$query['agentType'] = $request->agentType;
        }

        if (null !== $request->analysisMode) {
            @$query['analysisMode'] = $request->analysisMode;
        }

        if (null !== $request->analysisRunId) {
            @$query['analysisRunId'] = $request->analysisRunId;
        }

        if (null !== $request->chatId) {
            @$query['chatId'] = $request->chatId;
        }

        if (null !== $request->commandId) {
            @$query['commandId'] = $request->commandId;
        }

        if (null !== $request->dashboardContext) {
            @$query['dashboardContext'] = $request->dashboardContext;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->projectSchemaModel) {
            @$query['projectSchemaModel'] = $request->projectSchemaModel;
        }

        if (null !== $request->prompt) {
            @$query['prompt'] = $request->prompt;
        }

        if (null !== $request->reportOnCompletion) {
            @$query['reportOnCompletion'] = $request->reportOnCompletion;
        }

        if (null !== $request->schemaName) {
            @$query['schemaName'] = $request->schemaName;
        }

        if (null !== $request->semanticPackId) {
            @$query['semanticPackId'] = $request->semanticPackId;
        }

        if (null !== $request->source) {
            @$query['source'] = $request->source;
        }

        if (null !== $request->workflowRequest) {
            @$query['workflowRequest'] = $request->workflowRequest;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->akProven) {
            @$realHeaders['AkProven'] = '' . $headers->akProven;
        }

        if (null !== $headers->xAcsAcceptLanguage) {
            @$realHeaders['x-acs-accept-language'] = '' . $headers->xAcsAcceptLanguage;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChatSse',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/ai/chat/sse',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'string',
        ]);

        return ChatSseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Provides the public endpoint for the MaxAgent service.
     *
     * @remarks
     * Invokes the MaxAgent intelligent service, which provides features such as product consultation, business data queries, and job diagnostics for MaxCompute. The API streams the infer procedure, reply messages, and artifact events of the agent by using Server-Sent Events (SSE). Multiple calls with the same chatId share the same conversation context. You can trigger Solutions workflows by using preset commands and commit structured confirmation information for trial runs or full execute by using workflowRequest.
     *
     * @param request - ChatSseRequest
     *
     * @returns ChatSseResponse
     *
     * @param ChatSseRequest $request
     *
     * @return ChatSseResponse
     */
    public function chatSse($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new ChatSseHeaders([]);

        return $this->chatSseWithOptions($request, $headers, $runtime);
    }

    /**
     * Checks whether a specified Resource Access Management (RAM) role under the current account can be assumed by MaxCompute.
     *
     * @param request - CheckRamRoleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckRamRoleResponse
     *
     * @param string              $roleName
     * @param CheckRamRoleRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CheckRamRoleResponse
     */
    public function checkRamRoleWithOptions($roleName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->check) {
            @$query['check'] = $request->check;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckRamRole',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/ramRole/' . Url::percentEncode($roleName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CheckRamRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether a specified Resource Access Management (RAM) role under the current account can be assumed by MaxCompute.
     *
     * @param request - CheckRamRoleRequest
     *
     * @returns CheckRamRoleResponse
     *
     * @param string              $roleName
     * @param CheckRamRoleRequest $request
     *
     * @return CheckRamRoleResponse
     */
    public function checkRamRole($roleName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->checkRamRoleWithOptions($roleName, $request, $headers, $runtime);
    }

    /**
     * Queries whether Tunnel overlay quota is enabled for the current tenant.
     *
     * @param request - CheckTunnelAdditionalRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckTunnelAdditionalResponse
     *
     * @param CheckTunnelAdditionalRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return CheckTunnelAdditionalResponse
     */
    public function checkTunnelAdditionalWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'CheckTunnelAdditional',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tunnel/additional/check',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CheckTunnelAdditionalResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries whether Tunnel overlay quota is enabled for the current tenant.
     *
     * @param request - CheckTunnelAdditionalRequest
     *
     * @returns CheckTunnelAdditionalResponse
     *
     * @param CheckTunnelAdditionalRequest $request
     *
     * @return CheckTunnelAdditionalResponse
     */
    public function checkTunnelAdditional($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->checkTunnelAdditionalWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a named plan for an existing compute level-1 quota to save the compute unit (CU) allocation for the level-1 quota and all existing level-2 quotas. After the plan is created, you can use the associated scheduling operation to configure the execution time.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/computing-pricing-1)
     * <props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/computing-pricing-1) of elastic reserved CUs in MaxCompute.
     * ## Error codes and troubleshooting.
     * ### `ILLEGAL_ARGUMENT` (HTTP 400)
     * **Cause** The level-2 quota CU configuration in the request failed validation.
     * **Solution** The sum of `minCU` for all level-2 quotas must equal the `minCU` of the level-1 quota, and the `maxCU` of each level-2 quota must be greater than or equal to its `minCU`. Modify the request based on the specific values in the `Message` and try again.
     * ### `QUOTA_PLAN_DUPLICATE` (HTTP 400)
     * **Cause** The sub-quota configuration of the plan to be created duplicates an existing plan.
     * **Solution** The `Message` provides the names of the existing plan and the plan to be created. Call `ListComputeQuotaPlan` to query the plans under the same quota and compare the corresponding sub-quota configurations. If an existing plan meets your requirements, you can reuse it. Changing only the plan name does not resolve the configuration duplication. After using `UpdateComputeSubQuota`, re-query the Default plan and compare again.
     *
     * @param request - CreateComputeQuotaPlanRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateComputeQuotaPlanResponse
     *
     * @param string                        $nickname
     * @param CreateComputeQuotaPlanRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return CreateComputeQuotaPlanResponse
     */
    public function createComputeQuotaPlanWithOptions($nickname, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->quota) {
            @$body['quota'] = $request->quota;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateComputeQuotaPlan',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/computeQuotaPlan',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateComputeQuotaPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a named plan for an existing compute level-1 quota to save the compute unit (CU) allocation for the level-1 quota and all existing level-2 quotas. After the plan is created, you can use the associated scheduling operation to configure the execution time.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/computing-pricing-1)
     * <props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/computing-pricing-1) of elastic reserved CUs in MaxCompute.
     * ## Error codes and troubleshooting.
     * ### `ILLEGAL_ARGUMENT` (HTTP 400)
     * **Cause** The level-2 quota CU configuration in the request failed validation.
     * **Solution** The sum of `minCU` for all level-2 quotas must equal the `minCU` of the level-1 quota, and the `maxCU` of each level-2 quota must be greater than or equal to its `minCU`. Modify the request based on the specific values in the `Message` and try again.
     * ### `QUOTA_PLAN_DUPLICATE` (HTTP 400)
     * **Cause** The sub-quota configuration of the plan to be created duplicates an existing plan.
     * **Solution** The `Message` provides the names of the existing plan and the plan to be created. Call `ListComputeQuotaPlan` to query the plans under the same quota and compare the corresponding sub-quota configurations. If an existing plan meets your requirements, you can reuse it. Changing only the plan name does not resolve the configuration duplication. After using `UpdateComputeSubQuota`, re-query the Default plan and compare again.
     *
     * @param request - CreateComputeQuotaPlanRequest
     *
     * @returns CreateComputeQuotaPlanResponse
     *
     * @param string                        $nickname
     * @param CreateComputeQuotaPlanRequest $request
     *
     * @return CreateComputeQuotaPlanResponse
     */
    public function createComputeQuotaPlan($nickname, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createComputeQuotaPlanWithOptions($nickname, $request, $headers, $runtime);
    }

    /**
     * Creates a cross-region replication task for a specified MaxCompute project and returns the task ID upon success. Each project can have at most one cross-region replication task. The backup region must be different from the source region, and the current tenant must have an available secondary quota in the backup region. Before creating the task, call ListAvailableReplicationRegions to query the available destination regions for the project.
     *
     * @param request - CreateCrossRegionReplicationRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCrossRegionReplicationResponse
     *
     * @param CreateCrossRegionReplicationRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return CreateCrossRegionReplicationResponse
     */
    public function createCrossRegionReplicationWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $body = [];
        if (null !== $request->backupRegion) {
            @$body['backupRegion'] = $request->backupRegion;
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
            'action' => 'CreateCrossRegionReplication',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/crossRegionReplications',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateCrossRegionReplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a cross-region replication task for a specified MaxCompute project and returns the task ID upon success. Each project can have at most one cross-region replication task. The backup region must be different from the source region, and the current tenant must have an available secondary quota in the backup region. Before creating the task, call ListAvailableReplicationRegions to query the available destination regions for the project.
     *
     * @param request - CreateCrossRegionReplicationRequest
     *
     * @returns CreateCrossRegionReplicationResponse
     *
     * @param CreateCrossRegionReplicationRequest $request
     *
     * @return CreateCrossRegionReplicationResponse
     */
    public function createCrossRegionReplication($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createCrossRegionReplicationWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a zone-disaster recovery configuration for a specified MaxCompute project, enables disaster recovery, and returns the configuration ID. After the creation succeeds, you can call GetDisasterRecovery to query the disaster recovery status of the project.
     *
     * @param request - CreateDisasterRecoveryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDisasterRecoveryResponse
     *
     * @param CreateDisasterRecoveryRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return CreateDisasterRecoveryResponse
     */
    public function createDisasterRecoveryWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $body = [];
        if (null !== $request->projectName) {
            @$body['projectName'] = $request->projectName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDisasterRecovery',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/disasterRecoveries',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDisasterRecoveryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a zone-disaster recovery configuration for a specified MaxCompute project, enables disaster recovery, and returns the configuration ID. After the creation succeeds, you can call GetDisasterRecovery to query the disaster recovery status of the project.
     *
     * @param request - CreateDisasterRecoveryRequest
     *
     * @returns CreateDisasterRecoveryResponse
     *
     * @param CreateDisasterRecoveryRequest $request
     *
     * @return CreateDisasterRecoveryResponse
     */
    public function createDisasterRecovery($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDisasterRecoveryWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a Livy server asynchronously in a specified MaxCompute project. After the creation request is returned, call GetLivyServer to query the status and wait for the server to enter the Running state.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for Data Transmission Service.
     *
     * @param request - CreateLivyServerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLivyServerResponse
     *
     * @param CreateLivyServerRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CreateLivyServerResponse
     */
    public function createLivyServerWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->projectName) {
            @$body['projectName'] = $request->projectName;
        }

        if (null !== $request->quotaNickName) {
            @$body['quotaNickName'] = $request->quotaNickName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateLivyServer',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/livyserver',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateLivyServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Livy server asynchronously in a specified MaxCompute project. After the creation request is returned, call GetLivyServer to query the status and wait for the server to enter the Running state.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for Data Transmission Service.
     *
     * @param request - CreateLivyServerRequest
     *
     * @returns CreateLivyServerResponse
     *
     * @param CreateLivyServerRequest $request
     *
     * @return CreateLivyServerResponse
     */
    public function createLivyServer($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createLivyServerWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a materialized view based on recommendations in a specified project and returns the instance ID of the creation job. You can call GetMaterializedViewStatus to query the creation progress.
     *
     * @param request - CreateMaterializedViewRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMaterializedViewResponse
     *
     * @param string                        $projectName
     * @param CreateMaterializedViewRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return CreateMaterializedViewResponse
     */
    public function createMaterializedViewWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'CreateMaterializedView',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/' . Url::percentEncode($projectName) . '/materializedViews',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateMaterializedViewResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a materialized view based on recommendations in a specified project and returns the instance ID of the creation job. You can call GetMaterializedViewStatus to query the creation progress.
     *
     * @param request - CreateMaterializedViewRequest
     *
     * @returns CreateMaterializedViewResponse
     *
     * @param string                        $projectName
     * @param CreateMaterializedViewRequest $request
     *
     * @return CreateMaterializedViewResponse
     */
    public function createMaterializedView($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createMaterializedViewWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Creates a data source for data migration from the data source to MaxCompute by using MMA.
     *
     * @param request - CreateMmsDataSourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMmsDataSourceResponse
     *
     * @param CreateMmsDataSourceRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return CreateMmsDataSourceResponse
     */
    public function createMmsDataSourceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->networklink) {
            @$body['networklink'] = $request->networklink;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateMmsDataSource',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateMmsDataSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a data source for data migration from the data source to MaxCompute by using MMA.
     *
     * @param request - CreateMmsDataSourceRequest
     *
     * @returns CreateMmsDataSourceResponse
     *
     * @param CreateMmsDataSourceRequest $request
     *
     * @return CreateMmsDataSourceResponse
     */
    public function createMmsDataSource($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createMmsDataSourceWithOptions($request, $headers, $runtime);
    }

    /**
     * Pulls the metadata of a data source.
     *
     * @remarks
     * ## Error codes and troubleshooting
     * ### `ILLEGAL_ARGUMENT` (HTTP 400)
     * **Cause** The JSON request body is missing or fails validation.
     * **Solution** Send a JSON object. If you do not need to limit the scan scope, use an empty object `{}`. If you specify `dbName` or `tableNames`, make sure that the former is a string and the latter is an array of strings.
     *
     * @param request - CreateMmsFetchMetadataJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMmsFetchMetadataJobResponse
     *
     * @param string                           $sourceId
     * @param CreateMmsFetchMetadataJobRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateMmsFetchMetadataJobResponse
     */
    public function createMmsFetchMetadataJobWithOptions($sourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dbName) {
            @$body['dbName'] = $request->dbName;
        }

        if (null !== $request->tableNames) {
            @$body['tableNames'] = $request->tableNames;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateMmsFetchMetadataJob',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/scans',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateMmsFetchMetadataJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Pulls the metadata of a data source.
     *
     * @remarks
     * ## Error codes and troubleshooting
     * ### `ILLEGAL_ARGUMENT` (HTTP 400)
     * **Cause** The JSON request body is missing or fails validation.
     * **Solution** Send a JSON object. If you do not need to limit the scan scope, use an empty object `{}`. If you specify `dbName` or `tableNames`, make sure that the former is a string and the latter is an array of strings.
     *
     * @param request - CreateMmsFetchMetadataJobRequest
     *
     * @returns CreateMmsFetchMetadataJobResponse
     *
     * @param string                           $sourceId
     * @param CreateMmsFetchMetadataJobRequest $request
     *
     * @return CreateMmsFetchMetadataJobResponse
     */
    public function createMmsFetchMetadataJob($sourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createMmsFetchMetadataJobWithOptions($sourceId, $request, $headers, $runtime);
    }

    /**
     * Creates a data migration task.
     *
     * @remarks
     * ## Error codes and troubleshooting
     * ### `ILLEGAL_ARGUMENT` (HTTP 400)
     * **Cause** The migration job parameters failed validation. For example, the source objects referenced in `srcDbName` or `tables` are not within the visible scope of the current data source.
     * **Solution** If `Message` is a JSON string, parse the `errors` field to view the specific fields and causes. Verify the databases and tables based on `sourceId`. If necessary, use `ListMmsDbs` and `ListMmsTables` to query the currently visible objects, correct the parameters, and retry.
     *
     * @param request - CreateMmsJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMmsJobResponse
     *
     * @param string              $sourceId
     * @param CreateMmsJobRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateMmsJobResponse
     */
    public function createMmsJobWithOptions($sourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->columnMapping) {
            @$body['columnMapping'] = $request->columnMapping;
        }

        if (null !== $request->dstDbName) {
            @$body['dstDbName'] = $request->dstDbName;
        }

        if (null !== $request->dstSchemaName) {
            @$body['dstSchemaName'] = $request->dstSchemaName;
        }

        if (null !== $request->enableDataMigration) {
            @$body['enableDataMigration'] = $request->enableDataMigration;
        }

        if (null !== $request->enableSchemaMigration) {
            @$body['enableSchemaMigration'] = $request->enableSchemaMigration;
        }

        if (null !== $request->enableVerification) {
            @$body['enableVerification'] = $request->enableVerification;
        }

        if (null !== $request->eta) {
            @$body['eta'] = $request->eta;
        }

        if (null !== $request->increment) {
            @$body['increment'] = $request->increment;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->others) {
            @$body['others'] = $request->others;
        }

        if (null !== $request->partitionFilters) {
            @$body['partitionFilters'] = $request->partitionFilters;
        }

        if (null !== $request->partitions) {
            @$body['partitions'] = $request->partitions;
        }

        if (null !== $request->schemaOnly) {
            @$body['schemaOnly'] = $request->schemaOnly;
        }

        if (null !== $request->sourceId) {
            @$body['sourceId'] = $request->sourceId;
        }

        if (null !== $request->sourceName) {
            @$body['sourceName'] = $request->sourceName;
        }

        if (null !== $request->srcDbName) {
            @$body['srcDbName'] = $request->srcDbName;
        }

        if (null !== $request->srcSchemaName) {
            @$body['srcSchemaName'] = $request->srcSchemaName;
        }

        if (null !== $request->tableBlackList) {
            @$body['tableBlackList'] = $request->tableBlackList;
        }

        if (null !== $request->tableMapping) {
            @$body['tableMapping'] = $request->tableMapping;
        }

        if (null !== $request->tableWhiteList) {
            @$body['tableWhiteList'] = $request->tableWhiteList;
        }

        if (null !== $request->tables) {
            @$body['tables'] = $request->tables;
        }

        if (null !== $request->taskType) {
            @$body['taskType'] = $request->taskType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateMmsJob',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/jobs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateMmsJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a data migration task.
     *
     * @remarks
     * ## Error codes and troubleshooting
     * ### `ILLEGAL_ARGUMENT` (HTTP 400)
     * **Cause** The migration job parameters failed validation. For example, the source objects referenced in `srcDbName` or `tables` are not within the visible scope of the current data source.
     * **Solution** If `Message` is a JSON string, parse the `errors` field to view the specific fields and causes. Verify the databases and tables based on `sourceId`. If necessary, use `ListMmsDbs` and `ListMmsTables` to query the currently visible objects, correct the parameters, and retry.
     *
     * @param request - CreateMmsJobRequest
     *
     * @returns CreateMmsJobResponse
     *
     * @param string              $sourceId
     * @param CreateMmsJobRequest $request
     *
     * @return CreateMmsJobResponse
     */
    public function createMmsJob($sourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createMmsJobWithOptions($sourceId, $request, $headers, $runtime);
    }

    /**
     * Creates a scheduled task for data migration.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)
     * <props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for Data Transmission Service.
     * ## Prerequisites
     * `srcDbName` must be the name of a database that has been imported under the data source `sourceId`. First, call UpdateMmsDataSource (`action=START`) to start the data source. Then, call CreateMmsFetchMetadataJob to trigger a metadata scan, and use GetMmsFetchMetadataJob to confirm that the scan is complete. After the scan results are imported, call ListMmsDbs to obtain the available `srcDbName`.
     * ## Error codes and troubleshooting.
     * ### `ILLEGAL_ARGUMENT` (HTTP 400)
     * **Cause** The parameters of the scheduled migration task failed validation. For example, `srcDbName` is missing, or the referenced database or table cannot be found in the specified data source.
     * **Solution** If `Message` is a JSON string, parse the `errors` field to locate the specific field. Check whether the database and table referenced by `srcDbName` have completed metadata import based on the preceding prerequisites, and then retry.
     *
     * @param request - CreateMmsTimerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMmsTimerResponse
     *
     * @param string                $sourceId
     * @param CreateMmsTimerRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return CreateMmsTimerResponse
     */
    public function createMmsTimerWithOptions($sourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->columnMapping) {
            @$body['columnMapping'] = $request->columnMapping;
        }

        if (null !== $request->enableDataMigration) {
            @$body['enableDataMigration'] = $request->enableDataMigration;
        }

        if (null !== $request->enableSchemaMigration) {
            @$body['enableSchemaMigration'] = $request->enableSchemaMigration;
        }

        if (null !== $request->enableVerification) {
            @$body['enableVerification'] = $request->enableVerification;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->others) {
            @$body['others'] = $request->others;
        }

        if (null !== $request->partitionFilters) {
            @$body['partitionFilters'] = $request->partitionFilters;
        }

        if (null !== $request->partitions) {
            @$body['partitions'] = $request->partitions;
        }

        if (null !== $request->scheduleType) {
            @$body['scheduleType'] = $request->scheduleType;
        }

        if (null !== $request->sourceId) {
            @$body['sourceId'] = $request->sourceId;
        }

        if (null !== $request->srcDbName) {
            @$body['srcDbName'] = $request->srcDbName;
        }

        if (null !== $request->tableBlackList) {
            @$body['tableBlackList'] = $request->tableBlackList;
        }

        if (null !== $request->tableMapping) {
            @$body['tableMapping'] = $request->tableMapping;
        }

        if (null !== $request->tableWhiteList) {
            @$body['tableWhiteList'] = $request->tableWhiteList;
        }

        if (null !== $request->tables) {
            @$body['tables'] = $request->tables;
        }

        if (null !== $request->value) {
            @$body['value'] = $request->value;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateMmsTimer',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/timers',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateMmsTimerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a scheduled task for data migration.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)
     * <props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for Data Transmission Service.
     * ## Prerequisites
     * `srcDbName` must be the name of a database that has been imported under the data source `sourceId`. First, call UpdateMmsDataSource (`action=START`) to start the data source. Then, call CreateMmsFetchMetadataJob to trigger a metadata scan, and use GetMmsFetchMetadataJob to confirm that the scan is complete. After the scan results are imported, call ListMmsDbs to obtain the available `srcDbName`.
     * ## Error codes and troubleshooting.
     * ### `ILLEGAL_ARGUMENT` (HTTP 400)
     * **Cause** The parameters of the scheduled migration task failed validation. For example, `srcDbName` is missing, or the referenced database or table cannot be found in the specified data source.
     * **Solution** If `Message` is a JSON string, parse the `errors` field to locate the specific field. Check whether the database and table referenced by `srcDbName` have completed metadata import based on the preceding prerequisites, and then retry.
     *
     * @param request - CreateMmsTimerRequest
     *
     * @returns CreateMmsTimerResponse
     *
     * @param string                $sourceId
     * @param CreateMmsTimerRequest $request
     *
     * @return CreateMmsTimerResponse
     */
    public function createMmsTimer($sourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createMmsTimerWithOptions($sourceId, $request, $headers, $runtime);
    }

    /**
     * Creates network connectivity of a specified type for the current MaxCompute tenant. You can invoke GetNetworkLink to query the connectivity status.
     *
     * @param request - CreateNetworkLinkRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNetworkLinkResponse
     *
     * @param CreateNetworkLinkRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateNetworkLinkResponse
     */
    public function createNetworkLinkWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'CreateNetworkLink',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/networklinks',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateNetworkLinkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates network connectivity of a specified type for the current MaxCompute tenant. You can invoke GetNetworkLink to query the connectivity status.
     *
     * @param request - CreateNetworkLinkRequest
     *
     * @returns CreateNetworkLinkResponse
     *
     * @param CreateNetworkLinkRequest $request
     *
     * @return CreateNetworkLinkResponse
     */
    public function createNetworkLink($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createNetworkLinkWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a package.
     *
     * @param request - CreatePackageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePackageResponse
     *
     * @param string               $projectName
     * @param CreatePackageRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CreatePackageResponse
     */
    public function createPackageWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->isInstall) {
            @$query['isInstall'] = $request->isInstall;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'CreatePackage',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/packages',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreatePackageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a package.
     *
     * @param request - CreatePackageRequest
     *
     * @returns CreatePackageResponse
     *
     * @param string               $projectName
     * @param CreatePackageRequest $request
     *
     * @return CreatePackageResponse
     */
    public function createPackage($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createPackageWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Creates a MaxCompute project.
     *
     * @param request - CreateProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateProjectResponse
     *
     * @param CreateProjectRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CreateProjectResponse
     */
    public function createProjectWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'CreateProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a MaxCompute project.
     *
     * @param request - CreateProjectRequest
     *
     * @returns CreateProjectResponse
     *
     * @param CreateProjectRequest $request
     *
     * @return CreateProjectResponse
     */
    public function createProject($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createProjectWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a quota. When you activate MaxCompute for the first time, you must first create a pay-as-you-go quota. If you create a subscription quota, fees are automatically deducted.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/product/maxcompute/pricing?spm=5176.30275541.J_ZGek9Blx07Hclc3Ddt9dg.2.19502f3dPPfezu&scm=20140722.S_card@@%E4%BA%A7%E5%93%81@@143540.S_new~UND~card.ID_card@@%E4%BA%A7%E5%93%81@@143540-RL_MaxCompute-LOC_2024SPSearchCard-OR_ser-PAR1_213c994b17738148516424527d0d07-V_4-RE_new9-P0_0-P1_0) of MaxCompute.**
     *
     * @param request - CreateQuotaRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateQuotaResponse
     *
     * @param CreateQuotaRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return CreateQuotaResponse
     */
    public function createQuotaWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->chargeType) {
            @$query['chargeType'] = $request->chargeType;
        }

        if (null !== $request->commodityCode) {
            @$query['commodityCode'] = $request->commodityCode;
        }

        if (null !== $request->commodityData) {
            @$query['commodityData'] = $request->commodityData;
        }

        if (null !== $request->partNickName) {
            @$query['partNickName'] = $request->partNickName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateQuota',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a quota. When you activate MaxCompute for the first time, you must first create a pay-as-you-go quota. If you create a subscription quota, fees are automatically deducted.
     *
     * @remarks
     * *Before you call this operation, make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/product/maxcompute/pricing?spm=5176.30275541.J_ZGek9Blx07Hclc3Ddt9dg.2.19502f3dPPfezu&scm=20140722.S_card@@%E4%BA%A7%E5%93%81@@143540.S_new~UND~card.ID_card@@%E4%BA%A7%E5%93%81@@143540-RL_MaxCompute-LOC_2024SPSearchCard-OR_ser-PAR1_213c994b17738148516424527d0d07-V_4-RE_new9-P0_0-P1_0) of MaxCompute.**
     *
     * @param request - CreateQuotaRequest
     *
     * @returns CreateQuotaResponse
     *
     * @param CreateQuotaRequest $request
     *
     * @return CreateQuotaResponse
     */
    public function createQuota($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createQuotaWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a quota plan.
     *
     * @param request - CreateQuotaPlanRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateQuotaPlanResponse
     *
     * @param string                 $nickname
     * @param CreateQuotaPlanRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return CreateQuotaPlanResponse
     */
    public function createQuotaPlanWithOptions($nickname, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'CreateQuotaPlan',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/plans',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateQuotaPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a quota plan.
     *
     * @param request - CreateQuotaPlanRequest
     *
     * @returns CreateQuotaPlanResponse
     *
     * @param string                 $nickname
     * @param CreateQuotaPlanRequest $request
     *
     * @return CreateQuotaPlanResponse
     */
    public function createQuotaPlan($nickname, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createQuotaPlanWithOptions($nickname, $request, $headers, $runtime);
    }

    /**
     * Creates a routing rule under a specified sub-quota. The rule name must be unique within the sub-quota.
     *
     * @param request - CreateQuotaRoutingRuleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateQuotaRoutingRuleResponse
     *
     * @param CreateQuotaRoutingRuleRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return CreateQuotaRoutingRuleResponse
     */
    public function createQuotaRoutingRuleWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pathType) {
            @$query['pathType'] = $request->pathType;
        }

        if (null !== $request->quotaPath) {
            @$query['quotaPath'] = $request->quotaPath;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'CreateQuotaRoutingRule',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotaRoutingRules',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateQuotaRoutingRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a routing rule under a specified sub-quota. The rule name must be unique within the sub-quota.
     *
     * @param request - CreateQuotaRoutingRuleRequest
     *
     * @returns CreateQuotaRoutingRuleResponse
     *
     * @param CreateQuotaRoutingRuleRequest $request
     *
     * @return CreateQuotaRoutingRuleResponse
     */
    public function createQuotaRoutingRule($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createQuotaRoutingRuleWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a project-level role in MaxCompute.
     *
     * @param request - CreateRoleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRoleResponse
     *
     * @param string            $projectName
     * @param CreateRoleRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return CreateRoleResponse
     */
    public function createRoleWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'CreateRole',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/roles',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a project-level role in MaxCompute.
     *
     * @param request - CreateRoleRequest
     *
     * @returns CreateRoleResponse
     *
     * @param string            $projectName
     * @param CreateRoleRequest $request
     *
     * @return CreateRoleResponse
     */
    public function createRole($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createRoleWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Creates a schema in a specified MaxCompute project. You can add a comment to the schema.
     *
     * @param request - CreateSchemaRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSchemaResponse
     *
     * @param string              $projectName
     * @param string              $schemaName
     * @param CreateSchemaRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateSchemaResponse
     */
    public function createSchemaWithOptions($projectName, $schemaName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->comment) {
            @$query['comment'] = $request->comment;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSchema',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/schemas/' . Url::percentEncode($schemaName) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateSchemaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a schema in a specified MaxCompute project. You can add a comment to the schema.
     *
     * @param request - CreateSchemaRequest
     *
     * @returns CreateSchemaResponse
     *
     * @param string              $projectName
     * @param string              $schemaName
     * @param CreateSchemaRequest $request
     *
     * @return CreateSchemaResponse
     */
    public function createSchema($projectName, $schemaName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createSchemaWithOptions($projectName, $schemaName, $request, $headers, $runtime);
    }

    /**
     * Creates a Spark session asynchronously in a specified MaxCompute project. The service binds a specified Livy server based on the request or matches an available server from the pool. Call GetSparkSession with the returned ticketId to query the result.
     *
     * @remarks
     * *Make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/product/maxcompute/pricing?spm=5176.30275541.J_ZGek9Blx07Hclc3Ddt9dg.2.19502f3dPPfezu&scm=20140722.S_card@@%E4%BA%A7%E5%93%81@@143540.S_new~UND~card.ID_card@@%E4%BA%A7%E5%93%81@@143540-RL_MaxCompute-LOC_2024SPSearchCard-OR_ser-PAR1_213c994b17738148516424527d0d07-V_4-RE_new9-P0_0-P1_0) of MaxCompute before you use this operation.**
     *
     * @param request - CreateSparkSessionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSparkSessionResponse
     *
     * @param CreateSparkSessionRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateSparkSessionResponse
     */
    public function createSparkSessionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->livyConfig) {
            @$body['livyConfig'] = $request->livyConfig;
        }

        if (null !== $request->livyName) {
            @$body['livyName'] = $request->livyName;
        }

        if (null !== $request->projectName) {
            @$body['projectName'] = $request->projectName;
        }

        if (null !== $request->quotaNickName) {
            @$body['quotaNickName'] = $request->quotaNickName;
        }

        if (null !== $request->sparkConfig) {
            @$body['sparkConfig'] = $request->sparkConfig;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSparkSession',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/livyserver/sparksessions',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateSparkSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Spark session asynchronously in a specified MaxCompute project. The service binds a specified Livy server based on the request or matches an available server from the pool. Call GetSparkSession with the returned ticketId to query the result.
     *
     * @remarks
     * *Make sure that you fully understand the billing methods and [pricing](https://www.aliyun.com/product/maxcompute/pricing?spm=5176.30275541.J_ZGek9Blx07Hclc3Ddt9dg.2.19502f3dPPfezu&scm=20140722.S_card@@%E4%BA%A7%E5%93%81@@143540.S_new~UND~card.ID_card@@%E4%BA%A7%E5%93%81@@143540-RL_MaxCompute-LOC_2024SPSearchCard-OR_ser-PAR1_213c994b17738148516424527d0d07-V_4-RE_new9-P0_0-P1_0) of MaxCompute before you use this operation.**
     *
     * @param request - CreateSparkSessionRequest
     *
     * @returns CreateSparkSessionResponse
     *
     * @param CreateSparkSessionRequest $request
     *
     * @return CreateSparkSessionResponse
     */
    public function createSparkSession($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createSparkSessionWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a role in a specified MaxCompute tenant and optionally attaches a policy to the role.
     *
     * @param request - CreateTenantRoleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateTenantRoleResponse
     *
     * @param CreateTenantRoleRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CreateTenantRoleResponse
     */
    public function createTenantRoleWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'CreateTenantRole',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/roles/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateTenantRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a role in a specified MaxCompute tenant and optionally attaches a policy to the role.
     *
     * @param request - CreateTenantRoleRequest
     *
     * @returns CreateTenantRoleResponse
     *
     * @param CreateTenantRoleRequest $request
     *
     * @return CreateTenantRoleResponse
     */
    public function createTenantRole($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createTenantRoleWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes a MaxCompute compute quota plan.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteComputeQuotaPlanResponse
     *
     * @param string         $nickname
     * @param string         $planName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteComputeQuotaPlanResponse
     */
    public function deleteComputeQuotaPlanWithOptions($nickname, $planName, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteComputeQuotaPlan',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/computeQuotaPlan/' . Url::percentEncode($planName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteComputeQuotaPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a MaxCompute compute quota plan.
     *
     * @returns DeleteComputeQuotaPlanResponse
     *
     * @param string $nickname
     * @param string $planName
     *
     * @return DeleteComputeQuotaPlanResponse
     */
    public function deleteComputeQuotaPlan($nickname, $planName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteComputeQuotaPlanWithOptions($nickname, $planName, $headers, $runtime);
    }

    /**
     * Deletes the cross-region replication task for a specified MaxCompute project. The call still returns a success response if the project does not have a replication task.
     *
     * @param request - DeleteCrossRegionReplicationRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCrossRegionReplicationResponse
     *
     * @param string                              $projectName
     * @param DeleteCrossRegionReplicationRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return DeleteCrossRegionReplicationResponse
     */
    public function deleteCrossRegionReplicationWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCrossRegionReplication',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/crossRegionReplications/' . Url::percentEncode($projectName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteCrossRegionReplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the cross-region replication task for a specified MaxCompute project. The call still returns a success response if the project does not have a replication task.
     *
     * @param request - DeleteCrossRegionReplicationRequest
     *
     * @returns DeleteCrossRegionReplicationResponse
     *
     * @param string                              $projectName
     * @param DeleteCrossRegionReplicationRequest $request
     *
     * @return DeleteCrossRegionReplicationResponse
     */
    public function deleteCrossRegionReplication($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteCrossRegionReplicationWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Disables zone-disaster recovery for a specified MaxCompute project. If the project passes the tenant ownership check and has no disaster recovery configuration, the API operation returns a success response directly. If disaster recovery is being initialized, wait until the initialization is complete before calling this operation. After the API operation returns a success response, background cleanup may still be in progress.
     *
     * @param request - DeleteDisasterRecoveryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDisasterRecoveryResponse
     *
     * @param string                        $projectName
     * @param DeleteDisasterRecoveryRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteDisasterRecoveryResponse
     */
    public function deleteDisasterRecoveryWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDisasterRecovery',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/disasterRecoveries/' . Url::percentEncode($projectName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDisasterRecoveryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables zone-disaster recovery for a specified MaxCompute project. If the project passes the tenant ownership check and has no disaster recovery configuration, the API operation returns a success response directly. If disaster recovery is being initialized, wait until the initialization is complete before calling this operation. After the API operation returns a success response, background cleanup may still be in progress.
     *
     * @param request - DeleteDisasterRecoveryRequest
     *
     * @returns DeleteDisasterRecoveryResponse
     *
     * @param string                        $projectName
     * @param DeleteDisasterRecoveryRequest $request
     *
     * @return DeleteDisasterRecoveryResponse
     */
    public function deleteDisasterRecovery($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDisasterRecoveryWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Deletes Livy server records that are in the Terminated or Failed state. For a running server, call UpdateLivyServer to stop the server first, and then delete the record after you confirm that the state is Terminated.
     *
     * @remarks
     * Before calling this operation, ensure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups for Data Transmission Service and elastic reserved compute resources.
     *
     * @param request - DeleteLivyServerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteLivyServerResponse
     *
     * @param string                  $livyServerName
     * @param DeleteLivyServerRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteLivyServerResponse
     */
    public function deleteLivyServerWithOptions($livyServerName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteLivyServer',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/livyserver/' . Url::percentEncode($livyServerName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteLivyServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes Livy server records that are in the Terminated or Failed state. For a running server, call UpdateLivyServer to stop the server first, and then delete the record after you confirm that the state is Terminated.
     *
     * @remarks
     * Before calling this operation, ensure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups for Data Transmission Service and elastic reserved compute resources.
     *
     * @param request - DeleteLivyServerRequest
     *
     * @returns DeleteLivyServerResponse
     *
     * @param string                  $livyServerName
     * @param DeleteLivyServerRequest $request
     *
     * @return DeleteLivyServerResponse
     */
    public function deleteLivyServer($livyServerName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteLivyServerWithOptions($livyServerName, $request, $headers, $runtime);
    }

    /**
     * Deletes a materialized view from a specified project and schema, and removes the corresponding creation record.
     *
     * @param request - DeleteMaterializedViewRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMaterializedViewResponse
     *
     * @param string                        $projectName
     * @param string                        $name
     * @param DeleteMaterializedViewRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteMaterializedViewResponse
     */
    public function deleteMaterializedViewWithOptions($projectName, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMaterializedView',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/' . Url::percentEncode($projectName) . '/materializedViews/' . Url::percentEncode($name) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteMaterializedViewResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a materialized view from a specified project and schema, and removes the corresponding creation record.
     *
     * @param request - DeleteMaterializedViewRequest
     *
     * @returns DeleteMaterializedViewResponse
     *
     * @param string                        $projectName
     * @param string                        $name
     * @param DeleteMaterializedViewRequest $request
     *
     * @return DeleteMaterializedViewResponse
     */
    public function deleteMaterializedView($projectName, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteMaterializedViewWithOptions($projectName, $name, $request, $headers, $runtime);
    }

    /**
     * Deletes an MMA data source, including its migration plans and metadata.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMmsDataSourceResponse
     *
     * @param string         $sourceId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteMmsDataSourceResponse
     */
    public function deleteMmsDataSourceWithOptions($sourceId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteMmsDataSource',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteMmsDataSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an MMA data source, including its migration plans and metadata.
     *
     * @returns DeleteMmsDataSourceResponse
     *
     * @param string $sourceId
     *
     * @return DeleteMmsDataSourceResponse
     */
    public function deleteMmsDataSource($sourceId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteMmsDataSourceWithOptions($sourceId, $headers, $runtime);
    }

    /**
     * Deletes an MMA data migration plan.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMmsJobResponse
     *
     * @param string         $sourceId
     * @param string         $jobId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteMmsJobResponse
     */
    public function deleteMmsJobWithOptions($sourceId, $jobId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteMmsJob',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/jobs/' . Url::percentEncode($jobId) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteMmsJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an MMA data migration plan.
     *
     * @returns DeleteMmsJobResponse
     *
     * @param string $sourceId
     * @param string $jobId
     *
     * @return DeleteMmsJobResponse
     */
    public function deleteMmsJob($sourceId, $jobId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteMmsJobWithOptions($sourceId, $jobId, $headers, $runtime);
    }

    /**
     * Deletes a scheduled task.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for Data Transmission.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMmsTimerResponse
     *
     * @param string         $sourceId
     * @param string         $timerId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteMmsTimerResponse
     */
    public function deleteMmsTimerWithOptions($sourceId, $timerId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteMmsTimer',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/timers/' . Url::percentEncode($timerId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteMmsTimerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a scheduled task.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for Data Transmission.
     *
     * @returns DeleteMmsTimerResponse
     *
     * @param string $sourceId
     * @param string $timerId
     *
     * @return DeleteMmsTimerResponse
     */
    public function deleteMmsTimer($sourceId, $timerId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteMmsTimerWithOptions($sourceId, $timerId, $headers, $runtime);
    }

    /**
     * Deletes a MaxCompute project. This operation is irreversible. Use caution when calling this API.
     *
     * @param request - DeleteProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteProjectResponse
     *
     * @param string               $projectName
     * @param DeleteProjectRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteProjectResponse
     */
    public function deleteProjectWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->isLogical) {
            @$query['isLogical'] = $request->isLogical;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a MaxCompute project. This operation is irreversible. Use caution when calling this API.
     *
     * @param request - DeleteProjectRequest
     *
     * @returns DeleteProjectResponse
     *
     * @param string               $projectName
     * @param DeleteProjectRequest $request
     *
     * @return DeleteProjectResponse
     */
    public function deleteProject($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteProjectWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Deletes a quota plan.
     *
     * @param request - DeleteQuotaPlanRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteQuotaPlanResponse
     *
     * @param string                 $nickname
     * @param string                 $planName
     * @param DeleteQuotaPlanRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteQuotaPlanResponse
     */
    public function deleteQuotaPlanWithOptions($nickname, $planName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteQuotaPlan',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/plans/' . Url::percentEncode($planName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteQuotaPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a quota plan.
     *
     * @param request - DeleteQuotaPlanRequest
     *
     * @returns DeleteQuotaPlanResponse
     *
     * @param string                 $nickname
     * @param string                 $planName
     * @param DeleteQuotaPlanRequest $request
     *
     * @return DeleteQuotaPlanResponse
     */
    public function deleteQuotaPlan($nickname, $planName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteQuotaPlanWithOptions($nickname, $planName, $request, $headers, $runtime);
    }

    /**
     * Deletes a project-level role in MaxCompute.
     *
     * @param request - DeleteRoleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteRoleResponse
     *
     * @param string            $projectName
     * @param string            $roleName
     * @param DeleteRoleRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return DeleteRoleResponse
     */
    public function deleteRoleWithOptions($projectName, $roleName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteRole',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/roles/' . Url::percentEncode($roleName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a project-level role in MaxCompute.
     *
     * @param request - DeleteRoleRequest
     *
     * @returns DeleteRoleResponse
     *
     * @param string            $projectName
     * @param string            $roleName
     * @param DeleteRoleRequest $request
     *
     * @return DeleteRoleResponse
     */
    public function deleteRole($projectName, $roleName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteRoleWithOptions($projectName, $roleName, $request, $headers, $runtime);
    }

    /**
     * Deletes a schema in a specified MaxCompute project. The project name and schema name are used to locate the resource.
     *
     * @param request - DeleteSchemaRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSchemaResponse
     *
     * @param string              $projectName
     * @param string              $schemaName
     * @param DeleteSchemaRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return DeleteSchemaResponse
     */
    public function deleteSchemaWithOptions($projectName, $schemaName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteSchema',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/schemas/' . Url::percentEncode($schemaName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteSchemaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a schema in a specified MaxCompute project. The project name and schema name are used to locate the resource.
     *
     * @param request - DeleteSchemaRequest
     *
     * @returns DeleteSchemaResponse
     *
     * @param string              $projectName
     * @param string              $schemaName
     * @param DeleteSchemaRequest $request
     *
     * @return DeleteSchemaResponse
     */
    public function deleteSchema($projectName, $schemaName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteSchemaWithOptions($projectName, $schemaName, $request, $headers, $runtime);
    }

    /**
     * Queries the list of MaxCompute regions to retrieve region IDs, display names, and endpoints. The response varies based on the account used to invoke the API and the requested language.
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
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeRegions',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/spi/regions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of MaxCompute regions to retrieve region IDs, display names, and endpoints. The response varies based on the account used to invoke the API and the requested language.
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
     * Checks whether the account that initiates the current call already has an instance of the specified commodity in the current region based on the commodity code.
     *
     * @param request - ExistLxResourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExistLxResourcesResponse
     *
     * @param string                  $commodityCode
     * @param ExistLxResourcesRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ExistLxResourcesResponse
     */
    public function existLxResourcesWithOptions($commodityCode, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ExistLxResources',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/lxResources/' . Url::percentEncode($commodityCode) . '/exist',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ExistLxResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether the account that initiates the current call already has an instance of the specified commodity in the current region based on the commodity code.
     *
     * @param request - ExistLxResourcesRequest
     *
     * @returns ExistLxResourcesResponse
     *
     * @param string                  $commodityCode
     * @param ExistLxResourcesRequest $request
     *
     * @return ExistLxResourcesResponse
     */
    public function existLxResources($commodityCode, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->existLxResourcesWithOptions($commodityCode, $request, $headers, $runtime);
    }

    /**
     * Checks whether the current caller identity has the ACL permissions for a specified operation on a group of objects of the same type in a specified project. Returns the check result for each object.
     *
     * @param request - GetAclAuthInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAclAuthInfoResponse
     *
     * @param string                $projectName
     * @param GetAclAuthInfoRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetAclAuthInfoResponse
     */
    public function getAclAuthInfoWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->actionType) {
            @$query['actionType'] = $request->actionType;
        }

        if (null !== $request->objectType) {
            @$query['objectType'] = $request->objectType;
        }

        if (null !== $request->schemaName) {
            @$query['schemaName'] = $request->schemaName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'GetAclAuthInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/auth',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAclAuthInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether the current caller identity has the ACL permissions for a specified operation on a group of objects of the same type in a specified project. Returns the check result for each object.
     *
     * @param request - GetAclAuthInfoRequest
     *
     * @returns GetAclAuthInfoResponse
     *
     * @param string                $projectName
     * @param GetAclAuthInfoRequest $request
     *
     * @return GetAclAuthInfoResponse
     */
    public function getAclAuthInfo($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAclAuthInfoWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Queries the estimated benefits of auto-clustering for the current tenant in the current region, summarizing the number of benefiting jobs and the estimated volume of saved shuffle data by analysis batch.
     *
     * @param request - GetAutoClusterEstimatedUtilityRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAutoClusterEstimatedUtilityResponse
     *
     * @param GetAutoClusterEstimatedUtilityRequest $request
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return GetAutoClusterEstimatedUtilityResponse
     */
    public function getAutoClusterEstimatedUtilityWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAutoClusterEstimatedUtility',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/autoCluster/estimatedUtility',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAutoClusterEstimatedUtilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the estimated benefits of auto-clustering for the current tenant in the current region, summarizing the number of benefiting jobs and the estimated volume of saved shuffle data by analysis batch.
     *
     * @param request - GetAutoClusterEstimatedUtilityRequest
     *
     * @returns GetAutoClusterEstimatedUtilityResponse
     *
     * @param GetAutoClusterEstimatedUtilityRequest $request
     *
     * @return GetAutoClusterEstimatedUtilityResponse
     */
    public function getAutoClusterEstimatedUtility($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAutoClusterEstimatedUtilityWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the number of optimizable jobs and the estimated volume of saved shuffle data for a project in a specified analysis batch. You can filter the results by schema and table.
     *
     * @param request - GetAutoClusterEstimatedUtilityByProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAutoClusterEstimatedUtilityByProjectResponse
     *
     * @param string                                         $project
     * @param GetAutoClusterEstimatedUtilityByProjectRequest $request
     * @param string[]                                       $headers
     * @param RuntimeOptions                                 $runtime
     *
     * @return GetAutoClusterEstimatedUtilityByProjectResponse
     */
    public function getAutoClusterEstimatedUtilityByProjectWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        if (null !== $request->table) {
            @$query['table'] = $request->table;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAutoClusterEstimatedUtilityByProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($project) . '/autoCluster/estimatedUtility',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAutoClusterEstimatedUtilityByProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the number of optimizable jobs and the estimated volume of saved shuffle data for a project in a specified analysis batch. You can filter the results by schema and table.
     *
     * @param request - GetAutoClusterEstimatedUtilityByProjectRequest
     *
     * @returns GetAutoClusterEstimatedUtilityByProjectResponse
     *
     * @param string                                         $project
     * @param GetAutoClusterEstimatedUtilityByProjectRequest $request
     *
     * @return GetAutoClusterEstimatedUtilityByProjectResponse
     */
    public function getAutoClusterEstimatedUtilityByProject($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAutoClusterEstimatedUtilityByProjectWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Queries the current clustering configuration and actual benefits of a table, including the number of benefited jobs, saved compute unit (CU) hours, and shuffle data volume. Returns the current configuration of the table even if no benefit records exist.
     *
     * @param request - GetAutoClusterInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAutoClusterInfoResponse
     *
     * @param string                    $project
     * @param string                    $table
     * @param GetAutoClusterInfoRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetAutoClusterInfoResponse
     */
    public function getAutoClusterInfoWithOptions($project, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        if (null !== $request->sinceCreated) {
            @$query['sinceCreated'] = $request->sinceCreated;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAutoClusterInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($project) . '/tables/' . Url::percentEncode($table) . '/autoCluster/info',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAutoClusterInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the current clustering configuration and actual benefits of a table, including the number of benefited jobs, saved compute unit (CU) hours, and shuffle data volume. Returns the current configuration of the table even if no benefit records exist.
     *
     * @param request - GetAutoClusterInfoRequest
     *
     * @returns GetAutoClusterInfoResponse
     *
     * @param string                    $project
     * @param string                    $table
     * @param GetAutoClusterInfoRequest $request
     *
     * @return GetAutoClusterInfoResponse
     */
    public function getAutoClusterInfo($project, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAutoClusterInfoWithOptions($project, $table, $request, $headers, $runtime);
    }

    /**
     * Queries the current clustering configuration, recommended configuration, and estimated shuffle benefits of a specified table. You can view the corresponding table modification SQL statement when a recommendation is available.
     *
     * @param request - GetAutoClusterSuggestionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAutoClusterSuggestionResponse
     *
     * @param string                          $project
     * @param string                          $table
     * @param GetAutoClusterSuggestionRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return GetAutoClusterSuggestionResponse
     */
    public function getAutoClusterSuggestionWithOptions($project, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAutoClusterSuggestion',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($project) . '/tables/' . Url::percentEncode($table) . '/autoCluster/suggestion',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAutoClusterSuggestionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the current clustering configuration, recommended configuration, and estimated shuffle benefits of a specified table. You can view the corresponding table modification SQL statement when a recommendation is available.
     *
     * @param request - GetAutoClusterSuggestionRequest
     *
     * @returns GetAutoClusterSuggestionResponse
     *
     * @param string                          $project
     * @param string                          $table
     * @param GetAutoClusterSuggestionRequest $request
     *
     * @return GetAutoClusterSuggestionResponse
     */
    public function getAutoClusterSuggestion($project, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAutoClusterSuggestionWithOptions($project, $table, $request, $headers, $runtime);
    }

    /**
     * Summarizes the actual benefits of clustering for the current tenant in the current region, including the number of benefited jobs, saved compute unit (CU) hours, and shuffle data volume. Retrieves the benefits for the last day or the cumulative benefits since clustering was applied.
     *
     * @param request - GetAutoClusterUtilityRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAutoClusterUtilityResponse
     *
     * @param GetAutoClusterUtilityRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return GetAutoClusterUtilityResponse
     */
    public function getAutoClusterUtilityWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->sinceCreated) {
            @$query['sinceCreated'] = $request->sinceCreated;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAutoClusterUtility',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/autoCluster/utility',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAutoClusterUtilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Summarizes the actual benefits of clustering for the current tenant in the current region, including the number of benefited jobs, saved compute unit (CU) hours, and shuffle data volume. Retrieves the benefits for the last day or the cumulative benefits since clustering was applied.
     *
     * @param request - GetAutoClusterUtilityRequest
     *
     * @returns GetAutoClusterUtilityResponse
     *
     * @param GetAutoClusterUtilityRequest $request
     *
     * @return GetAutoClusterUtilityResponse
     */
    public function getAutoClusterUtility($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAutoClusterUtilityWithOptions($request, $headers, $runtime);
    }

    /**
     * Summarizes the actual benefits of auto-clustering for a project, including the number of benefited jobs, saved compute unit (CU) hours, and shuffle data volume. You can filter the results by schema and table.
     *
     * @param request - GetAutoClusterUtilityByProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAutoClusterUtilityByProjectResponse
     *
     * @param string                                $project
     * @param GetAutoClusterUtilityByProjectRequest $request
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return GetAutoClusterUtilityByProjectResponse
     */
    public function getAutoClusterUtilityByProjectWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        if (null !== $request->sinceCreated) {
            @$query['sinceCreated'] = $request->sinceCreated;
        }

        if (null !== $request->table) {
            @$query['table'] = $request->table;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAutoClusterUtilityByProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($project) . '/autoCluster/utility',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAutoClusterUtilityByProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Summarizes the actual benefits of auto-clustering for a project, including the number of benefited jobs, saved compute unit (CU) hours, and shuffle data volume. You can filter the results by schema and table.
     *
     * @param request - GetAutoClusterUtilityByProjectRequest
     *
     * @returns GetAutoClusterUtilityByProjectResponse
     *
     * @param string                                $project
     * @param GetAutoClusterUtilityByProjectRequest $request
     *
     * @return GetAutoClusterUtilityByProjectResponse
     */
    public function getAutoClusterUtilityByProject($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAutoClusterUtilityByProjectWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Queries the latest statistics information of an automatic materialized view in a specified project, including the definition, storage size, and row count.
     *
     * @param request - GetAutoMvDetailRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAutoMvDetailResponse
     *
     * @param string                 $project
     * @param string                 $name
     * @param GetAutoMvDetailRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetAutoMvDetailResponse
     */
    public function getAutoMvDetailWithOptions($project, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAutoMvDetail',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/' . Url::percentEncode($project) . '/autoMv/' . Url::percentEncode($name) . '/detail',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAutoMvDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the latest statistics information of an automatic materialized view in a specified project, including the definition, storage size, and row count.
     *
     * @param request - GetAutoMvDetailRequest
     *
     * @returns GetAutoMvDetailResponse
     *
     * @param string                 $project
     * @param string                 $name
     * @param GetAutoMvDetailRequest $request
     *
     * @return GetAutoMvDetailResponse
     */
    public function getAutoMvDetail($project, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAutoMvDetailWithOptions($project, $name, $request, $headers, $runtime);
    }

    /**
     * Summarizes the benefits and average storage usage of automatic materialized views for the current tenant within a specified date range.
     *
     * @param request - GetAutoMvUtilityRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAutoMvUtilityResponse
     *
     * @param GetAutoMvUtilityRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetAutoMvUtilityResponse
     */
    public function getAutoMvUtilityWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAutoMvUtility',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/autoMv/utility',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAutoMvUtilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Summarizes the benefits and average storage usage of automatic materialized views for the current tenant within a specified date range.
     *
     * @param request - GetAutoMvUtilityRequest
     *
     * @returns GetAutoMvUtilityResponse
     *
     * @param GetAutoMvUtilityRequest $request
     *
     * @return GetAutoMvUtilityResponse
     */
    public function getAutoMvUtility($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAutoMvUtilityWithOptions($request, $headers, $runtime);
    }

    /**
     * Summarizes the benefits and average storage usage of automatic materialized views for a specified project within a specified date range.
     *
     * @param request - GetAutoMvUtilityByProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAutoMvUtilityByProjectResponse
     *
     * @param string                           $project
     * @param GetAutoMvUtilityByProjectRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return GetAutoMvUtilityByProjectResponse
     */
    public function getAutoMvUtilityByProjectWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAutoMvUtilityByProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/' . Url::percentEncode($project) . '/autoMv/utility',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAutoMvUtilityByProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Summarizes the benefits and average storage usage of automatic materialized views for a specified project within a specified date range.
     *
     * @param request - GetAutoMvUtilityByProjectRequest
     *
     * @returns GetAutoMvUtilityByProjectResponse
     *
     * @param string                           $project
     * @param GetAutoMvUtilityByProjectRequest $request
     *
     * @return GetAutoMvUtilityByProjectResponse
     */
    public function getAutoMvUtilityByProject($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAutoMvUtilityByProjectWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Queries the daily statistics of automatic materialized view metrics for the current tenant within a specified date range. You can view daily or cumulative values.
     *
     * @param request - GetAutoMvUtilityTrendRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAutoMvUtilityTrendResponse
     *
     * @param GetAutoMvUtilityTrendRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return GetAutoMvUtilityTrendResponse
     */
    public function getAutoMvUtilityTrendWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->isAccumulate) {
            @$query['isAccumulate'] = $request->isAccumulate;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAutoMvUtilityTrend',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/autoMv/trend',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAutoMvUtilityTrendResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the daily statistics of automatic materialized view metrics for the current tenant within a specified date range. You can view daily or cumulative values.
     *
     * @param request - GetAutoMvUtilityTrendRequest
     *
     * @returns GetAutoMvUtilityTrendResponse
     *
     * @param GetAutoMvUtilityTrendRequest $request
     *
     * @return GetAutoMvUtilityTrendResponse
     */
    public function getAutoMvUtilityTrend($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAutoMvUtilityTrendWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the daily automatic materialized view metrics for a specified project within a specified date range, supporting both daily and cumulative values.
     *
     * @param request - GetAutoMvUtilityTrendByProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAutoMvUtilityTrendByProjectResponse
     *
     * @param string                                $project
     * @param GetAutoMvUtilityTrendByProjectRequest $request
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return GetAutoMvUtilityTrendByProjectResponse
     */
    public function getAutoMvUtilityTrendByProjectWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->isAccumulate) {
            @$query['isAccumulate'] = $request->isAccumulate;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAutoMvUtilityTrendByProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/' . Url::percentEncode($project) . '/autoMv/trend',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAutoMvUtilityTrendByProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the daily automatic materialized view metrics for a specified project within a specified date range, supporting both daily and cumulative values.
     *
     * @param request - GetAutoMvUtilityTrendByProjectRequest
     *
     * @returns GetAutoMvUtilityTrendByProjectResponse
     *
     * @param string                                $project
     * @param GetAutoMvUtilityTrendByProjectRequest $request
     *
     * @return GetAutoMvUtilityTrendByProjectResponse
     */
    public function getAutoMvUtilityTrendByProject($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAutoMvUtilityTrendByProjectWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Retrieves the active compute quota plan.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetComputeEffectivePlanResponse
     *
     * @param string         $nickname
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetComputeEffectivePlanResponse
     */
    public function getComputeEffectivePlanWithOptions($nickname, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetComputeEffectivePlan',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/computeEffectivePlan/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetComputeEffectivePlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the active compute quota plan.
     *
     * @returns GetComputeEffectivePlanResponse
     *
     * @param string $nickname
     *
     * @return GetComputeEffectivePlanResponse
     */
    public function getComputeEffectivePlan($nickname)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getComputeEffectivePlanWithOptions($nickname, $headers, $runtime);
    }

    /**
     * Queries the details of a single compute quota plan.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetComputeQuotaPlanResponse
     *
     * @param string         $nickname
     * @param string         $planName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetComputeQuotaPlanResponse
     */
    public function getComputeQuotaPlanWithOptions($nickname, $planName, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetComputeQuotaPlan',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/computeQuotaPlan/' . Url::percentEncode($planName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetComputeQuotaPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a single compute quota plan.
     *
     * @returns GetComputeQuotaPlanResponse
     *
     * @param string $nickname
     * @param string $planName
     *
     * @return GetComputeQuotaPlanResponse
     */
    public function getComputeQuotaPlan($nickname, $planName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getComputeQuotaPlanWithOptions($nickname, $planName, $headers, $runtime);
    }

    /**
     * Displays the time-specific configuration of compute quota.
     *
     * @param request - GetComputeQuotaScheduleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetComputeQuotaScheduleResponse
     *
     * @param string                         $nickname
     * @param GetComputeQuotaScheduleRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return GetComputeQuotaScheduleResponse
     */
    public function getComputeQuotaScheduleWithOptions($nickname, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->displayTimezone) {
            @$query['displayTimezone'] = $request->displayTimezone;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetComputeQuotaSchedule',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/computeQuotaSchedule',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetComputeQuotaScheduleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Displays the time-specific configuration of compute quota.
     *
     * @param request - GetComputeQuotaScheduleRequest
     *
     * @returns GetComputeQuotaScheduleResponse
     *
     * @param string                         $nickname
     * @param GetComputeQuotaScheduleRequest $request
     *
     * @return GetComputeQuotaScheduleResponse
     */
    public function getComputeQuotaSchedule($nickname, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getComputeQuotaScheduleWithOptions($nickname, $request, $headers, $runtime);
    }

    /**
     * Queries the message history of a specified session by using paging, including reply content, execution process blocks, timelines, workflow plans, and execution results, and optionally refreshes the status of analysis runs.
     *
     * @param request - GetConversationMessagesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetConversationMessagesResponse
     *
     * @param string                         $conversationId
     * @param GetConversationMessagesRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return GetConversationMessagesResponse
     */
    public function getConversationMessagesWithOptions($conversationId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->refreshRuns) {
            @$query['refreshRuns'] = $request->refreshRuns;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetConversationMessages',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/ai/conversations/' . Url::percentEncode($conversationId) . '/messages',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetConversationMessagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the message history of a specified session by using paging, including reply content, execution process blocks, timelines, workflow plans, and execution results, and optionally refreshes the status of analysis runs.
     *
     * @param request - GetConversationMessagesRequest
     *
     * @returns GetConversationMessagesResponse
     *
     * @param string                         $conversationId
     * @param GetConversationMessagesRequest $request
     *
     * @return GetConversationMessagesResponse
     */
    public function getConversationMessages($conversationId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getConversationMessagesWithOptions($conversationId, $request, $headers, $runtime);
    }

    /**
     * Queries the daily cross-region replication trends of a specified MaxCompute project. This operation retrieves the data volume of the source project, the volume of replicated data, and the daily replication traffic. You must specify the backup region, start date, and end date. If no matching replication tasks are found, an empty list is returned.
     *
     * @param request - GetCrossRegionReplicationTrendsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCrossRegionReplicationTrendsResponse
     *
     * @param string                                 $projectName
     * @param GetCrossRegionReplicationTrendsRequest $request
     * @param string[]                               $headers
     * @param RuntimeOptions                         $runtime
     *
     * @return GetCrossRegionReplicationTrendsResponse
     */
    public function getCrossRegionReplicationTrendsWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupRegion) {
            @$query['backupRegion'] = $request->backupRegion;
        }

        if (null !== $request->endDate) {
            @$query['endDate'] = $request->endDate;
        }

        if (null !== $request->startDate) {
            @$query['startDate'] = $request->startDate;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCrossRegionReplicationTrends',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/crossRegionReplications/' . Url::percentEncode($projectName) . '/repTrends',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCrossRegionReplicationTrendsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the daily cross-region replication trends of a specified MaxCompute project. This operation retrieves the data volume of the source project, the volume of replicated data, and the daily replication traffic. You must specify the backup region, start date, and end date. If no matching replication tasks are found, an empty list is returned.
     *
     * @param request - GetCrossRegionReplicationTrendsRequest
     *
     * @returns GetCrossRegionReplicationTrendsResponse
     *
     * @param string                                 $projectName
     * @param GetCrossRegionReplicationTrendsRequest $request
     *
     * @return GetCrossRegionReplicationTrendsResponse
     */
    public function getCrossRegionReplicationTrends($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCrossRegionReplicationTrendsWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the number of diagnostic tasks.
     *
     * @param request - GetDiagnosisCountRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDiagnosisCountResponse
     *
     * @param GetDiagnosisCountRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetDiagnosisCountResponse
     */
    public function getDiagnosisCountWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDiagnosisCount',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobinsight/count',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDiagnosisCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the number of diagnostic tasks.
     *
     * @param request - GetDiagnosisCountRequest
     *
     * @returns GetDiagnosisCountResponse
     *
     * @param GetDiagnosisCountRequest $request
     *
     * @return GetDiagnosisCountResponse
     */
    public function getDiagnosisCount($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDiagnosisCountWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the zone-disaster recovery details of a specified MaxCompute project, including the storage disaster recovery status of the project, the storage and compute disaster recovery status of each zone, and the disaster recovery creation time. If the project has no disaster recovery registration records, the data field is empty.
     *
     * @param request - GetDisasterRecoveryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDisasterRecoveryResponse
     *
     * @param string                     $projectName
     * @param GetDisasterRecoveryRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetDisasterRecoveryResponse
     */
    public function getDisasterRecoveryWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDisasterRecovery',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/disasterRecoveries/' . Url::percentEncode($projectName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDisasterRecoveryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the zone-disaster recovery details of a specified MaxCompute project, including the storage disaster recovery status of the project, the storage and compute disaster recovery status of each zone, and the disaster recovery creation time. If the project has no disaster recovery registration records, the data field is empty.
     *
     * @param request - GetDisasterRecoveryRequest
     *
     * @returns GetDisasterRecoveryResponse
     *
     * @param string                     $projectName
     * @param GetDisasterRecoveryRequest $request
     *
     * @return GetDisasterRecoveryResponse
     */
    public function getDisasterRecovery($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDisasterRecoveryWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Queries the planned and actual resource usage of Elastic Compute Service (ECS) quotas for the tenant and region of the current call. You can aggregate CPU and memory metrics by average or maximum value. The maximum query time range is 7 days.
     *
     * @param request - GetEcsQuotaUsageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEcsQuotaUsageResponse
     *
     * @param string                  $nickname
     * @param GetEcsQuotaUsageRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetEcsQuotaUsageResponse
     */
    public function getEcsQuotaUsageWithOptions($nickname, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aggMethod) {
            @$query['aggMethod'] = $request->aggMethod;
        }

        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->subQuotaNickname) {
            @$query['subQuotaNickname'] = $request->subQuotaNickname;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetEcsQuotaUsage',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/ecs/' . Url::percentEncode($nickname) . '/usage',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetEcsQuotaUsageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the planned and actual resource usage of Elastic Compute Service (ECS) quotas for the tenant and region of the current call. You can aggregate CPU and memory metrics by average or maximum value. The maximum query time range is 7 days.
     *
     * @param request - GetEcsQuotaUsageRequest
     *
     * @returns GetEcsQuotaUsageResponse
     *
     * @param string                  $nickname
     * @param GetEcsQuotaUsageRequest $request
     *
     * @return GetEcsQuotaUsageResponse
     */
    public function getEcsQuotaUsage($nickname, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getEcsQuotaUsageWithOptions($nickname, $request, $headers, $runtime);
    }

    /**
     * Queries the active plan for a specified MaxCompute quota and returns the plan name and quota group configurations. The result includes sub-quota configurations if sub-quotas exist.
     *
     * @param request - GetEffectivePlanRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEffectivePlanResponse
     *
     * @param string                  $nickname
     * @param GetEffectivePlanRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetEffectivePlanResponse
     */
    public function getEffectivePlanWithOptions($nickname, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetEffectivePlan',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/effectivePlan/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetEffectivePlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the active plan for a specified MaxCompute quota and returns the plan name and quota group configurations. The result includes sub-quota configurations if sub-quotas exist.
     *
     * @param request - GetEffectivePlanRequest
     *
     * @returns GetEffectivePlanResponse
     *
     * @param string                  $nickname
     * @param GetEffectivePlanRequest $request
     *
     * @return GetEffectivePlanResponse
     */
    public function getEffectivePlan($nickname, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getEffectivePlanWithOptions($nickname, $request, $headers, $runtime);
    }

    /**
     * Retrieves the fault information of a job.
     *
     * @param tmpReq - GetErrorMsgRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetErrorMsgResponse
     *
     * @param string             $project
     * @param string             $instance
     * @param GetErrorMsgRequest $tmpReq
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return GetErrorMsgResponse
     */
    public function getErrorMsgWithOptions($project, $instance, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GetErrorMsgShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->extendParams) {
            $request->extendParamsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->extendParams, 'extendParams', 'json');
        }

        if (null !== $tmpReq->subkeys) {
            $request->subkeysShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->subkeys, 'subkeys', 'json');
        }

        $query = [];
        if (null !== $request->accessId) {
            @$query['accessId'] = $request->accessId;
        }

        if (null !== $request->accessKey) {
            @$query['accessKey'] = $request->accessKey;
        }

        if (null !== $request->authType) {
            @$query['authType'] = $request->authType;
        }

        if (null !== $request->extendParamsShrink) {
            @$query['extendParams'] = $request->extendParamsShrink;
        }

        if (null !== $request->h) {
            @$query['h'] = $request->h;
        }

        if (null !== $request->instanceId) {
            @$query['instanceId'] = $request->instanceId;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->subkeysShrink) {
            @$query['subkeys'] = $request->subkeysShrink;
        }

        if (null !== $request->token) {
            @$query['token'] = $request->token;
        }

        if (null !== $request->yunKp) {
            @$query['yunKp'] = $request->yunKp;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetErrorMsg',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/inner/logview/project/' . Url::percentEncode($project) . '/instance/' . Url::percentEncode($instance) . '/errorMsg',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetErrorMsgResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the fault information of a job.
     *
     * @param request - GetErrorMsgRequest
     *
     * @returns GetErrorMsgResponse
     *
     * @param string             $project
     * @param string             $instance
     * @param GetErrorMsgRequest $request
     *
     * @return GetErrorMsgResponse
     */
    public function getErrorMsg($project, $instance, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getErrorMsgWithOptions($project, $instance, $request, $headers, $runtime);
    }

    /**
     * Returns a deduplicated list of regions where the current account has MaxCompute user resources. The list can be filtered by billing method and region.
     *
     * @param request - GetExistUserResourceRegionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetExistUserResourceRegionResponse
     *
     * @param GetExistUserResourceRegionRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return GetExistUserResourceRegionResponse
     */
    public function getExistUserResourceRegionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->billingMethod) {
            @$query['billingMethod'] = $request->billingMethod;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetExistUserResourceRegion',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/userResources/regions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetExistUserResourceRegionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Returns a deduplicated list of regions where the current account has MaxCompute user resources. The list can be filtered by billing method and region.
     *
     * @param request - GetExistUserResourceRegionRequest
     *
     * @returns GetExistUserResourceRegionResponse
     *
     * @param GetExistUserResourceRegionRequest $request
     *
     * @return GetExistUserResourceRegionResponse
     */
    public function getExistUserResourceRegion($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getExistUserResourceRegionWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the metadata of a function based on the project, schema, and function name, including the implementation class, referenced resources, owner, and creation time.
     *
     * @param request - GetFunctionInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetFunctionInfoResponse
     *
     * @param string                 $projectName
     * @param string                 $functionName
     * @param GetFunctionInfoRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetFunctionInfoResponse
     */
    public function getFunctionInfoWithOptions($projectName, $functionName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->schemaName) {
            @$query['schemaName'] = $request->schemaName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetFunctionInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/functions/' . Url::percentEncode($functionName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetFunctionInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the metadata of a function based on the project, schema, and function name, including the implementation class, referenced resources, owner, and creation time.
     *
     * @param request - GetFunctionInfoRequest
     *
     * @returns GetFunctionInfoResponse
     *
     * @param string                 $projectName
     * @param string                 $functionName
     * @param GetFunctionInfoRequest $request
     *
     * @return GetFunctionInfoResponse
     */
    public function getFunctionInfo($projectName, $functionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getFunctionInfoWithOptions($projectName, $functionName, $request, $headers, $runtime);
    }

    /**
     * Queries the Fuxi Sensor data of a specified job instance by log ID and time range.
     *
     * @param tmpReq - GetFuxiSensorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetFuxiSensorResponse
     *
     * @param string               $project
     * @param string               $instance
     * @param GetFuxiSensorRequest $tmpReq
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetFuxiSensorResponse
     */
    public function getFuxiSensorWithOptions($project, $instance, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GetFuxiSensorShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->extendParams) {
            $request->extendParamsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->extendParams, 'extendParams', 'json');
        }

        if (null !== $tmpReq->subkeys) {
            $request->subkeysShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->subkeys, 'subkeys', 'json');
        }

        $query = [];
        if (null !== $request->accessId) {
            @$query['accessId'] = $request->accessId;
        }

        if (null !== $request->accessKey) {
            @$query['accessKey'] = $request->accessKey;
        }

        if (null !== $request->authType) {
            @$query['authType'] = $request->authType;
        }

        if (null !== $request->extendParamsShrink) {
            @$query['extendParams'] = $request->extendParamsShrink;
        }

        if (null !== $request->h) {
            @$query['h'] = $request->h;
        }

        if (null !== $request->instanceId) {
            @$query['instanceId'] = $request->instanceId;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->subkeysShrink) {
            @$query['subkeys'] = $request->subkeysShrink;
        }

        if (null !== $request->token) {
            @$query['token'] = $request->token;
        }

        if (null !== $request->yunKp) {
            @$query['yunKp'] = $request->yunKp;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetFuxiSensor',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/inner/logview/project/' . Url::percentEncode($project) . '/instance/' . Url::percentEncode($instance) . '/fuxisensor',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetFuxiSensorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Fuxi Sensor data of a specified job instance by log ID and time range.
     *
     * @param request - GetFuxiSensorRequest
     *
     * @returns GetFuxiSensorResponse
     *
     * @param string               $project
     * @param string               $instance
     * @param GetFuxiSensorRequest $request
     *
     * @return GetFuxiSensorResponse
     */
    public function getFuxiSensor($project, $instance, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getFuxiSensorWithOptions($project, $instance, $request, $headers, $runtime);
    }

    /**
     * Queries whether the current tenant supports creating multi-zone MaxCompute projects in the requested region.
     *
     * @param request - GetIfSupportMultiAzRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIfSupportMultiAzResponse
     *
     * @param GetIfSupportMultiAzRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetIfSupportMultiAzResponse
     */
    public function getIfSupportMultiAzWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetIfSupportMultiAz',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/multiAz/support',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetIfSupportMultiAzResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries whether the current tenant supports creating multi-zone MaxCompute projects in the requested region.
     *
     * @param request - GetIfSupportMultiAzRequest
     *
     * @returns GetIfSupportMultiAzResponse
     *
     * @param GetIfSupportMultiAzRequest $request
     *
     * @return GetIfSupportMultiAzResponse
     */
    public function getIfSupportMultiAz($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getIfSupportMultiAzWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the details of an image by name and type. You can view the status and source for custom images, and the version and labels for built-in images.
     *
     * @param request - GetImageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetImageResponse
     *
     * @param string          $name
     * @param GetImageRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return GetImageResponse
     */
    public function getImageWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetImage',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/images/' . Url::percentEncode($name) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetImageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an image by name and type. You can view the status and source for custom images, and the version and labels for built-in images.
     *
     * @param request - GetImageRequest
     *
     * @returns GetImageResponse
     *
     * @param string          $name
     * @param GetImageRequest $request
     *
     * @return GetImageResponse
     */
    public function getImage($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getImageWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * @param request - GetJobAnalyzeQuotaDistributionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobAnalyzeQuotaDistributionResponse
     *
     * @param GetJobAnalyzeQuotaDistributionRequest $request
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return GetJobAnalyzeQuotaDistributionResponse
     */
    public function getJobAnalyzeQuotaDistributionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['instanceId'] = $request->instanceId;
        }

        if (null !== $request->project) {
            @$query['project'] = $request->project;
        }

        if (null !== $request->quotaNickname) {
            @$query['quotaNickname'] = $request->quotaNickname;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        if (null !== $request->timestamp) {
            @$query['timestamp'] = $request->timestamp;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetJobAnalyzeQuotaDistribution',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/analyze/quota/distribution',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobAnalyzeQuotaDistributionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - GetJobAnalyzeQuotaDistributionRequest
     *
     * @returns GetJobAnalyzeQuotaDistributionResponse
     *
     * @param GetJobAnalyzeQuotaDistributionRequest $request
     *
     * @return GetJobAnalyzeQuotaDistributionResponse
     */
    public function getJobAnalyzeQuotaDistribution($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobAnalyzeQuotaDistributionWithOptions($request, $headers, $runtime);
    }

    /**
     * @param request - GetJobAnalyzeQuotaUsageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobAnalyzeQuotaUsageResponse
     *
     * @param GetJobAnalyzeQuotaUsageRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return GetJobAnalyzeQuotaUsageResponse
     */
    public function getJobAnalyzeQuotaUsageWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['instanceId'] = $request->instanceId;
        }

        if (null !== $request->project) {
            @$query['project'] = $request->project;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetJobAnalyzeQuotaUsage',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/analyze/quota/usage',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobAnalyzeQuotaUsageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - GetJobAnalyzeQuotaUsageRequest
     *
     * @returns GetJobAnalyzeQuotaUsageResponse
     *
     * @param GetJobAnalyzeQuotaUsageRequest $request
     *
     * @return GetJobAnalyzeQuotaUsageResponse
     */
    public function getJobAnalyzeQuotaUsage($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobAnalyzeQuotaUsageWithOptions($request, $headers, $runtime);
    }

    /**
     * @param request - GetJobCountRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobCountResponse
     *
     * @param GetJobCountRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return GetJobCountResponse
     */
    public function getJobCountWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetJobCount',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/count',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - GetJobCountRequest
     *
     * @returns GetJobCountResponse
     *
     * @param GetJobCountRequest $request
     *
     * @return GetJobCountResponse
     */
    public function getJobCount($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobCountWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the basic information of a single job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobInfoResponse
     *
     * @param string         $instanceId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetJobInfoResponse
     */
    public function getJobInfoWithOptions($instanceId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetJobInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($instanceId) . '/info',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the basic information of a single job.
     *
     * @returns GetJobInfoResponse
     *
     * @param string $instanceId
     *
     * @return GetJobInfoResponse
     */
    public function getJobInfo($instanceId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobInfoWithOptions($instanceId, $headers, $runtime);
    }

    /**
     * @param request - GetJobLogViewRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobLogViewResponse
     *
     * @param string               $instanceId
     * @param GetJobLogViewRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetJobLogViewResponse
     */
    public function getJobLogViewWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetJobLogView',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/' . Url::percentEncode($instanceId) . '/logView',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobLogViewResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - GetJobLogViewRequest
     *
     * @returns GetJobLogViewResponse
     *
     * @param string               $instanceId
     * @param GetJobLogViewRequest $request
     *
     * @return GetJobLogViewResponse
     */
    public function getJobLogView($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobLogViewWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Performs statistics on all jobs that are complete on a specified day and obtains the total resource usage of each job executor on a daily basis.
     *
     * @param tmpReq - GetJobResourceUsageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobResourceUsageResponse
     *
     * @param GetJobResourceUsageRequest $tmpReq
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetJobResourceUsageResponse
     */
    public function getJobResourceUsageWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GetJobResourceUsageShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->jobOwnerList) {
            $request->jobOwnerListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->jobOwnerList, 'jobOwnerList', 'simple');
        }

        if (null !== $tmpReq->quotaNicknameList) {
            $request->quotaNicknameListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->quotaNicknameList, 'quotaNicknameList', 'simple');
        }

        $query = [];
        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        if (null !== $request->jobOwnerListShrink) {
            @$query['jobOwnerList'] = $request->jobOwnerListShrink;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->quotaNicknameListShrink) {
            @$query['quotaNicknameList'] = $request->quotaNicknameListShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetJobResourceUsage',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/resourceUsage',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobResourceUsageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs statistics on all jobs that are complete on a specified day and obtains the total resource usage of each job executor on a daily basis.
     *
     * @param request - GetJobResourceUsageRequest
     *
     * @returns GetJobResourceUsageResponse
     *
     * @param GetJobResourceUsageRequest $request
     *
     * @return GetJobResourceUsageResponse
     */
    public function getJobResourceUsage($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobResourceUsageWithOptions($request, $headers, $runtime);
    }

    /**
     * @param request - GetJobSummaryByPreComputeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobSummaryByPreComputeResponse
     *
     * @param GetJobSummaryByPreComputeRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return GetJobSummaryByPreComputeResponse
     */
    public function getJobSummaryByPreComputeWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'GetJobSummaryByPreCompute',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/summarizeByPreCompute',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobSummaryByPreComputeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - GetJobSummaryByPreComputeRequest
     *
     * @returns GetJobSummaryByPreComputeResponse
     *
     * @param GetJobSummaryByPreComputeRequest $request
     *
     * @return GetJobSummaryByPreComputeResponse
     */
    public function getJobSummaryByPreCompute($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobSummaryByPreComputeWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the running status and configuration of a Livy server by name, or refreshes the access token.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and pricing of exclusive resource groups and elastic reserved compute resources for data transfer <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)
     * <props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing).
     *
     * @param request - GetLivyServerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLivyServerResponse
     *
     * @param string               $livyServerName
     * @param GetLivyServerRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetLivyServerResponse
     */
    public function getLivyServerWithOptions($livyServerName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->refreshToken) {
            @$query['refresh_token'] = $request->refreshToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetLivyServer',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/livyserver/' . Url::percentEncode($livyServerName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLivyServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the running status and configuration of a Livy server by name, or refreshes the access token.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the billing methods and pricing of exclusive resource groups and elastic reserved compute resources for data transfer <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)
     * <props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing).
     *
     * @param request - GetLivyServerRequest
     *
     * @returns GetLivyServerResponse
     *
     * @param string               $livyServerName
     * @param GetLivyServerRequest $request
     *
     * @return GetLivyServerResponse
     */
    public function getLivyServer($livyServerName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getLivyServerWithOptions($livyServerName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the download link for the offline Logview file of an instance in a specified MaxCompute project. The link is valid for 10 minutes from the time of generation.
     *
     * @remarks
     * Generates an offline Logview file for a specified MaxCompute instance and returns a presigned Object Storage Service (OSS) download URL.
     * ## Procedure
     * 1. Specify the project name by using the project path parameter, and specify the instance ID in the project by using the instance parameter.
     * 2. Set useVpcEndpoint based on the download environment. If this parameter is not specified or is set to false, the default OSS endpoint is used. If it is set to true, the OSS VPC endpoint configured on the server is used. The download client must have network access to the selected endpoint.
     * 3. Obtain the URL from the data field in the success response, and download the file within the validity period of the URL. The URL expires 10 minutes after it is generated. If the URL expires, call this operation again to obtain a new URL.
     * ## File and usage instructions
     * - The downloaded file is named logview_detail_{project}_{instance}.txt, and the file content is offline Logview data in UTF-8 encoded JSON format. The specific data varies based on the instance task type and available information, and is not guaranteed to include execution results.
     * - Each call rebuilds and uploads the offline Logview data. The same file object path is used for the same project and instance, and a subsequent upload overwrites the previous content.
     * - This operation returns a download URL upon success and does not directly return a file stream. A success response identifies the request by using requestId and returns the download URL in data. httpCode, errorCode, and errorMsg are common response fields. These fields are not assigned values when this operation is successfully processed, but they are not guaranteed to be omitted from the response.
     * - If useVpcEndpoint is set to true and the server does not have an OSS VPC endpoint configured, URL generation fails and does not automatically fall back to the default endpoint.
     * - The sample URL in data is masked and is used only to illustrate the format. It cannot be used for actual downloads.
     *
     * @param request - GetLogviewDownloadUrlRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLogviewDownloadUrlResponse
     *
     * @param string                       $project
     * @param string                       $instance
     * @param GetLogviewDownloadUrlRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return GetLogviewDownloadUrlResponse
     */
    public function getLogviewDownloadUrlWithOptions($project, $instance, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->useVpcEndpoint) {
            @$query['useVpcEndpoint'] = $request->useVpcEndpoint;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetLogviewDownloadUrl',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/logview/project/' . Url::percentEncode($project) . '/instance/' . Url::percentEncode($instance) . '/downloadUrl',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLogviewDownloadUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the download link for the offline Logview file of an instance in a specified MaxCompute project. The link is valid for 10 minutes from the time of generation.
     *
     * @remarks
     * Generates an offline Logview file for a specified MaxCompute instance and returns a presigned Object Storage Service (OSS) download URL.
     * ## Procedure
     * 1. Specify the project name by using the project path parameter, and specify the instance ID in the project by using the instance parameter.
     * 2. Set useVpcEndpoint based on the download environment. If this parameter is not specified or is set to false, the default OSS endpoint is used. If it is set to true, the OSS VPC endpoint configured on the server is used. The download client must have network access to the selected endpoint.
     * 3. Obtain the URL from the data field in the success response, and download the file within the validity period of the URL. The URL expires 10 minutes after it is generated. If the URL expires, call this operation again to obtain a new URL.
     * ## File and usage instructions
     * - The downloaded file is named logview_detail_{project}_{instance}.txt, and the file content is offline Logview data in UTF-8 encoded JSON format. The specific data varies based on the instance task type and available information, and is not guaranteed to include execution results.
     * - Each call rebuilds and uploads the offline Logview data. The same file object path is used for the same project and instance, and a subsequent upload overwrites the previous content.
     * - This operation returns a download URL upon success and does not directly return a file stream. A success response identifies the request by using requestId and returns the download URL in data. httpCode, errorCode, and errorMsg are common response fields. These fields are not assigned values when this operation is successfully processed, but they are not guaranteed to be omitted from the response.
     * - If useVpcEndpoint is set to true and the server does not have an OSS VPC endpoint configured, URL generation fails and does not automatically fall back to the default endpoint.
     * - The sample URL in data is masked and is used only to illustrate the format. It cannot be used for actual downloads.
     *
     * @param request - GetLogviewDownloadUrlRequest
     *
     * @returns GetLogviewDownloadUrlResponse
     *
     * @param string                       $project
     * @param string                       $instance
     * @param GetLogviewDownloadUrlRequest $request
     *
     * @return GetLogviewDownloadUrlResponse
     */
    public function getLogviewDownloadUrl($project, $instance, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getLogviewDownloadUrlWithOptions($project, $instance, $request, $headers, $runtime);
    }

    /**
     * Retrieves the download link for the LogView table.
     *
     * @param request - GetLogviewTableDownloadUrlRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLogviewTableDownloadUrlResponse
     *
     * @param string                            $project
     * @param string                            $instance
     * @param GetLogviewTableDownloadUrlRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return GetLogviewTableDownloadUrlResponse
     */
    public function getLogviewTableDownloadUrlWithOptions($project, $instance, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->extendParams) {
            @$query['extendParams'] = $request->extendParams;
        }

        if (null !== $request->useVpcEndpoint) {
            @$query['useVpcEndpoint'] = $request->useVpcEndpoint;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetLogviewTableDownloadUrl',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/logview/project/' . Url::percentEncode($project) . '/instance/' . Url::percentEncode($instance) . '/logviewTable/downloadUrl',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLogviewTableDownloadUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the download link for the LogView table.
     *
     * @param request - GetLogviewTableDownloadUrlRequest
     *
     * @returns GetLogviewTableDownloadUrlResponse
     *
     * @param string                            $project
     * @param string                            $instance
     * @param GetLogviewTableDownloadUrlRequest $request
     *
     * @return GetLogviewTableDownloadUrlResponse
     */
    public function getLogviewTableDownloadUrl($project, $instance, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getLogviewTableDownloadUrlWithOptions($project, $instance, $request, $headers, $runtime);
    }

    /**
     * Queries the definition, cumulative benefits, refresh configuration, and refresh history of a specified materialized view.
     *
     * @param request - GetMaterializedViewRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMaterializedViewResponse
     *
     * @param string                     $projectName
     * @param string                     $name
     * @param GetMaterializedViewRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetMaterializedViewResponse
     */
    public function getMaterializedViewWithOptions($projectName, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMaterializedView',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/' . Url::percentEncode($projectName) . '/materializedViews/' . Url::percentEncode($name) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMaterializedViewResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the definition, cumulative benefits, refresh configuration, and refresh history of a specified materialized view.
     *
     * @param request - GetMaterializedViewRequest
     *
     * @returns GetMaterializedViewResponse
     *
     * @param string                     $projectName
     * @param string                     $name
     * @param GetMaterializedViewRequest $request
     *
     * @return GetMaterializedViewResponse
     */
    public function getMaterializedView($projectName, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMaterializedViewWithOptions($projectName, $name, $request, $headers, $runtime);
    }

    /**
     * Summarizes the usage count, saved computing duration, and resource usage of materialized views for the current tenant in a specified region, along with the estimated computing cost savings.
     *
     * @param request - GetMaterializedViewsUtilityRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMaterializedViewsUtilityResponse
     *
     * @param GetMaterializedViewsUtilityRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return GetMaterializedViewsUtilityResponse
     */
    public function getMaterializedViewsUtilityWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->sinceCreated) {
            @$query['sinceCreated'] = $request->sinceCreated;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMaterializedViewsUtility',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/materializedViewsUtility',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMaterializedViewsUtilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Summarizes the usage count, saved computing duration, and resource usage of materialized views for the current tenant in a specified region, along with the estimated computing cost savings.
     *
     * @param request - GetMaterializedViewsUtilityRequest
     *
     * @returns GetMaterializedViewsUtilityResponse
     *
     * @param GetMaterializedViewsUtilityRequest $request
     *
     * @return GetMaterializedViewsUtilityResponse
     */
    public function getMaterializedViewsUtility($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMaterializedViewsUtilityWithOptions($request, $headers, $runtime);
    }

    /**
     * Summarizes the usage count, saved compute resource usage, saved duration, and estimated computing costs of materialized views in a specified project.
     *
     * @param request - GetMaterializedViewsUtilityByProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMaterializedViewsUtilityByProjectResponse
     *
     * @param string                                      $projectName
     * @param GetMaterializedViewsUtilityByProjectRequest $request
     * @param string[]                                    $headers
     * @param RuntimeOptions                              $runtime
     *
     * @return GetMaterializedViewsUtilityByProjectResponse
     */
    public function getMaterializedViewsUtilityByProjectWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->sinceCreated) {
            @$query['sinceCreated'] = $request->sinceCreated;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMaterializedViewsUtilityByProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/' . Url::percentEncode($projectName) . '/materializedViewsUtility',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMaterializedViewsUtilityByProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Summarizes the usage count, saved compute resource usage, saved duration, and estimated computing costs of materialized views in a specified project.
     *
     * @param request - GetMaterializedViewsUtilityByProjectRequest
     *
     * @returns GetMaterializedViewsUtilityByProjectResponse
     *
     * @param string                                      $projectName
     * @param GetMaterializedViewsUtilityByProjectRequest $request
     *
     * @return GetMaterializedViewsUtilityByProjectResponse
     */
    public function getMaterializedViewsUtilityByProject($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMaterializedViewsUtilityByProjectWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Queries a single LogView data item of a job instance by using a specified parser. The returned content is determined by the data item.
     *
     * @param tmpReq - GetMatrixByParserTypeAndIdRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMatrixByParserTypeAndIdResponse
     *
     * @param string                            $project
     * @param string                            $instance
     * @param string                            $parserType
     * @param string                            $matrixItem
     * @param GetMatrixByParserTypeAndIdRequest $tmpReq
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return GetMatrixByParserTypeAndIdResponse
     */
    public function getMatrixByParserTypeAndIdWithOptions($project, $instance, $parserType, $matrixItem, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GetMatrixByParserTypeAndIdShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->extendParams) {
            $request->extendParamsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->extendParams, 'extendParams', 'json');
        }

        if (null !== $tmpReq->subkeys) {
            $request->subkeysShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->subkeys, 'subkeys', 'json');
        }

        $query = [];
        if (null !== $request->accessId) {
            @$query['accessId'] = $request->accessId;
        }

        if (null !== $request->accessKey) {
            @$query['accessKey'] = $request->accessKey;
        }

        if (null !== $request->authType) {
            @$query['authType'] = $request->authType;
        }

        if (null !== $request->extendParamsShrink) {
            @$query['extendParams'] = $request->extendParamsShrink;
        }

        if (null !== $request->h) {
            @$query['h'] = $request->h;
        }

        if (null !== $request->instanceId) {
            @$query['instanceId'] = $request->instanceId;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->subkeysShrink) {
            @$query['subkeys'] = $request->subkeysShrink;
        }

        if (null !== $request->token) {
            @$query['token'] = $request->token;
        }

        if (null !== $request->yunKp) {
            @$query['yunKp'] = $request->yunKp;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMatrixByParserTypeAndId',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/inner/logview/project/' . Url::percentEncode($project) . '/instance/' . Url::percentEncode($instance) . '/type/' . Url::percentEncode($parserType) . '/matrix/' . Url::percentEncode($matrixItem) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMatrixByParserTypeAndIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a single LogView data item of a job instance by using a specified parser. The returned content is determined by the data item.
     *
     * @param request - GetMatrixByParserTypeAndIdRequest
     *
     * @returns GetMatrixByParserTypeAndIdResponse
     *
     * @param string                            $project
     * @param string                            $instance
     * @param string                            $parserType
     * @param string                            $matrixItem
     * @param GetMatrixByParserTypeAndIdRequest $request
     *
     * @return GetMatrixByParserTypeAndIdResponse
     */
    public function getMatrixByParserTypeAndId($project, $instance, $parserType, $matrixItem, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMatrixByParserTypeAndIdWithOptions($project, $instance, $parserType, $matrixItem, $request, $headers, $runtime);
    }

    /**
     * @param request - GetMetricRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMetricResponse
     *
     * @param string           $category
     * @param string           $metric
     * @param GetMetricRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetMetricResponse
     */
    public function getMetricWithOptions($category, $metric, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->period) {
            @$query['period'] = $request->period;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->selectInfo) {
            @$query['selectInfo'] = $request->selectInfo;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMetric',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/metric/' . Url::percentEncode($category) . '/' . Url::percentEncode($metric) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMetricResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - GetMetricRequest
     *
     * @returns GetMetricResponse
     *
     * @param string           $category
     * @param string           $metric
     * @param GetMetricRequest $request
     *
     * @return GetMetricResponse
     */
    public function getMetric($category, $metric, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMetricWithOptions($category, $metric, $request, $headers, $runtime);
    }

    /**
     * Retrieves a single MMA asynchronous task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMmsAsyncTaskResponse
     *
     * @param string         $sourceId
     * @param string         $asyncTaskId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetMmsAsyncTaskResponse
     */
    public function getMmsAsyncTaskWithOptions($sourceId, $asyncTaskId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMmsAsyncTask',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/asyncTasks/' . Url::percentEncode($asyncTaskId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMmsAsyncTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a single MMA asynchronous task.
     *
     * @returns GetMmsAsyncTaskResponse
     *
     * @param string $sourceId
     * @param string $asyncTaskId
     *
     * @return GetMmsAsyncTaskResponse
     */
    public function getMmsAsyncTask($sourceId, $asyncTaskId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMmsAsyncTaskWithOptions($sourceId, $asyncTaskId, $headers, $runtime);
    }

    /**
     * Retrieves the details of a single MMA data source.
     *
     * @param request - GetMmsDataSourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMmsDataSourceResponse
     *
     * @param string                  $sourceId
     * @param GetMmsDataSourceRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetMmsDataSourceResponse
     */
    public function getMmsDataSourceWithOptions($sourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->lang) {
            @$query['lang'] = $request->lang;
        }

        if (null !== $request->withConfig) {
            @$query['withConfig'] = $request->withConfig;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMmsDataSource',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMmsDataSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a single MMA data source.
     *
     * @param request - GetMmsDataSourceRequest
     *
     * @returns GetMmsDataSourceResponse
     *
     * @param string                  $sourceId
     * @param GetMmsDataSourceRequest $request
     *
     * @return GetMmsDataSourceResponse
     */
    public function getMmsDataSource($sourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMmsDataSourceWithOptions($sourceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a database in an MMA data source.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMmsDbResponse
     *
     * @param string         $sourceId
     * @param string         $dbId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetMmsDbResponse
     */
    public function getMmsDbWithOptions($sourceId, $dbId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMmsDb',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/dbs/' . Url::percentEncode($dbId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMmsDbResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a database in an MMA data source.
     *
     * @returns GetMmsDbResponse
     *
     * @param string $sourceId
     * @param string $dbId
     *
     * @return GetMmsDbResponse
     */
    public function getMmsDb($sourceId, $dbId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMmsDbWithOptions($sourceId, $dbId, $headers, $runtime);
    }

    /**
     * Retrieves the details of a single MMA metadata retrieval task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMmsFetchMetadataJobResponse
     *
     * @param string         $sourceId
     * @param string         $scanId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetMmsFetchMetadataJobResponse
     */
    public function getMmsFetchMetadataJobWithOptions($sourceId, $scanId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMmsFetchMetadataJob',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/scans/' . Url::percentEncode($scanId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMmsFetchMetadataJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a single MMA metadata retrieval task.
     *
     * @returns GetMmsFetchMetadataJobResponse
     *
     * @param string $sourceId
     * @param string $scanId
     *
     * @return GetMmsFetchMetadataJobResponse
     */
    public function getMmsFetchMetadataJob($sourceId, $scanId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMmsFetchMetadataJobWithOptions($sourceId, $scanId, $headers, $runtime);
    }

    /**
     * Retrieves the details of a single MMA migration plan.
     *
     * @remarks
     * ## Error codes and troubleshooting
     * ### `OBJECT_NOT_EXIST` (HTTP 404)
     * **Cause** The requested migration job is not found under the specified data source, or the job is not visible to the current caller.
     * **Solution** Verify the sourceId, and then call ListMmsJobs to query the visible jobs under the data source. Correct the jobId based on the job ID in the Message and retry.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMmsJobResponse
     *
     * @param string         $sourceId
     * @param string         $jobId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetMmsJobResponse
     */
    public function getMmsJobWithOptions($sourceId, $jobId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMmsJob',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/jobs/' . Url::percentEncode($jobId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMmsJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a single MMA migration plan.
     *
     * @remarks
     * ## Error codes and troubleshooting
     * ### `OBJECT_NOT_EXIST` (HTTP 404)
     * **Cause** The requested migration job is not found under the specified data source, or the job is not visible to the current caller.
     * **Solution** Verify the sourceId, and then call ListMmsJobs to query the visible jobs under the data source. Correct the jobId based on the job ID in the Message and retry.
     *
     * @returns GetMmsJobResponse
     *
     * @param string $sourceId
     * @param string $jobId
     *
     * @return GetMmsJobResponse
     */
    public function getMmsJob($sourceId, $jobId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMmsJobWithOptions($sourceId, $jobId, $headers, $runtime);
    }

    /**
     * Queries the average bandwidth, per-minute bandwidth details, and effective maximum bandwidth of a specified NetworkLink for the current user within a given time range.
     *
     * @param request - GetMmsNetworkBandwidthRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMmsNetworkBandwidthResponse
     *
     * @param GetMmsNetworkBandwidthRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GetMmsNetworkBandwidthResponse
     */
    public function getMmsNetworkBandwidthWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->networklink) {
            @$query['networklink'] = $request->networklink;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMmsNetworkBandwidth',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/observation/networkBandwidth',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMmsNetworkBandwidthResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the average bandwidth, per-minute bandwidth details, and effective maximum bandwidth of a specified NetworkLink for the current user within a given time range.
     *
     * @param request - GetMmsNetworkBandwidthRequest
     *
     * @returns GetMmsNetworkBandwidthResponse
     *
     * @param GetMmsNetworkBandwidthRequest $request
     *
     * @return GetMmsNetworkBandwidthResponse
     */
    public function getMmsNetworkBandwidth($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMmsNetworkBandwidthWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a partition in an MMA data source.
     *
     * @remarks
     * ## Error codes and troubleshooting
     * ### `OBJECT_NOT_EXIST` (HTTP 404)
     * **Cause** The requested partition is not found under the specified data source, or the partition is invisible to the current caller.
     * **Solution** Verify the `sourceId` and `partitionId` values. Call `ListMmsPartitions` under the corresponding table to query visible partitions, and confirm the partition ID before querying.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMmsPartitionResponse
     *
     * @param string         $sourceId
     * @param string         $partitionId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetMmsPartitionResponse
     */
    public function getMmsPartitionWithOptions($sourceId, $partitionId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMmsPartition',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/partitions/' . Url::percentEncode($partitionId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMmsPartitionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a partition in an MMA data source.
     *
     * @remarks
     * ## Error codes and troubleshooting
     * ### `OBJECT_NOT_EXIST` (HTTP 404)
     * **Cause** The requested partition is not found under the specified data source, or the partition is invisible to the current caller.
     * **Solution** Verify the `sourceId` and `partitionId` values. Call `ListMmsPartitions` under the corresponding table to query visible partitions, and confirm the partition ID before querying.
     *
     * @returns GetMmsPartitionResponse
     *
     * @param string $sourceId
     * @param string $partitionId
     *
     * @return GetMmsPartitionResponse
     */
    public function getMmsPartition($sourceId, $partitionId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMmsPartitionWithOptions($sourceId, $partitionId, $headers, $runtime);
    }

    /**
     * Retrieves a specific table in an MMA data source.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMmsTableResponse
     *
     * @param string         $sourceId
     * @param string         $tableId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetMmsTableResponse
     */
    public function getMmsTableWithOptions($sourceId, $tableId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMmsTable',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/tables/' . Url::percentEncode($tableId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMmsTableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a specific table in an MMA data source.
     *
     * @returns GetMmsTableResponse
     *
     * @param string $sourceId
     * @param string $tableId
     *
     * @return GetMmsTableResponse
     */
    public function getMmsTable($sourceId, $tableId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMmsTableWithOptions($sourceId, $tableId, $headers, $runtime);
    }

    /**
     * Retrieves the details of a single migration task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMmsTaskResponse
     *
     * @param string         $sourceId
     * @param string         $taskId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetMmsTaskResponse
     */
    public function getMmsTaskWithOptions($sourceId, $taskId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMmsTask',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/tasks/' . Url::percentEncode($taskId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMmsTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a single migration task.
     *
     * @returns GetMmsTaskResponse
     *
     * @param string $sourceId
     * @param string $taskId
     *
     * @return GetMmsTaskResponse
     */
    public function getMmsTask($sourceId, $taskId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMmsTaskWithOptions($sourceId, $taskId, $headers, $runtime);
    }

    /**
     * Queries the configuration and status of a specified data migration scheduled task.
     *
     * @remarks
     * Before calling this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)
     * <props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for Data Transmission Service.
     * ## Error codes and troubleshooting.
     * ### `OBJECT_NOT_EXIST` (HTTP 404)
     * **Cause** The specified data source or scheduled task cannot be found in the current call scope.
     * **Solution** First, check Message to determine whether the missing item is a data source or a scheduled task. Use ListMmsDataSources to verify sourceId, and then use ListMmsTimers to verify timerId under the data source.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMmsTimerResponse
     *
     * @param string         $sourceId
     * @param string         $timerId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetMmsTimerResponse
     */
    public function getMmsTimerWithOptions($sourceId, $timerId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMmsTimer',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/timers/' . Url::percentEncode($timerId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMmsTimerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the configuration and status of a specified data migration scheduled task.
     *
     * @remarks
     * Before calling this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)
     * <props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for Data Transmission Service.
     * ## Error codes and troubleshooting.
     * ### `OBJECT_NOT_EXIST` (HTTP 404)
     * **Cause** The specified data source or scheduled task cannot be found in the current call scope.
     * **Solution** First, check Message to determine whether the missing item is a data source or a scheduled task. Use ListMmsDataSources to verify sourceId, and then use ListMmsTimers to verify timerId under the data source.
     *
     * @returns GetMmsTimerResponse
     *
     * @param string $sourceId
     * @param string $timerId
     *
     * @return GetMmsTimerResponse
     */
    public function getMmsTimer($sourceId, $timerId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMmsTimerWithOptions($sourceId, $timerId, $headers, $runtime);
    }

    /**
     * Performs a paging query on the materialized view recommendation records associated with the current tenant based on the recommendation ID.
     *
     * @param request - GetMvRecommendationRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMvRecommendationResponse
     *
     * @param string                     $id
     * @param GetMvRecommendationRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetMvRecommendationResponse
     */
    public function getMvRecommendationWithOptions($id, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMvRecommendation',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/mvRecommendations/' . Url::percentEncode($id) . '/projects',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMvRecommendationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query on the materialized view recommendation records associated with the current tenant based on the recommendation ID.
     *
     * @param request - GetMvRecommendationRequest
     *
     * @returns GetMvRecommendationResponse
     *
     * @param string                     $id
     * @param GetMvRecommendationRequest $request
     *
     * @return GetMvRecommendationResponse
     */
    public function getMvRecommendation($id, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMvRecommendationWithOptions($id, $request, $headers, $runtime);
    }

    /**
     * Queries the latest daily recommendation statistics for the current tenant, including the proportion of potentially benefiting jobs and their compute resource usage, and the estimated compute volume for creating recommended materialized views.
     *
     * @param request - GetMvRecommendationsUtilityRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMvRecommendationsUtilityResponse
     *
     * @param GetMvRecommendationsUtilityRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return GetMvRecommendationsUtilityResponse
     */
    public function getMvRecommendationsUtilityWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMvRecommendationsUtility',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/mvRecommendationsUtility',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMvRecommendationsUtilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the latest daily recommendation statistics for the current tenant, including the proportion of potentially benefiting jobs and their compute resource usage, and the estimated compute volume for creating recommended materialized views.
     *
     * @param request - GetMvRecommendationsUtilityRequest
     *
     * @returns GetMvRecommendationsUtilityResponse
     *
     * @param GetMvRecommendationsUtilityRequest $request
     *
     * @return GetMvRecommendationsUtilityResponse
     */
    public function getMvRecommendationsUtility($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMvRecommendationsUtilityWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the recommendation statistics for the latest day of a specified project, including the proportion of jobs that may benefit and their compute resource usage, and the estimated compute volume for creating recommended materialized views.
     *
     * @param request - GetMvRecommendationsUtilityByProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMvRecommendationsUtilityByProjectResponse
     *
     * @param string                                      $projectName
     * @param GetMvRecommendationsUtilityByProjectRequest $request
     * @param string[]                                    $headers
     * @param RuntimeOptions                              $runtime
     *
     * @return GetMvRecommendationsUtilityByProjectResponse
     */
    public function getMvRecommendationsUtilityByProjectWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMvRecommendationsUtilityByProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/' . Url::percentEncode($projectName) . '/mvRecommendationsUtility',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMvRecommendationsUtilityByProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the recommendation statistics for the latest day of a specified project, including the proportion of jobs that may benefit and their compute resource usage, and the estimated compute volume for creating recommended materialized views.
     *
     * @param request - GetMvRecommendationsUtilityByProjectRequest
     *
     * @returns GetMvRecommendationsUtilityByProjectResponse
     *
     * @param string                                      $projectName
     * @param GetMvRecommendationsUtilityByProjectRequest $request
     *
     * @return GetMvRecommendationsUtilityByProjectResponse
     */
    public function getMvRecommendationsUtilityByProject($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMvRecommendationsUtilityByProjectWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Queries the network connectivity in the current tenant by name and returns the connection status, associated VPC, and network configurations of the corresponding type.
     *
     * @param request - GetNetworkLinkRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetNetworkLinkResponse
     *
     * @param string                $networkLinkName
     * @param GetNetworkLinkRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetNetworkLinkResponse
     */
    public function getNetworkLinkWithOptions($networkLinkName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetNetworkLink',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/networklinks/' . Url::percentEncode($networkLinkName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetNetworkLinkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the network connectivity in the current tenant by name and returns the connection status, associated VPC, and network configurations of the corresponding type.
     *
     * @param request - GetNetworkLinkRequest
     *
     * @returns GetNetworkLinkResponse
     *
     * @param string                $networkLinkName
     * @param GetNetworkLinkRequest $request
     *
     * @return GetNetworkLinkResponse
     */
    public function getNetworkLink($networkLinkName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getNetworkLinkWithOptions($networkLinkName, $request, $headers, $runtime);
    }

    /**
     * Queries the operation records of a specified job instance, including the operator, operation description, and timestamp.
     *
     * @param tmpReq - GetOperationHistoryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOperationHistoryResponse
     *
     * @param string                     $project
     * @param string                     $instance
     * @param GetOperationHistoryRequest $tmpReq
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetOperationHistoryResponse
     */
    public function getOperationHistoryWithOptions($project, $instance, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GetOperationHistoryShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->extendParams) {
            $request->extendParamsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->extendParams, 'extendParams', 'json');
        }

        if (null !== $tmpReq->subkeys) {
            $request->subkeysShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->subkeys, 'subkeys', 'json');
        }

        $query = [];
        if (null !== $request->accessId) {
            @$query['accessId'] = $request->accessId;
        }

        if (null !== $request->accessKey) {
            @$query['accessKey'] = $request->accessKey;
        }

        if (null !== $request->authType) {
            @$query['authType'] = $request->authType;
        }

        if (null !== $request->extendParamsShrink) {
            @$query['extendParams'] = $request->extendParamsShrink;
        }

        if (null !== $request->h) {
            @$query['h'] = $request->h;
        }

        if (null !== $request->instanceId) {
            @$query['instanceId'] = $request->instanceId;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->subkeysShrink) {
            @$query['subkeys'] = $request->subkeysShrink;
        }

        if (null !== $request->token) {
            @$query['token'] = $request->token;
        }

        if (null !== $request->yunKp) {
            @$query['yunKp'] = $request->yunKp;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetOperationHistory',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/inner/logview/project/' . Url::percentEncode($project) . '/instance/' . Url::percentEncode($instance) . '/operationHistory',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetOperationHistoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the operation records of a specified job instance, including the operator, operation description, and timestamp.
     *
     * @param request - GetOperationHistoryRequest
     *
     * @returns GetOperationHistoryResponse
     *
     * @param string                     $project
     * @param string                     $instance
     * @param GetOperationHistoryRequest $request
     *
     * @return GetOperationHistoryResponse
     */
    public function getOperationHistory($project, $instance, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getOperationHistoryWithOptions($project, $instance, $request, $headers, $runtime);
    }

    /**
     * Obtains the information about a package.
     *
     * @param request - GetPackageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPackageResponse
     *
     * @param string            $projectName
     * @param string            $packageName
     * @param GetPackageRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return GetPackageResponse
     */
    public function getPackageWithOptions($projectName, $packageName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->sourceProject) {
            @$query['sourceProject'] = $request->sourceProject;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPackage',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/packages/' . Url::percentEncode($packageName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPackageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains the information about a package.
     *
     * @param request - GetPackageRequest
     *
     * @returns GetPackageResponse
     *
     * @param string            $projectName
     * @param string            $packageName
     * @param GetPackageRequest $request
     *
     * @return GetPackageResponse
     */
    public function getPackage($projectName, $packageName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPackageWithOptions($projectName, $packageName, $request, $headers, $runtime);
    }

    /**
     * 查看周期性任务详情.
     *
     * @param request - GetPeriodicTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPeriodicTaskResponse
     *
     * @param string                 $project
     * @param string                 $name
     * @param GetPeriodicTaskRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetPeriodicTaskResponse
     */
    public function getPeriodicTaskWithOptions($project, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPeriodicTask',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($project) . '/periodicTasks/' . Url::percentEncode($name) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPeriodicTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查看周期性任务详情.
     *
     * @param request - GetPeriodicTaskRequest
     *
     * @returns GetPeriodicTaskResponse
     *
     * @param string                 $project
     * @param string                 $name
     * @param GetPeriodicTaskRequest $request
     *
     * @return GetPeriodicTaskResponse
     */
    public function getPeriodicTask($project, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPeriodicTaskWithOptions($project, $name, $request, $headers, $runtime);
    }

    /**
     * Queries the migration partitions, data volume, and node progress for each data source of the current user in the current region by using paging.
     *
     * @param request - GetProgressRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetProgressResponse
     *
     * @param GetProgressRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return GetProgressResponse
     */
    public function getProgressWithOptions($request, $headers, $runtime)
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
            'action' => 'GetProgress',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/observation/progress',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetProgressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the migration partitions, data volume, and node progress for each data source of the current user in the current region by using paging.
     *
     * @param request - GetProgressRequest
     *
     * @returns GetProgressResponse
     *
     * @param GetProgressRequest $request
     *
     * @return GetProgressResponse
     */
    public function getProgress($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getProgressWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the basic information of a MaxCompute project.
     *
     * @param request - GetProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetProjectResponse
     *
     * @param string            $projectName
     * @param GetProjectRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return GetProjectResponse
     */
    public function getProjectWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->verbose) {
            @$query['verbose'] = $request->verbose;
        }

        if (null !== $request->withQuotaProductType) {
            @$query['withQuotaProductType'] = $request->withQuotaProductType;
        }

        if (null !== $request->withStorageTierInfo) {
            @$query['withStorageTierInfo'] = $request->withStorageTierInfo;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the basic information of a MaxCompute project.
     *
     * @param request - GetProjectRequest
     *
     * @returns GetProjectResponse
     *
     * @param string            $projectName
     * @param GetProjectRequest $request
     *
     * @return GetProjectResponse
     */
    public function getProject($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getProjectWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Queries the information of a specified first-level quota group. Note: This API operation will be retired on July 31, 2024. The QueryQuota API operation will be provided as a replacement, with identical request parameters, response elements, and features.
     *
     * @param request - GetQuotaRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetQuotaResponse
     *
     * @param string          $nickname
     * @param GetQuotaRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return GetQuotaResponse
     */
    public function getQuotaWithOptions($nickname, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->akProven) {
            @$query['AkProven'] = $request->akProven;
        }

        if (null !== $request->mock) {
            @$query['mock'] = $request->mock;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetQuota',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information of a specified first-level quota group. Note: This API operation will be retired on July 31, 2024. The QueryQuota API operation will be provided as a replacement, with identical request parameters, response elements, and features.
     *
     * @param request - GetQuotaRequest
     *
     * @returns GetQuotaResponse
     *
     * @param string          $nickname
     * @param GetQuotaRequest $request
     *
     * @return GetQuotaResponse
     */
    public function getQuota($nickname, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getQuotaWithOptions($nickname, $request, $headers, $runtime);
    }

    /**
     * Retrieves quota plan information.
     *
     * @param request - GetQuotaPlanRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetQuotaPlanResponse
     *
     * @param string              $nickname
     * @param string              $planName
     * @param GetQuotaPlanRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetQuotaPlanResponse
     */
    public function getQuotaPlanWithOptions($nickname, $planName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetQuotaPlan',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/plans/' . Url::percentEncode($planName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetQuotaPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves quota plan information.
     *
     * @param request - GetQuotaPlanRequest
     *
     * @returns GetQuotaPlanResponse
     *
     * @param string              $nickname
     * @param string              $planName
     * @param GetQuotaPlanRequest $request
     *
     * @return GetQuotaPlanResponse
     */
    public function getQuotaPlan($nickname, $planName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getQuotaPlanWithOptions($nickname, $planName, $request, $headers, $runtime);
    }

    /**
     * Queries the routing rule configurations under a specified sub-quota, including matching conditions, routing modes, and additional settings.
     *
     * @param request - GetQuotaRoutingRuleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetQuotaRoutingRuleResponse
     *
     * @param string                     $ruleName
     * @param GetQuotaRoutingRuleRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetQuotaRoutingRuleResponse
     */
    public function getQuotaRoutingRuleWithOptions($ruleName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pathType) {
            @$query['pathType'] = $request->pathType;
        }

        if (null !== $request->quotaPath) {
            @$query['quotaPath'] = $request->quotaPath;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetQuotaRoutingRule',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotaRoutingRules/' . Url::percentEncode($ruleName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetQuotaRoutingRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the routing rule configurations under a specified sub-quota, including matching conditions, routing modes, and additional settings.
     *
     * @param request - GetQuotaRoutingRuleRequest
     *
     * @returns GetQuotaRoutingRuleResponse
     *
     * @param string                     $ruleName
     * @param GetQuotaRoutingRuleRequest $request
     *
     * @return GetQuotaRoutingRuleResponse
     */
    public function getQuotaRoutingRule($ruleName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getQuotaRoutingRuleWithOptions($ruleName, $request, $headers, $runtime);
    }

    /**
     * Obtains the scheduling plan for a quota plan.
     *
     * @param request - GetQuotaScheduleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetQuotaScheduleResponse
     *
     * @param string                  $nickname
     * @param GetQuotaScheduleRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetQuotaScheduleResponse
     */
    public function getQuotaScheduleWithOptions($nickname, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->displayTimezone) {
            @$query['displayTimezone'] = $request->displayTimezone;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetQuotaSchedule',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/schedule',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetQuotaScheduleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains the scheduling plan for a quota plan.
     *
     * @param request - GetQuotaScheduleRequest
     *
     * @returns GetQuotaScheduleResponse
     *
     * @param string                  $nickname
     * @param GetQuotaScheduleRequest $request
     *
     * @return GetQuotaScheduleResponse
     */
    public function getQuotaSchedule($nickname, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getQuotaScheduleWithOptions($nickname, $request, $headers, $runtime);
    }

    /**
     * Queries quota resource consumption information.
     *
     * @param tmpReq - GetQuotaUsageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetQuotaUsageResponse
     *
     * @param string               $nickname
     * @param GetQuotaUsageRequest $tmpReq
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetQuotaUsageResponse
     */
    public function getQuotaUsageWithOptions($nickname, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GetQuotaUsageShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->plotTypes) {
            $request->plotTypesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->plotTypes, 'plotTypes', 'simple');
        }

        if (null !== $tmpReq->yAxisTypes) {
            $request->yAxisTypesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->yAxisTypes, 'yAxisTypes', 'simple');
        }

        $query = [];
        if (null !== $request->aggMethod) {
            @$query['aggMethod'] = $request->aggMethod;
        }

        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->plotTypesShrink) {
            @$query['plotTypes'] = $request->plotTypesShrink;
        }

        if (null !== $request->productId) {
            @$query['productId'] = $request->productId;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->subQuotaNickname) {
            @$query['subQuotaNickname'] = $request->subQuotaNickname;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        if (null !== $request->yAxisTypesShrink) {
            @$query['yAxisTypes'] = $request->yAxisTypesShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetQuotaUsage',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/usage',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetQuotaUsageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries quota resource consumption information.
     *
     * @param request - GetQuotaUsageRequest
     *
     * @returns GetQuotaUsageResponse
     *
     * @param string               $nickname
     * @param GetQuotaUsageRequest $request
     *
     * @return GetQuotaUsageResponse
     */
    public function getQuotaUsage($nickname, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getQuotaUsageWithOptions($nickname, $request, $headers, $runtime);
    }

    /**
     * Queries the metadata of a MaxCompute resource based on the project, schema, and resource name, including the resource type, size, and owner.
     *
     * @param request - GetResourceInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetResourceInfoResponse
     *
     * @param string                 $projectName
     * @param string                 $resourceName
     * @param GetResourceInfoRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetResourceInfoResponse
     */
    public function getResourceInfoWithOptions($projectName, $resourceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->schemaName) {
            @$query['schemaName'] = $request->schemaName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetResourceInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/resources/' . Url::percentEncode($resourceName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetResourceInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the metadata of a MaxCompute resource based on the project, schema, and resource name, including the resource type, size, and owner.
     *
     * @param request - GetResourceInfoRequest
     *
     * @returns GetResourceInfoResponse
     *
     * @param string                 $projectName
     * @param string                 $resourceName
     * @param GetResourceInfoRequest $request
     *
     * @return GetResourceInfoResponse
     */
    public function getResourceInfo($projectName, $resourceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getResourceInfoWithOptions($projectName, $resourceName, $request, $headers, $runtime);
    }

    /**
     * Obtains the ACL-based permissions that is granted to a project-level role.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRoleAclResponse
     *
     * @param string         $projectName
     * @param string         $roleName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetRoleAclResponse
     */
    public function getRoleAclWithOptions($projectName, $roleName, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetRoleAcl',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/roles/' . Url::percentEncode($roleName) . '/roleAcl',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRoleAclResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains the ACL-based permissions that is granted to a project-level role.
     *
     * @returns GetRoleAclResponse
     *
     * @param string $projectName
     * @param string $roleName
     *
     * @return GetRoleAclResponse
     */
    public function getRoleAcl($projectName, $roleName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRoleAclWithOptions($projectName, $roleName, $headers, $runtime);
    }

    /**
     * Obtains ACL-based permissions on an object that are granted to a project-level role.
     *
     * @param request - GetRoleAclOnObjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRoleAclOnObjectResponse
     *
     * @param string                    $projectName
     * @param string                    $roleName
     * @param GetRoleAclOnObjectRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetRoleAclOnObjectResponse
     */
    public function getRoleAclOnObjectWithOptions($projectName, $roleName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->objectName) {
            @$query['objectName'] = $request->objectName;
        }

        if (null !== $request->objectType) {
            @$query['objectType'] = $request->objectType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetRoleAclOnObject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/roles/' . Url::percentEncode($roleName) . '/acl',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRoleAclOnObjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains ACL-based permissions on an object that are granted to a project-level role.
     *
     * @param request - GetRoleAclOnObjectRequest
     *
     * @returns GetRoleAclOnObjectResponse
     *
     * @param string                    $projectName
     * @param string                    $roleName
     * @param GetRoleAclOnObjectRequest $request
     *
     * @return GetRoleAclOnObjectResponse
     */
    public function getRoleAclOnObject($projectName, $roleName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRoleAclOnObjectWithOptions($projectName, $roleName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the policy authorization content of a project-level role.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRolePolicyResponse
     *
     * @param string         $projectName
     * @param string         $roleName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetRolePolicyResponse
     */
    public function getRolePolicyWithOptions($projectName, $roleName, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetRolePolicy',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/roles/' . Url::percentEncode($roleName) . '/policy',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRolePolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the policy authorization content of a project-level role.
     *
     * @returns GetRolePolicyResponse
     *
     * @param string $projectName
     * @param string $roleName
     *
     * @return GetRolePolicyResponse
     */
    public function getRolePolicy($projectName, $roleName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRolePolicyWithOptions($projectName, $roleName, $headers, $runtime);
    }

    /**
     * Queries the runtime data of all running jobs within a specified time range.
     *
     * @param tmpReq - GetRunningJobsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRunningJobsResponse
     *
     * @param GetRunningJobsRequest $tmpReq
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetRunningJobsResponse
     */
    public function getRunningJobsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GetRunningJobsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->jobOwnerList) {
            $request->jobOwnerListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->jobOwnerList, 'jobOwnerList', 'simple');
        }

        if (null !== $tmpReq->quotaNicknameList) {
            $request->quotaNicknameListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->quotaNicknameList, 'quotaNicknameList', 'simple');
        }

        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->jobOwnerListShrink) {
            @$query['jobOwnerList'] = $request->jobOwnerListShrink;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->quotaNicknameListShrink) {
            @$query['quotaNicknameList'] = $request->quotaNicknameListShrink;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetRunningJobs',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/runningJobs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRunningJobsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the runtime data of all running jobs within a specified time range.
     *
     * @param request - GetRunningJobsRequest
     *
     * @returns GetRunningJobsResponse
     *
     * @param GetRunningJobsRequest $request
     *
     * @return GetRunningJobsResponse
     */
    public function getRunningJobs($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRunningJobsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the diagnostic results of a SQL job. You can query by using the real-time diagnostic task ID, or by specifying both the project name and the job instance ID.
     *
     * @param request - GetSQLJobDiagnosisRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSQLJobDiagnosisResponse
     *
     * @param GetSQLJobDiagnosisRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetSQLJobDiagnosisResponse
     */
    public function getSQLJobDiagnosisWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['instanceId'] = $request->instanceId;
        }

        if (null !== $request->jobInsightId) {
            @$query['jobInsightId'] = $request->jobInsightId;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSQLJobDiagnosis',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobinsight/sql',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSQLJobDiagnosisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the diagnostic results of a SQL job. You can query by using the real-time diagnostic task ID, or by specifying both the project name and the job instance ID.
     *
     * @param request - GetSQLJobDiagnosisRequest
     *
     * @returns GetSQLJobDiagnosisResponse
     *
     * @param GetSQLJobDiagnosisRequest $request
     *
     * @return GetSQLJobDiagnosisResponse
     */
    public function getSQLJobDiagnosis($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSQLJobDiagnosisWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the creation status by using the ticket ID returned by CreateSparkSession. After the creation is complete, the response includes the Spark session ID and returns the associated Livy server and Spark session information.
     *
     * @remarks
     * Make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)
     * <props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for Data Transmission Service before you call this API operation.
     *
     * @param request - GetSparkSessionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSparkSessionResponse
     *
     * @param string                 $ticketId
     * @param GetSparkSessionRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetSparkSessionResponse
     */
    public function getSparkSessionWithOptions($ticketId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetSparkSession',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/livyserver/sparksessions/' . Url::percentEncode($ticketId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSparkSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the creation status by using the ticket ID returned by CreateSparkSession. After the creation is complete, the response includes the Spark session ID and returns the associated Livy server and Spark session information.
     *
     * @remarks
     * Make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)
     * <props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for Data Transmission Service before you call this API operation.
     *
     * @param request - GetSparkSessionRequest
     *
     * @returns GetSparkSessionResponse
     *
     * @param string                 $ticketId
     * @param GetSparkSessionRequest $request
     *
     * @return GetSparkSessionResponse
     */
    public function getSparkSession($ticketId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSparkSessionWithOptions($ticketId, $request, $headers, $runtime);
    }

    /**
     * Queries the statistics on the data volume of completed migration tasks for each data source in the current region by day or hour.
     *
     * @param request - GetSpeedRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSpeedResponse
     *
     * @param GetSpeedRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return GetSpeedResponse
     */
    public function getSpeedWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->end) {
            @$query['end'] = $request->end;
        }

        if (null !== $request->interval) {
            @$query['interval'] = $request->interval;
        }

        if (null !== $request->start) {
            @$query['start'] = $request->start;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSpeed',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/observation/speed',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSpeedResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the statistics on the data volume of completed migration tasks for each data source in the current region by day or hour.
     *
     * @param request - GetSpeedRequest
     *
     * @returns GetSpeedResponse
     *
     * @param GetSpeedRequest $request
     *
     * @return GetSpeedResponse
     */
    public function getSpeed($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSpeedWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the total storage information.
     *
     * @param request - GetStorageAmountSummaryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetStorageAmountSummaryResponse
     *
     * @param GetStorageAmountSummaryRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return GetStorageAmountSummaryResponse
     */
    public function getStorageAmountSummaryWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetStorageAmountSummary',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/analysis/storage/amount',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetStorageAmountSummaryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the total storage information.
     *
     * @param request - GetStorageAmountSummaryRequest
     *
     * @returns GetStorageAmountSummaryResponse
     *
     * @param GetStorageAmountSummaryRequest $request
     *
     * @return GetStorageAmountSummaryResponse
     */
    public function getStorageAmountSummary($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getStorageAmountSummaryWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves storage usage information.
     *
     * @param request - GetStorageSizeSummaryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetStorageSizeSummaryResponse
     *
     * @param GetStorageSizeSummaryRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return GetStorageSizeSummaryResponse
     */
    public function getStorageSizeSummaryWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetStorageSizeSummary',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/analysis/storage/size',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetStorageSizeSummaryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves storage usage information.
     *
     * @param request - GetStorageSizeSummaryRequest
     *
     * @returns GetStorageSizeSummaryResponse
     *
     * @param GetStorageSizeSummaryRequest $request
     *
     * @return GetStorageSizeSummaryResponse
     */
    public function getStorageSizeSummary($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getStorageSizeSummaryWithOptions($request, $headers, $runtime);
    }

    /**
     * Uses paging to perform a paged query on tiered storage suggestions for the current tenant by project, and compares the current billing of each project with the estimated billing after implementing the suggestions.
     *
     * @param request - GetStorageSuggestionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetStorageSuggestionResponse
     *
     * @param GetStorageSuggestionRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return GetStorageSuggestionResponse
     */
    public function getStorageSuggestionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ascOrder) {
            @$query['ascOrder'] = $request->ascOrder;
        }

        if (null !== $request->orderColumn) {
            @$query['orderColumn'] = $request->orderColumn;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->projectPrefix) {
            @$query['projectPrefix'] = $request->projectPrefix;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetStorageSuggestion',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/analysis/storage/cost/info',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetStorageSuggestionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uses paging to perform a paged query on tiered storage suggestions for the current tenant by project, and compares the current billing of each project with the estimated billing after implementing the suggestions.
     *
     * @param request - GetStorageSuggestionRequest
     *
     * @returns GetStorageSuggestionResponse
     *
     * @param GetStorageSuggestionRequest $request
     *
     * @return GetStorageSuggestionResponse
     */
    public function getStorageSuggestion($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getStorageSuggestionWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries storage optimization suggestions for tables or partitions in a specified project. You can filter the results by storage type and paginate the response.
     *
     * @param request - GetStorageSuggestionByProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetStorageSuggestionByProjectResponse
     *
     * @param string                               $project
     * @param GetStorageSuggestionByProjectRequest $request
     * @param string[]                             $headers
     * @param RuntimeOptions                       $runtime
     *
     * @return GetStorageSuggestionByProjectResponse
     */
    public function getStorageSuggestionByProjectWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ascOrder) {
            @$query['ascOrder'] = $request->ascOrder;
        }

        if (null !== $request->orderColumn) {
            @$query['orderColumn'] = $request->orderColumn;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->partition) {
            @$query['partition'] = $request->partition;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        if (null !== $request->suggestType) {
            @$query['suggestType'] = $request->suggestType;
        }

        if (null !== $request->table) {
            @$query['table'] = $request->table;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetStorageSuggestionByProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/analysis/storage/cost/' . Url::percentEncode($project) . '/info',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetStorageSuggestionByProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries storage optimization suggestions for tables or partitions in a specified project. You can filter the results by storage type and paginate the response.
     *
     * @param request - GetStorageSuggestionByProjectRequest
     *
     * @returns GetStorageSuggestionByProjectResponse
     *
     * @param string                               $project
     * @param GetStorageSuggestionByProjectRequest $request
     *
     * @return GetStorageSuggestionByProjectResponse
     */
    public function getStorageSuggestionByProject($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getStorageSuggestionByProjectWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Exports tiered storage suggestions that meet the specified conditions within a project. If both thresholds are set to -1, platform suggestions are exported. Otherwise, the estimated results of the custom plan are exported. The file is generated asynchronously.
     *
     * @param request - GetStorageSuggestionDownloadUrlRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetStorageSuggestionDownloadUrlResponse
     *
     * @param string                                 $project
     * @param GetStorageSuggestionDownloadUrlRequest $request
     * @param string[]                               $headers
     * @param RuntimeOptions                         $runtime
     *
     * @return GetStorageSuggestionDownloadUrlResponse
     */
    public function getStorageSuggestionDownloadUrlWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ascOrder) {
            @$query['ascOrder'] = $request->ascOrder;
        }

        if (null !== $request->dayToLongTerm) {
            @$query['dayToLongTerm'] = $request->dayToLongTerm;
        }

        if (null !== $request->dayToLowFrequency) {
            @$query['dayToLowFrequency'] = $request->dayToLowFrequency;
        }

        if (null !== $request->orderColumn) {
            @$query['orderColumn'] = $request->orderColumn;
        }

        if (null !== $request->partition) {
            @$query['partition'] = $request->partition;
        }

        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        if (null !== $request->suggestType) {
            @$query['suggestType'] = $request->suggestType;
        }

        if (null !== $request->table) {
            @$query['table'] = $request->table;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        if (null !== $request->useVpcEndpoint) {
            @$query['useVpcEndpoint'] = $request->useVpcEndpoint;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetStorageSuggestionDownloadUrl',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/analysis/storage/cost/' . Url::percentEncode($project) . '/downloadUrl',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetStorageSuggestionDownloadUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Exports tiered storage suggestions that meet the specified conditions within a project. If both thresholds are set to -1, platform suggestions are exported. Otherwise, the estimated results of the custom plan are exported. The file is generated asynchronously.
     *
     * @param request - GetStorageSuggestionDownloadUrlRequest
     *
     * @returns GetStorageSuggestionDownloadUrlResponse
     *
     * @param string                                 $project
     * @param GetStorageSuggestionDownloadUrlRequest $request
     *
     * @return GetStorageSuggestionDownloadUrlResponse
     */
    public function getStorageSuggestionDownloadUrl($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getStorageSuggestionDownloadUrlWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Estimates the cost changes of tables and partitions in a project based on custom infrequent access and long-term storage thresholds. The first query may trigger a calculation.
     *
     * @param request - GetStorageSuggestionEstimateInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetStorageSuggestionEstimateInfoResponse
     *
     * @param string                                  $project
     * @param GetStorageSuggestionEstimateInfoRequest $request
     * @param string[]                                $headers
     * @param RuntimeOptions                          $runtime
     *
     * @return GetStorageSuggestionEstimateInfoResponse
     */
    public function getStorageSuggestionEstimateInfoWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ascOrder) {
            @$query['ascOrder'] = $request->ascOrder;
        }

        if (null !== $request->dayToLongTerm) {
            @$query['dayToLongTerm'] = $request->dayToLongTerm;
        }

        if (null !== $request->dayToLowFrequency) {
            @$query['dayToLowFrequency'] = $request->dayToLowFrequency;
        }

        if (null !== $request->orderColumn) {
            @$query['orderColumn'] = $request->orderColumn;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->partition) {
            @$query['partition'] = $request->partition;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        if (null !== $request->suggestType) {
            @$query['suggestType'] = $request->suggestType;
        }

        if (null !== $request->table) {
            @$query['table'] = $request->table;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetStorageSuggestionEstimateInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/analysis/storage/cost/' . Url::percentEncode($project) . '/estimateInfo',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetStorageSuggestionEstimateInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Estimates the cost changes of tables and partitions in a project based on custom infrequent access and long-term storage thresholds. The first query may trigger a calculation.
     *
     * @param request - GetStorageSuggestionEstimateInfoRequest
     *
     * @returns GetStorageSuggestionEstimateInfoResponse
     *
     * @param string                                  $project
     * @param GetStorageSuggestionEstimateInfoRequest $request
     *
     * @return GetStorageSuggestionEstimateInfoResponse
     */
    public function getStorageSuggestionEstimateInfo($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getStorageSuggestionEstimateInfoWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Estimates the storage and access costs of a project based on custom thresholds for infrequent access and long-term storage. The first query may trigger computation.
     *
     * @param request - GetStorageSuggestionEstimateSummaryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetStorageSuggestionEstimateSummaryResponse
     *
     * @param string                                     $project
     * @param GetStorageSuggestionEstimateSummaryRequest $request
     * @param string[]                                   $headers
     * @param RuntimeOptions                             $runtime
     *
     * @return GetStorageSuggestionEstimateSummaryResponse
     */
    public function getStorageSuggestionEstimateSummaryWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dayToLongTerm) {
            @$query['dayToLongTerm'] = $request->dayToLongTerm;
        }

        if (null !== $request->dayToLowFrequency) {
            @$query['dayToLowFrequency'] = $request->dayToLowFrequency;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetStorageSuggestionEstimateSummary',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/analysis/storage/cost/' . Url::percentEncode($project) . '/estimateSummary',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetStorageSuggestionEstimateSummaryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Estimates the storage and access costs of a project based on custom thresholds for infrequent access and long-term storage. The first query may trigger computation.
     *
     * @param request - GetStorageSuggestionEstimateSummaryRequest
     *
     * @returns GetStorageSuggestionEstimateSummaryResponse
     *
     * @param string                                     $project
     * @param GetStorageSuggestionEstimateSummaryRequest $request
     *
     * @return GetStorageSuggestionEstimateSummaryResponse
     */
    public function getStorageSuggestionEstimateSummary($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getStorageSuggestionEstimateSummaryWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Queries the tiered storage recommendation summary for the current tenant in a specified region, including the storage volume and costs for each storage type and the overall total.
     *
     * @param request - GetStorageSuggestionSummaryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetStorageSuggestionSummaryResponse
     *
     * @param GetStorageSuggestionSummaryRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return GetStorageSuggestionSummaryResponse
     */
    public function getStorageSuggestionSummaryWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetStorageSuggestionSummary',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/analysis/storage/cost/summary',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetStorageSuggestionSummaryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the tiered storage recommendation summary for the current tenant in a specified region, including the storage volume and costs for each storage type and the overall total.
     *
     * @param request - GetStorageSuggestionSummaryRequest
     *
     * @returns GetStorageSuggestionSummaryResponse
     *
     * @param GetStorageSuggestionSummaryRequest $request
     *
     * @return GetStorageSuggestionSummaryResponse
     */
    public function getStorageSuggestionSummary($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getStorageSuggestionSummaryWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the tiered storage suggestion summary for a specified project and compares the current storage volume and costs with the estimated results of the suggested plan.
     *
     * @param request - GetStorageSuggestionSummaryByProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetStorageSuggestionSummaryByProjectResponse
     *
     * @param string                                      $project
     * @param GetStorageSuggestionSummaryByProjectRequest $request
     * @param string[]                                    $headers
     * @param RuntimeOptions                              $runtime
     *
     * @return GetStorageSuggestionSummaryByProjectResponse
     */
    public function getStorageSuggestionSummaryByProjectWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetStorageSuggestionSummaryByProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/analysis/storage/cost/' . Url::percentEncode($project) . '/summary',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetStorageSuggestionSummaryByProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the tiered storage suggestion summary for a specified project and compares the current storage volume and costs with the estimated results of the suggested plan.
     *
     * @param request - GetStorageSuggestionSummaryByProjectRequest
     *
     * @returns GetStorageSuggestionSummaryByProjectResponse
     *
     * @param string                                      $project
     * @param GetStorageSuggestionSummaryByProjectRequest $request
     *
     * @return GetStorageSuggestionSummaryByProjectResponse
     */
    public function getStorageSuggestionSummaryByProject($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getStorageSuggestionSummaryByProjectWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Retrieves the year-over-year changes in storage trends.
     *
     * @param tmpReq - GetStorageSummaryComparedRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetStorageSummaryComparedResponse
     *
     * @param string                           $type
     * @param GetStorageSummaryComparedRequest $tmpReq
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return GetStorageSummaryComparedResponse
     */
    public function getStorageSummaryComparedWithOptions($type, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GetStorageSummaryComparedShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->projects) {
            $request->projectsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->projects, 'projects', 'simple');
        }

        $query = [];
        if (null !== $request->beginDate) {
            @$query['beginDate'] = $request->beginDate;
        }

        if (null !== $request->endDate) {
            @$query['endDate'] = $request->endDate;
        }

        if (null !== $request->projectsShrink) {
            @$query['projects'] = $request->projectsShrink;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetStorageSummaryCompared',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/analysis/storage/' . Url::percentEncode($type) . '/compared',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetStorageSummaryComparedResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the year-over-year changes in storage trends.
     *
     * @param request - GetStorageSummaryComparedRequest
     *
     * @returns GetStorageSummaryComparedResponse
     *
     * @param string                           $type
     * @param GetStorageSummaryComparedRequest $request
     *
     * @return GetStorageSummaryComparedResponse
     */
    public function getStorageSummaryCompared($type, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getStorageSummaryComparedWithOptions($type, $request, $headers, $runtime);
    }

    /**
     * Queries the sub-statuses of a specified job instance to help you understand the execution process of the instance.
     *
     * @param tmpReq - GetSubStatusHistoryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSubStatusHistoryResponse
     *
     * @param string                     $project
     * @param string                     $instance
     * @param GetSubStatusHistoryRequest $tmpReq
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetSubStatusHistoryResponse
     */
    public function getSubStatusHistoryWithOptions($project, $instance, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GetSubStatusHistoryShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->extendParams) {
            $request->extendParamsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->extendParams, 'extendParams', 'json');
        }

        if (null !== $tmpReq->subkeys) {
            $request->subkeysShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->subkeys, 'subkeys', 'json');
        }

        $query = [];
        if (null !== $request->accessId) {
            @$query['accessId'] = $request->accessId;
        }

        if (null !== $request->accessKey) {
            @$query['accessKey'] = $request->accessKey;
        }

        if (null !== $request->authType) {
            @$query['authType'] = $request->authType;
        }

        if (null !== $request->extendParamsShrink) {
            @$query['extendParams'] = $request->extendParamsShrink;
        }

        if (null !== $request->h) {
            @$query['h'] = $request->h;
        }

        if (null !== $request->instanceId) {
            @$query['instanceId'] = $request->instanceId;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->subkeysShrink) {
            @$query['subkeys'] = $request->subkeysShrink;
        }

        if (null !== $request->token) {
            @$query['token'] = $request->token;
        }

        if (null !== $request->yunKp) {
            @$query['yunKp'] = $request->yunKp;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSubStatusHistory',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/inner/logview/project/' . Url::percentEncode($project) . '/instance/' . Url::percentEncode($instance) . '/subStatusHistory',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSubStatusHistoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the sub-statuses of a specified job instance to help you understand the execution process of the instance.
     *
     * @param request - GetSubStatusHistoryRequest
     *
     * @returns GetSubStatusHistoryResponse
     *
     * @param string                     $project
     * @param string                     $instance
     * @param GetSubStatusHistoryRequest $request
     *
     * @return GetSubStatusHistoryResponse
     */
    public function getSubStatusHistory($project, $instance, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSubStatusHistoryWithOptions($project, $instance, $request, $headers, $runtime);
    }

    /**
     * Retrieves information about MaxCompute internal tables, views, external tables, clustered tables, or transactional tables.
     *
     * @param request - GetTableInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTableInfoResponse
     *
     * @param string              $projectName
     * @param string              $tableName
     * @param GetTableInfoRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetTableInfoResponse
     */
    public function getTableInfoWithOptions($projectName, $tableName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->schemaName) {
            @$query['schemaName'] = $request->schemaName;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTableInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/tables/' . Url::percentEncode($tableName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTableInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves information about MaxCompute internal tables, views, external tables, clustered tables, or transactional tables.
     *
     * @param request - GetTableInfoRequest
     *
     * @returns GetTableInfoResponse
     *
     * @param string              $projectName
     * @param string              $tableName
     * @param GetTableInfoRequest $request
     *
     * @return GetTableInfoResponse
     */
    public function getTableInfo($projectName, $tableName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTableInfoWithOptions($projectName, $tableName, $request, $headers, $runtime);
    }

    /**
     * Queries the task type of a specified job instance. For MaxFrame tasks, the return value consists of the task type, an underscore, and the execution command.
     *
     * @param tmpReq - GetTaskTypeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTaskTypeResponse
     *
     * @param string             $project
     * @param string             $instance
     * @param GetTaskTypeRequest $tmpReq
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return GetTaskTypeResponse
     */
    public function getTaskTypeWithOptions($project, $instance, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GetTaskTypeShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->extendParams) {
            $request->extendParamsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->extendParams, 'extendParams', 'json');
        }

        if (null !== $tmpReq->subkeys) {
            $request->subkeysShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->subkeys, 'subkeys', 'json');
        }

        $query = [];
        if (null !== $request->accessId) {
            @$query['accessId'] = $request->accessId;
        }

        if (null !== $request->accessKey) {
            @$query['accessKey'] = $request->accessKey;
        }

        if (null !== $request->authType) {
            @$query['authType'] = $request->authType;
        }

        if (null !== $request->extendParamsShrink) {
            @$query['extendParams'] = $request->extendParamsShrink;
        }

        if (null !== $request->h) {
            @$query['h'] = $request->h;
        }

        if (null !== $request->instanceId) {
            @$query['instanceId'] = $request->instanceId;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->subkeysShrink) {
            @$query['subkeys'] = $request->subkeysShrink;
        }

        if (null !== $request->token) {
            @$query['token'] = $request->token;
        }

        if (null !== $request->yunKp) {
            @$query['yunKp'] = $request->yunKp;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTaskType',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/inner/logview/project/' . Url::percentEncode($project) . '/instance/' . Url::percentEncode($instance) . '/taskType',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTaskTypeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the task type of a specified job instance. For MaxFrame tasks, the return value consists of the task type, an underscore, and the execution command.
     *
     * @param request - GetTaskTypeRequest
     *
     * @returns GetTaskTypeResponse
     *
     * @param string             $project
     * @param string             $instance
     * @param GetTaskTypeRequest $request
     *
     * @return GetTaskTypeResponse
     */
    public function getTaskType($project, $instance, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTaskTypeWithOptions($project, $instance, $request, $headers, $runtime);
    }

    /**
     * Queries the MaxCompute tenant ID and the settings for a specified region.
     *
     * @param request - GetTenantRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTenantResponse
     *
     * @param GetTenantRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetTenantResponse
     */
    public function getTenantWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTenant',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTenantResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the MaxCompute tenant ID and the settings for a specified region.
     *
     * @param request - GetTenantRequest
     *
     * @returns GetTenantResponse
     *
     * @param GetTenantRequest $request
     *
     * @return GetTenantResponse
     */
    public function getTenant($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTenantWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the policy of a specified tenant role. Returns an empty policy document if no policy is set.
     *
     * @param request - GetTenantRolePolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTenantRolePolicyResponse
     *
     * @param string                     $roleName
     * @param GetTenantRolePolicyRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetTenantRolePolicyResponse
     */
    public function getTenantRolePolicyWithOptions($roleName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTenantRolePolicy',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/roles/' . Url::percentEncode($roleName) . '/policy',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTenantRolePolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the policy of a specified tenant role. Returns an empty policy document if no policy is set.
     *
     * @param request - GetTenantRolePolicyRequest
     *
     * @returns GetTenantRolePolicyResponse
     *
     * @param string                     $roleName
     * @param GetTenantRolePolicyRequest $request
     *
     * @return GetTenantRolePolicyResponse
     */
    public function getTenantRolePolicy($roleName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTenantRolePolicyWithOptions($roleName, $request, $headers, $runtime);
    }

    /**
     * Queries the setting switches for a specified MaxCompute tenant and region.
     *
     * @param request - GetTenantSettingRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTenantSettingResponse
     *
     * @param GetTenantSettingRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetTenantSettingResponse
     */
    public function getTenantSettingWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTenantSetting',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/settings',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTenantSettingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the setting switches for a specified MaxCompute tenant and region.
     *
     * @param request - GetTenantSettingRequest
     *
     * @returns GetTenantSettingResponse
     *
     * @param GetTenantSettingRequest $request
     *
     * @return GetTenantSettingResponse
     */
    public function getTenantSetting($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTenantSettingWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries a user in the current tenant by account ID and returns the account information and associated tenant roles.
     *
     * @param request - GetTenantUserRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTenantUserResponse
     *
     * @param GetTenantUserRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetTenantUserResponse
     */
    public function getTenantUserWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accountId) {
            @$query['accountId'] = $request->accountId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetTenantUser',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/user',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTenantUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a user in the current tenant by account ID and returns the account information and associated tenant roles.
     *
     * @param request - GetTenantUserRequest
     *
     * @returns GetTenantUserResponse
     *
     * @param GetTenantUserRequest $request
     *
     * @return GetTenantUserResponse
     */
    public function getTenantUser($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTenantUserWithOptions($request, $headers, $runtime);
    }

    /**
     * Obtains the trusted projects of the current project.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTrustedProjectsResponse
     *
     * @param string         $projectName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetTrustedProjectsResponse
     */
    public function getTrustedProjectsWithOptions($projectName, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetTrustedProjects',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/trustedProjects',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetTrustedProjectsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains the trusted projects of the current project.
     *
     * @returns GetTrustedProjectsResponse
     *
     * @param string $projectName
     *
     * @return GetTrustedProjectsResponse
     */
    public function getTrustedProjects($projectName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getTrustedProjectsWithOptions($projectName, $headers, $runtime);
    }

    /**
     * Queries the name and security level of a single project member based on the project name and user ID.
     *
     * @param request - GetUserInfoByProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserInfoByProjectResponse
     *
     * @param string                      $projectName
     * @param string                      $userId
     * @param GetUserInfoByProjectRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return GetUserInfoByProjectResponse
     */
    public function getUserInfoByProjectWithOptions($projectName, $userId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetUserInfoByProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/usersInfo/' . Url::percentEncode($userId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetUserInfoByProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the name and security level of a single project member based on the project name and user ID.
     *
     * @param request - GetUserInfoByProjectRequest
     *
     * @returns GetUserInfoByProjectResponse
     *
     * @param string                      $projectName
     * @param string                      $userId
     * @param GetUserInfoByProjectRequest $request
     *
     * @return GetUserInfoByProjectResponse
     */
    public function getUserInfoByProject($projectName, $userId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getUserInfoByProjectWithOptions($projectName, $userId, $request, $headers, $runtime);
    }

    /**
     * Stops multiple specified MaxCompute job instances in batches. Each item requires both the instance ID and the project name. Multiple instances in a single request are processed independently. If one item fails, other instances may have already been stopped.
     *
     * @remarks
     * ## Error codes and troubleshooting
     * ### `ILLEGAL_ARGUMENT` (HTTP 400)
     * **Cause**: The `instanceId` in the request did not pass the MaxQA job validation.
     * **Solution**: If you receive `invalid MaxQA job`, use `ListJobInfos` to verify the `instanceId` and job status. Confirm that the job to be stopped is the target job and is still running before you retry.
     *
     * @param request - KillJobsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns KillJobsResponse
     *
     * @param KillJobsRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return KillJobsResponse
     */
    public function killJobsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'KillJobs',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/kill',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return KillJobsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops multiple specified MaxCompute job instances in batches. Each item requires both the instance ID and the project name. Multiple instances in a single request are processed independently. If one item fails, other instances may have already been stopped.
     *
     * @remarks
     * ## Error codes and troubleshooting
     * ### `ILLEGAL_ARGUMENT` (HTTP 400)
     * **Cause**: The `instanceId` in the request did not pass the MaxQA job validation.
     * **Solution**: If you receive `invalid MaxQA job`, use `ListJobInfos` to verify the `instanceId` and job status. Confirm that the job to be stopped is the target job and is still running before you retry.
     *
     * @param request - KillJobsRequest
     *
     * @returns KillJobsResponse
     *
     * @param KillJobsRequest $request
     *
     * @return KillJobsResponse
     */
    public function killJobs($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->killJobsWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists the names and types of roles under a specified MaxCompute tenant. You can query role policies by calling GetTenantRolePolicy.
     *
     * @param request - ListAllTenantRolesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAllTenantRolesResponse
     *
     * @param ListAllTenantRolesRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListAllTenantRolesResponse
     */
    public function listAllTenantRolesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAllTenantRoles',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/roles',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAllTenantRolesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the names and types of roles under a specified MaxCompute tenant. You can query role policies by calling GetTenantRolePolicy.
     *
     * @param request - ListAllTenantRolesRequest
     *
     * @returns ListAllTenantRolesResponse
     *
     * @param ListAllTenantRolesRequest $request
     *
     * @return ListAllTenantRolesResponse
     */
    public function listAllTenantRoles($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAllTenantRolesWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paging query to retrieve the list of analysis artifacts for the current account. Supports filtering by session and artifact type.
     *
     * @param request - ListArtifactsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListArtifactsResponse
     *
     * @param ListArtifactsRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListArtifactsResponse
     */
    public function listArtifactsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->archived) {
            @$query['archived'] = $request->archived;
        }

        if (null !== $request->conversationId) {
            @$query['conversationId'] = $request->conversationId;
        }

        if (null !== $request->managedOnly) {
            @$query['managedOnly'] = $request->managedOnly;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->reportPath) {
            @$query['reportPath'] = $request->reportPath;
        }

        if (null !== $request->search) {
            @$query['search'] = $request->search;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListArtifacts',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/ai/artifacts',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListArtifactsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query to retrieve the list of analysis artifacts for the current account. Supports filtering by session and artifact type.
     *
     * @param request - ListArtifactsRequest
     *
     * @returns ListArtifactsResponse
     *
     * @param ListArtifactsRequest $request
     *
     * @return ListArtifactsResponse
     */
    public function listArtifacts($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listArtifactsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries tables with automatic clustering benefit records for the current tenant in the current region by using paging to view the number of benefited jobs, saved compute resources, and shuffle data volume for each table.
     *
     * @param request - ListAutoClusterInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAutoClusterInfoResponse
     *
     * @param ListAutoClusterInfoRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListAutoClusterInfoResponse
     */
    public function listAutoClusterInfoWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->order) {
            @$query['order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->sinceCreated) {
            @$query['sinceCreated'] = $request->sinceCreated;
        }

        if (null !== $request->sortField) {
            @$query['sortField'] = $request->sortField;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAutoClusterInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/autoCluster/info',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAutoClusterInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries tables with automatic clustering benefit records for the current tenant in the current region by using paging to view the number of benefited jobs, saved compute resources, and shuffle data volume for each table.
     *
     * @param request - ListAutoClusterInfoRequest
     *
     * @returns ListAutoClusterInfoResponse
     *
     * @param ListAutoClusterInfoRequest $request
     *
     * @return ListAutoClusterInfoResponse
     */
    public function listAutoClusterInfo($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAutoClusterInfoWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paging query for tables that have actual benefit records of auto-clustering in a project, and returns the clustering application dates and actual benefits. You can filter the results by schema and table, or call GetAutoClusterInfo to view the current clustering configuration of a table.
     *
     * @param request - ListAutoClusterInfoByProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAutoClusterInfoByProjectResponse
     *
     * @param string                              $project
     * @param ListAutoClusterInfoByProjectRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return ListAutoClusterInfoByProjectResponse
     */
    public function listAutoClusterInfoByProjectWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->order) {
            @$query['order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        if (null !== $request->sinceCreated) {
            @$query['sinceCreated'] = $request->sinceCreated;
        }

        if (null !== $request->sortField) {
            @$query['sortField'] = $request->sortField;
        }

        if (null !== $request->table) {
            @$query['table'] = $request->table;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAutoClusterInfoByProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($project) . '/autoCluster/info',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAutoClusterInfoByProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query for tables that have actual benefit records of auto-clustering in a project, and returns the clustering application dates and actual benefits. You can filter the results by schema and table, or call GetAutoClusterInfo to view the current clustering configuration of a table.
     *
     * @param request - ListAutoClusterInfoByProjectRequest
     *
     * @returns ListAutoClusterInfoByProjectResponse
     *
     * @param string                              $project
     * @param ListAutoClusterInfoByProjectRequest $request
     *
     * @return ListAutoClusterInfoByProjectResponse
     */
    public function listAutoClusterInfoByProject($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAutoClusterInfoByProjectWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Performs a paged query on the actual benefits of auto-clustering for a specified table. The paging records are aggregated by job signature and include saved CU hours, shuffle data volume, and job duration.
     *
     * @param request - ListAutoClusterJobInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAutoClusterJobInfoResponse
     *
     * @param string                        $project
     * @param string                        $table
     * @param ListAutoClusterJobInfoRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ListAutoClusterJobInfoResponse
     */
    public function listAutoClusterJobInfoWithOptions($project, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->order) {
            @$query['order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        if (null !== $request->sinceCreated) {
            @$query['sinceCreated'] = $request->sinceCreated;
        }

        if (null !== $request->sortField) {
            @$query['sortField'] = $request->sortField;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAutoClusterJobInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($project) . '/tables/' . Url::percentEncode($table) . '/autoCluster/jobInfo',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAutoClusterJobInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query on the actual benefits of auto-clustering for a specified table. The paging records are aggregated by job signature and include saved CU hours, shuffle data volume, and job duration.
     *
     * @param request - ListAutoClusterJobInfoRequest
     *
     * @returns ListAutoClusterJobInfoResponse
     *
     * @param string                        $project
     * @param string                        $table
     * @param ListAutoClusterJobInfoRequest $request
     *
     * @return ListAutoClusterJobInfoResponse
     */
    public function listAutoClusterJobInfo($project, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAutoClusterJobInfoWithOptions($project, $table, $request, $headers, $runtime);
    }

    /**
     * Performs a paged query to retrieve the clustering suggestions for tables of the current tenant in the current region. The paging results include the recommended cluster keys, bucketing count, recommendation score, and estimated shuffle data volume to be saved.
     *
     * @param request - ListAutoClusterSuggestionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAutoClusterSuggestionResponse
     *
     * @param ListAutoClusterSuggestionRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return ListAutoClusterSuggestionResponse
     */
    public function listAutoClusterSuggestionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        if (null !== $request->order) {
            @$query['order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->sortField) {
            @$query['sortField'] = $request->sortField;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAutoClusterSuggestion',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/autoCluster/suggestion',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAutoClusterSuggestionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query to retrieve the clustering suggestions for tables of the current tenant in the current region. The paging results include the recommended cluster keys, bucketing count, recommendation score, and estimated shuffle data volume to be saved.
     *
     * @param request - ListAutoClusterSuggestionRequest
     *
     * @returns ListAutoClusterSuggestionResponse
     *
     * @param ListAutoClusterSuggestionRequest $request
     *
     * @return ListAutoClusterSuggestionResponse
     */
    public function listAutoClusterSuggestion($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAutoClusterSuggestionWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paging query for the auto-clustering recommendations for a project in a specified analysis batch, and returns the recommended configurations, recommendation scores, and estimated Shuffle data savings. The results can be filtered by schema and table.
     *
     * @param request - ListAutoClusterSuggestionByProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAutoClusterSuggestionByProjectResponse
     *
     * @param string                                    $project
     * @param ListAutoClusterSuggestionByProjectRequest $request
     * @param string[]                                  $headers
     * @param RuntimeOptions                            $runtime
     *
     * @return ListAutoClusterSuggestionByProjectResponse
     */
    public function listAutoClusterSuggestionByProjectWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        if (null !== $request->order) {
            @$query['order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        if (null !== $request->sortField) {
            @$query['sortField'] = $request->sortField;
        }

        if (null !== $request->table) {
            @$query['table'] = $request->table;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAutoClusterSuggestionByProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($project) . '/autoCluster/suggestion',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAutoClusterSuggestionByProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query for the auto-clustering recommendations for a project in a specified analysis batch, and returns the recommended configurations, recommendation scores, and estimated Shuffle data savings. The results can be filtered by schema and table.
     *
     * @param request - ListAutoClusterSuggestionByProjectRequest
     *
     * @returns ListAutoClusterSuggestionByProjectResponse
     *
     * @param string                                    $project
     * @param ListAutoClusterSuggestionByProjectRequest $request
     *
     * @return ListAutoClusterSuggestionByProjectResponse
     */
    public function listAutoClusterSuggestionByProject($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAutoClusterSuggestionByProjectWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Performs a paging query to retrieve the job instances that can benefit from the specified table in a selected analysis batch and the estimated shuffle data volume that can be saved for each instance.
     *
     * @param request - ListAutoClusterSuggestionJobInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAutoClusterSuggestionJobInfoResponse
     *
     * @param string                                  $project
     * @param string                                  $table
     * @param ListAutoClusterSuggestionJobInfoRequest $request
     * @param string[]                                $headers
     * @param RuntimeOptions                          $runtime
     *
     * @return ListAutoClusterSuggestionJobInfoResponse
     */
    public function listAutoClusterSuggestionJobInfoWithOptions($project, $table, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAutoClusterSuggestionJobInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($project) . '/tables/' . Url::percentEncode($table) . '/autoCluster/suggestion/jobInfo',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAutoClusterSuggestionJobInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query to retrieve the job instances that can benefit from the specified table in a selected analysis batch and the estimated shuffle data volume that can be saved for each instance.
     *
     * @param request - ListAutoClusterSuggestionJobInfoRequest
     *
     * @returns ListAutoClusterSuggestionJobInfoResponse
     *
     * @param string                                  $project
     * @param string                                  $table
     * @param ListAutoClusterSuggestionJobInfoRequest $request
     *
     * @return ListAutoClusterSuggestionJobInfoResponse
     */
    public function listAutoClusterSuggestionJobInfo($project, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAutoClusterSuggestionJobInfoWithOptions($project, $table, $request, $headers, $runtime);
    }

    /**
     * Performs a paged query to retrieve the automatic materialized view benefit records for the current tenant within a specified date range, and supports paging and sorting by metrics such as the hit count.
     *
     * @param request - ListAutoMvRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAutoMvResponse
     *
     * @param ListAutoMvRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return ListAutoMvResponse
     */
    public function listAutoMvWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->order) {
            @$query['order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->sortField) {
            @$query['sortField'] = $request->sortField;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAutoMv',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/autoMv/info',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAutoMvResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query to retrieve the automatic materialized view benefit records for the current tenant within a specified date range, and supports paging and sorting by metrics such as the hit count.
     *
     * @param request - ListAutoMvRequest
     *
     * @returns ListAutoMvResponse
     *
     * @param ListAutoMvRequest $request
     *
     * @return ListAutoMvResponse
     */
    public function listAutoMv($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAutoMvWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the benefit records of automatic materialized views for a specified project within a specified date range by using paging. The records support sorting by metrics such as the hit count.
     *
     * @param request - ListAutoMvByProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAutoMvByProjectResponse
     *
     * @param string                     $project
     * @param ListAutoMvByProjectRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListAutoMvByProjectResponse
     */
    public function listAutoMvByProjectWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->order) {
            @$query['order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->sortField) {
            @$query['sortField'] = $request->sortField;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAutoMvByProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/' . Url::percentEncode($project) . '/autoMv/info',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAutoMvByProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the benefit records of automatic materialized views for a specified project within a specified date range by using paging. The records support sorting by metrics such as the hit count.
     *
     * @param request - ListAutoMvByProjectRequest
     *
     * @returns ListAutoMvByProjectResponse
     *
     * @param string                     $project
     * @param ListAutoMvByProjectRequest $request
     *
     * @return ListAutoMvByProjectResponse
     */
    public function listAutoMvByProject($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAutoMvByProjectWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists the automatic materialized view settings and storage quotas for projects of the current tenant by page.
     *
     * @param request - ListAutoMvProjectsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAutoMvProjectsResponse
     *
     * @param ListAutoMvProjectsRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListAutoMvProjectsResponse
     */
    public function listAutoMvProjectsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->marker) {
            @$query['marker'] = $request->marker;
        }

        if (null !== $request->maxItem) {
            @$query['maxItem'] = $request->maxItem;
        }

        if (null !== $request->prefix) {
            @$query['prefix'] = $request->prefix;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAutoMvProjects',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/autoMv/properties',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAutoMvProjectsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the automatic materialized view settings and storage quotas for projects of the current tenant by page.
     *
     * @param request - ListAutoMvProjectsRequest
     *
     * @returns ListAutoMvProjectsResponse
     *
     * @param ListAutoMvProjectsRequest $request
     *
     * @return ListAutoMvProjectsResponse
     */
    public function listAutoMvProjects($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAutoMvProjectsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the destination regions available for cross-region replication for a specified MaxCompute project and returns a list of region IDs. You can call this operation before configuring cross-region replication for a project to confirm the available destination regions. This operation is free of charge.
     *
     * @param request - ListAvailableReplicationRegionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAvailableReplicationRegionsResponse
     *
     * @param string                                 $projectName
     * @param ListAvailableReplicationRegionsRequest $request
     * @param string[]                               $headers
     * @param RuntimeOptions                         $runtime
     *
     * @return ListAvailableReplicationRegionsResponse
     */
    public function listAvailableReplicationRegionsWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListAvailableReplicationRegions',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/crossRegionReplications/' . Url::percentEncode($projectName) . '/availableReplicationRegions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAvailableReplicationRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the destination regions available for cross-region replication for a specified MaxCompute project and returns a list of region IDs. You can call this operation before configuring cross-region replication for a project to confirm the available destination regions. This operation is free of charge.
     *
     * @param request - ListAvailableReplicationRegionsRequest
     *
     * @returns ListAvailableReplicationRegionsResponse
     *
     * @param string                                 $projectName
     * @param ListAvailableReplicationRegionsRequest $request
     *
     * @return ListAvailableReplicationRegionsResponse
     */
    public function listAvailableReplicationRegions($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAvailableReplicationRegionsWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Lists job compute usage at the instance level.
     *
     * @param request - ListComputeMetricsByInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListComputeMetricsByInstanceResponse
     *
     * @param ListComputeMetricsByInstanceRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return ListComputeMetricsByInstanceResponse
     */
    public function listComputeMetricsByInstanceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->endDate) {
            @$body['endDate'] = $request->endDate;
        }

        if (null !== $request->instanceId) {
            @$body['instanceId'] = $request->instanceId;
        }

        if (null !== $request->jobOwner) {
            @$body['jobOwner'] = $request->jobOwner;
        }

        if (null !== $request->pageNumber) {
            @$body['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['pageSize'] = $request->pageSize;
        }

        if (null !== $request->projectNames) {
            @$body['projectNames'] = $request->projectNames;
        }

        if (null !== $request->signature) {
            @$body['signature'] = $request->signature;
        }

        if (null !== $request->specCodes) {
            @$body['specCodes'] = $request->specCodes;
        }

        if (null !== $request->startDate) {
            @$body['startDate'] = $request->startDate;
        }

        if (null !== $request->types) {
            @$body['types'] = $request->types;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListComputeMetricsByInstance',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/computeMetrics/listByInstance',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListComputeMetricsByInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists job compute usage at the instance level.
     *
     * @param request - ListComputeMetricsByInstanceRequest
     *
     * @returns ListComputeMetricsByInstanceResponse
     *
     * @param ListComputeMetricsByInstanceRequest $request
     *
     * @return ListComputeMetricsByInstanceResponse
     */
    public function listComputeMetricsByInstance($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listComputeMetricsByInstanceWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the details of job compute usage by signature.
     *
     * @remarks
     * Queries the details of jobs by signature.
     *
     * @param request - ListComputeMetricsBySignatureRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListComputeMetricsBySignatureResponse
     *
     * @param ListComputeMetricsBySignatureRequest $request
     * @param string[]                             $headers
     * @param RuntimeOptions                       $runtime
     *
     * @return ListComputeMetricsBySignatureResponse
     */
    public function listComputeMetricsBySignatureWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->endDate) {
            @$body['endDate'] = $request->endDate;
        }

        if (null !== $request->instanceId) {
            @$body['instanceId'] = $request->instanceId;
        }

        if (null !== $request->jobOwner) {
            @$body['jobOwner'] = $request->jobOwner;
        }

        if (null !== $request->pageNumber) {
            @$body['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['pageSize'] = $request->pageSize;
        }

        if (null !== $request->projectNames) {
            @$body['projectNames'] = $request->projectNames;
        }

        if (null !== $request->signature) {
            @$body['signature'] = $request->signature;
        }

        if (null !== $request->startDate) {
            @$body['startDate'] = $request->startDate;
        }

        if (null !== $request->types) {
            @$body['types'] = $request->types;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListComputeMetricsBySignature',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/computeMetrics/listBySignature',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListComputeMetricsBySignatureResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of job compute usage by signature.
     *
     * @remarks
     * Queries the details of jobs by signature.
     *
     * @param request - ListComputeMetricsBySignatureRequest
     *
     * @returns ListComputeMetricsBySignatureResponse
     *
     * @param ListComputeMetricsBySignatureRequest $request
     *
     * @return ListComputeMetricsBySignatureResponse
     */
    public function listComputeMetricsBySignature($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listComputeMetricsBySignatureWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists compute quota plans.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListComputeQuotaPlanResponse
     *
     * @param string         $nickname
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ListComputeQuotaPlanResponse
     */
    public function listComputeQuotaPlanWithOptions($nickname, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListComputeQuotaPlan',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/computeQuotaPlan',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListComputeQuotaPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists compute quota plans.
     *
     * @returns ListComputeQuotaPlanResponse
     *
     * @param string $nickname
     *
     * @return ListComputeQuotaPlanResponse
     */
    public function listComputeQuotaPlan($nickname)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listComputeQuotaPlanWithOptions($nickname, $headers, $runtime);
    }

    /**
     * Performs a paging query on the agent session list for the current account. You can filter the results by status, agent type, keyword, and session ID.
     *
     * @param request - ListConversationsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListConversationsResponse
     *
     * @param ListConversationsRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListConversationsResponse
     */
    public function listConversationsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentType) {
            @$query['agentType'] = $request->agentType;
        }

        if (null !== $request->conversationId) {
            @$query['conversationId'] = $request->conversationId;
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

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListConversations',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/ai/conversations',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListConversationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query on the agent session list for the current account. You can filter the results by status, agent type, keyword, and session ID.
     *
     * @param request - ListConversationsRequest
     *
     * @returns ListConversationsResponse
     *
     * @param ListConversationsRequest $request
     *
     * @return ListConversationsResponse
     */
    public function listConversations($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listConversationsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the internal table replication status of a specified project in the backup region by using a paged query. The results include the primary and secondary data version times, version time difference, and consistency. You can filter the results by exact schema name and table name. If no matching replication nodes are found, an empty table list is returned and paging information is omitted.
     *
     * @param request - ListCrossRegionRepTablesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCrossRegionRepTablesResponse
     *
     * @param string                          $projectName
     * @param ListCrossRegionRepTablesRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return ListCrossRegionRepTablesResponse
     */
    public function listCrossRegionRepTablesWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupRegion) {
            @$query['backupRegion'] = $request->backupRegion;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->schemaName) {
            @$query['schemaName'] = $request->schemaName;
        }

        if (null !== $request->tableName) {
            @$query['tableName'] = $request->tableName;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCrossRegionRepTables',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/crossRegionReplications/' . Url::percentEncode($projectName) . '/tables',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListCrossRegionRepTablesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the internal table replication status of a specified project in the backup region by using a paged query. The results include the primary and secondary data version times, version time difference, and consistency. You can filter the results by exact schema name and table name. If no matching replication nodes are found, an empty table list is returned and paging information is omitted.
     *
     * @param request - ListCrossRegionRepTablesRequest
     *
     * @returns ListCrossRegionRepTablesResponse
     *
     * @param string                          $projectName
     * @param ListCrossRegionRepTablesRequest $request
     *
     * @return ListCrossRegionRepTablesResponse
     */
    public function listCrossRegionRepTables($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listCrossRegionRepTablesWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Performs a paging query for cross-region replication tasks for which no primary/secondary switchover has been executed. The results can be filtered by source project name and backup region. The results are sorted by task ID in ascending order and include the source region, backup region, replicated data volume, and the time of the most recent security snapshot.
     *
     * @param request - ListCrossRegionReplicationsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCrossRegionReplicationsResponse
     *
     * @param ListCrossRegionReplicationsRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return ListCrossRegionReplicationsResponse
     */
    public function listCrossRegionReplicationsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->backupRegion) {
            @$query['backupRegion'] = $request->backupRegion;
        }

        if (null !== $request->marker) {
            @$query['marker'] = $request->marker;
        }

        if (null !== $request->maxItem) {
            @$query['maxItem'] = $request->maxItem;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCrossRegionReplications',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/crossRegionReplications',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListCrossRegionReplicationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query for cross-region replication tasks for which no primary/secondary switchover has been executed. The results can be filtered by source project name and backup region. The results are sorted by task ID in ascending order and include the source region, backup region, replicated data volume, and the time of the most recent security snapshot.
     *
     * @param request - ListCrossRegionReplicationsRequest
     *
     * @returns ListCrossRegionReplicationsResponse
     *
     * @param ListCrossRegionReplicationsRequest $request
     *
     * @return ListCrossRegionReplicationsResponse
     */
    public function listCrossRegionReplications($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listCrossRegionReplicationsWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paged query on zone-disaster recovery projects in a specified region by using paging. Supports fuzzy filtering by project name and returns the storage disaster recovery status, active zone status, and disaster recovery registration time of each project.
     *
     * @param request - ListDisasterRecoveriesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDisasterRecoveriesResponse
     *
     * @param ListDisasterRecoveriesRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ListDisasterRecoveriesResponse
     */
    public function listDisasterRecoveriesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDisasterRecoveries',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/disasterRecoveries',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDisasterRecoveriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query on zone-disaster recovery projects in a specified region by using paging. Supports fuzzy filtering by project name and returns the storage disaster recovery status, active zone status, and disaster recovery registration time of each project.
     *
     * @param request - ListDisasterRecoveriesRequest
     *
     * @returns ListDisasterRecoveriesResponse
     *
     * @param ListDisasterRecoveriesRequest $request
     *
     * @return ListDisasterRecoveriesResponse
     */
    public function listDisasterRecoveries($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDisasterRecoveriesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the zones configured for zone-disaster recovery in a specified MaxCompute project, and retrieves the storage readiness and compute disaster recovery status of each zone. Compute quota information is also returned for the zones where the source and disaster recovery clusters reside.
     *
     * @param request - ListDisasterRecoveryAzRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDisasterRecoveryAzResponse
     *
     * @param string                        $projectName
     * @param ListDisasterRecoveryAzRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ListDisasterRecoveryAzResponse
     */
    public function listDisasterRecoveryAzWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDisasterRecoveryAz',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/disasterRecoveries/' . Url::percentEncode($projectName) . '/az',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDisasterRecoveryAzResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the zones configured for zone-disaster recovery in a specified MaxCompute project, and retrieves the storage readiness and compute disaster recovery status of each zone. Compute quota information is also returned for the zones where the source and disaster recovery clusters reside.
     *
     * @param request - ListDisasterRecoveryAzRequest
     *
     * @returns ListDisasterRecoveryAzResponse
     *
     * @param string                        $projectName
     * @param ListDisasterRecoveryAzRequest $request
     *
     * @return ListDisasterRecoveryAzResponse
     */
    public function listDisasterRecoveryAz($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDisasterRecoveryAzWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Performs a paged query on the zone-disaster recovery status of partitions in a specified MaxCompute project and table. Supports paging and exact filtering by schema name and partition name. The response includes the partition name, logical data volume, disaster recovery readiness status, and last modified time.
     *
     * @param request - ListDisasterRecoveryPartitionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDisasterRecoveryPartitionsResponse
     *
     * @param string                                $projectName
     * @param string                                $tableName
     * @param ListDisasterRecoveryPartitionsRequest $request
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return ListDisasterRecoveryPartitionsResponse
     */
    public function listDisasterRecoveryPartitionsWithOptions($projectName, $tableName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->partitionName) {
            @$query['partitionName'] = $request->partitionName;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->schemaName) {
            @$query['schemaName'] = $request->schemaName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDisasterRecoveryPartitions',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/disasterRecoveries/' . Url::percentEncode($projectName) . '/tables/' . Url::percentEncode($tableName) . '/partitions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDisasterRecoveryPartitionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query on the zone-disaster recovery status of partitions in a specified MaxCompute project and table. Supports paging and exact filtering by schema name and partition name. The response includes the partition name, logical data volume, disaster recovery readiness status, and last modified time.
     *
     * @param request - ListDisasterRecoveryPartitionsRequest
     *
     * @returns ListDisasterRecoveryPartitionsResponse
     *
     * @param string                                $projectName
     * @param string                                $tableName
     * @param ListDisasterRecoveryPartitionsRequest $request
     *
     * @return ListDisasterRecoveryPartitionsResponse
     */
    public function listDisasterRecoveryPartitions($projectName, $tableName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDisasterRecoveryPartitionsWithOptions($projectName, $tableName, $request, $headers, $runtime);
    }

    /**
     * Queries the zone-disaster recovery status of tables in a specified MaxCompute project using paging, and supports exact filtering by schema name and table name. The returned information includes whether a table is partitioned, the logical data size, the disaster recovery coverage ratio, and the last modified time.
     *
     * @param request - ListDisasterRecoveryTablesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDisasterRecoveryTablesResponse
     *
     * @param string                            $projectName
     * @param ListDisasterRecoveryTablesRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return ListDisasterRecoveryTablesResponse
     */
    public function listDisasterRecoveryTablesWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->schemaName) {
            @$query['schemaName'] = $request->schemaName;
        }

        if (null !== $request->tableName) {
            @$query['tableName'] = $request->tableName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDisasterRecoveryTables',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/disasterRecoveries/' . Url::percentEncode($projectName) . '/tables',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDisasterRecoveryTablesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the zone-disaster recovery status of tables in a specified MaxCompute project using paging, and supports exact filtering by schema name and table name. The returned information includes whether a table is partitioned, the logical data size, the disaster recovery coverage ratio, and the last modified time.
     *
     * @param request - ListDisasterRecoveryTablesRequest
     *
     * @returns ListDisasterRecoveryTablesResponse
     *
     * @param string                            $projectName
     * @param ListDisasterRecoveryTablesRequest $request
     *
     * @return ListDisasterRecoveryTablesResponse
     */
    public function listDisasterRecoveryTables($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDisasterRecoveryTablesWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Queries the supported MaxCompute service endpoints and Tunnel data transfer endpoints in a specified region. Results are grouped by Internet, VPC, and Alibaba Cloud product interconnect network. Only configured network types for the region are returned.
     *
     * @param request - ListEndpointByRegionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEndpointByRegionResponse
     *
     * @param ListEndpointByRegionRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListEndpointByRegionResponse
     */
    public function listEndpointByRegionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEndpointByRegion',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/endpoints',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListEndpointByRegionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the supported MaxCompute service endpoints and Tunnel data transfer endpoints in a specified region. Results are grouped by Internet, VPC, and Alibaba Cloud product interconnect network. Only configured network types for the region are returned.
     *
     * @param request - ListEndpointByRegionRequest
     *
     * @returns ListEndpointByRegionResponse
     *
     * @param ListEndpointByRegionRequest $request
     *
     * @return ListEndpointByRegionResponse
     */
    public function listEndpointByRegion($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listEndpointByRegionWithOptions($request, $headers, $runtime);
    }

    /**
     * Obtains functions in a MaxCompute project.
     *
     * @param request - ListFunctionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFunctionsResponse
     *
     * @param string               $projectName
     * @param ListFunctionsRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListFunctionsResponse
     */
    public function listFunctionsWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->marker) {
            @$query['marker'] = $request->marker;
        }

        if (null !== $request->maxItem) {
            @$query['maxItem'] = $request->maxItem;
        }

        if (null !== $request->prefix) {
            @$query['prefix'] = $request->prefix;
        }

        if (null !== $request->schemaName) {
            @$query['schemaName'] = $request->schemaName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListFunctions',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/functions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListFunctionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains functions in a MaxCompute project.
     *
     * @param request - ListFunctionsRequest
     *
     * @returns ListFunctionsResponse
     *
     * @param string               $projectName
     * @param ListFunctionsRequest $request
     *
     * @return ListFunctionsResponse
     */
    public function listFunctions($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listFunctionsWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Performs a paging query for images by image type and name prefix.
     *
     * @param request - ListImagesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListImagesResponse
     *
     * @param ListImagesRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return ListImagesResponse
     */
    public function listImagesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->marker) {
            @$query['marker'] = $request->marker;
        }

        if (null !== $request->maxItem) {
            @$query['maxItem'] = $request->maxItem;
        }

        if (null !== $request->prefix) {
            @$query['prefix'] = $request->prefix;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListImages',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/images',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListImagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query for images by image type and name prefix.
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
        $headers = [];

        return $this->listImagesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the list of instances that require cost analysis for a specific time period.
     *
     * @remarks
     * Retrieves the projects that require cost analysis.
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
        if (null !== $request->endDate) {
            @$query['endDate'] = $request->endDate;
        }

        if (null !== $request->startDate) {
            @$query['startDate'] = $request->startDate;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListInstances',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/bills/instances',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of instances that require cost analysis for a specific time period.
     *
     * @remarks
     * Retrieves the projects that require cost analysis.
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
     * Queries a list of jobs.
     *
     * @param request - ListJobInfosRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListJobInfosResponse
     *
     * @param ListJobInfosRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListJobInfosResponse
     */
    public function listJobInfosWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ascOrder) {
            @$query['ascOrder'] = $request->ascOrder;
        }

        if (null !== $request->orderColumn) {
            @$query['orderColumn'] = $request->orderColumn;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $body = [];
        if (null !== $request->extNodeIdList) {
            @$body['extNodeIdList'] = $request->extNodeIdList;
        }

        if (null !== $request->extNodeNameList) {
            @$body['extNodeNameList'] = $request->extNodeNameList;
        }

        if (null !== $request->from) {
            @$body['from'] = $request->from;
        }

        if (null !== $request->instanceIdList) {
            @$body['instanceIdList'] = $request->instanceIdList;
        }

        if (null !== $request->jobOwnerList) {
            @$body['jobOwnerList'] = $request->jobOwnerList;
        }

        if (null !== $request->priorityList) {
            @$body['priorityList'] = $request->priorityList;
        }

        if (null !== $request->projectList) {
            @$body['projectList'] = $request->projectList;
        }

        if (null !== $request->quotaNickname) {
            @$body['quotaNickname'] = $request->quotaNickname;
        }

        if (null !== $request->sceneTagList) {
            @$body['sceneTagList'] = $request->sceneTagList;
        }

        if (null !== $request->signatureList) {
            @$body['signatureList'] = $request->signatureList;
        }

        if (null !== $request->sortByList) {
            @$body['sortByList'] = $request->sortByList;
        }

        if (null !== $request->sortOrderList) {
            @$body['sortOrderList'] = $request->sortOrderList;
        }

        if (null !== $request->statusList) {
            @$body['statusList'] = $request->statusList;
        }

        if (null !== $request->taskNameList) {
            @$body['taskNameList'] = $request->taskNameList;
        }

        if (null !== $request->to) {
            @$body['to'] = $request->to;
        }

        if (null !== $request->typeList) {
            @$body['typeList'] = $request->typeList;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListJobInfos',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListJobInfosResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of jobs.
     *
     * @param request - ListJobInfosRequest
     *
     * @returns ListJobInfosResponse
     *
     * @param ListJobInfosRequest $request
     *
     * @return ListJobInfosResponse
     */
    public function listJobInfos($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listJobInfosWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the performance metrics of completed jobs.
     *
     * @param request - ListJobMetricRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListJobMetricResponse
     *
     * @param ListJobMetricRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListJobMetricResponse
     */
    public function listJobMetricWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        $body = [];
        if (null !== $request->group) {
            @$body['group'] = $request->group;
        }

        if (null !== $request->metric) {
            @$body['metric'] = $request->metric;
        }

        if (null !== $request->period) {
            @$body['period'] = $request->period;
        }

        if (null !== $request->project) {
            @$body['project'] = $request->project;
        }

        if (null !== $request->quota) {
            @$body['quota'] = $request->quota;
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
            'action' => 'ListJobMetric',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/metric',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListJobMetricResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the performance metrics of completed jobs.
     *
     * @param request - ListJobMetricRequest
     *
     * @returns ListJobMetricResponse
     *
     * @param ListJobMetricRequest $request
     *
     * @return ListJobMetricResponse
     */
    public function listJobMetric($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listJobMetricWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves job snapshot data at a specific point in time.
     *
     * @param request - ListJobSnapshotInfosRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListJobSnapshotInfosResponse
     *
     * @param ListJobSnapshotInfosRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListJobSnapshotInfosResponse
     */
    public function listJobSnapshotInfosWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ascOrder) {
            @$query['ascOrder'] = $request->ascOrder;
        }

        if (null !== $request->orderColumn) {
            @$query['orderColumn'] = $request->orderColumn;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $body = [];
        if (null !== $request->extNodeIdList) {
            @$body['extNodeIdList'] = $request->extNodeIdList;
        }

        if (null !== $request->from) {
            @$body['from'] = $request->from;
        }

        if (null !== $request->instanceIdList) {
            @$body['instanceIdList'] = $request->instanceIdList;
        }

        if (null !== $request->jobOwnerList) {
            @$body['jobOwnerList'] = $request->jobOwnerList;
        }

        if (null !== $request->priorityList) {
            @$body['priorityList'] = $request->priorityList;
        }

        if (null !== $request->projectList) {
            @$body['projectList'] = $request->projectList;
        }

        if (null !== $request->quotaNickname) {
            @$body['quotaNickname'] = $request->quotaNickname;
        }

        if (null !== $request->signatureList) {
            @$body['signatureList'] = $request->signatureList;
        }

        if (null !== $request->sortByList) {
            @$body['sortByList'] = $request->sortByList;
        }

        if (null !== $request->sortOrderList) {
            @$body['sortOrderList'] = $request->sortOrderList;
        }

        if (null !== $request->statusList) {
            @$body['statusList'] = $request->statusList;
        }

        if (null !== $request->to) {
            @$body['to'] = $request->to;
        }

        if (null !== $request->typeList) {
            @$body['typeList'] = $request->typeList;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListJobSnapshotInfos',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/snapshot',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListJobSnapshotInfosResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves job snapshot data at a specific point in time.
     *
     * @param request - ListJobSnapshotInfosRequest
     *
     * @returns ListJobSnapshotInfosResponse
     *
     * @param ListJobSnapshotInfosRequest $request
     *
     * @return ListJobSnapshotInfosResponse
     */
    public function listJobSnapshotInfos($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listJobSnapshotInfosWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists the Livy servers of the current caller. Supports filtering by status, project, compute quota, image type, and configuration.
     *
     * @param request - ListLivyServerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListLivyServerResponse
     *
     * @param ListLivyServerRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ListLivyServerResponse
     */
    public function listLivyServerWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->imageType) {
            @$query['imageType'] = $request->imageType;
        }

        if (null !== $request->livyConfig) {
            @$query['livyConfig'] = $request->livyConfig;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->quotaNickName) {
            @$query['quotaNickName'] = $request->quotaNickName;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListLivyServer',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/livyserver',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListLivyServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the Livy servers of the current caller. Supports filtering by status, project, compute quota, image type, and configuration.
     *
     * @param request - ListLivyServerRequest
     *
     * @returns ListLivyServerResponse
     *
     * @param ListLivyServerRequest $request
     *
     * @return ListLivyServerResponse
     */
    public function listLivyServer($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listLivyServerWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paging query on the jobs that use a specified materialized view, and the compute resources consumed and saved by using the view.
     *
     * @param request - ListMaterializedViewJobInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMaterializedViewJobInfoResponse
     *
     * @param string                             $projectName
     * @param string                             $name
     * @param ListMaterializedViewJobInfoRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return ListMaterializedViewJobInfoResponse
     */
    public function listMaterializedViewJobInfoWithOptions($projectName, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMaterializedViewJobInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/' . Url::percentEncode($projectName) . '/materializedViews/' . Url::percentEncode($name) . '/jobs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMaterializedViewJobInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query on the jobs that use a specified materialized view, and the compute resources consumed and saved by using the view.
     *
     * @param request - ListMaterializedViewJobInfoRequest
     *
     * @returns ListMaterializedViewJobInfoResponse
     *
     * @param string                             $projectName
     * @param string                             $name
     * @param ListMaterializedViewJobInfoRequest $request
     *
     * @return ListMaterializedViewJobInfoResponse
     */
    public function listMaterializedViewJobInfo($projectName, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMaterializedViewJobInfoWithOptions($projectName, $name, $request, $headers, $runtime);
    }

    /**
     * Performs a paged query to retrieve materialized views, creation statuses, and benefit statistics in a specified project. You can filter the results by name prefix, owner, or status during paging.
     *
     * @param request - ListMaterializedViewsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMaterializedViewsResponse
     *
     * @param string                       $projectName
     * @param ListMaterializedViewsRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListMaterializedViewsResponse
     */
    public function listMaterializedViewsWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->id) {
            @$query['id'] = $request->id;
        }

        if (null !== $request->mvFilter) {
            @$query['mvFilter'] = $request->mvFilter;
        }

        if (null !== $request->order) {
            @$query['order'] = $request->order;
        }

        if (null !== $request->owner) {
            @$query['owner'] = $request->owner;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->sortField) {
            @$query['sortField'] = $request->sortField;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMaterializedViews',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/' . Url::percentEncode($projectName) . '/materializedViews',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMaterializedViewsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query to retrieve materialized views, creation statuses, and benefit statistics in a specified project. You can filter the results by name prefix, owner, or status during paging.
     *
     * @param request - ListMaterializedViewsRequest
     *
     * @returns ListMaterializedViewsResponse
     *
     * @param string                       $projectName
     * @param ListMaterializedViewsRequest $request
     *
     * @return ListMaterializedViewsResponse
     */
    public function listMaterializedViews($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMaterializedViewsWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Lists the configuration items for a specified data source type.
     *
     * @remarks
     * Before calling this API operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/computing-pricing-1)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/computing-pricing-1) of MaxCompute elastic reserved CUs.
     *
     * @param request - ListMmsDataSourceConfigItemsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMmsDataSourceConfigItemsResponse
     *
     * @param ListMmsDataSourceConfigItemsRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return ListMmsDataSourceConfigItemsResponse
     */
    public function listMmsDataSourceConfigItemsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->lang) {
            @$query['lang'] = $request->lang;
        }

        if (null !== $request->sourceType) {
            @$query['sourceType'] = $request->sourceType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMmsDataSourceConfigItems',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/configItems',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMmsDataSourceConfigItemsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the configuration items for a specified data source type.
     *
     * @remarks
     * Before calling this API operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/computing-pricing-1)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/computing-pricing-1) of MaxCompute elastic reserved CUs.
     *
     * @param request - ListMmsDataSourceConfigItemsRequest
     *
     * @returns ListMmsDataSourceConfigItemsResponse
     *
     * @param ListMmsDataSourceConfigItemsRequest $request
     *
     * @return ListMmsDataSourceConfigItemsResponse
     */
    public function listMmsDataSourceConfigItems($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMmsDataSourceConfigItemsWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists MMA data sources.
     *
     * @param request - ListMmsDataSourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMmsDataSourcesResponse
     *
     * @param ListMmsDataSourcesRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListMmsDataSourcesResponse
     */
    public function listMmsDataSourcesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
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

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMmsDataSources',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMmsDataSourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists MMA data sources.
     *
     * @param request - ListMmsDataSourcesRequest
     *
     * @returns ListMmsDataSourcesResponse
     *
     * @param ListMmsDataSourcesRequest $request
     *
     * @return ListMmsDataSourcesResponse
     */
    public function listMmsDataSources($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMmsDataSourcesWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists the databases in an MMA data source.
     *
     * @param tmpReq - ListMmsDbsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMmsDbsResponse
     *
     * @param string            $sourceId
     * @param ListMmsDbsRequest $tmpReq
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return ListMmsDbsResponse
     */
    public function listMmsDbsWithOptions($sourceId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListMmsDbsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->sorter) {
            $request->sorterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->sorter, 'sorter', 'json');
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

        if (null !== $request->sorterShrink) {
            @$query['sorter'] = $request->sorterShrink;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMmsDbs',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/dbs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMmsDbsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the databases in an MMA data source.
     *
     * @param request - ListMmsDbsRequest
     *
     * @returns ListMmsDbsResponse
     *
     * @param string            $sourceId
     * @param ListMmsDbsRequest $request
     *
     * @return ListMmsDbsResponse
     */
    public function listMmsDbs($sourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMmsDbsWithOptions($sourceId, $request, $headers, $runtime);
    }

    /**
     * Queries the list of migration jobs.
     *
     * @param request - ListMmsJobsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMmsJobsResponse
     *
     * @param string             $sourceId
     * @param ListMmsJobsRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListMmsJobsResponse
     */
    public function listMmsJobsWithOptions($sourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dstDbName) {
            @$query['dstDbName'] = $request->dstDbName;
        }

        if (null !== $request->dstTableName) {
            @$query['dstTableName'] = $request->dstTableName;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->pageNum) {
            @$query['pageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->srcDbName) {
            @$query['srcDbName'] = $request->srcDbName;
        }

        if (null !== $request->srcTableName) {
            @$query['srcTableName'] = $request->srcTableName;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->stopped) {
            @$query['stopped'] = $request->stopped;
        }

        if (null !== $request->timerId) {
            @$query['timerId'] = $request->timerId;
        }

        if (null !== $request->sorter) {
            @$query['sorter'] = $request->sorter;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMmsJobs',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/jobs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMmsJobsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of migration jobs.
     *
     * @param request - ListMmsJobsRequest
     *
     * @returns ListMmsJobsResponse
     *
     * @param string             $sourceId
     * @param ListMmsJobsRequest $request
     *
     * @return ListMmsJobsResponse
     */
    public function listMmsJobs($sourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMmsJobsWithOptions($sourceId, $request, $headers, $runtime);
    }

    /**
     * Lists the partitions in an MMA data source.
     *
     * @param tmpReq - ListMmsPartitionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMmsPartitionsResponse
     *
     * @param string                   $sourceId
     * @param ListMmsPartitionsRequest $tmpReq
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListMmsPartitionsResponse
     */
    public function listMmsPartitionsWithOptions($sourceId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListMmsPartitionsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->status) {
            $request->statusShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->status, 'status', 'json');
        }

        $query = [];
        if (null !== $request->dbId) {
            @$query['dbId'] = $request->dbId;
        }

        if (null !== $request->dbName) {
            @$query['dbName'] = $request->dbName;
        }

        if (null !== $request->lastDdlTimeEnd) {
            @$query['lastDdlTimeEnd'] = $request->lastDdlTimeEnd;
        }

        if (null !== $request->lastDdlTimeStart) {
            @$query['lastDdlTimeStart'] = $request->lastDdlTimeStart;
        }

        if (null !== $request->pageNum) {
            @$query['pageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->statusShrink) {
            @$query['status'] = $request->statusShrink;
        }

        if (null !== $request->tableId) {
            @$query['tableId'] = $request->tableId;
        }

        if (null !== $request->tableName) {
            @$query['tableName'] = $request->tableName;
        }

        if (null !== $request->updated) {
            @$query['updated'] = $request->updated;
        }

        if (null !== $request->value) {
            @$query['value'] = $request->value;
        }

        if (null !== $request->sorter) {
            @$query['sorter'] = $request->sorter;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMmsPartitions',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/partitions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMmsPartitionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the partitions in an MMA data source.
     *
     * @param request - ListMmsPartitionsRequest
     *
     * @returns ListMmsPartitionsResponse
     *
     * @param string                   $sourceId
     * @param ListMmsPartitionsRequest $request
     *
     * @return ListMmsPartitionsResponse
     */
    public function listMmsPartitions($sourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMmsPartitionsWithOptions($sourceId, $request, $headers, $runtime);
    }

    /**
     * Lists the tables in a MaxCompute Migration Assist (MMA) data source.
     *
     * @param tmpReq - ListMmsTablesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMmsTablesResponse
     *
     * @param string               $sourceId
     * @param ListMmsTablesRequest $tmpReq
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListMmsTablesResponse
     */
    public function listMmsTablesWithOptions($sourceId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListMmsTablesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->status) {
            $request->statusShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->status, 'status', 'json');
        }

        $query = [];
        if (null !== $request->dbId) {
            @$query['dbId'] = $request->dbId;
        }

        if (null !== $request->dbName) {
            @$query['dbName'] = $request->dbName;
        }

        if (null !== $request->dstName) {
            @$query['dstName'] = $request->dstName;
        }

        if (null !== $request->dstProjectName) {
            @$query['dstProjectName'] = $request->dstProjectName;
        }

        if (null !== $request->dstSchemaName) {
            @$query['dstSchemaName'] = $request->dstSchemaName;
        }

        if (null !== $request->hasPartitions) {
            @$query['hasPartitions'] = $request->hasPartitions;
        }

        if (null !== $request->lastDdlTimeEnd) {
            @$query['lastDdlTimeEnd'] = $request->lastDdlTimeEnd;
        }

        if (null !== $request->lastDdlTimeStart) {
            @$query['lastDdlTimeStart'] = $request->lastDdlTimeStart;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->onlyName) {
            @$query['onlyName'] = $request->onlyName;
        }

        if (null !== $request->pageNum) {
            @$query['pageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->statusShrink) {
            @$query['status'] = $request->statusShrink;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        if (null !== $request->sorter) {
            @$query['sorter'] = $request->sorter;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMmsTables',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/tables',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMmsTablesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the tables in a MaxCompute Migration Assist (MMA) data source.
     *
     * @param request - ListMmsTablesRequest
     *
     * @returns ListMmsTablesResponse
     *
     * @param string               $sourceId
     * @param ListMmsTablesRequest $request
     *
     * @return ListMmsTablesResponse
     */
    public function listMmsTables($sourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMmsTablesWithOptions($sourceId, $request, $headers, $runtime);
    }

    /**
     * Lists the execution logs for a single migration task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMmsTaskLogsResponse
     *
     * @param string         $sourceId
     * @param string         $taskId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ListMmsTaskLogsResponse
     */
    public function listMmsTaskLogsWithOptions($sourceId, $taskId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListMmsTaskLogs',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/tasks/' . Url::percentEncode($taskId) . '/logs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMmsTaskLogsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the execution logs for a single migration task.
     *
     * @returns ListMmsTaskLogsResponse
     *
     * @param string $sourceId
     * @param string $taskId
     *
     * @return ListMmsTaskLogsResponse
     */
    public function listMmsTaskLogs($sourceId, $taskId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMmsTaskLogsWithOptions($sourceId, $taskId, $headers, $runtime);
    }

    /**
     * Retrieves a list of migration tasks.
     *
     * @param request - ListMmsTasksRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMmsTasksResponse
     *
     * @param string              $sourceId
     * @param ListMmsTasksRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListMmsTasksResponse
     */
    public function listMmsTasksWithOptions($sourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dstDbName) {
            @$query['dstDbName'] = $request->dstDbName;
        }

        if (null !== $request->dstTableName) {
            @$query['dstTableName'] = $request->dstTableName;
        }

        if (null !== $request->jobId) {
            @$query['jobId'] = $request->jobId;
        }

        if (null !== $request->jobName) {
            @$query['jobName'] = $request->jobName;
        }

        if (null !== $request->pageNum) {
            @$query['pageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->partition) {
            @$query['partition'] = $request->partition;
        }

        if (null !== $request->srcDbName) {
            @$query['srcDbName'] = $request->srcDbName;
        }

        if (null !== $request->srcTableName) {
            @$query['srcTableName'] = $request->srcTableName;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->sorter) {
            @$query['sorter'] = $request->sorter;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMmsTasks',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/tasks',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMmsTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of migration tasks.
     *
     * @param request - ListMmsTasksRequest
     *
     * @returns ListMmsTasksResponse
     *
     * @param string              $sourceId
     * @param ListMmsTasksRequest $request
     *
     * @return ListMmsTasksResponse
     */
    public function listMmsTasks($sourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMmsTasksWithOptions($sourceId, $request, $headers, $runtime);
    }

    /**
     * ListMmsTimerLogs.
     *
     * @remarks
     * Before calling this operation, ensure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/zh/maxcompute/product-overview/data-transfer-fees-hourly-billing)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for data transfer.
     *
     * @param request - ListMmsTimerLogsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMmsTimerLogsResponse
     *
     * @param string                  $sourceId
     * @param string                  $timerId
     * @param ListMmsTimerLogsRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListMmsTimerLogsResponse
     */
    public function listMmsTimerLogsWithOptions($sourceId, $timerId, $request, $headers, $runtime)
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
            'action' => 'ListMmsTimerLogs',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/timers/' . Url::percentEncode($timerId) . '/logs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMmsTimerLogsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * ListMmsTimerLogs.
     *
     * @remarks
     * Before calling this operation, ensure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/zh/maxcompute/product-overview/data-transfer-fees-hourly-billing)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for data transfer.
     *
     * @param request - ListMmsTimerLogsRequest
     *
     * @returns ListMmsTimerLogsResponse
     *
     * @param string                  $sourceId
     * @param string                  $timerId
     * @param ListMmsTimerLogsRequest $request
     *
     * @return ListMmsTimerLogsResponse
     */
    public function listMmsTimerLogs($sourceId, $timerId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMmsTimerLogsWithOptions($sourceId, $timerId, $request, $headers, $runtime);
    }

    /**
     * ListMmsTimers.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/zh/maxcompute/product-overview/data-transfer-fees-hourly-billing)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for the data transmission service.
     *
     * @param request - ListMmsTimersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMmsTimersResponse
     *
     * @param string               $sourceId
     * @param ListMmsTimersRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListMmsTimersResponse
     */
    public function listMmsTimersWithOptions($sourceId, $request, $headers, $runtime)
    {
        $request->validate();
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

        if (null !== $request->srcDbName) {
            @$query['srcDbName'] = $request->srcDbName;
        }

        if (null !== $request->srcTableName) {
            @$query['srcTableName'] = $request->srcTableName;
        }

        if (null !== $request->stopped) {
            @$query['stopped'] = $request->stopped;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMmsTimers',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/timers',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMmsTimersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * ListMmsTimers.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/zh/maxcompute/product-overview/data-transfer-fees-hourly-billing)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for the data transmission service.
     *
     * @param request - ListMmsTimersRequest
     *
     * @returns ListMmsTimersResponse
     *
     * @param string               $sourceId
     * @param ListMmsTimersRequest $request
     *
     * @return ListMmsTimersResponse
     */
    public function listMmsTimers($sourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMmsTimersWithOptions($sourceId, $request, $headers, $runtime);
    }

    /**
     * Queries the job instances in a specified project that may benefit from the materialized view recommendation by using paging.
     *
     * @param request - ListMvRecommendationJobInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMvRecommendationJobInfoResponse
     *
     * @param string                             $projectName
     * @param string                             $id
     * @param ListMvRecommendationJobInfoRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return ListMvRecommendationJobInfoResponse
     */
    public function listMvRecommendationJobInfoWithOptions($projectName, $id, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMvRecommendationJobInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/' . Url::percentEncode($projectName) . '/mvRecommendations/' . Url::percentEncode($id) . '/jobs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMvRecommendationJobInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the job instances in a specified project that may benefit from the materialized view recommendation by using paging.
     *
     * @param request - ListMvRecommendationJobInfoRequest
     *
     * @returns ListMvRecommendationJobInfoResponse
     *
     * @param string                             $projectName
     * @param string                             $id
     * @param ListMvRecommendationJobInfoRequest $request
     *
     * @return ListMvRecommendationJobInfoResponse
     */
    public function listMvRecommendationJobInfo($projectName, $id, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMvRecommendationJobInfoWithOptions($projectName, $id, $request, $headers, $runtime);
    }

    /**
     * Queries the materialized view recommendations for the current tenant by using paging. You can filter the results by analysis date and query operation type.
     *
     * @param request - ListMvRecommendationsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMvRecommendationsResponse
     *
     * @param ListMvRecommendationsRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListMvRecommendationsResponse
     */
    public function listMvRecommendationsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->order) {
            @$query['order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->sortField) {
            @$query['sortField'] = $request->sortField;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMvRecommendations',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/mvRecommendations/projects',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMvRecommendationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the materialized view recommendations for the current tenant by using paging. You can filter the results by analysis date and query operation type.
     *
     * @param request - ListMvRecommendationsRequest
     *
     * @returns ListMvRecommendationsResponse
     *
     * @param ListMvRecommendationsRequest $request
     *
     * @return ListMvRecommendationsResponse
     */
    public function listMvRecommendations($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMvRecommendationsWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paged query on the materialized view recommendations associated with a specified project. You can filter the paging results by analysis date and query operation type.
     *
     * @param request - ListMvRecommendationsByProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMvRecommendationsByProjectResponse
     *
     * @param string                                $projectName
     * @param ListMvRecommendationsByProjectRequest $request
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return ListMvRecommendationsByProjectResponse
     */
    public function listMvRecommendationsByProjectWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->order) {
            @$query['order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->sortField) {
            @$query['sortField'] = $request->sortField;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMvRecommendationsByProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/mvRecommendations/projects/' . Url::percentEncode($projectName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMvRecommendationsByProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query on the materialized view recommendations associated with a specified project. You can filter the paging results by analysis date and query operation type.
     *
     * @param request - ListMvRecommendationsByProjectRequest
     *
     * @returns ListMvRecommendationsByProjectResponse
     *
     * @param string                                $projectName
     * @param ListMvRecommendationsByProjectRequest $request
     *
     * @return ListMvRecommendationsByProjectResponse
     */
    public function listMvRecommendationsByProject($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMvRecommendationsByProjectWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Queries the watchlist of the current caller. You can filter the results by resource type. If no watched resources match the filter conditions, an empty list is returned.
     *
     * @param tmpReq - ListMyFocusResourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMyFocusResourceResponse
     *
     * @param ListMyFocusResourceRequest $tmpReq
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListMyFocusResourceResponse
     */
    public function listMyFocusResourceWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListMyFocusResourceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->resTypes) {
            $request->resTypesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resTypes, 'resTypes', 'json');
        }

        $query = [];
        if (null !== $request->resTypesShrink) {
            @$query['resTypes'] = $request->resTypesShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMyFocusResource',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/myFocusResource',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMyFocusResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the watchlist of the current caller. You can filter the results by resource type. If no watched resources match the filter conditions, an empty list is returned.
     *
     * @param request - ListMyFocusResourceRequest
     *
     * @returns ListMyFocusResourceResponse
     *
     * @param ListMyFocusResourceRequest $request
     *
     * @return ListMyFocusResourceResponse
     */
    public function listMyFocusResource($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMyFocusResourceWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the network connectivity of the current tenant in a specified region and returns the connectivity name, type, status, and associated VPC. To retrieve the connectivity configuration, invoke GetNetworkLink.
     *
     * @param request - ListNetworkLinksRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNetworkLinksResponse
     *
     * @param ListNetworkLinksRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListNetworkLinksResponse
     */
    public function listNetworkLinksWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListNetworkLinks',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/networklinks',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListNetworkLinksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the network connectivity of the current tenant in a specified region and returns the connectivity name, type, status, and associated VPC. To retrieve the connectivity configuration, invoke GetNetworkLink.
     *
     * @param request - ListNetworkLinksRequest
     *
     * @returns ListNetworkLinksResponse
     *
     * @param ListNetworkLinksRequest $request
     *
     * @return ListNetworkLinksResponse
     */
    public function listNetworkLinks($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listNetworkLinksWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the accessible internet addresses configured for a specified MaxCompute project.
     *
     * @param request - ListOutboundInternetAddressRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOutboundInternetAddressResponse
     *
     * @param string                             $projectName
     * @param ListOutboundInternetAddressRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return ListOutboundInternetAddressResponse
     */
    public function listOutboundInternetAddressWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListOutboundInternetAddress',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/outboundInternetAddress',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListOutboundInternetAddressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the accessible internet addresses configured for a specified MaxCompute project.
     *
     * @param request - ListOutboundInternetAddressRequest
     *
     * @returns ListOutboundInternetAddressResponse
     *
     * @param string                             $projectName
     * @param ListOutboundInternetAddressRequest $request
     *
     * @return ListOutboundInternetAddressResponse
     */
    public function listOutboundInternetAddress($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listOutboundInternetAddressWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the list of packages in a MaxCompute project.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPackagesResponse
     *
     * @param string         $projectName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ListPackagesResponse
     */
    public function listPackagesWithOptions($projectName, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListPackages',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/packages',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPackagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of packages in a MaxCompute project.
     *
     * @returns ListPackagesResponse
     *
     * @param string $projectName
     *
     * @return ListPackagesResponse
     */
    public function listPackages($projectName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPackagesWithOptions($projectName, $headers, $runtime);
    }

    /**
     * 查看周期性任务作业列表.
     *
     * @param request - ListPeriodicTaskJobsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPeriodicTaskJobsResponse
     *
     * @param string                      $project
     * @param string                      $name
     * @param ListPeriodicTaskJobsRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListPeriodicTaskJobsResponse
     */
    public function listPeriodicTaskJobsWithOptions($project, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->marker) {
            @$query['marker'] = $request->marker;
        }

        if (null !== $request->maxItem) {
            @$query['maxItem'] = $request->maxItem;
        }

        if (null !== $request->order) {
            @$query['order'] = $request->order;
        }

        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        if (null !== $request->sortField) {
            @$query['sortField'] = $request->sortField;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPeriodicTaskJobs',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($project) . '/periodicTasks/' . Url::percentEncode($name) . '/jobs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPeriodicTaskJobsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查看周期性任务作业列表.
     *
     * @param request - ListPeriodicTaskJobsRequest
     *
     * @returns ListPeriodicTaskJobsResponse
     *
     * @param string                      $project
     * @param string                      $name
     * @param ListPeriodicTaskJobsRequest $request
     *
     * @return ListPeriodicTaskJobsResponse
     */
    public function listPeriodicTaskJobs($project, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPeriodicTaskJobsWithOptions($project, $name, $request, $headers, $runtime);
    }

    /**
     * 查看周期性任务列表.
     *
     * @param request - ListPeriodicTasksRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPeriodicTasksResponse
     *
     * @param string                   $project
     * @param ListPeriodicTasksRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListPeriodicTasksResponse
     */
    public function listPeriodicTasksWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->marker) {
            @$query['marker'] = $request->marker;
        }

        if (null !== $request->maxItem) {
            @$query['maxItem'] = $request->maxItem;
        }

        if (null !== $request->order) {
            @$query['order'] = $request->order;
        }

        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        if (null !== $request->sortField) {
            @$query['sortField'] = $request->sortField;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->taskNamePrefix) {
            @$query['taskNamePrefix'] = $request->taskNamePrefix;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPeriodicTasks',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($project) . '/periodicTasks',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPeriodicTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查看周期性任务列表.
     *
     * @param request - ListPeriodicTasksRequest
     *
     * @returns ListPeriodicTasksResponse
     *
     * @param string                   $project
     * @param ListPeriodicTasksRequest $request
     *
     * @return ListPeriodicTasksResponse
     */
    public function listPeriodicTasks($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPeriodicTasksWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists the disaster recovery transition progress of disaster recovery projects.
     *
     * @param request - ListProjectDrProgressRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListProjectDrProgressResponse
     *
     * @param ListProjectDrProgressRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListProjectDrProgressResponse
     */
    public function listProjectDrProgressWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListProjectDrProgress',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/disasterRecoveriesProgress',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListProjectDrProgressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the disaster recovery transition progress of disaster recovery projects.
     *
     * @param request - ListProjectDrProgressRequest
     *
     * @returns ListProjectDrProgressResponse
     *
     * @param ListProjectDrProgressRequest $request
     *
     * @return ListProjectDrProgressResponse
     */
    public function listProjectDrProgress($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listProjectDrProgressWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paged query for materialized view recommendations in a specified project. You can further filter the paging results by the source tables involved in the recommended queries.
     *
     * @param request - ListProjectMvRecommendationsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListProjectMvRecommendationsResponse
     *
     * @param string                              $projectName
     * @param ListProjectMvRecommendationsRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return ListProjectMvRecommendationsResponse
     */
    public function listProjectMvRecommendationsWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->order) {
            @$query['order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->sortField) {
            @$query['sortField'] = $request->sortField;
        }

        if (null !== $request->tableName) {
            @$query['tableName'] = $request->tableName;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListProjectMvRecommendations',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/' . Url::percentEncode($projectName) . '/mvRecommendations',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListProjectMvRecommendationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query for materialized view recommendations in a specified project. You can further filter the paging results by the source tables involved in the recommended queries.
     *
     * @param request - ListProjectMvRecommendationsRequest
     *
     * @returns ListProjectMvRecommendationsResponse
     *
     * @param string                              $projectName
     * @param ListProjectMvRecommendationsRequest $request
     *
     * @return ListProjectMvRecommendationsResponse
     */
    public function listProjectMvRecommendations($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listProjectMvRecommendationsWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the list of users in a project.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListProjectUsersResponse
     *
     * @param string         $projectName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ListProjectUsersResponse
     */
    public function listProjectUsersWithOptions($projectName, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListProjectUsers',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/users',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListProjectUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of users in a project.
     *
     * @returns ListProjectUsersResponse
     *
     * @param string $projectName
     *
     * @return ListProjectUsersResponse
     */
    public function listProjectUsers($projectName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listProjectUsersWithOptions($projectName, $headers, $runtime);
    }

    /**
     * Retrieves a list of MaxCompute projects.
     *
     * @param request - ListProjectsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListProjectsResponse
     *
     * @param ListProjectsRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListProjectsResponse
     */
    public function listProjectsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->listSystemCatalog) {
            @$query['listSystemCatalog'] = $request->listSystemCatalog;
        }

        if (null !== $request->marker) {
            @$query['marker'] = $request->marker;
        }

        if (null !== $request->maxItem) {
            @$query['maxItem'] = $request->maxItem;
        }

        if (null !== $request->prefix) {
            @$query['prefix'] = $request->prefix;
        }

        if (null !== $request->quotaName) {
            @$query['quotaName'] = $request->quotaName;
        }

        if (null !== $request->quotaNickName) {
            @$query['quotaNickName'] = $request->quotaNickName;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->saleTags) {
            @$query['saleTags'] = $request->saleTags;
        }

        if (null !== $request->sortBy) {
            @$query['sortBy'] = $request->sortBy;
        }

        if (null !== $request->sortOrder) {
            @$query['sortOrder'] = $request->sortOrder;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListProjects',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListProjectsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of MaxCompute projects.
     *
     * @param request - ListProjectsRequest
     *
     * @returns ListProjectsResponse
     *
     * @param ListProjectsRequest $request
     *
     * @return ListProjectsResponse
     */
    public function listProjects($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listProjectsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the names of the routing rules configured for a specified sub-quota of the current tenant in the requested region.
     *
     * @param request - ListQuotaRoutingRulesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListQuotaRoutingRulesResponse
     *
     * @param ListQuotaRoutingRulesRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListQuotaRoutingRulesResponse
     */
    public function listQuotaRoutingRulesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pathType) {
            @$query['pathType'] = $request->pathType;
        }

        if (null !== $request->quotaPath) {
            @$query['quotaPath'] = $request->quotaPath;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListQuotaRoutingRules',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotaRoutingRules',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListQuotaRoutingRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the names of the routing rules configured for a specified sub-quota of the current tenant in the requested region.
     *
     * @param request - ListQuotaRoutingRulesRequest
     *
     * @returns ListQuotaRoutingRulesResponse
     *
     * @param ListQuotaRoutingRulesRequest $request
     *
     * @return ListQuotaRoutingRulesResponse
     */
    public function listQuotaRoutingRules($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listQuotaRoutingRulesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of quotas.
     *
     * @param request - ListQuotasRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListQuotasResponse
     *
     * @param ListQuotasRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return ListQuotasResponse
     */
    public function listQuotasWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->billingType) {
            @$query['billingType'] = $request->billingType;
        }

        if (null !== $request->marker) {
            @$query['marker'] = $request->marker;
        }

        if (null !== $request->maxItem) {
            @$query['maxItem'] = $request->maxItem;
        }

        if (null !== $request->productId) {
            @$query['productId'] = $request->productId;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->saleTags) {
            @$query['saleTags'] = $request->saleTags;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListQuotas',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListQuotasResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of quotas.
     *
     * @param request - ListQuotasRequest
     *
     * @returns ListQuotasResponse
     *
     * @param ListQuotasRequest $request
     *
     * @return ListQuotasResponse
     */
    public function listQuotas($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listQuotasWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries existing plans under a specified quota and returns the plan names, creation time, and quota configurations. You can use the returned plan names to update plans or configure scheduling.
     *
     * @param request - ListQuotasPlansRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListQuotasPlansResponse
     *
     * @param string                 $nickname
     * @param ListQuotasPlansRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListQuotasPlansResponse
     */
    public function listQuotasPlansWithOptions($nickname, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListQuotasPlans',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/plans',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListQuotasPlansResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries existing plans under a specified quota and returns the plan names, creation time, and quota configurations. You can use the returned plan names to update plans or configure scheduling.
     *
     * @param request - ListQuotasPlansRequest
     *
     * @returns ListQuotasPlansResponse
     *
     * @param string                 $nickname
     * @param ListQuotasPlansRequest $request
     *
     * @return ListQuotasPlansResponse
     */
    public function listQuotasPlans($nickname, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listQuotasPlansWithOptions($nickname, $request, $headers, $runtime);
    }

    /**
     * Queries the MaxCompute resource plans and the instance status of resource plan instances that belong to the current Alibaba Cloud account.
     *
     * @param request - ListResourcePackageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListResourcePackageResponse
     *
     * @param ListResourcePackageRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListResourcePackageResponse
     */
    public function listResourcePackageWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListResourcePackage',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/resourcePackages/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListResourcePackageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the MaxCompute resource plans and the instance status of resource plan instances that belong to the current Alibaba Cloud account.
     *
     * @param request - ListResourcePackageRequest
     *
     * @returns ListResourcePackageResponse
     *
     * @param ListResourcePackageRequest $request
     *
     * @return ListResourcePackageResponse
     */
    public function listResourcePackage($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listResourcePackageWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of resources in a MaxCompute project.
     *
     * @param request - ListResourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListResourcesResponse
     *
     * @param string               $projectName
     * @param ListResourcesRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListResourcesResponse
     */
    public function listResourcesWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->marker) {
            @$query['marker'] = $request->marker;
        }

        if (null !== $request->maxItem) {
            @$query['maxItem'] = $request->maxItem;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->schemaName) {
            @$query['schemaName'] = $request->schemaName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListResources',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/resources',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of resources in a MaxCompute project.
     *
     * @param request - ListResourcesRequest
     *
     * @returns ListResourcesResponse
     *
     * @param string               $projectName
     * @param ListResourcesRequest $request
     *
     * @return ListResourcesResponse
     */
    public function listResources($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listResourcesWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the list of project-level roles in a MaxCompute project.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRolesResponse
     *
     * @param string         $projectName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ListRolesResponse
     */
    public function listRolesWithOptions($projectName, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListRoles',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/roles',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListRolesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of project-level roles in a MaxCompute project.
     *
     * @returns ListRolesResponse
     *
     * @param string $projectName
     *
     * @return ListRolesResponse
     */
    public function listRoles($projectName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listRolesWithOptions($projectName, $headers, $runtime);
    }

    /**
     * Queries a list of schemas in a project. You can filter the schemas by name prefix and use a pagination cursor to retrieve subsequent results.
     *
     * @param request - ListSchemasRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSchemasResponse
     *
     * @param string             $projectName
     * @param ListSchemasRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListSchemasResponse
     */
    public function listSchemasWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->marker) {
            @$query['marker'] = $request->marker;
        }

        if (null !== $request->maxItem) {
            @$query['maxItem'] = $request->maxItem;
        }

        if (null !== $request->prefix) {
            @$query['prefix'] = $request->prefix;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSchemas',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/schemas',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSchemasResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of schemas in a project. You can filter the schemas by name prefix and use a pagination cursor to retrieve subsequent results.
     *
     * @param request - ListSchemasRequest
     *
     * @returns ListSchemasResponse
     *
     * @param string             $projectName
     * @param ListSchemasRequest $request
     *
     * @return ListSchemasResponse
     */
    public function listSchemas($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSchemasWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * 查看相似性作业列表.
     *
     * @param request - ListSimilarJobInfosRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSimilarJobInfosResponse
     *
     * @param ListSimilarJobInfosRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListSimilarJobInfosResponse
     */
    public function listSimilarJobInfosWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ascOrder) {
            @$query['ascOrder'] = $request->ascOrder;
        }

        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->id) {
            @$query['id'] = $request->id;
        }

        if (null !== $request->instanceId) {
            @$query['instanceId'] = $request->instanceId;
        }

        if (null !== $request->orderColumn) {
            @$query['orderColumn'] = $request->orderColumn;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSimilarJobInfos',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobs/similarJobs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSimilarJobInfosResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 查看相似性作业列表.
     *
     * @param request - ListSimilarJobInfosRequest
     *
     * @returns ListSimilarJobInfosResponse
     *
     * @param ListSimilarJobInfosRequest $request
     *
     * @return ListSimilarJobInfosResponse
     */
    public function listSimilarJobInfos($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSimilarJobInfosWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the storage details of each partition in a partitioned table within a specified MaxCompute project.
     *
     * @param tmpReq - ListStoragePartitionsInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListStoragePartitionsInfoResponse
     *
     * @param string                           $project
     * @param string                           $table
     * @param ListStoragePartitionsInfoRequest $tmpReq
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return ListStoragePartitionsInfoResponse
     */
    public function listStoragePartitionsInfoWithOptions($project, $table, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListStoragePartitionsInfoShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->types) {
            $request->typesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->types, 'types', 'simple');
        }

        $query = [];
        if (null !== $request->ascOrder) {
            @$query['ascOrder'] = $request->ascOrder;
        }

        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        if (null !== $request->orderColumn) {
            @$query['orderColumn'] = $request->orderColumn;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->partitionPrefix) {
            @$query['partitionPrefix'] = $request->partitionPrefix;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        if (null !== $request->typesShrink) {
            @$query['types'] = $request->typesShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListStoragePartitionsInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/analysis/storage/projects/' . Url::percentEncode($project) . '/tables/' . Url::percentEncode($table) . '/partitionsInfo',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListStoragePartitionsInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the storage details of each partition in a partitioned table within a specified MaxCompute project.
     *
     * @param request - ListStoragePartitionsInfoRequest
     *
     * @returns ListStoragePartitionsInfoResponse
     *
     * @param string                           $project
     * @param string                           $table
     * @param ListStoragePartitionsInfoRequest $request
     *
     * @return ListStoragePartitionsInfoResponse
     */
    public function listStoragePartitionsInfo($project, $table, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listStoragePartitionsInfoWithOptions($project, $table, $request, $headers, $runtime);
    }

    /**
     * Retrieves the storage details of a project.
     *
     * @param request - ListStorageProjectsInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListStorageProjectsInfoResponse
     *
     * @param ListStorageProjectsInfoRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ListStorageProjectsInfoResponse
     */
    public function listStorageProjectsInfoWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ascOrder) {
            @$query['ascOrder'] = $request->ascOrder;
        }

        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        if (null !== $request->orderColumn) {
            @$query['orderColumn'] = $request->orderColumn;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->projectPrefix) {
            @$query['projectPrefix'] = $request->projectPrefix;
        }

        if (null !== $request->recentDays) {
            @$query['recentDays'] = $request->recentDays;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListStorageProjectsInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/analysis/storage/projectsInfo',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListStorageProjectsInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the storage details of a project.
     *
     * @param request - ListStorageProjectsInfoRequest
     *
     * @returns ListStorageProjectsInfoResponse
     *
     * @param ListStorageProjectsInfoRequest $request
     *
     * @return ListStorageProjectsInfoResponse
     */
    public function listStorageProjectsInfo($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listStorageProjectsInfoWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the table storage details within a MaxCompute project and schema for a specified statistical date. Supports filtering by table name and storage type, and returns paginated results. The response includes storage usage, file count, access volume, and the storage change rate compared to historical snapshots.
     *
     * @param tmpReq - ListStorageTablesInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListStorageTablesInfoResponse
     *
     * @param string                       $project
     * @param ListStorageTablesInfoRequest $tmpReq
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListStorageTablesInfoResponse
     */
    public function listStorageTablesInfoWithOptions($project, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListStorageTablesInfoShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->types) {
            $request->typesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->types, 'types', 'simple');
        }

        $query = [];
        if (null !== $request->ascOrder) {
            @$query['ascOrder'] = $request->ascOrder;
        }

        if (null !== $request->date) {
            @$query['date'] = $request->date;
        }

        if (null !== $request->orderColumn) {
            @$query['orderColumn'] = $request->orderColumn;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->recentDays) {
            @$query['recentDays'] = $request->recentDays;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->schema) {
            @$query['schema'] = $request->schema;
        }

        if (null !== $request->tablePrefix) {
            @$query['tablePrefix'] = $request->tablePrefix;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        if (null !== $request->typesShrink) {
            @$query['types'] = $request->typesShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListStorageTablesInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/analysis/storage/projects/' . Url::percentEncode($project) . '/tablesInfo',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListStorageTablesInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the table storage details within a MaxCompute project and schema for a specified statistical date. Supports filtering by table name and storage type, and returns paginated results. The response includes storage usage, file count, access volume, and the storage change rate compared to historical snapshots.
     *
     * @param request - ListStorageTablesInfoRequest
     *
     * @returns ListStorageTablesInfoResponse
     *
     * @param string                       $project
     * @param ListStorageTablesInfoRequest $request
     *
     * @return ListStorageTablesInfoResponse
     */
    public function listStorageTablesInfo($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listStorageTablesInfoWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Queries the partitions of a specified table. You can filter results by partition specification and use a pagination cursor to retrieve subsequent results.
     *
     * @param request - ListTablePartitionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTablePartitionsResponse
     *
     * @param string                     $projectName
     * @param string                     $tableName
     * @param ListTablePartitionsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListTablePartitionsResponse
     */
    public function listTablePartitionsWithOptions($projectName, $tableName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->marker) {
            @$query['marker'] = $request->marker;
        }

        if (null !== $request->maxItem) {
            @$query['maxItem'] = $request->maxItem;
        }

        if (null !== $request->partitionSpec) {
            @$query['partitionSpec'] = $request->partitionSpec;
        }

        if (null !== $request->schemaName) {
            @$query['schemaName'] = $request->schemaName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTablePartitions',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/tables/' . Url::percentEncode($tableName) . '/partitions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTablePartitionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the partitions of a specified table. You can filter results by partition specification and use a pagination cursor to retrieve subsequent results.
     *
     * @param request - ListTablePartitionsRequest
     *
     * @returns ListTablePartitionsResponse
     *
     * @param string                     $projectName
     * @param string                     $tableName
     * @param ListTablePartitionsRequest $request
     *
     * @return ListTablePartitionsResponse
     */
    public function listTablePartitions($projectName, $tableName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listTablePartitionsWithOptions($projectName, $tableName, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of tables in a MaxCompute project.
     *
     * @param request - ListTablesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTablesResponse
     *
     * @param string            $projectName
     * @param ListTablesRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return ListTablesResponse
     */
    public function listTablesWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->marker) {
            @$query['marker'] = $request->marker;
        }

        if (null !== $request->maxItem) {
            @$query['maxItem'] = $request->maxItem;
        }

        if (null !== $request->prefix) {
            @$query['prefix'] = $request->prefix;
        }

        if (null !== $request->schemaName) {
            @$query['schemaName'] = $request->schemaName;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTables',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/tables',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTablesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of tables in a MaxCompute project.
     *
     * @param request - ListTablesRequest
     *
     * @returns ListTablesResponse
     *
     * @param string            $projectName
     * @param ListTablesRequest $request
     *
     * @return ListTablesResponse
     */
    public function listTables($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listTablesWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Queries the tag bindings of MaxCompute resources by region and resource type. You can filter the results by resource ID or tag, and use NextToken to query the next page.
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
            $request->resourceIdShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceId, 'ResourceId', 'simple');
        }

        if (null !== $tmpReq->tag) {
            $request->tagShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tag, 'Tag', 'json');
        }

        $query = [];
        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceIdShrink) {
            @$query['ResourceId'] = $request->resourceIdShrink;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->tagShrink) {
            @$query['Tag'] = $request->tagShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTagResources',
            'version' => '2022-01-04',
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
     * Queries the tag bindings of MaxCompute resources by region and resource type. You can filter the results by resource ID or tag, and use NextToken to query the next page.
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
     * Queries resources bound to a project, or projects bound to a tenant resource. The server reads association details in parallel and returns the current page of results in a single call.
     *
     * @param request - ListTenantObjectBindingsByAsyncRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTenantObjectBindingsByAsyncResponse
     *
     * @param ListTenantObjectBindingsByAsyncRequest $request
     * @param string[]                               $headers
     * @param RuntimeOptions                         $runtime
     *
     * @return ListTenantObjectBindingsByAsyncResponse
     */
    public function listTenantObjectBindingsByAsyncWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->key) {
            @$query['key'] = $request->key;
        }

        if (null !== $request->marker) {
            @$query['marker'] = $request->marker;
        }

        if (null !== $request->maxItem) {
            @$query['maxItem'] = $request->maxItem;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTenantObjectBindingsByAsync',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/objectBindingsByAsync',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTenantObjectBindingsByAsyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries resources bound to a project, or projects bound to a tenant resource. The server reads association details in parallel and returns the current page of results in a single call.
     *
     * @param request - ListTenantObjectBindingsByAsyncRequest
     *
     * @returns ListTenantObjectBindingsByAsyncResponse
     *
     * @param ListTenantObjectBindingsByAsyncRequest $request
     *
     * @return ListTenantObjectBindingsByAsyncResponse
     */
    public function listTenantObjectBindingsByAsync($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listTenantObjectBindingsByAsyncWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the users and their granted tenant roles in a specified MaxCompute tenant.
     *
     * @param request - ListTenantUsersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTenantUsersResponse
     *
     * @param ListTenantUsersRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListTenantUsersResponse
     */
    public function listTenantUsersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTenantUsers',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/users',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTenantUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the users and their granted tenant roles in a specified MaxCompute tenant.
     *
     * @param request - ListTenantUsersRequest
     *
     * @returns ListTenantUsersResponse
     *
     * @param ListTenantUsersRequest $request
     *
     * @return ListTenantUsersResponse
     */
    public function listTenantUsers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listTenantUsersWithOptions($request, $headers, $runtime);
    }

    /**
     * @param tmpReq - ListTopJobInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTopJobInfoResponse
     *
     * @param string                $metric
     * @param ListTopJobInfoRequest $tmpReq
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ListTopJobInfoResponse
     */
    public function listTopJobInfoWithOptions($metric, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListTopJobInfoShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->projectList) {
            $request->projectListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->projectList, 'projectList', 'simple');
        }

        if (null !== $tmpReq->quotaNicknameList) {
            $request->quotaNicknameListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->quotaNicknameList, 'quotaNicknameList', 'simple');
        }

        $query = [];
        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->jobInfoType) {
            @$query['jobInfoType'] = $request->jobInfoType;
        }

        if (null !== $request->projectListShrink) {
            @$query['projectList'] = $request->projectListShrink;
        }

        if (null !== $request->quotaNicknameListShrink) {
            @$query['quotaNicknameList'] = $request->quotaNicknameListShrink;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        if (null !== $request->topN) {
            @$query['topN'] = $request->topN;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTopJobInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/analysis/job/' . Url::percentEncode($metric) . '/topN',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTopJobInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * @param request - ListTopJobInfoRequest
     *
     * @returns ListTopJobInfoResponse
     *
     * @param string                $metric
     * @param ListTopJobInfoRequest $request
     *
     * @return ListTopJobInfoResponse
     */
    public function listTopJobInfo($metric, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listTopJobInfoWithOptions($metric, $request, $headers, $runtime);
    }

    /**
     * Queries the MaxCompute user resources of the current account. You can filter the resources by billing method and region ID.
     *
     * @param request - ListUserResourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUserResourceResponse
     *
     * @param ListUserResourceRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListUserResourceResponse
     */
    public function listUserResourceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->billingMethod) {
            @$query['billingMethod'] = $request->billingMethod;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUserResource',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/userResources/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListUserResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the MaxCompute user resources of the current account. You can filter the resources by billing method and region ID.
     *
     * @param request - ListUserResourceRequest
     *
     * @returns ListUserResourceResponse
     *
     * @param ListUserResourceRequest $request
     *
     * @return ListUserResourceResponse
     */
    public function listUserResource($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listUserResourceWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves all users under a tenant.
     *
     * @param request - ListUsersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUsersResponse
     *
     * @param ListUsersRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return ListUsersResponse
     */
    public function listUsersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUsers',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/users',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves all users under a tenant.
     *
     * @param request - ListUsersRequest
     *
     * @returns ListUsersResponse
     *
     * @param ListUsersRequest $request
     *
     * @return ListUsersResponse
     */
    public function listUsers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listUsersWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the list of users bound to a project-level role.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUsersByRoleResponse
     *
     * @param string         $projectName
     * @param string         $roleName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ListUsersByRoleResponse
     */
    public function listUsersByRoleWithOptions($projectName, $roleName, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListUsersByRole',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/roles/' . Url::percentEncode($roleName) . '/users',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListUsersByRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of users bound to a project-level role.
     *
     * @returns ListUsersByRoleResponse
     *
     * @param string $projectName
     * @param string $roleName
     *
     * @return ListUsersByRoleResponse
     */
    public function listUsersByRole($projectName, $roleName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listUsersByRoleWithOptions($projectName, $roleName, $headers, $runtime);
    }

    /**
     * Queries the members of a project along with their user IDs and names. To filter by user conditions and paginate the results, use PageQueryProjectUserInfo.
     *
     * @param request - ListUsersInfoByProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUsersInfoByProjectResponse
     *
     * @param string                        $projectName
     * @param ListUsersInfoByProjectRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ListUsersInfoByProjectResponse
     */
    public function listUsersInfoByProjectWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->marker) {
            @$query['marker'] = $request->marker;
        }

        if (null !== $request->maxItem) {
            @$query['maxItem'] = $request->maxItem;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUsersInfoByProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/usersInfo',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListUsersInfoByProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the members of a project along with their user IDs and names. To filter by user conditions and paginate the results, use PageQueryProjectUserInfo.
     *
     * @param request - ListUsersInfoByProjectRequest
     *
     * @returns ListUsersInfoByProjectResponse
     *
     * @param string                        $projectName
     * @param ListUsersInfoByProjectRequest $request
     *
     * @return ListUsersInfoByProjectResponse
     */
    public function listUsersInfoByProject($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listUsersInfoByProjectWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Queries the vSwitch zones supported in a specified region for configuring external server networks. If the region is omitted, the region of the current request is used.
     *
     * @param request - ListVswZonesByRegionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListVswZonesByRegionResponse
     *
     * @param ListVswZonesByRegionRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListVswZonesByRegionResponse
     */
    public function listVswZonesByRegionWithOptions($request, $headers, $runtime)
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
            'action' => 'ListVswZonesByRegion',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/listVswZonesByRegion',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListVswZonesByRegionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the vSwitch zones supported in a specified region for configuring external server networks. If the region is omitted, the region of the current request is used.
     *
     * @param request - ListVswZonesByRegionRequest
     *
     * @returns ListVswZonesByRegionResponse
     *
     * @param ListVswZonesByRegionRequest $request
     *
     * @return ListVswZonesByRegionResponse
     */
    public function listVswZonesByRegion($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listVswZonesByRegionWithOptions($request, $headers, $runtime);
    }

    /**
     * Forwards supported requests to a Livy server in the Running state for the current calling user. Determines the result of the Livy request based on the data.code field in the response.
     *
     * @remarks
     * Retrieves instances that require cost analysis.
     *
     * @param request - LivyProxyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns LivyProxyResponse
     *
     * @param string           $livyServerName
     * @param LivyProxyRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return LivyProxyResponse
     */
    public function livyProxyWithOptions($livyServerName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->body) {
            @$body['body'] = $request->body;
        }

        if (null !== $request->headers) {
            @$body['headers'] = $request->headers;
        }

        if (null !== $request->method) {
            @$body['method'] = $request->method;
        }

        if (null !== $request->uri) {
            @$body['uri'] = $request->uri;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'LivyProxy',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/livyserver/' . Url::percentEncode($livyServerName) . '/livy-proxy',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return LivyProxyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Forwards supported requests to a Livy server in the Running state for the current calling user. Determines the result of the Livy request based on the data.code field in the response.
     *
     * @remarks
     * Retrieves instances that require cost analysis.
     *
     * @param request - LivyProxyRequest
     *
     * @returns LivyProxyResponse
     *
     * @param string           $livyServerName
     * @param LivyProxyRequest $request
     *
     * @return LivyProxyResponse
     */
    public function livyProxy($livyServerName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->livyProxyWithOptions($livyServerName, $request, $headers, $runtime);
    }

    /**
     * Queries job rerun prompts. Returns prompt messages and help links when a job falls back from MaxCompute SQL 2.0 to 1.0.
     *
     * @param tmpReq - MessageInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MessageInfoResponse
     *
     * @param string             $project
     * @param string             $instance
     * @param MessageInfoRequest $tmpReq
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return MessageInfoResponse
     */
    public function messageInfoWithOptions($project, $instance, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new MessageInfoShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->extendParams) {
            $request->extendParamsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->extendParams, 'extendParams', 'json');
        }

        if (null !== $tmpReq->subkeys) {
            $request->subkeysShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->subkeys, 'subkeys', 'json');
        }

        $query = [];
        if (null !== $request->accessId) {
            @$query['accessId'] = $request->accessId;
        }

        if (null !== $request->accessKey) {
            @$query['accessKey'] = $request->accessKey;
        }

        if (null !== $request->authType) {
            @$query['authType'] = $request->authType;
        }

        if (null !== $request->extendParamsShrink) {
            @$query['extendParams'] = $request->extendParamsShrink;
        }

        if (null !== $request->h) {
            @$query['h'] = $request->h;
        }

        if (null !== $request->instanceId) {
            @$query['instanceId'] = $request->instanceId;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->subkeysShrink) {
            @$query['subkeys'] = $request->subkeysShrink;
        }

        if (null !== $request->token) {
            @$query['token'] = $request->token;
        }

        if (null !== $request->yunKp) {
            @$query['yunKp'] = $request->yunKp;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'MessageInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/inner/logview/project/' . Url::percentEncode($project) . '/instance/' . Url::percentEncode($instance) . '/message',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return MessageInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries job rerun prompts. Returns prompt messages and help links when a job falls back from MaxCompute SQL 2.0 to 1.0.
     *
     * @param request - MessageInfoRequest
     *
     * @returns MessageInfoResponse
     *
     * @param string             $project
     * @param string             $instance
     * @param MessageInfoRequest $request
     *
     * @return MessageInfoResponse
     */
    public function messageInfo($project, $instance, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->messageInfoWithOptions($project, $instance, $request, $headers, $runtime);
    }

    /**
     * Forwards a request with the specified method, path, and parameters to MaxCompute Catalog and returns the catalog response. This operation can be used for semantic models, data scanning, and connections.
     *
     * @param request - OperateOdpsCatalogRequest
     * @param headers - OperateOdpsCatalogHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OperateOdpsCatalogResponse
     *
     * @param OperateOdpsCatalogRequest $request
     * @param OperateOdpsCatalogHeaders $headers
     * @param RuntimeOptions            $runtime
     *
     * @return OperateOdpsCatalogResponse
     */
    public function operateOdpsCatalogWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->body) {
            @$body['body'] = $request->body;
        }

        if (null !== $request->headers) {
            @$body['headers'] = $request->headers;
        }

        if (null !== $request->method) {
            @$body['method'] = $request->method;
        }

        if (null !== $request->pathName) {
            @$body['pathName'] = $request->pathName;
        }

        if (null !== $request->searchParams) {
            @$body['searchParams'] = $request->searchParams;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->akProven) {
            @$realHeaders['AkProven'] = '' . $headers->akProven;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'OperateOdpsCatalog',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/odpsCatalogs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return OperateOdpsCatalogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Forwards a request with the specified method, path, and parameters to MaxCompute Catalog and returns the catalog response. This operation can be used for semantic models, data scanning, and connections.
     *
     * @param request - OperateOdpsCatalogRequest
     *
     * @returns OperateOdpsCatalogResponse
     *
     * @param OperateOdpsCatalogRequest $request
     *
     * @return OperateOdpsCatalogResponse
     */
    public function operateOdpsCatalog($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new OperateOdpsCatalogHeaders([]);

        return $this->operateOdpsCatalogWithOptions($request, $headers, $runtime);
    }

    /**
     * Filters project members by name or user ID, sorts them by username, and returns a specified page. If both filter conditions are specified, members matching either condition are returned.
     *
     * @param request - PageQueryProjectUserInfoRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PageQueryProjectUserInfoResponse
     *
     * @param string                          $projectName
     * @param PageQueryProjectUserInfoRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return PageQueryProjectUserInfoResponse
     */
    public function pageQueryProjectUserInfoWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->userId) {
            @$query['userId'] = $request->userId;
        }

        if (null !== $request->userName) {
            @$query['userName'] = $request->userName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PageQueryProjectUserInfo',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/userInfo/pageQuery',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return PageQueryProjectUserInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Filters project members by name or user ID, sorts them by username, and returns a specified page. If both filter conditions are specified, members matching either condition are returned.
     *
     * @param request - PageQueryProjectUserInfoRequest
     *
     * @returns PageQueryProjectUserInfoResponse
     *
     * @param string                          $projectName
     * @param PageQueryProjectUserInfoRequest $request
     *
     * @return PageQueryProjectUserInfoResponse
     */
    public function pageQueryProjectUserInfo($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->pageQueryProjectUserInfoWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Queries partial data and column information of a specified table to view the table structure and sample results. You can specify the maximum number of rows to return.
     *
     * @param request - PreviewTableRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PreviewTableResponse
     *
     * @param string              $projectName
     * @param string              $tableName
     * @param PreviewTableRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return PreviewTableResponse
     */
    public function previewTableWithOptions($projectName, $tableName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxItem) {
            @$query['maxItem'] = $request->maxItem;
        }

        if (null !== $request->schemaName) {
            @$query['schemaName'] = $request->schemaName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PreviewTable',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/tables/' . Url::percentEncode($tableName) . '/rows',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return PreviewTableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries partial data and column information of a specified table to view the table structure and sample results. You can specify the maximum number of rows to return.
     *
     * @param request - PreviewTableRequest
     *
     * @returns PreviewTableResponse
     *
     * @param string              $projectName
     * @param string              $tableName
     * @param PreviewTableRequest $request
     *
     * @return PreviewTableResponse
     */
    public function previewTable($projectName, $tableName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->previewTableWithOptions($projectName, $tableName, $request, $headers, $runtime);
    }

    /**
     * Queries the data analytics graph. If the operation parameter is not specified, the full graph is returned based on the data source. If the operation parameter is specified, the corresponding incremental graph operation is executed, such as business domain query, node expansion, search, and data source directory.
     *
     * @param request - QueryDataAnalysisGraphRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryDataAnalysisGraphResponse
     *
     * @param QueryDataAnalysisGraphRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return QueryDataAnalysisGraphResponse
     */
    public function queryDataAnalysisGraphWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->datasourceId) {
            @$body['datasourceId'] = $request->datasourceId;
        }

        if (null !== $request->datasourceName) {
            @$body['datasourceName'] = $request->datasourceName;
        }

        if (null !== $request->datasourceType) {
            @$body['datasourceType'] = $request->datasourceType;
        }

        if (null !== $request->direction) {
            @$body['direction'] = $request->direction;
        }

        if (null !== $request->domain) {
            @$body['domain'] = $request->domain;
        }

        if (null !== $request->domainRootsOnly) {
            @$body['domainRootsOnly'] = $request->domainRootsOnly;
        }

        if (null !== $request->hops) {
            @$body['hops'] = $request->hops;
        }

        if (null !== $request->key) {
            @$body['key'] = $request->key;
        }

        if (null !== $request->label) {
            @$body['label'] = $request->label;
        }

        if (null !== $request->limit) {
            @$body['limit'] = $request->limit;
        }

        if (null !== $request->matchMode) {
            @$body['matchMode'] = $request->matchMode;
        }

        if (null !== $request->maxEdges) {
            @$body['maxEdges'] = $request->maxEdges;
        }

        if (null !== $request->maxNodes) {
            @$body['maxNodes'] = $request->maxNodes;
        }

        if (null !== $request->maxTaskRoots) {
            @$body['maxTaskRoots'] = $request->maxTaskRoots;
        }

        if (null !== $request->operation) {
            @$body['operation'] = $request->operation;
        }

        if (null !== $request->page) {
            @$body['page'] = $request->page;
        }

        if (null !== $request->query) {
            @$body['query'] = $request->query;
        }

        if (null !== $request->relationType) {
            @$body['relationType'] = $request->relationType;
        }

        if (null !== $request->scope) {
            @$body['scope'] = $request->scope;
        }

        if (null !== $request->size) {
            @$body['size'] = $request->size;
        }

        if (null !== $request->skeleton) {
            @$body['skeleton'] = $request->skeleton;
        }

        if (null !== $request->sourceKey) {
            @$body['sourceKey'] = $request->sourceKey;
        }

        if (null !== $request->targetKey) {
            @$body['targetKey'] = $request->targetKey;
        }

        if (null !== $request->taskRoots) {
            @$body['taskRoots'] = $request->taskRoots;
        }

        if (null !== $request->usageFilter) {
            @$body['usageFilter'] = $request->usageFilter;
        }

        if (null !== $request->view) {
            @$body['view'] = $request->view;
        }

        if (null !== $request->zone) {
            @$body['zone'] = $request->zone;
        }

        if (null !== $request->zoneMode) {
            @$body['zoneMode'] = $request->zoneMode;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryDataAnalysisGraph',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/ai/data-graphs/global-graph',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return QueryDataAnalysisGraphResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the data analytics graph. If the operation parameter is not specified, the full graph is returned based on the data source. If the operation parameter is specified, the corresponding incremental graph operation is executed, such as business domain query, node expansion, search, and data source directory.
     *
     * @param request - QueryDataAnalysisGraphRequest
     *
     * @returns QueryDataAnalysisGraphResponse
     *
     * @param QueryDataAnalysisGraphRequest $request
     *
     * @return QueryDataAnalysisGraphResponse
     */
    public function queryDataAnalysisGraph($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryDataAnalysisGraphWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the level-1 Tunnel slot usage or limit for the current tenant in the requested region, and returns a time-sampled metric series. The request body must contain at least an empty object.
     *
     * @param request - QueryParentTunnelMetricRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryParentTunnelMetricResponse
     *
     * @param string                         $metric
     * @param QueryParentTunnelMetricRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return QueryParentTunnelMetricResponse
     */
    public function queryParentTunnelMetricWithOptions($metric, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        if (null !== $request->strategy) {
            @$query['strategy'] = $request->strategy;
        }

        $body = [];
        if (null !== $request->groupList) {
            @$body['groupList'] = $request->groupList;
        }

        if (null !== $request->interval) {
            @$body['interval'] = $request->interval;
        }

        if (null !== $request->parentQuotaNickname) {
            @$body['parentQuotaNickname'] = $request->parentQuotaNickname;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryParentTunnelMetric',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/tunnel/' . Url::percentEncode($metric) . '/forParent',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return QueryParentTunnelMetricResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the level-1 Tunnel slot usage or limit for the current tenant in the requested region, and returns a time-sampled metric series. The request body must contain at least an empty object.
     *
     * @param request - QueryParentTunnelMetricRequest
     *
     * @returns QueryParentTunnelMetricResponse
     *
     * @param string                         $metric
     * @param QueryParentTunnelMetricRequest $request
     *
     * @return QueryParentTunnelMetricResponse
     */
    public function queryParentTunnelMetric($metric, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryParentTunnelMetricWithOptions($metric, $request, $headers, $runtime);
    }

    /**
     * Queries the information about a specified level-1 quota group.
     *
     * @param request - QueryQuotaRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryQuotaResponse
     *
     * @param string            $nickname
     * @param QueryQuotaRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return QueryQuotaResponse
     */
    public function queryQuotaWithOptions($nickname, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->akProven) {
            @$query['AkProven'] = $request->akProven;
        }

        if (null !== $request->mock) {
            @$query['mock'] = $request->mock;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryQuota',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/query',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return QueryQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the information about a specified level-1 quota group.
     *
     * @param request - QueryQuotaRequest
     *
     * @returns QueryQuotaResponse
     *
     * @param string            $nickname
     * @param QueryQuotaRequest $request
     *
     * @return QueryQuotaResponse
     */
    public function queryQuota($nickname, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryQuotaWithOptions($nickname, $request, $headers, $runtime);
    }

    /**
     * Queries the time series information of quota resource consumption.
     *
     * @param request - QueryQuotaMetricRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryQuotaMetricResponse
     *
     * @param string                  $metric
     * @param QueryQuotaMetricRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return QueryQuotaMetricResponse
     */
    public function queryQuotaMetricWithOptions($metric, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        if (null !== $request->strategy) {
            @$query['strategy'] = $request->strategy;
        }

        $body = [];
        if (null !== $request->interval) {
            @$body['interval'] = $request->interval;
        }

        if (null !== $request->nickname) {
            @$body['nickname'] = $request->nickname;
        }

        if (null !== $request->subMetric) {
            @$body['subMetric'] = $request->subMetric;
        }

        if (null !== $request->subQuotaNickname) {
            @$body['subQuotaNickname'] = $request->subQuotaNickname;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryQuotaMetric',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/quota/' . Url::percentEncode($metric) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return QueryQuotaMetricResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the time series information of quota resource consumption.
     *
     * @param request - QueryQuotaMetricRequest
     *
     * @returns QueryQuotaMetricResponse
     *
     * @param string                  $metric
     * @param QueryQuotaMetricRequest $request
     *
     * @return QueryQuotaMetricResponse
     */
    public function queryQuotaMetric($metric, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryQuotaMetricWithOptions($metric, $request, $headers, $runtime);
    }

    /**
     * Retrieves the time series metrics for storage data.
     *
     * @param request - QueryStorageMetricRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryStorageMetricResponse
     *
     * @param string                    $metric
     * @param QueryStorageMetricRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return QueryStorageMetricResponse
     */
    public function queryStorageMetricWithOptions($metric, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        $body = [];
        if (null !== $request->projectList) {
            @$body['projectList'] = $request->projectList;
        }

        if (null !== $request->typeList) {
            @$body['typeList'] = $request->typeList;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryStorageMetric',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/storage/' . Url::percentEncode($metric) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return QueryStorageMetricResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the time series metrics for storage data.
     *
     * @param request - QueryStorageMetricRequest
     *
     * @returns QueryStorageMetricResponse
     *
     * @param string                    $metric
     * @param QueryStorageMetricRequest $request
     *
     * @return QueryStorageMetricResponse
     */
    public function queryStorageMetric($metric, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryStorageMetricWithOptions($metric, $request, $headers, $runtime);
    }

    /**
     * Queries the metric data of the Tunnel data transfer service within a specified time range.
     *
     * @remarks
     * ## Request description
     * - This API supports querying various Tunnel metrics, including slot usage (slot_usage), maximum slot limit (slot_max), throughput (throughput), throughput speed (throughput_speed), and request count (request).
     * - startTime and endTime are required parameters, representing the start and end timestamps (in seconds) of the query time range, respectively.
     * - The metric parameter is also required and is used to specify the exact metric type to query.
     * - Depending on the metric value, additional filter parameters such as quotaNickname, project, tableList, operationList, codeList, groupList, and topN may be required to further refine the query conditions.
     * - Note that for certain specific metric values (for example, when groupList includes table or ip), you must specify the related project (project) and other required parameters, and the system will forcibly return the Top N results.
     * - The strategy parameter defines the data aggregation logic when the adaptive step size exceeds 60 seconds over a long time range. The default value is max.
     * - Make sure all provided parameters meet the requirements listed in the documentation to avoid request failures.
     *
     * @param request - QueryTunnelMetricRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryTunnelMetricResponse
     *
     * @param string                   $metric
     * @param QueryTunnelMetricRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return QueryTunnelMetricResponse
     */
    public function queryTunnelMetricWithOptions($metric, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        if (null !== $request->strategy) {
            @$query['strategy'] = $request->strategy;
        }

        $body = [];
        if (null !== $request->codeList) {
            @$body['codeList'] = $request->codeList;
        }

        if (null !== $request->groupList) {
            @$body['groupList'] = $request->groupList;
        }

        if (null !== $request->operationList) {
            @$body['operationList'] = $request->operationList;
        }

        if (null !== $request->project) {
            @$body['project'] = $request->project;
        }

        if (null !== $request->quotaNickname) {
            @$body['quotaNickname'] = $request->quotaNickname;
        }

        if (null !== $request->tableList) {
            @$body['tableList'] = $request->tableList;
        }

        if (null !== $request->topN) {
            @$body['topN'] = $request->topN;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryTunnelMetric',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/tunnel/' . Url::percentEncode($metric) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return QueryTunnelMetricResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the metric data of the Tunnel data transfer service within a specified time range.
     *
     * @remarks
     * ## Request description
     * - This API supports querying various Tunnel metrics, including slot usage (slot_usage), maximum slot limit (slot_max), throughput (throughput), throughput speed (throughput_speed), and request count (request).
     * - startTime and endTime are required parameters, representing the start and end timestamps (in seconds) of the query time range, respectively.
     * - The metric parameter is also required and is used to specify the exact metric type to query.
     * - Depending on the metric value, additional filter parameters such as quotaNickname, project, tableList, operationList, codeList, groupList, and topN may be required to further refine the query conditions.
     * - Note that for certain specific metric values (for example, when groupList includes table or ip), you must specify the related project (project) and other required parameters, and the system will forcibly return the Top N results.
     * - The strategy parameter defines the data aggregation logic when the adaptive step size exceeds 60 seconds over a long time range. The default value is max.
     * - Make sure all provided parameters meet the requirements listed in the documentation to avoid request failures.
     *
     * @param request - QueryTunnelMetricRequest
     *
     * @returns QueryTunnelMetricResponse
     *
     * @param string                   $metric
     * @param QueryTunnelMetricRequest $request
     *
     * @return QueryTunnelMetricResponse
     */
    public function queryTunnelMetric($metric, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryTunnelMetricWithOptions($metric, $request, $headers, $runtime);
    }

    /**
     * Queries the detailed data of the Tunnel data transfer service within a specified time range.
     *
     * @remarks
     * ## Request description
     * - This API supports querying various Tunnel metrics, including slot usage details (`slot_usage_detail`), throughput details (`throughput_detail`), and throughput summary (`throughput_summary`).
     * - The `quotaNickname` and `project` parameters cannot be empty at the same time.
     * - When `groupList` contains `table` or `ip`, the `project` parameter must be specified. If it contains `ip`, the `tableList` parameter must also be specified.
     * - `orderColumn` supports `maxValue`, `minValue`, `avgValue`, and `sumValue` (only applicable to `throughput_summary`). The default value is empty, which means no sorting is applied.
     * - The default value of `ascOrder` is `false`, which indicates descending order.
     * - The `limit` parameter defines the maximum number of returned results. The default value is 10, and the maximum value is 100.
     *
     * @param request - QueryTunnelMetricDetailRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryTunnelMetricDetailResponse
     *
     * @param string                         $metric
     * @param QueryTunnelMetricDetailRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return QueryTunnelMetricDetailResponse
     */
    public function queryTunnelMetricDetailWithOptions($metric, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        $body = [];
        if (null !== $request->ascOrder) {
            @$body['ascOrder'] = $request->ascOrder;
        }

        if (null !== $request->codeList) {
            @$body['codeList'] = $request->codeList;
        }

        if (null !== $request->groupList) {
            @$body['groupList'] = $request->groupList;
        }

        if (null !== $request->limit) {
            @$body['limit'] = $request->limit;
        }

        if (null !== $request->operationList) {
            @$body['operationList'] = $request->operationList;
        }

        if (null !== $request->orderColumn) {
            @$body['orderColumn'] = $request->orderColumn;
        }

        if (null !== $request->project) {
            @$body['project'] = $request->project;
        }

        if (null !== $request->quotaNickname) {
            @$body['quotaNickname'] = $request->quotaNickname;
        }

        if (null !== $request->tableList) {
            @$body['tableList'] = $request->tableList;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryTunnelMetricDetail',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/observations/tunnel/' . Url::percentEncode($metric) . '/detail',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return QueryTunnelMetricDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the detailed data of the Tunnel data transfer service within a specified time range.
     *
     * @remarks
     * ## Request description
     * - This API supports querying various Tunnel metrics, including slot usage details (`slot_usage_detail`), throughput details (`throughput_detail`), and throughput summary (`throughput_summary`).
     * - The `quotaNickname` and `project` parameters cannot be empty at the same time.
     * - When `groupList` contains `table` or `ip`, the `project` parameter must be specified. If it contains `ip`, the `tableList` parameter must also be specified.
     * - `orderColumn` supports `maxValue`, `minValue`, `avgValue`, and `sumValue` (only applicable to `throughput_summary`). The default value is empty, which means no sorting is applied.
     * - The default value of `ascOrder` is `false`, which indicates descending order.
     * - The `limit` parameter defines the maximum number of returned results. The default value is 10, and the maximum value is 100.
     *
     * @param request - QueryTunnelMetricDetailRequest
     *
     * @returns QueryTunnelMetricDetailResponse
     *
     * @param string                         $metric
     * @param QueryTunnelMetricDetailRequest $request
     *
     * @return QueryTunnelMetricDetailResponse
     */
    public function queryTunnelMetricDetail($metric, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryTunnelMetricDetailWithOptions($metric, $request, $headers, $runtime);
    }

    /**
     * Synchronizes the RAM user information of the current Alibaba Cloud account to the MaxCompute tenant. You can call this operation after adding new RAM users to the tenant.
     *
     * @param request - RefreshSubUsersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RefreshSubUsersResponse
     *
     * @param RefreshSubUsersRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return RefreshSubUsersResponse
     */
    public function refreshSubUsersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'RefreshSubUsers',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/user/refreshSubUsers',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RefreshSubUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Synchronizes the RAM user information of the current Alibaba Cloud account to the MaxCompute tenant. You can call this operation after adding new RAM users to the tenant.
     *
     * @param request - RefreshSubUsersRequest
     *
     * @returns RefreshSubUsersResponse
     *
     * @param RefreshSubUsersRequest $request
     *
     * @return RefreshSubUsersResponse
     */
    public function refreshSubUsers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->refreshSubUsersWithOptions($request, $headers, $runtime);
    }

    /**
     * Removes a custom image registered by the current tenant in MaxCompute by name.
     *
     * @param request - RemoveImageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveImageResponse
     *
     * @param string             $name
     * @param RemoveImageRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return RemoveImageResponse
     */
    public function removeImageWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'RemoveImage',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/images/' . Url::percentEncode($name) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RemoveImageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes a custom image registered by the current tenant in MaxCompute by name.
     *
     * @param request - RemoveImageRequest
     *
     * @returns RemoveImageResponse
     *
     * @param string             $name
     * @param RemoveImageRequest $request
     *
     * @return RemoveImageResponse
     */
    public function removeImage($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->removeImageWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Removes a specified project or quota from the watchlist of the current caller. It locates the watchlist entry based on the resource type and resource name without deleting the actual resource.
     *
     * @param request - RemoveMyFocusResourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveMyFocusResourceResponse
     *
     * @param RemoveMyFocusResourceRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return RemoveMyFocusResourceResponse
     */
    public function removeMyFocusResourceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->resName) {
            @$query['resName'] = $request->resName;
        }

        if (null !== $request->resType) {
            @$query['resType'] = $request->resType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveMyFocusResource',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/myFocusResource',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RemoveMyFocusResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes a specified project or quota from the watchlist of the current caller. It locates the watchlist entry based on the resource type and resource name without deleting the actual resource.
     *
     * @param request - RemoveMyFocusResourceRequest
     *
     * @returns RemoveMyFocusResourceResponse
     *
     * @param RemoveMyFocusResourceRequest $request
     *
     * @return RemoveMyFocusResourceResponse
     */
    public function removeMyFocusResource($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->removeMyFocusResourceWithOptions($request, $headers, $runtime);
    }

    /**
     * Removes the network connectivity of the current tenant by name. Before you delete the network connectivity, you can call GetNetworkLink to verify the target network connectivity.
     *
     * @param request - RemoveNetworkLinkRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveNetworkLinkResponse
     *
     * @param string                   $networkLinkName
     * @param RemoveNetworkLinkRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return RemoveNetworkLinkResponse
     */
    public function removeNetworkLinkWithOptions($networkLinkName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'RemoveNetworkLink',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/networklinks/' . Url::percentEncode($networkLinkName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RemoveNetworkLinkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes the network connectivity of the current tenant by name. Before you delete the network connectivity, you can call GetNetworkLink to verify the target network connectivity.
     *
     * @param request - RemoveNetworkLinkRequest
     *
     * @returns RemoveNetworkLinkResponse
     *
     * @param string                   $networkLinkName
     * @param RemoveNetworkLinkRequest $request
     *
     * @return RemoveNetworkLinkResponse
     */
    public function removeNetworkLink($networkLinkName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->removeNetworkLinkWithOptions($networkLinkName, $request, $headers, $runtime);
    }

    /**
     * Deletes a specified routing rule based on the sub-quota path and rule name.
     *
     * @param request - RemoveQuotaRoutingRuleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveQuotaRoutingRuleResponse
     *
     * @param string                        $ruleName
     * @param RemoveQuotaRoutingRuleRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return RemoveQuotaRoutingRuleResponse
     */
    public function removeQuotaRoutingRuleWithOptions($ruleName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pathType) {
            @$query['pathType'] = $request->pathType;
        }

        if (null !== $request->quotaPath) {
            @$query['quotaPath'] = $request->quotaPath;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveQuotaRoutingRule',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotaRoutingRules/' . Url::percentEncode($ruleName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RemoveQuotaRoutingRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified routing rule based on the sub-quota path and rule name.
     *
     * @param request - RemoveQuotaRoutingRuleRequest
     *
     * @returns RemoveQuotaRoutingRuleResponse
     *
     * @param string                        $ruleName
     * @param RemoveQuotaRoutingRuleRequest $request
     *
     * @return RemoveQuotaRoutingRuleResponse
     */
    public function removeQuotaRoutingRule($ruleName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->removeQuotaRoutingRuleWithOptions($ruleName, $request, $headers, $runtime);
    }

    /**
     * Removes a specified role from a specified MaxCompute tenant.
     *
     * @param request - RemoveTenantRoleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveTenantRoleResponse
     *
     * @param string                  $roleName
     * @param RemoveTenantRoleRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return RemoveTenantRoleResponse
     */
    public function removeTenantRoleWithOptions($roleName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveTenantRole',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/roles/' . Url::percentEncode($roleName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RemoveTenantRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes a specified role from a specified MaxCompute tenant.
     *
     * @param request - RemoveTenantRoleRequest
     *
     * @returns RemoveTenantRoleResponse
     *
     * @param string                  $roleName
     * @param RemoveTenantRoleRequest $request
     *
     * @return RemoveTenantRoleResponse
     */
    public function removeTenantRole($roleName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->removeTenantRoleWithOptions($roleName, $request, $headers, $runtime);
    }

    /**
     * Removes users from a specified MaxCompute tenant in batches by account ID.
     *
     * @param request - RemoveTenantUsersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveTenantUsersResponse
     *
     * @param RemoveTenantUsersRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return RemoveTenantUsersResponse
     */
    public function removeTenantUsersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'RemoveTenantUsers',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/users',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RemoveTenantUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes users from a specified MaxCompute tenant in batches by account ID.
     *
     * @param request - RemoveTenantUsersRequest
     *
     * @returns RemoveTenantUsersResponse
     *
     * @param RemoveTenantUsersRequest $request
     *
     * @return RemoveTenantUsersResponse
     */
    public function removeTenantUsers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->removeTenantUsersWithOptions($request, $headers, $runtime);
    }

    /**
     * Responds to pending confirmation actions (approvals) or clarification questions generated during an agent run to allow the agent to continue execution.
     *
     * @param request - RespondAgentActionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RespondAgentActionResponse
     *
     * @param RespondAgentActionRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return RespondAgentActionResponse
     */
    public function respondAgentActionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->actionId) {
            @$body['actionId'] = $request->actionId;
        }

        if (null !== $request->actionKind) {
            @$body['actionKind'] = $request->actionKind;
        }

        if (null !== $request->agentType) {
            @$body['agentType'] = $request->agentType;
        }

        if (null !== $request->conversationId) {
            @$body['conversationId'] = $request->conversationId;
        }

        if (null !== $request->decision) {
            @$body['decision'] = $request->decision;
        }

        if (null !== $request->freeText) {
            @$body['freeText'] = $request->freeText;
        }

        if (null !== $request->optionIds) {
            @$body['optionIds'] = $request->optionIds;
        }

        if (null !== $request->responseText) {
            @$body['responseText'] = $request->responseText;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RespondAgentAction',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/ai/chat/respond',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RespondAgentActionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Responds to pending confirmation actions (approvals) or clarification questions generated during an agent run to allow the agent to continue execution.
     *
     * @param request - RespondAgentActionRequest
     *
     * @returns RespondAgentActionResponse
     *
     * @param RespondAgentActionRequest $request
     *
     * @return RespondAgentActionResponse
     */
    public function respondAgentAction($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->respondAgentActionWithOptions($request, $headers, $runtime);
    }

    /**
     * Retries a data migration job.
     *
     * @remarks
     * ## Error codes and troubleshooting
     * ### `OBJECT_NOT_EXIST` (HTTP 404)
     * **Cause** The migration job to be retried is not found under the specified data source, or the job is not visible to the current caller.
     * **Solution** Use `ListMmsJobs` to verify that the `jobId` belongs to the current `sourceId`. Check the job status and destination before calling the retry operation.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RetryMmsJobResponse
     *
     * @param string         $sourceId
     * @param string         $jobId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return RetryMmsJobResponse
     */
    public function retryMmsJobWithOptions($sourceId, $jobId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'RetryMmsJob',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/jobs/' . Url::percentEncode($jobId) . '/retry',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RetryMmsJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retries a data migration job.
     *
     * @remarks
     * ## Error codes and troubleshooting
     * ### `OBJECT_NOT_EXIST` (HTTP 404)
     * **Cause** The migration job to be retried is not found under the specified data source, or the job is not visible to the current caller.
     * **Solution** Use `ListMmsJobs` to verify that the `jobId` belongs to the current `sourceId`. Check the job status and destination before calling the retry operation.
     *
     * @returns RetryMmsJobResponse
     *
     * @param string $sourceId
     * @param string $jobId
     *
     * @return RetryMmsJobResponse
     */
    public function retryMmsJob($sourceId, $jobId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->retryMmsJobWithOptions($sourceId, $jobId, $headers, $runtime);
    }

    /**
     * Retries a data migration task.
     *
     * @remarks
     * Before calling this operation, ensure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for the data transmission service.
     *
     * @param request - RetryMmsTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RetryMmsTaskResponse
     *
     * @param string              $sourceId
     * @param string              $taskId
     * @param RetryMmsTaskRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return RetryMmsTaskResponse
     */
    public function retryMmsTaskWithOptions($sourceId, $taskId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'RetryMmsTask',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/tasks/' . Url::percentEncode($taskId) . '/retry',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RetryMmsTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retries a data migration task.
     *
     * @remarks
     * Before calling this operation, ensure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for the data transmission service.
     *
     * @param request - RetryMmsTaskRequest
     *
     * @returns RetryMmsTaskResponse
     *
     * @param string              $sourceId
     * @param string              $taskId
     * @param RetryMmsTaskRequest $request
     *
     * @return RetryMmsTaskResponse
     */
    public function retryMmsTask($sourceId, $taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->retryMmsTaskWithOptions($sourceId, $taskId, $request, $headers, $runtime);
    }

    /**
     * Downloads the offline LogView file of a specified job instance. Returns a binary file as an attachment upon success. Save the response body as a file.
     *
     * @param tmpReq - SaveLogviewRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SaveLogviewResponse
     *
     * @param string             $project
     * @param string             $instance
     * @param SaveLogviewRequest $tmpReq
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return SaveLogviewResponse
     */
    public function saveLogviewWithOptions($project, $instance, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new SaveLogviewShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->extendParams) {
            $request->extendParamsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->extendParams, 'extendParams', 'json');
        }

        if (null !== $tmpReq->subkeys) {
            $request->subkeysShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->subkeys, 'subkeys', 'json');
        }

        $query = [];
        if (null !== $request->accessId) {
            @$query['accessId'] = $request->accessId;
        }

        if (null !== $request->accessKey) {
            @$query['accessKey'] = $request->accessKey;
        }

        if (null !== $request->authType) {
            @$query['authType'] = $request->authType;
        }

        if (null !== $request->extendParamsShrink) {
            @$query['extendParams'] = $request->extendParamsShrink;
        }

        if (null !== $request->h) {
            @$query['h'] = $request->h;
        }

        if (null !== $request->instanceId) {
            @$query['instanceId'] = $request->instanceId;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->subkeysShrink) {
            @$query['subkeys'] = $request->subkeysShrink;
        }

        if (null !== $request->token) {
            @$query['token'] = $request->token;
        }

        if (null !== $request->yunKp) {
            @$query['yunKp'] = $request->yunKp;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SaveLogview',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/inner/logview/project/' . Url::percentEncode($project) . '/instance/' . Url::percentEncode($instance) . '/save',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SaveLogviewResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Downloads the offline LogView file of a specified job instance. Returns a binary file as an attachment upon success. Save the response body as a file.
     *
     * @param request - SaveLogviewRequest
     *
     * @returns SaveLogviewResponse
     *
     * @param string             $project
     * @param string             $instance
     * @param SaveLogviewRequest $request
     *
     * @return SaveLogviewResponse
     */
    public function saveLogview($project, $instance, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->saveLogviewWithOptions($project, $instance, $request, $headers, $runtime);
    }

    /**
     * Sets the storage tiers for tables or partitions in batches within the same project. Returns the tables or partitions that failed to be processed along with the failure reasons. Returns an empty list if all operations succeed.
     *
     * @param request - SetTableStorageTierRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetTableStorageTierResponse
     *
     * @param string                     $projectName
     * @param SetTableStorageTierRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return SetTableStorageTierResponse
     */
    public function setTableStorageTierWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::toArray($request->body),
        ]);
        $params = new Params([
            'action' => 'SetTableStorageTier',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/tables/storageTier',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SetTableStorageTierResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the storage tiers for tables or partitions in batches within the same project. Returns the tables or partitions that failed to be processed along with the failure reasons. Returns an empty list if all operations succeed.
     *
     * @param request - SetTableStorageTierRequest
     *
     * @returns SetTableStorageTierResponse
     *
     * @param string                     $projectName
     * @param SetTableStorageTierRequest $request
     *
     * @return SetTableStorageTierResponse
     */
    public function setTableStorageTier($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->setTableStorageTierWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Starts a data migration job.
     *
     * @remarks
     * ## Error codes and troubleshooting
     * ### `OBJECT_NOT_EXIST` (HTTP 404)
     * **Cause** The specified data source or the migration job to be started cannot be found in the current call scope.
     * **Solution** Identify the object to check based on the `Message`. First, verify the `sourceId`, and then use `ListMmsJobs` to confirm that the `jobId` belongs to the data source.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartMmsJobResponse
     *
     * @param string         $sourceId
     * @param string         $jobId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StartMmsJobResponse
     */
    public function startMmsJobWithOptions($sourceId, $jobId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StartMmsJob',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/jobs/' . Url::percentEncode($jobId) . '/start',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StartMmsJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts a data migration job.
     *
     * @remarks
     * ## Error codes and troubleshooting
     * ### `OBJECT_NOT_EXIST` (HTTP 404)
     * **Cause** The specified data source or the migration job to be started cannot be found in the current call scope.
     * **Solution** Identify the object to check based on the `Message`. First, verify the `sourceId`, and then use `ListMmsJobs` to confirm that the `jobId` belongs to the data source.
     *
     * @returns StartMmsJobResponse
     *
     * @param string $sourceId
     * @param string $jobId
     *
     * @return StartMmsJobResponse
     */
    public function startMmsJob($sourceId, $jobId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startMmsJobWithOptions($sourceId, $jobId, $headers, $runtime);
    }

    /**
     * Stops a data migration job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopMmsJobResponse
     *
     * @param string         $sourceId
     * @param string         $jobId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StopMmsJobResponse
     */
    public function stopMmsJobWithOptions($sourceId, $jobId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StopMmsJob',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/jobs/' . Url::percentEncode($jobId) . '/stop',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StopMmsJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a data migration job.
     *
     * @returns StopMmsJobResponse
     *
     * @param string $sourceId
     * @param string $jobId
     *
     * @return StopMmsJobResponse
     */
    public function stopMmsJob($sourceId, $jobId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopMmsJobWithOptions($sourceId, $jobId, $headers, $runtime);
    }

    /**
     * Queries cost information by instance or billable item.
     *
     * @remarks
     * Queries cost information by instance or billable item.
     *
     * @param request - SumBillsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SumBillsResponse
     *
     * @param SumBillsRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return SumBillsResponse
     */
    public function sumBillsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->endDate) {
            @$body['endDate'] = $request->endDate;
        }

        if (null !== $request->projectNames) {
            @$body['projectNames'] = $request->projectNames;
        }

        if (null !== $request->startDate) {
            @$body['startDate'] = $request->startDate;
        }

        if (null !== $request->statsType) {
            @$body['statsType'] = $request->statsType;
        }

        if (null !== $request->topN) {
            @$body['topN'] = $request->topN;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SumBills',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/bills/sum',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SumBillsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries cost information by instance or billable item.
     *
     * @remarks
     * Queries cost information by instance or billable item.
     *
     * @param request - SumBillsRequest
     *
     * @returns SumBillsResponse
     *
     * @param SumBillsRequest $request
     *
     * @return SumBillsResponse
     */
    public function sumBills($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->sumBillsWithOptions($request, $headers, $runtime);
    }

    /**
     * Aggregates daily costs by instance or billing item.
     *
     * @remarks
     * Aggregates daily costs by instance or billing item.
     *
     * @param request - SumBillsByDateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SumBillsByDateResponse
     *
     * @param SumBillsByDateRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return SumBillsByDateResponse
     */
    public function sumBillsByDateWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->endDate) {
            @$body['endDate'] = $request->endDate;
        }

        if (null !== $request->projectNames) {
            @$body['projectNames'] = $request->projectNames;
        }

        if (null !== $request->startDate) {
            @$body['startDate'] = $request->startDate;
        }

        if (null !== $request->statsType) {
            @$body['statsType'] = $request->statsType;
        }

        if (null !== $request->topN) {
            @$body['topN'] = $request->topN;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SumBillsByDate',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/bills/sumByDate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SumBillsByDateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Aggregates daily costs by instance or billing item.
     *
     * @remarks
     * Aggregates daily costs by instance or billing item.
     *
     * @param request - SumBillsByDateRequest
     *
     * @returns SumBillsByDateResponse
     *
     * @param SumBillsByDateRequest $request
     *
     * @return SumBillsByDateResponse
     */
    public function sumBillsByDate($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->sumBillsByDateWithOptions($request, $headers, $runtime);
    }

    /**
     * Counts the number of usage records.
     *
     * @remarks
     * Counts the number of usage records.
     *
     * @param request - SumComputeMetricsByRecordRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SumComputeMetricsByRecordResponse
     *
     * @param SumComputeMetricsByRecordRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return SumComputeMetricsByRecordResponse
     */
    public function sumComputeMetricsByRecordWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->endDate) {
            @$body['endDate'] = $request->endDate;
        }

        if (null !== $request->projectNames) {
            @$body['projectNames'] = $request->projectNames;
        }

        if (null !== $request->startDate) {
            @$body['startDate'] = $request->startDate;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SumComputeMetricsByRecord',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/computeMetrics/sumByRecord',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SumComputeMetricsByRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Counts the number of usage records.
     *
     * @remarks
     * Counts the number of usage records.
     *
     * @param request - SumComputeMetricsByRecordRequest
     *
     * @returns SumComputeMetricsByRecordResponse
     *
     * @param SumComputeMetricsByRecordRequest $request
     *
     * @return SumComputeMetricsByRecordResponse
     */
    public function sumComputeMetricsByRecord($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->sumComputeMetricsByRecordWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the usage statistics of scan-based computing or CU-hour computing.
     *
     * @remarks
     * Queries the usage statistics of scan-based computing or CU-hour computing.
     *
     * @param request - SumComputeMetricsByUsageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SumComputeMetricsByUsageResponse
     *
     * @param SumComputeMetricsByUsageRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return SumComputeMetricsByUsageResponse
     */
    public function sumComputeMetricsByUsageWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->endDate) {
            @$body['endDate'] = $request->endDate;
        }

        if (null !== $request->projectNames) {
            @$body['projectNames'] = $request->projectNames;
        }

        if (null !== $request->startDate) {
            @$body['startDate'] = $request->startDate;
        }

        if (null !== $request->usageType) {
            @$body['usageType'] = $request->usageType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SumComputeMetricsByUsage',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/computeMetrics/sumByUsage',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SumComputeMetricsByUsageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the usage statistics of scan-based computing or CU-hour computing.
     *
     * @remarks
     * Queries the usage statistics of scan-based computing or CU-hour computing.
     *
     * @param request - SumComputeMetricsByUsageRequest
     *
     * @returns SumComputeMetricsByUsageResponse
     *
     * @param SumComputeMetricsByUsageRequest $request
     *
     * @return SumComputeMetricsByUsageResponse
     */
    public function sumComputeMetricsByUsage($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->sumComputeMetricsByUsageWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the daily billing details by instance or billable item.
     *
     * @remarks
     * Queries the daily billing details by instance or billable item.
     *
     * @param request - SumDailyBillsByItemRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SumDailyBillsByItemResponse
     *
     * @param SumDailyBillsByItemRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return SumDailyBillsByItemResponse
     */
    public function sumDailyBillsByItemWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->endDate) {
            @$body['endDate'] = $request->endDate;
        }

        if (null !== $request->pageNumber) {
            @$body['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$body['pageSize'] = $request->pageSize;
        }

        if (null !== $request->projectNames) {
            @$body['projectNames'] = $request->projectNames;
        }

        if (null !== $request->startDate) {
            @$body['startDate'] = $request->startDate;
        }

        if (null !== $request->statsType) {
            @$body['statsType'] = $request->statsType;
        }

        if (null !== $request->types) {
            @$body['types'] = $request->types;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SumDailyBillsByItem',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/dailyBills/sumByItem',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SumDailyBillsByItemResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the daily billing details by instance or billable item.
     *
     * @remarks
     * Queries the daily billing details by instance or billable item.
     *
     * @param request - SumDailyBillsByItemRequest
     *
     * @returns SumDailyBillsByItemResponse
     *
     * @param SumDailyBillsByItemRequest $request
     *
     * @return SumDailyBillsByItemResponse
     */
    public function sumDailyBillsByItem($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->sumDailyBillsByItemWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the storage information for each category or project on a specified date.
     *
     * @param request - SumStorageMetricsByDateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SumStorageMetricsByDateResponse
     *
     * @param SumStorageMetricsByDateRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return SumStorageMetricsByDateResponse
     */
    public function sumStorageMetricsByDateWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->endDate) {
            @$body['endDate'] = $request->endDate;
        }

        if (null !== $request->projectNames) {
            @$body['projectNames'] = $request->projectNames;
        }

        if (null !== $request->startDate) {
            @$body['startDate'] = $request->startDate;
        }

        if (null !== $request->statsType) {
            @$body['statsType'] = $request->statsType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SumStorageMetricsByDate',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/storageMetrics/sumByDate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SumStorageMetricsByDateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the storage information for each category or project on a specified date.
     *
     * @param request - SumStorageMetricsByDateRequest
     *
     * @returns SumStorageMetricsByDateResponse
     *
     * @param SumStorageMetricsByDateRequest $request
     *
     * @return SumStorageMetricsByDateResponse
     */
    public function sumStorageMetricsByDate($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->sumStorageMetricsByDateWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the storage usage by storage type.
     *
     * @remarks
     * Queries the storage usage by storage type.
     *
     * @param request - SumStorageMetricsByTypeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SumStorageMetricsByTypeResponse
     *
     * @param SumStorageMetricsByTypeRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return SumStorageMetricsByTypeResponse
     */
    public function sumStorageMetricsByTypeWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->endDate) {
            @$body['endDate'] = $request->endDate;
        }

        if (null !== $request->projectNames) {
            @$body['projectNames'] = $request->projectNames;
        }

        if (null !== $request->startDate) {
            @$body['startDate'] = $request->startDate;
        }

        if (null !== $request->statsType) {
            @$body['statsType'] = $request->statsType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SumStorageMetricsByType',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/storageMetrics/sumByType',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SumStorageMetricsByTypeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the storage usage by storage type.
     *
     * @remarks
     * Queries the storage usage by storage type.
     *
     * @param request - SumStorageMetricsByTypeRequest
     *
     * @returns SumStorageMetricsByTypeResponse
     *
     * @param SumStorageMetricsByTypeRequest $request
     *
     * @return SumStorageMetricsByTypeResponse
     */
    public function sumStorageMetricsByType($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->sumStorageMetricsByTypeWithOptions($request, $headers, $runtime);
    }

    /**
     * Switches the specified MaxCompute project to the backup cluster configured for its cross-region replication tasks and marks the tasks as switched. If the project passes tenant verification and has no replication tasks pending switchover, the API operation directly returns ok. To switch the compute quota, configure the quota of the destination cluster separately.
     *
     * @param request - SwitchCrossRegionReplicationRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SwitchCrossRegionReplicationResponse
     *
     * @param string                              $projectName
     * @param SwitchCrossRegionReplicationRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return SwitchCrossRegionReplicationResponse
     */
    public function switchCrossRegionReplicationWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SwitchCrossRegionReplication',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/crossRegionReplications/' . Url::percentEncode($projectName) . '/switch',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SwitchCrossRegionReplicationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Switches the specified MaxCompute project to the backup cluster configured for its cross-region replication tasks and marks the tasks as switched. If the project passes tenant verification and has no replication tasks pending switchover, the API operation directly returns ok. To switch the compute quota, configure the quota of the destination cluster separately.
     *
     * @param request - SwitchCrossRegionReplicationRequest
     *
     * @returns SwitchCrossRegionReplicationResponse
     *
     * @param string                              $projectName
     * @param SwitchCrossRegionReplicationRequest $request
     *
     * @return SwitchCrossRegionReplicationResponse
     */
    public function switchCrossRegionReplication($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->switchCrossRegionReplicationWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Attaches tags to multiple MaxCompute resources in a specified region. The request includes the resource type, a list of resource IDs, and tag key-value pairs.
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
            'version' => '2022-01-04',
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
     * Attaches tags to multiple MaxCompute resources in a specified region. The request includes the resource type, a list of resource IDs, and tag key-value pairs.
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
     * Triggers a scheduled data migration task immediately.
     *
     * @remarks
     * ## Error codes and troubleshooting
     * ### `OBJECT_NOT_EXIST` (HTTP 404)
     * **Cause** The specified data source or the scheduled task to be triggered cannot be found in the current call scope.
     * **Solution** Verify the `sourceId` based on the `Message`, and then call `ListMmsTimers` to query the visible `timerId` under the data source. Confirm the target task before triggering it.
     *
     * @param request - TriggerMmsTimerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TriggerMmsTimerResponse
     *
     * @param string                 $sourceId
     * @param string                 $timerId
     * @param TriggerMmsTimerRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return TriggerMmsTimerResponse
     */
    public function triggerMmsTimerWithOptions($sourceId, $timerId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'TriggerMmsTimer',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/timers/' . Url::percentEncode($timerId) . '/trigger',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return TriggerMmsTimerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Triggers a scheduled data migration task immediately.
     *
     * @remarks
     * ## Error codes and troubleshooting
     * ### `OBJECT_NOT_EXIST` (HTTP 404)
     * **Cause** The specified data source or the scheduled task to be triggered cannot be found in the current call scope.
     * **Solution** Verify the `sourceId` based on the `Message`, and then call `ListMmsTimers` to query the visible `timerId` under the data source. Confirm the target task before triggering it.
     *
     * @param request - TriggerMmsTimerRequest
     *
     * @returns TriggerMmsTimerResponse
     *
     * @param string                 $sourceId
     * @param string                 $timerId
     * @param TriggerMmsTimerRequest $request
     *
     * @return TriggerMmsTimerResponse
     */
    public function triggerMmsTimer($sourceId, $timerId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->triggerMmsTimerWithOptions($sourceId, $timerId, $request, $headers, $runtime);
    }

    /**
     * Initiates real-time diagnosis for a SQL job instance in a specified MaxCompute project and returns the diagnostic task ID. You can call GetSQLJobDiagnosis to query the diagnosis results.
     *
     * @param request - TriggerSQLJobDiagnosisRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TriggerSQLJobDiagnosisResponse
     *
     * @param TriggerSQLJobDiagnosisRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return TriggerSQLJobDiagnosisResponse
     */
    public function triggerSQLJobDiagnosisWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['instanceId'] = $request->instanceId;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TriggerSQLJobDiagnosis',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/jobinsight/sql',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return TriggerSQLJobDiagnosisResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initiates real-time diagnosis for a SQL job instance in a specified MaxCompute project and returns the diagnostic task ID. You can call GetSQLJobDiagnosis to query the diagnosis results.
     *
     * @param request - TriggerSQLJobDiagnosisRequest
     *
     * @returns TriggerSQLJobDiagnosisResponse
     *
     * @param TriggerSQLJobDiagnosisRequest $request
     *
     * @return TriggerSQLJobDiagnosisResponse
     */
    public function triggerSQLJobDiagnosis($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->triggerSQLJobDiagnosisWithOptions($request, $headers, $runtime);
    }

    /**
     * Removes tags from MaxCompute resources of a specified type in a specified region. You can specify tag keys or request to remove all tags from the resources.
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
            $request->resourceIdShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->resourceId, 'ResourceId', 'simple');
        }

        if (null !== $tmpReq->tagKey) {
            $request->tagKeyShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tagKey, 'TagKey', 'simple');
        }

        $query = [];
        if (null !== $request->all) {
            @$query['All'] = $request->all;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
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
            'version' => '2022-01-04',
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
     * Removes tags from MaxCompute resources of a specified type in a specified region. You can specify tag keys or request to remove all tags from the resources.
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
     * Configures the automatic materialized view switch for a specified project and updates the storage quota. You can call ListAutoMvProjects to query the configuration results.
     *
     * @param request - UpdateAutoMvProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAutoMvProjectResponse
     *
     * @param string                     $project
     * @param UpdateAutoMvProjectRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateAutoMvProjectResponse
     */
    public function updateAutoMvProjectWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->enable) {
            @$query['enable'] = $request->enable;
        }

        if (null !== $request->storageSize) {
            @$query['storageSize'] = $request->storageSize;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateAutoMvProject',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v2/projects/' . Url::percentEncode($project) . '/autoMv/properties',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAutoMvProjectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures the automatic materialized view switch for a specified project and updates the storage quota. You can call ListAutoMvProjects to query the configuration results.
     *
     * @param request - UpdateAutoMvProjectRequest
     *
     * @returns UpdateAutoMvProjectResponse
     *
     * @param string                     $project
     * @param UpdateAutoMvProjectRequest $request
     *
     * @return UpdateAutoMvProjectResponse
     */
    public function updateAutoMvProject($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAutoMvProjectWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Updates the scheduling configuration of a sub-quota under a pay-as-you-go compute quota, including job priority and the maximum number of compute units (CUs) per job.
     *
     * @param request - UpdateComputePayAsYouGoQuotaRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateComputePayAsYouGoQuotaResponse
     *
     * @param string                              $nickname
     * @param UpdateComputePayAsYouGoQuotaRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return UpdateComputePayAsYouGoQuotaResponse
     */
    public function updateComputePayAsYouGoQuotaWithOptions($nickname, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->enablePriority) {
            @$body['enablePriority'] = $request->enablePriority;
        }

        if (null !== $request->forceReservedMin) {
            @$body['forceReservedMin'] = $request->forceReservedMin;
        }

        if (null !== $request->nickname) {
            @$body['nickname'] = $request->nickname;
        }

        if (null !== $request->schedulerType) {
            @$body['schedulerType'] = $request->schedulerType;
        }

        if (null !== $request->singleJobCULimit) {
            @$body['singleJobCULimit'] = $request->singleJobCULimit;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateComputePayAsYouGoQuota',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/PayAsYouGo/' . Url::percentEncode($nickname) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateComputePayAsYouGoQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the scheduling configuration of a sub-quota under a pay-as-you-go compute quota, including job priority and the maximum number of compute units (CUs) per job.
     *
     * @param request - UpdateComputePayAsYouGoQuotaRequest
     *
     * @returns UpdateComputePayAsYouGoQuotaResponse
     *
     * @param string                              $nickname
     * @param UpdateComputePayAsYouGoQuotaRequest $request
     *
     * @return UpdateComputePayAsYouGoQuotaResponse
     */
    public function updateComputePayAsYouGoQuota($nickname, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateComputePayAsYouGoQuotaWithOptions($nickname, $request, $headers, $runtime);
    }

    /**
     * Updates a quota plan.
     *
     * @remarks
     * Make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/computing-pricing-1)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/computing-pricing-1) of MaxCompute elastic reserved CUs before you call this operation.
     *
     * @param request - UpdateComputeQuotaPlanRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateComputeQuotaPlanResponse
     *
     * @param string                        $nickname
     * @param UpdateComputeQuotaPlanRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateComputeQuotaPlanResponse
     */
    public function updateComputeQuotaPlanWithOptions($nickname, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->quota) {
            @$body['quota'] = $request->quota;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateComputeQuotaPlan',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/computeQuotaPlan',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateComputeQuotaPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a quota plan.
     *
     * @remarks
     * Make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/computing-pricing-1)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/computing-pricing-1) of MaxCompute elastic reserved CUs before you call this operation.
     *
     * @param request - UpdateComputeQuotaPlanRequest
     *
     * @returns UpdateComputeQuotaPlanResponse
     *
     * @param string                        $nickname
     * @param UpdateComputeQuotaPlanRequest $request
     *
     * @return UpdateComputeQuotaPlanResponse
     */
    public function updateComputeQuotaPlan($nickname, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateComputeQuotaPlanWithOptions($nickname, $request, $headers, $runtime);
    }

    /**
     * Updates the time-based plan for a compute quota.
     *
     * @remarks
     * Make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/computing-pricing-1)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/computing-pricing-1) of MaxCompute elastic reserved CUs before you call this operation.
     *
     * @param request - UpdateComputeQuotaScheduleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateComputeQuotaScheduleResponse
     *
     * @param string                            $nickname
     * @param UpdateComputeQuotaScheduleRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return UpdateComputeQuotaScheduleResponse
     */
    public function updateComputeQuotaScheduleWithOptions($nickname, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->scheduleTimezone) {
            @$query['scheduleTimezone'] = $request->scheduleTimezone;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::toArray($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateComputeQuotaSchedule',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/computeQuotaSchedule',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateComputeQuotaScheduleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the time-based plan for a compute quota.
     *
     * @remarks
     * Make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/computing-pricing-1)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/computing-pricing-1) of MaxCompute elastic reserved CUs before you call this operation.
     *
     * @param request - UpdateComputeQuotaScheduleRequest
     *
     * @returns UpdateComputeQuotaScheduleResponse
     *
     * @param string                            $nickname
     * @param UpdateComputeQuotaScheduleRequest $request
     *
     * @return UpdateComputeQuotaScheduleResponse
     */
    public function updateComputeQuotaSchedule($nickname, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateComputeQuotaScheduleWithOptions($nickname, $request, $headers, $runtime);
    }

    /**
     * Updates the complete secondary quota configuration under a compute primary quota. This operation supports adding, retaining, modifying, or deleting secondary quotas. Read the current configuration and retain all secondary quotas that are still in use before you submit the request.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/computing-pricing-1)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/computing-pricing-1) of MaxCompute elastic reserved CUs.
     *
     * @param request - UpdateComputeSubQuotaRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateComputeSubQuotaResponse
     *
     * @param string                       $nickname
     * @param UpdateComputeSubQuotaRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateComputeSubQuotaResponse
     */
    public function updateComputeSubQuotaWithOptions($nickname, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->subQuotaInfoList) {
            @$body['subQuotaInfoList'] = $request->subQuotaInfoList;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateComputeSubQuota',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/computeSubQuota',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateComputeSubQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the complete secondary quota configuration under a compute primary quota. This operation supports adding, retaining, modifying, or deleting secondary quotas. Read the current configuration and retain all secondary quotas that are still in use before you submit the request.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/computing-pricing-1)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/computing-pricing-1) of MaxCompute elastic reserved CUs.
     *
     * @param request - UpdateComputeSubQuotaRequest
     *
     * @returns UpdateComputeSubQuotaResponse
     *
     * @param string                       $nickname
     * @param UpdateComputeSubQuotaRequest $request
     *
     * @return UpdateComputeSubQuotaResponse
     */
    public function updateComputeSubQuota($nickname, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateComputeSubQuotaWithOptions($nickname, $request, $headers, $runtime);
    }

    /**
     * Stops or restarts a specified Livy server, or marks the server as failed. Call GetLivyServer to query the status after the operation.
     *
     * @remarks
     * *Before calling this operation, make sure that you fully understand the <props="china">[pay-as-you-go billing method and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/billing-1)
     * <props="intl">[pay-as-you-go billing method and pricing](https://www.alibabacloud.com/help/zh/maxcompute/product-overview/computing-pricing-pay-as-you-go) for Spark jobs.**
     * If you set status to Terminated, this operation stops the Livy server. If you call this operation when the Livy server is in the Running state, the state is updated to Terminating and the system attempts to stop the Livy server asynchronously. If the Livy server is in the Failed, Terminating, or Terminated state, the stop request is ignored. If the Livy server is in any other state, a 400 Bad Request exception is thrown.
     * If you set status to Restarting, this operation restarts the Livy server. If you call this operation when the Livy server is in the Failed or Terminated state, the Livy server is restarted. If the Livy server is in any other state, a 400 Bad Request exception is thrown.
     *
     * @param request - UpdateLivyServerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateLivyServerResponse
     *
     * @param string                  $livyServerName
     * @param UpdateLivyServerRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return UpdateLivyServerResponse
     */
    public function updateLivyServerWithOptions($livyServerName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->errMsg) {
            @$body['errMsg'] = $request->errMsg;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateLivyServer',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/livyserver/' . Url::percentEncode($livyServerName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateLivyServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops or restarts a specified Livy server, or marks the server as failed. Call GetLivyServer to query the status after the operation.
     *
     * @remarks
     * *Before calling this operation, make sure that you fully understand the <props="china">[pay-as-you-go billing method and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/billing-1)
     * <props="intl">[pay-as-you-go billing method and pricing](https://www.alibabacloud.com/help/zh/maxcompute/product-overview/computing-pricing-pay-as-you-go) for Spark jobs.**
     * If you set status to Terminated, this operation stops the Livy server. If you call this operation when the Livy server is in the Running state, the state is updated to Terminating and the system attempts to stop the Livy server asynchronously. If the Livy server is in the Failed, Terminating, or Terminated state, the stop request is ignored. If the Livy server is in any other state, a 400 Bad Request exception is thrown.
     * If you set status to Restarting, this operation restarts the Livy server. If you call this operation when the Livy server is in the Failed or Terminated state, the Livy server is restarted. If the Livy server is in any other state, a 400 Bad Request exception is thrown.
     *
     * @param request - UpdateLivyServerRequest
     *
     * @returns UpdateLivyServerResponse
     *
     * @param string                  $livyServerName
     * @param UpdateLivyServerRequest $request
     *
     * @return UpdateLivyServerResponse
     */
    public function updateLivyServer($livyServerName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateLivyServerWithOptions($livyServerName, $request, $headers, $runtime);
    }

    /**
     * Refetches the metadata of an MMA data source.
     *
     * @param request - UpdateMmsDataSourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMmsDataSourceResponse
     *
     * @param string                     $sourceId
     * @param UpdateMmsDataSourceRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateMmsDataSourceResponse
     */
    public function updateMmsDataSourceWithOptions($sourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->action) {
            @$body['action'] = $request->action;
        }

        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->test) {
            @$body['test'] = $request->test;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMmsDataSource',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateMmsDataSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Refetches the metadata of an MMA data source.
     *
     * @param request - UpdateMmsDataSourceRequest
     *
     * @returns UpdateMmsDataSourceResponse
     *
     * @param string                     $sourceId
     * @param UpdateMmsDataSourceRequest $request
     *
     * @return UpdateMmsDataSourceResponse
     */
    public function updateMmsDataSource($sourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMmsDataSourceWithOptions($sourceId, $request, $headers, $runtime);
    }

    /**
     * Updates the destination and status of an MMS database.
     *
     * @remarks
     * Before calling this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)
     * <props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for Data Transfer.
     * ## Before you begin
     * 1. Call CreateMmsDataSource to create a data source and obtain the `sourceId`.
     * 2. Make sure that the data source is in the `STARTED` state. You can call UpdateMmsDataSource and set `action=START` to start the data source. CreateMmsFetchMetadataJob also automatically starts data sources that are not running when automatic start and stop is enabled.
     * 3. Call CreateMmsFetchMetadataJob to initiate a metadata scan, and wait for the scan to complete by calling GetMmsFetchMetadataJob.
     * 4. Call ListMmsDbs to query the database records generated by the scan and obtain the `dbId`, and then call this operation.
     * MMS does not provide the CreateMmsDb operation. Database records are automatically generated by metadata scans based on the databases in the actual data source.
     * ## Error codes and troubleshooting.
     * ### `OBJECT_NOT_EXIST` (HTTP 404)
     * **Cause** The database to be updated cannot be found under the specified data source, or the database is not visible to the current caller.
     * **Solution** Verify the `sourceId`. Use `ListMmsDbs` to obtain the IDs of databases visible under this data source, and confirm the `dbId` before updating.
     *
     * @param request - UpdateMmsDbRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMmsDbResponse
     *
     * @param string             $sourceId
     * @param string             $dbId
     * @param UpdateMmsDbRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return UpdateMmsDbResponse
     */
    public function updateMmsDbWithOptions($sourceId, $dbId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dstName) {
            @$body['dstName'] = $request->dstName;
        }

        if (null !== $request->dstProjectName) {
            @$body['dstProjectName'] = $request->dstProjectName;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMmsDb',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/dbs/' . Url::percentEncode($dbId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateMmsDbResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the destination and status of an MMS database.
     *
     * @remarks
     * Before calling this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)
     * <props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for Data Transfer.
     * ## Before you begin
     * 1. Call CreateMmsDataSource to create a data source and obtain the `sourceId`.
     * 2. Make sure that the data source is in the `STARTED` state. You can call UpdateMmsDataSource and set `action=START` to start the data source. CreateMmsFetchMetadataJob also automatically starts data sources that are not running when automatic start and stop is enabled.
     * 3. Call CreateMmsFetchMetadataJob to initiate a metadata scan, and wait for the scan to complete by calling GetMmsFetchMetadataJob.
     * 4. Call ListMmsDbs to query the database records generated by the scan and obtain the `dbId`, and then call this operation.
     * MMS does not provide the CreateMmsDb operation. Database records are automatically generated by metadata scans based on the databases in the actual data source.
     * ## Error codes and troubleshooting.
     * ### `OBJECT_NOT_EXIST` (HTTP 404)
     * **Cause** The database to be updated cannot be found under the specified data source, or the database is not visible to the current caller.
     * **Solution** Verify the `sourceId`. Use `ListMmsDbs` to obtain the IDs of databases visible under this data source, and confirm the `dbId` before updating.
     *
     * @param request - UpdateMmsDbRequest
     *
     * @returns UpdateMmsDbResponse
     *
     * @param string             $sourceId
     * @param string             $dbId
     * @param UpdateMmsDbRequest $request
     *
     * @return UpdateMmsDbResponse
     */
    public function updateMmsDb($sourceId, $dbId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMmsDbWithOptions($sourceId, $dbId, $request, $headers, $runtime);
    }

    /**
     * Updates table metadata.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)
     * <props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups for data transmission and elastic reserved compute resources.
     * ## Error codes and troubleshooting.
     * ### `OBJECT_NOT_EXIST` (HTTP 404)
     * **Cause** The table to be updated is not found in the specified data source, or the table is invisible to the current caller.
     * **Solution** Check the `sourceId` and use `ListMmsTables` to obtain the visible `tableId`. If the table does not appear in the result, check whether the metadata scan of the corresponding database is complete, and then refresh the list.
     *
     * @param request - UpdateMmsTableRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMmsTableResponse
     *
     * @param string                $sourceId
     * @param string                $tableId
     * @param UpdateMmsTableRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return UpdateMmsTableResponse
     */
    public function updateMmsTableWithOptions($sourceId, $tableId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dstName) {
            @$body['dstName'] = $request->dstName;
        }

        if (null !== $request->dstProjectName) {
            @$body['dstProjectName'] = $request->dstProjectName;
        }

        if (null !== $request->dstSchemaName) {
            @$body['dstSchemaName'] = $request->dstSchemaName;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMmsTable',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/tables/' . Url::percentEncode($tableId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateMmsTableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates table metadata.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)
     * <props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups for data transmission and elastic reserved compute resources.
     * ## Error codes and troubleshooting.
     * ### `OBJECT_NOT_EXIST` (HTTP 404)
     * **Cause** The table to be updated is not found in the specified data source, or the table is invisible to the current caller.
     * **Solution** Check the `sourceId` and use `ListMmsTables` to obtain the visible `tableId`. If the table does not appear in the result, check whether the metadata scan of the corresponding database is complete, and then refresh the list.
     *
     * @param request - UpdateMmsTableRequest
     *
     * @returns UpdateMmsTableResponse
     *
     * @param string                $sourceId
     * @param string                $tableId
     * @param UpdateMmsTableRequest $request
     *
     * @return UpdateMmsTableResponse
     */
    public function updateMmsTable($sourceId, $tableId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMmsTableWithOptions($sourceId, $tableId, $request, $headers, $runtime);
    }

    /**
     * Updates table metadata.
     *
     * @remarks
     * Make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for Data Transmission Service before you call this operation.
     * ## Error codes and troubleshooting.
     * ### `ILLEGAL_ARGUMENT` (HTTP 400)
     * **Cause** The structure or fields in the request body for updating tables failed validation.
     * **Solution** Include `dbName`, `tableNames`, and the `status` to be updated in the JSON request body. Check whether `dbName` and `tableNames` are complete, correct the request, and try again.
     *
     * @param request - UpdateMmsTablesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMmsTablesResponse
     *
     * @param string                 $sourceId
     * @param UpdateMmsTablesRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateMmsTablesResponse
     */
    public function updateMmsTablesWithOptions($sourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dbName) {
            @$body['dbName'] = $request->dbName;
        }

        if (null !== $request->dstProjectName) {
            @$body['dstProjectName'] = $request->dstProjectName;
        }

        if (null !== $request->dstSchemaName) {
            @$body['dstSchemaName'] = $request->dstSchemaName;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        if (null !== $request->tableNames) {
            @$body['tableNames'] = $request->tableNames;
        }

        if (null !== $request->tables) {
            @$body['tables'] = $request->tables;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMmsTables',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/tables',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateMmsTablesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates table metadata.
     *
     * @remarks
     * Make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/maxcompute/product-overview/data-transfer-fees-hourly-billing) of exclusive resource groups and elastic reserved compute resources for Data Transmission Service before you call this operation.
     * ## Error codes and troubleshooting.
     * ### `ILLEGAL_ARGUMENT` (HTTP 400)
     * **Cause** The structure or fields in the request body for updating tables failed validation.
     * **Solution** Include `dbName`, `tableNames`, and the `status` to be updated in the JSON request body. Check whether `dbName` and `tableNames` are complete, correct the request, and try again.
     *
     * @param request - UpdateMmsTablesRequest
     *
     * @returns UpdateMmsTablesResponse
     *
     * @param string                 $sourceId
     * @param UpdateMmsTablesRequest $request
     *
     * @return UpdateMmsTablesResponse
     */
    public function updateMmsTables($sourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMmsTablesWithOptions($sourceId, $request, $headers, $runtime);
    }

    /**
     * UpdateMmsTimer.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/zh/maxcompute/product-overview/data-transfer-fees-hourly-billing)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing) of dedicated resource groups and elastic reserved compute resources for Data Transmission Service.
     *
     * @param request - UpdateMmsTimerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMmsTimerResponse
     *
     * @param string                $sourceId
     * @param string                $timerId
     * @param UpdateMmsTimerRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return UpdateMmsTimerResponse
     */
    public function updateMmsTimerWithOptions($sourceId, $timerId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->scheduleType) {
            @$body['scheduleType'] = $request->scheduleType;
        }

        if (null !== $request->stopped) {
            @$body['stopped'] = $request->stopped;
        }

        if (null !== $request->tableBlackList) {
            @$body['tableBlackList'] = $request->tableBlackList;
        }

        if (null !== $request->tableWhiteList) {
            @$body['tableWhiteList'] = $request->tableWhiteList;
        }

        if (null !== $request->value) {
            @$body['value'] = $request->value;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMmsTimer',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/mms/datasources/' . Url::percentEncode($sourceId) . '/timers/' . Url::percentEncode($timerId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateMmsTimerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * UpdateMmsTimer.
     *
     * @remarks
     * Before you call this operation, make sure that you fully understand the <props="china">[billing methods and pricing](https://www.alibabacloud.com/help/zh/maxcompute/product-overview/data-transfer-fees-hourly-billing)<props="intl">[billing methods and pricing](https://www.alibabacloud.com/help/en/maxcompute/product-overview/data-transfer-fees-hourly-billing) of dedicated resource groups and elastic reserved compute resources for Data Transmission Service.
     *
     * @param request - UpdateMmsTimerRequest
     *
     * @returns UpdateMmsTimerResponse
     *
     * @param string                $sourceId
     * @param string                $timerId
     * @param UpdateMmsTimerRequest $request
     *
     * @return UpdateMmsTimerResponse
     */
    public function updateMmsTimer($sourceId, $timerId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMmsTimerWithOptions($sourceId, $timerId, $request, $headers, $runtime);
    }

    /**
     * Updates the outbound internet addresses configured for a specified MaxCompute project. New entries must comply with the outbound internet access rules of the project.
     *
     * @param request - UpdateOutboundInternetAddressRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateOutboundInternetAddressResponse
     *
     * @param string                               $projectName
     * @param UpdateOutboundInternetAddressRequest $request
     * @param string[]                             $headers
     * @param RuntimeOptions                       $runtime
     *
     * @return UpdateOutboundInternetAddressResponse
     */
    public function updateOutboundInternetAddressWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'UpdateOutboundInternetAddress',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/outboundInternetAddress',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateOutboundInternetAddressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the outbound internet addresses configured for a specified MaxCompute project. New entries must comply with the outbound internet access rules of the project.
     *
     * @param request - UpdateOutboundInternetAddressRequest
     *
     * @returns UpdateOutboundInternetAddressResponse
     *
     * @param string                               $projectName
     * @param UpdateOutboundInternetAddressRequest $request
     *
     * @return UpdateOutboundInternetAddressResponse
     */
    public function updateOutboundInternetAddress($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateOutboundInternetAddressWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Updates the objects in a package and projects in which the package can be installed.
     *
     * @param request - UpdatePackageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdatePackageResponse
     *
     * @param string               $projectName
     * @param string               $packageName
     * @param UpdatePackageRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return UpdatePackageResponse
     */
    public function updatePackageWithOptions($projectName, $packageName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'UpdatePackage',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/packages/' . Url::percentEncode($packageName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdatePackageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the objects in a package and projects in which the package can be installed.
     *
     * @param request - UpdatePackageRequest
     *
     * @returns UpdatePackageResponse
     *
     * @param string               $projectName
     * @param string               $packageName
     * @param UpdatePackageRequest $request
     *
     * @return UpdatePackageResponse
     */
    public function updatePackage($projectName, $packageName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updatePackageWithOptions($projectName, $packageName, $request, $headers, $runtime);
    }

    /**
     * Modifies the basic information of a project.
     *
     * @param request - UpdateProjectBasicMetaRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateProjectBasicMetaResponse
     *
     * @param string                        $projectName
     * @param UpdateProjectBasicMetaRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateProjectBasicMetaResponse
     */
    public function updateProjectBasicMetaWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->comment) {
            @$body['comment'] = $request->comment;
        }

        if (null !== $request->properties) {
            @$body['properties'] = $request->properties;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateProjectBasicMeta',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/meta',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateProjectBasicMetaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the basic information of a project.
     *
     * @param request - UpdateProjectBasicMetaRequest
     *
     * @returns UpdateProjectBasicMetaResponse
     *
     * @param string                        $projectName
     * @param UpdateProjectBasicMetaRequest $request
     *
     * @return UpdateProjectBasicMetaResponse
     */
    public function updateProjectBasicMeta($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateProjectBasicMetaWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Updates the default computing quota of a project.
     *
     * @param request - UpdateProjectDefaultQuotaRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateProjectDefaultQuotaResponse
     *
     * @param string                           $projectName
     * @param UpdateProjectDefaultQuotaRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return UpdateProjectDefaultQuotaResponse
     */
    public function updateProjectDefaultQuotaWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->quota) {
            @$body['quota'] = $request->quota;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateProjectDefaultQuota',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/quota',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateProjectDefaultQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the default computing quota of a project.
     *
     * @param request - UpdateProjectDefaultQuotaRequest
     *
     * @returns UpdateProjectDefaultQuotaResponse
     *
     * @param string                           $projectName
     * @param UpdateProjectDefaultQuotaRequest $request
     *
     * @return UpdateProjectDefaultQuotaResponse
     */
    public function updateProjectDefaultQuota($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateProjectDefaultQuotaWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Updates the IP address whitelist for a MaxCompute project.
     *
     * @param request - UpdateProjectIpWhiteListRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateProjectIpWhiteListResponse
     *
     * @param string                          $projectName
     * @param UpdateProjectIpWhiteListRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateProjectIpWhiteListResponse
     */
    public function updateProjectIpWhiteListWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'UpdateProjectIpWhiteList',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/ipWhiteList',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateProjectIpWhiteListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the IP address whitelist for a MaxCompute project.
     *
     * @param request - UpdateProjectIpWhiteListRequest
     *
     * @returns UpdateProjectIpWhiteListResponse
     *
     * @param string                          $projectName
     * @param UpdateProjectIpWhiteListRequest $request
     *
     * @return UpdateProjectIpWhiteListResponse
     */
    public function updateProjectIpWhiteList($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateProjectIpWhiteListWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Upgrades the two-level model of a project to a three-level model.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateProjectModelTierResponse
     *
     * @param string         $projectName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return UpdateProjectModelTierResponse
     */
    public function updateProjectModelTierWithOptions($projectName, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'UpdateProjectModelTier',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/modelTier',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateProjectModelTierResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Upgrades the two-level model of a project to a three-level model.
     *
     * @returns UpdateProjectModelTierResponse
     *
     * @param string $projectName
     *
     * @return UpdateProjectModelTierResponse
     */
    public function updateProjectModelTier($projectName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateProjectModelTierWithOptions($projectName, $headers, $runtime);
    }

    /**
     * Updates the permission properties of MaxCompute.
     *
     * @param request - UpdateProjectSecurityRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateProjectSecurityResponse
     *
     * @param string                       $projectName
     * @param UpdateProjectSecurityRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateProjectSecurityResponse
     */
    public function updateProjectSecurityWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'UpdateProjectSecurity',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/security',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateProjectSecurityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the permission properties of MaxCompute.
     *
     * @param request - UpdateProjectSecurityRequest
     *
     * @returns UpdateProjectSecurityResponse
     *
     * @param string                       $projectName
     * @param UpdateProjectSecurityRequest $request
     *
     * @return UpdateProjectSecurityResponse
     */
    public function updateProjectSecurity($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateProjectSecurityWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Updates the status of a MaxCompute project.
     *
     * @param request - UpdateProjectStatusRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateProjectStatusResponse
     *
     * @param string                     $projectName
     * @param UpdateProjectStatusRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateProjectStatusResponse
     */
    public function updateProjectStatusWithOptions($projectName, $request, $headers, $runtime)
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
            'action' => 'UpdateProjectStatus',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/status',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateProjectStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the status of a MaxCompute project.
     *
     * @param request - UpdateProjectStatusRequest
     *
     * @returns UpdateProjectStatusResponse
     *
     * @param string                     $projectName
     * @param UpdateProjectStatusRequest $request
     *
     * @return UpdateProjectStatusResponse
     */
    public function updateProjectStatus($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateProjectStatusWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Updates the trust settings of a project, specifically the list of trusted projects for a specified project.
     *
     * @param request - UpdateProjectTrustedProjectsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateProjectTrustedProjectsResponse
     *
     * @param string                              $projectName
     * @param UpdateProjectTrustedProjectsRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return UpdateProjectTrustedProjectsResponse
     */
    public function updateProjectTrustedProjectsWithOptions($projectName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'UpdateProjectTrustedProjects',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/trustedProjects',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateProjectTrustedProjectsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the trust settings of a project, specifically the list of trusted projects for a specified project.
     *
     * @param request - UpdateProjectTrustedProjectsRequest
     *
     * @returns UpdateProjectTrustedProjectsResponse
     *
     * @param string                              $projectName
     * @param UpdateProjectTrustedProjectsRequest $request
     *
     * @return UpdateProjectTrustedProjectsResponse
     */
    public function updateProjectTrustedProjects($projectName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateProjectTrustedProjectsWithOptions($projectName, $request, $headers, $runtime);
    }

    /**
     * Updates the existing plan for a specified quota, including the compute unit (CU) configurations for the primary quota and secondary quotas. The plan name in the request must match the planName in the path.
     *
     * @param request - UpdateQuotaPlanRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateQuotaPlanResponse
     *
     * @param string                 $nickname
     * @param string                 $planName
     * @param UpdateQuotaPlanRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateQuotaPlanResponse
     */
    public function updateQuotaPlanWithOptions($nickname, $planName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'UpdateQuotaPlan',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/plans/' . Url::percentEncode($planName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateQuotaPlanResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the existing plan for a specified quota, including the compute unit (CU) configurations for the primary quota and secondary quotas. The plan name in the request must match the planName in the path.
     *
     * @param request - UpdateQuotaPlanRequest
     *
     * @returns UpdateQuotaPlanResponse
     *
     * @param string                 $nickname
     * @param string                 $planName
     * @param UpdateQuotaPlanRequest $request
     *
     * @return UpdateQuotaPlanResponse
     */
    public function updateQuotaPlan($nickname, $planName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateQuotaPlanWithOptions($nickname, $planName, $request, $headers, $runtime);
    }

    /**
     * Updates the configuration of a routing rule based on the sub-quota path and the existing rule name. If a different rule name is specified in the request body, the rule is renamed.
     *
     * @param request - UpdateQuotaRoutingRuleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateQuotaRoutingRuleResponse
     *
     * @param string                        $ruleName
     * @param UpdateQuotaRoutingRuleRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateQuotaRoutingRuleResponse
     */
    public function updateQuotaRoutingRuleWithOptions($ruleName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pathType) {
            @$query['pathType'] = $request->pathType;
        }

        if (null !== $request->quotaPath) {
            @$query['quotaPath'] = $request->quotaPath;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'UpdateQuotaRoutingRule',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotaRoutingRules/' . Url::percentEncode($ruleName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateQuotaRoutingRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the configuration of a routing rule based on the sub-quota path and the existing rule name. If a different rule name is specified in the request body, the rule is renamed.
     *
     * @param request - UpdateQuotaRoutingRuleRequest
     *
     * @returns UpdateQuotaRoutingRuleResponse
     *
     * @param string                        $ruleName
     * @param UpdateQuotaRoutingRuleRequest $request
     *
     * @return UpdateQuotaRoutingRuleResponse
     */
    public function updateQuotaRoutingRule($ruleName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateQuotaRoutingRuleWithOptions($ruleName, $request, $headers, $runtime);
    }

    /**
     * Updates the daily schedule of a quota or triggers a scheduled execution. Use daily for daily schedules and once for manual triggers. Submit the two operations in separate requests.
     *
     * @param request - UpdateQuotaScheduleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateQuotaScheduleResponse
     *
     * @param string                     $nickname
     * @param UpdateQuotaScheduleRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateQuotaScheduleResponse
     */
    public function updateQuotaScheduleWithOptions($nickname, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'UpdateQuotaSchedule',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/quotas/' . Url::percentEncode($nickname) . '/schedule',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateQuotaScheduleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the daily schedule of a quota or triggers a scheduled execution. Use daily for daily schedules and once for manual triggers. Submit the two operations in separate requests.
     *
     * @param request - UpdateQuotaScheduleRequest
     *
     * @returns UpdateQuotaScheduleResponse
     *
     * @param string                     $nickname
     * @param UpdateQuotaScheduleRequest $request
     *
     * @return UpdateQuotaScheduleResponse
     */
    public function updateQuotaSchedule($nickname, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateQuotaScheduleWithOptions($nickname, $request, $headers, $runtime);
    }

    /**
     * Replaces the policy of a specified tenant role. Set the policy to an empty string or the string {} to clear the policy.
     *
     * @param request - UpdateTenantRolePolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateTenantRolePolicyResponse
     *
     * @param string                        $roleName
     * @param UpdateTenantRolePolicyRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateTenantRolePolicyResponse
     */
    public function updateTenantRolePolicyWithOptions($roleName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'UpdateTenantRolePolicy',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/roles/' . Url::percentEncode($roleName) . '/policy',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateTenantRolePolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Replaces the policy of a specified tenant role. Set the policy to an empty string or the string {} to clear the policy.
     *
     * @param request - UpdateTenantRolePolicyRequest
     *
     * @returns UpdateTenantRolePolicyResponse
     *
     * @param string                        $roleName
     * @param UpdateTenantRolePolicyRequest $request
     *
     * @return UpdateTenantRolePolicyResponse
     */
    public function updateTenantRolePolicy($roleName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateTenantRolePolicyWithOptions($roleName, $request, $headers, $runtime);
    }

    /**
     * Grants or revokes tenant roles for a specified tenant user. You can specify the roles to grant and revoke in a single call.
     *
     * @param request - UpdateTenantRolesToUserRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateTenantRolesToUserResponse
     *
     * @param UpdateTenantRolesToUserRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateTenantRolesToUserResponse
     */
    public function updateTenantRolesToUserWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'UpdateTenantRolesToUser',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/user/roles',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateTenantRolesToUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants or revokes tenant roles for a specified tenant user. You can specify the roles to grant and revoke in a single call.
     *
     * @param request - UpdateTenantRolesToUserRequest
     *
     * @returns UpdateTenantRolesToUserResponse
     *
     * @param UpdateTenantRolesToUserRequest $request
     *
     * @return UpdateTenantRolesToUserResponse
     */
    public function updateTenantRolesToUser($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateTenantRolesToUserWithOptions($request, $headers, $runtime);
    }

    /**
     * Enables or disables a setting for a specified tenant and region. You can call GetTenantSetting to query the result.
     *
     * @param request - UpdateTenantSettingRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateTenantSettingResponse
     *
     * @param string                     $key
     * @param UpdateTenantSettingRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateTenantSettingResponse
     */
    public function updateTenantSettingWithOptions($key, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->isOpen) {
            @$query['isOpen'] = $request->isOpen;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateTenantSetting',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/settings/' . Url::percentEncode($key) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateTenantSettingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables or disables a setting for a specified tenant and region. You can call GetTenantSetting to query the result.
     *
     * @param request - UpdateTenantSettingRequest
     *
     * @returns UpdateTenantSettingResponse
     *
     * @param string                     $key
     * @param UpdateTenantSettingRequest $request
     *
     * @return UpdateTenantSettingResponse
     */
    public function updateTenantSetting($key, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateTenantSettingWithOptions($key, $request, $headers, $runtime);
    }

    /**
     * Grants or revokes specified tenant roles for a user in the current tenant by account ID. The request parameters list the roles to be granted and revoked separately. If an eligible account has not joined the tenant, the API adds the user first.
     *
     * @param request - UpdateTenantUserRolesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateTenantUserRolesResponse
     *
     * @param UpdateTenantUserRolesRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateTenantUserRolesResponse
     */
    public function updateTenantUserRolesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accountId) {
            @$body['accountId'] = $request->accountId;
        }

        if (null !== $request->grant) {
            @$body['grant'] = $request->grant;
        }

        if (null !== $request->revoke) {
            @$body['revoke'] = $request->revoke;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateTenantUserRoles',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/tenants/user/roles/new',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateTenantUserRolesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants or revokes specified tenant roles for a user in the current tenant by account ID. The request parameters list the roles to be granted and revoked separately. If an eligible account has not joined the tenant, the API adds the user first.
     *
     * @param request - UpdateTenantUserRolesRequest
     *
     * @returns UpdateTenantUserRolesResponse
     *
     * @param UpdateTenantUserRolesRequest $request
     *
     * @return UpdateTenantUserRolesResponse
     */
    public function updateTenantUserRoles($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateTenantUserRolesWithOptions($request, $headers, $runtime);
    }

    /**
     * Adds or removes users from a project role.
     *
     * @param request - UpdateUsersToRoleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateUsersToRoleResponse
     *
     * @param string                   $projectName
     * @param string                   $roleName
     * @param UpdateUsersToRoleRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateUsersToRoleResponse
     */
    public function updateUsersToRoleWithOptions($projectName, $roleName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->add) {
            @$body['add'] = $request->add;
        }

        if (null !== $request->remove) {
            @$body['remove'] = $request->remove;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateUsersToRole',
            'version' => '2022-01-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/projects/' . Url::percentEncode($projectName) . '/roles/' . Url::percentEncode($roleName) . '/users',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateUsersToRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds or removes users from a project role.
     *
     * @param request - UpdateUsersToRoleRequest
     *
     * @returns UpdateUsersToRoleResponse
     *
     * @param string                   $projectName
     * @param string                   $roleName
     * @param UpdateUsersToRoleRequest $request
     *
     * @return UpdateUsersToRoleResponse
     */
    public function updateUsersToRole($projectName, $roleName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateUsersToRoleWithOptions($projectName, $roleName, $request, $headers, $runtime);
    }
}
