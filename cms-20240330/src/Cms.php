<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Url;
use AlibabaCloud\Dara\Util\StreamUtil;
use AlibabaCloud\SDK\Cms\V20240330\Models\ActiveContactChannelRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ActiveContactChannelResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\AddContextsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\AddContextsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\AddMemoriesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\AddMemoriesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ApplyAlertRuleTemplateRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ApplyAlertRuleTemplateResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ChangeResourceGroupRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ChangeResourceGroupResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CountAlertHistoriesByFieldsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CountAlertHistoriesByFieldsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CountAlertHistoriesByFieldsShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CountAlertHistoriesByTimeRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CountAlertHistoriesByTimeResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CountAlertHistoriesByTimeShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CountAlertRulesByFieldsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CountAlertRulesByFieldsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CountAlertRulesByFieldsShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CountIntegrationEventRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CountIntegrationEventResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateAddonReleaseRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateAddonReleaseResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateAggTaskGroupRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateAggTaskGroupResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateAlertActionRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateAlertActionResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateAlertEventIntegrationPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateAlertEventIntegrationPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateAlertNotifyTemplateRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateAlertNotifyTemplateResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateAlertRobotRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateAlertRobotResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateAlertRuleRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateAlertRuleResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateAlertWebhookRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateAlertWebhookResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateBizTraceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateBizTraceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateChatRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateChatResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateCloudResourceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateContactGroupRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateContactGroupResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateContactRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateContactResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateContextStoreAPIKeyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateContextStoreAPIKeyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateContextStoreRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateContextStoreResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateDataPipelineRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateDataPipelineResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateDatasetRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateDatasetResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateDeliveryTaskRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateDeliveryTaskResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateDigitalEmployeeRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateDigitalEmployeeResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateDigitalEmployeeSkillRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateDigitalEmployeeSkillResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateEntityStoreRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateEntityStoreResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateEscalationPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateEscalationPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateEvaluationTaskRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateEvaluationTaskResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateIntegrationPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateIntegrationPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateLicenseKeyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateLicenseKeyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateMaintainWindowRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateMaintainWindowResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateManagedCollectorRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateManagedCollectorResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateMemoryStoreRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateMemoryStoreResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateMissionRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateMissionResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateNotifyPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateNotifyPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateNotifyStrategyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateNotifyStrategyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateOncallScheduleRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateOncallScheduleResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreatePipelineRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreatePipelineResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreatePrometheusInstanceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreatePrometheusInstanceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreatePrometheusViewRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreatePrometheusViewResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreatePrometheusVirtualInstanceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreatePrometheusVirtualInstanceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateRcaTaskRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateRcaTaskResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateServiceObservabilityRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateServiceObservabilityResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateServiceRecordRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateServiceRecordResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateServiceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateServiceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateServiceTaskRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateServiceTaskResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateSiteMonitorRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateSiteMonitorResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateSubscriptionAndNotifyStrategyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateSubscriptionAndNotifyStrategyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateSubscriptionRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateSubscriptionResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateThreadRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateThreadResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateTicketRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateTicketResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateTransformerRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateTransformerResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateUmodelRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\CreateUmodelResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAddonReleaseRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAddonReleaseResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAggTaskGroupRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAggTaskGroupResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertActionsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertActionsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertActionsShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertEventIntegrationPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertEventIntegrationPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertNotifyTemplatesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertNotifyTemplatesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertNotifyTemplatesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertRobotsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertRobotsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertRobotsShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertRulesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertRulesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertRulesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertWebhooksRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertWebhooksResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteAlertWebhooksShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteBizTraceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteBizTraceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteCloudResourceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteContactGroupsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteContactGroupsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteContactGroupsShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteContactsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteContactsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteContactsShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteContextRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteContextResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteContextsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteContextsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteContextStoreAPIKeyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteContextStoreAPIKeyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteContextStoreRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteContextStoreResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteDataPipelineRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteDataPipelineResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteDatasetRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteDatasetResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteDeliveryTaskRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteDeliveryTaskResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteDigitalEmployeeRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteDigitalEmployeeResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteDigitalEmployeeSkillRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteDigitalEmployeeSkillResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteEntityPortraitRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteEntityPortraitResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteEntityStoreRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteEntityStoreResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteEscalationPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteEscalationPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteEvaluationTaskRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteEvaluationTaskResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteIntegrationPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteIntegrationPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteLicenseKeyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteLicenseKeyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteMaintainWindowRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteMaintainWindowResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteManagedCollectorRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteManagedCollectorResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteMemoriesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteMemoriesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteMemoryRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteMemoryResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteMemoryStoreRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteMemoryStoreResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteMissionRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteMissionResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteNotifyPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteNotifyPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteNotifyStrategyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteNotifyStrategyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteOncallSchedulesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteOncallSchedulesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteOncallSchedulesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeletePipelineRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeletePipelineResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeletePrometheusInstanceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeletePrometheusInstanceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeletePrometheusViewRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeletePrometheusViewResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeletePrometheusVirtualInstanceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeletePrometheusVirtualInstanceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteRumSymbolFilesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteRumSymbolFilesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteServiceObservabilityRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteServiceObservabilityResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteServiceRecordRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteServiceRecordResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteServiceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteServiceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteServiceTaskRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteServiceTaskResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteSiteMonitorRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteSiteMonitorResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteSubscriptionAndNotifyStrategyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteSubscriptionAndNotifyStrategyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteSubscriptionRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteSubscriptionResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteThreadRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteThreadResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteTransformerRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteTransformerResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteUmodelCommonSchemaRefRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteUmodelCommonSchemaRefResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteUmodelDataRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteUmodelDataResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteUmodelRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteUmodelResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteWorkspaceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DeleteWorkspaceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeIntranetRegionsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeIntranetRegionsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeMetricDataForAlertPreviewRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeMetricDataForAlertPreviewResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeMetricMetaListRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeMetricMetaListResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeMetricMetaListShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeNotificationTargetsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeNotificationTargetsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeProductMetaRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeProductMetaResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeRegionsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeSecurityGroupForIntranetSyntheticRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeSecurityGroupForIntranetSyntheticResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeVpcForIntranetSyntheticRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeVpcForIntranetSyntheticResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeVswitchForIntranetSyntheticRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeVswitchForIntranetSyntheticResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableAlertEventIntegrationPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableAlertEventIntegrationPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableAlertRulesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableAlertRulesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableAlertRulesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableEscalationPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableEscalationPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableMaintainWindowRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableMaintainWindowResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableNotifyPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableNotifyPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableNotifyStrategyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableNotifyStrategyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableSiteMonitorRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableSiteMonitorResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableSubscriptionAndNotifyStrategyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableSubscriptionAndNotifyStrategyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableSubscriptionRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableSubscriptionResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableTransformerRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\DisableTransformerResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableAlertEventIntegrationPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableAlertEventIntegrationPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableAlertRulesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableAlertRulesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableAlertRulesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableEscalationPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableEscalationPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableMaintainWindowRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableMaintainWindowResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableNotifyPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableNotifyPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableNotifyStrategyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableNotifyStrategyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableSiteMonitorRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableSiteMonitorResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableSubscriptionAndNotifyStrategyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableSubscriptionAndNotifyStrategyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableSubscriptionRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnableSubscriptionResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnqueueCustomEventRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnqueueCustomEventResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnsureSharedPrometheusInstanceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\EnsureSharedPrometheusInstanceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ExecuteQueryRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ExecuteQueryResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ExportAlertRulesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ExportAlertRulesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ExportAlertRulesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAddonAlertTemplatesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAddonAlertTemplatesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAddonCodeTemplateRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAddonCodeTemplateResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAddonMetricsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAddonMetricsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAddonReleaseRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAddonReleaseResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAddonRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAddonResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAddonSchemaRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAddonSchemaResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAggTaskGroupRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAggTaskGroupResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAlertActionRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAlertActionResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAlertEventIntegrationPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAlertEventIntegrationPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAlertRuleTemplateArmsCountRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAlertRuleTemplateArmsCountResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAlertRuleTemplateRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetAlertRuleTemplateResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetArtifactRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetArtifactResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetBizTraceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetBizTraceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetCloudResourceDataRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetCloudResourceDataResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetCloudResourceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetCmsServiceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetCmsServiceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetContextRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetContextResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetContextStoreRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetContextStoreResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetDataPipelineRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetDataPipelineResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetDatasetRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetDatasetResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetDeliveryTaskRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetDeliveryTaskResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetDigitalEmployeeRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetDigitalEmployeeResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetDigitalEmployeeSkillRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetDigitalEmployeeSkillResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityPortraitGraphRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityPortraitGraphResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityPortraitRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityPortraitResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityPortraitStatusRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityPortraitStatusResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityStoreDataHeaders;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityStoreDataRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityStoreDataResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityStoreRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityStoreResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEscalationPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEscalationPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEvaluationTaskRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetEvaluationTaskResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetIncidentRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetIncidentResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetIntegrationPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetIntegrationPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetIntegrationVersionForCSRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetIntegrationVersionForCSResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetLicenseKeyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetLicenseKeyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetMaintainWindowRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetMaintainWindowResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetManagedCollectorRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetManagedCollectorResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetMemoriesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetMemoriesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetMemoryHistoryRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetMemoryHistoryResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetMemoryRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetMemoryResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetMemoryStoreRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetMemoryStoreResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetMissionRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetMissionResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetNotifyPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetNotifyPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetNotifyStrategyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetNotifyStrategyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetOncallScheduleRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetOncallScheduleResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetPipelineRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetPipelineResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetPrometheusInstanceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetPrometheusInstanceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetPrometheusUserSettingRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetPrometheusUserSettingResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetPrometheusViewRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetPrometheusViewResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetRumSymbolFileParamsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetRumSymbolFileParamsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetRumSymbolFilesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetRumSymbolFilesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetRumSymbolicStackRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetRumSymbolicStackResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetServiceDictionaryRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetServiceDictionaryResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetServiceObservabilityRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetServiceObservabilityResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetServiceRecordRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetServiceRecordResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetServiceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetServiceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetServiceTaskRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetServiceTaskResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetSiteMonitorRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetSiteMonitorResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetSubscriptionAndNotifyStrategyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetSubscriptionAndNotifyStrategyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetSubscriptionRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetSubscriptionResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetThreadDataRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetThreadDataResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetThreadRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetThreadResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetUmodelCommonSchemaRefRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetUmodelCommonSchemaRefResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetUmodelDataRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetUmodelDataResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetUmodelRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetUmodelResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetWorkspaceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetWorkspaceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ImportAlertRulesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ImportAlertRulesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\InitCmsAlertResourcesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\InitCmsAlertResourcesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\InitializeSyntheticsResourcesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\InitializeSyntheticsResourcesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAddonReleasesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAddonReleasesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAddonsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAddonsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAggTaskGroupsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAggTaskGroupsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAggTaskGroupsShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAiAgentRegistrationsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAiAgentRegistrationsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertActionsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertActionsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertActionsShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertEventIntegrationPoliciesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertEventIntegrationPoliciesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertHistoriesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertHistoriesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertHistoriesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertMetricGroupsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertMetricGroupsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertMetricsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertMetricsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertNotifyTemplatesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertNotifyTemplatesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertNotifyTemplatesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertRobotsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertRobotsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertRobotsShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertRulesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertRulesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertRulesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertRuleTemplatesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertRuleTemplatesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertWebhooksRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertWebhooksResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertWebhooksShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListArtifactsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListArtifactsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAvailableRegionsForSyntheticsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAvailableRegionsForSyntheticsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListBizTracesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListBizTracesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListContactGroupsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListContactGroupsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListContactGroupsShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListContactsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListContactsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListContactsShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListContextStoreAPIKeysRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListContextStoreAPIKeysResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListContextStoresRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListContextStoresResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListCustomRawEventTopNRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListCustomRawEventTopNResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListDataPipelinesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListDataPipelinesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListDatasetsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListDatasetsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListDeliveryTasksRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListDeliveryTasksResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListDeliveryTasksShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListDigitalEmployeeSkillsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListDigitalEmployeeSkillsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListDigitalEmployeeSkillVersionsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListDigitalEmployeeSkillVersionsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListDigitalEmployeesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListDigitalEmployeesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListDigitalEmployeesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListEndpointConnectorsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListEndpointConnectorsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListEscalationPoliciesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListEscalationPoliciesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListEvaluationTasksRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListEvaluationTasksResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListEventLabelCacheKeysRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListEventLabelCacheKeysResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListEventLabelCacheValuesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListEventLabelCacheValuesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListEventMetaCacheAllKeysRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListEventMetaCacheAllKeysResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListEventMetaCacheKeysRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListEventMetaCacheKeysResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListEventMetaCacheValuesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListEventMetaCacheValuesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIncidentEventsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIncidentEventsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIncidentsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIncidentsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIncidentTimelinesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIncidentTimelinesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPoliciesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPoliciesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPoliciesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyAddonsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyAddonsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyCollectorJobTargetsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyCollectorJobTargetsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyCollectorJobTargetsShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyCollectorsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyCollectorsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyCustomScrapeJobRulesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyCustomScrapeJobRulesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyDashboardsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyDashboardsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyPodMonitorsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyPodMonitorsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyResourcesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyResourcesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyResourcesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyServiceMonitorsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyServiceMonitorsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyStorageRequirementsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyStorageRequirementsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListLicenseKeysRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListLicenseKeysResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListMaintainWindowsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListMaintainWindowsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListManagedCollectorRuntimeVersionsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListManagedCollectorRuntimeVersionsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListManagedCollectorsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListManagedCollectorsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListMemoryStoresRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListMemoryStoresResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListMissionsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListMissionsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListNotifyPoliciesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListNotifyPoliciesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListNotifyStrategiesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListNotifyStrategiesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListOncallContactsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListOncallContactsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListOncallSchedulesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListOncallSchedulesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListOncallSchedulesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPipelinesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPipelinesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusClustersRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusClustersResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusClustersShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusDashboardsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusDashboardsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusInstancesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusInstancesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusInstancesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusMetricsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusMetricsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusViewsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusViewsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusViewsShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusVirtualInstancesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListPrometheusVirtualInstancesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListRcaTasksRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListRcaTasksResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListServiceRecordsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListServiceRecordsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListServicesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListServicesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListServicesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListServiceTaskRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListServiceTaskResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListSiteMonitorsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListSiteMonitorsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListSiteMonitorsShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListSubscriptionAndNotifyStrategiesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListSubscriptionAndNotifyStrategiesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListSubscriptionsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListSubscriptionsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListTagKeysRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListTagKeysResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListTagResourcesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListTagValuesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListTagValuesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListTasksRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListTasksResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListThreadsRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListThreadsResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListThreadsShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListTransformersRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListTransformersResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListUserNotifyHistoriesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListUserNotifyHistoriesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListWorkspaceAddonReleasesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListWorkspaceAddonReleasesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListWorkspaceAddonReleasesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListWorkspacesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListWorkspacesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListWorkspacesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ManageAlertRulesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ManageAlertRulesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ManageAlertRulesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\MockSystemEventRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\MockSystemEventResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\OpenCmsServiceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\OpenCmsServiceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\PatchAlertRuleRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\PatchAlertRuleResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\PreviewDataPipelineRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\PreviewDataPipelineResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\PreviewNotifyTemplateRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\PreviewNotifyTemplateResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ProxyApiForMemberAccountRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ProxyApiForMemberAccountResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\PutIncidentCommandRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\PutIncidentCommandResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\PutWorkspaceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\PutWorkspaceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\QueryAlertRulesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\QueryAlertRulesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\QueryAlertRulesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\QueryEntityPortraitRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\QueryEntityPortraitResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ReflectEntityPortraitRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ReflectEntityPortraitResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\RenderAlertMetricRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\RenderAlertMetricResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\RenderAlertMetricShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ResendVerifyActivateRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ResendVerifyActivateResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ResolveIncidentRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ResolveIncidentResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\SearchContextRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\SearchContextResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\SearchMemoriesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\SearchMemoriesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\SendItsmVerifyCodeRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\SendItsmVerifyCodeResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\SyncAlertRulesByGroupRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\SyncAlertRulesByGroupResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\SyncNotifyTargetFromV1ManuallyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\SyncNotifyTargetFromV1ManuallyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\SyncNotifyTargetFromV1Request;
use AlibabaCloud\SDK\Cms\V20240330\Models\SyncNotifyTargetFromV1Response;
use AlibabaCloud\SDK\Cms\V20240330\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UnapplyAlertRuleTemplateRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UnapplyAlertRuleTemplateResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UntagResourcesShrinkRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAddonReleaseRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAddonReleaseResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAggTaskGroupRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAggTaskGroupResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAggTaskGroupStatusRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAggTaskGroupStatusResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertActionRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertActionResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertEventIntegrationPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertEventIntegrationPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertEventIntegrationPolicyTokenRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertEventIntegrationPolicyTokenResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertNotifyTemplateRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertNotifyTemplateResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertRobotRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertRobotResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertRuleRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertRuleResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertRuleTemplateArmsSyncRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertRuleTemplateArmsSyncResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertWebhookRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateAlertWebhookResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateBizTraceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateBizTraceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateContactGroupRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateContactGroupResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateContactRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateContactResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateContextRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateContextResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateContextStoreRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateContextStoreResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateDataPipelineRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateDataPipelineResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateDatasetRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateDatasetResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateDeliveryTaskRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateDeliveryTaskResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateDigitalEmployeeRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateDigitalEmployeeResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateDigitalEmployeeSkillRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateDigitalEmployeeSkillResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateEscalationPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateEscalationPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateEvaluationTaskRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateEvaluationTaskResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateIntegrationPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateIntegrationPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateMaintainWindowRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateMaintainWindowResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateManagedCollectorRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateManagedCollectorResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateMemoryRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateMemoryResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateMemoryStoreRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateMemoryStoreResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateMissionRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateMissionResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateNotifyPolicyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateNotifyPolicyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateNotifyStrategyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateNotifyStrategyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateOncallScheduleRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateOncallScheduleResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdatePipelineRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdatePipelineResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdatePrometheusInstanceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdatePrometheusInstanceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdatePrometheusUserSettingRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdatePrometheusUserSettingResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdatePrometheusViewRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdatePrometheusViewResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateServiceRecordRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateServiceRecordResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateServiceRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateServiceResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateSiteMonitorRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateSiteMonitorResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateSubscriptionAndNotifyStrategyRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateSubscriptionAndNotifyStrategyResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateSubscriptionRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateSubscriptionResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateThreadRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateThreadResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateTransformerRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateTransformerResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateTransformerSortIdRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateTransformerSortIdResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateUmodelRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpdateUmodelResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpsertUmodelCommonSchemaRefRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpsertUmodelCommonSchemaRefResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpsertUmodelDataRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\UpsertUmodelDataResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\VerifyItsmOperatorRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\VerifyItsmOperatorResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\ViewOncallScheduleRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\ViewOncallScheduleResponse;
use AlibabaCloud\SDK\Cms\V20240330\Models\WriteEntityPortraitRequest;
use AlibabaCloud\SDK\Cms\V20240330\Models\WriteEntityPortraitResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Cms extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Cms';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'cn-beijing' => 'metrics.cn-beijing.aliyuncs.com',
            'cn-zhengzhou-jva' => 'metrics.cn-zhengzhou-jva.aliyuncs.com',
            'cn-heyuan' => 'metrics.cn-heyuan.aliyuncs.com',
            'cn-zhangjiakou' => 'metrics.cn-zhangjiakou.aliyuncs.com',
            'ap-northeast-2' => 'metrics.ap-northeast-2.aliyuncs.com',
            'ap-northeast-1' => 'metrics.ap-northeast-1.aliyuncs.com',
            'ap-southeast-1' => 'metrics.ap-southeast-1.aliyuncs.com',
            'ap-southeast-2' => 'metrics.ap-southeast-2.aliyuncs.com',
            'ap-southeast-3' => 'metrics.ap-southeast-3.aliyuncs.com',
            'ap-southeast-5' => 'metrics.ap-southeast-5.aliyuncs.com',
            'ap-southeast-6' => 'metrics.ap-southeast-6.aliyuncs.com',
            'ap-southeast-7' => 'metrics.ap-southeast-7.aliyuncs.com',
            'ap-southeast-8' => 'metrics.ap-southeast-8.aliyuncs.com',
            'cn-zhongwei' => 'metrics.cn-zhongwei.aliyuncs.com',
            'cn-wulanchabu' => 'metrics.cn-wulanchabu.aliyuncs.com',
            'cn-qingdao' => 'metrics.cn-qingdao.aliyuncs.com',
            'cn-wuhan-lr' => 'metrics.cn-wuhan-lr.aliyuncs.com',
            'cn-shanghai' => 'metrics.cn-shanghai.aliyuncs.com',
            'cn-hongkong' => 'metrics.cn-hongkong.aliyuncs.com',
            'cn-shenzhen' => 'metrics.cn-shenzhen.aliyuncs.com',
            'cn-nanjing' => 'metrics.cn-nanjing.aliyuncs.com',
            'cn-fuzhou' => 'metrics.cn-fuzhou.aliyuncs.com',
            'cn-chengdu' => 'metrics.cn-chengdu.aliyuncs.com',
            'cn-guangzhou' => 'metrics.cn-guangzhou.aliyuncs.com',
            'cn-huhehaote' => 'metrics.cn-huhehaote.aliyuncs.com',
            'cn-hangzhou' => 'metrics.cn-hangzhou.aliyuncs.com',
            'us-southeast-1' => 'metrics.us-southeast-1.aliyuncs.com',
            'eu-west-1' => 'metrics.eu-west-1.aliyuncs.com',
            'eu-west-2' => 'metrics.eu-west-2.aliyuncs.com',
            'eu-west-3' => 'metrics.eu-west-3.aliyuncs.com',
            'eu-central-1' => 'metrics.eu-central-1.aliyuncs.com',
            'us-east-1' => 'metrics.us-east-1.aliyuncs.com',
            'sa-east-1' => 'metrics.sa-east-1.aliyuncs.com',
            'us-west-1' => 'metrics.us-west-1.aliyuncs.com',
            'na-south-1' => 'metrics.na-south-1.aliyuncs.com',
            'me-east-1' => 'metrics.me-east-1.aliyuncs.com',
            'ap-south-1' => 'metrics.ap-south-1.aliyuncs.com',
            'me-central-1' => 'metrics.me-central-1.aliyuncs.com',
            'cn-hangzhou-finance' => 'metrics.cn-hangzhou-finance.aliyuncs.com',
            'cn-shenzhen-finance-1' => 'metrics.cn-shenzhen-finance-1.aliyuncs.com',
            'cn-beijing-finance-1' => 'metrics.cn-beijing-finance-1.aliyuncs.com',
            'cn-shanghai-finance-1' => 'metrics.cn-shanghai-finance-1.aliyuncs.com',
            'cn-wulanchabu-gic-1' => 'metrics.cn-wulanchabu-gic-1.aliyuncs.com',
            'cn-heyuan-acdr-1' => 'metrics.cn-heyuan-acdr-1.aliyuncs.com',
            'cn-north-2-gov-1' => 'metrics.cn-north-2-gov-1.aliyuncs.com',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('cms', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * Activates the contact channel.
     *
     * @param request - ActiveContactChannelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ActiveContactChannelResponse
     *
     * @param ActiveContactChannelRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ActiveContactChannelResponse
     */
    public function activeContactChannelWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->code) {
            @$query['code'] = $request->code;
        }

        if (null !== $request->site) {
            @$query['site'] = $request->site;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ActiveContactChannel',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/contacts/action/activate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ActiveContactChannelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Activates the contact channel.
     *
     * @param request - ActiveContactChannelRequest
     *
     * @returns ActiveContactChannelResponse
     *
     * @param ActiveContactChannelRequest $request
     *
     * @return ActiveContactChannelResponse
     */
    public function activeContactChannel($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->activeContactChannelWithOptions($request, $headers, $runtime);
    }

    /**
     * Writes context.
     *
     * @param request - AddContextsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddContextsResponse
     *
     * @param string             $workspace
     * @param string             $contextStoreName
     * @param AddContextsRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return AddContextsResponse
     */
    public function addContextsWithOptions($workspace, $contextStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->contextType) {
            @$body['contextType'] = $request->contextType;
        }

        if (null !== $request->items) {
            @$body['items'] = $request->items;
        }

        if (null !== $request->memoryType) {
            @$body['memoryType'] = $request->memoryType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddContexts',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '/context',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return AddContextsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Writes context.
     *
     * @param request - AddContextsRequest
     *
     * @returns AddContextsResponse
     *
     * @param string             $workspace
     * @param string             $contextStoreName
     * @param AddContextsRequest $request
     *
     * @return AddContextsResponse
     */
    public function addContexts($workspace, $contextStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->addContextsWithOptions($workspace, $contextStoreName, $request, $headers, $runtime);
    }

    /**
     * Adds new facts, messages, or metadata to the memory store of a user. The Add Memory endpoint accepts raw text or conversation turns and initiates an asynchronous commit for them so that the memory is ready for subsequent operations such as search, retrieve, and graph queries.
     *
     * @param request - AddMemoriesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddMemoriesResponse
     *
     * @param string             $workspace
     * @param string             $memoryStoreName
     * @param AddMemoriesRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return AddMemoriesResponse
     */
    public function addMemoriesWithOptions($workspace, $memoryStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentId) {
            @$body['agentId'] = $request->agentId;
        }

        if (null !== $request->appId) {
            @$body['appId'] = $request->appId;
        }

        if (null !== $request->asyncMode) {
            @$body['asyncMode'] = $request->asyncMode;
        }

        if (null !== $request->customInstructions) {
            @$body['customInstructions'] = $request->customInstructions;
        }

        if (null !== $request->infer) {
            @$body['infer'] = $request->infer;
        }

        if (null !== $request->messages) {
            @$body['messages'] = $request->messages;
        }

        if (null !== $request->metadata) {
            @$body['metadata'] = $request->metadata;
        }

        if (null !== $request->runId) {
            @$body['runId'] = $request->runId;
        }

        if (null !== $request->timestamp) {
            @$body['timestamp'] = $request->timestamp;
        }

        if (null !== $request->userId) {
            @$body['userId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddMemories',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/memorystore/' . Url::percentEncode($memoryStoreName) . '/memory',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return AddMemoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds new facts, messages, or metadata to the memory store of a user. The Add Memory endpoint accepts raw text or conversation turns and initiates an asynchronous commit for them so that the memory is ready for subsequent operations such as search, retrieve, and graph queries.
     *
     * @param request - AddMemoriesRequest
     *
     * @returns AddMemoriesResponse
     *
     * @param string             $workspace
     * @param string             $memoryStoreName
     * @param AddMemoriesRequest $request
     *
     * @return AddMemoriesResponse
     */
    public function addMemories($workspace, $memoryStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->addMemoriesWithOptions($workspace, $memoryStoreName, $request, $headers, $runtime);
    }

    /**
     * Applies a Runbook alert rule template to a specified workspace, and creates or updates alert rules based on the matching results.
     *
     * @param request - ApplyAlertRuleTemplateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApplyAlertRuleTemplateResponse
     *
     * @param ApplyAlertRuleTemplateRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ApplyAlertRuleTemplateResponse
     */
    public function applyAlertRuleTemplateWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->async) {
            @$query['async'] = $request->async;
        }

        if (null !== $request->bizType) {
            @$query['bizType'] = $request->bizType;
        }

        if (null !== $request->lang) {
            @$query['lang'] = $request->lang;
        }

        if (null !== $request->sourceType) {
            @$query['sourceType'] = $request->sourceType;
        }

        if (null !== $request->uuid) {
            @$query['uuid'] = $request->uuid;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $body = [];
        if (null !== $request->body) {
            @$body['body'] = $request->body;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ApplyAlertRuleTemplate',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertRuleTemplate/applyAlertRuleTemplate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ApplyAlertRuleTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Applies a Runbook alert rule template to a specified workspace, and creates or updates alert rules based on the matching results.
     *
     * @param request - ApplyAlertRuleTemplateRequest
     *
     * @returns ApplyAlertRuleTemplateResponse
     *
     * @param ApplyAlertRuleTemplateRequest $request
     *
     * @return ApplyAlertRuleTemplateResponse
     */
    public function applyAlertRuleTemplate($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->applyAlertRuleTemplateWithOptions($request, $headers, $runtime);
    }

    /**
     * Modifies the resource group of a resource.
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
        $body = [];
        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceId) {
            @$body['resourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$body['resourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ChangeResourceGroup',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/resourcegroup',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ChangeResourceGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the resource group of a resource.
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
     * Counts the number of alert history records grouped by specified field values.
     *
     * @param tmpReq - CountAlertHistoriesByFieldsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CountAlertHistoriesByFieldsResponse
     *
     * @param CountAlertHistoriesByFieldsRequest $tmpReq
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return CountAlertHistoriesByFieldsResponse
     */
    public function countAlertHistoriesByFieldsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new CountAlertHistoriesByFieldsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->fieldList) {
            $request->fieldListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->fieldList, 'fieldList', 'json');
        }

        if (null !== $tmpReq->labelFilter) {
            $request->labelFilterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labelFilter, 'labelFilter', 'json');
        }

        if (null !== $tmpReq->notificationFilter) {
            $request->notificationFilterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->notificationFilter, 'notificationFilter', 'json');
        }

        $query = [];
        if (null !== $request->alertRuleId) {
            @$query['alertRuleId'] = $request->alertRuleId;
        }

        if (null !== $request->bizSource) {
            @$query['bizSource'] = $request->bizSource;
        }

        if (null !== $request->displayNameKeyWord) {
            @$query['displayNameKeyWord'] = $request->displayNameKeyWord;
        }

        if (null !== $request->fieldListShrink) {
            @$query['fieldList'] = $request->fieldListShrink;
        }

        if (null !== $request->instanceKey) {
            @$query['instanceKey'] = $request->instanceKey;
        }

        if (null !== $request->labelFilterShrink) {
            @$query['labelFilter'] = $request->labelFilterShrink;
        }

        if (null !== $request->latestLevel) {
            @$query['latestLevel'] = $request->latestLevel;
        }

        if (null !== $request->maxLevel) {
            @$query['maxLevel'] = $request->maxLevel;
        }

        if (null !== $request->notificationFilterShrink) {
            @$query['notificationFilter'] = $request->notificationFilterShrink;
        }

        if (null !== $request->observeResourceGlobalScope) {
            @$query['observeResourceGlobalScope'] = $request->observeResourceGlobalScope;
        }

        if (null !== $request->observeResourceInstanceId) {
            @$query['observeResourceInstanceId'] = $request->observeResourceInstanceId;
        }

        if (null !== $request->observeResourceType) {
            @$query['observeResourceType'] = $request->observeResourceType;
        }

        if (null !== $request->startTimeFrom) {
            @$query['startTimeFrom'] = $request->startTimeFrom;
        }

        if (null !== $request->startTimeTo) {
            @$query['startTimeTo'] = $request->startTimeTo;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CountAlertHistoriesByFields',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertHistories/countByFields',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CountAlertHistoriesByFieldsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Counts the number of alert history records grouped by specified field values.
     *
     * @param request - CountAlertHistoriesByFieldsRequest
     *
     * @returns CountAlertHistoriesByFieldsResponse
     *
     * @param CountAlertHistoriesByFieldsRequest $request
     *
     * @return CountAlertHistoriesByFieldsResponse
     */
    public function countAlertHistoriesByFields($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->countAlertHistoriesByFieldsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the count distribution of historical alert events based on a specified time range and conditions.
     *
     * @param tmpReq - CountAlertHistoriesByTimeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CountAlertHistoriesByTimeResponse
     *
     * @param CountAlertHistoriesByTimeRequest $tmpReq
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return CountAlertHistoriesByTimeResponse
     */
    public function countAlertHistoriesByTimeWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new CountAlertHistoriesByTimeShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->labelFilter) {
            $request->labelFilterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labelFilter, 'labelFilter', 'json');
        }

        if (null !== $tmpReq->notificationFilter) {
            $request->notificationFilterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->notificationFilter, 'notificationFilter', 'json');
        }

        $query = [];
        if (null !== $request->alertRuleId) {
            @$query['alertRuleId'] = $request->alertRuleId;
        }

        if (null !== $request->bizSource) {
            @$query['bizSource'] = $request->bizSource;
        }

        if (null !== $request->displayNameKeyWord) {
            @$query['displayNameKeyWord'] = $request->displayNameKeyWord;
        }

        if (null !== $request->instanceKey) {
            @$query['instanceKey'] = $request->instanceKey;
        }

        if (null !== $request->interval) {
            @$query['interval'] = $request->interval;
        }

        if (null !== $request->labelFilterShrink) {
            @$query['labelFilter'] = $request->labelFilterShrink;
        }

        if (null !== $request->latestLevel) {
            @$query['latestLevel'] = $request->latestLevel;
        }

        if (null !== $request->maxLevel) {
            @$query['maxLevel'] = $request->maxLevel;
        }

        if (null !== $request->notificationFilterShrink) {
            @$query['notificationFilter'] = $request->notificationFilterShrink;
        }

        if (null !== $request->observeResourceGlobalScope) {
            @$query['observeResourceGlobalScope'] = $request->observeResourceGlobalScope;
        }

        if (null !== $request->observeResourceInstanceId) {
            @$query['observeResourceInstanceId'] = $request->observeResourceInstanceId;
        }

        if (null !== $request->observeResourceType) {
            @$query['observeResourceType'] = $request->observeResourceType;
        }

        if (null !== $request->startTimeFrom) {
            @$query['startTimeFrom'] = $request->startTimeFrom;
        }

        if (null !== $request->startTimeTo) {
            @$query['startTimeTo'] = $request->startTimeTo;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->subGroupByField) {
            @$query['subGroupByField'] = $request->subGroupByField;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CountAlertHistoriesByTime',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertHistories/countByTime',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CountAlertHistoriesByTimeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the count distribution of historical alert events based on a specified time range and conditions.
     *
     * @param request - CountAlertHistoriesByTimeRequest
     *
     * @returns CountAlertHistoriesByTimeResponse
     *
     * @param CountAlertHistoriesByTimeRequest $request
     *
     * @return CountAlertHistoriesByTimeResponse
     */
    public function countAlertHistoriesByTime($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->countAlertHistoriesByTimeWithOptions($request, $headers, $runtime);
    }

    /**
     * Groups and aggregates alert rules based on specified conditions.
     *
     * @param tmpReq - CountAlertRulesByFieldsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CountAlertRulesByFieldsResponse
     *
     * @param CountAlertRulesByFieldsRequest $tmpReq
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return CountAlertRulesByFieldsResponse
     */
    public function countAlertRulesByFieldsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new CountAlertRulesByFieldsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->fieldList) {
            $request->fieldListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->fieldList, 'fieldList', 'json');
        }

        if (null !== $tmpReq->labelFilter) {
            $request->labelFilterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labelFilter, 'labelFilter', 'json');
        }

        if (null !== $tmpReq->notificationFilter) {
            $request->notificationFilterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->notificationFilter, 'notificationFilter', 'json');
        }

        $query = [];
        if (null !== $request->bizSource) {
            @$query['bizSource'] = $request->bizSource;
        }

        if (null !== $request->datasourceType) {
            @$query['datasourceType'] = $request->datasourceType;
        }

        if (null !== $request->displayNameKeyWord) {
            @$query['displayNameKeyWord'] = $request->displayNameKeyWord;
        }

        if (null !== $request->enabled) {
            @$query['enabled'] = $request->enabled;
        }

        if (null !== $request->fieldListShrink) {
            @$query['fieldList'] = $request->fieldListShrink;
        }

        if (null !== $request->labelFilterShrink) {
            @$query['labelFilter'] = $request->labelFilterShrink;
        }

        if (null !== $request->notificationFilterShrink) {
            @$query['notificationFilter'] = $request->notificationFilterShrink;
        }

        if (null !== $request->observeResourceGlobalScope) {
            @$query['observeResourceGlobalScope'] = $request->observeResourceGlobalScope;
        }

        if (null !== $request->observeResourceInstanceId) {
            @$query['observeResourceInstanceId'] = $request->observeResourceInstanceId;
        }

        if (null !== $request->observeResourceType) {
            @$query['observeResourceType'] = $request->observeResourceType;
        }

        if (null !== $request->severityLevels) {
            @$query['severityLevels'] = $request->severityLevels;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CountAlertRulesByFields',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertRules/countByFields',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CountAlertRulesByFieldsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Groups and aggregates alert rules based on specified conditions.
     *
     * @param request - CountAlertRulesByFieldsRequest
     *
     * @returns CountAlertRulesByFieldsResponse
     *
     * @param CountAlertRulesByFieldsRequest $request
     *
     * @return CountAlertRulesByFieldsResponse
     */
    public function countAlertRulesByFields($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->countAlertRulesByFieldsWithOptions($request, $headers, $runtime);
    }

    /**
     * Counts the number of integration access events for a specified integration access policy in a workspace over the last 24 hours.
     *
     * @param request - CountIntegrationEventRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CountIntegrationEventResponse
     *
     * @param string                       $alertEventIntegrationPolicyId
     * @param CountIntegrationEventRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return CountIntegrationEventResponse
     */
    public function countIntegrationEventWithOptions($alertEventIntegrationPolicyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CountIntegrationEvent',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertEventIntegrationPolicies/' . Url::percentEncode($alertEventIntegrationPolicyId) . '/count',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CountIntegrationEventResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Counts the number of integration access events for a specified integration access policy in a workspace over the last 24 hours.
     *
     * @param request - CountIntegrationEventRequest
     *
     * @returns CountIntegrationEventResponse
     *
     * @param string                       $alertEventIntegrationPolicyId
     * @param CountIntegrationEventRequest $request
     *
     * @return CountIntegrationEventResponse
     */
    public function countIntegrationEvent($alertEventIntegrationPolicyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->countIntegrationEventWithOptions($alertEventIntegrationPolicyId, $request, $headers, $runtime);
    }

    /**
     * Installs an integration component to perform an integration.
     *
     * @remarks
     * Creates a site monitoring task.
     *
     * @param request - CreateAddonReleaseRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAddonReleaseResponse
     *
     * @param string                    $policyId
     * @param CreateAddonReleaseRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateAddonReleaseResponse
     */
    public function createAddonReleaseWithOptions($policyId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->addonName) {
            @$body['addonName'] = $request->addonName;
        }

        if (null !== $request->aliyunLang) {
            @$body['aliyunLang'] = $request->aliyunLang;
        }

        if (null !== $request->apiVersion) {
            @$body['apiVersion'] = $request->apiVersion;
        }

        if (null !== $request->dryRun) {
            @$body['dryRun'] = $request->dryRun;
        }

        if (null !== $request->entityRules) {
            @$body['entityRules'] = $request->entityRules;
        }

        if (null !== $request->envType) {
            @$body['envType'] = $request->envType;
        }

        if (null !== $request->parentAddonReleaseId) {
            @$body['parentAddonReleaseId'] = $request->parentAddonReleaseId;
        }

        if (null !== $request->releaseName) {
            @$body['releaseName'] = $request->releaseName;
        }

        if (null !== $request->values) {
            @$body['values'] = $request->values;
        }

        if (null !== $request->version) {
            @$body['version'] = $request->version;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAddonRelease',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies/' . Url::percentEncode($policyId) . '/addon-releases',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateAddonReleaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Installs an integration component to perform an integration.
     *
     * @remarks
     * Creates a site monitoring task.
     *
     * @param request - CreateAddonReleaseRequest
     *
     * @returns CreateAddonReleaseResponse
     *
     * @param string                    $policyId
     * @param CreateAddonReleaseRequest $request
     *
     * @return CreateAddonReleaseResponse
     */
    public function createAddonRelease($policyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAddonReleaseWithOptions($policyId, $request, $headers, $runtime);
    }

    /**
     * Creates an aggregation task group.
     *
     * @param request - CreateAggTaskGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAggTaskGroupResponse
     *
     * @param string                    $instanceId
     * @param CreateAggTaskGroupRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateAggTaskGroupResponse
     */
    public function createAggTaskGroupWithOptions($instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->overrideIfExists) {
            @$query['overrideIfExists'] = $request->overrideIfExists;
        }

        $body = [];
        if (null !== $request->aggTaskGroupConfig) {
            @$body['aggTaskGroupConfig'] = $request->aggTaskGroupConfig;
        }

        if (null !== $request->aggTaskGroupConfigType) {
            @$body['aggTaskGroupConfigType'] = $request->aggTaskGroupConfigType;
        }

        if (null !== $request->aggTaskGroupName) {
            @$body['aggTaskGroupName'] = $request->aggTaskGroupName;
        }

        if (null !== $request->cronExpr) {
            @$body['cronExpr'] = $request->cronExpr;
        }

        if (null !== $request->delay) {
            @$body['delay'] = $request->delay;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->fromTime) {
            @$body['fromTime'] = $request->fromTime;
        }

        if (null !== $request->maxRetries) {
            @$body['maxRetries'] = $request->maxRetries;
        }

        if (null !== $request->maxRunTimeInSeconds) {
            @$body['maxRunTimeInSeconds'] = $request->maxRunTimeInSeconds;
        }

        if (null !== $request->precheckString) {
            @$body['precheckString'] = $request->precheckString;
        }

        if (null !== $request->scheduleMode) {
            @$body['scheduleMode'] = $request->scheduleMode;
        }

        if (null !== $request->scheduleTimeExpr) {
            @$body['scheduleTimeExpr'] = $request->scheduleTimeExpr;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        if (null !== $request->tags) {
            @$body['tags'] = $request->tags;
        }

        if (null !== $request->targetPrometheusId) {
            @$body['targetPrometheusId'] = $request->targetPrometheusId;
        }

        if (null !== $request->toTime) {
            @$body['toTime'] = $request->toTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAggTaskGroup',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-instances/' . Url::percentEncode($instanceId) . '/agg-task-groups',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateAggTaskGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an aggregation task group.
     *
     * @param request - CreateAggTaskGroupRequest
     *
     * @returns CreateAggTaskGroupResponse
     *
     * @param string                    $instanceId
     * @param CreateAggTaskGroupRequest $request
     *
     * @return CreateAggTaskGroupResponse
     */
    public function createAggTaskGroup($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAggTaskGroupWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Creates an alert action integration.
     *
     * @param request - CreateAlertActionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAlertActionResponse
     *
     * @param CreateAlertActionRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateAlertActionResponse
     */
    public function createAlertActionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->alertActionId) {
            @$body['alertActionId'] = $request->alertActionId;
        }

        if (null !== $request->alertActionName) {
            @$body['alertActionName'] = $request->alertActionName;
        }

        if (null !== $request->ebParam) {
            @$body['ebParam'] = $request->ebParam;
        }

        if (null !== $request->essParam) {
            @$body['essParam'] = $request->essParam;
        }

        if (null !== $request->fc3Param) {
            @$body['fc3Param'] = $request->fc3Param;
        }

        if (null !== $request->fcParam) {
            @$body['fcParam'] = $request->fcParam;
        }

        if (null !== $request->mnsParam) {
            @$body['mnsParam'] = $request->mnsParam;
        }

        if (null !== $request->pagerDutyParam) {
            @$body['pagerDutyParam'] = $request->pagerDutyParam;
        }

        if (null !== $request->slsParam) {
            @$body['slsParam'] = $request->slsParam;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        if (null !== $request->webhookParam) {
            @$body['webhookParam'] = $request->webhookParam;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAlertAction',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertAction',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateAlertActionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an alert action integration.
     *
     * @param request - CreateAlertActionRequest
     *
     * @returns CreateAlertActionResponse
     *
     * @param CreateAlertActionRequest $request
     *
     * @return CreateAlertActionResponse
     */
    public function createAlertAction($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAlertActionWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an integration.
     *
     * @remarks
     * This operation creates an event integration.
     *
     * @param request - CreateAlertEventIntegrationPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAlertEventIntegrationPolicyResponse
     *
     * @param CreateAlertEventIntegrationPolicyRequest $request
     * @param string[]                                 $headers
     * @param RuntimeOptions                           $runtime
     *
     * @return CreateAlertEventIntegrationPolicyResponse
     */
    public function createAlertEventIntegrationPolicyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateAlertEventIntegrationPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertEventIntegrationPolicies',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateAlertEventIntegrationPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an integration.
     *
     * @remarks
     * This operation creates an event integration.
     *
     * @param request - CreateAlertEventIntegrationPolicyRequest
     *
     * @returns CreateAlertEventIntegrationPolicyResponse
     *
     * @param CreateAlertEventIntegrationPolicyRequest $request
     *
     * @return CreateAlertEventIntegrationPolicyResponse
     */
    public function createAlertEventIntegrationPolicy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAlertEventIntegrationPolicyWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a notification template.
     *
     * @param request - CreateAlertNotifyTemplateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAlertNotifyTemplateResponse
     *
     * @param CreateAlertNotifyTemplateRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateAlertNotifyTemplateResponse
     */
    public function createAlertNotifyTemplateWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->alertNotifyTemplateId) {
            @$body['alertNotifyTemplateId'] = $request->alertNotifyTemplateId;
        }

        if (null !== $request->alertNotifyTemplateName) {
            @$body['alertNotifyTemplateName'] = $request->alertNotifyTemplateName;
        }

        if (null !== $request->programLang) {
            @$body['programLang'] = $request->programLang;
        }

        if (null !== $request->templates) {
            @$body['templates'] = $request->templates;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAlertNotifyTemplate',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertNotifyTemplate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateAlertNotifyTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a notification template.
     *
     * @param request - CreateAlertNotifyTemplateRequest
     *
     * @returns CreateAlertNotifyTemplateResponse
     *
     * @param CreateAlertNotifyTemplateRequest $request
     *
     * @return CreateAlertNotifyTemplateResponse
     */
    public function createAlertNotifyTemplate($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAlertNotifyTemplateWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an alert chatbot.
     *
     * @param request - CreateAlertRobotRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAlertRobotResponse
     *
     * @param CreateAlertRobotRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CreateAlertRobotResponse
     */
    public function createAlertRobotWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->digitalEmployeeName) {
            @$body['digitalEmployeeName'] = $request->digitalEmployeeName;
        }

        if (null !== $request->lang) {
            @$body['lang'] = $request->lang;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->robotId) {
            @$body['robotId'] = $request->robotId;
        }

        if (null !== $request->robotSignKey) {
            @$body['robotSignKey'] = $request->robotSignKey;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        if (null !== $request->url) {
            @$body['url'] = $request->url;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAlertRobot',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/robot',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateAlertRobotResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an alert chatbot.
     *
     * @param request - CreateAlertRobotRequest
     *
     * @returns CreateAlertRobotResponse
     *
     * @param CreateAlertRobotRequest $request
     *
     * @return CreateAlertRobotResponse
     */
    public function createAlertRobot($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAlertRobotWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an alert rule for CloudMonitor 2.0.
     *
     * @param request - CreateAlertRuleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAlertRuleResponse
     *
     * @param CreateAlertRuleRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return CreateAlertRuleResponse
     */
    public function createAlertRuleWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->observeResourceInstanceId) {
            @$query['observeResourceInstanceId'] = $request->observeResourceInstanceId;
        }

        if (null !== $request->observeResourceType) {
            @$query['observeResourceType'] = $request->observeResourceType;
        }

        if (null !== $request->partitionKey) {
            @$query['partitionKey'] = $request->partitionKey;
        }

        $body = [];
        if (null !== $request->annotations) {
            @$body['annotations'] = $request->annotations;
        }

        if (null !== $request->bizSource) {
            @$body['bizSource'] = $request->bizSource;
        }

        if (null !== $request->condition) {
            @$body['condition'] = $request->condition;
        }

        if (null !== $request->datasource) {
            @$body['datasource'] = $request->datasource;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->enabled) {
            @$body['enabled'] = $request->enabled;
        }

        if (null !== $request->interval) {
            @$body['interval'] = $request->interval;
        }

        if (null !== $request->labels) {
            @$body['labels'] = $request->labels;
        }

        if (null !== $request->level) {
            @$body['level'] = $request->level;
        }

        if (null !== $request->message) {
            @$body['message'] = $request->message;
        }

        if (null !== $request->query) {
            @$body['query'] = $request->query;
        }

        if (null !== $request->send) {
            @$body['send'] = $request->send;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAlertRule',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertRules',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateAlertRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an alert rule for CloudMonitor 2.0.
     *
     * @param request - CreateAlertRuleRequest
     *
     * @returns CreateAlertRuleResponse
     *
     * @param CreateAlertRuleRequest $request
     *
     * @return CreateAlertRuleResponse
     */
    public function createAlertRule($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAlertRuleWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a webhook.
     *
     * @remarks
     * Creates a webhook notification recipient.
     *
     * @param request - CreateAlertWebhookRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAlertWebhookResponse
     *
     * @param CreateAlertWebhookRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateAlertWebhookResponse
     */
    public function createAlertWebhookWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->contentType) {
            @$body['contentType'] = $request->contentType;
        }

        if (null !== $request->headers) {
            @$body['headers'] = $request->headers;
        }

        if (null !== $request->lang) {
            @$body['lang'] = $request->lang;
        }

        if (null !== $request->method) {
            @$body['method'] = $request->method;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->url) {
            @$body['url'] = $request->url;
        }

        if (null !== $request->webhookId) {
            @$body['webhookId'] = $request->webhookId;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAlertWebhook',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/webhook',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateAlertWebhookResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a webhook.
     *
     * @remarks
     * Creates a webhook notification recipient.
     *
     * @param request - CreateAlertWebhookRequest
     *
     * @returns CreateAlertWebhookResponse
     *
     * @param CreateAlertWebhookRequest $request
     *
     * @return CreateAlertWebhookResponse
     */
    public function createAlertWebhook($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAlertWebhookWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a business link.
     *
     * @param request - CreateBizTraceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateBizTraceResponse
     *
     * @param CreateBizTraceRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return CreateBizTraceResponse
     */
    public function createBizTraceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->advancedConfig) {
            @$body['advancedConfig'] = $request->advancedConfig;
        }

        if (null !== $request->bizTraceCode) {
            @$body['bizTraceCode'] = $request->bizTraceCode;
        }

        if (null !== $request->bizTraceName) {
            @$body['bizTraceName'] = $request->bizTraceName;
        }

        if (null !== $request->ruleConfig) {
            @$body['ruleConfig'] = $request->ruleConfig;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateBizTrace',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/bizTrace',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateBizTraceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a business link.
     *
     * @param request - CreateBizTraceRequest
     *
     * @returns CreateBizTraceResponse
     *
     * @param CreateBizTraceRequest $request
     *
     * @return CreateBizTraceResponse
     */
    public function createBizTrace($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createBizTraceWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a conversation.
     *
     * @remarks
     * Initiates a conversation.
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
            'version' => '2024-03-30',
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
     * Creates a conversation.
     *
     * @remarks
     * Initiates a conversation.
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
            'version' => '2024-03-30',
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
     * Creates a conversation.
     *
     * @remarks
     * Initiates a conversation.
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
     * Creates a cloud resource center.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCloudResourceResponse
     *
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return CreateCloudResourceResponse
     */
    public function createCloudResourceWithOptions($headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'CreateCloudResource',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/cloudresource',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateCloudResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a cloud resource center.
     *
     * @returns CreateCloudResourceResponse
     *
     * @return CreateCloudResourceResponse
     */
    public function createCloudResource()
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createCloudResourceWithOptions($headers, $runtime);
    }

    /**
     * Creates a contact.
     *
     * @param request - CreateContactRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateContactResponse
     *
     * @param CreateContactRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CreateContactResponse
     */
    public function createContactWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->contactId) {
            @$body['contactId'] = $request->contactId;
        }

        if (null !== $request->email) {
            @$body['email'] = $request->email;
        }

        if (null !== $request->imUserIds) {
            @$body['imUserIds'] = $request->imUserIds;
        }

        if (null !== $request->lang) {
            @$body['lang'] = $request->lang;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->phone) {
            @$body['phone'] = $request->phone;
        }

        if (null !== $request->phoneCode) {
            @$body['phoneCode'] = $request->phoneCode;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateContact',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/contact',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateContactResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a contact.
     *
     * @param request - CreateContactRequest
     *
     * @returns CreateContactResponse
     *
     * @param CreateContactRequest $request
     *
     * @return CreateContactResponse
     */
    public function createContact($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createContactWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a contact group.
     *
     * @param request - CreateContactGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateContactGroupResponse
     *
     * @param CreateContactGroupRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateContactGroupResponse
     */
    public function createContactGroupWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->contactGroupId) {
            @$body['contactGroupId'] = $request->contactGroupId;
        }

        if (null !== $request->contacts) {
            @$body['contacts'] = $request->contacts;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateContactGroup',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/contactGroup',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateContactGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a contact group.
     *
     * @param request - CreateContactGroupRequest
     *
     * @returns CreateContactGroupResponse
     *
     * @param CreateContactGroupRequest $request
     *
     * @return CreateContactGroupResponse
     */
    public function createContactGroup($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createContactGroupWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a context library.
     *
     * @param request - CreateContextStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateContextStoreResponse
     *
     * @param string                    $workspace
     * @param CreateContextStoreRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateContextStoreResponse
     */
    public function createContextStoreWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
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

        if (null !== $request->dataset) {
            @$body['dataset'] = $request->dataset;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateContextStore',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/contextstore',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateContextStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a context library.
     *
     * @param request - CreateContextStoreRequest
     *
     * @returns CreateContextStoreResponse
     *
     * @param string                    $workspace
     * @param CreateContextStoreRequest $request
     *
     * @return CreateContextStoreResponse
     */
    public function createContextStore($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createContextStoreWithOptions($workspace, $request, $headers, $runtime);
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
     * @param string                          $workspace
     * @param string                          $contextStoreName
     * @param CreateContextStoreAPIKeyRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateContextStoreAPIKeyResponse
     */
    public function createContextStoreAPIKeyWithOptions($workspace, $contextStoreName, $request, $headers, $runtime)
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
            'action' => 'CreateContextStoreAPIKey',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '/apikey',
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
     * @param string                          $workspace
     * @param string                          $contextStoreName
     * @param CreateContextStoreAPIKeyRequest $request
     *
     * @return CreateContextStoreAPIKeyResponse
     */
    public function createContextStoreAPIKey($workspace, $contextStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createContextStoreAPIKeyWithOptions($workspace, $contextStoreName, $request, $headers, $runtime);
    }

    /**
     * Creates a data pipeline.
     *
     * @remarks
     * Creates a data pipeline in a specified workspace.
     *
     * @param request - CreateDataPipelineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDataPipelineResponse
     *
     * @param string                    $workspace
     * @param CreateDataPipelineRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateDataPipelineResponse
     */
    public function createDataPipelineWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->kind) {
            @$body['kind'] = $request->kind;
        }

        if (null !== $request->outputs) {
            @$body['outputs'] = $request->outputs;
        }

        if (null !== $request->pipelineName) {
            @$body['pipelineName'] = $request->pipelineName;
        }

        if (null !== $request->processors) {
            @$body['processors'] = $request->processors;
        }

        if (null !== $request->sinks) {
            @$body['sinks'] = $request->sinks;
        }

        if (null !== $request->source) {
            @$body['source'] = $request->source;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDataPipeline',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/datapipeline',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDataPipelineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a data pipeline.
     *
     * @remarks
     * Creates a data pipeline in a specified workspace.
     *
     * @param request - CreateDataPipelineRequest
     *
     * @returns CreateDataPipelineResponse
     *
     * @param string                    $workspace
     * @param CreateDataPipelineRequest $request
     *
     * @return CreateDataPipelineResponse
     */
    public function createDataPipeline($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDataPipelineWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Creates a dataset.
     *
     * @param request - CreateDatasetRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDatasetResponse
     *
     * @param string               $workspace
     * @param CreateDatasetRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CreateDatasetResponse
     */
    public function createDatasetWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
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

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDataset',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/dataset',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDatasetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a dataset.
     *
     * @param request - CreateDatasetRequest
     *
     * @returns CreateDatasetResponse
     *
     * @param string               $workspace
     * @param CreateDatasetRequest $request
     *
     * @return CreateDatasetResponse
     */
    public function createDataset($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDatasetWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Creates a data delivery node that delivers metric data from a specified data source to a destination storage or MSMQ. Supports three delivery types: Prometheus Remote Write, Kafka, and MaxCompute. You can filter metrics by labels to specify the delivery scope and attach custom labels to the delivered metrics.
     *
     * @remarks
     * 请通过目标地域的服务访问端点或 SDK 地域配置指定请求地域。服务端从请求上下文读取地域，不通过本接口请求体中的 RegionId 指定。投递功能的地域支持范围由服务端地域配置控制。
     *
     * @param request - CreateDeliveryTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDeliveryTaskResponse
     *
     * @param CreateDeliveryTaskRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateDeliveryTaskResponse
     */
    public function createDeliveryTaskWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataSourceId) {
            @$body['dataSourceId'] = $request->dataSourceId;
        }

        if (null !== $request->externalLabels) {
            @$body['externalLabels'] = $request->externalLabels;
        }

        if (null !== $request->labelFilters) {
            @$body['labelFilters'] = $request->labelFilters;
        }

        if (null !== $request->labelFiltersType) {
            @$body['labelFiltersType'] = $request->labelFiltersType;
        }

        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->sinkList) {
            @$body['sinkList'] = $request->sinkList;
        }

        if (null !== $request->tags) {
            @$body['tags'] = $request->tags;
        }

        if (null !== $request->taskDescription) {
            @$body['taskDescription'] = $request->taskDescription;
        }

        if (null !== $request->taskName) {
            @$body['taskName'] = $request->taskName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDeliveryTask',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/delivery-tasks',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDeliveryTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a data delivery node that delivers metric data from a specified data source to a destination storage or MSMQ. Supports three delivery types: Prometheus Remote Write, Kafka, and MaxCompute. You can filter metrics by labels to specify the delivery scope and attach custom labels to the delivered metrics.
     *
     * @remarks
     * 请通过目标地域的服务访问端点或 SDK 地域配置指定请求地域。服务端从请求上下文读取地域，不通过本接口请求体中的 RegionId 指定。投递功能的地域支持范围由服务端地域配置控制。
     *
     * @param request - CreateDeliveryTaskRequest
     *
     * @returns CreateDeliveryTaskResponse
     *
     * @param CreateDeliveryTaskRequest $request
     *
     * @return CreateDeliveryTaskResponse
     */
    public function createDeliveryTask($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDeliveryTaskWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a digital employee.
     *
     * @remarks
     * Creates a digital employee.
     *
     * @param request - CreateDigitalEmployeeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDigitalEmployeeResponse
     *
     * @param CreateDigitalEmployeeRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return CreateDigitalEmployeeResponse
     */
    public function createDigitalEmployeeWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->attributes) {
            @$body['attributes'] = $request->attributes;
        }

        if (null !== $request->defaultRule) {
            @$body['defaultRule'] = $request->defaultRule;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->knowledges) {
            @$body['knowledges'] = $request->knowledges;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->roleArn) {
            @$body['roleArn'] = $request->roleArn;
        }

        if (null !== $request->sandboxNetworkPolicy) {
            @$body['sandboxNetworkPolicy'] = $request->sandboxNetworkPolicy;
        }

        if (null !== $request->tags) {
            @$body['tags'] = $request->tags;
        }

        if (null !== $request->toolPolicy) {
            @$body['toolPolicy'] = $request->toolPolicy;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDigitalEmployee',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digital-employee',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDigitalEmployeeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a digital employee.
     *
     * @remarks
     * Creates a digital employee.
     *
     * @param request - CreateDigitalEmployeeRequest
     *
     * @returns CreateDigitalEmployeeResponse
     *
     * @param CreateDigitalEmployeeRequest $request
     *
     * @return CreateDigitalEmployeeResponse
     */
    public function createDigitalEmployee($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDigitalEmployeeWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a skill.
     *
     * @remarks
     * Creates a skill.
     *
     * @param request - CreateDigitalEmployeeSkillRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDigitalEmployeeSkillResponse
     *
     * @param string                            $name
     * @param CreateDigitalEmployeeSkillRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return CreateDigitalEmployeeSkillResponse
     */
    public function createDigitalEmployeeSkillWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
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

        if (null !== $request->files) {
            @$body['files'] = $request->files;
        }

        if (null !== $request->remark) {
            @$body['remark'] = $request->remark;
        }

        if (null !== $request->skillName) {
            @$body['skillName'] = $request->skillName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDigitalEmployeeSkill',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/skill',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDigitalEmployeeSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a skill.
     *
     * @remarks
     * Creates a skill.
     *
     * @param request - CreateDigitalEmployeeSkillRequest
     *
     * @returns CreateDigitalEmployeeSkillResponse
     *
     * @param string                            $name
     * @param CreateDigitalEmployeeSkillRequest $request
     *
     * @return CreateDigitalEmployeeSkillResponse
     */
    public function createDigitalEmployeeSkill($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDigitalEmployeeSkillWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Creates storage for EntityStore.
     *
     * @param request - CreateEntityStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateEntityStoreResponse
     *
     * @param string                   $workspaceName
     * @param CreateEntityStoreRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateEntityStoreResponse
     */
    public function createEntityStoreWithOptions($workspaceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dryRun) {
            @$query['dryRun'] = $request->dryRun;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateEntityStore',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspaceName) . '/entitystore',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateEntityStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates storage for EntityStore.
     *
     * @param request - CreateEntityStoreRequest
     *
     * @returns CreateEntityStoreResponse
     *
     * @param string                   $workspaceName
     * @param CreateEntityStoreRequest $request
     *
     * @return CreateEntityStoreResponse
     */
    public function createEntityStore($workspaceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createEntityStoreWithOptions($workspaceName, $request, $headers, $runtime);
    }

    /**
     * Creates an event escalation policy in a specified workspace and returns the unique identifier of the newly created policy.
     *
     * @param request - CreateEscalationPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateEscalationPolicyResponse
     *
     * @param CreateEscalationPolicyRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return CreateEscalationPolicyResponse
     */
    public function createEscalationPolicyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateEscalationPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/escalationPolicies',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateEscalationPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an event escalation policy in a specified workspace and returns the unique identifier of the newly created policy.
     *
     * @param request - CreateEscalationPolicyRequest
     *
     * @returns CreateEscalationPolicyResponse
     *
     * @param CreateEscalationPolicyRequest $request
     *
     * @return CreateEscalationPolicyResponse
     */
    public function createEscalationPolicy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createEscalationPolicyWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an evaluation task in a specified workspace and returns the task ID.
     *
     * @param request - CreateEvaluationTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateEvaluationTaskResponse
     *
     * @param string                      $workspace
     * @param CreateEvaluationTaskRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateEvaluationTaskResponse
     */
    public function createEvaluationTaskWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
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
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateEvaluationTask',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluation-task/' . Url::percentEncode($workspace) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateEvaluationTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an evaluation task in a specified workspace and returns the task ID.
     *
     * @param request - CreateEvaluationTaskRequest
     *
     * @returns CreateEvaluationTaskResponse
     *
     * @param string                      $workspace
     * @param CreateEvaluationTaskRequest $request
     *
     * @return CreateEvaluationTaskResponse
     */
    public function createEvaluationTask($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createEvaluationTaskWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Creates an access center policy.
     *
     * @remarks
     * Creates an event integration.
     *
     * @param request - CreateIntegrationPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateIntegrationPolicyResponse
     *
     * @param CreateIntegrationPolicyRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateIntegrationPolicyResponse
     */
    public function createIntegrationPolicyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->apiVersion) {
            @$body['apiVersion'] = $request->apiVersion;
        }

        if (null !== $request->dryRun) {
            @$body['dryRun'] = $request->dryRun;
        }

        if (null !== $request->entityGroup) {
            @$body['entityGroup'] = $request->entityGroup;
        }

        if (null !== $request->policyName) {
            @$body['policyName'] = $request->policyName;
        }

        if (null !== $request->policyType) {
            @$body['policyType'] = $request->policyType;
        }

        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tags) {
            @$body['tags'] = $request->tags;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateIntegrationPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateIntegrationPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an access center policy.
     *
     * @remarks
     * Creates an event integration.
     *
     * @param request - CreateIntegrationPolicyRequest
     *
     * @returns CreateIntegrationPolicyResponse
     *
     * @param CreateIntegrationPolicyRequest $request
     *
     * @return CreateIntegrationPolicyResponse
     */
    public function createIntegrationPolicy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createIntegrationPolicyWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a collection credential in a specified workspace.
     *
     * @remarks
     * A workspace can retain up to 10 valid collection credentials at the same time. When you use this feature for the first time, if no credential has ever been registered in the workspace, create `system_initial` first. If the initial credential has been deleted, you can still create credentials with other names.
     * Only the request ID is returned after a successful creation. Call `GetLicenseKey` to obtain the credential value. If the request times out, call `ListLicenseKeys` to verify the creation result first to avoid duplicate creation.
     *
     * @param request - CreateLicenseKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLicenseKeyResponse
     *
     * @param string                  $workspace
     * @param CreateLicenseKeyRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CreateLicenseKeyResponse
     */
    public function createLicenseKeyWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->keyName) {
            @$body['keyName'] = $request->keyName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateLicenseKey',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/licensekeys',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateLicenseKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a collection credential in a specified workspace.
     *
     * @remarks
     * A workspace can retain up to 10 valid collection credentials at the same time. When you use this feature for the first time, if no credential has ever been registered in the workspace, create `system_initial` first. If the initial credential has been deleted, you can still create credentials with other names.
     * Only the request ID is returned after a successful creation. Call `GetLicenseKey` to obtain the credential value. If the request times out, call `ListLicenseKeys` to verify the creation result first to avoid duplicate creation.
     *
     * @param request - CreateLicenseKeyRequest
     *
     * @returns CreateLicenseKeyResponse
     *
     * @param string                  $workspace
     * @param CreateLicenseKeyRequest $request
     *
     * @return CreateLicenseKeyResponse
     */
    public function createLicenseKey($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createLicenseKeyWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Creates a silence policy.
     *
     * @remarks
     * Creates a silence policy in a specified workspace. A silence policy filters events by using filterSetting. When the policy is enabled and the current time hits the configured effective period rules, the hit events do not trigger subscribe notifications, direct notifications, or global subscribe notifications, but the events are still stored normally.
     * When you create a silence policy, maintainWindowName and filterSetting are required, and filterSetting must contain at least one condition. You can choose not to configure any effective period. In this case, the policy does not hit any events. If you configure effective, you must also configure at least one of startTime, endTime, or effectTimeRange. Otherwise, the validation failed. If the policy name already exists in the same workspace, InvalidParameterValue is returned. After the policy is created, the silence policy ID is returned.
     *
     * @param request - CreateMaintainWindowRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMaintainWindowResponse
     *
     * @param CreateMaintainWindowRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateMaintainWindowResponse
     */
    public function createMaintainWindowWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateMaintainWindow',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/maintainWindows',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateMaintainWindowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a silence policy.
     *
     * @remarks
     * Creates a silence policy in a specified workspace. A silence policy filters events by using filterSetting. When the policy is enabled and the current time hits the configured effective period rules, the hit events do not trigger subscribe notifications, direct notifications, or global subscribe notifications, but the events are still stored normally.
     * When you create a silence policy, maintainWindowName and filterSetting are required, and filterSetting must contain at least one condition. You can choose not to configure any effective period. In this case, the policy does not hit any events. If you configure effective, you must also configure at least one of startTime, endTime, or effectTimeRange. Otherwise, the validation failed. If the policy name already exists in the same workspace, InvalidParameterValue is returned. After the policy is created, the silence policy ID is returned.
     *
     * @param request - CreateMaintainWindowRequest
     *
     * @returns CreateMaintainWindowResponse
     *
     * @param CreateMaintainWindowRequest $request
     *
     * @return CreateMaintainWindowResponse
     */
    public function createMaintainWindow($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createMaintainWindowWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a managed OpenTelemetry Collector in a specified workspace, and configures the runtime version, native YAML, customer VPC private endpoint, and optional self-monitoring delivery.
     *
     * @remarks
     * Creates a managed OpenTelemetry Collector in a specified workspace, and configures the runtime version, native YAML, customer VPC private endpoint, and optional self-monitoring delivery.
     *
     * @param request - CreateManagedCollectorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateManagedCollectorResponse
     *
     * @param string                        $workspace
     * @param CreateManagedCollectorRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return CreateManagedCollectorResponse
     */
    public function createManagedCollectorWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['clientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$body['dryRun'] = $request->dryRun;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->spec) {
            @$body['spec'] = $request->spec;
        }

        if (null !== $request->telemetry) {
            @$body['telemetry'] = $request->telemetry;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateManagedCollector',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/managedcollector',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateManagedCollectorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a managed OpenTelemetry Collector in a specified workspace, and configures the runtime version, native YAML, customer VPC private endpoint, and optional self-monitoring delivery.
     *
     * @remarks
     * Creates a managed OpenTelemetry Collector in a specified workspace, and configures the runtime version, native YAML, customer VPC private endpoint, and optional self-monitoring delivery.
     *
     * @param request - CreateManagedCollectorRequest
     *
     * @returns CreateManagedCollectorResponse
     *
     * @param string                        $workspace
     * @param CreateManagedCollectorRequest $request
     *
     * @return CreateManagedCollectorResponse
     */
    public function createManagedCollector($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createManagedCollectorWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Creates a memory store.
     *
     * @param request - CreateMemoryStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMemoryStoreResponse
     *
     * @param string                   $workspace
     * @param CreateMemoryStoreRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateMemoryStoreResponse
     */
    public function createMemoryStoreWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->customExtractionStrategies) {
            @$body['customExtractionStrategies'] = $request->customExtractionStrategies;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->extractionStrategies) {
            @$body['extractionStrategies'] = $request->extractionStrategies;
        }

        if (null !== $request->memoryStoreName) {
            @$body['memoryStoreName'] = $request->memoryStoreName;
        }

        if (null !== $request->shortTermTtl) {
            @$body['shortTermTtl'] = $request->shortTermTtl;
        }

        if (null !== $request->sourceType) {
            @$body['sourceType'] = $request->sourceType;
        }

        if (null !== $request->traceSourceConfig) {
            @$body['traceSourceConfig'] = $request->traceSourceConfig;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateMemoryStore',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/memorystore',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateMemoryStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a memory store.
     *
     * @param request - CreateMemoryStoreRequest
     *
     * @returns CreateMemoryStoreResponse
     *
     * @param string                   $workspace
     * @param CreateMemoryStoreRequest $request
     *
     * @return CreateMemoryStoreResponse
     */
    public function createMemoryStore($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createMemoryStoreWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Creates a long-term mission for a specified digital employee and configures execution blueprints triggered by schedules or events, runtime parameters, and notification targets.
     *
     * @param request - CreateMissionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMissionResponse
     *
     * @param CreateMissionRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CreateMissionResponse
     */
    public function createMissionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->blueprint) {
            @$body['blueprint'] = $request->blueprint;
        }

        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->digitalEmployeeName) {
            @$body['digitalEmployeeName'] = $request->digitalEmployeeName;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->enabled) {
            @$body['enabled'] = $request->enabled;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->notification) {
            @$body['notification'] = $request->notification;
        }

        if (null !== $request->notificationPolicy) {
            @$body['notificationPolicy'] = $request->notificationPolicy;
        }

        if (null !== $request->variables) {
            @$body['variables'] = $request->variables;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateMission',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/mission',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateMissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a long-term mission for a specified digital employee and configures execution blueprints triggered by schedules or events, runtime parameters, and notification targets.
     *
     * @param request - CreateMissionRequest
     *
     * @returns CreateMissionResponse
     *
     * @param CreateMissionRequest $request
     *
     * @return CreateMissionResponse
     */
    public function createMission($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createMissionWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a notification policy.
     *
     * @remarks
     * Creates a notification policy in a specified workspace. In the NotifyPolicyConfig request body, notifyStrategy is required, while subscription and responsePlan are optional. Upon successful creation, the generated policy UUID and complete policy details are returned. If a duplicate Policy Name exists in the same workspace, ConflictName is returned.
     *
     * @param request - CreateNotifyPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNotifyPolicyResponse
     *
     * @param CreateNotifyPolicyRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateNotifyPolicyResponse
     */
    public function createNotifyPolicyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateNotifyPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/eventbase/notify-policy/create',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateNotifyPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a notification policy.
     *
     * @remarks
     * Creates a notification policy in a specified workspace. In the NotifyPolicyConfig request body, notifyStrategy is required, while subscription and responsePlan are optional. Upon successful creation, the generated policy UUID and complete policy details are returned. If a duplicate Policy Name exists in the same workspace, ConflictName is returned.
     *
     * @param request - CreateNotifyPolicyRequest
     *
     * @returns CreateNotifyPolicyResponse
     *
     * @param CreateNotifyPolicyRequest $request
     *
     * @return CreateNotifyPolicyResponse
     */
    public function createNotifyPolicy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createNotifyPolicyWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a notification policy.
     *
     * @param request - CreateNotifyStrategyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateNotifyStrategyResponse
     *
     * @param CreateNotifyStrategyRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateNotifyStrategyResponse
     */
    public function createNotifyStrategyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateNotifyStrategy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/notifyStrategies',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateNotifyStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a notification policy.
     *
     * @param request - CreateNotifyStrategyRequest
     *
     * @returns CreateNotifyStrategyResponse
     *
     * @param CreateNotifyStrategyRequest $request
     *
     * @return CreateNotifyStrategyResponse
     */
    public function createNotifyStrategy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createNotifyStrategyWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an on-call schedule.
     *
     * @remarks
     * Creates an on-call schedule.
     *
     * @param request - CreateOncallScheduleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOncallScheduleResponse
     *
     * @param CreateOncallScheduleRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateOncallScheduleResponse
     */
    public function createOncallScheduleWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $body = [];
        if (null !== $request->oncallScheduleId) {
            @$body['oncallScheduleId'] = $request->oncallScheduleId;
        }

        if (null !== $request->oncallScheduleName) {
            @$body['oncallScheduleName'] = $request->oncallScheduleName;
        }

        if (null !== $request->rotations) {
            @$body['rotations'] = $request->rotations;
        }

        if (null !== $request->shiftRobotId) {
            @$body['shiftRobotId'] = $request->shiftRobotId;
        }

        if (null !== $request->substitudes) {
            @$body['substitudes'] = $request->substitudes;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateOncallSchedule',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/oncallschedule',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateOncallScheduleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an on-call schedule.
     *
     * @remarks
     * Creates an on-call schedule.
     *
     * @param request - CreateOncallScheduleRequest
     *
     * @returns CreateOncallScheduleResponse
     *
     * @param CreateOncallScheduleRequest $request
     *
     * @return CreateOncallScheduleResponse
     */
    public function createOncallSchedule($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createOncallScheduleWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a pipeline.
     *
     * @param request - CreatePipelineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePipelineResponse
     *
     * @param string                $workspace
     * @param CreatePipelineRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return CreatePipelineResponse
     */
    public function createPipelineWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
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
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreatePipeline',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/pipeline',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreatePipelineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a pipeline.
     *
     * @param request - CreatePipelineRequest
     *
     * @returns CreatePipelineResponse
     *
     * @param string                $workspace
     * @param CreatePipelineRequest $request
     *
     * @return CreatePipelineResponse
     */
    public function createPipeline($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createPipelineWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Creates a Prometheus monitoring instance.
     *
     * @param request - CreatePrometheusInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePrometheusInstanceResponse
     *
     * @param CreatePrometheusInstanceRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return CreatePrometheusInstanceResponse
     */
    public function createPrometheusInstanceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->archiveDuration) {
            @$body['archiveDuration'] = $request->archiveDuration;
        }

        if (null !== $request->authFreeReadPolicy) {
            @$body['authFreeReadPolicy'] = $request->authFreeReadPolicy;
        }

        if (null !== $request->authFreeWritePolicy) {
            @$body['authFreeWritePolicy'] = $request->authFreeWritePolicy;
        }

        if (null !== $request->dryrun) {
            @$body['dryrun'] = $request->dryrun;
        }

        if (null !== $request->enableAuthFreeRead) {
            @$body['enableAuthFreeRead'] = $request->enableAuthFreeRead;
        }

        if (null !== $request->enableAuthFreeWrite) {
            @$body['enableAuthFreeWrite'] = $request->enableAuthFreeWrite;
        }

        if (null !== $request->enableAuthToken) {
            @$body['enableAuthToken'] = $request->enableAuthToken;
        }

        if (null !== $request->paymentType) {
            @$body['paymentType'] = $request->paymentType;
        }

        if (null !== $request->prometheusInstanceName) {
            @$body['prometheusInstanceName'] = $request->prometheusInstanceName;
        }

        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        if (null !== $request->storageDuration) {
            @$body['storageDuration'] = $request->storageDuration;
        }

        if (null !== $request->tags) {
            @$body['tags'] = $request->tags;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreatePrometheusInstance',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-instances',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreatePrometheusInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Prometheus monitoring instance.
     *
     * @param request - CreatePrometheusInstanceRequest
     *
     * @returns CreatePrometheusInstanceResponse
     *
     * @param CreatePrometheusInstanceRequest $request
     *
     * @return CreatePrometheusInstanceResponse
     */
    public function createPrometheusInstance($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createPrometheusInstanceWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a Prometheus view.
     *
     * @remarks
     * Creates a site monitoring task.
     *
     * @param request - CreatePrometheusViewRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePrometheusViewResponse
     *
     * @param CreatePrometheusViewRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreatePrometheusViewResponse
     */
    public function createPrometheusViewWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->authFreeReadPolicy) {
            @$body['authFreeReadPolicy'] = $request->authFreeReadPolicy;
        }

        if (null !== $request->enableAuthFreeRead) {
            @$body['enableAuthFreeRead'] = $request->enableAuthFreeRead;
        }

        if (null !== $request->enableAuthToken) {
            @$body['enableAuthToken'] = $request->enableAuthToken;
        }

        if (null !== $request->prometheusInstances) {
            @$body['prometheusInstances'] = $request->prometheusInstances;
        }

        if (null !== $request->prometheusViewName) {
            @$body['prometheusViewName'] = $request->prometheusViewName;
        }

        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        if (null !== $request->tags) {
            @$body['tags'] = $request->tags;
        }

        if (null !== $request->version) {
            @$body['version'] = $request->version;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreatePrometheusView',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-views',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreatePrometheusViewResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Prometheus view.
     *
     * @remarks
     * Creates a site monitoring task.
     *
     * @param request - CreatePrometheusViewRequest
     *
     * @returns CreatePrometheusViewResponse
     *
     * @param CreatePrometheusViewRequest $request
     *
     * @return CreatePrometheusViewResponse
     */
    public function createPrometheusView($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createPrometheusViewWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a virtual instance for Prometheus monitoring.
     *
     * @remarks
     * Creates a virtual instance for Prometheus monitoring.
     *
     * @param request - CreatePrometheusVirtualInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePrometheusVirtualInstanceResponse
     *
     * @param CreatePrometheusVirtualInstanceRequest $request
     * @param string[]                               $headers
     * @param RuntimeOptions                         $runtime
     *
     * @return CreatePrometheusVirtualInstanceResponse
     */
    public function createPrometheusVirtualInstanceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->namespace) {
            @$body['namespace'] = $request->namespace;
        }

        if (null !== $request->tenantId) {
            @$body['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreatePrometheusVirtualInstance',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/virtual-instances',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreatePrometheusVirtualInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a virtual instance for Prometheus monitoring.
     *
     * @remarks
     * Creates a virtual instance for Prometheus monitoring.
     *
     * @param request - CreatePrometheusVirtualInstanceRequest
     *
     * @returns CreatePrometheusVirtualInstanceResponse
     *
     * @param CreatePrometheusVirtualInstanceRequest $request
     *
     * @return CreatePrometheusVirtualInstanceResponse
     */
    public function createPrometheusVirtualInstance($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createPrometheusVirtualInstanceWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a root cause analysis (RCA) task for an initiated digital employee session. To initiate the task based on an event, pass incidentUuid. To initiate the task based on an alert, pass both alertRuleId and transId.
     *
     * @param request - CreateRcaTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRcaTaskResponse
     *
     * @param CreateRcaTaskRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CreateRcaTaskResponse
     */
    public function createRcaTaskWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alertRuleId) {
            @$query['alertRuleId'] = $request->alertRuleId;
        }

        if (null !== $request->digitalEmployeeName) {
            @$query['digitalEmployeeName'] = $request->digitalEmployeeName;
        }

        if (null !== $request->incidentUuid) {
            @$query['incidentUuid'] = $request->incidentUuid;
        }

        if (null !== $request->rcaRegionId) {
            @$query['rcaRegionId'] = $request->rcaRegionId;
        }

        if (null !== $request->threadId) {
            @$query['threadId'] = $request->threadId;
        }

        if (null !== $request->transId) {
            @$query['transId'] = $request->transId;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateRcaTask',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/rca/task/create',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateRcaTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a root cause analysis (RCA) task for an initiated digital employee session. To initiate the task based on an event, pass incidentUuid. To initiate the task based on an alert, pass both alertRuleId and transId.
     *
     * @param request - CreateRcaTaskRequest
     *
     * @returns CreateRcaTaskResponse
     *
     * @param CreateRcaTaskRequest $request
     *
     * @return CreateRcaTaskResponse
     */
    public function createRcaTask($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createRcaTaskWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an application observability service.
     *
     * @param request - CreateServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateServiceResponse
     *
     * @param string               $workspace
     * @param CreateServiceRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CreateServiceResponse
     */
    public function createServiceWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dryRun) {
            @$query['dryRun'] = $request->dryRun;
        }

        $body = [];
        if (null !== $request->attributes) {
            @$body['attributes'] = $request->attributes;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->pid) {
            @$body['pid'] = $request->pid;
        }

        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->serviceName) {
            @$body['serviceName'] = $request->serviceName;
        }

        if (null !== $request->serviceStatus) {
            @$body['serviceStatus'] = $request->serviceStatus;
        }

        if (null !== $request->serviceType) {
            @$body['serviceType'] = $request->serviceType;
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
            'action' => 'CreateService',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/service',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an application observability service.
     *
     * @param request - CreateServiceRequest
     *
     * @returns CreateServiceResponse
     *
     * @param string               $workspace
     * @param CreateServiceRequest $request
     *
     * @return CreateServiceResponse
     */
    public function createService($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createServiceWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Creates application observability and prepares prerequisite resources for integration.
     *
     * @param request - CreateServiceObservabilityRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateServiceObservabilityResponse
     *
     * @param string                            $workspace
     * @param string                            $type
     * @param CreateServiceObservabilityRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return CreateServiceObservabilityResponse
     */
    public function createServiceObservabilityWithOptions($workspace, $type, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dryRun) {
            @$query['dryRun'] = $request->dryRun;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateServiceObservability',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/service-observability/' . Url::percentEncode($type) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateServiceObservabilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates application observability and prepares prerequisite resources for integration.
     *
     * @param request - CreateServiceObservabilityRequest
     *
     * @returns CreateServiceObservabilityResponse
     *
     * @param string                            $workspace
     * @param string                            $type
     * @param CreateServiceObservabilityRequest $request
     *
     * @return CreateServiceObservabilityResponse
     */
    public function createServiceObservability($workspace, $type, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createServiceObservabilityWithOptions($workspace, $type, $request, $headers, $runtime);
    }

    /**
     * Creates a service association entry to configure associations for the application monitoring service, such as log associations.
     *
     * @param request - CreateServiceRecordRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateServiceRecordResponse
     *
     * @param string                     $workspace
     * @param string                     $serviceId
     * @param CreateServiceRecordRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return CreateServiceRecordResponse
     */
    public function createServiceRecordWithOptions($workspace, $serviceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->recordContent) {
            @$body['recordContent'] = $request->recordContent;
        }

        if (null !== $request->recordType) {
            @$body['recordType'] = $request->recordType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateServiceRecord',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/service/' . Url::percentEncode($serviceId) . '/record',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateServiceRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a service association entry to configure associations for the application monitoring service, such as log associations.
     *
     * @param request - CreateServiceRecordRequest
     *
     * @returns CreateServiceRecordResponse
     *
     * @param string                     $workspace
     * @param string                     $serviceId
     * @param CreateServiceRecordRequest $request
     *
     * @return CreateServiceRecordResponse
     */
    public function createServiceRecord($workspace, $serviceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createServiceRecordWithOptions($workspace, $serviceId, $request, $headers, $runtime);
    }

    /**
     * Creates a ServiceTask (heap dump or LiveDebug diagnostic task) for a specified application.
     *
     * @remarks
     * Creates a service task for an application in a specified workspace.
     * Common use cases:
     * - heapdump: Triggers a JVM heap dump.
     * - LiveDebug Probe: Dynamically instruments target methods (logs, snapshots, metrics, spans, etc.).
     * - LiveDebug Command: Performs one-time proactive inspections (OGNL, decompilation, thread/memory information, etc.).
     * - LiveDebug Code Replace: Hot-swaps code.
     * After the task is created, a taskId is returned. You can use GetServiceTask, ListServiceTask, or DeleteServiceTask to manage the task. After a LiveDebug task is created, the configuration is synchronized to ConfigServer.
     *
     * @param request - CreateServiceTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateServiceTaskResponse
     *
     * @param string                   $workspace
     * @param string                   $serviceId
     * @param CreateServiceTaskRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateServiceTaskResponse
     */
    public function createServiceTaskWithOptions($workspace, $serviceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->ip) {
            @$body['ip'] = $request->ip;
        }

        if (null !== $request->taskConfig) {
            @$body['taskConfig'] = $request->taskConfig;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateServiceTask',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/serviceTask/' . Url::percentEncode($workspace) . '/' . Url::percentEncode($serviceId) . '/task',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateServiceTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a ServiceTask (heap dump or LiveDebug diagnostic task) for a specified application.
     *
     * @remarks
     * Creates a service task for an application in a specified workspace.
     * Common use cases:
     * - heapdump: Triggers a JVM heap dump.
     * - LiveDebug Probe: Dynamically instruments target methods (logs, snapshots, metrics, spans, etc.).
     * - LiveDebug Command: Performs one-time proactive inspections (OGNL, decompilation, thread/memory information, etc.).
     * - LiveDebug Code Replace: Hot-swaps code.
     * After the task is created, a taskId is returned. You can use GetServiceTask, ListServiceTask, or DeleteServiceTask to manage the task. After a LiveDebug task is created, the configuration is synchronized to ConfigServer.
     *
     * @param request - CreateServiceTaskRequest
     *
     * @returns CreateServiceTaskResponse
     *
     * @param string                   $workspace
     * @param string                   $serviceId
     * @param CreateServiceTaskRequest $request
     *
     * @return CreateServiceTaskResponse
     */
    public function createServiceTask($workspace, $serviceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createServiceTaskWithOptions($workspace, $serviceId, $request, $headers, $runtime);
    }

    /**
     * Creates a site monitoring task and configures the monitored object, task type, and detection interval.
     *
     * @param request - CreateSiteMonitorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSiteMonitorResponse
     *
     * @param CreateSiteMonitorRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateSiteMonitorResponse
     */
    public function createSiteMonitorWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->address) {
            @$body['address'] = $request->address;
        }

        if (null !== $request->agentGroup) {
            @$body['agentGroup'] = $request->agentGroup;
        }

        if (null !== $request->customSchedule) {
            @$body['customSchedule'] = $request->customSchedule;
        }

        if (null !== $request->interval) {
            @$body['interval'] = $request->interval;
        }

        if (null !== $request->intervalUnit) {
            @$body['intervalUnit'] = $request->intervalUnit;
        }

        if (null !== $request->ispCities) {
            @$body['ispCities'] = $request->ispCities;
        }

        if (null !== $request->option) {
            @$body['option'] = $request->option;
        }

        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tags) {
            @$body['tags'] = $request->tags;
        }

        if (null !== $request->taskLabels) {
            @$body['taskLabels'] = $request->taskLabels;
        }

        if (null !== $request->taskName) {
            @$body['taskName'] = $request->taskName;
        }

        if (null !== $request->taskType) {
            @$body['taskType'] = $request->taskType;
        }

        if (null !== $request->vpcConfig) {
            @$body['vpcConfig'] = $request->vpcConfig;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSiteMonitor',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/sitemonitor',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateSiteMonitorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a site monitoring task and configures the monitored object, task type, and detection interval.
     *
     * @param request - CreateSiteMonitorRequest
     *
     * @returns CreateSiteMonitorResponse
     *
     * @param CreateSiteMonitorRequest $request
     *
     * @return CreateSiteMonitorResponse
     */
    public function createSiteMonitor($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createSiteMonitorWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a subscription.
     *
     * @param request - CreateSubscriptionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSubscriptionResponse
     *
     * @param CreateSubscriptionRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateSubscriptionResponse
     */
    public function createSubscriptionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateSubscription',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/subscriptions',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateSubscriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a subscription.
     *
     * @param request - CreateSubscriptionRequest
     *
     * @returns CreateSubscriptionResponse
     *
     * @param CreateSubscriptionRequest $request
     *
     * @return CreateSubscriptionResponse
     */
    public function createSubscription($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createSubscriptionWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a subscription and notification policy in a specified workspace and returns the created policy.
     *
     * @param request - CreateSubscriptionAndNotifyStrategyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSubscriptionAndNotifyStrategyResponse
     *
     * @param CreateSubscriptionAndNotifyStrategyRequest $request
     * @param string[]                                   $headers
     * @param RuntimeOptions                             $runtime
     *
     * @return CreateSubscriptionAndNotifyStrategyResponse
     */
    public function createSubscriptionAndNotifyStrategyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateSubscriptionAndNotifyStrategy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/eventbase/strategy/subscription-and-notify/create',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateSubscriptionAndNotifyStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a subscription and notification policy in a specified workspace and returns the created policy.
     *
     * @param request - CreateSubscriptionAndNotifyStrategyRequest
     *
     * @returns CreateSubscriptionAndNotifyStrategyResponse
     *
     * @param CreateSubscriptionAndNotifyStrategyRequest $request
     *
     * @return CreateSubscriptionAndNotifyStrategyResponse
     */
    public function createSubscriptionAndNotifyStrategy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createSubscriptionAndNotifyStrategyWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a session.
     *
     * @remarks
     * Creates a session.
     *
     * @param request - CreateThreadRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateThreadResponse
     *
     * @param string              $name
     * @param CreateThreadRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateThreadResponse
     */
    public function createThreadWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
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
            'action' => 'CreateThread',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/thread',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateThreadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a session.
     *
     * @remarks
     * Creates a session.
     *
     * @param request - CreateThreadRequest
     *
     * @returns CreateThreadResponse
     *
     * @param string              $name
     * @param CreateThreadRequest $request
     *
     * @return CreateThreadResponse
     */
    public function createThread($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createThreadWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Creates a ticket for password-free access. You can use the ticket to construct a password-free URL to share console pages with other users or embed them into third-party systems.
     *
     * @param request - CreateTicketRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateTicketResponse
     *
     * @param CreateTicketRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateTicketResponse
     */
    public function createTicketWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessTokenExpirationTime) {
            @$query['accessTokenExpirationTime'] = $request->accessTokenExpirationTime;
        }

        if (null !== $request->expirationTime) {
            @$query['expirationTime'] = $request->expirationTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateTicket',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/tickets',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateTicketResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a ticket for password-free access. You can use the ticket to construct a password-free URL to share console pages with other users or embed them into third-party systems.
     *
     * @param request - CreateTicketRequest
     *
     * @returns CreateTicketResponse
     *
     * @param CreateTicketRequest $request
     *
     * @return CreateTicketResponse
     */
    public function createTicket($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createTicketWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an event processing flow.
     *
     * @param request - CreateTransformerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateTransformerResponse
     *
     * @param CreateTransformerRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateTransformerResponse
     */
    public function createTransformerWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateTransformer',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/transformers',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateTransformerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an event processing flow.
     *
     * @param request - CreateTransformerRequest
     *
     * @returns CreateTransformerResponse
     *
     * @param CreateTransformerRequest $request
     *
     * @return CreateTransformerResponse
     */
    public function createTransformer($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createTransformerWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a Umodel configuration.
     *
     * @remarks
     * Creates a Umodel configuration in a specified workspace.
     *
     * @param request - CreateUmodelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateUmodelResponse
     *
     * @param string              $workspace
     * @param CreateUmodelRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateUmodelResponse
     */
    public function createUmodelWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dryRun) {
            @$query['dryRun'] = $request->dryRun;
        }

        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateUmodel',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/umodel',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateUmodelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Umodel configuration.
     *
     * @remarks
     * Creates a Umodel configuration in a specified workspace.
     *
     * @param request - CreateUmodelRequest
     *
     * @returns CreateUmodelResponse
     *
     * @param string              $workspace
     * @param CreateUmodelRequest $request
     *
     * @return CreateUmodelResponse
     */
    public function createUmodel($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createUmodelWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Deletes addon release information.
     *
     * @remarks
     * First, call ListIntegrationPolicies to query existing integration policies and obtain the `policyId`. Then, call ListAddonReleases to query the component integration records under the policy and obtain the `addonReleaseName`. Finally, call this operation to delete the corresponding record. If no integration policy exists, call CreateIntegrationPolicy to create one first.
     *
     * @param request - DeleteAddonReleaseRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAddonReleaseResponse
     *
     * @param string                    $policyId
     * @param DeleteAddonReleaseRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteAddonReleaseResponse
     */
    public function deleteAddonReleaseWithOptions($policyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addonName) {
            @$query['addonName'] = $request->addonName;
        }

        if (null !== $request->dryRun) {
            @$query['dryRun'] = $request->dryRun;
        }

        if (null !== $request->force) {
            @$query['force'] = $request->force;
        }

        if (null !== $request->releaseName) {
            @$query['releaseName'] = $request->releaseName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAddonRelease',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies/' . Url::percentEncode($policyId) . '/addon-releases',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteAddonReleaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes addon release information.
     *
     * @remarks
     * First, call ListIntegrationPolicies to query existing integration policies and obtain the `policyId`. Then, call ListAddonReleases to query the component integration records under the policy and obtain the `addonReleaseName`. Finally, call this operation to delete the corresponding record. If no integration policy exists, call CreateIntegrationPolicy to create one first.
     *
     * @param request - DeleteAddonReleaseRequest
     *
     * @returns DeleteAddonReleaseResponse
     *
     * @param string                    $policyId
     * @param DeleteAddonReleaseRequest $request
     *
     * @return DeleteAddonReleaseResponse
     */
    public function deleteAddonRelease($policyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAddonReleaseWithOptions($policyId, $request, $headers, $runtime);
    }

    /**
     * Deletes an aggregation task group.
     *
     * @param request - DeleteAggTaskGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAggTaskGroupResponse
     *
     * @param string                    $instanceId
     * @param string                    $groupId
     * @param DeleteAggTaskGroupRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteAggTaskGroupResponse
     */
    public function deleteAggTaskGroupWithOptions($instanceId, $groupId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteAggTaskGroup',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-instances/' . Url::percentEncode($instanceId) . '/agg-task-groups/' . Url::percentEncode($groupId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteAggTaskGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an aggregation task group.
     *
     * @param request - DeleteAggTaskGroupRequest
     *
     * @returns DeleteAggTaskGroupResponse
     *
     * @param string                    $instanceId
     * @param string                    $groupId
     * @param DeleteAggTaskGroupRequest $request
     *
     * @return DeleteAggTaskGroupResponse
     */
    public function deleteAggTaskGroup($instanceId, $groupId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAggTaskGroupWithOptions($instanceId, $groupId, $request, $headers, $runtime);
    }

    /**
     * Deletes alert action integrations.
     *
     * @param tmpReq - DeleteAlertActionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAlertActionsResponse
     *
     * @param DeleteAlertActionsRequest $tmpReq
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteAlertActionsResponse
     */
    public function deleteAlertActionsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteAlertActionsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->alertActionIds) {
            $request->alertActionIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->alertActionIds, 'alertActionIds', 'json');
        }

        $query = [];
        if (null !== $request->alertActionIdsShrink) {
            @$query['alertActionIds'] = $request->alertActionIdsShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAlertActions',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertActions',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteAlertActionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes alert action integrations.
     *
     * @param request - DeleteAlertActionsRequest
     *
     * @returns DeleteAlertActionsResponse
     *
     * @param DeleteAlertActionsRequest $request
     *
     * @return DeleteAlertActionsResponse
     */
    public function deleteAlertActions($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAlertActionsWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes an integration.
     *
     * @remarks
     * Deletes an integration based on the specified integration ID.
     *
     * @param request - DeleteAlertEventIntegrationPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAlertEventIntegrationPolicyResponse
     *
     * @param string                                   $alertEventIntegrationPolicyId
     * @param DeleteAlertEventIntegrationPolicyRequest $request
     * @param string[]                                 $headers
     * @param RuntimeOptions                           $runtime
     *
     * @return DeleteAlertEventIntegrationPolicyResponse
     */
    public function deleteAlertEventIntegrationPolicyWithOptions($alertEventIntegrationPolicyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAlertEventIntegrationPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertEventIntegrationPolicies/' . Url::percentEncode($alertEventIntegrationPolicyId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteAlertEventIntegrationPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an integration.
     *
     * @remarks
     * Deletes an integration based on the specified integration ID.
     *
     * @param request - DeleteAlertEventIntegrationPolicyRequest
     *
     * @returns DeleteAlertEventIntegrationPolicyResponse
     *
     * @param string                                   $alertEventIntegrationPolicyId
     * @param DeleteAlertEventIntegrationPolicyRequest $request
     *
     * @return DeleteAlertEventIntegrationPolicyResponse
     */
    public function deleteAlertEventIntegrationPolicy($alertEventIntegrationPolicyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAlertEventIntegrationPolicyWithOptions($alertEventIntegrationPolicyId, $request, $headers, $runtime);
    }

    /**
     * Deletes notification templates.
     *
     * @param tmpReq - DeleteAlertNotifyTemplatesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAlertNotifyTemplatesResponse
     *
     * @param DeleteAlertNotifyTemplatesRequest $tmpReq
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return DeleteAlertNotifyTemplatesResponse
     */
    public function deleteAlertNotifyTemplatesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteAlertNotifyTemplatesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->alertNotifyTemplateIds) {
            $request->alertNotifyTemplateIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->alertNotifyTemplateIds, 'alertNotifyTemplateIds', 'json');
        }

        $query = [];
        if (null !== $request->alertNotifyTemplateIdsShrink) {
            @$query['alertNotifyTemplateIds'] = $request->alertNotifyTemplateIdsShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAlertNotifyTemplates',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertNotifyTemplates',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteAlertNotifyTemplatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes notification templates.
     *
     * @param request - DeleteAlertNotifyTemplatesRequest
     *
     * @returns DeleteAlertNotifyTemplatesResponse
     *
     * @param DeleteAlertNotifyTemplatesRequest $request
     *
     * @return DeleteAlertNotifyTemplatesResponse
     */
    public function deleteAlertNotifyTemplates($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAlertNotifyTemplatesWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes a chatbot.
     *
     * @param tmpReq - DeleteAlertRobotsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAlertRobotsResponse
     *
     * @param DeleteAlertRobotsRequest $tmpReq
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteAlertRobotsResponse
     */
    public function deleteAlertRobotsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteAlertRobotsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->robotIds) {
            $request->robotIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->robotIds, 'robotIds', 'json');
        }

        $query = [];
        if (null !== $request->robotIdsShrink) {
            @$query['robotIds'] = $request->robotIdsShrink;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAlertRobots',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/robots',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteAlertRobotsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a chatbot.
     *
     * @param request - DeleteAlertRobotsRequest
     *
     * @returns DeleteAlertRobotsResponse
     *
     * @param DeleteAlertRobotsRequest $request
     *
     * @return DeleteAlertRobotsResponse
     */
    public function deleteAlertRobots($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAlertRobotsWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes CloudMonitor 2.0 alert rules.
     *
     * @param tmpReq - DeleteAlertRulesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAlertRulesResponse
     *
     * @param DeleteAlertRulesRequest $tmpReq
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteAlertRulesResponse
     */
    public function deleteAlertRulesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteAlertRulesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->alertRuleIds) {
            $request->alertRuleIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->alertRuleIds, 'alertRuleIds', 'json');
        }

        $query = [];
        if (null !== $request->alertRuleIdsShrink) {
            @$query['alertRuleIds'] = $request->alertRuleIdsShrink;
        }

        if (null !== $request->partitionKey) {
            @$query['partitionKey'] = $request->partitionKey;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAlertRules',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertRules/action/delete',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteAlertRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes CloudMonitor 2.0 alert rules.
     *
     * @param request - DeleteAlertRulesRequest
     *
     * @returns DeleteAlertRulesResponse
     *
     * @param DeleteAlertRulesRequest $request
     *
     * @return DeleteAlertRulesResponse
     */
    public function deleteAlertRules($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAlertRulesWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes a webhook.
     *
     * @param tmpReq - DeleteAlertWebhooksRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAlertWebhooksResponse
     *
     * @param DeleteAlertWebhooksRequest $tmpReq
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteAlertWebhooksResponse
     */
    public function deleteAlertWebhooksWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteAlertWebhooksShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->webhookIds) {
            $request->webhookIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->webhookIds, 'webhookIds', 'json');
        }

        $query = [];
        if (null !== $request->webhookIdsShrink) {
            @$query['webhookIds'] = $request->webhookIdsShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAlertWebhooks',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/webhooks',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteAlertWebhooksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a webhook.
     *
     * @param request - DeleteAlertWebhooksRequest
     *
     * @returns DeleteAlertWebhooksResponse
     *
     * @param DeleteAlertWebhooksRequest $request
     *
     * @return DeleteAlertWebhooksResponse
     */
    public function deleteAlertWebhooks($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAlertWebhooksWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes a business link.
     *
     * @param request - DeleteBizTraceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteBizTraceResponse
     *
     * @param string                $bizTraceId
     * @param DeleteBizTraceRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteBizTraceResponse
     */
    public function deleteBizTraceWithOptions($bizTraceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteBizTrace',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/bizTrace/' . Url::percentEncode($bizTraceId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteBizTraceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a business link.
     *
     * @param request - DeleteBizTraceRequest
     *
     * @returns DeleteBizTraceResponse
     *
     * @param string                $bizTraceId
     * @param DeleteBizTraceRequest $request
     *
     * @return DeleteBizTraceResponse
     */
    public function deleteBizTrace($bizTraceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteBizTraceWithOptions($bizTraceId, $request, $headers, $runtime);
    }

    /**
     * Deletes a cloud resource center.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCloudResourceResponse
     *
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteCloudResourceResponse
     */
    public function deleteCloudResourceWithOptions($headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteCloudResource',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/cloudresource',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteCloudResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a cloud resource center.
     *
     * @returns DeleteCloudResourceResponse
     *
     * @return DeleteCloudResourceResponse
     */
    public function deleteCloudResource()
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteCloudResourceWithOptions($headers, $runtime);
    }

    /**
     * Deletes a contact group.
     *
     * @param tmpReq - DeleteContactGroupsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteContactGroupsResponse
     *
     * @param DeleteContactGroupsRequest $tmpReq
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteContactGroupsResponse
     */
    public function deleteContactGroupsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteContactGroupsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->contactGroupIds) {
            $request->contactGroupIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->contactGroupIds, 'contactGroupIds', 'json');
        }

        $query = [];
        if (null !== $request->contactGroupIdsShrink) {
            @$query['contactGroupIds'] = $request->contactGroupIdsShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteContactGroups',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/contactGroups',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteContactGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a contact group.
     *
     * @param request - DeleteContactGroupsRequest
     *
     * @returns DeleteContactGroupsResponse
     *
     * @param DeleteContactGroupsRequest $request
     *
     * @return DeleteContactGroupsResponse
     */
    public function deleteContactGroups($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteContactGroupsWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes one or more contacts.
     *
     * @param tmpReq - DeleteContactsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteContactsResponse
     *
     * @param DeleteContactsRequest $tmpReq
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteContactsResponse
     */
    public function deleteContactsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteContactsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->contactIds) {
            $request->contactIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->contactIds, 'contactIds', 'json');
        }

        $query = [];
        if (null !== $request->contactIdsShrink) {
            @$query['contactIds'] = $request->contactIdsShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteContacts',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/contacts',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteContactsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes one or more contacts.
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
        $headers = [];

        return $this->deleteContactsWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes a context.
     *
     * @param request - DeleteContextRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteContextResponse
     *
     * @param string               $workspace
     * @param string               $contextStoreName
     * @param string               $contextId
     * @param DeleteContextRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteContextResponse
     */
    public function deleteContextWithOptions($workspace, $contextStoreName, $contextId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteContext',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '/context/' . Url::percentEncode($contextId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteContextResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a context.
     *
     * @param request - DeleteContextRequest
     *
     * @returns DeleteContextResponse
     *
     * @param string               $workspace
     * @param string               $contextStoreName
     * @param string               $contextId
     * @param DeleteContextRequest $request
     *
     * @return DeleteContextResponse
     */
    public function deleteContext($workspace, $contextStoreName, $contextId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteContextWithOptions($workspace, $contextStoreName, $contextId, $request, $headers, $runtime);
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
     * @param string                    $workspace
     * @param string                    $contextStoreName
     * @param DeleteContextStoreRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteContextStoreResponse
     */
    public function deleteContextStoreWithOptions($workspace, $contextStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteContextStore',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '',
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
     * @param string                    $workspace
     * @param string                    $contextStoreName
     * @param DeleteContextStoreRequest $request
     *
     * @return DeleteContextStoreResponse
     */
    public function deleteContextStore($workspace, $contextStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteContextStoreWithOptions($workspace, $contextStoreName, $request, $headers, $runtime);
    }

    /**
     * Deletes an API key.
     *
     * @param request - DeleteContextStoreAPIKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteContextStoreAPIKeyResponse
     *
     * @param string                          $workspace
     * @param string                          $contextStoreName
     * @param string                          $name
     * @param DeleteContextStoreAPIKeyRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteContextStoreAPIKeyResponse
     */
    public function deleteContextStoreAPIKeyWithOptions($workspace, $contextStoreName, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteContextStoreAPIKey',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '/apikey/' . Url::percentEncode($name) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteContextStoreAPIKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an API key.
     *
     * @param request - DeleteContextStoreAPIKeyRequest
     *
     * @returns DeleteContextStoreAPIKeyResponse
     *
     * @param string                          $workspace
     * @param string                          $contextStoreName
     * @param string                          $name
     * @param DeleteContextStoreAPIKeyRequest $request
     *
     * @return DeleteContextStoreAPIKeyResponse
     */
    public function deleteContextStoreAPIKey($workspace, $contextStoreName, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteContextStoreAPIKeyWithOptions($workspace, $contextStoreName, $name, $request, $headers, $runtime);
    }

    /**
     * Deletes multiple contexts.
     *
     * @param request - DeleteContextsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteContextsResponse
     *
     * @param string                $workspace
     * @param string                $contextStoreName
     * @param DeleteContextsRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteContextsResponse
     */
    public function deleteContextsWithOptions($workspace, $contextStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contextIds) {
            @$query['contextIds'] = $request->contextIds;
        }

        if (null !== $request->filter) {
            @$query['filter'] = $request->filter;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteContexts',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '/context',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteContextsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes multiple contexts.
     *
     * @param request - DeleteContextsRequest
     *
     * @returns DeleteContextsResponse
     *
     * @param string                $workspace
     * @param string                $contextStoreName
     * @param DeleteContextsRequest $request
     *
     * @return DeleteContextsResponse
     */
    public function deleteContexts($workspace, $contextStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteContextsWithOptions($workspace, $contextStoreName, $request, $headers, $runtime);
    }

    /**
     * Deletes a data pipeline.
     *
     * @remarks
     * Deletes a data pipeline in a specified workspace.
     *
     * @param request - DeleteDataPipelineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDataPipelineResponse
     *
     * @param string                    $workspace
     * @param string                    $pipelineName
     * @param DeleteDataPipelineRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteDataPipelineResponse
     */
    public function deleteDataPipelineWithOptions($workspace, $pipelineName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDataPipeline',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/datapipeline/' . Url::percentEncode($pipelineName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDataPipelineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a data pipeline.
     *
     * @remarks
     * Deletes a data pipeline in a specified workspace.
     *
     * @param request - DeleteDataPipelineRequest
     *
     * @returns DeleteDataPipelineResponse
     *
     * @param string                    $workspace
     * @param string                    $pipelineName
     * @param DeleteDataPipelineRequest $request
     *
     * @return DeleteDataPipelineResponse
     */
    public function deleteDataPipeline($workspace, $pipelineName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDataPipelineWithOptions($workspace, $pipelineName, $request, $headers, $runtime);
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
     * @param string               $workspace
     * @param string               $datasetName
     * @param DeleteDatasetRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteDatasetResponse
     */
    public function deleteDatasetWithOptions($workspace, $datasetName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDataset',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/dataset/' . Url::percentEncode($datasetName) . '',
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
     * @param string               $workspace
     * @param string               $datasetName
     * @param DeleteDatasetRequest $request
     *
     * @return DeleteDatasetResponse
     */
    public function deleteDataset($workspace, $datasetName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDatasetWithOptions($workspace, $datasetName, $request, $headers, $runtime);
    }

    /**
     * Deletes a data delivery task.
     *
     * @param request - DeleteDeliveryTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDeliveryTaskResponse
     *
     * @param string                    $taskId
     * @param DeleteDeliveryTaskRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteDeliveryTaskResponse
     */
    public function deleteDeliveryTaskWithOptions($taskId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDeliveryTask',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/delivery-task/' . Url::percentEncode($taskId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDeliveryTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a data delivery task.
     *
     * @param request - DeleteDeliveryTaskRequest
     *
     * @returns DeleteDeliveryTaskResponse
     *
     * @param string                    $taskId
     * @param DeleteDeliveryTaskRequest $request
     *
     * @return DeleteDeliveryTaskResponse
     */
    public function deleteDeliveryTask($taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDeliveryTaskWithOptions($taskId, $request, $headers, $runtime);
    }

    /**
     * Deletes a digital employee.
     *
     * @remarks
     * Deletes a digital employee.
     *
     * @param request - DeleteDigitalEmployeeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDigitalEmployeeResponse
     *
     * @param string                       $name
     * @param DeleteDigitalEmployeeRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteDigitalEmployeeResponse
     */
    public function deleteDigitalEmployeeWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDigitalEmployee',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digital-employee/' . Url::percentEncode($name) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDigitalEmployeeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a digital employee.
     *
     * @remarks
     * Deletes a digital employee.
     *
     * @param request - DeleteDigitalEmployeeRequest
     *
     * @returns DeleteDigitalEmployeeResponse
     *
     * @param string                       $name
     * @param DeleteDigitalEmployeeRequest $request
     *
     * @return DeleteDigitalEmployeeResponse
     */
    public function deleteDigitalEmployee($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDigitalEmployeeWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Deletes a skill.
     *
     * @remarks
     * Deletes a skill.
     *
     * @param request - DeleteDigitalEmployeeSkillRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDigitalEmployeeSkillResponse
     *
     * @param string                            $name
     * @param string                            $skillName
     * @param DeleteDigitalEmployeeSkillRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return DeleteDigitalEmployeeSkillResponse
     */
    public function deleteDigitalEmployeeSkillWithOptions($name, $skillName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDigitalEmployeeSkill',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/skill/' . Url::percentEncode($skillName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDigitalEmployeeSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a skill.
     *
     * @remarks
     * Deletes a skill.
     *
     * @param request - DeleteDigitalEmployeeSkillRequest
     *
     * @returns DeleteDigitalEmployeeSkillResponse
     *
     * @param string                            $name
     * @param string                            $skillName
     * @param DeleteDigitalEmployeeSkillRequest $request
     *
     * @return DeleteDigitalEmployeeSkillResponse
     */
    public function deleteDigitalEmployeeSkill($name, $skillName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDigitalEmployeeSkillWithOptions($name, $skillName, $request, $headers, $runtime);
    }

    /**
     * Deletes an architecture document from the entity profile.
     *
     * @remarks
     * Deletes an architecture document by cognitive dimension and document name, and refreshes the profile summary for the dimension.
     *
     * @param request - DeleteEntityPortraitRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEntityPortraitResponse
     *
     * @param string                      $workspace
     * @param string                      $entityType
     * @param string                      $entityId
     * @param string                      $dimension
     * @param string                      $docSlug
     * @param DeleteEntityPortraitRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteEntityPortraitResponse
     */
    public function deleteEntityPortraitWithOptions($workspace, $entityType, $entityId, $dimension, $docSlug, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteEntityPortrait',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/workspaces/' . Url::percentEncode($workspace) . '/entities/' . Url::percentEncode($entityType) . '/' . Url::percentEncode($entityId) . '/portrait/' . Url::percentEncode($dimension) . '/' . Url::percentEncode($docSlug) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteEntityPortraitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an architecture document from the entity profile.
     *
     * @remarks
     * Deletes an architecture document by cognitive dimension and document name, and refreshes the profile summary for the dimension.
     *
     * @param request - DeleteEntityPortraitRequest
     *
     * @returns DeleteEntityPortraitResponse
     *
     * @param string                      $workspace
     * @param string                      $entityType
     * @param string                      $entityId
     * @param string                      $dimension
     * @param string                      $docSlug
     * @param DeleteEntityPortraitRequest $request
     *
     * @return DeleteEntityPortraitResponse
     */
    public function deleteEntityPortrait($workspace, $entityType, $entityId, $dimension, $docSlug, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteEntityPortraitWithOptions($workspace, $entityType, $entityId, $dimension, $docSlug, $request, $headers, $runtime);
    }

    /**
     * Deletes an EntityStore.
     *
     * @param request - DeleteEntityStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEntityStoreResponse
     *
     * @param string                   $workspaceName
     * @param DeleteEntityStoreRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteEntityStoreResponse
     */
    public function deleteEntityStoreWithOptions($workspaceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteEntityStore',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspaceName) . '/entitystore',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteEntityStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an EntityStore.
     *
     * @param request - DeleteEntityStoreRequest
     *
     * @returns DeleteEntityStoreResponse
     *
     * @param string                   $workspaceName
     * @param DeleteEntityStoreRequest $request
     *
     * @return DeleteEntityStoreResponse
     */
    public function deleteEntityStore($workspaceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteEntityStoreWithOptions($workspaceName, $request, $headers, $runtime);
    }

    /**
     * Deletes an event escalation policy in a specified workspace.
     *
     * @param request - DeleteEscalationPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEscalationPolicyResponse
     *
     * @param string                        $uuid
     * @param DeleteEscalationPolicyRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteEscalationPolicyResponse
     */
    public function deleteEscalationPolicyWithOptions($uuid, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteEscalationPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/escalationPolicies/' . Url::percentEncode($uuid) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteEscalationPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an event escalation policy in a specified workspace.
     *
     * @param request - DeleteEscalationPolicyRequest
     *
     * @returns DeleteEscalationPolicyResponse
     *
     * @param string                        $uuid
     * @param DeleteEscalationPolicyRequest $request
     *
     * @return DeleteEscalationPolicyResponse
     */
    public function deleteEscalationPolicy($uuid, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteEscalationPolicyWithOptions($uuid, $request, $headers, $runtime);
    }

    /**
     * Deletes an evaluation task in a specified workspace.
     *
     * @param request - DeleteEvaluationTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEvaluationTaskResponse
     *
     * @param string                      $workspace
     * @param string                      $taskId
     * @param DeleteEvaluationTaskRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteEvaluationTaskResponse
     */
    public function deleteEvaluationTaskWithOptions($workspace, $taskId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteEvaluationTask',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluation-task/' . Url::percentEncode($workspace) . '/' . Url::percentEncode($taskId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteEvaluationTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an evaluation task in a specified workspace.
     *
     * @param request - DeleteEvaluationTaskRequest
     *
     * @returns DeleteEvaluationTaskResponse
     *
     * @param string                      $workspace
     * @param string                      $taskId
     * @param DeleteEvaluationTaskRequest $request
     *
     * @return DeleteEvaluationTaskResponse
     */
    public function deleteEvaluationTask($workspace, $taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteEvaluationTaskWithOptions($workspace, $taskId, $request, $headers, $runtime);
    }

    /**
     * Deletes an Integration Center policy.
     *
     * @param request - DeleteIntegrationPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteIntegrationPolicyResponse
     *
     * @param string                         $policyId
     * @param DeleteIntegrationPolicyRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteIntegrationPolicyResponse
     */
    public function deleteIntegrationPolicyWithOptions($policyId, $request, $headers, $runtime)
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
            'action' => 'DeleteIntegrationPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies/' . Url::percentEncode($policyId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteIntegrationPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an Integration Center policy.
     *
     * @param request - DeleteIntegrationPolicyRequest
     *
     * @returns DeleteIntegrationPolicyResponse
     *
     * @param string                         $policyId
     * @param DeleteIntegrationPolicyRequest $request
     *
     * @return DeleteIntegrationPolicyResponse
     */
    public function deleteIntegrationPolicy($policyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteIntegrationPolicyWithOptions($policyId, $request, $headers, $runtime);
    }

    /**
     * Deletes a collection credential in a specified workspace. After the credential is deleted, its name cannot be reused during the lifecycle of the workspace.
     *
     * @remarks
     * *Before deleting the credential, switch all collection agents that use this credential to another valid credential and verify that data reporting is normal.** After the deletion takes effect, collection agents that use the original credential fail authentication.
     * A workspace must retain at least one valid credential. If the default credential is deleted, the system sets the earliest created valid credential among the remaining ones as the default credential. You can call `ListLicenseKeys` to check `isDefault`.
     *
     * @param request - DeleteLicenseKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteLicenseKeyResponse
     *
     * @param string                  $workspace
     * @param string                  $keyName
     * @param DeleteLicenseKeyRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteLicenseKeyResponse
     */
    public function deleteLicenseKeyWithOptions($workspace, $keyName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteLicenseKey',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/licensekeys/' . Url::percentEncode($keyName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteLicenseKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a collection credential in a specified workspace. After the credential is deleted, its name cannot be reused during the lifecycle of the workspace.
     *
     * @remarks
     * *Before deleting the credential, switch all collection agents that use this credential to another valid credential and verify that data reporting is normal.** After the deletion takes effect, collection agents that use the original credential fail authentication.
     * A workspace must retain at least one valid credential. If the default credential is deleted, the system sets the earliest created valid credential among the remaining ones as the default credential. You can call `ListLicenseKeys` to check `isDefault`.
     *
     * @param request - DeleteLicenseKeyRequest
     *
     * @returns DeleteLicenseKeyResponse
     *
     * @param string                  $workspace
     * @param string                  $keyName
     * @param DeleteLicenseKeyRequest $request
     *
     * @return DeleteLicenseKeyResponse
     */
    public function deleteLicenseKey($workspace, $keyName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteLicenseKeyWithOptions($workspace, $keyName, $request, $headers, $runtime);
    }

    /**
     * Deletes a silence policy.
     *
     * @remarks
     * Deletes a specified silence policy. After the deletion succeeds, the service refreshes the runtime cache through asynchronous messages. Therefore, events may still be processed according to the pre-deletion policy for a short period. If the specified silence policy does not exist, ResourceNotFound is returned.
     *
     * @param request - DeleteMaintainWindowRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMaintainWindowResponse
     *
     * @param string                      $maintainWindowId
     * @param DeleteMaintainWindowRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteMaintainWindowResponse
     */
    public function deleteMaintainWindowWithOptions($maintainWindowId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMaintainWindow',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/maintainWindows/' . Url::percentEncode($maintainWindowId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteMaintainWindowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a silence policy.
     *
     * @remarks
     * Deletes a specified silence policy. After the deletion succeeds, the service refreshes the runtime cache through asynchronous messages. Therefore, events may still be processed according to the pre-deletion policy for a short period. If the specified silence policy does not exist, ResourceNotFound is returned.
     *
     * @param request - DeleteMaintainWindowRequest
     *
     * @returns DeleteMaintainWindowResponse
     *
     * @param string                      $maintainWindowId
     * @param DeleteMaintainWindowRequest $request
     *
     * @return DeleteMaintainWindowResponse
     */
    public function deleteMaintainWindow($maintainWindowId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteMaintainWindowWithOptions($maintainWindowId, $request, $headers, $runtime);
    }

    /**
     * Accepts the deletion request for a specified managed Collector and asynchronously cleans up the workloads and private network ingress of the instance.
     *
     * @remarks
     * Accepts the deletion request for a specified managed Collector and asynchronously cleans up the workloads and private network ingress of the instance.
     *
     * @param request - DeleteManagedCollectorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteManagedCollectorResponse
     *
     * @param string                        $workspace
     * @param string                        $collectorId
     * @param DeleteManagedCollectorRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteManagedCollectorResponse
     */
    public function deleteManagedCollectorWithOptions($workspace, $collectorId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteManagedCollector',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/managedcollector/' . Url::percentEncode($collectorId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteManagedCollectorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Accepts the deletion request for a specified managed Collector and asynchronously cleans up the workloads and private network ingress of the instance.
     *
     * @remarks
     * Accepts the deletion request for a specified managed Collector and asynchronously cleans up the workloads and private network ingress of the instance.
     *
     * @param request - DeleteManagedCollectorRequest
     *
     * @returns DeleteManagedCollectorResponse
     *
     * @param string                        $workspace
     * @param string                        $collectorId
     * @param DeleteManagedCollectorRequest $request
     *
     * @return DeleteManagedCollectorResponse
     */
    public function deleteManagedCollector($workspace, $collectorId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteManagedCollectorWithOptions($workspace, $collectorId, $request, $headers, $runtime);
    }

    /**
     * Deletes memories by filter attributes. At least one filter attribute must be specified. If no filter attributes are specified, a validation error is returned.
     *
     * @param request - DeleteMemoriesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMemoriesResponse
     *
     * @param string                $workspace
     * @param string                $memoryStoreName
     * @param DeleteMemoriesRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteMemoriesResponse
     */
    public function deleteMemoriesWithOptions($workspace, $memoryStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentId) {
            @$query['agentId'] = $request->agentId;
        }

        if (null !== $request->appId) {
            @$query['appId'] = $request->appId;
        }

        if (null !== $request->runId) {
            @$query['runId'] = $request->runId;
        }

        if (null !== $request->userId) {
            @$query['userId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMemories',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/memorystore/' . Url::percentEncode($memoryStoreName) . '/memory',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteMemoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes memories by filter attributes. At least one filter attribute must be specified. If no filter attributes are specified, a validation error is returned.
     *
     * @param request - DeleteMemoriesRequest
     *
     * @returns DeleteMemoriesResponse
     *
     * @param string                $workspace
     * @param string                $memoryStoreName
     * @param DeleteMemoriesRequest $request
     *
     * @return DeleteMemoriesResponse
     */
    public function deleteMemories($workspace, $memoryStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteMemoriesWithOptions($workspace, $memoryStoreName, $request, $headers, $runtime);
    }

    /**
     * Deletes a single memory.
     *
     * @param request - DeleteMemoryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMemoryResponse
     *
     * @param string              $workspace
     * @param string              $memoryStoreName
     * @param string              $memoryId
     * @param DeleteMemoryRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return DeleteMemoryResponse
     */
    public function deleteMemoryWithOptions($workspace, $memoryStoreName, $memoryId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteMemory',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/memorystore/' . Url::percentEncode($memoryStoreName) . '/memory/' . Url::percentEncode($memoryId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteMemoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a single memory.
     *
     * @param request - DeleteMemoryRequest
     *
     * @returns DeleteMemoryResponse
     *
     * @param string              $workspace
     * @param string              $memoryStoreName
     * @param string              $memoryId
     * @param DeleteMemoryRequest $request
     *
     * @return DeleteMemoryResponse
     */
    public function deleteMemory($workspace, $memoryStoreName, $memoryId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteMemoryWithOptions($workspace, $memoryStoreName, $memoryId, $request, $headers, $runtime);
    }

    /**
     * Deletes a memory store.
     *
     * @param request - DeleteMemoryStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMemoryStoreResponse
     *
     * @param string                   $workspace
     * @param string                   $memoryStoreName
     * @param DeleteMemoryStoreRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteMemoryStoreResponse
     */
    public function deleteMemoryStoreWithOptions($workspace, $memoryStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteMemoryStore',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/memorystore/' . Url::percentEncode($memoryStoreName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteMemoryStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a memory store.
     *
     * @param request - DeleteMemoryStoreRequest
     *
     * @returns DeleteMemoryStoreResponse
     *
     * @param string                   $workspace
     * @param string                   $memoryStoreName
     * @param DeleteMemoryStoreRequest $request
     *
     * @return DeleteMemoryStoreResponse
     */
    public function deleteMemoryStore($workspace, $memoryStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteMemoryStoreWithOptions($workspace, $memoryStoreName, $request, $headers, $runtime);
    }

    /**
     * Deletes a mission with the specified name.
     *
     * @param request - DeleteMissionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMissionResponse
     *
     * @param string               $name
     * @param DeleteMissionRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteMissionResponse
     */
    public function deleteMissionWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteMission',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/mission/' . Url::percentEncode($name) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteMissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a mission with the specified name.
     *
     * @param request - DeleteMissionRequest
     *
     * @returns DeleteMissionResponse
     *
     * @param string               $name
     * @param DeleteMissionRequest $request
     *
     * @return DeleteMissionResponse
     */
    public function deleteMission($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteMissionWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Deletes a notification policy in a specified workspace. After the policy is deleted, it no longer sends notifications for subscribed events.
     *
     * @remarks
     * Deletes a notification policy by specifying the workspace and UUID. Returns a success flag to indicate the deletion result and the UUID of the deleted policy.
     *
     * @param request - DeleteNotifyPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNotifyPolicyResponse
     *
     * @param DeleteNotifyPolicyRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteNotifyPolicyResponse
     */
    public function deleteNotifyPolicyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->uuid) {
            @$query['uuid'] = $request->uuid;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteNotifyPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/eventbase/notify-policy',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteNotifyPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a notification policy in a specified workspace. After the policy is deleted, it no longer sends notifications for subscribed events.
     *
     * @remarks
     * Deletes a notification policy by specifying the workspace and UUID. Returns a success flag to indicate the deletion result and the UUID of the deleted policy.
     *
     * @param request - DeleteNotifyPolicyRequest
     *
     * @returns DeleteNotifyPolicyResponse
     *
     * @param DeleteNotifyPolicyRequest $request
     *
     * @return DeleteNotifyPolicyResponse
     */
    public function deleteNotifyPolicy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteNotifyPolicyWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes a notification policy.
     *
     * @param request - DeleteNotifyStrategyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteNotifyStrategyResponse
     *
     * @param string                      $notifyStrategyId
     * @param DeleteNotifyStrategyRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteNotifyStrategyResponse
     */
    public function deleteNotifyStrategyWithOptions($notifyStrategyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteNotifyStrategy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/notifyStrategies/' . Url::percentEncode($notifyStrategyId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteNotifyStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a notification policy.
     *
     * @param request - DeleteNotifyStrategyRequest
     *
     * @returns DeleteNotifyStrategyResponse
     *
     * @param string                      $notifyStrategyId
     * @param DeleteNotifyStrategyRequest $request
     *
     * @return DeleteNotifyStrategyResponse
     */
    public function deleteNotifyStrategy($notifyStrategyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteNotifyStrategyWithOptions($notifyStrategyId, $request, $headers, $runtime);
    }

    /**
     * Deletes an on-call schedule.
     *
     * @remarks
     * Creates an on-call schedule.
     *
     * @param tmpReq - DeleteOncallSchedulesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteOncallSchedulesResponse
     *
     * @param DeleteOncallSchedulesRequest $tmpReq
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteOncallSchedulesResponse
     */
    public function deleteOncallSchedulesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteOncallSchedulesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->oncallScheduleIds) {
            $request->oncallScheduleIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->oncallScheduleIds, 'oncallScheduleIds', 'json');
        }

        $query = [];
        if (null !== $request->oncallScheduleIdsShrink) {
            @$query['oncallScheduleIds'] = $request->oncallScheduleIdsShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteOncallSchedules',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/oncallSchedule',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteOncallSchedulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an on-call schedule.
     *
     * @remarks
     * Creates an on-call schedule.
     *
     * @param request - DeleteOncallSchedulesRequest
     *
     * @returns DeleteOncallSchedulesResponse
     *
     * @param DeleteOncallSchedulesRequest $request
     *
     * @return DeleteOncallSchedulesResponse
     */
    public function deleteOncallSchedules($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteOncallSchedulesWithOptions($request, $headers, $runtime);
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
     * @param string                $workspace
     * @param string                $pipelineName
     * @param DeletePipelineRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return DeletePipelineResponse
     */
    public function deletePipelineWithOptions($workspace, $pipelineName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeletePipeline',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/pipeline/' . Url::percentEncode($pipelineName) . '',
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
     * @param string                $workspace
     * @param string                $pipelineName
     * @param DeletePipelineRequest $request
     *
     * @return DeletePipelineResponse
     */
    public function deletePipeline($workspace, $pipelineName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deletePipelineWithOptions($workspace, $pipelineName, $request, $headers, $runtime);
    }

    /**
     * Deletes a Prometheus instance.
     *
     * @remarks
     * Deletes a Prometheus instance.
     *
     * @param request - DeletePrometheusInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeletePrometheusInstanceResponse
     *
     * @param string                          $prometheusInstanceId
     * @param DeletePrometheusInstanceRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return DeletePrometheusInstanceResponse
     */
    public function deletePrometheusInstanceWithOptions($prometheusInstanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeletePrometheusInstance',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-instances/' . Url::percentEncode($prometheusInstanceId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeletePrometheusInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Prometheus instance.
     *
     * @remarks
     * Deletes a Prometheus instance.
     *
     * @param request - DeletePrometheusInstanceRequest
     *
     * @returns DeletePrometheusInstanceResponse
     *
     * @param string                          $prometheusInstanceId
     * @param DeletePrometheusInstanceRequest $request
     *
     * @return DeletePrometheusInstanceResponse
     */
    public function deletePrometheusInstance($prometheusInstanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deletePrometheusInstanceWithOptions($prometheusInstanceId, $request, $headers, $runtime);
    }

    /**
     * Deletes a Prometheus view instance.
     *
     * @remarks
     * Deletes a Prometheus view instance.
     *
     * @param request - DeletePrometheusViewRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeletePrometheusViewResponse
     *
     * @param string                      $prometheusViewId
     * @param DeletePrometheusViewRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeletePrometheusViewResponse
     */
    public function deletePrometheusViewWithOptions($prometheusViewId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeletePrometheusView',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-views/' . Url::percentEncode($prometheusViewId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeletePrometheusViewResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Prometheus view instance.
     *
     * @remarks
     * Deletes a Prometheus view instance.
     *
     * @param request - DeletePrometheusViewRequest
     *
     * @returns DeletePrometheusViewResponse
     *
     * @param string                      $prometheusViewId
     * @param DeletePrometheusViewRequest $request
     *
     * @return DeletePrometheusViewResponse
     */
    public function deletePrometheusView($prometheusViewId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deletePrometheusViewWithOptions($prometheusViewId, $request, $headers, $runtime);
    }

    /**
     * Deletes a Prometheus virtual instance by virtual instance ID.
     *
     * @param request - DeletePrometheusVirtualInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeletePrometheusVirtualInstanceResponse
     *
     * @param string                                 $prometheusInstanceId
     * @param DeletePrometheusVirtualInstanceRequest $request
     * @param string[]                               $headers
     * @param RuntimeOptions                         $runtime
     *
     * @return DeletePrometheusVirtualInstanceResponse
     */
    public function deletePrometheusVirtualInstanceWithOptions($prometheusInstanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeletePrometheusVirtualInstance',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/virtual-instances/' . Url::percentEncode($prometheusInstanceId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeletePrometheusVirtualInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Prometheus virtual instance by virtual instance ID.
     *
     * @param request - DeletePrometheusVirtualInstanceRequest
     *
     * @returns DeletePrometheusVirtualInstanceResponse
     *
     * @param string                                 $prometheusInstanceId
     * @param DeletePrometheusVirtualInstanceRequest $request
     *
     * @return DeletePrometheusVirtualInstanceResponse
     */
    public function deletePrometheusVirtualInstance($prometheusInstanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deletePrometheusVirtualInstanceWithOptions($prometheusInstanceId, $request, $headers, $runtime);
    }

    /**
     * Deletes RUM symbol files.
     *
     * @param request - DeleteRumSymbolFilesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteRumSymbolFilesResponse
     *
     * @param DeleteRumSymbolFilesRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteRumSymbolFilesResponse
     */
    public function deleteRumSymbolFilesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->filePaths) {
            @$body['filePaths'] = $request->filePaths;
        }

        if (null !== $request->serviceId) {
            @$body['serviceId'] = $request->serviceId;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteRumSymbolFiles',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/rum/symbolFiles/delete',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteRumSymbolFilesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes RUM symbol files.
     *
     * @param request - DeleteRumSymbolFilesRequest
     *
     * @returns DeleteRumSymbolFilesResponse
     *
     * @param DeleteRumSymbolFilesRequest $request
     *
     * @return DeleteRumSymbolFilesResponse
     */
    public function deleteRumSymbolFiles($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteRumSymbolFilesWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes the application observability service.
     *
     * @param request - DeleteServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteServiceResponse
     *
     * @param string               $workspace
     * @param string               $serviceId
     * @param DeleteServiceRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteServiceResponse
     */
    public function deleteServiceWithOptions($workspace, $serviceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dryRun) {
            @$query['dryRun'] = $request->dryRun;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteService',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/service/' . Url::percentEncode($serviceId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the application observability service.
     *
     * @param request - DeleteServiceRequest
     *
     * @returns DeleteServiceResponse
     *
     * @param string               $workspace
     * @param string               $serviceId
     * @param DeleteServiceRequest $request
     *
     * @return DeleteServiceResponse
     */
    public function deleteService($workspace, $serviceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteServiceWithOptions($workspace, $serviceId, $request, $headers, $runtime);
    }

    /**
     * Deletes an application observability instance.
     *
     * @param request - DeleteServiceObservabilityRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteServiceObservabilityResponse
     *
     * @param string                            $workspace
     * @param string                            $type
     * @param DeleteServiceObservabilityRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return DeleteServiceObservabilityResponse
     */
    public function deleteServiceObservabilityWithOptions($workspace, $type, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteServiceObservability',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/service-observability/' . Url::percentEncode($type) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteServiceObservabilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an application observability instance.
     *
     * @param request - DeleteServiceObservabilityRequest
     *
     * @returns DeleteServiceObservabilityResponse
     *
     * @param string                            $workspace
     * @param string                            $type
     * @param DeleteServiceObservabilityRequest $request
     *
     * @return DeleteServiceObservabilityResponse
     */
    public function deleteServiceObservability($workspace, $type, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteServiceObservabilityWithOptions($workspace, $type, $request, $headers, $runtime);
    }

    /**
     * Deletes a service association entry.
     *
     * @remarks
     * Deletes an existing service association entry.
     *
     * @param request - DeleteServiceRecordRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteServiceRecordResponse
     *
     * @param string                     $workspace
     * @param string                     $serviceId
     * @param DeleteServiceRecordRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteServiceRecordResponse
     */
    public function deleteServiceRecordWithOptions($workspace, $serviceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->recordType) {
            @$query['recordType'] = $request->recordType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteServiceRecord',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/service/' . Url::percentEncode($serviceId) . '/record',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteServiceRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a service association entry.
     *
     * @remarks
     * Deletes an existing service association entry.
     *
     * @param request - DeleteServiceRecordRequest
     *
     * @returns DeleteServiceRecordResponse
     *
     * @param string                     $workspace
     * @param string                     $serviceId
     * @param DeleteServiceRecordRequest $request
     *
     * @return DeleteServiceRecordResponse
     */
    public function deleteServiceRecord($workspace, $serviceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteServiceRecordWithOptions($workspace, $serviceId, $request, $headers, $runtime);
    }

    /**
     * Deletes a ServiceTask under a specified application.
     *
     * @remarks
     * Deletes a specified service task by task ID.
     * heapdump: also deletes the corresponding heap dump record.
     * LiveDebug: synchronously updates the live_debug aggregation configuration on ConfigServer after the task record is deleted.
     *
     * @param request - DeleteServiceTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteServiceTaskResponse
     *
     * @param string                   $workspace
     * @param string                   $serviceId
     * @param string                   $taskId
     * @param DeleteServiceTaskRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteServiceTaskResponse
     */
    public function deleteServiceTaskWithOptions($workspace, $serviceId, $taskId, $request, $headers, $runtime)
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
            'action' => 'DeleteServiceTask',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/serviceTask/' . Url::percentEncode($workspace) . '/' . Url::percentEncode($serviceId) . '/task/' . Url::percentEncode($taskId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteServiceTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a ServiceTask under a specified application.
     *
     * @remarks
     * Deletes a specified service task by task ID.
     * heapdump: also deletes the corresponding heap dump record.
     * LiveDebug: synchronously updates the live_debug aggregation configuration on ConfigServer after the task record is deleted.
     *
     * @param request - DeleteServiceTaskRequest
     *
     * @returns DeleteServiceTaskResponse
     *
     * @param string                   $workspace
     * @param string                   $serviceId
     * @param string                   $taskId
     * @param DeleteServiceTaskRequest $request
     *
     * @return DeleteServiceTaskResponse
     */
    public function deleteServiceTask($workspace, $serviceId, $taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteServiceTaskWithOptions($workspace, $serviceId, $taskId, $request, $headers, $runtime);
    }

    /**
     * Deletes a specified site monitoring task by task ID.
     *
     * @param request - DeleteSiteMonitorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSiteMonitorResponse
     *
     * @param string                   $taskId
     * @param DeleteSiteMonitorRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteSiteMonitorResponse
     */
    public function deleteSiteMonitorWithOptions($taskId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteSiteMonitor',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/sitemonitor/' . Url::percentEncode($taskId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteSiteMonitorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified site monitoring task by task ID.
     *
     * @param request - DeleteSiteMonitorRequest
     *
     * @returns DeleteSiteMonitorResponse
     *
     * @param string                   $taskId
     * @param DeleteSiteMonitorRequest $request
     *
     * @return DeleteSiteMonitorResponse
     */
    public function deleteSiteMonitor($taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteSiteMonitorWithOptions($taskId, $request, $headers, $runtime);
    }

    /**
     * Deletes a subscription.
     *
     * @param request - DeleteSubscriptionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSubscriptionResponse
     *
     * @param string                    $subscriptionId
     * @param DeleteSubscriptionRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteSubscriptionResponse
     */
    public function deleteSubscriptionWithOptions($subscriptionId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteSubscription',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/subscriptions/' . Url::percentEncode($subscriptionId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteSubscriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a subscription.
     *
     * @param request - DeleteSubscriptionRequest
     *
     * @returns DeleteSubscriptionResponse
     *
     * @param string                    $subscriptionId
     * @param DeleteSubscriptionRequest $request
     *
     * @return DeleteSubscriptionResponse
     */
    public function deleteSubscription($subscriptionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteSubscriptionWithOptions($subscriptionId, $request, $headers, $runtime);
    }

    /**
     * Deletes the specified subscription and notification policy based on the workspace identifier and policy UUID.
     *
     * @param request - DeleteSubscriptionAndNotifyStrategyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSubscriptionAndNotifyStrategyResponse
     *
     * @param DeleteSubscriptionAndNotifyStrategyRequest $request
     * @param string[]                                   $headers
     * @param RuntimeOptions                             $runtime
     *
     * @return DeleteSubscriptionAndNotifyStrategyResponse
     */
    public function deleteSubscriptionAndNotifyStrategyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->uuid) {
            @$query['uuid'] = $request->uuid;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteSubscriptionAndNotifyStrategy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/eventbase/strategy/subscription-and-notify/deleteV2',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteSubscriptionAndNotifyStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the specified subscription and notification policy based on the workspace identifier and policy UUID.
     *
     * @param request - DeleteSubscriptionAndNotifyStrategyRequest
     *
     * @returns DeleteSubscriptionAndNotifyStrategyResponse
     *
     * @param DeleteSubscriptionAndNotifyStrategyRequest $request
     *
     * @return DeleteSubscriptionAndNotifyStrategyResponse
     */
    public function deleteSubscriptionAndNotifyStrategy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteSubscriptionAndNotifyStrategyWithOptions($request, $headers, $runtime);
    }

    /**
     * Deletes a session.
     *
     * @remarks
     * Deletes a session.
     *
     * @param request - DeleteThreadRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteThreadResponse
     *
     * @param string              $name
     * @param string              $threadId
     * @param DeleteThreadRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return DeleteThreadResponse
     */
    public function deleteThreadWithOptions($name, $threadId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteThread',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/thread/' . Url::percentEncode($threadId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteThreadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a session.
     *
     * @remarks
     * Deletes a session.
     *
     * @param request - DeleteThreadRequest
     *
     * @returns DeleteThreadResponse
     *
     * @param string              $name
     * @param string              $threadId
     * @param DeleteThreadRequest $request
     *
     * @return DeleteThreadResponse
     */
    public function deleteThread($name, $threadId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteThreadWithOptions($name, $threadId, $request, $headers, $runtime);
    }

    /**
     * Deletes an event processing flow.
     *
     * @remarks
     * Deletes an event processing flow by ID.
     *
     * @param request - DeleteTransformerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteTransformerResponse
     *
     * @param string                   $transformerId
     * @param DeleteTransformerRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteTransformerResponse
     */
    public function deleteTransformerWithOptions($transformerId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteTransformer',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/transformers/' . Url::percentEncode($transformerId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteTransformerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an event processing flow.
     *
     * @remarks
     * Deletes an event processing flow by ID.
     *
     * @param request - DeleteTransformerRequest
     *
     * @returns DeleteTransformerResponse
     *
     * @param string                   $transformerId
     * @param DeleteTransformerRequest $request
     *
     * @return DeleteTransformerResponse
     */
    public function deleteTransformer($transformerId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteTransformerWithOptions($transformerId, $request, $headers, $runtime);
    }

    /**
     * Deletes a Umodel configuration.
     *
     * @remarks
     * Deletes a Umodel from a specified workspace.
     *
     * @param request - DeleteUmodelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteUmodelResponse
     *
     * @param string              $workspace
     * @param DeleteUmodelRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return DeleteUmodelResponse
     */
    public function deleteUmodelWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteUmodel',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/umodel',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteUmodelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Umodel configuration.
     *
     * @remarks
     * Deletes a Umodel from a specified workspace.
     *
     * @param request - DeleteUmodelRequest
     *
     * @returns DeleteUmodelResponse
     *
     * @param string              $workspace
     * @param DeleteUmodelRequest $request
     *
     * @return DeleteUmodelResponse
     */
    public function deleteUmodel($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteUmodelWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Deletes a public Umodel schema reference.
     *
     * @param request - DeleteUmodelCommonSchemaRefRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteUmodelCommonSchemaRefResponse
     *
     * @param string                             $workspace
     * @param DeleteUmodelCommonSchemaRefRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return DeleteUmodelCommonSchemaRefResponse
     */
    public function deleteUmodelCommonSchemaRefWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->group) {
            @$query['group'] = $request->group;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteUmodelCommonSchemaRef',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/umodel/common-schema-ref',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteUmodelCommonSchemaRefResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a public Umodel schema reference.
     *
     * @param request - DeleteUmodelCommonSchemaRefRequest
     *
     * @returns DeleteUmodelCommonSchemaRefResponse
     *
     * @param string                             $workspace
     * @param DeleteUmodelCommonSchemaRefRequest $request
     *
     * @return DeleteUmodelCommonSchemaRefResponse
     */
    public function deleteUmodelCommonSchemaRef($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteUmodelCommonSchemaRefWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Deletes Umodel elements.
     *
     * @remarks
     * Deletes Umodel data in a specified workspace.
     *
     * @param request - DeleteUmodelDataRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteUmodelDataResponse
     *
     * @param string                  $workspace
     * @param DeleteUmodelDataRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteUmodelDataResponse
     */
    public function deleteUmodelDataWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->domain) {
            @$query['domain'] = $request->domain;
        }

        if (null !== $request->dryRun) {
            @$query['dryRun'] = $request->dryRun;
        }

        if (null !== $request->kind) {
            @$query['kind'] = $request->kind;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteUmodelData',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/umodel/data',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteUmodelDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes Umodel elements.
     *
     * @remarks
     * Deletes Umodel data in a specified workspace.
     *
     * @param request - DeleteUmodelDataRequest
     *
     * @returns DeleteUmodelDataResponse
     *
     * @param string                  $workspace
     * @param DeleteUmodelDataRequest $request
     *
     * @return DeleteUmodelDataResponse
     */
    public function deleteUmodelData($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteUmodelDataWithOptions($workspace, $request, $headers, $runtime);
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
     * @param string                 $workspaceName
     * @param DeleteWorkspaceRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteWorkspaceResponse
     */
    public function deleteWorkspaceWithOptions($workspaceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteWorkspace',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspaceName) . '',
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
     * @param string                 $workspaceName
     * @param DeleteWorkspaceRequest $request
     *
     * @return DeleteWorkspaceResponse
     */
    public function deleteWorkspace($workspaceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteWorkspaceWithOptions($workspaceName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the regions that support internal network probing.
     *
     * @param request - DescribeIntranetRegionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeIntranetRegionsResponse
     *
     * @param DescribeIntranetRegionsRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeIntranetRegionsResponse
     */
    public function describeIntranetRegionsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeIntranetRegions',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/synthetics/intranet/regions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeIntranetRegionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the regions that support internal network probing.
     *
     * @param request - DescribeIntranetRegionsRequest
     *
     * @returns DescribeIntranetRegionsResponse
     *
     * @param DescribeIntranetRegionsRequest $request
     *
     * @return DescribeIntranetRegionsResponse
     */
    public function describeIntranetRegions($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeIntranetRegionsWithOptions($request, $headers, $runtime);
    }

    /**
     * Previews the monitoring metrics data within a specified time range.
     *
     * @param request - DescribeMetricDataForAlertPreviewRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMetricDataForAlertPreviewResponse
     *
     * @param DescribeMetricDataForAlertPreviewRequest $request
     * @param string[]                                 $headers
     * @param RuntimeOptions                           $runtime
     *
     * @return DescribeMetricDataForAlertPreviewResponse
     */
    public function describeMetricDataForAlertPreviewWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->comparator) {
            @$query['comparator'] = $request->comparator;
        }

        if (null !== $request->conditionConfig) {
            @$query['conditionConfig'] = $request->conditionConfig;
        }

        if (null !== $request->datasource) {
            @$query['datasource'] = $request->datasource;
        }

        if (null !== $request->datasourceConfig) {
            @$query['datasourceConfig'] = $request->datasourceConfig;
        }

        if (null !== $request->direction) {
            @$query['direction'] = $request->direction;
        }

        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->forecastHorizonSecs) {
            @$query['forecastHorizonSecs'] = $request->forecastHorizonSecs;
        }

        if (null !== $request->limit) {
            @$query['limit'] = $request->limit;
        }

        if (null !== $request->previewAction) {
            @$query['previewAction'] = $request->previewAction;
        }

        if (null !== $request->query) {
            @$query['query'] = $request->query;
        }

        if (null !== $request->queryConfig) {
            @$query['queryConfig'] = $request->queryConfig;
        }

        if (null !== $request->queryIndex) {
            @$query['queryIndex'] = $request->queryIndex;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        if (null !== $request->threshold) {
            @$query['threshold'] = $request->threshold;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMetricDataForAlertPreview',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/metric/preview/list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeMetricDataForAlertPreviewResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Previews the monitoring metrics data within a specified time range.
     *
     * @param request - DescribeMetricDataForAlertPreviewRequest
     *
     * @returns DescribeMetricDataForAlertPreviewResponse
     *
     * @param DescribeMetricDataForAlertPreviewRequest $request
     *
     * @return DescribeMetricDataForAlertPreviewResponse
     */
    public function describeMetricDataForAlertPreview($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeMetricDataForAlertPreviewWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries metadata.
     *
     * @remarks
     * Queries the details of monitoring metrics metadata in CloudMonitor.
     *
     * @param tmpReq - DescribeMetricMetaListRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMetricMetaListResponse
     *
     * @param DescribeMetricMetaListRequest $tmpReq
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeMetricMetaListResponse
     */
    public function describeMetricMetaListWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DescribeMetricMetaListShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->labels) {
            $request->labelsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labels, 'labels', 'json');
        }

        $query = [];
        if (null !== $request->aliyunLang) {
            @$query['aliyunLang'] = $request->aliyunLang;
        }

        if (null !== $request->category) {
            @$query['category'] = $request->category;
        }

        if (null !== $request->keywords) {
            @$query['keywords'] = $request->keywords;
        }

        if (null !== $request->labelsShrink) {
            @$query['labels'] = $request->labelsShrink;
        }

        if (null !== $request->metaFormat) {
            @$query['metaFormat'] = $request->metaFormat;
        }

        if (null !== $request->metricName) {
            @$query['metricName'] = $request->metricName;
        }

        if (null !== $request->namespace) {
            @$query['namespace'] = $request->namespace;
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
            'action' => 'DescribeMetricMetaList',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/describe-metric-meta-list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeMetricMetaListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries metadata.
     *
     * @remarks
     * Queries the details of monitoring metrics metadata in CloudMonitor.
     *
     * @param request - DescribeMetricMetaListRequest
     *
     * @returns DescribeMetricMetaListResponse
     *
     * @param DescribeMetricMetaListRequest $request
     *
     * @return DescribeMetricMetaListResponse
     */
    public function describeMetricMetaList($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeMetricMetaListWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the contacts and webhook notification targets of the current user. You can filter the results by channel type and name, or by address after specifying a channel type.
     *
     * @param request - DescribeNotificationTargetsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNotificationTargetsResponse
     *
     * @param DescribeNotificationTargetsRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeNotificationTargetsResponse
     */
    public function describeNotificationTargetsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->address) {
            @$query['address'] = $request->address;
        }

        if (null !== $request->channelType) {
            @$query['channelType'] = $request->channelType;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeNotificationTargets',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/notificationTargets',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeNotificationTargetsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the contacts and webhook notification targets of the current user. You can filter the results by channel type and name, or by address after specifying a channel type.
     *
     * @param request - DescribeNotificationTargetsRequest
     *
     * @returns DescribeNotificationTargetsResponse
     *
     * @param DescribeNotificationTargetsRequest $request
     *
     * @return DescribeNotificationTargetsResponse
     */
    public function describeNotificationTargets($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeNotificationTargetsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the metrics, system events, and inspection metadata of Alibaba Cloud services, and returns paginated results. You can filter the results by product code, metric namespace, and metric category.
     *
     * @param request - DescribeProductMetaRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeProductMetaResponse
     *
     * @param DescribeProductMetaRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeProductMetaResponse
     */
    public function describeProductMetaWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliyunLang) {
            @$query['aliyunLang'] = $request->aliyunLang;
        }

        if (null !== $request->category) {
            @$query['category'] = $request->category;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->namespace) {
            @$query['namespace'] = $request->namespace;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->productCode) {
            @$query['productCode'] = $request->productCode;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeProductMeta',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/describe-product-meta',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeProductMetaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the metrics, system events, and inspection metadata of Alibaba Cloud services, and returns paginated results. You can filter the results by product code, metric namespace, and metric category.
     *
     * @param request - DescribeProductMetaRequest
     *
     * @returns DescribeProductMetaResponse
     *
     * @param DescribeProductMetaRequest $request
     *
     * @return DescribeProductMetaResponse
     */
    public function describeProductMeta($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeProductMetaWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of regions.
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

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeRegions',
            'version' => '2024-03-30',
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
     * Queries the list of regions.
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
     * Queries the list of security groups available for internal network probing.
     *
     * @param request - DescribeSecurityGroupForIntranetSyntheticRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSecurityGroupForIntranetSyntheticResponse
     *
     * @param DescribeSecurityGroupForIntranetSyntheticRequest $request
     * @param string[]                                         $headers
     * @param RuntimeOptions                                   $runtime
     *
     * @return DescribeSecurityGroupForIntranetSyntheticResponse
     */
    public function describeSecurityGroupForIntranetSyntheticWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeSecurityGroupForIntranetSynthetic',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/synthetics/intranet/securityGroup',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeSecurityGroupForIntranetSyntheticResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of security groups available for internal network probing.
     *
     * @param request - DescribeSecurityGroupForIntranetSyntheticRequest
     *
     * @returns DescribeSecurityGroupForIntranetSyntheticResponse
     *
     * @param DescribeSecurityGroupForIntranetSyntheticRequest $request
     *
     * @return DescribeSecurityGroupForIntranetSyntheticResponse
     */
    public function describeSecurityGroupForIntranetSynthetic($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeSecurityGroupForIntranetSyntheticWithOptions($request, $headers, $runtime);
    }

    /**
     * 获取内网拨测可以使用的VPC列表.
     *
     * @param request - DescribeVpcForIntranetSyntheticRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeVpcForIntranetSyntheticResponse
     *
     * @param DescribeVpcForIntranetSyntheticRequest $request
     * @param string[]                               $headers
     * @param RuntimeOptions                         $runtime
     *
     * @return DescribeVpcForIntranetSyntheticResponse
     */
    public function describeVpcForIntranetSyntheticWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->queryAll) {
            @$query['queryAll'] = $request->queryAll;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->vpcId) {
            @$query['vpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeVpcForIntranetSynthetic',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/synthetics/intranet/vpc',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeVpcForIntranetSyntheticResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 获取内网拨测可以使用的VPC列表.
     *
     * @param request - DescribeVpcForIntranetSyntheticRequest
     *
     * @returns DescribeVpcForIntranetSyntheticResponse
     *
     * @param DescribeVpcForIntranetSyntheticRequest $request
     *
     * @return DescribeVpcForIntranetSyntheticResponse
     */
    public function describeVpcForIntranetSynthetic($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeVpcForIntranetSyntheticWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries a list of vSwitches in a specified region and virtual private cloud (VPC), and returns whether each vSwitch is available for internal network probing.
     *
     * @param request - DescribeVswitchForIntranetSyntheticRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeVswitchForIntranetSyntheticResponse
     *
     * @param DescribeVswitchForIntranetSyntheticRequest $request
     * @param string[]                                   $headers
     * @param RuntimeOptions                             $runtime
     *
     * @return DescribeVswitchForIntranetSyntheticResponse
     */
    public function describeVswitchForIntranetSyntheticWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DescribeVswitchForIntranetSynthetic',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/synthetics/intranet/vswitch',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeVswitchForIntranetSyntheticResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of vSwitches in a specified region and virtual private cloud (VPC), and returns whether each vSwitch is available for internal network probing.
     *
     * @param request - DescribeVswitchForIntranetSyntheticRequest
     *
     * @returns DescribeVswitchForIntranetSyntheticResponse
     *
     * @param DescribeVswitchForIntranetSyntheticRequest $request
     *
     * @return DescribeVswitchForIntranetSyntheticResponse
     */
    public function describeVswitchForIntranetSynthetic($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->describeVswitchForIntranetSyntheticWithOptions($request, $headers, $runtime);
    }

    /**
     * Pauses an integration.
     *
     * @remarks
     * Pauses the integration feature based on the specified integration UUID.
     *
     * @param request - DisableAlertEventIntegrationPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableAlertEventIntegrationPolicyResponse
     *
     * @param string                                    $alertEventIntegrationPolicyId
     * @param DisableAlertEventIntegrationPolicyRequest $request
     * @param string[]                                  $headers
     * @param RuntimeOptions                            $runtime
     *
     * @return DisableAlertEventIntegrationPolicyResponse
     */
    public function disableAlertEventIntegrationPolicyWithOptions($alertEventIntegrationPolicyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableAlertEventIntegrationPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertEventIntegrationPolicies/' . Url::percentEncode($alertEventIntegrationPolicyId) . '/disable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DisableAlertEventIntegrationPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Pauses an integration.
     *
     * @remarks
     * Pauses the integration feature based on the specified integration UUID.
     *
     * @param request - DisableAlertEventIntegrationPolicyRequest
     *
     * @returns DisableAlertEventIntegrationPolicyResponse
     *
     * @param string                                    $alertEventIntegrationPolicyId
     * @param DisableAlertEventIntegrationPolicyRequest $request
     *
     * @return DisableAlertEventIntegrationPolicyResponse
     */
    public function disableAlertEventIntegrationPolicy($alertEventIntegrationPolicyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->disableAlertEventIntegrationPolicyWithOptions($alertEventIntegrationPolicyId, $request, $headers, $runtime);
    }

    /**
     * Disables CloudMonitor 2.0 alert rules.
     *
     * @param tmpReq - DisableAlertRulesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableAlertRulesResponse
     *
     * @param DisableAlertRulesRequest $tmpReq
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DisableAlertRulesResponse
     */
    public function disableAlertRulesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DisableAlertRulesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->alertRuleIds) {
            $request->alertRuleIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->alertRuleIds, 'alertRuleIds', 'json');
        }

        $query = [];
        if (null !== $request->alertRuleIdsShrink) {
            @$query['alertRuleIds'] = $request->alertRuleIdsShrink;
        }

        if (null !== $request->partitionKey) {
            @$query['partitionKey'] = $request->partitionKey;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableAlertRules',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertRules/action/disable',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DisableAlertRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables CloudMonitor 2.0 alert rules.
     *
     * @param request - DisableAlertRulesRequest
     *
     * @returns DisableAlertRulesResponse
     *
     * @param DisableAlertRulesRequest $request
     *
     * @return DisableAlertRulesResponse
     */
    public function disableAlertRules($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->disableAlertRulesWithOptions($request, $headers, $runtime);
    }

    /**
     * Disables the upgrade policy in a specified workspace and returns the ID of the policy upon success.
     *
     * @param request - DisableEscalationPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableEscalationPolicyResponse
     *
     * @param string                         $uuid
     * @param DisableEscalationPolicyRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return DisableEscalationPolicyResponse
     */
    public function disableEscalationPolicyWithOptions($uuid, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableEscalationPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/escalationPolicies/' . Url::percentEncode($uuid) . '/disable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DisableEscalationPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the upgrade policy in a specified workspace and returns the ID of the policy upon success.
     *
     * @param request - DisableEscalationPolicyRequest
     *
     * @returns DisableEscalationPolicyResponse
     *
     * @param string                         $uuid
     * @param DisableEscalationPolicyRequest $request
     *
     * @return DisableEscalationPolicyResponse
     */
    public function disableEscalationPolicy($uuid, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->disableEscalationPolicyWithOptions($uuid, $request, $headers, $runtime);
    }

    /**
     * Pauses a silence policy.
     *
     * @remarks
     * Pauses a specified silence policy. After the pause succeeds, the service refreshes the runtime cache through asynchronous messages. After the refresh is complete, the policy no longer participates in event silencing evaluation, but events may still be processed based on the pre-pause state for a short period. If the specified silence policy does not exist, ResourceNotFound is returned.
     *
     * @param request - DisableMaintainWindowRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableMaintainWindowResponse
     *
     * @param string                       $maintainWindowId
     * @param DisableMaintainWindowRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return DisableMaintainWindowResponse
     */
    public function disableMaintainWindowWithOptions($maintainWindowId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableMaintainWindow',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/maintainWindows/' . Url::percentEncode($maintainWindowId) . '/disable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DisableMaintainWindowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Pauses a silence policy.
     *
     * @remarks
     * Pauses a specified silence policy. After the pause succeeds, the service refreshes the runtime cache through asynchronous messages. After the refresh is complete, the policy no longer participates in event silencing evaluation, but events may still be processed based on the pre-pause state for a short period. If the specified silence policy does not exist, ResourceNotFound is returned.
     *
     * @param request - DisableMaintainWindowRequest
     *
     * @returns DisableMaintainWindowResponse
     *
     * @param string                       $maintainWindowId
     * @param DisableMaintainWindowRequest $request
     *
     * @return DisableMaintainWindowResponse
     */
    public function disableMaintainWindow($maintainWindowId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->disableMaintainWindowWithOptions($maintainWindowId, $request, $headers, $runtime);
    }

    /**
     * Disables a specified notification policy. A disabled policy stops sending notifications but retains all configurations and can be re-enabled.
     *
     * @remarks
     * Disables a notification policy by specifying the workspace and UUID path parameters. Returns the success status and the UUID of the policy.
     *
     * @param request - DisableNotifyPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableNotifyPolicyResponse
     *
     * @param string                     $uuid
     * @param DisableNotifyPolicyRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DisableNotifyPolicyResponse
     */
    public function disableNotifyPolicyWithOptions($uuid, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableNotifyPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/eventbase/notify-policy/' . Url::percentEncode($uuid) . '/disable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DisableNotifyPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables a specified notification policy. A disabled policy stops sending notifications but retains all configurations and can be re-enabled.
     *
     * @remarks
     * Disables a notification policy by specifying the workspace and UUID path parameters. Returns the success status and the UUID of the policy.
     *
     * @param request - DisableNotifyPolicyRequest
     *
     * @returns DisableNotifyPolicyResponse
     *
     * @param string                     $uuid
     * @param DisableNotifyPolicyRequest $request
     *
     * @return DisableNotifyPolicyResponse
     */
    public function disableNotifyPolicy($uuid, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->disableNotifyPolicyWithOptions($uuid, $request, $headers, $runtime);
    }

    /**
     * Pauses a notification policy.
     *
     * @param request - DisableNotifyStrategyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableNotifyStrategyResponse
     *
     * @param string                       $notifyStrategyId
     * @param DisableNotifyStrategyRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return DisableNotifyStrategyResponse
     */
    public function disableNotifyStrategyWithOptions($notifyStrategyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableNotifyStrategy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/notifyStrategies/' . Url::percentEncode($notifyStrategyId) . '/disable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DisableNotifyStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Pauses a notification policy.
     *
     * @param request - DisableNotifyStrategyRequest
     *
     * @returns DisableNotifyStrategyResponse
     *
     * @param string                       $notifyStrategyId
     * @param DisableNotifyStrategyRequest $request
     *
     * @return DisableNotifyStrategyResponse
     */
    public function disableNotifyStrategy($notifyStrategyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->disableNotifyStrategyWithOptions($notifyStrategyId, $request, $headers, $runtime);
    }

    /**
     * Disables a single site monitoring task by task ID and pauses probing for the task.
     *
     * @param request - DisableSiteMonitorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableSiteMonitorResponse
     *
     * @param string                    $taskId
     * @param DisableSiteMonitorRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DisableSiteMonitorResponse
     */
    public function disableSiteMonitorWithOptions($taskId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DisableSiteMonitor',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/disableSiteMonitor/' . Url::percentEncode($taskId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DisableSiteMonitorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables a single site monitoring task by task ID and pauses probing for the task.
     *
     * @param request - DisableSiteMonitorRequest
     *
     * @returns DisableSiteMonitorResponse
     *
     * @param string                    $taskId
     * @param DisableSiteMonitorRequest $request
     *
     * @return DisableSiteMonitorResponse
     */
    public function disableSiteMonitor($taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->disableSiteMonitorWithOptions($taskId, $request, $headers, $runtime);
    }

    /**
     * Disables a subscription.
     *
     * @param request - DisableSubscriptionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableSubscriptionResponse
     *
     * @param string                     $subscriptionId
     * @param DisableSubscriptionRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DisableSubscriptionResponse
     */
    public function disableSubscriptionWithOptions($subscriptionId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableSubscription',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/subscriptions/' . Url::percentEncode($subscriptionId) . '/disable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DisableSubscriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables a subscription.
     *
     * @param request - DisableSubscriptionRequest
     *
     * @returns DisableSubscriptionResponse
     *
     * @param string                     $subscriptionId
     * @param DisableSubscriptionRequest $request
     *
     * @return DisableSubscriptionResponse
     */
    public function disableSubscription($subscriptionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->disableSubscriptionWithOptions($subscriptionId, $request, $headers, $runtime);
    }

    /**
     * Disables the subscription and notification policies in a specified workspace.
     *
     * @param request - DisableSubscriptionAndNotifyStrategyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableSubscriptionAndNotifyStrategyResponse
     *
     * @param string                                      $uuid
     * @param DisableSubscriptionAndNotifyStrategyRequest $request
     * @param string[]                                    $headers
     * @param RuntimeOptions                              $runtime
     *
     * @return DisableSubscriptionAndNotifyStrategyResponse
     */
    public function disableSubscriptionAndNotifyStrategyWithOptions($uuid, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableSubscriptionAndNotifyStrategy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/eventbase/strategy/subscription-and-notify/' . Url::percentEncode($uuid) . '/disable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DisableSubscriptionAndNotifyStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables the subscription and notification policies in a specified workspace.
     *
     * @param request - DisableSubscriptionAndNotifyStrategyRequest
     *
     * @returns DisableSubscriptionAndNotifyStrategyResponse
     *
     * @param string                                      $uuid
     * @param DisableSubscriptionAndNotifyStrategyRequest $request
     *
     * @return DisableSubscriptionAndNotifyStrategyResponse
     */
    public function disableSubscriptionAndNotifyStrategy($uuid, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->disableSubscriptionAndNotifyStrategyWithOptions($uuid, $request, $headers, $runtime);
    }

    /**
     * Disables an event processing flow.
     *
     * @param request - DisableTransformerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableTransformerResponse
     *
     * @param string                    $transformerId
     * @param DisableTransformerRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DisableTransformerResponse
     */
    public function disableTransformerWithOptions($transformerId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableTransformer',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/transformers/' . Url::percentEncode($transformerId) . '/disable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DisableTransformerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables an event processing flow.
     *
     * @param request - DisableTransformerRequest
     *
     * @returns DisableTransformerResponse
     *
     * @param string                    $transformerId
     * @param DisableTransformerRequest $request
     *
     * @return DisableTransformerResponse
     */
    public function disableTransformer($transformerId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->disableTransformerWithOptions($transformerId, $request, $headers, $runtime);
    }

    /**
     * Starts an integration.
     *
     * @remarks
     * Starts an integration based on the specified ID.
     *
     * @param request - EnableAlertEventIntegrationPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableAlertEventIntegrationPolicyResponse
     *
     * @param string                                   $alertEventIntegrationPolicyId
     * @param EnableAlertEventIntegrationPolicyRequest $request
     * @param string[]                                 $headers
     * @param RuntimeOptions                           $runtime
     *
     * @return EnableAlertEventIntegrationPolicyResponse
     */
    public function enableAlertEventIntegrationPolicyWithOptions($alertEventIntegrationPolicyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableAlertEventIntegrationPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertEventIntegrationPolicies/' . Url::percentEncode($alertEventIntegrationPolicyId) . '/enable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return EnableAlertEventIntegrationPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts an integration.
     *
     * @remarks
     * Starts an integration based on the specified ID.
     *
     * @param request - EnableAlertEventIntegrationPolicyRequest
     *
     * @returns EnableAlertEventIntegrationPolicyResponse
     *
     * @param string                                   $alertEventIntegrationPolicyId
     * @param EnableAlertEventIntegrationPolicyRequest $request
     *
     * @return EnableAlertEventIntegrationPolicyResponse
     */
    public function enableAlertEventIntegrationPolicy($alertEventIntegrationPolicyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->enableAlertEventIntegrationPolicyWithOptions($alertEventIntegrationPolicyId, $request, $headers, $runtime);
    }

    /**
     * Enables CloudMonitor 2.0 alert rules.
     *
     * @param tmpReq - EnableAlertRulesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableAlertRulesResponse
     *
     * @param EnableAlertRulesRequest $tmpReq
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return EnableAlertRulesResponse
     */
    public function enableAlertRulesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new EnableAlertRulesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->alertRuleIds) {
            $request->alertRuleIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->alertRuleIds, 'alertRuleIds', 'json');
        }

        $query = [];
        if (null !== $request->alertRuleIdsShrink) {
            @$query['alertRuleIds'] = $request->alertRuleIdsShrink;
        }

        if (null !== $request->partitionKey) {
            @$query['partitionKey'] = $request->partitionKey;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableAlertRules',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertRules/action/enable',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return EnableAlertRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables CloudMonitor 2.0 alert rules.
     *
     * @param request - EnableAlertRulesRequest
     *
     * @returns EnableAlertRulesResponse
     *
     * @param EnableAlertRulesRequest $request
     *
     * @return EnableAlertRulesResponse
     */
    public function enableAlertRules($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->enableAlertRulesWithOptions($request, $headers, $runtime);
    }

    /**
     * Enables an upgrade policy in a workspace by policy ID.
     *
     * @param request - EnableEscalationPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableEscalationPolicyResponse
     *
     * @param string                        $uuid
     * @param EnableEscalationPolicyRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return EnableEscalationPolicyResponse
     */
    public function enableEscalationPolicyWithOptions($uuid, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableEscalationPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/escalationPolicies/' . Url::percentEncode($uuid) . '/enable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return EnableEscalationPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables an upgrade policy in a workspace by policy ID.
     *
     * @param request - EnableEscalationPolicyRequest
     *
     * @returns EnableEscalationPolicyResponse
     *
     * @param string                        $uuid
     * @param EnableEscalationPolicyRequest $request
     *
     * @return EnableEscalationPolicyResponse
     */
    public function enableEscalationPolicy($uuid, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->enableEscalationPolicyWithOptions($uuid, $request, $headers, $runtime);
    }

    /**
     * Enables a silence policy.
     *
     * @remarks
     * Enables a specified silence policy. After the policy is enabled, the service refreshes the runtime cache through asynchronous messages. After the refresh is complete, events that hit the filter conditions of the policy and fall within the effective period do not trigger notifications. However, events may still be processed based on the pre-enablement state for a short period. If the specified silence policy does not exist, ResourceNotFound is returned.
     *
     * @param request - EnableMaintainWindowRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableMaintainWindowResponse
     *
     * @param string                      $maintainWindowId
     * @param EnableMaintainWindowRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return EnableMaintainWindowResponse
     */
    public function enableMaintainWindowWithOptions($maintainWindowId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableMaintainWindow',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/maintainWindows/' . Url::percentEncode($maintainWindowId) . '/enable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return EnableMaintainWindowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables a silence policy.
     *
     * @remarks
     * Enables a specified silence policy. After the policy is enabled, the service refreshes the runtime cache through asynchronous messages. After the refresh is complete, events that hit the filter conditions of the policy and fall within the effective period do not trigger notifications. However, events may still be processed based on the pre-enablement state for a short period. If the specified silence policy does not exist, ResourceNotFound is returned.
     *
     * @param request - EnableMaintainWindowRequest
     *
     * @returns EnableMaintainWindowResponse
     *
     * @param string                      $maintainWindowId
     * @param EnableMaintainWindowRequest $request
     *
     * @return EnableMaintainWindowResponse
     */
    public function enableMaintainWindow($maintainWindowId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->enableMaintainWindowWithOptions($maintainWindowId, $request, $headers, $runtime);
    }

    /**
     * Enables a disabled notification policy in a specified workspace. After the policy is enabled, it resumes sending notifications for subscribed events.
     *
     * @remarks
     * Enables a notification policy by specifying the workspace and UUID as path parameters. Returns the success status and the UUID of the policy.
     *
     * @param request - EnableNotifyPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableNotifyPolicyResponse
     *
     * @param string                    $uuid
     * @param EnableNotifyPolicyRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return EnableNotifyPolicyResponse
     */
    public function enableNotifyPolicyWithOptions($uuid, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableNotifyPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/eventbase/notify-policy/' . Url::percentEncode($uuid) . '/enable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return EnableNotifyPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables a disabled notification policy in a specified workspace. After the policy is enabled, it resumes sending notifications for subscribed events.
     *
     * @remarks
     * Enables a notification policy by specifying the workspace and UUID as path parameters. Returns the success status and the UUID of the policy.
     *
     * @param request - EnableNotifyPolicyRequest
     *
     * @returns EnableNotifyPolicyResponse
     *
     * @param string                    $uuid
     * @param EnableNotifyPolicyRequest $request
     *
     * @return EnableNotifyPolicyResponse
     */
    public function enableNotifyPolicy($uuid, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->enableNotifyPolicyWithOptions($uuid, $request, $headers, $runtime);
    }

    /**
     * Enables a notification policy.
     *
     * @param request - EnableNotifyStrategyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableNotifyStrategyResponse
     *
     * @param string                      $notifyStrategyId
     * @param EnableNotifyStrategyRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return EnableNotifyStrategyResponse
     */
    public function enableNotifyStrategyWithOptions($notifyStrategyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableNotifyStrategy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/notifyStrategies/' . Url::percentEncode($notifyStrategyId) . '/enable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return EnableNotifyStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables a notification policy.
     *
     * @param request - EnableNotifyStrategyRequest
     *
     * @returns EnableNotifyStrategyResponse
     *
     * @param string                      $notifyStrategyId
     * @param EnableNotifyStrategyRequest $request
     *
     * @return EnableNotifyStrategyResponse
     */
    public function enableNotifyStrategy($notifyStrategyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->enableNotifyStrategyWithOptions($notifyStrategyId, $request, $headers, $runtime);
    }

    /**
     * Starts the site monitoring task specified by `taskId`.
     *
     * @param request - EnableSiteMonitorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableSiteMonitorResponse
     *
     * @param string                   $taskId
     * @param EnableSiteMonitorRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return EnableSiteMonitorResponse
     */
    public function enableSiteMonitorWithOptions($taskId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'EnableSiteMonitor',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/enableSiteMonitor/' . Url::percentEncode($taskId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return EnableSiteMonitorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts the site monitoring task specified by `taskId`.
     *
     * @param request - EnableSiteMonitorRequest
     *
     * @returns EnableSiteMonitorResponse
     *
     * @param string                   $taskId
     * @param EnableSiteMonitorRequest $request
     *
     * @return EnableSiteMonitorResponse
     */
    public function enableSiteMonitor($taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->enableSiteMonitorWithOptions($taskId, $request, $headers, $runtime);
    }

    /**
     * Starts a subscription.
     *
     * @param request - EnableSubscriptionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableSubscriptionResponse
     *
     * @param string                    $subscriptionId
     * @param EnableSubscriptionRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return EnableSubscriptionResponse
     */
    public function enableSubscriptionWithOptions($subscriptionId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableSubscription',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/subscriptions/' . Url::percentEncode($subscriptionId) . '/enable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return EnableSubscriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Starts a subscription.
     *
     * @param request - EnableSubscriptionRequest
     *
     * @returns EnableSubscriptionResponse
     *
     * @param string                    $subscriptionId
     * @param EnableSubscriptionRequest $request
     *
     * @return EnableSubscriptionResponse
     */
    public function enableSubscription($subscriptionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->enableSubscriptionWithOptions($subscriptionId, $request, $headers, $runtime);
    }

    /**
     * Enables the subscription and notification policies in a specified workspace.
     *
     * @param request - EnableSubscriptionAndNotifyStrategyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableSubscriptionAndNotifyStrategyResponse
     *
     * @param string                                     $uuid
     * @param EnableSubscriptionAndNotifyStrategyRequest $request
     * @param string[]                                   $headers
     * @param RuntimeOptions                             $runtime
     *
     * @return EnableSubscriptionAndNotifyStrategyResponse
     */
    public function enableSubscriptionAndNotifyStrategyWithOptions($uuid, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableSubscriptionAndNotifyStrategy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/eventbase/strategy/subscription-and-notify/' . Url::percentEncode($uuid) . '/enable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return EnableSubscriptionAndNotifyStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the subscription and notification policies in a specified workspace.
     *
     * @param request - EnableSubscriptionAndNotifyStrategyRequest
     *
     * @returns EnableSubscriptionAndNotifyStrategyResponse
     *
     * @param string                                     $uuid
     * @param EnableSubscriptionAndNotifyStrategyRequest $request
     *
     * @return EnableSubscriptionAndNotifyStrategyResponse
     */
    public function enableSubscriptionAndNotifyStrategy($uuid, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->enableSubscriptionAndNotifyStrategyWithOptions($uuid, $request, $headers, $runtime);
    }

    /**
     * Reports one or more custom events to CloudMonitor through event integration.
     *
     * @param request - EnqueueCustomEventRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnqueueCustomEventResponse
     *
     * @param string                    $enqueueId
     * @param EnqueueCustomEventRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return EnqueueCustomEventResponse
     */
    public function enqueueCustomEventWithOptions($enqueueId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->debug) {
            @$query['debug'] = $request->debug;
        }

        if (null !== $request->sign) {
            @$query['sign'] = $request->sign;
        }

        if (null !== $request->timestamp) {
            @$query['timestamp'] = $request->timestamp;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'EnqueueCustomEvent',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/enqueue/' . Url::percentEncode($enqueueId) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return EnqueueCustomEventResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Reports one or more custom events to CloudMonitor through event integration.
     *
     * @param request - EnqueueCustomEventRequest
     *
     * @returns EnqueueCustomEventResponse
     *
     * @param string                    $enqueueId
     * @param EnqueueCustomEventRequest $request
     *
     * @return EnqueueCustomEventResponse
     */
    public function enqueueCustomEvent($enqueueId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->enqueueCustomEventWithOptions($enqueueId, $request, $headers, $runtime);
    }

    /**
     * Retrieves or creates a shared Prometheus instance for a workspace.
     *
     * @remarks
     * Retrieves or creates a shared Prometheus instance for a workspace. If the instance does not exist, it is created. If it already exists, the existing instance is returned. Currently, only shareScope=Workspace is supported. A workspace corresponds to only one shared instance in the requested region, and the instance name is generated by the server. The caller identity is the user. If the workspace does not exist, a 404 error is returned.
     *
     * @param request - EnsureSharedPrometheusInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnsureSharedPrometheusInstanceResponse
     *
     * @param EnsureSharedPrometheusInstanceRequest $request
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return EnsureSharedPrometheusInstanceResponse
     */
    public function ensureSharedPrometheusInstanceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliyunLang) {
            @$query['aliyunLang'] = $request->aliyunLang;
        }

        $body = [];
        if (null !== $request->shareScope) {
            @$body['shareScope'] = $request->shareScope;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'EnsureSharedPrometheusInstance',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/shared-prometheus-instances',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return EnsureSharedPrometheusInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves or creates a shared Prometheus instance for a workspace.
     *
     * @remarks
     * Retrieves or creates a shared Prometheus instance for a workspace. If the instance does not exist, it is created. If it already exists, the existing instance is returned. Currently, only shareScope=Workspace is supported. A workspace corresponds to only one shared instance in the requested region, and the instance name is generated by the server. The caller identity is the user. If the workspace does not exist, a 404 error is returned.
     *
     * @param request - EnsureSharedPrometheusInstanceRequest
     *
     * @returns EnsureSharedPrometheusInstanceResponse
     *
     * @param EnsureSharedPrometheusInstanceRequest $request
     *
     * @return EnsureSharedPrometheusInstanceResponse
     */
    public function ensureSharedPrometheusInstance($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->ensureSharedPrometheusInstanceWithOptions($request, $headers, $runtime);
    }

    /**
     * Executes SQL, SPL, and other query operations.
     *
     * @param request - ExecuteQueryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExecuteQueryResponse
     *
     * @param string              $workspace
     * @param string              $datasetName
     * @param ExecuteQueryRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ExecuteQueryResponse
     */
    public function executeQueryWithOptions($workspace, $datasetName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->query) {
            @$body['query'] = $request->query;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ExecuteQuery',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/dataset/' . Url::percentEncode($datasetName) . '/query',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ExecuteQueryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Executes SQL, SPL, and other query operations.
     *
     * @param request - ExecuteQueryRequest
     *
     * @returns ExecuteQueryResponse
     *
     * @param string              $workspace
     * @param string              $datasetName
     * @param ExecuteQueryRequest $request
     *
     * @return ExecuteQueryResponse
     */
    public function executeQuery($workspace, $datasetName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->executeQueryWithOptions($workspace, $datasetName, $request, $headers, $runtime);
    }

    /**
     * Performs a batch export of CloudMonitor 2.0 monitoring alert rules based on a specified list of alert rule IDs.
     *
     * @param tmpReq - ExportAlertRulesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ExportAlertRulesResponse
     *
     * @param ExportAlertRulesRequest $tmpReq
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ExportAlertRulesResponse
     */
    public function exportAlertRulesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ExportAlertRulesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->alertRuleIds) {
            $request->alertRuleIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->alertRuleIds, 'alertRuleIds', 'json');
        }

        $query = [];
        if (null !== $request->alertRuleIdsShrink) {
            @$query['alertRuleIds'] = $request->alertRuleIdsShrink;
        }

        if (null !== $request->format) {
            @$query['format'] = $request->format;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ExportAlertRules',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertRules/action/export',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ExportAlertRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a batch export of CloudMonitor 2.0 monitoring alert rules based on a specified list of alert rule IDs.
     *
     * @param request - ExportAlertRulesRequest
     *
     * @returns ExportAlertRulesResponse
     *
     * @param ExportAlertRulesRequest $request
     *
     * @return ExportAlertRulesResponse
     */
    public function exportAlertRules($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->exportAlertRulesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the details of an add-on.
     *
     * @remarks
     * Retrieves the details of an add-on.
     *
     * @param request - GetAddonRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAddonResponse
     *
     * @param string          $addonName
     * @param GetAddonRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return GetAddonResponse
     */
    public function getAddonWithOptions($addonName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliyunLang) {
            @$query['aliyunLang'] = $request->aliyunLang;
        }

        if (null !== $request->version) {
            @$query['version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAddon',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/addons/' . Url::percentEncode($addonName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAddonResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of an add-on.
     *
     * @remarks
     * Retrieves the details of an add-on.
     *
     * @param request - GetAddonRequest
     *
     * @returns GetAddonResponse
     *
     * @param string          $addonName
     * @param GetAddonRequest $request
     *
     * @return GetAddonResponse
     */
    public function getAddon($addonName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAddonWithOptions($addonName, $request, $headers, $runtime);
    }

    /**
     * Queries alert rule templates by add-on name and returns information such as the rule name, alert severity, PromQL expression for the conditional trigger, and duration.
     *
     * @param request - GetAddonAlertTemplatesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAddonAlertTemplatesResponse
     *
     * @param string                        $addonName
     * @param GetAddonAlertTemplatesRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GetAddonAlertTemplatesResponse
     */
    public function getAddonAlertTemplatesWithOptions($addonName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addonVersion) {
            @$query['addonVersion'] = $request->addonVersion;
        }

        if (null !== $request->aliyunLang) {
            @$query['aliyunLang'] = $request->aliyunLang;
        }

        if (null !== $request->environmentType) {
            @$query['environmentType'] = $request->environmentType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAddonAlertTemplates',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/addons/' . Url::percentEncode($addonName) . '/alert-templates',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAddonAlertTemplatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries alert rule templates by add-on name and returns information such as the rule name, alert severity, PromQL expression for the conditional trigger, and duration.
     *
     * @param request - GetAddonAlertTemplatesRequest
     *
     * @returns GetAddonAlertTemplatesResponse
     *
     * @param string                        $addonName
     * @param GetAddonAlertTemplatesRequest $request
     *
     * @return GetAddonAlertTemplatesResponse
     */
    public function getAddonAlertTemplates($addonName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAddonAlertTemplatesWithOptions($addonName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the schema details of an add-on.
     *
     * @remarks
     * This topic provides an example of modifying the alert template `123456` of version `1`. The alert level is changed to `Critical`, the statistical method to `Average`, the threshold comparison operator to `GreaterThanOrEqualToThreshold`, the threshold to `90`, and the number of retries to `3`. The response indicates that the alert template was successfully modified.
     *
     * @param request - GetAddonCodeTemplateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAddonCodeTemplateResponse
     *
     * @param string                      $addonName
     * @param GetAddonCodeTemplateRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return GetAddonCodeTemplateResponse
     */
    public function getAddonCodeTemplateWithOptions($addonName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliyunLang) {
            @$query['aliyunLang'] = $request->aliyunLang;
        }

        if (null !== $request->environmentType) {
            @$query['environmentType'] = $request->environmentType;
        }

        if (null !== $request->version) {
            @$query['version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAddonCodeTemplate',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/addons/' . Url::percentEncode($addonName) . '/alert-code-template',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAddonCodeTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the schema details of an add-on.
     *
     * @remarks
     * This topic provides an example of modifying the alert template `123456` of version `1`. The alert level is changed to `Critical`, the statistical method to `Average`, the threshold comparison operator to `GreaterThanOrEqualToThreshold`, the threshold to `90`, and the number of retries to `3`. The response indicates that the alert template was successfully modified.
     *
     * @param request - GetAddonCodeTemplateRequest
     *
     * @returns GetAddonCodeTemplateResponse
     *
     * @param string                      $addonName
     * @param GetAddonCodeTemplateRequest $request
     *
     * @return GetAddonCodeTemplateResponse
     */
    public function getAddonCodeTemplate($addonName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAddonCodeTemplateWithOptions($addonName, $request, $headers, $runtime);
    }

    /**
     * 插件metrics详情(Addon).
     *
     * @remarks
     * 获取Addon的指标信息。
     *
     * @param request - GetAddonMetricsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAddonMetricsResponse
     *
     * @param string                 $addonName
     * @param GetAddonMetricsRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetAddonMetricsResponse
     */
    public function getAddonMetricsWithOptions($addonName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliyunLang) {
            @$query['aliyunLang'] = $request->aliyunLang;
        }

        if (null !== $request->environmentType) {
            @$query['environmentType'] = $request->environmentType;
        }

        if (null !== $request->version) {
            @$query['version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAddonMetrics',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/addons/' . Url::percentEncode($addonName) . '/metrics',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAddonMetricsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * 插件metrics详情(Addon).
     *
     * @remarks
     * 获取Addon的指标信息。
     *
     * @param request - GetAddonMetricsRequest
     *
     * @returns GetAddonMetricsResponse
     *
     * @param string                 $addonName
     * @param GetAddonMetricsRequest $request
     *
     * @return GetAddonMetricsResponse
     */
    public function getAddonMetrics($addonName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAddonMetricsWithOptions($addonName, $request, $headers, $runtime);
    }

    /**
     * Queries the details of an add-on release to check the accessed state.
     *
     * @param request - GetAddonReleaseRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAddonReleaseResponse
     *
     * @param string                 $releaseName
     * @param string                 $policyId
     * @param GetAddonReleaseRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetAddonReleaseResponse
     */
    public function getAddonReleaseWithOptions($releaseName, $policyId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetAddonRelease',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies/' . Url::percentEncode($policyId) . '/addon-releases/' . Url::percentEncode($releaseName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAddonReleaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an add-on release to check the accessed state.
     *
     * @param request - GetAddonReleaseRequest
     *
     * @returns GetAddonReleaseResponse
     *
     * @param string                 $releaseName
     * @param string                 $policyId
     * @param GetAddonReleaseRequest $request
     *
     * @return GetAddonReleaseResponse
     */
    public function getAddonRelease($releaseName, $policyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAddonReleaseWithOptions($releaseName, $policyId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the schema details of an add-on.
     *
     * @remarks
     * Retrieves the schema information of an add-on.
     *
     * @param request - GetAddonSchemaRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAddonSchemaResponse
     *
     * @param string                $addonName
     * @param GetAddonSchemaRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetAddonSchemaResponse
     */
    public function getAddonSchemaWithOptions($addonName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliyunLang) {
            @$query['aliyunLang'] = $request->aliyunLang;
        }

        if (null !== $request->apiVersion) {
            @$query['apiVersion'] = $request->apiVersion;
        }

        if (null !== $request->environmentType) {
            @$query['environmentType'] = $request->environmentType;
        }

        if (null !== $request->version) {
            @$query['version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAddonSchema',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/addons/' . Url::percentEncode($addonName) . '/schema',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAddonSchemaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the schema details of an add-on.
     *
     * @remarks
     * Retrieves the schema information of an add-on.
     *
     * @param request - GetAddonSchemaRequest
     *
     * @returns GetAddonSchemaResponse
     *
     * @param string                $addonName
     * @param GetAddonSchemaRequest $request
     *
     * @return GetAddonSchemaResponse
     */
    public function getAddonSchema($addonName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAddonSchemaWithOptions($addonName, $request, $headers, $runtime);
    }

    /**
     * Queries the details of an aggregation task group.
     *
     * @param request - GetAggTaskGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAggTaskGroupResponse
     *
     * @param string                 $instanceId
     * @param string                 $groupId
     * @param GetAggTaskGroupRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetAggTaskGroupResponse
     */
    public function getAggTaskGroupWithOptions($instanceId, $groupId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetAggTaskGroup',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-instances/' . Url::percentEncode($instanceId) . '/agg-task-groups/' . Url::percentEncode($groupId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAggTaskGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an aggregation task group.
     *
     * @param request - GetAggTaskGroupRequest
     *
     * @returns GetAggTaskGroupResponse
     *
     * @param string                 $instanceId
     * @param string                 $groupId
     * @param GetAggTaskGroupRequest $request
     *
     * @return GetAggTaskGroupResponse
     */
    public function getAggTaskGroup($instanceId, $groupId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAggTaskGroupWithOptions($instanceId, $groupId, $request, $headers, $runtime);
    }

    /**
     * Retrieves alert action integrations.
     *
     * @param request - GetAlertActionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAlertActionResponse
     *
     * @param string                $alertActionId
     * @param GetAlertActionRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetAlertActionResponse
     */
    public function getAlertActionWithOptions($alertActionId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetAlertAction',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertAction/' . Url::percentEncode($alertActionId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAlertActionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves alert action integrations.
     *
     * @param request - GetAlertActionRequest
     *
     * @returns GetAlertActionResponse
     *
     * @param string                $alertActionId
     * @param GetAlertActionRequest $request
     *
     * @return GetAlertActionResponse
     */
    public function getAlertAction($alertActionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAlertActionWithOptions($alertActionId, $request, $headers, $runtime);
    }

    /**
     * Retrieves an integration.
     *
     * @remarks
     * Retrieves an integration based on the specified ID.
     *
     * @param request - GetAlertEventIntegrationPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAlertEventIntegrationPolicyResponse
     *
     * @param string                                $alertEventIntegrationPolicyId
     * @param GetAlertEventIntegrationPolicyRequest $request
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return GetAlertEventIntegrationPolicyResponse
     */
    public function getAlertEventIntegrationPolicyWithOptions($alertEventIntegrationPolicyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAlertEventIntegrationPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertEventIntegrationPolicies/' . Url::percentEncode($alertEventIntegrationPolicyId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAlertEventIntegrationPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves an integration.
     *
     * @remarks
     * Retrieves an integration based on the specified ID.
     *
     * @param request - GetAlertEventIntegrationPolicyRequest
     *
     * @returns GetAlertEventIntegrationPolicyResponse
     *
     * @param string                                $alertEventIntegrationPolicyId
     * @param GetAlertEventIntegrationPolicyRequest $request
     *
     * @return GetAlertEventIntegrationPolicyResponse
     */
    public function getAlertEventIntegrationPolicy($alertEventIntegrationPolicyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAlertEventIntegrationPolicyWithOptions($alertEventIntegrationPolicyId, $request, $headers, $runtime);
    }

    /**
     * Queries the details of an alert rule template by template ID or unique identifier.
     *
     * @param request - GetAlertRuleTemplateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAlertRuleTemplateResponse
     *
     * @param GetAlertRuleTemplateRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return GetAlertRuleTemplateResponse
     */
    public function getAlertRuleTemplateWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->id) {
            @$query['id'] = $request->id;
        }

        if (null !== $request->lang) {
            @$query['lang'] = $request->lang;
        }

        if (null !== $request->uuid) {
            @$query['uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAlertRuleTemplate',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertRuleTemplate/detail',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAlertRuleTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an alert rule template by template ID or unique identifier.
     *
     * @param request - GetAlertRuleTemplateRequest
     *
     * @returns GetAlertRuleTemplateResponse
     *
     * @param GetAlertRuleTemplateRequest $request
     *
     * @return GetAlertRuleTemplateResponse
     */
    public function getAlertRuleTemplate($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAlertRuleTemplateWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the number of alert rule templates in a specified ARMS source region for the current account to evaluate the template scale before synchronization to CloudMonitor 2.0.
     *
     * @param request - GetAlertRuleTemplateArmsCountRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAlertRuleTemplateArmsCountResponse
     *
     * @param GetAlertRuleTemplateArmsCountRequest $request
     * @param string[]                             $headers
     * @param RuntimeOptions                       $runtime
     *
     * @return GetAlertRuleTemplateArmsCountResponse
     */
    public function getAlertRuleTemplateArmsCountWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->lang) {
            @$query['lang'] = $request->lang;
        }

        if (null !== $request->syncRegionId) {
            @$query['syncRegionId'] = $request->syncRegionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAlertRuleTemplateArmsCount',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/arms/count',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAlertRuleTemplateArmsCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the number of alert rule templates in a specified ARMS source region for the current account to evaluate the template scale before synchronization to CloudMonitor 2.0.
     *
     * @param request - GetAlertRuleTemplateArmsCountRequest
     *
     * @returns GetAlertRuleTemplateArmsCountResponse
     *
     * @param GetAlertRuleTemplateArmsCountRequest $request
     *
     * @return GetAlertRuleTemplateArmsCountResponse
     */
    public function getAlertRuleTemplateArmsCount($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAlertRuleTemplateArmsCountWithOptions($request, $headers, $runtime);
    }

    /**
     * Downloads a specified file and returns its content based on the digital worker name and the relative path of the artifact file.
     *
     * @param request - GetArtifactRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetArtifactResponse
     *
     * @param string             $name
     * @param GetArtifactRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return GetArtifactResponse
     */
    public function getArtifactWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->artifactPath) {
            @$query['artifactPath'] = $request->artifactPath;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetArtifact',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/artifact',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'binary',
        ]);
        $res = new GetArtifactResponse([]);
        $tmp = $this->callApi($params, $req, $runtime);
        if (null !== @$tmp['body']) {
            $respBody = StreamUtil::streamFor(@$tmp['body']);
            $res->body = $respBody;
        }

        if (null !== @$tmp['headers']) {
            $respHeaders = @$tmp['headers'];
            $res->headers = Utils::stringifyMapValue($respHeaders);
        }

        if (null !== @$tmp['statusCode']) {
            $statusCode = (int) (@$tmp['statusCode']);
            $res->statusCode = $statusCode;
        }

        return $res;
    }

    /**
     * Downloads a specified file and returns its content based on the digital worker name and the relative path of the artifact file.
     *
     * @param request - GetArtifactRequest
     *
     * @returns GetArtifactResponse
     *
     * @param string             $name
     * @param GetArtifactRequest $request
     *
     * @return GetArtifactResponse
     */
    public function getArtifact($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getArtifactWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Queries the business trace.
     *
     * @param request - GetBizTraceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetBizTraceResponse
     *
     * @param string             $bizTraceId
     * @param GetBizTraceRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return GetBizTraceResponse
     */
    public function getBizTraceWithOptions($bizTraceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetBizTrace',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/bizTrace/' . Url::percentEncode($bizTraceId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetBizTraceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the business trace.
     *
     * @param request - GetBizTraceRequest
     *
     * @returns GetBizTraceResponse
     *
     * @param string             $bizTraceId
     * @param GetBizTraceRequest $request
     *
     * @return GetBizTraceResponse
     */
    public function getBizTrace($bizTraceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getBizTraceWithOptions($bizTraceId, $request, $headers, $runtime);
    }

    /**
     * Queries the cloud resource center.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCloudResourceResponse
     *
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetCloudResourceResponse
     */
    public function getCloudResourceWithOptions($headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetCloudResource',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/cloudresource',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCloudResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the cloud resource center.
     *
     * @returns GetCloudResourceResponse
     *
     * @return GetCloudResourceResponse
     */
    public function getCloudResource()
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCloudResourceWithOptions($headers, $runtime);
    }

    /**
     * Queries all entities of a specific cloud service within a specified time range.
     *
     * @remarks
     * ## Request description
     * - This operation queries all entities of a specific cloud service within a specified time range.
     * - The from and to parameters specify the time range for the query, represented by timestamps in seconds.
     * - The spl parameter supports filtering or selecting required entities and their properties by using entityStore query statements.
     * - If you need only specific fields, you can use the project clause in spl to filter them.
     * - The response contains the specific property values of each entity and the corresponding list of property names for easy parsing and processing.
     *
     * @param request - GetCloudResourceDataRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCloudResourceDataResponse
     *
     * @param GetCloudResourceDataRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return GetCloudResourceDataResponse
     */
    public function getCloudResourceDataWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->query) {
            @$query['query'] = $request->query;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCloudResourceData',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/cloudresource/data',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCloudResourceDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries all entities of a specific cloud service within a specified time range.
     *
     * @remarks
     * ## Request description
     * - This operation queries all entities of a specific cloud service within a specified time range.
     * - The from and to parameters specify the time range for the query, represented by timestamps in seconds.
     * - The spl parameter supports filtering or selecting required entities and their properties by using entityStore query statements.
     * - If you need only specific fields, you can use the project clause in spl to filter them.
     * - The response contains the specific property values of each entity and the corresponding list of property names for easy parsing and processing.
     *
     * @param request - GetCloudResourceDataRequest
     *
     * @returns GetCloudResourceDataResponse
     *
     * @param GetCloudResourceDataRequest $request
     *
     * @return GetCloudResourceDataResponse
     */
    public function getCloudResourceData($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCloudResourceDataWithOptions($request, $headers, $runtime);
    }

    /**
     * Checks the activation status of the Prometheus service or product.
     *
     * @remarks
     * You cannot specify both the product and service parameters at the same time.
     *
     * @param request - GetCmsServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCmsServiceResponse
     *
     * @param GetCmsServiceRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetCmsServiceResponse
     */
    public function getCmsServiceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->product) {
            @$query['product'] = $request->product;
        }

        if (null !== $request->service) {
            @$query['service'] = $request->service;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCmsService',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/cmsservice',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCmsServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks the activation status of the Prometheus service or product.
     *
     * @remarks
     * You cannot specify both the product and service parameters at the same time.
     *
     * @param request - GetCmsServiceRequest
     *
     * @returns GetCmsServiceResponse
     *
     * @param GetCmsServiceRequest $request
     *
     * @return GetCmsServiceResponse
     */
    public function getCmsService($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCmsServiceWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries a single context.
     *
     * @param request - GetContextRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetContextResponse
     *
     * @param string            $workspace
     * @param string            $contextStoreName
     * @param string            $contextId
     * @param GetContextRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return GetContextResponse
     */
    public function getContextWithOptions($workspace, $contextStoreName, $contextId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->formatted) {
            @$query['formatted'] = $request->formatted;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetContext',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '/context/' . Url::percentEncode($contextId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetContextResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a single context.
     *
     * @param request - GetContextRequest
     *
     * @returns GetContextResponse
     *
     * @param string            $workspace
     * @param string            $contextStoreName
     * @param string            $contextId
     * @param GetContextRequest $request
     *
     * @return GetContextResponse
     */
    public function getContext($workspace, $contextStoreName, $contextId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getContextWithOptions($workspace, $contextStoreName, $contextId, $request, $headers, $runtime);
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
     * @param string                 $workspace
     * @param string                 $contextStoreName
     * @param GetContextStoreRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetContextStoreResponse
     */
    public function getContextStoreWithOptions($workspace, $contextStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetContextStore',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '',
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
     * @param string                 $workspace
     * @param string                 $contextStoreName
     * @param GetContextStoreRequest $request
     *
     * @return GetContextStoreResponse
     */
    public function getContextStore($workspace, $contextStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getContextStoreWithOptions($workspace, $contextStoreName, $request, $headers, $runtime);
    }

    /**
     * Queries a data pipeline.
     *
     * @remarks
     * Queries the configuration and running status of a data pipeline in a specified workspace.
     *
     * @param request - GetDataPipelineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDataPipelineResponse
     *
     * @param string                 $workspace
     * @param string                 $pipelineName
     * @param GetDataPipelineRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetDataPipelineResponse
     */
    public function getDataPipelineWithOptions($workspace, $pipelineName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetDataPipeline',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/datapipeline/' . Url::percentEncode($pipelineName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDataPipelineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a data pipeline.
     *
     * @remarks
     * Queries the configuration and running status of a data pipeline in a specified workspace.
     *
     * @param request - GetDataPipelineRequest
     *
     * @returns GetDataPipelineResponse
     *
     * @param string                 $workspace
     * @param string                 $pipelineName
     * @param GetDataPipelineRequest $request
     *
     * @return GetDataPipelineResponse
     */
    public function getDataPipeline($workspace, $pipelineName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDataPipelineWithOptions($workspace, $pipelineName, $request, $headers, $runtime);
    }

    /**
     * Queries a dataset.
     *
     * @remarks
     * 调用前请先通过 ListWorkspaces 查询已有工作空间，或通过 PutWorkspace 创建工作空间。 在该工作空间中通过 ListDatasets 查询数据集，或通过 CreateDataset 创建数据集后，使用实际的 workspace 和 datasetName 查询。
     * 调用前请先通过 ListWorkspaces 查询已有工作空间，或通过 PutWorkspace 创建工作空间。 在该工作空间中通过 ListDatasets 查询数据集，或通过 CreateDataset 创建数据集后，使用实际的 workspace 和 datasetName 查询。
     *
     * @param request - GetDatasetRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDatasetResponse
     *
     * @param string            $workspace
     * @param string            $datasetName
     * @param GetDatasetRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return GetDatasetResponse
     */
    public function getDatasetWithOptions($workspace, $datasetName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetDataset',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/dataset/' . Url::percentEncode($datasetName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDatasetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a dataset.
     *
     * @remarks
     * 调用前请先通过 ListWorkspaces 查询已有工作空间，或通过 PutWorkspace 创建工作空间。 在该工作空间中通过 ListDatasets 查询数据集，或通过 CreateDataset 创建数据集后，使用实际的 workspace 和 datasetName 查询。
     * 调用前请先通过 ListWorkspaces 查询已有工作空间，或通过 PutWorkspace 创建工作空间。 在该工作空间中通过 ListDatasets 查询数据集，或通过 CreateDataset 创建数据集后，使用实际的 workspace 和 datasetName 查询。
     *
     * @param request - GetDatasetRequest
     *
     * @returns GetDatasetResponse
     *
     * @param string            $workspace
     * @param string            $datasetName
     * @param GetDatasetRequest $request
     *
     * @return GetDatasetResponse
     */
    public function getDataset($workspace, $datasetName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDatasetWithOptions($workspace, $datasetName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a data delivery task.
     *
     * @remarks
     * Deletes a specified site monitoring task.
     *
     * @param request - GetDeliveryTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDeliveryTaskResponse
     *
     * @param string                 $taskId
     * @param GetDeliveryTaskRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetDeliveryTaskResponse
     */
    public function getDeliveryTaskWithOptions($taskId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetDeliveryTask',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/delivery-task/' . Url::percentEncode($taskId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDeliveryTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a data delivery task.
     *
     * @remarks
     * Deletes a specified site monitoring task.
     *
     * @param request - GetDeliveryTaskRequest
     *
     * @returns GetDeliveryTaskResponse
     *
     * @param string                 $taskId
     * @param GetDeliveryTaskRequest $request
     *
     * @return GetDeliveryTaskResponse
     */
    public function getDeliveryTask($taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDeliveryTaskWithOptions($taskId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a digital employee.
     *
     * @remarks
     * Retrieves a digital employee.
     *
     * @param request - GetDigitalEmployeeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDigitalEmployeeResponse
     *
     * @param string                    $name
     * @param GetDigitalEmployeeRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetDigitalEmployeeResponse
     */
    public function getDigitalEmployeeWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetDigitalEmployee',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digital-employee/' . Url::percentEncode($name) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDigitalEmployeeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a digital employee.
     *
     * @remarks
     * Retrieves a digital employee.
     *
     * @param request - GetDigitalEmployeeRequest
     *
     * @returns GetDigitalEmployeeResponse
     *
     * @param string                    $name
     * @param GetDigitalEmployeeRequest $request
     *
     * @return GetDigitalEmployeeResponse
     */
    public function getDigitalEmployee($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDigitalEmployeeWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a skill.
     *
     * @remarks
     * Retrieves a skill.
     *
     * @param request - GetDigitalEmployeeSkillRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDigitalEmployeeSkillResponse
     *
     * @param string                         $name
     * @param string                         $skillName
     * @param GetDigitalEmployeeSkillRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return GetDigitalEmployeeSkillResponse
     */
    public function getDigitalEmployeeSkillWithOptions($name, $skillName, $request, $headers, $runtime)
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
            'action' => 'GetDigitalEmployeeSkill',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/skill/' . Url::percentEncode($skillName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDigitalEmployeeSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a skill.
     *
     * @remarks
     * Retrieves a skill.
     *
     * @param request - GetDigitalEmployeeSkillRequest
     *
     * @returns GetDigitalEmployeeSkillResponse
     *
     * @param string                         $name
     * @param string                         $skillName
     * @param GetDigitalEmployeeSkillRequest $request
     *
     * @return GetDigitalEmployeeSkillResponse
     */
    public function getDigitalEmployeeSkill($name, $skillName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDigitalEmployeeSkillWithOptions($name, $skillName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the cognitive profile of an entity.
     *
     * @remarks
     * Reads the cognitive profile of an entity. The results provide the architecture source text, extraction progress, and summary by dimension. Inspection source text is not included in the profile sections.
     *
     * @param request - GetEntityPortraitRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEntityPortraitResponse
     *
     * @param string                   $workspace
     * @param string                   $entityType
     * @param string                   $entityId
     * @param GetEntityPortraitRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetEntityPortraitResponse
     */
    public function getEntityPortraitWithOptions($workspace, $entityType, $entityId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dims) {
            @$query['dims'] = $request->dims;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetEntityPortrait',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/workspaces/' . Url::percentEncode($workspace) . '/entities/' . Url::percentEncode($entityType) . '/' . Url::percentEncode($entityId) . '/portrait',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetEntityPortraitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the cognitive profile of an entity.
     *
     * @remarks
     * Reads the cognitive profile of an entity. The results provide the architecture source text, extraction progress, and summary by dimension. Inspection source text is not included in the profile sections.
     *
     * @param request - GetEntityPortraitRequest
     *
     * @returns GetEntityPortraitResponse
     *
     * @param string                   $workspace
     * @param string                   $entityType
     * @param string                   $entityId
     * @param GetEntityPortraitRequest $request
     *
     * @return GetEntityPortraitResponse
     */
    public function getEntityPortrait($workspace, $entityType, $entityId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getEntityPortraitWithOptions($workspace, $entityType, $entityId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the fact graph for an entity portrait.
     *
     * @remarks
     * Returns the fact nodes in an entity portrait and the relationships between these nodes. You can filter the results by dimension, fact type, and text.
     *
     * @param request - GetEntityPortraitGraphRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEntityPortraitGraphResponse
     *
     * @param string                        $workspace
     * @param string                        $entityType
     * @param string                        $entityId
     * @param GetEntityPortraitGraphRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GetEntityPortraitGraphResponse
     */
    public function getEntityPortraitGraphWithOptions($workspace, $entityType, $entityId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dimension) {
            @$query['dimension'] = $request->dimension;
        }

        if (null !== $request->factType) {
            @$query['factType'] = $request->factType;
        }

        if (null !== $request->limit) {
            @$query['limit'] = $request->limit;
        }

        if (null !== $request->q) {
            @$query['q'] = $request->q;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetEntityPortraitGraph',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/workspaces/' . Url::percentEncode($workspace) . '/entities/' . Url::percentEncode($entityType) . '/' . Url::percentEncode($entityId) . '/portrait/graph',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetEntityPortraitGraphResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the fact graph for an entity portrait.
     *
     * @remarks
     * Returns the fact nodes in an entity portrait and the relationships between these nodes. You can filter the results by dimension, fact type, and text.
     *
     * @param request - GetEntityPortraitGraphRequest
     *
     * @returns GetEntityPortraitGraphResponse
     *
     * @param string                        $workspace
     * @param string                        $entityType
     * @param string                        $entityId
     * @param GetEntityPortraitGraphRequest $request
     *
     * @return GetEntityPortraitGraphResponse
     */
    public function getEntityPortraitGraph($workspace, $entityType, $entityId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getEntityPortraitGraphWithOptions($workspace, $entityType, $entityId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the status of an entity portrait.
     *
     * @remarks
     * Checks whether an entity portrait is initialized and tracks the refresh progress of facts, documents, and dimensions.
     *
     * @param request - GetEntityPortraitStatusRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEntityPortraitStatusResponse
     *
     * @param string                         $workspace
     * @param string                         $entityType
     * @param string                         $entityId
     * @param GetEntityPortraitStatusRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return GetEntityPortraitStatusResponse
     */
    public function getEntityPortraitStatusWithOptions($workspace, $entityType, $entityId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetEntityPortraitStatus',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/workspaces/' . Url::percentEncode($workspace) . '/entities/' . Url::percentEncode($entityType) . '/' . Url::percentEncode($entityId) . '/portrait/status',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetEntityPortraitStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the status of an entity portrait.
     *
     * @remarks
     * Checks whether an entity portrait is initialized and tracks the refresh progress of facts, documents, and dimensions.
     *
     * @param request - GetEntityPortraitStatusRequest
     *
     * @returns GetEntityPortraitStatusResponse
     *
     * @param string                         $workspace
     * @param string                         $entityType
     * @param string                         $entityId
     * @param GetEntityPortraitStatusRequest $request
     *
     * @return GetEntityPortraitStatusResponse
     */
    public function getEntityPortraitStatus($workspace, $entityType, $entityId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getEntityPortraitStatusWithOptions($workspace, $entityType, $entityId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the storage information of an EntityStore.
     *
     * @param request - GetEntityStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEntityStoreResponse
     *
     * @param string                $workspaceName
     * @param GetEntityStoreRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetEntityStoreResponse
     */
    public function getEntityStoreWithOptions($workspaceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetEntityStore',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspaceName) . '/entitystore',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetEntityStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the storage information of an EntityStore.
     *
     * @param request - GetEntityStoreRequest
     *
     * @returns GetEntityStoreResponse
     *
     * @param string                $workspaceName
     * @param GetEntityStoreRequest $request
     *
     * @return GetEntityStoreResponse
     */
    public function getEntityStore($workspaceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getEntityStoreWithOptions($workspaceName, $request, $headers, $runtime);
    }

    /**
     * Queries the entity and relationship data in a specified workspace, and returns the entity data within a specific time range.
     *
     * @param request - GetEntityStoreDataRequest
     * @param headers - GetEntityStoreDataHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEntityStoreDataResponse
     *
     * @param string                    $workspace
     * @param GetEntityStoreDataRequest $request
     * @param GetEntityStoreDataHeaders $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetEntityStoreDataResponse
     */
    public function getEntityStoreDataWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->from) {
            @$body['from'] = $request->from;
        }

        if (null !== $request->query) {
            @$body['query'] = $request->query;
        }

        if (null !== $request->to) {
            @$body['to'] = $request->to;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->acceptEncoding) {
            @$realHeaders['acceptEncoding'] = '' . $headers->acceptEncoding;
        }

        $req = new OpenApiRequest([
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetEntityStoreData',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/entitiesAndRelations',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetEntityStoreDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the entity and relationship data in a specified workspace, and returns the entity data within a specific time range.
     *
     * @param request - GetEntityStoreDataRequest
     *
     * @returns GetEntityStoreDataResponse
     *
     * @param string                    $workspace
     * @param GetEntityStoreDataRequest $request
     *
     * @return GetEntityStoreDataResponse
     */
    public function getEntityStoreData($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetEntityStoreDataHeaders([]);

        return $this->getEntityStoreDataWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Retrieves an upgrade policy.
     *
     * @param request - GetEscalationPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEscalationPolicyResponse
     *
     * @param string                     $uuid
     * @param GetEscalationPolicyRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetEscalationPolicyResponse
     */
    public function getEscalationPolicyWithOptions($uuid, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetEscalationPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/escalationPolicies/' . Url::percentEncode($uuid) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetEscalationPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves an upgrade policy.
     *
     * @param request - GetEscalationPolicyRequest
     *
     * @returns GetEscalationPolicyResponse
     *
     * @param string                     $uuid
     * @param GetEscalationPolicyRequest $request
     *
     * @return GetEscalationPolicyResponse
     */
    public function getEscalationPolicy($uuid, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getEscalationPolicyWithOptions($uuid, $request, $headers, $runtime);
    }

    /**
     * Queries the details of an evaluation task in a specified workspace, including the task status, evaluators, and run strategies.
     *
     * @param request - GetEvaluationTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetEvaluationTaskResponse
     *
     * @param string                   $workspace
     * @param string                   $taskId
     * @param GetEvaluationTaskRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetEvaluationTaskResponse
     */
    public function getEvaluationTaskWithOptions($workspace, $taskId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetEvaluationTask',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluation-task/' . Url::percentEncode($workspace) . '/' . Url::percentEncode($taskId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetEvaluationTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an evaluation task in a specified workspace, including the task status, evaluators, and run strategies.
     *
     * @param request - GetEvaluationTaskRequest
     *
     * @returns GetEvaluationTaskResponse
     *
     * @param string                   $workspace
     * @param string                   $taskId
     * @param GetEvaluationTaskRequest $request
     *
     * @return GetEvaluationTaskResponse
     */
    public function getEvaluationTask($workspace, $taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getEvaluationTaskWithOptions($workspace, $taskId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of an incident.
     *
     * @remarks
     * Retrieves the details of a specified incident.
     *
     * @param request - GetIncidentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIncidentResponse
     *
     * @param string             $uuid
     * @param GetIncidentRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return GetIncidentResponse
     */
    public function getIncidentWithOptions($uuid, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetIncident',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/incident/' . Url::percentEncode($uuid) . '/get',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetIncidentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of an incident.
     *
     * @remarks
     * Retrieves the details of a specified incident.
     *
     * @param request - GetIncidentRequest
     *
     * @returns GetIncidentResponse
     *
     * @param string             $uuid
     * @param GetIncidentRequest $request
     *
     * @return GetIncidentResponse
     */
    public function getIncident($uuid, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getIncidentWithOptions($uuid, $request, $headers, $runtime);
    }

    /**
     * Queries access center policy information.
     *
     * @param request - GetIntegrationPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIntegrationPolicyResponse
     *
     * @param string                      $policyId
     * @param GetIntegrationPolicyRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return GetIntegrationPolicyResponse
     */
    public function getIntegrationPolicyWithOptions($policyId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetIntegrationPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies/' . Url::percentEncode($policyId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetIntegrationPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries access center policy information.
     *
     * @param request - GetIntegrationPolicyRequest
     *
     * @returns GetIntegrationPolicyResponse
     *
     * @param string                      $policyId
     * @param GetIntegrationPolicyRequest $request
     *
     * @return GetIntegrationPolicyResponse
     */
    public function getIntegrationPolicy($policyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getIntegrationPolicyWithOptions($policyId, $request, $headers, $runtime);
    }

    /**
     * Queries the integration center version associated with a container cluster.
     *
     * @remarks
     * Retrieves the integration based on the specified ID.
     *
     * @param request - GetIntegrationVersionForCSRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIntegrationVersionForCSResponse
     *
     * @param GetIntegrationVersionForCSRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return GetIntegrationVersionForCSResponse
     */
    public function getIntegrationVersionForCSWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clusterId) {
            @$query['clusterId'] = $request->clusterId;
        }

        if (null !== $request->clusterType) {
            @$query['clusterType'] = $request->clusterType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetIntegrationVersionForCS',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-version/cs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetIntegrationVersionForCSResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the integration center version associated with a container cluster.
     *
     * @remarks
     * Retrieves the integration based on the specified ID.
     *
     * @param request - GetIntegrationVersionForCSRequest
     *
     * @returns GetIntegrationVersionForCSResponse
     *
     * @param GetIntegrationVersionForCSRequest $request
     *
     * @return GetIntegrationVersionForCSResponse
     */
    public function getIntegrationVersionForCS($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getIntegrationVersionForCSWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the details of an access credential in a specified workspace, including the plaintext credential.
     *
     * @remarks
     * The credential name is case-sensitive. If the credential does not exist or has been deleted, the API operation returns `NotFound.LicenseKey`.
     * **The `licenseKey` in the response is the plaintext credential.** Keep it secure and avoid exposing it in logs, screenshots, and tickets. To view only the credential name and default status, call `ListLicenseKeys`.
     *
     * @param request - GetLicenseKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLicenseKeyResponse
     *
     * @param string               $workspace
     * @param string               $keyName
     * @param GetLicenseKeyRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetLicenseKeyResponse
     */
    public function getLicenseKeyWithOptions($workspace, $keyName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetLicenseKey',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/licensekeys/' . Url::percentEncode($keyName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLicenseKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an access credential in a specified workspace, including the plaintext credential.
     *
     * @remarks
     * The credential name is case-sensitive. If the credential does not exist or has been deleted, the API operation returns `NotFound.LicenseKey`.
     * **The `licenseKey` in the response is the plaintext credential.** Keep it secure and avoid exposing it in logs, screenshots, and tickets. To view only the credential name and default status, call `ListLicenseKeys`.
     *
     * @param request - GetLicenseKeyRequest
     *
     * @returns GetLicenseKeyResponse
     *
     * @param string               $workspace
     * @param string               $keyName
     * @param GetLicenseKeyRequest $request
     *
     * @return GetLicenseKeyResponse
     */
    public function getLicenseKey($workspace, $keyName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getLicenseKeyWithOptions($workspace, $keyName, $request, $headers, $runtime);
    }

    /**
     * Retrieves a silence policy.
     *
     * @remarks
     * Queries the detailed configuration of a specified silence policy, including the policy name, description, enabled status, filter conditions, effective period configuration, creation time, and update time. The current query result does not return workspaceFilterSetting. If the specified silence policy does not exist, ResourceNotFound is returned.
     *
     * @param request - GetMaintainWindowRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMaintainWindowResponse
     *
     * @param string                   $maintainWindowId
     * @param GetMaintainWindowRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetMaintainWindowResponse
     */
    public function getMaintainWindowWithOptions($maintainWindowId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMaintainWindow',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/maintainWindows/' . Url::percentEncode($maintainWindowId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMaintainWindowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a silence policy.
     *
     * @remarks
     * Queries the detailed configuration of a specified silence policy, including the policy name, description, enabled status, filter conditions, effective period configuration, creation time, and update time. The current query result does not return workspaceFilterSetting. If the specified silence policy does not exist, ResourceNotFound is returned.
     *
     * @param request - GetMaintainWindowRequest
     *
     * @returns GetMaintainWindowResponse
     *
     * @param string                   $maintainWindowId
     * @param GetMaintainWindowRequest $request
     *
     * @return GetMaintainWindowResponse
     */
    public function getMaintainWindow($maintainWindowId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMaintainWindowWithOptions($maintainWindowId, $request, $headers, $runtime);
    }

    /**
     * Queries the status, current revision, effective version, private endpoint, and self-monitoring delivery results of a specified managed Collector, and optionally retrieves the effective native YAML configuration.
     *
     * @remarks
     * Queries the status, current revision, effective version, private endpoint, and self-monitoring delivery results of a specified managed Collector, and optionally retrieves the effective native YAML configuration.
     *
     * @param request - GetManagedCollectorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetManagedCollectorResponse
     *
     * @param string                     $workspace
     * @param string                     $collectorId
     * @param GetManagedCollectorRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetManagedCollectorResponse
     */
    public function getManagedCollectorWithOptions($workspace, $collectorId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->includeConfig) {
            @$query['includeConfig'] = $request->includeConfig;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetManagedCollector',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/managedcollector/' . Url::percentEncode($collectorId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetManagedCollectorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status, current revision, effective version, private endpoint, and self-monitoring delivery results of a specified managed Collector, and optionally retrieves the effective native YAML configuration.
     *
     * @remarks
     * Queries the status, current revision, effective version, private endpoint, and self-monitoring delivery results of a specified managed Collector, and optionally retrieves the effective native YAML configuration.
     *
     * @param request - GetManagedCollectorRequest
     *
     * @returns GetManagedCollectorResponse
     *
     * @param string                     $workspace
     * @param string                     $collectorId
     * @param GetManagedCollectorRequest $request
     *
     * @return GetManagedCollectorResponse
     */
    public function getManagedCollector($workspace, $collectorId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getManagedCollectorWithOptions($workspace, $collectorId, $request, $headers, $runtime);
    }

    /**
     * Retrieves all memories.
     *
     * @param request - GetMemoriesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMemoriesResponse
     *
     * @param string             $workspace
     * @param string             $memoryStoreName
     * @param GetMemoriesRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return GetMemoriesResponse
     */
    public function getMemoriesWithOptions($workspace, $memoryStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentId) {
            @$body['agentId'] = $request->agentId;
        }

        if (null !== $request->appId) {
            @$body['appId'] = $request->appId;
        }

        if (null !== $request->filters) {
            @$body['filters'] = $request->filters;
        }

        if (null !== $request->page) {
            @$body['page'] = $request->page;
        }

        if (null !== $request->pageSize) {
            @$body['pageSize'] = $request->pageSize;
        }

        if (null !== $request->runId) {
            @$body['runId'] = $request->runId;
        }

        if (null !== $request->userId) {
            @$body['userId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetMemories',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/memorystore/' . Url::percentEncode($memoryStoreName) . '/memory/query',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMemoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves all memories.
     *
     * @param request - GetMemoriesRequest
     *
     * @returns GetMemoriesResponse
     *
     * @param string             $workspace
     * @param string             $memoryStoreName
     * @param GetMemoriesRequest $request
     *
     * @return GetMemoriesResponse
     */
    public function getMemories($workspace, $memoryStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMemoriesWithOptions($workspace, $memoryStoreName, $request, $headers, $runtime);
    }

    /**
     * Retrieves a single memory.
     *
     * @param request - GetMemoryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMemoryResponse
     *
     * @param string           $workspace
     * @param string           $memoryStoreName
     * @param string           $memoryId
     * @param GetMemoryRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetMemoryResponse
     */
    public function getMemoryWithOptions($workspace, $memoryStoreName, $memoryId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMemory',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/memorystore/' . Url::percentEncode($memoryStoreName) . '/memory/' . Url::percentEncode($memoryId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMemoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a single memory.
     *
     * @param request - GetMemoryRequest
     *
     * @returns GetMemoryResponse
     *
     * @param string           $workspace
     * @param string           $memoryStoreName
     * @param string           $memoryId
     * @param GetMemoryRequest $request
     *
     * @return GetMemoryResponse
     */
    public function getMemory($workspace, $memoryStoreName, $memoryId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMemoryWithOptions($workspace, $memoryStoreName, $memoryId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the memory history.
     *
     * @param request - GetMemoryHistoryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMemoryHistoryResponse
     *
     * @param string                  $workspace
     * @param string                  $memoryStoreName
     * @param string                  $memoryId
     * @param GetMemoryHistoryRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetMemoryHistoryResponse
     */
    public function getMemoryHistoryWithOptions($workspace, $memoryStoreName, $memoryId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMemoryHistory',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/memorystore/' . Url::percentEncode($memoryStoreName) . '/memory/' . Url::percentEncode($memoryId) . '/history',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMemoryHistoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the memory history.
     *
     * @param request - GetMemoryHistoryRequest
     *
     * @returns GetMemoryHistoryResponse
     *
     * @param string                  $workspace
     * @param string                  $memoryStoreName
     * @param string                  $memoryId
     * @param GetMemoryHistoryRequest $request
     *
     * @return GetMemoryHistoryResponse
     */
    public function getMemoryHistory($workspace, $memoryStoreName, $memoryId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMemoryHistoryWithOptions($workspace, $memoryStoreName, $memoryId, $request, $headers, $runtime);
    }

    /**
     * Queries memory stores.
     *
     * @remarks
     * Typically used in conjunction with the QueryMetricMeta operation to query metrics and the QueryMetricList or QueryMetricLast operation to query monitoring data.
     * ## Request type
     * POST|GET
     *
     * @param request - GetMemoryStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMemoryStoreResponse
     *
     * @param string                $workspace
     * @param string                $memoryStoreName
     * @param GetMemoryStoreRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetMemoryStoreResponse
     */
    public function getMemoryStoreWithOptions($workspace, $memoryStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMemoryStore',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/memorystore/' . Url::percentEncode($memoryStoreName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMemoryStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries memory stores.
     *
     * @remarks
     * Typically used in conjunction with the QueryMetricMeta operation to query metrics and the QueryMetricList or QueryMetricLast operation to query monitoring data.
     * ## Request type
     * POST|GET
     *
     * @param request - GetMemoryStoreRequest
     *
     * @returns GetMemoryStoreResponse
     *
     * @param string                $workspace
     * @param string                $memoryStoreName
     * @param GetMemoryStoreRequest $request
     *
     * @return GetMemoryStoreResponse
     */
    public function getMemoryStore($workspace, $memoryStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMemoryStoreWithOptions($workspace, $memoryStoreName, $request, $headers, $runtime);
    }

    /**
     * Queries the details of a long-term mission by name, including the associated digital workers, scheduling blueprints, runtime configurations, and notification configurations.
     *
     * @param request - GetMissionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMissionResponse
     *
     * @param string            $name
     * @param GetMissionRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return GetMissionResponse
     */
    public function getMissionWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMission',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/mission/' . Url::percentEncode($name) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a long-term mission by name, including the associated digital workers, scheduling blueprints, runtime configurations, and notification configurations.
     *
     * @param request - GetMissionRequest
     *
     * @returns GetMissionResponse
     *
     * @param string            $name
     * @param GetMissionRequest $request
     *
     * @return GetMissionResponse
     */
    public function getMission($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMissionWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a notification policy.
     *
     * @remarks
     * Queries a specified notification policy by using the workspace ID and UUID. If the UUID does not exist, a ResourceNotFound error is returned.
     *
     * @param request - GetNotifyPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetNotifyPolicyResponse
     *
     * @param GetNotifyPolicyRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetNotifyPolicyResponse
     */
    public function getNotifyPolicyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->uuid) {
            @$query['uuid'] = $request->uuid;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetNotifyPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/eventbase/notify-policy',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetNotifyPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a notification policy.
     *
     * @remarks
     * Queries a specified notification policy by using the workspace ID and UUID. If the UUID does not exist, a ResourceNotFound error is returned.
     *
     * @param request - GetNotifyPolicyRequest
     *
     * @returns GetNotifyPolicyResponse
     *
     * @param GetNotifyPolicyRequest $request
     *
     * @return GetNotifyPolicyResponse
     */
    public function getNotifyPolicy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getNotifyPolicyWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a notification policy.
     *
     * @param request - GetNotifyStrategyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetNotifyStrategyResponse
     *
     * @param string                   $notifyStrategyId
     * @param GetNotifyStrategyRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetNotifyStrategyResponse
     */
    public function getNotifyStrategyWithOptions($notifyStrategyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetNotifyStrategy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/notifyStrategies/' . Url::percentEncode($notifyStrategyId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetNotifyStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a notification policy.
     *
     * @param request - GetNotifyStrategyRequest
     *
     * @returns GetNotifyStrategyResponse
     *
     * @param string                   $notifyStrategyId
     * @param GetNotifyStrategyRequest $request
     *
     * @return GetNotifyStrategyResponse
     */
    public function getNotifyStrategy($notifyStrategyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getNotifyStrategyWithOptions($notifyStrategyId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the on-call schedule.
     *
     * @remarks
     * Creates an on-call schedule.
     *
     * @param request - GetOncallScheduleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOncallScheduleResponse
     *
     * @param string                   $oncallScheduleId
     * @param GetOncallScheduleRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetOncallScheduleResponse
     */
    public function getOncallScheduleWithOptions($oncallScheduleId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetOncallSchedule',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/oncallSchedule/' . Url::percentEncode($oncallScheduleId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetOncallScheduleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the on-call schedule.
     *
     * @remarks
     * Creates an on-call schedule.
     *
     * @param request - GetOncallScheduleRequest
     *
     * @returns GetOncallScheduleResponse
     *
     * @param string                   $oncallScheduleId
     * @param GetOncallScheduleRequest $request
     *
     * @return GetOncallScheduleResponse
     */
    public function getOncallSchedule($oncallScheduleId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getOncallScheduleWithOptions($oncallScheduleId, $request, $headers, $runtime);
    }

    /**
     * Queries pipelines.
     *
     * @param request - GetPipelineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPipelineResponse
     *
     * @param string             $workspace
     * @param string             $pipelineName
     * @param GetPipelineRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return GetPipelineResponse
     */
    public function getPipelineWithOptions($workspace, $pipelineName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetPipeline',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/pipeline/' . Url::percentEncode($pipelineName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPipelineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries pipelines.
     *
     * @param request - GetPipelineRequest
     *
     * @returns GetPipelineResponse
     *
     * @param string             $workspace
     * @param string             $pipelineName
     * @param GetPipelineRequest $request
     *
     * @return GetPipelineResponse
     */
    public function getPipeline($workspace, $pipelineName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPipelineWithOptions($workspace, $pipelineName, $request, $headers, $runtime);
    }

    /**
     * Queries the details of a specified Prometheus instance.
     *
     * @remarks
     * Retrieves the details of a Prometheus instance.
     *
     * @param request - GetPrometheusInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPrometheusInstanceResponse
     *
     * @param string                       $prometheusInstanceId
     * @param GetPrometheusInstanceRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return GetPrometheusInstanceResponse
     */
    public function getPrometheusInstanceWithOptions($prometheusInstanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliyunLang) {
            @$query['aliyunLang'] = $request->aliyunLang;
        }

        if (null !== $request->resourceGroupId) {
            @$query['resourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPrometheusInstance',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-instances/' . Url::percentEncode($prometheusInstanceId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPrometheusInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a specified Prometheus instance.
     *
     * @remarks
     * Retrieves the details of a Prometheus instance.
     *
     * @param request - GetPrometheusInstanceRequest
     *
     * @returns GetPrometheusInstanceResponse
     *
     * @param string                       $prometheusInstanceId
     * @param GetPrometheusInstanceRequest $request
     *
     * @return GetPrometheusInstanceResponse
     */
    public function getPrometheusInstance($prometheusInstanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPrometheusInstanceWithOptions($prometheusInstanceId, $request, $headers, $runtime);
    }

    /**
     * Queries the Prometheus user configurations.
     *
     * @param request - GetPrometheusUserSettingRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPrometheusUserSettingResponse
     *
     * @param GetPrometheusUserSettingRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return GetPrometheusUserSettingResponse
     */
    public function getPrometheusUserSettingWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliyunLang) {
            @$query['aliyunLang'] = $request->aliyunLang;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPrometheusUserSetting',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-user-setting',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPrometheusUserSettingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the Prometheus user configurations.
     *
     * @param request - GetPrometheusUserSettingRequest
     *
     * @returns GetPrometheusUserSettingResponse
     *
     * @param GetPrometheusUserSettingRequest $request
     *
     * @return GetPrometheusUserSettingResponse
     */
    public function getPrometheusUserSetting($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPrometheusUserSettingWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the details of a specified Prometheus view instance.
     *
     * @remarks
     * Queries a specified Prometheus view instance.
     *
     * @param request - GetPrometheusViewRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPrometheusViewResponse
     *
     * @param string                   $prometheusViewId
     * @param GetPrometheusViewRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetPrometheusViewResponse
     */
    public function getPrometheusViewWithOptions($prometheusViewId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliyunLang) {
            @$query['aliyunLang'] = $request->aliyunLang;
        }

        if (null !== $request->resourceGroupId) {
            @$query['resourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPrometheusView',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-views/' . Url::percentEncode($prometheusViewId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPrometheusViewResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a specified Prometheus view instance.
     *
     * @remarks
     * Queries a specified Prometheus view instance.
     *
     * @param request - GetPrometheusViewRequest
     *
     * @returns GetPrometheusViewResponse
     *
     * @param string                   $prometheusViewId
     * @param GetPrometheusViewRequest $request
     *
     * @return GetPrometheusViewResponse
     */
    public function getPrometheusView($prometheusViewId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPrometheusViewWithOptions($prometheusViewId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the signature parameters required for uploading RUM symbol files.
     *
     * @param request - GetRumSymbolFileParamsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRumSymbolFileParamsResponse
     *
     * @param GetRumSymbolFileParamsRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GetRumSymbolFileParamsResponse
     */
    public function getRumSymbolFileParamsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->debugId) {
            @$body['debugId'] = $request->debugId;
        }

        if (null !== $request->fileKind) {
            @$body['fileKind'] = $request->fileKind;
        }

        if (null !== $request->fileName) {
            @$body['fileName'] = $request->fileName;
        }

        if (null !== $request->serviceId) {
            @$body['serviceId'] = $request->serviceId;
        }

        if (null !== $request->version) {
            @$body['version'] = $request->version;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetRumSymbolFileParams',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/rum/symbolFile/upload/policies',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRumSymbolFileParamsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the signature parameters required for uploading RUM symbol files.
     *
     * @param request - GetRumSymbolFileParamsRequest
     *
     * @returns GetRumSymbolFileParamsResponse
     *
     * @param GetRumSymbolFileParamsRequest $request
     *
     * @return GetRumSymbolFileParamsResponse
     */
    public function getRumSymbolFileParams($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRumSymbolFileParamsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the symbol files uploaded by Real User Monitoring (RUM) users, and supports filtering by platform, file type, version, and keywords.
     *
     * @param request - GetRumSymbolFilesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRumSymbolFilesResponse
     *
     * @param GetRumSymbolFilesRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetRumSymbolFilesResponse
     */
    public function getRumSymbolFilesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->artifactType) {
            @$body['artifactType'] = $request->artifactType;
        }

        if (null !== $request->keywords) {
            @$body['keywords'] = $request->keywords;
        }

        if (null !== $request->nextToken) {
            @$body['nextToken'] = $request->nextToken;
        }

        if (null !== $request->pageSize) {
            @$body['pageSize'] = $request->pageSize;
        }

        if (null !== $request->platform) {
            @$body['platform'] = $request->platform;
        }

        if (null !== $request->serviceId) {
            @$body['serviceId'] = $request->serviceId;
        }

        if (null !== $request->version) {
            @$body['version'] = $request->version;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetRumSymbolFiles',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/rum/symbolFiles/query',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRumSymbolFilesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the symbol files uploaded by Real User Monitoring (RUM) users, and supports filtering by platform, file type, version, and keywords.
     *
     * @param request - GetRumSymbolFilesRequest
     *
     * @returns GetRumSymbolFilesResponse
     *
     * @param GetRumSymbolFilesRequest $request
     *
     * @return GetRumSymbolFilesResponse
     */
    public function getRumSymbolFiles($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRumSymbolFilesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the symbolicated stack trace for Real User Monitoring (RUM).
     *
     * @param request - GetRumSymbolicStackRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRumSymbolicStackResponse
     *
     * @param GetRumSymbolicStackRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetRumSymbolicStackResponse
     */
    public function getRumSymbolicStackWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->fileInfo) {
            @$body['fileInfo'] = $request->fileInfo;
        }

        if (null !== $request->images) {
            @$body['images'] = $request->images;
        }

        if (null !== $request->pid) {
            @$body['pid'] = $request->pid;
        }

        if (null !== $request->serviceId) {
            @$body['serviceId'] = $request->serviceId;
        }

        if (null !== $request->stack) {
            @$body['stack'] = $request->stack;
        }

        if (null !== $request->stackType) {
            @$body['stackType'] = $request->stackType;
        }

        if (null !== $request->threadId) {
            @$body['threadId'] = $request->threadId;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetRumSymbolicStack',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/rum/symbolic',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRumSymbolicStackResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the symbolicated stack trace for Real User Monitoring (RUM).
     *
     * @param request - GetRumSymbolicStackRequest
     *
     * @returns GetRumSymbolicStackResponse
     *
     * @param GetRumSymbolicStackRequest $request
     *
     * @return GetRumSymbolicStackResponse
     */
    public function getRumSymbolicStack($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRumSymbolicStackWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the application observability service.
     *
     * @param request - GetServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetServiceResponse
     *
     * @param string            $workspace
     * @param string            $serviceId
     * @param GetServiceRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return GetServiceResponse
     */
    public function getServiceWithOptions($workspace, $serviceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetService',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/service/' . Url::percentEncode($serviceId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the application observability service.
     *
     * @param request - GetServiceRequest
     *
     * @returns GetServiceResponse
     *
     * @param string            $workspace
     * @param string            $serviceId
     * @param GetServiceRequest $request
     *
     * @return GetServiceResponse
     */
    public function getService($workspace, $serviceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getServiceWithOptions($workspace, $serviceId, $request, $headers, $runtime);
    }

    /**
     * Queries the application monitoring dictionary in a specified workspace and returns the text corresponding to exception, SQL, or API codes by application.
     *
     * @param request - GetServiceDictionaryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetServiceDictionaryResponse
     *
     * @param string                      $workspace
     * @param string                      $type
     * @param GetServiceDictionaryRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return GetServiceDictionaryResponse
     */
    public function getServiceDictionaryWithOptions($workspace, $type, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->metaKeys) {
            @$body['metaKeys'] = $request->metaKeys;
        }

        if (null !== $request->metaType) {
            @$body['metaType'] = $request->metaType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetServiceDictionary',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/service-dictionary/' . Url::percentEncode($type) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetServiceDictionaryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the application monitoring dictionary in a specified workspace and returns the text corresponding to exception, SQL, or API codes by application.
     *
     * @param request - GetServiceDictionaryRequest
     *
     * @returns GetServiceDictionaryResponse
     *
     * @param string                      $workspace
     * @param string                      $type
     * @param GetServiceDictionaryRequest $request
     *
     * @return GetServiceDictionaryResponse
     */
    public function getServiceDictionary($workspace, $type, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getServiceDictionaryWithOptions($workspace, $type, $request, $headers, $runtime);
    }

    /**
     * Retrieves the application observability instance.
     *
     * @param request - GetServiceObservabilityRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetServiceObservabilityResponse
     *
     * @param string                         $workspace
     * @param string                         $type
     * @param GetServiceObservabilityRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return GetServiceObservabilityResponse
     */
    public function getServiceObservabilityWithOptions($workspace, $type, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetServiceObservability',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/service-observability/' . Url::percentEncode($type) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetServiceObservabilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the application observability instance.
     *
     * @param request - GetServiceObservabilityRequest
     *
     * @returns GetServiceObservabilityResponse
     *
     * @param string                         $workspace
     * @param string                         $type
     * @param GetServiceObservabilityRequest $request
     *
     * @return GetServiceObservabilityResponse
     */
    public function getServiceObservability($workspace, $type, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getServiceObservabilityWithOptions($workspace, $type, $request, $headers, $runtime);
    }

    /**
     * Queries service association entries.
     *
     * @remarks
     * Retrieves service association entries.
     *
     * @param request - GetServiceRecordRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetServiceRecordResponse
     *
     * @param string                  $workspace
     * @param string                  $serviceId
     * @param GetServiceRecordRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetServiceRecordResponse
     */
    public function getServiceRecordWithOptions($workspace, $serviceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->recordType) {
            @$query['recordType'] = $request->recordType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetServiceRecord',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/service/' . Url::percentEncode($serviceId) . '/record',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetServiceRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries service association entries.
     *
     * @remarks
     * Retrieves service association entries.
     *
     * @param request - GetServiceRecordRequest
     *
     * @returns GetServiceRecordResponse
     *
     * @param string                  $workspace
     * @param string                  $serviceId
     * @param GetServiceRecordRequest $request
     *
     * @return GetServiceRecordResponse
     */
    public function getServiceRecord($workspace, $serviceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getServiceRecordWithOptions($workspace, $serviceId, $request, $headers, $runtime);
    }

    /**
     * Queries the details of a single service task under a specified application.
     *
     * @remarks
     * Queries the details of a single service task based on the task ID. The response content varies depending on the task type. For heapdump, the response returns heap dump task information. For LiveDebug, the response returns task records and fields such as taskConfig (extraInfo).
     *
     * @param request - GetServiceTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetServiceTaskResponse
     *
     * @param string                $workspace
     * @param string                $serviceId
     * @param string                $taskId
     * @param GetServiceTaskRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetServiceTaskResponse
     */
    public function getServiceTaskWithOptions($workspace, $serviceId, $taskId, $request, $headers, $runtime)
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
            'action' => 'GetServiceTask',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/serviceTask/' . Url::percentEncode($workspace) . '/' . Url::percentEncode($serviceId) . '/task/' . Url::percentEncode($taskId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetServiceTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a single service task under a specified application.
     *
     * @remarks
     * Queries the details of a single service task based on the task ID. The response content varies depending on the task type. For heapdump, the response returns heap dump task information. For LiveDebug, the response returns task records and fields such as taskConfig (extraInfo).
     *
     * @param request - GetServiceTaskRequest
     *
     * @returns GetServiceTaskResponse
     *
     * @param string                $workspace
     * @param string                $serviceId
     * @param string                $taskId
     * @param GetServiceTaskRequest $request
     *
     * @return GetServiceTaskResponse
     */
    public function getServiceTask($workspace, $serviceId, $taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getServiceTaskWithOptions($workspace, $serviceId, $taskId, $request, $headers, $runtime);
    }

    /**
     * Queries the configuration and status of a single site monitoring task by task ID.
     *
     * @param request - GetSiteMonitorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSiteMonitorResponse
     *
     * @param string                $taskId
     * @param GetSiteMonitorRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetSiteMonitorResponse
     */
    public function getSiteMonitorWithOptions($taskId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetSiteMonitor',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/sitemonitor/' . Url::percentEncode($taskId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSiteMonitorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the configuration and status of a single site monitoring task by task ID.
     *
     * @param request - GetSiteMonitorRequest
     *
     * @returns GetSiteMonitorResponse
     *
     * @param string                $taskId
     * @param GetSiteMonitorRequest $request
     *
     * @return GetSiteMonitorResponse
     */
    public function getSiteMonitor($taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSiteMonitorWithOptions($taskId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a subscription.
     *
     * @param request - GetSubscriptionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSubscriptionResponse
     *
     * @param string                 $subscriptionId
     * @param GetSubscriptionRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetSubscriptionResponse
     */
    public function getSubscriptionWithOptions($subscriptionId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSubscription',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/subscriptions/' . Url::percentEncode($subscriptionId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSubscriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a subscription.
     *
     * @param request - GetSubscriptionRequest
     *
     * @returns GetSubscriptionResponse
     *
     * @param string                 $subscriptionId
     * @param GetSubscriptionRequest $request
     *
     * @return GetSubscriptionResponse
     */
    public function getSubscription($subscriptionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSubscriptionWithOptions($subscriptionId, $request, $headers, $runtime);
    }

    /**
     * Queries the details of a specified subscription and notification policy based on the workspace and policy ID.
     *
     * @param request - GetSubscriptionAndNotifyStrategyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSubscriptionAndNotifyStrategyResponse
     *
     * @param GetSubscriptionAndNotifyStrategyRequest $request
     * @param string[]                                $headers
     * @param RuntimeOptions                          $runtime
     *
     * @return GetSubscriptionAndNotifyStrategyResponse
     */
    public function getSubscriptionAndNotifyStrategyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->uuid) {
            @$query['uuid'] = $request->uuid;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSubscriptionAndNotifyStrategy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/eventbase/strategy/subscription-and-notify/get',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSubscriptionAndNotifyStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a specified subscription and notification policy based on the workspace and policy ID.
     *
     * @param request - GetSubscriptionAndNotifyStrategyRequest
     *
     * @returns GetSubscriptionAndNotifyStrategyResponse
     *
     * @param GetSubscriptionAndNotifyStrategyRequest $request
     *
     * @return GetSubscriptionAndNotifyStrategyResponse
     */
    public function getSubscriptionAndNotifyStrategy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSubscriptionAndNotifyStrategyWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a session.
     *
     * @remarks
     * Retrieves a session.
     *
     * @param request - GetThreadRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetThreadResponse
     *
     * @param string           $name
     * @param string           $threadId
     * @param GetThreadRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetThreadResponse
     */
    public function getThreadWithOptions($name, $threadId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetThread',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/thread/' . Url::percentEncode($threadId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetThreadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a session.
     *
     * @remarks
     * Retrieves a session.
     *
     * @param request - GetThreadRequest
     *
     * @returns GetThreadResponse
     *
     * @param string           $name
     * @param string           $threadId
     * @param GetThreadRequest $request
     *
     * @return GetThreadResponse
     */
    public function getThread($name, $threadId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getThreadWithOptions($name, $threadId, $request, $headers, $runtime);
    }

    /**
     * Retrieves session data.
     *
     * @remarks
     * Retrieves session data.
     *
     * @param request - GetThreadDataRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetThreadDataResponse
     *
     * @param string               $name
     * @param string               $threadId
     * @param GetThreadDataRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetThreadDataResponse
     */
    public function getThreadDataWithOptions($name, $threadId, $request, $headers, $runtime)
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
            'action' => 'GetThreadData',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/thread/' . Url::percentEncode($threadId) . '/data',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetThreadDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves session data.
     *
     * @remarks
     * Retrieves session data.
     *
     * @param request - GetThreadDataRequest
     *
     * @returns GetThreadDataResponse
     *
     * @param string               $name
     * @param string               $threadId
     * @param GetThreadDataRequest $request
     *
     * @return GetThreadDataResponse
     */
    public function getThreadData($name, $threadId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getThreadDataWithOptions($name, $threadId, $request, $headers, $runtime);
    }

    /**
     * Retrieves Umodel configuration information.
     *
     * @remarks
     * Retrieves Umodel configuration information.
     *
     * @param request - GetUmodelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUmodelResponse
     *
     * @param string           $workspace
     * @param GetUmodelRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetUmodelResponse
     */
    public function getUmodelWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetUmodel',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/umodel',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetUmodelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves Umodel configuration information.
     *
     * @remarks
     * Retrieves Umodel configuration information.
     *
     * @param request - GetUmodelRequest
     *
     * @returns GetUmodelResponse
     *
     * @param string           $workspace
     * @param GetUmodelRequest $request
     *
     * @return GetUmodelResponse
     */
    public function getUmodel($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getUmodelWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Retrieves the referenced public Umodel schema.
     *
     * @param request - GetUmodelCommonSchemaRefRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUmodelCommonSchemaRefResponse
     *
     * @param string                          $workspace
     * @param GetUmodelCommonSchemaRefRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return GetUmodelCommonSchemaRefResponse
     */
    public function getUmodelCommonSchemaRefWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetUmodelCommonSchemaRef',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/umodel/common-schema-ref',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetUmodelCommonSchemaRefResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the referenced public Umodel schema.
     *
     * @param request - GetUmodelCommonSchemaRefRequest
     *
     * @returns GetUmodelCommonSchemaRefResponse
     *
     * @param string                          $workspace
     * @param GetUmodelCommonSchemaRefRequest $request
     *
     * @return GetUmodelCommonSchemaRefResponse
     */
    public function getUmodelCommonSchemaRef($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getUmodelCommonSchemaRefWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Retrieves graph data associated with a Umodel.
     *
     * @remarks
     * This operation retrieves the graph data associated with a Umodel.
     *
     * @param request - GetUmodelDataRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetUmodelDataResponse
     *
     * @param string               $workspace
     * @param GetUmodelDataRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetUmodelDataResponse
     */
    public function getUmodelDataWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->method) {
            @$query['method'] = $request->method;
        }

        $body = [];
        if (null !== $request->content) {
            @$body['content'] = $request->content;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetUmodelData',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/umodel/graph',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetUmodelDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves graph data associated with a Umodel.
     *
     * @remarks
     * This operation retrieves the graph data associated with a Umodel.
     *
     * @param request - GetUmodelDataRequest
     *
     * @returns GetUmodelDataResponse
     *
     * @param string               $workspace
     * @param GetUmodelDataRequest $request
     *
     * @return GetUmodelDataResponse
     */
    public function getUmodelData($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getUmodelDataWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Retrieves a workspace.
     *
     * @param request - GetWorkspaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWorkspaceResponse
     *
     * @param string              $workspaceName
     * @param GetWorkspaceRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetWorkspaceResponse
     */
    public function getWorkspaceWithOptions($workspaceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetWorkspace',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspaceName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a workspace.
     *
     * @param request - GetWorkspaceRequest
     *
     * @returns GetWorkspaceResponse
     *
     * @param string              $workspaceName
     * @param GetWorkspaceRequest $request
     *
     * @return GetWorkspaceResponse
     */
    public function getWorkspace($workspaceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getWorkspaceWithOptions($workspaceName, $request, $headers, $runtime);
    }

    /**
     * Imports alert rules in JSON or PrometheusRule YAML format in batches into a CloudMonitor 2.0 workspace and returns the import statistics and processing results for each rule.
     *
     * @param request - ImportAlertRulesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ImportAlertRulesResponse
     *
     * @param ImportAlertRulesRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ImportAlertRulesResponse
     */
    public function importAlertRulesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->format) {
            @$query['format'] = $request->format;
        }

        if (null !== $request->importMode) {
            @$query['importMode'] = $request->importMode;
        }

        if (null !== $request->ruleConfig) {
            @$query['ruleConfig'] = $request->ruleConfig;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $body = [];
        if (null !== $request->body) {
            @$body['body'] = $request->body;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ImportAlertRules',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertRules/action/import',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ImportAlertRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Imports alert rules in JSON or PrometheusRule YAML format in batches into a CloudMonitor 2.0 workspace and returns the import statistics and processing results for each rule.
     *
     * @param request - ImportAlertRulesRequest
     *
     * @returns ImportAlertRulesResponse
     *
     * @param ImportAlertRulesRequest $request
     *
     * @return ImportAlertRulesResponse
     */
    public function importAlertRules($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->importAlertRulesWithOptions($request, $headers, $runtime);
    }

    /**
     * Initializes alert resources for a CloudMonitor workspace.
     *
     * @param request - InitCmsAlertResourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InitCmsAlertResourcesResponse
     *
     * @param InitCmsAlertResourcesRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return InitCmsAlertResourcesResponse
     */
    public function initCmsAlertResourcesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'InitCmsAlertResources',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/cms/alert/init',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return InitCmsAlertResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initializes alert resources for a CloudMonitor workspace.
     *
     * @param request - InitCmsAlertResourcesRequest
     *
     * @returns InitCmsAlertResourcesResponse
     *
     * @param InitCmsAlertResourcesRequest $request
     *
     * @return InitCmsAlertResourcesResponse
     */
    public function initCmsAlertResources($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->initCmsAlertResourcesWithOptions($request, $headers, $runtime);
    }

    /**
     * Initializes the synthetic monitoring resources in a workspace.
     *
     * @param request - InitializeSyntheticsResourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InitializeSyntheticsResourcesResponse
     *
     * @param InitializeSyntheticsResourcesRequest $request
     * @param string[]                             $headers
     * @param RuntimeOptions                       $runtime
     *
     * @return InitializeSyntheticsResourcesResponse
     */
    public function initializeSyntheticsResourcesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        if (null !== $request->workspaceRegion) {
            @$query['workspaceRegion'] = $request->workspaceRegion;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'InitializeSyntheticsResources',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/synthetics/initialization',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return InitializeSyntheticsResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Initializes the synthetic monitoring resources in a workspace.
     *
     * @param request - InitializeSyntheticsResourcesRequest
     *
     * @returns InitializeSyntheticsResourcesResponse
     *
     * @param InitializeSyntheticsResourcesRequest $request
     *
     * @return InitializeSyntheticsResourcesResponse
     */
    public function initializeSyntheticsResources($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->initializeSyntheticsResourcesWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists the releases of an add-on.
     *
     * @remarks
     * Queries the list of integration configurations.
     *
     * @param request - ListAddonReleasesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAddonReleasesResponse
     *
     * @param string                   $policyId
     * @param ListAddonReleasesRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListAddonReleasesResponse
     */
    public function listAddonReleasesWithOptions($policyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addonName) {
            @$query['addonName'] = $request->addonName;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->parentAddonReleaseId) {
            @$query['parentAddonReleaseId'] = $request->parentAddonReleaseId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAddonReleases',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies/' . Url::percentEncode($policyId) . '/addon-releases',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAddonReleasesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the releases of an add-on.
     *
     * @remarks
     * Queries the list of integration configurations.
     *
     * @param request - ListAddonReleasesRequest
     *
     * @returns ListAddonReleasesResponse
     *
     * @param string                   $policyId
     * @param ListAddonReleasesRequest $request
     *
     * @return ListAddonReleasesResponse
     */
    public function listAddonReleases($policyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAddonReleasesWithOptions($policyId, $request, $headers, $runtime);
    }

    /**
     * Queries the grouped product list in the new Integration Center.
     *
     * @remarks
     * Creates a site monitoring task.
     *
     * @param request - ListAddonsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAddonsResponse
     *
     * @param ListAddonsRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return ListAddonsResponse
     */
    public function listAddonsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliyunLang) {
            @$query['aliyunLang'] = $request->aliyunLang;
        }

        if (null !== $request->apiVersion) {
            @$query['apiVersion'] = $request->apiVersion;
        }

        if (null !== $request->category) {
            @$query['category'] = $request->category;
        }

        if (null !== $request->regexp) {
            @$query['regexp'] = $request->regexp;
        }

        if (null !== $request->search) {
            @$query['search'] = $request->search;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAddons',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/addons',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAddonsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the grouped product list in the new Integration Center.
     *
     * @remarks
     * Creates a site monitoring task.
     *
     * @param request - ListAddonsRequest
     *
     * @returns ListAddonsResponse
     *
     * @param ListAddonsRequest $request
     *
     * @return ListAddonsResponse
     */
    public function listAddons($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAddonsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of aggregation task groups.
     *
     * @param tmpReq - ListAggTaskGroupsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAggTaskGroupsResponse
     *
     * @param string                   $instanceId
     * @param ListAggTaskGroupsRequest $tmpReq
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListAggTaskGroupsResponse
     */
    public function listAggTaskGroupsWithOptions($instanceId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListAggTaskGroupsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'tags', 'json');
        }

        $query = [];
        if (null !== $request->filterAggTaskGroupIds) {
            @$query['filterAggTaskGroupIds'] = $request->filterAggTaskGroupIds;
        }

        if (null !== $request->filterAggTaskGroupNames) {
            @$query['filterAggTaskGroupNames'] = $request->filterAggTaskGroupNames;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->query) {
            @$query['query'] = $request->query;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->tagsShrink) {
            @$query['tags'] = $request->tagsShrink;
        }

        if (null !== $request->targetPrometheusId) {
            @$query['targetPrometheusId'] = $request->targetPrometheusId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAggTaskGroups',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-instances/' . Url::percentEncode($instanceId) . '/agg-task-groups',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAggTaskGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of aggregation task groups.
     *
     * @param request - ListAggTaskGroupsRequest
     *
     * @returns ListAggTaskGroupsResponse
     *
     * @param string                   $instanceId
     * @param ListAggTaskGroupsRequest $request
     *
     * @return ListAggTaskGroupsResponse
     */
    public function listAggTaskGroups($instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAggTaskGroupsWithOptions($instanceId, $request, $headers, $runtime);
    }

    /**
     * Performs a paging query for available AI agent registration records for selection when you subscribe to events.
     *
     * @param request - ListAiAgentRegistrationsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAiAgentRegistrationsResponse
     *
     * @param ListAiAgentRegistrationsRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return ListAiAgentRegistrationsResponse
     */
    public function listAiAgentRegistrationsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAiAgentRegistrations',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/eventbase/agent/list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAiAgentRegistrationsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query for available AI agent registration records for selection when you subscribe to events.
     *
     * @param request - ListAiAgentRegistrationsRequest
     *
     * @returns ListAiAgentRegistrationsResponse
     *
     * @param ListAiAgentRegistrationsRequest $request
     *
     * @return ListAiAgentRegistrationsResponse
     */
    public function listAiAgentRegistrations($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAiAgentRegistrationsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries alert action integrations.
     *
     * @param tmpReq - ListAlertActionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertActionsResponse
     *
     * @param ListAlertActionsRequest $tmpReq
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListAlertActionsResponse
     */
    public function listAlertActionsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListAlertActionsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->alertActionIds) {
            $request->alertActionIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->alertActionIds, 'alertActionIds', 'json');
        }

        $query = [];
        if (null !== $request->alertActionIdsShrink) {
            @$query['alertActionIds'] = $request->alertActionIdsShrink;
        }

        if (null !== $request->alertActionName) {
            @$query['alertActionName'] = $request->alertActionName;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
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
            'action' => 'ListAlertActions',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertActions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAlertActionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries alert action integrations.
     *
     * @param request - ListAlertActionsRequest
     *
     * @returns ListAlertActionsResponse
     *
     * @param ListAlertActionsRequest $request
     *
     * @return ListAlertActionsResponse
     */
    public function listAlertActions($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAlertActionsWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists integrations.
     *
     * @remarks
     * Queries a list of integrations.
     *
     * @param request - ListAlertEventIntegrationPoliciesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertEventIntegrationPoliciesResponse
     *
     * @param ListAlertEventIntegrationPoliciesRequest $request
     * @param string[]                                 $headers
     * @param RuntimeOptions                           $runtime
     *
     * @return ListAlertEventIntegrationPoliciesResponse
     */
    public function listAlertEventIntegrationPoliciesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alertEventIntegrationPolicyId) {
            @$query['alertEventIntegrationPolicyId'] = $request->alertEventIntegrationPolicyId;
        }

        if (null !== $request->alertEventIntegrationPolicyName) {
            @$query['alertEventIntegrationPolicyName'] = $request->alertEventIntegrationPolicyName;
        }

        if (null !== $request->direction) {
            @$query['direction'] = $request->direction;
        }

        if (null !== $request->enable) {
            @$query['enable'] = $request->enable;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->orderBy) {
            @$query['orderBy'] = $request->orderBy;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAlertEventIntegrationPolicies',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertEventIntegrationPolicies',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAlertEventIntegrationPoliciesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists integrations.
     *
     * @remarks
     * Queries a list of integrations.
     *
     * @param request - ListAlertEventIntegrationPoliciesRequest
     *
     * @returns ListAlertEventIntegrationPoliciesResponse
     *
     * @param ListAlertEventIntegrationPoliciesRequest $request
     *
     * @return ListAlertEventIntegrationPoliciesResponse
     */
    public function listAlertEventIntegrationPolicies($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAlertEventIntegrationPoliciesWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paged query by paging to retrieve the monitoring alert history records in CloudMonitor 2.0.
     *
     * @remarks
     * Performs a paged query by paging to retrieve the monitoring alert history records in CloudMonitor 2.0. You can filter the records by multiple dimensions such as alert rule, alert status, alert level, alert object, workspace, time range, label, notification recipient, observed object type, and data source type. You can also use the structured filter parameter to implement more flexible combined queries.
     *
     * @param tmpReq - ListAlertHistoriesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertHistoriesResponse
     *
     * @param ListAlertHistoriesRequest $tmpReq
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListAlertHistoriesResponse
     */
    public function listAlertHistoriesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListAlertHistoriesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->labelFilter) {
            $request->labelFilterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labelFilter, 'labelFilter', 'json');
        }

        if (null !== $tmpReq->notificationFilter) {
            $request->notificationFilterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->notificationFilter, 'notificationFilter', 'json');
        }

        $query = [];
        if (null !== $request->alertHistoryId) {
            @$query['alertHistoryId'] = $request->alertHistoryId;
        }

        if (null !== $request->alertRuleId) {
            @$query['alertRuleId'] = $request->alertRuleId;
        }

        if (null !== $request->bizSource) {
            @$query['bizSource'] = $request->bizSource;
        }

        if (null !== $request->cmsNamespace) {
            @$query['cmsNamespace'] = $request->cmsNamespace;
        }

        if (null !== $request->cmsProductCategory) {
            @$query['cmsProductCategory'] = $request->cmsProductCategory;
        }

        if (null !== $request->displayNameKeyWord) {
            @$query['displayNameKeyWord'] = $request->displayNameKeyWord;
        }

        if (null !== $request->instanceKey) {
            @$query['instanceKey'] = $request->instanceKey;
        }

        if (null !== $request->labelFilterShrink) {
            @$query['labelFilter'] = $request->labelFilterShrink;
        }

        if (null !== $request->latestLevel) {
            @$query['latestLevel'] = $request->latestLevel;
        }

        if (null !== $request->maxLevel) {
            @$query['maxLevel'] = $request->maxLevel;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->migrationStatus) {
            @$query['migrationStatus'] = $request->migrationStatus;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->notificationFilterShrink) {
            @$query['notificationFilter'] = $request->notificationFilterShrink;
        }

        if (null !== $request->observeRelationType) {
            @$query['observeRelationType'] = $request->observeRelationType;
        }

        if (null !== $request->observeResourceDomain) {
            @$query['observeResourceDomain'] = $request->observeResourceDomain;
        }

        if (null !== $request->observeResourceGlobalScope) {
            @$query['observeResourceGlobalScope'] = $request->observeResourceGlobalScope;
        }

        if (null !== $request->observeResourceInstanceId) {
            @$query['observeResourceInstanceId'] = $request->observeResourceInstanceId;
        }

        if (null !== $request->observeResourceType) {
            @$query['observeResourceType'] = $request->observeResourceType;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->partitionKey) {
            @$query['partitionKey'] = $request->partitionKey;
        }

        if (null !== $request->startTimeFrom) {
            @$query['startTimeFrom'] = $request->startTimeFrom;
        }

        if (null !== $request->startTimeTo) {
            @$query['startTimeTo'] = $request->startTimeTo;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAlertHistories',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertHistories',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAlertHistoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query by paging to retrieve the monitoring alert history records in CloudMonitor 2.0.
     *
     * @remarks
     * Performs a paged query by paging to retrieve the monitoring alert history records in CloudMonitor 2.0. You can filter the records by multiple dimensions such as alert rule, alert status, alert level, alert object, workspace, time range, label, notification recipient, observed object type, and data source type. You can also use the structured filter parameter to implement more flexible combined queries.
     *
     * @param request - ListAlertHistoriesRequest
     *
     * @returns ListAlertHistoriesResponse
     *
     * @param ListAlertHistoriesRequest $request
     *
     * @return ListAlertHistoriesResponse
     */
    public function listAlertHistories($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAlertHistoriesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the alert metric groups in CloudMonitor 2.0.
     *
     * @param request - ListAlertMetricGroupsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertMetricGroupsResponse
     *
     * @param ListAlertMetricGroupsRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListAlertMetricGroupsResponse
     */
    public function listAlertMetricGroupsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alertMetricGroupId) {
            @$query['alertMetricGroupId'] = $request->alertMetricGroupId;
        }

        if (null !== $request->alertMetricGroupIdPrefix) {
            @$query['alertMetricGroupIdPrefix'] = $request->alertMetricGroupIdPrefix;
        }

        if (null !== $request->datasourceType) {
            @$query['datasourceType'] = $request->datasourceType;
        }

        if (null !== $request->includeDetails) {
            @$query['includeDetails'] = $request->includeDetails;
        }

        if (null !== $request->lang) {
            @$query['lang'] = $request->lang;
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
            'action' => 'ListAlertMetricGroups',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertMetricGroups',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAlertMetricGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the alert metric groups in CloudMonitor 2.0.
     *
     * @param request - ListAlertMetricGroupsRequest
     *
     * @returns ListAlertMetricGroupsResponse
     *
     * @param ListAlertMetricGroupsRequest $request
     *
     * @return ListAlertMetricGroupsResponse
     */
    public function listAlertMetricGroups($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAlertMetricGroupsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of alert metrics for CloudMonitor 2.0.
     *
     * @param request - ListAlertMetricsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertMetricsResponse
     *
     * @param ListAlertMetricsRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListAlertMetricsResponse
     */
    public function listAlertMetricsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alertMetricId) {
            @$query['alertMetricId'] = $request->alertMetricId;
        }

        if (null !== $request->group) {
            @$query['group'] = $request->group;
        }

        if (null !== $request->includeDetails) {
            @$query['includeDetails'] = $request->includeDetails;
        }

        if (null !== $request->lang) {
            @$query['lang'] = $request->lang;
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
            'action' => 'ListAlertMetrics',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertMetrics',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAlertMetricsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of alert metrics for CloudMonitor 2.0.
     *
     * @param request - ListAlertMetricsRequest
     *
     * @returns ListAlertMetricsResponse
     *
     * @param ListAlertMetricsRequest $request
     *
     * @return ListAlertMetricsResponse
     */
    public function listAlertMetrics($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAlertMetricsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries notification templates.
     *
     * @param tmpReq - ListAlertNotifyTemplatesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertNotifyTemplatesResponse
     *
     * @param ListAlertNotifyTemplatesRequest $tmpReq
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return ListAlertNotifyTemplatesResponse
     */
    public function listAlertNotifyTemplatesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListAlertNotifyTemplatesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->alertNotifyTemplateIds) {
            $request->alertNotifyTemplateIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->alertNotifyTemplateIds, 'alertNotifyTemplateIds', 'json');
        }

        $query = [];
        if (null !== $request->alertNotifyTemplateIdsShrink) {
            @$query['alertNotifyTemplateIds'] = $request->alertNotifyTemplateIdsShrink;
        }

        if (null !== $request->alertNotifyTemplateName) {
            @$query['alertNotifyTemplateName'] = $request->alertNotifyTemplateName;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->programLang) {
            @$query['programLang'] = $request->programLang;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAlertNotifyTemplates',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertNotifyTemplate',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAlertNotifyTemplatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries notification templates.
     *
     * @param request - ListAlertNotifyTemplatesRequest
     *
     * @returns ListAlertNotifyTemplatesResponse
     *
     * @param ListAlertNotifyTemplatesRequest $request
     *
     * @return ListAlertNotifyTemplatesResponse
     */
    public function listAlertNotifyTemplates($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAlertNotifyTemplatesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries alert robots.
     *
     * @remarks
     * This operation queries the list of alert robots under the current account. Alert robots act as webhook receivers for alert notifications and support types such as DingTalk, DingTalk Cool App, Lark, Slack, and WeChat. You can filter the results by robot ID, name, type, and workspace.
     *
     * @param tmpReq - ListAlertRobotsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertRobotsResponse
     *
     * @param ListAlertRobotsRequest $tmpReq
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListAlertRobotsResponse
     */
    public function listAlertRobotsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListAlertRobotsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->robotIds) {
            $request->robotIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->robotIds, 'robotIds', 'json');
        }

        if (null !== $tmpReq->types) {
            $request->typesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->types, 'types', 'json');
        }

        $query = [];
        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->robotIdsShrink) {
            @$query['robotIds'] = $request->robotIdsShrink;
        }

        if (null !== $request->typesShrink) {
            @$query['types'] = $request->typesShrink;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAlertRobots',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/robots',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAlertRobotsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries alert robots.
     *
     * @remarks
     * This operation queries the list of alert robots under the current account. Alert robots act as webhook receivers for alert notifications and support types such as DingTalk, DingTalk Cool App, Lark, Slack, and WeChat. You can filter the results by robot ID, name, type, and workspace.
     *
     * @param request - ListAlertRobotsRequest
     *
     * @returns ListAlertRobotsResponse
     *
     * @param ListAlertRobotsRequest $request
     *
     * @return ListAlertRobotsResponse
     */
    public function listAlertRobots($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAlertRobotsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries alert rule templates.
     *
     * @param request - ListAlertRuleTemplatesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertRuleTemplatesResponse
     *
     * @param ListAlertRuleTemplatesRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ListAlertRuleTemplatesResponse
     */
    public function listAlertRuleTemplatesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alertRuleTemplateId) {
            @$query['alertRuleTemplateId'] = $request->alertRuleTemplateId;
        }

        if (null !== $request->bizSource) {
            @$query['bizSource'] = $request->bizSource;
        }

        if (null !== $request->includeDetails) {
            @$query['includeDetails'] = $request->includeDetails;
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
            'action' => 'ListAlertRuleTemplates',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertRuleTemplates',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAlertRuleTemplatesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries alert rule templates.
     *
     * @param request - ListAlertRuleTemplatesRequest
     *
     * @returns ListAlertRuleTemplatesResponse
     *
     * @param ListAlertRuleTemplatesRequest $request
     *
     * @return ListAlertRuleTemplatesResponse
     */
    public function listAlertRuleTemplates($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAlertRuleTemplatesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries alert rules in CloudMonitor 2.0.
     *
     * @param tmpReq - ListAlertRulesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertRulesResponse
     *
     * @param ListAlertRulesRequest $tmpReq
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ListAlertRulesResponse
     */
    public function listAlertRulesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListAlertRulesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->labelFilter) {
            $request->labelFilterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labelFilter, 'labelFilter', 'json');
        }

        if (null !== $tmpReq->notificationFilter) {
            $request->notificationFilterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->notificationFilter, 'notificationFilter', 'json');
        }

        $query = [];
        if (null !== $request->alertRuleId) {
            @$query['alertRuleId'] = $request->alertRuleId;
        }

        if (null !== $request->bizSource) {
            @$query['bizSource'] = $request->bizSource;
        }

        if (null !== $request->datasourceType) {
            @$query['datasourceType'] = $request->datasourceType;
        }

        if (null !== $request->displayNameKeyWord) {
            @$query['displayNameKeyWord'] = $request->displayNameKeyWord;
        }

        if (null !== $request->enabled) {
            @$query['enabled'] = $request->enabled;
        }

        if (null !== $request->labelFilterShrink) {
            @$query['labelFilter'] = $request->labelFilterShrink;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->notificationFilterShrink) {
            @$query['notificationFilter'] = $request->notificationFilterShrink;
        }

        if (null !== $request->notifyStrategyId) {
            @$query['notifyStrategyId'] = $request->notifyStrategyId;
        }

        if (null !== $request->observeResourceGlobalScope) {
            @$query['observeResourceGlobalScope'] = $request->observeResourceGlobalScope;
        }

        if (null !== $request->observeResourceInstanceId) {
            @$query['observeResourceInstanceId'] = $request->observeResourceInstanceId;
        }

        if (null !== $request->observeResourceType) {
            @$query['observeResourceType'] = $request->observeResourceType;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->partitionKey) {
            @$query['partitionKey'] = $request->partitionKey;
        }

        if (null !== $request->severityLevels) {
            @$query['severityLevels'] = $request->severityLevels;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAlertRules',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertRules',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAlertRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries alert rules in CloudMonitor 2.0.
     *
     * @param request - ListAlertRulesRequest
     *
     * @returns ListAlertRulesResponse
     *
     * @param ListAlertRulesRequest $request
     *
     * @return ListAlertRulesResponse
     */
    public function listAlertRules($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAlertRulesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries webhooks.
     *
     * @param tmpReq - ListAlertWebhooksRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertWebhooksResponse
     *
     * @param ListAlertWebhooksRequest $tmpReq
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListAlertWebhooksResponse
     */
    public function listAlertWebhooksWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListAlertWebhooksShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->webhookIds) {
            $request->webhookIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->webhookIds, 'webhookIds', 'json');
        }

        $query = [];
        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->webhookIdsShrink) {
            @$query['webhookIds'] = $request->webhookIdsShrink;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAlertWebhooks',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/webhooks',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAlertWebhooksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries webhooks.
     *
     * @param request - ListAlertWebhooksRequest
     *
     * @returns ListAlertWebhooksResponse
     *
     * @param ListAlertWebhooksRequest $request
     *
     * @return ListAlertWebhooksResponse
     */
    public function listAlertWebhooks($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAlertWebhooksWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists the artifacts of a specified digital worker.
     *
     * @param request - ListArtifactsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListArtifactsResponse
     *
     * @param string               $name
     * @param ListArtifactsRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListArtifactsResponse
     */
    public function listArtifactsWithOptions($name, $request, $headers, $runtime)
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
            'action' => 'ListArtifacts',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/artifacts',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListArtifactsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the artifacts of a specified digital worker.
     *
     * @param request - ListArtifactsRequest
     *
     * @returns ListArtifactsResponse
     *
     * @param string               $name
     * @param ListArtifactsRequest $request
     *
     * @return ListArtifactsResponse
     */
    public function listArtifacts($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listArtifactsWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Queries the regions supported by synthetic monitoring.
     *
     * @param request - ListAvailableRegionsForSyntheticsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAvailableRegionsForSyntheticsResponse
     *
     * @param ListAvailableRegionsForSyntheticsRequest $request
     * @param string[]                                 $headers
     * @param RuntimeOptions                           $runtime
     *
     * @return ListAvailableRegionsForSyntheticsResponse
     */
    public function listAvailableRegionsForSyntheticsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->relatedService) {
            @$query['relatedService'] = $request->relatedService;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAvailableRegionsForSynthetics',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/synthetics/regions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAvailableRegionsForSyntheticsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the regions supported by synthetic monitoring.
     *
     * @param request - ListAvailableRegionsForSyntheticsRequest
     *
     * @returns ListAvailableRegionsForSyntheticsResponse
     *
     * @param ListAvailableRegionsForSyntheticsRequest $request
     *
     * @return ListAvailableRegionsForSyntheticsResponse
     */
    public function listAvailableRegionsForSynthetics($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAvailableRegionsForSyntheticsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries a list of business links.
     *
     * @param request - ListBizTracesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListBizTracesResponse
     *
     * @param ListBizTracesRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListBizTracesResponse
     */
    public function listBizTracesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListBizTraces',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/bizTraces',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListBizTracesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of business links.
     *
     * @param request - ListBizTracesRequest
     *
     * @returns ListBizTracesResponse
     *
     * @param ListBizTracesRequest $request
     *
     * @return ListBizTracesResponse
     */
    public function listBizTraces($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listBizTracesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries contact groups.
     *
     * @remarks
     * This topic provides an example of creating an alert contact group named `ECS_Group`.
     *
     * @param tmpReq - ListContactGroupsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListContactGroupsResponse
     *
     * @param ListContactGroupsRequest $tmpReq
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListContactGroupsResponse
     */
    public function listContactGroupsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListContactGroupsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->contactGroupIds) {
            $request->contactGroupIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->contactGroupIds, 'contactGroupIds', 'json');
        }

        $query = [];
        if (null !== $request->contactGroupIdsShrink) {
            @$query['contactGroupIds'] = $request->contactGroupIdsShrink;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListContactGroups',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/contactGroups',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListContactGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries contact groups.
     *
     * @remarks
     * This topic provides an example of creating an alert contact group named `ECS_Group`.
     *
     * @param request - ListContactGroupsRequest
     *
     * @returns ListContactGroupsResponse
     *
     * @param ListContactGroupsRequest $request
     *
     * @return ListContactGroupsResponse
     */
    public function listContactGroups($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listContactGroupsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the alert contacts.
     *
     * @remarks
     * This topic provides an example of creating the alert contact group `ECS_Group`.
     *
     * @param tmpReq - ListContactsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListContactsResponse
     *
     * @param ListContactsRequest $tmpReq
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListContactsResponse
     */
    public function listContactsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListContactsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->contactIds) {
            $request->contactIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->contactIds, 'contactIds', 'json');
        }

        $query = [];
        if (null !== $request->contactIdsShrink) {
            @$query['contactIds'] = $request->contactIdsShrink;
        }

        if (null !== $request->email) {
            @$query['email'] = $request->email;
        }

        if (null !== $request->groupId) {
            @$query['groupId'] = $request->groupId;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->phone) {
            @$query['phone'] = $request->phone;
        }

        if (null !== $request->queryUngroupedContacts) {
            @$query['queryUngroupedContacts'] = $request->queryUngroupedContacts;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListContacts',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/contact',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListContactsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the alert contacts.
     *
     * @remarks
     * This topic provides an example of creating the alert contact group `ECS_Group`.
     *
     * @param request - ListContactsRequest
     *
     * @returns ListContactsResponse
     *
     * @param ListContactsRequest $request
     *
     * @return ListContactsResponse
     */
    public function listContacts($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listContactsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of API keys.
     *
     * @remarks
     * 调用前请先通过 ListWorkspaces 查询已有工作空间，或通过 PutWorkspace 创建工作空间。 再通过 ListContextStores 查询上下文库，或通过 CreateContextStore 创建上下文库，使用实际的 workspace 和 contextStoreName 查询其 API Key。
     *
     * @param request - ListContextStoreAPIKeysRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListContextStoreAPIKeysResponse
     *
     * @param string                         $workspace
     * @param string                         $contextStoreName
     * @param ListContextStoreAPIKeysRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ListContextStoreAPIKeysResponse
     */
    public function listContextStoreAPIKeysWithOptions($workspace, $contextStoreName, $request, $headers, $runtime)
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
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '/apikey',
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
     * @remarks
     * 调用前请先通过 ListWorkspaces 查询已有工作空间，或通过 PutWorkspace 创建工作空间。 再通过 ListContextStores 查询上下文库，或通过 CreateContextStore 创建上下文库，使用实际的 workspace 和 contextStoreName 查询其 API Key。
     *
     * @param request - ListContextStoreAPIKeysRequest
     *
     * @returns ListContextStoreAPIKeysResponse
     *
     * @param string                         $workspace
     * @param string                         $contextStoreName
     * @param ListContextStoreAPIKeysRequest $request
     *
     * @return ListContextStoreAPIKeysResponse
     */
    public function listContextStoreAPIKeys($workspace, $contextStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listContextStoreAPIKeysWithOptions($workspace, $contextStoreName, $request, $headers, $runtime);
    }

    /**
     * Queries the list of context stores.
     *
     * @remarks
     * 调用前请先通过 ListWorkspaces 查询已有工作空间，或通过 PutWorkspace 创建工作空间。
     *
     * @param request - ListContextStoresRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListContextStoresResponse
     *
     * @param string                   $workspace
     * @param ListContextStoresRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListContextStoresResponse
     */
    public function listContextStoresWithOptions($workspace, $request, $headers, $runtime)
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

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListContextStores',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/contextstore',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListContextStoresResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of context stores.
     *
     * @remarks
     * 调用前请先通过 ListWorkspaces 查询已有工作空间，或通过 PutWorkspace 创建工作空间。
     *
     * @param request - ListContextStoresRequest
     *
     * @returns ListContextStoresResponse
     *
     * @param string                   $workspace
     * @param ListContextStoresRequest $request
     *
     * @return ListContextStoresResponse
     */
    public function listContextStores($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listContextStoresWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Lists the most recent raw events reported by users.
     *
     * @param request - ListCustomRawEventTopNRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCustomRawEventTopNResponse
     *
     * @param string                        $enqueueId
     * @param ListCustomRawEventTopNRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ListCustomRawEventTopNResponse
     */
    public function listCustomRawEventTopNWithOptions($enqueueId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCustomRawEventTopN',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/enqueue/' . Url::percentEncode($enqueueId) . '/topn',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListCustomRawEventTopNResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the most recent raw events reported by users.
     *
     * @param request - ListCustomRawEventTopNRequest
     *
     * @returns ListCustomRawEventTopNResponse
     *
     * @param string                        $enqueueId
     * @param ListCustomRawEventTopNRequest $request
     *
     * @return ListCustomRawEventTopNResponse
     */
    public function listCustomRawEventTopN($enqueueId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listCustomRawEventTopNWithOptions($enqueueId, $request, $headers, $runtime);
    }

    /**
     * Queries the list of data pipelines.
     *
     * @remarks
     * Queries data pipelines in a specified workspace by using paging.
     *
     * @param request - ListDataPipelinesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataPipelinesResponse
     *
     * @param string                   $workspace
     * @param ListDataPipelinesRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListDataPipelinesResponse
     */
    public function listDataPipelinesWithOptions($workspace, $request, $headers, $runtime)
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
            'action' => 'ListDataPipelines',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/datapipeline',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDataPipelinesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of data pipelines.
     *
     * @remarks
     * Queries data pipelines in a specified workspace by using paging.
     *
     * @param request - ListDataPipelinesRequest
     *
     * @returns ListDataPipelinesResponse
     *
     * @param string                   $workspace
     * @param ListDataPipelinesRequest $request
     *
     * @return ListDataPipelinesResponse
     */
    public function listDataPipelines($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDataPipelinesWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Lists datasets.
     *
     * @param request - ListDatasetsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDatasetsResponse
     *
     * @param string              $workspace
     * @param ListDatasetsRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListDatasetsResponse
     */
    public function listDatasetsWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->datasetName) {
            @$query['datasetName'] = $request->datasetName;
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
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/dataset',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDatasetsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists datasets.
     *
     * @param request - ListDatasetsRequest
     *
     * @returns ListDatasetsResponse
     *
     * @param string              $workspace
     * @param ListDatasetsRequest $request
     *
     * @return ListDatasetsResponse
     */
    public function listDatasets($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDatasetsWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of data delivery tasks.
     *
     * @param tmpReq - ListDeliveryTasksRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDeliveryTasksResponse
     *
     * @param ListDeliveryTasksRequest $tmpReq
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListDeliveryTasksResponse
     */
    public function listDeliveryTasksWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListDeliveryTasksShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tag) {
            $request->tagShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tag, 'tag', 'json');
        }

        $query = [];
        if (null !== $request->keyWords) {
            @$query['keyWords'] = $request->keyWords;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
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
            'action' => 'ListDeliveryTasks',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/delivery-tasks',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDeliveryTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of data delivery tasks.
     *
     * @param request - ListDeliveryTasksRequest
     *
     * @returns ListDeliveryTasksResponse
     *
     * @param ListDeliveryTasksRequest $request
     *
     * @return ListDeliveryTasksResponse
     */
    public function listDeliveryTasks($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDeliveryTasksWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists the skill versions.
     *
     * @remarks
     * Lists historical skill versions.
     *
     * @param request - ListDigitalEmployeeSkillVersionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDigitalEmployeeSkillVersionsResponse
     *
     * @param string                                  $name
     * @param string                                  $skillName
     * @param ListDigitalEmployeeSkillVersionsRequest $request
     * @param string[]                                $headers
     * @param RuntimeOptions                          $runtime
     *
     * @return ListDigitalEmployeeSkillVersionsResponse
     */
    public function listDigitalEmployeeSkillVersionsWithOptions($name, $skillName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListDigitalEmployeeSkillVersions',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/skill/' . Url::percentEncode($skillName) . '/versions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDigitalEmployeeSkillVersionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the skill versions.
     *
     * @remarks
     * Lists historical skill versions.
     *
     * @param request - ListDigitalEmployeeSkillVersionsRequest
     *
     * @returns ListDigitalEmployeeSkillVersionsResponse
     *
     * @param string                                  $name
     * @param string                                  $skillName
     * @param ListDigitalEmployeeSkillVersionsRequest $request
     *
     * @return ListDigitalEmployeeSkillVersionsResponse
     */
    public function listDigitalEmployeeSkillVersions($name, $skillName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDigitalEmployeeSkillVersionsWithOptions($name, $skillName, $request, $headers, $runtime);
    }

    /**
     * Lists skills.
     *
     * @remarks
     * Lists skills.
     *
     * @param request - ListDigitalEmployeeSkillsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDigitalEmployeeSkillsResponse
     *
     * @param string                           $name
     * @param ListDigitalEmployeeSkillsRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return ListDigitalEmployeeSkillsResponse
     */
    public function listDigitalEmployeeSkillsWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->skillName) {
            @$query['skillName'] = $request->skillName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDigitalEmployeeSkills',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/skills',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDigitalEmployeeSkillsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists skills.
     *
     * @remarks
     * Lists skills.
     *
     * @param request - ListDigitalEmployeeSkillsRequest
     *
     * @returns ListDigitalEmployeeSkillsResponse
     *
     * @param string                           $name
     * @param ListDigitalEmployeeSkillsRequest $request
     *
     * @return ListDigitalEmployeeSkillsResponse
     */
    public function listDigitalEmployeeSkills($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDigitalEmployeeSkillsWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Lists digital employees.
     *
     * @remarks
     * Lists digital employees.
     *
     * @param tmpReq - ListDigitalEmployeesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDigitalEmployeesResponse
     *
     * @param ListDigitalEmployeesRequest $tmpReq
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListDigitalEmployeesResponse
     */
    public function listDigitalEmployeesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListDigitalEmployeesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'tags', 'json');
        }

        $query = [];
        if (null !== $request->channel) {
            @$query['channel'] = $request->channel;
        }

        if (null !== $request->displayName) {
            @$query['displayName'] = $request->displayName;
        }

        if (null !== $request->employeeType) {
            @$query['employeeType'] = $request->employeeType;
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

        if (null !== $request->resourceGroupId) {
            @$query['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tagsShrink) {
            @$query['tags'] = $request->tagsShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDigitalEmployees',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digital-employee',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDigitalEmployeesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists digital employees.
     *
     * @remarks
     * Lists digital employees.
     *
     * @param request - ListDigitalEmployeesRequest
     *
     * @returns ListDigitalEmployeesResponse
     *
     * @param ListDigitalEmployeesRequest $request
     *
     * @return ListDigitalEmployeesResponse
     */
    public function listDigitalEmployees($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDigitalEmployeesWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paged query of endpoint connectors in a workspace with paging enabled, and supports filtering by connector type and name.
     *
     * @param request - ListEndpointConnectorsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEndpointConnectorsResponse
     *
     * @param ListEndpointConnectorsRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ListEndpointConnectorsResponse
     */
    public function listEndpointConnectorsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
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

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEndpointConnectors',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/endpoint-connectors',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListEndpointConnectorsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query of endpoint connectors in a workspace with paging enabled, and supports filtering by connector type and name.
     *
     * @param request - ListEndpointConnectorsRequest
     *
     * @returns ListEndpointConnectorsResponse
     *
     * @param ListEndpointConnectorsRequest $request
     *
     * @return ListEndpointConnectorsResponse
     */
    public function listEndpointConnectors($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listEndpointConnectorsWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paging query for the alert escalation policies in a specified workspace. Supports filtering by policy name, policy ID, and enabling status.
     *
     * @param request - ListEscalationPoliciesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEscalationPoliciesResponse
     *
     * @param ListEscalationPoliciesRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ListEscalationPoliciesResponse
     */
    public function listEscalationPoliciesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->direction) {
            @$query['direction'] = $request->direction;
        }

        if (null !== $request->enable) {
            @$query['enable'] = $request->enable;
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

        if (null !== $request->orderBy) {
            @$query['orderBy'] = $request->orderBy;
        }

        if (null !== $request->uuid) {
            @$query['uuid'] = $request->uuid;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEscalationPolicies',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/escalationPolicies',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListEscalationPoliciesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query for the alert escalation policies in a specified workspace. Supports filtering by policy name, policy ID, and enabling status.
     *
     * @param request - ListEscalationPoliciesRequest
     *
     * @returns ListEscalationPoliciesResponse
     *
     * @param ListEscalationPoliciesRequest $request
     *
     * @return ListEscalationPoliciesResponse
     */
    public function listEscalationPolicies($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listEscalationPoliciesWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paging query of evaluation tasks and returns the task list and paging information.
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

        if (null !== $request->tags) {
            @$query['tags'] = $request->tags;
        }

        if (null !== $request->taskMode) {
            @$query['taskMode'] = $request->taskMode;
        }

        if (null !== $request->taskName) {
            @$query['taskName'] = $request->taskName;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEvaluationTasks',
            'version' => '2024-03-30',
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
     * Performs a paging query of evaluation tasks and returns the task list and paging information.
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
     * Queries the list of event tag cache keys.
     *
     * @param request - ListEventLabelCacheKeysRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEventLabelCacheKeysResponse
     *
     * @param ListEventLabelCacheKeysRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ListEventLabelCacheKeysResponse
     */
    public function listEventLabelCacheKeysWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->key) {
            @$query['key'] = $request->key;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEventLabelCacheKeys',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/label/keys',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListEventLabelCacheKeysResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of event tag cache keys.
     *
     * @param request - ListEventLabelCacheKeysRequest
     *
     * @returns ListEventLabelCacheKeysResponse
     *
     * @param ListEventLabelCacheKeysRequest $request
     *
     * @return ListEventLabelCacheKeysResponse
     */
    public function listEventLabelCacheKeys($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listEventLabelCacheKeysWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries a list of cached event tag values.
     *
     * @param request - ListEventLabelCacheValuesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEventLabelCacheValuesResponse
     *
     * @param ListEventLabelCacheValuesRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return ListEventLabelCacheValuesResponse
     */
    public function listEventLabelCacheValuesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->key) {
            @$query['key'] = $request->key;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->value) {
            @$query['value'] = $request->value;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEventLabelCacheValues',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/label/values',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListEventLabelCacheValuesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of cached event tag values.
     *
     * @param request - ListEventLabelCacheValuesRequest
     *
     * @returns ListEventLabelCacheValuesResponse
     *
     * @param ListEventLabelCacheValuesRequest $request
     *
     * @return ListEventLabelCacheValuesResponse
     */
    public function listEventLabelCacheValues($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listEventLabelCacheValuesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries event metadata cache keys and groups them by label (`label`), annotation (`annotation`), and resource tag (`resourceTag`). The number of keys returned for each group is limited by maxResults.
     *
     * @remarks
     * Returns lists of keys for all field types (label, annotation, and resource.tag) at once, grouped by type. This operation is suitable for loading all autocomplete options on the frontend.
     *
     * @param request - ListEventMetaCacheAllKeysRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEventMetaCacheAllKeysResponse
     *
     * @param ListEventMetaCacheAllKeysRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return ListEventMetaCacheAllKeysResponse
     */
    public function listEventMetaCacheAllKeysWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->keyword) {
            @$query['keyword'] = $request->keyword;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEventMetaCacheAllKeys',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/eventMetaCacheAllKeys',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListEventMetaCacheAllKeysResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries event metadata cache keys and groups them by label (`label`), annotation (`annotation`), and resource tag (`resourceTag`). The number of keys returned for each group is limited by maxResults.
     *
     * @remarks
     * Returns lists of keys for all field types (label, annotation, and resource.tag) at once, grouped by type. This operation is suitable for loading all autocomplete options on the frontend.
     *
     * @param request - ListEventMetaCacheAllKeysRequest
     *
     * @returns ListEventMetaCacheAllKeysResponse
     *
     * @param ListEventMetaCacheAllKeysRequest $request
     *
     * @return ListEventMetaCacheAllKeysResponse
     */
    public function listEventMetaCacheAllKeys($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listEventMetaCacheAllKeysWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the key names in the event metadata cache by field type. Supports filtering by workspace, fuzzy matching by keyword, and pagination.
     *
     * @remarks
     * Queries the list of keys for user event metadata by field type (label, annotation, or resource.tag), with support for pagination and fuzzy search.
     *
     * @param request - ListEventMetaCacheKeysRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEventMetaCacheKeysResponse
     *
     * @param ListEventMetaCacheKeysRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ListEventMetaCacheKeysResponse
     */
    public function listEventMetaCacheKeysWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fieldType) {
            @$query['fieldType'] = $request->fieldType;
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

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEventMetaCacheKeys',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/eventMetaCacheKey',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListEventMetaCacheKeysResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the key names in the event metadata cache by field type. Supports filtering by workspace, fuzzy matching by keyword, and pagination.
     *
     * @remarks
     * Queries the list of keys for user event metadata by field type (label, annotation, or resource.tag), with support for pagination and fuzzy search.
     *
     * @param request - ListEventMetaCacheKeysRequest
     *
     * @returns ListEventMetaCacheKeysResponse
     *
     * @param ListEventMetaCacheKeysRequest $request
     *
     * @return ListEventMetaCacheKeysResponse
     */
    public function listEventMetaCacheKeys($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listEventMetaCacheKeysWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries a list of values in the event metadata cache by field type and key name, supporting pagination and fuzzy search.
     *
     * @remarks
     * Queries a list of values for a specified key in user event metadata by field type and key. Pagination and fuzzy search are supported.
     *
     * @param request - ListEventMetaCacheValuesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListEventMetaCacheValuesResponse
     *
     * @param ListEventMetaCacheValuesRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return ListEventMetaCacheValuesResponse
     */
    public function listEventMetaCacheValuesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fieldType) {
            @$query['fieldType'] = $request->fieldType;
        }

        if (null !== $request->key) {
            @$query['key'] = $request->key;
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

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListEventMetaCacheValues',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/eventMetaCacheValue',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListEventMetaCacheValuesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of values in the event metadata cache by field type and key name, supporting pagination and fuzzy search.
     *
     * @remarks
     * Queries a list of values for a specified key in user event metadata by field type and key. Pagination and fuzzy search are supported.
     *
     * @param request - ListEventMetaCacheValuesRequest
     *
     * @returns ListEventMetaCacheValuesResponse
     *
     * @param ListEventMetaCacheValuesRequest $request
     *
     * @return ListEventMetaCacheValuesResponse
     */
    public function listEventMetaCacheValues($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listEventMetaCacheValuesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of incident events.
     *
     * @remarks
     * Queries the list of events associated with a specified incident.
     *
     * @param request - ListIncidentEventsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIncidentEventsResponse
     *
     * @param ListIncidentEventsRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListIncidentEventsResponse
     */
    public function listIncidentEventsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->arrayIndex) {
            @$query['arrayIndex'] = $request->arrayIndex;
        }

        if (null !== $request->dimension) {
            @$query['dimension'] = $request->dimension;
        }

        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->groupBy) {
            @$query['groupBy'] = $request->groupBy;
        }

        if (null !== $request->incidentUuid) {
            @$query['incidentUuid'] = $request->incidentUuid;
        }

        if (null !== $request->labels) {
            @$query['labels'] = $request->labels;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceDomain) {
            @$query['resourceDomain'] = $request->resourceDomain;
        }

        if (null !== $request->resourceEntityId) {
            @$query['resourceEntityId'] = $request->resourceEntityId;
        }

        if (null !== $request->resourceEntityType) {
            @$query['resourceEntityType'] = $request->resourceEntityType;
        }

        if (null !== $request->resourceProps) {
            @$query['resourceProps'] = $request->resourceProps;
        }

        if (null !== $request->resourceTags) {
            @$query['resourceTags'] = $request->resourceTags;
        }

        if (null !== $request->severity) {
            @$query['severity'] = $request->severity;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->textIndex) {
            @$query['textIndex'] = $request->textIndex;
        }

        if (null !== $request->title) {
            @$query['title'] = $request->title;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIncidentEvents',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/incident/event',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIncidentEventsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of incident events.
     *
     * @remarks
     * Queries the list of events associated with a specified incident.
     *
     * @param request - ListIncidentEventsRequest
     *
     * @returns ListIncidentEventsResponse
     *
     * @param ListIncidentEventsRequest $request
     *
     * @return ListIncidentEventsResponse
     */
    public function listIncidentEvents($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIncidentEventsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the timeline of a specified incident.
     *
     * @remarks
     * Queries the timeline of a specified incident. If no time range is specified, the last 30 days are queried by default.
     *
     * @param request - ListIncidentTimelinesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIncidentTimelinesResponse
     *
     * @param ListIncidentTimelinesRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListIncidentTimelinesResponse
     */
    public function listIncidentTimelinesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->changeType) {
            @$query['changeType'] = $request->changeType;
        }

        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->incidentUuid) {
            @$query['incidentUuid'] = $request->incidentUuid;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->operator) {
            @$query['operator'] = $request->operator;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        if (null !== $request->title) {
            @$query['title'] = $request->title;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIncidentTimelines',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/incident/timeline',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIncidentTimelinesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the timeline of a specified incident.
     *
     * @remarks
     * Queries the timeline of a specified incident. If no time range is specified, the last 30 days are queried by default.
     *
     * @param request - ListIncidentTimelinesRequest
     *
     * @returns ListIncidentTimelinesResponse
     *
     * @param ListIncidentTimelinesRequest $request
     *
     * @return ListIncidentTimelinesResponse
     */
    public function listIncidentTimelines($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIncidentTimelinesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of incidents.
     *
     * @remarks
     * Queries the list of incidents.
     *
     * @param request - ListIncidentsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIncidentsResponse
     *
     * @param ListIncidentsRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListIncidentsResponse
     */
    public function listIncidentsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->arrayIndex) {
            @$query['arrayIndex'] = $request->arrayIndex;
        }

        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->operator) {
            @$query['operator'] = $request->operator;
        }

        if (null !== $request->owner) {
            @$query['owner'] = $request->owner;
        }

        if (null !== $request->participant) {
            @$query['participant'] = $request->participant;
        }

        if (null !== $request->planId) {
            @$query['planId'] = $request->planId;
        }

        if (null !== $request->relatedIncidentUuid) {
            @$query['relatedIncidentUuid'] = $request->relatedIncidentUuid;
        }

        if (null !== $request->resourceDomain) {
            @$query['resourceDomain'] = $request->resourceDomain;
        }

        if (null !== $request->resourceEntityId) {
            @$query['resourceEntityId'] = $request->resourceEntityId;
        }

        if (null !== $request->resourceEntityType) {
            @$query['resourceEntityType'] = $request->resourceEntityType;
        }

        if (null !== $request->resourceProps) {
            @$query['resourceProps'] = $request->resourceProps;
        }

        if (null !== $request->resourceTags) {
            @$query['resourceTags'] = $request->resourceTags;
        }

        if (null !== $request->rootCauseCategory) {
            @$query['rootCauseCategory'] = $request->rootCauseCategory;
        }

        if (null !== $request->severity) {
            @$query['severity'] = $request->severity;
        }

        if (null !== $request->solution) {
            @$query['solution'] = $request->solution;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        if (null !== $request->state) {
            @$query['state'] = $request->state;
        }

        if (null !== $request->tags) {
            @$query['tags'] = $request->tags;
        }

        if (null !== $request->textIndex) {
            @$query['textIndex'] = $request->textIndex;
        }

        if (null !== $request->title) {
            @$query['title'] = $request->title;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIncidents',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/incident',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIncidentsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of incidents.
     *
     * @remarks
     * Queries the list of incidents.
     *
     * @param request - ListIncidentsRequest
     *
     * @returns ListIncidentsResponse
     *
     * @param ListIncidentsRequest $request
     *
     * @return ListIncidentsResponse
     */
    public function listIncidents($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIncidentsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of integration center policies.
     *
     * @remarks
     * Queries the list of integrations.
     *
     * @param tmpReq - ListIntegrationPoliciesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIntegrationPoliciesResponse
     *
     * @param ListIntegrationPoliciesRequest $tmpReq
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ListIntegrationPoliciesResponse
     */
    public function listIntegrationPoliciesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListIntegrationPoliciesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tag) {
            $request->tagShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tag, 'tag', 'json');
        }

        $query = [];
        if (null !== $request->addonName) {
            @$query['addonName'] = $request->addonName;
        }

        if (null !== $request->bindResourceId) {
            @$query['bindResourceId'] = $request->bindResourceId;
        }

        if (null !== $request->entityGroupIds) {
            @$query['entityGroupIds'] = $request->entityGroupIds;
        }

        if (null !== $request->filterRegionIds) {
            @$query['filterRegionIds'] = $request->filterRegionIds;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->policyId) {
            @$query['policyId'] = $request->policyId;
        }

        if (null !== $request->policyName) {
            @$query['policyName'] = $request->policyName;
        }

        if (null !== $request->policyType) {
            @$query['policyType'] = $request->policyType;
        }

        if (null !== $request->prometheusInstanceId) {
            @$query['prometheusInstanceId'] = $request->prometheusInstanceId;
        }

        if (null !== $request->query) {
            @$query['query'] = $request->query;
        }

        if (null !== $request->resourceGroupId) {
            @$query['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tagShrink) {
            @$query['tag'] = $request->tagShrink;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIntegrationPolicies',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIntegrationPoliciesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of integration center policies.
     *
     * @remarks
     * Queries the list of integrations.
     *
     * @param request - ListIntegrationPoliciesRequest
     *
     * @returns ListIntegrationPoliciesResponse
     *
     * @param ListIntegrationPoliciesRequest $request
     *
     * @return ListIntegrationPoliciesResponse
     */
    public function listIntegrationPolicies($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIntegrationPoliciesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the list of add-ons installed for the current policy.
     *
     * @remarks
     * Retrieves the list of add-ons installed for the current policy.
     *
     * @param request - ListIntegrationPolicyAddonsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIntegrationPolicyAddonsResponse
     *
     * @param string                             $policyId
     * @param ListIntegrationPolicyAddonsRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return ListIntegrationPolicyAddonsResponse
     */
    public function listIntegrationPolicyAddonsWithOptions($policyId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListIntegrationPolicyAddons',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies/' . Url::percentEncode($policyId) . '/addons',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIntegrationPolicyAddonsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of add-ons installed for the current policy.
     *
     * @remarks
     * Retrieves the list of add-ons installed for the current policy.
     *
     * @param request - ListIntegrationPolicyAddonsRequest
     *
     * @returns ListIntegrationPolicyAddonsResponse
     *
     * @param string                             $policyId
     * @param ListIntegrationPolicyAddonsRequest $request
     *
     * @return ListIntegrationPolicyAddonsResponse
     */
    public function listIntegrationPolicyAddons($policyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIntegrationPolicyAddonsWithOptions($policyId, $request, $headers, $runtime);
    }

    /**
     * Queries the collection tasks of a collector. If a collection task name is specified, queries the collection targets of the task.
     *
     * @param tmpReq - ListIntegrationPolicyCollectorJobTargetsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIntegrationPolicyCollectorJobTargetsResponse
     *
     * @param ListIntegrationPolicyCollectorJobTargetsRequest $tmpReq
     * @param string[]                                        $headers
     * @param RuntimeOptions                                  $runtime
     *
     * @return ListIntegrationPolicyCollectorJobTargetsResponse
     */
    public function listIntegrationPolicyCollectorJobTargetsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListIntegrationPolicyCollectorJobTargetsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->labels) {
            $request->labelsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labels, 'labels', 'json');
        }

        $query = [];
        if (null !== $request->bindResourceId) {
            @$query['bindResourceId'] = $request->bindResourceId;
        }

        if (null !== $request->collectorName) {
            @$query['collectorName'] = $request->collectorName;
        }

        if (null !== $request->collectorReleaseName) {
            @$query['collectorReleaseName'] = $request->collectorReleaseName;
        }

        if (null !== $request->integrationPolicyId) {
            @$query['integrationPolicyId'] = $request->integrationPolicyId;
        }

        if (null !== $request->jobName) {
            @$query['jobName'] = $request->jobName;
        }

        if (null !== $request->jobNameFilter) {
            @$query['jobNameFilter'] = $request->jobNameFilter;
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

        if (null !== $request->state) {
            @$query['state'] = $request->state;
        }

        if (null !== $request->targetIp) {
            @$query['targetIp'] = $request->targetIp;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIntegrationPolicyCollectorJobTargets',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/collector/job-targets',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIntegrationPolicyCollectorJobTargetsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the collection tasks of a collector. If a collection task name is specified, queries the collection targets of the task.
     *
     * @param request - ListIntegrationPolicyCollectorJobTargetsRequest
     *
     * @returns ListIntegrationPolicyCollectorJobTargetsResponse
     *
     * @param ListIntegrationPolicyCollectorJobTargetsRequest $request
     *
     * @return ListIntegrationPolicyCollectorJobTargetsResponse
     */
    public function listIntegrationPolicyCollectorJobTargets($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIntegrationPolicyCollectorJobTargetsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the collector information of an Access Center policy.
     *
     * @param request - ListIntegrationPolicyCollectorsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIntegrationPolicyCollectorsResponse
     *
     * @param string                                 $policyId
     * @param ListIntegrationPolicyCollectorsRequest $request
     * @param string[]                               $headers
     * @param RuntimeOptions                         $runtime
     *
     * @return ListIntegrationPolicyCollectorsResponse
     */
    public function listIntegrationPolicyCollectorsWithOptions($policyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addonReleaseName) {
            @$query['addonReleaseName'] = $request->addonReleaseName;
        }

        if (null !== $request->collectorType) {
            @$query['collectorType'] = $request->collectorType;
        }

        if (null !== $request->language) {
            @$query['language'] = $request->language;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIntegrationPolicyCollectors',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies/' . Url::percentEncode($policyId) . '/collectors',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIntegrationPolicyCollectorsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the collector information of an Access Center policy.
     *
     * @param request - ListIntegrationPolicyCollectorsRequest
     *
     * @returns ListIntegrationPolicyCollectorsResponse
     *
     * @param string                                 $policyId
     * @param ListIntegrationPolicyCollectorsRequest $request
     *
     * @return ListIntegrationPolicyCollectorsResponse
     */
    public function listIntegrationPolicyCollectors($policyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIntegrationPolicyCollectorsWithOptions($policyId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the custom service discovery rules for an integration center policy.
     *
     * @param request - ListIntegrationPolicyCustomScrapeJobRulesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIntegrationPolicyCustomScrapeJobRulesResponse
     *
     * @param string                                           $policyId
     * @param ListIntegrationPolicyCustomScrapeJobRulesRequest $request
     * @param string[]                                         $headers
     * @param RuntimeOptions                                   $runtime
     *
     * @return ListIntegrationPolicyCustomScrapeJobRulesResponse
     */
    public function listIntegrationPolicyCustomScrapeJobRulesWithOptions($policyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addonReleaseName) {
            @$query['addonReleaseName'] = $request->addonReleaseName;
        }

        if (null !== $request->collectorReleaseName) {
            @$query['collectorReleaseName'] = $request->collectorReleaseName;
        }

        if (null !== $request->encryptYaml) {
            @$query['encryptYaml'] = $request->encryptYaml;
        }

        if (null !== $request->namespace) {
            @$query['namespace'] = $request->namespace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIntegrationPolicyCustomScrapeJobRules',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies/' . Url::percentEncode($policyId) . '/custom-scrape-job-rules',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIntegrationPolicyCustomScrapeJobRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the custom service discovery rules for an integration center policy.
     *
     * @param request - ListIntegrationPolicyCustomScrapeJobRulesRequest
     *
     * @returns ListIntegrationPolicyCustomScrapeJobRulesResponse
     *
     * @param string                                           $policyId
     * @param ListIntegrationPolicyCustomScrapeJobRulesRequest $request
     *
     * @return ListIntegrationPolicyCustomScrapeJobRulesResponse
     */
    public function listIntegrationPolicyCustomScrapeJobRules($policyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIntegrationPolicyCustomScrapeJobRulesWithOptions($policyId, $request, $headers, $runtime);
    }

    /**
     * Queries the list of dashboards.
     *
     * @remarks
     * This topic provides an example of querying the alert template list. The response shows that the list contains two alert templates: `ECS_Template1` and `ECS_Template2`.
     *
     * @param request - ListIntegrationPolicyDashboardsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIntegrationPolicyDashboardsResponse
     *
     * @param string                                 $policyId
     * @param ListIntegrationPolicyDashboardsRequest $request
     * @param string[]                               $headers
     * @param RuntimeOptions                         $runtime
     *
     * @return ListIntegrationPolicyDashboardsResponse
     */
    public function listIntegrationPolicyDashboardsWithOptions($policyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addonName) {
            @$query['addonName'] = $request->addonName;
        }

        if (null !== $request->language) {
            @$query['language'] = $request->language;
        }

        if (null !== $request->scene) {
            @$query['scene'] = $request->scene;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIntegrationPolicyDashboards',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies/' . Url::percentEncode($policyId) . '/dashboards',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIntegrationPolicyDashboardsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of dashboards.
     *
     * @remarks
     * This topic provides an example of querying the alert template list. The response shows that the list contains two alert templates: `ECS_Template1` and `ECS_Template2`.
     *
     * @param request - ListIntegrationPolicyDashboardsRequest
     *
     * @returns ListIntegrationPolicyDashboardsResponse
     *
     * @param string                                 $policyId
     * @param ListIntegrationPolicyDashboardsRequest $request
     *
     * @return ListIntegrationPolicyDashboardsResponse
     */
    public function listIntegrationPolicyDashboards($policyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIntegrationPolicyDashboardsWithOptions($policyId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the PodMonitor resources of an Integration Center policy.
     *
     * @remarks
     * This topic provides an example of querying alert templates. The response indicates that the alert template list contains two alert templates: `ECS_Template1` and `ECS_Template2`.
     *
     * @param request - ListIntegrationPolicyPodMonitorsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIntegrationPolicyPodMonitorsResponse
     *
     * @param string                                  $policyId
     * @param ListIntegrationPolicyPodMonitorsRequest $request
     * @param string[]                                $headers
     * @param RuntimeOptions                          $runtime
     *
     * @return ListIntegrationPolicyPodMonitorsResponse
     */
    public function listIntegrationPolicyPodMonitorsWithOptions($policyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addonReleaseName) {
            @$query['addonReleaseName'] = $request->addonReleaseName;
        }

        if (null !== $request->collectorReleaseName) {
            @$query['collectorReleaseName'] = $request->collectorReleaseName;
        }

        if (null !== $request->encryptYaml) {
            @$query['encryptYaml'] = $request->encryptYaml;
        }

        if (null !== $request->namespace) {
            @$query['namespace'] = $request->namespace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIntegrationPolicyPodMonitors',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies/' . Url::percentEncode($policyId) . '/pod-monitors',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIntegrationPolicyPodMonitorsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the PodMonitor resources of an Integration Center policy.
     *
     * @remarks
     * This topic provides an example of querying alert templates. The response indicates that the alert template list contains two alert templates: `ECS_Template1` and `ECS_Template2`.
     *
     * @param request - ListIntegrationPolicyPodMonitorsRequest
     *
     * @returns ListIntegrationPolicyPodMonitorsResponse
     *
     * @param string                                  $policyId
     * @param ListIntegrationPolicyPodMonitorsRequest $request
     *
     * @return ListIntegrationPolicyPodMonitorsResponse
     */
    public function listIntegrationPolicyPodMonitors($policyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIntegrationPolicyPodMonitorsWithOptions($policyId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the resource information of the access center policy.
     *
     * @param tmpReq - ListIntegrationPolicyResourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIntegrationPolicyResourcesResponse
     *
     * @param string                                $policyId
     * @param ListIntegrationPolicyResourcesRequest $tmpReq
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return ListIntegrationPolicyResourcesResponse
     */
    public function listIntegrationPolicyResourcesWithOptions($policyId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListIntegrationPolicyResourcesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->labelSelectors) {
            $request->labelSelectorsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labelSelectors, 'labelSelectors', 'json');
        }

        $query = [];
        if (null !== $request->kind) {
            @$query['kind'] = $request->kind;
        }

        if (null !== $request->labelSelectorsShrink) {
            @$query['labelSelectors'] = $request->labelSelectorsShrink;
        }

        if (null !== $request->namespace) {
            @$query['namespace'] = $request->namespace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIntegrationPolicyResources',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies/' . Url::percentEncode($policyId) . '/resources',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIntegrationPolicyResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the resource information of the access center policy.
     *
     * @param request - ListIntegrationPolicyResourcesRequest
     *
     * @returns ListIntegrationPolicyResourcesResponse
     *
     * @param string                                $policyId
     * @param ListIntegrationPolicyResourcesRequest $request
     *
     * @return ListIntegrationPolicyResourcesResponse
     */
    public function listIntegrationPolicyResources($policyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIntegrationPolicyResourcesWithOptions($policyId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the ServiceMonitor information of an Integration Center policy.
     *
     * @param request - ListIntegrationPolicyServiceMonitorsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIntegrationPolicyServiceMonitorsResponse
     *
     * @param string                                      $policyId
     * @param ListIntegrationPolicyServiceMonitorsRequest $request
     * @param string[]                                    $headers
     * @param RuntimeOptions                              $runtime
     *
     * @return ListIntegrationPolicyServiceMonitorsResponse
     */
    public function listIntegrationPolicyServiceMonitorsWithOptions($policyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addonReleaseName) {
            @$query['addonReleaseName'] = $request->addonReleaseName;
        }

        if (null !== $request->collectorReleaseName) {
            @$query['collectorReleaseName'] = $request->collectorReleaseName;
        }

        if (null !== $request->encryptYaml) {
            @$query['encryptYaml'] = $request->encryptYaml;
        }

        if (null !== $request->namespace) {
            @$query['namespace'] = $request->namespace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIntegrationPolicyServiceMonitors',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies/' . Url::percentEncode($policyId) . '/service-monitors',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIntegrationPolicyServiceMonitorsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the ServiceMonitor information of an Integration Center policy.
     *
     * @param request - ListIntegrationPolicyServiceMonitorsRequest
     *
     * @returns ListIntegrationPolicyServiceMonitorsResponse
     *
     * @param string                                      $policyId
     * @param ListIntegrationPolicyServiceMonitorsRequest $request
     *
     * @return ListIntegrationPolicyServiceMonitorsResponse
     */
    public function listIntegrationPolicyServiceMonitors($policyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIntegrationPolicyServiceMonitorsWithOptions($policyId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the storage requirement information of the integration center policy.
     *
     * @remarks
     * During the effective period of the policy, no notifications are sent for any alerts that occur in the application group. This topic provides an example of creating a pause alert notification policy named `PauseNotify` for the application group `7301****`. The application group will pause alerts from `1622949300000` to `1623208500000` (UTC+8 `2021-06-06 11:15:00` to `2021-06-09 11:15:00`).
     *
     * @param request - ListIntegrationPolicyStorageRequirementsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIntegrationPolicyStorageRequirementsResponse
     *
     * @param string                                          $policyId
     * @param ListIntegrationPolicyStorageRequirementsRequest $request
     * @param string[]                                        $headers
     * @param RuntimeOptions                                  $runtime
     *
     * @return ListIntegrationPolicyStorageRequirementsResponse
     */
    public function listIntegrationPolicyStorageRequirementsWithOptions($policyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->addonName) {
            @$query['addonName'] = $request->addonName;
        }

        if (null !== $request->addonReleaseName) {
            @$query['addonReleaseName'] = $request->addonReleaseName;
        }

        if (null !== $request->storageType) {
            @$query['storageType'] = $request->storageType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIntegrationPolicyStorageRequirements',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies/' . Url::percentEncode($policyId) . '/storage-requirements',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIntegrationPolicyStorageRequirementsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the storage requirement information of the integration center policy.
     *
     * @remarks
     * During the effective period of the policy, no notifications are sent for any alerts that occur in the application group. This topic provides an example of creating a pause alert notification policy named `PauseNotify` for the application group `7301****`. The application group will pause alerts from `1622949300000` to `1623208500000` (UTC+8 `2021-06-06 11:15:00` to `2021-06-09 11:15:00`).
     *
     * @param request - ListIntegrationPolicyStorageRequirementsRequest
     *
     * @returns ListIntegrationPolicyStorageRequirementsResponse
     *
     * @param string                                          $policyId
     * @param ListIntegrationPolicyStorageRequirementsRequest $request
     *
     * @return ListIntegrationPolicyStorageRequirementsResponse
     */
    public function listIntegrationPolicyStorageRequirements($policyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIntegrationPolicyStorageRequirementsWithOptions($policyId, $request, $headers, $runtime);
    }

    /**
     * Lists the collection credentials in a specified workspace without returning the credential plaintext.
     *
     * @remarks
     * Returns valid credentials in ascending order of creation time. A credential with `isDefault` set to `true` is the current default credential.
     * Omit `nextToken` for the first query. If the response contains a non-empty `nextToken`, pass the value as is in the next request and keep the workspace and region unchanged. An empty `nextToken` indicates that the last page has been returned.
     *
     * @param request - ListLicenseKeysRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListLicenseKeysResponse
     *
     * @param string                 $workspace
     * @param ListLicenseKeysRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListLicenseKeysResponse
     */
    public function listLicenseKeysWithOptions($workspace, $request, $headers, $runtime)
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
            'action' => 'ListLicenseKeys',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/licensekeys',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListLicenseKeysResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the collection credentials in a specified workspace without returning the credential plaintext.
     *
     * @remarks
     * Returns valid credentials in ascending order of creation time. A credential with `isDefault` set to `true` is the current default credential.
     * Omit `nextToken` for the first query. If the response contains a non-empty `nextToken`, pass the value as is in the next request and keep the workspace and region unchanged. An empty `nextToken` indicates that the last page has been returned.
     *
     * @param request - ListLicenseKeysRequest
     *
     * @returns ListLicenseKeysResponse
     *
     * @param string                 $workspace
     * @param ListLicenseKeysRequest $request
     *
     * @return ListLicenseKeysResponse
     */
    public function listLicenseKeys($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listLicenseKeysWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Queries a list of silence policies.
     *
     * @remarks
     * Performs a paged query for the list of silence policies in a specified workspace. Supports fuzzy matching by policy name, exact matching by policy ID, and filtering by enabled status. Also supports sorting by creation time, update time, or enabled status. Returns an empty list normally if no matching item is found. List items do not include workspaceFilterSetting.
     * When the number of returned items reaches maxResults, the response may contain a non-empty nextToken. A non-empty nextToken only indicates that you can continue to query, but does not guarantee that the next page contains data. An empty nextToken indicates the end of paging.
     *
     * @param request - ListMaintainWindowsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMaintainWindowsResponse
     *
     * @param ListMaintainWindowsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListMaintainWindowsResponse
     */
    public function listMaintainWindowsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->direction) {
            @$query['direction'] = $request->direction;
        }

        if (null !== $request->enable) {
            @$query['enable'] = $request->enable;
        }

        if (null !== $request->maintainWindowId) {
            @$query['maintainWindowId'] = $request->maintainWindowId;
        }

        if (null !== $request->maintainWindowName) {
            @$query['maintainWindowName'] = $request->maintainWindowName;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->orderBy) {
            @$query['orderBy'] = $request->orderBy;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMaintainWindows',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/maintainWindows',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMaintainWindowsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of silence policies.
     *
     * @remarks
     * Performs a paged query for the list of silence policies in a specified workspace. Supports fuzzy matching by policy name, exact matching by policy ID, and filtering by enabled status. Also supports sorting by creation time, update time, or enabled status. Returns an empty list normally if no matching item is found. List items do not include workspaceFilterSetting.
     * When the number of returned items reaches maxResults, the response may contain a non-empty nextToken. A non-empty nextToken only indicates that you can continue to query, but does not guarantee that the next page contains data. An empty nextToken indicates the end of paging.
     *
     * @param request - ListMaintainWindowsRequest
     *
     * @returns ListMaintainWindowsResponse
     *
     * @param ListMaintainWindowsRequest $request
     *
     * @return ListMaintainWindowsResponse
     */
    public function listMaintainWindows($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMaintainWindowsWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paged query to retrieve the available Collector versions, recommendation marks, initial YAML examples, and supported components in the current region. Paging is supported.
     *
     * @remarks
     * Performs a paged query to retrieve the available Collector versions, recommendation marks, initial YAML examples, and supported components in the current region. Paging is supported.
     *
     * @param request - ListManagedCollectorRuntimeVersionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListManagedCollectorRuntimeVersionsResponse
     *
     * @param string                                     $workspace
     * @param ListManagedCollectorRuntimeVersionsRequest $request
     * @param string[]                                   $headers
     * @param RuntimeOptions                             $runtime
     *
     * @return ListManagedCollectorRuntimeVersionsResponse
     */
    public function listManagedCollectorRuntimeVersionsWithOptions($workspace, $request, $headers, $runtime)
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
            'action' => 'ListManagedCollectorRuntimeVersions',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/managedcollector/runtime/versions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListManagedCollectorRuntimeVersionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query to retrieve the available Collector versions, recommendation marks, initial YAML examples, and supported components in the current region. Paging is supported.
     *
     * @remarks
     * Performs a paged query to retrieve the available Collector versions, recommendation marks, initial YAML examples, and supported components in the current region. Paging is supported.
     *
     * @param request - ListManagedCollectorRuntimeVersionsRequest
     *
     * @returns ListManagedCollectorRuntimeVersionsResponse
     *
     * @param string                                     $workspace
     * @param ListManagedCollectorRuntimeVersionsRequest $request
     *
     * @return ListManagedCollectorRuntimeVersionsResponse
     */
    public function listManagedCollectorRuntimeVersions($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listManagedCollectorRuntimeVersionsWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Performs a paged query of managed Collector instances in a specified workspace. Supports paging and filtering by name, VPC, and status.
     *
     * @remarks
     * Performs a paged query of managed Collector instances in a specified workspace. Supports paging and filtering by name, VPC, and status.
     *
     * @param request - ListManagedCollectorsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListManagedCollectorsResponse
     *
     * @param string                       $workspace
     * @param ListManagedCollectorsRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListManagedCollectorsResponse
     */
    public function listManagedCollectorsWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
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

        if (null !== $request->status) {
            @$query['status'] = $request->status;
        }

        if (null !== $request->vpcId) {
            @$query['vpcId'] = $request->vpcId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListManagedCollectors',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/managedcollector',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListManagedCollectorsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query of managed Collector instances in a specified workspace. Supports paging and filtering by name, VPC, and status.
     *
     * @remarks
     * Performs a paged query of managed Collector instances in a specified workspace. Supports paging and filtering by name, VPC, and status.
     *
     * @param request - ListManagedCollectorsRequest
     *
     * @returns ListManagedCollectorsResponse
     *
     * @param string                       $workspace
     * @param ListManagedCollectorsRequest $request
     *
     * @return ListManagedCollectorsResponse
     */
    public function listManagedCollectors($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listManagedCollectorsWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Queries the list of memory stores.
     *
     * @param request - ListMemoryStoresRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMemoryStoresResponse
     *
     * @param string                  $workspace
     * @param ListMemoryStoresRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListMemoryStoresResponse
     */
    public function listMemoryStoresWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->memoryStoreName) {
            @$query['memoryStoreName'] = $request->memoryStoreName;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMemoryStores',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/memorystore',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMemoryStoresResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of memory stores.
     *
     * @param request - ListMemoryStoresRequest
     *
     * @returns ListMemoryStoresResponse
     *
     * @param string                  $workspace
     * @param ListMemoryStoresRequest $request
     *
     * @return ListMemoryStoresResponse
     */
    public function listMemoryStores($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMemoryStoresWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Performs a paged query for missions that you can invoke, supporting paging and exact filtering by digital employee name.
     *
     * @param request - ListMissionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMissionsResponse
     *
     * @param ListMissionsRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListMissionsResponse
     */
    public function listMissionsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->digitalEmployeeName) {
            @$query['digitalEmployeeName'] = $request->digitalEmployeeName;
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
            'action' => 'ListMissions',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/missions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMissionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query for missions that you can invoke, supporting paging and exact filtering by digital employee name.
     *
     * @param request - ListMissionsRequest
     *
     * @returns ListMissionsResponse
     *
     * @param ListMissionsRequest $request
     *
     * @return ListMissionsResponse
     */
    public function listMissions($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMissionsWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists the notification policies.
     *
     * @remarks
     * Queries notification policies in a specified workspace with paging and supports fuzzy filtering by name. The response returns a list of NotifyPolicySummary lightweight views.
     *
     * @param request - ListNotifyPoliciesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNotifyPoliciesResponse
     *
     * @param ListNotifyPoliciesRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListNotifyPoliciesResponse
     */
    public function listNotifyPoliciesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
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

        if (null !== $request->orderBy) {
            @$query['orderBy'] = $request->orderBy;
        }

        if (null !== $request->orderDesc) {
            @$query['orderDesc'] = $request->orderDesc;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListNotifyPolicies',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/eventbase/notify-policies',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListNotifyPoliciesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the notification policies.
     *
     * @remarks
     * Queries notification policies in a specified workspace with paging and supports fuzzy filtering by name. The response returns a list of NotifyPolicySummary lightweight views.
     *
     * @param request - ListNotifyPoliciesRequest
     *
     * @returns ListNotifyPoliciesResponse
     *
     * @param ListNotifyPoliciesRequest $request
     *
     * @return ListNotifyPoliciesResponse
     */
    public function listNotifyPolicies($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listNotifyPoliciesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries notification policies.
     *
     * @param request - ListNotifyStrategiesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNotifyStrategiesResponse
     *
     * @param ListNotifyStrategiesRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListNotifyStrategiesResponse
     */
    public function listNotifyStrategiesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->direction) {
            @$query['direction'] = $request->direction;
        }

        if (null !== $request->enable) {
            @$query['enable'] = $request->enable;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->notifyStrategyId) {
            @$query['notifyStrategyId'] = $request->notifyStrategyId;
        }

        if (null !== $request->notifyStrategyIds) {
            @$query['notifyStrategyIds'] = $request->notifyStrategyIds;
        }

        if (null !== $request->notifyStrategyName) {
            @$query['notifyStrategyName'] = $request->notifyStrategyName;
        }

        if (null !== $request->orderBy) {
            @$query['orderBy'] = $request->orderBy;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListNotifyStrategies',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/notifyStrategies',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListNotifyStrategiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries notification policies.
     *
     * @param request - ListNotifyStrategiesRequest
     *
     * @returns ListNotifyStrategiesResponse
     *
     * @param ListNotifyStrategiesRequest $request
     *
     * @return ListNotifyStrategiesResponse
     */
    public function listNotifyStrategies($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listNotifyStrategiesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the on-call personnel at a specified time.
     *
     * @remarks
     * This topic provides an example of creating an alert contact group named `ECS_Group`.
     *
     * @param request - ListOncallContactsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOncallContactsResponse
     *
     * @param string                    $oncallScheduleId
     * @param ListOncallContactsRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListOncallContactsResponse
     */
    public function listOncallContactsWithOptions($oncallScheduleId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->timestamp) {
            @$query['timestamp'] = $request->timestamp;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOncallContacts',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/oncallSchedule/' . Url::percentEncode($oncallScheduleId) . '/contacts',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListOncallContactsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the on-call personnel at a specified time.
     *
     * @remarks
     * This topic provides an example of creating an alert contact group named `ECS_Group`.
     *
     * @param request - ListOncallContactsRequest
     *
     * @returns ListOncallContactsResponse
     *
     * @param string                    $oncallScheduleId
     * @param ListOncallContactsRequest $request
     *
     * @return ListOncallContactsResponse
     */
    public function listOncallContacts($oncallScheduleId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listOncallContactsWithOptions($oncallScheduleId, $request, $headers, $runtime);
    }

    /**
     * Queries on-call schedules.
     *
     * @param tmpReq - ListOncallSchedulesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOncallSchedulesResponse
     *
     * @param ListOncallSchedulesRequest $tmpReq
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListOncallSchedulesResponse
     */
    public function listOncallSchedulesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListOncallSchedulesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->oncallScheduleIds) {
            $request->oncallScheduleIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->oncallScheduleIds, 'oncallScheduleIds', 'json');
        }

        $query = [];
        if (null !== $request->oncallScheduleIdsShrink) {
            @$query['oncallScheduleIds'] = $request->oncallScheduleIdsShrink;
        }

        if (null !== $request->oncallScheduleName) {
            @$query['oncallScheduleName'] = $request->oncallScheduleName;
        }

        if (null !== $request->pageNumber) {
            @$query['pageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['pageSize'] = $request->pageSize;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOncallSchedules',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/oncallSchedules',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListOncallSchedulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries on-call schedules.
     *
     * @param request - ListOncallSchedulesRequest
     *
     * @returns ListOncallSchedulesResponse
     *
     * @param ListOncallSchedulesRequest $request
     *
     * @return ListOncallSchedulesResponse
     */
    public function listOncallSchedules($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listOncallSchedulesWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists pipelines.
     *
     * @param request - ListPipelinesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPipelinesResponse
     *
     * @param string               $workspace
     * @param ListPipelinesRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListPipelinesResponse
     */
    public function listPipelinesWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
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
            'action' => 'ListPipelines',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/pipeline',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPipelinesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists pipelines.
     *
     * @param request - ListPipelinesRequest
     *
     * @returns ListPipelinesResponse
     *
     * @param string               $workspace
     * @param ListPipelinesRequest $request
     *
     * @return ListPipelinesResponse
     */
    public function listPipelines($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPipelinesWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Queries a list of Prometheus clusters.
     *
     * @remarks
     * Retrieves a list of Prometheus view instances.
     *
     * @param tmpReq - ListPrometheusClustersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPrometheusClustersResponse
     *
     * @param ListPrometheusClustersRequest $tmpReq
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ListPrometheusClustersResponse
     */
    public function listPrometheusClustersWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListPrometheusClustersShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tag) {
            $request->tagShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tag, 'tag', 'json');
        }

        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->prometheusClusterName) {
            @$query['prometheusClusterName'] = $request->prometheusClusterName;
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
            'action' => 'ListPrometheusClusters',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-clusters',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPrometheusClustersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of Prometheus clusters.
     *
     * @remarks
     * Retrieves a list of Prometheus view instances.
     *
     * @param request - ListPrometheusClustersRequest
     *
     * @returns ListPrometheusClustersResponse
     *
     * @param ListPrometheusClustersRequest $request
     *
     * @return ListPrometheusClustersResponse
     */
    public function listPrometheusClusters($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPrometheusClustersWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the list of dashboards for a Managed Service for Prometheus instance.
     *
     * @remarks
     * Retrieves the list of dashboards for a Managed Service for Prometheus instance.
     *
     * @param request - ListPrometheusDashboardsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPrometheusDashboardsResponse
     *
     * @param string                          $prometheusInstanceId
     * @param ListPrometheusDashboardsRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return ListPrometheusDashboardsResponse
     */
    public function listPrometheusDashboardsWithOptions($prometheusInstanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliyunLang) {
            @$query['aliyunLang'] = $request->aliyunLang;
        }

        if (null !== $request->resourceGroupId) {
            @$query['resourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPrometheusDashboards',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-instances/' . Url::percentEncode($prometheusInstanceId) . '/dashboards',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPrometheusDashboardsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of dashboards for a Managed Service for Prometheus instance.
     *
     * @remarks
     * Retrieves the list of dashboards for a Managed Service for Prometheus instance.
     *
     * @param request - ListPrometheusDashboardsRequest
     *
     * @returns ListPrometheusDashboardsResponse
     *
     * @param string                          $prometheusInstanceId
     * @param ListPrometheusDashboardsRequest $request
     *
     * @return ListPrometheusDashboardsResponse
     */
    public function listPrometheusDashboards($prometheusInstanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPrometheusDashboardsWithOptions($prometheusInstanceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of Prometheus instances.
     *
     * @remarks
     * Retrieves a list of Prometheus instances.
     *
     * @param tmpReq - ListPrometheusInstancesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPrometheusInstancesResponse
     *
     * @param ListPrometheusInstancesRequest $tmpReq
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ListPrometheusInstancesResponse
     */
    public function listPrometheusInstancesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListPrometheusInstancesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tag) {
            $request->tagShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tag, 'tag', 'json');
        }

        $query = [];
        if (null !== $request->filterRegionIds) {
            @$query['filterRegionIds'] = $request->filterRegionIds;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->prometheusInstanceIds) {
            @$query['prometheusInstanceIds'] = $request->prometheusInstanceIds;
        }

        if (null !== $request->prometheusInstanceName) {
            @$query['prometheusInstanceName'] = $request->prometheusInstanceName;
        }

        if (null !== $request->resourceGroupId) {
            @$query['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceType) {
            @$query['resourceType'] = $request->resourceType;
        }

        if (null !== $request->tagShrink) {
            @$query['tag'] = $request->tagShrink;
        }

        if (null !== $request->version) {
            @$query['version'] = $request->version;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPrometheusInstances',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-instances',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPrometheusInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of Prometheus instances.
     *
     * @remarks
     * Retrieves a list of Prometheus instances.
     *
     * @param request - ListPrometheusInstancesRequest
     *
     * @returns ListPrometheusInstancesResponse
     *
     * @param ListPrometheusInstancesRequest $request
     *
     * @return ListPrometheusInstancesResponse
     */
    public function listPrometheusInstances($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPrometheusInstancesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the top N metrics of a Prometheus instance.
     *
     * @remarks
     * Creates a site monitoring task.
     *
     * @param request - ListPrometheusMetricsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPrometheusMetricsResponse
     *
     * @param string                       $prometheusInstanceId
     * @param ListPrometheusMetricsRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListPrometheusMetricsResponse
     */
    public function listPrometheusMetricsWithOptions($prometheusInstanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliyunLang) {
            @$query['aliyunLang'] = $request->aliyunLang;
        }

        if (null !== $request->endTime) {
            @$query['endTime'] = $request->endTime;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->resourceGroupId) {
            @$query['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->startTime) {
            @$query['startTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPrometheusMetrics',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-instances/' . Url::percentEncode($prometheusInstanceId) . '/metrics',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPrometheusMetricsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the top N metrics of a Prometheus instance.
     *
     * @remarks
     * Creates a site monitoring task.
     *
     * @param request - ListPrometheusMetricsRequest
     *
     * @returns ListPrometheusMetricsResponse
     *
     * @param string                       $prometheusInstanceId
     * @param ListPrometheusMetricsRequest $request
     *
     * @return ListPrometheusMetricsResponse
     */
    public function listPrometheusMetrics($prometheusInstanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPrometheusMetricsWithOptions($prometheusInstanceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of Prometheus view instances.
     *
     * @remarks
     * Retrieves a list of Prometheus view instances.
     *
     * @param tmpReq - ListPrometheusViewsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPrometheusViewsResponse
     *
     * @param ListPrometheusViewsRequest $tmpReq
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListPrometheusViewsResponse
     */
    public function listPrometheusViewsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListPrometheusViewsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tag) {
            $request->tagShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tag, 'tag', 'json');
        }

        $query = [];
        if (null !== $request->filterRegionIds) {
            @$query['filterRegionIds'] = $request->filterRegionIds;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->prometheusViewIds) {
            @$query['prometheusViewIds'] = $request->prometheusViewIds;
        }

        if (null !== $request->prometheusViewName) {
            @$query['prometheusViewName'] = $request->prometheusViewName;
        }

        if (null !== $request->resourceGroupId) {
            @$query['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceType) {
            @$query['resourceType'] = $request->resourceType;
        }

        if (null !== $request->tagShrink) {
            @$query['tag'] = $request->tagShrink;
        }

        if (null !== $request->version) {
            @$query['version'] = $request->version;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPrometheusViews',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-views',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPrometheusViewsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of Prometheus view instances.
     *
     * @remarks
     * Retrieves a list of Prometheus view instances.
     *
     * @param request - ListPrometheusViewsRequest
     *
     * @returns ListPrometheusViewsResponse
     *
     * @param ListPrometheusViewsRequest $request
     *
     * @return ListPrometheusViewsResponse
     */
    public function listPrometheusViews($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPrometheusViewsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves Prometheus virtual instances.
     *
     * @param request - ListPrometheusVirtualInstancesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPrometheusVirtualInstancesResponse
     *
     * @param ListPrometheusVirtualInstancesRequest $request
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return ListPrometheusVirtualInstancesResponse
     */
    public function listPrometheusVirtualInstancesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->namespace) {
            @$query['namespace'] = $request->namespace;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->tenantId) {
            @$query['tenantId'] = $request->tenantId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPrometheusVirtualInstances',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/virtual-instances',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPrometheusVirtualInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves Prometheus virtual instances.
     *
     * @param request - ListPrometheusVirtualInstancesRequest
     *
     * @returns ListPrometheusVirtualInstancesResponse
     *
     * @param ListPrometheusVirtualInstancesRequest $request
     *
     * @return ListPrometheusVirtualInstancesResponse
     */
    public function listPrometheusVirtualInstances($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPrometheusVirtualInstancesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries root cause analysis (RCA) tasks in a specified workspace. Specify a task ID to query a single task. Pagination is supported when querying by incident ID or by specifying both an alert rule ID and an alert flow ID.
     *
     * @param request - ListRcaTasksRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRcaTasksResponse
     *
     * @param ListRcaTasksRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListRcaTasksResponse
     */
    public function listRcaTasksWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alertRuleId) {
            @$query['alertRuleId'] = $request->alertRuleId;
        }

        if (null !== $request->incidentUuid) {
            @$query['incidentUuid'] = $request->incidentUuid;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->taskId) {
            @$query['taskId'] = $request->taskId;
        }

        if (null !== $request->transId) {
            @$query['transId'] = $request->transId;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRcaTasks',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/rca/task/list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListRcaTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries root cause analysis (RCA) tasks in a specified workspace. Specify a task ID to query a single task. Pagination is supported when querying by incident ID or by specifying both an alert rule ID and an alert flow ID.
     *
     * @param request - ListRcaTasksRequest
     *
     * @returns ListRcaTasksResponse
     *
     * @param ListRcaTasksRequest $request
     *
     * @return ListRcaTasksResponse
     */
    public function listRcaTasks($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listRcaTasksWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists service association entries.
     *
     * @remarks
     * Retrieves a paginated list of service association entries.
     *
     * @param request - ListServiceRecordsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListServiceRecordsResponse
     *
     * @param string                    $workspace
     * @param ListServiceRecordsRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListServiceRecordsResponse
     */
    public function listServiceRecordsWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->recordType) {
            @$query['recordType'] = $request->recordType;
        }

        if (null !== $request->search) {
            @$query['search'] = $request->search;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListServiceRecords',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/service-records',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListServiceRecordsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists service association entries.
     *
     * @remarks
     * Retrieves a paginated list of service association entries.
     *
     * @param request - ListServiceRecordsRequest
     *
     * @returns ListServiceRecordsResponse
     *
     * @param string                    $workspace
     * @param ListServiceRecordsRequest $request
     *
     * @return ListServiceRecordsResponse
     */
    public function listServiceRecords($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listServiceRecordsWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Lists service tasks.
     *
     * @remarks
     * Lists service tasks under an application by task type.
     * - type=heapdump: returns a list of heap dump tasks.
     * - type=pprof: returns a list of pprof dumps (requires searchCondition).
     * - type=live_debug_*: returns a list of corresponding LiveDebug tasks.
     * Supports pagination with nextToken and maxResults, and filtering with searchCondition.
     *
     * @param request - ListServiceTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListServiceTaskResponse
     *
     * @param string                 $workspace
     * @param string                 $serviceId
     * @param ListServiceTaskRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListServiceTaskResponse
     */
    public function listServiceTaskWithOptions($workspace, $serviceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->searchCondition) {
            @$query['searchCondition'] = $request->searchCondition;
        }

        if (null !== $request->type) {
            @$query['type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListServiceTask',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/serviceTask/' . Url::percentEncode($workspace) . '/' . Url::percentEncode($serviceId) . '/tasks',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListServiceTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists service tasks.
     *
     * @remarks
     * Lists service tasks under an application by task type.
     * - type=heapdump: returns a list of heap dump tasks.
     * - type=pprof: returns a list of pprof dumps (requires searchCondition).
     * - type=live_debug_*: returns a list of corresponding LiveDebug tasks.
     * Supports pagination with nextToken and maxResults, and filtering with searchCondition.
     *
     * @param request - ListServiceTaskRequest
     *
     * @returns ListServiceTaskResponse
     *
     * @param string                 $workspace
     * @param string                 $serviceId
     * @param ListServiceTaskRequest $request
     *
     * @return ListServiceTaskResponse
     */
    public function listServiceTask($workspace, $serviceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listServiceTaskWithOptions($workspace, $serviceId, $request, $headers, $runtime);
    }

    /**
     * Queries application observability services in batches.
     *
     * @param tmpReq - ListServicesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListServicesResponse
     *
     * @param string              $workspace
     * @param ListServicesRequest $tmpReq
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListServicesResponse
     */
    public function listServicesWithOptions($workspace, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListServicesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'tags', 'json');
        }

        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceGroupId) {
            @$query['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->serviceName) {
            @$query['serviceName'] = $request->serviceName;
        }

        if (null !== $request->serviceType) {
            @$query['serviceType'] = $request->serviceType;
        }

        if (null !== $request->tagsShrink) {
            @$query['tags'] = $request->tagsShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListServices',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/services',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListServicesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries application observability services in batches.
     *
     * @param request - ListServicesRequest
     *
     * @returns ListServicesResponse
     *
     * @param string              $workspace
     * @param ListServicesRequest $request
     *
     * @return ListServicesResponse
     */
    public function listServices($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listServicesWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Lists site monitoring resources.
     *
     * @param tmpReq - ListSiteMonitorsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSiteMonitorsResponse
     *
     * @param ListSiteMonitorsRequest $tmpReq
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListSiteMonitorsResponse
     */
    public function listSiteMonitorsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListSiteMonitorsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'tags', 'json');
        }

        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceGroupId) {
            @$query['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tagsShrink) {
            @$query['tags'] = $request->tagsShrink;
        }

        if (null !== $request->taskId) {
            @$query['taskId'] = $request->taskId;
        }

        if (null !== $request->taskLabels) {
            @$query['taskLabels'] = $request->taskLabels;
        }

        if (null !== $request->taskState) {
            @$query['taskState'] = $request->taskState;
        }

        if (null !== $request->taskType) {
            @$query['taskType'] = $request->taskType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSiteMonitors',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/siteMonitors',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSiteMonitorsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists site monitoring resources.
     *
     * @param request - ListSiteMonitorsRequest
     *
     * @returns ListSiteMonitorsResponse
     *
     * @param ListSiteMonitorsRequest $request
     *
     * @return ListSiteMonitorsResponse
     */
    public function listSiteMonitors($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSiteMonitorsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the subscription and notification policies in a specified workspace by using paging.
     *
     * @param request - ListSubscriptionAndNotifyStrategiesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSubscriptionAndNotifyStrategiesResponse
     *
     * @param ListSubscriptionAndNotifyStrategiesRequest $request
     * @param string[]                                   $headers
     * @param RuntimeOptions                             $runtime
     *
     * @return ListSubscriptionAndNotifyStrategiesResponse
     */
    public function listSubscriptionAndNotifyStrategiesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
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

        if (null !== $request->orderBy) {
            @$query['orderBy'] = $request->orderBy;
        }

        if (null !== $request->orderDesc) {
            @$query['orderDesc'] = $request->orderDesc;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSubscriptionAndNotifyStrategies',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/eventbase/strategy/subscription-and-notify/listV2',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSubscriptionAndNotifyStrategiesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the subscription and notification policies in a specified workspace by using paging.
     *
     * @param request - ListSubscriptionAndNotifyStrategiesRequest
     *
     * @returns ListSubscriptionAndNotifyStrategiesResponse
     *
     * @param ListSubscriptionAndNotifyStrategiesRequest $request
     *
     * @return ListSubscriptionAndNotifyStrategiesResponse
     */
    public function listSubscriptionAndNotifyStrategies($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSubscriptionAndNotifyStrategiesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries subscriptions.
     *
     * @param request - ListSubscriptionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSubscriptionsResponse
     *
     * @param ListSubscriptionsRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListSubscriptionsResponse
     */
    public function listSubscriptionsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentUuid) {
            @$query['agentUuid'] = $request->agentUuid;
        }

        if (null !== $request->direction) {
            @$query['direction'] = $request->direction;
        }

        if (null !== $request->enable) {
            @$query['enable'] = $request->enable;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->notifyStrategyUuid) {
            @$query['notifyStrategyUuid'] = $request->notifyStrategyUuid;
        }

        if (null !== $request->orderBy) {
            @$query['orderBy'] = $request->orderBy;
        }

        if (null !== $request->subscriptionId) {
            @$query['subscriptionId'] = $request->subscriptionId;
        }

        if (null !== $request->subscriptionName) {
            @$query['subscriptionName'] = $request->subscriptionName;
        }

        if (null !== $request->subscriptionType) {
            @$query['subscriptionType'] = $request->subscriptionType;
        }

        if (null !== $request->unbound) {
            @$query['unbound'] = $request->unbound;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSubscriptions',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/subscriptions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSubscriptionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries subscriptions.
     *
     * @param request - ListSubscriptionsRequest
     *
     * @returns ListSubscriptionsResponse
     *
     * @param ListSubscriptionsRequest $request
     *
     * @return ListSubscriptionsResponse
     */
    public function listSubscriptions($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSubscriptionsWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists tag keys.
     *
     * @param request - ListTagKeysRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTagKeysResponse
     *
     * @param ListTagKeysRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListTagKeysResponse
     */
    public function listTagKeysWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['category'] = $request->category;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceType) {
            @$query['resourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTagKeys',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/tag-keys',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTagKeysResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists tag keys.
     *
     * @param request - ListTagKeysRequest
     *
     * @returns ListTagKeysResponse
     *
     * @param ListTagKeysRequest $request
     *
     * @return ListTagKeysResponse
     */
    public function listTagKeys($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listTagKeysWithOptions($request, $headers, $runtime);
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
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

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
            'version' => '2024-03-30',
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
     * Queries tag values by resource type and tag key, and supports filtering by tag category and pagination.
     *
     * @param request - ListTagValuesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTagValuesResponse
     *
     * @param ListTagValuesRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListTagValuesResponse
     */
    public function listTagValuesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['category'] = $request->category;
        }

        if (null !== $request->key) {
            @$query['key'] = $request->key;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->resourceType) {
            @$query['resourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTagValues',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/tag-values',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTagValuesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries tag values by resource type and tag key, and supports filtering by tag category and pagination.
     *
     * @param request - ListTagValuesRequest
     *
     * @returns ListTagValuesResponse
     *
     * @param ListTagValuesRequest $request
     *
     * @return ListTagValuesResponse
     */
    public function listTagValues($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listTagValuesWithOptions($request, $headers, $runtime);
    }

    /**
     * Performs a paged query for the nodes to execute in a specified mission. Supports paging, filtering by blueprint, status, and trigger time, and returns the total number of matched nodes and the node count for each status.
     *
     * @param request - ListTasksRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTasksResponse
     *
     * @param string           $name
     * @param ListTasksRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return ListTasksResponse
     */
    public function listTasksWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->blueprintId) {
            @$query['blueprintId'] = $request->blueprintId;
        }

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

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTasks',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/mission/' . Url::percentEncode($name) . '/tasks',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTasksResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paged query for the nodes to execute in a specified mission. Supports paging, filtering by blueprint, status, and trigger time, and returns the total number of matched nodes and the node count for each status.
     *
     * @param request - ListTasksRequest
     *
     * @returns ListTasksResponse
     *
     * @param string           $name
     * @param ListTasksRequest $request
     *
     * @return ListTasksResponse
     */
    public function listTasks($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listTasksWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Lists sessions.
     *
     * @remarks
     * Lists sessions.
     *
     * @param tmpReq - ListThreadsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListThreadsResponse
     *
     * @param string             $name
     * @param ListThreadsRequest $tmpReq
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListThreadsResponse
     */
    public function listThreadsWithOptions($name, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListThreadsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filter) {
            $request->filterShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filter, 'filter', 'json');
        }

        $query = [];
        if (null !== $request->filterShrink) {
            @$query['filter'] = $request->filterShrink;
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
            'action' => 'ListThreads',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/threads',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListThreadsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists sessions.
     *
     * @remarks
     * Lists sessions.
     *
     * @param request - ListThreadsRequest
     *
     * @returns ListThreadsResponse
     *
     * @param string             $name
     * @param ListThreadsRequest $request
     *
     * @return ListThreadsResponse
     */
    public function listThreads($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listThreadsWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Queries event processing flows.
     *
     * @param request - ListTransformersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListTransformersResponse
     *
     * @param ListTransformersRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListTransformersResponse
     */
    public function listTransformersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->direction) {
            @$query['direction'] = $request->direction;
        }

        if (null !== $request->enable) {
            @$query['enable'] = $request->enable;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->orderBy) {
            @$query['orderBy'] = $request->orderBy;
        }

        if (null !== $request->transformerId) {
            @$query['transformerId'] = $request->transformerId;
        }

        if (null !== $request->transformerName) {
            @$query['transformerName'] = $request->transformerName;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTransformers',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/transformers',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTransformersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries event processing flows.
     *
     * @param request - ListTransformersRequest
     *
     * @returns ListTransformersResponse
     *
     * @param ListTransformersRequest $request
     *
     * @return ListTransformersResponse
     */
    public function listTransformers($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listTransformersWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the delivery history of alert notifications in a specified workspace by using paging. You can filter the results by notification channel, alert severity, subscription, alert rule, recipient, delivery result, and time range.
     *
     * @param request - ListUserNotifyHistoriesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUserNotifyHistoriesResponse
     *
     * @param ListUserNotifyHistoriesRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return ListUserNotifyHistoriesResponse
     */
    public function listUserNotifyHistoriesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->batchId) {
            @$query['batchId'] = $request->batchId;
        }

        if (null !== $request->bizSource) {
            @$query['bizSource'] = $request->bizSource;
        }

        if (null !== $request->channel) {
            @$query['channel'] = $request->channel;
        }

        if (null !== $request->channelCategory) {
            @$query['channelCategory'] = $request->channelCategory;
        }

        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        if (null !== $request->group) {
            @$query['group'] = $request->group;
        }

        if (null !== $request->incidentId) {
            @$query['incidentId'] = $request->incidentId;
        }

        if (null !== $request->includeNoChannel) {
            @$query['includeNoChannel'] = $request->includeNoChannel;
        }

        if (null !== $request->isDesc) {
            @$query['isDesc'] = $request->isDesc;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->notifyStrategyId) {
            @$query['notifyStrategyId'] = $request->notifyStrategyId;
        }

        if (null !== $request->notifyStrategyName) {
            @$query['notifyStrategyName'] = $request->notifyStrategyName;
        }

        if (null !== $request->partitionKey) {
            @$query['partitionKey'] = $request->partitionKey;
        }

        if (null !== $request->receiver) {
            @$query['receiver'] = $request->receiver;
        }

        if (null !== $request->ruleId) {
            @$query['ruleId'] = $request->ruleId;
        }

        if (null !== $request->ruleName) {
            @$query['ruleName'] = $request->ruleName;
        }

        if (null !== $request->sendType) {
            @$query['sendType'] = $request->sendType;
        }

        if (null !== $request->severity) {
            @$query['severity'] = $request->severity;
        }

        if (null !== $request->subscriptionId) {
            @$query['subscriptionId'] = $request->subscriptionId;
        }

        if (null !== $request->subscriptionName) {
            @$query['subscriptionName'] = $request->subscriptionName;
        }

        if (null !== $request->success) {
            @$query['success'] = $request->success;
        }

        if (null !== $request->to) {
            @$query['to'] = $request->to;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUserNotifyHistories',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/userHistories',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListUserNotifyHistoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the delivery history of alert notifications in a specified workspace by using paging. You can filter the results by notification channel, alert severity, subscription, alert rule, recipient, delivery result, and time range.
     *
     * @param request - ListUserNotifyHistoriesRequest
     *
     * @returns ListUserNotifyHistoriesResponse
     *
     * @param ListUserNotifyHistoriesRequest $request
     *
     * @return ListUserNotifyHistoriesResponse
     */
    public function listUserNotifyHistories($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listUserNotifyHistoriesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the releases in the current region by workspace and add-on name. The region is determined only by the endpoint.
     *
     * @remarks
     * Queries installed add-on releases in the current region by workspace, add-on name, and environment type. Returns the release status, associated storage, and the entity query statement after intersecting with the entity types bound to the add-on.
     *
     * @param tmpReq - ListWorkspaceAddonReleasesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListWorkspaceAddonReleasesResponse
     *
     * @param string                            $workspace
     * @param ListWorkspaceAddonReleasesRequest $tmpReq
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return ListWorkspaceAddonReleasesResponse
     */
    public function listWorkspaceAddonReleasesWithOptions($workspace, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListWorkspaceAddonReleasesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->addonName) {
            $request->addonNameShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->addonName, 'addonName', 'simple');
        }

        $query = [];
        if (null !== $request->addonNameShrink) {
            @$query['addonName'] = $request->addonNameShrink;
        }

        if (null !== $request->envType) {
            @$query['envType'] = $request->envType;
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
            'action' => 'ListWorkspaceAddonReleases',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspaces/' . Url::percentEncode($workspace) . '/addon-releases',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListWorkspaceAddonReleasesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the releases in the current region by workspace and add-on name. The region is determined only by the endpoint.
     *
     * @remarks
     * Queries installed add-on releases in the current region by workspace, add-on name, and environment type. Returns the release status, associated storage, and the entity query statement after intersecting with the entity types bound to the add-on.
     *
     * @param request - ListWorkspaceAddonReleasesRequest
     *
     * @returns ListWorkspaceAddonReleasesResponse
     *
     * @param string                            $workspace
     * @param ListWorkspaceAddonReleasesRequest $request
     *
     * @return ListWorkspaceAddonReleasesResponse
     */
    public function listWorkspaceAddonReleases($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listWorkspaceAddonReleasesWithOptions($workspace, $request, $headers, $runtime);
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
        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'tags', 'json');
        }

        if (null !== $tmpReq->workspaceNameList) {
            $request->workspaceNameListShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->workspaceNameList, 'workspaceNameList', 'simple');
        }

        $query = [];
        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->region) {
            @$query['region'] = $request->region;
        }

        if (null !== $request->resourceGroupId) {
            @$query['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tagsShrink) {
            @$query['tags'] = $request->tagsShrink;
        }

        if (null !== $request->workspaceName) {
            @$query['workspaceName'] = $request->workspaceName;
        }

        if (null !== $request->workspaceNameListShrink) {
            @$query['workspaceNameList'] = $request->workspaceNameListShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListWorkspaces',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace',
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
     * Manages alert rules.
     *
     * @param tmpReq - ManageAlertRulesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ManageAlertRulesResponse
     *
     * @param ManageAlertRulesRequest $tmpReq
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ManageAlertRulesResponse
     */
    public function manageAlertRulesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ManageAlertRulesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->body) {
            $request->bodyShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->body, 'body', 'json');
        }

        $query = [];
        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->callSource) {
            @$query['callSource'] = $request->callSource;
        }

        $body = [];
        if (null !== $request->bodyShrink) {
            @$body['body'] = $request->bodyShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ManageAlertRules',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/manageAlertRules',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ManageAlertRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Manages alert rules.
     *
     * @param request - ManageAlertRulesRequest
     *
     * @returns ManageAlertRulesResponse
     *
     * @param ManageAlertRulesRequest $request
     *
     * @return ManageAlertRulesResponse
     */
    public function manageAlertRules($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->manageAlertRulesWithOptions($request, $headers, $runtime);
    }

    /**
     * Simulates a CloudMonitor system event and returns the ID generated for the event.
     *
     * @param request - MockSystemEventRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MockSystemEventResponse
     *
     * @param MockSystemEventRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return MockSystemEventResponse
     */
    public function mockSystemEventWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'MockSystemEvent',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/event/dryrun',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return MockSystemEventResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Simulates a CloudMonitor system event and returns the ID generated for the event.
     *
     * @param request - MockSystemEventRequest
     *
     * @returns MockSystemEventResponse
     *
     * @param MockSystemEventRequest $request
     *
     * @return MockSystemEventResponse
     */
    public function mockSystemEvent($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->mockSystemEventWithOptions($request, $headers, $runtime);
    }

    /**
     * Activates CloudMonitor services, including Hybrid Cloud Monitoring, Managed Service for Prometheus, and Simple Log Service.
     *
     * @param request - OpenCmsServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OpenCmsServiceResponse
     *
     * @param OpenCmsServiceRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return OpenCmsServiceResponse
     */
    public function openCmsServiceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'OpenCmsService',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/cmsservice',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return OpenCmsServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Activates CloudMonitor services, including Hybrid Cloud Monitoring, Managed Service for Prometheus, and Simple Log Service.
     *
     * @param request - OpenCmsServiceRequest
     *
     * @returns OpenCmsServiceResponse
     *
     * @param OpenCmsServiceRequest $request
     *
     * @return OpenCmsServiceResponse
     */
    public function openCmsService($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->openCmsServiceWithOptions($request, $headers, $runtime);
    }

    /**
     * Partially updates an alert rule in CloudMonitor 2.0. You do not need to specify all fields of the rule. After the API call, only the fields with specified values are updated. Fields without specified values remain unchanged.
     *
     * @param request - PatchAlertRuleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PatchAlertRuleResponse
     *
     * @param string                $alertRuleId
     * @param PatchAlertRuleRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return PatchAlertRuleResponse
     */
    public function patchAlertRuleWithOptions($alertRuleId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->partitionKey) {
            @$query['partitionKey'] = $request->partitionKey;
        }

        $body = [];
        if (null !== $request->annotations) {
            @$body['annotations'] = $request->annotations;
        }

        if (null !== $request->condition) {
            @$body['condition'] = $request->condition;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->interval) {
            @$body['interval'] = $request->interval;
        }

        if (null !== $request->labels) {
            @$body['labels'] = $request->labels;
        }

        if (null !== $request->level) {
            @$body['level'] = $request->level;
        }

        if (null !== $request->message) {
            @$body['message'] = $request->message;
        }

        if (null !== $request->query) {
            @$body['query'] = $request->query;
        }

        if (null !== $request->send) {
            @$body['send'] = $request->send;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PatchAlertRule',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertRules/' . Url::percentEncode($alertRuleId) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return PatchAlertRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Partially updates an alert rule in CloudMonitor 2.0. You do not need to specify all fields of the rule. After the API call, only the fields with specified values are updated. Fields without specified values remain unchanged.
     *
     * @param request - PatchAlertRuleRequest
     *
     * @returns PatchAlertRuleResponse
     *
     * @param string                $alertRuleId
     * @param PatchAlertRuleRequest $request
     *
     * @return PatchAlertRuleResponse
     */
    public function patchAlertRule($alertRuleId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->patchAlertRuleWithOptions($alertRuleId, $request, $headers, $runtime);
    }

    /**
     * Previews a data pipeline.
     *
     * @remarks
     * Compiles the candidate configuration and queries read-only samples grouped by dataset within a specified time window.
     *
     * @param request - PreviewDataPipelineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PreviewDataPipelineResponse
     *
     * @param string                     $workspace
     * @param PreviewDataPipelineRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return PreviewDataPipelineResponse
     */
    public function previewDataPipelineWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->fromTime) {
            @$body['fromTime'] = $request->fromTime;
        }

        if (null !== $request->kind) {
            @$body['kind'] = $request->kind;
        }

        if (null !== $request->outputs) {
            @$body['outputs'] = $request->outputs;
        }

        if (null !== $request->pipelineName) {
            @$body['pipelineName'] = $request->pipelineName;
        }

        if (null !== $request->processors) {
            @$body['processors'] = $request->processors;
        }

        if (null !== $request->sinks) {
            @$body['sinks'] = $request->sinks;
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
            'action' => 'PreviewDataPipeline',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/datapipeline/preview',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return PreviewDataPipelineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Previews a data pipeline.
     *
     * @remarks
     * Compiles the candidate configuration and queries read-only samples grouped by dataset within a specified time window.
     *
     * @param request - PreviewDataPipelineRequest
     *
     * @returns PreviewDataPipelineResponse
     *
     * @param string                     $workspace
     * @param PreviewDataPipelineRequest $request
     *
     * @return PreviewDataPipelineResponse
     */
    public function previewDataPipeline($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->previewDataPipelineWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Renders the provided Go template content with the specified context data and returns the rendering results for each template. Supports previewing multiple templates simultaneously, such as title and content, to enable real-time preview in frontend template editors.
     *
     * @remarks
     * Renders the provided Go template content with the specified context data and returns the rendering results for each template. Supports previewing multiple templates simultaneously, such as title and content, to enable real-time preview in frontend template editors.
     *
     * @param request - PreviewNotifyTemplateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PreviewNotifyTemplateResponse
     *
     * @param PreviewNotifyTemplateRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return PreviewNotifyTemplateResponse
     */
    public function previewNotifyTemplateWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->data) {
            @$body['data'] = $request->data;
        }

        if (null !== $request->templates) {
            @$body['templates'] = $request->templates;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PreviewNotifyTemplate',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/template/batchRender',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return PreviewNotifyTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Renders the provided Go template content with the specified context data and returns the rendering results for each template. Supports previewing multiple templates simultaneously, such as title and content, to enable real-time preview in frontend template editors.
     *
     * @remarks
     * Renders the provided Go template content with the specified context data and returns the rendering results for each template. Supports previewing multiple templates simultaneously, such as title and content, to enable real-time preview in frontend template editors.
     *
     * @param request - PreviewNotifyTemplateRequest
     *
     * @returns PreviewNotifyTemplateResponse
     *
     * @param PreviewNotifyTemplateRequest $request
     *
     * @return PreviewNotifyTemplateResponse
     */
    public function previewNotifyTemplate($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->previewNotifyTemplateWithOptions($request, $headers, $runtime);
    }

    /**
     * Proxies API access for member accounts.
     *
     * @param request - ProxyApiForMemberAccountRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ProxyApiForMemberAccountResponse
     *
     * @param string                          $proxyApi
     * @param string                          $memberAccountId
     * @param ProxyApiForMemberAccountRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return ProxyApiForMemberAccountResponse
     */
    public function proxyApiForMemberAccountWithOptions($proxyApi, $memberAccountId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'ProxyApiForMemberAccount',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/member-account-proxy/' . Url::percentEncode($proxyApi) . '/' . Url::percentEncode($memberAccountId) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ProxyApiForMemberAccountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Proxies API access for member accounts.
     *
     * @param request - ProxyApiForMemberAccountRequest
     *
     * @returns ProxyApiForMemberAccountResponse
     *
     * @param string                          $proxyApi
     * @param string                          $memberAccountId
     * @param ProxyApiForMemberAccountRequest $request
     *
     * @return ProxyApiForMemberAccountResponse
     */
    public function proxyApiForMemberAccount($proxyApi, $memberAccountId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->proxyApiForMemberAccountWithOptions($proxyApi, $memberAccountId, $request, $headers, $runtime);
    }

    /**
     * Executes handling commands such as claiming, unclaiming, or closing a specified event, or queries event details or lists based on the command.
     *
     * @param request - PutIncidentCommandRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutIncidentCommandResponse
     *
     * @param string                    $uuid
     * @param PutIncidentCommandRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return PutIncidentCommandResponse
     */
    public function putIncidentCommandWithOptions($uuid, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->commandContent) {
            @$query['commandContent'] = $request->commandContent;
        }

        if (null !== $request->session) {
            @$query['session'] = $request->session;
        }

        if (null !== $request->token) {
            @$query['token'] = $request->token;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutIncidentCommand',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/incident/' . Url::percentEncode($uuid) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return PutIncidentCommandResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Executes handling commands such as claiming, unclaiming, or closing a specified event, or queries event details or lists based on the command.
     *
     * @param request - PutIncidentCommandRequest
     *
     * @returns PutIncidentCommandResponse
     *
     * @param string                    $uuid
     * @param PutIncidentCommandRequest $request
     *
     * @return PutIncidentCommandResponse
     */
    public function putIncidentCommand($uuid, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->putIncidentCommandWithOptions($uuid, $request, $headers, $runtime);
    }

    /**
     * Creates a workspace.
     *
     * @param request - PutWorkspaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutWorkspaceResponse
     *
     * @param string              $workspaceName
     * @param PutWorkspaceRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return PutWorkspaceResponse
     */
    public function putWorkspaceWithOptions($workspaceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->slsProject) {
            @$body['slsProject'] = $request->slsProject;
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
            'action' => 'PutWorkspace',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspaceName) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return PutWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a workspace.
     *
     * @param request - PutWorkspaceRequest
     *
     * @returns PutWorkspaceResponse
     *
     * @param string              $workspaceName
     * @param PutWorkspaceRequest $request
     *
     * @return PutWorkspaceResponse
     */
    public function putWorkspace($workspaceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->putWorkspaceWithOptions($workspaceName, $request, $headers, $runtime);
    }

    /**
     * Queries alert rules.
     *
     * @remarks
     * This topic provides an example of querying the list of alert templates. The response shows that the list contains two alert templates: `ECS_Template1` and `ECS_Template2`.
     *
     * @param tmpReq - QueryAlertRulesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryAlertRulesResponse
     *
     * @param QueryAlertRulesRequest $tmpReq
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return QueryAlertRulesResponse
     */
    public function queryAlertRulesWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new QueryAlertRulesShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->body) {
            $request->bodyShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->body, 'body', 'json');
        }

        $query = [];
        if (null !== $request->clientToken) {
            @$query['clientToken'] = $request->clientToken;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->queryJson) {
            @$query['queryJson'] = $request->queryJson;
        }

        $body = [];
        if (null !== $request->bodyShrink) {
            @$body['body'] = $request->bodyShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryAlertRules',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/queryAlertRules',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return QueryAlertRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries alert rules.
     *
     * @remarks
     * This topic provides an example of querying the list of alert templates. The response shows that the list contains two alert templates: `ECS_Template1` and `ECS_Template2`.
     *
     * @param request - QueryAlertRulesRequest
     *
     * @returns QueryAlertRulesResponse
     *
     * @param QueryAlertRulesRequest $request
     *
     * @return QueryAlertRulesResponse
     */
    public function queryAlertRules($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryAlertRulesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries evidence for an entity profile.
     *
     * @remarks
     * Retrieves factual evidence from an entity profile based on observed anomalies or issues. You can restrict the cognitive dimension and time range.
     *
     * @param request - QueryEntityPortraitRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryEntityPortraitResponse
     *
     * @param string                     $workspace
     * @param string                     $entityType
     * @param string                     $entityId
     * @param QueryEntityPortraitRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return QueryEntityPortraitResponse
     */
    public function queryEntityPortraitWithOptions($workspace, $entityType, $entityId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dimension) {
            @$body['dimension'] = $request->dimension;
        }

        if (null !== $request->lookbackDays) {
            @$body['lookbackDays'] = $request->lookbackDays;
        }

        if (null !== $request->needRawEvidence) {
            @$body['needRawEvidence'] = $request->needRawEvidence;
        }

        if (null !== $request->strictTimeFilter) {
            @$body['strictTimeFilter'] = $request->strictTimeFilter;
        }

        if (null !== $request->symptom) {
            @$body['symptom'] = $request->symptom;
        }

        if (null !== $request->tokenBudget) {
            @$body['tokenBudget'] = $request->tokenBudget;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryEntityPortrait',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/workspaces/' . Url::percentEncode($workspace) . '/entities/' . Url::percentEncode($entityType) . '/' . Url::percentEncode($entityId) . '/portrait/query',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return QueryEntityPortraitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries evidence for an entity profile.
     *
     * @remarks
     * Retrieves factual evidence from an entity profile based on observed anomalies or issues. You can restrict the cognitive dimension and time range.
     *
     * @param request - QueryEntityPortraitRequest
     *
     * @returns QueryEntityPortraitResponse
     *
     * @param string                     $workspace
     * @param string                     $entityType
     * @param string                     $entityId
     * @param QueryEntityPortraitRequest $request
     *
     * @return QueryEntityPortraitResponse
     */
    public function queryEntityPortrait($workspace, $entityType, $entityId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryEntityPortraitWithOptions($workspace, $entityType, $entityId, $request, $headers, $runtime);
    }

    /**
     * Performs inference based on an entity portrait.
     *
     * @remarks
     * Answers a question based on an entity portrait and returns the facts, portraits, and behavioral directives cited in the answer.
     *
     * @param request - ReflectEntityPortraitRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReflectEntityPortraitResponse
     *
     * @param string                       $workspace
     * @param string                       $entityType
     * @param string                       $entityId
     * @param ReflectEntityPortraitRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ReflectEntityPortraitResponse
     */
    public function reflectEntityPortraitWithOptions($workspace, $entityType, $entityId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dimension) {
            @$body['dimension'] = $request->dimension;
        }

        if (null !== $request->maxTokens) {
            @$body['maxTokens'] = $request->maxTokens;
        }

        if (null !== $request->question) {
            @$body['question'] = $request->question;
        }

        if (null !== $request->responseSchema) {
            @$body['responseSchema'] = $request->responseSchema;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ReflectEntityPortrait',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/workspaces/' . Url::percentEncode($workspace) . '/entities/' . Url::percentEncode($entityType) . '/' . Url::percentEncode($entityId) . '/portrait/reflect',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ReflectEntityPortraitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs inference based on an entity portrait.
     *
     * @remarks
     * Answers a question based on an entity portrait and returns the facts, portraits, and behavioral directives cited in the answer.
     *
     * @param request - ReflectEntityPortraitRequest
     *
     * @returns ReflectEntityPortraitResponse
     *
     * @param string                       $workspace
     * @param string                       $entityType
     * @param string                       $entityId
     * @param ReflectEntityPortraitRequest $request
     *
     * @return ReflectEntityPortraitResponse
     */
    public function reflectEntityPortrait($workspace, $entityType, $entityId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->reflectEntityPortraitWithOptions($workspace, $entityType, $entityId, $request, $headers, $runtime);
    }

    /**
     * Renders CloudMonitor 2.0 alert metrics.
     *
     * @param tmpReq - RenderAlertMetricRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RenderAlertMetricResponse
     *
     * @param string                   $alertMetricId
     * @param RenderAlertMetricRequest $tmpReq
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return RenderAlertMetricResponse
     */
    public function renderAlertMetricWithOptions($alertMetricId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new RenderAlertMetricShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->filterValues) {
            $request->filterValuesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->filterValues, 'filterValues', 'json');
        }

        if (null !== $tmpReq->paramValues) {
            $request->paramValuesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->paramValues, 'paramValues', 'json');
        }

        $query = [];
        if (null !== $request->filterValuesShrink) {
            @$query['filterValues'] = $request->filterValuesShrink;
        }

        if (null !== $request->paramValuesShrink) {
            @$query['paramValues'] = $request->paramValuesShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RenderAlertMetric',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertMetrics/' . Url::percentEncode($alertMetricId) . '/render',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RenderAlertMetricResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Renders CloudMonitor 2.0 alert metrics.
     *
     * @param request - RenderAlertMetricRequest
     *
     * @returns RenderAlertMetricResponse
     *
     * @param string                   $alertMetricId
     * @param RenderAlertMetricRequest $request
     *
     * @return RenderAlertMetricResponse
     */
    public function renderAlertMetric($alertMetricId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->renderAlertMetricWithOptions($alertMetricId, $request, $headers, $runtime);
    }

    /**
     * Resends the activation link.
     *
     * @param request - ResendVerifyActivateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResendVerifyActivateResponse
     *
     * @param string                      $contactId
     * @param ResendVerifyActivateRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ResendVerifyActivateResponse
     */
    public function resendVerifyActivateWithOptions($contactId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->channelType) {
            @$body['channelType'] = $request->channelType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ResendVerifyActivate',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/contact/' . Url::percentEncode($contactId) . '/action/reSendVerifyActivate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ResendVerifyActivateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resends the activation link.
     *
     * @param request - ResendVerifyActivateRequest
     *
     * @returns ResendVerifyActivateResponse
     *
     * @param string                      $contactId
     * @param ResendVerifyActivateRequest $request
     *
     * @return ResendVerifyActivateResponse
     */
    public function resendVerifyActivate($contactId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->resendVerifyActivateWithOptions($contactId, $request, $headers, $runtime);
    }

    /**
     * Resolves an incident.
     *
     * @remarks
     * Resolves a specified incident and marks it as resolved.
     *
     * @param request - ResolveIncidentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ResolveIncidentResponse
     *
     * @param string                 $uuid
     * @param ResolveIncidentRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ResolveIncidentResponse
     */
    public function resolveIncidentWithOptions($uuid, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $body = [];
        if (null !== $request->operatorContactId) {
            @$body['operatorContactId'] = $request->operatorContactId;
        }

        if (null !== $request->operatorName) {
            @$body['operatorName'] = $request->operatorName;
        }

        if (null !== $request->rootCauseCategory) {
            @$body['rootCauseCategory'] = $request->rootCauseCategory;
        }

        if (null !== $request->solution) {
            @$body['solution'] = $request->solution;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ResolveIncident',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/incident/pop/' . Url::percentEncode($uuid) . '/resolve',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ResolveIncidentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Resolves an incident.
     *
     * @remarks
     * Resolves a specified incident and marks it as resolved.
     *
     * @param request - ResolveIncidentRequest
     *
     * @returns ResolveIncidentResponse
     *
     * @param string                 $uuid
     * @param ResolveIncidentRequest $request
     *
     * @return ResolveIncidentResponse
     */
    public function resolveIncident($uuid, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->resolveIncidentWithOptions($uuid, $request, $headers, $runtime);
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
     * @param string               $workspace
     * @param string               $contextStoreName
     * @param SearchContextRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return SearchContextResponse
     */
    public function searchContextWithOptions($workspace, $contextStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->filter) {
            @$body['filter'] = $request->filter;
        }

        if (null !== $request->formatted) {
            @$body['formatted'] = $request->formatted;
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

        if (null !== $request->threshold) {
            @$body['threshold'] = $request->threshold;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SearchContext',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '/context/search',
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
     * @param string               $workspace
     * @param string               $contextStoreName
     * @param SearchContextRequest $request
     *
     * @return SearchContextResponse
     */
    public function searchContext($workspace, $contextStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->searchContextWithOptions($workspace, $contextStoreName, $request, $headers, $runtime);
    }

    /**
     * Searches memories based on query conditions and filters.
     *
     * @remarks
     * This topic provides an example on how to configure the Settings for a threshold-based alert rule for the `cpu_total` metric of the `i-uf6j91r34rnwawoo****` instance in the `acs_ecs_dashboard` namespace of Elastic Computing Service (ECS) server. The alert contact group for the alert rule is `ECS_Group`, the alert rule name is `test123`, the alert rule ID is `a151cd6023eacee2f0978e03863cc1697c89508****`, the statistical method for the Critical level is `Average`, the comparison operator for the Critical level is `GreaterThanOrEqualToThreshold`, the threshold for the Critical level is `90`, and the number of alert retry attempts for the Critical level is `3`.
     * > On August 15, 2024, Statistics validation is increased. The statistical value can only be the Statistics corresponding to the metric. For more information about how to obtain the value of this parameter, see [Alibaba Cloud service monitoring metrics](https://www.alibabacloud.com/help/en/cms/support/appendix-1-metrics).
     *
     * @param request - SearchMemoriesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SearchMemoriesResponse
     *
     * @param string                $workspace
     * @param string                $memoryStoreName
     * @param SearchMemoriesRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return SearchMemoriesResponse
     */
    public function searchMemoriesWithOptions($workspace, $memoryStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->agentId) {
            @$body['agentId'] = $request->agentId;
        }

        if (null !== $request->appId) {
            @$body['appId'] = $request->appId;
        }

        if (null !== $request->filters) {
            @$body['filters'] = $request->filters;
        }

        if (null !== $request->query) {
            @$body['query'] = $request->query;
        }

        if (null !== $request->rerank) {
            @$body['rerank'] = $request->rerank;
        }

        if (null !== $request->retrievalOption) {
            @$body['retrievalOption'] = $request->retrievalOption;
        }

        if (null !== $request->runId) {
            @$body['runId'] = $request->runId;
        }

        if (null !== $request->searchType) {
            @$body['searchType'] = $request->searchType;
        }

        if (null !== $request->threshold) {
            @$body['threshold'] = $request->threshold;
        }

        if (null !== $request->topK) {
            @$body['topK'] = $request->topK;
        }

        if (null !== $request->userId) {
            @$body['userId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SearchMemories',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/memorystore/' . Url::percentEncode($memoryStoreName) . '/memory/search',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SearchMemoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Searches memories based on query conditions and filters.
     *
     * @remarks
     * This topic provides an example on how to configure the Settings for a threshold-based alert rule for the `cpu_total` metric of the `i-uf6j91r34rnwawoo****` instance in the `acs_ecs_dashboard` namespace of Elastic Computing Service (ECS) server. The alert contact group for the alert rule is `ECS_Group`, the alert rule name is `test123`, the alert rule ID is `a151cd6023eacee2f0978e03863cc1697c89508****`, the statistical method for the Critical level is `Average`, the comparison operator for the Critical level is `GreaterThanOrEqualToThreshold`, the threshold for the Critical level is `90`, and the number of alert retry attempts for the Critical level is `3`.
     * > On August 15, 2024, Statistics validation is increased. The statistical value can only be the Statistics corresponding to the metric. For more information about how to obtain the value of this parameter, see [Alibaba Cloud service monitoring metrics](https://www.alibabacloud.com/help/en/cms/support/appendix-1-metrics).
     *
     * @param request - SearchMemoriesRequest
     *
     * @returns SearchMemoriesResponse
     *
     * @param string                $workspace
     * @param string                $memoryStoreName
     * @param SearchMemoriesRequest $request
     *
     * @return SearchMemoriesResponse
     */
    public function searchMemories($workspace, $memoryStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->searchMemoriesWithOptions($workspace, $memoryStoreName, $request, $headers, $runtime);
    }

    /**
     * Sends a text message verification code to the mobile phone number of an ITSM operator. The recipient can be identified by a contact ID, or a verified contact can be matched by mobile phone number in an H5 session.
     *
     * @param request - SendItsmVerifyCodeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendItsmVerifyCodeResponse
     *
     * @param SendItsmVerifyCodeRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return SendItsmVerifyCodeResponse
     */
    public function sendItsmVerifyCodeWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactId) {
            @$query['contactId'] = $request->contactId;
        }

        if (null !== $request->phone) {
            @$query['phone'] = $request->phone;
        }

        if (null !== $request->phoneCode) {
            @$query['phoneCode'] = $request->phoneCode;
        }

        if (null !== $request->session) {
            @$query['session'] = $request->session;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendItsmVerifyCode',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/auth/sendVerifyCode',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SendItsmVerifyCodeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sends a text message verification code to the mobile phone number of an ITSM operator. The recipient can be identified by a contact ID, or a verified contact can be matched by mobile phone number in an H5 session.
     *
     * @param request - SendItsmVerifyCodeRequest
     *
     * @returns SendItsmVerifyCodeResponse
     *
     * @param SendItsmVerifyCodeRequest $request
     *
     * @return SendItsmVerifyCodeResponse
     */
    public function sendItsmVerifyCode($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->sendItsmVerifyCodeWithOptions($request, $headers, $runtime);
    }

    /**
     * Synchronizes alert rules in batches for a specified group. The system creates or updates the rules in the list and deletes existing rules in the group that are not listed.
     *
     * @param request - SyncAlertRulesByGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SyncAlertRulesByGroupResponse
     *
     * @param SyncAlertRulesByGroupRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return SyncAlertRulesByGroupResponse
     */
    public function syncAlertRulesByGroupWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->bizSource) {
            @$body['bizSource'] = $request->bizSource;
        }

        if (null !== $request->datasource) {
            @$body['datasource'] = $request->datasource;
        }

        if (null !== $request->group) {
            @$body['group'] = $request->group;
        }

        if (null !== $request->rules) {
            @$body['rules'] = $request->rules;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SyncAlertRulesByGroup',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/syncAlertRulesByGroup',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SyncAlertRulesByGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Synchronizes alert rules in batches for a specified group. The system creates or updates the rules in the list and deletes existing rules in the group that are not listed.
     *
     * @param request - SyncAlertRulesByGroupRequest
     *
     * @returns SyncAlertRulesByGroupResponse
     *
     * @param SyncAlertRulesByGroupRequest $request
     *
     * @return SyncAlertRulesByGroupResponse
     */
    public function syncAlertRulesByGroup($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->syncAlertRulesByGroupWithOptions($request, $headers, $runtime);
    }

    /**
     * Synchronizes notification recipients from CMS, ARMS, and SLS to CloudMonitor 2.0.
     *
     * @param request - SyncNotifyTargetFromV1Request
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SyncNotifyTargetFromV1Response
     *
     * @param SyncNotifyTargetFromV1Request $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return SyncNotifyTargetFromV1Response
     */
    public function syncNotifyTargetFromV1WithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->mergeStrategy) {
            @$query['mergeStrategy'] = $request->mergeStrategy;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SyncNotifyTargetFromV1',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/notifyTarget',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SyncNotifyTargetFromV1Response::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Synchronizes notification recipients from CMS, ARMS, and SLS to CloudMonitor 2.0.
     *
     * @param request - SyncNotifyTargetFromV1Request
     *
     * @returns SyncNotifyTargetFromV1Response
     *
     * @param SyncNotifyTargetFromV1Request $request
     *
     * @return SyncNotifyTargetFromV1Response
     */
    public function syncNotifyTargetFromV1($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->syncNotifyTargetFromV1WithOptions($request, $headers, $runtime);
    }

    /**
     * Manually synchronizes notification recipients from CMS, ARMS, and SLS to CloudMonitor 2.0, and returns the merged recipients and detected conflicts.
     *
     * @param request - SyncNotifyTargetFromV1ManuallyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SyncNotifyTargetFromV1ManuallyResponse
     *
     * @param SyncNotifyTargetFromV1ManuallyRequest $request
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return SyncNotifyTargetFromV1ManuallyResponse
     */
    public function syncNotifyTargetFromV1ManuallyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'SyncNotifyTargetFromV1Manually',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/compare/mergeByUserWithConflictInfo',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SyncNotifyTargetFromV1ManuallyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Manually synchronizes notification recipients from CMS, ARMS, and SLS to CloudMonitor 2.0, and returns the merged recipients and detected conflicts.
     *
     * @param request - SyncNotifyTargetFromV1ManuallyRequest
     *
     * @returns SyncNotifyTargetFromV1ManuallyResponse
     *
     * @param SyncNotifyTargetFromV1ManuallyRequest $request
     *
     * @return SyncNotifyTargetFromV1ManuallyResponse
     */
    public function syncNotifyTargetFromV1Manually($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->syncNotifyTargetFromV1ManuallyWithOptions($request, $headers, $runtime);
    }

    /**
     * Attaches tags to resources.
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
            'version' => '2024-03-30',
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
     * Attaches tags to resources.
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
     * Cancels the application of a Runbook alert rule template and deletes the delivered alert rules that match the template in a specified workspace.
     *
     * @param request - UnapplyAlertRuleTemplateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UnapplyAlertRuleTemplateResponse
     *
     * @param UnapplyAlertRuleTemplateRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return UnapplyAlertRuleTemplateResponse
     */
    public function unapplyAlertRuleTemplateWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->async) {
            @$query['async'] = $request->async;
        }

        if (null !== $request->bizType) {
            @$query['bizType'] = $request->bizType;
        }

        if (null !== $request->lang) {
            @$query['lang'] = $request->lang;
        }

        if (null !== $request->sourceType) {
            @$query['sourceType'] = $request->sourceType;
        }

        if (null !== $request->uuid) {
            @$query['uuid'] = $request->uuid;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $body = [];
        if (null !== $request->body) {
            @$body['body'] = $request->body;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UnapplyAlertRuleTemplate',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertRuleTemplate/unapplyAlertRuleTemplate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UnapplyAlertRuleTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Cancels the application of a Runbook alert rule template and deletes the delivered alert rules that match the template in a specified workspace.
     *
     * @param request - UnapplyAlertRuleTemplateRequest
     *
     * @returns UnapplyAlertRuleTemplateResponse
     *
     * @param UnapplyAlertRuleTemplateRequest $request
     *
     * @return UnapplyAlertRuleTemplateResponse
     */
    public function unapplyAlertRuleTemplate($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->unapplyAlertRuleTemplateWithOptions($request, $headers, $runtime);
    }

    /**
     * Removes tags.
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
            'version' => '2024-03-30',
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
     * Removes tags.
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
     * Upgrades an access component.
     *
     * @param request - UpdateAddonReleaseRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAddonReleaseResponse
     *
     * @param string                    $releaseName
     * @param string                    $policyId
     * @param UpdateAddonReleaseRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateAddonReleaseResponse
     */
    public function updateAddonReleaseWithOptions($releaseName, $policyId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->addonVersion) {
            @$body['addonVersion'] = $request->addonVersion;
        }

        if (null !== $request->dryRun) {
            @$body['dryRun'] = $request->dryRun;
        }

        if (null !== $request->entityRules) {
            @$body['entityRules'] = $request->entityRules;
        }

        if (null !== $request->values) {
            @$body['values'] = $request->values;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAddonRelease',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies/' . Url::percentEncode($policyId) . '/addon-releases/' . Url::percentEncode($releaseName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAddonReleaseResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Upgrades an access component.
     *
     * @param request - UpdateAddonReleaseRequest
     *
     * @returns UpdateAddonReleaseResponse
     *
     * @param string                    $releaseName
     * @param string                    $policyId
     * @param UpdateAddonReleaseRequest $request
     *
     * @return UpdateAddonReleaseResponse
     */
    public function updateAddonRelease($releaseName, $policyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAddonReleaseWithOptions($releaseName, $policyId, $request, $headers, $runtime);
    }

    /**
     * Applies an aggregation task group.
     *
     * @param request - UpdateAggTaskGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAggTaskGroupResponse
     *
     * @param string                    $instanceId
     * @param string                    $groupId
     * @param UpdateAggTaskGroupRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateAggTaskGroupResponse
     */
    public function updateAggTaskGroupWithOptions($instanceId, $groupId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->aggTaskGroupConfig) {
            @$body['aggTaskGroupConfig'] = $request->aggTaskGroupConfig;
        }

        if (null !== $request->aggTaskGroupConfigType) {
            @$body['aggTaskGroupConfigType'] = $request->aggTaskGroupConfigType;
        }

        if (null !== $request->aggTaskGroupName) {
            @$body['aggTaskGroupName'] = $request->aggTaskGroupName;
        }

        if (null !== $request->cronExpr) {
            @$body['cronExpr'] = $request->cronExpr;
        }

        if (null !== $request->delay) {
            @$body['delay'] = $request->delay;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->fromTime) {
            @$body['fromTime'] = $request->fromTime;
        }

        if (null !== $request->maxRetries) {
            @$body['maxRetries'] = $request->maxRetries;
        }

        if (null !== $request->maxRunTimeInSeconds) {
            @$body['maxRunTimeInSeconds'] = $request->maxRunTimeInSeconds;
        }

        if (null !== $request->precheckString) {
            @$body['precheckString'] = $request->precheckString;
        }

        if (null !== $request->scheduleMode) {
            @$body['scheduleMode'] = $request->scheduleMode;
        }

        if (null !== $request->scheduleTimeExpr) {
            @$body['scheduleTimeExpr'] = $request->scheduleTimeExpr;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        if (null !== $request->tags) {
            @$body['tags'] = $request->tags;
        }

        if (null !== $request->targetPrometheusId) {
            @$body['targetPrometheusId'] = $request->targetPrometheusId;
        }

        if (null !== $request->toTime) {
            @$body['toTime'] = $request->toTime;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAggTaskGroup',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-instances/' . Url::percentEncode($instanceId) . '/agg-task-groups/' . Url::percentEncode($groupId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAggTaskGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Applies an aggregation task group.
     *
     * @param request - UpdateAggTaskGroupRequest
     *
     * @returns UpdateAggTaskGroupResponse
     *
     * @param string                    $instanceId
     * @param string                    $groupId
     * @param UpdateAggTaskGroupRequest $request
     *
     * @return UpdateAggTaskGroupResponse
     */
    public function updateAggTaskGroup($instanceId, $groupId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAggTaskGroupWithOptions($instanceId, $groupId, $request, $headers, $runtime);
    }

    /**
     * Updates the status of an aggregation task group.
     *
     * @param request - UpdateAggTaskGroupStatusRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAggTaskGroupStatusResponse
     *
     * @param string                          $instanceId
     * @param string                          $groupId
     * @param UpdateAggTaskGroupStatusRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateAggTaskGroupStatusResponse
     */
    public function updateAggTaskGroupStatusWithOptions($instanceId, $groupId, $request, $headers, $runtime)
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
            'action' => 'UpdateAggTaskGroupStatus',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-instances/' . Url::percentEncode($instanceId) . '/agg-task-groups/' . Url::percentEncode($groupId) . '/status',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAggTaskGroupStatusResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the status of an aggregation task group.
     *
     * @param request - UpdateAggTaskGroupStatusRequest
     *
     * @returns UpdateAggTaskGroupStatusResponse
     *
     * @param string                          $instanceId
     * @param string                          $groupId
     * @param UpdateAggTaskGroupStatusRequest $request
     *
     * @return UpdateAggTaskGroupStatusResponse
     */
    public function updateAggTaskGroupStatus($instanceId, $groupId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAggTaskGroupStatusWithOptions($instanceId, $groupId, $request, $headers, $runtime);
    }

    /**
     * Updates an alert action integration.
     *
     * @param request - UpdateAlertActionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAlertActionResponse
     *
     * @param string                   $alertActionId
     * @param UpdateAlertActionRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateAlertActionResponse
     */
    public function updateAlertActionWithOptions($alertActionId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->alertActionName) {
            @$body['alertActionName'] = $request->alertActionName;
        }

        if (null !== $request->ebParam) {
            @$body['ebParam'] = $request->ebParam;
        }

        if (null !== $request->essParam) {
            @$body['essParam'] = $request->essParam;
        }

        if (null !== $request->fc3Param) {
            @$body['fc3Param'] = $request->fc3Param;
        }

        if (null !== $request->fcParam) {
            @$body['fcParam'] = $request->fcParam;
        }

        if (null !== $request->mnsParam) {
            @$body['mnsParam'] = $request->mnsParam;
        }

        if (null !== $request->pagerDutyParam) {
            @$body['pagerDutyParam'] = $request->pagerDutyParam;
        }

        if (null !== $request->slsParam) {
            @$body['slsParam'] = $request->slsParam;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        if (null !== $request->webhookParam) {
            @$body['webhookParam'] = $request->webhookParam;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAlertAction',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertAction/' . Url::percentEncode($alertActionId) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAlertActionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an alert action integration.
     *
     * @param request - UpdateAlertActionRequest
     *
     * @returns UpdateAlertActionResponse
     *
     * @param string                   $alertActionId
     * @param UpdateAlertActionRequest $request
     *
     * @return UpdateAlertActionResponse
     */
    public function updateAlertAction($alertActionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAlertActionWithOptions($alertActionId, $request, $headers, $runtime);
    }

    /**
     * Updates an integration.
     *
     * @remarks
     * Updates the integration configuration.
     *
     * @param request - UpdateAlertEventIntegrationPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAlertEventIntegrationPolicyResponse
     *
     * @param string                                   $alertEventIntegrationPolicyId
     * @param UpdateAlertEventIntegrationPolicyRequest $request
     * @param string[]                                 $headers
     * @param RuntimeOptions                           $runtime
     *
     * @return UpdateAlertEventIntegrationPolicyResponse
     */
    public function updateAlertEventIntegrationPolicyWithOptions($alertEventIntegrationPolicyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateAlertEventIntegrationPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertEventIntegrationPolicies/' . Url::percentEncode($alertEventIntegrationPolicyId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAlertEventIntegrationPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an integration.
     *
     * @remarks
     * Updates the integration configuration.
     *
     * @param request - UpdateAlertEventIntegrationPolicyRequest
     *
     * @returns UpdateAlertEventIntegrationPolicyResponse
     *
     * @param string                                   $alertEventIntegrationPolicyId
     * @param UpdateAlertEventIntegrationPolicyRequest $request
     *
     * @return UpdateAlertEventIntegrationPolicyResponse
     */
    public function updateAlertEventIntegrationPolicy($alertEventIntegrationPolicyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAlertEventIntegrationPolicyWithOptions($alertEventIntegrationPolicyId, $request, $headers, $runtime);
    }

    /**
     * Updates the integration key.
     *
     * @remarks
     * Updates the integration key.
     *
     * @param request - UpdateAlertEventIntegrationPolicyTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAlertEventIntegrationPolicyTokenResponse
     *
     * @param string                                        $alertEventIntegrationPolicyId
     * @param UpdateAlertEventIntegrationPolicyTokenRequest $request
     * @param string[]                                      $headers
     * @param RuntimeOptions                                $runtime
     *
     * @return UpdateAlertEventIntegrationPolicyTokenResponse
     */
    public function updateAlertEventIntegrationPolicyTokenWithOptions($alertEventIntegrationPolicyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateAlertEventIntegrationPolicyToken',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertEventIntegrationPolicies/' . Url::percentEncode($alertEventIntegrationPolicyId) . '/updateToken',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAlertEventIntegrationPolicyTokenResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the integration key.
     *
     * @remarks
     * Updates the integration key.
     *
     * @param request - UpdateAlertEventIntegrationPolicyTokenRequest
     *
     * @returns UpdateAlertEventIntegrationPolicyTokenResponse
     *
     * @param string                                        $alertEventIntegrationPolicyId
     * @param UpdateAlertEventIntegrationPolicyTokenRequest $request
     *
     * @return UpdateAlertEventIntegrationPolicyTokenResponse
     */
    public function updateAlertEventIntegrationPolicyToken($alertEventIntegrationPolicyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAlertEventIntegrationPolicyTokenWithOptions($alertEventIntegrationPolicyId, $request, $headers, $runtime);
    }

    /**
     * Updates a notification template.
     *
     * @param request - UpdateAlertNotifyTemplateRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAlertNotifyTemplateResponse
     *
     * @param string                           $alertNotifyTemplateId
     * @param UpdateAlertNotifyTemplateRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return UpdateAlertNotifyTemplateResponse
     */
    public function updateAlertNotifyTemplateWithOptions($alertNotifyTemplateId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->alertNotifyTemplateName) {
            @$body['alertNotifyTemplateName'] = $request->alertNotifyTemplateName;
        }

        if (null !== $request->templates) {
            @$body['templates'] = $request->templates;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAlertNotifyTemplate',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertNotifyTemplate/' . Url::percentEncode($alertNotifyTemplateId) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAlertNotifyTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a notification template.
     *
     * @param request - UpdateAlertNotifyTemplateRequest
     *
     * @returns UpdateAlertNotifyTemplateResponse
     *
     * @param string                           $alertNotifyTemplateId
     * @param UpdateAlertNotifyTemplateRequest $request
     *
     * @return UpdateAlertNotifyTemplateResponse
     */
    public function updateAlertNotifyTemplate($alertNotifyTemplateId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAlertNotifyTemplateWithOptions($alertNotifyTemplateId, $request, $headers, $runtime);
    }

    /**
     * Updates a chatbot.
     *
     * @param request - UpdateAlertRobotRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAlertRobotResponse
     *
     * @param string                  $robotId
     * @param UpdateAlertRobotRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return UpdateAlertRobotResponse
     */
    public function updateAlertRobotWithOptions($robotId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->digitalEmployeeName) {
            @$body['digitalEmployeeName'] = $request->digitalEmployeeName;
        }

        if (null !== $request->lang) {
            @$body['lang'] = $request->lang;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->robotSignKey) {
            @$body['robotSignKey'] = $request->robotSignKey;
        }

        if (null !== $request->type) {
            @$body['type'] = $request->type;
        }

        if (null !== $request->url) {
            @$body['url'] = $request->url;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAlertRobot',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/robot/' . Url::percentEncode($robotId) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAlertRobotResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a chatbot.
     *
     * @param request - UpdateAlertRobotRequest
     *
     * @returns UpdateAlertRobotResponse
     *
     * @param string                  $robotId
     * @param UpdateAlertRobotRequest $request
     *
     * @return UpdateAlertRobotResponse
     */
    public function updateAlertRobot($robotId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAlertRobotWithOptions($robotId, $request, $headers, $runtime);
    }

    /**
     * Fully updates a CloudMonitor 2.0 alert rule. When you call this operation, you must provide values for all updatable fields of the alert rule. Fields for which no values are provided are set to null.
     *
     * @param request - UpdateAlertRuleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAlertRuleResponse
     *
     * @param string                 $alertRuleId
     * @param UpdateAlertRuleRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateAlertRuleResponse
     */
    public function updateAlertRuleWithOptions($alertRuleId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->partitionKey) {
            @$query['partitionKey'] = $request->partitionKey;
        }

        $body = [];
        if (null !== $request->annotations) {
            @$body['annotations'] = $request->annotations;
        }

        if (null !== $request->condition) {
            @$body['condition'] = $request->condition;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->interval) {
            @$body['interval'] = $request->interval;
        }

        if (null !== $request->labels) {
            @$body['labels'] = $request->labels;
        }

        if (null !== $request->level) {
            @$body['level'] = $request->level;
        }

        if (null !== $request->message) {
            @$body['message'] = $request->message;
        }

        if (null !== $request->query) {
            @$body['query'] = $request->query;
        }

        if (null !== $request->send) {
            @$body['send'] = $request->send;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAlertRule',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertRules/' . Url::percentEncode($alertRuleId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAlertRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Fully updates a CloudMonitor 2.0 alert rule. When you call this operation, you must provide values for all updatable fields of the alert rule. Fields for which no values are provided are set to null.
     *
     * @param request - UpdateAlertRuleRequest
     *
     * @returns UpdateAlertRuleResponse
     *
     * @param string                 $alertRuleId
     * @param UpdateAlertRuleRequest $request
     *
     * @return UpdateAlertRuleResponse
     */
    public function updateAlertRule($alertRuleId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAlertRuleWithOptions($alertRuleId, $request, $headers, $runtime);
    }

    /**
     * Synchronizes ARMS alert rule templates of the current user to CloudMonitor 2.0 by creating new templates and updating existing ones, and returns the synchronization statistics.
     *
     * @param request - UpdateAlertRuleTemplateArmsSyncRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAlertRuleTemplateArmsSyncResponse
     *
     * @param UpdateAlertRuleTemplateArmsSyncRequest $request
     * @param string[]                               $headers
     * @param RuntimeOptions                         $runtime
     *
     * @return UpdateAlertRuleTemplateArmsSyncResponse
     */
    public function updateAlertRuleTemplateArmsSyncWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->lang) {
            @$query['lang'] = $request->lang;
        }

        if (null !== $request->syncRegionId) {
            @$query['syncRegionId'] = $request->syncRegionId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateAlertRuleTemplateArmsSync',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alertruleTemplate/arms/sync',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAlertRuleTemplateArmsSyncResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Synchronizes ARMS alert rule templates of the current user to CloudMonitor 2.0 by creating new templates and updating existing ones, and returns the synchronization statistics.
     *
     * @param request - UpdateAlertRuleTemplateArmsSyncRequest
     *
     * @returns UpdateAlertRuleTemplateArmsSyncResponse
     *
     * @param UpdateAlertRuleTemplateArmsSyncRequest $request
     *
     * @return UpdateAlertRuleTemplateArmsSyncResponse
     */
    public function updateAlertRuleTemplateArmsSync($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAlertRuleTemplateArmsSyncWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates a webhook.
     *
     * @param request - UpdateAlertWebhookRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAlertWebhookResponse
     *
     * @param string                    $webhookId
     * @param UpdateAlertWebhookRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateAlertWebhookResponse
     */
    public function updateAlertWebhookWithOptions($webhookId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->contentType) {
            @$body['contentType'] = $request->contentType;
        }

        if (null !== $request->headers) {
            @$body['headers'] = $request->headers;
        }

        if (null !== $request->lang) {
            @$body['lang'] = $request->lang;
        }

        if (null !== $request->method) {
            @$body['method'] = $request->method;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->url) {
            @$body['url'] = $request->url;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAlertWebhook',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/webhook/' . Url::percentEncode($webhookId) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateAlertWebhookResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a webhook.
     *
     * @param request - UpdateAlertWebhookRequest
     *
     * @returns UpdateAlertWebhookResponse
     *
     * @param string                    $webhookId
     * @param UpdateAlertWebhookRequest $request
     *
     * @return UpdateAlertWebhookResponse
     */
    public function updateAlertWebhook($webhookId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAlertWebhookWithOptions($webhookId, $request, $headers, $runtime);
    }

    /**
     * Updates a business trace.
     *
     * @param request - UpdateBizTraceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateBizTraceResponse
     *
     * @param string                $bizTraceId
     * @param UpdateBizTraceRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return UpdateBizTraceResponse
     */
    public function updateBizTraceWithOptions($bizTraceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->advancedConfig) {
            @$body['advancedConfig'] = $request->advancedConfig;
        }

        if (null !== $request->bizTraceName) {
            @$body['bizTraceName'] = $request->bizTraceName;
        }

        if (null !== $request->ruleConfig) {
            @$body['ruleConfig'] = $request->ruleConfig;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateBizTrace',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/bizTrace/' . Url::percentEncode($bizTraceId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateBizTraceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a business trace.
     *
     * @param request - UpdateBizTraceRequest
     *
     * @returns UpdateBizTraceResponse
     *
     * @param string                $bizTraceId
     * @param UpdateBizTraceRequest $request
     *
     * @return UpdateBizTraceResponse
     */
    public function updateBizTrace($bizTraceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateBizTraceWithOptions($bizTraceId, $request, $headers, $runtime);
    }

    /**
     * Updates a contact.
     *
     * @param request - UpdateContactRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateContactResponse
     *
     * @param string               $contactId
     * @param UpdateContactRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateContactResponse
     */
    public function updateContactWithOptions($contactId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->email) {
            @$body['email'] = $request->email;
        }

        if (null !== $request->imUserIds) {
            @$body['imUserIds'] = $request->imUserIds;
        }

        if (null !== $request->lang) {
            @$body['lang'] = $request->lang;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->phone) {
            @$body['phone'] = $request->phone;
        }

        if (null !== $request->phoneCode) {
            @$body['phoneCode'] = $request->phoneCode;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateContact',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/contact/' . Url::percentEncode($contactId) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateContactResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a contact.
     *
     * @param request - UpdateContactRequest
     *
     * @returns UpdateContactResponse
     *
     * @param string               $contactId
     * @param UpdateContactRequest $request
     *
     * @return UpdateContactResponse
     */
    public function updateContact($contactId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateContactWithOptions($contactId, $request, $headers, $runtime);
    }

    /**
     * Updates a contact group.
     *
     * @param request - UpdateContactGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateContactGroupResponse
     *
     * @param string                    $contactGroupId
     * @param UpdateContactGroupRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateContactGroupResponse
     */
    public function updateContactGroupWithOptions($contactGroupId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->contacts) {
            @$body['contacts'] = $request->contacts;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateContactGroup',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/contactGroup/' . Url::percentEncode($contactGroupId) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateContactGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a contact group.
     *
     * @param request - UpdateContactGroupRequest
     *
     * @returns UpdateContactGroupResponse
     *
     * @param string                    $contactGroupId
     * @param UpdateContactGroupRequest $request
     *
     * @return UpdateContactGroupResponse
     */
    public function updateContactGroup($contactGroupId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateContactGroupWithOptions($contactGroupId, $request, $headers, $runtime);
    }

    /**
     * Modifies the context.
     *
     * @param request - UpdateContextRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateContextResponse
     *
     * @param string               $workspace
     * @param string               $contextStoreName
     * @param string               $contextId
     * @param UpdateContextRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateContextResponse
     */
    public function updateContextWithOptions($workspace, $contextStoreName, $contextId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->content) {
            @$body['content'] = $request->content;
        }

        if (null !== $request->experience) {
            @$body['experience'] = $request->experience;
        }

        if (null !== $request->metadata) {
            @$body['metadata'] = $request->metadata;
        }

        if (null !== $request->payload) {
            @$body['payload'] = $request->payload;
        }

        if (null !== $request->triggerCondition) {
            @$body['triggerCondition'] = $request->triggerCondition;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateContext',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '/context/' . Url::percentEncode($contextId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateContextResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the context.
     *
     * @param request - UpdateContextRequest
     *
     * @returns UpdateContextResponse
     *
     * @param string               $workspace
     * @param string               $contextStoreName
     * @param string               $contextId
     * @param UpdateContextRequest $request
     *
     * @return UpdateContextResponse
     */
    public function updateContext($workspace, $contextStoreName, $contextId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateContextWithOptions($workspace, $contextStoreName, $contextId, $request, $headers, $runtime);
    }

    /**
     * Modifies the configuration of a context store.
     *
     * @remarks
     * Only Alibaba Cloud accounts that have activated Network Analysis and Monitoring can create one-time detection tasks.
     * This topic provides an example on how to create a one-time detection task. The task is named `task1`, the detection address is `http://www.aliyun.com`, the detection type is `HTTP`, and the number of detection points is `1`.
     *
     * @param request - UpdateContextStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateContextStoreResponse
     *
     * @param string                    $workspace
     * @param string                    $contextStoreName
     * @param UpdateContextStoreRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateContextStoreResponse
     */
    public function updateContextStoreWithOptions($workspace, $contextStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->contextType) {
            @$body['contextType'] = $request->contextType;
        }

        if (null !== $request->dataset) {
            @$body['dataset'] = $request->dataset;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateContextStore',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/contextstore/' . Url::percentEncode($contextStoreName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateContextStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the configuration of a context store.
     *
     * @remarks
     * Only Alibaba Cloud accounts that have activated Network Analysis and Monitoring can create one-time detection tasks.
     * This topic provides an example on how to create a one-time detection task. The task is named `task1`, the detection address is `http://www.aliyun.com`, the detection type is `HTTP`, and the number of detection points is `1`.
     *
     * @param request - UpdateContextStoreRequest
     *
     * @returns UpdateContextStoreResponse
     *
     * @param string                    $workspace
     * @param string                    $contextStoreName
     * @param UpdateContextStoreRequest $request
     *
     * @return UpdateContextStoreResponse
     */
    public function updateContextStore($workspace, $contextStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateContextStoreWithOptions($workspace, $contextStoreName, $request, $headers, $runtime);
    }

    /**
     * Updates a data pipeline.
     *
     * @remarks
     * Modifies the specified data pipeline by using a full candidate configuration.
     *
     * @param request - UpdateDataPipelineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataPipelineResponse
     *
     * @param string                    $workspace
     * @param string                    $pipelineName
     * @param UpdateDataPipelineRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateDataPipelineResponse
     */
    public function updateDataPipelineWithOptions($workspace, $pipelineName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->expectedVersion) {
            @$body['expectedVersion'] = $request->expectedVersion;
        }

        if (null !== $request->kind) {
            @$body['kind'] = $request->kind;
        }

        if (null !== $request->outputs) {
            @$body['outputs'] = $request->outputs;
        }

        if (null !== $request->processors) {
            @$body['processors'] = $request->processors;
        }

        if (null !== $request->sinks) {
            @$body['sinks'] = $request->sinks;
        }

        if (null !== $request->source) {
            @$body['source'] = $request->source;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDataPipeline',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/datapipeline/' . Url::percentEncode($pipelineName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDataPipelineResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a data pipeline.
     *
     * @remarks
     * Modifies the specified data pipeline by using a full candidate configuration.
     *
     * @param request - UpdateDataPipelineRequest
     *
     * @returns UpdateDataPipelineResponse
     *
     * @param string                    $workspace
     * @param string                    $pipelineName
     * @param UpdateDataPipelineRequest $request
     *
     * @return UpdateDataPipelineResponse
     */
    public function updateDataPipeline($workspace, $pipelineName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDataPipelineWithOptions($workspace, $pipelineName, $request, $headers, $runtime);
    }

    /**
     * Updates a dataset.
     *
     * @param request - UpdateDatasetRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDatasetResponse
     *
     * @param string               $workspace
     * @param string               $datasetName
     * @param UpdateDatasetRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateDatasetResponse
     */
    public function updateDatasetWithOptions($workspace, $datasetName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDataset',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/dataset/' . Url::percentEncode($datasetName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDatasetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a dataset.
     *
     * @param request - UpdateDatasetRequest
     *
     * @returns UpdateDatasetResponse
     *
     * @param string               $workspace
     * @param string               $datasetName
     * @param UpdateDatasetRequest $request
     *
     * @return UpdateDatasetResponse
     */
    public function updateDataset($workspace, $datasetName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDatasetWithOptions($workspace, $datasetName, $request, $headers, $runtime);
    }

    /**
     * Updates a data delivery task.
     *
     * @param request - UpdateDeliveryTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDeliveryTaskResponse
     *
     * @param string                    $taskId
     * @param UpdateDeliveryTaskRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateDeliveryTaskResponse
     */
    public function updateDeliveryTaskWithOptions($taskId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataSourceId) {
            @$body['dataSourceId'] = $request->dataSourceId;
        }

        if (null !== $request->externalLabels) {
            @$body['externalLabels'] = $request->externalLabels;
        }

        if (null !== $request->labelFilters) {
            @$body['labelFilters'] = $request->labelFilters;
        }

        if (null !== $request->labelFiltersType) {
            @$body['labelFiltersType'] = $request->labelFiltersType;
        }

        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->sinkList) {
            @$body['sinkList'] = $request->sinkList;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        if (null !== $request->taskDescription) {
            @$body['taskDescription'] = $request->taskDescription;
        }

        if (null !== $request->taskName) {
            @$body['taskName'] = $request->taskName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDeliveryTask',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/delivery-task/' . Url::percentEncode($taskId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDeliveryTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a data delivery task.
     *
     * @param request - UpdateDeliveryTaskRequest
     *
     * @returns UpdateDeliveryTaskResponse
     *
     * @param string                    $taskId
     * @param UpdateDeliveryTaskRequest $request
     *
     * @return UpdateDeliveryTaskResponse
     */
    public function updateDeliveryTask($taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDeliveryTaskWithOptions($taskId, $request, $headers, $runtime);
    }

    /**
     * Updates a digital employee.
     *
     * @remarks
     * Updates a digital employee.
     *
     * @param request - UpdateDigitalEmployeeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDigitalEmployeeResponse
     *
     * @param string                       $name
     * @param UpdateDigitalEmployeeRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateDigitalEmployeeResponse
     */
    public function updateDigitalEmployeeWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->attributes) {
            @$body['attributes'] = $request->attributes;
        }

        if (null !== $request->defaultRule) {
            @$body['defaultRule'] = $request->defaultRule;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->knowledges) {
            @$body['knowledges'] = $request->knowledges;
        }

        if (null !== $request->roleArn) {
            @$body['roleArn'] = $request->roleArn;
        }

        if (null !== $request->sandboxNetworkPolicy) {
            @$body['sandboxNetworkPolicy'] = $request->sandboxNetworkPolicy;
        }

        if (null !== $request->toolPolicy) {
            @$body['toolPolicy'] = $request->toolPolicy;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDigitalEmployee',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digital-employee/' . Url::percentEncode($name) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDigitalEmployeeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a digital employee.
     *
     * @remarks
     * Updates a digital employee.
     *
     * @param request - UpdateDigitalEmployeeRequest
     *
     * @returns UpdateDigitalEmployeeResponse
     *
     * @param string                       $name
     * @param UpdateDigitalEmployeeRequest $request
     *
     * @return UpdateDigitalEmployeeResponse
     */
    public function updateDigitalEmployee($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDigitalEmployeeWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Updates a skill.
     *
     * @remarks
     * Updates a skill.
     *
     * @param request - UpdateDigitalEmployeeSkillRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDigitalEmployeeSkillResponse
     *
     * @param string                            $name
     * @param string                            $skillName
     * @param UpdateDigitalEmployeeSkillRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return UpdateDigitalEmployeeSkillResponse
     */
    public function updateDigitalEmployeeSkillWithOptions($name, $skillName, $request, $headers, $runtime)
    {
        $request->validate();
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

        if (null !== $request->files) {
            @$body['files'] = $request->files;
        }

        if (null !== $request->remark) {
            @$body['remark'] = $request->remark;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDigitalEmployeeSkill',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/skill/' . Url::percentEncode($skillName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDigitalEmployeeSkillResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a skill.
     *
     * @remarks
     * Updates a skill.
     *
     * @param request - UpdateDigitalEmployeeSkillRequest
     *
     * @returns UpdateDigitalEmployeeSkillResponse
     *
     * @param string                            $name
     * @param string                            $skillName
     * @param UpdateDigitalEmployeeSkillRequest $request
     *
     * @return UpdateDigitalEmployeeSkillResponse
     */
    public function updateDigitalEmployeeSkill($name, $skillName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDigitalEmployeeSkillWithOptions($name, $skillName, $request, $headers, $runtime);
    }

    /**
     * Updates an incident escalation policy in a specified workspace.
     *
     * @param request - UpdateEscalationPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateEscalationPolicyResponse
     *
     * @param string                        $uuid
     * @param UpdateEscalationPolicyRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateEscalationPolicyResponse
     */
    public function updateEscalationPolicyWithOptions($uuid, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateEscalationPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/escalationPolicies/' . Url::percentEncode($uuid) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateEscalationPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an incident escalation policy in a specified workspace.
     *
     * @param request - UpdateEscalationPolicyRequest
     *
     * @returns UpdateEscalationPolicyResponse
     *
     * @param string                        $uuid
     * @param UpdateEscalationPolicyRequest $request
     *
     * @return UpdateEscalationPolicyResponse
     */
    public function updateEscalationPolicy($uuid, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateEscalationPolicyWithOptions($uuid, $request, $headers, $runtime);
    }

    /**
     * Updates the configuration of an evaluation task in a specified workspace.
     *
     * @param request - UpdateEvaluationTaskRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateEvaluationTaskResponse
     *
     * @param string                      $workspace
     * @param string                      $taskId
     * @param UpdateEvaluationTaskRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateEvaluationTaskResponse
     */
    public function updateEvaluationTaskWithOptions($workspace, $taskId, $request, $headers, $runtime)
    {
        $request->validate();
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
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateEvaluationTask',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/evaluation-task/' . Url::percentEncode($workspace) . '/' . Url::percentEncode($taskId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateEvaluationTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the configuration of an evaluation task in a specified workspace.
     *
     * @param request - UpdateEvaluationTaskRequest
     *
     * @returns UpdateEvaluationTaskResponse
     *
     * @param string                      $workspace
     * @param string                      $taskId
     * @param UpdateEvaluationTaskRequest $request
     *
     * @return UpdateEvaluationTaskResponse
     */
    public function updateEvaluationTask($workspace, $taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateEvaluationTaskWithOptions($workspace, $taskId, $request, $headers, $runtime);
    }

    /**
     * Updates the specified policy.
     *
     * @param request - UpdateIntegrationPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateIntegrationPolicyResponse
     *
     * @param string                         $integrationPolicyId
     * @param UpdateIntegrationPolicyRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateIntegrationPolicyResponse
     */
    public function updateIntegrationPolicyWithOptions($integrationPolicyId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->feePackage) {
            @$body['feePackage'] = $request->feePackage;
        }

        if (null !== $request->policyName) {
            @$body['policyName'] = $request->policyName;
        }

        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->tags) {
            @$body['tags'] = $request->tags;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateIntegrationPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/integration-policies/' . Url::percentEncode($integrationPolicyId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateIntegrationPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the specified policy.
     *
     * @param request - UpdateIntegrationPolicyRequest
     *
     * @returns UpdateIntegrationPolicyResponse
     *
     * @param string                         $integrationPolicyId
     * @param UpdateIntegrationPolicyRequest $request
     *
     * @return UpdateIntegrationPolicyResponse
     */
    public function updateIntegrationPolicy($integrationPolicyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateIntegrationPolicyWithOptions($integrationPolicyId, $request, $headers, $runtime);
    }

    /**
     * Updates a silence policy.
     *
     * @remarks
     * Updates the configuration of a specified silence policy. If maintainWindowName is empty, the original name is retained. The description, filterSetting, effective, effectTimeRange, startTime, and endTime fields are updated based on the values in the request body. If these fields are not provided, they are set to empty. Call GetMaintainWindow to obtain the current configuration before you submit modifications.
     * This operation does not modify the enabled status of the policy. To enable or pause the policy, call EnableMaintainWindow or DisableMaintainWindow. The time configuration validation is the same as that of CreateMaintainWindow. If the policy name is duplicated within the same workspace, InvalidParameterValue is returned. If the specified silence policy does not exist, ResourceNotFound is returned.
     *
     * @param request - UpdateMaintainWindowRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMaintainWindowResponse
     *
     * @param string                      $maintainWindowId
     * @param UpdateMaintainWindowRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateMaintainWindowResponse
     */
    public function updateMaintainWindowWithOptions($maintainWindowId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateMaintainWindow',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/maintainWindows/' . Url::percentEncode($maintainWindowId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateMaintainWindowResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a silence policy.
     *
     * @remarks
     * Updates the configuration of a specified silence policy. If maintainWindowName is empty, the original name is retained. The description, filterSetting, effective, effectTimeRange, startTime, and endTime fields are updated based on the values in the request body. If these fields are not provided, they are set to empty. Call GetMaintainWindow to obtain the current configuration before you submit modifications.
     * This operation does not modify the enabled status of the policy. To enable or pause the policy, call EnableMaintainWindow or DisableMaintainWindow. The time configuration validation is the same as that of CreateMaintainWindow. If the policy name is duplicated within the same workspace, InvalidParameterValue is returned. If the specified silence policy does not exist, ResourceNotFound is returned.
     *
     * @param request - UpdateMaintainWindowRequest
     *
     * @returns UpdateMaintainWindowResponse
     *
     * @param string                      $maintainWindowId
     * @param UpdateMaintainWindowRequest $request
     *
     * @return UpdateMaintainWindowResponse
     */
    public function updateMaintainWindow($maintainWindowId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMaintainWindowWithOptions($maintainWindowId, $request, $headers, $runtime);
    }

    /**
     * Modifies the native YAML, open-source version, OTLP receiving protocols, TLS credential references, or customer self-monitoring delivery configurations of a specified instance, or requests to restore the previous running configuration.
     *
     * @remarks
     * Modifies the native YAML, open-source version, OTLP receiving protocols, TLS credential references, or customer self-monitoring delivery configurations of a specified instance, or requests to restore the previous running configuration.
     *
     * @param request - UpdateManagedCollectorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateManagedCollectorResponse
     *
     * @param string                        $workspace
     * @param string                        $collectorId
     * @param UpdateManagedCollectorRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateManagedCollectorResponse
     */
    public function updateManagedCollectorWithOptions($workspace, $collectorId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->clientToken) {
            @$body['clientToken'] = $request->clientToken;
        }

        if (null !== $request->collectorVersion) {
            @$body['collectorVersion'] = $request->collectorVersion;
        }

        if (null !== $request->configYaml) {
            @$body['configYaml'] = $request->configYaml;
        }

        if (null !== $request->dryRun) {
            @$body['dryRun'] = $request->dryRun;
        }

        if (null !== $request->expectedVersion) {
            @$body['expectedVersion'] = $request->expectedVersion;
        }

        if (null !== $request->protocols) {
            @$body['protocols'] = $request->protocols;
        }

        if (null !== $request->restorePrevious) {
            @$body['restorePrevious'] = $request->restorePrevious;
        }

        if (null !== $request->telemetry) {
            @$body['telemetry'] = $request->telemetry;
        }

        if (null !== $request->tlsSecretRef) {
            @$body['tlsSecretRef'] = $request->tlsSecretRef;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateManagedCollector',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/managedcollector/' . Url::percentEncode($collectorId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateManagedCollectorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the native YAML, open-source version, OTLP receiving protocols, TLS credential references, or customer self-monitoring delivery configurations of a specified instance, or requests to restore the previous running configuration.
     *
     * @remarks
     * Modifies the native YAML, open-source version, OTLP receiving protocols, TLS credential references, or customer self-monitoring delivery configurations of a specified instance, or requests to restore the previous running configuration.
     *
     * @param request - UpdateManagedCollectorRequest
     *
     * @returns UpdateManagedCollectorResponse
     *
     * @param string                        $workspace
     * @param string                        $collectorId
     * @param UpdateManagedCollectorRequest $request
     *
     * @return UpdateManagedCollectorResponse
     */
    public function updateManagedCollector($workspace, $collectorId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateManagedCollectorWithOptions($workspace, $collectorId, $request, $headers, $runtime);
    }

    /**
     * Updates a memory.
     *
     * @param request - UpdateMemoryRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMemoryResponse
     *
     * @param string              $workspace
     * @param string              $memoryStoreName
     * @param string              $memoryId
     * @param UpdateMemoryRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return UpdateMemoryResponse
     */
    public function updateMemoryWithOptions($workspace, $memoryStoreName, $memoryId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->metadata) {
            @$body['metadata'] = $request->metadata;
        }

        if (null !== $request->text) {
            @$body['text'] = $request->text;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMemory',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/memorystore/' . Url::percentEncode($memoryStoreName) . '/memory/' . Url::percentEncode($memoryId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateMemoryResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a memory.
     *
     * @param request - UpdateMemoryRequest
     *
     * @returns UpdateMemoryResponse
     *
     * @param string              $workspace
     * @param string              $memoryStoreName
     * @param string              $memoryId
     * @param UpdateMemoryRequest $request
     *
     * @return UpdateMemoryResponse
     */
    public function updateMemory($workspace, $memoryStoreName, $memoryId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMemoryWithOptions($workspace, $memoryStoreName, $memoryId, $request, $headers, $runtime);
    }

    /**
     * Modifies a memory store.
     *
     * @param request - UpdateMemoryStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMemoryStoreResponse
     *
     * @param string                   $workspace
     * @param string                   $memoryStoreName
     * @param UpdateMemoryStoreRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateMemoryStoreResponse
     */
    public function updateMemoryStoreWithOptions($workspace, $memoryStoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->customExtractionStrategies) {
            @$body['customExtractionStrategies'] = $request->customExtractionStrategies;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->extractionStrategies) {
            @$body['extractionStrategies'] = $request->extractionStrategies;
        }

        if (null !== $request->shortTermTtl) {
            @$body['shortTermTtl'] = $request->shortTermTtl;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMemoryStore',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/memorystore/' . Url::percentEncode($memoryStoreName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateMemoryStoreResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies a memory store.
     *
     * @param request - UpdateMemoryStoreRequest
     *
     * @returns UpdateMemoryStoreResponse
     *
     * @param string                   $workspace
     * @param string                   $memoryStoreName
     * @param UpdateMemoryStoreRequest $request
     *
     * @return UpdateMemoryStoreResponse
     */
    public function updateMemoryStore($workspace, $memoryStoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMemoryStoreWithOptions($workspace, $memoryStoreName, $request, $headers, $runtime);
    }

    /**
     * Updates a mission.
     *
     * @param request - UpdateMissionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMissionResponse
     *
     * @param string               $name
     * @param UpdateMissionRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateMissionResponse
     */
    public function updateMissionWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->blueprint) {
            @$body['blueprint'] = $request->blueprint;
        }

        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->digitalEmployeeName) {
            @$body['digitalEmployeeName'] = $request->digitalEmployeeName;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->enabled) {
            @$body['enabled'] = $request->enabled;
        }

        if (null !== $request->notification) {
            @$body['notification'] = $request->notification;
        }

        if (null !== $request->notificationPolicy) {
            @$body['notificationPolicy'] = $request->notificationPolicy;
        }

        if (null !== $request->variables) {
            @$body['variables'] = $request->variables;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMission',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/mission/' . Url::percentEncode($name) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateMissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a mission.
     *
     * @param request - UpdateMissionRequest
     *
     * @returns UpdateMissionResponse
     *
     * @param string               $name
     * @param UpdateMissionRequest $request
     *
     * @return UpdateMissionResponse
     */
    public function updateMission($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMissionWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Updates a notification policy.
     *
     * @remarks
     * Updates a notification policy by using the workspace and the request body that includes the UUID and version. The version is an optimistic lock version number and must match the current record in the backend. Otherwise, an OptimisticLockFailed error is returned. After the update succeeds, the latest policy details are returned.
     *
     * @param request - UpdateNotifyPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateNotifyPolicyResponse
     *
     * @param UpdateNotifyPolicyRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateNotifyPolicyResponse
     */
    public function updateNotifyPolicyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateNotifyPolicy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/eventbase/notify-policy/update',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateNotifyPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a notification policy.
     *
     * @remarks
     * Updates a notification policy by using the workspace and the request body that includes the UUID and version. The version is an optimistic lock version number and must match the current record in the backend. Otherwise, an OptimisticLockFailed error is returned. After the update succeeds, the latest policy details are returned.
     *
     * @param request - UpdateNotifyPolicyRequest
     *
     * @returns UpdateNotifyPolicyResponse
     *
     * @param UpdateNotifyPolicyRequest $request
     *
     * @return UpdateNotifyPolicyResponse
     */
    public function updateNotifyPolicy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateNotifyPolicyWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates a notification policy.
     *
     * @param request - UpdateNotifyStrategyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateNotifyStrategyResponse
     *
     * @param string                      $notifyStrategyId
     * @param UpdateNotifyStrategyRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateNotifyStrategyResponse
     */
    public function updateNotifyStrategyWithOptions($notifyStrategyId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateNotifyStrategy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/notifyStrategies/' . Url::percentEncode($notifyStrategyId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateNotifyStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a notification policy.
     *
     * @param request - UpdateNotifyStrategyRequest
     *
     * @returns UpdateNotifyStrategyResponse
     *
     * @param string                      $notifyStrategyId
     * @param UpdateNotifyStrategyRequest $request
     *
     * @return UpdateNotifyStrategyResponse
     */
    public function updateNotifyStrategy($notifyStrategyId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateNotifyStrategyWithOptions($notifyStrategyId, $request, $headers, $runtime);
    }

    /**
     * Updates an on-call schedule.
     *
     * @remarks
     * Creates an on-call schedule.
     *
     * @param request - UpdateOncallScheduleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateOncallScheduleResponse
     *
     * @param string                      $oncallScheduleId
     * @param UpdateOncallScheduleRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateOncallScheduleResponse
     */
    public function updateOncallScheduleWithOptions($oncallScheduleId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->oncallScheduleName) {
            @$body['oncallScheduleName'] = $request->oncallScheduleName;
        }

        if (null !== $request->rotations) {
            @$body['rotations'] = $request->rotations;
        }

        if (null !== $request->shiftRobotId) {
            @$body['shiftRobotId'] = $request->shiftRobotId;
        }

        if (null !== $request->substitudes) {
            @$body['substitudes'] = $request->substitudes;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateOncallSchedule',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/oncallSchedule/' . Url::percentEncode($oncallScheduleId) . '',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateOncallScheduleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an on-call schedule.
     *
     * @remarks
     * Creates an on-call schedule.
     *
     * @param request - UpdateOncallScheduleRequest
     *
     * @returns UpdateOncallScheduleResponse
     *
     * @param string                      $oncallScheduleId
     * @param UpdateOncallScheduleRequest $request
     *
     * @return UpdateOncallScheduleResponse
     */
    public function updateOncallSchedule($oncallScheduleId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateOncallScheduleWithOptions($oncallScheduleId, $request, $headers, $runtime);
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
     * @param string                $workspace
     * @param string                $pipelineName
     * @param UpdatePipelineRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return UpdatePipelineResponse
     */
    public function updatePipelineWithOptions($workspace, $pipelineName, $request, $headers, $runtime)
    {
        $request->validate();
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
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdatePipeline',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/pipeline/' . Url::percentEncode($pipelineName) . '',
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
     * @param string                $workspace
     * @param string                $pipelineName
     * @param UpdatePipelineRequest $request
     *
     * @return UpdatePipelineResponse
     */
    public function updatePipeline($workspace, $pipelineName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updatePipelineWithOptions($workspace, $pipelineName, $request, $headers, $runtime);
    }

    /**
     * Updates a Prometheus instance.
     *
     * @remarks
     * Updates the information of a Prometheus instance.
     *
     * @param request - UpdatePrometheusInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdatePrometheusInstanceResponse
     *
     * @param string                          $prometheusInstanceId
     * @param UpdatePrometheusInstanceRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdatePrometheusInstanceResponse
     */
    public function updatePrometheusInstanceWithOptions($prometheusInstanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->archiveDuration) {
            @$body['archiveDuration'] = $request->archiveDuration;
        }

        if (null !== $request->authFreeReadPolicy) {
            @$body['authFreeReadPolicy'] = $request->authFreeReadPolicy;
        }

        if (null !== $request->authFreeWritePolicy) {
            @$body['authFreeWritePolicy'] = $request->authFreeWritePolicy;
        }

        if (null !== $request->dryrun) {
            @$body['dryrun'] = $request->dryrun;
        }

        if (null !== $request->enableAuthFreeRead) {
            @$body['enableAuthFreeRead'] = $request->enableAuthFreeRead;
        }

        if (null !== $request->enableAuthFreeWrite) {
            @$body['enableAuthFreeWrite'] = $request->enableAuthFreeWrite;
        }

        if (null !== $request->enableAuthToken) {
            @$body['enableAuthToken'] = $request->enableAuthToken;
        }

        if (null !== $request->paymentType) {
            @$body['paymentType'] = $request->paymentType;
        }

        if (null !== $request->prometheusInstanceName) {
            @$body['prometheusInstanceName'] = $request->prometheusInstanceName;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        if (null !== $request->storageDuration) {
            @$body['storageDuration'] = $request->storageDuration;
        }

        if (null !== $request->storeConfig) {
            @$body['storeConfig'] = $request->storeConfig;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdatePrometheusInstance',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-instances/' . Url::percentEncode($prometheusInstanceId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdatePrometheusInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a Prometheus instance.
     *
     * @remarks
     * Updates the information of a Prometheus instance.
     *
     * @param request - UpdatePrometheusInstanceRequest
     *
     * @returns UpdatePrometheusInstanceResponse
     *
     * @param string                          $prometheusInstanceId
     * @param UpdatePrometheusInstanceRequest $request
     *
     * @return UpdatePrometheusInstanceResponse
     */
    public function updatePrometheusInstance($prometheusInstanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updatePrometheusInstanceWithOptions($prometheusInstanceId, $request, $headers, $runtime);
    }

    /**
     * Updates the user configuration for Prometheus. Note: Modifying settingKey=financeUsageRegion switches Prometheus usage data to Log Service in the specified region, and historical usage data will no longer be available in the Prometheus console.
     *
     * @param request - UpdatePrometheusUserSettingRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdatePrometheusUserSettingResponse
     *
     * @param string                             $settingKey
     * @param UpdatePrometheusUserSettingRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return UpdatePrometheusUserSettingResponse
     */
    public function updatePrometheusUserSettingWithOptions($settingKey, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->settingValue) {
            @$query['settingValue'] = $request->settingValue;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdatePrometheusUserSetting',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-user-setting/' . Url::percentEncode($settingKey) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdatePrometheusUserSettingResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the user configuration for Prometheus. Note: Modifying settingKey=financeUsageRegion switches Prometheus usage data to Log Service in the specified region, and historical usage data will no longer be available in the Prometheus console.
     *
     * @param request - UpdatePrometheusUserSettingRequest
     *
     * @returns UpdatePrometheusUserSettingResponse
     *
     * @param string                             $settingKey
     * @param UpdatePrometheusUserSettingRequest $request
     *
     * @return UpdatePrometheusUserSettingResponse
     */
    public function updatePrometheusUserSetting($settingKey, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updatePrometheusUserSettingWithOptions($settingKey, $request, $headers, $runtime);
    }

    /**
     * Updates the information of a Prometheus view instance.
     *
     * @remarks
     * Updates the information of a Prometheus view instance.
     *
     * @param request - UpdatePrometheusViewRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdatePrometheusViewResponse
     *
     * @param string                      $prometheusViewId
     * @param UpdatePrometheusViewRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return UpdatePrometheusViewResponse
     */
    public function updatePrometheusViewWithOptions($prometheusViewId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->authFreeReadPolicy) {
            @$body['authFreeReadPolicy'] = $request->authFreeReadPolicy;
        }

        if (null !== $request->enableAuthFreeRead) {
            @$body['enableAuthFreeRead'] = $request->enableAuthFreeRead;
        }

        if (null !== $request->enableAuthToken) {
            @$body['enableAuthToken'] = $request->enableAuthToken;
        }

        if (null !== $request->prometheusInstances) {
            @$body['prometheusInstances'] = $request->prometheusInstances;
        }

        if (null !== $request->prometheusViewName) {
            @$body['prometheusViewName'] = $request->prometheusViewName;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        if (null !== $request->workspace) {
            @$body['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdatePrometheusView',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/prometheus-views/' . Url::percentEncode($prometheusViewId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdatePrometheusViewResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the information of a Prometheus view instance.
     *
     * @remarks
     * Updates the information of a Prometheus view instance.
     *
     * @param request - UpdatePrometheusViewRequest
     *
     * @returns UpdatePrometheusViewResponse
     *
     * @param string                      $prometheusViewId
     * @param UpdatePrometheusViewRequest $request
     *
     * @return UpdatePrometheusViewResponse
     */
    public function updatePrometheusView($prometheusViewId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updatePrometheusViewWithOptions($prometheusViewId, $request, $headers, $runtime);
    }

    /**
     * Updates the application observability service.
     *
     * @param request - UpdateServiceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateServiceResponse
     *
     * @param string               $workspace
     * @param string               $serviceId
     * @param UpdateServiceRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateServiceResponse
     */
    public function updateServiceWithOptions($workspace, $serviceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dryRun) {
            @$query['dryRun'] = $request->dryRun;
        }

        $body = [];
        if (null !== $request->attributes) {
            @$body['attributes'] = $request->attributes;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->serviceStatus) {
            @$body['serviceStatus'] = $request->serviceStatus;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateService',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/service/' . Url::percentEncode($serviceId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the application observability service.
     *
     * @param request - UpdateServiceRequest
     *
     * @returns UpdateServiceResponse
     *
     * @param string               $workspace
     * @param string               $serviceId
     * @param UpdateServiceRequest $request
     *
     * @return UpdateServiceResponse
     */
    public function updateService($workspace, $serviceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateServiceWithOptions($workspace, $serviceId, $request, $headers, $runtime);
    }

    /**
     * Updates a service association entry.
     *
     * @remarks
     * Updates an existing service association entry.
     *
     * @param request - UpdateServiceRecordRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateServiceRecordResponse
     *
     * @param string                     $workspace
     * @param string                     $serviceId
     * @param UpdateServiceRecordRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateServiceRecordResponse
     */
    public function updateServiceRecordWithOptions($workspace, $serviceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->recordContent) {
            @$body['recordContent'] = $request->recordContent;
        }

        if (null !== $request->recordType) {
            @$body['recordType'] = $request->recordType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateServiceRecord',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/service/' . Url::percentEncode($serviceId) . '/record',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateServiceRecordResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a service association entry.
     *
     * @remarks
     * Updates an existing service association entry.
     *
     * @param request - UpdateServiceRecordRequest
     *
     * @returns UpdateServiceRecordResponse
     *
     * @param string                     $workspace
     * @param string                     $serviceId
     * @param UpdateServiceRecordRequest $request
     *
     * @return UpdateServiceRecordResponse
     */
    public function updateServiceRecord($workspace, $serviceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateServiceRecordWithOptions($workspace, $serviceId, $request, $headers, $runtime);
    }

    /**
     * Updates the configuration of an existing site monitoring task based on the task ID.
     *
     * @param request - UpdateSiteMonitorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSiteMonitorResponse
     *
     * @param string                   $taskId
     * @param UpdateSiteMonitorRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateSiteMonitorResponse
     */
    public function updateSiteMonitorWithOptions($taskId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->address) {
            @$body['address'] = $request->address;
        }

        if (null !== $request->customSchedule) {
            @$body['customSchedule'] = $request->customSchedule;
        }

        if (null !== $request->interval) {
            @$body['interval'] = $request->interval;
        }

        if (null !== $request->intervalUnit) {
            @$body['intervalUnit'] = $request->intervalUnit;
        }

        if (null !== $request->ispCities) {
            @$body['ispCities'] = $request->ispCities;
        }

        if (null !== $request->option) {
            @$body['option'] = $request->option;
        }

        if (null !== $request->taskName) {
            @$body['taskName'] = $request->taskName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateSiteMonitor',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/sitemonitor/' . Url::percentEncode($taskId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateSiteMonitorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the configuration of an existing site monitoring task based on the task ID.
     *
     * @param request - UpdateSiteMonitorRequest
     *
     * @returns UpdateSiteMonitorResponse
     *
     * @param string                   $taskId
     * @param UpdateSiteMonitorRequest $request
     *
     * @return UpdateSiteMonitorResponse
     */
    public function updateSiteMonitor($taskId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateSiteMonitorWithOptions($taskId, $request, $headers, $runtime);
    }

    /**
     * Updates a subscription.
     *
     * @param request - UpdateSubscriptionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSubscriptionResponse
     *
     * @param string                    $subscriptionId
     * @param UpdateSubscriptionRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateSubscriptionResponse
     */
    public function updateSubscriptionWithOptions($subscriptionId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateSubscription',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/subscriptions/' . Url::percentEncode($subscriptionId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateSubscriptionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a subscription.
     *
     * @param request - UpdateSubscriptionRequest
     *
     * @returns UpdateSubscriptionResponse
     *
     * @param string                    $subscriptionId
     * @param UpdateSubscriptionRequest $request
     *
     * @return UpdateSubscriptionResponse
     */
    public function updateSubscription($subscriptionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateSubscriptionWithOptions($subscriptionId, $request, $headers, $runtime);
    }

    /**
     * Updates the subscription and notification policy in a specified workspace and returns the updated policy.
     *
     * @param request - UpdateSubscriptionAndNotifyStrategyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSubscriptionAndNotifyStrategyResponse
     *
     * @param UpdateSubscriptionAndNotifyStrategyRequest $request
     * @param string[]                                   $headers
     * @param RuntimeOptions                             $runtime
     *
     * @return UpdateSubscriptionAndNotifyStrategyResponse
     */
    public function updateSubscriptionAndNotifyStrategyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateSubscriptionAndNotifyStrategy',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/api/eventbase/strategy/subscription-and-notify/update',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateSubscriptionAndNotifyStrategyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the subscription and notification policy in a specified workspace and returns the updated policy.
     *
     * @param request - UpdateSubscriptionAndNotifyStrategyRequest
     *
     * @returns UpdateSubscriptionAndNotifyStrategyResponse
     *
     * @param UpdateSubscriptionAndNotifyStrategyRequest $request
     *
     * @return UpdateSubscriptionAndNotifyStrategyResponse
     */
    public function updateSubscriptionAndNotifyStrategy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateSubscriptionAndNotifyStrategyWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates a session.
     *
     * @remarks
     * Updates a session.
     *
     * @param request - UpdateThreadRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateThreadResponse
     *
     * @param string              $name
     * @param string              $threadId
     * @param UpdateThreadRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return UpdateThreadResponse
     */
    public function updateThreadWithOptions($name, $threadId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->attributes) {
            @$body['attributes'] = $request->attributes;
        }

        if (null !== $request->status) {
            @$body['status'] = $request->status;
        }

        if (null !== $request->title) {
            @$body['title'] = $request->title;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateThread',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/digitalEmployee/' . Url::percentEncode($name) . '/thread/' . Url::percentEncode($threadId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateThreadResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a session.
     *
     * @remarks
     * Updates a session.
     *
     * @param request - UpdateThreadRequest
     *
     * @returns UpdateThreadResponse
     *
     * @param string              $name
     * @param string              $threadId
     * @param UpdateThreadRequest $request
     *
     * @return UpdateThreadResponse
     */
    public function updateThread($name, $threadId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateThreadWithOptions($name, $threadId, $request, $headers, $runtime);
    }

    /**
     * Updates an event processing flow.
     *
     * @param request - UpdateTransformerRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateTransformerResponse
     *
     * @param string                   $transformerId
     * @param UpdateTransformerRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateTransformerResponse
     */
    public function updateTransformerWithOptions($transformerId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateTransformer',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/transformers/' . Url::percentEncode($transformerId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateTransformerResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an event processing flow.
     *
     * @param request - UpdateTransformerRequest
     *
     * @returns UpdateTransformerResponse
     *
     * @param string                   $transformerId
     * @param UpdateTransformerRequest $request
     *
     * @return UpdateTransformerResponse
     */
    public function updateTransformer($transformerId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateTransformerWithOptions($transformerId, $request, $headers, $runtime);
    }

    /**
     * Modifies the execution order of an event processing flow.
     *
     * @param request - UpdateTransformerSortIdRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateTransformerSortIdResponse
     *
     * @param string                         $transformerId
     * @param UpdateTransformerSortIdRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateTransformerSortIdResponse
     */
    public function updateTransformerSortIdWithOptions($transformerId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->sortId) {
            @$query['sortId'] = $request->sortId;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpdateTransformerSortId',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/transformers/' . Url::percentEncode($transformerId) . '/updateSortId',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateTransformerSortIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the execution order of an event processing flow.
     *
     * @param request - UpdateTransformerSortIdRequest
     *
     * @returns UpdateTransformerSortIdResponse
     *
     * @param string                         $transformerId
     * @param UpdateTransformerSortIdRequest $request
     *
     * @return UpdateTransformerSortIdResponse
     */
    public function updateTransformerSortId($transformerId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateTransformerSortIdWithOptions($transformerId, $request, $headers, $runtime);
    }

    /**
     * Updates the configuration of a Umodel.
     *
     * @remarks
     * Updates the configuration of a Umodel.
     *
     * @param request - UpdateUmodelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateUmodelResponse
     *
     * @param string              $workspace
     * @param UpdateUmodelRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return UpdateUmodelResponse
     */
    public function updateUmodelWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateUmodel',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/umodel',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateUmodelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the configuration of a Umodel.
     *
     * @remarks
     * Updates the configuration of a Umodel.
     *
     * @param request - UpdateUmodelRequest
     *
     * @returns UpdateUmodelResponse
     *
     * @param string              $workspace
     * @param UpdateUmodelRequest $request
     *
     * @return UpdateUmodelResponse
     */
    public function updateUmodel($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateUmodelWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Updates the referenced public Umodel schema.
     *
     * @param request - UpsertUmodelCommonSchemaRefRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpsertUmodelCommonSchemaRefResponse
     *
     * @param string                             $workspace
     * @param UpsertUmodelCommonSchemaRefRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return UpsertUmodelCommonSchemaRefResponse
     */
    public function upsertUmodelCommonSchemaRefWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dryRun) {
            @$query['dryRun'] = $request->dryRun;
        }

        if (null !== $request->group) {
            @$query['group'] = $request->group;
        }

        if (null !== $request->version) {
            @$query['version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'UpsertUmodelCommonSchemaRef',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/umodel/common-schema-ref',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpsertUmodelCommonSchemaRefResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the referenced public Umodel schema.
     *
     * @param request - UpsertUmodelCommonSchemaRefRequest
     *
     * @returns UpsertUmodelCommonSchemaRefResponse
     *
     * @param string                             $workspace
     * @param UpsertUmodelCommonSchemaRefRequest $request
     *
     * @return UpsertUmodelCommonSchemaRefResponse
     */
    public function upsertUmodelCommonSchemaRef($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->upsertUmodelCommonSchemaRefWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Writes Umodel elements.
     *
     * @param request - UpsertUmodelDataRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpsertUmodelDataResponse
     *
     * @param string                  $workspace
     * @param UpsertUmodelDataRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return UpsertUmodelDataResponse
     */
    public function upsertUmodelDataWithOptions($workspace, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dryRun) {
            @$query['dryRun'] = $request->dryRun;
        }

        if (null !== $request->method) {
            @$query['method'] = $request->method;
        }

        $body = [];
        if (null !== $request->elements) {
            @$body['elements'] = $request->elements;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpsertUmodelData',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/workspace/' . Url::percentEncode($workspace) . '/umodel/data',
            'method' => 'PATCH',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpsertUmodelDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Writes Umodel elements.
     *
     * @param request - UpsertUmodelDataRequest
     *
     * @returns UpsertUmodelDataResponse
     *
     * @param string                  $workspace
     * @param UpsertUmodelDataRequest $request
     *
     * @return UpsertUmodelDataResponse
     */
    public function upsertUmodelData($workspace, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->upsertUmodelDataWithOptions($workspace, $request, $headers, $runtime);
    }

    /**
     * Verifies the text message verification code of the operator in the CloudMonitor Event Center and returns the operator name and operation token upon successful verification.
     *
     * @param request - VerifyItsmOperatorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns VerifyItsmOperatorResponse
     *
     * @param VerifyItsmOperatorRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return VerifyItsmOperatorResponse
     */
    public function verifyItsmOperatorWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactId) {
            @$query['contactId'] = $request->contactId;
        }

        if (null !== $request->phone) {
            @$query['phone'] = $request->phone;
        }

        if (null !== $request->phoneCode) {
            @$query['phoneCode'] = $request->phoneCode;
        }

        if (null !== $request->session) {
            @$query['session'] = $request->session;
        }

        if (null !== $request->workspace) {
            @$query['workspace'] = $request->workspace;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'VerifyItsmOperator',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/auth/verify',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return VerifyItsmOperatorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Verifies the text message verification code of the operator in the CloudMonitor Event Center and returns the operator name and operation token upon successful verification.
     *
     * @param request - VerifyItsmOperatorRequest
     *
     * @returns VerifyItsmOperatorResponse
     *
     * @param VerifyItsmOperatorRequest $request
     *
     * @return VerifyItsmOperatorResponse
     */
    public function verifyItsmOperator($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->verifyItsmOperatorWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the on-call calendar of a specified on-call schedule within a given date range, and returns the contacts and start and end times of each on-call period grouped by shift name.
     *
     * @remarks
     * Retrieves the on-call calendar. Returns the on-call arrangements for a specified on-call schedule within the queried date range. The response is grouped by shift name, where each key is a shift name and the value is a list of on-call periods for that shift. Each period includes the on-call contact and the start and end times.
     *
     * @param request - ViewOncallScheduleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ViewOncallScheduleResponse
     *
     * @param string                    $oncallScheduleId
     * @param ViewOncallScheduleRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ViewOncallScheduleResponse
     */
    public function viewOncallScheduleWithOptions($oncallScheduleId, $request, $headers, $runtime)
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
            'action' => 'ViewOncallSchedule',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/oncallSchedule/' . Url::percentEncode($oncallScheduleId) . '/calendar',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ViewOncallScheduleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the on-call calendar of a specified on-call schedule within a given date range, and returns the contacts and start and end times of each on-call period grouped by shift name.
     *
     * @remarks
     * Retrieves the on-call calendar. Returns the on-call arrangements for a specified on-call schedule within the queried date range. The response is grouped by shift name, where each key is a shift name and the value is a list of on-call periods for that shift. Each period includes the on-call contact and the start and end times.
     *
     * @param request - ViewOncallScheduleRequest
     *
     * @returns ViewOncallScheduleResponse
     *
     * @param string                    $oncallScheduleId
     * @param ViewOncallScheduleRequest $request
     *
     * @return ViewOncallScheduleResponse
     */
    public function viewOncallSchedule($oncallScheduleId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->viewOncallScheduleWithOptions($oncallScheduleId, $request, $headers, $runtime);
    }

    /**
     * Writes materials to an entity profile.
     *
     * @remarks
     * Writes inspection raw text or architecture documents to an entity profile. For architecture documents, fact extraction is completed before this call returns, and summary refresh starts immediately.
     *
     * @param request - WriteEntityPortraitRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns WriteEntityPortraitResponse
     *
     * @param string                     $workspace
     * @param string                     $entityType
     * @param string                     $entityId
     * @param WriteEntityPortraitRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return WriteEntityPortraitResponse
     */
    public function writeEntityPortraitWithOptions($workspace, $entityType, $entityId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->content) {
            @$body['content'] = $request->content;
        }

        if (null !== $request->dimension) {
            @$body['dimension'] = $request->dimension;
        }

        if (null !== $request->docSlug) {
            @$body['docSlug'] = $request->docSlug;
        }

        if (null !== $request->kind) {
            @$body['kind'] = $request->kind;
        }

        if (null !== $request->occurredAt) {
            @$body['occurredAt'] = $request->occurredAt;
        }

        if (null !== $request->source) {
            @$body['source'] = $request->source;
        }

        if (null !== $request->syncIngest) {
            @$body['syncIngest'] = $request->syncIngest;
        }

        if (null !== $request->title) {
            @$body['title'] = $request->title;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'WriteEntityPortrait',
            'version' => '2024-03-30',
            'protocol' => 'HTTPS',
            'pathname' => '/v1/workspaces/' . Url::percentEncode($workspace) . '/entities/' . Url::percentEncode($entityType) . '/' . Url::percentEncode($entityId) . '/portrait',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return WriteEntityPortraitResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Writes materials to an entity profile.
     *
     * @remarks
     * Writes inspection raw text or architecture documents to an entity profile. For architecture documents, fact extraction is completed before this call returns, and summary refresh starts immediately.
     *
     * @param request - WriteEntityPortraitRequest
     *
     * @returns WriteEntityPortraitResponse
     *
     * @param string                     $workspace
     * @param string                     $entityType
     * @param string                     $entityId
     * @param WriteEntityPortraitRequest $request
     *
     * @return WriteEntityPortraitResponse
     */
    public function writeEntityPortrait($workspace, $entityType, $entityId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->writeEntityPortraitWithOptions($workspace, $entityType, $entityId, $request, $headers, $runtime);
    }
}
