<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cams\V20200606;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddAddressRecoverSuspendRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddAddressRecoverSuspendResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddAddressRecoverSuspendShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddAuditViberOpenRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddAuditViberOpenResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddAuditViberOpenShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddChatappPhoneNumberRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddChatappPhoneNumberResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddChatGroupInviteLinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddChatGroupInviteLinkResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddChatGroupRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddChatGroupResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddContactsRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddContactsResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddContactsShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddCustomAudienceUserRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddCustomAudienceUserResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddCustomAudienceUserShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddGroupRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddGroupResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddGroupShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddMarketingFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddMarketingFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\AddMarketingFlowShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ArchiveChatappTemplateRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ArchiveChatappTemplateResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ArchiveChatappTemplateShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\BindDmAccountRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\BindDmAccountResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\BindDmAccountShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\BindInstagramPageRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\BindInstagramPageResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\BindMessengerPageRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\BindMessengerPageResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ChangeResourceGroupRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ChangeResourceGroupResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ChatappBindWabaRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ChatappBindWabaResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ChatappMigrationRegisterRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ChatappMigrationRegisterResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ChatappMigrationVerifiedRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ChatappMigrationVerifiedResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ChatappPhoneNumberDeregisterRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ChatappPhoneNumberDeregisterResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ChatappPhoneNumberRegisterRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ChatappPhoneNumberRegisterResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ChatappSyncPhoneNumberRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ChatappSyncPhoneNumberResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ChatappVerifyAndRegisterRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ChatappVerifyAndRegisterResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\CheckDirectSendMessageSampleRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CheckDirectSendMessageSampleResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\CheckDirectSendMessageSampleShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CopyTemplateRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CopyTemplateResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateChatappMigrationInitiateRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateChatappMigrationInitiateResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateChatappTemplateRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateChatappTemplateResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateChatappTemplateShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateChatFlowByImportRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateChatFlowByImportResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateChatFlowByImportShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateChatFlowLogSettingRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateChatFlowLogSettingResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateChatFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateChatFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateChatFlowShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateCustomAudienceRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateCustomAudienceResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateFlowShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateFlowVersionRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateFlowVersionResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateFlowVersionShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateInstanceRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateInstanceResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateMessageCampaignRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateMessageCampaignResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateMessengerPageRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateMessengerPageResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateMessengerPageShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreatePhoneMessageQrdlRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreatePhoneMessageQrdlResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateWhatsappConversionApiRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateWhatsappConversionApiResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\CreateWhatsappConversionApiShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteChatappTemplateRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteChatappTemplateResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteChatFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteChatFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteChatFlowShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteChatGroupInviteLinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteChatGroupInviteLinkResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteChatGroupParticipantsRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteChatGroupParticipantsResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteChatGroupParticipantsShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteChatGroupRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteChatGroupResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteContactsByIdsRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteContactsByIdsResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteContactsRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteContactsResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteContactsShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteFlowVersionRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteFlowVersionResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteFlowVersionShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteGroupByIdRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteGroupByIdResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteInstagramPageRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteInstagramPageResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteInstanceRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteInstanceResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteMarketingFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteMarketingFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteMessageCampaignRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteMessageCampaignResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteMessengerPageRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteMessengerPageResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeletePhoneMessageQrdlRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeletePhoneMessageQrdlResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteWhatsappUserNameRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeleteWhatsappUserNameResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeprecateFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\DeprecateFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\EnableWhatsappROIMetricRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\EnableWhatsappROIMetricResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\FlowBindPhoneRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\FlowBindPhoneResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\FlowBindPhoneShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\FlowRebindPhoneRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\FlowRebindPhoneResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\FlowRebindPhoneShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\FlowUnbindPhoneRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\FlowUnbindPhoneResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\FlowUnbindPhoneShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GeneratePresignedUrlRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GeneratePresignedUrlResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetAuditRequestByTypeUnAuditRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetAuditRequestByTypeUnAuditResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetAutoGeneratedTemplateRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetAutoGeneratedTemplateResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatappOpenStatusRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatappOpenStatusResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatappPhoneNumberMetricRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatappPhoneNumberMetricResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatappPhoneNumberSettingRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatappPhoneNumberSettingResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatappTemplateDetailRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatappTemplateDetailResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatappTemplateMetricRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatappTemplateMetricResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatappUploadAuthorizationRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatappUploadAuthorizationResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatappVerifyCodeRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatappVerifyCodeResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatFlowMetricRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatFlowMetricResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatFlowMetricShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatFlowTemplateRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetChatFlowTemplateResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetCommerceSettingRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetCommerceSettingResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetConversationalAutomationRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetConversationalAutomationResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetCustomerSiteRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetCustomerSiteResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetDownloadExcelListRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetDownloadExcelListResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetDownloadExcelListShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetFbInstagramPagesRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetFbInstagramPagesResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetFbMessengerPagesRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetFbMessengerPagesResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetFlowJSONAssestRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetFlowJSONAssestResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetFlowPreviewUrlRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetFlowPreviewUrlResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetGroupExistRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetGroupExistResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetGroupExistShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetInstagramUserInfoRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetInstagramUserInfoResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetMessageCampaignInsightsRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetMessageCampaignInsightsResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetMessengerUserInfoRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetMessengerUserInfoResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetMigrationVerifyCodeRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetMigrationVerifyCodeResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetPermissionByCodeRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetPermissionByCodeResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetPermissionByCodeShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetPhoneEncryptionPublicKeyRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetPhoneEncryptionPublicKeyResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetPhoneNumberVerificationStatusRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetPhoneNumberVerificationStatusResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetPledgeTemplateAddressRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetPledgeTemplateAddressResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetPreValidatePhoneIdRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetPreValidatePhoneIdResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetViberByRequestNoRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetViberByRequestNoResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetViberPauseTimesRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetViberPauseTimesResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetWhatsappConnectionCatalogRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetWhatsappConnectionCatalogResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetWhatsappConversionApiRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetWhatsappConversionApiResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetWhatsappHealthStatusRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetWhatsappHealthStatusResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetWhatsappUserNameRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetWhatsappUserNameResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetWhatsappUserNameSuggestionsRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\GetWhatsappUserNameSuggestionsResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\IsvGetAppIdRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\IsvGetAppIdResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListAllGroupsRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListAllGroupsResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListAllGroupsShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListBindDmAccountRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListBindDmAccountResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListBindingRelationsForFlowVersionRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListBindingRelationsForFlowVersionResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatappMessageRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatappMessageResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatappMessageShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatappTemplateRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatappTemplateResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatappTemplateShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatFlowShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatFlowTemplateRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatFlowTemplateResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatGroupParticipantsRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatGroupParticipantsResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatGroupParticipantsShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatGroupRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatGroupResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListChatGroupShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListCustomAudienceRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListCustomAudienceResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListCustomAudienceShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListDmAccountRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListDmAccountResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListDmTagRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListDmTagResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListFacebookPostsRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListFacebookPostsResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListFlowNodeGroupRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListFlowNodeGroupResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListFlowNodePrototypeV2Request;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListFlowNodePrototypeV2Response;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListFlowShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListFlowVersionRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListFlowVersionResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListFlowVersionShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListInstagramPageRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListInstagramPageResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListInstagramPostsRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListInstagramPostsResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListInstanceRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListInstanceResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListMarketingFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListMarketingFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListMarketingFlowShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListMessageCampaignRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListMessageCampaignResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListMessageCampaignShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListMessengerSubscriptionTokenRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListMessengerSubscriptionTokenResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListPageAdAccountRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListPageAdAccountResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListPhoneMessageQrdlRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListPhoneMessageQrdlResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListProductCatalogRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListProductCatalogResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListProductRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListProductResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListViberServiceMessageRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListViberServiceMessageResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListWhatAppTemplateRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ListWhatAppTemplateResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ModifyChatappTemplatePropertiesRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ModifyChatappTemplatePropertiesResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ModifyChatappTemplateRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ModifyChatappTemplateResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ModifyChatappTemplateShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ModifyFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ModifyFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ModifyFlowShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ModifyPhoneBusinessProfileRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ModifyPhoneBusinessProfileResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ModifyPhoneBusinessProfileShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\MoveContactToGroupRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\MoveContactToGroupResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\MoveContactToGroupShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\OfflineFlowVersionRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\OfflineFlowVersionResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\OfflineFlowVersionShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\OnlineFlowVersionRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\OnlineFlowVersionResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\OnlineFlowVersionShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\OpenChatappServiceRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\OpenChatappServiceResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\PauseMarketingFLowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\PauseMarketingFLowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\PublishFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\PublishFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\QueryChatappBindWabaRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\QueryChatappBindWabaResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\QueryChatappPhoneNumbersRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\QueryChatappPhoneNumbersResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\QueryInstanceRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\QueryInstanceResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\QueryMMLActiveRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\QueryMMLActiveResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\QueryPhoneBusinessProfileRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\QueryPhoneBusinessProfileResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\QueryWabaBusinessInfoRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\QueryWabaBusinessInfoResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ReadChatFlowLogSettingRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ReadChatFlowLogSettingResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ReadChatFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ReadChatFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ReadChatFlowShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ReadFlowVersionRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\ReadFlowVersionResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\ReadFlowVersionShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\RemoveContactByIdRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\RemoveContactByIdResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\RequestWhatsappConversionApiRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\RequestWhatsappConversionApiResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\RequestWhatsappConversionApiShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\SendChatappMassMessageRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\SendChatappMassMessageResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\SendChatappMassMessageShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\SendChatappMessageRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\SendChatappMessageResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\SendChatappMessageShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\SubmitVerifyCodeResultRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\SubmitVerifyCodeResultResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\SyncBusinessAppHistoryRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\SyncBusinessAppHistoryResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\SyncFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\SyncFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\SyncMessageCampaignRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\SyncMessageCampaignResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\SyncMessengerSubscriptionTokenRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\SyncMessengerSubscriptionTokenResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\TriggerChatFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\TriggerChatFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\TriggerChatFlowShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UnbindDmAccountRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UnbindDmAccountResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateAccountWebhookRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateAccountWebhookResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateAuditRequestRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateAuditRequestResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateAuditRequestShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateChatFlowLogSettingRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateChatFlowLogSettingResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateChatFlowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateChatFlowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateChatFlowShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateChatGroupRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateChatGroupResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateCommerceSettingRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateCommerceSettingResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateContactByIdRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateContactByIdResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateContactByIdShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateConversationalAutomationRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateConversationalAutomationResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateConversationalAutomationShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateFlowJSONAssetRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateFlowJSONAssetResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateFlowVersionRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateFlowVersionResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateFlowVersionShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateGroupNameRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateGroupNameResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateInstanceRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateInstanceResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateMarketingFLowRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateMarketingFLowResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateMarketingFLowShrinkRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdatePhoneEncryptionPublicKeyRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdatePhoneEncryptionPublicKeyResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdatePhoneMessageQrdlRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdatePhoneMessageQrdlResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdatePhoneWebhookRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdatePhoneWebhookResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateWabaMmlStatusRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateWabaMmlStatusResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateWhatsappUserNameRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\UpdateWhatsappUserNameResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\WhatsappCallRequest;
use AlibabaCloud\SDK\Cams\V20200606\Models\WhatsappCallResponse;
use AlibabaCloud\SDK\Cams\V20200606\Models\WhatsappCallShrinkRequest;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Cams extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'cams';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('cams', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Applies for a destination change, resumption, or suspension.
     *
     * @param tmpReq - AddAddressRecoverSuspendRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddAddressRecoverSuspendResponse
     *
     * @param AddAddressRecoverSuspendRequest $tmpReq
     * @param RuntimeOptions                  $runtime
     *
     * @return AddAddressRecoverSuspendResponse
     */
    public function addAddressRecoverSuspendWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new AddAddressRecoverSuspendShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->auditRecord) {
            $request->auditRecordShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->auditRecord, 'AuditRecord', 'json');
        }

        $query = [];
        if (null !== $request->auditRecordShrink) {
            @$query['AuditRecord'] = $request->auditRecordShrink;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->requestType) {
            @$query['RequestType'] = $request->requestType;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddAddressRecoverSuspend',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddAddressRecoverSuspendResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Applies for a destination change, resumption, or suspension.
     *
     * @param request - AddAddressRecoverSuspendRequest
     *
     * @returns AddAddressRecoverSuspendResponse
     *
     * @param AddAddressRecoverSuspendRequest $request
     *
     * @return AddAddressRecoverSuspendResponse
     */
    public function addAddressRecoverSuspend($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addAddressRecoverSuspendWithOptions($request, $runtime);
    }

    /**
     * Registers a Viber account and opens an account.
     *
     * @param tmpReq - AddAuditViberOpenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddAuditViberOpenResponse
     *
     * @param AddAuditViberOpenRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return AddAuditViberOpenResponse
     */
    public function addAuditViberOpenWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new AddAuditViberOpenShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->auditRecord) {
            $request->auditRecordShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->auditRecord, 'AuditRecord', 'json');
        }

        $query = [];
        if (null !== $request->auditRecordShrink) {
            @$query['AuditRecord'] = $request->auditRecordShrink;
        }

        if (null !== $request->auditResult) {
            @$query['AuditResult'] = $request->auditResult;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddAuditViberOpen',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddAuditViberOpenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Registers a Viber account and opens an account.
     *
     * @param request - AddAuditViberOpenRequest
     *
     * @returns AddAuditViberOpenResponse
     *
     * @param AddAuditViberOpenRequest $request
     *
     * @return AddAuditViberOpenResponse
     */
    public function addAuditViberOpen($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addAuditViberOpenWithOptions($request, $runtime);
    }

    /**
     * Creates an IM group.
     *
     * @remarks
     * <notice>The feature to create an IM group by calling API operations is available only to customers with an official Meta business account (OBA).</notice>
     * - You can obtain your OBA information from the [Meta official documentation](https://developers.facebook.com/documentation/business-messaging/whatsapp/groups).
     * - You can call this operation to create an IM group. Currently, you can create an IM group only by calling API operations.
     * - After the group is created, you can call the [AddChatGroupInviteLink](https://help.aliyun.com/document_detail/3019211.html) operation to add an invitation link and invite members to join the IM group.
     * - For a group whose channel type is WhatsApp, the maximum number of members is 8.
     *
     * @param request - AddChatGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddChatGroupResponse
     *
     * @param AddChatGroupRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return AddChatGroupResponse
     */
    public function addChatGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessNumber) {
            @$query['BusinessNumber'] = $request->businessNumber;
        }

        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->groupLink) {
            @$query['GroupLink'] = $request->groupLink;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->subject) {
            @$query['Subject'] = $request->subject;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddChatGroup',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddChatGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an IM group.
     *
     * @remarks
     * <notice>The feature to create an IM group by calling API operations is available only to customers with an official Meta business account (OBA).</notice>
     * - You can obtain your OBA information from the [Meta official documentation](https://developers.facebook.com/documentation/business-messaging/whatsapp/groups).
     * - You can call this operation to create an IM group. Currently, you can create an IM group only by calling API operations.
     * - After the group is created, you can call the [AddChatGroupInviteLink](https://help.aliyun.com/document_detail/3019211.html) operation to add an invitation link and invite members to join the IM group.
     * - For a group whose channel type is WhatsApp, the maximum number of members is 8.
     *
     * @param request - AddChatGroupRequest
     *
     * @returns AddChatGroupResponse
     *
     * @param AddChatGroupRequest $request
     *
     * @return AddChatGroupResponse
     */
    public function addChatGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addChatGroupWithOptions($request, $runtime);
    }

    /**
     * Creates an IM group invitation link.
     *
     * @remarks
     * <notice>The feature of adding an IM group invitation link through the API is a Meta beta feature. Contact your account manager to apply for whitelist access.</notice>
     * - Before calling this API operation, make sure that you have created an IM group.
     * - If you do not have an IM group, you can call the [AddChatGroup](https://help.aliyun.com/document_detail/2998429.html) API operation to create one.
     * - After you call this API operation to generate an IM group invitation link, you can use the link to invite members to the IM group.
     * - Currently, members can only join an IM group by using an invitation link.
     * - The maximum number of members in a group with the WhatsApp channel type is 8.
     *
     * @param request - AddChatGroupInviteLinkRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddChatGroupInviteLinkResponse
     *
     * @param AddChatGroupInviteLinkRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return AddChatGroupInviteLinkResponse
     */
    public function addChatGroupInviteLinkWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessNumber) {
            @$query['BusinessNumber'] = $request->businessNumber;
        }

        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddChatGroupInviteLink',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddChatGroupInviteLinkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an IM group invitation link.
     *
     * @remarks
     * <notice>The feature of adding an IM group invitation link through the API is a Meta beta feature. Contact your account manager to apply for whitelist access.</notice>
     * - Before calling this API operation, make sure that you have created an IM group.
     * - If you do not have an IM group, you can call the [AddChatGroup](https://help.aliyun.com/document_detail/2998429.html) API operation to create one.
     * - After you call this API operation to generate an IM group invitation link, you can use the link to invite members to the IM group.
     * - Currently, members can only join an IM group by using an invitation link.
     * - The maximum number of members in a group with the WhatsApp channel type is 8.
     *
     * @param request - AddChatGroupInviteLinkRequest
     *
     * @returns AddChatGroupInviteLinkResponse
     *
     * @param AddChatGroupInviteLinkRequest $request
     *
     * @return AddChatGroupInviteLinkResponse
     */
    public function addChatGroupInviteLink($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addChatGroupInviteLinkWithOptions($request, $runtime);
    }

    /**
     * Adds a phone number to WABA.
     *
     * @remarks
     * The QPS limit per user for this API operation is 10 requests per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call this API operation as needed.
     *
     * @param request - AddChatappPhoneNumberRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddChatappPhoneNumberResponse
     *
     * @param AddChatappPhoneNumberRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return AddChatappPhoneNumberResponse
     */
    public function addChatappPhoneNumberWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cc) {
            @$query['Cc'] = $request->cc;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->preValidateId) {
            @$query['PreValidateId'] = $request->preValidateId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->verifiedName) {
            @$query['VerifiedName'] = $request->verifiedName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddChatappPhoneNumber',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddChatappPhoneNumberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a phone number to WABA.
     *
     * @remarks
     * The QPS limit per user for this API operation is 10 requests per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call this API operation as needed.
     *
     * @param request - AddChatappPhoneNumberRequest
     *
     * @returns AddChatappPhoneNumberResponse
     *
     * @param AddChatappPhoneNumberRequest $request
     *
     * @return AddChatappPhoneNumberResponse
     */
    public function addChatappPhoneNumber($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addChatappPhoneNumberWithOptions($request, $runtime);
    }

    /**
     * Edits a contact - add contact.
     *
     * @param tmpReq - AddContactsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddContactsResponse
     *
     * @param AddContactsRequest $tmpReq
     * @param RuntimeOptions     $runtime
     *
     * @return AddContactsResponse
     */
    public function addContactsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new AddContactsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->contactDetails) {
            @$query['ContactDetails'] = $request->contactDetails;
        }

        if (null !== $request->contactName) {
            @$query['ContactName'] = $request->contactName;
        }

        if (null !== $request->country) {
            @$query['Country'] = $request->country;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->filePath) {
            @$query['FilePath'] = $request->filePath;
        }

        if (null !== $request->groups) {
            @$query['Groups'] = $request->groups;
        }

        if (null !== $request->needUpdate) {
            @$query['NeedUpdate'] = $request->needUpdate;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddContacts',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddContactsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Edits a contact - add contact.
     *
     * @param request - AddContactsRequest
     *
     * @returns AddContactsResponse
     *
     * @param AddContactsRequest $request
     *
     * @return AddContactsResponse
     */
    public function addContacts($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addContactsWithOptions($request, $runtime);
    }

    /**
     * Adds a custom audience.
     *
     * @remarks
     * After the users in the added custom audience are submitted to Meta, Meta discards the matching data if the number of successfully matched users is less than 100. This prevents the submitted phone numbers from being compared with tokens to establish direct relationships. You can pass up to 10,000 user data records at a time in a single request.
     *
     * @param tmpReq - AddCustomAudienceUserRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddCustomAudienceUserResponse
     *
     * @param AddCustomAudienceUserRequest $tmpReq
     * @param RuntimeOptions               $runtime
     *
     * @return AddCustomAudienceUserResponse
     */
    public function addCustomAudienceUserWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new AddCustomAudienceUserShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->users) {
            $request->usersShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->users, 'Users', 'json');
        }

        $query = [];
        if (null !== $request->adAccountId) {
            @$query['AdAccountId'] = $request->adAccountId;
        }

        if (null !== $request->batchLastFlag) {
            @$query['BatchLastFlag'] = $request->batchLastFlag;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->customAudienceId) {
            @$query['CustomAudienceId'] = $request->customAudienceId;
        }

        if (null !== $request->estimatedNumTotal) {
            @$query['EstimatedNumTotal'] = $request->estimatedNumTotal;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->usersShrink) {
            @$query['Users'] = $request->usersShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddCustomAudienceUser',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddCustomAudienceUserResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a custom audience.
     *
     * @remarks
     * After the users in the added custom audience are submitted to Meta, Meta discards the matching data if the number of successfully matched users is less than 100. This prevents the submitted phone numbers from being compared with tokens to establish direct relationships. You can pass up to 10,000 user data records at a time in a single request.
     *
     * @param request - AddCustomAudienceUserRequest
     *
     * @returns AddCustomAudienceUserResponse
     *
     * @param AddCustomAudienceUserRequest $request
     *
     * @return AddCustomAudienceUserResponse
     */
    public function addCustomAudienceUser($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addCustomAudienceUserWithOptions($request, $runtime);
    }

    /**
     * Adds a group.
     *
     * @param tmpReq - AddGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddGroupResponse
     *
     * @param AddGroupRequest $tmpReq
     * @param RuntimeOptions  $runtime
     *
     * @return AddGroupResponse
     */
    public function addGroupWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new AddGroupShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->contactDetails) {
            @$query['ContactDetails'] = $request->contactDetails;
        }

        if (null !== $request->contactName) {
            @$query['ContactName'] = $request->contactName;
        }

        if (null !== $request->country) {
            @$query['Country'] = $request->country;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->filePath) {
            @$query['FilePath'] = $request->filePath;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddGroup',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a group.
     *
     * @param request - AddGroupRequest
     *
     * @returns AddGroupResponse
     *
     * @param AddGroupRequest $request
     *
     * @return AddGroupResponse
     */
    public function addGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addGroupWithOptions($request, $runtime);
    }

    /**
     * Creates a marketing campaign.
     *
     * @param tmpReq - AddMarketingFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddMarketingFlowResponse
     *
     * @param AddMarketingFlowRequest $tmpReq
     * @param RuntimeOptions          $runtime
     *
     * @return AddMarketingFlowResponse
     */
    public function addMarketingFlowWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new AddMarketingFlowShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        if (null !== $tmpReq->params) {
            $request->paramsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->params, 'Params', 'json');
        }

        $query = [];
        if (null !== $request->activityDesc) {
            @$query['ActivityDesc'] = $request->activityDesc;
        }

        if (null !== $request->activityName) {
            @$query['ActivityName'] = $request->activityName;
        }

        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->cronExpression) {
            @$query['CronExpression'] = $request->cronExpression;
        }

        if (null !== $request->endDate) {
            @$query['EndDate'] = $request->endDate;
        }

        if (null !== $request->executionType) {
            @$query['ExecutionType'] = $request->executionType;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->paramFlag) {
            @$query['ParamFlag'] = $request->paramFlag;
        }

        if (null !== $request->paramsShrink) {
            @$query['Params'] = $request->paramsShrink;
        }

        if (null !== $request->relatedFlowCode) {
            @$query['RelatedFlowCode'] = $request->relatedFlowCode;
        }

        if (null !== $request->relatedFlowName) {
            @$query['RelatedFlowName'] = $request->relatedFlowName;
        }

        if (null !== $request->relatedGroupId) {
            @$query['RelatedGroupId'] = $request->relatedGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->startDate) {
            @$query['StartDate'] = $request->startDate;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddMarketingFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddMarketingFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a marketing campaign.
     *
     * @param request - AddMarketingFlowRequest
     *
     * @returns AddMarketingFlowResponse
     *
     * @param AddMarketingFlowRequest $request
     *
     * @return AddMarketingFlowResponse
     */
    public function addMarketingFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addMarketingFlowWithOptions($request, $runtime);
    }

    /**
     * Archives Chat App templates. Currently, only WhatsApp templates support archiving.
     *
     * @param tmpReq - ArchiveChatappTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ArchiveChatappTemplateResponse
     *
     * @param ArchiveChatappTemplateRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return ArchiveChatappTemplateResponse
     */
    public function archiveChatappTemplateWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ArchiveChatappTemplateShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->templateList) {
            $request->templateListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->templateList, 'TemplateList', 'json');
        }

        $query = [];
        if (null !== $request->archiveType) {
            @$query['ArchiveType'] = $request->archiveType;
        }

        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->templateListShrink) {
            @$query['TemplateList'] = $request->templateListShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ArchiveChatappTemplate',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ArchiveChatappTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Archives Chat App templates. Currently, only WhatsApp templates support archiving.
     *
     * @param request - ArchiveChatappTemplateRequest
     *
     * @returns ArchiveChatappTemplateResponse
     *
     * @param ArchiveChatappTemplateRequest $request
     *
     * @return ArchiveChatappTemplateResponse
     */
    public function archiveChatappTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->archiveChatappTemplateWithOptions($request, $runtime);
    }

    /**
     * Associates a DM account.
     *
     * @param tmpReq - BindDmAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BindDmAccountResponse
     *
     * @param BindDmAccountRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return BindDmAccountResponse
     */
    public function bindDmAccountWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new BindDmAccountShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->extendAttr) {
            $request->extendAttrShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->extendAttr, 'ExtendAttr', 'json');
        }

        $query = [];
        if (null !== $request->accountCode) {
            @$query['AccountCode'] = $request->accountCode;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->extendAttrShrink) {
            @$query['ExtendAttr'] = $request->extendAttrShrink;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BindDmAccount',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BindDmAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Associates a DM account.
     *
     * @param request - BindDmAccountRequest
     *
     * @returns BindDmAccountResponse
     *
     * @param BindDmAccountRequest $request
     *
     * @return BindDmAccountResponse
     */
    public function bindDmAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->bindDmAccountWithOptions($request, $runtime);
    }

    /**
     * Binds a page to an instance.
     *
     * @param request - BindInstagramPageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BindInstagramPageResponse
     *
     * @param BindInstagramPageRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return BindInstagramPageResponse
     */
    public function bindInstagramPageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BindInstagramPage',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BindInstagramPageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Binds a page to an instance.
     *
     * @param request - BindInstagramPageRequest
     *
     * @returns BindInstagramPageResponse
     *
     * @param BindInstagramPageRequest $request
     *
     * @return BindInstagramPageResponse
     */
    public function bindInstagramPage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->bindInstagramPageWithOptions($request, $runtime);
    }

    /**
     * Binds the selected page ID.
     *
     * @param request - BindMessengerPageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BindMessengerPageResponse
     *
     * @param BindMessengerPageRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return BindMessengerPageResponse
     */
    public function bindMessengerPageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BindMessengerPage',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BindMessengerPageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Binds the selected page ID.
     *
     * @param request - BindMessengerPageRequest
     *
     * @returns BindMessengerPageResponse
     *
     * @param BindMessengerPageRequest $request
     *
     * @return BindMessengerPageResponse
     */
    public function bindMessengerPage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->bindMessengerPageWithOptions($request, $runtime);
    }

    /**
     * Transfers resources to another resource group.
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

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChangeResourceGroup',
            'version' => '2020-06-06',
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
     * Transfers resources to another resource group.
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
     * Binds a Waba to a northbound interface.
     *
     * @remarks
     * The QPS limit for this API operation is 10 requests per second per user. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation at a reasonable frequency.
     *
     * @param request - ChatappBindWabaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChatappBindWabaResponse
     *
     * @param ChatappBindWabaRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return ChatappBindWabaResponse
     */
    public function chatappBindWabaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->currency) {
            @$query['Currency'] = $request->currency;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->wabaId) {
            @$query['WabaId'] = $request->wabaId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChatappBindWaba',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChatappBindWabaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Binds a Waba to a northbound interface.
     *
     * @remarks
     * The QPS limit for this API operation is 10 requests per second per user. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation at a reasonable frequency.
     *
     * @param request - ChatappBindWabaRequest
     *
     * @returns ChatappBindWabaResponse
     *
     * @param ChatappBindWabaRequest $request
     *
     * @return ChatappBindWabaResponse
     */
    public function chatappBindWaba($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->chatappBindWabaWithOptions($request, $runtime);
    }

    /**
     * Migrates a phone number registration.
     *
     * @remarks
     * The queries per second (QPS) limit for a single user is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
     *
     * @param request - ChatappMigrationRegisterRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChatappMigrationRegisterResponse
     *
     * @param ChatappMigrationRegisterRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ChatappMigrationRegisterResponse
     */
    public function chatappMigrationRegisterWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChatappMigrationRegister',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChatappMigrationRegisterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Migrates a phone number registration.
     *
     * @remarks
     * The queries per second (QPS) limit for a single user is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Make API calls at a reasonable rate.
     *
     * @param request - ChatappMigrationRegisterRequest
     *
     * @returns ChatappMigrationRegisterResponse
     *
     * @param ChatappMigrationRegisterRequest $request
     *
     * @return ChatappMigrationRegisterResponse
     */
    public function chatappMigrationRegister($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->chatappMigrationRegisterWithOptions($request, $runtime);
    }

    /**
     * Verifies a phone number for migration.
     *
     * @remarks
     * The China Message Service API has a single-user QPS limit of 10 calls per second. If this limit is exceeded, throttling is triggered, which may affect your business. Manage your calls appropriately.
     *
     * @param request - ChatappMigrationVerifiedRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChatappMigrationVerifiedResponse
     *
     * @param ChatappMigrationVerifiedRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ChatappMigrationVerifiedResponse
     */
    public function chatappMigrationVerifiedWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->verifyCode) {
            @$query['VerifyCode'] = $request->verifyCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChatappMigrationVerified',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChatappMigrationVerifiedResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Verifies a phone number for migration.
     *
     * @remarks
     * The China Message Service API has a single-user QPS limit of 10 calls per second. If this limit is exceeded, throttling is triggered, which may affect your business. Manage your calls appropriately.
     *
     * @param request - ChatappMigrationVerifiedRequest
     *
     * @returns ChatappMigrationVerifiedResponse
     *
     * @param ChatappMigrationVerifiedRequest $request
     *
     * @return ChatappMigrationVerifiedResponse
     */
    public function chatappMigrationVerified($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->chatappMigrationVerifiedWithOptions($request, $runtime);
    }

    /**
     * Unregisters a phone number from WABA.
     *
     * @remarks
     * The queries per second (QPS) limit per user for this operation is 10. If this limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - ChatappPhoneNumberDeregisterRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChatappPhoneNumberDeregisterResponse
     *
     * @param ChatappPhoneNumberDeregisterRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return ChatappPhoneNumberDeregisterResponse
     */
    public function chatappPhoneNumberDeregisterWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChatappPhoneNumberDeregister',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChatappPhoneNumberDeregisterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Unregisters a phone number from WABA.
     *
     * @remarks
     * The queries per second (QPS) limit per user for this operation is 10. If this limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - ChatappPhoneNumberDeregisterRequest
     *
     * @returns ChatappPhoneNumberDeregisterResponse
     *
     * @param ChatappPhoneNumberDeregisterRequest $request
     *
     * @return ChatappPhoneNumberDeregisterResponse
     */
    public function chatappPhoneNumberDeregister($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->chatappPhoneNumberDeregisterWithOptions($request, $runtime);
    }

    /**
     * Registers a phone number.
     *
     * @remarks
     * The queries per second (QPS) limit for a single user is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Call the API at a reasonable frequency.
     *
     * @param request - ChatappPhoneNumberRegisterRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChatappPhoneNumberRegisterResponse
     *
     * @param ChatappPhoneNumberRegisterRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return ChatappPhoneNumberRegisterResponse
     */
    public function chatappPhoneNumberRegisterWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChatappPhoneNumberRegister',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChatappPhoneNumberRegisterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Registers a phone number.
     *
     * @remarks
     * The queries per second (QPS) limit for a single user is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Call the API at a reasonable frequency.
     *
     * @param request - ChatappPhoneNumberRegisterRequest
     *
     * @returns ChatappPhoneNumberRegisterResponse
     *
     * @param ChatappPhoneNumberRegisterRequest $request
     *
     * @return ChatappPhoneNumberRegisterResponse
     */
    public function chatappPhoneNumberRegister($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->chatappPhoneNumberRegisterWithOptions($request, $runtime);
    }

    /**
     * Synchronizes phone number information.
     *
     * @remarks
     * The single-user QPS limit for this API operation is 10 requests per second. If you exceed the limit, API calls are throttled, which may affect your services. Call this API operation at a reasonable frequency.
     *
     * @param request - ChatappSyncPhoneNumberRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChatappSyncPhoneNumberResponse
     *
     * @param ChatappSyncPhoneNumberRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ChatappSyncPhoneNumberResponse
     */
    public function chatappSyncPhoneNumberWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChatappSyncPhoneNumber',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChatappSyncPhoneNumberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Synchronizes phone number information.
     *
     * @remarks
     * The single-user QPS limit for this API operation is 10 requests per second. If you exceed the limit, API calls are throttled, which may affect your services. Call this API operation at a reasonable frequency.
     *
     * @param request - ChatappSyncPhoneNumberRequest
     *
     * @returns ChatappSyncPhoneNumberResponse
     *
     * @param ChatappSyncPhoneNumberRequest $request
     *
     * @return ChatappSyncPhoneNumberResponse
     */
    public function chatappSyncPhoneNumber($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->chatappSyncPhoneNumberWithOptions($request, $runtime);
    }

    /**
     * Verifies the verification code and registers a user through the northbound API.
     *
     * @remarks
     * The QPS limit per user is 10 requests per second. If this limit is exceeded, API calls are throttled, which may affect your services. Call this API at a reasonable frequency.
     *
     * @param request - ChatappVerifyAndRegisterRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChatappVerifyAndRegisterResponse
     *
     * @param ChatappVerifyAndRegisterRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ChatappVerifyAndRegisterResponse
     */
    public function chatappVerifyAndRegisterWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->verifyCode) {
            @$query['VerifyCode'] = $request->verifyCode;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ChatappVerifyAndRegister',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ChatappVerifyAndRegisterResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Verifies the verification code and registers a user through the northbound API.
     *
     * @remarks
     * The QPS limit per user is 10 requests per second. If this limit is exceeded, API calls are throttled, which may affect your services. Call this API at a reasonable frequency.
     *
     * @param request - ChatappVerifyAndRegisterRequest
     *
     * @returns ChatappVerifyAndRegisterResponse
     *
     * @param ChatappVerifyAndRegisterRequest $request
     *
     * @return ChatappVerifyAndRegisterResponse
     */
    public function chatappVerifyAndRegister($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->chatappVerifyAndRegisterWithOptions($request, $runtime);
    }

    /**
     * Validates the content of a WhatsApp direct-send template.
     *
     * @param tmpReq - CheckDirectSendMessageSampleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CheckDirectSendMessageSampleResponse
     *
     * @param CheckDirectSendMessageSampleRequest $tmpReq
     * @param RuntimeOptions                      $runtime
     *
     * @return CheckDirectSendMessageSampleResponse
     */
    public function checkDirectSendMessageSampleWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CheckDirectSendMessageSampleShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->interactive) {
            $request->interactiveShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->interactive, 'Interactive', 'json');
        }

        if (null !== $tmpReq->text) {
            $request->textShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->text, 'Text', 'json');
        }

        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->interactiveShrink) {
            @$query['Interactive'] = $request->interactiveShrink;
        }

        if (null !== $request->textShrink) {
            @$query['Text'] = $request->textShrink;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CheckDirectSendMessageSample',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CheckDirectSendMessageSampleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Validates the content of a WhatsApp direct-send template.
     *
     * @param request - CheckDirectSendMessageSampleRequest
     *
     * @returns CheckDirectSendMessageSampleResponse
     *
     * @param CheckDirectSendMessageSampleRequest $request
     *
     * @return CheckDirectSendMessageSampleResponse
     */
    public function checkDirectSendMessageSample($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->checkDirectSendMessageSampleWithOptions($request, $runtime);
    }

    /**
     * Copies a template.
     *
     * @param request - CopyTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CopyTemplateResponse
     *
     * @param CopyTemplateRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return CopyTemplateResponse
     */
    public function copyTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->sceneTemplateCode) {
            @$query['SceneTemplateCode'] = $request->sceneTemplateCode;
        }

        if (null !== $request->sceneTemplateName) {
            @$query['SceneTemplateName'] = $request->sceneTemplateName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CopyTemplate',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CopyTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Copies a template.
     *
     * @param request - CopyTemplateRequest
     *
     * @returns CopyTemplateResponse
     *
     * @param CopyTemplateRequest $request
     *
     * @return CopyTemplateResponse
     */
    public function copyTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->copyTemplateWithOptions($request, $runtime);
    }

    /**
     * Creates a flow.
     *
     * @remarks
     * - You can call this operation to create a flow, or manually create a flow in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) console.
     * - After you create a flow, refer to [Flow Editor component documentation](https://help.aliyun.com/document_detail/2836818.html) to orchestrate the canvas.
     *
     * @param tmpReq - CreateChatFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateChatFlowResponse
     *
     * @param CreateChatFlowRequest $tmpReq
     * @param RuntimeOptions        $runtime
     *
     * @return CreateChatFlowResponse
     */
    public function createChatFlowWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateChatFlowShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        if (null !== $tmpReq->lifeCycleExtendData) {
            $request->lifeCycleExtendDataShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->lifeCycleExtendData, 'LifeCycleExtendData', 'json');
        }

        if (null !== $tmpReq->lifeCycleExtendDataV2) {
            $request->lifeCycleExtendDataV2Shrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->lifeCycleExtendDataV2, 'LifeCycleExtendDataV2', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->createFromFlowCode) {
            @$query['CreateFromFlowCode'] = $request->createFromFlowCode;
        }

        if (null !== $request->createFromFlowVersion) {
            @$query['CreateFromFlowVersion'] = $request->createFromFlowVersion;
        }

        if (null !== $request->flowTriggerType) {
            @$query['FlowTriggerType'] = $request->flowTriggerType;
        }

        if (null !== $request->lifeCycleExtendDataShrink) {
            @$query['LifeCycleExtendData'] = $request->lifeCycleExtendDataShrink;
        }

        if (null !== $request->lifeCycleExtendDataV2Shrink) {
            @$query['LifeCycleExtendDataV2'] = $request->lifeCycleExtendDataV2Shrink;
        }

        if (null !== $request->mode) {
            @$query['Mode'] = $request->mode;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateChatFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateChatFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a flow.
     *
     * @remarks
     * - You can call this operation to create a flow, or manually create a flow in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) console.
     * - After you create a flow, refer to [Flow Editor component documentation](https://help.aliyun.com/document_detail/2836818.html) to orchestrate the canvas.
     *
     * @param request - CreateChatFlowRequest
     *
     * @returns CreateChatFlowResponse
     *
     * @param CreateChatFlowRequest $request
     *
     * @return CreateChatFlowResponse
     */
    public function createChatFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createChatFlowWithOptions($request, $runtime);
    }

    /**
     * Creates and imports a flow.
     *
     * @remarks
     * - You can call this operation to create and import a flow, or manually create and import a flow in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) console.
     * - Before calling this operation, make sure that you have the exported flow DSL data.
     * - If you do not have the exported flow DSL data, you can click the flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) console to go to the canvas orchestration page, orchestrate canvas components, save the flow, and then export it as a JSON data file.
     *
     * @param tmpReq - CreateChatFlowByImportRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateChatFlowByImportResponse
     *
     * @param CreateChatFlowByImportRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return CreateChatFlowByImportResponse
     */
    public function createChatFlowByImportWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateChatFlowByImportShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->flowViewModel) {
            @$query['FlowViewModel'] = $request->flowViewModel;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->templateId) {
            @$query['TemplateId'] = $request->templateId;
        }

        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateChatFlowByImport',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateChatFlowByImportResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates and imports a flow.
     *
     * @remarks
     * - You can call this operation to create and import a flow, or manually create and import a flow in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) console.
     * - Before calling this operation, make sure that you have the exported flow DSL data.
     * - If you do not have the exported flow DSL data, you can click the flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) console to go to the canvas orchestration page, orchestrate canvas components, save the flow, and then export it as a JSON data file.
     *
     * @param request - CreateChatFlowByImportRequest
     *
     * @returns CreateChatFlowByImportResponse
     *
     * @param CreateChatFlowByImportRequest $request
     *
     * @return CreateChatFlowByImportResponse
     */
    public function createChatFlowByImport($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createChatFlowByImportWithOptions($request, $runtime);
    }

    /**
     * Creates chat flow log settings.
     *
     * @remarks
     * - To update chat flow log settings by calling API operations, you must first create the log settings. After the log settings are created, you can call the [ReadChatFlowLogSetting](https://api.aliyun.com/document/cams/2020-06-06/ReadChatFlowLogSetting) operation to query the log settings, and then call the [UpdateChatFlowLogSetting](https://help.aliyun.com/document_detail/2937210.html) operation to update the log settings.
     * - If you do not need to update chat flow log settings by calling API operations, you can manually update the log settings by choosing **Settings** > **Log** in [**Chat Flow Builder**](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before you call this operation, make sure that a chat flow is created.
     * - If no chat flow is created, you can manually create a chat flow in [Chat Flow Builder](https://chatapp.console.aliyun.com/ChatFlowBuilder) or call the [CreateChatFlow](https://help.aliyun.com/document_detail/2937204.html) operation to create a chat flow.
     *
     * @param request - CreateChatFlowLogSettingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateChatFlowLogSettingResponse
     *
     * @param CreateChatFlowLogSettingRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateChatFlowLogSettingResponse
     */
    public function createChatFlowLogSettingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateChatFlowLogSetting',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateChatFlowLogSettingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates chat flow log settings.
     *
     * @remarks
     * - To update chat flow log settings by calling API operations, you must first create the log settings. After the log settings are created, you can call the [ReadChatFlowLogSetting](https://api.aliyun.com/document/cams/2020-06-06/ReadChatFlowLogSetting) operation to query the log settings, and then call the [UpdateChatFlowLogSetting](https://help.aliyun.com/document_detail/2937210.html) operation to update the log settings.
     * - If you do not need to update chat flow log settings by calling API operations, you can manually update the log settings by choosing **Settings** > **Log** in [**Chat Flow Builder**](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before you call this operation, make sure that a chat flow is created.
     * - If no chat flow is created, you can manually create a chat flow in [Chat Flow Builder](https://chatapp.console.aliyun.com/ChatFlowBuilder) or call the [CreateChatFlow](https://help.aliyun.com/document_detail/2937204.html) operation to create a chat flow.
     *
     * @param request - CreateChatFlowLogSettingRequest
     *
     * @returns CreateChatFlowLogSettingResponse
     *
     * @param CreateChatFlowLogSettingRequest $request
     *
     * @return CreateChatFlowLogSettingResponse
     */
    public function createChatFlowLogSetting($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createChatFlowLogSettingWithOptions($request, $runtime);
    }

    /**
     * Initiates the migration of a phone number.
     *
     * @remarks
     * This API is limited to 10 queries per second (QPS) for each user. If you exceed this limit, API calls are throttled, which can affect your business. Call this API within the specified limit.
     *
     * @param request - CreateChatappMigrationInitiateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateChatappMigrationInitiateResponse
     *
     * @param CreateChatappMigrationInitiateRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return CreateChatappMigrationInitiateResponse
     */
    public function createChatappMigrationInitiateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->countryCode) {
            @$query['CountryCode'] = $request->countryCode;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->mobileNumber) {
            @$query['MobileNumber'] = $request->mobileNumber;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateChatappMigrationInitiate',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateChatappMigrationInitiateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initiates the migration of a phone number.
     *
     * @remarks
     * This API is limited to 10 queries per second (QPS) for each user. If you exceed this limit, API calls are throttled, which can affect your business. Call this API within the specified limit.
     *
     * @param request - CreateChatappMigrationInitiateRequest
     *
     * @returns CreateChatappMigrationInitiateResponse
     *
     * @param CreateChatappMigrationInitiateRequest $request
     *
     * @return CreateChatappMigrationInitiateResponse
     */
    public function createChatappMigrationInitiate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createChatappMigrationInitiateWithOptions($request, $runtime);
    }

    /**
     * Creates a message template. Messages can be sent after the template is approved.
     *
     * @remarks
     * ### QPS limit
     * The QPS limit for a single user calling this API operation is 50 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call this API operation at a reasonable rate.
     * ### Status changes
     * You can listen for template status and quality changes by using MNS or HTTP. For more information, see [Message receipts](https://help.aliyun.com/document_detail/421545.html).
     *
     * @param tmpReq - CreateChatappTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateChatappTemplateResponse
     *
     * @param CreateChatappTemplateRequest $tmpReq
     * @param RuntimeOptions               $runtime
     *
     * @return CreateChatappTemplateResponse
     */
    public function createChatappTemplateWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateChatappTemplateShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->components) {
            $request->componentsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->components, 'Components', 'json');
        }

        if (null !== $tmpReq->example) {
            $request->exampleShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->example, 'Example', 'json');
        }

        $query = [];
        if (null !== $request->allowCategoryChange) {
            @$query['AllowCategoryChange'] = $request->allowCategoryChange;
        }

        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->categoryChangePaused) {
            @$query['CategoryChangePaused'] = $request->categoryChangePaused;
        }

        if (null !== $request->componentsShrink) {
            @$query['Components'] = $request->componentsShrink;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->custWabaId) {
            @$query['CustWabaId'] = $request->custWabaId;
        }

        if (null !== $request->exampleShrink) {
            @$query['Example'] = $request->exampleShrink;
        }

        if (null !== $request->isvCode) {
            @$query['IsvCode'] = $request->isvCode;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->messageSendTtlSeconds) {
            @$query['MessageSendTtlSeconds'] = $request->messageSendTtlSeconds;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->productSetId) {
            @$query['ProductSetId'] = $request->productSetId;
        }

        if (null !== $request->templateType) {
            @$query['TemplateType'] = $request->templateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateChatappTemplate',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateChatappTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a message template. Messages can be sent after the template is approved.
     *
     * @remarks
     * ### QPS limit
     * The QPS limit for a single user calling this API operation is 50 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call this API operation at a reasonable rate.
     * ### Status changes
     * You can listen for template status and quality changes by using MNS or HTTP. For more information, see [Message receipts](https://help.aliyun.com/document_detail/421545.html).
     *
     * @param request - CreateChatappTemplateRequest
     *
     * @returns CreateChatappTemplateResponse
     *
     * @param CreateChatappTemplateRequest $request
     *
     * @return CreateChatappTemplateResponse
     */
    public function createChatappTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createChatappTemplateWithOptions($request, $runtime);
    }

    /**
     * Creates a custom audience.
     *
     * @param request - CreateCustomAudienceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCustomAudienceResponse
     *
     * @param CreateCustomAudienceRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return CreateCustomAudienceResponse
     */
    public function createCustomAudienceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adAccountId) {
            @$query['AdAccountId'] = $request->adAccountId;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->filePath) {
            @$query['FilePath'] = $request->filePath;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->uploadType) {
            @$query['UploadType'] = $request->uploadType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateCustomAudience',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateCustomAudienceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a custom audience.
     *
     * @param request - CreateCustomAudienceRequest
     *
     * @returns CreateCustomAudienceResponse
     *
     * @param CreateCustomAudienceRequest $request
     *
     * @return CreateCustomAudienceResponse
     */
    public function createCustomAudience($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createCustomAudienceWithOptions($request, $runtime);
    }

    /**
     * Creates a Flow.
     *
     * @remarks
     * The China Message Service (Chinese SMS) API has a single-user QPS limit of 5 calls per second. If this limit is exceeded, API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param tmpReq - CreateFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateFlowResponse
     *
     * @param CreateFlowRequest $tmpReq
     * @param RuntimeOptions    $runtime
     *
     * @return CreateFlowResponse
     */
    public function createFlowWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateFlowShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->categories) {
            $request->categoriesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->categories, 'Categories', 'json');
        }

        $query = [];
        if (null !== $request->categoriesShrink) {
            @$query['Categories'] = $request->categoriesShrink;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->endpointUri) {
            @$query['EndpointUri'] = $request->endpointUri;
        }

        if (null !== $request->flowName) {
            @$query['FlowName'] = $request->flowName;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Flow.
     *
     * @remarks
     * The China Message Service (Chinese SMS) API has a single-user QPS limit of 5 calls per second. If this limit is exceeded, API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - CreateFlowRequest
     *
     * @returns CreateFlowResponse
     *
     * @param CreateFlowRequest $request
     *
     * @return CreateFlowResponse
     */
    public function createFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createFlowWithOptions($request, $runtime);
    }

    /**
     * Creates a new flow version by copying an existing flow version.
     *
     * @remarks
     * - You can call this operation to create a new flow version. Alternatively, you can go to the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) page, click the flow name to go to the canvas orchestration page, and manually copy a new flow version.
     * - Before calling this operation, ensure that you have created a flow.
     * - If you have not created a flow, you can manually create one on the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) page or call the [CreateChatFlow](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlow) operation.
     *
     * @param tmpReq - CreateFlowVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateFlowVersionResponse
     *
     * @param CreateFlowVersionRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return CreateFlowVersionResponse
     */
    public function createFlowVersionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateFlowVersionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->flowVersionCopyFrom) {
            @$query['FlowVersionCopyFrom'] = $request->flowVersionCopyFrom;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateFlowVersion',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateFlowVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a new flow version by copying an existing flow version.
     *
     * @remarks
     * - You can call this operation to create a new flow version. Alternatively, you can go to the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) page, click the flow name to go to the canvas orchestration page, and manually copy a new flow version.
     * - Before calling this operation, ensure that you have created a flow.
     * - If you have not created a flow, you can manually create one on the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) page or call the [CreateChatFlow](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlow) operation.
     *
     * @param request - CreateFlowVersionRequest
     *
     * @returns CreateFlowVersionResponse
     *
     * @param CreateFlowVersionRequest $request
     *
     * @return CreateFlowVersionResponse
     */
    public function createFlowVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createFlowVersionWithOptions($request, $runtime);
    }

    /**
     * Creates an instance.
     *
     * @param request - CreateInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateInstanceResponse
     *
     * @param CreateInstanceRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return CreateInstanceResponse
     */
    public function createInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->contactMail) {
            @$query['ContactMail'] = $request->contactMail;
        }

        if (null !== $request->countryId) {
            @$query['CountryId'] = $request->countryId;
        }

        if (null !== $request->facebookBmId) {
            @$query['FacebookBmId'] = $request->facebookBmId;
        }

        if (null !== $request->instanceDescription) {
            @$query['InstanceDescription'] = $request->instanceDescription;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->isConfirmAudit) {
            @$query['IsConfirmAudit'] = $request->isConfirmAudit;
        }

        if (null !== $request->isvTerms) {
            @$query['IsvTerms'] = $request->isvTerms;
        }

        if (null !== $request->officeAddress) {
            @$query['OfficeAddress'] = $request->officeAddress;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateInstance',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an instance.
     *
     * @param request - CreateInstanceRequest
     *
     * @returns CreateInstanceResponse
     *
     * @param CreateInstanceRequest $request
     *
     * @return CreateInstanceResponse
     */
    public function createInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createInstanceWithOptions($request, $runtime);
    }

    /**
     * Creates a budget.
     *
     * @param request - CreateMessageCampaignRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMessageCampaignResponse
     *
     * @param CreateMessageCampaignRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return CreateMessageCampaignResponse
     */
    public function createMessageCampaignWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adAccountId) {
            @$query['AdAccountId'] = $request->adAccountId;
        }

        if (null !== $request->budget) {
            @$query['Budget'] = $request->budget;
        }

        if (null !== $request->budgetType) {
            @$query['BudgetType'] = $request->budgetType;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateMessageCampaign',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateMessageCampaignResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a budget.
     *
     * @param request - CreateMessageCampaignRequest
     *
     * @returns CreateMessageCampaignResponse
     *
     * @param CreateMessageCampaignRequest $request
     *
     * @return CreateMessageCampaignResponse
     */
    public function createMessageCampaign($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createMessageCampaignWithOptions($request, $runtime);
    }

    /**
     * Authorizes an embedded Messenger.
     *
     * @param tmpReq - CreateMessengerPageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMessengerPageResponse
     *
     * @param CreateMessengerPageRequest $tmpReq
     * @param RuntimeOptions             $runtime
     *
     * @return CreateMessengerPageResponse
     */
    public function createMessengerPageWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateMessengerPageShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->adAccountIds) {
            $request->adAccountIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->adAccountIds, 'AdAccountIds', 'json');
        }

        $query = [];
        if (null !== $request->adAccountIdsShrink) {
            @$query['AdAccountIds'] = $request->adAccountIdsShrink;
        }

        if (null !== $request->authenticationCode) {
            @$query['AuthenticationCode'] = $request->authenticationCode;
        }

        if (null !== $request->businessId) {
            @$query['BusinessId'] = $request->businessId;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateMessengerPage',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateMessengerPageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Authorizes an embedded Messenger.
     *
     * @param request - CreateMessengerPageRequest
     *
     * @returns CreateMessengerPageResponse
     *
     * @param CreateMessengerPageRequest $request
     *
     * @return CreateMessengerPageResponse
     */
    public function createMessengerPage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createMessengerPageWithOptions($request, $runtime);
    }

    /**
     * Creates a message QR code.
     *
     * @remarks
     * - After the QR code is created, users can scan it with WhatsApp to quickly open the corresponding business phone number.
     * - Before calling this operation, make sure that you have a successfully created WhatsApp message channel.
     * - If you do not have a successfully created WhatsApp message channel, you can manually create one on the
     * <props="china">[Channel Management](https://chatapp.console.aliyun.com/ChannelsManagement)
     * <props="intl">[Channel Management](https://chatapp.console.alibabacloud.com/CustomerList)
     * page.
     * #### QPS limit
     * The single-user QPS limit for this operation is 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - CreatePhoneMessageQrdlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePhoneMessageQrdlResponse
     *
     * @param CreatePhoneMessageQrdlRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CreatePhoneMessageQrdlResponse
     */
    public function createPhoneMessageQrdlWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->generateQrImage) {
            @$query['GenerateQrImage'] = $request->generateQrImage;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->prefilledMessage) {
            @$query['PrefilledMessage'] = $request->prefilledMessage;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreatePhoneMessageQrdl',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreatePhoneMessageQrdlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a message QR code.
     *
     * @remarks
     * - After the QR code is created, users can scan it with WhatsApp to quickly open the corresponding business phone number.
     * - Before calling this operation, make sure that you have a successfully created WhatsApp message channel.
     * - If you do not have a successfully created WhatsApp message channel, you can manually create one on the
     * <props="china">[Channel Management](https://chatapp.console.aliyun.com/ChannelsManagement)
     * <props="intl">[Channel Management](https://chatapp.console.alibabacloud.com/CustomerList)
     * page.
     * #### QPS limit
     * The single-user QPS limit for this operation is 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - CreatePhoneMessageQrdlRequest
     *
     * @returns CreatePhoneMessageQrdlResponse
     *
     * @param CreatePhoneMessageQrdlRequest $request
     *
     * @return CreatePhoneMessageQrdlResponse
     */
    public function createPhoneMessageQrdl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createPhoneMessageQrdlWithOptions($request, $runtime);
    }

    /**
     * Retrieves the page ID based on the embedded code and stores it in the database.
     *
     * @param tmpReq - CreateWhatsappConversionApiRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateWhatsappConversionApiResponse
     *
     * @param CreateWhatsappConversionApiRequest $tmpReq
     * @param RuntimeOptions                     $runtime
     *
     * @return CreateWhatsappConversionApiResponse
     */
    public function createWhatsappConversionApiWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CreateWhatsappConversionApiShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->permissions) {
            $request->permissionsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->permissions, 'Permissions', 'json');
        }

        $query = [];
        if (null !== $request->code) {
            @$query['Code'] = $request->code;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->permissionsShrink) {
            @$query['Permissions'] = $request->permissionsShrink;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateWhatsappConversionApi',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateWhatsappConversionApiResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the page ID based on the embedded code and stores it in the database.
     *
     * @param request - CreateWhatsappConversionApiRequest
     *
     * @returns CreateWhatsappConversionApiResponse
     *
     * @param CreateWhatsappConversionApiRequest $request
     *
     * @return CreateWhatsappConversionApiResponse
     */
    public function createWhatsappConversionApi($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createWhatsappConversionApiWithOptions($request, $runtime);
    }

    /**
     * Deletes a flow.
     *
     * @remarks
     * - You can call this operation to delete a flow, or manually delete it in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before deleting a flow, make sure that the flow is offline.
     * - A deleted flow cannot be recovered. Proceed with caution.
     *
     * @param tmpReq - DeleteChatFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteChatFlowResponse
     *
     * @param DeleteChatFlowRequest $tmpReq
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteChatFlowResponse
     */
    public function deleteChatFlowWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteChatFlowShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteChatFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteChatFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a flow.
     *
     * @remarks
     * - You can call this operation to delete a flow, or manually delete it in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before deleting a flow, make sure that the flow is offline.
     * - A deleted flow cannot be recovered. Proceed with caution.
     *
     * @param request - DeleteChatFlowRequest
     *
     * @returns DeleteChatFlowResponse
     *
     * @param DeleteChatFlowRequest $request
     *
     * @return DeleteChatFlowResponse
     */
    public function deleteChatFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteChatFlowWithOptions($request, $runtime);
    }

    /**
     * Deletes an existing IM group.
     *
     * @remarks
     * <notice>The feature to delete an IM group by calling an API operation is in the closed beta phase of Meta. Contact your account manager to apply for whitelist access.</notice>
     * - Before calling this operation, make sure that you have created an IM group.
     * - If you do not have an IM group, you can call the [AddChatGroup](https://help.aliyun.com/document_detail/2998429.html) operation to create one.
     * - An IM group cannot be recovered after it is deleted. Proceed with caution.
     *
     * @param request - DeleteChatGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteChatGroupResponse
     *
     * @param DeleteChatGroupRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteChatGroupResponse
     */
    public function deleteChatGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessNumber) {
            @$query['BusinessNumber'] = $request->businessNumber;
        }

        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteChatGroup',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteChatGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an existing IM group.
     *
     * @remarks
     * <notice>The feature to delete an IM group by calling an API operation is in the closed beta phase of Meta. Contact your account manager to apply for whitelist access.</notice>
     * - Before calling this operation, make sure that you have created an IM group.
     * - If you do not have an IM group, you can call the [AddChatGroup](https://help.aliyun.com/document_detail/2998429.html) operation to create one.
     * - An IM group cannot be recovered after it is deleted. Proceed with caution.
     *
     * @param request - DeleteChatGroupRequest
     *
     * @returns DeleteChatGroupResponse
     *
     * @param DeleteChatGroupRequest $request
     *
     * @return DeleteChatGroupResponse
     */
    public function deleteChatGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteChatGroupWithOptions($request, $runtime);
    }

    /**
     * Deletes an IM group invite link.
     *
     * @remarks
     * >Notice: The feature to delete an IM group invite link through the API is a Meta beta feature. Contact your account manager to apply for whitelist access.</notice>
     * - Before you call this operation, make sure that an IM group invite link has been added to the IM group you created.
     * - If you do not have a successfully created IM group, you can call the [AddChatGroup](https://help.aliyun.com/document_detail/2998429.html) and [AddChatGroupInviteLink](https://help.aliyun.com/document_detail/3019211.html) operations to create an IM group and add an invite link.
     * - After the IM group invite link is deleted, the IM group cannot invite members. Proceed with caution.
     *
     * @param request - DeleteChatGroupInviteLinkRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteChatGroupInviteLinkResponse
     *
     * @param DeleteChatGroupInviteLinkRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DeleteChatGroupInviteLinkResponse
     */
    public function deleteChatGroupInviteLinkWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessNumber) {
            @$query['BusinessNumber'] = $request->businessNumber;
        }

        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteChatGroupInviteLink',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteChatGroupInviteLinkResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an IM group invite link.
     *
     * @remarks
     * >Notice: The feature to delete an IM group invite link through the API is a Meta beta feature. Contact your account manager to apply for whitelist access.</notice>
     * - Before you call this operation, make sure that an IM group invite link has been added to the IM group you created.
     * - If you do not have a successfully created IM group, you can call the [AddChatGroup](https://help.aliyun.com/document_detail/2998429.html) and [AddChatGroupInviteLink](https://help.aliyun.com/document_detail/3019211.html) operations to create an IM group and add an invite link.
     * - After the IM group invite link is deleted, the IM group cannot invite members. Proceed with caution.
     *
     * @param request - DeleteChatGroupInviteLinkRequest
     *
     * @returns DeleteChatGroupInviteLinkResponse
     *
     * @param DeleteChatGroupInviteLinkRequest $request
     *
     * @return DeleteChatGroupInviteLinkResponse
     */
    public function deleteChatGroupInviteLink($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteChatGroupInviteLinkWithOptions($request, $runtime);
    }

    /**
     * Removes members from an IM group.
     *
     * @remarks
     * >Notice: The feature of removing IM group members through the API is a Meta beta feature. Contact your account manager to request whitelist access.
     * - Before calling this API operation, make sure that an IM group invite link has been added to the created IM group and members have joined the group through the link.
     * - If you do not have a created IM group, you can call the [AddChatGroup](https://help.aliyun.com/document_detail/2998429.html) and [AddChatGroupInviteLink](https://help.aliyun.com/document_detail/3019211.html) operations to create an IM group and add an invite link.
     * - After a member is removed from an IM group, the member no longer receives any messages from the group. Proceed with caution.
     *
     * @param tmpReq - DeleteChatGroupParticipantsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteChatGroupParticipantsResponse
     *
     * @param DeleteChatGroupParticipantsRequest $tmpReq
     * @param RuntimeOptions                     $runtime
     *
     * @return DeleteChatGroupParticipantsResponse
     */
    public function deleteChatGroupParticipantsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteChatGroupParticipantsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->list) {
            $request->listShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->list, 'List', 'json');
        }

        $query = [];
        if (null !== $request->businessNumber) {
            @$query['BusinessNumber'] = $request->businessNumber;
        }

        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->listShrink) {
            @$query['List'] = $request->listShrink;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteChatGroupParticipants',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteChatGroupParticipantsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes members from an IM group.
     *
     * @remarks
     * >Notice: The feature of removing IM group members through the API is a Meta beta feature. Contact your account manager to request whitelist access.
     * - Before calling this API operation, make sure that an IM group invite link has been added to the created IM group and members have joined the group through the link.
     * - If you do not have a created IM group, you can call the [AddChatGroup](https://help.aliyun.com/document_detail/2998429.html) and [AddChatGroupInviteLink](https://help.aliyun.com/document_detail/3019211.html) operations to create an IM group and add an invite link.
     * - After a member is removed from an IM group, the member no longer receives any messages from the group. Proceed with caution.
     *
     * @param request - DeleteChatGroupParticipantsRequest
     *
     * @returns DeleteChatGroupParticipantsResponse
     *
     * @param DeleteChatGroupParticipantsRequest $request
     *
     * @return DeleteChatGroupParticipantsResponse
     */
    public function deleteChatGroupParticipants($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteChatGroupParticipantsWithOptions($request, $runtime);
    }

    /**
     * Deletes a message template.
     *
     * @remarks
     * ### QPS limit
     * This operation allows a maximum of 5 requests per second per account. Excess requests are throttled, which may affect your business. Stay within the specified limit.
     *
     * @param request - DeleteChatappTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteChatappTemplateResponse
     *
     * @param DeleteChatappTemplateRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteChatappTemplateResponse
     */
    public function deleteChatappTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->custWabaId) {
            @$query['CustWabaId'] = $request->custWabaId;
        }

        if (null !== $request->isvCode) {
            @$query['IsvCode'] = $request->isvCode;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        if (null !== $request->templateType) {
            @$query['TemplateType'] = $request->templateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteChatappTemplate',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteChatappTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a message template.
     *
     * @remarks
     * ### QPS limit
     * This operation allows a maximum of 5 requests per second per account. Excess requests are throttled, which may affect your business. Stay within the specified limit.
     *
     * @param request - DeleteChatappTemplateRequest
     *
     * @returns DeleteChatappTemplateResponse
     *
     * @param DeleteChatappTemplateRequest $request
     *
     * @return DeleteChatappTemplateResponse
     */
    public function deleteChatappTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteChatappTemplateWithOptions($request, $runtime);
    }

    /**
     * Deletes a contact.
     *
     * @param tmpReq - DeleteContactsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteContactsResponse
     *
     * @param DeleteContactsRequest $tmpReq
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteContactsResponse
     */
    public function deleteContactsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteContactsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->contactDetails) {
            @$query['ContactDetails'] = $request->contactDetails;
        }

        if (null !== $request->contactName) {
            @$query['ContactName'] = $request->contactName;
        }

        if (null !== $request->country) {
            @$query['Country'] = $request->country;
        }

        if (null !== $request->filePath) {
            @$query['FilePath'] = $request->filePath;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteContacts',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteContactsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a contact.
     *
     * @param request - DeleteContactsRequest
     *
     * @returns DeleteContactsResponse
     *
     * @param DeleteContactsRequest $request
     *
     * @return DeleteContactsResponse
     */
    public function deleteContacts($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteContactsWithOptions($request, $runtime);
    }

    /**
     * Deletes contacts.
     *
     * @param request - DeleteContactsByIdsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteContactsByIdsResponse
     *
     * @param DeleteContactsByIdsRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteContactsByIdsResponse
     */
    public function deleteContactsByIdsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contacts) {
            @$query['Contacts'] = $request->contacts;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteContactsByIds',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteContactsByIdsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes contacts.
     *
     * @param request - DeleteContactsByIdsRequest
     *
     * @returns DeleteContactsByIdsResponse
     *
     * @param DeleteContactsByIdsRequest $request
     *
     * @return DeleteContactsByIdsResponse
     */
    public function deleteContactsByIds($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteContactsByIdsWithOptions($request, $runtime);
    }

    /**
     * Deletes a flow. Only flows in the DRAFT state can be deleted.
     *
     * @remarks
     * The queries per second (QPS) limit per user for this API operation is 5. If you exceed this limit, API calls are throttled, which may affect your business. Call this API operation at a reasonable rate.
     *
     * @param request - DeleteFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteFlowResponse
     *
     * @param DeleteFlowRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return DeleteFlowResponse
     */
    public function deleteFlowWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->flowId) {
            @$query['FlowId'] = $request->flowId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a flow. Only flows in the DRAFT state can be deleted.
     *
     * @remarks
     * The queries per second (QPS) limit per user for this API operation is 5. If you exceed this limit, API calls are throttled, which may affect your business. Call this API operation at a reasonable rate.
     *
     * @param request - DeleteFlowRequest
     *
     * @returns DeleteFlowResponse
     *
     * @param DeleteFlowRequest $request
     *
     * @return DeleteFlowResponse
     */
    public function deleteFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteFlowWithOptions($request, $runtime);
    }

    /**
     * Deletes a flow version.
     *
     * @remarks
     * - You can call this operation to delete a flow version, or click the flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) to go to the canvas orchestration page and manually delete the flow version.
     * - Before calling this operation, ensure that the flow version is offline and that at least two flow versions are available.
     * - If your flow version is online, you can click the flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) to go to the canvas orchestration page and manually take the flow version offline, or call the [OfflineFlowVersion](https://api.aliyun.com/document/cams/2020-06-06/OfflineFlowVersion) operation to take the flow version offline.
     * - After a flow version is deleted, the orchestrated canvas flow cannot be recovered. Proceed with caution.
     *
     * @param tmpReq - DeleteFlowVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteFlowVersionResponse
     *
     * @param DeleteFlowVersionRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteFlowVersionResponse
     */
    public function deleteFlowVersionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteFlowVersionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->flowVersion) {
            @$query['FlowVersion'] = $request->flowVersion;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteFlowVersion',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteFlowVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a flow version.
     *
     * @remarks
     * - You can call this operation to delete a flow version, or click the flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) to go to the canvas orchestration page and manually delete the flow version.
     * - Before calling this operation, ensure that the flow version is offline and that at least two flow versions are available.
     * - If your flow version is online, you can click the flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) to go to the canvas orchestration page and manually take the flow version offline, or call the [OfflineFlowVersion](https://api.aliyun.com/document/cams/2020-06-06/OfflineFlowVersion) operation to take the flow version offline.
     * - After a flow version is deleted, the orchestrated canvas flow cannot be recovered. Proceed with caution.
     *
     * @param request - DeleteFlowVersionRequest
     *
     * @returns DeleteFlowVersionResponse
     *
     * @param DeleteFlowVersionRequest $request
     *
     * @return DeleteFlowVersionResponse
     */
    public function deleteFlowVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteFlowVersionWithOptions($request, $runtime);
    }

    /**
     * Deletes a group.
     *
     * @param request - DeleteGroupByIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGroupByIdResponse
     *
     * @param DeleteGroupByIdRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteGroupByIdResponse
     */
    public function deleteGroupByIdWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteGroupById',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteGroupByIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a group.
     *
     * @param request - DeleteGroupByIdRequest
     *
     * @returns DeleteGroupByIdResponse
     *
     * @param DeleteGroupByIdRequest $request
     *
     * @return DeleteGroupByIdResponse
     */
    public function deleteGroupById($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteGroupByIdWithOptions($request, $runtime);
    }

    /**
     * Deletes a page of an instance.
     *
     * @param request - DeleteInstagramPageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteInstagramPageResponse
     *
     * @param DeleteInstagramPageRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteInstagramPageResponse
     */
    public function deleteInstagramPageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteInstagramPage',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteInstagramPageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a page of an instance.
     *
     * @param request - DeleteInstagramPageRequest
     *
     * @returns DeleteInstagramPageResponse
     *
     * @param DeleteInstagramPageRequest $request
     *
     * @return DeleteInstagramPageResponse
     */
    public function deleteInstagramPage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteInstagramPageWithOptions($request, $runtime);
    }

    /**
     * Deletes an instance.
     *
     * @param request - DeleteInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteInstanceResponse
     *
     * @param DeleteInstanceRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteInstanceResponse
     */
    public function deleteInstanceWithOptions($request, $runtime)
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
            'action' => 'DeleteInstance',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an instance.
     *
     * @param request - DeleteInstanceRequest
     *
     * @returns DeleteInstanceResponse
     *
     * @param DeleteInstanceRequest $request
     *
     * @return DeleteInstanceResponse
     */
    public function deleteInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteInstanceWithOptions($request, $runtime);
    }

    /**
     * Deletes a marketing campaign.
     *
     * @param request - DeleteMarketingFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMarketingFlowResponse
     *
     * @param DeleteMarketingFlowRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteMarketingFlowResponse
     */
    public function deleteMarketingFlowWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->activityCode) {
            @$query['ActivityCode'] = $request->activityCode;
        }

        if (null !== $request->activityId) {
            @$query['ActivityId'] = $request->activityId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMarketingFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMarketingFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a marketing campaign.
     *
     * @param request - DeleteMarketingFlowRequest
     *
     * @returns DeleteMarketingFlowResponse
     *
     * @param DeleteMarketingFlowRequest $request
     *
     * @return DeleteMarketingFlowResponse
     */
    public function deleteMarketingFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMarketingFlowWithOptions($request, $runtime);
    }

    /**
     * Deletes the campaign budget created for sending Messenger messages.
     *
     * @param request - DeleteMessageCampaignRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMessageCampaignResponse
     *
     * @param DeleteMessageCampaignRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteMessageCampaignResponse
     */
    public function deleteMessageCampaignWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adAccountId) {
            @$query['AdAccountId'] = $request->adAccountId;
        }

        if (null !== $request->campaignId) {
            @$query['CampaignId'] = $request->campaignId;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMessageCampaign',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMessageCampaignResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the campaign budget created for sending Messenger messages.
     *
     * @param request - DeleteMessageCampaignRequest
     *
     * @returns DeleteMessageCampaignResponse
     *
     * @param DeleteMessageCampaignRequest $request
     *
     * @return DeleteMessageCampaignResponse
     */
    public function deleteMessageCampaign($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMessageCampaignWithOptions($request, $runtime);
    }

    /**
     * Deletes a Messenger page.
     *
     * @param request - DeleteMessengerPageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMessengerPageResponse
     *
     * @param DeleteMessengerPageRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteMessengerPageResponse
     */
    public function deleteMessengerPageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMessengerPage',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMessengerPageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Messenger page.
     *
     * @param request - DeleteMessengerPageRequest
     *
     * @returns DeleteMessengerPageResponse
     *
     * @param DeleteMessengerPageRequest $request
     *
     * @return DeleteMessengerPageResponse
     */
    public function deleteMessengerPage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMessengerPageWithOptions($request, $runtime);
    }

    /**
     * Deletes a message QR code.
     *
     * @remarks
     * - After you delete a message QR code, users can no longer open the corresponding business phone number by scanning the original QR code. Proceed with caution.
     * - Before calling this operation, make sure that you have a successfully created message QR code.
     * - If you do not have a successfully created message QR code, call the [CreatePhoneMessageQrdl](https://help.aliyun.com/document_detail/2638749.html) operation to create one first.
     * #### QPS limit
     * The single-user QPS limit for this operation is 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as appropriate.
     *
     * @param request - DeletePhoneMessageQrdlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeletePhoneMessageQrdlResponse
     *
     * @param DeletePhoneMessageQrdlRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DeletePhoneMessageQrdlResponse
     */
    public function deletePhoneMessageQrdlWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->qrdlCode) {
            @$query['QrdlCode'] = $request->qrdlCode;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeletePhoneMessageQrdl',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeletePhoneMessageQrdlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a message QR code.
     *
     * @remarks
     * - After you delete a message QR code, users can no longer open the corresponding business phone number by scanning the original QR code. Proceed with caution.
     * - Before calling this operation, make sure that you have a successfully created message QR code.
     * - If you do not have a successfully created message QR code, call the [CreatePhoneMessageQrdl](https://help.aliyun.com/document_detail/2638749.html) operation to create one first.
     * #### QPS limit
     * The single-user QPS limit for this operation is 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as appropriate.
     *
     * @param request - DeletePhoneMessageQrdlRequest
     *
     * @returns DeletePhoneMessageQrdlResponse
     *
     * @param DeletePhoneMessageQrdlRequest $request
     *
     * @return DeletePhoneMessageQrdlResponse
     */
    public function deletePhoneMessageQrdl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deletePhoneMessageQrdlWithOptions($request, $runtime);
    }

    /**
     * Deletes the WhatsApp user name for a business phone number.
     *
     * @param request - DeleteWhatsappUserNameRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteWhatsappUserNameResponse
     *
     * @param DeleteWhatsappUserNameRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteWhatsappUserNameResponse
     */
    public function deleteWhatsappUserNameWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteWhatsappUserName',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteWhatsappUserNameResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the WhatsApp user name for a business phone number.
     *
     * @param request - DeleteWhatsappUserNameRequest
     *
     * @returns DeleteWhatsappUserNameResponse
     *
     * @param DeleteWhatsappUserNameRequest $request
     *
     * @return DeleteWhatsappUserNameResponse
     */
    public function deleteWhatsappUserName($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteWhatsappUserNameWithOptions($request, $runtime);
    }

    /**
     * Deprecates a Flow.
     *
     * @remarks
     * The China Message Service API has a single-user QPS limit of 5 calls per second. If this limit is exceeded, API calls are throttled, which may affect your business. Call this operation at a reasonable frequency.
     *
     * @param request - DeprecateFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeprecateFlowResponse
     *
     * @param DeprecateFlowRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeprecateFlowResponse
     */
    public function deprecateFlowWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->flowId) {
            @$query['FlowId'] = $request->flowId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeprecateFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeprecateFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deprecates a Flow.
     *
     * @remarks
     * The China Message Service API has a single-user QPS limit of 5 calls per second. If this limit is exceeded, API calls are throttled, which may affect your business. Call this operation at a reasonable frequency.
     *
     * @param request - DeprecateFlowRequest
     *
     * @returns DeprecateFlowResponse
     *
     * @param DeprecateFlowRequest $request
     *
     * @return DeprecateFlowResponse
     */
    public function deprecateFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deprecateFlowWithOptions($request, $runtime);
    }

    /**
     * Enables WhatsApp-related metric collection.
     *
     * @remarks
     * - Before you retrieve metrics for the message sending volume of WhatsApp-type channels or metrics related to Marketing-type templates by calling API operations, call this operation to enable WhatsApp ROI metric collection.
     * - After you enable WhatsApp ROI metric collection, at least one day is required before metric data becomes available. Message sending volume metrics and Marketing-type template metrics for messages sent before the feature is enabled are not collected.
     * - After you enable WhatsApp ROI metric collection, you can call the [GetChatappPhoneNumberMetric](https://help.aliyun.com/document_detail/2557788.html) operation to query the sending volume metrics of a phone number, or call the [GetChatappTemplateMetric](https://help.aliyun.com/document_detail/2557790.html) operation to query metrics related to Marketing-type templates.
     * ### QPS limit
     * The single-user QPS limit for this operation is 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - EnableWhatsappROIMetricRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableWhatsappROIMetricResponse
     *
     * @param EnableWhatsappROIMetricRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return EnableWhatsappROIMetricResponse
     */
    public function enableWhatsappROIMetricWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->isvCode) {
            @$query['IsvCode'] = $request->isvCode;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableWhatsappROIMetric',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableWhatsappROIMetricResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables WhatsApp-related metric collection.
     *
     * @remarks
     * - Before you retrieve metrics for the message sending volume of WhatsApp-type channels or metrics related to Marketing-type templates by calling API operations, call this operation to enable WhatsApp ROI metric collection.
     * - After you enable WhatsApp ROI metric collection, at least one day is required before metric data becomes available. Message sending volume metrics and Marketing-type template metrics for messages sent before the feature is enabled are not collected.
     * - After you enable WhatsApp ROI metric collection, you can call the [GetChatappPhoneNumberMetric](https://help.aliyun.com/document_detail/2557788.html) operation to query the sending volume metrics of a phone number, or call the [GetChatappTemplateMetric](https://help.aliyun.com/document_detail/2557790.html) operation to query metrics related to Marketing-type templates.
     * ### QPS limit
     * The single-user QPS limit for this operation is 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - EnableWhatsappROIMetricRequest
     *
     * @returns EnableWhatsappROIMetricResponse
     *
     * @param EnableWhatsappROIMetricRequest $request
     *
     * @return EnableWhatsappROIMetricResponse
     */
    public function enableWhatsappROIMetric($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableWhatsappROIMetricWithOptions($request, $runtime);
    }

    /**
     * Associates a phone number or business account ID with a flow.
     *
     * @remarks
     * - You can call this operation to associate a phone number or business account ID with a flow. You can also manually bind them on the **Settings** page in the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before you call this operation, ensure that you have created a flow and a message channel of the corresponding flow type.
     * - For the WhatsApp channel type, you must have completed [WABA registration and binding](https://help.aliyun.com/document_detail/172335.html) and [added a phone number](https://help.aliyun.com/document_detail/2656131.html).
     * - For the Messenger channel type, you must have [connected a Page account](https://help.aliyun.com/document_detail/2837713.html).
     * - For the Instagram channel type, you must have [connected a professional account](https://help.aliyun.com/document_detail/2837720.html).
     * <props="intl">- For the Viber channel type, you must have [applied for a service account](https://help.aliyun.com/document_detail/2807995.html).
     *
     * @param tmpReq - FlowBindPhoneRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FlowBindPhoneResponse
     *
     * @param FlowBindPhoneRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return FlowBindPhoneResponse
     */
    public function flowBindPhoneWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new FlowBindPhoneShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->multiWabaPhoneNumbers) {
            $request->multiWabaPhoneNumbersShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->multiWabaPhoneNumbers, 'MultiWabaPhoneNumbers', 'json');
        }

        if (null !== $tmpReq->phoneNumbers) {
            $request->phoneNumbersShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->phoneNumbers, 'PhoneNumbers', 'json');
        }

        $query = [];
        if (null !== $request->channelCode) {
            @$query['ChannelCode'] = $request->channelCode;
        }

        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->flowVersion) {
            @$query['FlowVersion'] = $request->flowVersion;
        }

        if (null !== $request->multiWabaPhoneNumbersShrink) {
            @$query['MultiWabaPhoneNumbers'] = $request->multiWabaPhoneNumbersShrink;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumbersShrink) {
            @$query['PhoneNumbers'] = $request->phoneNumbersShrink;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->wabaId) {
            @$query['WabaId'] = $request->wabaId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'FlowBindPhone',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return FlowBindPhoneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Associates a phone number or business account ID with a flow.
     *
     * @remarks
     * - You can call this operation to associate a phone number or business account ID with a flow. You can also manually bind them on the **Settings** page in the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before you call this operation, ensure that you have created a flow and a message channel of the corresponding flow type.
     * - For the WhatsApp channel type, you must have completed [WABA registration and binding](https://help.aliyun.com/document_detail/172335.html) and [added a phone number](https://help.aliyun.com/document_detail/2656131.html).
     * - For the Messenger channel type, you must have [connected a Page account](https://help.aliyun.com/document_detail/2837713.html).
     * - For the Instagram channel type, you must have [connected a professional account](https://help.aliyun.com/document_detail/2837720.html).
     * <props="intl">- For the Viber channel type, you must have [applied for a service account](https://help.aliyun.com/document_detail/2807995.html).
     *
     * @param request - FlowBindPhoneRequest
     *
     * @returns FlowBindPhoneResponse
     *
     * @param FlowBindPhoneRequest $request
     *
     * @return FlowBindPhoneResponse
     */
    public function flowBindPhone($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->flowBindPhoneWithOptions($request, $runtime);
    }

    /**
     * Rebinds a phone number or a merchant account ID to a flow.
     *
     * @remarks
     * - You can call this operation to rebind a phone number or a merchant account ID to a bound flow. You can also manually rebind it on the **Settings** page in the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before calling this operation, ensure that the flow you created is bound to a phone number or a merchant account ID.
     * - If you are binding a phone number or a merchant account ID to a flow for the first time, you can call the [FlowBindPhone](https://api.aliyun.com/document/cams/2020-06-06/FlowBindPhone) operation.
     *
     * @param tmpReq - FlowRebindPhoneRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FlowRebindPhoneResponse
     *
     * @param FlowRebindPhoneRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return FlowRebindPhoneResponse
     */
    public function flowRebindPhoneWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new FlowRebindPhoneShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->multiWabaPhoneNumbers) {
            $request->multiWabaPhoneNumbersShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->multiWabaPhoneNumbers, 'MultiWabaPhoneNumbers', 'json');
        }

        if (null !== $tmpReq->phoneNumbers) {
            $request->phoneNumbersShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->phoneNumbers, 'PhoneNumbers', 'json');
        }

        $query = [];
        if (null !== $request->channelCode) {
            @$query['ChannelCode'] = $request->channelCode;
        }

        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->flowVersion) {
            @$query['FlowVersion'] = $request->flowVersion;
        }

        if (null !== $request->multiWabaPhoneNumbersShrink) {
            @$query['MultiWabaPhoneNumbers'] = $request->multiWabaPhoneNumbersShrink;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumbersShrink) {
            @$query['PhoneNumbers'] = $request->phoneNumbersShrink;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->wabaId) {
            @$query['WabaId'] = $request->wabaId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'FlowRebindPhone',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return FlowRebindPhoneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Rebinds a phone number or a merchant account ID to a flow.
     *
     * @remarks
     * - You can call this operation to rebind a phone number or a merchant account ID to a bound flow. You can also manually rebind it on the **Settings** page in the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before calling this operation, ensure that the flow you created is bound to a phone number or a merchant account ID.
     * - If you are binding a phone number or a merchant account ID to a flow for the first time, you can call the [FlowBindPhone](https://api.aliyun.com/document/cams/2020-06-06/FlowBindPhone) operation.
     *
     * @param request - FlowRebindPhoneRequest
     *
     * @returns FlowRebindPhoneResponse
     *
     * @param FlowRebindPhoneRequest $request
     *
     * @return FlowRebindPhoneResponse
     */
    public function flowRebindPhone($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->flowRebindPhoneWithOptions($request, $runtime);
    }

    /**
     * Dissociates a phone number or merchant account ID from a flow.
     *
     * @remarks
     * - Before you call this operation, ensure that your flow is offline. If your flow is online, click the flow name on the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) page to go to the canvas orchestration page and manually take it offline, or call the [OfflineFlowVersion](https://api.aliyun.com/document/cams/2020-06-06/OfflineFlowVersion) operation to take the flow offline.
     * - You can call this operation to dissociate a phone number or merchant account ID from a flow, or manually dissociate it on the **Settings** page in the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before you call this operation, ensure that a phone number or merchant account ID is associated with the flow you created.
     * - If no phone number or merchant account ID is associated, you can manually associate one on the **Settings** page in the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder) or call the [FlowBindPhone](https://help.aliyun.com/document_detail/2937190.html) operation.
     * - After a phone number or merchant account ID is dissociated from a flow, the flow cannot be taken online. You must associate a phone number or merchant account ID again before the flow can be taken online.
     *
     * @param tmpReq - FlowUnbindPhoneRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns FlowUnbindPhoneResponse
     *
     * @param FlowUnbindPhoneRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return FlowUnbindPhoneResponse
     */
    public function flowUnbindPhoneWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new FlowUnbindPhoneShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->phoneNumbers) {
            $request->phoneNumbersShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->phoneNumbers, 'PhoneNumbers', 'json');
        }

        $query = [];
        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->flowVersion) {
            @$query['FlowVersion'] = $request->flowVersion;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumbersShrink) {
            @$query['PhoneNumbers'] = $request->phoneNumbersShrink;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'FlowUnbindPhone',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return FlowUnbindPhoneResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Dissociates a phone number or merchant account ID from a flow.
     *
     * @remarks
     * - Before you call this operation, ensure that your flow is offline. If your flow is online, click the flow name on the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) page to go to the canvas orchestration page and manually take it offline, or call the [OfflineFlowVersion](https://api.aliyun.com/document/cams/2020-06-06/OfflineFlowVersion) operation to take the flow offline.
     * - You can call this operation to dissociate a phone number or merchant account ID from a flow, or manually dissociate it on the **Settings** page in the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before you call this operation, ensure that a phone number or merchant account ID is associated with the flow you created.
     * - If no phone number or merchant account ID is associated, you can manually associate one on the **Settings** page in the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder) or call the [FlowBindPhone](https://help.aliyun.com/document_detail/2937190.html) operation.
     * - After a phone number or merchant account ID is dissociated from a flow, the flow cannot be taken online. You must associate a phone number or merchant account ID again before the flow can be taken online.
     *
     * @param request - FlowUnbindPhoneRequest
     *
     * @returns FlowUnbindPhoneResponse
     *
     * @param FlowUnbindPhoneRequest $request
     *
     * @return FlowUnbindPhoneResponse
     */
    public function flowUnbindPhone($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->flowUnbindPhoneWithOptions($request, $runtime);
    }

    /**
     * Retrieves a temporary URL.
     *
     * @param request - GeneratePresignedUrlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GeneratePresignedUrlResponse
     *
     * @param GeneratePresignedUrlRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GeneratePresignedUrlResponse
     */
    public function generatePresignedUrlWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->filePath) {
            @$query['FilePath'] = $request->filePath;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GeneratePresignedUrl',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GeneratePresignedUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a temporary URL.
     *
     * @param request - GeneratePresignedUrlRequest
     *
     * @returns GeneratePresignedUrlResponse
     *
     * @param GeneratePresignedUrlRequest $request
     *
     * @return GeneratePresignedUrlResponse
     */
    public function generatePresignedUrl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->generatePresignedUrlWithOptions($request, $runtime);
    }

    /**
     * Queries personal pending review requests by type.
     *
     * @param request - GetAuditRequestByTypeUnAuditRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAuditRequestByTypeUnAuditResponse
     *
     * @param GetAuditRequestByTypeUnAuditRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return GetAuditRequestByTypeUnAuditResponse
     */
    public function getAuditRequestByTypeUnAuditWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->requestType) {
            @$query['RequestType'] = $request->requestType;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAuditRequestByTypeUnAudit',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAuditRequestByTypeUnAuditResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries personal pending review requests by type.
     *
     * @param request - GetAuditRequestByTypeUnAuditRequest
     *
     * @returns GetAuditRequestByTypeUnAuditResponse
     *
     * @param GetAuditRequestByTypeUnAuditRequest $request
     *
     * @return GetAuditRequestByTypeUnAuditResponse
     */
    public function getAuditRequestByTypeUnAudit($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAuditRequestByTypeUnAuditWithOptions($request, $runtime);
    }

    /**
     * Retrieves auto-generated templates.
     *
     * @param request - GetAutoGeneratedTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAutoGeneratedTemplateResponse
     *
     * @param GetAutoGeneratedTemplateRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetAutoGeneratedTemplateResponse
     */
    public function getAutoGeneratedTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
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
            'action' => 'GetAutoGeneratedTemplate',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetAutoGeneratedTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves auto-generated templates.
     *
     * @param request - GetAutoGeneratedTemplateRequest
     *
     * @returns GetAutoGeneratedTemplateResponse
     *
     * @param GetAutoGeneratedTemplateRequest $request
     *
     * @return GetAutoGeneratedTemplateResponse
     */
    public function getAutoGeneratedTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getAutoGeneratedTemplateWithOptions($request, $runtime);
    }

    /**
     * Retrieves ChatFlow runtime data.
     *
     * @remarks
     * - Before calling this operation, ensure that the flow you created is online and has been triggered.
     * - If your flow is not online, click the flow name on the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) page to go to the canvas orchestration page and manually bring the flow online, or call the [OnlineFlowVersion](https://api.aliyun.com/document/cams/2020-06-06/OnlineFlowVersion) operation to bring the flow online.
     * - For flows with a manual trigger, trigger the flow by calling the [TriggerChatFlow](https://help.aliyun.com/document_detail/2859101.html) operation or by associating a marketing campaign on the [Marketing Campaign Management](https://chatapp.console.aliyun.com/MarketingActivityManagement) page.
     * - Flows with a non-manual trigger do not require manual triggering. The flow is automatically triggered after a message is sent to the merchant from the associated bound merchant account.
     *
     * @param tmpReq - GetChatFlowMetricRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetChatFlowMetricResponse
     *
     * @param GetChatFlowMetricRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return GetChatFlowMetricResponse
     */
    public function getChatFlowMetricWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetChatFlowMetricShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        if (null !== $tmpReq->metricParam) {
            $request->metricParamShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->metricParam, 'MetricParam', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->flowVersion) {
            @$query['FlowVersion'] = $request->flowVersion;
        }

        if (null !== $request->from) {
            @$query['From'] = $request->from;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->metricParamShrink) {
            @$query['MetricParam'] = $request->metricParamShrink;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->to) {
            @$query['To'] = $request->to;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetChatFlowMetric',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetChatFlowMetricResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves ChatFlow runtime data.
     *
     * @remarks
     * - Before calling this operation, ensure that the flow you created is online and has been triggered.
     * - If your flow is not online, click the flow name on the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) page to go to the canvas orchestration page and manually bring the flow online, or call the [OnlineFlowVersion](https://api.aliyun.com/document/cams/2020-06-06/OnlineFlowVersion) operation to bring the flow online.
     * - For flows with a manual trigger, trigger the flow by calling the [TriggerChatFlow](https://help.aliyun.com/document_detail/2859101.html) operation or by associating a marketing campaign on the [Marketing Campaign Management](https://chatapp.console.aliyun.com/MarketingActivityManagement) page.
     * - Flows with a non-manual trigger do not require manual triggering. The flow is automatically triggered after a message is sent to the merchant from the associated bound merchant account.
     *
     * @param request - GetChatFlowMetricRequest
     *
     * @returns GetChatFlowMetricResponse
     *
     * @param GetChatFlowMetricRequest $request
     *
     * @return GetChatFlowMetricResponse
     */
    public function getChatFlowMetric($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getChatFlowMetricWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a flow template.
     *
     * @remarks
     * - You can call this operation to query the details of a flow template. You can also click the template name on the **View Templates** page in [**Chat Flow Builder**](https://chatapp.console.aliyun.com/ChatFlowBuilder) to view the template details.
     * - After you view the template details by clicking the template name on the **View Templates** page in [**Chat Flow Builder**](https://chatapp.console.aliyun.com/ChatFlowBuilder), you can directly use the template to create a flow.
     *
     * @param request - GetChatFlowTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetChatFlowTemplateResponse
     *
     * @param GetChatFlowTemplateRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return GetChatFlowTemplateResponse
     */
    public function getChatFlowTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetChatFlowTemplate',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetChatFlowTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a flow template.
     *
     * @remarks
     * - You can call this operation to query the details of a flow template. You can also click the template name on the **View Templates** page in [**Chat Flow Builder**](https://chatapp.console.aliyun.com/ChatFlowBuilder) to view the template details.
     * - After you view the template details by clicking the template name on the **View Templates** page in [**Chat Flow Builder**](https://chatapp.console.aliyun.com/ChatFlowBuilder), you can directly use the template to create a flow.
     *
     * @param request - GetChatFlowTemplateRequest
     *
     * @returns GetChatFlowTemplateResponse
     *
     * @param GetChatFlowTemplateRequest $request
     *
     * @return GetChatFlowTemplateResponse
     */
    public function getChatFlowTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getChatFlowTemplateWithOptions($request, $runtime);
    }

    /**
     * Queries the activation status of ChatApp.
     *
     * @param request - GetChatappOpenStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetChatappOpenStatusResponse
     *
     * @param GetChatappOpenStatusRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GetChatappOpenStatusResponse
     */
    public function getChatappOpenStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetChatappOpenStatus',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetChatappOpenStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the activation status of ChatApp.
     *
     * @param request - GetChatappOpenStatusRequest
     *
     * @returns GetChatappOpenStatusResponse
     *
     * @param GetChatappOpenStatusRequest $request
     *
     * @return GetChatappOpenStatusResponse
     */
    public function getChatappOpenStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getChatappOpenStatusWithOptions($request, $runtime);
    }

    /**
     * Queries the message sending volume metrics for a WhatsApp channel phone number.
     *
     * @remarks
     * - This operation can only query the sending volume metrics for phone numbers on WhatsApp channels.
     * - You can call this operation to query phone number sending volume metrics, or view them in the <props="china">[**Channels Management**](https://chatapp.console.aliyun.com/ChannelsManagement)<props="intl">[**Channels Management**](https://chatapp.console.alibabacloud.com/CustomerList) > **Manage** > **Customer Statistics Daily Report** page.
     * - Before calling this operation, call the [EnableWhatsAppROIMetric](https://help.aliyun.com/document_detail/2557789.html) operation to enable WhatsApp ROI metric collection. After enabling, at least one day is required before statistics become available. Message sending volume metrics for messages sent before enabling are not collected.
     * - After enabling WhatsApp ROI metric collection, ensure that your channel has successfully sent messages. You can send messages on the <props="china">[**Channels Management**](https://chatapp.console.aliyun.com/ChannelsManagement)<props="intl">[**Channels Management**](https://chatapp.console.alibabacloud.com/CustomerList) > **Manage** > **Send Message** page, or by calling the [SendChatappMessage](https://help.aliyun.com/document_detail/432208.html) or [SendChatappMassMessage](https://help.aliyun.com/document_detail/447926.html) operation.
     * ### QPS limit
     * The single-user QPS limit for this operation is 50 calls per second. Requests that exceed this limit are throttled, which may affect your business. Call this operation as appropriate.
     *
     * @param request - GetChatappPhoneNumberMetricRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetChatappPhoneNumberMetricResponse
     *
     * @param GetChatappPhoneNumberMetricRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return GetChatappPhoneNumberMetricResponse
     */
    public function getChatappPhoneNumberMetricWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->end) {
            @$query['End'] = $request->end;
        }

        if (null !== $request->granularity) {
            @$query['Granularity'] = $request->granularity;
        }

        if (null !== $request->isvCode) {
            @$query['IsvCode'] = $request->isvCode;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->start) {
            @$query['Start'] = $request->start;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetChatappPhoneNumberMetric',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetChatappPhoneNumberMetricResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the message sending volume metrics for a WhatsApp channel phone number.
     *
     * @remarks
     * - This operation can only query the sending volume metrics for phone numbers on WhatsApp channels.
     * - You can call this operation to query phone number sending volume metrics, or view them in the <props="china">[**Channels Management**](https://chatapp.console.aliyun.com/ChannelsManagement)<props="intl">[**Channels Management**](https://chatapp.console.alibabacloud.com/CustomerList) > **Manage** > **Customer Statistics Daily Report** page.
     * - Before calling this operation, call the [EnableWhatsAppROIMetric](https://help.aliyun.com/document_detail/2557789.html) operation to enable WhatsApp ROI metric collection. After enabling, at least one day is required before statistics become available. Message sending volume metrics for messages sent before enabling are not collected.
     * - After enabling WhatsApp ROI metric collection, ensure that your channel has successfully sent messages. You can send messages on the <props="china">[**Channels Management**](https://chatapp.console.aliyun.com/ChannelsManagement)<props="intl">[**Channels Management**](https://chatapp.console.alibabacloud.com/CustomerList) > **Manage** > **Send Message** page, or by calling the [SendChatappMessage](https://help.aliyun.com/document_detail/432208.html) or [SendChatappMassMessage](https://help.aliyun.com/document_detail/447926.html) operation.
     * ### QPS limit
     * The single-user QPS limit for this operation is 50 calls per second. Requests that exceed this limit are throttled, which may affect your business. Call this operation as appropriate.
     *
     * @param request - GetChatappPhoneNumberMetricRequest
     *
     * @returns GetChatappPhoneNumberMetricResponse
     *
     * @param GetChatappPhoneNumberMetricRequest $request
     *
     * @return GetChatappPhoneNumberMetricResponse
     */
    public function getChatappPhoneNumberMetric($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getChatappPhoneNumberMetricWithOptions($request, $runtime);
    }

    /**
     * Retrieves other control settings for a Chatapp phone number.
     *
     * @param request - GetChatappPhoneNumberSettingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetChatappPhoneNumberSettingResponse
     *
     * @param GetChatappPhoneNumberSettingRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return GetChatappPhoneNumberSettingResponse
     */
    public function getChatappPhoneNumberSettingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetChatappPhoneNumberSetting',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetChatappPhoneNumberSettingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves other control settings for a Chatapp phone number.
     *
     * @param request - GetChatappPhoneNumberSettingRequest
     *
     * @returns GetChatappPhoneNumberSettingResponse
     *
     * @param GetChatappPhoneNumberSettingRequest $request
     *
     * @return GetChatappPhoneNumberSettingResponse
     */
    public function getChatappPhoneNumberSetting($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getChatappPhoneNumberSettingWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a Chat App message template.
     *
     * @remarks
     * ### Rate limit
     * The rate limit for this API operation is 5 queries per second (QPS) per user. If you exceed the limit, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - GetChatappTemplateDetailRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetChatappTemplateDetailResponse
     *
     * @param GetChatappTemplateDetailRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetChatappTemplateDetailResponse
     */
    public function getChatappTemplateDetailWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->custWabaId) {
            @$query['CustWabaId'] = $request->custWabaId;
        }

        if (null !== $request->isvCode) {
            @$query['IsvCode'] = $request->isvCode;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        if (null !== $request->templateType) {
            @$query['TemplateType'] = $request->templateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetChatappTemplateDetail',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetChatappTemplateDetailResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a Chat App message template.
     *
     * @remarks
     * ### Rate limit
     * The rate limit for this API operation is 5 queries per second (QPS) per user. If you exceed the limit, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - GetChatappTemplateDetailRequest
     *
     * @returns GetChatappTemplateDetailResponse
     *
     * @param GetChatappTemplateDetailRequest $request
     *
     * @return GetChatappTemplateDetailResponse
     */
    public function getChatappTemplateDetail($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getChatappTemplateDetailWithOptions($request, $runtime);
    }

    /**
     * Retrieves metrics related to marketing-type templates.
     *
     * @remarks
     * - This operation can only query metrics for marketing templates of WhatsApp channels.
     * - Before calling this operation, call the [EnableWhatsAppROIMetric](https://help.aliyun.com/document_detail/2557789.html) operation to enable WhatsApp ROI metric collection. After enabling, statistical data requires at least one day to become available. Metrics for marketing templates sent before enabling are not collected.
     * - After enabling WhatsApp ROI metric collection, make sure that the marketing templates of your created channels have successfully sent messages. You can send messages on the <props="china">[**Channel Management**](https://chatapp.console.aliyun.com/ChannelsManagement)<props="intl">[**Channel Management**](https://chatapp.console.alibabacloud.com/CustomerList) > **Manage** > **Send Message** page, or by calling the [SendChatappMessage](https://help.aliyun.com/document_detail/432208.html) or [SendChatappMassMessage](https://help.aliyun.com/document_detail/447926.html) operation.
     * ### QPS limit
     * The single-user QPS limit for this operation is 50 calls per second. Requests that exceed this limit are throttled, which may affect your business. Call this operation as appropriate.
     *
     * @param request - GetChatappTemplateMetricRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetChatappTemplateMetricResponse
     *
     * @param GetChatappTemplateMetricRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetChatappTemplateMetricResponse
     */
    public function getChatappTemplateMetricWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->end) {
            @$query['End'] = $request->end;
        }

        if (null !== $request->granularity) {
            @$query['Granularity'] = $request->granularity;
        }

        if (null !== $request->isvCode) {
            @$query['IsvCode'] = $request->isvCode;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->start) {
            @$query['Start'] = $request->start;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->templateType) {
            @$query['TemplateType'] = $request->templateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetChatappTemplateMetric',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetChatappTemplateMetricResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves metrics related to marketing-type templates.
     *
     * @remarks
     * - This operation can only query metrics for marketing templates of WhatsApp channels.
     * - Before calling this operation, call the [EnableWhatsAppROIMetric](https://help.aliyun.com/document_detail/2557789.html) operation to enable WhatsApp ROI metric collection. After enabling, statistical data requires at least one day to become available. Metrics for marketing templates sent before enabling are not collected.
     * - After enabling WhatsApp ROI metric collection, make sure that the marketing templates of your created channels have successfully sent messages. You can send messages on the <props="china">[**Channel Management**](https://chatapp.console.aliyun.com/ChannelsManagement)<props="intl">[**Channel Management**](https://chatapp.console.alibabacloud.com/CustomerList) > **Manage** > **Send Message** page, or by calling the [SendChatappMessage](https://help.aliyun.com/document_detail/432208.html) or [SendChatappMassMessage](https://help.aliyun.com/document_detail/447926.html) operation.
     * ### QPS limit
     * The single-user QPS limit for this operation is 50 calls per second. Requests that exceed this limit are throttled, which may affect your business. Call this operation as appropriate.
     *
     * @param request - GetChatappTemplateMetricRequest
     *
     * @returns GetChatappTemplateMetricResponse
     *
     * @param GetChatappTemplateMetricRequest $request
     *
     * @return GetChatappTemplateMetricResponse
     */
    public function getChatappTemplateMetric($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getChatappTemplateMetricWithOptions($request, $runtime);
    }

    /**
     * Obtains the authentication information that is used to upload a file.
     *
     * @remarks
     * This operation allows a maximum of 5 requests per second per account. Excess requests are throttled, which may affect your business. Stay within the specified limit.
     *
     * @param request - GetChatappUploadAuthorizationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetChatappUploadAuthorizationResponse
     *
     * @param GetChatappUploadAuthorizationRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return GetChatappUploadAuthorizationResponse
     */
    public function getChatappUploadAuthorizationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetChatappUploadAuthorization',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetChatappUploadAuthorizationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains the authentication information that is used to upload a file.
     *
     * @remarks
     * This operation allows a maximum of 5 requests per second per account. Excess requests are throttled, which may affect your business. Stay within the specified limit.
     *
     * @param request - GetChatappUploadAuthorizationRequest
     *
     * @returns GetChatappUploadAuthorizationResponse
     *
     * @param GetChatappUploadAuthorizationRequest $request
     *
     * @return GetChatappUploadAuthorizationResponse
     */
    public function getChatappUploadAuthorization($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getChatappUploadAuthorizationWithOptions($request, $runtime);
    }

    /**
     * Requests a verification code to be sent to the specified phone number.
     *
     * @remarks
     * This API is limited to 10 queries per second (QPS) for each user. If you exceed this limit, API calls are throttled, which can affect your business. Call this API within the specified limit.
     *
     * @param request - GetChatappVerifyCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetChatappVerifyCodeResponse
     *
     * @param GetChatappVerifyCodeRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GetChatappVerifyCodeResponse
     */
    public function getChatappVerifyCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->locale) {
            @$query['Locale'] = $request->locale;
        }

        if (null !== $request->method) {
            @$query['Method'] = $request->method;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetChatappVerifyCode',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetChatappVerifyCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Requests a verification code to be sent to the specified phone number.
     *
     * @remarks
     * This API is limited to 10 queries per second (QPS) for each user. If you exceed this limit, API calls are throttled, which can affect your business. Call this API within the specified limit.
     *
     * @param request - GetChatappVerifyCodeRequest
     *
     * @returns GetChatappVerifyCodeResponse
     *
     * @param GetChatappVerifyCodeRequest $request
     *
     * @return GetChatappVerifyCodeResponse
     */
    public function getChatappVerifyCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getChatappVerifyCodeWithOptions($request, $runtime);
    }

    /**
     * Queries the business settings of a phone number.
     *
     * @remarks
     * This operation allows a maximum of 10 requests per second per account. Excess requests are throttled, which may affect your business. Stay within the specified limit.
     *
     * @param request - GetCommerceSettingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCommerceSettingResponse
     *
     * @param GetCommerceSettingRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GetCommerceSettingResponse
     */
    public function getCommerceSettingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCommerceSetting',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCommerceSettingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the business settings of a phone number.
     *
     * @remarks
     * This operation allows a maximum of 10 requests per second per account. Excess requests are throttled, which may affect your business. Stay within the specified limit.
     *
     * @param request - GetCommerceSettingRequest
     *
     * @returns GetCommerceSettingResponse
     *
     * @param GetCommerceSettingRequest $request
     *
     * @return GetCommerceSettingResponse
     */
    public function getCommerceSetting($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCommerceSettingWithOptions($request, $runtime);
    }

    /**
     * Queries the conversational automation settings for a phone number.
     *
     * @remarks
     * ### [](#qps-)QPS limit
     * This operation allows a maximum of 5 requests per second per account. Excess requests are throttled, which may affect your business. Stay within the specified limit.
     * This operation retrieves data directly from Meta. Meta imposes its own rate limits on the total number of calls. Stay within the specified limit.
     *
     * @param request - GetConversationalAutomationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetConversationalAutomationResponse
     *
     * @param GetConversationalAutomationRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return GetConversationalAutomationResponse
     */
    public function getConversationalAutomationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetConversationalAutomation',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetConversationalAutomationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the conversational automation settings for a phone number.
     *
     * @remarks
     * ### [](#qps-)QPS limit
     * This operation allows a maximum of 5 requests per second per account. Excess requests are throttled, which may affect your business. Stay within the specified limit.
     * This operation retrieves data directly from Meta. Meta imposes its own rate limits on the total number of calls. Stay within the specified limit.
     *
     * @param request - GetConversationalAutomationRequest
     *
     * @returns GetConversationalAutomationResponse
     *
     * @param GetConversationalAutomationRequest $request
     *
     * @return GetConversationalAutomationResponse
     */
    public function getConversationalAutomation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getConversationalAutomationWithOptions($request, $runtime);
    }

    /**
     * Queries the source site of the customer.
     *
     * @param request - GetCustomerSiteRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCustomerSiteResponse
     *
     * @param GetCustomerSiteRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return GetCustomerSiteResponse
     */
    public function getCustomerSiteWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCustomerSite',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetCustomerSiteResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the source site of the customer.
     *
     * @param request - GetCustomerSiteRequest
     *
     * @returns GetCustomerSiteResponse
     *
     * @param GetCustomerSiteRequest $request
     *
     * @return GetCustomerSiteResponse
     */
    public function getCustomerSite($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getCustomerSiteWithOptions($request, $runtime);
    }

    /**
     * Downloads Excel data.
     *
     * @param tmpReq - GetDownloadExcelListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDownloadExcelListResponse
     *
     * @param GetDownloadExcelListRequest $tmpReq
     * @param RuntimeOptions              $runtime
     *
     * @return GetDownloadExcelListResponse
     */
    public function getDownloadExcelListWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetDownloadExcelListShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        if (null !== $tmpReq->countryNames) {
            $request->countryNamesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->countryNames, 'CountryNames', 'json');
        }

        if (null !== $tmpReq->groupIds) {
            $request->groupIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->groupIds, 'GroupIds', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->condition) {
            @$query['Condition'] = $request->condition;
        }

        if (null !== $request->countryNamesShrink) {
            @$query['CountryNames'] = $request->countryNamesShrink;
        }

        if (null !== $request->endDate) {
            @$query['EndDate'] = $request->endDate;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->groupIdsShrink) {
            @$query['GroupIds'] = $request->groupIdsShrink;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->startDate) {
            @$query['StartDate'] = $request->startDate;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDownloadExcelList',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetDownloadExcelListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Downloads Excel data.
     *
     * @param request - GetDownloadExcelListRequest
     *
     * @returns GetDownloadExcelListResponse
     *
     * @param GetDownloadExcelListRequest $request
     *
     * @return GetDownloadExcelListResponse
     */
    public function getDownloadExcelList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getDownloadExcelListWithOptions($request, $runtime);
    }

    /**
     * Retrieves a list of Instagram pages.
     *
     * @param request - GetFbInstagramPagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetFbInstagramPagesResponse
     *
     * @param GetFbInstagramPagesRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return GetFbInstagramPagesResponse
     */
    public function getFbInstagramPagesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessToken) {
            @$query['AccessToken'] = $request->accessToken;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetFbInstagramPages',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetFbInstagramPagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of Instagram pages.
     *
     * @param request - GetFbInstagramPagesRequest
     *
     * @returns GetFbInstagramPagesResponse
     *
     * @param GetFbInstagramPagesRequest $request
     *
     * @return GetFbInstagramPagesResponse
     */
    public function getFbInstagramPages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getFbInstagramPagesWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of Facebook page IDs.
     *
     * @param request - GetFbMessengerPagesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetFbMessengerPagesResponse
     *
     * @param GetFbMessengerPagesRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return GetFbMessengerPagesResponse
     */
    public function getFbMessengerPagesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessToken) {
            @$query['AccessToken'] = $request->accessToken;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetFbMessengerPages',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetFbMessengerPagesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of Facebook page IDs.
     *
     * @param request - GetFbMessengerPagesRequest
     *
     * @returns GetFbMessengerPagesResponse
     *
     * @param GetFbMessengerPagesRequest $request
     *
     * @return GetFbMessengerPagesResponse
     */
    public function getFbMessengerPages($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getFbMessengerPagesWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a Flow.
     *
     * @remarks
     * - Before calling this operation, make sure that you have successfully created a WhatsApp Flow.
     * - If you do not have a successfully created WhatsApp Flow, call the [CreateFlow](https://help.aliyun.com/document_detail/2638742.html) operation to create one.
     * #### QPS limit
     * The single-user QPS limit for this operation is 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as appropriate.
     *
     * @param request - GetFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetFlowResponse
     *
     * @param GetFlowRequest $request
     * @param RuntimeOptions $runtime
     *
     * @return GetFlowResponse
     */
    public function getFlowWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->flowId) {
            @$query['FlowId'] = $request->flowId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a Flow.
     *
     * @remarks
     * - Before calling this operation, make sure that you have successfully created a WhatsApp Flow.
     * - If you do not have a successfully created WhatsApp Flow, call the [CreateFlow](https://help.aliyun.com/document_detail/2638742.html) operation to create one.
     * #### QPS limit
     * The single-user QPS limit for this operation is 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as appropriate.
     *
     * @param request - GetFlowRequest
     *
     * @returns GetFlowResponse
     *
     * @param GetFlowRequest $request
     *
     * @return GetFlowResponse
     */
    public function getFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getFlowWithOptions($request, $runtime);
    }

    /**
     * Retrieves the JSON-formatted content of a Flow.
     *
     * @remarks
     * - Before calling this operation, make sure that you have successfully created a WhatsApp Flow.
     * - If you do not have a successfully created WhatsApp Flow, create one by calling the [CreateFlow](https://help.aliyun.com/document_detail/2638742.html) operation.
     * #### QPS limit
     * The single-user QPS limit for this operation is 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - GetFlowJSONAssestRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetFlowJSONAssestResponse
     *
     * @param GetFlowJSONAssestRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return GetFlowJSONAssestResponse
     */
    public function getFlowJSONAssestWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->flowId) {
            @$query['FlowId'] = $request->flowId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetFlowJSONAssest',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetFlowJSONAssestResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the JSON-formatted content of a Flow.
     *
     * @remarks
     * - Before calling this operation, make sure that you have successfully created a WhatsApp Flow.
     * - If you do not have a successfully created WhatsApp Flow, create one by calling the [CreateFlow](https://help.aliyun.com/document_detail/2638742.html) operation.
     * #### QPS limit
     * The single-user QPS limit for this operation is 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - GetFlowJSONAssestRequest
     *
     * @returns GetFlowJSONAssestResponse
     *
     * @param GetFlowJSONAssestRequest $request
     *
     * @return GetFlowJSONAssestResponse
     */
    public function getFlowJSONAssest($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getFlowJSONAssestWithOptions($request, $runtime);
    }

    /**
     * Retrieves the preview URL of a Flow.
     *
     * @remarks
     * - After creating a WhatsApp Flow, you can call this operation to retrieve the Flow preview URL to preview your Flow.
     * - Before calling this operation, make sure you have a successfully created WhatsApp Flow.
     * - If you do not have a successfully created WhatsApp Flow, call the [CreateFlow](https://help.aliyun.com/document_detail/2638742.html) operation to create one.
     * #### QPS limit
     * The single-user QPS limit for this operation is 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - GetFlowPreviewUrlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetFlowPreviewUrlResponse
     *
     * @param GetFlowPreviewUrlRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return GetFlowPreviewUrlResponse
     */
    public function getFlowPreviewUrlWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->flowId) {
            @$query['FlowId'] = $request->flowId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetFlowPreviewUrl',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetFlowPreviewUrlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the preview URL of a Flow.
     *
     * @remarks
     * - After creating a WhatsApp Flow, you can call this operation to retrieve the Flow preview URL to preview your Flow.
     * - Before calling this operation, make sure you have a successfully created WhatsApp Flow.
     * - If you do not have a successfully created WhatsApp Flow, call the [CreateFlow](https://help.aliyun.com/document_detail/2638742.html) operation to create one.
     * #### QPS limit
     * The single-user QPS limit for this operation is 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - GetFlowPreviewUrlRequest
     *
     * @returns GetFlowPreviewUrlResponse
     *
     * @param GetFlowPreviewUrlRequest $request
     *
     * @return GetFlowPreviewUrlResponse
     */
    public function getFlowPreviewUrl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getFlowPreviewUrlWithOptions($request, $runtime);
    }

    /**
     * Checks whether a group name is duplicated.
     *
     * @param tmpReq - GetGroupExistRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetGroupExistResponse
     *
     * @param GetGroupExistRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return GetGroupExistResponse
     */
    public function getGroupExistWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetGroupExistShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetGroupExist',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetGroupExistResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks whether a group name is duplicated.
     *
     * @param request - GetGroupExistRequest
     *
     * @returns GetGroupExistResponse
     *
     * @param GetGroupExistRequest $request
     *
     * @return GetGroupExistResponse
     */
    public function getGroupExist($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getGroupExistWithOptions($request, $runtime);
    }

    /**
     * Queries Instagram user information.
     *
     * @param request - GetInstagramUserInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetInstagramUserInfoResponse
     *
     * @param GetInstagramUserInfoRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GetInstagramUserInfoResponse
     */
    public function getInstagramUserInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->queryId) {
            @$query['QueryId'] = $request->queryId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetInstagramUserInfo',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetInstagramUserInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries Instagram user information.
     *
     * @param request - GetInstagramUserInfoRequest
     *
     * @returns GetInstagramUserInfoResponse
     *
     * @param GetInstagramUserInfoRequest $request
     *
     * @return GetInstagramUserInfoResponse
     */
    public function getInstagramUserInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getInstagramUserInfoWithOptions($request, $runtime);
    }

    /**
     * Queries budget metrics.
     *
     * @param request - GetMessageCampaignInsightsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMessageCampaignInsightsResponse
     *
     * @param GetMessageCampaignInsightsRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return GetMessageCampaignInsightsResponse
     */
    public function getMessageCampaignInsightsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adAccountId) {
            @$query['AdAccountId'] = $request->adAccountId;
        }

        if (null !== $request->campaignId) {
            @$query['CampaignId'] = $request->campaignId;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMessageCampaignInsights',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetMessageCampaignInsightsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries budget metrics.
     *
     * @param request - GetMessageCampaignInsightsRequest
     *
     * @returns GetMessageCampaignInsightsResponse
     *
     * @param GetMessageCampaignInsightsRequest $request
     *
     * @return GetMessageCampaignInsightsResponse
     */
    public function getMessageCampaignInsights($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getMessageCampaignInsightsWithOptions($request, $runtime);
    }

    /**
     * Queries Messenger user information.
     *
     * @param request - GetMessengerUserInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMessengerUserInfoResponse
     *
     * @param GetMessengerUserInfoRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return GetMessengerUserInfoResponse
     */
    public function getMessengerUserInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->queryId) {
            @$query['QueryId'] = $request->queryId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMessengerUserInfo',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetMessengerUserInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries Messenger user information.
     *
     * @param request - GetMessengerUserInfoRequest
     *
     * @returns GetMessengerUserInfoResponse
     *
     * @param GetMessengerUserInfoRequest $request
     *
     * @return GetMessengerUserInfoResponse
     */
    public function getMessengerUserInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getMessengerUserInfoWithOptions($request, $runtime);
    }

    /**
     * Retrieves the verification code for a migration phone number.
     *
     * @remarks
     * The China Message Service API has a single-user QPS limit of 10 calls per second. If this limit is exceeded, throttling is triggered, which may affect your business. Adjust your call frequency accordingly.
     *
     * @param request - GetMigrationVerifyCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMigrationVerifyCodeResponse
     *
     * @param GetMigrationVerifyCodeRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return GetMigrationVerifyCodeResponse
     */
    public function getMigrationVerifyCodeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->locale) {
            @$query['Locale'] = $request->locale;
        }

        if (null !== $request->method) {
            @$query['Method'] = $request->method;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMigrationVerifyCode',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetMigrationVerifyCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the verification code for a migration phone number.
     *
     * @remarks
     * The China Message Service API has a single-user QPS limit of 10 calls per second. If this limit is exceeded, throttling is triggered, which may affect your business. Adjust your call frequency accordingly.
     *
     * @param request - GetMigrationVerifyCodeRequest
     *
     * @returns GetMigrationVerifyCodeResponse
     *
     * @param GetMigrationVerifyCodeRequest $request
     *
     * @return GetMigrationVerifyCodeResponse
     */
    public function getMigrationVerifyCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getMigrationVerifyCodeWithOptions($request, $runtime);
    }

    /**
     * Obtains authorization permissions by using the code obtained from the embedded integration.
     *
     * @remarks
     * The China Message Service API has a single-user QPS limit of 5 calls per second. If this limit is exceeded, API calls are throttled, which may affect your business. Call this operation at a reasonable frequency.
     *
     * @param tmpReq - GetPermissionByCodeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPermissionByCodeResponse
     *
     * @param GetPermissionByCodeRequest $tmpReq
     * @param RuntimeOptions             $runtime
     *
     * @return GetPermissionByCodeResponse
     */
    public function getPermissionByCodeWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new GetPermissionByCodeShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->permissions) {
            $request->permissionsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->permissions, 'Permissions', 'json');
        }

        $query = [];
        if (null !== $request->code) {
            @$query['Code'] = $request->code;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->permissionsShrink) {
            @$query['Permissions'] = $request->permissionsShrink;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPermissionByCode',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetPermissionByCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Obtains authorization permissions by using the code obtained from the embedded integration.
     *
     * @remarks
     * The China Message Service API has a single-user QPS limit of 5 calls per second. If this limit is exceeded, API calls are throttled, which may affect your business. Call this operation at a reasonable frequency.
     *
     * @param request - GetPermissionByCodeRequest
     *
     * @returns GetPermissionByCodeResponse
     *
     * @param GetPermissionByCodeRequest $request
     *
     * @return GetPermissionByCodeResponse
     */
    public function getPermissionByCode($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getPermissionByCodeWithOptions($request, $runtime);
    }

    /**
     * Retrieves the encryption public key of a phone number.
     *
     * @remarks
     * - Before calling this operation, make sure that a phone number has been added to your WhatsApp Business Account (WABA) and has passed phone number verification.
     * - If no phone number has been added to your WABA, call the [GetChatappVerifyCode](https://help.aliyun.com/document_detail/600746.html) and [ChatappVerifyAndRegister](https://help.aliyun.com/document_detail/600770.html) operations to obtain a verification code, verify the code, and register the phone number.
     * #### QPS limit
     * The Queries Per Second (QPS) limit per user for this operation is 5. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation at a reasonable frequency.
     *
     * @param request - GetPhoneEncryptionPublicKeyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPhoneEncryptionPublicKeyResponse
     *
     * @param GetPhoneEncryptionPublicKeyRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return GetPhoneEncryptionPublicKeyResponse
     */
    public function getPhoneEncryptionPublicKeyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPhoneEncryptionPublicKey',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetPhoneEncryptionPublicKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the encryption public key of a phone number.
     *
     * @remarks
     * - Before calling this operation, make sure that a phone number has been added to your WhatsApp Business Account (WABA) and has passed phone number verification.
     * - If no phone number has been added to your WABA, call the [GetChatappVerifyCode](https://help.aliyun.com/document_detail/600746.html) and [ChatappVerifyAndRegister](https://help.aliyun.com/document_detail/600770.html) operations to obtain a verification code, verify the code, and register the phone number.
     * #### QPS limit
     * The Queries Per Second (QPS) limit per user for this operation is 5. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation at a reasonable frequency.
     *
     * @param request - GetPhoneEncryptionPublicKeyRequest
     *
     * @returns GetPhoneEncryptionPublicKeyResponse
     *
     * @param GetPhoneEncryptionPublicKeyRequest $request
     *
     * @return GetPhoneEncryptionPublicKeyResponse
     */
    public function getPhoneEncryptionPublicKey($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getPhoneEncryptionPublicKeyWithOptions($request, $runtime);
    }

    /**
     * Retrieves the verification status of a phone number.
     *
     * @remarks
     * - You can call this operation to retrieve the verification status of a phone number. You can also view the verification status on the
     * <props="china">[Channel Management](https://chatapp.console.aliyun.com/ChannelsManagement)
     * <props="intl">[**Channel Management**](https://chatapp.console.alibabacloud.com/CustomerList) > **Management** > **WABA Management** > **Number Management** page.
     * - This operation only queries the verification status of a phone number. If the phone number is verified, you can directly call the registration operation to register the phone number without obtaining a new verification code.
     * - Before calling this operation, make sure that you have added a phone number to your WABA and submitted it for verification.
     * - If you have a new phone number in your WABA that needs to be registered, but its verification status is unverified or the verification has expired, call the [GetChatappVerifyCode](https://help.aliyun.com/document_detail/600746.html) and [ChatappVerifyAndRegister](https://help.aliyun.com/document_detail/600770.html) operations to obtain a verification code, verify the phone number, and register it.
     * The queries per second (QPS) limit per user for this operation is 10. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation within the limit.
     *
     * @param request - GetPhoneNumberVerificationStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPhoneNumberVerificationStatusResponse
     *
     * @param GetPhoneNumberVerificationStatusRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return GetPhoneNumberVerificationStatusResponse
     */
    public function getPhoneNumberVerificationStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPhoneNumberVerificationStatus',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetPhoneNumberVerificationStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the verification status of a phone number.
     *
     * @remarks
     * - You can call this operation to retrieve the verification status of a phone number. You can also view the verification status on the
     * <props="china">[Channel Management](https://chatapp.console.aliyun.com/ChannelsManagement)
     * <props="intl">[**Channel Management**](https://chatapp.console.alibabacloud.com/CustomerList) > **Management** > **WABA Management** > **Number Management** page.
     * - This operation only queries the verification status of a phone number. If the phone number is verified, you can directly call the registration operation to register the phone number without obtaining a new verification code.
     * - Before calling this operation, make sure that you have added a phone number to your WABA and submitted it for verification.
     * - If you have a new phone number in your WABA that needs to be registered, but its verification status is unverified or the verification has expired, call the [GetChatappVerifyCode](https://help.aliyun.com/document_detail/600746.html) and [ChatappVerifyAndRegister](https://help.aliyun.com/document_detail/600770.html) operations to obtain a verification code, verify the phone number, and register it.
     * The queries per second (QPS) limit per user for this operation is 10. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation within the limit.
     *
     * @param request - GetPhoneNumberVerificationStatusRequest
     *
     * @returns GetPhoneNumberVerificationStatusResponse
     *
     * @param GetPhoneNumberVerificationStatusRequest $request
     *
     * @return GetPhoneNumberVerificationStatusResponse
     */
    public function getPhoneNumberVerificationStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getPhoneNumberVerificationStatusWithOptions($request, $runtime);
    }

    /**
     * Retrieves the download URL for the letter of guarantee template.
     *
     * @param request - GetPledgeTemplateAddressRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPledgeTemplateAddressResponse
     *
     * @param GetPledgeTemplateAddressRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetPledgeTemplateAddressResponse
     */
    public function getPledgeTemplateAddressWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->industryType) {
            @$query['IndustryType'] = $request->industryType;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPledgeTemplateAddress',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetPledgeTemplateAddressResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the download URL for the letter of guarantee template.
     *
     * @param request - GetPledgeTemplateAddressRequest
     *
     * @returns GetPledgeTemplateAddressResponse
     *
     * @param GetPledgeTemplateAddressRequest $request
     *
     * @return GetPledgeTemplateAddressResponse
     */
    public function getPledgeTemplateAddress($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getPledgeTemplateAddressWithOptions($request, $runtime);
    }

    /**
     * Gets the ID for a pre-validated phone number. Use this ID to select the number in the Embedded Signup flow without obtaining a new verification code.
     *
     * @remarks
     * This API is limited to 10 queries per second (QPS) for each user. If you exceed this limit, API calls are throttled, which can affect your business. Call this API within the specified limit.
     *
     * @param request - GetPreValidatePhoneIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPreValidatePhoneIdResponse
     *
     * @param GetPreValidatePhoneIdRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return GetPreValidatePhoneIdResponse
     */
    public function getPreValidatePhoneIdWithOptions($request, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->phoneNumber) {
            @$body['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->verifyCode) {
            @$body['VerifyCode'] = $request->verifyCode;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetPreValidatePhoneId',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetPreValidatePhoneIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Gets the ID for a pre-validated phone number. Use this ID to select the number in the Embedded Signup flow without obtaining a new verification code.
     *
     * @remarks
     * This API is limited to 10 queries per second (QPS) for each user. If you exceed this limit, API calls are throttled, which can affect your business. Call this API within the specified limit.
     *
     * @param request - GetPreValidatePhoneIdRequest
     *
     * @returns GetPreValidatePhoneIdResponse
     *
     * @param GetPreValidatePhoneIdRequest $request
     *
     * @return GetPreValidatePhoneIdResponse
     */
    public function getPreValidatePhoneId($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getPreValidatePhoneIdWithOptions($request, $runtime);
    }

    /**
     * Queries an application by request number.
     *
     * @param request - GetViberByRequestNoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetViberByRequestNoResponse
     *
     * @param GetViberByRequestNoRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return GetViberByRequestNoResponse
     */
    public function getViberByRequestNoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->requestNo) {
            @$query['RequestNo'] = $request->requestNo;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetViberByRequestNo',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetViberByRequestNoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries an application by request number.
     *
     * @param request - GetViberByRequestNoRequest
     *
     * @returns GetViberByRequestNoResponse
     *
     * @param GetViberByRequestNoRequest $request
     *
     * @return GetViberByRequestNoResponse
     */
    public function getViberByRequestNo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getViberByRequestNoWithOptions($request, $runtime);
    }

    /**
     * Queries the number of allowed pause requests.
     *
     * @param request - GetViberPauseTimesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetViberPauseTimesResponse
     *
     * @param GetViberPauseTimesRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return GetViberPauseTimesResponse
     */
    public function getViberPauseTimesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetViberPauseTimes',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetViberPauseTimesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the number of allowed pause requests.
     *
     * @param request - GetViberPauseTimesRequest
     *
     * @returns GetViberPauseTimesResponse
     *
     * @param GetViberPauseTimesRequest $request
     *
     * @return GetViberPauseTimesResponse
     */
    public function getViberPauseTimes($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getViberPauseTimesWithOptions($request, $runtime);
    }

    /**
     * Queries the product catalogs that are associated with a WhatsApp Business account (WABA).
     *
     * @remarks
     * This operation allows a maximum of 10 requests per second per account. Excess requests are throttled, which may affect your business. Stay within the specified limit.
     *
     * @param request - GetWhatsappConnectionCatalogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWhatsappConnectionCatalogResponse
     *
     * @param GetWhatsappConnectionCatalogRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return GetWhatsappConnectionCatalogResponse
     */
    public function getWhatsappConnectionCatalogWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->wabaId) {
            @$query['WabaId'] = $request->wabaId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetWhatsappConnectionCatalog',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetWhatsappConnectionCatalogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the product catalogs that are associated with a WhatsApp Business account (WABA).
     *
     * @remarks
     * This operation allows a maximum of 10 requests per second per account. Excess requests are throttled, which may affect your business. Stay within the specified limit.
     *
     * @param request - GetWhatsappConnectionCatalogRequest
     *
     * @returns GetWhatsappConnectionCatalogResponse
     *
     * @param GetWhatsappConnectionCatalogRequest $request
     *
     * @return GetWhatsappConnectionCatalogResponse
     */
    public function getWhatsappConnectionCatalog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getWhatsappConnectionCatalogWithOptions($request, $runtime);
    }

    /**
     * Retrieves the embedded authorization page.
     *
     * @param request - GetWhatsappConversionApiRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWhatsappConversionApiResponse
     *
     * @param GetWhatsappConversionApiRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return GetWhatsappConversionApiResponse
     */
    public function getWhatsappConversionApiWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetWhatsappConversionApi',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetWhatsappConversionApiResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the embedded authorization page.
     *
     * @param request - GetWhatsappConversionApiRequest
     *
     * @returns GetWhatsappConversionApiResponse
     *
     * @param GetWhatsappConversionApiRequest $request
     *
     * @return GetWhatsappConversionApiResponse
     */
    public function getWhatsappConversionApi($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getWhatsappConversionApiWithOptions($request, $runtime);
    }

    /**
     * Retrieves the message sending health status for different node types.
     *
     * @remarks
     * ### QPS limits
     * The QPS limit per user is 5 calls per second. If you exceed this limit, API calls are throttled, which may affect your business. Call this API at a reasonable frequency.
     * This API directly retrieves data from Facebook. The total number of Facebook API calls is limited. Use this API as needed.
     *
     * @param request - GetWhatsappHealthStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWhatsappHealthStatusResponse
     *
     * @param GetWhatsappHealthStatusRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return GetWhatsappHealthStatusResponse
     */
    public function getWhatsappHealthStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->nodeType) {
            @$query['NodeType'] = $request->nodeType;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->wabaId) {
            @$query['WabaId'] = $request->wabaId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetWhatsappHealthStatus',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetWhatsappHealthStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the message sending health status for different node types.
     *
     * @remarks
     * ### QPS limits
     * The QPS limit per user is 5 calls per second. If you exceed this limit, API calls are throttled, which may affect your business. Call this API at a reasonable frequency.
     * This API directly retrieves data from Facebook. The total number of Facebook API calls is limited. Use this API as needed.
     *
     * @param request - GetWhatsappHealthStatusRequest
     *
     * @returns GetWhatsappHealthStatusResponse
     *
     * @param GetWhatsappHealthStatusRequest $request
     *
     * @return GetWhatsappHealthStatusResponse
     */
    public function getWhatsappHealthStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getWhatsappHealthStatusWithOptions($request, $runtime);
    }

    /**
     * Retrieves the WhatsApp username for a business phone number.
     *
     * @param request - GetWhatsappUserNameRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWhatsappUserNameResponse
     *
     * @param GetWhatsappUserNameRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return GetWhatsappUserNameResponse
     */
    public function getWhatsappUserNameWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetWhatsappUserName',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetWhatsappUserNameResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the WhatsApp username for a business phone number.
     *
     * @param request - GetWhatsappUserNameRequest
     *
     * @returns GetWhatsappUserNameResponse
     *
     * @param GetWhatsappUserNameRequest $request
     *
     * @return GetWhatsappUserNameResponse
     */
    public function getWhatsappUserName($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getWhatsappUserNameWithOptions($request, $runtime);
    }

    /**
     * Retrieves the suggested user name for a WhatsApp business phone number.
     *
     * @param request - GetWhatsappUserNameSuggestionsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWhatsappUserNameSuggestionsResponse
     *
     * @param GetWhatsappUserNameSuggestionsRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return GetWhatsappUserNameSuggestionsResponse
     */
    public function getWhatsappUserNameSuggestionsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetWhatsappUserNameSuggestions',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetWhatsappUserNameSuggestionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the suggested user name for a WhatsApp business phone number.
     *
     * @param request - GetWhatsappUserNameSuggestionsRequest
     *
     * @returns GetWhatsappUserNameSuggestionsResponse
     *
     * @param GetWhatsappUserNameSuggestionsRequest $request
     *
     * @return GetWhatsappUserNameSuggestionsResponse
     */
    public function getWhatsappUserNameSuggestions($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getWhatsappUserNameSuggestionsWithOptions($request, $runtime);
    }

    /**
     * Retrieves the App ID for an ISV.
     *
     * @remarks
     * The QPS limit for a single user of this API is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call this API at a reasonable frequency.
     *
     * @param request - IsvGetAppIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns IsvGetAppIdResponse
     *
     * @param IsvGetAppIdRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return IsvGetAppIdResponse
     */
    public function isvGetAppIdWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->intlVersion) {
            @$query['IntlVersion'] = $request->intlVersion;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->permissions) {
            @$query['Permissions'] = $request->permissions;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'IsvGetAppId',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return IsvGetAppIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the App ID for an ISV.
     *
     * @remarks
     * The QPS limit for a single user of this API is 10 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Call this API at a reasonable frequency.
     *
     * @param request - IsvGetAppIdRequest
     *
     * @returns IsvGetAppIdResponse
     *
     * @param IsvGetAppIdRequest $request
     *
     * @return IsvGetAppIdResponse
     */
    public function isvGetAppId($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->isvGetAppIdWithOptions($request, $runtime);
    }

    /**
     * Queries a list of groups.
     *
     * @param tmpReq - ListAllGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAllGroupsResponse
     *
     * @param ListAllGroupsRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return ListAllGroupsResponse
     */
    public function listAllGroupsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListAllGroupsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAllGroups',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListAllGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of groups.
     *
     * @param request - ListAllGroupsRequest
     *
     * @returns ListAllGroupsResponse
     *
     * @param ListAllGroupsRequest $request
     *
     * @return ListAllGroupsResponse
     */
    public function listAllGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listAllGroupsWithOptions($request, $runtime);
    }

    /**
     * Queries the bound DM account.
     *
     * @param request - ListBindDmAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListBindDmAccountResponse
     *
     * @param ListBindDmAccountRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListBindDmAccountResponse
     */
    public function listBindDmAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListBindDmAccount',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListBindDmAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the bound DM account.
     *
     * @param request - ListBindDmAccountRequest
     *
     * @returns ListBindDmAccountResponse
     *
     * @param ListBindDmAccountRequest $request
     *
     * @return ListBindDmAccountResponse
     */
    public function listBindDmAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listBindDmAccountWithOptions($request, $runtime);
    }

    /**
     * Queries the list of phone numbers or merchant account IDs bound to a flow based on the flow code.
     *
     * @remarks
     * - You can call this operation to query the list of phone numbers or merchant account IDs bound to a flow. You can also view the list on the **Settings** page of the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before calling this operation, ensure that the flow you created is bound to a phone number or merchant account ID.
     * - If the flow you created is not bound to a phone number or merchant account ID, you can manually bind a phone number or merchant account ID on the **Settings** page of the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder), or call the [FlowBindPhone](https://api.aliyun.com/document/cams/2020-06-06/FlowBindPhone) operation to bind a phone number or merchant account ID.
     *
     * @param request - ListBindingRelationsForFlowVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListBindingRelationsForFlowVersionResponse
     *
     * @param ListBindingRelationsForFlowVersionRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return ListBindingRelationsForFlowVersionResponse
     */
    public function listBindingRelationsForFlowVersionWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListBindingRelationsForFlowVersion',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListBindingRelationsForFlowVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of phone numbers or merchant account IDs bound to a flow based on the flow code.
     *
     * @remarks
     * - You can call this operation to query the list of phone numbers or merchant account IDs bound to a flow. You can also view the list on the **Settings** page of the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before calling this operation, ensure that the flow you created is bound to a phone number or merchant account ID.
     * - If the flow you created is not bound to a phone number or merchant account ID, you can manually bind a phone number or merchant account ID on the **Settings** page of the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder), or call the [FlowBindPhone](https://api.aliyun.com/document/cams/2020-06-06/FlowBindPhone) operation to bind a phone number or merchant account ID.
     *
     * @param request - ListBindingRelationsForFlowVersionRequest
     *
     * @returns ListBindingRelationsForFlowVersionResponse
     *
     * @param ListBindingRelationsForFlowVersionRequest $request
     *
     * @return ListBindingRelationsForFlowVersionResponse
     */
    public function listBindingRelationsForFlowVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listBindingRelationsForFlowVersionWithOptions($request, $runtime);
    }

    /**
     * Lists flows.
     *
     * @remarks
     * - You can call this operation to query flows, or manually query flows in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) console.
     * - Before you call this operation, make sure that you have created at least one flow.
     * - If you have not created any flows, you can manually create a flow in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) console or call the [CreateChatFlow](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlow) operation to create a flow.
     * - The optional parameters in this operation are used as filter conditions for querying flows. If you do not specify these parameters, all flows are queried.
     *
     * @param tmpReq - ListChatFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListChatFlowResponse
     *
     * @param ListChatFlowRequest $tmpReq
     * @param RuntimeOptions      $runtime
     *
     * @return ListChatFlowResponse
     */
    public function listChatFlowWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListChatFlowShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->flowStatus) {
            @$query['FlowStatus'] = $request->flowStatus;
        }

        if (null !== $request->flowTriggerType) {
            @$query['FlowTriggerType'] = $request->flowTriggerType;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->returnWithOnlineVersion) {
            @$query['ReturnWithOnlineVersion'] = $request->returnWithOnlineVersion;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListChatFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListChatFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists flows.
     *
     * @remarks
     * - You can call this operation to query flows, or manually query flows in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) console.
     * - Before you call this operation, make sure that you have created at least one flow.
     * - If you have not created any flows, you can manually create a flow in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) console or call the [CreateChatFlow](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlow) operation to create a flow.
     * - The optional parameters in this operation are used as filter conditions for querying flows. If you do not specify these parameters, all flows are queried.
     *
     * @param request - ListChatFlowRequest
     *
     * @returns ListChatFlowResponse
     *
     * @param ListChatFlowRequest $request
     *
     * @return ListChatFlowResponse
     */
    public function listChatFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listChatFlowWithOptions($request, $runtime);
    }

    /**
     * Lists flow templates.
     *
     * @remarks
     * - You can call this operation to view the template list. You can also view the template list on the **View Templates** page in the [**Flow Builder**](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - The optional parameters in this operation are filter conditions for the template list. If you do not specify these parameters, all templates are queried.
     *
     * @param request - ListChatFlowTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListChatFlowTemplateResponse
     *
     * @param ListChatFlowTemplateRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ListChatFlowTemplateResponse
     */
    public function listChatFlowTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->triggerType) {
            @$query['TriggerType'] = $request->triggerType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListChatFlowTemplate',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListChatFlowTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists flow templates.
     *
     * @remarks
     * - You can call this operation to view the template list. You can also view the template list on the **View Templates** page in the [**Flow Builder**](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - The optional parameters in this operation are filter conditions for the template list. If you do not specify these parameters, all templates are queried.
     *
     * @param request - ListChatFlowTemplateRequest
     *
     * @returns ListChatFlowTemplateResponse
     *
     * @param ListChatFlowTemplateRequest $request
     *
     * @return ListChatFlowTemplateResponse
     */
    public function listChatFlowTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listChatFlowTemplateWithOptions($request, $runtime);
    }

    /**
     * Queries the list of IM groups.
     *
     * @remarks
     * >Notice: The feature to query the list of IM groups through the API is a Meta closed beta feature. Contact your account manager to apply for whitelist access.</notice>
     * - Before calling this API operation, make sure that you have created an IM group.
     * - If you have not created an IM group, you can only create one by calling the [AddChatGroup](https://help.aliyun.com/document_detail/2998429.html) API operation.
     * - The optional parameters of this API operation are filter conditions for the IM group list. If you do not specify these parameters, all IM groups are queried.
     *
     * @param tmpReq - ListChatGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListChatGroupResponse
     *
     * @param ListChatGroupRequest $tmpReq
     * @param RuntimeOptions       $runtime
     *
     * @return ListChatGroupResponse
     */
    public function listChatGroupWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListChatGroupShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->page) {
            $request->pageShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->page, 'Page', 'json');
        }

        $query = [];
        if (null !== $request->businessNumber) {
            @$query['BusinessNumber'] = $request->businessNumber;
        }

        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->groupLink) {
            @$query['GroupLink'] = $request->groupLink;
        }

        if (null !== $request->groupStatus) {
            @$query['GroupStatus'] = $request->groupStatus;
        }

        if (null !== $request->groupType) {
            @$query['GroupType'] = $request->groupType;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageShrink) {
            @$query['Page'] = $request->pageShrink;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->subject) {
            @$query['Subject'] = $request->subject;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListChatGroup',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListChatGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of IM groups.
     *
     * @remarks
     * >Notice: The feature to query the list of IM groups through the API is a Meta closed beta feature. Contact your account manager to apply for whitelist access.</notice>
     * - Before calling this API operation, make sure that you have created an IM group.
     * - If you have not created an IM group, you can only create one by calling the [AddChatGroup](https://help.aliyun.com/document_detail/2998429.html) API operation.
     * - The optional parameters of this API operation are filter conditions for the IM group list. If you do not specify these parameters, all IM groups are queried.
     *
     * @param request - ListChatGroupRequest
     *
     * @returns ListChatGroupResponse
     *
     * @param ListChatGroupRequest $request
     *
     * @return ListChatGroupResponse
     */
    public function listChatGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listChatGroupWithOptions($request, $runtime);
    }

    /**
     * Retrieves the member list of an IM group.
     *
     * @remarks
     * <notice>The feature to retrieve the IM group member list through the API is a Meta beta feature. Contact your account manager to apply for whitelist access.</notice>
     * - Before you call this operation, make sure that an IM group invite link has been added to the created IM group and that members have joined the group through the link.
     * - If you do not have a created IM group, you can call the [AddChatGroup](https://help.aliyun.com/document_detail/2998429.html) and [AddChatGroupInviteLink](https://help.aliyun.com/document_detail/3019211.html) operations to create an IM group and add an invite link.
     *
     * @param tmpReq - ListChatGroupParticipantsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListChatGroupParticipantsResponse
     *
     * @param ListChatGroupParticipantsRequest $tmpReq
     * @param RuntimeOptions                   $runtime
     *
     * @return ListChatGroupParticipantsResponse
     */
    public function listChatGroupParticipantsWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListChatGroupParticipantsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->page) {
            $request->pageShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->page, 'Page', 'json');
        }

        $query = [];
        if (null !== $request->businessNumber) {
            @$query['BusinessNumber'] = $request->businessNumber;
        }

        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageShrink) {
            @$query['Page'] = $request->pageShrink;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListChatGroupParticipants',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListChatGroupParticipantsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the member list of an IM group.
     *
     * @remarks
     * <notice>The feature to retrieve the IM group member list through the API is a Meta beta feature. Contact your account manager to apply for whitelist access.</notice>
     * - Before you call this operation, make sure that an IM group invite link has been added to the created IM group and that members have joined the group through the link.
     * - If you do not have a created IM group, you can call the [AddChatGroup](https://help.aliyun.com/document_detail/2998429.html) and [AddChatGroupInviteLink](https://help.aliyun.com/document_detail/3019211.html) operations to create an IM group and add an invite link.
     *
     * @param request - ListChatGroupParticipantsRequest
     *
     * @returns ListChatGroupParticipantsResponse
     *
     * @param ListChatGroupParticipantsRequest $request
     *
     * @return ListChatGroupParticipantsResponse
     */
    public function listChatGroupParticipants($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listChatGroupParticipantsWithOptions($request, $runtime);
    }

    /**
     * Queries the message list.
     *
     * @remarks
     * - You can call this operation to query the message list, or view it on the [**Channel Management**](https://chatapp.console.aliyun.com/CustomerList) > **Management** > **Message List** page.
     * - This API only supports querying the message list for WhatsApp<props="intl"> and Viber channels.
     * - Before calling this operation, ensure that you have created a WhatsApp<props="intl"> or Viber channel, bound a phone number or business account ID, created and approved a template, and sent messages through the channel.
     *
     * @param tmpReq - ListChatappMessageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListChatappMessageResponse
     *
     * @param ListChatappMessageRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return ListChatappMessageResponse
     */
    public function listChatappMessageWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListChatappMessageShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->page) {
            $request->pageShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->page, 'Page', 'json');
        }

        $query = [];
        if (null !== $request->businessNumber) {
            @$query['BusinessNumber'] = $request->businessNumber;
        }

        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->clientAcceptStatus) {
            @$query['ClientAcceptStatus'] = $request->clientAcceptStatus;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->endTimeStr) {
            @$query['EndTimeStr'] = $request->endTimeStr;
        }

        if (null !== $request->eventAction) {
            @$query['EventAction'] = $request->eventAction;
        }

        if (null !== $request->groupMessageId) {
            @$query['GroupMessageId'] = $request->groupMessageId;
        }

        if (null !== $request->messageItem) {
            @$query['MessageItem'] = $request->messageItem;
        }

        if (null !== $request->messageStatus) {
            @$query['MessageStatus'] = $request->messageStatus;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageShrink) {
            @$query['Page'] = $request->pageShrink;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->startTimeStr) {
            @$query['StartTimeStr'] = $request->startTimeStr;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->userNumber) {
            @$query['UserNumber'] = $request->userNumber;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListChatappMessage',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListChatappMessageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the message list.
     *
     * @remarks
     * - You can call this operation to query the message list, or view it on the [**Channel Management**](https://chatapp.console.aliyun.com/CustomerList) > **Management** > **Message List** page.
     * - This API only supports querying the message list for WhatsApp<props="intl"> and Viber channels.
     * - Before calling this operation, ensure that you have created a WhatsApp<props="intl"> or Viber channel, bound a phone number or business account ID, created and approved a template, and sent messages through the channel.
     *
     * @param request - ListChatappMessageRequest
     *
     * @returns ListChatappMessageResponse
     *
     * @param ListChatappMessageRequest $request
     *
     * @return ListChatappMessageResponse
     */
    public function listChatappMessage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listChatappMessageWithOptions($request, $runtime);
    }

    /**
     * Retrieves the list of message templates.
     *
     * @remarks
     * ### Rate limits
     * The rate limit for this API operation is 5 queries per second (QPS) per user. If you exceed the limit, API calls are throttled, which may affect your services. Make API calls at a reasonable frequency.
     *
     * @param tmpReq - ListChatappTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListChatappTemplateResponse
     *
     * @param ListChatappTemplateRequest $tmpReq
     * @param RuntimeOptions             $runtime
     *
     * @return ListChatappTemplateResponse
     */
    public function listChatappTemplateWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListChatappTemplateShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->page) {
            $request->pageShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->page, 'Page', 'json');
        }

        $query = [];
        if (null !== $request->auditStatus) {
            @$query['AuditStatus'] = $request->auditStatus;
        }

        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->code) {
            @$query['Code'] = $request->code;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->custWabaId) {
            @$query['CustWabaId'] = $request->custWabaId;
        }

        if (null !== $request->isvCode) {
            @$query['IsvCode'] = $request->isvCode;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageShrink) {
            @$query['Page'] = $request->pageShrink;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->templateType) {
            @$query['TemplateType'] = $request->templateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListChatappTemplate',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListChatappTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of message templates.
     *
     * @remarks
     * ### Rate limits
     * The rate limit for this API operation is 5 queries per second (QPS) per user. If you exceed the limit, API calls are throttled, which may affect your services. Make API calls at a reasonable frequency.
     *
     * @param request - ListChatappTemplateRequest
     *
     * @returns ListChatappTemplateResponse
     *
     * @param ListChatappTemplateRequest $request
     *
     * @return ListChatappTemplateResponse
     */
    public function listChatappTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listChatappTemplateWithOptions($request, $runtime);
    }

    /**
     * Queries a list of custom audiences.
     *
     * @param tmpReq - ListCustomAudienceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCustomAudienceResponse
     *
     * @param ListCustomAudienceRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return ListCustomAudienceResponse
     */
    public function listCustomAudienceWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListCustomAudienceShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->page) {
            $request->pageShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->page, 'Page', 'json');
        }

        $query = [];
        if (null !== $request->adAccountId) {
            @$query['AdAccountId'] = $request->adAccountId;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->customAudienceId) {
            @$query['CustomAudienceId'] = $request->customAudienceId;
        }

        if (null !== $request->customAudienceName) {
            @$query['CustomAudienceName'] = $request->customAudienceName;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageShrink) {
            @$query['Page'] = $request->pageShrink;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->tokenType) {
            @$query['TokenType'] = $request->tokenType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCustomAudience',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListCustomAudienceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of custom audiences.
     *
     * @param request - ListCustomAudienceRequest
     *
     * @returns ListCustomAudienceResponse
     *
     * @param ListCustomAudienceRequest $request
     *
     * @return ListCustomAudienceResponse
     */
    public function listCustomAudience($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listCustomAudienceWithOptions($request, $runtime);
    }

    /**
     * Queries the Direct Mail accounts under the account.
     *
     * @param request - ListDmAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDmAccountResponse
     *
     * @param ListDmAccountRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return ListDmAccountResponse
     */
    public function listDmAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageIndex) {
            @$query['PageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->sendType) {
            @$query['SendType'] = $request->sendType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDmAccount',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDmAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Direct Mail accounts under the account.
     *
     * @param request - ListDmAccountRequest
     *
     * @returns ListDmAccountResponse
     *
     * @param ListDmAccountRequest $request
     *
     * @return ListDmAccountResponse
     */
    public function listDmAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDmAccountWithOptions($request, $runtime);
    }

    /**
     * Queries DM tags.
     *
     * @param request - ListDmTagRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDmTagResponse
     *
     * @param ListDmTagRequest $request
     * @param RuntimeOptions   $runtime
     *
     * @return ListDmTagResponse
     */
    public function listDmTagWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageIndex) {
            @$query['PageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDmTag',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListDmTagResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries DM tags.
     *
     * @param request - ListDmTagRequest
     *
     * @returns ListDmTagResponse
     *
     * @param ListDmTagRequest $request
     *
     * @return ListDmTagResponse
     */
    public function listDmTag($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listDmTagWithOptions($request, $runtime);
    }

    /**
     * Queries a list of Facebook posts.
     *
     * @param request - ListFacebookPostsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFacebookPostsResponse
     *
     * @param ListFacebookPostsRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListFacebookPostsResponse
     */
    public function listFacebookPostsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListFacebookPosts',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListFacebookPostsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of Facebook posts.
     *
     * @param request - ListFacebookPostsRequest
     *
     * @returns ListFacebookPostsResponse
     *
     * @param ListFacebookPostsRequest $request
     *
     * @return ListFacebookPostsResponse
     */
    public function listFacebookPosts($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listFacebookPostsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of Flows.
     *
     * @remarks
     * The China Message Service API has a single-user QPS limit of 5 calls per second. If this limit is exceeded, API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param tmpReq - ListFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFlowResponse
     *
     * @param ListFlowRequest $tmpReq
     * @param RuntimeOptions  $runtime
     *
     * @return ListFlowResponse
     */
    public function listFlowWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListFlowShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->page) {
            $request->pageShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->page, 'Page', 'json');
        }

        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->flowName) {
            @$query['FlowName'] = $request->flowName;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageShrink) {
            @$query['Page'] = $request->pageShrink;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of Flows.
     *
     * @remarks
     * The China Message Service API has a single-user QPS limit of 5 calls per second. If this limit is exceeded, API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - ListFlowRequest
     *
     * @returns ListFlowResponse
     *
     * @param ListFlowRequest $request
     *
     * @return ListFlowResponse
     */
    public function listFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listFlowWithOptions($request, $runtime);
    }

    /**
     * Lists flow component groups.
     *
     * @param request - ListFlowNodeGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFlowNodeGroupResponse
     *
     * @param ListFlowNodeGroupRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListFlowNodeGroupResponse
     */
    public function listFlowNodeGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListFlowNodeGroup',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListFlowNodeGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists flow component groups.
     *
     * @param request - ListFlowNodeGroupRequest
     *
     * @returns ListFlowNodeGroupResponse
     *
     * @param ListFlowNodeGroupRequest $request
     *
     * @return ListFlowNodeGroupResponse
     */
    public function listFlowNodeGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listFlowNodeGroupWithOptions($request, $runtime);
    }

    /**
     * Lists flow component prototypes.
     *
     * @remarks
     * - You can call this operation to query flow component prototypes. Alternatively, you can click a flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) to go to the canvas orchestration page and view the flow component prototypes.
     * - The optional parameters in this operation are used as filter conditions for flow component prototypes. If you do not specify these parameters, all flow component prototypes are queried.
     *
     * @param request - ListFlowNodePrototypeV2Request
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFlowNodePrototypeV2Response
     *
     * @param ListFlowNodePrototypeV2Request $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListFlowNodePrototypeV2Response
     */
    public function listFlowNodePrototypeV2WithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->groupCode) {
            @$query['GroupCode'] = $request->groupCode;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListFlowNodePrototypeV2',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListFlowNodePrototypeV2Response::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists flow component prototypes.
     *
     * @remarks
     * - You can call this operation to query flow component prototypes. Alternatively, you can click a flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) to go to the canvas orchestration page and view the flow component prototypes.
     * - The optional parameters in this operation are used as filter conditions for flow component prototypes. If you do not specify these parameters, all flow component prototypes are queried.
     *
     * @param request - ListFlowNodePrototypeV2Request
     *
     * @returns ListFlowNodePrototypeV2Response
     *
     * @param ListFlowNodePrototypeV2Request $request
     *
     * @return ListFlowNodePrototypeV2Response
     */
    public function listFlowNodePrototypeV2($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listFlowNodePrototypeV2WithOptions($request, $runtime);
    }

    /**
     * Lists flow versions.
     *
     * @remarks
     * - You can call this operation to query flow versions, or click a flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) to go to the canvas orchestration page and view the flow versions.
     * - Before calling this operation, make sure that you have created a flow.
     * - If you have not created a flow, you can manually create one in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) or call the [CreateChatFlow](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlow) operation to create a flow.
     * - The optional parameters in this operation are used as filter conditions for querying flow versions. If you do not specify these parameters, all flow versions are queried.
     *
     * @param tmpReq - ListFlowVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFlowVersionResponse
     *
     * @param ListFlowVersionRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return ListFlowVersionResponse
     */
    public function listFlowVersionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListFlowVersionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageNo) {
            @$query['PageNo'] = $request->pageNo;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListFlowVersion',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListFlowVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists flow versions.
     *
     * @remarks
     * - You can call this operation to query flow versions, or click a flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) to go to the canvas orchestration page and view the flow versions.
     * - Before calling this operation, make sure that you have created a flow.
     * - If you have not created a flow, you can manually create one in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) or call the [CreateChatFlow](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlow) operation to create a flow.
     * - The optional parameters in this operation are used as filter conditions for querying flow versions. If you do not specify these parameters, all flow versions are queried.
     *
     * @param request - ListFlowVersionRequest
     *
     * @returns ListFlowVersionResponse
     *
     * @param ListFlowVersionRequest $request
     *
     * @return ListFlowVersionResponse
     */
    public function listFlowVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listFlowVersionWithOptions($request, $runtime);
    }

    /**
     * Retrieves Instagram pages.
     *
     * @param request - ListInstagramPageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListInstagramPageResponse
     *
     * @param ListInstagramPageRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListInstagramPageResponse
     */
    public function listInstagramPageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListInstagramPage',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListInstagramPageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves Instagram pages.
     *
     * @param request - ListInstagramPageRequest
     *
     * @returns ListInstagramPageResponse
     *
     * @param ListInstagramPageRequest $request
     *
     * @return ListInstagramPageResponse
     */
    public function listInstagramPage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listInstagramPageWithOptions($request, $runtime);
    }

    /**
     * Queries a list of Instagram posts.
     *
     * @param request - ListInstagramPostsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListInstagramPostsResponse
     *
     * @param ListInstagramPostsRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListInstagramPostsResponse
     */
    public function listInstagramPostsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListInstagramPosts',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListInstagramPostsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of Instagram posts.
     *
     * @param request - ListInstagramPostsRequest
     *
     * @returns ListInstagramPostsResponse
     *
     * @param ListInstagramPostsRequest $request
     *
     * @return ListInstagramPostsResponse
     */
    public function listInstagramPosts($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listInstagramPostsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of instances.
     *
     * @param request - ListInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListInstanceResponse
     *
     * @param ListInstanceRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return ListInstanceResponse
     */
    public function listInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->bindId) {
            @$query['BindId'] = $request->bindId;
        }

        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->filterStr) {
            @$query['FilterStr'] = $request->filterStr;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->isBind) {
            @$query['IsBind'] = $request->isBind;
        }

        if (null !== $request->pageIndex) {
            @$query['PageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->submitTime) {
            @$query['SubmitTime'] = $request->submitTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListInstance',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of instances.
     *
     * @param request - ListInstanceRequest
     *
     * @returns ListInstanceResponse
     *
     * @param ListInstanceRequest $request
     *
     * @return ListInstanceResponse
     */
    public function listInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listInstanceWithOptions($request, $runtime);
    }

    /**
     * Queries the list of operational activities.
     *
     * @param tmpReq - ListMarketingFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMarketingFlowResponse
     *
     * @param ListMarketingFlowRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return ListMarketingFlowResponse
     */
    public function listMarketingFlowWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListMarketingFlowShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->activityCode) {
            @$query['ActivityCode'] = $request->activityCode;
        }

        if (null !== $request->activityName) {
            @$query['ActivityName'] = $request->activityName;
        }

        if (null !== $request->activityStatus) {
            @$query['ActivityStatus'] = $request->activityStatus;
        }

        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageIndex) {
            @$query['PageIndex'] = $request->pageIndex;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->relatedFlowCode) {
            @$query['RelatedFlowCode'] = $request->relatedFlowCode;
        }

        if (null !== $request->relatedGroupId) {
            @$query['RelatedGroupId'] = $request->relatedGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMarketingFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListMarketingFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of operational activities.
     *
     * @param request - ListMarketingFlowRequest
     *
     * @returns ListMarketingFlowResponse
     *
     * @param ListMarketingFlowRequest $request
     *
     * @return ListMarketingFlowResponse
     */
    public function listMarketingFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listMarketingFlowWithOptions($request, $runtime);
    }

    /**
     * Queries the budget list.
     *
     * @param tmpReq - ListMessageCampaignRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMessageCampaignResponse
     *
     * @param ListMessageCampaignRequest $tmpReq
     * @param RuntimeOptions             $runtime
     *
     * @return ListMessageCampaignResponse
     */
    public function listMessageCampaignWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ListMessageCampaignShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->page) {
            $request->pageShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->page, 'Page', 'json');
        }

        $query = [];
        if (null !== $request->adAccountId) {
            @$query['AdAccountId'] = $request->adAccountId;
        }

        if (null !== $request->campaignId) {
            @$query['CampaignId'] = $request->campaignId;
        }

        if (null !== $request->campaignName) {
            @$query['CampaignName'] = $request->campaignName;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageShrink) {
            @$query['Page'] = $request->pageShrink;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMessageCampaign',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListMessageCampaignResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the budget list.
     *
     * @param request - ListMessageCampaignRequest
     *
     * @returns ListMessageCampaignResponse
     *
     * @param ListMessageCampaignRequest $request
     *
     * @return ListMessageCampaignResponse
     */
    public function listMessageCampaign($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listMessageCampaignWithOptions($request, $runtime);
    }

    /**
     * Queries custom audiences and subscription tokens.
     *
     * @param request - ListMessengerSubscriptionTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMessengerSubscriptionTokenResponse
     *
     * @param ListMessengerSubscriptionTokenRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return ListMessengerSubscriptionTokenResponse
     */
    public function listMessengerSubscriptionTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->customAudienceId) {
            @$query['CustomAudienceId'] = $request->customAudienceId;
        }

        if (null !== $request->limit) {
            @$query['Limit'] = $request->limit;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->pageKey) {
            @$query['PageKey'] = $request->pageKey;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->tokenType) {
            @$query['TokenType'] = $request->tokenType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMessengerSubscriptionToken',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListMessengerSubscriptionTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries custom audiences and subscription tokens.
     *
     * @param request - ListMessengerSubscriptionTokenRequest
     *
     * @returns ListMessengerSubscriptionTokenResponse
     *
     * @param ListMessengerSubscriptionTokenRequest $request
     *
     * @return ListMessengerSubscriptionTokenResponse
     */
    public function listMessengerSubscriptionToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listMessengerSubscriptionTokenWithOptions($request, $runtime);
    }

    /**
     * Queries the ad accounts bound to a page.
     *
     * @param request - ListPageAdAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPageAdAccountResponse
     *
     * @param ListPageAdAccountRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ListPageAdAccountResponse
     */
    public function listPageAdAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPageAdAccount',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListPageAdAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the ad accounts bound to a page.
     *
     * @param request - ListPageAdAccountRequest
     *
     * @returns ListPageAdAccountResponse
     *
     * @param ListPageAdAccountRequest $request
     *
     * @return ListPageAdAccountResponse
     */
    public function listPageAdAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listPageAdAccountWithOptions($request, $runtime);
    }

    /**
     * Queries the list of message QR codes.
     *
     * @remarks
     * The queries per second (QPS) limit for this operation is 5 per user. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - ListPhoneMessageQrdlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPhoneMessageQrdlResponse
     *
     * @param ListPhoneMessageQrdlRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ListPhoneMessageQrdlResponse
     */
    public function listPhoneMessageQrdlWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPhoneMessageQrdl',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListPhoneMessageQrdlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of message QR codes.
     *
     * @remarks
     * The queries per second (QPS) limit for this operation is 5 per user. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - ListPhoneMessageQrdlRequest
     *
     * @returns ListPhoneMessageQrdlResponse
     *
     * @param ListPhoneMessageQrdlRequest $request
     *
     * @return ListPhoneMessageQrdlResponse
     */
    public function listPhoneMessageQrdl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listPhoneMessageQrdlWithOptions($request, $runtime);
    }

    /**
     * Retrieves products in a catalog.
     *
     * @remarks
     * This API is limited to 10 queries per second (QPS) for each user. If you exceed this limit, API calls are throttled, which can affect your business. Call this API within the specified limit.
     *
     * @param request - ListProductRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListProductResponse
     *
     * @param ListProductRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return ListProductResponse
     */
    public function listProductWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->after) {
            @$query['After'] = $request->after;
        }

        if (null !== $request->before) {
            @$query['Before'] = $request->before;
        }

        if (null !== $request->catalogId) {
            @$query['CatalogId'] = $request->catalogId;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->fields) {
            @$query['Fields'] = $request->fields;
        }

        if (null !== $request->limit) {
            @$query['Limit'] = $request->limit;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->wabaId) {
            @$query['WabaId'] = $request->wabaId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListProduct',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListProductResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves products in a catalog.
     *
     * @remarks
     * This API is limited to 10 queries per second (QPS) for each user. If you exceed this limit, API calls are throttled, which can affect your business. Call this API within the specified limit.
     *
     * @param request - ListProductRequest
     *
     * @returns ListProductResponse
     *
     * @param ListProductRequest $request
     *
     * @return ListProductResponse
     */
    public function listProduct($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listProductWithOptions($request, $runtime);
    }

    /**
     * Queries the list of catalogs on the Meta Business platform.
     *
     * @remarks
     * The queries per second (QPS) limit per user is 10. If this limit is exceeded, API calls are throttled, which may affect your services. Call this API at a reasonable frequency.
     *
     * @param request - ListProductCatalogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListProductCatalogResponse
     *
     * @param ListProductCatalogRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ListProductCatalogResponse
     */
    public function listProductCatalogWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->after) {
            @$query['After'] = $request->after;
        }

        if (null !== $request->before) {
            @$query['Before'] = $request->before;
        }

        if (null !== $request->businessId) {
            @$query['BusinessId'] = $request->businessId;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->fields) {
            @$query['Fields'] = $request->fields;
        }

        if (null !== $request->limit) {
            @$query['Limit'] = $request->limit;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListProductCatalog',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListProductCatalogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of catalogs on the Meta Business platform.
     *
     * @remarks
     * The queries per second (QPS) limit per user is 10. If this limit is exceeded, API calls are throttled, which may affect your services. Call this API at a reasonable frequency.
     *
     * @param request - ListProductCatalogRequest
     *
     * @returns ListProductCatalogResponse
     *
     * @param ListProductCatalogRequest $request
     *
     * @return ListProductCatalogResponse
     */
    public function listProductCatalog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listProductCatalogWithOptions($request, $runtime);
    }

    /**
     * Retrieves the Viber service account card of an application.
     *
     * @param request - ListViberServiceMessageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListViberServiceMessageResponse
     *
     * @param ListViberServiceMessageRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ListViberServiceMessageResponse
     */
    public function listViberServiceMessageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListViberServiceMessage',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListViberServiceMessageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the Viber service account card of an application.
     *
     * @param request - ListViberServiceMessageRequest
     *
     * @returns ListViberServiceMessageResponse
     *
     * @param ListViberServiceMessageRequest $request
     *
     * @return ListViberServiceMessageResponse
     */
    public function listViberServiceMessage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listViberServiceMessageWithOptions($request, $runtime);
    }

    /**
     * Queries a list of templates.
     *
     * @param request - ListWhatAppTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListWhatAppTemplateResponse
     *
     * @param ListWhatAppTemplateRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return ListWhatAppTemplateResponse
     */
    public function listWhatAppTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->hetuParams) {
            @$query['HetuParams'] = $request->hetuParams;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListWhatAppTemplate',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ListWhatAppTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of templates.
     *
     * @param request - ListWhatAppTemplateRequest
     *
     * @returns ListWhatAppTemplateResponse
     *
     * @param ListWhatAppTemplateRequest $request
     *
     * @return ListWhatAppTemplateResponse
     */
    public function listWhatAppTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->listWhatAppTemplateWithOptions($request, $runtime);
    }

    /**
     * Modifies a message template. You can only modify templates that are pending review or have failed the review.
     *
     * @remarks
     * ### QPS limit
     * The QPS limit for a single user is 50 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     * ### Status changes
     * You can listen for changes in template status and quality by using MNS or HTTP. For more information, see [Receipt messages](https://help.aliyun.com/document_detail/421545.html).
     *
     * @param tmpReq - ModifyChatappTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyChatappTemplateResponse
     *
     * @param ModifyChatappTemplateRequest $tmpReq
     * @param RuntimeOptions               $runtime
     *
     * @return ModifyChatappTemplateResponse
     */
    public function modifyChatappTemplateWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ModifyChatappTemplateShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->components) {
            $request->componentsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->components, 'Components', 'json');
        }

        if (null !== $tmpReq->example) {
            $request->exampleShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->example, 'Example', 'json');
        }

        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->categoryChangePaused) {
            @$query['CategoryChangePaused'] = $request->categoryChangePaused;
        }

        if (null !== $request->componentsShrink) {
            @$query['Components'] = $request->componentsShrink;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->custWabaId) {
            @$query['CustWabaId'] = $request->custWabaId;
        }

        if (null !== $request->exampleShrink) {
            @$query['Example'] = $request->exampleShrink;
        }

        if (null !== $request->isvCode) {
            @$query['IsvCode'] = $request->isvCode;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->messageSendTtlSeconds) {
            @$query['MessageSendTtlSeconds'] = $request->messageSendTtlSeconds;
        }

        if (null !== $request->productSetId) {
            @$query['ProductSetId'] = $request->productSetId;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        if (null !== $request->templateType) {
            @$query['TemplateType'] = $request->templateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyChatappTemplate',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyChatappTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies a message template. You can only modify templates that are pending review or have failed the review.
     *
     * @remarks
     * ### QPS limit
     * The QPS limit for a single user is 50 calls per second. If the limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable rate.
     * ### Status changes
     * You can listen for changes in template status and quality by using MNS or HTTP. For more information, see [Receipt messages](https://help.aliyun.com/document_detail/421545.html).
     *
     * @param request - ModifyChatappTemplateRequest
     *
     * @returns ModifyChatappTemplateResponse
     *
     * @param ModifyChatappTemplateRequest $request
     *
     * @return ModifyChatappTemplateResponse
     */
    public function modifyChatappTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyChatappTemplateWithOptions($request, $runtime);
    }

    /**
     * Modifies specific attributes of a template.
     *
     * @param request - ModifyChatappTemplatePropertiesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyChatappTemplatePropertiesResponse
     *
     * @param ModifyChatappTemplatePropertiesRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return ModifyChatappTemplatePropertiesResponse
     */
    public function modifyChatappTemplatePropertiesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->allowSend) {
            @$query['AllowSend'] = $request->allowSend;
        }

        if (null !== $request->categoryChangePaused) {
            @$query['CategoryChangePaused'] = $request->categoryChangePaused;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->templateType) {
            @$query['TemplateType'] = $request->templateType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyChatappTemplateProperties',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyChatappTemplatePropertiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies specific attributes of a template.
     *
     * @param request - ModifyChatappTemplatePropertiesRequest
     *
     * @returns ModifyChatappTemplatePropertiesResponse
     *
     * @param ModifyChatappTemplatePropertiesRequest $request
     *
     * @return ModifyChatappTemplatePropertiesResponse
     */
    public function modifyChatappTemplateProperties($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyChatappTemplatePropertiesWithOptions($request, $runtime);
    }

    /**
     * Modifies the basic information of a flow.
     *
     * @remarks
     * The China Short Message Service (China SMS) API has a single-user QPS limit of 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param tmpReq - ModifyFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyFlowResponse
     *
     * @param ModifyFlowRequest $tmpReq
     * @param RuntimeOptions    $runtime
     *
     * @return ModifyFlowResponse
     */
    public function modifyFlowWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ModifyFlowShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->categories) {
            $request->categoriesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->categories, 'Categories', 'json');
        }

        $query = [];
        if (null !== $request->categoriesShrink) {
            @$query['Categories'] = $request->categoriesShrink;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->endpointUri) {
            @$query['EndpointUri'] = $request->endpointUri;
        }

        if (null !== $request->flowId) {
            @$query['FlowId'] = $request->flowId;
        }

        if (null !== $request->flowName) {
            @$query['FlowName'] = $request->flowName;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the basic information of a flow.
     *
     * @remarks
     * The China Short Message Service (China SMS) API has a single-user QPS limit of 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation appropriately.
     *
     * @param request - ModifyFlowRequest
     *
     * @returns ModifyFlowResponse
     *
     * @param ModifyFlowRequest $request
     *
     * @return ModifyFlowResponse
     */
    public function modifyFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyFlowWithOptions($request, $runtime);
    }

    /**
     * Updates the business information of a phone number.
     *
     * @remarks
     * The queries per second (QPS) limit for a single user is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Call this API at a reasonable rate.
     *
     * @param tmpReq - ModifyPhoneBusinessProfileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyPhoneBusinessProfileResponse
     *
     * @param ModifyPhoneBusinessProfileRequest $tmpReq
     * @param RuntimeOptions                    $runtime
     *
     * @return ModifyPhoneBusinessProfileResponse
     */
    public function modifyPhoneBusinessProfileWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ModifyPhoneBusinessProfileShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->websites) {
            $request->websitesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->websites, 'Websites', 'json');
        }

        $query = [];
        if (null !== $request->about) {
            @$query['About'] = $request->about;
        }

        if (null !== $request->address) {
            @$query['Address'] = $request->address;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->profilePictureUrl) {
            @$query['ProfilePictureUrl'] = $request->profilePictureUrl;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->vertical) {
            @$query['Vertical'] = $request->vertical;
        }

        if (null !== $request->websitesShrink) {
            @$query['Websites'] = $request->websitesShrink;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyPhoneBusinessProfile',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyPhoneBusinessProfileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the business information of a phone number.
     *
     * @remarks
     * The queries per second (QPS) limit for a single user is 10. If the limit is exceeded, API calls are throttled, which may affect your services. Call this API at a reasonable rate.
     *
     * @param request - ModifyPhoneBusinessProfileRequest
     *
     * @returns ModifyPhoneBusinessProfileResponse
     *
     * @param ModifyPhoneBusinessProfileRequest $request
     *
     * @return ModifyPhoneBusinessProfileResponse
     */
    public function modifyPhoneBusinessProfile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyPhoneBusinessProfileWithOptions($request, $runtime);
    }

    /**
     * Modifies the groups of contacts.
     *
     * @param tmpReq - MoveContactToGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MoveContactToGroupResponse
     *
     * @param MoveContactToGroupRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return MoveContactToGroupResponse
     */
    public function moveContactToGroupWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new MoveContactToGroupShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->contacts) {
            @$query['Contacts'] = $request->contacts;
        }

        if (null !== $request->linkExistGroups) {
            @$query['LinkExistGroups'] = $request->linkExistGroups;
        }

        if (null !== $request->linkNewGroups) {
            @$query['LinkNewGroups'] = $request->linkNewGroups;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'MoveContactToGroup',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return MoveContactToGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the groups of contacts.
     *
     * @param request - MoveContactToGroupRequest
     *
     * @returns MoveContactToGroupResponse
     *
     * @param MoveContactToGroupRequest $request
     *
     * @return MoveContactToGroupResponse
     */
    public function moveContactToGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->moveContactToGroupWithOptions($request, $runtime);
    }

    /**
     * Takes a flow version offline.
     *
     * @remarks
     * - You can call this operation to take a flow version offline, or click the flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) to go to the canvas orchestration page and manually take the flow version offline.
     * - Before calling this operation, make sure that the flow you created is online.
     * - If the flow you created is not online, you can click the flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) to go to the canvas orchestration page and manually bring the flow version online, or call the [OnlineFlowVersion](https://api.aliyun.com/document/cams/2020-06-06/OnlineFlowVersion) operation to bring the flow version online.
     * - After a flow version is taken offline, the orchestrated flow stops running. This may affect your business. Proceed with caution.
     *
     * @param tmpReq - OfflineFlowVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OfflineFlowVersionResponse
     *
     * @param OfflineFlowVersionRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return OfflineFlowVersionResponse
     */
    public function offlineFlowVersionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new OfflineFlowVersionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->flowVersion) {
            @$query['FlowVersion'] = $request->flowVersion;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OfflineFlowVersion',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OfflineFlowVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Takes a flow version offline.
     *
     * @remarks
     * - You can call this operation to take a flow version offline, or click the flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) to go to the canvas orchestration page and manually take the flow version offline.
     * - Before calling this operation, make sure that the flow you created is online.
     * - If the flow you created is not online, you can click the flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) to go to the canvas orchestration page and manually bring the flow version online, or call the [OnlineFlowVersion](https://api.aliyun.com/document/cams/2020-06-06/OnlineFlowVersion) operation to bring the flow version online.
     * - After a flow version is taken offline, the orchestrated flow stops running. This may affect your business. Proceed with caution.
     *
     * @param request - OfflineFlowVersionRequest
     *
     * @returns OfflineFlowVersionResponse
     *
     * @param OfflineFlowVersionRequest $request
     *
     * @return OfflineFlowVersionResponse
     */
    public function offlineFlowVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->offlineFlowVersionWithOptions($request, $runtime);
    }

    /**
     * Publishes a flow version.
     *
     * @remarks
     * - You can call this operation to publish a flow version. You can also click the flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) to go to the canvas orchestration page and manually publish the flow version.
     * - Before you call this operation, make sure that you have created a flow and bound a phone number or merchant account ID to it.
     * - If you do not have a created flow, you can manually create a flow and bind a phone number or merchant account ID to it in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder), or call the [CreateChatFlow](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlow) and [FlowBindPhone](https://help.aliyun.com/document_detail/2937190.html) operations to create a flow and bind a phone number or merchant account ID to it.
     * - After a flow with a non-manual trigger type is published, the flow is triggered when the bound phone number or merchant account sends a message to the merchant. If your flow contains components that incur fees for corresponding cloud services, such as message sending and function calling, make sure that you fully understand the billing methods and pricing of the related services before you use this operation.
     *
     * @param tmpReq - OnlineFlowVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OnlineFlowVersionResponse
     *
     * @param OnlineFlowVersionRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return OnlineFlowVersionResponse
     */
    public function onlineFlowVersionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new OnlineFlowVersionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->flowVersion) {
            @$query['FlowVersion'] = $request->flowVersion;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OnlineFlowVersion',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OnlineFlowVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Publishes a flow version.
     *
     * @remarks
     * - You can call this operation to publish a flow version. You can also click the flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) to go to the canvas orchestration page and manually publish the flow version.
     * - Before you call this operation, make sure that you have created a flow and bound a phone number or merchant account ID to it.
     * - If you do not have a created flow, you can manually create a flow and bind a phone number or merchant account ID to it in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder), or call the [CreateChatFlow](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlow) and [FlowBindPhone](https://help.aliyun.com/document_detail/2937190.html) operations to create a flow and bind a phone number or merchant account ID to it.
     * - After a flow with a non-manual trigger type is published, the flow is triggered when the bound phone number or merchant account sends a message to the merchant. If your flow contains components that incur fees for corresponding cloud services, such as message sending and function calling, make sure that you fully understand the billing methods and pricing of the related services before you use this operation.
     *
     * @param request - OnlineFlowVersionRequest
     *
     * @returns OnlineFlowVersionResponse
     *
     * @param OnlineFlowVersionRequest $request
     *
     * @return OnlineFlowVersionResponse
     */
    public function onlineFlowVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->onlineFlowVersionWithOptions($request, $runtime);
    }

    /**
     * Activates the Chat App Message Service.
     *
     * @param request - OpenChatappServiceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OpenChatappServiceResponse
     *
     * @param OpenChatappServiceRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return OpenChatappServiceResponse
     */
    public function openChatappServiceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'OpenChatappService',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OpenChatappServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Activates the Chat App Message Service.
     *
     * @param request - OpenChatappServiceRequest
     *
     * @returns OpenChatappServiceResponse
     *
     * @param OpenChatappServiceRequest $request
     *
     * @return OpenChatappServiceResponse
     */
    public function openChatappService($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->openChatappServiceWithOptions($request, $runtime);
    }

    /**
     * Pauses a service.
     *
     * @param request - PauseMarketingFLowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PauseMarketingFLowResponse
     *
     * @param PauseMarketingFLowRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return PauseMarketingFLowResponse
     */
    public function pauseMarketingFLowWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->activityCode) {
            @$query['ActivityCode'] = $request->activityCode;
        }

        if (null !== $request->activityId) {
            @$query['ActivityId'] = $request->activityId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PauseMarketingFLow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PauseMarketingFLowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Pauses a service.
     *
     * @param request - PauseMarketingFLowRequest
     *
     * @returns PauseMarketingFLowResponse
     *
     * @param PauseMarketingFLowRequest $request
     *
     * @return PauseMarketingFLowResponse
     */
    public function pauseMarketingFLow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->pauseMarketingFLowWithOptions($request, $runtime);
    }

    /**
     * Publishes a Flow.
     *
     * @remarks
     * - Before calling this operation, make sure that you have a successfully created WhatsApp Flow.
     * - If you do not have a successfully created WhatsApp Flow, create one by calling the [CreateFlow](https://help.aliyun.com/document_detail/2638742.html) operation.
     * #### QPS limit
     * The single-user QPS limit for this operation is 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - PublishFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PublishFlowResponse
     *
     * @param PublishFlowRequest $request
     * @param RuntimeOptions     $runtime
     *
     * @return PublishFlowResponse
     */
    public function publishFlowWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->flowId) {
            @$query['FlowId'] = $request->flowId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PublishFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PublishFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Publishes a Flow.
     *
     * @remarks
     * - Before calling this operation, make sure that you have a successfully created WhatsApp Flow.
     * - If you do not have a successfully created WhatsApp Flow, create one by calling the [CreateFlow](https://help.aliyun.com/document_detail/2638742.html) operation.
     * #### QPS limit
     * The single-user QPS limit for this operation is 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - PublishFlowRequest
     *
     * @returns PublishFlowResponse
     *
     * @param PublishFlowRequest $request
     *
     * @return PublishFlowResponse
     */
    public function publishFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->publishFlowWithOptions($request, $runtime);
    }

    /**
     * Queries the WABA associated with a customer.
     *
     * @remarks
     * The queries per second (QPS) limit per user for this API operation is 10. If you exceed this limit, API calls are throttled, which may affect your business. Call this API operation at a reasonable frequency.
     *
     * @param request - QueryChatappBindWabaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryChatappBindWabaResponse
     *
     * @param QueryChatappBindWabaRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return QueryChatappBindWabaResponse
     */
    public function queryChatappBindWabaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->isvCode) {
            @$query['IsvCode'] = $request->isvCode;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryChatappBindWaba',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryChatappBindWabaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the WABA associated with a customer.
     *
     * @remarks
     * The queries per second (QPS) limit per user for this API operation is 10. If you exceed this limit, API calls are throttled, which may affect your business. Call this API operation at a reasonable frequency.
     *
     * @param request - QueryChatappBindWabaRequest
     *
     * @returns QueryChatappBindWabaResponse
     *
     * @param QueryChatappBindWabaRequest $request
     *
     * @return QueryChatappBindWabaResponse
     */
    public function queryChatappBindWaba($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryChatappBindWabaWithOptions($request, $runtime);
    }

    /**
     * Queries all sender phone numbers and their statuses for a customer.
     *
     * @remarks
     * The queries per second (QPS) limit per user for this API operation is 10. If you exceed this limit, API calls are throttled, which may affect your business. Make API calls at a reasonable frequency.
     *
     * @param request - QueryChatappPhoneNumbersRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryChatappPhoneNumbersResponse
     *
     * @param QueryChatappPhoneNumbersRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return QueryChatappPhoneNumbersResponse
     */
    public function queryChatappPhoneNumbersWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->isvCode) {
            @$query['IsvCode'] = $request->isvCode;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryChatappPhoneNumbers',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryChatappPhoneNumbersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries all sender phone numbers and their statuses for a customer.
     *
     * @remarks
     * The queries per second (QPS) limit per user for this API operation is 10. If you exceed this limit, API calls are throttled, which may affect your business. Make API calls at a reasonable frequency.
     *
     * @param request - QueryChatappPhoneNumbersRequest
     *
     * @returns QueryChatappPhoneNumbersResponse
     *
     * @param QueryChatappPhoneNumbersRequest $request
     *
     * @return QueryChatappPhoneNumbersResponse
     */
    public function queryChatappPhoneNumbers($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryChatappPhoneNumbersWithOptions($request, $runtime);
    }

    /**
     * Queries an instance.
     *
     * @param request - QueryInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryInstanceResponse
     *
     * @param QueryInstanceRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return QueryInstanceResponse
     */
    public function queryInstanceWithOptions($request, $runtime)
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
            'action' => 'QueryInstance',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries an instance.
     *
     * @param request - QueryInstanceRequest
     *
     * @returns QueryInstanceResponse
     *
     * @param QueryInstanceRequest $request
     *
     * @return QueryInstanceResponse
     */
    public function queryInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryInstanceWithOptions($request, $runtime);
    }

    /**
     * Queries whether a marketing message takes effect.
     *
     * @param request - QueryMMLActiveRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryMMLActiveResponse
     *
     * @param QueryMMLActiveRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return QueryMMLActiveResponse
     */
    public function queryMMLActiveWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryMMLActive',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryMMLActiveResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries whether a marketing message takes effect.
     *
     * @param request - QueryMMLActiveRequest
     *
     * @returns QueryMMLActiveResponse
     *
     * @param QueryMMLActiveRequest $request
     *
     * @return QueryMMLActiveResponse
     */
    public function queryMMLActive($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryMMLActiveWithOptions($request, $runtime);
    }

    /**
     * Queries the business information of a phone number.
     *
     * @remarks
     * The queries per second (QPS) limit per user is 10. If this limit is exceeded, API calls are throttled, which may affect your services. Call the API at a reasonable frequency.
     *
     * @param request - QueryPhoneBusinessProfileRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryPhoneBusinessProfileResponse
     *
     * @param QueryPhoneBusinessProfileRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return QueryPhoneBusinessProfileResponse
     */
    public function queryPhoneBusinessProfileWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryPhoneBusinessProfile',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryPhoneBusinessProfileResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the business information of a phone number.
     *
     * @remarks
     * The queries per second (QPS) limit per user is 10. If this limit is exceeded, API calls are throttled, which may affect your services. Call the API at a reasonable frequency.
     *
     * @param request - QueryPhoneBusinessProfileRequest
     *
     * @returns QueryPhoneBusinessProfileResponse
     *
     * @param QueryPhoneBusinessProfileRequest $request
     *
     * @return QueryPhoneBusinessProfileResponse
     */
    public function queryPhoneBusinessProfile($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryPhoneBusinessProfileWithOptions($request, $runtime);
    }

    /**
     * Queries the business information about the WhatsApp Business account (WABA).
     *
     * @remarks
     * This operation allows a maximum of 10 requests per second per account. Excess requests are throttled, which may affect your business. Stay within the specified limit.
     *
     * @param request - QueryWabaBusinessInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryWabaBusinessInfoResponse
     *
     * @param QueryWabaBusinessInfoRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return QueryWabaBusinessInfoResponse
     */
    public function queryWabaBusinessInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->wabaId) {
            @$query['WabaId'] = $request->wabaId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'QueryWabaBusinessInfo',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryWabaBusinessInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the business information about the WhatsApp Business account (WABA).
     *
     * @remarks
     * This operation allows a maximum of 10 requests per second per account. Excess requests are throttled, which may affect your business. Stay within the specified limit.
     *
     * @param request - QueryWabaBusinessInfoRequest
     *
     * @returns QueryWabaBusinessInfoResponse
     *
     * @param QueryWabaBusinessInfoRequest $request
     *
     * @return QueryWabaBusinessInfoResponse
     */
    public function queryWabaBusinessInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->queryWabaBusinessInfoWithOptions($request, $runtime);
    }

    /**
     * Retrieves the details of a flow.
     *
     * @remarks
     * - You can call this operation to retrieve flow details or manually view the flow details in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before calling this operation, ensure that you have successfully created a flow.
     * - If you do not have a successfully created flow, you can manually create a flow in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) or call the [CreateChatFlow](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlow) operation to create one.
     *
     * @param tmpReq - ReadChatFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReadChatFlowResponse
     *
     * @param ReadChatFlowRequest $tmpReq
     * @param RuntimeOptions      $runtime
     *
     * @return ReadChatFlowResponse
     */
    public function readChatFlowWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ReadChatFlowShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReadChatFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReadChatFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a flow.
     *
     * @remarks
     * - You can call this operation to retrieve flow details or manually view the flow details in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before calling this operation, ensure that you have successfully created a flow.
     * - If you do not have a successfully created flow, you can manually create a flow in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) or call the [CreateChatFlow](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlow) operation to create one.
     *
     * @param request - ReadChatFlowRequest
     *
     * @returns ReadChatFlowResponse
     *
     * @param ReadChatFlowRequest $request
     *
     * @return ReadChatFlowResponse
     */
    public function readChatFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->readChatFlowWithOptions($request, $runtime);
    }

    /**
     * Queries the flow log settings.
     *
     * @remarks
     * - Before calling this operation, make sure that flow log settings are created for your flow.
     * - If flow log settings are not created for your flow, call the [CreateChatFlowLogSetting](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlowLogSetting) operation to create flow log settings first.
     * - You can use the unique ID of the settings returned by this operation to call the [UpdateChatFlowLogSetting](https://help.aliyun.com/document_detail/2937210.html) operation to update the flow log settings.
     *
     * @param request - ReadChatFlowLogSettingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReadChatFlowLogSettingResponse
     *
     * @param ReadChatFlowLogSettingRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ReadChatFlowLogSettingResponse
     */
    public function readChatFlowLogSettingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReadChatFlowLogSetting',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReadChatFlowLogSettingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the flow log settings.
     *
     * @remarks
     * - Before calling this operation, make sure that flow log settings are created for your flow.
     * - If flow log settings are not created for your flow, call the [CreateChatFlowLogSetting](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlowLogSetting) operation to create flow log settings first.
     * - You can use the unique ID of the settings returned by this operation to call the [UpdateChatFlowLogSetting](https://help.aliyun.com/document_detail/2937210.html) operation to update the flow log settings.
     *
     * @param request - ReadChatFlowLogSettingRequest
     *
     * @returns ReadChatFlowLogSettingResponse
     *
     * @param ReadChatFlowLogSettingRequest $request
     *
     * @return ReadChatFlowLogSettingResponse
     */
    public function readChatFlowLogSetting($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->readChatFlowLogSettingWithOptions($request, $runtime);
    }

    /**
     * Retrieves the flow version.
     *
     * @remarks
     * - You can call this operation to query the flow version, or click the flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) to go to the canvas orchestration page and view the flow version.
     * - Before calling this operation, make sure that you have created a flow.
     * - If you do not have a created flow, you can manually create a flow in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) or call the [CreateChatFlow](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlow) operation to create a flow.
     *
     * @param tmpReq - ReadFlowVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReadFlowVersionResponse
     *
     * @param ReadFlowVersionRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return ReadFlowVersionResponse
     */
    public function readFlowVersionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new ReadFlowVersionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->draftVersion) {
            @$query['DraftVersion'] = $request->draftVersion;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->flowVersion) {
            @$query['FlowVersion'] = $request->flowVersion;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReadFlowVersion',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReadFlowVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the flow version.
     *
     * @remarks
     * - You can call this operation to query the flow version, or click the flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) to go to the canvas orchestration page and view the flow version.
     * - Before calling this operation, make sure that you have created a flow.
     * - If you do not have a created flow, you can manually create a flow in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) or call the [CreateChatFlow](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlow) operation to create a flow.
     *
     * @param request - ReadFlowVersionRequest
     *
     * @returns ReadFlowVersionResponse
     *
     * @param ReadFlowVersionRequest $request
     *
     * @return ReadFlowVersionResponse
     */
    public function readFlowVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->readFlowVersionWithOptions($request, $runtime);
    }

    /**
     * Removes a single contact from the current group.
     *
     * @param request - RemoveContactByIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveContactByIdResponse
     *
     * @param RemoveContactByIdRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return RemoveContactByIdResponse
     */
    public function removeContactByIdWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactId) {
            @$query['ContactId'] = $request->contactId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveContactById',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveContactByIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes a single contact from the current group.
     *
     * @param request - RemoveContactByIdRequest
     *
     * @returns RemoveContactByIdResponse
     *
     * @param RemoveContactByIdRequest $request
     *
     * @return RemoveContactByIdResponse
     */
    public function removeContactById($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeContactByIdWithOptions($request, $runtime);
    }

    /**
     * Calls the WhatsApp Conversion API.
     *
     * @remarks
     * The queries per second (QPS) limit per user is 100. If this limit is exceeded, API calls are throttled, which may affect your services. Call this API operation at a reasonable frequency.
     *
     * @param tmpReq - RequestWhatsappConversionApiRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RequestWhatsappConversionApiResponse
     *
     * @param RequestWhatsappConversionApiRequest $tmpReq
     * @param RuntimeOptions                      $runtime
     *
     * @return RequestWhatsappConversionApiResponse
     */
    public function requestWhatsappConversionApiWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new RequestWhatsappConversionApiShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->requestData) {
            $request->requestDataShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->requestData, 'RequestData', 'json');
        }

        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->requestDataShrink) {
            @$query['RequestData'] = $request->requestDataShrink;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RequestWhatsappConversionApi',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RequestWhatsappConversionApiResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the WhatsApp Conversion API.
     *
     * @remarks
     * The queries per second (QPS) limit per user is 100. If this limit is exceeded, API calls are throttled, which may affect your services. Call this API operation at a reasonable frequency.
     *
     * @param request - RequestWhatsappConversionApiRequest
     *
     * @returns RequestWhatsappConversionApiResponse
     *
     * @param RequestWhatsappConversionApiRequest $request
     *
     * @return RequestWhatsappConversionApiResponse
     */
    public function requestWhatsappConversionApi($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->requestWhatsappConversionApiWithOptions($request, $runtime);
    }

    /**
     * Sends Chat App messages in batches.
     *
     * @remarks
     * - You can call this operation to send messages in batches, or manually send messages in batches on the <props="china">[**Channel Management**](https://chatapp.console.aliyun.com/ChannelsManagement)<props="intl">[**Channel Management**](https://chatapp.console.alibabacloud.com/CustomerList) > **Manage** > **Message Sending** page.
     * - Before calling this operation, make sure that you have created a channel and have an approved template.
     * - For the WhatsApp channel type, complete [WABA registration and binding](https://help.aliyun.com/document_detail/172335.html) and [add a phone number](https://help.aliyun.com/document_detail/2656131.html).
     * - For the Messenger channel type, complete [connecting a public page account](https://help.aliyun.com/document_detail/2837713.html).
     * - For the Instagram channel type, complete [connecting a professional account](https://help.aliyun.com/document_detail/2837720.html).
     * <props="intl">- For the Viber channel type, complete [applying for a service number](https://help.aliyun.com/document_detail/2807995.html).
     * ### QPS limits
     * - The QPS limit for this operation is 10 calls per second per user. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation at a reasonable rate.
     * - A single request supports a maximum of 1,000 phone numbers.
     * ### Status changes
     * You can monitor message delivery status changes through MNS or HTTP. For more information, see [Receipt messages](https://help.aliyun.com/document_detail/421545.html).
     *
     * @param tmpReq - SendChatappMassMessageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendChatappMassMessageResponse
     *
     * @param SendChatappMassMessageRequest $tmpReq
     * @param RuntimeOptions                $runtime
     *
     * @return SendChatappMassMessageResponse
     */
    public function sendChatappMassMessageWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SendChatappMassMessageShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->senderList) {
            $request->senderListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->senderList, 'SenderList', 'json');
        }

        $query = [];
        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->custWabaId) {
            @$query['CustWabaId'] = $request->custWabaId;
        }

        if (null !== $request->fallBackContent) {
            @$query['FallBackContent'] = $request->fallBackContent;
        }

        if (null !== $request->fallBackDuration) {
            @$query['FallBackDuration'] = $request->fallBackDuration;
        }

        if (null !== $request->fallBackId) {
            @$query['FallBackId'] = $request->fallBackId;
        }

        if (null !== $request->fallBackRule) {
            @$query['FallBackRule'] = $request->fallBackRule;
        }

        if (null !== $request->from) {
            @$query['From'] = $request->from;
        }

        if (null !== $request->isvCode) {
            @$query['IsvCode'] = $request->isvCode;
        }

        if (null !== $request->label) {
            @$query['Label'] = $request->label;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->senderListShrink) {
            @$query['SenderList'] = $request->senderListShrink;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        if (null !== $request->ttl) {
            @$query['Ttl'] = $request->ttl;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendChatappMassMessage',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendChatappMassMessageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends Chat App messages in batches.
     *
     * @remarks
     * - You can call this operation to send messages in batches, or manually send messages in batches on the <props="china">[**Channel Management**](https://chatapp.console.aliyun.com/ChannelsManagement)<props="intl">[**Channel Management**](https://chatapp.console.alibabacloud.com/CustomerList) > **Manage** > **Message Sending** page.
     * - Before calling this operation, make sure that you have created a channel and have an approved template.
     * - For the WhatsApp channel type, complete [WABA registration and binding](https://help.aliyun.com/document_detail/172335.html) and [add a phone number](https://help.aliyun.com/document_detail/2656131.html).
     * - For the Messenger channel type, complete [connecting a public page account](https://help.aliyun.com/document_detail/2837713.html).
     * - For the Instagram channel type, complete [connecting a professional account](https://help.aliyun.com/document_detail/2837720.html).
     * <props="intl">- For the Viber channel type, complete [applying for a service number](https://help.aliyun.com/document_detail/2807995.html).
     * ### QPS limits
     * - The QPS limit for this operation is 10 calls per second per user. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation at a reasonable rate.
     * - A single request supports a maximum of 1,000 phone numbers.
     * ### Status changes
     * You can monitor message delivery status changes through MNS or HTTP. For more information, see [Receipt messages](https://help.aliyun.com/document_detail/421545.html).
     *
     * @param request - SendChatappMassMessageRequest
     *
     * @returns SendChatappMassMessageResponse
     *
     * @param SendChatappMassMessageRequest $request
     *
     * @return SendChatappMassMessageResponse
     */
    public function sendChatappMassMessage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendChatappMassMessageWithOptions($request, $runtime);
    }

    /**
     * Sends a Chat App Message Service message.
     *
     * @remarks
     * - You can call this operation to send a message, or manually send a message on the <props="china">[**Channel Management**](https://chatapp.console.aliyun.com/ChannelsManagement)<props="intl">[**Channel Management**](https://chatapp.console.alibabacloud.com/CustomerList) > **Management** > **Send Message** page.
     * - Before calling this operation, make sure that you have created a channel and have an approved template.
     * - For WhatsApp channels, you must complete [WABA registration and bindng](https://help.aliyun.com/document_detail/172335.html) and [add a phone number](https://help.aliyun.com/document_detail/2656131.html).
     * - For Messenger channels, you must complete [connecting a public page account](https://help.aliyun.com/document_detail/2837713.html).
     * - For Instagram channels, you must complete [connecting a professional account](https://help.aliyun.com/document_detail/2837720.html).
     * <props="intl">- For Viber channels, you must complete [applying for a service ID](https://help.aliyun.com/document_detail/2807995.html).
     * ### QPS limit
     * The single-user QPS limit for this operation is 250 calls per second. If this limit is exceeded, API calls are throttled, which may affect your business. Call this operation appropriately.
     * ### Status changes
     * You can monitor message delivery status through MNS or HTTP. For more information, see [Receipt messages](https://help.aliyun.com/document_detail/421545.html).
     *
     * @param tmpReq - SendChatappMessageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendChatappMessageResponse
     *
     * @param SendChatappMessageRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return SendChatappMessageResponse
     */
    public function sendChatappMessageWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new SendChatappMessageShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->flowAction) {
            $request->flowActionShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->flowAction, 'FlowAction', 'json');
        }

        if (null !== $tmpReq->payload) {
            $request->payloadShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->payload, 'Payload', 'json');
        }

        if (null !== $tmpReq->productAction) {
            $request->productActionShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->productAction, 'ProductAction', 'json');
        }

        if (null !== $tmpReq->templateParams) {
            $request->templateParamsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->templateParams, 'TemplateParams', 'json');
        }

        $query = [];
        if (null !== $request->adAccountId) {
            @$query['AdAccountId'] = $request->adAccountId;
        }

        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->content) {
            @$query['Content'] = $request->content;
        }

        if (null !== $request->contextMessageId) {
            @$query['ContextMessageId'] = $request->contextMessageId;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->custWabaId) {
            @$query['CustWabaId'] = $request->custWabaId;
        }

        if (null !== $request->fallBackContent) {
            @$query['FallBackContent'] = $request->fallBackContent;
        }

        if (null !== $request->fallBackDuration) {
            @$query['FallBackDuration'] = $request->fallBackDuration;
        }

        if (null !== $request->fallBackId) {
            @$query['FallBackId'] = $request->fallBackId;
        }

        if (null !== $request->fallBackRule) {
            @$query['FallBackRule'] = $request->fallBackRule;
        }

        if (null !== $request->flowActionShrink) {
            @$query['FlowAction'] = $request->flowActionShrink;
        }

        if (null !== $request->from) {
            @$query['From'] = $request->from;
        }

        if (null !== $request->isvCode) {
            @$query['IsvCode'] = $request->isvCode;
        }

        if (null !== $request->label) {
            @$query['Label'] = $request->label;
        }

        if (null !== $request->language) {
            @$query['Language'] = $request->language;
        }

        if (null !== $request->messageCampaignId) {
            @$query['MessageCampaignId'] = $request->messageCampaignId;
        }

        if (null !== $request->messageType) {
            @$query['MessageType'] = $request->messageType;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->payloadShrink) {
            @$query['Payload'] = $request->payloadShrink;
        }

        if (null !== $request->productActionShrink) {
            @$query['ProductAction'] = $request->productActionShrink;
        }

        if (null !== $request->recipientType) {
            @$query['RecipientType'] = $request->recipientType;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->templateCode) {
            @$query['TemplateCode'] = $request->templateCode;
        }

        if (null !== $request->templateName) {
            @$query['TemplateName'] = $request->templateName;
        }

        if (null !== $request->templateParamsShrink) {
            @$query['TemplateParams'] = $request->templateParamsShrink;
        }

        if (null !== $request->to) {
            @$query['To'] = $request->to;
        }

        if (null !== $request->tokenType) {
            @$query['TokenType'] = $request->tokenType;
        }

        if (null !== $request->trackingData) {
            @$query['TrackingData'] = $request->trackingData;
        }

        if (null !== $request->ttl) {
            @$query['Ttl'] = $request->ttl;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendChatappMessage',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendChatappMessageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends a Chat App Message Service message.
     *
     * @remarks
     * - You can call this operation to send a message, or manually send a message on the <props="china">[**Channel Management**](https://chatapp.console.aliyun.com/ChannelsManagement)<props="intl">[**Channel Management**](https://chatapp.console.alibabacloud.com/CustomerList) > **Management** > **Send Message** page.
     * - Before calling this operation, make sure that you have created a channel and have an approved template.
     * - For WhatsApp channels, you must complete [WABA registration and bindng](https://help.aliyun.com/document_detail/172335.html) and [add a phone number](https://help.aliyun.com/document_detail/2656131.html).
     * - For Messenger channels, you must complete [connecting a public page account](https://help.aliyun.com/document_detail/2837713.html).
     * - For Instagram channels, you must complete [connecting a professional account](https://help.aliyun.com/document_detail/2837720.html).
     * <props="intl">- For Viber channels, you must complete [applying for a service ID](https://help.aliyun.com/document_detail/2807995.html).
     * ### QPS limit
     * The single-user QPS limit for this operation is 250 calls per second. If this limit is exceeded, API calls are throttled, which may affect your business. Call this operation appropriately.
     * ### Status changes
     * You can monitor message delivery status through MNS or HTTP. For more information, see [Receipt messages](https://help.aliyun.com/document_detail/421545.html).
     *
     * @param request - SendChatappMessageRequest
     *
     * @returns SendChatappMessageResponse
     *
     * @param SendChatappMessageRequest $request
     *
     * @return SendChatappMessageResponse
     */
    public function sendChatappMessage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendChatappMessageWithOptions($request, $runtime);
    }

    /**
     * Submits the verification code validation result.
     *
     * @param request - SubmitVerifyCodeResultRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitVerifyCodeResultResponse
     *
     * @param SubmitVerifyCodeResultRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return SubmitVerifyCodeResultResponse
     */
    public function submitVerifyCodeResultWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->messageId) {
            @$query['MessageId'] = $request->messageId;
        }

        if (null !== $request->result) {
            @$query['Result'] = $request->result;
        }

        if (null !== $request->to) {
            @$query['To'] = $request->to;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SubmitVerifyCodeResult',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SubmitVerifyCodeResultResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Submits the verification code validation result.
     *
     * @param request - SubmitVerifyCodeResultRequest
     *
     * @returns SubmitVerifyCodeResultResponse
     *
     * @param SubmitVerifyCodeResultRequest $request
     *
     * @return SubmitVerifyCodeResultResponse
     */
    public function submitVerifyCodeResult($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->submitVerifyCodeResultWithOptions($request, $runtime);
    }

    /**
     * Synchronizes the history records of a business app.
     *
     * @remarks
     * - Before calling this operation, configure webhooks for messages and receipts by using [UpdatePhoneWebhook](https://help.aliyun.com/document_detail/600763.html) and [UpdateAccountWebhook](https://help.aliyun.com/document_detail/600765.html). Otherwise, the system cannot find the configured webhook URLs during history message synchronization, which causes the synchronization to fail.
     * - This operation takes effect only once. Subsequent calls do not push history messages again.
     *
     * @param request - SyncBusinessAppHistoryRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SyncBusinessAppHistoryResponse
     *
     * @param SyncBusinessAppHistoryRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return SyncBusinessAppHistoryResponse
     */
    public function syncBusinessAppHistoryWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SyncBusinessAppHistory',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SyncBusinessAppHistoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Synchronizes the history records of a business app.
     *
     * @remarks
     * - Before calling this operation, configure webhooks for messages and receipts by using [UpdatePhoneWebhook](https://help.aliyun.com/document_detail/600763.html) and [UpdateAccountWebhook](https://help.aliyun.com/document_detail/600765.html). Otherwise, the system cannot find the configured webhook URLs during history message synchronization, which causes the synchronization to fail.
     * - This operation takes effect only once. Subsequent calls do not push history messages again.
     *
     * @param request - SyncBusinessAppHistoryRequest
     *
     * @returns SyncBusinessAppHistoryResponse
     *
     * @param SyncBusinessAppHistoryRequest $request
     *
     * @return SyncBusinessAppHistoryResponse
     */
    public function syncBusinessAppHistory($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->syncBusinessAppHistoryWithOptions($request, $runtime);
    }

    /**
     * Synchronizes a flow.
     *
     * @param request - SyncFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SyncFlowResponse
     *
     * @param SyncFlowRequest $request
     * @param RuntimeOptions  $runtime
     *
     * @return SyncFlowResponse
     */
    public function syncFlowWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SyncFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SyncFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Synchronizes a flow.
     *
     * @param request - SyncFlowRequest
     *
     * @returns SyncFlowResponse
     *
     * @param SyncFlowRequest $request
     *
     * @return SyncFlowResponse
     */
    public function syncFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->syncFlowWithOptions($request, $runtime);
    }

    /**
     * Queries the budget synchronously.
     *
     * @param request - SyncMessageCampaignRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SyncMessageCampaignResponse
     *
     * @param SyncMessageCampaignRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return SyncMessageCampaignResponse
     */
    public function syncMessageCampaignWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->adAccountId) {
            @$query['AdAccountId'] = $request->adAccountId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SyncMessageCampaign',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SyncMessageCampaignResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the budget synchronously.
     *
     * @param request - SyncMessageCampaignRequest
     *
     * @returns SyncMessageCampaignResponse
     *
     * @param SyncMessageCampaignRequest $request
     *
     * @return SyncMessageCampaignResponse
     */
    public function syncMessageCampaign($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->syncMessageCampaignWithOptions($request, $runtime);
    }

    /**
     * Queries the Messenger subscription token.
     *
     * @param request - SyncMessengerSubscriptionTokenRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SyncMessengerSubscriptionTokenResponse
     *
     * @param SyncMessengerSubscriptionTokenRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return SyncMessengerSubscriptionTokenResponse
     */
    public function syncMessengerSubscriptionTokenWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->customAudienceId) {
            @$query['CustomAudienceId'] = $request->customAudienceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->pageId) {
            @$query['PageId'] = $request->pageId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->tokenType) {
            @$query['TokenType'] = $request->tokenType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SyncMessengerSubscriptionToken',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SyncMessengerSubscriptionTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Messenger subscription token.
     *
     * @param request - SyncMessengerSubscriptionTokenRequest
     *
     * @returns SyncMessengerSubscriptionTokenResponse
     *
     * @param SyncMessengerSubscriptionTokenRequest $request
     *
     * @return SyncMessengerSubscriptionTokenResponse
     */
    public function syncMessengerSubscriptionToken($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->syncMessengerSubscriptionTokenWithOptions($request, $runtime);
    }

    /**
     * Triggers an online flow version whose trigger type is manual.
     *
     * @remarks
     * - You can call this operation to trigger an online flow version whose trigger type is manual. You can also trigger the flow in the [Marketing Activity Management](https://chatapp.console.aliyun.com/MarketingActivityManagement) console by using a flow with a manual trigger that is associated with a marketing activity.
     * - Before calling this operation, ensure that the flow you created has a manual trigger and is online.
     * - If the flow with a manual trigger that you created does not have an online version, you can click the flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) console to go to the canvas orchestration page and manually bring the flow version online, or call the [OnlineFlowVersion](https://api.aliyun.com/document/cams/2020-06-06/OnlineFlowVersion) operation to bring the flow version online.
     * - After you trigger an online flow, if the flow contains components that incur fees for corresponding cloud services, such as message sending and function calling, ensure that you fully understand the billing methods and pricing of the related services before you use this operation.
     *
     * @param tmpReq - TriggerChatFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns TriggerChatFlowResponse
     *
     * @param TriggerChatFlowRequest $tmpReq
     * @param RuntimeOptions         $runtime
     *
     * @return TriggerChatFlowResponse
     */
    public function triggerChatFlowWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new TriggerChatFlowShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->data) {
            $request->dataShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->data, 'Data', 'json');
        }

        $query = [];
        if (null !== $request->claimTimeMillis) {
            @$query['ClaimTimeMillis'] = $request->claimTimeMillis;
        }

        if (null !== $request->dataShrink) {
            @$query['Data'] = $request->dataShrink;
        }

        if (null !== $request->discardTimeMillis) {
            @$query['DiscardTimeMillis'] = $request->discardTimeMillis;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->outId) {
            @$query['OutId'] = $request->outId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->uuid) {
            @$query['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'TriggerChatFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return TriggerChatFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Triggers an online flow version whose trigger type is manual.
     *
     * @remarks
     * - You can call this operation to trigger an online flow version whose trigger type is manual. You can also trigger the flow in the [Marketing Activity Management](https://chatapp.console.aliyun.com/MarketingActivityManagement) console by using a flow with a manual trigger that is associated with a marketing activity.
     * - Before calling this operation, ensure that the flow you created has a manual trigger and is online.
     * - If the flow with a manual trigger that you created does not have an online version, you can click the flow name in the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) console to go to the canvas orchestration page and manually bring the flow version online, or call the [OnlineFlowVersion](https://api.aliyun.com/document/cams/2020-06-06/OnlineFlowVersion) operation to bring the flow version online.
     * - After you trigger an online flow, if the flow contains components that incur fees for corresponding cloud services, such as message sending and function calling, ensure that you fully understand the billing methods and pricing of the related services before you use this operation.
     *
     * @param request - TriggerChatFlowRequest
     *
     * @returns TriggerChatFlowResponse
     *
     * @param TriggerChatFlowRequest $request
     *
     * @return TriggerChatFlowResponse
     */
    public function triggerChatFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->triggerChatFlowWithOptions($request, $runtime);
    }

    /**
     * Disassociates an email account.
     *
     * @param request - UnbindDmAccountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnbindDmAccountResponse
     *
     * @param UnbindDmAccountRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return UnbindDmAccountResponse
     */
    public function unbindDmAccountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UnbindDmAccount',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnbindDmAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disassociates an email account.
     *
     * @param request - UnbindDmAccountRequest
     *
     * @returns UnbindDmAccountResponse
     *
     * @param UnbindDmAccountRequest $request
     *
     * @return UnbindDmAccountResponse
     */
    public function unbindDmAccount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->unbindDmAccountWithOptions($request, $runtime);
    }

    /**
     * Modifies the callback URL of an account.
     *
     * @remarks
     * This operation allows a maximum of 10 requests per second per account. Excess requests are throttled, which may affect your business. Stay within the specified limit.
     *
     * @param request - UpdateAccountWebhookRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAccountWebhookResponse
     *
     * @param UpdateAccountWebhookRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateAccountWebhookResponse
     */
    public function updateAccountWebhookWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->httpFlag) {
            @$query['HttpFlag'] = $request->httpFlag;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->queueFlag) {
            @$query['QueueFlag'] = $request->queueFlag;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->statusCallbackUrl) {
            @$query['StatusCallbackUrl'] = $request->statusCallbackUrl;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateAccountWebhook',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAccountWebhookResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the callback URL of an account.
     *
     * @remarks
     * This operation allows a maximum of 10 requests per second per account. Excess requests are throttled, which may affect your business. Stay within the specified limit.
     *
     * @param request - UpdateAccountWebhookRequest
     *
     * @returns UpdateAccountWebhookResponse
     *
     * @param UpdateAccountWebhookRequest $request
     *
     * @return UpdateAccountWebhookResponse
     */
    public function updateAccountWebhook($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAccountWebhookWithOptions($request, $runtime);
    }

    /**
     * Updates a Viber application form.
     *
     * @param tmpReq - UpdateAuditRequestRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAuditRequestResponse
     *
     * @param UpdateAuditRequestRequest $tmpReq
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateAuditRequestResponse
     */
    public function updateAuditRequestWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateAuditRequestShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->auditRecord) {
            $request->auditRecordShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->auditRecord, 'AuditRecord', 'json');
        }

        $query = [];
        if (null !== $request->auditRecordShrink) {
            @$query['AuditRecord'] = $request->auditRecordShrink;
        }

        if (null !== $request->auditResult) {
            @$query['AuditResult'] = $request->auditResult;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->requestNo) {
            @$query['RequestNo'] = $request->requestNo;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateAuditRequest',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateAuditRequestResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a Viber application form.
     *
     * @param request - UpdateAuditRequestRequest
     *
     * @returns UpdateAuditRequestResponse
     *
     * @param UpdateAuditRequestRequest $request
     *
     * @return UpdateAuditRequestResponse
     */
    public function updateAuditRequest($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateAuditRequestWithOptions($request, $runtime);
    }

    /**
     * Updates the basic information of a flow based on the flow code.
     *
     * @remarks
     * - You can call this operation to update the basic information of a flow, or manually update it on the **Basic Information** page by choosing **Settings** > **Basic Information** in the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before calling this operation, ensure that you have created a flow.
     * - If you do not have a created flow, you can click **Create Flow** in the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder) to manually create one.
     *
     * @param tmpReq - UpdateChatFlowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateChatFlowResponse
     *
     * @param UpdateChatFlowRequest $tmpReq
     * @param RuntimeOptions        $runtime
     *
     * @return UpdateChatFlowResponse
     */
    public function updateChatFlowWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateChatFlowShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->title) {
            @$query['Title'] = $request->title;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateChatFlow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateChatFlowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the basic information of a flow based on the flow code.
     *
     * @remarks
     * - You can call this operation to update the basic information of a flow, or manually update it on the **Basic Information** page by choosing **Settings** > **Basic Information** in the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before calling this operation, ensure that you have created a flow.
     * - If you do not have a created flow, you can click **Create Flow** in the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder) to manually create one.
     *
     * @param request - UpdateChatFlowRequest
     *
     * @returns UpdateChatFlowResponse
     *
     * @param UpdateChatFlowRequest $request
     *
     * @return UpdateChatFlowResponse
     */
    public function updateChatFlow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateChatFlowWithOptions($request, $runtime);
    }

    /**
     * Updates the flow log settings.
     *
     * @remarks
     * - You can call this operation to update the flow log settings, or manually update them on the **Logs** tab of the **Settings** page in the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before you call this operation, make sure that you have activated [Simple Log Service](https://sls.console.aliyun.com/lognext/open) and created flow log settings.
     * - If you have not created flow log settings for the flow, call the [CreateChatFlowLogSetting](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlowLogSetting) operation to create flow log settings first.
     * - Updating the flow log settings may affect your business. Proceed with caution.
     *
     * @param request - UpdateChatFlowLogSettingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateChatFlowLogSettingResponse
     *
     * @param UpdateChatFlowLogSettingRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateChatFlowLogSettingResponse
     */
    public function updateChatFlowLogSettingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateChatFlowLogSetting',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateChatFlowLogSettingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the flow log settings.
     *
     * @remarks
     * - You can call this operation to update the flow log settings, or manually update them on the **Logs** tab of the **Settings** page in the [**Flow Editor**](https://chatapp.console.aliyun.com/ChatFlowBuilder).
     * - Before you call this operation, make sure that you have activated [Simple Log Service](https://sls.console.aliyun.com/lognext/open) and created flow log settings.
     * - If you have not created flow log settings for the flow, call the [CreateChatFlowLogSetting](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlowLogSetting) operation to create flow log settings first.
     * - Updating the flow log settings may affect your business. Proceed with caution.
     *
     * @param request - UpdateChatFlowLogSettingRequest
     *
     * @returns UpdateChatFlowLogSettingResponse
     *
     * @param UpdateChatFlowLogSettingRequest $request
     *
     * @return UpdateChatFlowLogSettingResponse
     */
    public function updateChatFlowLogSetting($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateChatFlowLogSettingWithOptions($request, $runtime);
    }

    /**
     * Modifies the information of an IM group.
     *
     * @remarks
     * <notice>The feature to modify IM groups through the API is in the Meta closed beta. Contact your account manager to apply for whitelist access.</notice>
     * - The feature to create WhatsApp groups through the API is in the Meta closed beta. Contact your account manager to apply for whitelist access.
     * - Before you call this operation, make sure that you have created an IM group.
     * - If you do not have an IM group, you can call the [AddChatGroup](https://help.aliyun.com/document_detail/2998429.html) operation to create one.
     *
     * @param request - UpdateChatGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateChatGroupResponse
     *
     * @param UpdateChatGroupRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateChatGroupResponse
     */
    public function updateChatGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->businessNumber) {
            @$query['BusinessNumber'] = $request->businessNumber;
        }

        if (null !== $request->channelType) {
            @$query['ChannelType'] = $request->channelType;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->profilePictureFile) {
            @$query['ProfilePictureFile'] = $request->profilePictureFile;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->subject) {
            @$query['Subject'] = $request->subject;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateChatGroup',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateChatGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the information of an IM group.
     *
     * @remarks
     * <notice>The feature to modify IM groups through the API is in the Meta closed beta. Contact your account manager to apply for whitelist access.</notice>
     * - The feature to create WhatsApp groups through the API is in the Meta closed beta. Contact your account manager to apply for whitelist access.
     * - Before you call this operation, make sure that you have created an IM group.
     * - If you do not have an IM group, you can call the [AddChatGroup](https://help.aliyun.com/document_detail/2998429.html) operation to create one.
     *
     * @param request - UpdateChatGroupRequest
     *
     * @returns UpdateChatGroupResponse
     *
     * @param UpdateChatGroupRequest $request
     *
     * @return UpdateChatGroupResponse
     */
    public function updateChatGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateChatGroupWithOptions($request, $runtime);
    }

    /**
     * Updates the commerce settings for a phone number.
     *
     * @remarks
     * This API is limited to 10 queries per second (QPS) for each user. If you exceed this limit, API calls are throttled, which can affect your business. Call this API within the specified limit.
     *
     * @param request - UpdateCommerceSettingRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCommerceSettingResponse
     *
     * @param UpdateCommerceSettingRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateCommerceSettingResponse
     */
    public function updateCommerceSettingWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cartEnable) {
            @$query['CartEnable'] = $request->cartEnable;
        }

        if (null !== $request->catalogVisible) {
            @$query['CatalogVisible'] = $request->catalogVisible;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateCommerceSetting',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateCommerceSettingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the commerce settings for a phone number.
     *
     * @remarks
     * This API is limited to 10 queries per second (QPS) for each user. If you exceed this limit, API calls are throttled, which can affect your business. Call this API within the specified limit.
     *
     * @param request - UpdateCommerceSettingRequest
     *
     * @returns UpdateCommerceSettingResponse
     *
     * @param UpdateCommerceSettingRequest $request
     *
     * @return UpdateCommerceSettingResponse
     */
    public function updateCommerceSetting($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateCommerceSettingWithOptions($request, $runtime);
    }

    /**
     * Updates a contact.
     *
     * @param tmpReq - UpdateContactByIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateContactByIdResponse
     *
     * @param UpdateContactByIdRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateContactByIdResponse
     */
    public function updateContactByIdWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateContactByIdShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->contactDetails) {
            @$query['ContactDetails'] = $request->contactDetails;
        }

        if (null !== $request->contactId) {
            @$query['ContactId'] = $request->contactId;
        }

        if (null !== $request->contactName) {
            @$query['ContactName'] = $request->contactName;
        }

        if (null !== $request->country) {
            @$query['Country'] = $request->country;
        }

        if (null !== $request->email) {
            @$query['Email'] = $request->email;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateContactById',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateContactByIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a contact.
     *
     * @param request - UpdateContactByIdRequest
     *
     * @returns UpdateContactByIdResponse
     *
     * @param UpdateContactByIdRequest $request
     *
     * @return UpdateContactByIdResponse
     */
    public function updateContactById($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateContactByIdWithOptions($request, $runtime);
    }

    /**
     * Modifies the welcome message, prompts, and commands for a phone number.
     *
     * @remarks
     * ### QPS limits
     * The QPS limit per user is 5 calls per second. If this limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable frequency.
     * This operation directly pulls data from Facebook. The total number of Facebook API calls is limited. Use this operation reasonably.
     *
     * @param tmpReq - UpdateConversationalAutomationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateConversationalAutomationResponse
     *
     * @param UpdateConversationalAutomationRequest $tmpReq
     * @param RuntimeOptions                        $runtime
     *
     * @return UpdateConversationalAutomationResponse
     */
    public function updateConversationalAutomationWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateConversationalAutomationShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->commands) {
            $request->commandsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->commands, 'Commands', 'json');
        }

        if (null !== $tmpReq->prompts) {
            $request->promptsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->prompts, 'Prompts', 'json');
        }

        $query = [];
        if (null !== $request->commandsShrink) {
            @$query['Commands'] = $request->commandsShrink;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->enableWelcomeMessage) {
            @$query['EnableWelcomeMessage'] = $request->enableWelcomeMessage;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->promptsShrink) {
            @$query['Prompts'] = $request->promptsShrink;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateConversationalAutomation',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateConversationalAutomationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the welcome message, prompts, and commands for a phone number.
     *
     * @remarks
     * ### QPS limits
     * The QPS limit per user is 5 calls per second. If this limit is exceeded, API calls are throttled, which may affect your services. Call this operation at a reasonable frequency.
     * This operation directly pulls data from Facebook. The total number of Facebook API calls is limited. Use this operation reasonably.
     *
     * @param request - UpdateConversationalAutomationRequest
     *
     * @returns UpdateConversationalAutomationResponse
     *
     * @param UpdateConversationalAutomationRequest $request
     *
     * @return UpdateConversationalAutomationResponse
     */
    public function updateConversationalAutomation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateConversationalAutomationWithOptions($request, $runtime);
    }

    /**
     * Updates the content of a flow by using JSON.
     *
     * @remarks
     * The queries per second (QPS) limit per user is 5. If the number of API calls exceeds this limit, throttling is triggered, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - UpdateFlowJSONAssetRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateFlowJSONAssetResponse
     *
     * @param UpdateFlowJSONAssetRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateFlowJSONAssetResponse
     */
    public function updateFlowJSONAssetWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->filePath) {
            @$query['FilePath'] = $request->filePath;
        }

        if (null !== $request->flowId) {
            @$query['FlowId'] = $request->flowId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateFlowJSONAsset',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateFlowJSONAssetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the content of a flow by using JSON.
     *
     * @remarks
     * The queries per second (QPS) limit per user is 5. If the number of API calls exceeds this limit, throttling is triggered, which may affect your business. Make API calls at a reasonable rate.
     *
     * @param request - UpdateFlowJSONAssetRequest
     *
     * @returns UpdateFlowJSONAssetResponse
     *
     * @param UpdateFlowJSONAssetRequest $request
     *
     * @return UpdateFlowJSONAssetResponse
     */
    public function updateFlowJSONAsset($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateFlowJSONAssetWithOptions($request, $runtime);
    }

    /**
     * Updates the DSL data of a flow version for updating the flow version on the canvas.
     *
     * @remarks
     * - You can call this operation to update the DSL data of a flow version. Alternatively, you can click the flow name on the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) page to go to the canvas orchestration page and update the DSL data of the flow version.
     * - Before calling this operation, ensure that you have created a flow and the flow is offline.
     * - If you have not created a flow, you can manually create one on the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) page or call the [CreateChatFlow](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlow) operation to create a flow.
     *
     * @param tmpReq - UpdateFlowVersionRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateFlowVersionResponse
     *
     * @param UpdateFlowVersionRequest $tmpReq
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateFlowVersionResponse
     */
    public function updateFlowVersionWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateFlowVersionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->bizExtend) {
            $request->bizExtendShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->bizExtend, 'BizExtend', 'json');
        }

        $query = [];
        if (null !== $request->bizCode) {
            @$query['BizCode'] = $request->bizCode;
        }

        if (null !== $request->bizExtendShrink) {
            @$query['BizExtend'] = $request->bizExtendShrink;
        }

        if (null !== $request->flowCode) {
            @$query['FlowCode'] = $request->flowCode;
        }

        if (null !== $request->flowVersion) {
            @$query['FlowVersion'] = $request->flowVersion;
        }

        if (null !== $request->flowViewModel) {
            @$query['FlowViewModel'] = $request->flowViewModel;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->remark) {
            @$query['Remark'] = $request->remark;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateFlowVersion',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateFlowVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the DSL data of a flow version for updating the flow version on the canvas.
     *
     * @remarks
     * - You can call this operation to update the DSL data of a flow version. Alternatively, you can click the flow name on the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) page to go to the canvas orchestration page and update the DSL data of the flow version.
     * - Before calling this operation, ensure that you have created a flow and the flow is offline.
     * - If you have not created a flow, you can manually create one on the [Flow Editor](https://chatapp.console.aliyun.com/ChatFlowBuilder) page or call the [CreateChatFlow](https://api.aliyun.com/document/cams/2020-06-06/CreateChatFlow) operation to create a flow.
     *
     * @param request - UpdateFlowVersionRequest
     *
     * @returns UpdateFlowVersionResponse
     *
     * @param UpdateFlowVersionRequest $request
     *
     * @return UpdateFlowVersionResponse
     */
    public function updateFlowVersion($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateFlowVersionWithOptions($request, $runtime);
    }

    /**
     * Renames a group.
     *
     * @param request - UpdateGroupNameRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateGroupNameResponse
     *
     * @param UpdateGroupNameRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateGroupNameResponse
     */
    public function updateGroupNameWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateGroupName',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateGroupNameResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Renames a group.
     *
     * @param request - UpdateGroupNameRequest
     *
     * @returns UpdateGroupNameResponse
     *
     * @param UpdateGroupNameRequest $request
     *
     * @return UpdateGroupNameResponse
     */
    public function updateGroupName($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateGroupNameWithOptions($request, $runtime);
    }

    /**
     * Modifies an instance.
     *
     * @param request - UpdateInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateInstanceResponse
     *
     * @param UpdateInstanceRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return UpdateInstanceResponse
     */
    public function updateInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactMail) {
            @$query['ContactMail'] = $request->contactMail;
        }

        if (null !== $request->countryId) {
            @$query['CountryId'] = $request->countryId;
        }

        if (null !== $request->facebookBmId) {
            @$query['FacebookBmId'] = $request->facebookBmId;
        }

        if (null !== $request->instanceDescription) {
            @$query['InstanceDescription'] = $request->instanceDescription;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->instanceName) {
            @$query['InstanceName'] = $request->instanceName;
        }

        if (null !== $request->isConfirmAudit) {
            @$query['IsConfirmAudit'] = $request->isConfirmAudit;
        }

        if (null !== $request->isvTerms) {
            @$query['IsvTerms'] = $request->isvTerms;
        }

        if (null !== $request->officeAddress) {
            @$query['OfficeAddress'] = $request->officeAddress;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateInstance',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies an instance.
     *
     * @param request - UpdateInstanceRequest
     *
     * @returns UpdateInstanceResponse
     *
     * @param UpdateInstanceRequest $request
     *
     * @return UpdateInstanceResponse
     */
    public function updateInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateInstanceWithOptions($request, $runtime);
    }

    /**
     * Updates the marketing campaign information.
     *
     * @param tmpReq - UpdateMarketingFLowRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMarketingFLowResponse
     *
     * @param UpdateMarketingFLowRequest $tmpReq
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateMarketingFLowResponse
     */
    public function updateMarketingFLowWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateMarketingFLowShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->params) {
            $request->paramsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->params, 'Params', 'json');
        }

        $query = [];
        if (null !== $request->activityCode) {
            @$query['ActivityCode'] = $request->activityCode;
        }

        if (null !== $request->activityDesc) {
            @$query['ActivityDesc'] = $request->activityDesc;
        }

        if (null !== $request->activityId) {
            @$query['ActivityId'] = $request->activityId;
        }

        if (null !== $request->activityName) {
            @$query['ActivityName'] = $request->activityName;
        }

        if (null !== $request->cronExpression) {
            @$query['CronExpression'] = $request->cronExpression;
        }

        if (null !== $request->endDate) {
            @$query['EndDate'] = $request->endDate;
        }

        if (null !== $request->executionType) {
            @$query['ExecutionType'] = $request->executionType;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->paramFlag) {
            @$query['ParamFlag'] = $request->paramFlag;
        }

        if (null !== $request->paramsShrink) {
            @$query['Params'] = $request->paramsShrink;
        }

        if (null !== $request->relatedFlowCode) {
            @$query['RelatedFlowCode'] = $request->relatedFlowCode;
        }

        if (null !== $request->relatedFlowName) {
            @$query['RelatedFlowName'] = $request->relatedFlowName;
        }

        if (null !== $request->relatedGroupId) {
            @$query['RelatedGroupId'] = $request->relatedGroupId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->startDate) {
            @$query['StartDate'] = $request->startDate;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateMarketingFLow',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateMarketingFLowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the marketing campaign information.
     *
     * @param request - UpdateMarketingFLowRequest
     *
     * @returns UpdateMarketingFLowResponse
     *
     * @param UpdateMarketingFLowRequest $request
     *
     * @return UpdateMarketingFLowResponse
     */
    public function updateMarketingFLow($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateMarketingFLowWithOptions($request, $runtime);
    }

    /**
     * Updates the encryption public key of a phone number.
     *
     * @remarks
     * - Before you call this operation, make sure that a phone number has been added to your WhatsApp Business Account (WABA) and has passed phone number verification.
     * - If no phone number has been added to your WABA, call the [GetChatappVerifyCode](https://help.aliyun.com/document_detail/600746.html) and [ChatappVerifyAndRegister](https://help.aliyun.com/document_detail/600770.html) operations to obtain a verification code, verify the code, and register the phone number.
     * #### QPS limit
     * The queries per second (QPS) limit per user is 5. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation at a reasonable frequency.
     *
     * @param request - UpdatePhoneEncryptionPublicKeyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdatePhoneEncryptionPublicKeyResponse
     *
     * @param UpdatePhoneEncryptionPublicKeyRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return UpdatePhoneEncryptionPublicKeyResponse
     */
    public function updatePhoneEncryptionPublicKeyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->encryptionPublicKey) {
            @$query['EncryptionPublicKey'] = $request->encryptionPublicKey;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdatePhoneEncryptionPublicKey',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdatePhoneEncryptionPublicKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the encryption public key of a phone number.
     *
     * @remarks
     * - Before you call this operation, make sure that a phone number has been added to your WhatsApp Business Account (WABA) and has passed phone number verification.
     * - If no phone number has been added to your WABA, call the [GetChatappVerifyCode](https://help.aliyun.com/document_detail/600746.html) and [ChatappVerifyAndRegister](https://help.aliyun.com/document_detail/600770.html) operations to obtain a verification code, verify the code, and register the phone number.
     * #### QPS limit
     * The queries per second (QPS) limit per user is 5. If the limit is exceeded, API calls are throttled, which may affect your business. Call this operation at a reasonable frequency.
     *
     * @param request - UpdatePhoneEncryptionPublicKeyRequest
     *
     * @returns UpdatePhoneEncryptionPublicKeyResponse
     *
     * @param UpdatePhoneEncryptionPublicKeyRequest $request
     *
     * @return UpdatePhoneEncryptionPublicKeyResponse
     */
    public function updatePhoneEncryptionPublicKey($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updatePhoneEncryptionPublicKeyWithOptions($request, $runtime);
    }

    /**
     * Modifies a message QR code.
     *
     * @remarks
     * - After you modify a message QR code, users can no longer open the corresponding business phone number by scanning the original QR code. Proceed with caution.
     * - Before calling this operation, make sure that you have created a message QR code.
     * - If you have not created a message QR code, call the [CreatePhoneMessageQrdl](https://help.aliyun.com/document_detail/2638749.html) operation to create one first.
     * #### QPS limit
     * The single-user QPS limit for this operation is 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - UpdatePhoneMessageQrdlRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdatePhoneMessageQrdlResponse
     *
     * @param UpdatePhoneMessageQrdlRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return UpdatePhoneMessageQrdlResponse
     */
    public function updatePhoneMessageQrdlWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->generateQrImage) {
            @$query['GenerateQrImage'] = $request->generateQrImage;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->prefilledMessage) {
            @$query['PrefilledMessage'] = $request->prefilledMessage;
        }

        if (null !== $request->qrdlCode) {
            @$query['QrdlCode'] = $request->qrdlCode;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdatePhoneMessageQrdl',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdatePhoneMessageQrdlResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies a message QR code.
     *
     * @remarks
     * - After you modify a message QR code, users can no longer open the corresponding business phone number by scanning the original QR code. Proceed with caution.
     * - Before calling this operation, make sure that you have created a message QR code.
     * - If you have not created a message QR code, call the [CreatePhoneMessageQrdl](https://help.aliyun.com/document_detail/2638749.html) operation to create one first.
     * #### QPS limit
     * The single-user QPS limit for this operation is 5 calls per second. If this limit is exceeded, the API calls are throttled, which may affect your business. Call this operation as needed.
     *
     * @param request - UpdatePhoneMessageQrdlRequest
     *
     * @returns UpdatePhoneMessageQrdlResponse
     *
     * @param UpdatePhoneMessageQrdlRequest $request
     *
     * @return UpdatePhoneMessageQrdlResponse
     */
    public function updatePhoneMessageQrdl($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updatePhoneMessageQrdlWithOptions($request, $runtime);
    }

    /**
     * Updates the callback URL information for a phone number.
     *
     * @remarks
     * The queries per second (QPS) limit per user is 10. If this limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable frequency.
     *
     * @param request - UpdatePhoneWebhookRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdatePhoneWebhookResponse
     *
     * @param UpdatePhoneWebhookRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return UpdatePhoneWebhookResponse
     */
    public function updatePhoneWebhookWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->httpFlag) {
            @$query['HttpFlag'] = $request->httpFlag;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->queueFlag) {
            @$query['QueueFlag'] = $request->queueFlag;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->statusCallbackUrl) {
            @$query['StatusCallbackUrl'] = $request->statusCallbackUrl;
        }

        if (null !== $request->upCallbackUrl) {
            @$query['UpCallbackUrl'] = $request->upCallbackUrl;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdatePhoneWebhook',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdatePhoneWebhookResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the callback URL information for a phone number.
     *
     * @remarks
     * The queries per second (QPS) limit per user is 10. If this limit is exceeded, API calls are throttled, which may affect your business. Make API calls at a reasonable frequency.
     *
     * @param request - UpdatePhoneWebhookRequest
     *
     * @returns UpdatePhoneWebhookResponse
     *
     * @param UpdatePhoneWebhookRequest $request
     *
     * @return UpdatePhoneWebhookResponse
     */
    public function updatePhoneWebhook($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updatePhoneWebhookWithOptions($request, $runtime);
    }

    /**
     * Updates the MML status of a WABA.
     *
     * @param request - UpdateWabaMmlStatusRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateWabaMmlStatusResponse
     *
     * @param UpdateWabaMmlStatusRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateWabaMmlStatusResponse
     */
    public function updateWabaMmlStatusWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->code) {
            @$query['Code'] = $request->code;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->wabaId) {
            @$query['WabaId'] = $request->wabaId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateWabaMmlStatus',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateWabaMmlStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the MML status of a WABA.
     *
     * @param request - UpdateWabaMmlStatusRequest
     *
     * @returns UpdateWabaMmlStatusResponse
     *
     * @param UpdateWabaMmlStatusRequest $request
     *
     * @return UpdateWabaMmlStatusResponse
     */
    public function updateWabaMmlStatus($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateWabaMmlStatusWithOptions($request, $runtime);
    }

    /**
     * Updates the WhatsApp username for a business phone number.
     *
     * @param request - UpdateWhatsappUserNameRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateWhatsappUserNameResponse
     *
     * @param UpdateWhatsappUserNameRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateWhatsappUserNameResponse
     */
    public function updateWhatsappUserNameWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->phoneNumber) {
            @$query['PhoneNumber'] = $request->phoneNumber;
        }

        if (null !== $request->transferAction) {
            @$query['TransferAction'] = $request->transferAction;
        }

        if (null !== $request->username) {
            @$query['Username'] = $request->username;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateWhatsappUserName',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UpdateWhatsappUserNameResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the WhatsApp username for a business phone number.
     *
     * @param request - UpdateWhatsappUserNameRequest
     *
     * @returns UpdateWhatsappUserNameResponse
     *
     * @param UpdateWhatsappUserNameRequest $request
     *
     * @return UpdateWhatsappUserNameResponse
     */
    public function updateWhatsappUserName($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->updateWhatsappUserNameWithOptions($request, $runtime);
    }

    /**
     * Initiates, answers, or hangs up WhatsApp voice calls. The WhatsApp voice call feature is currently available by invitation only. To use this feature, contact your account manager or customer service representative to request whitelist access. The feature is unavailable without whitelist access.
     *
     * @param tmpReq - WhatsappCallRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns WhatsappCallResponse
     *
     * @param WhatsappCallRequest $tmpReq
     * @param RuntimeOptions      $runtime
     *
     * @return WhatsappCallResponse
     */
    public function whatsappCallWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new WhatsappCallShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->session) {
            $request->sessionShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->session, 'Session', 'json');
        }

        $query = [];
        if (null !== $request->businessNumber) {
            @$query['BusinessNumber'] = $request->businessNumber;
        }

        if (null !== $request->callAction) {
            @$query['CallAction'] = $request->callAction;
        }

        if (null !== $request->callId) {
            @$query['CallId'] = $request->callId;
        }

        if (null !== $request->custSpaceId) {
            @$query['CustSpaceId'] = $request->custSpaceId;
        }

        if (null !== $request->ownerId) {
            @$query['OwnerId'] = $request->ownerId;
        }

        if (null !== $request->recipientType) {
            @$query['RecipientType'] = $request->recipientType;
        }

        if (null !== $request->resourceOwnerAccount) {
            @$query['ResourceOwnerAccount'] = $request->resourceOwnerAccount;
        }

        if (null !== $request->resourceOwnerId) {
            @$query['ResourceOwnerId'] = $request->resourceOwnerId;
        }

        if (null !== $request->sessionShrink) {
            @$query['Session'] = $request->sessionShrink;
        }

        if (null !== $request->userNumber) {
            @$query['UserNumber'] = $request->userNumber;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'WhatsappCall',
            'version' => '2020-06-06',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return WhatsappCallResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initiates, answers, or hangs up WhatsApp voice calls. The WhatsApp voice call feature is currently available by invitation only. To use this feature, contact your account manager or customer service representative to request whitelist access. The feature is unavailable without whitelist access.
     *
     * @param request - WhatsappCallRequest
     *
     * @returns WhatsappCallResponse
     *
     * @param WhatsappCallRequest $request
     *
     * @return WhatsappCallResponse
     */
    public function whatsappCall($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->whatsappCallWithOptions($request, $runtime);
    }
}
