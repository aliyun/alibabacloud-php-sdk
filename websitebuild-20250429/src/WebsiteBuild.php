<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AddAppLoginMethodRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AddAppLoginMethodResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AddAppLoginMethodShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AggregateAppDatabaseRecordsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AggregateAppDatabaseRecordsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AggregateAppDatabaseRecordsShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AllocateSupabaseForAdminRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AllocateSupabaseForAdminResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AssignRbacUserRoleRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AssignRbacUserRoleResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AuthorizeAppProxyOpsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AuthorizeAppProxyOpsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\BatchCheckResourceMeasureRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\BatchCheckResourceMeasureResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\BatchUpdateAppDatabaseRecordsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\BatchUpdateAppDatabaseRecordsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\BatchUpdateAppDatabaseRecordsShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\BatchUpsertAppDatabaseRecordsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\BatchUpsertAppDatabaseRecordsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\BatchUpsertAppDatabaseRecordsShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\BindAppDomainRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\BindAppDomainResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CheckAppVerifyCodeRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CheckAppVerifyCodeResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CheckResourceMeasureRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CheckResourceMeasureResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CheckUserResourceMeasureRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CheckUserResourceMeasureResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ConfirmAppInstanceRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ConfirmAppInstanceResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CopyAppPluginConfigRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CopyAppPluginConfigResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAIStaffChatRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAIStaffChatResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAIStaffConversationRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAIStaffConversationResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppAssistantAgentRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppAssistantAgentResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppAssistantAgentSsoLoginRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppAssistantAgentSsoLoginResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppChatRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppChatResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppDatabaseRecordRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppDatabaseRecordResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppDatabaseRecordShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppInstanceRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppInstanceResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppInstanceShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppInstanceTicketRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppInstanceTicketResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppLlmApiKeyForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppLlmApiKeyForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppNotificationSceneRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppNotificationSceneResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppPluginRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppPluginResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppTokenServiceRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateAppTokenServiceResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateDesignLoginTicketForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateDesignLoginTicketForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateDistributionRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateDistributionResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateDistributionShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateInspirationRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateInspirationResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateLogoTaskRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateLogoTaskResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateMaterialDirectoryRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateMaterialDirectoryResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateRbacOrgUnitRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateRbacOrgUnitResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateRbacPermissionRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateRbacPermissionResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateRbacRoleRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\CreateRbacRoleResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppDatabaseRecordRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppDatabaseRecordResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppDomainCertificateRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppDomainCertificateResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppDomainRedirectRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppDomainRedirectResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppFileRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppFileResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppInstanceFileRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppInstanceFileResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppNotificationSceneRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppNotificationSceneResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppPluginRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppPluginResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppSceneRecipientRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppSceneRecipientResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppSupabaseSecretsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppSupabaseSecretsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteMaterialDirectoryRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteMaterialDirectoryResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteMaterialTaskRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteMaterialTaskResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteMaterialTaskShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteRbacOrgUnitRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteRbacOrgUnitResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteRbacPermissionRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteRbacPermissionResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteRbacRoleRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteRbacRoleResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DescribeAppDomainDnsRecordRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DescribeAppDomainDnsRecordResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DispatchConsoleAPIForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DispatchConsoleAPIForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\EditPluginConfigRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\EditPluginConfigResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ExportMaterialFileRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ExportMaterialFileResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ExportMaterialFileShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ExportRbacConfigRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ExportRbacConfigResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GenerateAppInstanceShareUrlForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GenerateAppInstanceShareUrlForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAIStaffPreviewUrlRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAIStaffPreviewUrlResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAklessTmpIdentityForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAklessTmpIdentityForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppCodeWorkspaceDetailRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppCodeWorkspaceDetailResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppConversationLockStatusRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppConversationLockStatusResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppConversationRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppConversationResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppDatabaseRecordRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppDatabaseRecordResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppDatabaseRecordShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppDatabaseTableSchemasRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppDatabaseTableSchemasResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppFileContentRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppFileContentResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppInstanceEntitlementRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppInstanceEntitlementResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppInstanceForAdminRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppInstanceForAdminResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppInstanceForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppInstanceForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppInstanceRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppInstanceResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppInstanceTempShortUrlRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppInstanceTempShortUrlResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppPluginConfigForAdminRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppPluginConfigForAdminResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppPluginConfigRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppPluginConfigResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppPluginRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppPluginResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppPublishStatusRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppPublishStatusResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppRecommendedCommoditiesRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppRecommendedCommoditiesResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppRequirementRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppRequirementResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppSandboxPreviewUrlRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppSandboxPreviewUrlResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppSeoStatusRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppSeoStatusResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppSeoTrendsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppSeoTrendsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppServiceForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppServiceForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppSitemapRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppSitemapResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppSupabaseAuthConfigRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppSupabaseAuthConfigResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppSupabaseInstanceRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppSupabaseInstanceResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppSupabaseSecretsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppSupabaseSecretsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppTemplateRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppTemplateResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppTokenServiceResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppTranslateConfigRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppTranslateConfigResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppWebsiteRequirementAnalysisForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppWebsiteRequirementAnalysisForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppWorkspaceDirectoryRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetAppWorkspaceDirectoryResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetCreateLogoTaskRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetCreateLogoTaskResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetDomainInfoForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetDomainInfoForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetIcpFilingInfoForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetIcpFilingInfoForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetImageGenerationTaskForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetImageGenerationTaskForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetLlmProxyConfigForAdminRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetLlmProxyConfigForAdminResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetMiniAppAuthUrlRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetMiniAppAuthUrlResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetMiniAppBindingForAdminRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetMiniAppBindingForAdminResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetMiniAppBindingRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetMiniAppBindingResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetMiniAppBindingShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetOssUploadPolicyRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetOssUploadPolicyResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetTempDownloadUrlRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetTempDownloadUrlResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetUserAccessTokenForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetUserAccessTokenForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetUserTmpIdentityForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GetUserTmpIdentityForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GrantPromotionOfferForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GrantPromotionOfferForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\InstallAppPluginRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\InstallAppPluginResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\IntrospectAppInstanceTicketForPreviewRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\IntrospectAppInstanceTicketForPreviewResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAIStaffChatEventsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAIStaffChatEventsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAIStaffChatMessagesRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAIStaffChatMessagesResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppAssistantAgentsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppAssistantAgentsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppChatMessagesRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppChatMessagesResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppCommoditySpecificationsForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppCommoditySpecificationsV2ForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppCommoditySpecificationsV2ForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppConversationMessagesRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppConversationMessagesResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppConversationsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppConversationsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppDomainRedirectRecordsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppDomainRedirectRecordsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppInstanceDomainsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppInstanceDomainsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppInstancesRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppInstancesResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppInstancesShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppLoginMethodsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppLoginMethodsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppPluginConfigsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppPluginConfigsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppPluginFilesRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppPluginFilesResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppPluginsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppPluginsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppPluginVersionsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppPluginVersionsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppPublishHistoryRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppPublishHistoryResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppTemplateDictsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppTemplateDictsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppTemplatesRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListAppTemplatesResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListIsvPaymentPluginConfigsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListIsvPaymentPluginConfigsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListMarketplaceAppPluginsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListMarketplaceAppPluginsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListMyAppPluginsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListMyAppPluginsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListMyInstalledAppPluginsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListMyInstalledAppPluginsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListPromotionActivitiesForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListPromotionActivitiesForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListPromotionOfferRecordsForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListPromotionOfferRecordsForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListRbacOrgTreeRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListRbacOrgTreeResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListRbacPermissionsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListRbacPermissionsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListRbacRoleHierarchyRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListRbacRoleHierarchyResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListRbacRolesRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ListRbacRolesResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ModifyAppInstanceSpecRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ModifyAppInstanceSpecResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ModifyMaterialDirectoryRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ModifyMaterialDirectoryResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ModifyMaterialFileRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ModifyMaterialFileResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ModifyMaterialFileStatusRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ModifyMaterialFileStatusResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ModifyMaterialFileStatusShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\MoveMaterialDirectoryRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\MoveMaterialDirectoryResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\MoveMaterialFileRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\MoveMaterialFileResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\MoveMaterialFileShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\NotifyAppNotificationForAdminRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\NotifyAppNotificationForAdminResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\OfflineAppInstanceRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\OfflineAppInstanceResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\OnlineAppInstanceRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\OnlineAppInstanceResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\OperateAppInstanceForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\OperateAppInstanceForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\OperateAppServiceForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\OperateAppServiceForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\OperateAppTemplateLikeRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\OperateAppTemplateLikeResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\OperateSupabaseForAdminRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\OperateSupabaseForAdminResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\PublishAppInstanceRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\PublishAppInstanceResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\PushResourceMeasureRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\PushResourceMeasureResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryAppDatabaseRecordsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryAppDatabaseRecordsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryAppDatabaseRecordsShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryInspirationAccountDetailsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryInspirationAccountDetailsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryInspirationBalanceForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryInspirationBalanceForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryInspirationBalanceResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryInspirationConsumeRecordsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryInspirationConsumeRecordsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryMaterialDirectoryTreeRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryMaterialDirectoryTreeResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryMaterialFileDetailRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryMaterialFileDetailResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryMaterialFileListRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryMaterialFileListResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryMaterialFileListShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryMaterialFileSummaryInfoRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryMaterialFileSummaryInfoResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryMaterialFileSummaryInfoShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryMaterialTaskDetailRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryMaterialTaskDetailResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryMaterialTaskListRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryMaterialTaskListResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryMaterialTaskListShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryRbacRolePermissionsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryRbacRolePermissionsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryRbacRoleRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryRbacRoleResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryRbacUserRolesRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QueryRbacUserRolesResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QuerySupabaseAuthConfigsForAdminRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QuerySupabaseAuthConfigsForAdminResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QuerySupabaseConfigsForAdminRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QuerySupabaseConfigsForAdminResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QuerySupabaseInstanceInfoForAdminRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\QuerySupabaseInstanceInfoForAdminResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ReconnectAppChatRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ReconnectAppChatResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RefreshAppInstanceTicketRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RefreshAppInstanceTicketResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RefundAppInstanceForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RefundAppInstanceForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RemoveAppLoginMethodRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RemoveAppLoginMethodResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RemoveRbacRoleHierarchyRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RemoveRbacRoleHierarchyResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RenewAppInstanceRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RenewAppInstanceResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RenewAppSandboxRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RenewAppSandboxResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ReportChannelPublishResultRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ReportChannelPublishResultResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ReportGenerationTargetRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\ReportGenerationTargetResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RetryChannelPublishRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RetryChannelPublishResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RevokeRbacUserRoleRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RevokeRbacUserRoleResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RewriteChannelTitleRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RewriteChannelTitleResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RollbackAppCodeSnapshotRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RollbackAppCodeSnapshotResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RollbackAppInstancePublishRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RollbackAppInstancePublishResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RollbackAppPluginVersionRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\RollbackAppPluginVersionResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SaveAppProductAtomicRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SaveAppProductAtomicResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SaveAppProductAtomicShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SaveAppRequirementRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SaveAppRequirementResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SaveAppSupabaseSecretsRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SaveAppSupabaseSecretsResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SaveChannelDraftRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SaveChannelDraftResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SaveChannelDraftShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SearchImageRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SearchImageResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SearchImageShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SetAppDomainCertificateRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SetAppDomainCertificateResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SetRbacRoleHierarchyRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SetRbacRoleHierarchyResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\StartAppInstanceLoginForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\StartAppInstanceLoginForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\StartAppInstanceLoginForPartnerShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SubmitAppSeoIndexRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SubmitAppSeoIndexResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SubmitImageGenerationTaskForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SubmitImageGenerationTaskForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SubmitMaterialTaskRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SubmitMaterialTaskResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SwitchAppConversationRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SwitchAppConversationResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SyncAppInstanceForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SyncAppInstanceForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\SyncAppInstanceForPartnerShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\TranslateChannelDraftRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\TranslateChannelDraftResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UnbindAppDomainRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UnbindAppDomainResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UninstallAppPluginRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UninstallAppPluginResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppChatMessageRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppChatMessageResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppCodeRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppCodeResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppDatabaseRecordRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppDatabaseRecordResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppDatabaseRecordShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppFileRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppFileResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppInstanceRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppInstanceResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppInstanceShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppPluginRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppPluginResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppSeoStatusRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppSeoStatusResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppSupabaseAuthConfigRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppSupabaseAuthConfigResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppSupabaseSecretRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppSupabaseSecretResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppTranslateConfigRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppTranslateConfigResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateAppTranslateConfigShrinkRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateMiniAppBindingRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateMiniAppBindingResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateRbacOrgUnitRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateRbacOrgUnitResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateRbacRoleRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UpdateRbacRoleResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UploadAppPluginVersionRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UploadAppPluginVersionResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UploadAppSiteValidationFileRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UploadAppSiteValidationFileResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UploadMaterialFileForAdminRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UploadMaterialFileForAdminResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UploadMaterialFileRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\UploadMaterialFileResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\VerifyAppInstanceLoginForPartnerRequest;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\VerifyAppInstanceLoginForPartnerResponse;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\VerifyAppInstanceLoginForPartnerShrinkRequest;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class WebsiteBuild extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'WebsiteBuild';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'cn-zhangjiakou' => 'websitebuild.aliyuncs.com',
            'ap-southeast-1' => 'websitebuild-intl.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('websitebuild', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Registers a mobile phone number logon method for a specified application instance and returns the logon method ID, masked phone number, and registration time.
     *
     * @remarks
     * Applies to cloud-native instances that support mobile phone number logon. Only the instance owner or a valid channel partner associated with the instance can call this operation. Currently, only PHONE_OTP is supported. Calling this operation only registers the phone number. The verification code is sent during the actual logon. If the same phone number is already registered, the original record is returned. Use the same ClientToken when you retry the same request.
     *
     * @param tmpReq - AddAppLoginMethodRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddAppLoginMethodResponse
     *
     * @param AddAppLoginMethodRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return AddAppLoginMethodResponse
     */
    public function addAppLoginMethodWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new AddAppLoginMethodShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->config) {
            $request->configShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->config, 'Config', 'json');
        }

        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->configShrink) {
            @$query['Config'] = $request->configShrink;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddAppLoginMethod',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddAppLoginMethodResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Registers a mobile phone number logon method for a specified application instance and returns the logon method ID, masked phone number, and registration time.
     *
     * @remarks
     * Applies to cloud-native instances that support mobile phone number logon. Only the instance owner or a valid channel partner associated with the instance can call this operation. Currently, only PHONE_OTP is supported. Calling this operation only registers the phone number. The verification code is sent during the actual logon. If the same phone number is already registered, the original record is returned. Use the same ClientToken when you retry the same request.
     *
     * @param request - AddAppLoginMethodRequest
     *
     * @returns AddAppLoginMethodResponse
     *
     * @param AddAppLoginMethodRequest $request
     *
     * @return AddAppLoginMethodResponse
     */
    public function addAppLoginMethod($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addAppLoginMethodWithOptions($request, $runtime);
    }

    /**
     * Aggregates site content.
     *
     * @param tmpReq - AggregateAppDatabaseRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AggregateAppDatabaseRecordsResponse
     *
     * @param AggregateAppDatabaseRecordsRequest $tmpReq
     * @param RuntimeOptions                     $runtime
     *
     * @return AggregateAppDatabaseRecordsResponse
     */
    public function aggregateAppDatabaseRecordsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new AggregateAppDatabaseRecordsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filters) {
            $request->filtersShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filters, 'Filters', 'json');
        }

        if (null !== $tmpReq->groupBy) {
            $request->groupByShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->groupBy, 'GroupBy', 'json');
        }

        if (null !== $tmpReq->metrics) {
            $request->metricsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->metrics, 'Metrics', 'json');
        }

        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->distinctField) {
            @$query['DistinctField'] = $request->distinctField;
        }

        if (null !== $request->includeDeleted) {
            @$query['IncludeDeleted'] = $request->includeDeleted;
        }

        if (null !== $request->limit) {
            @$query['Limit'] = $request->limit;
        }

        if (null !== $request->mode) {
            @$query['Mode'] = $request->mode;
        }

        if (null !== $request->table) {
            @$query['Table'] = $request->table;
        }

        $body = [];
        if (null !== $request->filtersShrink) {
            @$body['Filters'] = $request->filtersShrink;
        }

        if (null !== $request->groupByShrink) {
            @$body['GroupBy'] = $request->groupByShrink;
        }

        if (null !== $request->metricsShrink) {
            @$body['Metrics'] = $request->metricsShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AggregateAppDatabaseRecords',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AggregateAppDatabaseRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Aggregates site content.
     *
     * @param request - AggregateAppDatabaseRecordsRequest
     *
     * @returns AggregateAppDatabaseRecordsResponse
     *
     * @param AggregateAppDatabaseRecordsRequest $request
     *
     * @return AggregateAppDatabaseRecordsResponse
     */
    public function aggregateAppDatabaseRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->aggregateAppDatabaseRecordsWithOptions($request, $runtime);
    }

    /**
     * Performs resource allocation of a Supabase instance.
     *
     * @remarks
     * Queries the information about the Supabase instance associated with a resource.
     *
     * @param request - AllocateSupabaseForAdminRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AllocateSupabaseForAdminResponse
     *
     * @param AllocateSupabaseForAdminRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return AllocateSupabaseForAdminResponse
     */
    public function allocateSupabaseForAdminWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->env) {
            @$query['Env'] = $request->env;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AllocateSupabaseForAdmin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AllocateSupabaseForAdminResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs resource allocation of a Supabase instance.
     *
     * @remarks
     * Queries the information about the Supabase instance associated with a resource.
     *
     * @param request - AllocateSupabaseForAdminRequest
     *
     * @returns AllocateSupabaseForAdminResponse
     *
     * @param AllocateSupabaseForAdminRequest $request
     *
     * @return AllocateSupabaseForAdminResponse
     */
    public function allocateSupabaseForAdmin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->allocateSupabaseForAdminWithOptions($request, $runtime);
    }

    /**
     * Grants a role to a user.
     *
     * @remarks
     * Queries the application instance information.
     *
     * @param request - AssignRbacUserRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AssignRbacUserRoleResponse
     *
     * @param AssignRbacUserRoleRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return AssignRbacUserRoleResponse
     */
    public function assignRbacUserRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->userRoleData) {
            @$query['UserRoleData'] = $request->userRoleData;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AssignRbacUserRole',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AssignRbacUserRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants a role to a user.
     *
     * @remarks
     * Queries the application instance information.
     *
     * @param request - AssignRbacUserRoleRequest
     *
     * @returns AssignRbacUserRoleResponse
     *
     * @param AssignRbacUserRoleRequest $request
     *
     * @return AssignRbacUserRoleResponse
     */
    public function assignRbacUserRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->assignRbacUserRoleWithOptions($request, $runtime);
    }

    /**
     * Grants proxy-based O&M permissions for an application instance.
     *
     * @param request - AuthorizeAppProxyOpsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AuthorizeAppProxyOpsResponse
     *
     * @param AuthorizeAppProxyOpsRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return AuthorizeAppProxyOpsResponse
     */
    public function authorizeAppProxyOpsWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AuthorizeAppProxyOps',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AuthorizeAppProxyOpsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants proxy-based O&M permissions for an application instance.
     *
     * @param request - AuthorizeAppProxyOpsRequest
     *
     * @returns AuthorizeAppProxyOpsResponse
     *
     * @param AuthorizeAppProxyOpsRequest $request
     *
     * @return AuthorizeAppProxyOpsResponse
     */
    public function authorizeAppProxyOps($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->authorizeAppProxyOpsWithOptions($request, $runtime);
    }

    /**
     * Checks resource usage in batches.
     *
     * @remarks
     * Manages the Supabase instance information associated with the resources.
     *
     * @param request - BatchCheckResourceMeasureRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchCheckResourceMeasureResponse
     *
     * @param BatchCheckResourceMeasureRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return BatchCheckResourceMeasureResponse
     */
    public function batchCheckResourceMeasureWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->belongId) {
            @$query['BelongId'] = $request->belongId;
        }

        if (null !== $request->belongIdType) {
            @$query['BelongIdType'] = $request->belongIdType;
        }

        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->espBizId) {
            @$query['EspBizId'] = $request->espBizId;
        }

        if (null !== $request->orderComponentParams) {
            @$query['OrderComponentParams'] = $request->orderComponentParams;
        }

        if (null !== $request->resourceCheckItems) {
            @$query['ResourceCheckItems'] = $request->resourceCheckItems;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BatchCheckResourceMeasure',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchCheckResourceMeasureResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks resource usage in batches.
     *
     * @remarks
     * Manages the Supabase instance information associated with the resources.
     *
     * @param request - BatchCheckResourceMeasureRequest
     *
     * @returns BatchCheckResourceMeasureResponse
     *
     * @param BatchCheckResourceMeasureRequest $request
     *
     * @return BatchCheckResourceMeasureResponse
     */
    public function batchCheckResourceMeasure($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchCheckResourceMeasureWithOptions($request, $runtime);
    }

    /**
     * Updates site content in batches.
     *
     * @param tmpReq - BatchUpdateAppDatabaseRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchUpdateAppDatabaseRecordsResponse
     *
     * @param BatchUpdateAppDatabaseRecordsRequest $tmpReq
     * @param RuntimeOptions                       $runtime
     *
     * @return BatchUpdateAppDatabaseRecordsResponse
     */
    public function batchUpdateAppDatabaseRecordsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new BatchUpdateAppDatabaseRecordsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->expectedRevisions) {
            $request->expectedRevisionsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->expectedRevisions, 'ExpectedRevisions', 'json');
        }

        if (null !== $tmpReq->filters) {
            $request->filtersShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filters, 'Filters', 'json');
        }

        if (null !== $tmpReq->ids) {
            $request->idsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->ids, 'Ids', 'json');
        }

        if (null !== $tmpReq->patch) {
            $request->patchShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->patch, 'Patch', 'json');
        }

        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->limit) {
            @$query['Limit'] = $request->limit;
        }

        if (null !== $request->table) {
            @$query['Table'] = $request->table;
        }

        $body = [];
        if (null !== $request->expectedRevisionsShrink) {
            @$body['ExpectedRevisions'] = $request->expectedRevisionsShrink;
        }

        if (null !== $request->filtersShrink) {
            @$body['Filters'] = $request->filtersShrink;
        }

        if (null !== $request->idsShrink) {
            @$body['Ids'] = $request->idsShrink;
        }

        if (null !== $request->patchShrink) {
            @$body['Patch'] = $request->patchShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'BatchUpdateAppDatabaseRecords',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchUpdateAppDatabaseRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates site content in batches.
     *
     * @param request - BatchUpdateAppDatabaseRecordsRequest
     *
     * @returns BatchUpdateAppDatabaseRecordsResponse
     *
     * @param BatchUpdateAppDatabaseRecordsRequest $request
     *
     * @return BatchUpdateAppDatabaseRecordsResponse
     */
    public function batchUpdateAppDatabaseRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchUpdateAppDatabaseRecordsWithOptions($request, $runtime);
    }

    /**
     * Writes site content in batches.
     *
     * @param tmpReq - BatchUpsertAppDatabaseRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchUpsertAppDatabaseRecordsResponse
     *
     * @param BatchUpsertAppDatabaseRecordsRequest $tmpReq
     * @param RuntimeOptions                       $runtime
     *
     * @return BatchUpsertAppDatabaseRecordsResponse
     */
    public function batchUpsertAppDatabaseRecordsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new BatchUpsertAppDatabaseRecordsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->records) {
            $request->recordsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->records, 'Records', 'json');
        }

        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->conflictKey) {
            @$query['ConflictKey'] = $request->conflictKey;
        }

        if (null !== $request->limit) {
            @$query['Limit'] = $request->limit;
        }

        if (null !== $request->onExisting) {
            @$query['OnExisting'] = $request->onExisting;
        }

        if (null !== $request->table) {
            @$query['Table'] = $request->table;
        }

        $body = [];
        if (null !== $request->recordsShrink) {
            @$body['Records'] = $request->recordsShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'BatchUpsertAppDatabaseRecords',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchUpsertAppDatabaseRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Writes site content in batches.
     *
     * @param request - BatchUpsertAppDatabaseRecordsRequest
     *
     * @returns BatchUpsertAppDatabaseRecordsResponse
     *
     * @param BatchUpsertAppDatabaseRecordsRequest $request
     *
     * @return BatchUpsertAppDatabaseRecordsResponse
     */
    public function batchUpsertAppDatabaseRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchUpsertAppDatabaseRecordsWithOptions($request, $runtime);
    }

    /**
     * Binds a domain name to an application and automatically completes DNS resolution verification.
     *
     * @param request - BindAppDomainRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BindAppDomainResponse
     *
     * @param BindAppDomainRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return BindAppDomainResponse
     */
    public function bindAppDomainWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->deployType) {
            @$query['DeployType'] = $request->deployType;
        }

        if (null !== $request->domainName) {
            @$query['DomainName'] = $request->domainName;
        }

        if (null !== $request->domainType) {
            @$query['DomainType'] = $request->domainType;
        }

        if (null !== $request->extend) {
            @$query['Extend'] = $request->extend;
        }

        if (null !== $request->operateType) {
            @$query['OperateType'] = $request->operateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BindAppDomain',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BindAppDomainResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Binds a domain name to an application and automatically completes DNS resolution verification.
     *
     * @param request - BindAppDomainRequest
     *
     * @returns BindAppDomainResponse
     *
     * @param BindAppDomainRequest $request
     *
     * @return BindAppDomainResponse
     */
    public function bindAppDomain($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->bindAppDomainWithOptions($request, $runtime);
    }

    /**
     * Verifies a verification code.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - CheckAppVerifyCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckAppVerifyCodeResponse
     *
     * @param CheckAppVerifyCodeRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CheckAppVerifyCodeResponse
     */
    public function checkAppVerifyCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->code) {
            @$query['Code'] = $request->code;
        }

        if (null !== $request->target) {
            @$query['Target'] = $request->target;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckAppVerifyCode',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckAppVerifyCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Verifies a verification code.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - CheckAppVerifyCodeRequest
     *
     * @returns CheckAppVerifyCodeResponse
     *
     * @param CheckAppVerifyCodeRequest $request
     *
     * @return CheckAppVerifyCodeResponse
     */
    public function checkAppVerifyCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkAppVerifyCodeWithOptions($request, $runtime);
    }

    /**
     * Checks resource usage.
     *
     * @remarks
     * Queries the Supabase instance information corresponding to the resource.
     *
     * @param request - CheckResourceMeasureRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckResourceMeasureResponse
     *
     * @param CheckResourceMeasureRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return CheckResourceMeasureResponse
     */
    public function checkResourceMeasureWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->belongId) {
            @$query['BelongId'] = $request->belongId;
        }

        if (null !== $request->belongIdType) {
            @$query['BelongIdType'] = $request->belongIdType;
        }

        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->desiredTotal) {
            @$query['DesiredTotal'] = $request->desiredTotal;
        }

        if (null !== $request->espBizId) {
            @$query['EspBizId'] = $request->espBizId;
        }

        if (null !== $request->orderComponentParams) {
            @$query['OrderComponentParams'] = $request->orderComponentParams;
        }

        if (null !== $request->resourceCode) {
            @$query['ResourceCode'] = $request->resourceCode;
        }

        if (null !== $request->resourceValue) {
            @$query['ResourceValue'] = $request->resourceValue;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckResourceMeasure',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckResourceMeasureResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks resource usage.
     *
     * @remarks
     * Queries the Supabase instance information corresponding to the resource.
     *
     * @param request - CheckResourceMeasureRequest
     *
     * @returns CheckResourceMeasureResponse
     *
     * @param CheckResourceMeasureRequest $request
     *
     * @return CheckResourceMeasureResponse
     */
    public function checkResourceMeasure($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkResourceMeasureWithOptions($request, $runtime);
    }

    /**
     * Validates user resource metering.
     *
     * @remarks
     * Queries the Supabase instance information corresponding to the resource.
     *
     * @param request - CheckUserResourceMeasureRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckUserResourceMeasureResponse
     *
     * @param CheckUserResourceMeasureRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CheckUserResourceMeasureResponse
     */
    public function checkUserResourceMeasureWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->belongId) {
            @$query['BelongId'] = $request->belongId;
        }

        if (null !== $request->belongIdType) {
            @$query['BelongIdType'] = $request->belongIdType;
        }

        if (null !== $request->bizType) {
            @$query['BizType'] = $request->bizType;
        }

        if (null !== $request->desiredTotal) {
            @$query['DesiredTotal'] = $request->desiredTotal;
        }

        if (null !== $request->espBizId) {
            @$query['EspBizId'] = $request->espBizId;
        }

        if (null !== $request->orderComponentParams) {
            @$query['OrderComponentParams'] = $request->orderComponentParams;
        }

        if (null !== $request->resourceCode) {
            @$query['ResourceCode'] = $request->resourceCode;
        }

        if (null !== $request->resourceValue) {
            @$query['ResourceValue'] = $request->resourceValue;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckUserResourceMeasure',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckUserResourceMeasureResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Validates user resource metering.
     *
     * @remarks
     * Queries the Supabase instance information corresponding to the resource.
     *
     * @param request - CheckUserResourceMeasureRequest
     *
     * @returns CheckUserResourceMeasureResponse
     *
     * @param CheckUserResourceMeasureRequest $request
     *
     * @return CheckUserResourceMeasureResponse
     */
    public function checkUserResourceMeasure($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkUserResourceMeasureWithOptions($request, $runtime);
    }

    /**
     * Converts a trial instance to a paid instance.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - ConfirmAppInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConfirmAppInstanceResponse
     *
     * @param ConfirmAppInstanceRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ConfirmAppInstanceResponse
     */
    public function confirmAppInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationType) {
            @$query['ApplicationType'] = $request->applicationType;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->deployArea) {
            @$query['DeployArea'] = $request->deployArea;
        }

        if (null !== $request->duration) {
            @$query['Duration'] = $request->duration;
        }

        if (null !== $request->extend) {
            @$query['Extend'] = $request->extend;
        }

        if (null !== $request->paymentType) {
            @$query['PaymentType'] = $request->paymentType;
        }

        if (null !== $request->pricingCycle) {
            @$query['PricingCycle'] = $request->pricingCycle;
        }

        if (null !== $request->quantity) {
            @$query['Quantity'] = $request->quantity;
        }

        if (null !== $request->siteVersion) {
            @$query['SiteVersion'] = $request->siteVersion;
        }

        if (null !== $request->trialBizId) {
            @$query['TrialBizId'] = $request->trialBizId;
        }

        if (null !== $request->version) {
            @$query['Version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ConfirmAppInstance',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ConfirmAppInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Converts a trial instance to a paid instance.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - ConfirmAppInstanceRequest
     *
     * @returns ConfirmAppInstanceResponse
     *
     * @param ConfirmAppInstanceRequest $request
     *
     * @return ConfirmAppInstanceResponse
     */
    public function confirmAppInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->confirmAppInstanceWithOptions($request, $runtime);
    }

    /**
     * Copies the plug-in configuration.
     *
     * @remarks
     * Retrieves the code generation plug-in configuration information.
     *
     * @param request - CopyAppPluginConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CopyAppPluginConfigResponse
     *
     * @param CopyAppPluginConfigRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return CopyAppPluginConfigResponse
     */
    public function copyAppPluginConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->sourceBizId) {
            @$query['SourceBizId'] = $request->sourceBizId;
        }

        if (null !== $request->targetBizId) {
            @$query['TargetBizId'] = $request->targetBizId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CopyAppPluginConfig',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CopyAppPluginConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Copies the plug-in configuration.
     *
     * @remarks
     * Retrieves the code generation plug-in configuration information.
     *
     * @param request - CopyAppPluginConfigRequest
     *
     * @returns CopyAppPluginConfigResponse
     *
     * @param CopyAppPluginConfigRequest $request
     *
     * @return CopyAppPluginConfigResponse
     */
    public function copyAppPluginConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->copyAppPluginConfigWithOptions($request, $runtime);
    }

    /**
     * Asynchronously initiates a conversation with an AI agent.
     *
     * @remarks
     * The Wanxiaozhi 2.0 AI conversation.
     *
     * @param request - CreateAIStaffChatRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAIStaffChatResponse
     *
     * @param CreateAIStaffChatRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateAIStaffChatResponse
     */
    public function createAIStaffChatWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->bizId) {
            @$body['BizId'] = $request->bizId;
        }

        if (null !== $request->chatId) {
            @$body['ChatId'] = $request->chatId;
        }

        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->messages) {
            @$body['Messages'] = $request->messages;
        }

        $bodyFlat = [];
        if (null !== $request->metaData) {
            @$bodyFlat['MetaData'] = $request->metaData;
        }

        $body = Dara::merge([
        ], $body, Utils::query($bodyFlat));
        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAIStaffChat',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAIStaffChatResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Asynchronously initiates a conversation with an AI agent.
     *
     * @remarks
     * The Wanxiaozhi 2.0 AI conversation.
     *
     * @param request - CreateAIStaffChatRequest
     *
     * @returns CreateAIStaffChatResponse
     *
     * @param CreateAIStaffChatRequest $request
     *
     * @return CreateAIStaffChatResponse
     */
    public function createAIStaffChat($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAIStaffChatWithOptions($request, $runtime);
    }

    /**
     * Creates an AI agent session.
     *
     * @remarks
     * Creates an AI session in Wanxiaozhi 2.0.
     *
     * @param request - CreateAIStaffConversationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAIStaffConversationResponse
     *
     * @param CreateAIStaffConversationRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateAIStaffConversationResponse
     */
    public function createAIStaffConversationWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->knowledgeBaseId) {
            @$body['KnowledgeBaseId'] = $request->knowledgeBaseId;
        }

        if (null !== $request->text) {
            @$body['Text'] = $request->text;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAIStaffConversation',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAIStaffConversationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an AI agent session.
     *
     * @remarks
     * Creates an AI session in Wanxiaozhi 2.0.
     *
     * @param request - CreateAIStaffConversationRequest
     *
     * @returns CreateAIStaffConversationResponse
     *
     * @param CreateAIStaffConversationRequest $request
     *
     * @return CreateAIStaffConversationResponse
     */
    public function createAIStaffConversation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAIStaffConversationWithOptions($request, $runtime);
    }

    /**
     * Creates an application assistant agent.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - CreateAppAssistantAgentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAppAssistantAgentResponse
     *
     * @param CreateAppAssistantAgentRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateAppAssistantAgentResponse
     */
    public function createAppAssistantAgentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentName) {
            @$query['AgentName'] = $request->agentName;
        }

        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->platformType) {
            @$query['PlatformType'] = $request->platformType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAppAssistantAgent',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAppAssistantAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an application assistant agent.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - CreateAppAssistantAgentRequest
     *
     * @returns CreateAppAssistantAgentResponse
     *
     * @param CreateAppAssistantAgentRequest $request
     *
     * @return CreateAppAssistantAgentResponse
     */
    public function createAppAssistantAgent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAppAssistantAgentWithOptions($request, $runtime);
    }

    /**
     * Generates the single sign-on URL for the application assistant agent.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - CreateAppAssistantAgentSsoLoginRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAppAssistantAgentSsoLoginResponse
     *
     * @param CreateAppAssistantAgentSsoLoginRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return CreateAppAssistantAgentSsoLoginResponse
     */
    public function createAppAssistantAgentSsoLoginWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->platformType) {
            @$query['PlatformType'] = $request->platformType;
        }

        if (null !== $request->targetUrl) {
            @$query['TargetUrl'] = $request->targetUrl;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAppAssistantAgentSsoLogin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAppAssistantAgentSsoLoginResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Generates the single sign-on URL for the application assistant agent.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - CreateAppAssistantAgentSsoLoginRequest
     *
     * @returns CreateAppAssistantAgentSsoLoginResponse
     *
     * @param CreateAppAssistantAgentSsoLoginRequest $request
     *
     * @return CreateAppAssistantAgentSsoLoginResponse
     */
    public function createAppAssistantAgentSsoLogin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAppAssistantAgentSsoLoginWithOptions($request, $runtime);
    }

    /**
     * Initiates an AI conversation with WanXiaoZhi.
     *
     * @param request - CreateAppChatRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAppChatResponse
     *
     * @param CreateAppChatRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return CreateAppChatResponse
     */
    public function createAppChatWithSSE($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->botId) {
            @$body['BotId'] = $request->botId;
        }

        if (null !== $request->chatId) {
            @$body['ChatId'] = $request->chatId;
        }

        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->messages) {
            @$body['Messages'] = $request->messages;
        }

        if (null !== $request->metaData) {
            @$body['MetaData'] = $request->metaData;
        }

        if (null !== $request->siteId) {
            @$body['SiteId'] = $request->siteId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAppChat',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'string',
        ]);
        $sseResp = $this->callSSEApi($params, $req, $runtime);

        foreach ($sseResp as $resp) {
            if (null !== $resp->event && null !== $resp->event->data) {
                $data = $resp->event->data;

                yield CreateAppChatResponse::fromMap([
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
     * Initiates an AI conversation with WanXiaoZhi.
     *
     * @param request - CreateAppChatRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAppChatResponse
     *
     * @param CreateAppChatRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return CreateAppChatResponse
     */
    public function createAppChatWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->botId) {
            @$body['BotId'] = $request->botId;
        }

        if (null !== $request->chatId) {
            @$body['ChatId'] = $request->chatId;
        }

        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->messages) {
            @$body['Messages'] = $request->messages;
        }

        if (null !== $request->metaData) {
            @$body['MetaData'] = $request->metaData;
        }

        if (null !== $request->siteId) {
            @$body['SiteId'] = $request->siteId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAppChat',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'string',
        ]);

        return CreateAppChatResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initiates an AI conversation with WanXiaoZhi.
     *
     * @param request - CreateAppChatRequest
     *
     * @returns CreateAppChatResponse
     *
     * @param CreateAppChatRequest $request
     *
     * @return CreateAppChatResponse
     */
    public function createAppChat($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAppChatWithOptions($request, $runtime);
    }

    /**
     * Creates a site content record.
     *
     * @param tmpReq - CreateAppDatabaseRecordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAppDatabaseRecordResponse
     *
     * @param CreateAppDatabaseRecordRequest $tmpReq
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateAppDatabaseRecordResponse
     */
    public function createAppDatabaseRecordWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateAppDatabaseRecordShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->record) {
            $request->recordShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->record, 'Record', 'json');
        }

        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->table) {
            @$query['Table'] = $request->table;
        }

        $body = [];
        if (null !== $request->recordShrink) {
            @$body['Record'] = $request->recordShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAppDatabaseRecord',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAppDatabaseRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a site content record.
     *
     * @param request - CreateAppDatabaseRecordRequest
     *
     * @returns CreateAppDatabaseRecordResponse
     *
     * @param CreateAppDatabaseRecordRequest $request
     *
     * @return CreateAppDatabaseRecordResponse
     */
    public function createAppDatabaseRecord($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAppDatabaseRecordWithOptions($request, $runtime);
    }

    /**
     * Creates a website builder application instance.
     *
     * @param tmpReq - CreateAppInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAppInstanceResponse
     *
     * @param CreateAppInstanceRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return CreateAppInstanceResponse
     */
    public function createAppInstanceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateAppInstanceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'Tags', 'json');
        }

        $query = [];
        if (null !== $request->applicationType) {
            @$query['ApplicationType'] = $request->applicationType;
        }

        if (null !== $request->autoRenew) {
            @$query['AutoRenew'] = $request->autoRenew;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->createAction) {
            @$query['CreateAction'] = $request->createAction;
        }

        if (null !== $request->deployArea) {
            @$query['DeployArea'] = $request->deployArea;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->duration) {
            @$query['Duration'] = $request->duration;
        }

        if (null !== $request->extend) {
            @$query['Extend'] = $request->extend;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->paymentType) {
            @$query['PaymentType'] = $request->paymentType;
        }

        if (null !== $request->pricingCycle) {
            @$query['PricingCycle'] = $request->pricingCycle;
        }

        if (null !== $request->quantity) {
            @$query['Quantity'] = $request->quantity;
        }

        if (null !== $request->siteVersion) {
            @$query['SiteVersion'] = $request->siteVersion;
        }

        if (null !== $request->version) {
            @$query['Version'] = $request->version;
        }

        $body = [];
        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tagsShrink) {
            @$body['Tags'] = $request->tagsShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAppInstance',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAppInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a website builder application instance.
     *
     * @param request - CreateAppInstanceRequest
     *
     * @returns CreateAppInstanceResponse
     *
     * @param CreateAppInstanceRequest $request
     *
     * @return CreateAppInstanceResponse
     */
    public function createAppInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAppInstanceWithOptions($request, $runtime);
    }

    /**
     * Creates a logon-free ticket.
     *
     * @param request - CreateAppInstanceTicketRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAppInstanceTicketResponse
     *
     * @param CreateAppInstanceTicketRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateAppInstanceTicketResponse
     */
    public function createAppInstanceTicketWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->clientId) {
            @$query['ClientId'] = $request->clientId;
        }

        if (null !== $request->role) {
            @$query['Role'] = $request->role;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAppInstanceTicket',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAppInstanceTicketResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a logon-free ticket.
     *
     * @param request - CreateAppInstanceTicketRequest
     *
     * @returns CreateAppInstanceTicketResponse
     *
     * @param CreateAppInstanceTicketRequest $request
     *
     * @return CreateAppInstanceTicketResponse
     */
    public function createAppInstanceTicket($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAppInstanceTicketWithOptions($request, $runtime);
    }

    /**
     * Creates an LLM gateway API key for an application instance.
     *
     * @remarks
     * Retrieves the code generation plugin configuration information.
     *
     * @param request - CreateAppLlmApiKeyForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAppLlmApiKeyForPartnerResponse
     *
     * @param CreateAppLlmApiKeyForPartnerRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return CreateAppLlmApiKeyForPartnerResponse
     */
    public function createAppLlmApiKeyForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->bizId) {
            @$body['BizId'] = $request->bizId;
        }

        if (null !== $request->clientToken) {
            @$body['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->ipWhiteList) {
            @$body['IpWhiteList'] = $request->ipWhiteList;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAppLlmApiKeyForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAppLlmApiKeyForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an LLM gateway API key for an application instance.
     *
     * @remarks
     * Retrieves the code generation plugin configuration information.
     *
     * @param request - CreateAppLlmApiKeyForPartnerRequest
     *
     * @returns CreateAppLlmApiKeyForPartnerResponse
     *
     * @param CreateAppLlmApiKeyForPartnerRequest $request
     *
     * @return CreateAppLlmApiKeyForPartnerResponse
     */
    public function createAppLlmApiKeyForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAppLlmApiKeyForPartnerWithOptions($request, $runtime);
    }

    /**
     * Creates a message notification scenario.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - CreateAppNotificationSceneRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAppNotificationSceneResponse
     *
     * @param CreateAppNotificationSceneRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return CreateAppNotificationSceneResponse
     */
    public function createAppNotificationSceneWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->butlerChannelTypesJson) {
            @$query['ButlerChannelTypesJson'] = $request->butlerChannelTypesJson;
        }

        if (null !== $request->butlerFieldsJson) {
            @$query['ButlerFieldsJson'] = $request->butlerFieldsJson;
        }

        if (null !== $request->channelsJson) {
            @$query['ChannelsJson'] = $request->channelsJson;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->emailFieldsJson) {
            @$query['EmailFieldsJson'] = $request->emailFieldsJson;
        }

        if (null !== $request->emailLimitJson) {
            @$query['EmailLimitJson'] = $request->emailLimitJson;
        }

        if (null !== $request->emailRecipientIdsJson) {
            @$query['EmailRecipientIdsJson'] = $request->emailRecipientIdsJson;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->phoneRecipientIdsJson) {
            @$query['PhoneRecipientIdsJson'] = $request->phoneRecipientIdsJson;
        }

        if (null !== $request->smsFieldsJson) {
            @$query['SmsFieldsJson'] = $request->smsFieldsJson;
        }

        if (null !== $request->smsLimitJson) {
            @$query['SmsLimitJson'] = $request->smsLimitJson;
        }

        if (null !== $request->tableName) {
            @$query['TableName'] = $request->tableName;
        }

        if (null !== $request->triggerEventsJson) {
            @$query['TriggerEventsJson'] = $request->triggerEventsJson;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAppNotificationScene',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAppNotificationSceneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a message notification scenario.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - CreateAppNotificationSceneRequest
     *
     * @returns CreateAppNotificationSceneResponse
     *
     * @param CreateAppNotificationSceneRequest $request
     *
     * @return CreateAppNotificationSceneResponse
     */
    public function createAppNotificationScene($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAppNotificationSceneWithOptions($request, $runtime);
    }

    /**
     * Creates an application plug-in.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - CreateAppPluginRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAppPluginResponse
     *
     * @param CreateAppPluginRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return CreateAppPluginResponse
     */
    public function createAppPluginWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->downloadUrl) {
            @$query['DownloadUrl'] = $request->downloadUrl;
        }

        if (null !== $request->extend) {
            @$query['Extend'] = $request->extend;
        }

        if (null !== $request->icon) {
            @$query['Icon'] = $request->icon;
        }

        if (null !== $request->ossKey) {
            @$query['OssKey'] = $request->ossKey;
        }

        if (null !== $request->pluginId) {
            @$query['PluginId'] = $request->pluginId;
        }

        if (null !== $request->pluginName) {
            @$query['PluginName'] = $request->pluginName;
        }

        if (null !== $request->pluginVersion) {
            @$query['PluginVersion'] = $request->pluginVersion;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        if (null !== $request->visibility) {
            @$query['Visibility'] = $request->visibility;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAppPlugin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAppPluginResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an application plug-in.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - CreateAppPluginRequest
     *
     * @returns CreateAppPluginResponse
     *
     * @param CreateAppPluginRequest $request
     *
     * @return CreateAppPluginResponse
     */
    public function createAppPlugin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAppPluginWithOptions($request, $runtime);
    }

    /**
     * Enables the Wanxiaozhi inspiration value service.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - CreateAppTokenServiceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAppTokenServiceResponse
     *
     * @param CreateAppTokenServiceRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return CreateAppTokenServiceResponse
     */
    public function createAppTokenServiceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->createAction) {
            @$query['CreateAction'] = $request->createAction;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateAppTokenService',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateAppTokenServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the Wanxiaozhi inspiration value service.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - CreateAppTokenServiceRequest
     *
     * @returns CreateAppTokenServiceResponse
     *
     * @param CreateAppTokenServiceRequest $request
     *
     * @return CreateAppTokenServiceResponse
     */
    public function createAppTokenService($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createAppTokenServiceWithOptions($request, $runtime);
    }

    /**
     * Requests a short-term password-free login link to the workbench for the designer currently assigned to the original design service order on behalf of the partner.
     *
     * @param request - CreateDesignLoginTicketForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDesignLoginTicketForPartnerResponse
     *
     * @param CreateDesignLoginTicketForPartnerRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return CreateDesignLoginTicketForPartnerResponse
     */
    public function createDesignLoginTicketForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->deliveryFlowId) {
            @$query['DeliveryFlowId'] = $request->deliveryFlowId;
        }

        if (null !== $request->designerId) {
            @$query['DesignerId'] = $request->designerId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->serviceBizId) {
            @$query['ServiceBizId'] = $request->serviceBizId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDesignLoginTicketForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDesignLoginTicketForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Requests a short-term password-free login link to the workbench for the designer currently assigned to the original design service order on behalf of the partner.
     *
     * @param request - CreateDesignLoginTicketForPartnerRequest
     *
     * @returns CreateDesignLoginTicketForPartnerResponse
     *
     * @param CreateDesignLoginTicketForPartnerRequest $request
     *
     * @return CreateDesignLoginTicketForPartnerResponse
     */
    public function createDesignLoginTicketForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDesignLoginTicketForPartnerWithOptions($request, $runtime);
    }

    /**
     * Generates channel drafts for distribution.
     *
     * @remarks
     * Generates channel drafts for distribution.
     *
     * @param tmpReq - CreateDistributionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDistributionResponse
     *
     * @param CreateDistributionRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return CreateDistributionResponse
     */
    public function createDistributionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateDistributionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->channels) {
            $request->channelsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->channels, 'Channels', 'json');
        }

        $query = [];
        if (null !== $request->articleId) {
            @$query['ArticleId'] = $request->articleId;
        }

        if (null !== $request->channelsShrink) {
            @$query['Channels'] = $request->channelsShrink;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->expectedWebsiteDraftVersion) {
            @$query['ExpectedWebsiteDraftVersion'] = $request->expectedWebsiteDraftVersion;
        }

        if (null !== $request->takeOverWebsite) {
            @$query['TakeOverWebsite'] = $request->takeOverWebsite;
        }

        if (null !== $request->websiteId) {
            @$query['WebsiteId'] = $request->websiteId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDistribution',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDistributionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Generates channel drafts for distribution.
     *
     * @remarks
     * Generates channel drafts for distribution.
     *
     * @param request - CreateDistributionRequest
     *
     * @returns CreateDistributionResponse
     *
     * @param CreateDistributionRequest $request
     *
     * @return CreateDistributionResponse
     */
    public function createDistribution($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDistributionWithOptions($request, $runtime);
    }

    /**
     * Creates a resource plan.
     *
     * @param request - CreateInspirationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateInspirationResponse
     *
     * @param CreateInspirationRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateInspirationResponse
     */
    public function createInspirationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->amountspec) {
            @$query['Amountspec'] = $request->amountspec;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->duration) {
            @$query['Duration'] = $request->duration;
        }

        if (null !== $request->extend) {
            @$query['Extend'] = $request->extend;
        }

        if (null !== $request->paymentType) {
            @$query['PaymentType'] = $request->paymentType;
        }

        if (null !== $request->pricingCycle) {
            @$query['PricingCycle'] = $request->pricingCycle;
        }

        if (null !== $request->quantity) {
            @$query['Quantity'] = $request->quantity;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateInspiration',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateInspirationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a resource plan.
     *
     * @param request - CreateInspirationRequest
     *
     * @returns CreateInspirationResponse
     *
     * @param CreateInspirationRequest $request
     *
     * @return CreateInspirationResponse
     */
    public function createInspiration($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createInspirationWithOptions($request, $runtime);
    }

    /**
     * Submits a logo generation task.
     *
     * @param request - CreateLogoTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLogoTaskResponse
     *
     * @param CreateLogoTaskRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreateLogoTaskResponse
     */
    public function createLogoTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->logoVersion) {
            @$query['LogoVersion'] = $request->logoVersion;
        }

        if (null !== $request->negativePrompt) {
            @$query['NegativePrompt'] = $request->negativePrompt;
        }

        if (null !== $request->parameters) {
            @$query['Parameters'] = $request->parameters;
        }

        if (null !== $request->prompt) {
            @$query['Prompt'] = $request->prompt;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateLogoTask',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateLogoTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a logo generation task.
     *
     * @param request - CreateLogoTaskRequest
     *
     * @returns CreateLogoTaskResponse
     *
     * @param CreateLogoTaskRequest $request
     *
     * @return CreateLogoTaskResponse
     */
    public function createLogoTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createLogoTaskWithOptions($request, $runtime);
    }

    /**
     * Creates a subfolder under a parent folder.
     *
     * @param request - CreateMaterialDirectoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMaterialDirectoryResponse
     *
     * @param CreateMaterialDirectoryRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateMaterialDirectoryResponse
     */
    public function createMaterialDirectoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->parentDirectoryId) {
            @$query['ParentDirectoryId'] = $request->parentDirectoryId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateMaterialDirectory',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateMaterialDirectoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a subfolder under a parent folder.
     *
     * @param request - CreateMaterialDirectoryRequest
     *
     * @returns CreateMaterialDirectoryResponse
     *
     * @param CreateMaterialDirectoryRequest $request
     *
     * @return CreateMaterialDirectoryResponse
     */
    public function createMaterialDirectory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createMaterialDirectoryWithOptions($request, $runtime);
    }

    /**
     * Creates an organizational unit.
     *
     * @remarks
     * The Wanxiaozhi 2.0 AI conversation.
     *
     * @param request - CreateRbacOrgUnitRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRbacOrgUnitResponse
     *
     * @param CreateRbacOrgUnitRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateRbacOrgUnitResponse
     */
    public function createRbacOrgUnitWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->orgUnitData) {
            @$query['OrgUnitData'] = $request->orgUnitData;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateRbacOrgUnit',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateRbacOrgUnitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an organizational unit.
     *
     * @remarks
     * The Wanxiaozhi 2.0 AI conversation.
     *
     * @param request - CreateRbacOrgUnitRequest
     *
     * @returns CreateRbacOrgUnitResponse
     *
     * @param CreateRbacOrgUnitRequest $request
     *
     * @return CreateRbacOrgUnitResponse
     */
    public function createRbacOrgUnit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createRbacOrgUnitWithOptions($request, $runtime);
    }

    /**
     * Creates RBAC permissions.
     *
     * @remarks
     * Creates an AI session in Wanxiaozhi 2.0.
     *
     * @param request - CreateRbacPermissionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRbacPermissionResponse
     *
     * @param CreateRbacPermissionRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return CreateRbacPermissionResponse
     */
    public function createRbacPermissionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->permissionData) {
            @$query['PermissionData'] = $request->permissionData;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateRbacPermission',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateRbacPermissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates RBAC permissions.
     *
     * @remarks
     * Creates an AI session in Wanxiaozhi 2.0.
     *
     * @param request - CreateRbacPermissionRequest
     *
     * @returns CreateRbacPermissionResponse
     *
     * @param CreateRbacPermissionRequest $request
     *
     * @return CreateRbacPermissionResponse
     */
    public function createRbacPermission($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createRbacPermissionWithOptions($request, $runtime);
    }

    /**
     * Creates an RBAC role.
     *
     * @remarks
     * Wanxiaozhi 2.0 AI conversation.
     *
     * @param request - CreateRbacRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRbacRoleResponse
     *
     * @param CreateRbacRoleRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreateRbacRoleResponse
     */
    public function createRbacRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->roleData) {
            @$query['RoleData'] = $request->roleData;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateRbacRole',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateRbacRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an RBAC role.
     *
     * @remarks
     * Wanxiaozhi 2.0 AI conversation.
     *
     * @param request - CreateRbacRoleRequest
     *
     * @returns CreateRbacRoleResponse
     *
     * @param CreateRbacRoleRequest $request
     *
     * @return CreateRbacRoleResponse
     */
    public function createRbacRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createRbacRoleWithOptions($request, $runtime);
    }

    /**
     * Soft deletes site content records.
     *
     * @param request - DeleteAppDatabaseRecordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAppDatabaseRecordResponse
     *
     * @param DeleteAppDatabaseRecordRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteAppDatabaseRecordResponse
     */
    public function deleteAppDatabaseRecordWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->checkReferences) {
            @$query['CheckReferences'] = $request->checkReferences;
        }

        if (null !== $request->expectedRevision) {
            @$query['ExpectedRevision'] = $request->expectedRevision;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->table) {
            @$query['Table'] = $request->table;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAppDatabaseRecord',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAppDatabaseRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Soft deletes site content records.
     *
     * @param request - DeleteAppDatabaseRecordRequest
     *
     * @returns DeleteAppDatabaseRecordResponse
     *
     * @param DeleteAppDatabaseRecordRequest $request
     *
     * @return DeleteAppDatabaseRecordResponse
     */
    public function deleteAppDatabaseRecord($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAppDatabaseRecordWithOptions($request, $runtime);
    }

    /**
     * Deletes the SSL certificate bound to a website.
     *
     * @param request - DeleteAppDomainCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAppDomainCertificateResponse
     *
     * @param DeleteAppDomainCertificateRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DeleteAppDomainCertificateResponse
     */
    public function deleteAppDomainCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->domainName) {
            @$query['DomainName'] = $request->domainName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAppDomainCertificate',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAppDomainCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the SSL certificate bound to a website.
     *
     * @param request - DeleteAppDomainCertificateRequest
     *
     * @returns DeleteAppDomainCertificateResponse
     *
     * @param DeleteAppDomainCertificateRequest $request
     *
     * @return DeleteAppDomainCertificateResponse
     */
    public function deleteAppDomainCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAppDomainCertificateWithOptions($request, $runtime);
    }

    /**
     * Deletes the HTTP 301 status code record attached to a website.
     *
     * @param request - DeleteAppDomainRedirectRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAppDomainRedirectResponse
     *
     * @param DeleteAppDomainRedirectRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteAppDomainRedirectResponse
     */
    public function deleteAppDomainRedirectWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->domainName) {
            @$query['DomainName'] = $request->domainName;
        }

        if (null !== $request->recordId) {
            @$query['RecordId'] = $request->recordId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAppDomainRedirect',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAppDomainRedirectResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the HTTP 301 status code record attached to a website.
     *
     * @param request - DeleteAppDomainRedirectRequest
     *
     * @returns DeleteAppDomainRedirectResponse
     *
     * @param DeleteAppDomainRedirectRequest $request
     *
     * @return DeleteAppDomainRedirectResponse
     */
    public function deleteAppDomainRedirect($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAppDomainRedirectWithOptions($request, $runtime);
    }

    /**
     * Deletes a file.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - DeleteAppFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAppFileResponse
     *
     * @param DeleteAppFileRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteAppFileResponse
     */
    public function deleteAppFileWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->filePath) {
            @$body['FilePath'] = $request->filePath;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteAppFile',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAppFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a file.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - DeleteAppFileRequest
     *
     * @returns DeleteAppFileResponse
     *
     * @param DeleteAppFileRequest $request
     *
     * @return DeleteAppFileResponse
     */
    public function deleteAppFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAppFileWithOptions($request, $runtime);
    }

    /**
     * Deletes a file.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - DeleteAppInstanceFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAppInstanceFileResponse
     *
     * @param DeleteAppInstanceFileRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteAppInstanceFileResponse
     */
    public function deleteAppInstanceFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->conversationId) {
            @$query['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->filePath) {
            @$query['FilePath'] = $request->filePath;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAppInstanceFile',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAppInstanceFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a file.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - DeleteAppInstanceFileRequest
     *
     * @returns DeleteAppInstanceFileResponse
     *
     * @param DeleteAppInstanceFileRequest $request
     *
     * @return DeleteAppInstanceFileResponse
     */
    public function deleteAppInstanceFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAppInstanceFileWithOptions($request, $runtime);
    }

    /**
     * Deletes a message notification scenario.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - DeleteAppNotificationSceneRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAppNotificationSceneResponse
     *
     * @param DeleteAppNotificationSceneRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DeleteAppNotificationSceneResponse
     */
    public function deleteAppNotificationSceneWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->sceneId) {
            @$query['SceneId'] = $request->sceneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAppNotificationScene',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAppNotificationSceneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a message notification scenario.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - DeleteAppNotificationSceneRequest
     *
     * @returns DeleteAppNotificationSceneResponse
     *
     * @param DeleteAppNotificationSceneRequest $request
     *
     * @return DeleteAppNotificationSceneResponse
     */
    public function deleteAppNotificationScene($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAppNotificationSceneWithOptions($request, $runtime);
    }

    /**
     * Deletes an application plugin.
     *
     * @param request - DeleteAppPluginRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAppPluginResponse
     *
     * @param DeleteAppPluginRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteAppPluginResponse
     */
    public function deleteAppPluginWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pluginId) {
            @$query['PluginId'] = $request->pluginId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAppPlugin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAppPluginResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an application plugin.
     *
     * @param request - DeleteAppPluginRequest
     *
     * @returns DeleteAppPluginResponse
     *
     * @param DeleteAppPluginRequest $request
     *
     * @return DeleteAppPluginResponse
     */
    public function deleteAppPlugin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAppPluginWithOptions($request, $runtime);
    }

    /**
     * Deletes a scenario recipient.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - DeleteAppSceneRecipientRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAppSceneRecipientResponse
     *
     * @param DeleteAppSceneRecipientRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteAppSceneRecipientResponse
     */
    public function deleteAppSceneRecipientWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->recipientId) {
            @$query['RecipientId'] = $request->recipientId;
        }

        if (null !== $request->sceneId) {
            @$query['SceneId'] = $request->sceneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAppSceneRecipient',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAppSceneRecipientResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a scenario recipient.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - DeleteAppSceneRecipientRequest
     *
     * @returns DeleteAppSceneRecipientResponse
     *
     * @param DeleteAppSceneRecipientRequest $request
     *
     * @return DeleteAppSceneRecipientResponse
     */
    public function deleteAppSceneRecipient($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAppSceneRecipientWithOptions($request, $runtime);
    }

    /**
     * Deletes a Supabase key.
     *
     * @remarks
     * The Supabase instance information corresponding to the operated resource.
     *
     * @param request - DeleteAppSupabaseSecretsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAppSupabaseSecretsResponse
     *
     * @param DeleteAppSupabaseSecretsRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteAppSupabaseSecretsResponse
     */
    public function deleteAppSupabaseSecretsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->keysJson) {
            @$query['KeysJson'] = $request->keysJson;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAppSupabaseSecrets',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAppSupabaseSecretsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Supabase key.
     *
     * @remarks
     * The Supabase instance information corresponding to the operated resource.
     *
     * @param request - DeleteAppSupabaseSecretsRequest
     *
     * @returns DeleteAppSupabaseSecretsResponse
     *
     * @param DeleteAppSupabaseSecretsRequest $request
     *
     * @return DeleteAppSupabaseSecretsResponse
     */
    public function deleteAppSupabaseSecrets($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAppSupabaseSecretsWithOptions($request, $runtime);
    }

    /**
     * Deletes an asset folder.
     *
     * @param request - DeleteMaterialDirectoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMaterialDirectoryResponse
     *
     * @param DeleteMaterialDirectoryRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteMaterialDirectoryResponse
     */
    public function deleteMaterialDirectoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMaterialDirectory',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMaterialDirectoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an asset folder.
     *
     * @param request - DeleteMaterialDirectoryRequest
     *
     * @returns DeleteMaterialDirectoryResponse
     *
     * @param DeleteMaterialDirectoryRequest $request
     *
     * @return DeleteMaterialDirectoryResponse
     */
    public function deleteMaterialDirectory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMaterialDirectoryWithOptions($request, $runtime);
    }

    /**
     * Deletes a material generation task.
     *
     * @param tmpReq - DeleteMaterialTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMaterialTaskResponse
     *
     * @param DeleteMaterialTaskRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteMaterialTaskResponse
     */
    public function deleteMaterialTaskWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteMaterialTaskShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->taskIds) {
            $request->taskIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->taskIds, 'TaskIds', 'json');
        }

        $query = [];
        if (null !== $request->taskIdsShrink) {
            @$query['TaskIds'] = $request->taskIdsShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMaterialTask',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMaterialTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a material generation task.
     *
     * @param request - DeleteMaterialTaskRequest
     *
     * @returns DeleteMaterialTaskResponse
     *
     * @param DeleteMaterialTaskRequest $request
     *
     * @return DeleteMaterialTaskResponse
     */
    public function deleteMaterialTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMaterialTaskWithOptions($request, $runtime);
    }

    /**
     * Deletes an organizational unit.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - DeleteRbacOrgUnitRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteRbacOrgUnitResponse
     *
     * @param DeleteRbacOrgUnitRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteRbacOrgUnitResponse
     */
    public function deleteRbacOrgUnitWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->orgUnitId) {
            @$query['OrgUnitId'] = $request->orgUnitId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteRbacOrgUnit',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteRbacOrgUnitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an organizational unit.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - DeleteRbacOrgUnitRequest
     *
     * @returns DeleteRbacOrgUnitResponse
     *
     * @param DeleteRbacOrgUnitRequest $request
     *
     * @return DeleteRbacOrgUnitResponse
     */
    public function deleteRbacOrgUnit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteRbacOrgUnitWithOptions($request, $runtime);
    }

    /**
     * Deletes RBAC permissions.
     *
     * @remarks
     * Creates an AI session for Wanxiaozhi 2.0.
     *
     * @param request - DeleteRbacPermissionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteRbacPermissionResponse
     *
     * @param DeleteRbacPermissionRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteRbacPermissionResponse
     */
    public function deleteRbacPermissionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->permissionId) {
            @$query['PermissionId'] = $request->permissionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteRbacPermission',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteRbacPermissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes RBAC permissions.
     *
     * @remarks
     * Creates an AI session for Wanxiaozhi 2.0.
     *
     * @param request - DeleteRbacPermissionRequest
     *
     * @returns DeleteRbacPermissionResponse
     *
     * @param DeleteRbacPermissionRequest $request
     *
     * @return DeleteRbacPermissionResponse
     */
    public function deleteRbacPermission($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteRbacPermissionWithOptions($request, $runtime);
    }

    /**
     * Deletes an RBAC role.
     *
     * @remarks
     * Queries the information of an application instance.
     *
     * @param request - DeleteRbacRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteRbacRoleResponse
     *
     * @param DeleteRbacRoleRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteRbacRoleResponse
     */
    public function deleteRbacRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->roleId) {
            @$query['RoleId'] = $request->roleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteRbacRole',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteRbacRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an RBAC role.
     *
     * @remarks
     * Queries the information of an application instance.
     *
     * @param request - DeleteRbacRoleRequest
     *
     * @returns DeleteRbacRoleResponse
     *
     * @param DeleteRbacRoleRequest $request
     *
     * @return DeleteRbacRoleResponse
     */
    public function deleteRbacRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteRbacRoleWithOptions($request, $runtime);
    }

    /**
     * Queries the DNS resolution records of a website. Supports CNAME and verification resolution queries.
     *
     * @param request - DescribeAppDomainDnsRecordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAppDomainDnsRecordResponse
     *
     * @param DescribeAppDomainDnsRecordRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeAppDomainDnsRecordResponse
     */
    public function describeAppDomainDnsRecordWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->domainName) {
            @$query['DomainName'] = $request->domainName;
        }

        if (null !== $request->purpose) {
            @$query['Purpose'] = $request->purpose;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAppDomainDnsRecord',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAppDomainDnsRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the DNS resolution records of a website. Supports CNAME and verification resolution queries.
     *
     * @param request - DescribeAppDomainDnsRecordRequest
     *
     * @returns DescribeAppDomainDnsRecordResponse
     *
     * @param DescribeAppDomainDnsRecordRequest $request
     *
     * @return DescribeAppDomainDnsRecordResponse
     */
    public function describeAppDomainDnsRecord($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAppDomainDnsRecordWithOptions($request, $runtime);
    }

    /**
     * Calls a general API operation.
     *
     * @param request - DispatchConsoleAPIForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DispatchConsoleAPIForPartnerResponse
     *
     * @param DispatchConsoleAPIForPartnerRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DispatchConsoleAPIForPartnerResponse
     */
    public function dispatchConsoleAPIForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->liveToken) {
            @$query['LiveToken'] = $request->liveToken;
        }

        if (null !== $request->operation) {
            @$query['Operation'] = $request->operation;
        }

        if (null !== $request->params) {
            @$query['Params'] = $request->params;
        }

        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        if (null !== $request->siteHost) {
            @$query['SiteHost'] = $request->siteHost;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DispatchConsoleAPIForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DispatchConsoleAPIForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls a general API operation.
     *
     * @param request - DispatchConsoleAPIForPartnerRequest
     *
     * @returns DispatchConsoleAPIForPartnerResponse
     *
     * @param DispatchConsoleAPIForPartnerRequest $request
     *
     * @return DispatchConsoleAPIForPartnerResponse
     */
    public function dispatchConsoleAPIForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->dispatchConsoleAPIForPartnerWithOptions($request, $runtime);
    }

    /**
     * Modifies the plug-in configuration.
     *
     * @param request - EditPluginConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EditPluginConfigResponse
     *
     * @param EditPluginConfigRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return EditPluginConfigResponse
     */
    public function editPluginConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->pluginConfig) {
            @$query['PluginConfig'] = $request->pluginConfig;
        }

        if (null !== $request->pluginDesc) {
            @$query['PluginDesc'] = $request->pluginDesc;
        }

        if (null !== $request->pluginId) {
            @$query['PluginId'] = $request->pluginId;
        }

        if (null !== $request->pluginName) {
            @$query['PluginName'] = $request->pluginName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EditPluginConfig',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EditPluginConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the plug-in configuration.
     *
     * @param request - EditPluginConfigRequest
     *
     * @returns EditPluginConfigResponse
     *
     * @param EditPluginConfigRequest $request
     *
     * @return EditPluginConfigResponse
     */
    public function editPluginConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->editPluginConfigWithOptions($request, $runtime);
    }

    /**
     * Exports asset files.
     *
     * @param tmpReq - ExportMaterialFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExportMaterialFileResponse
     *
     * @param ExportMaterialFileRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return ExportMaterialFileResponse
     */
    public function exportMaterialFileWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ExportMaterialFileShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->fileIds) {
            $request->fileIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->fileIds, 'FileIds', 'json');
        }

        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->fileIdsShrink) {
            @$query['FileIds'] = $request->fileIdsShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ExportMaterialFile',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExportMaterialFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Exports asset files.
     *
     * @param request - ExportMaterialFileRequest
     *
     * @returns ExportMaterialFileResponse
     *
     * @param ExportMaterialFileRequest $request
     *
     * @return ExportMaterialFileResponse
     */
    public function exportMaterialFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->exportMaterialFileWithOptions($request, $runtime);
    }

    /**
     * Exports the RBAC configuration.
     *
     * @remarks
     * Queries the Supabase instance configuration for a resource.
     *
     * @param request - ExportRbacConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExportRbacConfigResponse
     *
     * @param ExportRbacConfigRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ExportRbacConfigResponse
     */
    public function exportRbacConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ExportRbacConfig',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ExportRbacConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Exports the RBAC configuration.
     *
     * @remarks
     * Queries the Supabase instance configuration for a resource.
     *
     * @param request - ExportRbacConfigRequest
     *
     * @returns ExportRbacConfigResponse
     *
     * @param ExportRbacConfigRequest $request
     *
     * @return ExportRbacConfigResponse
     */
    public function exportRbacConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->exportRbacConfigWithOptions($request, $runtime);
    }

    /**
     * Builds a PC sharing preview for an authorized design service site and queries the result based on the original preview publish order.
     *
     * @param request - GenerateAppInstanceShareUrlForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GenerateAppInstanceShareUrlForPartnerResponse
     *
     * @param GenerateAppInstanceShareUrlForPartnerRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return GenerateAppInstanceShareUrlForPartnerResponse
     */
    public function generateAppInstanceShareUrlForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->publishOrderId) {
            @$query['PublishOrderId'] = $request->publishOrderId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GenerateAppInstanceShareUrlForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GenerateAppInstanceShareUrlForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Builds a PC sharing preview for an authorized design service site and queries the result based on the original preview publish order.
     *
     * @param request - GenerateAppInstanceShareUrlForPartnerRequest
     *
     * @returns GenerateAppInstanceShareUrlForPartnerResponse
     *
     * @param GenerateAppInstanceShareUrlForPartnerRequest $request
     *
     * @return GenerateAppInstanceShareUrlForPartnerResponse
     */
    public function generateAppInstanceShareUrlForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->generateAppInstanceShareUrlForPartnerWithOptions($request, $runtime);
    }

    /**
     * Retrieves the site preview URL for WanXiaoZhi 2.0.
     *
     * @remarks
     * Retrieves the site preview URL for WanXiaoZhi 2.0.
     *
     * @param request - GetAIStaffPreviewUrlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAIStaffPreviewUrlResponse
     *
     * @param GetAIStaffPreviewUrlRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GetAIStaffPreviewUrlResponse
     */
    public function getAIStaffPreviewUrlWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->restart) {
            @$body['Restart'] = $request->restart;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetAIStaffPreviewUrl',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAIStaffPreviewUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the site preview URL for WanXiaoZhi 2.0.
     *
     * @remarks
     * Retrieves the site preview URL for WanXiaoZhi 2.0.
     *
     * @param request - GetAIStaffPreviewUrlRequest
     *
     * @returns GetAIStaffPreviewUrlResponse
     *
     * @param GetAIStaffPreviewUrlRequest $request
     *
     * @return GetAIStaffPreviewUrlResponse
     */
    public function getAIStaffPreviewUrl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAIStaffPreviewUrlWithOptions($request, $runtime);
    }

    /**
     * Retrieves encrypted zero-trust temporary credentials by role for authorized partners. Each call returns a temporary AccessKey ID, an AccessKey secret, and a security token.
     *
     * @remarks
     * Sign the request with an identity that is added to the partner whitelist and granted the websitebuild:GetAklessTmpIdentityForPartner permission. Pass a role code in the query parameters and make a separate call for each role.
     * After a successful call, read the three ciphertext strings from Data.Credentials and decrypt them by using the mutually agreed key. After decryption, configure the AccessKey ID, AccessKey secret, and security token from the same response into the SDK of the target cloud service. The validity period of the temporary credentials is managed by Akless.
     *
     * @param request - GetAklessTmpIdentityForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAklessTmpIdentityForPartnerResponse
     *
     * @param GetAklessTmpIdentityForPartnerRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return GetAklessTmpIdentityForPartnerResponse
     */
    public function getAklessTmpIdentityForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appCode) {
            @$query['AppCode'] = $request->appCode;
        }

        if (null !== $request->roleCode) {
            @$query['RoleCode'] = $request->roleCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAklessTmpIdentityForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAklessTmpIdentityForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves encrypted zero-trust temporary credentials by role for authorized partners. Each call returns a temporary AccessKey ID, an AccessKey secret, and a security token.
     *
     * @remarks
     * Sign the request with an identity that is added to the partner whitelist and granted the websitebuild:GetAklessTmpIdentityForPartner permission. Pass a role code in the query parameters and make a separate call for each role.
     * After a successful call, read the three ciphertext strings from Data.Credentials and decrypt them by using the mutually agreed key. After decryption, configure the AccessKey ID, AccessKey secret, and security token from the same response into the SDK of the target cloud service. The validity period of the temporary credentials is managed by Akless.
     *
     * @param request - GetAklessTmpIdentityForPartnerRequest
     *
     * @returns GetAklessTmpIdentityForPartnerResponse
     *
     * @param GetAklessTmpIdentityForPartnerRequest $request
     *
     * @return GetAklessTmpIdentityForPartnerResponse
     */
    public function getAklessTmpIdentityForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAklessTmpIdentityForPartnerWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a code workspace.
     *
     * @remarks
     * Queries information about an application instance.
     *
     * @param request - GetAppCodeWorkspaceDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppCodeWorkspaceDetailResponse
     *
     * @param GetAppCodeWorkspaceDetailRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return GetAppCodeWorkspaceDetailResponse
     */
    public function getAppCodeWorkspaceDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->siteId) {
            @$query['SiteId'] = $request->siteId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppCodeWorkspaceDetail',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppCodeWorkspaceDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a code workspace.
     *
     * @remarks
     * Queries information about an application instance.
     *
     * @param request - GetAppCodeWorkspaceDetailRequest
     *
     * @returns GetAppCodeWorkspaceDetailResponse
     *
     * @param GetAppCodeWorkspaceDetailRequest $request
     *
     * @return GetAppCodeWorkspaceDetailResponse
     */
    public function getAppCodeWorkspaceDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppCodeWorkspaceDetailWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a conversation.
     *
     * @remarks
     * Creates an AI conversation in Wanxiaozhi 2.0.
     *
     * @param request - GetAppConversationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppConversationResponse
     *
     * @param GetAppConversationRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GetAppConversationResponse
     */
    public function getAppConversationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->botId) {
            @$query['BotId'] = $request->botId;
        }

        if (null !== $request->conversationId) {
            @$query['ConversationId'] = $request->conversationId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppConversation',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppConversationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a conversation.
     *
     * @remarks
     * Creates an AI conversation in Wanxiaozhi 2.0.
     *
     * @param request - GetAppConversationRequest
     *
     * @returns GetAppConversationResponse
     *
     * @param GetAppConversationRequest $request
     *
     * @return GetAppConversationResponse
     */
    public function getAppConversation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppConversationWithOptions($request, $runtime);
    }

    /**
     * Retrieves the session lock status.
     *
     * @remarks
     * Creates an AI session in Wanxiaozhi 2.0.
     *
     * @param request - GetAppConversationLockStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppConversationLockStatusResponse
     *
     * @param GetAppConversationLockStatusRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return GetAppConversationLockStatusResponse
     */
    public function getAppConversationLockStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetAppConversationLockStatus',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppConversationLockStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the session lock status.
     *
     * @remarks
     * Creates an AI session in Wanxiaozhi 2.0.
     *
     * @param request - GetAppConversationLockStatusRequest
     *
     * @returns GetAppConversationLockStatusResponse
     *
     * @param GetAppConversationLockStatusRequest $request
     *
     * @return GetAppConversationLockStatusResponse
     */
    public function getAppConversationLockStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppConversationLockStatusWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a site content record.
     *
     * @param tmpReq - GetAppDatabaseRecordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppDatabaseRecordResponse
     *
     * @param GetAppDatabaseRecordRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return GetAppDatabaseRecordResponse
     */
    public function getAppDatabaseRecordWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetAppDatabaseRecordShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->include) {
            $request->includeShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->include, 'Include', 'json');
        }

        if (null !== $tmpReq->lookupKey) {
            $request->lookupKeyShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->lookupKey, 'LookupKey', 'json');
        }

        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->includeDeleted) {
            @$query['IncludeDeleted'] = $request->includeDeleted;
        }

        if (null !== $request->includeDeletedChildren) {
            @$query['IncludeDeletedChildren'] = $request->includeDeletedChildren;
        }

        if (null !== $request->table) {
            @$query['Table'] = $request->table;
        }

        $body = [];
        if (null !== $request->includeShrink) {
            @$body['Include'] = $request->includeShrink;
        }

        if (null !== $request->lookupKeyShrink) {
            @$body['LookupKey'] = $request->lookupKeyShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetAppDatabaseRecord',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppDatabaseRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a site content record.
     *
     * @param request - GetAppDatabaseRecordRequest
     *
     * @returns GetAppDatabaseRecordResponse
     *
     * @param GetAppDatabaseRecordRequest $request
     *
     * @return GetAppDatabaseRecordResponse
     */
    public function getAppDatabaseRecord($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppDatabaseRecordWithOptions($request, $runtime);
    }

    /**
     * Queries the table schema of a database.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - GetAppDatabaseTableSchemasRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppDatabaseTableSchemasResponse
     *
     * @param GetAppDatabaseTableSchemasRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return GetAppDatabaseTableSchemasResponse
     */
    public function getAppDatabaseTableSchemasWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->tableName) {
            @$query['TableName'] = $request->tableName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppDatabaseTableSchemas',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppDatabaseTableSchemasResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the table schema of a database.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - GetAppDatabaseTableSchemasRequest
     *
     * @returns GetAppDatabaseTableSchemasResponse
     *
     * @param GetAppDatabaseTableSchemasRequest $request
     *
     * @return GetAppDatabaseTableSchemasResponse
     */
    public function getAppDatabaseTableSchemas($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppDatabaseTableSchemasWithOptions($request, $runtime);
    }

    /**
     * Retrieves the file content and modification time.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - GetAppFileContentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppFileContentResponse
     *
     * @param GetAppFileContentRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return GetAppFileContentResponse
     */
    public function getAppFileContentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->conversationId) {
            @$query['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->filePath) {
            @$query['FilePath'] = $request->filePath;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppFileContent',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppFileContentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the file content and modification time.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - GetAppFileContentRequest
     *
     * @returns GetAppFileContentResponse
     *
     * @param GetAppFileContentRequest $request
     *
     * @return GetAppFileContentResponse
     */
    public function getAppFileContent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppFileContentWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a website builder application instance.
     *
     * @remarks
     * Queries the details of a website builder application instance.
     *
     * @param request - GetAppInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppInstanceResponse
     *
     * @param GetAppInstanceRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetAppInstanceResponse
     */
    public function getAppInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->includeInstanceLoginUrl) {
            @$query['IncludeInstanceLoginUrl'] = $request->includeInstanceLoginUrl;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppInstance',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a website builder application instance.
     *
     * @remarks
     * Queries the details of a website builder application instance.
     *
     * @param request - GetAppInstanceRequest
     *
     * @returns GetAppInstanceResponse
     *
     * @param GetAppInstanceRequest $request
     *
     * @return GetAppInstanceResponse
     */
    public function getAppInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppInstanceWithOptions($request, $runtime);
    }

    /**
     * Queries the entitlement information of an application instance.
     *
     * @remarks
     * Queries the entitlement information of an application instance.
     *
     * @param request - GetAppInstanceEntitlementRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppInstanceEntitlementResponse
     *
     * @param GetAppInstanceEntitlementRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return GetAppInstanceEntitlementResponse
     */
    public function getAppInstanceEntitlementWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppInstanceEntitlement',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppInstanceEntitlementResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the entitlement information of an application instance.
     *
     * @remarks
     * Queries the entitlement information of an application instance.
     *
     * @param request - GetAppInstanceEntitlementRequest
     *
     * @returns GetAppInstanceEntitlementResponse
     *
     * @param GetAppInstanceEntitlementRequest $request
     *
     * @return GetAppInstanceEntitlementResponse
     */
    public function getAppInstanceEntitlement($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppInstanceEntitlementWithOptions($request, $runtime);
    }

    /**
     * Queries application instance information.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - GetAppInstanceForAdminRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppInstanceForAdminResponse
     *
     * @param GetAppInstanceForAdminRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetAppInstanceForAdminResponse
     */
    public function getAppInstanceForAdminWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppInstanceForAdmin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppInstanceForAdminResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries application instance information.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - GetAppInstanceForAdminRequest
     *
     * @returns GetAppInstanceForAdminResponse
     *
     * @param GetAppInstanceForAdminRequest $request
     *
     * @return GetAppInstanceForAdminResponse
     */
    public function getAppInstanceForAdmin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppInstanceForAdminWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an instance.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - GetAppInstanceForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppInstanceForPartnerResponse
     *
     * @param GetAppInstanceForPartnerRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetAppInstanceForPartnerResponse
     */
    public function getAppInstanceForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppInstanceForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppInstanceForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an instance.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - GetAppInstanceForPartnerRequest
     *
     * @returns GetAppInstanceForPartnerResponse
     *
     * @param GetAppInstanceForPartnerRequest $request
     *
     * @return GetAppInstanceForPartnerResponse
     */
    public function getAppInstanceForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppInstanceForPartnerWithOptions($request, $runtime);
    }

    /**
     * Retrieves the temporary short link for an application.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - GetAppInstanceTempShortUrlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppInstanceTempShortUrlResponse
     *
     * @param GetAppInstanceTempShortUrlRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return GetAppInstanceTempShortUrlResponse
     */
    public function getAppInstanceTempShortUrlWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->bizId) {
            @$body['BizId'] = $request->bizId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetAppInstanceTempShortUrl',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppInstanceTempShortUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the temporary short link for an application.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - GetAppInstanceTempShortUrlRequest
     *
     * @returns GetAppInstanceTempShortUrlResponse
     *
     * @param GetAppInstanceTempShortUrlRequest $request
     *
     * @return GetAppInstanceTempShortUrlResponse
     */
    public function getAppInstanceTempShortUrl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppInstanceTempShortUrlWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an application plug-in.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - GetAppPluginRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppPluginResponse
     *
     * @param GetAppPluginRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return GetAppPluginResponse
     */
    public function getAppPluginWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pluginId) {
            @$query['PluginId'] = $request->pluginId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppPlugin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppPluginResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an application plug-in.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - GetAppPluginRequest
     *
     * @returns GetAppPluginResponse
     *
     * @param GetAppPluginRequest $request
     *
     * @return GetAppPluginResponse
     */
    public function getAppPlugin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppPluginWithOptions($request, $runtime);
    }

    /**
     * Retrieves the plug-in configuration information.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - GetAppPluginConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppPluginConfigResponse
     *
     * @param GetAppPluginConfigRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GetAppPluginConfigResponse
     */
    public function getAppPluginConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->bizId) {
            @$body['BizId'] = $request->bizId;
        }

        if (null !== $request->pluginId) {
            @$body['PluginId'] = $request->pluginId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetAppPluginConfig',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppPluginConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the plug-in configuration information.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - GetAppPluginConfigRequest
     *
     * @returns GetAppPluginConfigResponse
     *
     * @param GetAppPluginConfigRequest $request
     *
     * @return GetAppPluginConfigResponse
     */
    public function getAppPluginConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppPluginConfigWithOptions($request, $runtime);
    }

    /**
     * Retrieves the plugin configuration of a Wanxiaozhi site for internal services and returns the encrypted configuration string.
     *
     * @remarks
     * ## Request description
     * - This API operation is used in internal platform service design to read the plugin configuration of a specific site by using a service identity.
     * - Authentication relies entirely on gateway RAM control and is available only to trusted internal service accounts.
     * - If the specified plugin is not installed on the site or the request parameters are empty, the API operation returns a success status but the Module field is empty. The invoker must handle this as an unconfigured state.
     * - The returned PluginConfig field contains an AES-encrypted JSON character string. The invoker must perform decryption before use.
     * - To invoke in user mode, continue to use the GetAppPluginConfig API operation instead of this API operation.
     * - The BizId and PluginId parameters are required in the contract. Passing empty character strings is not blocked by the gateway but causes the backend to return an empty Module field. This is a fault-tolerance behavior, and invokers must not rely on it.
     * - This API operation supports HTTPS and RPC-style POST requests. Parameters are passed by using form data.
     *
     * @param request - GetAppPluginConfigForAdminRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppPluginConfigForAdminResponse
     *
     * @param GetAppPluginConfigForAdminRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return GetAppPluginConfigForAdminResponse
     */
    public function getAppPluginConfigForAdminWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->bizId) {
            @$body['BizId'] = $request->bizId;
        }

        if (null !== $request->pluginId) {
            @$body['PluginId'] = $request->pluginId;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetAppPluginConfigForAdmin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppPluginConfigForAdminResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the plugin configuration of a Wanxiaozhi site for internal services and returns the encrypted configuration string.
     *
     * @remarks
     * ## Request description
     * - This API operation is used in internal platform service design to read the plugin configuration of a specific site by using a service identity.
     * - Authentication relies entirely on gateway RAM control and is available only to trusted internal service accounts.
     * - If the specified plugin is not installed on the site or the request parameters are empty, the API operation returns a success status but the Module field is empty. The invoker must handle this as an unconfigured state.
     * - The returned PluginConfig field contains an AES-encrypted JSON character string. The invoker must perform decryption before use.
     * - To invoke in user mode, continue to use the GetAppPluginConfig API operation instead of this API operation.
     * - The BizId and PluginId parameters are required in the contract. Passing empty character strings is not blocked by the gateway but causes the backend to return an empty Module field. This is a fault-tolerance behavior, and invokers must not rely on it.
     * - This API operation supports HTTPS and RPC-style POST requests. Parameters are passed by using form data.
     *
     * @param request - GetAppPluginConfigForAdminRequest
     *
     * @returns GetAppPluginConfigForAdminResponse
     *
     * @param GetAppPluginConfigForAdminRequest $request
     *
     * @return GetAppPluginConfigForAdminResponse
     */
    public function getAppPluginConfigForAdmin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppPluginConfigForAdminWithOptions($request, $runtime);
    }

    /**
     * Queries the publishing status.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - GetAppPublishStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppPublishStatusResponse
     *
     * @param GetAppPublishStatusRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return GetAppPublishStatusResponse
     */
    public function getAppPublishStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->deployOrderId) {
            @$query['DeployOrderId'] = $request->deployOrderId;
        }

        if (null !== $request->publishOrderId) {
            @$query['PublishOrderId'] = $request->publishOrderId;
        }

        if (null !== $request->websiteDomain) {
            @$query['WebsiteDomain'] = $request->websiteDomain;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppPublishStatus',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppPublishStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the publishing status.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - GetAppPublishStatusRequest
     *
     * @returns GetAppPublishStatusResponse
     *
     * @param GetAppPublishStatusRequest $request
     *
     * @return GetAppPublishStatusResponse
     */
    public function getAppPublishStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppPublishStatusWithOptions($request, $runtime);
    }

    /**
     * Queries recommended products.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - GetAppRecommendedCommoditiesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppRecommendedCommoditiesResponse
     *
     * @param GetAppRecommendedCommoditiesRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return GetAppRecommendedCommoditiesResponse
     */
    public function getAppRecommendedCommoditiesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->extend) {
            @$query['Extend'] = $request->extend;
        }

        if (null !== $request->resourceConditions) {
            @$query['ResourceConditions'] = $request->resourceConditions;
        }

        if (null !== $request->scene) {
            @$query['Scene'] = $request->scene;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppRecommendedCommodities',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppRecommendedCommoditiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries recommended products.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - GetAppRecommendedCommoditiesRequest
     *
     * @returns GetAppRecommendedCommoditiesResponse
     *
     * @param GetAppRecommendedCommoditiesRequest $request
     *
     * @return GetAppRecommendedCommoditiesResponse
     */
    public function getAppRecommendedCommodities($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppRecommendedCommoditiesWithOptions($request, $runtime);
    }

    /**
     * Queries requirements.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - GetAppRequirementRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppRequirementResponse
     *
     * @param GetAppRequirementRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return GetAppRequirementResponse
     */
    public function getAppRequirementWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->conversationId) {
            @$query['ConversationId'] = $request->conversationId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppRequirement',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppRequirementResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries requirements.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - GetAppRequirementRequest
     *
     * @returns GetAppRequirementResponse
     *
     * @param GetAppRequirementRequest $request
     *
     * @return GetAppRequirementResponse
     */
    public function getAppRequirement($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppRequirementWithOptions($request, $runtime);
    }

    /**
     * Retrieves the sandbox preview URL.
     *
     * @remarks
     * Wanxiaozhi 2.0 - Retrieves the site preview URL.
     *
     * @param request - GetAppSandboxPreviewUrlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppSandboxPreviewUrlResponse
     *
     * @param GetAppSandboxPreviewUrlRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetAppSandboxPreviewUrlResponse
     */
    public function getAppSandboxPreviewUrlWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->restart) {
            @$body['Restart'] = $request->restart;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetAppSandboxPreviewUrl',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppSandboxPreviewUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the sandbox preview URL.
     *
     * @remarks
     * Wanxiaozhi 2.0 - Retrieves the site preview URL.
     *
     * @param request - GetAppSandboxPreviewUrlRequest
     *
     * @returns GetAppSandboxPreviewUrlResponse
     *
     * @param GetAppSandboxPreviewUrlRequest $request
     *
     * @return GetAppSandboxPreviewUrlResponse
     */
    public function getAppSandboxPreviewUrl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppSandboxPreviewUrlWithOptions($request, $runtime);
    }

    /**
     * Queries the SEO index status.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - GetAppSeoStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppSeoStatusResponse
     *
     * @param GetAppSeoStatusRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return GetAppSeoStatusResponse
     */
    public function getAppSeoStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->seType) {
            @$query['SeType'] = $request->seType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppSeoStatus',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppSeoStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the SEO index status.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - GetAppSeoStatusRequest
     *
     * @returns GetAppSeoStatusResponse
     *
     * @param GetAppSeoStatusRequest $request
     *
     * @return GetAppSeoStatusResponse
     */
    public function getAppSeoStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppSeoStatusWithOptions($request, $runtime);
    }

    /**
     * SEO index chart.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - GetAppSeoTrendsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppSeoTrendsResponse
     *
     * @param GetAppSeoTrendsRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return GetAppSeoTrendsResponse
     */
    public function getAppSeoTrendsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->seType) {
            @$query['SeType'] = $request->seType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppSeoTrends',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppSeoTrendsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * SEO index chart.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - GetAppSeoTrendsRequest
     *
     * @returns GetAppSeoTrendsResponse
     *
     * @param GetAppSeoTrendsRequest $request
     *
     * @return GetAppSeoTrendsResponse
     */
    public function getAppSeoTrends($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppSeoTrendsWithOptions($request, $runtime);
    }

    /**
     * Queries the status, associated website, and bound delivery flow of an original Wanxiaozhi design service order by order ID.
     *
     * @param request - GetAppServiceForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppServiceForPartnerResponse
     *
     * @param GetAppServiceForPartnerRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetAppServiceForPartnerResponse
     */
    public function getAppServiceForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppServiceForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppServiceForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status, associated website, and bound delivery flow of an original Wanxiaozhi design service order by order ID.
     *
     * @param request - GetAppServiceForPartnerRequest
     *
     * @returns GetAppServiceForPartnerResponse
     *
     * @param GetAppServiceForPartnerRequest $request
     *
     * @return GetAppServiceForPartnerResponse
     */
    public function getAppServiceForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppServiceForPartnerWithOptions($request, $runtime);
    }

    /**
     * Retrieves the sitemap.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - GetAppSitemapRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppSitemapResponse
     *
     * @param GetAppSitemapRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return GetAppSitemapResponse
     */
    public function getAppSitemapWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->seType) {
            @$query['SeType'] = $request->seType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppSitemap',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppSitemapResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the sitemap.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - GetAppSitemapRequest
     *
     * @returns GetAppSitemapResponse
     *
     * @param GetAppSitemapRequest $request
     *
     * @return GetAppSitemapResponse
     */
    public function getAppSitemap($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppSitemapWithOptions($request, $runtime);
    }

    /**
     * Queries the Supabase authentication settings.
     *
     * @remarks
     * Queries the Supabase instance authentication configuration information for a specified resource.
     *
     * @param request - GetAppSupabaseAuthConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppSupabaseAuthConfigResponse
     *
     * @param GetAppSupabaseAuthConfigRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetAppSupabaseAuthConfigResponse
     */
    public function getAppSupabaseAuthConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authType) {
            @$query['AuthType'] = $request->authType;
        }

        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppSupabaseAuthConfig',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppSupabaseAuthConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Supabase authentication settings.
     *
     * @remarks
     * Queries the Supabase instance authentication configuration information for a specified resource.
     *
     * @param request - GetAppSupabaseAuthConfigRequest
     *
     * @returns GetAppSupabaseAuthConfigResponse
     *
     * @param GetAppSupabaseAuthConfigRequest $request
     *
     * @return GetAppSupabaseAuthConfigResponse
     */
    public function getAppSupabaseAuthConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppSupabaseAuthConfigWithOptions($request, $runtime);
    }

    /**
     * Retrieves the information about a Supabase instance.
     *
     * @remarks
     * Queries the information about an application instance.
     *
     * @param request - GetAppSupabaseInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppSupabaseInstanceResponse
     *
     * @param GetAppSupabaseInstanceRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetAppSupabaseInstanceResponse
     */
    public function getAppSupabaseInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppSupabaseInstance',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppSupabaseInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the information about a Supabase instance.
     *
     * @remarks
     * Queries the information about an application instance.
     *
     * @param request - GetAppSupabaseInstanceRequest
     *
     * @returns GetAppSupabaseInstanceResponse
     *
     * @param GetAppSupabaseInstanceRequest $request
     *
     * @return GetAppSupabaseInstanceResponse
     */
    public function getAppSupabaseInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppSupabaseInstanceWithOptions($request, $runtime);
    }

    /**
     * Queries Supabase keys.
     *
     * @remarks
     * Queries the Supabase instance information corresponding to the specified resource.
     *
     * @param request - GetAppSupabaseSecretsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppSupabaseSecretsResponse
     *
     * @param GetAppSupabaseSecretsRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetAppSupabaseSecretsResponse
     */
    public function getAppSupabaseSecretsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppSupabaseSecrets',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppSupabaseSecretsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries Supabase keys.
     *
     * @remarks
     * Queries the Supabase instance information corresponding to the specified resource.
     *
     * @param request - GetAppSupabaseSecretsRequest
     *
     * @returns GetAppSupabaseSecretsResponse
     *
     * @param GetAppSupabaseSecretsRequest $request
     *
     * @return GetAppSupabaseSecretsResponse
     */
    public function getAppSupabaseSecrets($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppSupabaseSecretsWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a template.
     *
     * @remarks
     * Retrieves the configuration information of a code generation plug-in.
     *
     * @param request - GetAppTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppTemplateResponse
     *
     * @param GetAppTemplateRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return GetAppTemplateResponse
     */
    public function getAppTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->templateId) {
            @$query['TemplateId'] = $request->templateId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppTemplate',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a template.
     *
     * @remarks
     * Retrieves the configuration information of a code generation plug-in.
     *
     * @param request - GetAppTemplateRequest
     *
     * @returns GetAppTemplateResponse
     *
     * @param GetAppTemplateRequest $request
     *
     * @return GetAppTemplateResponse
     */
    public function getAppTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppTemplateWithOptions($request, $runtime);
    }

    /**
     * Queries the Wanxiaozhi inspiration value service.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppTokenServiceResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return GetAppTokenServiceResponse
     */
    public function getAppTokenServiceWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'GetAppTokenService',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppTokenServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Wanxiaozhi inspiration value service.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @returns GetAppTokenServiceResponse
     *
     * @return GetAppTokenServiceResponse
     */
    public function getAppTokenService()
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppTokenServiceWithOptions($runtime);
    }

    /**
     * Queries the intelligent translation configuration of an application.
     *
     * @remarks
     * Queries the AutoTranslate configuration of a website. Returns the translation switch, source language, list of target languages, frontend switcher display mode, translation billing pre-check information, and the catalog of 105 supported languages from the backend single source of truth. The caller must be the account that owns the application instance corresponding to the BizId.
     *
     * @param request - GetAppTranslateConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppTranslateConfigResponse
     *
     * @param GetAppTranslateConfigRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetAppTranslateConfigResponse
     */
    public function getAppTranslateConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAppTranslateConfig',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppTranslateConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the intelligent translation configuration of an application.
     *
     * @remarks
     * Queries the AutoTranslate configuration of a website. Returns the translation switch, source language, list of target languages, frontend switcher display mode, translation billing pre-check information, and the catalog of 105 supported languages from the backend single source of truth. The caller must be the account that owns the application instance corresponding to the BizId.
     *
     * @param request - GetAppTranslateConfigRequest
     *
     * @returns GetAppTranslateConfigResponse
     *
     * @param GetAppTranslateConfigRequest $request
     *
     * @return GetAppTranslateConfigResponse
     */
    public function getAppTranslateConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppTranslateConfigWithOptions($request, $runtime);
    }

    /**
     * Queries the details of website requirement analysis.
     *
     * @param request - GetAppWebsiteRequirementAnalysisForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppWebsiteRequirementAnalysisForPartnerResponse
     *
     * @param GetAppWebsiteRequirementAnalysisForPartnerRequest $request
     * @param RuntimeOptions                                    $runtime
     *
     * @return GetAppWebsiteRequirementAnalysisForPartnerResponse
     */
    public function getAppWebsiteRequirementAnalysisForPartnerWithOptions($request, $runtime)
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
            'action' => 'GetAppWebsiteRequirementAnalysisForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppWebsiteRequirementAnalysisForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of website requirement analysis.
     *
     * @param request - GetAppWebsiteRequirementAnalysisForPartnerRequest
     *
     * @returns GetAppWebsiteRequirementAnalysisForPartnerResponse
     *
     * @param GetAppWebsiteRequirementAnalysisForPartnerRequest $request
     *
     * @return GetAppWebsiteRequirementAnalysisForPartnerResponse
     */
    public function getAppWebsiteRequirementAnalysisForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppWebsiteRequirementAnalysisForPartnerWithOptions($request, $runtime);
    }

    /**
     * Retrieves the directory structure of a workspace.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - GetAppWorkspaceDirectoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppWorkspaceDirectoryResponse
     *
     * @param GetAppWorkspaceDirectoryRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetAppWorkspaceDirectoryResponse
     */
    public function getAppWorkspaceDirectoryWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->deep) {
            @$body['Deep'] = $request->deep;
        }

        if (null !== $request->filePath) {
            @$body['FilePath'] = $request->filePath;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetAppWorkspaceDirectory',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAppWorkspaceDirectoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the directory structure of a workspace.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - GetAppWorkspaceDirectoryRequest
     *
     * @returns GetAppWorkspaceDirectoryResponse
     *
     * @param GetAppWorkspaceDirectoryRequest $request
     *
     * @return GetAppWorkspaceDirectoryResponse
     */
    public function getAppWorkspaceDirectory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAppWorkspaceDirectoryWithOptions($request, $runtime);
    }

    /**
     * Queries a logo creation task.
     *
     * @param request - GetCreateLogoTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCreateLogoTaskResponse
     *
     * @param GetCreateLogoTaskRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return GetCreateLogoTaskResponse
     */
    public function getCreateLogoTaskWithOptions($request, $runtime)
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
            'action' => 'GetCreateLogoTask',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCreateLogoTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a logo creation task.
     *
     * @param request - GetCreateLogoTaskRequest
     *
     * @returns GetCreateLogoTaskResponse
     *
     * @param GetCreateLogoTaskRequest $request
     *
     * @return GetCreateLogoTaskResponse
     */
    public function getCreateLogoTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCreateLogoTaskWithOptions($request, $runtime);
    }

    /**
     * Provides a domain name query API for service providers.
     *
     * @param request - GetDomainInfoForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDomainInfoForPartnerResponse
     *
     * @param GetDomainInfoForPartnerRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetDomainInfoForPartnerResponse
     */
    public function getDomainInfoForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->domainName) {
            @$query['DomainName'] = $request->domainName;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDomainInfoForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDomainInfoForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Provides a domain name query API for service providers.
     *
     * @param request - GetDomainInfoForPartnerRequest
     *
     * @returns GetDomainInfoForPartnerResponse
     *
     * @param GetDomainInfoForPartnerRequest $request
     *
     * @return GetDomainInfoForPartnerResponse
     */
    public function getDomainInfoForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDomainInfoForPartnerWithOptions($request, $runtime);
    }

    /**
     * Queries the ICP filing information for a domain name.
     *
     * @param request - GetIcpFilingInfoForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIcpFilingInfoForPartnerResponse
     *
     * @param GetIcpFilingInfoForPartnerRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return GetIcpFilingInfoForPartnerResponse
     */
    public function getIcpFilingInfoForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetIcpFilingInfoForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetIcpFilingInfoForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the ICP filing information for a domain name.
     *
     * @param request - GetIcpFilingInfoForPartnerRequest
     *
     * @returns GetIcpFilingInfoForPartnerResponse
     *
     * @param GetIcpFilingInfoForPartnerRequest $request
     *
     * @return GetIcpFilingInfoForPartnerResponse
     */
    public function getIcpFilingInfoForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getIcpFilingInfoForPartnerWithOptions($request, $runtime);
    }

    /**
     * Queries the partner batch image generation tasks of the current Alibaba Cloud account by task ID, returns the task status, statistics, and successful images, and triggers the backend to continue synchronizing unfinished tasks.
     *
     * @remarks
     * This operation queries partner image generation tasks. It returns the execution status, statistics, and successful images of the tasks created by the current Alibaba Cloud account based on the task ID. The query also triggers the backend to synchronize unfinished tasks.
     *
     * @param request - GetImageGenerationTaskForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetImageGenerationTaskForPartnerResponse
     *
     * @param GetImageGenerationTaskForPartnerRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return GetImageGenerationTaskForPartnerResponse
     */
    public function getImageGenerationTaskForPartnerWithOptions($request, $runtime)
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
            'action' => 'GetImageGenerationTaskForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetImageGenerationTaskForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the partner batch image generation tasks of the current Alibaba Cloud account by task ID, returns the task status, statistics, and successful images, and triggers the backend to continue synchronizing unfinished tasks.
     *
     * @remarks
     * This operation queries partner image generation tasks. It returns the execution status, statistics, and successful images of the tasks created by the current Alibaba Cloud account based on the task ID. The query also triggers the backend to synchronize unfinished tasks.
     *
     * @param request - GetImageGenerationTaskForPartnerRequest
     *
     * @returns GetImageGenerationTaskForPartnerResponse
     *
     * @param GetImageGenerationTaskForPartnerRequest $request
     *
     * @return GetImageGenerationTaskForPartnerResponse
     */
    public function getImageGenerationTaskForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getImageGenerationTaskForPartnerWithOptions($request, $runtime);
    }

    /**
     * Queries the LLM Proxy configuration.
     *
     * @remarks
     * Queries the configuration information of the Supabase instance associated with the resource.
     *
     * @param request - GetLlmProxyConfigForAdminRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLlmProxyConfigForAdminResponse
     *
     * @param GetLlmProxyConfigForAdminRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return GetLlmProxyConfigForAdminResponse
     */
    public function getLlmProxyConfigForAdminWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->capability) {
            @$query['Capability'] = $request->capability;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetLlmProxyConfigForAdmin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetLlmProxyConfigForAdminResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the LLM Proxy configuration.
     *
     * @remarks
     * Queries the configuration information of the Supabase instance associated with the resource.
     *
     * @param request - GetLlmProxyConfigForAdminRequest
     *
     * @returns GetLlmProxyConfigForAdminResponse
     *
     * @param GetLlmProxyConfigForAdminRequest $request
     *
     * @return GetLlmProxyConfigForAdminResponse
     */
    public function getLlmProxyConfigForAdmin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getLlmProxyConfigForAdminWithOptions($request, $runtime);
    }

    /**
     * Retrieves the authorization URL for a mini program.
     *
     * @param request - GetMiniAppAuthUrlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMiniAppAuthUrlResponse
     *
     * @param GetMiniAppAuthUrlRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return GetMiniAppAuthUrlResponse
     */
    public function getMiniAppAuthUrlWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->channel) {
            @$query['Channel'] = $request->channel;
        }

        if (null !== $request->redirectUri) {
            @$query['RedirectUri'] = $request->redirectUri;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMiniAppAuthUrl',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetMiniAppAuthUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the authorization URL for a mini program.
     *
     * @param request - GetMiniAppAuthUrlRequest
     *
     * @returns GetMiniAppAuthUrlResponse
     *
     * @param GetMiniAppAuthUrlRequest $request
     *
     * @return GetMiniAppAuthUrlResponse
     */
    public function getMiniAppAuthUrl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getMiniAppAuthUrlWithOptions($request, $runtime);
    }

    /**
     * Queries the mini programs bound to a site.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param tmpReq - GetMiniAppBindingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMiniAppBindingResponse
     *
     * @param GetMiniAppBindingRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return GetMiniAppBindingResponse
     */
    public function getMiniAppBindingWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetMiniAppBindingShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->settingKeys) {
            $request->settingKeysShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->settingKeys, 'SettingKeys', 'json');
        }

        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->channel) {
            @$query['Channel'] = $request->channel;
        }

        if (null !== $request->settingKeysShrink) {
            @$query['SettingKeys'] = $request->settingKeysShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMiniAppBinding',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetMiniAppBindingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the mini programs bound to a site.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - GetMiniAppBindingRequest
     *
     * @returns GetMiniAppBindingResponse
     *
     * @param GetMiniAppBindingRequest $request
     *
     * @return GetMiniAppBindingResponse
     */
    public function getMiniAppBinding($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getMiniAppBindingWithOptions($request, $runtime);
    }

    /**
     * Queries the mini programs attached to an application instance by using a conditional query.
     *
     * @param request - GetMiniAppBindingForAdminRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMiniAppBindingForAdminResponse
     *
     * @param GetMiniAppBindingForAdminRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return GetMiniAppBindingForAdminResponse
     */
    public function getMiniAppBindingForAdminWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->channel) {
            @$query['Channel'] = $request->channel;
        }

        if (null !== $request->platformAppid) {
            @$query['PlatformAppid'] = $request->platformAppid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMiniAppBindingForAdmin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetMiniAppBindingForAdminResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the mini programs attached to an application instance by using a conditional query.
     *
     * @param request - GetMiniAppBindingForAdminRequest
     *
     * @returns GetMiniAppBindingForAdminResponse
     *
     * @param GetMiniAppBindingForAdminRequest $request
     *
     * @return GetMiniAppBindingForAdminResponse
     */
    public function getMiniAppBindingForAdmin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getMiniAppBindingForAdminWithOptions($request, $runtime);
    }

    /**
     * Generates a file upload policy.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - GetOssUploadPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOssUploadPolicyResponse
     *
     * @param GetOssUploadPolicyRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GetOssUploadPolicyResponse
     */
    public function getOssUploadPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->scenario) {
            @$body['Scenario'] = $request->scenario;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetOssUploadPolicy',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetOssUploadPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Generates a file upload policy.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - GetOssUploadPolicyRequest
     *
     * @returns GetOssUploadPolicyResponse
     *
     * @param GetOssUploadPolicyRequest $request
     *
     * @return GetOssUploadPolicyResponse
     */
    public function getOssUploadPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getOssUploadPolicyWithOptions($request, $runtime);
    }

    /**
     * Retrieves a temporary download URL.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - GetTempDownloadUrlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetTempDownloadUrlResponse
     *
     * @param GetTempDownloadUrlRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GetTempDownloadUrlResponse
     */
    public function getTempDownloadUrlWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        $body = [];
        if (null !== $request->ossKey) {
            @$body['OssKey'] = $request->ossKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetTempDownloadUrl',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetTempDownloadUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a temporary download URL.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - GetTempDownloadUrlRequest
     *
     * @returns GetTempDownloadUrlResponse
     *
     * @param GetTempDownloadUrlRequest $request
     *
     * @return GetTempDownloadUrlResponse
     */
    public function getTempDownloadUrl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getTempDownloadUrlWithOptions($request, $runtime);
    }

    /**
     * Exchanges a temporary AccessKey for an access token.
     *
     * @param request - GetUserAccessTokenForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserAccessTokenForPartnerResponse
     *
     * @param GetUserAccessTokenForPartnerRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return GetUserAccessTokenForPartnerResponse
     */
    public function getUserAccessTokenForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->siteHost) {
            @$query['SiteHost'] = $request->siteHost;
        }

        if (null !== $request->ticket) {
            @$query['Ticket'] = $request->ticket;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetUserAccessTokenForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetUserAccessTokenForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Exchanges a temporary AccessKey for an access token.
     *
     * @param request - GetUserAccessTokenForPartnerRequest
     *
     * @returns GetUserAccessTokenForPartnerResponse
     *
     * @param GetUserAccessTokenForPartnerRequest $request
     *
     * @return GetUserAccessTokenForPartnerResponse
     */
    public function getUserAccessTokenForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getUserAccessTokenForPartnerWithOptions($request, $runtime);
    }

    /**
     * Retrieves temporary credentials for a user\\"s service-linked role (SLR) authorization as a partner.
     *
     * @param request - GetUserTmpIdentityForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUserTmpIdentityForPartnerResponse
     *
     * @param GetUserTmpIdentityForPartnerRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return GetUserTmpIdentityForPartnerResponse
     */
    public function getUserTmpIdentityForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authPurpose) {
            @$query['AuthPurpose'] = $request->authPurpose;
        }

        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->extend) {
            @$query['Extend'] = $request->extend;
        }

        if (null !== $request->serviceLinkedRole) {
            @$query['ServiceLinkedRole'] = $request->serviceLinkedRole;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetUserTmpIdentityForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetUserTmpIdentityForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves temporary credentials for a user\\"s service-linked role (SLR) authorization as a partner.
     *
     * @param request - GetUserTmpIdentityForPartnerRequest
     *
     * @returns GetUserTmpIdentityForPartnerResponse
     *
     * @param GetUserTmpIdentityForPartnerRequest $request
     *
     * @return GetUserTmpIdentityForPartnerResponse
     */
    public function getUserTmpIdentityForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getUserTmpIdentityForPartnerWithOptions($request, $runtime);
    }

    /**
     * Grants promotional benefits to partners.
     *
     * @remarks
     * Retrieves the configuration information for the code generation plugin.
     *
     * @param request - GrantPromotionOfferForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GrantPromotionOfferForPartnerResponse
     *
     * @param GrantPromotionOfferForPartnerRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return GrantPromotionOfferForPartnerResponse
     */
    public function grantPromotionOfferForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->activityCode) {
            @$query['ActivityCode'] = $request->activityCode;
        }

        if (null !== $request->activityId) {
            @$query['ActivityId'] = $request->activityId;
        }

        if (null !== $request->belongId) {
            @$query['BelongId'] = $request->belongId;
        }

        if (null !== $request->channel) {
            @$query['Channel'] = $request->channel;
        }

        if (null !== $request->employeeCode) {
            @$query['EmployeeCode'] = $request->employeeCode;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GrantPromotionOfferForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GrantPromotionOfferForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Grants promotional benefits to partners.
     *
     * @remarks
     * Retrieves the configuration information for the code generation plugin.
     *
     * @param request - GrantPromotionOfferForPartnerRequest
     *
     * @returns GrantPromotionOfferForPartnerResponse
     *
     * @param GrantPromotionOfferForPartnerRequest $request
     *
     * @return GrantPromotionOfferForPartnerResponse
     */
    public function grantPromotionOfferForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->grantPromotionOfferForPartnerWithOptions($request, $runtime);
    }

    /**
     * Installs an application plug-in for the current user account.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - InstallAppPluginRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InstallAppPluginResponse
     *
     * @param InstallAppPluginRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return InstallAppPluginResponse
     */
    public function installAppPluginWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pluginId) {
            @$query['PluginId'] = $request->pluginId;
        }

        if (null !== $request->pluginVersion) {
            @$query['PluginVersion'] = $request->pluginVersion;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'InstallAppPlugin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return InstallAppPluginResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Installs an application plug-in for the current user account.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - InstallAppPluginRequest
     *
     * @returns InstallAppPluginResponse
     *
     * @param InstallAppPluginRequest $request
     *
     * @return InstallAppPluginResponse
     */
    public function installAppPlugin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->installAppPluginWithOptions($request, $runtime);
    }

    /**
     * Introspects the logon-free access token.
     *
     * @param request - IntrospectAppInstanceTicketForPreviewRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns IntrospectAppInstanceTicketForPreviewResponse
     *
     * @param IntrospectAppInstanceTicketForPreviewRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return IntrospectAppInstanceTicketForPreviewResponse
     */
    public function introspectAppInstanceTicketForPreviewWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->token) {
            @$query['Token'] = $request->token;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'IntrospectAppInstanceTicketForPreview',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return IntrospectAppInstanceTicketForPreviewResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Introspects the logon-free access token.
     *
     * @param request - IntrospectAppInstanceTicketForPreviewRequest
     *
     * @returns IntrospectAppInstanceTicketForPreviewResponse
     *
     * @param IntrospectAppInstanceTicketForPreviewRequest $request
     *
     * @return IntrospectAppInstanceTicketForPreviewResponse
     */
    public function introspectAppInstanceTicketForPreview($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->introspectAppInstanceTicketForPreviewWithOptions($request, $runtime);
    }

    /**
     * Retrieves incremental Server-Sent Events (SSE) for AI agent conversations.
     *
     * @remarks
     * Wanxiaozhi 2.0 - Retrieves the streaming output results of AI conversations.
     *
     * @param request - ListAIStaffChatEventsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAIStaffChatEventsResponse
     *
     * @param ListAIStaffChatEventsRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListAIStaffChatEventsResponse
     */
    public function listAIStaffChatEventsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        $body = [];
        if (null !== $request->chatId) {
            @$body['ChatId'] = $request->chatId;
        }

        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->lastEventId) {
            @$body['LastEventId'] = $request->lastEventId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListAIStaffChatEvents',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAIStaffChatEventsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves incremental Server-Sent Events (SSE) for AI agent conversations.
     *
     * @remarks
     * Wanxiaozhi 2.0 - Retrieves the streaming output results of AI conversations.
     *
     * @param request - ListAIStaffChatEventsRequest
     *
     * @returns ListAIStaffChatEventsResponse
     *
     * @param ListAIStaffChatEventsRequest $request
     *
     * @return ListAIStaffChatEventsResponse
     */
    public function listAIStaffChatEvents($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAIStaffChatEventsWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query on the list of conversation messages for an AI employee.
     *
     * @remarks
     * Queries the AI conversation history for Wanxiaozhi 2.0.
     *
     * @param request - ListAIStaffChatMessagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAIStaffChatMessagesResponse
     *
     * @param ListAIStaffChatMessagesRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListAIStaffChatMessagesResponse
     */
    public function listAIStaffChatMessagesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        $body = [];
        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->pageSize) {
            @$body['PageSize'] = $request->pageSize;
        }

        if (null !== $request->startCreateTime) {
            @$body['StartCreateTime'] = $request->startCreateTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ListAIStaffChatMessages',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAIStaffChatMessagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query on the list of conversation messages for an AI employee.
     *
     * @remarks
     * Queries the AI conversation history for Wanxiaozhi 2.0.
     *
     * @param request - ListAIStaffChatMessagesRequest
     *
     * @returns ListAIStaffChatMessagesResponse
     *
     * @param ListAIStaffChatMessagesRequest $request
     *
     * @return ListAIStaffChatMessagesResponse
     */
    public function listAIStaffChatMessages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAIStaffChatMessagesWithOptions($request, $runtime);
    }

    /**
     * Queries a list of application assistant agents.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - ListAppAssistantAgentsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppAssistantAgentsResponse
     *
     * @param ListAppAssistantAgentsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ListAppAssistantAgentsResponse
     */
    public function listAppAssistantAgentsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->platformType) {
            @$query['PlatformType'] = $request->platformType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAppAssistantAgents',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppAssistantAgentsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of application assistant agents.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - ListAppAssistantAgentsRequest
     *
     * @returns ListAppAssistantAgentsResponse
     *
     * @param ListAppAssistantAgentsRequest $request
     *
     * @return ListAppAssistantAgentsResponse
     */
    public function listAppAssistantAgents($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppAssistantAgentsWithOptions($request, $runtime);
    }

    /**
     * Queries the messages in a specified chat.
     *
     * @remarks
     * The API operation for querying AI conversation history in Wanxiaozhi 2.0.
     *
     * @param request - ListAppChatMessagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppChatMessagesResponse
     *
     * @param ListAppChatMessagesRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ListAppChatMessagesResponse
     */
    public function listAppChatMessagesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->chatId) {
            @$query['ChatId'] = $request->chatId;
        }

        if (null !== $request->conversationId) {
            @$query['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->sectionId) {
            @$query['SectionId'] = $request->sectionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAppChatMessages',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppChatMessagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the messages in a specified chat.
     *
     * @remarks
     * The API operation for querying AI conversation history in Wanxiaozhi 2.0.
     *
     * @param request - ListAppChatMessagesRequest
     *
     * @returns ListAppChatMessagesResponse
     *
     * @param ListAppChatMessagesRequest $request
     *
     * @return ListAppChatMessagesResponse
     */
    public function listAppChatMessages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppChatMessagesWithOptions($request, $runtime);
    }

    // Deprecated
    /**
     * Retrieves product information.
     *
     * @remarks
     * Retrieves the configuration information for the code generation plug-in.
     *
     * @deprecated openAPI ListAppCommoditySpecificationsForPartner is deprecated, please use WebsiteBuild::2025-04-29::ListAppCommoditySpecificationsV2ForPartner instead
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppCommoditySpecificationsForPartnerResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return ListAppCommoditySpecificationsForPartnerResponse
     */
    public function listAppCommoditySpecificationsForPartnerWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'ListAppCommoditySpecificationsForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppCommoditySpecificationsForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Retrieves product information.
     *
     * @remarks
     * Retrieves the configuration information for the code generation plug-in.
     *
     * @deprecated openAPI ListAppCommoditySpecificationsForPartner is deprecated, please use WebsiteBuild::2025-04-29::ListAppCommoditySpecificationsV2ForPartner instead
     *
     * @returns ListAppCommoditySpecificationsForPartnerResponse
     *
     * @return ListAppCommoditySpecificationsForPartnerResponse
     */
    public function listAppCommoditySpecificationsForPartner()
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppCommoditySpecificationsForPartnerWithOptions($runtime);
    }

    /**
     * Queries the details of website builder products.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - ListAppCommoditySpecificationsV2ForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppCommoditySpecificationsV2ForPartnerResponse
     *
     * @param ListAppCommoditySpecificationsV2ForPartnerRequest $request
     * @param RuntimeOptions                                    $runtime
     *
     * @return ListAppCommoditySpecificationsV2ForPartnerResponse
     */
    public function listAppCommoditySpecificationsV2ForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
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
            'action' => 'ListAppCommoditySpecificationsV2ForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppCommoditySpecificationsV2ForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of website builder products.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - ListAppCommoditySpecificationsV2ForPartnerRequest
     *
     * @returns ListAppCommoditySpecificationsV2ForPartnerResponse
     *
     * @param ListAppCommoditySpecificationsV2ForPartnerRequest $request
     *
     * @return ListAppCommoditySpecificationsV2ForPartnerResponse
     */
    public function listAppCommoditySpecificationsV2ForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppCommoditySpecificationsV2ForPartnerWithOptions($request, $runtime);
    }

    /**
     * Queries the conversation message list by using paging. This is a paged query.
     *
     * @remarks
     * The API operation for querying AI session history in Wanxiaozhi 2.0.
     *
     * @param request - ListAppConversationMessagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppConversationMessagesResponse
     *
     * @param ListAppConversationMessagesRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ListAppConversationMessagesResponse
     */
    public function listAppConversationMessagesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->conversationId) {
            @$query['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->siteId) {
            @$query['SiteId'] = $request->siteId;
        }

        if (null !== $request->startCreateTime) {
            @$query['StartCreateTime'] = $request->startCreateTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAppConversationMessages',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppConversationMessagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the conversation message list by using paging. This is a paged query.
     *
     * @remarks
     * The API operation for querying AI session history in Wanxiaozhi 2.0.
     *
     * @param request - ListAppConversationMessagesRequest
     *
     * @returns ListAppConversationMessagesResponse
     *
     * @param ListAppConversationMessagesRequest $request
     *
     * @return ListAppConversationMessagesResponse
     */
    public function listAppConversationMessages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppConversationMessagesWithOptions($request, $runtime);
    }

    /**
     * Queries a list of conversations.
     *
     * @remarks
     * Creates an AI conversation in Wanxiaozhi 2.0.
     *
     * @param request - ListAppConversationsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppConversationsResponse
     *
     * @param ListAppConversationsRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ListAppConversationsResponse
     */
    public function listAppConversationsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->botId) {
            @$query['BotId'] = $request->botId;
        }

        if (null !== $request->endModifyTime) {
            @$query['EndModifyTime'] = $request->endModifyTime;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->siteId) {
            @$query['SiteId'] = $request->siteId;
        }

        if (null !== $request->startModifyTime) {
            @$query['StartModifyTime'] = $request->startModifyTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAppConversations',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppConversationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of conversations.
     *
     * @remarks
     * Creates an AI conversation in Wanxiaozhi 2.0.
     *
     * @param request - ListAppConversationsRequest
     *
     * @returns ListAppConversationsResponse
     *
     * @param ListAppConversationsRequest $request
     *
     * @return ListAppConversationsResponse
     */
    public function listAppConversations($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppConversationsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of HTTP 301 status codes for a website.
     *
     * @param request - ListAppDomainRedirectRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppDomainRedirectRecordsResponse
     *
     * @param ListAppDomainRedirectRecordsRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return ListAppDomainRedirectRecordsResponse
     */
    public function listAppDomainRedirectRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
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
            'action' => 'ListAppDomainRedirectRecords',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppDomainRedirectRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of HTTP 301 status codes for a website.
     *
     * @param request - ListAppDomainRedirectRecordsRequest
     *
     * @returns ListAppDomainRedirectRecordsResponse
     *
     * @param ListAppDomainRedirectRecordsRequest $request
     *
     * @return ListAppDomainRedirectRecordsResponse
     */
    public function listAppDomainRedirectRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppDomainRedirectRecordsWithOptions($request, $runtime);
    }

    /**
     * Queries the domain names bound to a website.
     *
     * @param request - ListAppInstanceDomainsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppInstanceDomainsResponse
     *
     * @param ListAppInstanceDomainsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ListAppInstanceDomainsResponse
     */
    public function listAppInstanceDomainsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->domainKeyword) {
            @$query['DomainKeyword'] = $request->domainKeyword;
        }

        if (null !== $request->domainType) {
            @$query['DomainType'] = $request->domainType;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->statusQueryMode) {
            @$query['StatusQueryMode'] = $request->statusQueryMode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAppInstanceDomains',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppInstanceDomainsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the domain names bound to a website.
     *
     * @param request - ListAppInstanceDomainsRequest
     *
     * @returns ListAppInstanceDomainsResponse
     *
     * @param ListAppInstanceDomainsRequest $request
     *
     * @return ListAppInstanceDomainsResponse
     */
    public function listAppInstanceDomains($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppInstanceDomainsWithOptions($request, $runtime);
    }

    /**
     * Queries a list of application instances.
     *
     * @param tmpReq - ListAppInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppInstancesResponse
     *
     * @param ListAppInstancesRequest $tmpReq
     * @param RuntimeOptions          $runtime
     *
     * @return ListAppInstancesResponse
     */
    public function listAppInstancesWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListAppInstancesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizIds) {
            $request->bizIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizIds, 'BizIds', 'json');
        }

        if (null !== $tmpReq->statusList) {
            $request->statusListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->statusList, 'StatusList', 'json');
        }

        $query = [];
        if (null !== $request->applicationType) {
            @$query['ApplicationType'] = $request->applicationType;
        }

        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->bizIdsShrink) {
            @$query['BizIds'] = $request->bizIdsShrink;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->endTimeBegin) {
            @$query['EndTimeBegin'] = $request->endTimeBegin;
        }

        if (null !== $request->endTimeEnd) {
            @$query['EndTimeEnd'] = $request->endTimeEnd;
        }

        if (null !== $request->extend) {
            @$query['Extend'] = $request->extend;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->query) {
            @$query['Query'] = $request->query;
        }

        if (null !== $request->queryMode) {
            @$query['QueryMode'] = $request->queryMode;
        }

        if (null !== $request->statusListShrink) {
            @$query['StatusList'] = $request->statusListShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAppInstances',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of application instances.
     *
     * @param request - ListAppInstancesRequest
     *
     * @returns ListAppInstancesResponse
     *
     * @param ListAppInstancesRequest $request
     *
     * @return ListAppInstancesResponse
     */
    public function listAppInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppInstancesWithOptions($request, $runtime);
    }

    /**
     * Queries the currently valid logon methods and supported registration types for a specified instance. Phone numbers are returned in a masked format.
     *
     * @remarks
     * Applicable to cloud-native instances that support mobile phone logon. Only the instance owner or a valid channel partner associated with the instance can call this operation. If the result is empty, LoginMethods returns an empty array. This operation returns all valid records for the instance at once. Omit the reserved pagination parameters when calling this operation.
     *
     * @param request - ListAppLoginMethodsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppLoginMethodsResponse
     *
     * @param ListAppLoginMethodsRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ListAppLoginMethodsResponse
     */
    public function listAppLoginMethodsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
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
            'action' => 'ListAppLoginMethods',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppLoginMethodsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the currently valid logon methods and supported registration types for a specified instance. Phone numbers are returned in a masked format.
     *
     * @remarks
     * Applicable to cloud-native instances that support mobile phone logon. Only the instance owner or a valid channel partner associated with the instance can call this operation. If the result is empty, LoginMethods returns an empty array. This operation returns all valid records for the instance at once. Omit the reserved pagination parameters when calling this operation.
     *
     * @param request - ListAppLoginMethodsRequest
     *
     * @returns ListAppLoginMethodsResponse
     *
     * @param ListAppLoginMethodsRequest $request
     *
     * @return ListAppLoginMethodsResponse
     */
    public function listAppLoginMethods($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppLoginMethodsWithOptions($request, $runtime);
    }

    /**
     * Queries a list of coding plugin configurations.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - ListAppPluginConfigsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppPluginConfigsResponse
     *
     * @param ListAppPluginConfigsRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ListAppPluginConfigsResponse
     */
    public function listAppPluginConfigsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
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
            'action' => 'ListAppPluginConfigs',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppPluginConfigsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of coding plugin configurations.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - ListAppPluginConfigsRequest
     *
     * @returns ListAppPluginConfigsResponse
     *
     * @param ListAppPluginConfigsRequest $request
     *
     * @return ListAppPluginConfigsResponse
     */
    public function listAppPluginConfigs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppPluginConfigsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of application plugin files.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - ListAppPluginFilesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppPluginFilesResponse
     *
     * @param ListAppPluginFilesRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListAppPluginFilesResponse
     */
    public function listAppPluginFilesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pluginId) {
            @$query['PluginId'] = $request->pluginId;
        }

        if (null !== $request->pluginVersion) {
            @$query['PluginVersion'] = $request->pluginVersion;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAppPluginFiles',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppPluginFilesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of application plugin files.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - ListAppPluginFilesRequest
     *
     * @returns ListAppPluginFilesResponse
     *
     * @param ListAppPluginFilesRequest $request
     *
     * @return ListAppPluginFilesResponse
     */
    public function listAppPluginFiles($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppPluginFilesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of application plug-in versions.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - ListAppPluginVersionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppPluginVersionsResponse
     *
     * @param ListAppPluginVersionsRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListAppPluginVersionsResponse
     */
    public function listAppPluginVersionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->pluginId) {
            @$query['PluginId'] = $request->pluginId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAppPluginVersions',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppPluginVersionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of application plug-in versions.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - ListAppPluginVersionsRequest
     *
     * @returns ListAppPluginVersionsResponse
     *
     * @param ListAppPluginVersionsRequest $request
     *
     * @return ListAppPluginVersionsResponse
     */
    public function listAppPluginVersions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppPluginVersionsWithOptions($request, $runtime);
    }

    /**
     * Lists application plugins.
     *
     * @remarks
     * Retrieves the configuration information of code generation plugins.
     *
     * @param request - ListAppPluginsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppPluginsResponse
     *
     * @param ListAppPluginsRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ListAppPluginsResponse
     */
    public function listAppPluginsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->phase) {
            @$query['Phase'] = $request->phase;
        }

        if (null !== $request->platform) {
            @$query['Platform'] = $request->platform;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAppPlugins',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppPluginsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists application plugins.
     *
     * @remarks
     * Retrieves the configuration information of code generation plugins.
     *
     * @param request - ListAppPluginsRequest
     *
     * @returns ListAppPluginsResponse
     *
     * @param ListAppPluginsRequest $request
     *
     * @return ListAppPluginsResponse
     */
    public function listAppPlugins($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppPluginsWithOptions($request, $runtime);
    }

    /**
     * Queries the publish history.
     *
     * @remarks
     * Queries the application instance information.
     *
     * @param request - ListAppPublishHistoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppPublishHistoryResponse
     *
     * @param ListAppPublishHistoryRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListAppPublishHistoryResponse
     */
    public function listAppPublishHistoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->deployChannel) {
            @$query['DeployChannel'] = $request->deployChannel;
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

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->publishEnv) {
            @$query['PublishEnv'] = $request->publishEnv;
        }

        if (null !== $request->sort) {
            @$query['Sort'] = $request->sort;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->subchannel) {
            @$query['Subchannel'] = $request->subchannel;
        }

        if (null !== $request->websiteDomain) {
            @$query['WebsiteDomain'] = $request->websiteDomain;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAppPublishHistory',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppPublishHistoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the publish history.
     *
     * @remarks
     * Queries the application instance information.
     *
     * @param request - ListAppPublishHistoryRequest
     *
     * @returns ListAppPublishHistoryResponse
     *
     * @param ListAppPublishHistoryRequest $request
     *
     * @return ListAppPublishHistoryResponse
     */
    public function listAppPublishHistory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppPublishHistoryWithOptions($request, $runtime);
    }

    /**
     * Queries a list of dictionaries.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - ListAppTemplateDictsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppTemplateDictsResponse
     *
     * @param ListAppTemplateDictsRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ListAppTemplateDictsResponse
     */
    public function listAppTemplateDictsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dictType) {
            @$query['DictType'] = $request->dictType;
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
            'action' => 'ListAppTemplateDicts',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppTemplateDictsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of dictionaries.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - ListAppTemplateDictsRequest
     *
     * @returns ListAppTemplateDictsResponse
     *
     * @param ListAppTemplateDictsRequest $request
     *
     * @return ListAppTemplateDictsResponse
     */
    public function listAppTemplateDicts($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppTemplateDictsWithOptions($request, $runtime);
    }

    /**
     * Queries a list of templates.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - ListAppTemplatesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAppTemplatesResponse
     *
     * @param ListAppTemplatesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListAppTemplatesResponse
     */
    public function listAppTemplatesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appType) {
            @$query['AppType'] = $request->appType;
        }

        if (null !== $request->colorScheme) {
            @$query['ColorScheme'] = $request->colorScheme;
        }

        if (null !== $request->industry) {
            @$query['Industry'] = $request->industry;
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

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->productVersion) {
            @$query['ProductVersion'] = $request->productVersion;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAppTemplates',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAppTemplatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of templates.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - ListAppTemplatesRequest
     *
     * @returns ListAppTemplatesResponse
     *
     * @param ListAppTemplatesRequest $request
     *
     * @return ListAppTemplatesResponse
     */
    public function listAppTemplates($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAppTemplatesWithOptions($request, $runtime);
    }

    /**
     * Queries the Alipay ISV plugin configuration.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - ListIsvPaymentPluginConfigsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIsvPaymentPluginConfigsResponse
     *
     * @param ListIsvPaymentPluginConfigsRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ListIsvPaymentPluginConfigsResponse
     */
    public function listIsvPaymentPluginConfigsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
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
            'action' => 'ListIsvPaymentPluginConfigs',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListIsvPaymentPluginConfigsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Alipay ISV plugin configuration.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - ListIsvPaymentPluginConfigsRequest
     *
     * @returns ListIsvPaymentPluginConfigsResponse
     *
     * @param ListIsvPaymentPluginConfigsRequest $request
     *
     * @return ListIsvPaymentPluginConfigsResponse
     */
    public function listIsvPaymentPluginConfigs($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listIsvPaymentPluginConfigsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of application plug-ins in the marketplace.
     *
     * @remarks
     * Retrieves the configuration information of code generation plug-ins.
     *
     * @param request - ListMarketplaceAppPluginsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMarketplaceAppPluginsResponse
     *
     * @param ListMarketplaceAppPluginsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ListMarketplaceAppPluginsResponse
     */
    public function listMarketplaceAppPluginsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->platform) {
            @$query['Platform'] = $request->platform;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMarketplaceAppPlugins',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListMarketplaceAppPluginsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of application plug-ins in the marketplace.
     *
     * @remarks
     * Retrieves the configuration information of code generation plug-ins.
     *
     * @param request - ListMarketplaceAppPluginsRequest
     *
     * @returns ListMarketplaceAppPluginsResponse
     *
     * @param ListMarketplaceAppPluginsRequest $request
     *
     * @return ListMarketplaceAppPluginsResponse
     */
    public function listMarketplaceAppPlugins($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listMarketplaceAppPluginsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of application plugins.
     *
     * @remarks
     * Retrieves the configuration information of code generation plugins.
     *
     * @param request - ListMyAppPluginsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMyAppPluginsResponse
     *
     * @param ListMyAppPluginsRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ListMyAppPluginsResponse
     */
    public function listMyAppPluginsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMyAppPlugins',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListMyAppPluginsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of application plugins.
     *
     * @remarks
     * Retrieves the configuration information of code generation plugins.
     *
     * @param request - ListMyAppPluginsRequest
     *
     * @returns ListMyAppPluginsResponse
     *
     * @param ListMyAppPluginsRequest $request
     *
     * @return ListMyAppPluginsResponse
     */
    public function listMyAppPlugins($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listMyAppPluginsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of application plug-ins that you have installed.
     *
     * @remarks
     * Retrieves the configuration information of code generation plug-ins.
     *
     * @param request - ListMyInstalledAppPluginsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMyInstalledAppPluginsResponse
     *
     * @param ListMyInstalledAppPluginsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ListMyInstalledAppPluginsResponse
     */
    public function listMyInstalledAppPluginsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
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
            'action' => 'ListMyInstalledAppPlugins',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListMyInstalledAppPluginsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of application plug-ins that you have installed.
     *
     * @remarks
     * Retrieves the configuration information of code generation plug-ins.
     *
     * @param request - ListMyInstalledAppPluginsRequest
     *
     * @returns ListMyInstalledAppPluginsResponse
     *
     * @param ListMyInstalledAppPluginsRequest $request
     *
     * @return ListMyInstalledAppPluginsResponse
     */
    public function listMyInstalledAppPlugins($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listMyInstalledAppPluginsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of partner promotional activities.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - ListPromotionActivitiesForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPromotionActivitiesForPartnerResponse
     *
     * @param ListPromotionActivitiesForPartnerRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return ListPromotionActivitiesForPartnerResponse
     */
    public function listPromotionActivitiesForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->channel) {
            @$query['Channel'] = $request->channel;
        }

        if (null !== $request->employeeCode) {
            @$query['EmployeeCode'] = $request->employeeCode;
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
            'action' => 'ListPromotionActivitiesForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListPromotionActivitiesForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of partner promotional activities.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - ListPromotionActivitiesForPartnerRequest
     *
     * @returns ListPromotionActivitiesForPartnerResponse
     *
     * @param ListPromotionActivitiesForPartnerRequest $request
     *
     * @return ListPromotionActivitiesForPartnerResponse
     */
    public function listPromotionActivitiesForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listPromotionActivitiesForPartnerWithOptions($request, $runtime);
    }

    /**
     * Queries the benefit issuance records of a partner.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - ListPromotionOfferRecordsForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPromotionOfferRecordsForPartnerResponse
     *
     * @param ListPromotionOfferRecordsForPartnerRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return ListPromotionOfferRecordsForPartnerResponse
     */
    public function listPromotionOfferRecordsForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->activityCode) {
            @$query['ActivityCode'] = $request->activityCode;
        }

        if (null !== $request->belongId) {
            @$query['BelongId'] = $request->belongId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPromotionOfferRecordsForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListPromotionOfferRecordsForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the benefit issuance records of a partner.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - ListPromotionOfferRecordsForPartnerRequest
     *
     * @returns ListPromotionOfferRecordsForPartnerResponse
     *
     * @param ListPromotionOfferRecordsForPartnerRequest $request
     *
     * @return ListPromotionOfferRecordsForPartnerResponse
     */
    public function listPromotionOfferRecordsForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listPromotionOfferRecordsForPartnerWithOptions($request, $runtime);
    }

    /**
     * Queries the RBAC organization tree.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - ListRbacOrgTreeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRbacOrgTreeResponse
     *
     * @param ListRbacOrgTreeRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ListRbacOrgTreeResponse
     */
    public function listRbacOrgTreeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRbacOrgTree',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListRbacOrgTreeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the RBAC organization tree.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - ListRbacOrgTreeRequest
     *
     * @returns ListRbacOrgTreeResponse
     *
     * @param ListRbacOrgTreeRequest $request
     *
     * @return ListRbacOrgTreeResponse
     */
    public function listRbacOrgTree($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listRbacOrgTreeWithOptions($request, $runtime);
    }

    /**
     * Queries the RBAC permission list.
     *
     * @remarks
     * The API operation for creating an AI conversation in Wanxiaozhi 2.0.
     *
     * @param request - ListRbacPermissionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRbacPermissionsResponse
     *
     * @param ListRbacPermissionsRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ListRbacPermissionsResponse
     */
    public function listRbacPermissionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRbacPermissions',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListRbacPermissionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the RBAC permission list.
     *
     * @remarks
     * The API operation for creating an AI conversation in Wanxiaozhi 2.0.
     *
     * @param request - ListRbacPermissionsRequest
     *
     * @returns ListRbacPermissionsResponse
     *
     * @param ListRbacPermissionsRequest $request
     *
     * @return ListRbacPermissionsResponse
     */
    public function listRbacPermissions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listRbacPermissionsWithOptions($request, $runtime);
    }

    /**
     * Queries the RBAC role hierarchy.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - ListRbacRoleHierarchyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRbacRoleHierarchyResponse
     *
     * @param ListRbacRoleHierarchyRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ListRbacRoleHierarchyResponse
     */
    public function listRbacRoleHierarchyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRbacRoleHierarchy',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListRbacRoleHierarchyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the RBAC role hierarchy.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - ListRbacRoleHierarchyRequest
     *
     * @returns ListRbacRoleHierarchyResponse
     *
     * @param ListRbacRoleHierarchyRequest $request
     *
     * @return ListRbacRoleHierarchyResponse
     */
    public function listRbacRoleHierarchy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listRbacRoleHierarchyWithOptions($request, $runtime);
    }

    /**
     * Queries the list of RBAC roles.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - ListRbacRolesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRbacRolesResponse
     *
     * @param ListRbacRolesRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ListRbacRolesResponse
     */
    public function listRbacRolesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRbacRoles',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListRbacRolesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of RBAC roles.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - ListRbacRolesRequest
     *
     * @returns ListRbacRolesResponse
     *
     * @param ListRbacRolesRequest $request
     *
     * @return ListRbacRolesResponse
     */
    public function listRbacRoles($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listRbacRolesWithOptions($request, $runtime);
    }

    /**
     * Modifies the specifications of a website building application instance.
     *
     * @remarks
     * Modifies the specifications of a website building application instance.
     *
     * @param request - ModifyAppInstanceSpecRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyAppInstanceSpecResponse
     *
     * @param ModifyAppInstanceSpecRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return ModifyAppInstanceSpecResponse
     */
    public function modifyAppInstanceSpecWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationType) {
            @$query['ApplicationType'] = $request->applicationType;
        }

        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->deployArea) {
            @$query['DeployArea'] = $request->deployArea;
        }

        if (null !== $request->extend) {
            @$query['Extend'] = $request->extend;
        }

        if (null !== $request->paymentType) {
            @$query['PaymentType'] = $request->paymentType;
        }

        if (null !== $request->siteVersion) {
            @$query['SiteVersion'] = $request->siteVersion;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyAppInstanceSpec',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyAppInstanceSpecResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the specifications of a website building application instance.
     *
     * @remarks
     * Modifies the specifications of a website building application instance.
     *
     * @param request - ModifyAppInstanceSpecRequest
     *
     * @returns ModifyAppInstanceSpecResponse
     *
     * @param ModifyAppInstanceSpecRequest $request
     *
     * @return ModifyAppInstanceSpecResponse
     */
    public function modifyAppInstanceSpec($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyAppInstanceSpecWithOptions($request, $runtime);
    }

    /**
     * Updates an asset folder.
     *
     * @param request - ModifyMaterialDirectoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyMaterialDirectoryResponse
     *
     * @param ModifyMaterialDirectoryRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ModifyMaterialDirectoryResponse
     */
    public function modifyMaterialDirectoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyMaterialDirectory',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyMaterialDirectoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an asset folder.
     *
     * @param request - ModifyMaterialDirectoryRequest
     *
     * @returns ModifyMaterialDirectoryResponse
     *
     * @param ModifyMaterialDirectoryRequest $request
     *
     * @return ModifyMaterialDirectoryResponse
     */
    public function modifyMaterialDirectory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyMaterialDirectoryWithOptions($request, $runtime);
    }

    /**
     * Modifies a material file.
     *
     * @param request - ModifyMaterialFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyMaterialFileResponse
     *
     * @param ModifyMaterialFileRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ModifyMaterialFileResponse
     */
    public function modifyMaterialFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->fileId) {
            @$query['FileId'] = $request->fileId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyMaterialFile',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyMaterialFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies a material file.
     *
     * @param request - ModifyMaterialFileRequest
     *
     * @returns ModifyMaterialFileResponse
     *
     * @param ModifyMaterialFileRequest $request
     *
     * @return ModifyMaterialFileResponse
     */
    public function modifyMaterialFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyMaterialFileWithOptions($request, $runtime);
    }

    /**
     * Modifies the status of a material file.
     *
     * @param tmpReq - ModifyMaterialFileStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyMaterialFileStatusResponse
     *
     * @param ModifyMaterialFileStatusRequest $tmpReq
     * @param RuntimeOptions                  $runtime
     *
     * @return ModifyMaterialFileStatusResponse
     */
    public function modifyMaterialFileStatusWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ModifyMaterialFileStatusShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->fileIds) {
            $request->fileIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->fileIds, 'FileIds', 'json');
        }

        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->fileIdsShrink) {
            @$query['FileIds'] = $request->fileIdsShrink;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyMaterialFileStatus',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyMaterialFileStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the status of a material file.
     *
     * @param request - ModifyMaterialFileStatusRequest
     *
     * @returns ModifyMaterialFileStatusResponse
     *
     * @param ModifyMaterialFileStatusRequest $request
     *
     * @return ModifyMaterialFileStatusResponse
     */
    public function modifyMaterialFileStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyMaterialFileStatusWithOptions($request, $runtime);
    }

    /**
     * Moves an asset folder.
     *
     * @param request - MoveMaterialDirectoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MoveMaterialDirectoryResponse
     *
     * @param MoveMaterialDirectoryRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return MoveMaterialDirectoryResponse
     */
    public function moveMaterialDirectoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->parentDirectoryId) {
            @$query['ParentDirectoryId'] = $request->parentDirectoryId;
        }

        if (null !== $request->sortNum) {
            @$query['SortNum'] = $request->sortNum;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'MoveMaterialDirectory',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return MoveMaterialDirectoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Moves an asset folder.
     *
     * @param request - MoveMaterialDirectoryRequest
     *
     * @returns MoveMaterialDirectoryResponse
     *
     * @param MoveMaterialDirectoryRequest $request
     *
     * @return MoveMaterialDirectoryResponse
     */
    public function moveMaterialDirectory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->moveMaterialDirectoryWithOptions($request, $runtime);
    }

    /**
     * Moves asset files.
     *
     * @param tmpReq - MoveMaterialFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MoveMaterialFileResponse
     *
     * @param MoveMaterialFileRequest $tmpReq
     * @param RuntimeOptions          $runtime
     *
     * @return MoveMaterialFileResponse
     */
    public function moveMaterialFileWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new MoveMaterialFileShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->fileIds) {
            $request->fileIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->fileIds, 'FileIds', 'json');
        }

        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->fileIdsShrink) {
            @$query['FileIds'] = $request->fileIdsShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'MoveMaterialFile',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return MoveMaterialFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Moves asset files.
     *
     * @param request - MoveMaterialFileRequest
     *
     * @returns MoveMaterialFileResponse
     *
     * @param MoveMaterialFileRequest $request
     *
     * @return MoveMaterialFileResponse
     */
    public function moveMaterialFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->moveMaterialFileWithOptions($request, $runtime);
    }

    /**
     * Triggers a data change notification for administrators.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - NotifyAppNotificationForAdminRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns NotifyAppNotificationForAdminResponse
     *
     * @param NotifyAppNotificationForAdminRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return NotifyAppNotificationForAdminResponse
     */
    public function notifyAppNotificationForAdminWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->env) {
            @$query['Env'] = $request->env;
        }

        if (null !== $request->payload) {
            @$query['Payload'] = $request->payload;
        }

        if (null !== $request->sceneId) {
            @$query['SceneId'] = $request->sceneId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'NotifyAppNotificationForAdmin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return NotifyAppNotificationForAdminResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Triggers a data change notification for administrators.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - NotifyAppNotificationForAdminRequest
     *
     * @returns NotifyAppNotificationForAdminResponse
     *
     * @param NotifyAppNotificationForAdminRequest $request
     *
     * @return NotifyAppNotificationForAdminResponse
     */
    public function notifyAppNotificationForAdmin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->notifyAppNotificationForAdminWithOptions($request, $runtime);
    }

    /**
     * Takes a website offline by switching the CDN back-to-origin requests for all domain names under the site to an offline page.
     *
     * @param request - OfflineAppInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OfflineAppInstanceResponse
     *
     * @param OfflineAppInstanceRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return OfflineAppInstanceResponse
     */
    public function offlineAppInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OfflineAppInstance',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OfflineAppInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Takes a website offline by switching the CDN back-to-origin requests for all domain names under the site to an offline page.
     *
     * @param request - OfflineAppInstanceRequest
     *
     * @returns OfflineAppInstanceResponse
     *
     * @param OfflineAppInstanceRequest $request
     *
     * @return OfflineAppInstanceResponse
     */
    public function offlineAppInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->offlineAppInstanceWithOptions($request, $runtime);
    }

    /**
     * Restores a website to online status and restores the CDN back-to-origin path rewrite rules for all domain names under the site to the normal path rewrite rules.
     *
     * @param request - OnlineAppInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnlineAppInstanceResponse
     *
     * @param OnlineAppInstanceRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return OnlineAppInstanceResponse
     */
    public function onlineAppInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnlineAppInstance',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnlineAppInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Restores a website to online status and restores the CDN back-to-origin path rewrite rules for all domain names under the site to the normal path rewrite rules.
     *
     * @param request - OnlineAppInstanceRequest
     *
     * @returns OnlineAppInstanceResponse
     *
     * @param OnlineAppInstanceRequest $request
     *
     * @return OnlineAppInstanceResponse
     */
    public function onlineAppInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onlineAppInstanceWithOptions($request, $runtime);
    }

    /**
     * Operates a partner application.
     *
     * @param request - OperateAppInstanceForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OperateAppInstanceForPartnerResponse
     *
     * @param OperateAppInstanceForPartnerRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return OperateAppInstanceForPartnerResponse
     */
    public function operateAppInstanceForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->extend) {
            @$query['Extend'] = $request->extend;
        }

        if (null !== $request->operateEvent) {
            @$query['OperateEvent'] = $request->operateEvent;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OperateAppInstanceForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OperateAppInstanceForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Operates a partner application.
     *
     * @param request - OperateAppInstanceForPartnerRequest
     *
     * @returns OperateAppInstanceForPartnerResponse
     *
     * @param OperateAppInstanceForPartnerRequest $request
     *
     * @return OperateAppInstanceForPartnerResponse
     */
    public function operateAppInstanceForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->operateAppInstanceForPartnerWithOptions($request, $runtime);
    }

    /**
     * Operates application services on behalf of a partner.
     *
     * @param request - OperateAppServiceForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OperateAppServiceForPartnerResponse
     *
     * @param OperateAppServiceForPartnerRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return OperateAppServiceForPartnerResponse
     */
    public function operateAppServiceForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->extend) {
            @$query['Extend'] = $request->extend;
        }

        if (null !== $request->operateEvent) {
            @$query['OperateEvent'] = $request->operateEvent;
        }

        if (null !== $request->serviceType) {
            @$query['ServiceType'] = $request->serviceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OperateAppServiceForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OperateAppServiceForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Operates application services on behalf of a partner.
     *
     * @param request - OperateAppServiceForPartnerRequest
     *
     * @returns OperateAppServiceForPartnerResponse
     *
     * @param OperateAppServiceForPartnerRequest $request
     *
     * @return OperateAppServiceForPartnerResponse
     */
    public function operateAppServiceForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->operateAppServiceForPartnerWithOptions($request, $runtime);
    }

    /**
     * Switches the like statistics for a template.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - OperateAppTemplateLikeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OperateAppTemplateLikeResponse
     *
     * @param OperateAppTemplateLikeRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return OperateAppTemplateLikeResponse
     */
    public function operateAppTemplateLikeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->liked) {
            @$query['Liked'] = $request->liked;
        }

        if (null !== $request->templateId) {
            @$query['TemplateId'] = $request->templateId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OperateAppTemplateLike',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OperateAppTemplateLikeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Switches the like statistics for a template.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - OperateAppTemplateLikeRequest
     *
     * @returns OperateAppTemplateLikeResponse
     *
     * @param OperateAppTemplateLikeRequest $request
     *
     * @return OperateAppTemplateLikeResponse
     */
    public function operateAppTemplateLike($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->operateAppTemplateLikeWithOptions($request, $runtime);
    }

    /**
     * Retrieves the Supabase instance information for the operated resource.
     *
     * @remarks
     * The Supabase instance information for the operated resource.
     *
     * @param request - OperateSupabaseForAdminRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OperateSupabaseForAdminResponse
     *
     * @param OperateSupabaseForAdminRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return OperateSupabaseForAdminResponse
     */
    public function operateSupabaseForAdminWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->env) {
            @$query['Env'] = $request->env;
        }

        if (null !== $request->executeSql) {
            @$query['ExecuteSql'] = $request->executeSql;
        }

        if (null !== $request->operateType) {
            @$query['OperateType'] = $request->operateType;
        }

        if (null !== $request->orderByClause) {
            @$query['OrderByClause'] = $request->orderByClause;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->tableName) {
            @$query['TableName'] = $request->tableName;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        if (null !== $request->whereClause) {
            @$query['WhereClause'] = $request->whereClause;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OperateSupabaseForAdmin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OperateSupabaseForAdminResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the Supabase instance information for the operated resource.
     *
     * @remarks
     * The Supabase instance information for the operated resource.
     *
     * @param request - OperateSupabaseForAdminRequest
     *
     * @returns OperateSupabaseForAdminResponse
     *
     * @param OperateSupabaseForAdminRequest $request
     *
     * @return OperateSupabaseForAdminResponse
     */
    public function operateSupabaseForAdmin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->operateSupabaseForAdminWithOptions($request, $runtime);
    }

    /**
     * Publishes an application instance.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - PublishAppInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PublishAppInstanceResponse
     *
     * @param PublishAppInstanceRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return PublishAppInstanceResponse
     */
    public function publishAppInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->artifactDigest) {
            @$query['ArtifactDigest'] = $request->artifactDigest;
        }

        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->candidateId) {
            @$query['CandidateId'] = $request->candidateId;
        }

        if (null !== $request->deployChannel) {
            @$query['DeployChannel'] = $request->deployChannel;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->ext) {
            @$query['Ext'] = $request->ext;
        }

        if (null !== $request->idempotencyKey) {
            @$query['IdempotencyKey'] = $request->idempotencyKey;
        }

        if (null !== $request->logicalNumber) {
            @$query['LogicalNumber'] = $request->logicalNumber;
        }

        if (null !== $request->platformAppid) {
            @$query['PlatformAppid'] = $request->platformAppid;
        }

        if (null !== $request->pluginDeclarationHash) {
            @$query['PluginDeclarationHash'] = $request->pluginDeclarationHash;
        }

        if (null !== $request->privacyDraftId) {
            @$query['PrivacyDraftId'] = $request->privacyDraftId;
        }

        if (null !== $request->privacyRevision) {
            @$query['PrivacyRevision'] = $request->privacyRevision;
        }

        if (null !== $request->publishNumber) {
            @$query['PublishNumber'] = $request->publishNumber;
        }

        if (null !== $request->publishOrderId) {
            @$query['PublishOrderId'] = $request->publishOrderId;
        }

        if (null !== $request->uploadSequence) {
            @$query['UploadSequence'] = $request->uploadSequence;
        }

        if (null !== $request->weappAction) {
            @$query['WeappAction'] = $request->weappAction;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PublishAppInstance',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PublishAppInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Publishes an application instance.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - PublishAppInstanceRequest
     *
     * @returns PublishAppInstanceResponse
     *
     * @param PublishAppInstanceRequest $request
     *
     * @return PublishAppInstanceResponse
     */
    public function publishAppInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->publishAppInstanceWithOptions($request, $runtime);
    }

    /**
     * Pushes resource metering data.
     *
     * @remarks
     * Queries the Supabase instance information associated with the resource.
     *
     * @param request - PushResourceMeasureRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PushResourceMeasureResponse
     *
     * @param PushResourceMeasureRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return PushResourceMeasureResponse
     */
    public function pushResourceMeasureWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->amount) {
            @$query['Amount'] = $request->amount;
        }

        if (null !== $request->belongId) {
            @$query['BelongId'] = $request->belongId;
        }

        if (null !== $request->belongIdType) {
            @$query['BelongIdType'] = $request->belongIdType;
        }

        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->measureData) {
            @$query['MeasureData'] = $request->measureData;
        }

        if (null !== $request->metaData) {
            @$query['MetaData'] = $request->metaData;
        }

        if (null !== $request->resourceCode) {
            @$query['ResourceCode'] = $request->resourceCode;
        }

        if (null !== $request->usageKey) {
            @$query['UsageKey'] = $request->usageKey;
        }

        if (null !== $request->useTime) {
            @$query['UseTime'] = $request->useTime;
        }

        if (null !== $request->useType) {
            @$query['UseType'] = $request->useType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PushResourceMeasure',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PushResourceMeasureResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Pushes resource metering data.
     *
     * @remarks
     * Queries the Supabase instance information associated with the resource.
     *
     * @param request - PushResourceMeasureRequest
     *
     * @returns PushResourceMeasureResponse
     *
     * @param PushResourceMeasureRequest $request
     *
     * @return PushResourceMeasureResponse
     */
    public function pushResourceMeasure($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->pushResourceMeasureWithOptions($request, $runtime);
    }

    /**
     * Queries site content records.
     *
     * @param tmpReq - QueryAppDatabaseRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryAppDatabaseRecordsResponse
     *
     * @param QueryAppDatabaseRecordsRequest $tmpReq
     * @param RuntimeOptions                 $runtime
     *
     * @return QueryAppDatabaseRecordsResponse
     */
    public function queryAppDatabaseRecordsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new QueryAppDatabaseRecordsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->cursor) {
            $request->cursorShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->cursor, 'Cursor', 'json');
        }

        if (null !== $tmpReq->filters) {
            $request->filtersShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filters, 'Filters', 'json');
        }

        if (null !== $tmpReq->include) {
            $request->includeShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->include, 'Include', 'json');
        }

        if (null !== $tmpReq->orderBy) {
            $request->orderByShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->orderBy, 'OrderBy', 'json');
        }

        if (null !== $tmpReq->select) {
            $request->selectShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->select, 'Select', 'json');
        }

        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->includeDeleted) {
            @$query['IncludeDeleted'] = $request->includeDeleted;
        }

        if (null !== $request->includeDeletedChildren) {
            @$query['IncludeDeletedChildren'] = $request->includeDeletedChildren;
        }

        if (null !== $request->needTotal) {
            @$query['NeedTotal'] = $request->needTotal;
        }

        if (null !== $request->page) {
            @$query['Page'] = $request->page;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->paginationMode) {
            @$query['PaginationMode'] = $request->paginationMode;
        }

        if (null !== $request->table) {
            @$query['Table'] = $request->table;
        }

        $body = [];
        if (null !== $request->cursorShrink) {
            @$body['Cursor'] = $request->cursorShrink;
        }

        if (null !== $request->filtersShrink) {
            @$body['Filters'] = $request->filtersShrink;
        }

        if (null !== $request->includeShrink) {
            @$body['Include'] = $request->includeShrink;
        }

        if (null !== $request->orderByShrink) {
            @$body['OrderBy'] = $request->orderByShrink;
        }

        if (null !== $request->selectShrink) {
            @$body['Select'] = $request->selectShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryAppDatabaseRecords',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryAppDatabaseRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries site content records.
     *
     * @param request - QueryAppDatabaseRecordsRequest
     *
     * @returns QueryAppDatabaseRecordsResponse
     *
     * @param QueryAppDatabaseRecordsRequest $request
     *
     * @return QueryAppDatabaseRecordsResponse
     */
    public function queryAppDatabaseRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryAppDatabaseRecordsWithOptions($request, $runtime);
    }

    /**
     * Queries the acquisition details of inspiration points, including the list of quota accounts and their expiration status.
     *
     * @remarks
     * Queries the Supabase instance information corresponding to the resource.
     *
     * @param request - QueryInspirationAccountDetailsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryInspirationAccountDetailsResponse
     *
     * @param QueryInspirationAccountDetailsRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return QueryInspirationAccountDetailsResponse
     */
    public function queryInspirationAccountDetailsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->sourceType) {
            @$query['SourceType'] = $request->sourceType;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryInspirationAccountDetails',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryInspirationAccountDetailsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the acquisition details of inspiration points, including the list of quota accounts and their expiration status.
     *
     * @remarks
     * Queries the Supabase instance information corresponding to the resource.
     *
     * @param request - QueryInspirationAccountDetailsRequest
     *
     * @returns QueryInspirationAccountDetailsResponse
     *
     * @param QueryInspirationAccountDetailsRequest $request
     *
     * @return QueryInspirationAccountDetailsResponse
     */
    public function queryInspirationAccountDetails($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryInspirationAccountDetailsWithOptions($request, $runtime);
    }

    /**
     * Queries the overview of the inspiration credits balance.
     *
     * @remarks
     * Queries the information about the Supabase instance associated with the resource.
     *
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryInspirationBalanceResponse
     *
     * @param RuntimeOptions $runtime
     *
     * @return QueryInspirationBalanceResponse
     */
    public function queryInspirationBalanceWithOptions($runtime)
    {
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'QueryInspirationBalance',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryInspirationBalanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the overview of the inspiration credits balance.
     *
     * @remarks
     * Queries the information about the Supabase instance associated with the resource.
     *
     * @returns QueryInspirationBalanceResponse
     *
     * @return QueryInspirationBalanceResponse
     */
    public function queryInspirationBalance()
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryInspirationBalanceWithOptions($runtime);
    }

    /**
     * Queries the inspiration value for service providers.
     *
     * @param request - QueryInspirationBalanceForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryInspirationBalanceForPartnerResponse
     *
     * @param QueryInspirationBalanceForPartnerRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return QueryInspirationBalanceForPartnerResponse
     */
    public function queryInspirationBalanceForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->belongId) {
            @$query['BelongId'] = $request->belongId;
        }

        if (null !== $request->belongIdType) {
            @$query['BelongIdType'] = $request->belongIdType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryInspirationBalanceForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryInspirationBalanceForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the inspiration value for service providers.
     *
     * @param request - QueryInspirationBalanceForPartnerRequest
     *
     * @returns QueryInspirationBalanceForPartnerResponse
     *
     * @param QueryInspirationBalanceForPartnerRequest $request
     *
     * @return QueryInspirationBalanceForPartnerResponse
     */
    public function queryInspirationBalanceForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryInspirationBalanceForPartnerWithOptions($request, $runtime);
    }

    /**
     * Queries the consumption details of inspiration credits.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - QueryInspirationConsumeRecordsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryInspirationConsumeRecordsResponse
     *
     * @param QueryInspirationConsumeRecordsRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return QueryInspirationConsumeRecordsResponse
     */
    public function queryInspirationConsumeRecordsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->sceneName) {
            @$query['SceneName'] = $request->sceneName;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryInspirationConsumeRecords',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryInspirationConsumeRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the consumption details of inspiration credits.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - QueryInspirationConsumeRecordsRequest
     *
     * @returns QueryInspirationConsumeRecordsResponse
     *
     * @param QueryInspirationConsumeRecordsRequest $request
     *
     * @return QueryInspirationConsumeRecordsResponse
     */
    public function queryInspirationConsumeRecords($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryInspirationConsumeRecordsWithOptions($request, $runtime);
    }

    /**
     * Queries the asset folder tree.
     *
     * @param request - QueryMaterialDirectoryTreeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryMaterialDirectoryTreeResponse
     *
     * @param QueryMaterialDirectoryTreeRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return QueryMaterialDirectoryTreeResponse
     */
    public function queryMaterialDirectoryTreeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->hiddenPublic) {
            @$query['HiddenPublic'] = $request->hiddenPublic;
        }

        if (null !== $request->root) {
            @$query['Root'] = $request->root;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryMaterialDirectoryTree',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryMaterialDirectoryTreeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the asset folder tree.
     *
     * @param request - QueryMaterialDirectoryTreeRequest
     *
     * @returns QueryMaterialDirectoryTreeResponse
     *
     * @param QueryMaterialDirectoryTreeRequest $request
     *
     * @return QueryMaterialDirectoryTreeResponse
     */
    public function queryMaterialDirectoryTree($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryMaterialDirectoryTreeWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an asset file.
     *
     * @param request - QueryMaterialFileDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryMaterialFileDetailResponse
     *
     * @param QueryMaterialFileDetailRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return QueryMaterialFileDetailResponse
     */
    public function queryMaterialFileDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->fileId) {
            @$query['FileId'] = $request->fileId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryMaterialFileDetail',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryMaterialFileDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an asset file.
     *
     * @param request - QueryMaterialFileDetailRequest
     *
     * @returns QueryMaterialFileDetailResponse
     *
     * @param QueryMaterialFileDetailRequest $request
     *
     * @return QueryMaterialFileDetailResponse
     */
    public function queryMaterialFileDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryMaterialFileDetailWithOptions($request, $runtime);
    }

    /**
     * Queries a list of asset files.
     *
     * @param tmpReq - QueryMaterialFileListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryMaterialFileListResponse
     *
     * @param QueryMaterialFileListRequest $tmpReq
     * @param RuntimeOptions               $runtime
     *
     * @return QueryMaterialFileListResponse
     */
    public function queryMaterialFileListWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new QueryMaterialFileListShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->statusList) {
            $request->statusListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->statusList, 'StatusList', 'json');
        }

        if (null !== $tmpReq->suffixList) {
            $request->suffixListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->suffixList, 'SuffixList', 'json');
        }

        if (null !== $tmpReq->typeList) {
            $request->typeListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->typeList, 'TypeList', 'json');
        }

        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->maxFileSize) {
            @$query['MaxFileSize'] = $request->maxFileSize;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->minFileSize) {
            @$query['MinFileSize'] = $request->minFileSize;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->statusListShrink) {
            @$query['StatusList'] = $request->statusListShrink;
        }

        if (null !== $request->suffixListShrink) {
            @$query['SuffixList'] = $request->suffixListShrink;
        }

        if (null !== $request->typeListShrink) {
            @$query['TypeList'] = $request->typeListShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryMaterialFileList',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryMaterialFileListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of asset files.
     *
     * @param request - QueryMaterialFileListRequest
     *
     * @returns QueryMaterialFileListResponse
     *
     * @param QueryMaterialFileListRequest $request
     *
     * @return QueryMaterialFileListResponse
     */
    public function queryMaterialFileList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryMaterialFileListWithOptions($request, $runtime);
    }

    /**
     * Queries the file overview.
     *
     * @param tmpReq - QueryMaterialFileSummaryInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryMaterialFileSummaryInfoResponse
     *
     * @param QueryMaterialFileSummaryInfoRequest $tmpReq
     * @param RuntimeOptions                      $runtime
     *
     * @return QueryMaterialFileSummaryInfoResponse
     */
    public function queryMaterialFileSummaryInfoWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new QueryMaterialFileSummaryInfoShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->statusList) {
            $request->statusListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->statusList, 'StatusList', 'json');
        }

        if (null !== $tmpReq->typeList) {
            $request->typeListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->typeList, 'TypeList', 'json');
        }

        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->statusListShrink) {
            @$query['StatusList'] = $request->statusListShrink;
        }

        if (null !== $request->typeListShrink) {
            @$query['TypeList'] = $request->typeListShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryMaterialFileSummaryInfo',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryMaterialFileSummaryInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the file overview.
     *
     * @param request - QueryMaterialFileSummaryInfoRequest
     *
     * @returns QueryMaterialFileSummaryInfoResponse
     *
     * @param QueryMaterialFileSummaryInfoRequest $request
     *
     * @return QueryMaterialFileSummaryInfoResponse
     */
    public function queryMaterialFileSummaryInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryMaterialFileSummaryInfoWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a material generation task.
     *
     * @param request - QueryMaterialTaskDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryMaterialTaskDetailResponse
     *
     * @param QueryMaterialTaskDetailRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return QueryMaterialTaskDetailResponse
     */
    public function queryMaterialTaskDetailWithOptions($request, $runtime)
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
            'action' => 'QueryMaterialTaskDetail',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryMaterialTaskDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a material generation task.
     *
     * @param request - QueryMaterialTaskDetailRequest
     *
     * @returns QueryMaterialTaskDetailResponse
     *
     * @param QueryMaterialTaskDetailRequest $request
     *
     * @return QueryMaterialTaskDetailResponse
     */
    public function queryMaterialTaskDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryMaterialTaskDetailWithOptions($request, $runtime);
    }

    /**
     * Queries the list of material generation tasks.
     *
     * @remarks
     * Queries the list of material generation tasks.
     *
     * @param tmpReq - QueryMaterialTaskListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryMaterialTaskListResponse
     *
     * @param QueryMaterialTaskListRequest $tmpReq
     * @param RuntimeOptions               $runtime
     *
     * @return QueryMaterialTaskListResponse
     */
    public function queryMaterialTaskListWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new QueryMaterialTaskListShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->statusList) {
            $request->statusListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->statusList, 'StatusList', 'json');
        }

        if (null !== $tmpReq->taskTypeList) {
            $request->taskTypeListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->taskTypeList, 'TaskTypeList', 'json');
        }

        $query = [];
        if (null !== $request->bizGroupId) {
            @$query['BizGroupId'] = $request->bizGroupId;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->statusListShrink) {
            @$query['StatusList'] = $request->statusListShrink;
        }

        if (null !== $request->taskTypeListShrink) {
            @$query['TaskTypeList'] = $request->taskTypeListShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryMaterialTaskList',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryMaterialTaskListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of material generation tasks.
     *
     * @remarks
     * Queries the list of material generation tasks.
     *
     * @param request - QueryMaterialTaskListRequest
     *
     * @returns QueryMaterialTaskListResponse
     *
     * @param QueryMaterialTaskListRequest $request
     *
     * @return QueryMaterialTaskListResponse
     */
    public function queryMaterialTaskList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryMaterialTaskListWithOptions($request, $runtime);
    }

    /**
     * Queries a single RBAC role.
     *
     * @remarks
     * Queries the information about an application instance.
     *
     * @param request - QueryRbacRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryRbacRoleResponse
     *
     * @param QueryRbacRoleRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return QueryRbacRoleResponse
     */
    public function queryRbacRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->roleId) {
            @$query['RoleId'] = $request->roleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryRbacRole',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryRbacRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a single RBAC role.
     *
     * @remarks
     * Queries the information about an application instance.
     *
     * @param request - QueryRbacRoleRequest
     *
     * @returns QueryRbacRoleResponse
     *
     * @param QueryRbacRoleRequest $request
     *
     * @return QueryRbacRoleResponse
     */
    public function queryRbacRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryRbacRoleWithOptions($request, $runtime);
    }

    /**
     * Queries the list of role permissions.
     *
     * @remarks
     * Creates an AI session in Wanxiaozhi 2.0.
     *
     * @param request - QueryRbacRolePermissionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryRbacRolePermissionsResponse
     *
     * @param QueryRbacRolePermissionsRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return QueryRbacRolePermissionsResponse
     */
    public function queryRbacRolePermissionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->roleId) {
            @$query['RoleId'] = $request->roleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryRbacRolePermissions',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryRbacRolePermissionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of role permissions.
     *
     * @remarks
     * Creates an AI session in Wanxiaozhi 2.0.
     *
     * @param request - QueryRbacRolePermissionsRequest
     *
     * @returns QueryRbacRolePermissionsResponse
     *
     * @param QueryRbacRolePermissionsRequest $request
     *
     * @return QueryRbacRolePermissionsResponse
     */
    public function queryRbacRolePermissions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryRbacRolePermissionsWithOptions($request, $runtime);
    }

    /**
     * Queries user role bindings.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - QueryRbacUserRolesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryRbacUserRolesResponse
     *
     * @param QueryRbacUserRolesRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return QueryRbacUserRolesResponse
     */
    public function queryRbacUserRolesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->applicationUserId) {
            @$query['ApplicationUserId'] = $request->applicationUserId;
        }

        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryRbacUserRoles',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryRbacUserRolesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries user role bindings.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - QueryRbacUserRolesRequest
     *
     * @returns QueryRbacUserRolesResponse
     *
     * @param QueryRbacUserRolesRequest $request
     *
     * @return QueryRbacUserRolesResponse
     */
    public function queryRbacUserRoles($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryRbacUserRolesWithOptions($request, $runtime);
    }

    /**
     * Queries the authentication configuration of the Supabase instance associated with the resource.
     *
     * @remarks
     * Queries the authentication configuration of the Supabase instance associated with the resource.
     *
     * @param request - QuerySupabaseAuthConfigsForAdminRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QuerySupabaseAuthConfigsForAdminResponse
     *
     * @param QuerySupabaseAuthConfigsForAdminRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return QuerySupabaseAuthConfigsForAdminResponse
     */
    public function querySupabaseAuthConfigsForAdminWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->authType) {
            @$query['AuthType'] = $request->authType;
        }

        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->env) {
            @$query['Env'] = $request->env;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QuerySupabaseAuthConfigsForAdmin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QuerySupabaseAuthConfigsForAdminResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the authentication configuration of the Supabase instance associated with the resource.
     *
     * @remarks
     * Queries the authentication configuration of the Supabase instance associated with the resource.
     *
     * @param request - QuerySupabaseAuthConfigsForAdminRequest
     *
     * @returns QuerySupabaseAuthConfigsForAdminResponse
     *
     * @param QuerySupabaseAuthConfigsForAdminRequest $request
     *
     * @return QuerySupabaseAuthConfigsForAdminResponse
     */
    public function querySupabaseAuthConfigsForAdmin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->querySupabaseAuthConfigsForAdminWithOptions($request, $runtime);
    }

    /**
     * Queries the configuration information of the Supabase instance associated with a resource.
     *
     * @remarks
     * Queries the configuration information of the Supabase instance associated with a resource.
     *
     * @param request - QuerySupabaseConfigsForAdminRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QuerySupabaseConfigsForAdminResponse
     *
     * @param QuerySupabaseConfigsForAdminRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return QuerySupabaseConfigsForAdminResponse
     */
    public function querySupabaseConfigsForAdminWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->env) {
            @$query['Env'] = $request->env;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QuerySupabaseConfigsForAdmin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QuerySupabaseConfigsForAdminResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the configuration information of the Supabase instance associated with a resource.
     *
     * @remarks
     * Queries the configuration information of the Supabase instance associated with a resource.
     *
     * @param request - QuerySupabaseConfigsForAdminRequest
     *
     * @returns QuerySupabaseConfigsForAdminResponse
     *
     * @param QuerySupabaseConfigsForAdminRequest $request
     *
     * @return QuerySupabaseConfigsForAdminResponse
     */
    public function querySupabaseConfigsForAdmin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->querySupabaseConfigsForAdminWithOptions($request, $runtime);
    }

    /**
     * Queries the Supabase instance information associated with a resource.
     *
     * @remarks
     * Queries the Supabase instance information associated with a resource.
     *
     * @param request - QuerySupabaseInstanceInfoForAdminRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QuerySupabaseInstanceInfoForAdminResponse
     *
     * @param QuerySupabaseInstanceInfoForAdminRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return QuerySupabaseInstanceInfoForAdminResponse
     */
    public function querySupabaseInstanceInfoForAdminWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->env) {
            @$query['Env'] = $request->env;
        }

        if (null !== $request->orderColumn) {
            @$query['OrderColumn'] = $request->orderColumn;
        }

        if (null !== $request->orderType) {
            @$query['OrderType'] = $request->orderType;
        }

        if (null !== $request->pageNum) {
            @$query['PageNum'] = $request->pageNum;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QuerySupabaseInstanceInfoForAdmin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QuerySupabaseInstanceInfoForAdminResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Supabase instance information associated with a resource.
     *
     * @remarks
     * Queries the Supabase instance information associated with a resource.
     *
     * @param request - QuerySupabaseInstanceInfoForAdminRequest
     *
     * @returns QuerySupabaseInstanceInfoForAdminResponse
     *
     * @param QuerySupabaseInstanceInfoForAdminRequest $request
     *
     * @return QuerySupabaseInstanceInfoForAdminResponse
     */
    public function querySupabaseInstanceInfoForAdmin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->querySupabaseInstanceInfoForAdminWithOptions($request, $runtime);
    }

    /**
     * Reconnects to an AI conversation.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - ReconnectAppChatRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReconnectAppChatResponse
     *
     * @param ReconnectAppChatRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ReconnectAppChatResponse
     */
    public function reconnectAppChatWithSSE($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->chatId) {
            @$body['ChatId'] = $request->chatId;
        }

        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->lastEventId) {
            @$body['LastEventId'] = $request->lastEventId;
        }

        if (null !== $request->latestMessageCreateTime) {
            @$body['LatestMessageCreateTime'] = $request->latestMessageCreateTime;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ReconnectAppChat',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'string',
        ]);
        $sseResp = $this->callSSEApi($params, $req, $runtime);

        foreach ($sseResp as $resp) {
            if (null !== $resp->event && null !== $resp->event->data) {
                $data = $resp->event->data;

                yield ReconnectAppChatResponse::fromMap([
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
     * Reconnects to an AI conversation.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - ReconnectAppChatRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReconnectAppChatResponse
     *
     * @param ReconnectAppChatRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return ReconnectAppChatResponse
     */
    public function reconnectAppChatWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->chatId) {
            @$body['ChatId'] = $request->chatId;
        }

        if (null !== $request->conversationId) {
            @$body['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->lastEventId) {
            @$body['LastEventId'] = $request->lastEventId;
        }

        if (null !== $request->latestMessageCreateTime) {
            @$body['LatestMessageCreateTime'] = $request->latestMessageCreateTime;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ReconnectAppChat',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'string',
        ]);

        return ReconnectAppChatResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Reconnects to an AI conversation.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - ReconnectAppChatRequest
     *
     * @returns ReconnectAppChatResponse
     *
     * @param ReconnectAppChatRequest $request
     *
     * @return ReconnectAppChatResponse
     */
    public function reconnectAppChat($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->reconnectAppChatWithOptions($request, $runtime);
    }

    /**
     * Refreshes the logon-free ticket for a website builder instance.
     *
     * @param request - RefreshAppInstanceTicketRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RefreshAppInstanceTicketResponse
     *
     * @param RefreshAppInstanceTicketRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return RefreshAppInstanceTicketResponse
     */
    public function refreshAppInstanceTicketWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->token) {
            @$query['Token'] = $request->token;
        }

        if (null !== $request->uuid) {
            @$query['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RefreshAppInstanceTicket',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RefreshAppInstanceTicketResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Refreshes the logon-free ticket for a website builder instance.
     *
     * @param request - RefreshAppInstanceTicketRequest
     *
     * @returns RefreshAppInstanceTicketResponse
     *
     * @param RefreshAppInstanceTicketRequest $request
     *
     * @return RefreshAppInstanceTicketResponse
     */
    public function refreshAppInstanceTicket($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->refreshAppInstanceTicketWithOptions($request, $runtime);
    }

    /**
     * Issues a refund for a channel partner\\"s website building service.
     *
     * @param request - RefundAppInstanceForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RefundAppInstanceForPartnerResponse
     *
     * @param RefundAppInstanceForPartnerRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return RefundAppInstanceForPartnerResponse
     */
    public function refundAppInstanceForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->refundReason) {
            @$query['RefundReason'] = $request->refundReason;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RefundAppInstanceForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RefundAppInstanceForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Issues a refund for a channel partner\\"s website building service.
     *
     * @param request - RefundAppInstanceForPartnerRequest
     *
     * @returns RefundAppInstanceForPartnerResponse
     *
     * @param RefundAppInstanceForPartnerRequest $request
     *
     * @return RefundAppInstanceForPartnerResponse
     */
    public function refundAppInstanceForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->refundAppInstanceForPartnerWithOptions($request, $runtime);
    }

    /**
     * Removes a logon method from a specified instance by logon method ID and returns whether the removal was successful.
     *
     * @remarks
     * Applies to cloud-native instances that support mobile phone number logon. Only the instance owner or a valid channel partner associated with the instance can call this operation. You can obtain the LoginMethodId from AddAppLoginMethod or ListAppLoginMethods. If the record no longer exists, Removed is false. When you retry the same request, use the same ClientToken to return the original processing result.
     *
     * @param request - RemoveAppLoginMethodRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveAppLoginMethodResponse
     *
     * @param RemoveAppLoginMethodRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return RemoveAppLoginMethodResponse
     */
    public function removeAppLoginMethodWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->loginMethodId) {
            @$query['LoginMethodId'] = $request->loginMethodId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveAppLoginMethod',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveAppLoginMethodResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes a logon method from a specified instance by logon method ID and returns whether the removal was successful.
     *
     * @remarks
     * Applies to cloud-native instances that support mobile phone number logon. Only the instance owner or a valid channel partner associated with the instance can call this operation. You can obtain the LoginMethodId from AddAppLoginMethod or ListAppLoginMethods. If the record no longer exists, Removed is false. When you retry the same request, use the same ClientToken to return the original processing result.
     *
     * @param request - RemoveAppLoginMethodRequest
     *
     * @returns RemoveAppLoginMethodResponse
     *
     * @param RemoveAppLoginMethodRequest $request
     *
     * @return RemoveAppLoginMethodResponse
     */
    public function removeAppLoginMethod($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeAppLoginMethodWithOptions($request, $runtime);
    }

    /**
     * Removes the RBAC role hierarchy.
     *
     * @remarks
     * Queries the application instance information.
     *
     * @param request - RemoveRbacRoleHierarchyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveRbacRoleHierarchyResponse
     *
     * @param RemoveRbacRoleHierarchyRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return RemoveRbacRoleHierarchyResponse
     */
    public function removeRbacRoleHierarchyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->childRoleId) {
            @$query['ChildRoleId'] = $request->childRoleId;
        }

        if (null !== $request->parentRoleId) {
            @$query['ParentRoleId'] = $request->parentRoleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveRbacRoleHierarchy',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveRbacRoleHierarchyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes the RBAC role hierarchy.
     *
     * @remarks
     * Queries the application instance information.
     *
     * @param request - RemoveRbacRoleHierarchyRequest
     *
     * @returns RemoveRbacRoleHierarchyResponse
     *
     * @param RemoveRbacRoleHierarchyRequest $request
     *
     * @return RemoveRbacRoleHierarchyResponse
     */
    public function removeRbacRoleHierarchy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeRbacRoleHierarchyWithOptions($request, $runtime);
    }

    /**
     * Renews a website builder application instance.
     *
     * @param request - RenewAppInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RenewAppInstanceResponse
     *
     * @param RenewAppInstanceRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return RenewAppInstanceResponse
     */
    public function renewAppInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->duration) {
            @$query['Duration'] = $request->duration;
        }

        if (null !== $request->extend) {
            @$query['Extend'] = $request->extend;
        }

        if (null !== $request->paymentType) {
            @$query['PaymentType'] = $request->paymentType;
        }

        if (null !== $request->pricingCycle) {
            @$query['PricingCycle'] = $request->pricingCycle;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RenewAppInstance',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RenewAppInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Renews a website builder application instance.
     *
     * @param request - RenewAppInstanceRequest
     *
     * @returns RenewAppInstanceResponse
     *
     * @param RenewAppInstanceRequest $request
     *
     * @return RenewAppInstanceResponse
     */
    public function renewAppInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->renewAppInstanceWithOptions($request, $runtime);
    }

    /**
     * Renews or refreshes a sandbox environment.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - RenewAppSandboxRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RenewAppSandboxResponse
     *
     * @param RenewAppSandboxRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return RenewAppSandboxResponse
     */
    public function renewAppSandboxWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->conversationId) {
            @$query['ConversationId'] = $request->conversationId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RenewAppSandbox',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RenewAppSandboxResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Renews or refreshes a sandbox environment.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - RenewAppSandboxRequest
     *
     * @returns RenewAppSandboxResponse
     *
     * @param RenewAppSandboxRequest $request
     *
     * @return RenewAppSandboxResponse
     */
    public function renewAppSandbox($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->renewAppSandboxWithOptions($request, $runtime);
    }

    /**
     * Reports the publishing result.
     *
     * @remarks
     * Reports the publishing result.
     *
     * @param request - ReportChannelPublishResultRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReportChannelPublishResultResponse
     *
     * @param ReportChannelPublishResultRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ReportChannelPublishResultResponse
     */
    public function reportChannelPublishResultWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->channelAccountName) {
            @$query['ChannelAccountName'] = $request->channelAccountName;
        }

        if (null !== $request->draftId) {
            @$query['DraftId'] = $request->draftId;
        }

        if (null !== $request->externalId) {
            @$query['ExternalId'] = $request->externalId;
        }

        if (null !== $request->externalUrl) {
            @$query['ExternalUrl'] = $request->externalUrl;
        }

        if (null !== $request->failReason) {
            @$query['FailReason'] = $request->failReason;
        }

        if (null !== $request->success) {
            @$query['Success'] = $request->success;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReportChannelPublishResult',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReportChannelPublishResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Reports the publishing result.
     *
     * @remarks
     * Reports the publishing result.
     *
     * @param request - ReportChannelPublishResultRequest
     *
     * @returns ReportChannelPublishResultResponse
     *
     * @param ReportChannelPublishResultRequest $request
     *
     * @return ReportChannelPublishResultResponse
     */
    public function reportChannelPublishResult($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->reportChannelPublishResultWithOptions($request, $runtime);
    }

    /**
     * Submits the generation target based on the application and task identifiers. Returns a registration, conflict, or rejection result.
     *
     * @remarks
     * Only authorized partner services can call this operation. ProviderAppId must be bound to the BizId in the current environment. If the same application and task report the same instance and target again, RECEIVED is returned. If the target or instance conflicts, CONFLICT is returned. EventId is used to track the submission event.
     *
     * @param request - ReportGenerationTargetRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReportGenerationTargetResponse
     *
     * @param ReportGenerationTargetRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ReportGenerationTargetResponse
     */
    public function reportGenerationTargetWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->eventId) {
            @$query['EventId'] = $request->eventId;
        }

        if (null !== $request->generationTarget) {
            @$query['GenerationTarget'] = $request->generationTarget;
        }

        if (null !== $request->providerAppId) {
            @$query['ProviderAppId'] = $request->providerAppId;
        }

        if (null !== $request->providerTaskId) {
            @$query['ProviderTaskId'] = $request->providerTaskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReportGenerationTarget',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReportGenerationTargetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits the generation target based on the application and task identifiers. Returns a registration, conflict, or rejection result.
     *
     * @remarks
     * Only authorized partner services can call this operation. ProviderAppId must be bound to the BizId in the current environment. If the same application and task report the same instance and target again, RECEIVED is returned. If the target or instance conflicts, CONFLICT is returned. EventId is used to track the submission event.
     *
     * @param request - ReportGenerationTargetRequest
     *
     * @returns ReportGenerationTargetResponse
     *
     * @param ReportGenerationTargetRequest $request
     *
     * @return ReportGenerationTargetResponse
     */
    public function reportGenerationTarget($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->reportGenerationTargetWithOptions($request, $runtime);
    }

    /**
     * Retries publishing.
     *
     * @remarks
     * Retries publishing.
     *
     * @param request - RetryChannelPublishRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RetryChannelPublishResponse
     *
     * @param RetryChannelPublishRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return RetryChannelPublishResponse
     */
    public function retryChannelPublishWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->draftId) {
            @$query['DraftId'] = $request->draftId;
        }

        if (null !== $request->expectedWebsiteDraftVersion) {
            @$query['ExpectedWebsiteDraftVersion'] = $request->expectedWebsiteDraftVersion;
        }

        if (null !== $request->websiteId) {
            @$query['WebsiteId'] = $request->websiteId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RetryChannelPublish',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RetryChannelPublishResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retries publishing.
     *
     * @remarks
     * Retries publishing.
     *
     * @param request - RetryChannelPublishRequest
     *
     * @returns RetryChannelPublishResponse
     *
     * @param RetryChannelPublishRequest $request
     *
     * @return RetryChannelPublishResponse
     */
    public function retryChannelPublish($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->retryChannelPublishWithOptions($request, $runtime);
    }

    /**
     * Revokes a user role.
     *
     * @remarks
     * Wanxiaozhi 2.0 AI conversation.
     *
     * @param request - RevokeRbacUserRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RevokeRbacUserRoleResponse
     *
     * @param RevokeRbacUserRoleRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return RevokeRbacUserRoleResponse
     */
    public function revokeRbacUserRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->userRoleData) {
            @$query['UserRoleData'] = $request->userRoleData;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RevokeRbacUserRole',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RevokeRbacUserRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Revokes a user role.
     *
     * @remarks
     * Wanxiaozhi 2.0 AI conversation.
     *
     * @param request - RevokeRbacUserRoleRequest
     *
     * @returns RevokeRbacUserRoleResponse
     *
     * @param RevokeRbacUserRoleRequest $request
     *
     * @return RevokeRbacUserRoleResponse
     */
    public function revokeRbacUserRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->revokeRbacUserRoleWithOptions($request, $runtime);
    }

    /**
     * Rewrites the title using AI.
     *
     * @remarks
     * Rewrites the channel title.
     *
     * @param request - RewriteChannelTitleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RewriteChannelTitleResponse
     *
     * @param RewriteChannelTitleRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return RewriteChannelTitleResponse
     */
    public function rewriteChannelTitleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->draftId) {
            @$query['DraftId'] = $request->draftId;
        }

        if (null !== $request->expectedWebsiteDraftVersion) {
            @$query['ExpectedWebsiteDraftVersion'] = $request->expectedWebsiteDraftVersion;
        }

        if (null !== $request->userRequirement) {
            @$query['UserRequirement'] = $request->userRequirement;
        }

        if (null !== $request->websiteId) {
            @$query['WebsiteId'] = $request->websiteId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RewriteChannelTitle',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RewriteChannelTitleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Rewrites the title using AI.
     *
     * @remarks
     * Rewrites the channel title.
     *
     * @param request - RewriteChannelTitleRequest
     *
     * @returns RewriteChannelTitleResponse
     *
     * @param RewriteChannelTitleRequest $request
     *
     * @return RewriteChannelTitleResponse
     */
    public function rewriteChannelTitle($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->rewriteChannelTitleWithOptions($request, $runtime);
    }

    /**
     * Rolls back a code snapshot.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - RollbackAppCodeSnapshotRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RollbackAppCodeSnapshotResponse
     *
     * @param RollbackAppCodeSnapshotRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return RollbackAppCodeSnapshotResponse
     */
    public function rollbackAppCodeSnapshotWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->siteId) {
            @$query['SiteId'] = $request->siteId;
        }

        if (null !== $request->targetLogicalNumber) {
            @$query['TargetLogicalNumber'] = $request->targetLogicalNumber;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RollbackAppCodeSnapshot',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RollbackAppCodeSnapshotResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Rolls back a code snapshot.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - RollbackAppCodeSnapshotRequest
     *
     * @returns RollbackAppCodeSnapshotResponse
     *
     * @param RollbackAppCodeSnapshotRequest $request
     *
     * @return RollbackAppCodeSnapshotResponse
     */
    public function rollbackAppCodeSnapshot($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->rollbackAppCodeSnapshotWithOptions($request, $runtime);
    }

    /**
     * Rolls back the deployment of an application instance.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - RollbackAppInstancePublishRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RollbackAppInstancePublishResponse
     *
     * @param RollbackAppInstancePublishRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return RollbackAppInstancePublishResponse
     */
    public function rollbackAppInstancePublishWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->deployChannel) {
            @$query['DeployChannel'] = $request->deployChannel;
        }

        if (null !== $request->publishNumber) {
            @$query['PublishNumber'] = $request->publishNumber;
        }

        if (null !== $request->quickRollback) {
            @$query['QuickRollback'] = $request->quickRollback;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RollbackAppInstancePublish',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RollbackAppInstancePublishResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Rolls back the deployment of an application instance.
     *
     * @remarks
     * Queries application instance information.
     *
     * @param request - RollbackAppInstancePublishRequest
     *
     * @returns RollbackAppInstancePublishResponse
     *
     * @param RollbackAppInstancePublishRequest $request
     *
     * @return RollbackAppInstancePublishResponse
     */
    public function rollbackAppInstancePublish($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->rollbackAppInstancePublishWithOptions($request, $runtime);
    }

    /**
     * Rolls back the version of an application plug-in.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - RollbackAppPluginVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RollbackAppPluginVersionResponse
     *
     * @param RollbackAppPluginVersionRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return RollbackAppPluginVersionResponse
     */
    public function rollbackAppPluginVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pluginId) {
            @$query['PluginId'] = $request->pluginId;
        }

        if (null !== $request->pluginVersion) {
            @$query['PluginVersion'] = $request->pluginVersion;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RollbackAppPluginVersion',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RollbackAppPluginVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Rolls back the version of an application plug-in.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - RollbackAppPluginVersionRequest
     *
     * @returns RollbackAppPluginVersionResponse
     *
     * @param RollbackAppPluginVersionRequest $request
     *
     * @return RollbackAppPluginVersionResponse
     */
    public function rollbackAppPluginVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->rollbackAppPluginVersionWithOptions($request, $runtime);
    }

    /**
     * Atomically saves products, category associations, and SKUs for a site.
     *
     * @param tmpReq - SaveAppProductAtomicRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SaveAppProductAtomicResponse
     *
     * @param SaveAppProductAtomicRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return SaveAppProductAtomicResponse
     */
    public function saveAppProductAtomicWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SaveAppProductAtomicShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->categoryIds) {
            $request->categoryIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->categoryIds, 'CategoryIds', 'json');
        }

        if (null !== $tmpReq->product) {
            $request->productShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->product, 'Product', 'json');
        }

        if (null !== $tmpReq->skus) {
            $request->skusShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->skus, 'Skus', 'json');
        }

        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->expectedRevision) {
            @$query['ExpectedRevision'] = $request->expectedRevision;
        }

        if (null !== $request->externalSyncKey) {
            @$query['ExternalSyncKey'] = $request->externalSyncKey;
        }

        if (null !== $request->productId) {
            @$query['ProductId'] = $request->productId;
        }

        if (null !== $request->syncMode) {
            @$query['SyncMode'] = $request->syncMode;
        }

        $body = [];
        if (null !== $request->categoryIdsShrink) {
            @$body['CategoryIds'] = $request->categoryIdsShrink;
        }

        if (null !== $request->productShrink) {
            @$body['Product'] = $request->productShrink;
        }

        if (null !== $request->skusShrink) {
            @$body['Skus'] = $request->skusShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SaveAppProductAtomic',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SaveAppProductAtomicResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Atomically saves products, category associations, and SKUs for a site.
     *
     * @param request - SaveAppProductAtomicRequest
     *
     * @returns SaveAppProductAtomicResponse
     *
     * @param SaveAppProductAtomicRequest $request
     *
     * @return SaveAppProductAtomicResponse
     */
    public function saveAppProductAtomic($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->saveAppProductAtomicWithOptions($request, $runtime);
    }

    /**
     * Saves a requirement.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - SaveAppRequirementRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SaveAppRequirementResponse
     *
     * @param SaveAppRequirementRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return SaveAppRequirementResponse
     */
    public function saveAppRequirementWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->conversationId) {
            @$query['ConversationId'] = $request->conversationId;
        }

        $body = [];
        if (null !== $request->prd) {
            @$body['Prd'] = $request->prd;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SaveAppRequirement',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SaveAppRequirementResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Saves a requirement.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - SaveAppRequirementRequest
     *
     * @returns SaveAppRequirementResponse
     *
     * @param SaveAppRequirementRequest $request
     *
     * @return SaveAppRequirementResponse
     */
    public function saveAppRequirement($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->saveAppRequirementWithOptions($request, $runtime);
    }

    /**
     * Saves Supabase secrets.
     *
     * @remarks
     * The Supabase instance information corresponding to the operated resource.
     *
     * @param request - SaveAppSupabaseSecretsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SaveAppSupabaseSecretsResponse
     *
     * @param SaveAppSupabaseSecretsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return SaveAppSupabaseSecretsResponse
     */
    public function saveAppSupabaseSecretsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->secretsJson) {
            @$query['SecretsJson'] = $request->secretsJson;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SaveAppSupabaseSecrets',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SaveAppSupabaseSecretsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Saves Supabase secrets.
     *
     * @remarks
     * The Supabase instance information corresponding to the operated resource.
     *
     * @param request - SaveAppSupabaseSecretsRequest
     *
     * @returns SaveAppSupabaseSecretsResponse
     *
     * @param SaveAppSupabaseSecretsRequest $request
     *
     * @return SaveAppSupabaseSecretsResponse
     */
    public function saveAppSupabaseSecrets($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->saveAppSupabaseSecretsWithOptions($request, $runtime);
    }

    /**
     * Saves a channel draft.
     *
     * @remarks
     * Saves a channel draft.
     *
     * @param tmpReq - SaveChannelDraftRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SaveChannelDraftResponse
     *
     * @param SaveChannelDraftRequest $tmpReq
     * @param RuntimeOptions          $runtime
     *
     * @return SaveChannelDraftResponse
     */
    public function saveChannelDraftWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SaveChannelDraftShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->coverImages) {
            $request->coverImagesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->coverImages, 'CoverImages', 'json');
        }

        $query = [];
        if (null !== $request->adaptedContent) {
            @$query['AdaptedContent'] = $request->adaptedContent;
        }

        if (null !== $request->adaptedTitle) {
            @$query['AdaptedTitle'] = $request->adaptedTitle;
        }

        if (null !== $request->channelAccountName) {
            @$query['ChannelAccountName'] = $request->channelAccountName;
        }

        if (null !== $request->clearCoverImages) {
            @$query['ClearCoverImages'] = $request->clearCoverImages;
        }

        if (null !== $request->coverImagesShrink) {
            @$query['CoverImages'] = $request->coverImagesShrink;
        }

        if (null !== $request->draftId) {
            @$query['DraftId'] = $request->draftId;
        }

        if (null !== $request->expectedWebsiteDraftVersion) {
            @$query['ExpectedWebsiteDraftVersion'] = $request->expectedWebsiteDraftVersion;
        }

        if (null !== $request->websiteId) {
            @$query['WebsiteId'] = $request->websiteId;
        }

        if (null !== $request->websiteNavName) {
            @$query['WebsiteNavName'] = $request->websiteNavName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SaveChannelDraft',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SaveChannelDraftResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Saves a channel draft.
     *
     * @remarks
     * Saves a channel draft.
     *
     * @param request - SaveChannelDraftRequest
     *
     * @returns SaveChannelDraftResponse
     *
     * @param SaveChannelDraftRequest $request
     *
     * @return SaveChannelDraftResponse
     */
    public function saveChannelDraft($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->saveChannelDraftWithOptions($request, $runtime);
    }

    /**
     * Searches for images.
     *
     * @param tmpReq - SearchImageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SearchImageResponse
     *
     * @param SearchImageRequest $tmpReq
     * @param RuntimeOptions     $runtime
     *
     * @return SearchImageResponse
     */
    public function searchImageWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SearchImageShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'Tags', 'simple');
        }

        $query = [];
        if (null !== $request->colorHex) {
            @$query['ColorHex'] = $request->colorHex;
        }

        if (null !== $request->hasPerson) {
            @$query['HasPerson'] = $request->hasPerson;
        }

        if (null !== $request->imageCategory) {
            @$query['ImageCategory'] = $request->imageCategory;
        }

        if (null !== $request->imageRatio) {
            @$query['ImageRatio'] = $request->imageRatio;
        }

        if (null !== $request->maxHeight) {
            @$query['MaxHeight'] = $request->maxHeight;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->maxWidth) {
            @$query['MaxWidth'] = $request->maxWidth;
        }

        if (null !== $request->minHeight) {
            @$query['MinHeight'] = $request->minHeight;
        }

        if (null !== $request->minWidth) {
            @$query['MinWidth'] = $request->minWidth;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->ossKey) {
            @$query['OssKey'] = $request->ossKey;
        }

        if (null !== $request->size) {
            @$query['Size'] = $request->size;
        }

        if (null !== $request->start) {
            @$query['Start'] = $request->start;
        }

        if (null !== $request->tagsShrink) {
            @$query['Tags'] = $request->tagsShrink;
        }

        if (null !== $request->text) {
            @$query['Text'] = $request->text;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SearchImage',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SearchImageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Searches for images.
     *
     * @param request - SearchImageRequest
     *
     * @returns SearchImageResponse
     *
     * @param SearchImageRequest $request
     *
     * @return SearchImageResponse
     */
    public function searchImage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->searchImageWithOptions($request, $runtime);
    }

    /**
     * Configures the SSL certificate for a website.
     *
     * @param request - SetAppDomainCertificateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetAppDomainCertificateResponse
     *
     * @param SetAppDomainCertificateRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return SetAppDomainCertificateResponse
     */
    public function setAppDomainCertificateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->certificateName) {
            @$query['CertificateName'] = $request->certificateName;
        }

        if (null !== $request->certificateType) {
            @$query['CertificateType'] = $request->certificateType;
        }

        if (null !== $request->domainName) {
            @$query['DomainName'] = $request->domainName;
        }

        if (null !== $request->privateKey) {
            @$query['PrivateKey'] = $request->privateKey;
        }

        if (null !== $request->publicKey) {
            @$query['PublicKey'] = $request->publicKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetAppDomainCertificate',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetAppDomainCertificateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures the SSL certificate for a website.
     *
     * @param request - SetAppDomainCertificateRequest
     *
     * @returns SetAppDomainCertificateResponse
     *
     * @param SetAppDomainCertificateRequest $request
     *
     * @return SetAppDomainCertificateResponse
     */
    public function setAppDomainCertificate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setAppDomainCertificateWithOptions($request, $runtime);
    }

    /**
     * Sets the RBAC role hierarchy.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - SetRbacRoleHierarchyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetRbacRoleHierarchyResponse
     *
     * @param SetRbacRoleHierarchyRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return SetRbacRoleHierarchyResponse
     */
    public function setRbacRoleHierarchyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->childRoleId) {
            @$query['ChildRoleId'] = $request->childRoleId;
        }

        if (null !== $request->parentRoleId) {
            @$query['ParentRoleId'] = $request->parentRoleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SetRbacRoleHierarchy',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SetRbacRoleHierarchyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets the RBAC role hierarchy.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - SetRbacRoleHierarchyRequest
     *
     * @returns SetRbacRoleHierarchyResponse
     *
     * @param SetRbacRoleHierarchyRequest $request
     *
     * @return SetRbacRoleHierarchyResponse
     */
    public function setRbacRoleHierarchy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->setRbacRoleHierarchyWithOptions($request, $runtime);
    }

    /**
     * Initiates the logon process of a specified instance for a partner. Returns a flow in flow mode, or an SMS verification code challenge in compatibility mode.
     *
     * @remarks
     * Only authorized partner services can call this API. BizId and AppId must be bound in the current environment. If ContractVersion=2 is passed, a flow is returned, and you can subsequently call VerifyAppInstanceLoginForPartner to send and verify codes step by step. If ContractVersion is omitted, compatibility mode is used. In this mode, submit a phone number when initiating the request, and a challenge is returned upon success. Reuse the ClientToken for retries of the same request.
     *
     * @param tmpReq - StartAppInstanceLoginForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartAppInstanceLoginForPartnerResponse
     *
     * @param StartAppInstanceLoginForPartnerRequest $tmpReq
     * @param RuntimeOptions                         $runtime
     *
     * @return StartAppInstanceLoginForPartnerResponse
     */
    public function startAppInstanceLoginForPartnerWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new StartAppInstanceLoginForPartnerShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->identifier) {
            $request->identifierShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->identifier, 'Identifier', 'json');
        }

        $query = [];
        if (null !== $request->appId) {
            @$query['AppId'] = $request->appId;
        }

        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->browserBinding) {
            @$query['BrowserBinding'] = $request->browserBinding;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->contractVersion) {
            @$query['ContractVersion'] = $request->contractVersion;
        }

        if (null !== $request->identifierShrink) {
            @$query['Identifier'] = $request->identifierShrink;
        }

        if (null !== $request->loginAttemptId) {
            @$query['LoginAttemptId'] = $request->loginAttemptId;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'StartAppInstanceLoginForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return StartAppInstanceLoginForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initiates the logon process of a specified instance for a partner. Returns a flow in flow mode, or an SMS verification code challenge in compatibility mode.
     *
     * @remarks
     * Only authorized partner services can call this API. BizId and AppId must be bound in the current environment. If ContractVersion=2 is passed, a flow is returned, and you can subsequently call VerifyAppInstanceLoginForPartner to send and verify codes step by step. If ContractVersion is omitted, compatibility mode is used. In this mode, submit a phone number when initiating the request, and a challenge is returned upon success. Reuse the ClientToken for retries of the same request.
     *
     * @param request - StartAppInstanceLoginForPartnerRequest
     *
     * @returns StartAppInstanceLoginForPartnerResponse
     *
     * @param StartAppInstanceLoginForPartnerRequest $request
     *
     * @return StartAppInstanceLoginForPartnerResponse
     */
    public function startAppInstanceLoginForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->startAppInstanceLoginForPartnerWithOptions($request, $runtime);
    }

    /**
     * Submits an SEO index.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - SubmitAppSeoIndexRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitAppSeoIndexResponse
     *
     * @param SubmitAppSeoIndexRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return SubmitAppSeoIndexResponse
     */
    public function submitAppSeoIndexWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->seType) {
            @$query['SeType'] = $request->seType;
        }

        if (null !== $request->submitLater) {
            @$query['SubmitLater'] = $request->submitLater;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitAppSeoIndex',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitAppSeoIndexResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits an SEO index.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - SubmitAppSeoIndexRequest
     *
     * @returns SubmitAppSeoIndexResponse
     *
     * @param SubmitAppSeoIndexRequest $request
     *
     * @return SubmitAppSeoIndexResponse
     */
    public function submitAppSeoIndex($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitAppSeoIndexWithOptions($request, $runtime);
    }

    /**
     * Submits image generation items for asynchronous processing and returns a task ID upon successful acceptance. You can query the execution status and generated images by calling the query API.
     *
     * @remarks
     * This API operation generates images based on the submitted items for partners and returns a task ID upon acceptance. The generation process is executed asynchronously. You can query the task status and generated images by calling the query API.
     *
     * @param request - SubmitImageGenerationTaskForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitImageGenerationTaskForPartnerResponse
     *
     * @param SubmitImageGenerationTaskForPartnerRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return SubmitImageGenerationTaskForPartnerResponse
     */
    public function submitImageGenerationTaskForPartnerWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->items) {
            @$query['Items'] = $request->items;
        }

        if (null !== $request->measure) {
            @$query['Measure'] = $request->measure;
        }

        if (null !== $request->siteId) {
            @$query['SiteId'] = $request->siteId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitImageGenerationTaskForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitImageGenerationTaskForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits image generation items for asynchronous processing and returns a task ID upon successful acceptance. You can query the execution status and generated images by calling the query API.
     *
     * @remarks
     * This API operation generates images based on the submitted items for partners and returns a task ID upon acceptance. The generation process is executed asynchronously. You can query the task status and generated images by calling the query API.
     *
     * @param request - SubmitImageGenerationTaskForPartnerRequest
     *
     * @returns SubmitImageGenerationTaskForPartnerResponse
     *
     * @param SubmitImageGenerationTaskForPartnerRequest $request
     *
     * @return SubmitImageGenerationTaskForPartnerResponse
     */
    public function submitImageGenerationTaskForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitImageGenerationTaskForPartnerWithOptions($request, $runtime);
    }

    /**
     * Submits a material generation task.
     *
     * @remarks
     * Submits a material generation task.
     *
     * @param request - SubmitMaterialTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitMaterialTaskResponse
     *
     * @param SubmitMaterialTaskRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return SubmitMaterialTaskResponse
     */
    public function submitMaterialTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizGroupId) {
            @$query['BizGroupId'] = $request->bizGroupId;
        }

        if (null !== $request->taskParam) {
            @$query['TaskParam'] = $request->taskParam;
        }

        if (null !== $request->taskType) {
            @$query['TaskType'] = $request->taskType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitMaterialTask',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitMaterialTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits a material generation task.
     *
     * @remarks
     * Submits a material generation task.
     *
     * @param request - SubmitMaterialTaskRequest
     *
     * @returns SubmitMaterialTaskResponse
     *
     * @param SubmitMaterialTaskRequest $request
     *
     * @return SubmitMaterialTaskResponse
     */
    public function submitMaterialTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitMaterialTaskWithOptions($request, $runtime);
    }

    /**
     * Switches to a specified conversation.
     *
     * @remarks
     * Creates an AI conversation through the Wanxiaozhi 2.0 interface.
     *
     * @param request - SwitchAppConversationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SwitchAppConversationResponse
     *
     * @param SwitchAppConversationRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return SwitchAppConversationResponse
     */
    public function switchAppConversationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->botId) {
            @$query['BotId'] = $request->botId;
        }

        if (null !== $request->taskType) {
            @$query['TaskType'] = $request->taskType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SwitchAppConversation',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SwitchAppConversationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Switches to a specified conversation.
     *
     * @remarks
     * Creates an AI conversation through the Wanxiaozhi 2.0 interface.
     *
     * @param request - SwitchAppConversationRequest
     *
     * @returns SwitchAppConversationResponse
     *
     * @param SwitchAppConversationRequest $request
     *
     * @return SwitchAppConversationResponse
     */
    public function switchAppConversation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->switchAppConversationWithOptions($request, $runtime);
    }

    /**
     * Synchronizes partner application instances.
     *
     * @param tmpReq - SyncAppInstanceForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SyncAppInstanceForPartnerResponse
     *
     * @param SyncAppInstanceForPartnerRequest $tmpReq
     * @param RuntimeOptions                   $runtime
     *
     * @return SyncAppInstanceForPartnerResponse
     */
    public function syncAppInstanceForPartnerWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SyncAppInstanceForPartnerShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->appInstance) {
            $request->appInstanceShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->appInstance, 'AppInstance', 'json');
        }

        $query = [];
        if (null !== $request->appInstanceShrink) {
            @$query['AppInstance'] = $request->appInstanceShrink;
        }

        if (null !== $request->eventType) {
            @$query['EventType'] = $request->eventType;
        }

        if (null !== $request->operator) {
            @$query['Operator'] = $request->operator;
        }

        if (null !== $request->sourceBizId) {
            @$query['SourceBizId'] = $request->sourceBizId;
        }

        if (null !== $request->sourceType) {
            @$query['SourceType'] = $request->sourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SyncAppInstanceForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SyncAppInstanceForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Synchronizes partner application instances.
     *
     * @param request - SyncAppInstanceForPartnerRequest
     *
     * @returns SyncAppInstanceForPartnerResponse
     *
     * @param SyncAppInstanceForPartnerRequest $request
     *
     * @return SyncAppInstanceForPartnerResponse
     */
    public function syncAppInstanceForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->syncAppInstanceForPartnerWithOptions($request, $runtime);
    }

    /**
     * Translates a channel draft.
     *
     * @remarks
     * Translates a channel draft.
     *
     * @param request - TranslateChannelDraftRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TranslateChannelDraftResponse
     *
     * @param TranslateChannelDraftRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return TranslateChannelDraftResponse
     */
    public function translateChannelDraftWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->draftId) {
            @$query['DraftId'] = $request->draftId;
        }

        if (null !== $request->expectedWebsiteDraftVersion) {
            @$query['ExpectedWebsiteDraftVersion'] = $request->expectedWebsiteDraftVersion;
        }

        if (null !== $request->websiteId) {
            @$query['WebsiteId'] = $request->websiteId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TranslateChannelDraft',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TranslateChannelDraftResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Translates a channel draft.
     *
     * @remarks
     * Translates a channel draft.
     *
     * @param request - TranslateChannelDraftRequest
     *
     * @returns TranslateChannelDraftResponse
     *
     * @param TranslateChannelDraftRequest $request
     *
     * @return TranslateChannelDraftResponse
     */
    public function translateChannelDraft($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->translateChannelDraftWithOptions($request, $runtime);
    }

    /**
     * Unbinds a domain name from a website and deletes the related DNS records.
     *
     * @param request - UnbindAppDomainRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnbindAppDomainResponse
     *
     * @param UnbindAppDomainRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return UnbindAppDomainResponse
     */
    public function unbindAppDomainWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->domainName) {
            @$query['DomainName'] = $request->domainName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UnbindAppDomain',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnbindAppDomainResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Unbinds a domain name from a website and deletes the related DNS records.
     *
     * @param request - UnbindAppDomainRequest
     *
     * @returns UnbindAppDomainResponse
     *
     * @param UnbindAppDomainRequest $request
     *
     * @return UnbindAppDomainResponse
     */
    public function unbindAppDomain($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unbindAppDomainWithOptions($request, $runtime);
    }

    /**
     * Uninstalls an application plug-in from the current user account.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - UninstallAppPluginRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UninstallAppPluginResponse
     *
     * @param UninstallAppPluginRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UninstallAppPluginResponse
     */
    public function uninstallAppPluginWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pluginId) {
            @$query['PluginId'] = $request->pluginId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UninstallAppPlugin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UninstallAppPluginResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uninstalls an application plug-in from the current user account.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - UninstallAppPluginRequest
     *
     * @returns UninstallAppPluginResponse
     *
     * @param UninstallAppPluginRequest $request
     *
     * @return UninstallAppPluginResponse
     */
    public function uninstallAppPlugin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->uninstallAppPluginWithOptions($request, $runtime);
    }

    /**
     * Updates the message content.
     *
     * @remarks
     * The API operation for querying the AI conversation history in Wanxiaozhi 2.0.
     *
     * @param request - UpdateAppChatMessageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAppChatMessageResponse
     *
     * @param UpdateAppChatMessageRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateAppChatMessageResponse
     */
    public function updateAppChatMessageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addedMetaData) {
            @$query['AddedMetaData'] = $request->addedMetaData;
        }

        if (null !== $request->content) {
            @$query['Content'] = $request->content;
        }

        if (null !== $request->conversationId) {
            @$query['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->messageId) {
            @$query['MessageId'] = $request->messageId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateAppChatMessage',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAppChatMessageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the message content.
     *
     * @remarks
     * The API operation for querying the AI conversation history in Wanxiaozhi 2.0.
     *
     * @param request - UpdateAppChatMessageRequest
     *
     * @returns UpdateAppChatMessageResponse
     *
     * @param UpdateAppChatMessageRequest $request
     *
     * @return UpdateAppChatMessageResponse
     */
    public function updateAppChatMessage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAppChatMessageWithOptions($request, $runtime);
    }

    /**
     * Edits JSX code.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - UpdateAppCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAppCodeResponse
     *
     * @param UpdateAppCodeRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateAppCodeResponse
     */
    public function updateAppCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->content) {
            @$query['Content'] = $request->content;
        }

        if (null !== $request->conversationId) {
            @$query['ConversationId'] = $request->conversationId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateAppCode',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAppCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Edits JSX code.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - UpdateAppCodeRequest
     *
     * @returns UpdateAppCodeResponse
     *
     * @param UpdateAppCodeRequest $request
     *
     * @return UpdateAppCodeResponse
     */
    public function updateAppCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAppCodeWithOptions($request, $runtime);
    }

    /**
     * Updates site content.
     *
     * @param tmpReq - UpdateAppDatabaseRecordRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAppDatabaseRecordResponse
     *
     * @param UpdateAppDatabaseRecordRequest $tmpReq
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateAppDatabaseRecordResponse
     */
    public function updateAppDatabaseRecordWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateAppDatabaseRecordShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->patch) {
            $request->patchShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->patch, 'Patch', 'json');
        }

        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->expectedRevision) {
            @$query['ExpectedRevision'] = $request->expectedRevision;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->table) {
            @$query['Table'] = $request->table;
        }

        $body = [];
        if (null !== $request->patchShrink) {
            @$body['Patch'] = $request->patchShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAppDatabaseRecord',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAppDatabaseRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates site content.
     *
     * @param request - UpdateAppDatabaseRecordRequest
     *
     * @returns UpdateAppDatabaseRecordResponse
     *
     * @param UpdateAppDatabaseRecordRequest $request
     *
     * @return UpdateAppDatabaseRecordResponse
     */
    public function updateAppDatabaseRecord($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAppDatabaseRecordWithOptions($request, $runtime);
    }

    /**
     * Updates a file.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - UpdateAppFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAppFileResponse
     *
     * @param UpdateAppFileRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateAppFileResponse
     */
    public function updateAppFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->content) {
            @$query['Content'] = $request->content;
        }

        if (null !== $request->conversationId) {
            @$query['ConversationId'] = $request->conversationId;
        }

        if (null !== $request->filePath) {
            @$query['FilePath'] = $request->filePath;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateAppFile',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAppFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a file.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - UpdateAppFileRequest
     *
     * @returns UpdateAppFileResponse
     *
     * @param UpdateAppFileRequest $request
     *
     * @return UpdateAppFileResponse
     */
    public function updateAppFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAppFileWithOptions($request, $runtime);
    }

    /**
     * Changes the specifications of a website builder instance.
     *
     * @remarks
     * Queries the application instance information.
     *
     * @param tmpReq - UpdateAppInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAppInstanceResponse
     *
     * @param UpdateAppInstanceRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateAppInstanceResponse
     */
    public function updateAppInstanceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateAppInstanceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'Tags', 'json');
        }

        $query = [];
        if (null !== $request->applicationType) {
            @$query['ApplicationType'] = $request->applicationType;
        }

        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->deployArea) {
            @$query['DeployArea'] = $request->deployArea;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->extend) {
            @$query['Extend'] = $request->extend;
        }

        if (null !== $request->iconUrl) {
            @$query['IconUrl'] = $request->iconUrl;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->paymentType) {
            @$query['PaymentType'] = $request->paymentType;
        }

        if (null !== $request->siteVersion) {
            @$query['SiteVersion'] = $request->siteVersion;
        }

        if (null !== $request->thumbnailUrl) {
            @$query['ThumbnailUrl'] = $request->thumbnailUrl;
        }

        $body = [];
        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tagsShrink) {
            @$body['Tags'] = $request->tagsShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAppInstance',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAppInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Changes the specifications of a website builder instance.
     *
     * @remarks
     * Queries the application instance information.
     *
     * @param request - UpdateAppInstanceRequest
     *
     * @returns UpdateAppInstanceResponse
     *
     * @param UpdateAppInstanceRequest $request
     *
     * @return UpdateAppInstanceResponse
     */
    public function updateAppInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAppInstanceWithOptions($request, $runtime);
    }

    /**
     * Updates an application plug-in.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - UpdateAppPluginRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAppPluginResponse
     *
     * @param UpdateAppPluginRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateAppPluginResponse
     */
    public function updateAppPluginWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->configItems) {
            @$query['ConfigItems'] = $request->configItems;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->extend) {
            @$query['Extend'] = $request->extend;
        }

        if (null !== $request->hooks) {
            @$query['Hooks'] = $request->hooks;
        }

        if (null !== $request->icon) {
            @$query['Icon'] = $request->icon;
        }

        if (null !== $request->pluginId) {
            @$query['PluginId'] = $request->pluginId;
        }

        if (null !== $request->pluginName) {
            @$query['PluginName'] = $request->pluginName;
        }

        if (null !== $request->pluginVersion) {
            @$query['PluginVersion'] = $request->pluginVersion;
        }

        if (null !== $request->skillHeader) {
            @$query['SkillHeader'] = $request->skillHeader;
        }

        if (null !== $request->tags) {
            @$query['Tags'] = $request->tags;
        }

        if (null !== $request->visibility) {
            @$query['Visibility'] = $request->visibility;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateAppPlugin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAppPluginResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an application plug-in.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - UpdateAppPluginRequest
     *
     * @returns UpdateAppPluginResponse
     *
     * @param UpdateAppPluginRequest $request
     *
     * @return UpdateAppPluginResponse
     */
    public function updateAppPlugin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAppPluginWithOptions($request, $runtime);
    }

    /**
     * Updates the SEO index status.
     *
     * @remarks
     * Wanxiaozhi 2.0 AI conversation.
     *
     * @param request - UpdateAppSeoStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAppSeoStatusResponse
     *
     * @param UpdateAppSeoStatusRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateAppSeoStatusResponse
     */
    public function updateAppSeoStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->seAuthInfo) {
            @$query['SeAuthInfo'] = $request->seAuthInfo;
        }

        if (null !== $request->seIndexStatus) {
            @$query['SeIndexStatus'] = $request->seIndexStatus;
        }

        if (null !== $request->seType) {
            @$query['SeType'] = $request->seType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateAppSeoStatus',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAppSeoStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the SEO index status.
     *
     * @remarks
     * Wanxiaozhi 2.0 AI conversation.
     *
     * @param request - UpdateAppSeoStatusRequest
     *
     * @returns UpdateAppSeoStatusResponse
     *
     * @param UpdateAppSeoStatusRequest $request
     *
     * @return UpdateAppSeoStatusResponse
     */
    public function updateAppSeoStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAppSeoStatusWithOptions($request, $runtime);
    }

    /**
     * Updates the Supabase authentication configuration.
     *
     * @remarks
     * Queries the Supabase instance authentication configuration information corresponding to a resource.
     *
     * @param request - UpdateAppSupabaseAuthConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAppSupabaseAuthConfigResponse
     *
     * @param UpdateAppSupabaseAuthConfigRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return UpdateAppSupabaseAuthConfigResponse
     */
    public function updateAppSupabaseAuthConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->configsJson) {
            @$query['ConfigsJson'] = $request->configsJson;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateAppSupabaseAuthConfig',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAppSupabaseAuthConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the Supabase authentication configuration.
     *
     * @remarks
     * Queries the Supabase instance authentication configuration information corresponding to a resource.
     *
     * @param request - UpdateAppSupabaseAuthConfigRequest
     *
     * @returns UpdateAppSupabaseAuthConfigResponse
     *
     * @param UpdateAppSupabaseAuthConfigRequest $request
     *
     * @return UpdateAppSupabaseAuthConfigResponse
     */
    public function updateAppSupabaseAuthConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAppSupabaseAuthConfigWithOptions($request, $runtime);
    }

    /**
     * Updates a Supabase key.
     *
     * @remarks
     * The Supabase instance information corresponding to the operated resource.
     *
     * @param request - UpdateAppSupabaseSecretRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAppSupabaseSecretResponse
     *
     * @param UpdateAppSupabaseSecretRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateAppSupabaseSecretResponse
     */
    public function updateAppSupabaseSecretWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->secretKey) {
            @$query['SecretKey'] = $request->secretKey;
        }

        if (null !== $request->secretName) {
            @$query['SecretName'] = $request->secretName;
        }

        if (null !== $request->secretType) {
            @$query['SecretType'] = $request->secretType;
        }

        if (null !== $request->secretValue) {
            @$query['SecretValue'] = $request->secretValue;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateAppSupabaseSecret',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAppSupabaseSecretResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a Supabase key.
     *
     * @remarks
     * The Supabase instance information corresponding to the operated resource.
     *
     * @param request - UpdateAppSupabaseSecretRequest
     *
     * @returns UpdateAppSupabaseSecretResponse
     *
     * @param UpdateAppSupabaseSecretRequest $request
     *
     * @return UpdateAppSupabaseSecretResponse
     */
    public function updateAppSupabaseSecret($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAppSupabaseSecretWithOptions($request, $runtime);
    }

    /**
     * Updates the intelligent translation configuration for an application.
     *
     * @remarks
     * Updates the AutoTranslate configuration for a website. This includes the switch, source language, target language list, display mode, target selector, and crawler skip switch. When translation is enabled, sourceLanguage and targetLanguages are required. After saving, the platform automatically refreshes the website translation configuration. When disabled, only the switch is turned off and the existing configuration is retained. The caller must be the account that owns the application instance corresponding to the BizId.
     *
     * @param tmpReq - UpdateAppTranslateConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAppTranslateConfigResponse
     *
     * @param UpdateAppTranslateConfigRequest $tmpReq
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateAppTranslateConfigResponse
     */
    public function updateAppTranslateConfigWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateAppTranslateConfigShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->targetLanguages) {
            $request->targetLanguagesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->targetLanguages, 'TargetLanguages', 'json');
        }

        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->displayMode) {
            @$query['DisplayMode'] = $request->displayMode;
        }

        if (null !== $request->enabled) {
            @$query['Enabled'] = $request->enabled;
        }

        if (null !== $request->skipBotTranslate) {
            @$query['SkipBotTranslate'] = $request->skipBotTranslate;
        }

        if (null !== $request->sourceLanguage) {
            @$query['SourceLanguage'] = $request->sourceLanguage;
        }

        if (null !== $request->targetLanguagesShrink) {
            @$query['TargetLanguages'] = $request->targetLanguagesShrink;
        }

        if (null !== $request->targetSelector) {
            @$query['TargetSelector'] = $request->targetSelector;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateAppTranslateConfig',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAppTranslateConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the intelligent translation configuration for an application.
     *
     * @remarks
     * Updates the AutoTranslate configuration for a website. This includes the switch, source language, target language list, display mode, target selector, and crawler skip switch. When translation is enabled, sourceLanguage and targetLanguages are required. After saving, the platform automatically refreshes the website translation configuration. When disabled, only the switch is turned off and the existing configuration is retained. The caller must be the account that owns the application instance corresponding to the BizId.
     *
     * @param request - UpdateAppTranslateConfigRequest
     *
     * @returns UpdateAppTranslateConfigResponse
     *
     * @param UpdateAppTranslateConfigRequest $request
     *
     * @return UpdateAppTranslateConfigResponse
     */
    public function updateAppTranslateConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAppTranslateConfigWithOptions($request, $runtime);
    }

    /**
     * Updates the binding information of a mini program.
     *
     * @param request - UpdateMiniAppBindingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMiniAppBindingResponse
     *
     * @param UpdateMiniAppBindingRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateMiniAppBindingResponse
     */
    public function updateMiniAppBindingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->channel) {
            @$query['Channel'] = $request->channel;
        }

        if (null !== $request->settingKey) {
            @$query['SettingKey'] = $request->settingKey;
        }

        if (null !== $request->settingValue) {
            @$query['SettingValue'] = $request->settingValue;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateMiniAppBinding',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateMiniAppBindingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the binding information of a mini program.
     *
     * @param request - UpdateMiniAppBindingRequest
     *
     * @returns UpdateMiniAppBindingResponse
     *
     * @param UpdateMiniAppBindingRequest $request
     *
     * @return UpdateMiniAppBindingResponse
     */
    public function updateMiniAppBinding($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateMiniAppBindingWithOptions($request, $runtime);
    }

    /**
     * Updates an organizational unit.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - UpdateRbacOrgUnitRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateRbacOrgUnitResponse
     *
     * @param UpdateRbacOrgUnitRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateRbacOrgUnitResponse
     */
    public function updateRbacOrgUnitWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->orgUnitData) {
            @$query['OrgUnitData'] = $request->orgUnitData;
        }

        if (null !== $request->orgUnitId) {
            @$query['OrgUnitId'] = $request->orgUnitId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateRbacOrgUnit',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateRbacOrgUnitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an organizational unit.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plugin.
     *
     * @param request - UpdateRbacOrgUnitRequest
     *
     * @returns UpdateRbacOrgUnitResponse
     *
     * @param UpdateRbacOrgUnitRequest $request
     *
     * @return UpdateRbacOrgUnitResponse
     */
    public function updateRbacOrgUnit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateRbacOrgUnitWithOptions($request, $runtime);
    }

    /**
     * Updates an RBAC role.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - UpdateRbacRoleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateRbacRoleResponse
     *
     * @param UpdateRbacRoleRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return UpdateRbacRoleResponse
     */
    public function updateRbacRoleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->roleData) {
            @$query['RoleData'] = $request->roleData;
        }

        if (null !== $request->roleId) {
            @$query['RoleId'] = $request->roleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateRbacRole',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateRbacRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an RBAC role.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - UpdateRbacRoleRequest
     *
     * @returns UpdateRbacRoleResponse
     *
     * @param UpdateRbacRoleRequest $request
     *
     * @return UpdateRbacRoleResponse
     */
    public function updateRbacRole($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateRbacRoleWithOptions($request, $runtime);
    }

    /**
     * Uploads an application plug-in version.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - UploadAppPluginVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UploadAppPluginVersionResponse
     *
     * @param UploadAppPluginVersionRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return UploadAppPluginVersionResponse
     */
    public function uploadAppPluginVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->changelog) {
            @$query['Changelog'] = $request->changelog;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->downloadUrl) {
            @$query['DownloadUrl'] = $request->downloadUrl;
        }

        if (null !== $request->extend) {
            @$query['Extend'] = $request->extend;
        }

        if (null !== $request->ossKey) {
            @$query['OssKey'] = $request->ossKey;
        }

        if (null !== $request->pluginId) {
            @$query['PluginId'] = $request->pluginId;
        }

        if (null !== $request->pluginVersion) {
            @$query['PluginVersion'] = $request->pluginVersion;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UploadAppPluginVersion',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UploadAppPluginVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uploads an application plug-in version.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - UploadAppPluginVersionRequest
     *
     * @returns UploadAppPluginVersionResponse
     *
     * @param UploadAppPluginVersionRequest $request
     *
     * @return UploadAppPluginVersionResponse
     */
    public function uploadAppPluginVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->uploadAppPluginVersionWithOptions($request, $runtime);
    }

    /**
     * Uploads a file to the root directory of a site.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - UploadAppSiteValidationFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UploadAppSiteValidationFileResponse
     *
     * @param UploadAppSiteValidationFileRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return UploadAppSiteValidationFileResponse
     */
    public function uploadAppSiteValidationFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->file) {
            @$query['File'] = $request->file;
        }

        if (null !== $request->fileContent) {
            @$query['FileContent'] = $request->fileContent;
        }

        if (null !== $request->fileType) {
            @$query['FileType'] = $request->fileType;
        }

        if (null !== $request->siteHost) {
            @$query['SiteHost'] = $request->siteHost;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UploadAppSiteValidationFile',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UploadAppSiteValidationFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uploads a file to the root directory of a site.
     *
     * @remarks
     * Retrieves the configuration information of the code generation plug-in.
     *
     * @param request - UploadAppSiteValidationFileRequest
     *
     * @returns UploadAppSiteValidationFileResponse
     *
     * @param UploadAppSiteValidationFileRequest $request
     *
     * @return UploadAppSiteValidationFileResponse
     */
    public function uploadAppSiteValidationFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->uploadAppSiteValidationFileWithOptions($request, $runtime);
    }

    /**
     * Uploads an asset file.
     *
     * @remarks
     * The Supabase instance information corresponding to the resource.
     *
     * @param request - UploadMaterialFileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UploadMaterialFileResponse
     *
     * @param UploadMaterialFileRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UploadMaterialFileResponse
     */
    public function uploadMaterialFileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->directoryId) {
            @$query['DirectoryId'] = $request->directoryId;
        }

        if (null !== $request->fileUrl) {
            @$query['FileUrl'] = $request->fileUrl;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->ossKey) {
            @$query['OssKey'] = $request->ossKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UploadMaterialFile',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UploadMaterialFileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uploads an asset file.
     *
     * @remarks
     * The Supabase instance information corresponding to the resource.
     *
     * @param request - UploadMaterialFileRequest
     *
     * @returns UploadMaterialFileResponse
     *
     * @param UploadMaterialFileRequest $request
     *
     * @return UploadMaterialFileResponse
     */
    public function uploadMaterialFile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->uploadMaterialFileWithOptions($request, $runtime);
    }

    /**
     * Uploads a material file as an administrator (AI-generated).
     *
     * @remarks
     * The Supabase instance information corresponding to the operation resource.
     *
     * @param request - UploadMaterialFileForAdminRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UploadMaterialFileForAdminResponse
     *
     * @param UploadMaterialFileForAdminRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return UploadMaterialFileForAdminResponse
     */
    public function uploadMaterialFileForAdminWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->belongId) {
            @$query['BelongId'] = $request->belongId;
        }

        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->fileUrl) {
            @$query['FileUrl'] = $request->fileUrl;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UploadMaterialFileForAdmin',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UploadMaterialFileForAdminResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uploads a material file as an administrator (AI-generated).
     *
     * @remarks
     * The Supabase instance information corresponding to the operation resource.
     *
     * @param request - UploadMaterialFileForAdminRequest
     *
     * @returns UploadMaterialFileForAdminResponse
     *
     * @param UploadMaterialFileForAdminRequest $request
     *
     * @return UploadMaterialFileForAdminResponse
     */
    public function uploadMaterialFileForAdmin($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->uploadMaterialFileForAdminWithOptions($request, $runtime);
    }

    /**
     * Sends, resends, or verifies an SMS verification code based on the logon flow. Issues a workbench session for the current site upon successful verification.
     *
     * @remarks
     * Only authorized partner services can call this operation. BizId and AppId must be bound in the current environment. In flow mode, submit Step and ExpectedGeneration according to Flow.Next, and retain the BrowserBinding used at initiation. In compatibility mode, use ChallengeId and Proof to complete verification. Retain the ClientToken for retries of the same operation. Keep the returned SessionRef secure.
     *
     * @param tmpReq - VerifyAppInstanceLoginForPartnerRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns VerifyAppInstanceLoginForPartnerResponse
     *
     * @param VerifyAppInstanceLoginForPartnerRequest $tmpReq
     * @param RuntimeOptions                          $runtime
     *
     * @return VerifyAppInstanceLoginForPartnerResponse
     */
    public function verifyAppInstanceLoginForPartnerWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new VerifyAppInstanceLoginForPartnerShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->input) {
            $request->inputShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->input, 'Input', 'json');
        }

        if (null !== $tmpReq->proof) {
            $request->proofShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->proof, 'Proof', 'json');
        }

        $query = [];
        if (null !== $request->appId) {
            @$query['AppId'] = $request->appId;
        }

        if (null !== $request->bizId) {
            @$query['BizId'] = $request->bizId;
        }

        if (null !== $request->browserBinding) {
            @$query['BrowserBinding'] = $request->browserBinding;
        }

        if (null !== $request->challengeId) {
            @$query['ChallengeId'] = $request->challengeId;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->contractVersion) {
            @$query['ContractVersion'] = $request->contractVersion;
        }

        if (null !== $request->expectedGeneration) {
            @$query['ExpectedGeneration'] = $request->expectedGeneration;
        }

        if (null !== $request->flowId) {
            @$query['FlowId'] = $request->flowId;
        }

        if (null !== $request->inputShrink) {
            @$query['Input'] = $request->inputShrink;
        }

        if (null !== $request->loginAttemptId) {
            @$query['LoginAttemptId'] = $request->loginAttemptId;
        }

        if (null !== $request->method) {
            @$query['Method'] = $request->method;
        }

        if (null !== $request->proofShrink) {
            @$query['Proof'] = $request->proofShrink;
        }

        if (null !== $request->remember) {
            @$query['Remember'] = $request->remember;
        }

        if (null !== $request->step) {
            @$query['Step'] = $request->step;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'VerifyAppInstanceLoginForPartner',
            'version' => '2025-04-29',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return VerifyAppInstanceLoginForPartnerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends, resends, or verifies an SMS verification code based on the logon flow. Issues a workbench session for the current site upon successful verification.
     *
     * @remarks
     * Only authorized partner services can call this operation. BizId and AppId must be bound in the current environment. In flow mode, submit Step and ExpectedGeneration according to Flow.Next, and retain the BrowserBinding used at initiation. In compatibility mode, use ChallengeId and Proof to complete verification. Retain the ClientToken for retries of the same operation. Keep the returned SessionRef secure.
     *
     * @param request - VerifyAppInstanceLoginForPartnerRequest
     *
     * @returns VerifyAppInstanceLoginForPartnerResponse
     *
     * @param VerifyAppInstanceLoginForPartnerRequest $request
     *
     * @return VerifyAppInstanceLoginForPartnerResponse
     */
    public function verifyAppInstanceLoginForPartner($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->verifyAppInstanceLoginForPartnerWithOptions($request, $runtime);
    }
}
