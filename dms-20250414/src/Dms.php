<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dms\V20250414;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Dms\V20250414\Models\AddAgenticDataSourceRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\AddAgenticDataSourceResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\AddDataAgentMemoryRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\AddDataAgentMemoryResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\AddUserToDataAgentWorkspaceRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\AddUserToDataAgentWorkspaceResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\CheckDataAgentMemoryConfigRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CheckDataAgentMemoryConfigResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ConfigAirflowRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ConfigAirflowResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ConfigAirflowShrinkRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ConfigDataAgentMemoryRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ConfigDataAgentMemoryResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateAgenticSqlExecuteCredentialRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateAgenticSqlExecuteCredentialResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateAgentRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateAgentResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateAirflowLoginTokenRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateAirflowLoginTokenResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateAirflowRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateAirflowResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateAirflowShrinkRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateCustomAgentRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateCustomAgentResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateCustomAgentShrinkRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateDataAgentAccuracyTestRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateDataAgentAccuracyTestResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateDataAgentFeedbackRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateDataAgentFeedbackResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateDataAgentKnowledgeBaseRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateDataAgentKnowledgeBaseResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateDataAgentSessionRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateDataAgentSessionResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateDataAgentSessionShrinkRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateDataAgentSkillMetaRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateDataAgentSkillMetaResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateDataAgentThemeRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateDataAgentThemeResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateDataAgentWorkspaceRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateDataAgentWorkspaceResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateOneMetaSqlTemplateRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\CreateOneMetaSqlTemplateResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteAgenticDataSourceRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteAgenticDataSourceResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteAgenticVpcEndpointRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteAgenticVpcEndpointResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteAirflowRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteAirflowResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteCustomAgentRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteCustomAgentResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDataAgentAccuracyTestRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDataAgentAccuracyTestResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDataAgentKnowledgeBaseRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDataAgentKnowledgeBaseResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDataAgentMcpRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDataAgentMcpResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDataAgentMcpShrinkRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDataAgentMemoryRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDataAgentMemoryResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDataAgentRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDataAgentResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDataAgentSkillMetaRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDataAgentSkillMetaResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDataAgentWorkspaceRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDataAgentWorkspaceResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDocumentChunksRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDocumentChunksResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDocumentChunksShrinkRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDocumentRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteDocumentResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteFileUploadRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteFileUploadResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteOneMetaOssieModelRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteOneMetaOssieModelResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteOneMetaSqlTemplateRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteOneMetaSqlTemplateResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteWorkspaceCodeRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DeleteWorkspaceCodeResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeCustomAgentMonitorMetricsRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeCustomAgentMonitorMetricsResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeCustomAgentRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeCustomAgentResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentMetricsRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentMetricsResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentSessionRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentSessionResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentSkillDownloadRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentSkillDownloadResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentThemeRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentThemeResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentUserPermissionsRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentUserPermissionsResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentUserPermissionsShrinkRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDocumentRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDocumentResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeFileUploadSignatureRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeFileUploadSignatureResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeKnowledgeBaseStatsRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeKnowledgeBaseStatsResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeKnowledgeBaseUploadSignatureRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeKnowledgeBaseUploadSignatureResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeSkillFileUploadSignatureRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeSkillFileUploadSignatureResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\FileUploadCallbackRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\FileUploadCallbackResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetAgenticAgentByInstallTokenRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetAgenticAgentByInstallTokenResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetAgenticCatalogRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetAgenticCatalogResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetAgenticDatabaseRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetAgenticDatabaseResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetAgenticDataSourceRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetAgenticDataSourceResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetAgenticTableColumnRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetAgenticTableColumnResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetAgenticTableIndexRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetAgenticTableIndexResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetAirflowRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetAirflowResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetChatContentRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetChatContentResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetDataAgentMcpRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetDataAgentMcpResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetDataAgentSubAccountInfoRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetDataAgentSubAccountInfoResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetDataAgentTaskModelUsageMetricsRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetDataAgentTaskModelUsageMetricsResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetDataAgentTaskModelUsageMetricsShrinkRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetDataAgentTaskModelUsageRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetDataAgentTaskModelUsageResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetDataAgentTaskModelUsageShrinkRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetDataAgentThemeUploadSignatureRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetDataAgentThemeUploadSignatureResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetDataAgentWorkspaceInfoRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetDataAgentWorkspaceInfoResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetListMcpServerToolsResultRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetListMcpServerToolsResultResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetMyAgenticNotificationChannelAuthorizeUrlRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetMyAgenticNotificationChannelAuthorizeUrlResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetNotebookAndSubmitTaskRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetNotebookAndSubmitTaskResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetNotebookTaskStatusRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetNotebookTaskStatusResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetOneMetaOssieModelRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetOneMetaOssieModelResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetSqlConsoleOperationLogRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetSqlConsoleOperationLogResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetWorkspaceCodePublishSettingRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetWorkspaceCodePublishSettingResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetWorkspaceCodeRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetWorkspaceCodeResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetWorkspaceQuotaRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\GetWorkspaceQuotaResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ImportOneMetaOssieModelRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ImportOneMetaOssieModelResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\InitWorkspaceSystemMcpServerRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\InitWorkspaceSystemMcpServerResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\InstallDataAgentMcpRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\InstallDataAgentMcpResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAgenticCatalogRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAgenticCatalogResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAgenticDatabaseRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAgenticDatabaseResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAgenticDataSourcesRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAgenticDataSourcesResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAgenticGlobalSqlExecutionHistoriesRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAgenticGlobalSqlExecutionHistoriesResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAgenticSecurityPoliciesRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAgenticSecurityPoliciesResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAgenticSqlExecutionHistoriesRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAgenticSqlExecutionHistoriesResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAgenticTableBaseInfoRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAgenticTableBaseInfoResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAirflowsRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAirflowsResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAirflowVersionsRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListAirflowVersionsResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListCustomAgentMonitorSessionsRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListCustomAgentMonitorSessionsResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListCustomAgentRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListCustomAgentResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentAccuracyTestInstancesRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentAccuracyTestInstancesResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentAccuracyTestResultsRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentAccuracyTestResultsResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentAccuracyTestTasksRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentAccuracyTestTasksResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentMcpRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentMcpResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentMemoryRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentMemoryResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentSessionRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentSessionResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentSessionShrinkRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentSkillMetaRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentSkillMetaResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentThemeRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentThemeResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentWorkspaceMemberRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentWorkspaceMemberResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentWorkspaceRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataAgentWorkspaceResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataCenterDatabaseRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataCenterDatabaseResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataCenterTableRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDataCenterTableResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDocumentChunksRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDocumentChunksResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDocumentsRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListDocumentsResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListFileUploadRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListFileUploadResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListKnowledgeBasesRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListKnowledgeBasesResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListMyAgenticNotificationChannelConfigsRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListMyAgenticNotificationChannelConfigsResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListOneMetaOssieModelsRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListOneMetaOssieModelsResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListOneMetaSqlTemplatesRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListOneMetaSqlTemplatesResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListWorkspaceCodeRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ListWorkspaceCodeResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ModifyCustomAgentRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ModifyCustomAgentResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ModifyCustomAgentShrinkRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ModifyDataAgentMcpRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ModifyDataAgentMcpResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ModifyDataAgentThemeRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ModifyDataAgentThemeResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\OperateCustomAgentRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\OperateCustomAgentResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\RedeployAirflowRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\RedeployAirflowResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\RemoveUserToDataAgentWorkspaceRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\RemoveUserToDataAgentWorkspaceResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\ResetAgenticApiKeyRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\ResetAgenticApiKeyResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\RetrieveKnowledgeBaseRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\RetrieveKnowledgeBaseResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\SaveWorkspaceCodeRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\SaveWorkspaceCodeResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\SearchAgenticCatalogRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\SearchAgenticCatalogResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\SearchAgenticDatabaseRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\SearchAgenticDatabaseResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\SendChatMessageRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\SendChatMessageResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\SendChatMessageShrinkRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\SetWorkspaceCodePublishSettingRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\SetWorkspaceCodePublishSettingResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\SetWorkspaceQuotaRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\SetWorkspaceQuotaResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\StartDataAgentAccuracyTestTaskRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\StartDataAgentAccuracyTestTaskResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\StartListMcpServerToolsRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\StartListMcpServerToolsResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\StopDataAgentAccuracyTestTaskRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\StopDataAgentAccuracyTestTaskResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\TestAgenticDataSourceConnectionRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\TestAgenticDataSourceConnectionResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateAgenticDataSourceRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateAgenticDataSourceResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateAirflowRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateAirflowResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateAirflowShrinkRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateDataAgentAccuracyTestRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateDataAgentAccuracyTestResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateDataAgentMemoryRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateDataAgentMemoryResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateDataAgentSpaceInfoRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateDataAgentSpaceInfoResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateDataAgentWorkspaceMemberRoleRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateDataAgentWorkspaceMemberRoleResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateDocumentRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateDocumentResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateKnowledgeBaseRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateKnowledgeBaseResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateMyAgenticNotificationChannelConfigRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateMyAgenticNotificationChannelConfigResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateOneMetaOssieModelRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateOneMetaOssieModelResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateOneMetaSqlTemplateRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpdateOneMetaSqlTemplateResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\UploadDocumentRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\UploadDocumentResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\UploadDocumentShrinkRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpsertDocumentChunksRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\UpsertDocumentChunksResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\WorkspaceActionLogRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\WorkspaceActionLogResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\WorkspaceActionStatusRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\WorkspaceActionStatusResponse;
use AlibabaCloud\SDK\Dms\V20250414\Models\WorkspaceCodePublishRequest;
use AlibabaCloud\SDK\Dms\V20250414\Models\WorkspaceCodePublishResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Dms extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Dms';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('dms', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Creates a data source that can be accessed by the Agent data gateway.
     *
     * @remarks
     * Enter the connection and authentication information for the data source. The connection is automatically tested before saving. If the test succeeds, the data source is created and metadata synchronization starts.
     *
     * @param request - AddAgenticDataSourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddAgenticDataSourceResponse
     *
     * @param AddAgenticDataSourceRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return AddAgenticDataSourceResponse
     */
    public function addAgenticDataSourceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adbSparkResourceGroup) {
            @$query['AdbSparkResourceGroup'] = $request->adbSparkResourceGroup;
        }

        if (null !== $request->alias) {
            @$query['Alias'] = $request->alias;
        }

        if (null !== $request->authAccount) {
            @$query['AuthAccount'] = $request->authAccount;
        }

        if (null !== $request->authPassword) {
            @$query['AuthPassword'] = $request->authPassword;
        }

        if (null !== $request->authType) {
            @$query['AuthType'] = $request->authType;
        }

        if (null !== $request->catalogName) {
            @$query['CatalogName'] = $request->catalogName;
        }

        if (null !== $request->createMode) {
            @$query['CreateMode'] = $request->createMode;
        }

        if (null !== $request->dbType) {
            @$query['DbType'] = $request->dbType;
        }

        if (null !== $request->envType) {
            @$query['EnvType'] = $request->envType;
        }

        if (null !== $request->host) {
            @$query['Host'] = $request->host;
        }

        if (null !== $request->instanceResourceId) {
            @$query['InstanceResourceId'] = $request->instanceResourceId;
        }

        if (null !== $request->instanceSource) {
            @$query['InstanceSource'] = $request->instanceSource;
        }

        if (null !== $request->kmsSecret) {
            @$query['KmsSecret'] = $request->kmsSecret;
        }

        if (null !== $request->policyId) {
            @$query['PolicyId'] = $request->policyId;
        }

        if (null !== $request->port) {
            @$query['Port'] = $request->port;
        }

        if (null !== $request->roleArn) {
            @$query['RoleArn'] = $request->roleArn;
        }

        if (null !== $request->schema) {
            @$query['Schema'] = $request->schema;
        }

        if (null !== $request->snowflakeRole) {
            @$query['SnowflakeRole'] = $request->snowflakeRole;
        }

        if (null !== $request->snowflakeWarehouse) {
            @$query['SnowflakeWarehouse'] = $request->snowflakeWarehouse;
        }

        if (null !== $request->syncAlias) {
            @$query['SyncAlias'] = $request->syncAlias;
        }

        if (null !== $request->useSsl) {
            @$query['UseSsl'] = $request->useSsl;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddAgenticDataSource',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddAgenticDataSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a data source that can be accessed by the Agent data gateway.
     *
     * @remarks
     * Enter the connection and authentication information for the data source. The connection is automatically tested before saving. If the test succeeds, the data source is created and metadata synchronization starts.
     *
     * @param request - AddAgenticDataSourceRequest
     *
     * @returns AddAgenticDataSourceResponse
     *
     * @param AddAgenticDataSourceRequest $request
     *
     * @return AddAgenticDataSourceResponse
     */
    public function addAgenticDataSource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addAgenticDataSourceWithOptions($request, $runtime);
    }

    /**
     * Adds a memory entry to a DataAgent.
     *
     * @param request - AddDataAgentMemoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddDataAgentMemoryResponse
     *
     * @param AddDataAgentMemoryRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return AddDataAgentMemoryResponse
     */
    public function addDataAgentMemoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->content) {
            @$query['Content'] = $request->content;
        }

        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->fromId) {
            @$query['FromId'] = $request->fromId;
        }

        if (null !== $request->label) {
            @$query['Label'] = $request->label;
        }

        if (null !== $request->memFrom) {
            @$query['MemFrom'] = $request->memFrom;
        }

        if (null !== $request->sessionUuid) {
            @$query['SessionUuid'] = $request->sessionUuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddDataAgentMemory',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddDataAgentMemoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a memory entry to a DataAgent.
     *
     * @param request - AddDataAgentMemoryRequest
     *
     * @returns AddDataAgentMemoryResponse
     *
     * @param AddDataAgentMemoryRequest $request
     *
     * @return AddDataAgentMemoryResponse
     */
    public function addDataAgentMemory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addDataAgentMemoryWithOptions($request, $runtime);
    }

    /**
     * Adds a user to a specified workspace.
     *
     * @param request - AddUserToDataAgentWorkspaceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddUserToDataAgentWorkspaceResponse
     *
     * @param AddUserToDataAgentWorkspaceRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return AddUserToDataAgentWorkspaceResponse
     */
    public function addUserToDataAgentWorkspaceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->memberId) {
            @$query['MemberId'] = $request->memberId;
        }

        if (null !== $request->roleName) {
            @$query['RoleName'] = $request->roleName;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddUserToDataAgentWorkspace',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddUserToDataAgentWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a user to a specified workspace.
     *
     * @param request - AddUserToDataAgentWorkspaceRequest
     *
     * @returns AddUserToDataAgentWorkspaceResponse
     *
     * @param AddUserToDataAgentWorkspaceRequest $request
     *
     * @return AddUserToDataAgentWorkspaceResponse
     */
    public function addUserToDataAgentWorkspace($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addUserToDataAgentWorkspaceWithOptions($request, $runtime);
    }

    /**
     * CheckDataAgentMemoryConfig - Queries the memory generation and usage configuration of a DataAgent.
     *
     * @param request - CheckDataAgentMemoryConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckDataAgentMemoryConfigResponse
     *
     * @param CheckDataAgentMemoryConfigRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return CheckDataAgentMemoryConfigResponse
     */
    public function checkDataAgentMemoryConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckDataAgentMemoryConfig',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckDataAgentMemoryConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * CheckDataAgentMemoryConfig - Queries the memory generation and usage configuration of a DataAgent.
     *
     * @param request - CheckDataAgentMemoryConfigRequest
     *
     * @returns CheckDataAgentMemoryConfigResponse
     *
     * @param CheckDataAgentMemoryConfigRequest $request
     *
     * @return CheckDataAgentMemoryConfigResponse
     */
    public function checkDataAgentMemoryConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkDataAgentMemoryConfigWithOptions($request, $runtime);
    }

    /**
     * Update an Airflow instance\\"s custom configuration.
     *
     * @remarks
     * Configure the airflow\\.cfg file for DMS Airflow.
     *
     * @param tmpReq - ConfigAirflowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConfigAirflowResponse
     *
     * @param ConfigAirflowRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return ConfigAirflowResponse
     */
    public function configAirflowWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ConfigAirflowShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->customAirflowCfg) {
            $request->customAirflowCfgShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->customAirflowCfg, 'CustomAirflowCfg', 'simple');
        }

        $query = [];
        if (null !== $request->airflowId) {
            @$query['AirflowId'] = $request->airflowId;
        }

        if (null !== $request->customAirflowCfgShrink) {
            @$query['CustomAirflowCfg'] = $request->customAirflowCfgShrink;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ConfigAirflow',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ConfigAirflowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Update an Airflow instance\\"s custom configuration.
     *
     * @remarks
     * Configure the airflow\\.cfg file for DMS Airflow.
     *
     * @param request - ConfigAirflowRequest
     *
     * @returns ConfigAirflowResponse
     *
     * @param ConfigAirflowRequest $request
     *
     * @return ConfigAirflowResponse
     */
    public function configAirflow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->configAirflowWithOptions($request, $runtime);
    }

    /**
     * Configures memory generation and usage for a DataAgent.
     *
     * @param request - ConfigDataAgentMemoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConfigDataAgentMemoryResponse
     *
     * @param ConfigDataAgentMemoryRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ConfigDataAgentMemoryResponse
     */
    public function configDataAgentMemoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->enabled) {
            @$query['Enabled'] = $request->enabled;
        }

        if (null !== $request->recallEnabled) {
            @$query['RecallEnabled'] = $request->recallEnabled;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ConfigDataAgentMemory',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ConfigDataAgentMemoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures memory generation and usage for a DataAgent.
     *
     * @param request - ConfigDataAgentMemoryRequest
     *
     * @returns ConfigDataAgentMemoryResponse
     *
     * @param ConfigDataAgentMemoryRequest $request
     *
     * @return ConfigDataAgentMemoryResponse
     */
    public function configDataAgentMemory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->configDataAgentMemoryWithOptions($request, $runtime);
    }

    /**
     * Creates a Database Gateway agent identity.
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
        $query = [];
        if (null !== $request->agentName) {
            @$query['AgentName'] = $request->agentName;
        }

        if (null !== $request->agentType) {
            @$query['AgentType'] = $request->agentType;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->expireAfterSeconds) {
            @$query['ExpireAfterSeconds'] = $request->expireAfterSeconds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAgent',
            'version' => '2025-04-14',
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
     * Creates a Database Gateway agent identity.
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
     * Creates a temporary credential for an agent to execute SQL statements.
     *
     * @remarks
     * The credential is used to execute SQL statements through the data gateway (OneQuery) and can be restricted to the instance level or the database level.
     * Fixed properties of the credential:
     * - Validity period: 10 minutes after creation.
     * - Maximum number of connections: 500.
     *
     * @param request - CreateAgenticSqlExecuteCredentialRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAgenticSqlExecuteCredentialResponse
     *
     * @param CreateAgenticSqlExecuteCredentialRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return CreateAgenticSqlExecuteCredentialResponse
     */
    public function createAgenticSqlExecuteCredentialWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->catalogName) {
            @$query['CatalogName'] = $request->catalogName;
        }

        if (null !== $request->catalogUuid) {
            @$query['CatalogUuid'] = $request->catalogUuid;
        }

        if (null !== $request->databaseUuid) {
            @$query['DatabaseUuid'] = $request->databaseUuid;
        }

        if (null !== $request->qualifiedName) {
            @$query['QualifiedName'] = $request->qualifiedName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAgenticSqlExecuteCredential',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAgenticSqlExecuteCredentialResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a temporary credential for an agent to execute SQL statements.
     *
     * @remarks
     * The credential is used to execute SQL statements through the data gateway (OneQuery) and can be restricted to the instance level or the database level.
     * Fixed properties of the credential:
     * - Validity period: 10 minutes after creation.
     * - Maximum number of connections: 500.
     *
     * @param request - CreateAgenticSqlExecuteCredentialRequest
     *
     * @returns CreateAgenticSqlExecuteCredentialResponse
     *
     * @param CreateAgenticSqlExecuteCredentialRequest $request
     *
     * @return CreateAgenticSqlExecuteCredentialResponse
     */
    public function createAgenticSqlExecuteCredential($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAgenticSqlExecuteCredentialWithOptions($request, $runtime);
    }

    /**
     * Creates an Airflow instance in a workspace.
     *
     * @remarks
     * Creates an Airflow instance in a workspace.
     *
     * @param tmpReq - CreateAirflowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAirflowResponse
     *
     * @param CreateAirflowRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return CreateAirflowResponse
     */
    public function createAirflowWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateAirflowShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->dataMountInfoList) {
            $request->dataMountInfoListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dataMountInfoList, 'DataMountInfoList', 'json');
        }

        $query = [];
        if (null !== $request->airflowName) {
            @$query['AirflowName'] = $request->airflowName;
        }

        if (null !== $request->airflowVersion) {
            @$query['AirflowVersion'] = $request->airflowVersion;
        }

        if (null !== $request->appSpec) {
            @$query['AppSpec'] = $request->appSpec;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dagsDir) {
            @$query['DagsDir'] = $request->dagsDir;
        }

        if (null !== $request->dataMountInfoListShrink) {
            @$query['DataMountInfoList'] = $request->dataMountInfoListShrink;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->enableLineage) {
            @$query['EnableLineage'] = $request->enableLineage;
        }

        if (null !== $request->enableServerless) {
            @$query['EnableServerless'] = $request->enableServerless;
        }

        if (null !== $request->gracefulShutdownTimeout) {
            @$query['GracefulShutdownTimeout'] = $request->gracefulShutdownTimeout;
        }

        if (null !== $request->lineageReplicas) {
            @$query['LineageReplicas'] = $request->lineageReplicas;
        }

        if (null !== $request->lineageSpec) {
            @$query['LineageSpec'] = $request->lineageSpec;
        }

        if (null !== $request->ossBucketName) {
            @$query['OssBucketName'] = $request->ossBucketName;
        }

        if (null !== $request->ossPath) {
            @$query['OssPath'] = $request->ossPath;
        }

        if (null !== $request->pluginsDir) {
            @$query['PluginsDir'] = $request->pluginsDir;
        }

        if (null !== $request->requirementFile) {
            @$query['RequirementFile'] = $request->requirementFile;
        }

        if (null !== $request->securityGroupId) {
            @$query['SecurityGroupId'] = $request->securityGroupId;
        }

        if (null !== $request->startupFile) {
            @$query['StartupFile'] = $request->startupFile;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        if (null !== $request->workerServerlessReplicas) {
            @$query['WorkerServerlessReplicas'] = $request->workerServerlessReplicas;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAirflow',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAirflowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an Airflow instance in a workspace.
     *
     * @remarks
     * Creates an Airflow instance in a workspace.
     *
     * @param request - CreateAirflowRequest
     *
     * @returns CreateAirflowResponse
     *
     * @param CreateAirflowRequest $request
     *
     * @return CreateAirflowResponse
     */
    public function createAirflow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAirflowWithOptions($request, $runtime);
    }

    /**
     * Obtains logon credentials for an Airflow instance hosted by Data Management Service (DMS). Use the returned token and host endpoint to construct a logon URL for the Airflow web UI.
     *
     * @param request - CreateAirflowLoginTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAirflowLoginTokenResponse
     *
     * @param CreateAirflowLoginTokenRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateAirflowLoginTokenResponse
     */
    public function createAirflowLoginTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->airflowId) {
            @$query['AirflowId'] = $request->airflowId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAirflowLoginToken',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAirflowLoginTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains logon credentials for an Airflow instance hosted by Data Management Service (DMS). Use the returned token and host endpoint to construct a logon URL for the Airflow web UI.
     *
     * @param request - CreateAirflowLoginTokenRequest
     *
     * @returns CreateAirflowLoginTokenResponse
     *
     * @param CreateAirflowLoginTokenRequest $request
     *
     * @return CreateAirflowLoginTokenResponse
     */
    public function createAirflowLoginToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAirflowLoginTokenWithOptions($request, $runtime);
    }

    /**
     * Creates a custom agent in a personal space or workspace.
     *
     * @param tmpReq - CreateCustomAgentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCustomAgentResponse
     *
     * @param CreateCustomAgentRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return CreateCustomAgentResponse
     */
    public function createCustomAgentWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateCustomAgentShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->callbackConfig) {
            $request->callbackConfigShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->callbackConfig, 'CallbackConfig', 'json');
        }

        if (null !== $tmpReq->executionConfig) {
            $request->executionConfigShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->executionConfig, 'ExecutionConfig', 'json');
        }

        if (null !== $tmpReq->knowledgeConfigList) {
            $request->knowledgeConfigListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->knowledgeConfigList, 'KnowledgeConfigList', 'json');
        }

        if (null !== $tmpReq->knowledgeSemanticConfigList) {
            $request->knowledgeSemanticConfigListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->knowledgeSemanticConfigList, 'KnowledgeSemanticConfigList', 'json');
        }

        if (null !== $tmpReq->ontologyConfigList) {
            $request->ontologyConfigListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->ontologyConfigList, 'OntologyConfigList', 'json');
        }

        if (null !== $tmpReq->recommendQuestionList) {
            $request->recommendQuestionListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->recommendQuestionList, 'RecommendQuestionList', 'json');
        }

        if (null !== $tmpReq->scheduleTaskConfig) {
            $request->scheduleTaskConfigShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->scheduleTaskConfig, 'ScheduleTaskConfig', 'json');
        }

        if (null !== $tmpReq->userSpecifiedSkillList) {
            $request->userSpecifiedSkillListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->userSpecifiedSkillList, 'UserSpecifiedSkillList', 'json');
        }

        $query = [];
        if (null !== $request->agentType) {
            @$query['AgentType'] = $request->agentType;
        }

        if (null !== $request->callbackConfigShrink) {
            @$query['CallbackConfig'] = $request->callbackConfigShrink;
        }

        if (null !== $request->createFrom) {
            @$query['CreateFrom'] = $request->createFrom;
        }

        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->dataJson) {
            @$query['DataJson'] = $request->dataJson;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->executionConfigShrink) {
            @$query['ExecutionConfig'] = $request->executionConfigShrink;
        }

        if (null !== $request->instruction) {
            @$query['Instruction'] = $request->instruction;
        }

        if (null !== $request->knowledge) {
            @$query['Knowledge'] = $request->knowledge;
        }

        if (null !== $request->knowledgeConfigListShrink) {
            @$query['KnowledgeConfigList'] = $request->knowledgeConfigListShrink;
        }

        if (null !== $request->knowledgeSemanticConfigListShrink) {
            @$query['KnowledgeSemanticConfigList'] = $request->knowledgeSemanticConfigListShrink;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->ontologyConfigListShrink) {
            @$query['OntologyConfigList'] = $request->ontologyConfigListShrink;
        }

        if (null !== $request->recommendQuestionListShrink) {
            @$query['RecommendQuestionList'] = $request->recommendQuestionListShrink;
        }

        if (null !== $request->relatedSessionId) {
            @$query['RelatedSessionId'] = $request->relatedSessionId;
        }

        if (null !== $request->scheduleTaskConfigShrink) {
            @$query['ScheduleTaskConfig'] = $request->scheduleTaskConfigShrink;
        }

        if (null !== $request->textReportConfig) {
            @$query['TextReportConfig'] = $request->textReportConfig;
        }

        if (null !== $request->userSpecifiedSkillListShrink) {
            @$query['UserSpecifiedSkillList'] = $request->userSpecifiedSkillListShrink;
        }

        if (null !== $request->webReportConfig) {
            @$query['WebReportConfig'] = $request->webReportConfig;
        }

        if (null !== $request->webReportTheme) {
            @$query['WebReportTheme'] = $request->webReportTheme;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCustomAgent',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCustomAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a custom agent in a personal space or workspace.
     *
     * @param request - CreateCustomAgentRequest
     *
     * @returns CreateCustomAgentResponse
     *
     * @param CreateCustomAgentRequest $request
     *
     * @return CreateCustomAgentResponse
     */
    public function createCustomAgent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCustomAgentWithOptions($request, $runtime);
    }

    /**
     * Creates an accuracy test instance.
     *
     * @param request - CreateDataAgentAccuracyTestRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDataAgentAccuracyTestResponse
     *
     * @param CreateDataAgentAccuracyTestRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return CreateDataAgentAccuracyTestResponse
     */
    public function createDataAgentAccuracyTestWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customAgentId) {
            @$query['CustomAgentId'] = $request->customAgentId;
        }

        if (null !== $request->dataset) {
            @$query['Dataset'] = $request->dataset;
        }

        if (null !== $request->datasource) {
            @$query['Datasource'] = $request->datasource;
        }

        if (null !== $request->desc) {
            @$query['Desc'] = $request->desc;
        }

        if (null !== $request->dmsUnit) {
            @$query['DmsUnit'] = $request->dmsUnit;
        }

        if (null !== $request->evaluationPrompt) {
            @$query['EvaluationPrompt'] = $request->evaluationPrompt;
        }

        if (null !== $request->fileId) {
            @$query['FileId'] = $request->fileId;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->maxConcurrent) {
            @$query['MaxConcurrent'] = $request->maxConcurrent;
        }

        if (null !== $request->mode) {
            @$query['Mode'] = $request->mode;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->needDelete) {
            @$query['NeedDelete'] = $request->needDelete;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDataAgentAccuracyTest',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDataAgentAccuracyTestResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an accuracy test instance.
     *
     * @param request - CreateDataAgentAccuracyTestRequest
     *
     * @returns CreateDataAgentAccuracyTestResponse
     *
     * @param CreateDataAgentAccuracyTestRequest $request
     *
     * @return CreateDataAgentAccuracyTestResponse
     */
    public function createDataAgentAccuracyTest($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDataAgentAccuracyTestWithOptions($request, $runtime);
    }

    /**
     * Creates feedback for a DataAgent.
     *
     * @param request - CreateDataAgentFeedbackRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDataAgentFeedbackResponse
     *
     * @param CreateDataAgentFeedbackRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateDataAgentFeedbackResponse
     */
    public function createDataAgentFeedbackWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->feedbackContent) {
            @$query['FeedbackContent'] = $request->feedbackContent;
        }

        if (null !== $request->feedbackType) {
            @$query['FeedbackType'] = $request->feedbackType;
        }

        if (null !== $request->likeValue) {
            @$query['LikeValue'] = $request->likeValue;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        if (null !== $request->targetId) {
            @$query['TargetId'] = $request->targetId;
        }

        if (null !== $request->targetType) {
            @$query['TargetType'] = $request->targetType;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDataAgentFeedback',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDataAgentFeedbackResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates feedback for a DataAgent.
     *
     * @param request - CreateDataAgentFeedbackRequest
     *
     * @returns CreateDataAgentFeedbackResponse
     *
     * @param CreateDataAgentFeedbackRequest $request
     *
     * @return CreateDataAgentFeedbackResponse
     */
    public function createDataAgentFeedback($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDataAgentFeedbackWithOptions($request, $runtime);
    }

    /**
     * Creates a DataAgent knowledge base. The knowledge base creator has read and write permissions. Other workspace members have permission to use it.
     *
     * @param request - CreateDataAgentKnowledgeBaseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDataAgentKnowledgeBaseResponse
     *
     * @param CreateDataAgentKnowledgeBaseRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return CreateDataAgentKnowledgeBaseResponse
     */
    public function createDataAgentKnowledgeBaseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->fromKbUuid) {
            @$query['FromKbUuid'] = $request->fromKbUuid;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDataAgentKnowledgeBase',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDataAgentKnowledgeBaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a DataAgent knowledge base. The knowledge base creator has read and write permissions. Other workspace members have permission to use it.
     *
     * @param request - CreateDataAgentKnowledgeBaseRequest
     *
     * @returns CreateDataAgentKnowledgeBaseResponse
     *
     * @param CreateDataAgentKnowledgeBaseRequest $request
     *
     * @return CreateDataAgentKnowledgeBaseResponse
     */
    public function createDataAgentKnowledgeBase($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDataAgentKnowledgeBaseWithOptions($request, $runtime);
    }

    /**
     * Creates a DataAgent session.
     *
     * @param tmpReq - CreateDataAgentSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDataAgentSessionResponse
     *
     * @param CreateDataAgentSessionRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return CreateDataAgentSessionResponse
     */
    public function createDataAgentSessionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateDataAgentSessionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->sessionConfig) {
            $request->sessionConfigShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->sessionConfig, 'SessionConfig', 'json');
        }

        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->file) {
            @$query['File'] = $request->file;
        }

        if (null !== $request->sessionConfigShrink) {
            @$query['SessionConfig'] = $request->sessionConfigShrink;
        }

        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDataAgentSession',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDataAgentSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a DataAgent session.
     *
     * @param request - CreateDataAgentSessionRequest
     *
     * @returns CreateDataAgentSessionResponse
     *
     * @param CreateDataAgentSessionRequest $request
     *
     * @return CreateDataAgentSessionResponse
     */
    public function createDataAgentSession($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDataAgentSessionWithOptions($request, $runtime);
    }

    /**
     * Creates and registers a DataAgent skill.
     *
     * @param request - CreateDataAgentSkillMetaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDataAgentSkillMetaResponse
     *
     * @param CreateDataAgentSkillMetaRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateDataAgentSkillMetaResponse
     */
    public function createDataAgentSkillMetaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->skillId) {
            @$query['SkillId'] = $request->skillId;
        }

        if (null !== $request->skillName) {
            @$query['SkillName'] = $request->skillName;
        }

        if (null !== $request->uploadLocation) {
            @$query['UploadLocation'] = $request->uploadLocation;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDataAgentSkillMeta',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDataAgentSkillMetaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates and registers a DataAgent skill.
     *
     * @param request - CreateDataAgentSkillMetaRequest
     *
     * @returns CreateDataAgentSkillMetaResponse
     *
     * @param CreateDataAgentSkillMetaRequest $request
     *
     * @return CreateDataAgentSkillMetaResponse
     */
    public function createDataAgentSkillMeta($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDataAgentSkillMetaWithOptions($request, $runtime);
    }

    /**
     * Creates a DataAgent theme.
     *
     * @param request - CreateDataAgentThemeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDataAgentThemeResponse
     *
     * @param CreateDataAgentThemeRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return CreateDataAgentThemeResponse
     */
    public function createDataAgentThemeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->fileFrom) {
            @$query['FileFrom'] = $request->fileFrom;
        }

        if (null !== $request->themeId) {
            @$query['ThemeId'] = $request->themeId;
        }

        if (null !== $request->themeName) {
            @$query['ThemeName'] = $request->themeName;
        }

        if (null !== $request->themeType) {
            @$query['ThemeType'] = $request->themeType;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDataAgentTheme',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDataAgentThemeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a DataAgent theme.
     *
     * @param request - CreateDataAgentThemeRequest
     *
     * @returns CreateDataAgentThemeResponse
     *
     * @param CreateDataAgentThemeRequest $request
     *
     * @return CreateDataAgentThemeResponse
     */
    public function createDataAgentTheme($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDataAgentThemeWithOptions($request, $runtime);
    }

    /**
     * Creates a DataAgent collaborative workspace.
     *
     * @param request - CreateDataAgentWorkspaceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDataAgentWorkspaceResponse
     *
     * @param CreateDataAgentWorkspaceRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateDataAgentWorkspaceResponse
     */
    public function createDataAgentWorkspaceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->config) {
            @$query['Config'] = $request->config;
        }

        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->isSessionShareEnabled) {
            @$query['IsSessionShareEnabled'] = $request->isSessionShareEnabled;
        }

        if (null !== $request->workspaceDesc) {
            @$query['WorkspaceDesc'] = $request->workspaceDesc;
        }

        if (null !== $request->workspaceName) {
            @$query['WorkspaceName'] = $request->workspaceName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDataAgentWorkspace',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDataAgentWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a DataAgent collaborative workspace.
     *
     * @param request - CreateDataAgentWorkspaceRequest
     *
     * @returns CreateDataAgentWorkspaceResponse
     *
     * @param CreateDataAgentWorkspaceRequest $request
     *
     * @return CreateDataAgentWorkspaceResponse
     */
    public function createDataAgentWorkspace($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDataAgentWorkspaceWithOptions($request, $runtime);
    }

    /**
     * Creates an SQL template.
     *
     * @param request - CreateOneMetaSqlTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOneMetaSqlTemplateResponse
     *
     * @param CreateOneMetaSqlTemplateRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateOneMetaSqlTemplateResponse
     */
    public function createOneMetaSqlTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->catalogUuid) {
            @$query['CatalogUuid'] = $request->catalogUuid;
        }

        if (null !== $request->databaseUuid) {
            @$query['DatabaseUuid'] = $request->databaseUuid;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->expr) {
            @$query['Expr'] = $request->expr;
        }

        if (null !== $request->source) {
            @$query['Source'] = $request->source;
        }

        if (null !== $request->sqlParams) {
            @$query['SqlParams'] = $request->sqlParams;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateOneMetaSqlTemplate',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateOneMetaSqlTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an SQL template.
     *
     * @param request - CreateOneMetaSqlTemplateRequest
     *
     * @returns CreateOneMetaSqlTemplateResponse
     *
     * @param CreateOneMetaSqlTemplateRequest $request
     *
     * @return CreateOneMetaSqlTemplateResponse
     */
    public function createOneMetaSqlTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createOneMetaSqlTemplateWithOptions($request, $runtime);
    }

    /**
     * Deletes a data source and its associated metadata catalog.
     *
     * @remarks
     * After deletion, the data source can no longer establish connections and cannot be recovered by calling the enable API operation.
     *
     * @param request - DeleteAgenticDataSourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAgenticDataSourceResponse
     *
     * @param DeleteAgenticDataSourceRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteAgenticDataSourceResponse
     */
    public function deleteAgenticDataSourceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dataSourceUuid) {
            @$query['DataSourceUuid'] = $request->dataSourceUuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAgenticDataSource',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAgenticDataSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a data source and its associated metadata catalog.
     *
     * @remarks
     * After deletion, the data source can no longer establish connections and cannot be recovered by calling the enable API operation.
     *
     * @param request - DeleteAgenticDataSourceRequest
     *
     * @returns DeleteAgenticDataSourceResponse
     *
     * @param DeleteAgenticDataSourceRequest $request
     *
     * @return DeleteAgenticDataSourceResponse
     */
    public function deleteAgenticDataSource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAgenticDataSourceWithOptions($request, $runtime);
    }

    /**
     * Submits an asynchronous deletion request for a VPC endpoint and returns the acceptance result.
     *
     * @remarks
     * After deletion, no new connections can be established for this data source, and it cannot be recovered by calling the enable operation.
     *
     * @param request - DeleteAgenticVpcEndpointRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAgenticVpcEndpointResponse
     *
     * @param DeleteAgenticVpcEndpointRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteAgenticVpcEndpointResponse
     */
    public function deleteAgenticVpcEndpointWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endpointId) {
            @$query['EndpointId'] = $request->endpointId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAgenticVpcEndpoint',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAgenticVpcEndpointResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits an asynchronous deletion request for a VPC endpoint and returns the acceptance result.
     *
     * @remarks
     * After deletion, no new connections can be established for this data source, and it cannot be recovered by calling the enable operation.
     *
     * @param request - DeleteAgenticVpcEndpointRequest
     *
     * @returns DeleteAgenticVpcEndpointResponse
     *
     * @param DeleteAgenticVpcEndpointRequest $request
     *
     * @return DeleteAgenticVpcEndpointResponse
     */
    public function deleteAgenticVpcEndpoint($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAgenticVpcEndpointWithOptions($request, $runtime);
    }

    /**
     * Deletes an Airflow instance.
     *
     * @param request - DeleteAirflowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAirflowResponse
     *
     * @param DeleteAirflowRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteAirflowResponse
     */
    public function deleteAirflowWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->airflowId) {
            @$query['AirflowId'] = $request->airflowId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAirflow',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAirflowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an Airflow instance.
     *
     * @param request - DeleteAirflowRequest
     *
     * @returns DeleteAirflowResponse
     *
     * @param DeleteAirflowRequest $request
     *
     * @return DeleteAirflowResponse
     */
    public function deleteAirflow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAirflowWithOptions($request, $runtime);
    }

    /**
     * Delete a custom agent in your personal workspace or a shared workspace. Note: Only custom agents that are newly created or offline can be deleted.
     *
     * @param request - DeleteCustomAgentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCustomAgentResponse
     *
     * @param DeleteCustomAgentRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteCustomAgentResponse
     */
    public function deleteCustomAgentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customAgentId) {
            @$query['CustomAgentId'] = $request->customAgentId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCustomAgent',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCustomAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Delete a custom agent in your personal workspace or a shared workspace. Note: Only custom agents that are newly created or offline can be deleted.
     *
     * @param request - DeleteCustomAgentRequest
     *
     * @returns DeleteCustomAgentResponse
     *
     * @param DeleteCustomAgentRequest $request
     *
     * @return DeleteCustomAgentResponse
     */
    public function deleteCustomAgent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCustomAgentWithOptions($request, $runtime);
    }

    /**
     * Releases a DataAgent seat.
     *
     * @param request - DeleteDataAgentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDataAgentResponse
     *
     * @param DeleteDataAgentRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteDataAgentResponse
     */
    public function deleteDataAgentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDataAgent',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDataAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Releases a DataAgent seat.
     *
     * @param request - DeleteDataAgentRequest
     *
     * @returns DeleteDataAgentResponse
     *
     * @param DeleteDataAgentRequest $request
     *
     * @return DeleteDataAgentResponse
     */
    public function deleteDataAgent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDataAgentWithOptions($request, $runtime);
    }

    /**
     * Deletes an accuracy test configuration item.
     *
     * @remarks
     * Deletes an accuracy test item.
     *
     * @param request - DeleteDataAgentAccuracyTestRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDataAgentAccuracyTestResponse
     *
     * @param DeleteDataAgentAccuracyTestRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DeleteDataAgentAccuracyTestResponse
     */
    public function deleteDataAgentAccuracyTestWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accuracyTestInsId) {
            @$query['AccuracyTestInsId'] = $request->accuracyTestInsId;
        }

        if (null !== $request->dmsUnit) {
            @$query['DmsUnit'] = $request->dmsUnit;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDataAgentAccuracyTest',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDataAgentAccuracyTestResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an accuracy test configuration item.
     *
     * @remarks
     * Deletes an accuracy test item.
     *
     * @param request - DeleteDataAgentAccuracyTestRequest
     *
     * @returns DeleteDataAgentAccuracyTestResponse
     *
     * @param DeleteDataAgentAccuracyTestRequest $request
     *
     * @return DeleteDataAgentAccuracyTestResponse
     */
    public function deleteDataAgentAccuracyTest($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDataAgentAccuracyTestWithOptions($request, $runtime);
    }

    /**
     * Deletes a DataAgent knowledge base.
     *
     * @param request - DeleteDataAgentKnowledgeBaseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDataAgentKnowledgeBaseResponse
     *
     * @param DeleteDataAgentKnowledgeBaseRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DeleteDataAgentKnowledgeBaseResponse
     */
    public function deleteDataAgentKnowledgeBaseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->kbUuid) {
            @$query['KbUuid'] = $request->kbUuid;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDataAgentKnowledgeBase',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDataAgentKnowledgeBaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a DataAgent knowledge base.
     *
     * @param request - DeleteDataAgentKnowledgeBaseRequest
     *
     * @returns DeleteDataAgentKnowledgeBaseResponse
     *
     * @param DeleteDataAgentKnowledgeBaseRequest $request
     *
     * @return DeleteDataAgentKnowledgeBaseResponse
     */
    public function deleteDataAgentKnowledgeBase($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDataAgentKnowledgeBaseWithOptions($request, $runtime);
    }

    /**
     * Deletes MCP Servers from a specified workspace.
     *
     * @param tmpReq - DeleteDataAgentMcpRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDataAgentMcpResponse
     *
     * @param DeleteDataAgentMcpRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteDataAgentMcpResponse
     */
    public function deleteDataAgentMcpWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteDataAgentMcpShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->mcpServerIds) {
            $request->mcpServerIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->mcpServerIds, 'McpServerIds', 'json');
        }

        $query = [];
        if (null !== $request->mcpServerIdsShrink) {
            @$query['McpServerIds'] = $request->mcpServerIdsShrink;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDataAgentMcp',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDataAgentMcpResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes MCP Servers from a specified workspace.
     *
     * @param request - DeleteDataAgentMcpRequest
     *
     * @returns DeleteDataAgentMcpResponse
     *
     * @param DeleteDataAgentMcpRequest $request
     *
     * @return DeleteDataAgentMcpResponse
     */
    public function deleteDataAgentMcp($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDataAgentMcpWithOptions($request, $runtime);
    }

    /**
     * Deletes the memory of a DataAgent.
     *
     * @param request - DeleteDataAgentMemoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDataAgentMemoryResponse
     *
     * @param DeleteDataAgentMemoryRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteDataAgentMemoryResponse
     */
    public function deleteDataAgentMemoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->uuid) {
            @$query['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDataAgentMemory',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDataAgentMemoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the memory of a DataAgent.
     *
     * @param request - DeleteDataAgentMemoryRequest
     *
     * @returns DeleteDataAgentMemoryResponse
     *
     * @param DeleteDataAgentMemoryRequest $request
     *
     * @return DeleteDataAgentMemoryResponse
     */
    public function deleteDataAgentMemory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDataAgentMemoryWithOptions($request, $runtime);
    }

    /**
     * Deletes a DataAgent skill.
     *
     * @param request - DeleteDataAgentSkillMetaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDataAgentSkillMetaResponse
     *
     * @param DeleteDataAgentSkillMetaRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteDataAgentSkillMetaResponse
     */
    public function deleteDataAgentSkillMetaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->skillId) {
            @$query['SkillId'] = $request->skillId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDataAgentSkillMeta',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDataAgentSkillMetaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a DataAgent skill.
     *
     * @param request - DeleteDataAgentSkillMetaRequest
     *
     * @returns DeleteDataAgentSkillMetaResponse
     *
     * @param DeleteDataAgentSkillMetaRequest $request
     *
     * @return DeleteDataAgentSkillMetaResponse
     */
    public function deleteDataAgentSkillMeta($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDataAgentSkillMetaWithOptions($request, $runtime);
    }

    /**
     * Deletes a DataAgent workspace.
     *
     * @param request - DeleteDataAgentWorkspaceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDataAgentWorkspaceResponse
     *
     * @param DeleteDataAgentWorkspaceRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteDataAgentWorkspaceResponse
     */
    public function deleteDataAgentWorkspaceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDataAgentWorkspace',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDataAgentWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a DataAgent workspace.
     *
     * @param request - DeleteDataAgentWorkspaceRequest
     *
     * @returns DeleteDataAgentWorkspaceResponse
     *
     * @param DeleteDataAgentWorkspaceRequest $request
     *
     * @return DeleteDataAgentWorkspaceResponse
     */
    public function deleteDataAgentWorkspace($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDataAgentWorkspaceWithOptions($request, $runtime);
    }

    /**
     * Deletes a document from a specified knowledge base.
     *
     * @param request - DeleteDocumentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDocumentResponse
     *
     * @param DeleteDocumentRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteDocumentResponse
     */
    public function deleteDocumentWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->documentName) {
            @$body['DocumentName'] = $request->documentName;
        }

        if (null !== $request->kbUuid) {
            @$body['KbUuid'] = $request->kbUuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteDocument',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDocumentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a document from a specified knowledge base.
     *
     * @param request - DeleteDocumentRequest
     *
     * @returns DeleteDocumentResponse
     *
     * @param DeleteDocumentRequest $request
     *
     * @return DeleteDocumentResponse
     */
    public function deleteDocument($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDocumentWithOptions($request, $runtime);
    }

    /**
     * Deletes chunks from a document in a knowledge base.
     *
     * @param tmpReq - DeleteDocumentChunksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDocumentChunksResponse
     *
     * @param DeleteDocumentChunksRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteDocumentChunksResponse
     */
    public function deleteDocumentChunksWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteDocumentChunksShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->chunkIds) {
            $request->chunkIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->chunkIds, 'ChunkIds', 'json');
        }

        $body = [];
        if (null !== $request->chunkIdsShrink) {
            @$body['ChunkIds'] = $request->chunkIdsShrink;
        }

        if (null !== $request->documentName) {
            @$body['DocumentName'] = $request->documentName;
        }

        if (null !== $request->kbUuid) {
            @$body['KbUuid'] = $request->kbUuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteDocumentChunks',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDocumentChunksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes chunks from a document in a knowledge base.
     *
     * @param request - DeleteDocumentChunksRequest
     *
     * @returns DeleteDocumentChunksResponse
     *
     * @param DeleteDocumentChunksRequest $request
     *
     * @return DeleteDocumentChunksResponse
     */
    public function deleteDocumentChunks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDocumentChunksWithOptions($request, $runtime);
    }

    /**
     * DeleteFileUpload.
     *
     * @param request - DeleteFileUploadRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteFileUploadResponse
     *
     * @param DeleteFileUploadRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteFileUploadResponse
     */
    public function deleteFileUploadWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->callFrom) {
            @$query['CallFrom'] = $request->callFrom;
        }

        if (null !== $request->dmsUnit) {
            @$query['DmsUnit'] = $request->dmsUnit;
        }

        if (null !== $request->fileId) {
            @$query['FileId'] = $request->fileId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteFileUpload',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteFileUploadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * DeleteFileUpload.
     *
     * @param request - DeleteFileUploadRequest
     *
     * @returns DeleteFileUploadResponse
     *
     * @param DeleteFileUploadRequest $request
     *
     * @return DeleteFileUploadResponse
     */
    public function deleteFileUpload($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteFileUploadWithOptions($request, $runtime);
    }

    /**
     * Deletes an Ossie model from onemeta 3.0.
     *
     * @param request - DeleteOneMetaOssieModelRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteOneMetaOssieModelResponse
     *
     * @param DeleteOneMetaOssieModelRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteOneMetaOssieModelResponse
     */
    public function deleteOneMetaOssieModelWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->knowledgeUuid) {
            @$query['KnowledgeUuid'] = $request->knowledgeUuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteOneMetaOssieModel',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteOneMetaOssieModelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an Ossie model from onemeta 3.0.
     *
     * @param request - DeleteOneMetaOssieModelRequest
     *
     * @returns DeleteOneMetaOssieModelResponse
     *
     * @param DeleteOneMetaOssieModelRequest $request
     *
     * @return DeleteOneMetaOssieModelResponse
     */
    public function deleteOneMetaOssieModel($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteOneMetaOssieModelWithOptions($request, $runtime);
    }

    /**
     * Deletes a knowledge base in OneMeta 3.0.
     *
     * @param request - DeleteOneMetaSqlTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteOneMetaSqlTemplateResponse
     *
     * @param DeleteOneMetaSqlTemplateRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteOneMetaSqlTemplateResponse
     */
    public function deleteOneMetaSqlTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->knowledgeUuid) {
            @$query['KnowledgeUuid'] = $request->knowledgeUuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteOneMetaSqlTemplate',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteOneMetaSqlTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a knowledge base in OneMeta 3.0.
     *
     * @param request - DeleteOneMetaSqlTemplateRequest
     *
     * @returns DeleteOneMetaSqlTemplateResponse
     *
     * @param DeleteOneMetaSqlTemplateRequest $request
     *
     * @return DeleteOneMetaSqlTemplateResponse
     */
    public function deleteOneMetaSqlTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteOneMetaSqlTemplateWithOptions($request, $runtime);
    }

    /**
     * Deletes a code file or directory from a workspace.
     *
     * @remarks
     * This operation permanently removes a specified code file or directory.
     *
     * @param request - DeleteWorkspaceCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteWorkspaceCodeResponse
     *
     * @param DeleteWorkspaceCodeRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteWorkspaceCodeResponse
     */
    public function deleteWorkspaceCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->path) {
            @$query['Path'] = $request->path;
        }

        if (null !== $request->repo) {
            @$query['Repo'] = $request->repo;
        }

        if (null !== $request->symlink) {
            @$query['Symlink'] = $request->symlink;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteWorkspaceCode',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteWorkspaceCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a code file or directory from a workspace.
     *
     * @remarks
     * This operation permanently removes a specified code file or directory.
     *
     * @param request - DeleteWorkspaceCodeRequest
     *
     * @returns DeleteWorkspaceCodeResponse
     *
     * @param DeleteWorkspaceCodeRequest $request
     *
     * @return DeleteWorkspaceCodeResponse
     */
    public function deleteWorkspaceCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteWorkspaceCodeWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a custom agent by custom agent ID.
     *
     * @param request - DescribeCustomAgentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCustomAgentResponse
     *
     * @param DescribeCustomAgentRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeCustomAgentResponse
     */
    public function describeCustomAgentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customAgentId) {
            @$query['CustomAgentId'] = $request->customAgentId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCustomAgent',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCustomAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a custom agent by custom agent ID.
     *
     * @param request - DescribeCustomAgentRequest
     *
     * @returns DescribeCustomAgentResponse
     *
     * @param DescribeCustomAgentRequest $request
     *
     * @return DescribeCustomAgentResponse
     */
    public function describeCustomAgent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCustomAgentWithOptions($request, $runtime);
    }

    /**
     * DescribeCustomAgentMonitorMetrics - Retrieves monitoring metrics data for custom agents, including trend data.
     *
     * @param request - DescribeCustomAgentMonitorMetricsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCustomAgentMonitorMetricsResponse
     *
     * @param DescribeCustomAgentMonitorMetricsRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return DescribeCustomAgentMonitorMetricsResponse
     */
    public function describeCustomAgentMonitorMetricsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customAgentId) {
            @$query['CustomAgentId'] = $request->customAgentId;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->granularity) {
            @$query['Granularity'] = $request->granularity;
        }

        if (null !== $request->queryType) {
            @$query['QueryType'] = $request->queryType;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCustomAgentMonitorMetrics',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCustomAgentMonitorMetricsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * DescribeCustomAgentMonitorMetrics - Retrieves monitoring metrics data for custom agents, including trend data.
     *
     * @param request - DescribeCustomAgentMonitorMetricsRequest
     *
     * @returns DescribeCustomAgentMonitorMetricsResponse
     *
     * @param DescribeCustomAgentMonitorMetricsRequest $request
     *
     * @return DescribeCustomAgentMonitorMetricsResponse
     */
    public function describeCustomAgentMonitorMetrics($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCustomAgentMonitorMetricsWithOptions($request, $runtime);
    }

    /**
     * Queries DataAgent metrics.
     *
     * @param request - DescribeDataAgentMetricsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDataAgentMetricsResponse
     *
     * @param DescribeDataAgentMetricsRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeDataAgentMetricsResponse
     */
    public function describeDataAgentMetricsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->metricNames) {
            @$query['MetricNames'] = $request->metricNames;
        }

        if (null !== $request->metricType) {
            @$query['MetricType'] = $request->metricType;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDataAgentMetrics',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDataAgentMetricsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries DataAgent metrics.
     *
     * @param request - DescribeDataAgentMetricsRequest
     *
     * @returns DescribeDataAgentMetricsResponse
     *
     * @param DescribeDataAgentMetricsRequest $request
     *
     * @return DescribeDataAgentMetricsResponse
     */
    public function describeDataAgentMetrics($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDataAgentMetricsWithOptions($request, $runtime);
    }

    /**
     * Retrieves the description of a DataAgent session.
     *
     * @param request - DescribeDataAgentSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDataAgentSessionResponse
     *
     * @param DescribeDataAgentSessionRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeDataAgentSessionResponse
     */
    public function describeDataAgentSessionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDataAgentSession',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDataAgentSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the description of a DataAgent session.
     *
     * @param request - DescribeDataAgentSessionRequest
     *
     * @returns DescribeDataAgentSessionResponse
     *
     * @param DescribeDataAgentSessionRequest $request
     *
     * @return DescribeDataAgentSessionResponse
     */
    public function describeDataAgentSession($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDataAgentSessionWithOptions($request, $runtime);
    }

    /**
     * Retrieves the download link for a DataAgent skill.
     *
     * @param request - DescribeDataAgentSkillDownloadRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDataAgentSkillDownloadResponse
     *
     * @param DescribeDataAgentSkillDownloadRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DescribeDataAgentSkillDownloadResponse
     */
    public function describeDataAgentSkillDownloadWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->skillId) {
            @$query['SkillId'] = $request->skillId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDataAgentSkillDownload',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDataAgentSkillDownloadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the download link for a DataAgent skill.
     *
     * @param request - DescribeDataAgentSkillDownloadRequest
     *
     * @returns DescribeDataAgentSkillDownloadResponse
     *
     * @param DescribeDataAgentSkillDownloadRequest $request
     *
     * @return DescribeDataAgentSkillDownloadResponse
     */
    public function describeDataAgentSkillDownload($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDataAgentSkillDownloadWithOptions($request, $runtime);
    }

    /**
     * Invokes the DescribeDataAgentTheme operation to query the details of a single DataAgent theme, including the theme name, stage, source, common scenarios, description, and creation and modification times.
     *
     * @param request - DescribeDataAgentThemeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDataAgentThemeResponse
     *
     * @param DescribeDataAgentThemeRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeDataAgentThemeResponse
     */
    public function describeDataAgentThemeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->themeId) {
            @$query['ThemeId'] = $request->themeId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDataAgentTheme',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDataAgentThemeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Invokes the DescribeDataAgentTheme operation to query the details of a single DataAgent theme, including the theme name, stage, source, common scenarios, description, and creation and modification times.
     *
     * @param request - DescribeDataAgentThemeRequest
     *
     * @returns DescribeDataAgentThemeResponse
     *
     * @param DescribeDataAgentThemeRequest $request
     *
     * @return DescribeDataAgentThemeResponse
     */
    public function describeDataAgentTheme($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDataAgentThemeWithOptions($request, $runtime);
    }

    /**
     * Queries the computed data permissions of a specified user for administrators, including the default data access policy, table permissions, and row and column permissions.
     *
     * @param tmpReq - DescribeDataAgentUserPermissionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDataAgentUserPermissionsResponse
     *
     * @param DescribeDataAgentUserPermissionsRequest $tmpReq
     * @param RuntimeOptions                          $runtime
     *
     * @return DescribeDataAgentUserPermissionsResponse
     */
    public function describeDataAgentUserPermissionsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DescribeDataAgentUserPermissionsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->databaseScopes) {
            $request->databaseScopesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->databaseScopes, 'DatabaseScopes', 'json');
        }

        $query = [];
        if (null !== $request->databaseScopesShrink) {
            @$query['DatabaseScopes'] = $request->databaseScopesShrink;
        }

        if (null !== $request->userKey) {
            @$query['UserKey'] = $request->userKey;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDataAgentUserPermissions',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDataAgentUserPermissionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the computed data permissions of a specified user for administrators, including the default data access policy, table permissions, and row and column permissions.
     *
     * @param request - DescribeDataAgentUserPermissionsRequest
     *
     * @returns DescribeDataAgentUserPermissionsResponse
     *
     * @param DescribeDataAgentUserPermissionsRequest $request
     *
     * @return DescribeDataAgentUserPermissionsResponse
     */
    public function describeDataAgentUserPermissions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDataAgentUserPermissionsWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a specific document.
     *
     * @param request - DescribeDocumentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDocumentResponse
     *
     * @param DescribeDocumentRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DescribeDocumentResponse
     */
    public function describeDocumentWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->documentName) {
            @$body['DocumentName'] = $request->documentName;
        }

        if (null !== $request->kbUuid) {
            @$body['KbUuid'] = $request->kbUuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DescribeDocument',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDocumentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a specific document.
     *
     * @param request - DescribeDocumentRequest
     *
     * @returns DescribeDocumentResponse
     *
     * @param DescribeDocumentRequest $request
     *
     * @return DescribeDocumentResponse
     */
    public function describeDocument($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDocumentWithOptions($request, $runtime);
    }

    /**
     * Retrieves the signature information for file uploads.
     *
     * @param request - DescribeFileUploadSignatureRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeFileUploadSignatureResponse
     *
     * @param DescribeFileUploadSignatureRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeFileUploadSignatureResponse
     */
    public function describeFileUploadSignatureWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->callFrom) {
            @$query['CallFrom'] = $request->callFrom;
        }

        if (null !== $request->dmsUnit) {
            @$query['DmsUnit'] = $request->dmsUnit;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeFileUploadSignature',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeFileUploadSignatureResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the signature information for file uploads.
     *
     * @param request - DescribeFileUploadSignatureRequest
     *
     * @returns DescribeFileUploadSignatureResponse
     *
     * @param DescribeFileUploadSignatureRequest $request
     *
     * @return DescribeFileUploadSignatureResponse
     */
    public function describeFileUploadSignature($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeFileUploadSignatureWithOptions($request, $runtime);
    }

    /**
     * Retrieves the statistics of a knowledge base.
     *
     * @param request - DescribeKnowledgeBaseStatsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeKnowledgeBaseStatsResponse
     *
     * @param DescribeKnowledgeBaseStatsRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeKnowledgeBaseStatsResponse
     */
    public function describeKnowledgeBaseStatsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->kbUuid) {
            @$query['KbUuid'] = $request->kbUuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeKnowledgeBaseStats',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeKnowledgeBaseStatsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the statistics of a knowledge base.
     *
     * @param request - DescribeKnowledgeBaseStatsRequest
     *
     * @returns DescribeKnowledgeBaseStatsResponse
     *
     * @param DescribeKnowledgeBaseStatsRequest $request
     *
     * @return DescribeKnowledgeBaseStatsResponse
     */
    public function describeKnowledgeBaseStats($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeKnowledgeBaseStatsWithOptions($request, $runtime);
    }

    /**
     * Generates a signature to upload a document to a knowledge base.
     *
     * @param request - DescribeKnowledgeBaseUploadSignatureRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeKnowledgeBaseUploadSignatureResponse
     *
     * @param DescribeKnowledgeBaseUploadSignatureRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return DescribeKnowledgeBaseUploadSignatureResponse
     */
    public function describeKnowledgeBaseUploadSignatureWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->kbUuid) {
            @$query['KbUuid'] = $request->kbUuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeKnowledgeBaseUploadSignature',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeKnowledgeBaseUploadSignatureResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Generates a signature to upload a document to a knowledge base.
     *
     * @param request - DescribeKnowledgeBaseUploadSignatureRequest
     *
     * @returns DescribeKnowledgeBaseUploadSignatureResponse
     *
     * @param DescribeKnowledgeBaseUploadSignatureRequest $request
     *
     * @return DescribeKnowledgeBaseUploadSignatureResponse
     */
    public function describeKnowledgeBaseUploadSignature($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeKnowledgeBaseUploadSignatureWithOptions($request, $runtime);
    }

    /**
     * Retrieves the signature information for uploading skill files.
     *
     * @param request - DescribeSkillFileUploadSignatureRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSkillFileUploadSignatureResponse
     *
     * @param DescribeSkillFileUploadSignatureRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return DescribeSkillFileUploadSignatureResponse
     */
    public function describeSkillFileUploadSignatureWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSkillFileUploadSignature',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSkillFileUploadSignatureResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the signature information for uploading skill files.
     *
     * @param request - DescribeSkillFileUploadSignatureRequest
     *
     * @returns DescribeSkillFileUploadSignatureResponse
     *
     * @param DescribeSkillFileUploadSignatureRequest $request
     *
     * @return DescribeSkillFileUploadSignatureResponse
     */
    public function describeSkillFileUploadSignature($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSkillFileUploadSignatureWithOptions($request, $runtime);
    }

    /**
     * Processes the file upload callback.
     *
     * @param request - FileUploadCallbackRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FileUploadCallbackResponse
     *
     * @param FileUploadCallbackRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return FileUploadCallbackResponse
     */
    public function fileUploadCallbackWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->callFrom) {
            @$query['CallFrom'] = $request->callFrom;
        }

        if (null !== $request->dmsUnit) {
            @$query['DmsUnit'] = $request->dmsUnit;
        }

        if (null !== $request->fileSize) {
            @$query['FileSize'] = $request->fileSize;
        }

        if (null !== $request->filename) {
            @$query['Filename'] = $request->filename;
        }

        if (null !== $request->ossBucket) {
            @$query['OssBucket'] = $request->ossBucket;
        }

        if (null !== $request->uploadLocation) {
            @$query['UploadLocation'] = $request->uploadLocation;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'FileUploadCallback',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return FileUploadCallbackResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Processes the file upload callback.
     *
     * @param request - FileUploadCallbackRequest
     *
     * @returns FileUploadCallbackResponse
     *
     * @param FileUploadCallbackRequest $request
     *
     * @return FileUploadCallbackResponse
     */
    public function fileUploadCallback($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->fileUploadCallbackWithOptions($request, $runtime);
    }

    /**
     * Queries the agent associated with an install token after redemption. Data is empty if the token has not been redeemed.
     *
     * @remarks
     * Specify the install token issued by IssueAgenticInstallToken to query the agent generated or reused after the token is redeemed. The request fails if the install token does not exist. If the token has not been redeemed, or the associated credential or agent does not exist, the API call succeeds but Data is empty.
     *
     * @param request - GetAgenticAgentByInstallTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAgenticAgentByInstallTokenResponse
     *
     * @param GetAgenticAgentByInstallTokenRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return GetAgenticAgentByInstallTokenResponse
     */
    public function getAgenticAgentByInstallTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->installToken) {
            @$query['InstallToken'] = $request->installToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAgenticAgentByInstallToken',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAgenticAgentByInstallTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the agent associated with an install token after redemption. Data is empty if the token has not been redeemed.
     *
     * @remarks
     * Specify the install token issued by IssueAgenticInstallToken to query the agent generated or reused after the token is redeemed. The request fails if the install token does not exist. If the token has not been redeemed, or the associated credential or agent does not exist, the API call succeeds but Data is empty.
     *
     * @param request - GetAgenticAgentByInstallTokenRequest
     *
     * @returns GetAgenticAgentByInstallTokenResponse
     *
     * @param GetAgenticAgentByInstallTokenRequest $request
     *
     * @return GetAgenticAgentByInstallTokenResponse
     */
    public function getAgenticAgentByInstallToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAgenticAgentByInstallTokenWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an Agentic DMS catalog based on the catalog UUID.
     *
     * @param request - GetAgenticCatalogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAgenticCatalogResponse
     *
     * @param GetAgenticCatalogRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return GetAgenticCatalogResponse
     */
    public function getAgenticCatalogWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->catalogUuid) {
            @$query['CatalogUuid'] = $request->catalogUuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAgenticCatalog',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAgenticCatalogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an Agentic DMS catalog based on the catalog UUID.
     *
     * @param request - GetAgenticCatalogRequest
     *
     * @returns GetAgenticCatalogResponse
     *
     * @param GetAgenticCatalogRequest $request
     *
     * @return GetAgenticCatalogResponse
     */
    public function getAgenticCatalog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAgenticCatalogWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a data source by UUID.
     *
     * @remarks
     * Queries the connection, authentication, status, and metadata catalog information of a specified data source under the current account. Only masked values are returned for passwords.
     *
     * @param request - GetAgenticDataSourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAgenticDataSourceResponse
     *
     * @param GetAgenticDataSourceRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GetAgenticDataSourceResponse
     */
    public function getAgenticDataSourceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dataSourceUuid) {
            @$query['DataSourceUuid'] = $request->dataSourceUuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAgenticDataSource',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAgenticDataSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a data source by UUID.
     *
     * @remarks
     * Queries the connection, authentication, status, and metadata catalog information of a specified data source under the current account. Only masked values are returned for passwords.
     *
     * @param request - GetAgenticDataSourceRequest
     *
     * @returns GetAgenticDataSourceResponse
     *
     * @param GetAgenticDataSourceRequest $request
     *
     * @return GetAgenticDataSourceResponse
     */
    public function getAgenticDataSource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAgenticDataSourceWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a database in Agentic DMS by database UUID.
     *
     * @param request - GetAgenticDatabaseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAgenticDatabaseResponse
     *
     * @param GetAgenticDatabaseRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GetAgenticDatabaseResponse
     */
    public function getAgenticDatabaseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->databaseUuid) {
            @$query['DatabaseUuid'] = $request->databaseUuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAgenticDatabase',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAgenticDatabaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a database in Agentic DMS by database UUID.
     *
     * @param request - GetAgenticDatabaseRequest
     *
     * @returns GetAgenticDatabaseResponse
     *
     * @param GetAgenticDatabaseRequest $request
     *
     * @return GetAgenticDatabaseResponse
     */
    public function getAgenticDatabase($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAgenticDatabaseWithOptions($request, $runtime);
    }

    /**
     * Queries the fields of a table based on the database UUID and the fully qualified name of the table.
     *
     * @param request - GetAgenticTableColumnRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAgenticTableColumnResponse
     *
     * @param GetAgenticTableColumnRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetAgenticTableColumnResponse
     */
    public function getAgenticTableColumnWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->databaseUuid) {
            @$query['DatabaseUuid'] = $request->databaseUuid;
        }

        if (null !== $request->tableQualifiedName) {
            @$query['TableQualifiedName'] = $request->tableQualifiedName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAgenticTableColumn',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAgenticTableColumnResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the fields of a table based on the database UUID and the fully qualified name of the table.
     *
     * @param request - GetAgenticTableColumnRequest
     *
     * @returns GetAgenticTableColumnResponse
     *
     * @param GetAgenticTableColumnRequest $request
     *
     * @return GetAgenticTableColumnResponse
     */
    public function getAgenticTableColumn($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAgenticTableColumnWithOptions($request, $runtime);
    }

    /**
     * Queries the indexes of a table based on the database UUID and the fully qualified name of the table.
     *
     * @param request - GetAgenticTableIndexRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAgenticTableIndexResponse
     *
     * @param GetAgenticTableIndexRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GetAgenticTableIndexResponse
     */
    public function getAgenticTableIndexWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->databaseUuid) {
            @$query['DatabaseUuid'] = $request->databaseUuid;
        }

        if (null !== $request->tableQualifiedName) {
            @$query['TableQualifiedName'] = $request->tableQualifiedName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAgenticTableIndex',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAgenticTableIndexResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the indexes of a table based on the database UUID and the fully qualified name of the table.
     *
     * @param request - GetAgenticTableIndexRequest
     *
     * @returns GetAgenticTableIndexResponse
     *
     * @param GetAgenticTableIndexRequest $request
     *
     * @return GetAgenticTableIndexResponse
     */
    public function getAgenticTableIndex($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAgenticTableIndexWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an Airflow instance.
     *
     * @param request - GetAirflowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAirflowResponse
     *
     * @param GetAirflowRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return GetAirflowResponse
     */
    public function getAirflowWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->airflowId) {
            @$query['AirflowId'] = $request->airflowId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAirflow',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAirflowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an Airflow instance.
     *
     * @param request - GetAirflowRequest
     *
     * @returns GetAirflowResponse
     *
     * @param GetAirflowRequest $request
     *
     * @return GetAirflowResponse
     */
    public function getAirflow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAirflowWithOptions($request, $runtime);
    }

    /**
     * Retrieves chat content from a specific checkpoint by specifying the session ID and AgentId.
     *
     * @remarks
     * ## Request Description
     * - The response is returned as an SSE stream, where each event follows the `SSEEvent` schema and contains meta-information such as the message level.
     * - The `content` field in each SSE event may carry actual message text or a JSON object, depending on the value of `content_type`.
     *
     * @param request - GetChatContentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetChatContentResponse
     *
     * @param GetChatContentRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetChatContentResponse
     */
    public function getChatContentWithSSE($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentId) {
            @$query['AgentId'] = $request->agentId;
        }

        if (null !== $request->checkpoint) {
            @$query['Checkpoint'] = $request->checkpoint;
        }

        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetChatContent',
            'version' => '2025-04-14',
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

                yield GetChatContentResponse::fromMap([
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
     * Retrieves chat content from a specific checkpoint by specifying the session ID and AgentId.
     *
     * @remarks
     * ## Request Description
     * - The response is returned as an SSE stream, where each event follows the `SSEEvent` schema and contains meta-information such as the message level.
     * - The `content` field in each SSE event may carry actual message text or a JSON object, depending on the value of `content_type`.
     *
     * @param request - GetChatContentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetChatContentResponse
     *
     * @param GetChatContentRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetChatContentResponse
     */
    public function getChatContentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentId) {
            @$query['AgentId'] = $request->agentId;
        }

        if (null !== $request->checkpoint) {
            @$query['Checkpoint'] = $request->checkpoint;
        }

        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetChatContent',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetChatContentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves chat content from a specific checkpoint by specifying the session ID and AgentId.
     *
     * @remarks
     * ## Request Description
     * - The response is returned as an SSE stream, where each event follows the `SSEEvent` schema and contains meta-information such as the message level.
     * - The `content` field in each SSE event may carry actual message text or a JSON object, depending on the value of `content_type`.
     *
     * @param request - GetChatContentRequest
     *
     * @returns GetChatContentResponse
     *
     * @param GetChatContentRequest $request
     *
     * @return GetChatContentResponse
     */
    public function getChatContent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getChatContentWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an MCP Server by its ID, including the workspace, network, connection method, and running status.
     *
     * @param request - GetDataAgentMcpRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDataAgentMcpResponse
     *
     * @param GetDataAgentMcpRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return GetDataAgentMcpResponse
     */
    public function getDataAgentMcpWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->mcpServerId) {
            @$query['McpServerId'] = $request->mcpServerId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDataAgentMcp',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDataAgentMcpResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an MCP Server by its ID, including the workspace, network, connection method, and running status.
     *
     * @param request - GetDataAgentMcpRequest
     *
     * @returns GetDataAgentMcpResponse
     *
     * @param GetDataAgentMcpRequest $request
     *
     * @return GetDataAgentMcpResponse
     */
    public function getDataAgentMcp($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDataAgentMcpWithOptions($request, $runtime);
    }

    /**
     * Retrieves information about a RAM user that belongs to an Alibaba Cloud account.
     *
     * @param request - GetDataAgentSubAccountInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDataAgentSubAccountInfoResponse
     *
     * @param GetDataAgentSubAccountInfoRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return GetDataAgentSubAccountInfoResponse
     */
    public function getDataAgentSubAccountInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dmsUnit) {
            @$query['DmsUnit'] = $request->dmsUnit;
        }

        if (null !== $request->subAccountId) {
            @$query['SubAccountId'] = $request->subAccountId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDataAgentSubAccountInfo',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDataAgentSubAccountInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves information about a RAM user that belongs to an Alibaba Cloud account.
     *
     * @param request - GetDataAgentSubAccountInfoRequest
     *
     * @returns GetDataAgentSubAccountInfoResponse
     *
     * @param GetDataAgentSubAccountInfoRequest $request
     *
     * @return GetDataAgentSubAccountInfoResponse
     */
    public function getDataAgentSubAccountInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDataAgentSubAccountInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the model usage summary of DataAgent analysis tasks within a specified time range, including the number of models used, total number of calls, total tokens consumed, and peak TPM.
     *
     * @remarks
     * Queries the model usage summary data of DataAgent analysis tasks within a specified time range, including the number of models used, total number of model calls, total tokens consumed, and peak TPM. This data is used to analyze and monitor the model resource consumption of DataAgent analysis tasks.
     *
     * @param tmpReq - GetDataAgentTaskModelUsageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDataAgentTaskModelUsageResponse
     *
     * @param GetDataAgentTaskModelUsageRequest $tmpReq
     * @param RuntimeOptions                    $runtime
     *
     * @return GetDataAgentTaskModelUsageResponse
     */
    public function getDataAgentTaskModelUsageWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetDataAgentTaskModelUsageShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->instanceIds) {
            $request->instanceIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->instanceIds, 'InstanceIds', 'json');
        }

        $query = [];
        if (null !== $request->beginTime) {
            @$query['BeginTime'] = $request->beginTime;
        }

        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->instanceIdsShrink) {
            @$query['InstanceIds'] = $request->instanceIdsShrink;
        }

        if (null !== $request->payLevel) {
            @$query['PayLevel'] = $request->payLevel;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDataAgentTaskModelUsage',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDataAgentTaskModelUsageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the model usage summary of DataAgent analysis tasks within a specified time range, including the number of models used, total number of calls, total tokens consumed, and peak TPM.
     *
     * @remarks
     * Queries the model usage summary data of DataAgent analysis tasks within a specified time range, including the number of models used, total number of model calls, total tokens consumed, and peak TPM. This data is used to analyze and monitor the model resource consumption of DataAgent analysis tasks.
     *
     * @param request - GetDataAgentTaskModelUsageRequest
     *
     * @returns GetDataAgentTaskModelUsageResponse
     *
     * @param GetDataAgentTaskModelUsageRequest $request
     *
     * @return GetDataAgentTaskModelUsageResponse
     */
    public function getDataAgentTaskModelUsage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDataAgentTaskModelUsageWithOptions($request, $runtime);
    }

    /**
     * Queries the time-series metrics of tokens per minute (TPM) for DataAgent analytical task model usage within a specified time range, and returns the token consumption at each time point at a minute-level granularity.
     *
     * @remarks
     * Queries the time-series metrics of tokens per minute (TPM) for DataAgent analytical task model usage within a specified time range, and returns the number of tokens consumed in each statistical interval at a minute-level granularity to analyze the trend of model usage over time.
     *
     * @param tmpReq - GetDataAgentTaskModelUsageMetricsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDataAgentTaskModelUsageMetricsResponse
     *
     * @param GetDataAgentTaskModelUsageMetricsRequest $tmpReq
     * @param RuntimeOptions                           $runtime
     *
     * @return GetDataAgentTaskModelUsageMetricsResponse
     */
    public function getDataAgentTaskModelUsageMetricsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetDataAgentTaskModelUsageMetricsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->instanceIds) {
            $request->instanceIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->instanceIds, 'InstanceIds', 'json');
        }

        $query = [];
        if (null !== $request->beginTime) {
            @$query['BeginTime'] = $request->beginTime;
        }

        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->instanceIdsShrink) {
            @$query['InstanceIds'] = $request->instanceIdsShrink;
        }

        if (null !== $request->payLevel) {
            @$query['PayLevel'] = $request->payLevel;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDataAgentTaskModelUsageMetrics',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDataAgentTaskModelUsageMetricsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the time-series metrics of tokens per minute (TPM) for DataAgent analytical task model usage within a specified time range, and returns the token consumption at each time point at a minute-level granularity.
     *
     * @remarks
     * Queries the time-series metrics of tokens per minute (TPM) for DataAgent analytical task model usage within a specified time range, and returns the number of tokens consumed in each statistical interval at a minute-level granularity to analyze the trend of model usage over time.
     *
     * @param request - GetDataAgentTaskModelUsageMetricsRequest
     *
     * @returns GetDataAgentTaskModelUsageMetricsResponse
     *
     * @param GetDataAgentTaskModelUsageMetricsRequest $request
     *
     * @return GetDataAgentTaskModelUsageMetricsResponse
     */
    public function getDataAgentTaskModelUsageMetrics($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDataAgentTaskModelUsageMetricsWithOptions($request, $runtime);
    }

    /**
     * Calls the GetDataAgentThemeUploadSignature operation to obtain OSS direct upload credentials for uploading a DataAgent theme file. After obtaining the credentials, use the PostObject method to upload the theme file directly to OSS. After the upload is complete, call the CreateDataAgentTheme operation with the returned ThemeId to complete theme creation.
     * For more information, see https://www.alibabacloud.com/help/en/oss/user-guide/client-direct-transmission/.
     *
     * @param request - GetDataAgentThemeUploadSignatureRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDataAgentThemeUploadSignatureResponse
     *
     * @param GetDataAgentThemeUploadSignatureRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return GetDataAgentThemeUploadSignatureResponse
     */
    public function getDataAgentThemeUploadSignatureWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->themeId) {
            @$query['ThemeId'] = $request->themeId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDataAgentThemeUploadSignature',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDataAgentThemeUploadSignatureResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the GetDataAgentThemeUploadSignature operation to obtain OSS direct upload credentials for uploading a DataAgent theme file. After obtaining the credentials, use the PostObject method to upload the theme file directly to OSS. After the upload is complete, call the CreateDataAgentTheme operation with the returned ThemeId to complete theme creation.
     * For more information, see https://www.alibabacloud.com/help/en/oss/user-guide/client-direct-transmission/.
     *
     * @param request - GetDataAgentThemeUploadSignatureRequest
     *
     * @returns GetDataAgentThemeUploadSignatureResponse
     *
     * @param GetDataAgentThemeUploadSignatureRequest $request
     *
     * @return GetDataAgentThemeUploadSignatureResponse
     */
    public function getDataAgentThemeUploadSignature($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDataAgentThemeUploadSignatureWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a collaborative workspace.
     *
     * @param request - GetDataAgentWorkspaceInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDataAgentWorkspaceInfoResponse
     *
     * @param GetDataAgentWorkspaceInfoRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return GetDataAgentWorkspaceInfoResponse
     */
    public function getDataAgentWorkspaceInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDataAgentWorkspaceInfo',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDataAgentWorkspaceInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a collaborative workspace.
     *
     * @param request - GetDataAgentWorkspaceInfoRequest
     *
     * @returns GetDataAgentWorkspaceInfoResponse
     *
     * @param GetDataAgentWorkspaceInfoRequest $request
     *
     * @return GetDataAgentWorkspaceInfoResponse
     */
    public function getDataAgentWorkspaceInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDataAgentWorkspaceInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the connectivity and tool list results of an MCP server based on the session ID returned when the detection was started.
     *
     * @param request - GetListMcpServerToolsResultRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetListMcpServerToolsResultResponse
     *
     * @param GetListMcpServerToolsResultRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return GetListMcpServerToolsResultResponse
     */
    public function getListMcpServerToolsResultWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->mcpServerUuid) {
            @$query['McpServerUuid'] = $request->mcpServerUuid;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetListMcpServerToolsResult',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetListMcpServerToolsResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the connectivity and tool list results of an MCP server based on the session ID returned when the detection was started.
     *
     * @param request - GetListMcpServerToolsResultRequest
     *
     * @returns GetListMcpServerToolsResultResponse
     *
     * @param GetListMcpServerToolsResultRequest $request
     *
     * @return GetListMcpServerToolsResultResponse
     */
    public function getListMcpServerToolsResult($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getListMcpServerToolsResultWithOptions($request, $runtime);
    }

    /**
     * Retrieves the OAuth authorization URL required for the current user to bind a Lark account. After the user completes the authorization, the system automatically binds their Lark account.
     *
     * @param request - GetMyAgenticNotificationChannelAuthorizeUrlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMyAgenticNotificationChannelAuthorizeUrlResponse
     *
     * @param GetMyAgenticNotificationChannelAuthorizeUrlRequest $request
     * @param RuntimeOptions                                     $runtime
     *
     * @return GetMyAgenticNotificationChannelAuthorizeUrlResponse
     */
    public function getMyAgenticNotificationChannelAuthorizeUrlWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->channel) {
            @$query['Channel'] = $request->channel;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMyAgenticNotificationChannelAuthorizeUrl',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetMyAgenticNotificationChannelAuthorizeUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the OAuth authorization URL required for the current user to bind a Lark account. After the user completes the authorization, the system automatically binds their Lark account.
     *
     * @param request - GetMyAgenticNotificationChannelAuthorizeUrlRequest
     *
     * @returns GetMyAgenticNotificationChannelAuthorizeUrlResponse
     *
     * @param GetMyAgenticNotificationChannelAuthorizeUrlRequest $request
     *
     * @return GetMyAgenticNotificationChannelAuthorizeUrlResponse
     */
    public function getMyAgenticNotificationChannelAuthorizeUrl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getMyAgenticNotificationChannelAuthorizeUrlWithOptions($request, $runtime);
    }

    /**
     * Submits a task to schedule and run a Notebook file.
     *
     * @param request - GetNotebookAndSubmitTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetNotebookAndSubmitTaskResponse
     *
     * @param GetNotebookAndSubmitTaskRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetNotebookAndSubmitTaskResponse
     */
    public function getNotebookAndSubmitTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $body = [];
        if (null !== $request->params) {
            @$body['Params'] = $request->params;
        }

        if (null !== $request->path) {
            @$body['Path'] = $request->path;
        }

        if (null !== $request->retry) {
            @$body['Retry'] = $request->retry;
        }

        if (null !== $request->sessionId) {
            @$body['SessionId'] = $request->sessionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetNotebookAndSubmitTask',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetNotebookAndSubmitTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a task to schedule and run a Notebook file.
     *
     * @param request - GetNotebookAndSubmitTaskRequest
     *
     * @returns GetNotebookAndSubmitTaskResponse
     *
     * @param GetNotebookAndSubmitTaskRequest $request
     *
     * @return GetNotebookAndSubmitTaskResponse
     */
    public function getNotebookAndSubmitTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getNotebookAndSubmitTaskWithOptions($request, $runtime);
    }

    /**
     * Retrieves the execution status of a Notebook task.
     *
     * @param request - GetNotebookTaskStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetNotebookTaskStatusResponse
     *
     * @param GetNotebookTaskStatusRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetNotebookTaskStatusResponse
     */
    public function getNotebookTaskStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetNotebookTaskStatus',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetNotebookTaskStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the execution status of a Notebook task.
     *
     * @param request - GetNotebookTaskStatusRequest
     *
     * @returns GetNotebookTaskStatusResponse
     *
     * @param GetNotebookTaskStatusRequest $request
     *
     * @return GetNotebookTaskStatusResponse
     */
    public function getNotebookTaskStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getNotebookTaskStatusWithOptions($request, $runtime);
    }

    /**
     * Retrieves the Ossie model of onemeta 3.0.
     *
     * @param request - GetOneMetaOssieModelRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOneMetaOssieModelResponse
     *
     * @param GetOneMetaOssieModelRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GetOneMetaOssieModelResponse
     */
    public function getOneMetaOssieModelWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->docFormat) {
            @$body['DocFormat'] = $request->docFormat;
        }

        if (null !== $request->knowledgeUuid) {
            @$body['KnowledgeUuid'] = $request->knowledgeUuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetOneMetaOssieModel',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetOneMetaOssieModelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the Ossie model of onemeta 3.0.
     *
     * @param request - GetOneMetaOssieModelRequest
     *
     * @returns GetOneMetaOssieModelResponse
     *
     * @param GetOneMetaOssieModelRequest $request
     *
     * @return GetOneMetaOssieModelResponse
     */
    public function getOneMetaOssieModel($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getOneMetaOssieModelWithOptions($request, $runtime);
    }

    /**
     * Queries the operation logs of the SQL window.
     *
     * @remarks
     * When you call this operation, the service endpoint must match the region where the instance resides. Otherwise, the complete SQL window operation logs cannot be retrieved.
     *
     * @param request - GetSqlConsoleOperationLogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSqlConsoleOperationLogResponse
     *
     * @param GetSqlConsoleOperationLogRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return GetSqlConsoleOperationLogResponse
     */
    public function getSqlConsoleOperationLogWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->schema) {
            @$query['Schema'] = $request->schema;
        }

        if (null !== $request->sqlType) {
            @$query['SqlType'] = $request->sqlType;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->username) {
            @$query['Username'] = $request->username;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSqlConsoleOperationLog',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetSqlConsoleOperationLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the operation logs of the SQL window.
     *
     * @remarks
     * When you call this operation, the service endpoint must match the region where the instance resides. Otherwise, the complete SQL window operation logs cannot be retrieved.
     *
     * @param request - GetSqlConsoleOperationLogRequest
     *
     * @returns GetSqlConsoleOperationLogResponse
     *
     * @param GetSqlConsoleOperationLogRequest $request
     *
     * @return GetSqlConsoleOperationLogResponse
     */
    public function getSqlConsoleOperationLog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getSqlConsoleOperationLogWithOptions($request, $runtime);
    }

    /**
     * Reads the content of a code file in the workspace and returns the file content along with mtime (in the header).
     *
     * @remarks
     * Obtains the resource configuration limit information and the instance purchase status of the workspace.
     *
     * @param request - GetWorkspaceCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWorkspaceCodeResponse
     *
     * @param GetWorkspaceCodeRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return GetWorkspaceCodeResponse
     */
    public function getWorkspaceCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->iac) {
            @$query['Iac'] = $request->iac;
        }

        if (null !== $request->path) {
            @$query['Path'] = $request->path;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetWorkspaceCode',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetWorkspaceCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Reads the content of a code file in the workspace and returns the file content along with mtime (in the header).
     *
     * @remarks
     * Obtains the resource configuration limit information and the instance purchase status of the workspace.
     *
     * @param request - GetWorkspaceCodeRequest
     *
     * @returns GetWorkspaceCodeResponse
     *
     * @param GetWorkspaceCodeRequest $request
     *
     * @return GetWorkspaceCodeResponse
     */
    public function getWorkspaceCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getWorkspaceCodeWithOptions($request, $runtime);
    }

    /**
     * Retrieves the deployment configuration of a workspace.
     *
     * @remarks
     * This operation retrieves the deployment configuration of a workspace. The configuration includes details such as repository and branch information, and directories to exclude.
     *
     * @param request - GetWorkspaceCodePublishSettingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWorkspaceCodePublishSettingResponse
     *
     * @param GetWorkspaceCodePublishSettingRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return GetWorkspaceCodePublishSettingResponse
     */
    public function getWorkspaceCodePublishSettingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetWorkspaceCodePublishSetting',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetWorkspaceCodePublishSettingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the deployment configuration of a workspace.
     *
     * @remarks
     * This operation retrieves the deployment configuration of a workspace. The configuration includes details such as repository and branch information, and directories to exclude.
     *
     * @param request - GetWorkspaceCodePublishSettingRequest
     *
     * @returns GetWorkspaceCodePublishSettingResponse
     *
     * @param GetWorkspaceCodePublishSettingRequest $request
     *
     * @return GetWorkspaceCodePublishSettingResponse
     */
    public function getWorkspaceCodePublishSetting($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getWorkspaceCodePublishSettingWithOptions($request, $runtime);
    }

    /**
     * Returns the quota for a workspace.
     *
     * @remarks
     * Retrieves the resource quotas and instance status for a workspace.
     *
     * @param request - GetWorkspaceQuotaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWorkspaceQuotaResponse
     *
     * @param GetWorkspaceQuotaRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return GetWorkspaceQuotaResponse
     */
    public function getWorkspaceQuotaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetWorkspaceQuota',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetWorkspaceQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Returns the quota for a workspace.
     *
     * @remarks
     * Retrieves the resource quotas and instance status for a workspace.
     *
     * @param request - GetWorkspaceQuotaRequest
     *
     * @returns GetWorkspaceQuotaResponse
     *
     * @param GetWorkspaceQuotaRequest $request
     *
     * @return GetWorkspaceQuotaResponse
     */
    public function getWorkspaceQuota($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getWorkspaceQuotaWithOptions($request, $runtime);
    }

    /**
     * Creates an SQL template.
     *
     * @param request - ImportOneMetaOssieModelRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ImportOneMetaOssieModelResponse
     *
     * @param ImportOneMetaOssieModelRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ImportOneMetaOssieModelResponse
     */
    public function importOneMetaOssieModelWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->catalogUuid) {
            @$query['CatalogUuid'] = $request->catalogUuid;
        }

        if (null !== $request->databaseUuid) {
            @$query['DatabaseUuid'] = $request->databaseUuid;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->docFormat) {
            @$query['DocFormat'] = $request->docFormat;
        }

        if (null !== $request->document) {
            @$query['Document'] = $request->document;
        }

        if (null !== $request->source) {
            @$query['Source'] = $request->source;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ImportOneMetaOssieModel',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ImportOneMetaOssieModelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an SQL template.
     *
     * @param request - ImportOneMetaOssieModelRequest
     *
     * @returns ImportOneMetaOssieModelResponse
     *
     * @param ImportOneMetaOssieModelRequest $request
     *
     * @return ImportOneMetaOssieModelResponse
     */
    public function importOneMetaOssieModel($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->importOneMetaOssieModelWithOptions($request, $runtime);
    }

    /**
     * Installs all currently available system MCP services for a specified Data Agent workspace.
     *
     * @param request - InitWorkspaceSystemMcpServerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InitWorkspaceSystemMcpServerResponse
     *
     * @param InitWorkspaceSystemMcpServerRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return InitWorkspaceSystemMcpServerResponse
     */
    public function initWorkspaceSystemMcpServerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'InitWorkspaceSystemMcpServer',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return InitWorkspaceSystemMcpServerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Installs all currently available system MCP services for a specified Data Agent workspace.
     *
     * @param request - InitWorkspaceSystemMcpServerRequest
     *
     * @returns InitWorkspaceSystemMcpServerResponse
     *
     * @param InitWorkspaceSystemMcpServerRequest $request
     *
     * @return InitWorkspaceSystemMcpServerResponse
     */
    public function initWorkspaceSystemMcpServer($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->initWorkspaceSystemMcpServerWithOptions($request, $runtime);
    }

    /**
     * Imports an MCP into DataAgent.
     *
     * @remarks
     * Imports an MCP into DataAgent.
     *
     * @param request - InstallDataAgentMcpRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InstallDataAgentMcpResponse
     *
     * @param InstallDataAgentMcpRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return InstallDataAgentMcpResponse
     */
    public function installDataAgentMcpWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->endpoint) {
            @$query['Endpoint'] = $request->endpoint;
        }

        if (null !== $request->fromJson) {
            @$query['FromJson'] = $request->fromJson;
        }

        if (null !== $request->headers) {
            @$query['Headers'] = $request->headers;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->needUidInHeader) {
            @$query['NeedUidInHeader'] = $request->needUidInHeader;
        }

        if (null !== $request->netType) {
            @$query['NetType'] = $request->netType;
        }

        if (null !== $request->transportType) {
            @$query['TransportType'] = $request->transportType;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        if (null !== $request->vswId) {
            @$query['VswId'] = $request->vswId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'InstallDataAgentMcp',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return InstallDataAgentMcpResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Imports an MCP into DataAgent.
     *
     * @remarks
     * Imports an MCP into DataAgent.
     *
     * @param request - InstallDataAgentMcpRequest
     *
     * @returns InstallDataAgentMcpResponse
     *
     * @param InstallDataAgentMcpRequest $request
     *
     * @return InstallDataAgentMcpResponse
     */
    public function installDataAgentMcp($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->installDataAgentMcpWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query on the catalogs in Agentic DMS. You can filter the results by catalog type and name prefix.
     *
     * @param request - ListAgenticCatalogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAgenticCatalogResponse
     *
     * @param ListAgenticCatalogRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListAgenticCatalogResponse
     */
    public function listAgenticCatalogWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->catalogType) {
            @$query['CatalogType'] = $request->catalogType;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->searchKey) {
            @$query['SearchKey'] = $request->searchKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAgenticCatalog',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAgenticCatalogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query on the catalogs in Agentic DMS. You can filter the results by catalog type and name prefix.
     *
     * @param request - ListAgenticCatalogRequest
     *
     * @returns ListAgenticCatalogResponse
     *
     * @param ListAgenticCatalogRequest $request
     *
     * @return ListAgenticCatalogResponse
     */
    public function listAgenticCatalog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAgenticCatalogWithOptions($request, $runtime);
    }

    /**
     * Performs a paged query on the data sources of the current account by using paging.
     *
     * @remarks
     * You can filter data sources by type, status, endpoint, port, source, and connection target name. You can also perform a fuzzy search by name or endpoint. If multiple filter conditions are specified, the intersection of the conditions is used.
     *
     * @param request - ListAgenticDataSourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAgenticDataSourcesResponse
     *
     * @param ListAgenticDataSourcesRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ListAgenticDataSourcesResponse
     */
    public function listAgenticDataSourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dbType) {
            @$query['DbType'] = $request->dbType;
        }

        if (null !== $request->host) {
            @$query['Host'] = $request->host;
        }

        if (null !== $request->instanceSource) {
            @$query['InstanceSource'] = $request->instanceSource;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->port) {
            @$query['Port'] = $request->port;
        }

        if (null !== $request->schema) {
            @$query['Schema'] = $request->schema;
        }

        if (null !== $request->searchKey) {
            @$query['SearchKey'] = $request->searchKey;
        }

        if (null !== $request->state) {
            @$query['State'] = $request->state;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAgenticDataSources',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAgenticDataSourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query on the data sources of the current account by using paging.
     *
     * @remarks
     * You can filter data sources by type, status, endpoint, port, source, and connection target name. You can also perform a fuzzy search by name or endpoint. If multiple filter conditions are specified, the intersection of the conditions is used.
     *
     * @param request - ListAgenticDataSourcesRequest
     *
     * @returns ListAgenticDataSourcesResponse
     *
     * @param ListAgenticDataSourcesRequest $request
     *
     * @return ListAgenticDataSourcesResponse
     */
    public function listAgenticDataSources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAgenticDataSourcesWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query to list databases in a specified catalog. You can filter the results by name prefix and specify the sorting method.
     *
     * @param request - ListAgenticDatabaseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAgenticDatabaseResponse
     *
     * @param ListAgenticDatabaseRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ListAgenticDatabaseResponse
     */
    public function listAgenticDatabaseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->catalogUuid) {
            @$query['CatalogUuid'] = $request->catalogUuid;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->searchKey) {
            @$query['SearchKey'] = $request->searchKey;
        }

        if (null !== $request->sortFieldName) {
            @$query['SortFieldName'] = $request->sortFieldName;
        }

        if (null !== $request->sortOrder) {
            @$query['SortOrder'] = $request->sortOrder;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAgenticDatabase',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAgenticDatabaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query to list databases in a specified catalog. You can filter the results by name prefix and specify the sorting method.
     *
     * @param request - ListAgenticDatabaseRequest
     *
     * @returns ListAgenticDatabaseResponse
     *
     * @param ListAgenticDatabaseRequest $request
     *
     * @return ListAgenticDatabaseResponse
     */
    public function listAgenticDatabase($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAgenticDatabaseWithOptions($request, $runtime);
    }

    /**
     * Queries the SQL execution history within the current tenant and returns the results in descending order of execution start time. Only AGENT_QUERY and WORKFLOW_QUERY are included.
     *
     * @param request - ListAgenticGlobalSqlExecutionHistoriesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAgenticGlobalSqlExecutionHistoriesResponse
     *
     * @param ListAgenticGlobalSqlExecutionHistoriesRequest $request
     * @param RuntimeOptions                                $runtime
     *
     * @return ListAgenticGlobalSqlExecutionHistoriesResponse
     */
    public function listAgenticGlobalSqlExecutionHistoriesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->actorId) {
            @$query['ActorId'] = $request->actorId;
        }

        if (null !== $request->actorName) {
            @$query['ActorName'] = $request->actorName;
        }

        if (null !== $request->actorType) {
            @$query['ActorType'] = $request->actorType;
        }

        if (null !== $request->catalogUuid) {
            @$query['CatalogUuid'] = $request->catalogUuid;
        }

        if (null !== $request->databaseUuid) {
            @$query['DatabaseUuid'] = $request->databaseUuid;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->page) {
            @$query['Page'] = $request->page;
        }

        if (null !== $request->protectedObjectInvolved) {
            @$query['ProtectedObjectInvolved'] = $request->protectedObjectInvolved;
        }

        if (null !== $request->scenario) {
            @$query['Scenario'] = $request->scenario;
        }

        if (null !== $request->size) {
            @$query['Size'] = $request->size;
        }

        if (null !== $request->sqlKeyword) {
            @$query['SqlKeyword'] = $request->sqlKeyword;
        }

        if (null !== $request->sqlType) {
            @$query['SqlType'] = $request->sqlType;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAgenticGlobalSqlExecutionHistories',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAgenticGlobalSqlExecutionHistoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the SQL execution history within the current tenant and returns the results in descending order of execution start time. Only AGENT_QUERY and WORKFLOW_QUERY are included.
     *
     * @param request - ListAgenticGlobalSqlExecutionHistoriesRequest
     *
     * @returns ListAgenticGlobalSqlExecutionHistoriesResponse
     *
     * @param ListAgenticGlobalSqlExecutionHistoriesRequest $request
     *
     * @return ListAgenticGlobalSqlExecutionHistoriesResponse
     */
    public function listAgenticGlobalSqlExecutionHistories($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAgenticGlobalSqlExecutionHistoriesWithOptions($request, $runtime);
    }

    /**
     * Queries the user security policy of the current Alibaba Cloud account by using paging and returns the enabled system default security policy.
     *
     * @remarks
     * This operation returns the enabled system default policies and the user policies of the current Alibaba Cloud account.
     * - System default policies are placed at the beginning of the list. Only policies in the ON (enabled) state are returned, and they are not filtered by PolicyStatus or IncludeArchived.
     * - Page and Size are used to paginate user policies. Each call also returns up to Size enabled system default policies. Therefore, the number of entries in Data may be greater than Size, and the same system default policies may be repeatedly returned during pagination.
     * - TotalCount is the sum of the number of all enabled system default policies and the number of user policies that meet the filter conditions.
     * - You can use Readonly to distinguish between the two types of policies: true indicates a system default policy, and false indicates a user policy.
     *
     * @param request - ListAgenticSecurityPoliciesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAgenticSecurityPoliciesResponse
     *
     * @param ListAgenticSecurityPoliciesRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ListAgenticSecurityPoliciesResponse
     */
    public function listAgenticSecurityPoliciesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->includeArchived) {
            @$query['IncludeArchived'] = $request->includeArchived;
        }

        if (null !== $request->page) {
            @$query['Page'] = $request->page;
        }

        if (null !== $request->policyStatus) {
            @$query['PolicyStatus'] = $request->policyStatus;
        }

        if (null !== $request->size) {
            @$query['Size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAgenticSecurityPolicies',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAgenticSecurityPoliciesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the user security policy of the current Alibaba Cloud account by using paging and returns the enabled system default security policy.
     *
     * @remarks
     * This operation returns the enabled system default policies and the user policies of the current Alibaba Cloud account.
     * - System default policies are placed at the beginning of the list. Only policies in the ON (enabled) state are returned, and they are not filtered by PolicyStatus or IncludeArchived.
     * - Page and Size are used to paginate user policies. Each call also returns up to Size enabled system default policies. Therefore, the number of entries in Data may be greater than Size, and the same system default policies may be repeatedly returned during pagination.
     * - TotalCount is the sum of the number of all enabled system default policies and the number of user policies that meet the filter conditions.
     * - You can use Readonly to distinguish between the two types of policies: true indicates a system default policy, and false indicates a user policy.
     *
     * @param request - ListAgenticSecurityPoliciesRequest
     *
     * @returns ListAgenticSecurityPoliciesResponse
     *
     * @param ListAgenticSecurityPoliciesRequest $request
     *
     * @return ListAgenticSecurityPoliciesResponse
     */
    public function listAgenticSecurityPolicies($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAgenticSecurityPoliciesWithOptions($request, $runtime);
    }

    /**
     * Queries the SQL execution history visible to the current caller, sorted in descending order by execution start time. Only includes AGENT_QUERY and WORKFLOW_QUERY.
     *
     * @param request - ListAgenticSqlExecutionHistoriesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAgenticSqlExecutionHistoriesResponse
     *
     * @param ListAgenticSqlExecutionHistoriesRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return ListAgenticSqlExecutionHistoriesResponse
     */
    public function listAgenticSqlExecutionHistoriesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->actorId) {
            @$query['ActorId'] = $request->actorId;
        }

        if (null !== $request->actorName) {
            @$query['ActorName'] = $request->actorName;
        }

        if (null !== $request->actorType) {
            @$query['ActorType'] = $request->actorType;
        }

        if (null !== $request->catalogUuid) {
            @$query['CatalogUuid'] = $request->catalogUuid;
        }

        if (null !== $request->databaseUuid) {
            @$query['DatabaseUuid'] = $request->databaseUuid;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->page) {
            @$query['Page'] = $request->page;
        }

        if (null !== $request->protectedObjectInvolved) {
            @$query['ProtectedObjectInvolved'] = $request->protectedObjectInvolved;
        }

        if (null !== $request->scenario) {
            @$query['Scenario'] = $request->scenario;
        }

        if (null !== $request->size) {
            @$query['Size'] = $request->size;
        }

        if (null !== $request->sqlKeyword) {
            @$query['SqlKeyword'] = $request->sqlKeyword;
        }

        if (null !== $request->sqlType) {
            @$query['SqlType'] = $request->sqlType;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAgenticSqlExecutionHistories',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAgenticSqlExecutionHistoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the SQL execution history visible to the current caller, sorted in descending order by execution start time. Only includes AGENT_QUERY and WORKFLOW_QUERY.
     *
     * @param request - ListAgenticSqlExecutionHistoriesRequest
     *
     * @returns ListAgenticSqlExecutionHistoriesResponse
     *
     * @param ListAgenticSqlExecutionHistoriesRequest $request
     *
     * @return ListAgenticSqlExecutionHistoriesResponse
     */
    public function listAgenticSqlExecutionHistories($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAgenticSqlExecutionHistoriesWithOptions($request, $runtime);
    }

    /**
     * Queries the basic information and engine metadata of tables in a specified database by using paging. You can filter the results by keyword and table type, and specify the sorting method.
     *
     * @param request - ListAgenticTableBaseInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAgenticTableBaseInfoResponse
     *
     * @param ListAgenticTableBaseInfoRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ListAgenticTableBaseInfoResponse
     */
    public function listAgenticTableBaseInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->databaseUuid) {
            @$query['DatabaseUuid'] = $request->databaseUuid;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->searchKey) {
            @$query['SearchKey'] = $request->searchKey;
        }

        if (null !== $request->sortFieldName) {
            @$query['SortFieldName'] = $request->sortFieldName;
        }

        if (null !== $request->sortOrder) {
            @$query['SortOrder'] = $request->sortOrder;
        }

        if (null !== $request->tableType) {
            @$query['TableType'] = $request->tableType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAgenticTableBaseInfo',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAgenticTableBaseInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the basic information and engine metadata of tables in a specified database by using paging. You can filter the results by keyword and table type, and specify the sorting method.
     *
     * @param request - ListAgenticTableBaseInfoRequest
     *
     * @returns ListAgenticTableBaseInfoResponse
     *
     * @param ListAgenticTableBaseInfoRequest $request
     *
     * @return ListAgenticTableBaseInfoResponse
     */
    public function listAgenticTableBaseInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAgenticTableBaseInfoWithOptions($request, $runtime);
    }

    /**
     * Lists the available Airflow versions.
     *
     * @remarks
     * Lists the available Airflow versions.
     *
     * @param request - ListAirflowVersionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAirflowVersionsResponse
     *
     * @param ListAirflowVersionsRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ListAirflowVersionsResponse
     */
    public function listAirflowVersionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAirflowVersions',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAirflowVersionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the available Airflow versions.
     *
     * @remarks
     * Lists the available Airflow versions.
     *
     * @param request - ListAirflowVersionsRequest
     *
     * @returns ListAirflowVersionsResponse
     *
     * @param ListAirflowVersionsRequest $request
     *
     * @return ListAirflowVersionsResponse
     */
    public function listAirflowVersions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAirflowVersionsWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of Airflow instances in a workspace.
     *
     * @param request - ListAirflowsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAirflowsResponse
     *
     * @param ListAirflowsRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return ListAirflowsResponse
     */
    public function listAirflowsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->pageIndex) {
            @$query['PageIndex'] = $request->pageIndex;
        }

        if (null !== $request->skip) {
            @$query['Skip'] = $request->skip;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAirflows',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAirflowsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of Airflow instances in a workspace.
     *
     * @param request - ListAirflowsRequest
     *
     * @returns ListAirflowsResponse
     *
     * @param ListAirflowsRequest $request
     *
     * @return ListAirflowsResponse
     */
    public function listAirflows($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAirflowsWithOptions($request, $runtime);
    }

    /**
     * ListCustomAgent retrieves all custom agents in personal and workspace spaces.
     *
     * @param request - ListCustomAgentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCustomAgentResponse
     *
     * @param ListCustomAgentRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ListCustomAgentResponse
     */
    public function listCustomAgentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentType) {
            @$query['AgentType'] = $request->agentType;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->queryAllReleased) {
            @$query['QueryAllReleased'] = $request->queryAllReleased;
        }

        if (null !== $request->searchKey) {
            @$query['SearchKey'] = $request->searchKey;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCustomAgent',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCustomAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * ListCustomAgent retrieves all custom agents in personal and workspace spaces.
     *
     * @param request - ListCustomAgentRequest
     *
     * @returns ListCustomAgentResponse
     *
     * @param ListCustomAgentRequest $request
     *
     * @return ListCustomAgentResponse
     */
    public function listCustomAgent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCustomAgentWithOptions($request, $runtime);
    }

    /**
     * ListCustomAgentMonitorSessions - Retrieves the list of monitoring sessions for custom agents.
     *
     * @param request - ListCustomAgentMonitorSessionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCustomAgentMonitorSessionsResponse
     *
     * @param ListCustomAgentMonitorSessionsRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return ListCustomAgentMonitorSessionsResponse
     */
    public function listCustomAgentMonitorSessionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customAgentId) {
            @$query['CustomAgentId'] = $request->customAgentId;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->queryType) {
            @$query['QueryType'] = $request->queryType;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCustomAgentMonitorSessions',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCustomAgentMonitorSessionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * ListCustomAgentMonitorSessions - Retrieves the list of monitoring sessions for custom agents.
     *
     * @param request - ListCustomAgentMonitorSessionsRequest
     *
     * @returns ListCustomAgentMonitorSessionsResponse
     *
     * @param ListCustomAgentMonitorSessionsRequest $request
     *
     * @return ListCustomAgentMonitorSessionsResponse
     */
    public function listCustomAgentMonitorSessions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCustomAgentMonitorSessionsWithOptions($request, $runtime);
    }

    /**
     * Lists the accuracy test configuration items that meet the specified conditions.
     *
     * @remarks
     * Lists the accuracy test configuration items that meet the specified conditions.
     *
     * @param request - ListDataAgentAccuracyTestInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataAgentAccuracyTestInstancesResponse
     *
     * @param ListDataAgentAccuracyTestInstancesRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return ListDataAgentAccuracyTestInstancesResponse
     */
    public function listDataAgentAccuracyTestInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accuracyTestInsId) {
            @$query['AccuracyTestInsId'] = $request->accuracyTestInsId;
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

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDataAgentAccuracyTestInstances',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataAgentAccuracyTestInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the accuracy test configuration items that meet the specified conditions.
     *
     * @remarks
     * Lists the accuracy test configuration items that meet the specified conditions.
     *
     * @param request - ListDataAgentAccuracyTestInstancesRequest
     *
     * @returns ListDataAgentAccuracyTestInstancesResponse
     *
     * @param ListDataAgentAccuracyTestInstancesRequest $request
     *
     * @return ListDataAgentAccuracyTestInstancesResponse
     */
    public function listDataAgentAccuracyTestInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataAgentAccuracyTestInstancesWithOptions($request, $runtime);
    }

    /**
     * Retrieves the execution results of a self-test task.
     *
     * @remarks
     * Retrieves the execution results of a self-test task.
     *
     * @param request - ListDataAgentAccuracyTestResultsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataAgentAccuracyTestResultsResponse
     *
     * @param ListDataAgentAccuracyTestResultsRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return ListDataAgentAccuracyTestResultsResponse
     */
    public function listDataAgentAccuracyTestResultsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accuracyTestInsId) {
            @$query['AccuracyTestInsId'] = $request->accuracyTestInsId;
        }

        if (null !== $request->accuracyTestResultId) {
            @$query['AccuracyTestResultId'] = $request->accuracyTestResultId;
        }

        if (null !== $request->accuracyTestSubtaskId) {
            @$query['AccuracyTestSubtaskId'] = $request->accuracyTestSubtaskId;
        }

        if (null !== $request->accuracyTestTaskId) {
            @$query['AccuracyTestTaskId'] = $request->accuracyTestTaskId;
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

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDataAgentAccuracyTestResults',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataAgentAccuracyTestResultsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the execution results of a self-test task.
     *
     * @remarks
     * Retrieves the execution results of a self-test task.
     *
     * @param request - ListDataAgentAccuracyTestResultsRequest
     *
     * @returns ListDataAgentAccuracyTestResultsResponse
     *
     * @param ListDataAgentAccuracyTestResultsRequest $request
     *
     * @return ListDataAgentAccuracyTestResultsResponse
     */
    public function listDataAgentAccuracyTestResults($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataAgentAccuracyTestResultsWithOptions($request, $runtime);
    }

    /**
     * Queries the running status of accuracy test nodes by using paging.
     *
     * @remarks
     * Queries the running status of self-test nodes by using paging. If AccuracyTestInsId or AccuracyTestTaskId is empty, all test nodes are queried.
     *
     * @param request - ListDataAgentAccuracyTestTasksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataAgentAccuracyTestTasksResponse
     *
     * @param ListDataAgentAccuracyTestTasksRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return ListDataAgentAccuracyTestTasksResponse
     */
    public function listDataAgentAccuracyTestTasksWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accuracyTestInsId) {
            @$query['AccuracyTestInsId'] = $request->accuracyTestInsId;
        }

        if (null !== $request->accuracyTestTaskId) {
            @$query['AccuracyTestTaskId'] = $request->accuracyTestTaskId;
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

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDataAgentAccuracyTestTasks',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataAgentAccuracyTestTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the running status of accuracy test nodes by using paging.
     *
     * @remarks
     * Queries the running status of self-test nodes by using paging. If AccuracyTestInsId or AccuracyTestTaskId is empty, all test nodes are queried.
     *
     * @param request - ListDataAgentAccuracyTestTasksRequest
     *
     * @returns ListDataAgentAccuracyTestTasksResponse
     *
     * @param ListDataAgentAccuracyTestTasksRequest $request
     *
     * @return ListDataAgentAccuracyTestTasksResponse
     */
    public function listDataAgentAccuracyTestTasks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataAgentAccuracyTestTasksWithOptions($request, $runtime);
    }

    /**
     * Queries MCP Servers in a specified workspace by paging. You can filter results by name, ready status, and service type.
     *
     * @param request - ListDataAgentMcpRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataAgentMcpResponse
     *
     * @param ListDataAgentMcpRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListDataAgentMcpResponse
     */
    public function listDataAgentMcpWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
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

        if (null !== $request->readyOnly) {
            @$query['ReadyOnly'] = $request->readyOnly;
        }

        if (null !== $request->searchKey) {
            @$query['SearchKey'] = $request->searchKey;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDataAgentMcp',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataAgentMcpResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries MCP Servers in a specified workspace by paging. You can filter results by name, ready status, and service type.
     *
     * @param request - ListDataAgentMcpRequest
     *
     * @returns ListDataAgentMcpResponse
     *
     * @param ListDataAgentMcpRequest $request
     *
     * @return ListDataAgentMcpResponse
     */
    public function listDataAgentMcp($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataAgentMcpWithOptions($request, $runtime);
    }

    /**
     * Retrieves the DataAgent memory list (up to 50 memories per RAM user).
     *
     * @param request - ListDataAgentMemoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataAgentMemoryResponse
     *
     * @param ListDataAgentMemoryRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ListDataAgentMemoryResponse
     */
    public function listDataAgentMemoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contentPattern) {
            @$query['ContentPattern'] = $request->contentPattern;
        }

        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->fromId) {
            @$query['FromId'] = $request->fromId;
        }

        if (null !== $request->memFrom) {
            @$query['MemFrom'] = $request->memFrom;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->orderBy) {
            @$query['OrderBy'] = $request->orderBy;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->queryAll) {
            @$query['QueryAll'] = $request->queryAll;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDataAgentMemory',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataAgentMemoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the DataAgent memory list (up to 50 memories per RAM user).
     *
     * @param request - ListDataAgentMemoryRequest
     *
     * @returns ListDataAgentMemoryResponse
     *
     * @param ListDataAgentMemoryRequest $request
     *
     * @return ListDataAgentMemoryResponse
     */
    public function listDataAgentMemory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataAgentMemoryWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of historical Data Agent session descriptions.
     *
     * @param tmpReq - ListDataAgentSessionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataAgentSessionResponse
     *
     * @param ListDataAgentSessionRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return ListDataAgentSessionResponse
     */
    public function listDataAgentSessionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListDataAgentSessionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->excludeSessionEntries) {
            $request->excludeSessionEntriesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->excludeSessionEntries, 'ExcludeSessionEntries', 'json');
        }

        $query = [];
        if (null !== $request->createEndTime) {
            @$query['CreateEndTime'] = $request->createEndTime;
        }

        if (null !== $request->createStartTime) {
            @$query['CreateStartTime'] = $request->createStartTime;
        }

        if (null !== $request->creatorId) {
            @$query['CreatorId'] = $request->creatorId;
        }

        if (null !== $request->customAgentId) {
            @$query['CustomAgentId'] = $request->customAgentId;
        }

        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->excludeSessionEntriesShrink) {
            @$query['ExcludeSessionEntries'] = $request->excludeSessionEntriesShrink;
        }

        if (null !== $request->isSaved) {
            @$query['IsSaved'] = $request->isSaved;
        }

        if (null !== $request->mode) {
            @$query['Mode'] = $request->mode;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->queryType) {
            @$query['QueryType'] = $request->queryType;
        }

        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDataAgentSession',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataAgentSessionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of historical Data Agent session descriptions.
     *
     * @param request - ListDataAgentSessionRequest
     *
     * @returns ListDataAgentSessionResponse
     *
     * @param ListDataAgentSessionRequest $request
     *
     * @return ListDataAgentSessionResponse
     */
    public function listDataAgentSession($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataAgentSessionWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of DataAgent skills.
     *
     * @param request - ListDataAgentSkillMetaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataAgentSkillMetaResponse
     *
     * @param ListDataAgentSkillMetaRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ListDataAgentSkillMetaResponse
     */
    public function listDataAgentSkillMetaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->searchKey) {
            @$query['SearchKey'] = $request->searchKey;
        }

        if (null !== $request->skillFrom) {
            @$query['SkillFrom'] = $request->skillFrom;
        }

        if (null !== $request->skillId) {
            @$query['SkillId'] = $request->skillId;
        }

        if (null !== $request->skillName) {
            @$query['SkillName'] = $request->skillName;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDataAgentSkillMeta',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataAgentSkillMetaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of DataAgent skills.
     *
     * @param request - ListDataAgentSkillMetaRequest
     *
     * @returns ListDataAgentSkillMetaResponse
     *
     * @param ListDataAgentSkillMetaRequest $request
     *
     * @return ListDataAgentSkillMetaResponse
     */
    public function listDataAgentSkillMeta($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataAgentSkillMetaWithOptions($request, $runtime);
    }

    /**
     * Invokes the ListDataAgentTheme operation to perform a paging query for DataAgent themes. You can filter the themes by theme stage, source, and common scenarios.
     *
     * @param request - ListDataAgentThemeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataAgentThemeResponse
     *
     * @param ListDataAgentThemeRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListDataAgentThemeResponse
     */
    public function listDataAgentThemeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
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

        if (null !== $request->themeFrom) {
            @$query['ThemeFrom'] = $request->themeFrom;
        }

        if (null !== $request->themeType) {
            @$query['ThemeType'] = $request->themeType;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDataAgentTheme',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataAgentThemeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Invokes the ListDataAgentTheme operation to perform a paging query for DataAgent themes. You can filter the themes by theme stage, source, and common scenarios.
     *
     * @param request - ListDataAgentThemeRequest
     *
     * @returns ListDataAgentThemeResponse
     *
     * @param ListDataAgentThemeRequest $request
     *
     * @return ListDataAgentThemeResponse
     */
    public function listDataAgentTheme($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataAgentThemeWithOptions($request, $runtime);
    }

    /**
     * Queries a paginated list of collaborative workspaces under the Alibaba Cloud account.
     *
     * @param request - ListDataAgentWorkspaceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataAgentWorkspaceResponse
     *
     * @param ListDataAgentWorkspaceRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ListDataAgentWorkspaceResponse
     */
    public function listDataAgentWorkspaceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->creator) {
            @$query['Creator'] = $request->creator;
        }

        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->orderBy) {
            @$query['OrderBy'] = $request->orderBy;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->workspaceName) {
            @$query['WorkspaceName'] = $request->workspaceName;
        }

        if (null !== $request->workspaceType) {
            @$query['WorkspaceType'] = $request->workspaceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDataAgentWorkspace',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataAgentWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a paginated list of collaborative workspaces under the Alibaba Cloud account.
     *
     * @param request - ListDataAgentWorkspaceRequest
     *
     * @returns ListDataAgentWorkspaceResponse
     *
     * @param ListDataAgentWorkspaceRequest $request
     *
     * @return ListDataAgentWorkspaceResponse
     */
    public function listDataAgentWorkspace($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataAgentWorkspaceWithOptions($request, $runtime);
    }

    /**
     * Lists all members in a workspace.
     *
     * @param request - ListDataAgentWorkspaceMemberRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataAgentWorkspaceMemberResponse
     *
     * @param ListDataAgentWorkspaceMemberRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return ListDataAgentWorkspaceMemberResponse
     */
    public function listDataAgentWorkspaceMemberWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->orderBy) {
            @$query['OrderBy'] = $request->orderBy;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->searchMemberId) {
            @$query['SearchMemberId'] = $request->searchMemberId;
        }

        if (null !== $request->searchRoleName) {
            @$query['SearchRoleName'] = $request->searchRoleName;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDataAgentWorkspaceMember',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataAgentWorkspaceMemberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists all members in a workspace.
     *
     * @param request - ListDataAgentWorkspaceMemberRequest
     *
     * @returns ListDataAgentWorkspaceMemberResponse
     *
     * @param ListDataAgentWorkspaceMemberRequest $request
     *
     * @return ListDataAgentWorkspaceMemberResponse
     */
    public function listDataAgentWorkspaceMember($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataAgentWorkspaceMemberWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of files uploaded by users in the data center. Only file types are supported. Database types are not supported.
     *
     * @param request - ListDataCenterDatabaseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataCenterDatabaseResponse
     *
     * @param ListDataCenterDatabaseRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ListDataCenterDatabaseResponse
     */
    public function listDataCenterDatabaseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->callFrom) {
            @$query['CallFrom'] = $request->callFrom;
        }

        if (null !== $request->dmsUnit) {
            @$query['DmsUnit'] = $request->dmsUnit;
        }

        if (null !== $request->importType) {
            @$query['ImportType'] = $request->importType;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->searchKey) {
            @$query['SearchKey'] = $request->searchKey;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDataCenterDatabase',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataCenterDatabaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of files uploaded by users in the data center. Only file types are supported. Database types are not supported.
     *
     * @param request - ListDataCenterDatabaseRequest
     *
     * @returns ListDataCenterDatabaseResponse
     *
     * @param ListDataCenterDatabaseRequest $request
     *
     * @return ListDataCenterDatabaseResponse
     */
    public function listDataCenterDatabase($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataCenterDatabaseWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of user-uploaded tables from the data center, for file types only.
     *
     * @param request - ListDataCenterTableRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataCenterTableResponse
     *
     * @param ListDataCenterTableRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ListDataCenterTableResponse
     */
    public function listDataCenterTableWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->callFrom) {
            @$query['CallFrom'] = $request->callFrom;
        }

        if (null !== $request->databaseName) {
            @$query['DatabaseName'] = $request->databaseName;
        }

        if (null !== $request->dmsUnit) {
            @$query['DmsUnit'] = $request->dmsUnit;
        }

        if (null !== $request->importType) {
            @$query['ImportType'] = $request->importType;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->searchKey) {
            @$query['SearchKey'] = $request->searchKey;
        }

        if (null !== $request->tableName) {
            @$query['TableName'] = $request->tableName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDataCenterTable',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDataCenterTableResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of user-uploaded tables from the data center, for file types only.
     *
     * @param request - ListDataCenterTableRequest
     *
     * @returns ListDataCenterTableResponse
     *
     * @param ListDataCenterTableRequest $request
     *
     * @return ListDataCenterTableResponse
     */
    public function listDataCenterTable($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDataCenterTableWithOptions($request, $runtime);
    }

    /**
     * Queries a list of chunks.
     *
     * @param request - ListDocumentChunksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDocumentChunksResponse
     *
     * @param ListDocumentChunksRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListDocumentChunksResponse
     */
    public function listDocumentChunksWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->chunkTitlePattern) {
            @$body['ChunkTitlePattern'] = $request->chunkTitlePattern;
        }

        if (null !== $request->documentName) {
            @$body['DocumentName'] = $request->documentName;
        }

        if (null !== $request->kbUuid) {
            @$body['KbUuid'] = $request->kbUuid;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->sortFieldName) {
            @$body['SortFieldName'] = $request->sortFieldName;
        }

        if (null !== $request->sortOrder) {
            @$body['SortOrder'] = $request->sortOrder;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListDocumentChunks',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDocumentChunksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of chunks.
     *
     * @param request - ListDocumentChunksRequest
     *
     * @returns ListDocumentChunksResponse
     *
     * @param ListDocumentChunksRequest $request
     *
     * @return ListDocumentChunksResponse
     */
    public function listDocumentChunks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDocumentChunksWithOptions($request, $runtime);
    }

    /**
     * Lists the documents in a knowledge base.
     *
     * @param request - ListDocumentsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDocumentsResponse
     *
     * @param ListDocumentsRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ListDocumentsResponse
     */
    public function listDocumentsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->filters) {
            @$body['Filters'] = $request->filters;
        }

        if (null !== $request->kbUuid) {
            @$body['KbUuid'] = $request->kbUuid;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->namePattern) {
            @$body['NamePattern'] = $request->namePattern;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->sortFieldName) {
            @$body['SortFieldName'] = $request->sortFieldName;
        }

        if (null !== $request->sortOrder) {
            @$body['SortOrder'] = $request->sortOrder;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListDocuments',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDocumentsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the documents in a knowledge base.
     *
     * @param request - ListDocumentsRequest
     *
     * @returns ListDocumentsResponse
     *
     * @param ListDocumentsRequest $request
     *
     * @return ListDocumentsResponse
     */
    public function listDocuments($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDocumentsWithOptions($request, $runtime);
    }

    /**
     * ListFileUpload.
     *
     * @param request - ListFileUploadRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFileUploadResponse
     *
     * @param ListFileUploadRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ListFileUploadResponse
     */
    public function listFileUploadWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->callFrom) {
            @$query['CallFrom'] = $request->callFrom;
        }

        if (null !== $request->dmsUnit) {
            @$query['DmsUnit'] = $request->dmsUnit;
        }

        if (null !== $request->downloadLinkExpire) {
            @$query['DownloadLinkExpire'] = $request->downloadLinkExpire;
        }

        if (null !== $request->fileCategory) {
            @$query['FileCategory'] = $request->fileCategory;
        }

        if (null !== $request->fileFrom) {
            @$query['FileFrom'] = $request->fileFrom;
        }

        if (null !== $request->fileId) {
            @$query['FileId'] = $request->fileId;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        if (null !== $request->sortColumn) {
            @$query['SortColumn'] = $request->sortColumn;
        }

        if (null !== $request->sortDirection) {
            @$query['SortDirection'] = $request->sortDirection;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListFileUpload',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListFileUploadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * ListFileUpload.
     *
     * @param request - ListFileUploadRequest
     *
     * @returns ListFileUploadResponse
     *
     * @param ListFileUploadRequest $request
     *
     * @return ListFileUploadResponse
     */
    public function listFileUpload($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listFileUploadWithOptions($request, $runtime);
    }

    /**
     * Returns a paginated list of knowledge bases.
     *
     * @param request - ListKnowledgeBasesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListKnowledgeBasesResponse
     *
     * @param ListKnowledgeBasesRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListKnowledgeBasesResponse
     */
    public function listKnowledgeBasesWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->filters) {
            @$body['Filters'] = $request->filters;
        }

        if (null !== $request->maxResults) {
            @$body['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->namePattern) {
            @$body['NamePattern'] = $request->namePattern;
        }

        if (null !== $request->nextToken) {
            @$body['NextToken'] = $request->nextToken;
        }

        if (null !== $request->sortFieldName) {
            @$body['SortFieldName'] = $request->sortFieldName;
        }

        if (null !== $request->sortOrder) {
            @$body['SortOrder'] = $request->sortOrder;
        }

        if (null !== $request->tag) {
            @$body['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListKnowledgeBases',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListKnowledgeBasesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Returns a paginated list of knowledge bases.
     *
     * @param request - ListKnowledgeBasesRequest
     *
     * @returns ListKnowledgeBasesResponse
     *
     * @param ListKnowledgeBasesRequest $request
     *
     * @return ListKnowledgeBasesResponse
     */
    public function listKnowledgeBases($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listKnowledgeBasesWithOptions($request, $runtime);
    }

    /**
     * Queries the personal notification channel configurations of the current user in the current tenant, including channel status and bound identity information.
     *
     * @param request - ListMyAgenticNotificationChannelConfigsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMyAgenticNotificationChannelConfigsResponse
     *
     * @param ListMyAgenticNotificationChannelConfigsRequest $request
     * @param RuntimeOptions                                 $runtime
     *
     * @return ListMyAgenticNotificationChannelConfigsResponse
     */
    public function listMyAgenticNotificationChannelConfigsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->channel) {
            @$query['Channel'] = $request->channel;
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
            'action' => 'ListMyAgenticNotificationChannelConfigs',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListMyAgenticNotificationChannelConfigsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the personal notification channel configurations of the current user in the current tenant, including channel status and bound identity information.
     *
     * @param request - ListMyAgenticNotificationChannelConfigsRequest
     *
     * @returns ListMyAgenticNotificationChannelConfigsResponse
     *
     * @param ListMyAgenticNotificationChannelConfigsRequest $request
     *
     * @return ListMyAgenticNotificationChannelConfigsResponse
     */
    public function listMyAgenticNotificationChannelConfigs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listMyAgenticNotificationChannelConfigsWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of OSSIE models.
     *
     * @param request - ListOneMetaOssieModelsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOneMetaOssieModelsResponse
     *
     * @param ListOneMetaOssieModelsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ListOneMetaOssieModelsResponse
     */
    public function listOneMetaOssieModelsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->catalogUuid) {
            @$query['CatalogUuid'] = $request->catalogUuid;
        }

        if (null !== $request->databaseUuid) {
            @$query['DatabaseUuid'] = $request->databaseUuid;
        }

        if (null !== $request->enableVectorSearch) {
            @$query['EnableVectorSearch'] = $request->enableVectorSearch;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->query) {
            @$query['Query'] = $request->query;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOneMetaOssieModels',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListOneMetaOssieModelsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of OSSIE models.
     *
     * @param request - ListOneMetaOssieModelsRequest
     *
     * @returns ListOneMetaOssieModelsResponse
     *
     * @param ListOneMetaOssieModelsRequest $request
     *
     * @return ListOneMetaOssieModelsResponse
     */
    public function listOneMetaOssieModels($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listOneMetaOssieModelsWithOptions($request, $runtime);
    }

    /**
     * Retrieves SQL templates.
     *
     * @param request - ListOneMetaSqlTemplatesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOneMetaSqlTemplatesResponse
     *
     * @param ListOneMetaSqlTemplatesRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListOneMetaSqlTemplatesResponse
     */
    public function listOneMetaSqlTemplatesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->catalogUuid) {
            @$query['CatalogUuid'] = $request->catalogUuid;
        }

        if (null !== $request->databaseUuid) {
            @$query['DatabaseUuid'] = $request->databaseUuid;
        }

        if (null !== $request->enableVectorSearch) {
            @$query['EnableVectorSearch'] = $request->enableVectorSearch;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->query) {
            @$query['Query'] = $request->query;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->uuids) {
            @$query['Uuids'] = $request->uuids;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOneMetaSqlTemplates',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListOneMetaSqlTemplatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves SQL templates.
     *
     * @param request - ListOneMetaSqlTemplatesRequest
     *
     * @returns ListOneMetaSqlTemplatesResponse
     *
     * @param ListOneMetaSqlTemplatesRequest $request
     *
     * @return ListOneMetaSqlTemplatesResponse
     */
    public function listOneMetaSqlTemplates($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listOneMetaSqlTemplatesWithOptions($request, $runtime);
    }

    /**
     * Lists code files and directories at a specified path in a workspace.
     *
     * @remarks
     * This operation lists the code files and directories at a specified path in a workspace.
     *
     * @param request - ListWorkspaceCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListWorkspaceCodeResponse
     *
     * @param ListWorkspaceCodeRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListWorkspaceCodeResponse
     */
    public function listWorkspaceCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->path) {
            @$query['Path'] = $request->path;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListWorkspaceCode',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListWorkspaceCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists code files and directories at a specified path in a workspace.
     *
     * @remarks
     * This operation lists the code files and directories at a specified path in a workspace.
     *
     * @param request - ListWorkspaceCodeRequest
     *
     * @returns ListWorkspaceCodeResponse
     *
     * @param ListWorkspaceCodeRequest $request
     *
     * @return ListWorkspaceCodeResponse
     */
    public function listWorkspaceCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listWorkspaceCodeWithOptions($request, $runtime);
    }

    /**
     * Modifies a custom agent in a personal space or workspace.
     *
     * @param tmpReq - ModifyCustomAgentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyCustomAgentResponse
     *
     * @param ModifyCustomAgentRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return ModifyCustomAgentResponse
     */
    public function modifyCustomAgentWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ModifyCustomAgentShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->callbackConfig) {
            $request->callbackConfigShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->callbackConfig, 'CallbackConfig', 'json');
        }

        if (null !== $tmpReq->executionConfig) {
            $request->executionConfigShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->executionConfig, 'ExecutionConfig', 'json');
        }

        if (null !== $tmpReq->knowledgeConfigList) {
            $request->knowledgeConfigListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->knowledgeConfigList, 'KnowledgeConfigList', 'json');
        }

        if (null !== $tmpReq->knowledgeSemanticConfigList) {
            $request->knowledgeSemanticConfigListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->knowledgeSemanticConfigList, 'KnowledgeSemanticConfigList', 'json');
        }

        if (null !== $tmpReq->ontologyConfigList) {
            $request->ontologyConfigListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->ontologyConfigList, 'OntologyConfigList', 'json');
        }

        if (null !== $tmpReq->recommendQuestionList) {
            $request->recommendQuestionListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->recommendQuestionList, 'RecommendQuestionList', 'json');
        }

        if (null !== $tmpReq->scheduleTaskConfig) {
            $request->scheduleTaskConfigShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->scheduleTaskConfig, 'ScheduleTaskConfig', 'json');
        }

        if (null !== $tmpReq->userSpecifiedSkillList) {
            $request->userSpecifiedSkillListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->userSpecifiedSkillList, 'UserSpecifiedSkillList', 'json');
        }

        $query = [];
        if (null !== $request->callbackConfigShrink) {
            @$query['CallbackConfig'] = $request->callbackConfigShrink;
        }

        if (null !== $request->customAgentId) {
            @$query['CustomAgentId'] = $request->customAgentId;
        }

        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->dataJson) {
            @$query['DataJson'] = $request->dataJson;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->executionConfigShrink) {
            @$query['ExecutionConfig'] = $request->executionConfigShrink;
        }

        if (null !== $request->instruction) {
            @$query['Instruction'] = $request->instruction;
        }

        if (null !== $request->knowledge) {
            @$query['Knowledge'] = $request->knowledge;
        }

        if (null !== $request->knowledgeConfigListShrink) {
            @$query['KnowledgeConfigList'] = $request->knowledgeConfigListShrink;
        }

        if (null !== $request->knowledgeSemanticConfigListShrink) {
            @$query['KnowledgeSemanticConfigList'] = $request->knowledgeSemanticConfigListShrink;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->ontologyConfigListShrink) {
            @$query['OntologyConfigList'] = $request->ontologyConfigListShrink;
        }

        if (null !== $request->recommendQuestionListShrink) {
            @$query['RecommendQuestionList'] = $request->recommendQuestionListShrink;
        }

        if (null !== $request->relatedSessionId) {
            @$query['RelatedSessionId'] = $request->relatedSessionId;
        }

        if (null !== $request->scheduleTaskConfigShrink) {
            @$query['ScheduleTaskConfig'] = $request->scheduleTaskConfigShrink;
        }

        if (null !== $request->textReportConfig) {
            @$query['TextReportConfig'] = $request->textReportConfig;
        }

        if (null !== $request->userSpecifiedSkillListShrink) {
            @$query['UserSpecifiedSkillList'] = $request->userSpecifiedSkillListShrink;
        }

        if (null !== $request->webReportConfig) {
            @$query['WebReportConfig'] = $request->webReportConfig;
        }

        if (null !== $request->webReportTheme) {
            @$query['WebReportTheme'] = $request->webReportTheme;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyCustomAgent',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyCustomAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies a custom agent in a personal space or workspace.
     *
     * @param request - ModifyCustomAgentRequest
     *
     * @returns ModifyCustomAgentResponse
     *
     * @param ModifyCustomAgentRequest $request
     *
     * @return ModifyCustomAgentResponse
     */
    public function modifyCustomAgent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyCustomAgentWithOptions($request, $runtime);
    }

    /**
     * Modifies the configuration of an MCP server.
     *
     * @remarks
     * Modifies the configuration of an MCP server.
     *
     * @param request - ModifyDataAgentMcpRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDataAgentMcpResponse
     *
     * @param ModifyDataAgentMcpRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ModifyDataAgentMcpResponse
     */
    public function modifyDataAgentMcpWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->enable) {
            @$query['Enable'] = $request->enable;
        }

        if (null !== $request->endpoint) {
            @$query['Endpoint'] = $request->endpoint;
        }

        if (null !== $request->headers) {
            @$query['Headers'] = $request->headers;
        }

        if (null !== $request->mcpServerId) {
            @$query['McpServerId'] = $request->mcpServerId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->needUidInHeader) {
            @$query['NeedUidInHeader'] = $request->needUidInHeader;
        }

        if (null !== $request->transportType) {
            @$query['TransportType'] = $request->transportType;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDataAgentMcp',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDataAgentMcpResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the configuration of an MCP server.
     *
     * @remarks
     * Modifies the configuration of an MCP server.
     *
     * @param request - ModifyDataAgentMcpRequest
     *
     * @returns ModifyDataAgentMcpResponse
     *
     * @param ModifyDataAgentMcpRequest $request
     *
     * @return ModifyDataAgentMcpResponse
     */
    public function modifyDataAgentMcp($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDataAgentMcpWithOptions($request, $runtime);
    }

    /**
     * Modifies the display name and description of a DataAgent theme. A null parameter value indicates that the corresponding field is not modified, and an empty string clears the field.
     *
     * @param request - ModifyDataAgentThemeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyDataAgentThemeResponse
     *
     * @param ModifyDataAgentThemeRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ModifyDataAgentThemeResponse
     */
    public function modifyDataAgentThemeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->themeId) {
            @$query['ThemeId'] = $request->themeId;
        }

        if (null !== $request->themeName) {
            @$query['ThemeName'] = $request->themeName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyDataAgentTheme',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyDataAgentThemeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the display name and description of a DataAgent theme. A null parameter value indicates that the corresponding field is not modified, and an empty string clears the field.
     *
     * @param request - ModifyDataAgentThemeRequest
     *
     * @returns ModifyDataAgentThemeResponse
     *
     * @param ModifyDataAgentThemeRequest $request
     *
     * @return ModifyDataAgentThemeResponse
     */
    public function modifyDataAgentTheme($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyDataAgentThemeWithOptions($request, $runtime);
    }

    /**
     * Operate custom agents in personal spaces and workspaces.
     *
     * @param request - OperateCustomAgentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OperateCustomAgentResponse
     *
     * @param OperateCustomAgentRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return OperateCustomAgentResponse
     */
    public function operateCustomAgentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->customAgentId) {
            @$query['CustomAgentId'] = $request->customAgentId;
        }

        if (null !== $request->operateType) {
            @$query['OperateType'] = $request->operateType;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OperateCustomAgent',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OperateCustomAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Operate custom agents in personal spaces and workspaces.
     *
     * @param request - OperateCustomAgentRequest
     *
     * @returns OperateCustomAgentResponse
     *
     * @param OperateCustomAgentRequest $request
     *
     * @return OperateCustomAgentResponse
     */
    public function operateCustomAgent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->operateCustomAgentWithOptions($request, $runtime);
    }

    /**
     * Redeploy an Airflow instance.
     *
     * @remarks
     * Redeploys an Airflow instance.
     *
     * @param request - RedeployAirflowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RedeployAirflowResponse
     *
     * @param RedeployAirflowRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return RedeployAirflowResponse
     */
    public function redeployAirflowWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->airflowId) {
            @$query['AirflowId'] = $request->airflowId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RedeployAirflow',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RedeployAirflowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Redeploy an Airflow instance.
     *
     * @remarks
     * Redeploys an Airflow instance.
     *
     * @param request - RedeployAirflowRequest
     *
     * @returns RedeployAirflowResponse
     *
     * @param RedeployAirflowRequest $request
     *
     * @return RedeployAirflowResponse
     */
    public function redeployAirflow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->redeployAirflowWithOptions($request, $runtime);
    }

    /**
     * Removes a user from a workspace.
     *
     * @param request - RemoveUserToDataAgentWorkspaceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveUserToDataAgentWorkspaceResponse
     *
     * @param RemoveUserToDataAgentWorkspaceRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return RemoveUserToDataAgentWorkspaceResponse
     */
    public function removeUserToDataAgentWorkspaceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->memberId) {
            @$query['MemberId'] = $request->memberId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveUserToDataAgentWorkspace',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveUserToDataAgentWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes a user from a workspace.
     *
     * @param request - RemoveUserToDataAgentWorkspaceRequest
     *
     * @returns RemoveUserToDataAgentWorkspaceResponse
     *
     * @param RemoveUserToDataAgentWorkspaceRequest $request
     *
     * @return RemoveUserToDataAgentWorkspaceResponse
     */
    public function removeUserToDataAgentWorkspace($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeUserToDataAgentWorkspaceWithOptions($request, $runtime);
    }

    /**
     * Resets the Access Token of a specified data gateway. The associated Agent and name are retained, and only the plaintext Access Token is regenerated. The old Access Token becomes invalid immediately. The new plaintext Access Token is returned only once in this response. Store it securely right away. Only the creator of the Access Token can reset it, and only Access Tokens issued by the console (source=console) can be reset.
     *
     * @param request - ResetAgenticApiKeyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResetAgenticApiKeyResponse
     *
     * @param ResetAgenticApiKeyRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ResetAgenticApiKeyResponse
     */
    public function resetAgenticApiKeyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->expireAfterSeconds) {
            @$query['ExpireAfterSeconds'] = $request->expireAfterSeconds;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ResetAgenticApiKey',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ResetAgenticApiKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resets the Access Token of a specified data gateway. The associated Agent and name are retained, and only the plaintext Access Token is regenerated. The old Access Token becomes invalid immediately. The new plaintext Access Token is returned only once in this response. Store it securely right away. Only the creator of the Access Token can reset it, and only Access Tokens issued by the console (source=console) can be reset.
     *
     * @param request - ResetAgenticApiKeyRequest
     *
     * @returns ResetAgenticApiKeyResponse
     *
     * @param ResetAgenticApiKeyRequest $request
     *
     * @return ResetAgenticApiKeyResponse
     */
    public function resetAgenticApiKey($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->resetAgenticApiKeyWithOptions($request, $runtime);
    }

    /**
     * Query a knowledge base.
     *
     * @param request - RetrieveKnowledgeBaseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RetrieveKnowledgeBaseResponse
     *
     * @param RetrieveKnowledgeBaseRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return RetrieveKnowledgeBaseResponse
     */
    public function retrieveKnowledgeBaseWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->filter) {
            @$body['Filter'] = $request->filter;
        }

        if (null !== $request->hybridSearch) {
            @$body['HybridSearch'] = $request->hybridSearch;
        }

        if (null !== $request->hybridSearchArgs) {
            @$body['HybridSearchArgs'] = $request->hybridSearchArgs;
        }

        if (null !== $request->includeMetadataFields) {
            @$body['IncludeMetadataFields'] = $request->includeMetadataFields;
        }

        if (null !== $request->includeVector) {
            @$body['IncludeVector'] = $request->includeVector;
        }

        if (null !== $request->kbUuid) {
            @$body['KbUuid'] = $request->kbUuid;
        }

        if (null !== $request->metrics) {
            @$body['Metrics'] = $request->metrics;
        }

        if (null !== $request->offset) {
            @$body['Offset'] = $request->offset;
        }

        if (null !== $request->orderBy) {
            @$body['OrderBy'] = $request->orderBy;
        }

        if (null !== $request->query) {
            @$body['Query'] = $request->query;
        }

        if (null !== $request->recallWindow) {
            @$body['RecallWindow'] = $request->recallWindow;
        }

        if (null !== $request->rerankFactor) {
            @$body['RerankFactor'] = $request->rerankFactor;
        }

        if (null !== $request->topK) {
            @$body['TopK'] = $request->topK;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RetrieveKnowledgeBase',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RetrieveKnowledgeBaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Query a knowledge base.
     *
     * @param request - RetrieveKnowledgeBaseRequest
     *
     * @returns RetrieveKnowledgeBaseResponse
     *
     * @param RetrieveKnowledgeBaseRequest $request
     *
     * @return RetrieveKnowledgeBaseResponse
     */
    public function retrieveKnowledgeBase($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->retrieveKnowledgeBaseWithOptions($request, $runtime);
    }

    /**
     * Saves workspace code. If the file does not exist, a new file is automatically created.
     *
     * @remarks
     * Publishes workspace code.
     *
     * @param request - SaveWorkspaceCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SaveWorkspaceCodeResponse
     *
     * @param SaveWorkspaceCodeRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return SaveWorkspaceCodeResponse
     */
    public function saveWorkspaceCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $body = [];
        if (null !== $request->content) {
            @$body['Content'] = $request->content;
        }

        if (null !== $request->force) {
            @$body['Force'] = $request->force;
        }

        if (null !== $request->iac) {
            @$body['Iac'] = $request->iac;
        }

        if (null !== $request->mtime) {
            @$body['Mtime'] = $request->mtime;
        }

        if (null !== $request->path) {
            @$body['Path'] = $request->path;
        }

        if (null !== $request->repo) {
            @$body['Repo'] = $request->repo;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SaveWorkspaceCode',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SaveWorkspaceCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Saves workspace code. If the file does not exist, a new file is automatically created.
     *
     * @remarks
     * Publishes workspace code.
     *
     * @param request - SaveWorkspaceCodeRequest
     *
     * @returns SaveWorkspaceCodeResponse
     *
     * @param SaveWorkspaceCodeRequest $request
     *
     * @return SaveWorkspaceCodeResponse
     */
    public function saveWorkspaceCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->saveWorkspaceCodeWithOptions($request, $runtime);
    }

    /**
     * Searches for catalogs in Agentic DMS by keyword, catalog type, database type, or a list of catalog UUIDs, and returns paginated results.
     *
     * @param request - SearchAgenticCatalogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SearchAgenticCatalogResponse
     *
     * @param SearchAgenticCatalogRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return SearchAgenticCatalogResponse
     */
    public function searchAgenticCatalogWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->catalogType) {
            @$query['CatalogType'] = $request->catalogType;
        }

        if (null !== $request->catalogUuids) {
            @$query['CatalogUuids'] = $request->catalogUuids;
        }

        if (null !== $request->dbType) {
            @$query['DbType'] = $request->dbType;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->searchKey) {
            @$query['SearchKey'] = $request->searchKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SearchAgenticCatalog',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SearchAgenticCatalogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Searches for catalogs in Agentic DMS by keyword, catalog type, database type, or a list of catalog UUIDs, and returns paginated results.
     *
     * @param request - SearchAgenticCatalogRequest
     *
     * @returns SearchAgenticCatalogResponse
     *
     * @param SearchAgenticCatalogRequest $request
     *
     * @return SearchAgenticCatalogResponse
     */
    public function searchAgenticCatalog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->searchAgenticCatalogWithOptions($request, $runtime);
    }

    /**
     * Searches for databases across catalogs by keyword. You can filter the results by the associated catalog, database type, and environment type. The results are paginated.
     *
     * @param request - SearchAgenticDatabaseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SearchAgenticDatabaseResponse
     *
     * @param SearchAgenticDatabaseRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return SearchAgenticDatabaseResponse
     */
    public function searchAgenticDatabaseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->catalogUuid) {
            @$query['CatalogUuid'] = $request->catalogUuid;
        }

        if (null !== $request->dbType) {
            @$query['DbType'] = $request->dbType;
        }

        if (null !== $request->envType) {
            @$query['EnvType'] = $request->envType;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->searchKey) {
            @$query['SearchKey'] = $request->searchKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SearchAgenticDatabase',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SearchAgenticDatabaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Searches for databases across catalogs by keyword. You can filter the results by the associated catalog, database type, and environment type. The results are paginated.
     *
     * @param request - SearchAgenticDatabaseRequest
     *
     * @returns SearchAgenticDatabaseResponse
     *
     * @param SearchAgenticDatabaseRequest $request
     *
     * @return SearchAgenticDatabaseResponse
     */
    public function searchAgenticDatabase($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->searchAgenticDatabaseWithOptions($request, $runtime);
    }

    /**
     * Sends a user message to a specified session or cancels the session.
     *
     * @remarks
     * ## Request description
     * - The default value of message_type is primary. Set this parameter to additional or cancel when you need to append information or cancel the session.
     * - The reply_to field specifies the agent message to which this message responds. The default value is 0.
     * - The question field is required when message_type is set to additional.
     * - You can use quoted_message to quote previous messages from the user.
     *
     * @param tmpReq - SendChatMessageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendChatMessageResponse
     *
     * @param SendChatMessageRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return SendChatMessageResponse
     */
    public function sendChatMessageWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SendChatMessageShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->dataSource) {
            $request->dataSourceShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dataSource, 'DataSource', 'json');
        }

        if (null !== $tmpReq->dataSources) {
            $request->dataSourcesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dataSources, 'DataSources', 'json');
        }

        if (null !== $tmpReq->sessionConfig) {
            $request->sessionConfigShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->sessionConfig, 'SessionConfig', 'json');
        }

        if (null !== $tmpReq->taskConfig) {
            $request->taskConfigShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->taskConfig, 'TaskConfig', 'json');
        }

        $query = [];
        if (null !== $request->agentId) {
            @$query['AgentId'] = $request->agentId;
        }

        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->dataSourceShrink) {
            @$query['DataSource'] = $request->dataSourceShrink;
        }

        if (null !== $request->dataSourcesShrink) {
            @$query['DataSources'] = $request->dataSourcesShrink;
        }

        if (null !== $request->message) {
            @$query['Message'] = $request->message;
        }

        if (null !== $request->messageType) {
            @$query['MessageType'] = $request->messageType;
        }

        if (null !== $request->parentSessionId) {
            @$query['ParentSessionId'] = $request->parentSessionId;
        }

        if (null !== $request->question) {
            @$query['Question'] = $request->question;
        }

        if (null !== $request->quotedMessage) {
            @$query['QuotedMessage'] = $request->quotedMessage;
        }

        if (null !== $request->replyTo) {
            @$query['ReplyTo'] = $request->replyTo;
        }

        if (null !== $request->sessionConfigShrink) {
            @$query['SessionConfig'] = $request->sessionConfigShrink;
        }

        if (null !== $request->sessionId) {
            @$query['SessionId'] = $request->sessionId;
        }

        if (null !== $request->taskConfigShrink) {
            @$query['TaskConfig'] = $request->taskConfigShrink;
        }

        if (null !== $request->userOssBucket) {
            @$query['UserOssBucket'] = $request->userOssBucket;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendChatMessage',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendChatMessageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends a user message to a specified session or cancels the session.
     *
     * @remarks
     * ## Request description
     * - The default value of message_type is primary. Set this parameter to additional or cancel when you need to append information or cancel the session.
     * - The reply_to field specifies the agent message to which this message responds. The default value is 0.
     * - The question field is required when message_type is set to additional.
     * - You can use quoted_message to quote previous messages from the user.
     *
     * @param request - SendChatMessageRequest
     *
     * @returns SendChatMessageResponse
     *
     * @param SendChatMessageRequest $request
     *
     * @return SendChatMessageResponse
     */
    public function sendChatMessage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendChatMessageWithOptions($request, $runtime);
    }

    /**
     * Sets the code deployment configuration for a workspace. This is an asynchronous operation that returns a key. Use this key to query the operation\\"s status by calling the WorkspaceActionStatus operation.
     *
     * @remarks
     * Sets the default code deployment configuration for a workspace. This configuration includes the Git repository branch and the directories to exclude from deployment.
     *
     * @param request - SetWorkspaceCodePublishSettingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetWorkspaceCodePublishSettingResponse
     *
     * @param SetWorkspaceCodePublishSettingRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return SetWorkspaceCodePublishSettingResponse
     */
    public function setWorkspaceCodePublishSettingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $body = [];
        if (null !== $request->config) {
            @$body['Config'] = $request->config;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SetWorkspaceCodePublishSetting',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetWorkspaceCodePublishSettingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the code deployment configuration for a workspace. This is an asynchronous operation that returns a key. Use this key to query the operation\\"s status by calling the WorkspaceActionStatus operation.
     *
     * @remarks
     * Sets the default code deployment configuration for a workspace. This configuration includes the Git repository branch and the directories to exclude from deployment.
     *
     * @param request - SetWorkspaceCodePublishSettingRequest
     *
     * @returns SetWorkspaceCodePublishSettingResponse
     *
     * @param SetWorkspaceCodePublishSettingRequest $request
     *
     * @return SetWorkspaceCodePublishSettingResponse
     */
    public function setWorkspaceCodePublishSetting($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setWorkspaceCodePublishSettingWithOptions($request, $runtime);
    }

    /**
     * Sets the workspace quota.
     *
     * @remarks
     * Sets the workspace quota.
     *
     * @param request - SetWorkspaceQuotaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetWorkspaceQuotaResponse
     *
     * @param SetWorkspaceQuotaRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return SetWorkspaceQuotaResponse
     */
    public function setWorkspaceQuotaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoPay) {
            @$query['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->cuQuota) {
            @$query['CuQuota'] = $request->cuQuota;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetWorkspaceQuota',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetWorkspaceQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the workspace quota.
     *
     * @remarks
     * Sets the workspace quota.
     *
     * @param request - SetWorkspaceQuotaRequest
     *
     * @returns SetWorkspaceQuotaResponse
     *
     * @param SetWorkspaceQuotaRequest $request
     *
     * @return SetWorkspaceQuotaResponse
     */
    public function setWorkspaceQuota($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setWorkspaceQuotaWithOptions($request, $runtime);
    }

    /**
     * Initiates an accuracy self-test task.
     *
     * @remarks
     * Initiates an accuracy self-test task.
     *
     * @param request - StartDataAgentAccuracyTestTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartDataAgentAccuracyTestTaskResponse
     *
     * @param StartDataAgentAccuracyTestTaskRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return StartDataAgentAccuracyTestTaskResponse
     */
    public function startDataAgentAccuracyTestTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accuracyTestInsId) {
            @$query['AccuracyTestInsId'] = $request->accuracyTestInsId;
        }

        if (null !== $request->csvFile) {
            @$query['CsvFile'] = $request->csvFile;
        }

        if (null !== $request->dmsUnit) {
            @$query['DmsUnit'] = $request->dmsUnit;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartDataAgentAccuracyTestTask',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StartDataAgentAccuracyTestTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initiates an accuracy self-test task.
     *
     * @remarks
     * Initiates an accuracy self-test task.
     *
     * @param request - StartDataAgentAccuracyTestTaskRequest
     *
     * @returns StartDataAgentAccuracyTestTaskResponse
     *
     * @param StartDataAgentAccuracyTestTaskRequest $request
     *
     * @return StartDataAgentAccuracyTestTaskResponse
     */
    public function startDataAgentAccuracyTestTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->startDataAgentAccuracyTestTaskWithOptions($request, $runtime);
    }

    /**
     * Asynchronously starts MCP Server connectivity and tool list detection. The first call prompts you to wait one minute for resource provisioning. Subsequent calls return a temporary Session ID for polling the result.
     *
     * @param request - StartListMcpServerToolsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartListMcpServerToolsResponse
     *
     * @param StartListMcpServerToolsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return StartListMcpServerToolsResponse
     */
    public function startListMcpServerToolsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->mcpServerUuid) {
            @$query['McpServerUuid'] = $request->mcpServerUuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartListMcpServerTools',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StartListMcpServerToolsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Asynchronously starts MCP Server connectivity and tool list detection. The first call prompts you to wait one minute for resource provisioning. Subsequent calls return a temporary Session ID for polling the result.
     *
     * @param request - StartListMcpServerToolsRequest
     *
     * @returns StartListMcpServerToolsResponse
     *
     * @param StartListMcpServerToolsRequest $request
     *
     * @return StartListMcpServerToolsResponse
     */
    public function startListMcpServerTools($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->startListMcpServerToolsWithOptions($request, $runtime);
    }

    /**
     * Stops an accuracy self-test task.
     *
     * @remarks
     * Stops an accuracy self-test task.
     *
     * @param request - StopDataAgentAccuracyTestTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopDataAgentAccuracyTestTaskResponse
     *
     * @param StopDataAgentAccuracyTestTaskRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return StopDataAgentAccuracyTestTaskResponse
     */
    public function stopDataAgentAccuracyTestTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accuracyTestTaskId) {
            @$query['AccuracyTestTaskId'] = $request->accuracyTestTaskId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StopDataAgentAccuracyTestTask',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StopDataAgentAccuracyTestTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops an accuracy self-test task.
     *
     * @remarks
     * Stops an accuracy self-test task.
     *
     * @param request - StopDataAgentAccuracyTestTaskRequest
     *
     * @returns StopDataAgentAccuracyTestTaskResponse
     *
     * @param StopDataAgentAccuracyTestTaskRequest $request
     *
     * @return StopDataAgentAccuracyTestTaskResponse
     */
    public function stopDataAgentAccuracyTestTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->stopDataAgentAccuracyTestTaskWithOptions($request, $runtime);
    }

    /**
     * Tests whether the network and authentication information of a data source are available.
     *
     * @remarks
     * Validates only the connection information passed in the current request without creating or modifying a data source. When testing an existing data source, you can pass DataSourceUuid to reuse the saved password.
     *
     * @param request - TestAgenticDataSourceConnectionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TestAgenticDataSourceConnectionResponse
     *
     * @param TestAgenticDataSourceConnectionRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return TestAgenticDataSourceConnectionResponse
     */
    public function testAgenticDataSourceConnectionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adbSparkResourceGroup) {
            @$query['AdbSparkResourceGroup'] = $request->adbSparkResourceGroup;
        }

        if (null !== $request->alias) {
            @$query['Alias'] = $request->alias;
        }

        if (null !== $request->authAccount) {
            @$query['AuthAccount'] = $request->authAccount;
        }

        if (null !== $request->authPassword) {
            @$query['AuthPassword'] = $request->authPassword;
        }

        if (null !== $request->authType) {
            @$query['AuthType'] = $request->authType;
        }

        if (null !== $request->catalogName) {
            @$query['CatalogName'] = $request->catalogName;
        }

        if (null !== $request->dataSourceUuid) {
            @$query['DataSourceUuid'] = $request->dataSourceUuid;
        }

        if (null !== $request->dbType) {
            @$query['DbType'] = $request->dbType;
        }

        if (null !== $request->envType) {
            @$query['EnvType'] = $request->envType;
        }

        if (null !== $request->host) {
            @$query['Host'] = $request->host;
        }

        if (null !== $request->instanceResourceId) {
            @$query['InstanceResourceId'] = $request->instanceResourceId;
        }

        if (null !== $request->instanceSource) {
            @$query['InstanceSource'] = $request->instanceSource;
        }

        if (null !== $request->kmsSecret) {
            @$query['KmsSecret'] = $request->kmsSecret;
        }

        if (null !== $request->port) {
            @$query['Port'] = $request->port;
        }

        if (null !== $request->roleArn) {
            @$query['RoleArn'] = $request->roleArn;
        }

        if (null !== $request->schema) {
            @$query['Schema'] = $request->schema;
        }

        if (null !== $request->snowflakeRole) {
            @$query['SnowflakeRole'] = $request->snowflakeRole;
        }

        if (null !== $request->snowflakeWarehouse) {
            @$query['SnowflakeWarehouse'] = $request->snowflakeWarehouse;
        }

        if (null !== $request->syncAlias) {
            @$query['SyncAlias'] = $request->syncAlias;
        }

        if (null !== $request->useSsl) {
            @$query['UseSsl'] = $request->useSsl;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TestAgenticDataSourceConnection',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TestAgenticDataSourceConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Tests whether the network and authentication information of a data source are available.
     *
     * @remarks
     * Validates only the connection information passed in the current request without creating or modifying a data source. When testing an existing data source, you can pass DataSourceUuid to reuse the saved password.
     *
     * @param request - TestAgenticDataSourceConnectionRequest
     *
     * @returns TestAgenticDataSourceConnectionResponse
     *
     * @param TestAgenticDataSourceConnectionRequest $request
     *
     * @return TestAgenticDataSourceConnectionResponse
     */
    public function testAgenticDataSourceConnection($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->testAgenticDataSourceConnectionWithOptions($request, $runtime);
    }

    /**
     * Updates the connection, authentication, or display information of an existing data source.
     *
     * @remarks
     * Only the parameters passed in the current request are modified. Unpassed parameters remain unchanged. The data source type cannot be modified.
     *
     * @param request - UpdateAgenticDataSourceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAgenticDataSourceResponse
     *
     * @param UpdateAgenticDataSourceRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateAgenticDataSourceResponse
     */
    public function updateAgenticDataSourceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adbSparkResourceGroup) {
            @$query['AdbSparkResourceGroup'] = $request->adbSparkResourceGroup;
        }

        if (null !== $request->alias) {
            @$query['Alias'] = $request->alias;
        }

        if (null !== $request->authAccount) {
            @$query['AuthAccount'] = $request->authAccount;
        }

        if (null !== $request->authPassword) {
            @$query['AuthPassword'] = $request->authPassword;
        }

        if (null !== $request->authType) {
            @$query['AuthType'] = $request->authType;
        }

        if (null !== $request->catalogName) {
            @$query['CatalogName'] = $request->catalogName;
        }

        if (null !== $request->createMode) {
            @$query['CreateMode'] = $request->createMode;
        }

        if (null !== $request->dataSourceUuid) {
            @$query['DataSourceUuid'] = $request->dataSourceUuid;
        }

        if (null !== $request->dbType) {
            @$query['DbType'] = $request->dbType;
        }

        if (null !== $request->envType) {
            @$query['EnvType'] = $request->envType;
        }

        if (null !== $request->host) {
            @$query['Host'] = $request->host;
        }

        if (null !== $request->instanceResourceId) {
            @$query['InstanceResourceId'] = $request->instanceResourceId;
        }

        if (null !== $request->kmsSecret) {
            @$query['KmsSecret'] = $request->kmsSecret;
        }

        if (null !== $request->policyId) {
            @$query['PolicyId'] = $request->policyId;
        }

        if (null !== $request->port) {
            @$query['Port'] = $request->port;
        }

        if (null !== $request->roleArn) {
            @$query['RoleArn'] = $request->roleArn;
        }

        if (null !== $request->schema) {
            @$query['Schema'] = $request->schema;
        }

        if (null !== $request->snowflakeRole) {
            @$query['SnowflakeRole'] = $request->snowflakeRole;
        }

        if (null !== $request->snowflakeWarehouse) {
            @$query['SnowflakeWarehouse'] = $request->snowflakeWarehouse;
        }

        if (null !== $request->syncAlias) {
            @$query['SyncAlias'] = $request->syncAlias;
        }

        if (null !== $request->useSsl) {
            @$query['UseSsl'] = $request->useSsl;
        }

        if (null !== $request->vSwitchId) {
            @$query['VSwitchId'] = $request->vSwitchId;
        }

        if (null !== $request->vpcId) {
            @$query['VpcId'] = $request->vpcId;
        }

        if (null !== $request->zoneId) {
            @$query['ZoneId'] = $request->zoneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateAgenticDataSource',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAgenticDataSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the connection, authentication, or display information of an existing data source.
     *
     * @remarks
     * Only the parameters passed in the current request are modified. Unpassed parameters remain unchanged. The data source type cannot be modified.
     *
     * @param request - UpdateAgenticDataSourceRequest
     *
     * @returns UpdateAgenticDataSourceResponse
     *
     * @param UpdateAgenticDataSourceRequest $request
     *
     * @return UpdateAgenticDataSourceResponse
     */
    public function updateAgenticDataSource($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAgenticDataSourceWithOptions($request, $runtime);
    }

    /**
     * Updates the information of an Airflow instance.
     *
     * @remarks
     * Creates an Airflow instance in a workspace.
     *
     * @param tmpReq - UpdateAirflowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAirflowResponse
     *
     * @param UpdateAirflowRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateAirflowResponse
     */
    public function updateAirflowWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateAirflowShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->dataMountInfoList) {
            $request->dataMountInfoListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->dataMountInfoList, 'DataMountInfoList', 'json');
        }

        $query = [];
        if (null !== $request->airflowId) {
            @$query['AirflowId'] = $request->airflowId;
        }

        if (null !== $request->airflowName) {
            @$query['AirflowName'] = $request->airflowName;
        }

        if (null !== $request->appSpec) {
            @$query['AppSpec'] = $request->appSpec;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dagsDir) {
            @$query['DagsDir'] = $request->dagsDir;
        }

        if (null !== $request->dataMountInfoListShrink) {
            @$query['DataMountInfoList'] = $request->dataMountInfoListShrink;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->enableLineage) {
            @$query['EnableLineage'] = $request->enableLineage;
        }

        if (null !== $request->enableServerless) {
            @$query['EnableServerless'] = $request->enableServerless;
        }

        if (null !== $request->gracefulShutdownTimeout) {
            @$query['GracefulShutdownTimeout'] = $request->gracefulShutdownTimeout;
        }

        if (null !== $request->lineageReplicas) {
            @$query['LineageReplicas'] = $request->lineageReplicas;
        }

        if (null !== $request->lineageSpec) {
            @$query['LineageSpec'] = $request->lineageSpec;
        }

        if (null !== $request->pluginsDir) {
            @$query['PluginsDir'] = $request->pluginsDir;
        }

        if (null !== $request->requirementFile) {
            @$query['RequirementFile'] = $request->requirementFile;
        }

        if (null !== $request->startupFile) {
            @$query['StartupFile'] = $request->startupFile;
        }

        if (null !== $request->workerServerlessReplicas) {
            @$query['WorkerServerlessReplicas'] = $request->workerServerlessReplicas;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateAirflow',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAirflowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the information of an Airflow instance.
     *
     * @remarks
     * Creates an Airflow instance in a workspace.
     *
     * @param request - UpdateAirflowRequest
     *
     * @returns UpdateAirflowResponse
     *
     * @param UpdateAirflowRequest $request
     *
     * @return UpdateAirflowResponse
     */
    public function updateAirflow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAirflowWithOptions($request, $runtime);
    }

    /**
     * Updates the content of an accuracy test item.
     *
     * @remarks
     * Updates an accuracy test item.
     *
     * @param request - UpdateDataAgentAccuracyTestRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataAgentAccuracyTestResponse
     *
     * @param UpdateDataAgentAccuracyTestRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return UpdateDataAgentAccuracyTestResponse
     */
    public function updateDataAgentAccuracyTestWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accuracyTestInsId) {
            @$query['AccuracyTestInsId'] = $request->accuracyTestInsId;
        }

        if (null !== $request->customerAgentId) {
            @$query['CustomerAgentId'] = $request->customerAgentId;
        }

        if (null !== $request->dataset) {
            @$query['Dataset'] = $request->dataset;
        }

        if (null !== $request->datasource) {
            @$query['Datasource'] = $request->datasource;
        }

        if (null !== $request->desc) {
            @$query['Desc'] = $request->desc;
        }

        if (null !== $request->dmsUnit) {
            @$query['DmsUnit'] = $request->dmsUnit;
        }

        if (null !== $request->evaluationPrompt) {
            @$query['EvaluationPrompt'] = $request->evaluationPrompt;
        }

        if (null !== $request->fileId) {
            @$query['FileId'] = $request->fileId;
        }

        if (null !== $request->maxConcurrent) {
            @$query['MaxConcurrent'] = $request->maxConcurrent;
        }

        if (null !== $request->mode) {
            @$query['Mode'] = $request->mode;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->needDelete) {
            @$query['NeedDelete'] = $request->needDelete;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateDataAgentAccuracyTest',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDataAgentAccuracyTestResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the content of an accuracy test item.
     *
     * @remarks
     * Updates an accuracy test item.
     *
     * @param request - UpdateDataAgentAccuracyTestRequest
     *
     * @returns UpdateDataAgentAccuracyTestResponse
     *
     * @param UpdateDataAgentAccuracyTestRequest $request
     *
     * @return UpdateDataAgentAccuracyTestResponse
     */
    public function updateDataAgentAccuracyTest($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDataAgentAccuracyTestWithOptions($request, $runtime);
    }

    /**
     * Updates the memory of a DataAgent.
     *
     * @param request - UpdateDataAgentMemoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataAgentMemoryResponse
     *
     * @param UpdateDataAgentMemoryRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateDataAgentMemoryResponse
     */
    public function updateDataAgentMemoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->content) {
            @$query['Content'] = $request->content;
        }

        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->fromId) {
            @$query['FromId'] = $request->fromId;
        }

        if (null !== $request->memFrom) {
            @$query['MemFrom'] = $request->memFrom;
        }

        if (null !== $request->uuid) {
            @$query['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateDataAgentMemory',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDataAgentMemoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the memory of a DataAgent.
     *
     * @param request - UpdateDataAgentMemoryRequest
     *
     * @returns UpdateDataAgentMemoryResponse
     *
     * @param UpdateDataAgentMemoryRequest $request
     *
     * @return UpdateDataAgentMemoryResponse
     */
    public function updateDataAgentMemory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDataAgentMemoryWithOptions($request, $runtime);
    }

    /**
     * Updates the information of a workspace.
     *
     * @param request - UpdateDataAgentSpaceInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataAgentSpaceInfoResponse
     *
     * @param UpdateDataAgentSpaceInfoRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateDataAgentSpaceInfoResponse
     */
    public function updateDataAgentSpaceInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->config) {
            @$query['Config'] = $request->config;
        }

        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->isSessionShareEnabled) {
            @$query['IsSessionShareEnabled'] = $request->isSessionShareEnabled;
        }

        if (null !== $request->workspaceDesc) {
            @$query['WorkspaceDesc'] = $request->workspaceDesc;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        if (null !== $request->workspaceName) {
            @$query['WorkspaceName'] = $request->workspaceName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateDataAgentSpaceInfo',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDataAgentSpaceInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the information of a workspace.
     *
     * @param request - UpdateDataAgentSpaceInfoRequest
     *
     * @returns UpdateDataAgentSpaceInfoResponse
     *
     * @param UpdateDataAgentSpaceInfoRequest $request
     *
     * @return UpdateDataAgentSpaceInfoResponse
     */
    public function updateDataAgentSpaceInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDataAgentSpaceInfoWithOptions($request, $runtime);
    }

    /**
     * Changes the role of a workspace member.
     *
     * @param request - UpdateDataAgentWorkspaceMemberRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataAgentWorkspaceMemberRoleResponse
     *
     * @param UpdateDataAgentWorkspaceMemberRoleRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return UpdateDataAgentWorkspaceMemberRoleResponse
     */
    public function updateDataAgentWorkspaceMemberRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->DMSUnit) {
            @$query['DMSUnit'] = $request->DMSUnit;
        }

        if (null !== $request->memberId) {
            @$query['MemberId'] = $request->memberId;
        }

        if (null !== $request->roleName) {
            @$query['RoleName'] = $request->roleName;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateDataAgentWorkspaceMemberRole',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDataAgentWorkspaceMemberRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Changes the role of a workspace member.
     *
     * @param request - UpdateDataAgentWorkspaceMemberRoleRequest
     *
     * @returns UpdateDataAgentWorkspaceMemberRoleResponse
     *
     * @param UpdateDataAgentWorkspaceMemberRoleRequest $request
     *
     * @return UpdateDataAgentWorkspaceMemberRoleResponse
     */
    public function updateDataAgentWorkspaceMemberRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDataAgentWorkspaceMemberRoleWithOptions($request, $runtime);
    }

    /**
     * Updates the description of a document.
     *
     * @param request - UpdateDocumentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDocumentResponse
     *
     * @param UpdateDocumentRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return UpdateDocumentResponse
     */
    public function updateDocumentWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->documentName) {
            @$body['DocumentName'] = $request->documentName;
        }

        if (null !== $request->kbUuid) {
            @$body['KbUuid'] = $request->kbUuid;
        }

        if (null !== $request->newDescription) {
            @$body['NewDescription'] = $request->newDescription;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDocument',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateDocumentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the description of a document.
     *
     * @param request - UpdateDocumentRequest
     *
     * @returns UpdateDocumentResponse
     *
     * @param UpdateDocumentRequest $request
     *
     * @return UpdateDocumentResponse
     */
    public function updateDocument($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateDocumentWithOptions($request, $runtime);
    }

    /**
     * Updates a knowledge base.
     *
     * @param request - UpdateKnowledgeBaseRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateKnowledgeBaseResponse
     *
     * @param UpdateKnowledgeBaseRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateKnowledgeBaseResponse
     */
    public function updateKnowledgeBaseWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->kbUuid) {
            @$query['KbUuid'] = $request->kbUuid;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateKnowledgeBase',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateKnowledgeBaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a knowledge base.
     *
     * @param request - UpdateKnowledgeBaseRequest
     *
     * @returns UpdateKnowledgeBaseResponse
     *
     * @param UpdateKnowledgeBaseRequest $request
     *
     * @return UpdateKnowledgeBaseResponse
     */
    public function updateKnowledgeBase($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateKnowledgeBaseWithOptions($request, $runtime);
    }

    /**
     * Updates the notification channel switch or Lark account binding information for the current user.
     *
     * @param request - UpdateMyAgenticNotificationChannelConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMyAgenticNotificationChannelConfigResponse
     *
     * @param UpdateMyAgenticNotificationChannelConfigRequest $request
     * @param RuntimeOptions                                  $runtime
     *
     * @return UpdateMyAgenticNotificationChannelConfigResponse
     */
    public function updateMyAgenticNotificationChannelConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->channel) {
            @$body['Channel'] = $request->channel;
        }

        if (null !== $request->config) {
            @$body['Config'] = $request->config;
        }

        if (null !== $request->enabled) {
            @$body['Enabled'] = $request->enabled;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMyAgenticNotificationChannelConfig',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateMyAgenticNotificationChannelConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the notification channel switch or Lark account binding information for the current user.
     *
     * @param request - UpdateMyAgenticNotificationChannelConfigRequest
     *
     * @returns UpdateMyAgenticNotificationChannelConfigResponse
     *
     * @param UpdateMyAgenticNotificationChannelConfigRequest $request
     *
     * @return UpdateMyAgenticNotificationChannelConfigResponse
     */
    public function updateMyAgenticNotificationChannelConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateMyAgenticNotificationChannelConfigWithOptions($request, $runtime);
    }

    /**
     * Updates an SQL template.
     *
     * @param request - UpdateOneMetaOssieModelRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateOneMetaOssieModelResponse
     *
     * @param UpdateOneMetaOssieModelRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateOneMetaOssieModelResponse
     */
    public function updateOneMetaOssieModelWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->catalogUuid) {
            @$query['CatalogUuid'] = $request->catalogUuid;
        }

        if (null !== $request->databaseUuid) {
            @$query['DatabaseUuid'] = $request->databaseUuid;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->docFormat) {
            @$query['DocFormat'] = $request->docFormat;
        }

        if (null !== $request->document) {
            @$query['Document'] = $request->document;
        }

        if (null !== $request->knowledgeUuid) {
            @$query['KnowledgeUuid'] = $request->knowledgeUuid;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateOneMetaOssieModel',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateOneMetaOssieModelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an SQL template.
     *
     * @param request - UpdateOneMetaOssieModelRequest
     *
     * @returns UpdateOneMetaOssieModelResponse
     *
     * @param UpdateOneMetaOssieModelRequest $request
     *
     * @return UpdateOneMetaOssieModelResponse
     */
    public function updateOneMetaOssieModel($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateOneMetaOssieModelWithOptions($request, $runtime);
    }

    /**
     * Updates an SQL template.
     *
     * @param request - UpdateOneMetaSqlTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateOneMetaSqlTemplateResponse
     *
     * @param UpdateOneMetaSqlTemplateRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateOneMetaSqlTemplateResponse
     */
    public function updateOneMetaSqlTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->catalogUuid) {
            @$query['CatalogUuid'] = $request->catalogUuid;
        }

        if (null !== $request->databaseUuid) {
            @$query['DatabaseUuid'] = $request->databaseUuid;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->expr) {
            @$query['Expr'] = $request->expr;
        }

        if (null !== $request->knowledgeUuid) {
            @$query['KnowledgeUuid'] = $request->knowledgeUuid;
        }

        if (null !== $request->sqlParams) {
            @$query['SqlParams'] = $request->sqlParams;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateOneMetaSqlTemplate',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateOneMetaSqlTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an SQL template.
     *
     * @param request - UpdateOneMetaSqlTemplateRequest
     *
     * @returns UpdateOneMetaSqlTemplateResponse
     *
     * @param UpdateOneMetaSqlTemplateRequest $request
     *
     * @return UpdateOneMetaSqlTemplateResponse
     */
    public function updateOneMetaSqlTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateOneMetaSqlTemplateWithOptions($request, $runtime);
    }

    /**
     * Uploads a document to a knowledge base.
     *
     * @param tmpReq - UploadDocumentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UploadDocumentResponse
     *
     * @param UploadDocumentRequest $tmpReq
     * @param RuntimeOptions        $runtime
     *
     * @return UploadDocumentResponse
     */
    public function uploadDocumentWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UploadDocumentShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->separators) {
            $request->separatorsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->separators, 'Separators', 'json');
        }

        $body = [];
        if (null !== $request->chunkOverlap) {
            @$body['ChunkOverlap'] = $request->chunkOverlap;
        }

        if (null !== $request->chunkSize) {
            @$body['ChunkSize'] = $request->chunkSize;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->documentLoaderName) {
            @$body['DocumentLoaderName'] = $request->documentLoaderName;
        }

        if (null !== $request->fileName) {
            @$body['FileName'] = $request->fileName;
        }

        if (null !== $request->kbUuid) {
            @$body['KbUuid'] = $request->kbUuid;
        }

        if (null !== $request->location) {
            @$body['Location'] = $request->location;
        }

        if (null !== $request->separatorsShrink) {
            @$body['Separators'] = $request->separatorsShrink;
        }

        if (null !== $request->splitterModel) {
            @$body['SplitterModel'] = $request->splitterModel;
        }

        if (null !== $request->textSplitterName) {
            @$body['TextSplitterName'] = $request->textSplitterName;
        }

        if (null !== $request->vlEnhance) {
            @$body['VlEnhance'] = $request->vlEnhance;
        }

        if (null !== $request->zhTitleEnhance) {
            @$body['ZhTitleEnhance'] = $request->zhTitleEnhance;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UploadDocument',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UploadDocumentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uploads a document to a knowledge base.
     *
     * @param request - UploadDocumentRequest
     *
     * @returns UploadDocumentResponse
     *
     * @param UploadDocumentRequest $request
     *
     * @return UploadDocumentResponse
     */
    public function uploadDocument($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->uploadDocumentWithOptions($request, $runtime);
    }

    /**
     * Upserts document chunks into a knowledge base.
     *
     * @param request - UpsertDocumentChunksRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpsertDocumentChunksResponse
     *
     * @param UpsertDocumentChunksRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return UpsertDocumentChunksResponse
     */
    public function upsertDocumentChunksWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->chunks) {
            @$body['Chunks'] = $request->chunks;
        }

        if (null !== $request->documentName) {
            @$body['DocumentName'] = $request->documentName;
        }

        if (null !== $request->kbUuid) {
            @$body['KbUuid'] = $request->kbUuid;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpsertDocumentChunks',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpsertDocumentChunksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Upserts document chunks into a knowledge base.
     *
     * @param request - UpsertDocumentChunksRequest
     *
     * @returns UpsertDocumentChunksResponse
     *
     * @param UpsertDocumentChunksRequest $request
     *
     * @return UpsertDocumentChunksResponse
     */
    public function upsertDocumentChunks($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->upsertDocumentChunksWithOptions($request, $runtime);
    }

    /**
     * Queries the log of an asynchronous task in a workspace.
     *
     * @remarks
     * Pass the `key` to view the execution log of the corresponding asynchronous task. Use this API for troubleshooting.
     *
     * @param request - WorkspaceActionLogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns WorkspaceActionLogResponse
     *
     * @param WorkspaceActionLogRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return WorkspaceActionLogResponse
     */
    public function workspaceActionLogWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->key) {
            @$query['Key'] = $request->key;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'WorkspaceActionLog',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return WorkspaceActionLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the log of an asynchronous task in a workspace.
     *
     * @remarks
     * Pass the `key` to view the execution log of the corresponding asynchronous task. Use this API for troubleshooting.
     *
     * @param request - WorkspaceActionLogRequest
     *
     * @returns WorkspaceActionLogResponse
     *
     * @param WorkspaceActionLogRequest $request
     *
     * @return WorkspaceActionLogResponse
     */
    public function workspaceActionLog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->workspaceActionLogWithOptions($request, $runtime);
    }

    /**
     * Queries the status of an asynchronous task in a workspace. Operations such as a deployment return a key. Call this operation with the key to retrieve the task\\"s status.
     *
     * @remarks
     * Provide the key returned by an asynchronous action, such as a deployment, to retrieve the task\\"s status.
     *
     * @param request - WorkspaceActionStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns WorkspaceActionStatusResponse
     *
     * @param WorkspaceActionStatusRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return WorkspaceActionStatusResponse
     */
    public function workspaceActionStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->key) {
            @$query['Key'] = $request->key;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'WorkspaceActionStatus',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return WorkspaceActionStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status of an asynchronous task in a workspace. Operations such as a deployment return a key. Call this operation with the key to retrieve the task\\"s status.
     *
     * @remarks
     * Provide the key returned by an asynchronous action, such as a deployment, to retrieve the task\\"s status.
     *
     * @param request - WorkspaceActionStatusRequest
     *
     * @returns WorkspaceActionStatusResponse
     *
     * @param WorkspaceActionStatusRequest $request
     *
     * @return WorkspaceActionStatusResponse
     */
    public function workspaceActionStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->workspaceActionStatusWithOptions($request, $runtime);
    }

    /**
     * This asynchronous API returns a key. Use this key to query the WorkspaceActionStatus API for the code deployment status.
     *
     * @remarks
     * Deploys the code in a workspace.
     *
     * @param request - WorkspaceCodePublishRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns WorkspaceCodePublishResponse
     *
     * @param WorkspaceCodePublishRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return WorkspaceCodePublishResponse
     */
    public function workspaceCodePublishWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $body = [];
        if (null !== $request->config) {
            @$body['Config'] = $request->config;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'WorkspaceCodePublish',
            'version' => '2025-04-14',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return WorkspaceCodePublishResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * This asynchronous API returns a key. Use this key to query the WorkspaceActionStatus API for the code deployment status.
     *
     * @remarks
     * Deploys the code in a workspace.
     *
     * @param request - WorkspaceCodePublishRequest
     *
     * @returns WorkspaceCodePublishResponse
     *
     * @param WorkspaceCodePublishRequest $request
     *
     * @return WorkspaceCodePublishResponse
     */
    public function workspaceCodePublish($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->workspaceCodePublishWithOptions($request, $runtime);
    }
}
