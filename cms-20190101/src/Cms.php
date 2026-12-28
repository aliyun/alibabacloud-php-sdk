<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20190101;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Cms\V20190101\Models\ActiveContactChannelRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\ActiveContactChannelResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\AddTagsRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\AddTagsResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\ApplyMetricRuleTemplateRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\ApplyMetricRuleTemplateResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\BatchCreateInstantSiteMonitorRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\BatchCreateInstantSiteMonitorResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\BatchExportRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\BatchExportResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\BatchExportShrinkRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateDynamicTagGroupRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateDynamicTagGroupResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateGroupMetricRulesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateGroupMetricRulesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateGroupMonitoringAgentProcessRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateGroupMonitoringAgentProcessResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateHostAvailabilityRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateHostAvailabilityResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateHybridMonitorNamespaceRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateHybridMonitorNamespaceResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateHybridMonitorSLSGroupRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateHybridMonitorSLSGroupResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateHybridMonitorTaskRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateHybridMonitorTaskResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateInstantSiteMonitorRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateInstantSiteMonitorResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMetricRuleBlackListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMetricRuleBlackListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMetricRuleResourcesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMetricRuleResourcesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMetricRuleTemplateRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMetricRuleTemplateResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMonitorAgentProcessRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMonitorAgentProcessResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMonitorGroupByResourceGroupIdRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMonitorGroupByResourceGroupIdResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMonitorGroupInstancesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMonitorGroupInstancesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMonitorGroupNotifyPolicyRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMonitorGroupNotifyPolicyResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMonitorGroupRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMonitorGroupResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMonitoringAgentProcessRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateMonitoringAgentProcessResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateSiteMonitorRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateSiteMonitorResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateUserCloudAccessRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CreateUserCloudAccessResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CursorRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\CursorResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\CursorShrinkRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteAlertStrategyRelationRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteAlertStrategyRelationResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteContactGroupRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteContactGroupResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteContactRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteContactResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteCustomMetricRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteCustomMetricResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteDynamicTagGroupRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteDynamicTagGroupResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteEventRulesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteEventRulesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteEventRuleTargetsRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteEventRuleTargetsResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteExporterOutputRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteExporterOutputResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteExporterRuleRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteExporterRuleResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteGroupMonitoringAgentProcessRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteGroupMonitoringAgentProcessResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteHostAvailabilityRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteHostAvailabilityResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteHybridMonitorNamespaceRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteHybridMonitorNamespaceResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteHybridMonitorSLSGroupRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteHybridMonitorSLSGroupResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteHybridMonitorTaskRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteHybridMonitorTaskResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteLogMonitorRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteLogMonitorResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMetricRuleBlackListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMetricRuleBlackListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMetricRuleResourcesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMetricRuleResourcesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMetricRulesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMetricRulesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMetricRuleTargetsRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMetricRuleTargetsResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMetricRuleTemplateRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMetricRuleTemplateResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMonitorGroupDynamicRuleRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMonitorGroupDynamicRuleResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMonitorGroupInstancesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMonitorGroupInstancesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMonitorGroupNotifyPolicyRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMonitorGroupNotifyPolicyResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMonitorGroupRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMonitorGroupResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMonitoringAgentProcessRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteMonitoringAgentProcessResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteResourceReportTaskRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteResourceReportTaskResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteSiteMonitorsRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteSiteMonitorsResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteUserCloudAccessRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DeleteUserCloudAccessResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeActiveMetricRuleListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeActiveMetricRuleListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeAlertHistoryListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeAlertHistoryListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeAlertingMetricRuleResourcesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeAlertingMetricRuleResourcesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeAlertLogCountRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeAlertLogCountResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeAlertLogHistogramRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeAlertLogHistogramResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeAlertLogListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeAlertLogListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeAlertStrategyRelationAttributeRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeAlertStrategyRelationAttributeResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeContactGroupListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeContactGroupListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeContactListByContactGroupRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeContactListByContactGroupResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeContactListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeContactListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeCustomEventAttributeRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeCustomEventAttributeResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeCustomEventCountRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeCustomEventCountResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeCustomEventHistogramRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeCustomEventHistogramResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeCustomMetricListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeCustomMetricListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeDynamicTagRuleListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeDynamicTagRuleListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeEventRuleAttributeRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeEventRuleAttributeResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeEventRuleListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeEventRuleListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeEventRuleTargetListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeEventRuleTargetListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeExporterOutputListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeExporterOutputListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeExporterRuleListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeExporterRuleListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeGroupMonitoringAgentProcessRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeGroupMonitoringAgentProcessResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeHostAvailabilityListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeHostAvailabilityListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeHybridMonitorDataListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeHybridMonitorDataListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeHybridMonitorNamespaceListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeHybridMonitorNamespaceListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeHybridMonitorSLSGroupRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeHybridMonitorSLSGroupResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeHybridMonitorTaskListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeHybridMonitorTaskListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeIntelligentGuardTaskInstanceRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeIntelligentGuardTaskInstanceResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeLogMonitorAttributeRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeLogMonitorAttributeResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeLogMonitorListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeLogMonitorListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricDataRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricDataResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricLastRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricLastResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricMetaListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricMetaListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricRuleBlackListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricRuleBlackListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricRuleCountRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricRuleCountResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricRuleListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricRuleListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricRuleTargetsRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricRuleTargetsResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricRuleTemplateAttributeRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricRuleTemplateAttributeResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricRuleTemplateListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricRuleTemplateListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricTopRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricTopResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricUnitListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMetricUnitListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitorGroupCategoriesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitorGroupCategoriesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitorGroupDynamicRulesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitorGroupDynamicRulesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitorGroupInstanceAttributeRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitorGroupInstanceAttributeResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitorGroupInstancesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitorGroupInstancesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitorGroupNotifyPolicyListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitorGroupNotifyPolicyListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitorGroupsRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitorGroupsResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitoringAgentAccessKeyRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitoringAgentAccessKeyResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitoringAgentConfigRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitoringAgentConfigResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitoringAgentHostsRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitoringAgentHostsResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitoringAgentProcessesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitoringAgentProcessesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitoringAgentStatusesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitoringAgentStatusesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitoringConfigRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitoringConfigResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitorResourceQuotaAttributeRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeMonitorResourceQuotaAttributeResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeNotificationStrategyListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeNotificationStrategyListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeProductResourceTagKeyListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeProductResourceTagKeyListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeProductsOfActiveMetricRuleRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeProductsOfActiveMetricRuleResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeProjectMetaRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeProjectMetaResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSiteMonitorAttributeRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSiteMonitorAttributeResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSiteMonitorDataRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSiteMonitorDataResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSiteMonitorExecutionPackageRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSiteMonitorExecutionPackageResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSiteMonitorISPCityListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSiteMonitorISPCityListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSiteMonitorListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSiteMonitorListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSiteMonitorLogRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSiteMonitorLogResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSiteMonitorQuotaRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSiteMonitorQuotaResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSiteMonitorStatisticsRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSiteMonitorStatisticsResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSyntheticProbeListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSyntheticProbeListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSystemEventAttributeRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSystemEventAttributeResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSystemEventCountRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSystemEventCountResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSystemEventHistogramRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSystemEventHistogramResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSystemEventMetaListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeSystemEventMetaListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeTagKeyListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeTagKeyListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeTagValueListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeTagValueListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeUnhealthyHostAvailabilityRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DescribeUnhealthyHostAvailabilityResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DisableActiveMetricRuleRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DisableActiveMetricRuleResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DisableEventRulesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DisableEventRulesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DisableHostAvailabilityRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DisableHostAvailabilityResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DisableMetricRulesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DisableMetricRulesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\DisableSiteMonitorsRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\DisableSiteMonitorsResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\EnableActiveMetricRuleRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\EnableActiveMetricRuleResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\EnableEventRulesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\EnableEventRulesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\EnableHostAvailabilityRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\EnableHostAvailabilityResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\EnableMetricRuleBlackListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\EnableMetricRuleBlackListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\EnableMetricRulesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\EnableMetricRulesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\EnableSiteMonitorsRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\EnableSiteMonitorsResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\GetSyntheticFileUploadURLRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\GetSyntheticFileUploadURLResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\InstallMonitoringAgentRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\InstallMonitoringAgentResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyGroupMonitoringAgentProcessRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyGroupMonitoringAgentProcessResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyHostAvailabilityRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyHostAvailabilityResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyHostInfoRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyHostInfoResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyHybridMonitorNamespaceRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyHybridMonitorNamespaceResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyHybridMonitorSLSGroupRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyHybridMonitorSLSGroupResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyHybridMonitorTaskRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyHybridMonitorTaskResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyMetricRuleBlackListRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyMetricRuleBlackListResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyMetricRuleTemplateRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyMetricRuleTemplateResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyMonitorGroupInstancesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyMonitorGroupInstancesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyMonitorGroupRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifyMonitorGroupResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifySiteMonitorRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\ModifySiteMonitorResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\OpenCmsServiceRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\OpenCmsServiceResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutAlertStrategyRelationRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutAlertStrategyRelationResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutContactGroupRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutContactGroupResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutContactRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutContactResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutCustomEventRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutCustomEventResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutCustomEventRuleRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutCustomEventRuleResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutCustomMetricRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutCustomMetricResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutCustomMetricRuleRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutCustomMetricRuleResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutEventRuleRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutEventRuleResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutEventRuleTargetsRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutEventRuleTargetsResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutExporterOutputRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutExporterOutputResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutExporterRuleRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutExporterRuleResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutGroupMetricRuleRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutGroupMetricRuleResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutHybridMonitorMetricDataRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutHybridMonitorMetricDataResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutLogMonitorRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutLogMonitorResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutMetricRuleTargetsRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutMetricRuleTargetsResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutMonitorGroupDynamicRuleRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutMonitorGroupDynamicRuleResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutMonitoringConfigRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutMonitoringConfigResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutResourceMetricRuleRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutResourceMetricRuleResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutResourceMetricRuleShrinkRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutResourceMetricRulesRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\PutResourceMetricRulesResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\RemoveTagsRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\RemoveTagsResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\ReportSyntheticFileUploadedRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\ReportSyntheticFileUploadedResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\SendDryRunSystemEventRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\SendDryRunSystemEventResponse;
use AlibabaCloud\SDK\Cms\V20190101\Models\UninstallMonitoringAgentRequest;
use AlibabaCloud\SDK\Cms\V20190101\Models\UninstallMonitoringAgentResponse;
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
     * Activates the corresponding alert notification method by using the site identifier and verification code.
     *
     * @param request - ActiveContactChannelRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ActiveContactChannelResponse
     *
     * @param ActiveContactChannelRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return ActiveContactChannelResponse
     */
    public function activeContactChannelWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->activeCode) {
            @$query['ActiveCode'] = $request->activeCode;
        }

        if (null !== $request->channel) {
            @$query['Channel'] = $request->channel;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ActiveContactChannel',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ActiveContactChannelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Activates the corresponding alert notification method by using the site identifier and verification code.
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

        return $this->activeContactChannelWithOptions($request, $runtime);
    }

    /**
     * Attaches tags to a specified application group.
     *
     * @remarks
     * This topic provides an example to attach a tag to the application group `7301****`. The tag key is `key1` and the tag value is `value1`.
     *
     * @param request - AddTagsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddTagsResponse
     *
     * @param AddTagsRequest $request
     * @param RuntimeOptions $runtime
     *
     * @return AddTagsResponse
     */
    public function addTagsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupIds) {
            @$query['GroupIds'] = $request->groupIds;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'AddTags',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return AddTagsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Attaches tags to a specified application group.
     *
     * @remarks
     * This topic provides an example to attach a tag to the application group `7301****`. The tag key is `key1` and the tag value is `value1`.
     *
     * @param request - AddTagsRequest
     *
     * @returns AddTagsResponse
     *
     * @param AddTagsRequest $request
     *
     * @return AddTagsResponse
     */
    public function addTags($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->addTagsWithOptions($request, $runtime);
    }

    /**
     * Applies an alert template to an application group to generate alert rules.
     *
     * @remarks
     * This topic provides an example of applying the alert template `700****` to the application group `123456`. The ID of the generated alert rule is `applyTemplate8ab74c6b-9f27-47ab-8841-de01dc08****`, and the name is `test123`.
     *
     * @param request - ApplyMetricRuleTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApplyMetricRuleTemplateResponse
     *
     * @param ApplyMetricRuleTemplateRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ApplyMetricRuleTemplateResponse
     */
    public function applyMetricRuleTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->appendMode) {
            @$query['AppendMode'] = $request->appendMode;
        }

        if (null !== $request->applyMode) {
            @$query['ApplyMode'] = $request->applyMode;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->enableEndTime) {
            @$query['EnableEndTime'] = $request->enableEndTime;
        }

        if (null !== $request->enableStartTime) {
            @$query['EnableStartTime'] = $request->enableStartTime;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->notifyLevel) {
            @$query['NotifyLevel'] = $request->notifyLevel;
        }

        if (null !== $request->silenceTime) {
            @$query['SilenceTime'] = $request->silenceTime;
        }

        if (null !== $request->templateIds) {
            @$query['TemplateIds'] = $request->templateIds;
        }

        if (null !== $request->webhook) {
            @$query['Webhook'] = $request->webhook;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ApplyMetricRuleTemplate',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ApplyMetricRuleTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Applies an alert template to an application group to generate alert rules.
     *
     * @remarks
     * This topic provides an example of applying the alert template `700****` to the application group `123456`. The ID of the generated alert rule is `applyTemplate8ab74c6b-9f27-47ab-8841-de01dc08****`, and the name is `test123`.
     *
     * @param request - ApplyMetricRuleTemplateRequest
     *
     * @returns ApplyMetricRuleTemplateResponse
     *
     * @param ApplyMetricRuleTemplateRequest $request
     *
     * @return ApplyMetricRuleTemplateResponse
     */
    public function applyMetricRuleTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->applyMetricRuleTemplateWithOptions($request, $runtime);
    }

    /**
     * Creates multiple site monitoring tasks in a batch.
     *
     * @remarks
     * This topic provides an example of creating a site monitoring task named `HangZhou_ECS1`. The monitored address of the task is `https://www.aliyun.com`, and the monitoring type is `HTTP`. The response shows that the site monitoring task is created. The name of the task is `HangZhou_ECS1`, and the ID is `679fbe4f-b80b-4706-91b2-5427b43e****`.
     *
     * @param request - BatchCreateInstantSiteMonitorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchCreateInstantSiteMonitorResponse
     *
     * @param BatchCreateInstantSiteMonitorRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return BatchCreateInstantSiteMonitorResponse
     */
    public function batchCreateInstantSiteMonitorWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->taskList) {
            @$query['TaskList'] = $request->taskList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'BatchCreateInstantSiteMonitor',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchCreateInstantSiteMonitorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates multiple site monitoring tasks in a batch.
     *
     * @remarks
     * This topic provides an example of creating a site monitoring task named `HangZhou_ECS1`. The monitored address of the task is `https://www.aliyun.com`, and the monitoring type is `HTTP`. The response shows that the site monitoring task is created. The name of the task is `HangZhou_ECS1`, and the ID is `679fbe4f-b80b-4706-91b2-5427b43e****`.
     *
     * @param request - BatchCreateInstantSiteMonitorRequest
     *
     * @returns BatchCreateInstantSiteMonitorResponse
     *
     * @param BatchCreateInstantSiteMonitorRequest $request
     *
     * @return BatchCreateInstantSiteMonitorResponse
     */
    public function batchCreateInstantSiteMonitor($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchCreateInstantSiteMonitorWithOptions($request, $runtime);
    }

    /**
     * Exports the monitoring data defined in the Cursor operation.
     *
     * @remarks
     * ### Before you begin
     * Make sure that you have called the [Cursor](https://help.aliyun.com/document_detail/2330730.html) operation to obtain the initial `Cursor`.
     * ### Usage notes
     * This topic provides an example on how to export the monitoring data of the `cpu_idle` metric for the `acs_ecs_dashboard` Alibaba Cloud service by using an initial `Cursor`. A maximum of 1,000 data records are returned each time.
     *
     * @param tmpReq - BatchExportRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns BatchExportResponse
     *
     * @param BatchExportRequest $tmpReq
     * @param RuntimeOptions     $runtime
     *
     * @return BatchExportResponse
     */
    public function batchExportWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new BatchExportShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->measurements) {
            $request->measurementsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->measurements, 'Measurements', 'json');
        }

        $body = [];
        if (null !== $request->cursor) {
            @$body['Cursor'] = $request->cursor;
        }

        if (null !== $request->length) {
            @$body['Length'] = $request->length;
        }

        if (null !== $request->measurementsShrink) {
            @$body['Measurements'] = $request->measurementsShrink;
        }

        if (null !== $request->metric) {
            @$body['Metric'] = $request->metric;
        }

        if (null !== $request->namespace) {
            @$body['Namespace'] = $request->namespace;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'BatchExport',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return BatchExportResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Exports the monitoring data defined in the Cursor operation.
     *
     * @remarks
     * ### Before you begin
     * Make sure that you have called the [Cursor](https://help.aliyun.com/document_detail/2330730.html) operation to obtain the initial `Cursor`.
     * ### Usage notes
     * This topic provides an example on how to export the monitoring data of the `cpu_idle` metric for the `acs_ecs_dashboard` Alibaba Cloud service by using an initial `Cursor`. A maximum of 1,000 data records are returned each time.
     *
     * @param request - BatchExportRequest
     *
     * @returns BatchExportResponse
     *
     * @param BatchExportRequest $request
     *
     * @return BatchExportResponse
     */
    public function batchExport($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->batchExportWithOptions($request, $runtime);
    }

    /**
     * Invokes the CreateDynamicTagGroup operation to automatically create an application group based on tags.
     *
     * @remarks
     * This operation supports the following Alibaba Cloud services: Elastic Computing Service (ECS) servers, ApsaraDB RDS databases, and Server Load Balancer (SLB).
     * This topic provides an example of automatically creating an application group for resources that are attached with the `ecs_instance` tag key. The alert contact group of the application group is `ECS_Group`.
     *
     * @param request - CreateDynamicTagGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDynamicTagGroupResponse
     *
     * @param CreateDynamicTagGroupRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return CreateDynamicTagGroupResponse
     */
    public function createDynamicTagGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->contactGroupList) {
            @$query['ContactGroupList'] = $request->contactGroupList;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->enableInstallAgent) {
            @$query['EnableInstallAgent'] = $request->enableInstallAgent;
        }

        if (null !== $request->enableSubscribeEvent) {
            @$query['EnableSubscribeEvent'] = $request->enableSubscribeEvent;
        }

        if (null !== $request->matchExpress) {
            @$query['MatchExpress'] = $request->matchExpress;
        }

        if (null !== $request->matchExpressFilterRelation) {
            @$query['MatchExpressFilterRelation'] = $request->matchExpressFilterRelation;
        }

        if (null !== $request->tagKey) {
            @$query['TagKey'] = $request->tagKey;
        }

        if (null !== $request->tagRegionId) {
            @$query['TagRegionId'] = $request->tagRegionId;
        }

        if (null !== $request->templateIdList) {
            @$query['TemplateIdList'] = $request->templateIdList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateDynamicTagGroup',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateDynamicTagGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Invokes the CreateDynamicTagGroup operation to automatically create an application group based on tags.
     *
     * @remarks
     * This operation supports the following Alibaba Cloud services: Elastic Computing Service (ECS) servers, ApsaraDB RDS databases, and Server Load Balancer (SLB).
     * This topic provides an example of automatically creating an application group for resources that are attached with the `ecs_instance` tag key. The alert contact group of the application group is `ECS_Group`.
     *
     * @param request - CreateDynamicTagGroupRequest
     *
     * @returns CreateDynamicTagGroupResponse
     *
     * @param CreateDynamicTagGroupRequest $request
     *
     * @return CreateDynamicTagGroupResponse
     */
    public function createDynamicTagGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createDynamicTagGroupWithOptions($request, $runtime);
    }

    /**
     * Creates alert rules in batches for a specified application group.
     *
     * @remarks
     * This topic provides an example on how to create an alert rule for the `cpu_total` metric of the Alibaba Cloud service Elastic Compute Service (ECS) in the application group `123456`. The alert rule ID is `456789`, the alert rule name is `ECS_Rule1`, the alert level is `Critical`, the statistical method is `Average`, the threshold comparison operator is `GreaterThanOrEqualToThreshold`, the threshold is `90`, and the retry count is `3`. The response shows that the alert rule `ECS_Rule1` is created.
     *
     * @param request - CreateGroupMetricRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGroupMetricRulesResponse
     *
     * @param CreateGroupMetricRulesRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CreateGroupMetricRulesResponse
     */
    public function createGroupMetricRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->groupMetricRules) {
            @$query['GroupMetricRules'] = $request->groupMetricRules;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateGroupMetricRules',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateGroupMetricRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates alert rules in batches for a specified application group.
     *
     * @remarks
     * This topic provides an example on how to create an alert rule for the `cpu_total` metric of the Alibaba Cloud service Elastic Compute Service (ECS) in the application group `123456`. The alert rule ID is `456789`, the alert rule name is `ECS_Rule1`, the alert level is `Critical`, the statistical method is `Average`, the threshold comparison operator is `GreaterThanOrEqualToThreshold`, the threshold is `90`, and the retry count is `3`. The response shows that the alert rule `ECS_Rule1` is created.
     *
     * @param request - CreateGroupMetricRulesRequest
     *
     * @returns CreateGroupMetricRulesResponse
     *
     * @param CreateGroupMetricRulesRequest $request
     *
     * @return CreateGroupMetricRulesResponse
     */
    public function createGroupMetricRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createGroupMetricRulesWithOptions($request, $runtime);
    }

    /**
     * Creates a group process monitoring configuration.
     *
     * @param request - CreateGroupMonitoringAgentProcessRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGroupMonitoringAgentProcessResponse
     *
     * @param CreateGroupMonitoringAgentProcessRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return CreateGroupMonitoringAgentProcessResponse
     */
    public function createGroupMonitoringAgentProcessWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alertConfig) {
            @$query['AlertConfig'] = $request->alertConfig;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->matchExpress) {
            @$query['MatchExpress'] = $request->matchExpress;
        }

        if (null !== $request->matchExpressFilterRelation) {
            @$query['MatchExpressFilterRelation'] = $request->matchExpressFilterRelation;
        }

        if (null !== $request->processName) {
            @$query['ProcessName'] = $request->processName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateGroupMonitoringAgentProcess',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateGroupMonitoringAgentProcessResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a group process monitoring configuration.
     *
     * @param request - CreateGroupMonitoringAgentProcessRequest
     *
     * @returns CreateGroupMonitoringAgentProcessResponse
     *
     * @param CreateGroupMonitoringAgentProcessRequest $request
     *
     * @return CreateGroupMonitoringAgentProcessResponse
     */
    public function createGroupMonitoringAgentProcess($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createGroupMonitoringAgentProcessWithOptions($request, $runtime);
    }

    /**
     * Creates an availability monitoring task.
     *
     * @remarks
     * This topic provides an example of creating an availability monitoring task named `task1` with the `HTTP` probe type in the application group `123456`. Alert notifications are sent to you by email and DingTalk chatbot.
     *
     * @param request - CreateHostAvailabilityRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateHostAvailabilityResponse
     *
     * @param CreateHostAvailabilityRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return CreateHostAvailabilityResponse
     */
    public function createHostAvailabilityWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alertConfigEscalationList) {
            @$query['AlertConfigEscalationList'] = $request->alertConfigEscalationList;
        }

        if (null !== $request->alertConfigTargetList) {
            @$query['AlertConfigTargetList'] = $request->alertConfigTargetList;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceList) {
            @$query['InstanceList'] = $request->instanceList;
        }

        if (null !== $request->taskName) {
            @$query['TaskName'] = $request->taskName;
        }

        if (null !== $request->taskScope) {
            @$query['TaskScope'] = $request->taskScope;
        }

        if (null !== $request->taskType) {
            @$query['TaskType'] = $request->taskType;
        }

        if (null !== $request->alertConfig) {
            @$query['AlertConfig'] = $request->alertConfig;
        }

        if (null !== $request->taskOption) {
            @$query['TaskOption'] = $request->taskOption;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateHostAvailability',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateHostAvailabilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an availability monitoring task.
     *
     * @remarks
     * This topic provides an example of creating an availability monitoring task named `task1` with the `HTTP` probe type in the application group `123456`. Alert notifications are sent to you by email and DingTalk chatbot.
     *
     * @param request - CreateHostAvailabilityRequest
     *
     * @returns CreateHostAvailabilityResponse
     *
     * @param CreateHostAvailabilityRequest $request
     *
     * @return CreateHostAvailabilityResponse
     */
    public function createHostAvailability($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createHostAvailabilityWithOptions($request, $runtime);
    }

    /**
     * Creates a metric repository.
     *
     * @remarks
     * ## Before you begin
     * Make sure that you have activated Hybrid Cloud Monitoring. For more information, see [Activate Hybrid Cloud Monitoring](https://help.aliyun.com/document_detail/250773.html).
     * ## Usage notes
     * This topic provides an example of creating a metric repository named `aliyun` with a data storage duration of `cms.s1.3xlarge`. The response indicates that the metric repository was created.
     *
     * @param request - CreateHybridMonitorNamespaceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateHybridMonitorNamespaceResponse
     *
     * @param CreateHybridMonitorNamespaceRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return CreateHybridMonitorNamespaceResponse
     */
    public function createHybridMonitorNamespaceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->namespaceRegion) {
            @$query['NamespaceRegion'] = $request->namespaceRegion;
        }

        if (null !== $request->namespaceType) {
            @$query['NamespaceType'] = $request->namespaceType;
        }

        if (null !== $request->spec) {
            @$query['Spec'] = $request->spec;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateHybridMonitorNamespace',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateHybridMonitorNamespaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a metric repository.
     *
     * @remarks
     * ## Before you begin
     * Make sure that you have activated Hybrid Cloud Monitoring. For more information, see [Activate Hybrid Cloud Monitoring](https://help.aliyun.com/document_detail/250773.html).
     * ## Usage notes
     * This topic provides an example of creating a metric repository named `aliyun` with a data storage duration of `cms.s1.3xlarge`. The response indicates that the metric repository was created.
     *
     * @param request - CreateHybridMonitorNamespaceRequest
     *
     * @returns CreateHybridMonitorNamespaceResponse
     *
     * @param CreateHybridMonitorNamespaceRequest $request
     *
     * @return CreateHybridMonitorNamespaceResponse
     */
    public function createHybridMonitorNamespace($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createHybridMonitorNamespaceWithOptions($request, $runtime);
    }

    /**
     * Creates a Logstore group for Hybrid Cloud Monitoring.
     *
     * @remarks
     * ### Before you begin
     * Make sure that Simple Log Service is activated, and a project and a Logstore are created. For more information, see [Quick Start](https://help.aliyun.com/document_detail/54604.html).
     * ### Usage notes
     * This topic provides an example of creating a Logstore group named `Logstore_test`. The region is `cn-hangzhou`, the project is `aliyun-project`, and the Logstore is `Logstore-ECS`. The response indicates that the Logstore group is created.
     *
     * @param request - CreateHybridMonitorSLSGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateHybridMonitorSLSGroupResponse
     *
     * @param CreateHybridMonitorSLSGroupRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return CreateHybridMonitorSLSGroupResponse
     */
    public function createHybridMonitorSLSGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->SLSGroupConfig) {
            @$query['SLSGroupConfig'] = $request->SLSGroupConfig;
        }

        if (null !== $request->SLSGroupDescription) {
            @$query['SLSGroupDescription'] = $request->SLSGroupDescription;
        }

        if (null !== $request->SLSGroupName) {
            @$query['SLSGroupName'] = $request->SLSGroupName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateHybridMonitorSLSGroup',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateHybridMonitorSLSGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a Logstore group for Hybrid Cloud Monitoring.
     *
     * @remarks
     * ### Before you begin
     * Make sure that Simple Log Service is activated, and a project and a Logstore are created. For more information, see [Quick Start](https://help.aliyun.com/document_detail/54604.html).
     * ### Usage notes
     * This topic provides an example of creating a Logstore group named `Logstore_test`. The region is `cn-hangzhou`, the project is `aliyun-project`, and the Logstore is `Logstore-ECS`. The response indicates that the Logstore group is created.
     *
     * @param request - CreateHybridMonitorSLSGroupRequest
     *
     * @returns CreateHybridMonitorSLSGroupResponse
     *
     * @param CreateHybridMonitorSLSGroupRequest $request
     *
     * @return CreateHybridMonitorSLSGroupResponse
     */
    public function createHybridMonitorSLSGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createHybridMonitorSLSGroupWithOptions($request, $runtime);
    }

    /**
     * Creates a metric import task for Alibaba Cloud services or Simple Log Service (SLS) logs.
     *
     * @remarks
     * ## Request description
     * - Before you call this operation, make sure that Hybrid Cloud Monitoring is activated.
     * - If you want to create a metric for SLS logs, make sure that Simple Log Service is activated, and a project and a Logstore are created.
     * - Some parameters are required based on the TaskType. For example, if TaskType is set to aliyun_fc, you must specify YARMConfig. If TaskType is set to aliyun_sls, you must specify parameters such as CollectInterval.
     * - For cross-account operations, you can specify TargetUserId or TargetUserIdList to import the resources of other members to Hybrid Cloud Monitoring.
     *
     * @param request - CreateHybridMonitorTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateHybridMonitorTaskResponse
     *
     * @param CreateHybridMonitorTaskRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateHybridMonitorTaskResponse
     */
    public function createHybridMonitorTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->attachLabels) {
            @$query['AttachLabels'] = $request->attachLabels;
        }

        if (null !== $request->cloudAccessId) {
            @$query['CloudAccessId'] = $request->cloudAccessId;
        }

        if (null !== $request->collectInterval) {
            @$query['CollectInterval'] = $request->collectInterval;
        }

        if (null !== $request->collectTargetType) {
            @$query['CollectTargetType'] = $request->collectTargetType;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->SLSProcessConfig) {
            @$query['SLSProcessConfig'] = $request->SLSProcessConfig;
        }

        if (null !== $request->targetUserId) {
            @$query['TargetUserId'] = $request->targetUserId;
        }

        if (null !== $request->targetUserIdList) {
            @$query['TargetUserIdList'] = $request->targetUserIdList;
        }

        if (null !== $request->taskName) {
            @$query['TaskName'] = $request->taskName;
        }

        if (null !== $request->taskType) {
            @$query['TaskType'] = $request->taskType;
        }

        if (null !== $request->YARMConfig) {
            @$query['YARMConfig'] = $request->YARMConfig;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateHybridMonitorTask',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateHybridMonitorTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a metric import task for Alibaba Cloud services or Simple Log Service (SLS) logs.
     *
     * @remarks
     * ## Request description
     * - Before you call this operation, make sure that Hybrid Cloud Monitoring is activated.
     * - If you want to create a metric for SLS logs, make sure that Simple Log Service is activated, and a project and a Logstore are created.
     * - Some parameters are required based on the TaskType. For example, if TaskType is set to aliyun_fc, you must specify YARMConfig. If TaskType is set to aliyun_sls, you must specify parameters such as CollectInterval.
     * - For cross-account operations, you can specify TargetUserId or TargetUserIdList to import the resources of other members to Hybrid Cloud Monitoring.
     *
     * @param request - CreateHybridMonitorTaskRequest
     *
     * @returns CreateHybridMonitorTaskResponse
     *
     * @param CreateHybridMonitorTaskRequest $request
     *
     * @return CreateHybridMonitorTaskResponse
     */
    public function createHybridMonitorTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createHybridMonitorTaskWithOptions($request, $runtime);
    }

    /**
     * Creates a one-time detection task.
     *
     * @remarks
     * Only Alibaba Cloud accounts that have activated Network Analysis and Monitoring can create one-time detection tasks.
     * This topic provides an example of creating a one-time detection task. The name of the detection task is `task1`, the detection address is `http://www.aliyun.com`, the detection type is `HTTP`, and the number of detection points is `1`.
     *
     * @param request - CreateInstantSiteMonitorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateInstantSiteMonitorResponse
     *
     * @param CreateInstantSiteMonitorRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateInstantSiteMonitorResponse
     */
    public function createInstantSiteMonitorWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->address) {
            @$query['Address'] = $request->address;
        }

        if (null !== $request->agentGroup) {
            @$query['AgentGroup'] = $request->agentGroup;
        }

        if (null !== $request->ispCities) {
            @$query['IspCities'] = $request->ispCities;
        }

        if (null !== $request->optionsJson) {
            @$query['OptionsJson'] = $request->optionsJson;
        }

        if (null !== $request->randomIspCity) {
            @$query['RandomIspCity'] = $request->randomIspCity;
        }

        if (null !== $request->taskName) {
            @$query['TaskName'] = $request->taskName;
        }

        if (null !== $request->taskType) {
            @$query['TaskType'] = $request->taskType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateInstantSiteMonitor',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateInstantSiteMonitorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a one-time detection task.
     *
     * @remarks
     * Only Alibaba Cloud accounts that have activated Network Analysis and Monitoring can create one-time detection tasks.
     * This topic provides an example of creating a one-time detection task. The name of the detection task is `task1`, the detection address is `http://www.aliyun.com`, the detection type is `HTTP`, and the number of detection points is `1`.
     *
     * @param request - CreateInstantSiteMonitorRequest
     *
     * @returns CreateInstantSiteMonitorResponse
     *
     * @param CreateInstantSiteMonitorRequest $request
     *
     * @return CreateInstantSiteMonitorResponse
     */
    public function createInstantSiteMonitor($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createInstantSiteMonitorWithOptions($request, $runtime);
    }

    /**
     * Creates an alert blacklist policy.
     *
     * @remarks
     * ### Background information
     * - An alert blacklist allows CloudMonitor to block alert notifications based on an alert blacklist policy. If you do not need to receive alert notifications for a specific metric of an instance that belongs to an Alibaba Cloud service in a threshold alert rule, you can configure an alert blacklist policy to block the alert notifications.
     * - CloudMonitor supports alert blacklist policies only for threshold metrics, not for system events. For more information about the Alibaba Cloud services and threshold metrics supported by CloudMonitor, see [Cloud service metrics](https://help.aliyun.com/document_detail/163515.html).
     *
     * @param request - CreateMetricRuleBlackListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMetricRuleBlackListResponse
     *
     * @param CreateMetricRuleBlackListRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateMetricRuleBlackListResponse
     */
    public function createMetricRuleBlackListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->effectiveTime) {
            @$query['EffectiveTime'] = $request->effectiveTime;
        }

        if (null !== $request->enableEndTime) {
            @$query['EnableEndTime'] = $request->enableEndTime;
        }

        if (null !== $request->enableStartTime) {
            @$query['EnableStartTime'] = $request->enableStartTime;
        }

        if (null !== $request->instances) {
            @$query['Instances'] = $request->instances;
        }

        if (null !== $request->metrics) {
            @$query['Metrics'] = $request->metrics;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->scopeType) {
            @$query['ScopeType'] = $request->scopeType;
        }

        if (null !== $request->scopeValue) {
            @$query['ScopeValue'] = $request->scopeValue;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateMetricRuleBlackList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateMetricRuleBlackListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an alert blacklist policy.
     *
     * @remarks
     * ### Background information
     * - An alert blacklist allows CloudMonitor to block alert notifications based on an alert blacklist policy. If you do not need to receive alert notifications for a specific metric of an instance that belongs to an Alibaba Cloud service in a threshold alert rule, you can configure an alert blacklist policy to block the alert notifications.
     * - CloudMonitor supports alert blacklist policies only for threshold metrics, not for system events. For more information about the Alibaba Cloud services and threshold metrics supported by CloudMonitor, see [Cloud service metrics](https://help.aliyun.com/document_detail/163515.html).
     *
     * @param request - CreateMetricRuleBlackListRequest
     *
     * @returns CreateMetricRuleBlackListResponse
     *
     * @param CreateMetricRuleBlackListRequest $request
     *
     * @return CreateMetricRuleBlackListResponse
     */
    public function createMetricRuleBlackList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createMetricRuleBlackListWithOptions($request, $runtime);
    }

    /**
     * Creates a resource associated with an alert rule.
     *
     * @param request - CreateMetricRuleResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMetricRuleResourcesResponse
     *
     * @param CreateMetricRuleResourcesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateMetricRuleResourcesResponse
     */
    public function createMetricRuleResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->overwrite) {
            @$query['Overwrite'] = $request->overwrite;
        }

        if (null !== $request->resources) {
            @$query['Resources'] = $request->resources;
        }

        if (null !== $request->ruleId) {
            @$query['RuleId'] = $request->ruleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateMetricRuleResources',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateMetricRuleResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a resource associated with an alert rule.
     *
     * @param request - CreateMetricRuleResourcesRequest
     *
     * @returns CreateMetricRuleResourcesResponse
     *
     * @param CreateMetricRuleResourcesRequest $request
     *
     * @return CreateMetricRuleResourcesResponse
     */
    public function createMetricRuleResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createMetricRuleResourcesWithOptions($request, $runtime);
    }

    /**
     * Creates an alert template.
     *
     * @param request - CreateMetricRuleTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMetricRuleTemplateResponse
     *
     * @param CreateMetricRuleTemplateRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateMetricRuleTemplateResponse
     */
    public function createMetricRuleTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alertTemplates) {
            @$query['AlertTemplates'] = $request->alertTemplates;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateMetricRuleTemplate',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateMetricRuleTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an alert template.
     *
     * @param request - CreateMetricRuleTemplateRequest
     *
     * @returns CreateMetricRuleTemplateResponse
     *
     * @param CreateMetricRuleTemplateRequest $request
     *
     * @return CreateMetricRuleTemplateResponse
     */
    public function createMetricRuleTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createMetricRuleTemplateWithOptions($request, $runtime);
    }

    /**
     * Creates process monitoring.
     *
     * @param request - CreateMonitorAgentProcessRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMonitorAgentProcessResponse
     *
     * @param CreateMonitorAgentProcessRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateMonitorAgentProcessResponse
     */
    public function createMonitorAgentProcessWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->processName) {
            @$query['ProcessName'] = $request->processName;
        }

        if (null !== $request->processUser) {
            @$query['ProcessUser'] = $request->processUser;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateMonitorAgentProcess',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateMonitorAgentProcessResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates process monitoring.
     *
     * @param request - CreateMonitorAgentProcessRequest
     *
     * @returns CreateMonitorAgentProcessResponse
     *
     * @param CreateMonitorAgentProcessRequest $request
     *
     * @return CreateMonitorAgentProcessResponse
     */
    public function createMonitorAgentProcess($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createMonitorAgentProcessWithOptions($request, $runtime);
    }

    /**
     * Creates an application group.
     *
     * @remarks
     * This topic provides an example of creating an application group named `ECS_Group`.
     *
     * @param request - CreateMonitorGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMonitorGroupResponse
     *
     * @param CreateMonitorGroupRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return CreateMonitorGroupResponse
     */
    public function createMonitorGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->contactGroups) {
            @$query['ContactGroups'] = $request->contactGroups;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateMonitorGroup',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateMonitorGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an application group.
     *
     * @remarks
     * This topic provides an example of creating an application group named `ECS_Group`.
     *
     * @param request - CreateMonitorGroupRequest
     *
     * @returns CreateMonitorGroupResponse
     *
     * @param CreateMonitorGroupRequest $request
     *
     * @return CreateMonitorGroupResponse
     */
    public function createMonitorGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createMonitorGroupWithOptions($request, $runtime);
    }

    /**
     * Creates an application group based on a resource group.
     *
     * @remarks
     * This topic provides an example of creating an application group for the `CloudMonitor` resource group in the `cn-hangzhou` region. The alert contact group for the application group is `ECS_Group`.
     *
     * @param request - CreateMonitorGroupByResourceGroupIdRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMonitorGroupByResourceGroupIdResponse
     *
     * @param CreateMonitorGroupByResourceGroupIdRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return CreateMonitorGroupByResourceGroupIdResponse
     */
    public function createMonitorGroupByResourceGroupIdWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactGroupList) {
            @$query['ContactGroupList'] = $request->contactGroupList;
        }

        if (null !== $request->enableInstallAgent) {
            @$query['EnableInstallAgent'] = $request->enableInstallAgent;
        }

        if (null !== $request->enableSubscribeEvent) {
            @$query['EnableSubscribeEvent'] = $request->enableSubscribeEvent;
        }

        if (null !== $request->regionId) {
            @$query['RegionId'] = $request->regionId;
        }

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->resourceGroupName) {
            @$query['ResourceGroupName'] = $request->resourceGroupName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateMonitorGroupByResourceGroupId',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateMonitorGroupByResourceGroupIdResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an application group based on a resource group.
     *
     * @remarks
     * This topic provides an example of creating an application group for the `CloudMonitor` resource group in the `cn-hangzhou` region. The alert contact group for the application group is `ECS_Group`.
     *
     * @param request - CreateMonitorGroupByResourceGroupIdRequest
     *
     * @returns CreateMonitorGroupByResourceGroupIdResponse
     *
     * @param CreateMonitorGroupByResourceGroupIdRequest $request
     *
     * @return CreateMonitorGroupByResourceGroupIdResponse
     */
    public function createMonitorGroupByResourceGroupId($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createMonitorGroupByResourceGroupIdWithOptions($request, $runtime);
    }

    /**
     * Adds the specified resources to the specified application group.
     *
     * @remarks
     * In an application group, you can add up to 3,000 resources for a single Alibaba Cloud service, and up to 1,000 resources per request. There is no limit on the total number of resources in an application group.
     * This topic provides an example on how to add a cloud server (ECS) instance (instance ID: `i-2ze26xj5wwy12****`, instance name: `test-instance-ecs`) in the `cn-hangzhou` region to the application group `3607****`.
     *
     * @param request - CreateMonitorGroupInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMonitorGroupInstancesResponse
     *
     * @param CreateMonitorGroupInstancesRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return CreateMonitorGroupInstancesResponse
     */
    public function createMonitorGroupInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instances) {
            @$query['Instances'] = $request->instances;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateMonitorGroupInstances',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateMonitorGroupInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds the specified resources to the specified application group.
     *
     * @remarks
     * In an application group, you can add up to 3,000 resources for a single Alibaba Cloud service, and up to 1,000 resources per request. There is no limit on the total number of resources in an application group.
     * This topic provides an example on how to add a cloud server (ECS) instance (instance ID: `i-2ze26xj5wwy12****`, instance name: `test-instance-ecs`) in the `cn-hangzhou` region to the application group `3607****`.
     *
     * @param request - CreateMonitorGroupInstancesRequest
     *
     * @returns CreateMonitorGroupInstancesResponse
     *
     * @param CreateMonitorGroupInstancesRequest $request
     *
     * @return CreateMonitorGroupInstancesResponse
     */
    public function createMonitorGroupInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createMonitorGroupInstancesWithOptions($request, $runtime);
    }

    /**
     * Calls the CreateMonitorGroupNotifyPolicy operation to create a pause alert notification policy for an application group.
     *
     * @remarks
     * Creates a pause alert notification policy for a specified application group. After the policy is created, alert notifications for the application group are paused during the time period specified by StartTime and EndTime (unit: milliseconds). Currently, PolicyType supports only PauseNotify (pause notification).
     *
     * @param request - CreateMonitorGroupNotifyPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMonitorGroupNotifyPolicyResponse
     *
     * @param CreateMonitorGroupNotifyPolicyRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return CreateMonitorGroupNotifyPolicyResponse
     */
    public function createMonitorGroupNotifyPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->policyType) {
            @$query['PolicyType'] = $request->policyType;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateMonitorGroupNotifyPolicy',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateMonitorGroupNotifyPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the CreateMonitorGroupNotifyPolicy operation to create a pause alert notification policy for an application group.
     *
     * @remarks
     * Creates a pause alert notification policy for a specified application group. After the policy is created, alert notifications for the application group are paused during the time period specified by StartTime and EndTime (unit: milliseconds). Currently, PolicyType supports only PauseNotify (pause notification).
     *
     * @param request - CreateMonitorGroupNotifyPolicyRequest
     *
     * @returns CreateMonitorGroupNotifyPolicyResponse
     *
     * @param CreateMonitorGroupNotifyPolicyRequest $request
     *
     * @return CreateMonitorGroupNotifyPolicyResponse
     */
    public function createMonitorGroupNotifyPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createMonitorGroupNotifyPolicyWithOptions($request, $runtime);
    }

    /**
     * Creates a process monitoring task.
     *
     * @param request - CreateMonitoringAgentProcessRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMonitoringAgentProcessResponse
     *
     * @param CreateMonitoringAgentProcessRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return CreateMonitoringAgentProcessResponse
     */
    public function createMonitoringAgentProcessWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->processName) {
            @$query['ProcessName'] = $request->processName;
        }

        if (null !== $request->processUser) {
            @$query['ProcessUser'] = $request->processUser;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateMonitoringAgentProcess',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateMonitoringAgentProcessResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a process monitoring task.
     *
     * @param request - CreateMonitoringAgentProcessRequest
     *
     * @returns CreateMonitoringAgentProcessResponse
     *
     * @param CreateMonitoringAgentProcessRequest $request
     *
     * @return CreateMonitoringAgentProcessResponse
     */
    public function createMonitoringAgentProcess($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createMonitoringAgentProcessWithOptions($request, $runtime);
    }

    /**
     * Creates a site monitoring task.
     *
     * @remarks
     * This topic provides an example of creating a site monitoring task named `HanZhou_ECS1`. The monitored address of the task is `https://www.aliyun.com`, and the monitoring type is `HTTP`.
     *
     * @param request - CreateSiteMonitorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSiteMonitorResponse
     *
     * @param CreateSiteMonitorRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return CreateSiteMonitorResponse
     */
    public function createSiteMonitorWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->address) {
            @$query['Address'] = $request->address;
        }

        if (null !== $request->agentGroup) {
            @$query['AgentGroup'] = $request->agentGroup;
        }

        if (null !== $request->alertIds) {
            @$query['AlertIds'] = $request->alertIds;
        }

        if (null !== $request->customSchedule) {
            @$query['CustomSchedule'] = $request->customSchedule;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->interval) {
            @$query['Interval'] = $request->interval;
        }

        if (null !== $request->ispCities) {
            @$query['IspCities'] = $request->ispCities;
        }

        if (null !== $request->optionsJson) {
            @$query['OptionsJson'] = $request->optionsJson;
        }

        if (null !== $request->taskName) {
            @$query['TaskName'] = $request->taskName;
        }

        if (null !== $request->taskType) {
            @$query['TaskType'] = $request->taskType;
        }

        if (null !== $request->vpcConfig) {
            @$query['VpcConfig'] = $request->vpcConfig;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateSiteMonitor',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateSiteMonitorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a site monitoring task.
     *
     * @remarks
     * This topic provides an example of creating a site monitoring task named `HanZhou_ECS1`. The monitored address of the task is `https://www.aliyun.com`, and the monitoring type is `HTTP`.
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

        return $this->createSiteMonitorWithOptions($request, $runtime);
    }

    /**
     * Registers third-party cloud access keys in CloudMonitor, creates an access record, and returns the record ID and desensitized key information.
     *
     * @param request - CreateUserCloudAccessRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateUserCloudAccessResponse
     *
     * @param CreateUserCloudAccessRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return CreateUserCloudAccessResponse
     */
    public function createUserCloudAccessWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudAccessDesc) {
            @$query['CloudAccessDesc'] = $request->cloudAccessDesc;
        }

        if (null !== $request->cloudAccessKey) {
            @$query['CloudAccessKey'] = $request->cloudAccessKey;
        }

        if (null !== $request->cloudAccessSecret) {
            @$query['CloudAccessSecret'] = $request->cloudAccessSecret;
        }

        if (null !== $request->cloudType) {
            @$query['CloudType'] = $request->cloudType;
        }

        if (null !== $request->cloudUserId) {
            @$query['CloudUserId'] = $request->cloudUserId;
        }

        if (null !== $request->kmsKeyRegion) {
            @$query['KmsKeyRegion'] = $request->kmsKeyRegion;
        }

        if (null !== $request->kmsMainKeyId) {
            @$query['KmsMainKeyId'] = $request->kmsMainKeyId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'CreateUserCloudAccess',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CreateUserCloudAccessResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Registers third-party cloud access keys in CloudMonitor, creates an access record, and returns the record ID and desensitized key information.
     *
     * @param request - CreateUserCloudAccessRequest
     *
     * @returns CreateUserCloudAccessResponse
     *
     * @param CreateUserCloudAccessRequest $request
     *
     * @return CreateUserCloudAccessResponse
     */
    public function createUserCloudAccess($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->createUserCloudAccessWithOptions($request, $runtime);
    }

    /**
     * Defines the scope of monitoring data to export and returns a cursor value for the initial call to the BatchExport operation.
     *
     * @remarks
     * ### Before you begin
     * Make sure that Hybrid Cloud Monitoring is activated. For more information, see [Activate Hybrid Cloud Monitoring](https://help.aliyun.com/document_detail/250773.html).
     * ### Background information
     * Call this operation to obtain an initial cursor, and then call the [BatchExport](https://help.aliyun.com/document_detail/2329847.html) operation to export monitoring data.
     * ### Usage notes
     * This topic provides an example to define the data export scope for the `cpu_idle` metric of the `acs_ecs_dashboard` cloud service at a 60-second interval from `1641627000000` (2022-01-08 15:30:00) to `1641645000000` (2022-01-08 20:30:00). The response shows the `Cursor` information.
     *
     * @param tmpReq - CursorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CursorResponse
     *
     * @param CursorRequest  $tmpReq
     * @param RuntimeOptions $runtime
     *
     * @return CursorResponse
     */
    public function cursorWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new CursorShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->matchers) {
            $request->matchersShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->matchers, 'Matchers', 'json');
        }

        $body = [];
        if (null !== $request->endTime) {
            @$body['EndTime'] = $request->endTime;
        }

        if (null !== $request->matchersShrink) {
            @$body['Matchers'] = $request->matchersShrink;
        }

        if (null !== $request->metric) {
            @$body['Metric'] = $request->metric;
        }

        if (null !== $request->namespace) {
            @$body['Namespace'] = $request->namespace;
        }

        if (null !== $request->period) {
            @$body['Period'] = $request->period;
        }

        if (null !== $request->startTime) {
            @$body['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'Cursor',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return CursorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Defines the scope of monitoring data to export and returns a cursor value for the initial call to the BatchExport operation.
     *
     * @remarks
     * ### Before you begin
     * Make sure that Hybrid Cloud Monitoring is activated. For more information, see [Activate Hybrid Cloud Monitoring](https://help.aliyun.com/document_detail/250773.html).
     * ### Background information
     * Call this operation to obtain an initial cursor, and then call the [BatchExport](https://help.aliyun.com/document_detail/2329847.html) operation to export monitoring data.
     * ### Usage notes
     * This topic provides an example to define the data export scope for the `cpu_idle` metric of the `acs_ecs_dashboard` cloud service at a 60-second interval from `1641627000000` (2022-01-08 15:30:00) to `1641645000000` (2022-01-08 20:30:00). The response shows the `Cursor` information.
     *
     * @param request - CursorRequest
     *
     * @returns CursorResponse
     *
     * @param CursorRequest $request
     *
     * @return CursorResponse
     */
    public function cursor($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->cursorWithOptions($request, $runtime);
    }

    /**
     * Dissociates an alert from a notification policy.
     *
     * @param request - DeleteAlertStrategyRelationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAlertStrategyRelationResponse
     *
     * @param DeleteAlertStrategyRelationRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DeleteAlertStrategyRelationResponse
     */
    public function deleteAlertStrategyRelationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alertName) {
            @$query['AlertName'] = $request->alertName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAlertStrategyRelation',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteAlertStrategyRelationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Dissociates an alert from a notification policy.
     *
     * @param request - DeleteAlertStrategyRelationRequest
     *
     * @returns DeleteAlertStrategyRelationResponse
     *
     * @param DeleteAlertStrategyRelationRequest $request
     *
     * @return DeleteAlertStrategyRelationResponse
     */
    public function deleteAlertStrategyRelation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteAlertStrategyRelationWithOptions($request, $runtime);
    }

    /**
     * Deletes an alert contact.
     *
     * @param request - DeleteContactRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteContactResponse
     *
     * @param DeleteContactRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteContactResponse
     */
    public function deleteContactWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactName) {
            @$query['ContactName'] = $request->contactName;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteContact',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteContactResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an alert contact.
     *
     * @param request - DeleteContactRequest
     *
     * @returns DeleteContactResponse
     *
     * @param DeleteContactRequest $request
     *
     * @return DeleteContactResponse
     */
    public function deleteContact($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteContactWithOptions($request, $runtime);
    }

    /**
     * Deletes an alert contact group.
     *
     * @param request - DeleteContactGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteContactGroupResponse
     *
     * @param DeleteContactGroupRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteContactGroupResponse
     */
    public function deleteContactGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactGroupName) {
            @$query['ContactGroupName'] = $request->contactGroupName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteContactGroup',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteContactGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an alert contact group.
     *
     * @param request - DeleteContactGroupRequest
     *
     * @returns DeleteContactGroupResponse
     *
     * @param DeleteContactGroupRequest $request
     *
     * @return DeleteContactGroupResponse
     */
    public function deleteContactGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteContactGroupWithOptions($request, $runtime);
    }

    /**
     * Deletes the reported monitoring data of a metric.
     *
     * @param request - DeleteCustomMetricRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCustomMetricResponse
     *
     * @param DeleteCustomMetricRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteCustomMetricResponse
     */
    public function deleteCustomMetricWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->md5) {
            @$query['Md5'] = $request->md5;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->UUID) {
            @$query['UUID'] = $request->UUID;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCustomMetric',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteCustomMetricResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the reported monitoring data of a metric.
     *
     * @param request - DeleteCustomMetricRequest
     *
     * @returns DeleteCustomMetricResponse
     *
     * @param DeleteCustomMetricRequest $request
     *
     * @return DeleteCustomMetricResponse
     */
    public function deleteCustomMetric($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteCustomMetricWithOptions($request, $runtime);
    }

    /**
     * Deletes a tag rule.
     *
     * @param request - DeleteDynamicTagGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDynamicTagGroupResponse
     *
     * @param DeleteDynamicTagGroupRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteDynamicTagGroupResponse
     */
    public function deleteDynamicTagGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dynamicTagRuleId) {
            @$query['DynamicTagRuleId'] = $request->dynamicTagRuleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDynamicTagGroup',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteDynamicTagGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a tag rule.
     *
     * @param request - DeleteDynamicTagGroupRequest
     *
     * @returns DeleteDynamicTagGroupResponse
     *
     * @param DeleteDynamicTagGroupRequest $request
     *
     * @return DeleteDynamicTagGroupResponse
     */
    public function deleteDynamicTagGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteDynamicTagGroupWithOptions($request, $runtime);
    }

    /**
     * Deletes the notification targets of an event-triggered alert rule.
     *
     * @param request - DeleteEventRuleTargetsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEventRuleTargetsResponse
     *
     * @param DeleteEventRuleTargetsRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteEventRuleTargetsResponse
     */
    public function deleteEventRuleTargetsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ids) {
            @$query['Ids'] = $request->ids;
        }

        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteEventRuleTargets',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteEventRuleTargetsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the notification targets of an event-triggered alert rule.
     *
     * @param request - DeleteEventRuleTargetsRequest
     *
     * @returns DeleteEventRuleTargetsResponse
     *
     * @param DeleteEventRuleTargetsRequest $request
     *
     * @return DeleteEventRuleTargetsResponse
     */
    public function deleteEventRuleTargets($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteEventRuleTargetsWithOptions($request, $runtime);
    }

    /**
     * Deletes event-triggered alert rules.
     *
     * @param request - DeleteEventRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteEventRulesResponse
     *
     * @param DeleteEventRulesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteEventRulesResponse
     */
    public function deleteEventRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ruleNames) {
            @$query['RuleNames'] = $request->ruleNames;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteEventRules',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteEventRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes event-triggered alert rules.
     *
     * @param request - DeleteEventRulesRequest
     *
     * @returns DeleteEventRulesResponse
     *
     * @param DeleteEventRulesRequest $request
     *
     * @return DeleteEventRulesResponse
     */
    public function deleteEventRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteEventRulesWithOptions($request, $runtime);
    }

    /**
     * Deletes a monitoring data export configuration.
     *
     * @deprecated OpenAPI DeleteExporterOutput is deprecated
     *
     * @param request - DeleteExporterOutputRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteExporterOutputResponse
     *
     * @param DeleteExporterOutputRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteExporterOutputResponse
     */
    public function deleteExporterOutputWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->destName) {
            @$query['DestName'] = $request->destName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteExporterOutput',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteExporterOutputResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Deletes a monitoring data export configuration.
     *
     * @deprecated OpenAPI DeleteExporterOutput is deprecated
     *
     * @param request - DeleteExporterOutputRequest
     *
     * @returns DeleteExporterOutputResponse
     *
     * @param DeleteExporterOutputRequest $request
     *
     * @return DeleteExporterOutputResponse
     */
    public function deleteExporterOutput($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteExporterOutputWithOptions($request, $runtime);
    }

    /**
     * Invokes the DeleteExporterRule operation to delete data export rules.
     *
     * @deprecated OpenAPI DeleteExporterRule is deprecated
     *
     * @param request - DeleteExporterRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteExporterRuleResponse
     *
     * @param DeleteExporterRuleRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteExporterRuleResponse
     */
    public function deleteExporterRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteExporterRule',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteExporterRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Invokes the DeleteExporterRule operation to delete data export rules.
     *
     * @deprecated OpenAPI DeleteExporterRule is deprecated
     *
     * @param request - DeleteExporterRuleRequest
     *
     * @returns DeleteExporterRuleResponse
     *
     * @param DeleteExporterRuleRequest $request
     *
     * @return DeleteExporterRuleResponse
     */
    public function deleteExporterRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteExporterRuleWithOptions($request, $runtime);
    }

    /**
     * Deletes a group process monitoring task by calling the DeleteGroupMonitoringAgentProcess operation.
     *
     * @param request - DeleteGroupMonitoringAgentProcessRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteGroupMonitoringAgentProcessResponse
     *
     * @param DeleteGroupMonitoringAgentProcessRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return DeleteGroupMonitoringAgentProcessResponse
     */
    public function deleteGroupMonitoringAgentProcessWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteGroupMonitoringAgentProcess',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteGroupMonitoringAgentProcessResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a group process monitoring task by calling the DeleteGroupMonitoringAgentProcess operation.
     *
     * @param request - DeleteGroupMonitoringAgentProcessRequest
     *
     * @returns DeleteGroupMonitoringAgentProcessResponse
     *
     * @param DeleteGroupMonitoringAgentProcessRequest $request
     *
     * @return DeleteGroupMonitoringAgentProcessResponse
     */
    public function deleteGroupMonitoringAgentProcess($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteGroupMonitoringAgentProcessWithOptions($request, $runtime);
    }

    /**
     * Deletes a host availability monitoring task.
     *
     * @param request - DeleteHostAvailabilityRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteHostAvailabilityResponse
     *
     * @param DeleteHostAvailabilityRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteHostAvailabilityResponse
     */
    public function deleteHostAvailabilityWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteHostAvailability',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteHostAvailabilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a host availability monitoring task.
     *
     * @param request - DeleteHostAvailabilityRequest
     *
     * @returns DeleteHostAvailabilityResponse
     *
     * @param DeleteHostAvailabilityRequest $request
     *
     * @return DeleteHostAvailabilityResponse
     */
    public function deleteHostAvailability($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteHostAvailabilityWithOptions($request, $runtime);
    }

    /**
     * Deletes a namespace.
     *
     * @remarks
     * > If a metric import task is created for metrics in a namespace, you cannot delete the namespace unless you delete the task first.
     * This topic provides an example on how to delete a namespace named `aliyun`. The response shows that the namespace is deleted.
     *
     * @param request - DeleteHybridMonitorNamespaceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteHybridMonitorNamespaceResponse
     *
     * @param DeleteHybridMonitorNamespaceRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DeleteHybridMonitorNamespaceResponse
     */
    public function deleteHybridMonitorNamespaceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteHybridMonitorNamespace',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteHybridMonitorNamespaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a namespace.
     *
     * @remarks
     * > If a metric import task is created for metrics in a namespace, you cannot delete the namespace unless you delete the task first.
     * This topic provides an example on how to delete a namespace named `aliyun`. The response shows that the namespace is deleted.
     *
     * @param request - DeleteHybridMonitorNamespaceRequest
     *
     * @returns DeleteHybridMonitorNamespaceResponse
     *
     * @param DeleteHybridMonitorNamespaceRequest $request
     *
     * @return DeleteHybridMonitorNamespaceResponse
     */
    public function deleteHybridMonitorNamespace($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteHybridMonitorNamespaceWithOptions($request, $runtime);
    }

    /**
     * Deletes a Logstore group.
     *
     * @remarks
     * This topic provides an example on how to delete a Logstore group named `Logstore_test`. The response shows that the Logstore group is deleted.
     *
     * @param request - DeleteHybridMonitorSLSGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteHybridMonitorSLSGroupResponse
     *
     * @param DeleteHybridMonitorSLSGroupRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DeleteHybridMonitorSLSGroupResponse
     */
    public function deleteHybridMonitorSLSGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->SLSGroupName) {
            @$query['SLSGroupName'] = $request->SLSGroupName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteHybridMonitorSLSGroup',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteHybridMonitorSLSGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a Logstore group.
     *
     * @remarks
     * This topic provides an example on how to delete a Logstore group named `Logstore_test`. The response shows that the Logstore group is deleted.
     *
     * @param request - DeleteHybridMonitorSLSGroupRequest
     *
     * @returns DeleteHybridMonitorSLSGroupResponse
     *
     * @param DeleteHybridMonitorSLSGroupRequest $request
     *
     * @return DeleteHybridMonitorSLSGroupResponse
     */
    public function deleteHybridMonitorSLSGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteHybridMonitorSLSGroupWithOptions($request, $runtime);
    }

    /**
     * Deletes a metric import task for Alibaba Cloud services or a metric for the logs that are imported from Log Service.
     *
     * @remarks
     * This topic provides an example on how to delete a metric import task whose ID is `36****`. The returned result indicates that the metric import task is deleted.
     *
     * @param request - DeleteHybridMonitorTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteHybridMonitorTaskResponse
     *
     * @param DeleteHybridMonitorTaskRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteHybridMonitorTaskResponse
     */
    public function deleteHybridMonitorTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->targetUserId) {
            @$query['TargetUserId'] = $request->targetUserId;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteHybridMonitorTask',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteHybridMonitorTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a metric import task for Alibaba Cloud services or a metric for the logs that are imported from Log Service.
     *
     * @remarks
     * This topic provides an example on how to delete a metric import task whose ID is `36****`. The returned result indicates that the metric import task is deleted.
     *
     * @param request - DeleteHybridMonitorTaskRequest
     *
     * @returns DeleteHybridMonitorTaskResponse
     *
     * @param DeleteHybridMonitorTaskRequest $request
     *
     * @return DeleteHybridMonitorTaskResponse
     */
    public function deleteHybridMonitorTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteHybridMonitorTaskWithOptions($request, $runtime);
    }

    /**
     * Deletes a log monitoring metric.
     *
     * @param request - DeleteLogMonitorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteLogMonitorResponse
     *
     * @param DeleteLogMonitorRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteLogMonitorResponse
     */
    public function deleteLogMonitorWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->logId) {
            @$query['LogId'] = $request->logId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteLogMonitor',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteLogMonitorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a log monitoring metric.
     *
     * @param request - DeleteLogMonitorRequest
     *
     * @returns DeleteLogMonitorResponse
     *
     * @param DeleteLogMonitorRequest $request
     *
     * @return DeleteLogMonitorResponse
     */
    public function deleteLogMonitor($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteLogMonitorWithOptions($request, $runtime);
    }

    /**
     * Calls the DeleteMetricRuleBlackList operation to delete alert blacklist policies.
     *
     * @param request - DeleteMetricRuleBlackListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMetricRuleBlackListResponse
     *
     * @param DeleteMetricRuleBlackListRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DeleteMetricRuleBlackListResponse
     */
    public function deleteMetricRuleBlackListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMetricRuleBlackList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMetricRuleBlackListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the DeleteMetricRuleBlackList operation to delete alert blacklist policies.
     *
     * @param request - DeleteMetricRuleBlackListRequest
     *
     * @returns DeleteMetricRuleBlackListResponse
     *
     * @param DeleteMetricRuleBlackListRequest $request
     *
     * @return DeleteMetricRuleBlackListResponse
     */
    public function deleteMetricRuleBlackList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMetricRuleBlackListWithOptions($request, $runtime);
    }

    /**
     * Disassociates resources from an alert rule.
     *
     * @param request - DeleteMetricRuleResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMetricRuleResourcesResponse
     *
     * @param DeleteMetricRuleResourcesRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DeleteMetricRuleResourcesResponse
     */
    public function deleteMetricRuleResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->resources) {
            @$query['Resources'] = $request->resources;
        }

        if (null !== $request->ruleId) {
            @$query['RuleId'] = $request->ruleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMetricRuleResources',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMetricRuleResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disassociates resources from an alert rule.
     *
     * @param request - DeleteMetricRuleResourcesRequest
     *
     * @returns DeleteMetricRuleResourcesResponse
     *
     * @param DeleteMetricRuleResourcesRequest $request
     *
     * @return DeleteMetricRuleResourcesResponse
     */
    public function deleteMetricRuleResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMetricRuleResourcesWithOptions($request, $runtime);
    }

    /**
     * Deletes the push channels of an alert rule.
     *
     * @param request - DeleteMetricRuleTargetsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMetricRuleTargetsResponse
     *
     * @param DeleteMetricRuleTargetsRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteMetricRuleTargetsResponse
     */
    public function deleteMetricRuleTargetsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ruleId) {
            @$query['RuleId'] = $request->ruleId;
        }

        if (null !== $request->targetIds) {
            @$query['TargetIds'] = $request->targetIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMetricRuleTargets',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMetricRuleTargetsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes the push channels of an alert rule.
     *
     * @param request - DeleteMetricRuleTargetsRequest
     *
     * @returns DeleteMetricRuleTargetsResponse
     *
     * @param DeleteMetricRuleTargetsRequest $request
     *
     * @return DeleteMetricRuleTargetsResponse
     */
    public function deleteMetricRuleTargets($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMetricRuleTargetsWithOptions($request, $runtime);
    }

    /**
     * Deletes an alert rule template.
     *
     * @param request - DeleteMetricRuleTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMetricRuleTemplateResponse
     *
     * @param DeleteMetricRuleTemplateRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteMetricRuleTemplateResponse
     */
    public function deleteMetricRuleTemplateWithOptions($request, $runtime)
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
            'action' => 'DeleteMetricRuleTemplate',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMetricRuleTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an alert rule template.
     *
     * @param request - DeleteMetricRuleTemplateRequest
     *
     * @returns DeleteMetricRuleTemplateResponse
     *
     * @param DeleteMetricRuleTemplateRequest $request
     *
     * @return DeleteMetricRuleTemplateResponse
     */
    public function deleteMetricRuleTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMetricRuleTemplateWithOptions($request, $runtime);
    }

    /**
     * Deletes one or more alert rules.
     *
     * @param request - DeleteMetricRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMetricRulesResponse
     *
     * @param DeleteMetricRulesRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteMetricRulesResponse
     */
    public function deleteMetricRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMetricRules',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMetricRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes one or more alert rules.
     *
     * @param request - DeleteMetricRulesRequest
     *
     * @returns DeleteMetricRulesResponse
     *
     * @param DeleteMetricRulesRequest $request
     *
     * @return DeleteMetricRulesResponse
     */
    public function deleteMetricRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMetricRulesWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified application group.
     *
     * @param request - DeleteMonitorGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMonitorGroupResponse
     *
     * @param DeleteMonitorGroupRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteMonitorGroupResponse
     */
    public function deleteMonitorGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMonitorGroup',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMonitorGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified application group.
     *
     * @param request - DeleteMonitorGroupRequest
     *
     * @returns DeleteMonitorGroupResponse
     *
     * @param DeleteMonitorGroupRequest $request
     *
     * @return DeleteMonitorGroupResponse
     */
    public function deleteMonitorGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMonitorGroupWithOptions($request, $runtime);
    }

    /**
     * Deletes a rule that is used to dynamically add the instances of a service to an application group.
     *
     * @param request - DeleteMonitorGroupDynamicRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMonitorGroupDynamicRuleResponse
     *
     * @param DeleteMonitorGroupDynamicRuleRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DeleteMonitorGroupDynamicRuleResponse
     */
    public function deleteMonitorGroupDynamicRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMonitorGroupDynamicRule',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMonitorGroupDynamicRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a rule that is used to dynamically add the instances of a service to an application group.
     *
     * @param request - DeleteMonitorGroupDynamicRuleRequest
     *
     * @returns DeleteMonitorGroupDynamicRuleResponse
     *
     * @param DeleteMonitorGroupDynamicRuleRequest $request
     *
     * @return DeleteMonitorGroupDynamicRuleResponse
     */
    public function deleteMonitorGroupDynamicRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMonitorGroupDynamicRuleWithOptions($request, $runtime);
    }

    /**
     * Deletes resource instances from an application group.
     *
     * @param request - DeleteMonitorGroupInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMonitorGroupInstancesResponse
     *
     * @param DeleteMonitorGroupInstancesRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DeleteMonitorGroupInstancesResponse
     */
    public function deleteMonitorGroupInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceIdList) {
            @$query['InstanceIdList'] = $request->instanceIdList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMonitorGroupInstances',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMonitorGroupInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes resource instances from an application group.
     *
     * @param request - DeleteMonitorGroupInstancesRequest
     *
     * @returns DeleteMonitorGroupInstancesResponse
     *
     * @param DeleteMonitorGroupInstancesRequest $request
     *
     * @return DeleteMonitorGroupInstancesResponse
     */
    public function deleteMonitorGroupInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMonitorGroupInstancesWithOptions($request, $runtime);
    }

    /**
     * Calls the DeleteMonitorGroupNotifyPolicy operation to delete the pause alert notification policy for a specified application group.
     *
     * @param request - DeleteMonitorGroupNotifyPolicyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMonitorGroupNotifyPolicyResponse
     *
     * @param DeleteMonitorGroupNotifyPolicyRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DeleteMonitorGroupNotifyPolicyResponse
     */
    public function deleteMonitorGroupNotifyPolicyWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->policyType) {
            @$query['PolicyType'] = $request->policyType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMonitorGroupNotifyPolicy',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMonitorGroupNotifyPolicyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the DeleteMonitorGroupNotifyPolicy operation to delete the pause alert notification policy for a specified application group.
     *
     * @param request - DeleteMonitorGroupNotifyPolicyRequest
     *
     * @returns DeleteMonitorGroupNotifyPolicyResponse
     *
     * @param DeleteMonitorGroupNotifyPolicyRequest $request
     *
     * @return DeleteMonitorGroupNotifyPolicyResponse
     */
    public function deleteMonitorGroupNotifyPolicy($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMonitorGroupNotifyPolicyWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified process monitoring task on a specified host.
     *
     * @remarks
     * Before deleting a process monitoring task, call [DescribeMonitoringAgentProcesses](https://www.alibabacloud.com/help/en/cms/cloudmonitor-1-0/developer-reference/api-cms-2019-01-01-describemonitoringagentprocesses) to query the configured process monitoring tasks for the target `InstanceId` and obtain the process identifier from the returned records for the same host. If no process monitoring task is configured, call [CreateMonitoringAgentProcess](https://www.alibabacloud.com/help/en/cms/cloudmonitor-1-0/developer-reference/api-cms-2019-01-01-createmonitoringagentprocess) to create one first. A process name alone does not indicate that a corresponding monitoring configuration exists.
     *
     * @param request - DeleteMonitoringAgentProcessRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMonitoringAgentProcessResponse
     *
     * @param DeleteMonitoringAgentProcessRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DeleteMonitoringAgentProcessResponse
     */
    public function deleteMonitoringAgentProcessWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        if (null !== $request->processId) {
            @$query['ProcessId'] = $request->processId;
        }

        if (null !== $request->processName) {
            @$query['ProcessName'] = $request->processName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMonitoringAgentProcess',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteMonitoringAgentProcessResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified process monitoring task on a specified host.
     *
     * @remarks
     * Before deleting a process monitoring task, call [DescribeMonitoringAgentProcesses](https://www.alibabacloud.com/help/en/cms/cloudmonitor-1-0/developer-reference/api-cms-2019-01-01-describemonitoringagentprocesses) to query the configured process monitoring tasks for the target `InstanceId` and obtain the process identifier from the returned records for the same host. If no process monitoring task is configured, call [CreateMonitoringAgentProcess](https://www.alibabacloud.com/help/en/cms/cloudmonitor-1-0/developer-reference/api-cms-2019-01-01-createmonitoringagentprocess) to create one first. A process name alone does not indicate that a corresponding monitoring configuration exists.
     *
     * @param request - DeleteMonitoringAgentProcessRequest
     *
     * @returns DeleteMonitoringAgentProcessResponse
     *
     * @param DeleteMonitoringAgentProcessRequest $request
     *
     * @return DeleteMonitoringAgentProcessResponse
     */
    public function deleteMonitoringAgentProcess($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteMonitoringAgentProcessWithOptions($request, $runtime);
    }

    /**
     * Deletes a specified resource report task based on the task UUID. The API rejects the deletion if the task is running or has succeeded.
     *
     * @param request - DeleteResourceReportTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteResourceReportTaskResponse
     *
     * @param DeleteResourceReportTaskRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteResourceReportTaskResponse
     */
    public function deleteResourceReportTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->reportTaskUuid) {
            @$query['ReportTaskUuid'] = $request->reportTaskUuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteResourceReportTask',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteResourceReportTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified resource report task based on the task UUID. The API rejects the deletion if the task is running or has succeeded.
     *
     * @param request - DeleteResourceReportTaskRequest
     *
     * @returns DeleteResourceReportTaskResponse
     *
     * @param DeleteResourceReportTaskRequest $request
     *
     * @return DeleteResourceReportTaskResponse
     */
    public function deleteResourceReportTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteResourceReportTaskWithOptions($request, $runtime);
    }

    /**
     * Deletes site monitoring tasks.
     *
     * @remarks
     * This operation manages existing site monitoring tasks. Call [DescribeSiteMonitorList](https://www.alibabacloud.com/help/en/cms/cloudmonitor-1-0/developer-reference/api-cms-2019-01-01-describesitemonitorlist) to query the tasks within the target account and obtain the `TaskId`. If no tasks exist, use CreateSiteMonitor to create one. Before creating a task, call [DescribeMonitorResourceQuotaAttribute](https://www.alibabacloud.com/help/en/cms/cloudmonitor-1-0/developer-reference/api-cms-2019-01-01-describemonitorresourcequotaattribute) to verify the quota and usage of `ResourceQuota.SiteMonitorTask` and the `SuitInfo` plan information. If the available quota is insufficient, adjust the plan or quota first.
     *
     * @param request - DeleteSiteMonitorsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSiteMonitorsResponse
     *
     * @param DeleteSiteMonitorsRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteSiteMonitorsResponse
     */
    public function deleteSiteMonitorsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->isDeleteAlarms) {
            @$query['IsDeleteAlarms'] = $request->isDeleteAlarms;
        }

        if (null !== $request->taskIds) {
            @$query['TaskIds'] = $request->taskIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteSiteMonitors',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteSiteMonitorsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes site monitoring tasks.
     *
     * @remarks
     * This operation manages existing site monitoring tasks. Call [DescribeSiteMonitorList](https://www.alibabacloud.com/help/en/cms/cloudmonitor-1-0/developer-reference/api-cms-2019-01-01-describesitemonitorlist) to query the tasks within the target account and obtain the `TaskId`. If no tasks exist, use CreateSiteMonitor to create one. Before creating a task, call [DescribeMonitorResourceQuotaAttribute](https://www.alibabacloud.com/help/en/cms/cloudmonitor-1-0/developer-reference/api-cms-2019-01-01-describemonitorresourcequotaattribute) to verify the quota and usage of `ResourceQuota.SiteMonitorTask` and the `SuitInfo` plan information. If the available quota is insufficient, adjust the plan or quota first.
     *
     * @param request - DeleteSiteMonitorsRequest
     *
     * @returns DeleteSiteMonitorsResponse
     *
     * @param DeleteSiteMonitorsRequest $request
     *
     * @return DeleteSiteMonitorsResponse
     */
    public function deleteSiteMonitors($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteSiteMonitorsWithOptions($request, $runtime);
    }

    /**
     * Deletes a registered third-party cloud access configuration in CloudMonitor. The deletion fails if the configuration is still referenced by data access tasks of other cloud providers.
     *
     * @param request - DeleteUserCloudAccessRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteUserCloudAccessResponse
     *
     * @param DeleteUserCloudAccessRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteUserCloudAccessResponse
     */
    public function deleteUserCloudAccessWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->cloudAccessId) {
            @$query['CloudAccessId'] = $request->cloudAccessId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteUserCloudAccess',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DeleteUserCloudAccessResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a registered third-party cloud access configuration in CloudMonitor. The deletion fails if the configuration is still referenced by data access tasks of other cloud providers.
     *
     * @param request - DeleteUserCloudAccessRequest
     *
     * @returns DeleteUserCloudAccessResponse
     *
     * @param DeleteUserCloudAccessRequest $request
     *
     * @return DeleteUserCloudAccessResponse
     */
    public function deleteUserCloudAccess($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->deleteUserCloudAccessWithOptions($request, $runtime);
    }

    /**
     * Queries initiative alert rules.
     *
     * @param request - DescribeActiveMetricRuleListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeActiveMetricRuleListResponse
     *
     * @param DescribeActiveMetricRuleListRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeActiveMetricRuleListResponse
     */
    public function describeActiveMetricRuleListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeActiveMetricRuleList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeActiveMetricRuleListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries initiative alert rules.
     *
     * @param request - DescribeActiveMetricRuleListRequest
     *
     * @returns DescribeActiveMetricRuleListResponse
     *
     * @param DescribeActiveMetricRuleListRequest $request
     *
     * @return DescribeActiveMetricRuleListResponse
     */
    public function describeActiveMetricRuleList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeActiveMetricRuleListWithOptions($request, $runtime);
    }

    /**
     * Queries historical alerts.
     *
     * @remarks
     * This API operation is no longer maintained. We recommend that you call the [DescribeAlertLogList](https://help.aliyun.com/document_detail/201087.html) operation.
     *
     * @deprecated openAPI DescribeAlertHistoryList is deprecated, please use Cms::2019-01-01::DescribeAlertLogList instead
     *
     * @param request - DescribeAlertHistoryListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAlertHistoryListResponse
     *
     * @param DescribeAlertHistoryListRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeAlertHistoryListResponse
     */
    public function describeAlertHistoryListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ascending) {
            @$query['Ascending'] = $request->ascending;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->page) {
            @$query['Page'] = $request->page;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->ruleId) {
            @$query['RuleId'] = $request->ruleId;
        }

        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->state) {
            @$query['State'] = $request->state;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAlertHistoryList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAlertHistoryListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Queries historical alerts.
     *
     * @remarks
     * This API operation is no longer maintained. We recommend that you call the [DescribeAlertLogList](https://help.aliyun.com/document_detail/201087.html) operation.
     *
     * @deprecated openAPI DescribeAlertHistoryList is deprecated, please use Cms::2019-01-01::DescribeAlertLogList instead
     *
     * @param request - DescribeAlertHistoryListRequest
     *
     * @returns DescribeAlertHistoryListResponse
     *
     * @param DescribeAlertHistoryListRequest $request
     *
     * @return DescribeAlertHistoryListResponse
     */
    public function describeAlertHistoryList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAlertHistoryListWithOptions($request, $runtime);
    }

    /**
     * Queries the alert history statistics.
     *
     * @remarks
     * This operation queries only the alert history within the last year.
     * This topic provides an example of querying the alert history statistics of Elastic Compute Service (ECS) by the `product` dimension of cloud services.
     *
     * @param request - DescribeAlertLogCountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAlertLogCountResponse
     *
     * @param DescribeAlertLogCountRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeAlertLogCountResponse
     */
    public function describeAlertLogCountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactGroup) {
            @$query['ContactGroup'] = $request->contactGroup;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->eventType) {
            @$query['EventType'] = $request->eventType;
        }

        if (null !== $request->groupBy) {
            @$query['GroupBy'] = $request->groupBy;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->lastMin) {
            @$query['LastMin'] = $request->lastMin;
        }

        if (null !== $request->level) {
            @$query['Level'] = $request->level;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        if (null !== $request->ruleId) {
            @$query['RuleId'] = $request->ruleId;
        }

        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        if (null !== $request->searchKey) {
            @$query['SearchKey'] = $request->searchKey;
        }

        if (null !== $request->sendStatus) {
            @$query['SendStatus'] = $request->sendStatus;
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
            'action' => 'DescribeAlertLogCount',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAlertLogCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the alert history statistics.
     *
     * @remarks
     * This operation queries only the alert history within the last year.
     * This topic provides an example of querying the alert history statistics of Elastic Compute Service (ECS) by the `product` dimension of cloud services.
     *
     * @param request - DescribeAlertLogCountRequest
     *
     * @returns DescribeAlertLogCountResponse
     *
     * @param DescribeAlertLogCountRequest $request
     *
     * @return DescribeAlertLogCountResponse
     */
    public function describeAlertLogCount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAlertLogCountWithOptions($request, $runtime);
    }

    /**
     * Queries the histogram list of alert history.
     *
     * @remarks
     * This topic provides an example of querying the histogram list of alert history for Elastic Compute Service (ECS) based on the `product` dimension.
     *
     * @param request - DescribeAlertLogHistogramRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAlertLogHistogramResponse
     *
     * @param DescribeAlertLogHistogramRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeAlertLogHistogramResponse
     */
    public function describeAlertLogHistogramWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactGroup) {
            @$query['ContactGroup'] = $request->contactGroup;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->eventType) {
            @$query['EventType'] = $request->eventType;
        }

        if (null !== $request->groupBy) {
            @$query['GroupBy'] = $request->groupBy;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->lastMin) {
            @$query['LastMin'] = $request->lastMin;
        }

        if (null !== $request->level) {
            @$query['Level'] = $request->level;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        if (null !== $request->ruleId) {
            @$query['RuleId'] = $request->ruleId;
        }

        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        if (null !== $request->searchKey) {
            @$query['SearchKey'] = $request->searchKey;
        }

        if (null !== $request->sendStatus) {
            @$query['SendStatus'] = $request->sendStatus;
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
            'action' => 'DescribeAlertLogHistogram',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAlertLogHistogramResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the histogram list of alert history.
     *
     * @remarks
     * This topic provides an example of querying the histogram list of alert history for Elastic Compute Service (ECS) based on the `product` dimension.
     *
     * @param request - DescribeAlertLogHistogramRequest
     *
     * @returns DescribeAlertLogHistogramResponse
     *
     * @param DescribeAlertLogHistogramRequest $request
     *
     * @return DescribeAlertLogHistogramResponse
     */
    public function describeAlertLogHistogram($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAlertLogHistogramWithOptions($request, $runtime);
    }

    /**
     * Queries the alert history.
     *
     * @remarks
     * This operation queries only the alert history within the last year.
     * This topic provides an example to query the alert history of Elastic Compute Service (ECS) servers by the `product` dimension of the Alibaba Cloud service.
     *
     * @param request - DescribeAlertLogListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAlertLogListResponse
     *
     * @param DescribeAlertLogListRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeAlertLogListResponse
     */
    public function describeAlertLogListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactGroup) {
            @$query['ContactGroup'] = $request->contactGroup;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->eventType) {
            @$query['EventType'] = $request->eventType;
        }

        if (null !== $request->groupBy) {
            @$query['GroupBy'] = $request->groupBy;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->lastMin) {
            @$query['LastMin'] = $request->lastMin;
        }

        if (null !== $request->level) {
            @$query['Level'] = $request->level;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        if (null !== $request->ruleId) {
            @$query['RuleId'] = $request->ruleId;
        }

        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        if (null !== $request->searchKey) {
            @$query['SearchKey'] = $request->searchKey;
        }

        if (null !== $request->sendStatus) {
            @$query['SendStatus'] = $request->sendStatus;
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
            'action' => 'DescribeAlertLogList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAlertLogListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the alert history.
     *
     * @remarks
     * This operation queries only the alert history within the last year.
     * This topic provides an example to query the alert history of Elastic Compute Service (ECS) servers by the `product` dimension of the Alibaba Cloud service.
     *
     * @param request - DescribeAlertLogListRequest
     *
     * @returns DescribeAlertLogListResponse
     *
     * @param DescribeAlertLogListRequest $request
     *
     * @return DescribeAlertLogListResponse
     */
    public function describeAlertLogList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAlertLogListWithOptions($request, $runtime);
    }

    /**
     * Queries association records by alert rule name to retrieve the corresponding notification policy UUID.
     *
     * @param request - DescribeAlertStrategyRelationAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAlertStrategyRelationAttributeResponse
     *
     * @param DescribeAlertStrategyRelationAttributeRequest $request
     * @param RuntimeOptions                                $runtime
     *
     * @return DescribeAlertStrategyRelationAttributeResponse
     */
    public function describeAlertStrategyRelationAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alertName) {
            @$query['AlertName'] = $request->alertName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAlertStrategyRelationAttribute',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAlertStrategyRelationAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries association records by alert rule name to retrieve the corresponding notification policy UUID.
     *
     * @param request - DescribeAlertStrategyRelationAttributeRequest
     *
     * @returns DescribeAlertStrategyRelationAttributeResponse
     *
     * @param DescribeAlertStrategyRelationAttributeRequest $request
     *
     * @return DescribeAlertStrategyRelationAttributeResponse
     */
    public function describeAlertStrategyRelationAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAlertStrategyRelationAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries the resources that are triggering alerts for a specified alert rule.
     *
     * @remarks
     * This topic provides an example of configuring a threshold-based alert rule for the `cpu_total` metric of the instance `i-uf6j91r34rnwawoo****` in the `acs_ecs_dashboard` namespace of Elastic Compute Service (ECS). The alert contact group is `ECS_Group`, the alert rule name is `test123`, the alert rule ID is `a151cd6023eacee2f0978e03863cc1697c89508****`, the statistical method for the Critical level is `Average`, the comparison operator is `GreaterThanOrEqualToThreshold`, the threshold is `90`, and the number of alert retries is `3`.
     * > 2024-08-15: Added Statistics validation. The statistical value must be the Statistics value corresponding to the metric. For more information about how to obtain the value of this parameter, see [Alibaba Cloud service metrics](https://www.alibabacloud.com/help/en/cms/support/appendix-1-metrics).
     *
     * @param request - DescribeAlertingMetricRuleResourcesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeAlertingMetricRuleResourcesResponse
     *
     * @param DescribeAlertingMetricRuleResourcesRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return DescribeAlertingMetricRuleResourcesResponse
     */
    public function describeAlertingMetricRuleResourcesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeAlertingMetricRuleResources',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeAlertingMetricRuleResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the resources that are triggering alerts for a specified alert rule.
     *
     * @remarks
     * This topic provides an example of configuring a threshold-based alert rule for the `cpu_total` metric of the instance `i-uf6j91r34rnwawoo****` in the `acs_ecs_dashboard` namespace of Elastic Compute Service (ECS). The alert contact group is `ECS_Group`, the alert rule name is `test123`, the alert rule ID is `a151cd6023eacee2f0978e03863cc1697c89508****`, the statistical method for the Critical level is `Average`, the comparison operator is `GreaterThanOrEqualToThreshold`, the threshold is `90`, and the number of alert retries is `3`.
     * > 2024-08-15: Added Statistics validation. The statistical value must be the Statistics value corresponding to the metric. For more information about how to obtain the value of this parameter, see [Alibaba Cloud service metrics](https://www.alibabacloud.com/help/en/cms/support/appendix-1-metrics).
     *
     * @param request - DescribeAlertingMetricRuleResourcesRequest
     *
     * @returns DescribeAlertingMetricRuleResourcesResponse
     *
     * @param DescribeAlertingMetricRuleResourcesRequest $request
     *
     * @return DescribeAlertingMetricRuleResourcesResponse
     */
    public function describeAlertingMetricRuleResources($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeAlertingMetricRuleResourcesWithOptions($request, $runtime);
    }

    /**
     * Queries alert contact groups.
     *
     * @param request - DescribeContactGroupListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeContactGroupListResponse
     *
     * @param DescribeContactGroupListRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeContactGroupListResponse
     */
    public function describeContactGroupListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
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
            'action' => 'DescribeContactGroupList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeContactGroupListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries alert contact groups.
     *
     * @param request - DescribeContactGroupListRequest
     *
     * @returns DescribeContactGroupListResponse
     *
     * @param DescribeContactGroupListRequest $request
     *
     * @return DescribeContactGroupListResponse
     */
    public function describeContactGroupList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeContactGroupListWithOptions($request, $runtime);
    }

    /**
     * Queries alert contacts.
     *
     * @param request - DescribeContactListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeContactListResponse
     *
     * @param DescribeContactListRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeContactListResponse
     */
    public function describeContactListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->chanelType) {
            @$query['ChanelType'] = $request->chanelType;
        }

        if (null !== $request->chanelValue) {
            @$query['ChanelValue'] = $request->chanelValue;
        }

        if (null !== $request->contactName) {
            @$query['ContactName'] = $request->contactName;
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
            'action' => 'DescribeContactList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeContactListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries alert contacts.
     *
     * @param request - DescribeContactListRequest
     *
     * @returns DescribeContactListResponse
     *
     * @param DescribeContactListRequest $request
     *
     * @return DescribeContactListResponse
     */
    public function describeContactList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeContactListWithOptions($request, $runtime);
    }

    /**
     * Queries the alert contacts in an alert contact group.
     *
     * @param request - DescribeContactListByContactGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeContactListByContactGroupResponse
     *
     * @param DescribeContactListByContactGroupRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return DescribeContactListByContactGroupResponse
     */
    public function describeContactListByContactGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactGroupName) {
            @$query['ContactGroupName'] = $request->contactGroupName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeContactListByContactGroup',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeContactListByContactGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the alert contacts in an alert contact group.
     *
     * @param request - DescribeContactListByContactGroupRequest
     *
     * @returns DescribeContactListByContactGroupResponse
     *
     * @param DescribeContactListByContactGroupRequest $request
     *
     * @return DescribeContactListByContactGroupResponse
     */
    public function describeContactListByContactGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeContactListByContactGroupWithOptions($request, $runtime);
    }

    /**
     * Queries the details of custom events.
     *
     * @param request - DescribeCustomEventAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCustomEventAttributeResponse
     *
     * @param DescribeCustomEventAttributeRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeCustomEventAttributeResponse
     */
    public function describeCustomEventAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->eventId) {
            @$query['EventId'] = $request->eventId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->searchKeywords) {
            @$query['SearchKeywords'] = $request->searchKeywords;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCustomEventAttribute',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCustomEventAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of custom events.
     *
     * @param request - DescribeCustomEventAttributeRequest
     *
     * @returns DescribeCustomEventAttributeResponse
     *
     * @param DescribeCustomEventAttributeRequest $request
     *
     * @return DescribeCustomEventAttributeResponse
     */
    public function describeCustomEventAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCustomEventAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries the statistics of custom events.
     *
     * @remarks
     * >This API operation counts the number of custom events for each Alibaba Cloud service.
     *
     * @param request - DescribeCustomEventCountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCustomEventCountResponse
     *
     * @param DescribeCustomEventCountRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeCustomEventCountResponse
     */
    public function describeCustomEventCountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->eventId) {
            @$query['EventId'] = $request->eventId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->searchKeywords) {
            @$query['SearchKeywords'] = $request->searchKeywords;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCustomEventCount',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCustomEventCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the statistics of custom events.
     *
     * @remarks
     * >This API operation counts the number of custom events for each Alibaba Cloud service.
     *
     * @param request - DescribeCustomEventCountRequest
     *
     * @returns DescribeCustomEventCountResponse
     *
     * @param DescribeCustomEventCountRequest $request
     *
     * @return DescribeCustomEventCountResponse
     */
    public function describeCustomEventCount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCustomEventCountWithOptions($request, $runtime);
    }

    /**
     * Queries the time-segmented count distribution of custom reported events.
     *
     * @param request - DescribeCustomEventHistogramRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCustomEventHistogramResponse
     *
     * @param DescribeCustomEventHistogramRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeCustomEventHistogramResponse
     */
    public function describeCustomEventHistogramWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->eventId) {
            @$query['EventId'] = $request->eventId;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->level) {
            @$query['Level'] = $request->level;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->searchKeywords) {
            @$query['SearchKeywords'] = $request->searchKeywords;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeCustomEventHistogram',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCustomEventHistogramResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the time-segmented count distribution of custom reported events.
     *
     * @param request - DescribeCustomEventHistogramRequest
     *
     * @returns DescribeCustomEventHistogramResponse
     *
     * @param DescribeCustomEventHistogramRequest $request
     *
     * @return DescribeCustomEventHistogramResponse
     */
    public function describeCustomEventHistogram($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCustomEventHistogramWithOptions($request, $runtime);
    }

    /**
     * Queries the reported monitoring data.
     *
     * @remarks
     * > You can call the DescribeMetricList operation to query the metrics of cloud services. For more information, see [DescribeMetricList](https://help.aliyun.com/document_detail/51936.html).
     *
     * @param request - DescribeCustomMetricListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeCustomMetricListResponse
     *
     * @param DescribeCustomMetricListRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeCustomMetricListResponse
     */
    public function describeCustomMetricListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dimension) {
            @$query['Dimension'] = $request->dimension;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->md5) {
            @$query['Md5'] = $request->md5;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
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
            'action' => 'DescribeCustomMetricList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeCustomMetricListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the reported monitoring data.
     *
     * @remarks
     * > You can call the DescribeMetricList operation to query the metrics of cloud services. For more information, see [DescribeMetricList](https://help.aliyun.com/document_detail/51936.html).
     *
     * @param request - DescribeCustomMetricListRequest
     *
     * @returns DescribeCustomMetricListResponse
     *
     * @param DescribeCustomMetricListRequest $request
     *
     * @return DescribeCustomMetricListResponse
     */
    public function describeCustomMetricList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeCustomMetricListWithOptions($request, $runtime);
    }

    /**
     * Queries the list of dynamic tag rules.
     *
     * @remarks
     * This topic provides an example of querying the rule list for the tag key `tagkey1`. The response shows that two rules exist, and their rule IDs are `1536df65-a719-429d-8813-73cc40d7****` and `56e8cebb-b3d7-4a91-9880-78a8c84f****`.
     *
     * @param request - DescribeDynamicTagRuleListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeDynamicTagRuleListResponse
     *
     * @param DescribeDynamicTagRuleListRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeDynamicTagRuleListResponse
     */
    public function describeDynamicTagRuleListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dynamicTagRuleId) {
            @$query['DynamicTagRuleId'] = $request->dynamicTagRuleId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->tagKey) {
            @$query['TagKey'] = $request->tagKey;
        }

        if (null !== $request->tagRegionId) {
            @$query['TagRegionId'] = $request->tagRegionId;
        }

        if (null !== $request->tagValue) {
            @$query['TagValue'] = $request->tagValue;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeDynamicTagRuleList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeDynamicTagRuleListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of dynamic tag rules.
     *
     * @remarks
     * This topic provides an example of querying the rule list for the tag key `tagkey1`. The response shows that two rules exist, and their rule IDs are `1536df65-a719-429d-8813-73cc40d7****` and `56e8cebb-b3d7-4a91-9880-78a8c84f****`.
     *
     * @param request - DescribeDynamicTagRuleListRequest
     *
     * @returns DescribeDynamicTagRuleListResponse
     *
     * @param DescribeDynamicTagRuleListRequest $request
     *
     * @return DescribeDynamicTagRuleListResponse
     */
    public function describeDynamicTagRuleList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeDynamicTagRuleListWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a specified event-triggered alert rule by calling the DescribeEventRuleAttribute operation.
     *
     * @remarks
     * This topic provides an example on how to query the details of the event-triggered alert rule `testRule`.
     *
     * @param request - DescribeEventRuleAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeEventRuleAttributeResponse
     *
     * @param DescribeEventRuleAttributeRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeEventRuleAttributeResponse
     */
    public function describeEventRuleAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        if (null !== $request->silenceTime) {
            @$query['SilenceTime'] = $request->silenceTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeEventRuleAttribute',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeEventRuleAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a specified event-triggered alert rule by calling the DescribeEventRuleAttribute operation.
     *
     * @remarks
     * This topic provides an example on how to query the details of the event-triggered alert rule `testRule`.
     *
     * @param request - DescribeEventRuleAttributeRequest
     *
     * @returns DescribeEventRuleAttributeResponse
     *
     * @param DescribeEventRuleAttributeRequest $request
     *
     * @return DescribeEventRuleAttributeResponse
     */
    public function describeEventRuleAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeEventRuleAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries event-triggered alert rules.
     *
     * @param request - DescribeEventRuleListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeEventRuleListResponse
     *
     * @param DescribeEventRuleListRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeEventRuleListResponse
     */
    public function describeEventRuleListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->isEnable) {
            @$query['IsEnable'] = $request->isEnable;
        }

        if (null !== $request->namePrefix) {
            @$query['NamePrefix'] = $request->namePrefix;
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
            'action' => 'DescribeEventRuleList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeEventRuleListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries event-triggered alert rules.
     *
     * @param request - DescribeEventRuleListRequest
     *
     * @returns DescribeEventRuleListResponse
     *
     * @param DescribeEventRuleListRequest $request
     *
     * @return DescribeEventRuleListResponse
     */
    public function describeEventRuleList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeEventRuleListWithOptions($request, $runtime);
    }

    /**
     * Queries the list of event-triggered alert rules.
     *
     * @remarks
     * This topic provides an example to query the details of the event-triggered alert rule `testRule`.
     *
     * @param request - DescribeEventRuleTargetListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeEventRuleTargetListResponse
     *
     * @param DescribeEventRuleTargetListRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeEventRuleTargetListResponse
     */
    public function describeEventRuleTargetListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeEventRuleTargetList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeEventRuleTargetListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of event-triggered alert rules.
     *
     * @remarks
     * This topic provides an example to query the details of the event-triggered alert rule `testRule`.
     *
     * @param request - DescribeEventRuleTargetListRequest
     *
     * @returns DescribeEventRuleTargetListResponse
     *
     * @param DescribeEventRuleTargetListRequest $request
     *
     * @return DescribeEventRuleTargetListResponse
     */
    public function describeEventRuleTargetList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeEventRuleTargetListWithOptions($request, $runtime);
    }

    /**
     * Queries the monitoring data export list.
     *
     * @deprecated OpenAPI DescribeExporterOutputList is deprecated
     *
     * @param request - DescribeExporterOutputListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeExporterOutputListResponse
     *
     * @param DescribeExporterOutputListRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeExporterOutputListResponse
     */
    public function describeExporterOutputListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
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
            'action' => 'DescribeExporterOutputList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeExporterOutputListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Queries the monitoring data export list.
     *
     * @deprecated OpenAPI DescribeExporterOutputList is deprecated
     *
     * @param request - DescribeExporterOutputListRequest
     *
     * @returns DescribeExporterOutputListResponse
     *
     * @param DescribeExporterOutputListRequest $request
     *
     * @return DescribeExporterOutputListResponse
     */
    public function describeExporterOutputList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeExporterOutputListWithOptions($request, $runtime);
    }

    /**
     * Queries the list of data export rules.
     *
     * @remarks
     * This topic provides an example that queries all alert rules in the alert rule list of the current Alibaba Cloud account. The response shows that the alert rule list contains only one alert rule named `Rule_01` with the ID `applyTemplate344cfd42-0f32-4fd6-805a-88d7908a****`.
     *
     * @deprecated OpenAPI DescribeExporterRuleList is deprecated
     *
     * @param request - DescribeExporterRuleListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeExporterRuleListResponse
     *
     * @param DescribeExporterRuleListRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeExporterRuleListResponse
     */
    public function describeExporterRuleListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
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
            'action' => 'DescribeExporterRuleList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeExporterRuleListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Queries the list of data export rules.
     *
     * @remarks
     * This topic provides an example that queries all alert rules in the alert rule list of the current Alibaba Cloud account. The response shows that the alert rule list contains only one alert rule named `Rule_01` with the ID `applyTemplate344cfd42-0f32-4fd6-805a-88d7908a****`.
     *
     * @deprecated OpenAPI DescribeExporterRuleList is deprecated
     *
     * @param request - DescribeExporterRuleListRequest
     *
     * @returns DescribeExporterRuleListResponse
     *
     * @param DescribeExporterRuleListRequest $request
     *
     * @return DescribeExporterRuleListResponse
     */
    public function describeExporterRuleList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeExporterRuleListWithOptions($request, $runtime);
    }

    /**
     * Queries the process monitoring tasks for an application group.
     *
     * @remarks
     * You can create a process monitoring task to monitor all or the specified Elastic Compute Service (ECS) instances in an application group and configure alert rules for the process monitoring task.
     *
     * @param request - DescribeGroupMonitoringAgentProcessRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeGroupMonitoringAgentProcessResponse
     *
     * @param DescribeGroupMonitoringAgentProcessRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return DescribeGroupMonitoringAgentProcessResponse
     */
    public function describeGroupMonitoringAgentProcessWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->processName) {
            @$query['ProcessName'] = $request->processName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeGroupMonitoringAgentProcess',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeGroupMonitoringAgentProcessResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the process monitoring tasks for an application group.
     *
     * @remarks
     * You can create a process monitoring task to monitor all or the specified Elastic Compute Service (ECS) instances in an application group and configure alert rules for the process monitoring task.
     *
     * @param request - DescribeGroupMonitoringAgentProcessRequest
     *
     * @returns DescribeGroupMonitoringAgentProcessResponse
     *
     * @param DescribeGroupMonitoringAgentProcessRequest $request
     *
     * @return DescribeGroupMonitoringAgentProcessResponse
     */
    public function describeGroupMonitoringAgentProcess($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeGroupMonitoringAgentProcessWithOptions($request, $runtime);
    }

    /**
     * Queries the list of availability monitoring tasks.
     *
     * @remarks
     * This topic provides an example on how to query the list of availability monitoring tasks for the current account. The response shows that the current account has one availability monitoring task record `ecs_instance`.
     *
     * @param request - DescribeHostAvailabilityListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeHostAvailabilityListResponse
     *
     * @param DescribeHostAvailabilityListRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeHostAvailabilityListResponse
     */
    public function describeHostAvailabilityListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->ids) {
            @$query['Ids'] = $request->ids;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->taskName) {
            @$query['TaskName'] = $request->taskName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeHostAvailabilityList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeHostAvailabilityListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of availability monitoring tasks.
     *
     * @remarks
     * This topic provides an example on how to query the list of availability monitoring tasks for the current account. The response shows that the current account has one availability monitoring task record `ecs_instance`.
     *
     * @param request - DescribeHostAvailabilityListRequest
     *
     * @returns DescribeHostAvailabilityListResponse
     *
     * @param DescribeHostAvailabilityListRequest $request
     *
     * @return DescribeHostAvailabilityListResponse
     */
    public function describeHostAvailabilityList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeHostAvailabilityListWithOptions($request, $runtime);
    }

    /**
     * Queries the monitoring data in a namespace.
     *
     * @remarks
     * ## [](#)Prerequisites
     * Hybrid Cloud Monitoring is activated. For more information, see [Activate Hybrid Cloud Monitoring](https://help.aliyun.com/document_detail/250773.html).
     * ## [](#)Limits
     * The size of monitoring data that is returned in each call cannot exceed 1.5 MB. If the returned data reaches the upper limit, the query fails. You must reset the query conditions.
     * ## [](#)Operation description
     * This topic provides an example to show how to query the monitoring data of the `AliyunEcs_cpu_total` metric in the `default-aliyun` namespace from `1653804865` (14:14:25 on May 29, 2022) to `1653805225` (14:20:25 on May 29, 2022).
     *
     * @param request - DescribeHybridMonitorDataListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeHybridMonitorDataListResponse
     *
     * @param DescribeHybridMonitorDataListRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeHybridMonitorDataListResponse
     */
    public function describeHybridMonitorDataListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->end) {
            @$query['End'] = $request->end;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->promSQL) {
            @$query['PromSQL'] = $request->promSQL;
        }

        if (null !== $request->start) {
            @$query['Start'] = $request->start;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeHybridMonitorDataList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeHybridMonitorDataListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the monitoring data in a namespace.
     *
     * @remarks
     * ## [](#)Prerequisites
     * Hybrid Cloud Monitoring is activated. For more information, see [Activate Hybrid Cloud Monitoring](https://help.aliyun.com/document_detail/250773.html).
     * ## [](#)Limits
     * The size of monitoring data that is returned in each call cannot exceed 1.5 MB. If the returned data reaches the upper limit, the query fails. You must reset the query conditions.
     * ## [](#)Operation description
     * This topic provides an example to show how to query the monitoring data of the `AliyunEcs_cpu_total` metric in the `default-aliyun` namespace from `1653804865` (14:14:25 on May 29, 2022) to `1653805225` (14:20:25 on May 29, 2022).
     *
     * @param request - DescribeHybridMonitorDataListRequest
     *
     * @returns DescribeHybridMonitorDataListResponse
     *
     * @param DescribeHybridMonitorDataListRequest $request
     *
     * @return DescribeHybridMonitorDataListResponse
     */
    public function describeHybridMonitorDataList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeHybridMonitorDataListWithOptions($request, $runtime);
    }

    /**
     * Queries a list of namespaces and the details of their data sources.
     *
     * @remarks
     * This example shows how to query all namespaces that belong to the current account. The response indicates that only one namespace, `aliyun-test`, exists.
     *
     * @param request - DescribeHybridMonitorNamespaceListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeHybridMonitorNamespaceListResponse
     *
     * @param DescribeHybridMonitorNamespaceListRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return DescribeHybridMonitorNamespaceListResponse
     */
    public function describeHybridMonitorNamespaceListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->showTaskStatistic) {
            @$query['ShowTaskStatistic'] = $request->showTaskStatistic;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeHybridMonitorNamespaceList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeHybridMonitorNamespaceListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of namespaces and the details of their data sources.
     *
     * @remarks
     * This example shows how to query all namespaces that belong to the current account. The response indicates that only one namespace, `aliyun-test`, exists.
     *
     * @param request - DescribeHybridMonitorNamespaceListRequest
     *
     * @returns DescribeHybridMonitorNamespaceListResponse
     *
     * @param DescribeHybridMonitorNamespaceListRequest $request
     *
     * @return DescribeHybridMonitorNamespaceListResponse
     */
    public function describeHybridMonitorNamespaceList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeHybridMonitorNamespaceListWithOptions($request, $runtime);
    }

    /**
     * Queries the list of Logstore groups by calling the DescribeHybridMonitorSLSGroup operation.
     *
     * @remarks
     * This topic provides an example of how to query all Logstore groups in the current account. The response shows that the current account has two Logstore groups: `Logstore_test` and `Logstore_aliyun`.
     *
     * @param request - DescribeHybridMonitorSLSGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeHybridMonitorSLSGroupResponse
     *
     * @param DescribeHybridMonitorSLSGroupRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeHybridMonitorSLSGroupResponse
     */
    public function describeHybridMonitorSLSGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->SLSGroupName) {
            @$query['SLSGroupName'] = $request->SLSGroupName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeHybridMonitorSLSGroup',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeHybridMonitorSLSGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of Logstore groups by calling the DescribeHybridMonitorSLSGroup operation.
     *
     * @remarks
     * This topic provides an example of how to query all Logstore groups in the current account. The response shows that the current account has two Logstore groups: `Logstore_test` and `Logstore_aliyun`.
     *
     * @param request - DescribeHybridMonitorSLSGroupRequest
     *
     * @returns DescribeHybridMonitorSLSGroupResponse
     *
     * @param DescribeHybridMonitorSLSGroupRequest $request
     *
     * @return DescribeHybridMonitorSLSGroupResponse
     */
    public function describeHybridMonitorSLSGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeHybridMonitorSLSGroupWithOptions($request, $runtime);
    }

    /**
     * Queries the list of data import tasks.
     *
     * @remarks
     * This topic provides an example of querying all data import tasks under the current account. The response shows that there is only one data import task named aliyun_task under the current account.
     *
     * @param request - DescribeHybridMonitorTaskListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeHybridMonitorTaskListResponse
     *
     * @param DescribeHybridMonitorTaskListRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeHybridMonitorTaskListResponse
     */
    public function describeHybridMonitorTaskListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->includeAliyunTask) {
            @$query['IncludeAliyunTask'] = $request->includeAliyunTask;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->targetUserId) {
            @$query['TargetUserId'] = $request->targetUserId;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->taskType) {
            @$query['TaskType'] = $request->taskType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeHybridMonitorTaskList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeHybridMonitorTaskListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of data import tasks.
     *
     * @remarks
     * This topic provides an example of querying all data import tasks under the current account. The response shows that there is only one data import task named aliyun_task under the current account.
     *
     * @param request - DescribeHybridMonitorTaskListRequest
     *
     * @returns DescribeHybridMonitorTaskListResponse
     *
     * @param DescribeHybridMonitorTaskListRequest $request
     *
     * @return DescribeHybridMonitorTaskListResponse
     */
    public function describeHybridMonitorTaskList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeHybridMonitorTaskListWithOptions($request, $runtime);
    }

    /**
     * Performs a paging query on instances protected by an intelligent protection task. You can filter the instances by task ID, instance ID, and protection type, and retrieve the protection status of each instance.
     *
     * @param request - DescribeIntelligentGuardTaskInstanceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeIntelligentGuardTaskInstanceResponse
     *
     * @param DescribeIntelligentGuardTaskInstanceRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return DescribeIntelligentGuardTaskInstanceResponse
     */
    public function describeIntelligentGuardTaskInstanceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->guardType) {
            @$query['GuardType'] = $request->guardType;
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

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeIntelligentGuardTaskInstance',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeIntelligentGuardTaskInstanceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Performs a paging query on instances protected by an intelligent protection task. You can filter the instances by task ID, instance ID, and protection type, and retrieve the protection status of each instance.
     *
     * @param request - DescribeIntelligentGuardTaskInstanceRequest
     *
     * @returns DescribeIntelligentGuardTaskInstanceResponse
     *
     * @param DescribeIntelligentGuardTaskInstanceRequest $request
     *
     * @return DescribeIntelligentGuardTaskInstanceResponse
     */
    public function describeIntelligentGuardTaskInstance($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeIntelligentGuardTaskInstanceWithOptions($request, $runtime);
    }

    /**
     * Queries a Log Monitoring task.
     *
     * @remarks
     * 调用前可使用 [DescribeMonitorResourceQuotaAttribute](https://help.aliyun.com/zh/cms/cloudmonitor-1-0/developer-reference/api-cms-2019-01-01-describemonitorresourcequotaattribute) 查询当前账号的 `ResourceQuota.LogMonitor` 配额和 `SuitInfo` 套餐信息。创建日志监控前应确认当前配额允许继续创建；配额不足时先调整套餐或配额。 本接口查询已有日志监控：先通过 PutLogMonitor 创建，再通过 DescribeLogMonitorList 查询有效的 MetricName，使用该名称读取属性。
     *
     * @param request - DescribeLogMonitorAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeLogMonitorAttributeResponse
     *
     * @param DescribeLogMonitorAttributeRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeLogMonitorAttributeResponse
     */
    public function describeLogMonitorAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeLogMonitorAttribute',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeLogMonitorAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a Log Monitoring task.
     *
     * @remarks
     * 调用前可使用 [DescribeMonitorResourceQuotaAttribute](https://help.aliyun.com/zh/cms/cloudmonitor-1-0/developer-reference/api-cms-2019-01-01-describemonitorresourcequotaattribute) 查询当前账号的 `ResourceQuota.LogMonitor` 配额和 `SuitInfo` 套餐信息。创建日志监控前应确认当前配额允许继续创建；配额不足时先调整套餐或配额。 本接口查询已有日志监控：先通过 PutLogMonitor 创建，再通过 DescribeLogMonitorList 查询有效的 MetricName，使用该名称读取属性。
     *
     * @param request - DescribeLogMonitorAttributeRequest
     *
     * @returns DescribeLogMonitorAttributeResponse
     *
     * @param DescribeLogMonitorAttributeRequest $request
     *
     * @return DescribeLogMonitorAttributeResponse
     */
    public function describeLogMonitorAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeLogMonitorAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries log monitoring metrics.
     *
     * @param request - DescribeLogMonitorListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeLogMonitorListResponse
     *
     * @param DescribeLogMonitorListRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeLogMonitorListResponse
     */
    public function describeLogMonitorListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->searchValue) {
            @$query['SearchValue'] = $request->searchValue;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeLogMonitorList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeLogMonitorListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries log monitoring metrics.
     *
     * @param request - DescribeLogMonitorListRequest
     *
     * @returns DescribeLogMonitorListResponse
     *
     * @param DescribeLogMonitorListRequest $request
     *
     * @return DescribeLogMonitorListResponse
     */
    public function describeLogMonitorList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeLogMonitorListWithOptions($request, $runtime);
    }

    /**
     * Queries the monitoring data of a metric for a cloud service.
     *
     * @remarks
     * ### [](#)Limits
     * - The total free quota is 1 million calls per month for the DescribeMetricLast, DescribeMetricList, DescribeMetricData, and DescribeMetricTop operations. If the free quota is used up and CloudMonitor Basic (pay-as-you-go) is not activated, these API operations can no longer be called as expected. If you have activated CloudMonitor Basic (pay-as-you-go), these API operations can still be called even if the free quota is used up. If the free quota is used up, you are automatically charged for the excess usage based on the pay-as-you-go billing method. For more information about how to activate CloudMonitor Basic (pay-as-you-go), see [Enable the pay-as-you-go billing method](https://common-buy.aliyun.com/?spm=a2c4g.11186623.0.0.6c8f3481IbSHgG\\&commodityCode=cms_basic_public_cn\\&from_biz_channel=help_bill).
     * - Each API operation can be called up to 10 times per second. An Alibaba Cloud account and the Resource Access Management (RAM) users within the account share the quota.
     * ### [](#)Description
     * > Different from [DescribeMetricList](https://help.aliyun.com/document_detail/51936.html), the DescribeMetricData operation provides statistical features. You can set the Dimension parameter to `{"instanceId": "i-abcdefgh12****"}` to aggregate all data of your Alibaba Cloud account.
     * This topic provides an example on how to query the monitoring data of the `cpu_idle` metric for Elastic Compute Service (ECS). The namespace of ECS is `acs_ecs_dashboard`.
     *
     * @param request - DescribeMetricDataRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMetricDataResponse
     *
     * @param DescribeMetricDataRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeMetricDataResponse
     */
    public function describeMetricDataWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dimensions) {
            @$query['Dimensions'] = $request->dimensions;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->express) {
            @$query['Express'] = $request->express;
        }

        if (null !== $request->length) {
            @$query['Length'] = $request->length;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMetricData',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMetricDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the monitoring data of a metric for a cloud service.
     *
     * @remarks
     * ### [](#)Limits
     * - The total free quota is 1 million calls per month for the DescribeMetricLast, DescribeMetricList, DescribeMetricData, and DescribeMetricTop operations. If the free quota is used up and CloudMonitor Basic (pay-as-you-go) is not activated, these API operations can no longer be called as expected. If you have activated CloudMonitor Basic (pay-as-you-go), these API operations can still be called even if the free quota is used up. If the free quota is used up, you are automatically charged for the excess usage based on the pay-as-you-go billing method. For more information about how to activate CloudMonitor Basic (pay-as-you-go), see [Enable the pay-as-you-go billing method](https://common-buy.aliyun.com/?spm=a2c4g.11186623.0.0.6c8f3481IbSHgG\\&commodityCode=cms_basic_public_cn\\&from_biz_channel=help_bill).
     * - Each API operation can be called up to 10 times per second. An Alibaba Cloud account and the Resource Access Management (RAM) users within the account share the quota.
     * ### [](#)Description
     * > Different from [DescribeMetricList](https://help.aliyun.com/document_detail/51936.html), the DescribeMetricData operation provides statistical features. You can set the Dimension parameter to `{"instanceId": "i-abcdefgh12****"}` to aggregate all data of your Alibaba Cloud account.
     * This topic provides an example on how to query the monitoring data of the `cpu_idle` metric for Elastic Compute Service (ECS). The namespace of ECS is `acs_ecs_dashboard`.
     *
     * @param request - DescribeMetricDataRequest
     *
     * @returns DescribeMetricDataResponse
     *
     * @param DescribeMetricDataRequest $request
     *
     * @return DescribeMetricDataResponse
     */
    public function describeMetricData($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMetricDataWithOptions($request, $runtime);
    }

    /**
     * Queries the latest monitoring data of a specified metric.
     *
     * @remarks
     * ### Limits
     * - You have a total free quota of 1,000,000 invocations per month for the DescribeMetricLast, DescribeMetricList, DescribeMetricData, and DescribeMetricTop operations. If the free quota is exhausted and you have not enabled the pay-as-you-go billing method for CloudMonitor Basic, you cannot invoke these operations in a Normal state. If you have enabled the pay-as-you-go billing method for CloudMonitor Basic, you can still invoke these operations after the free quota is exhausted. The excess invocations are automatically billed based on your usage. For more information, see [Enable pay-as-you-go billing](https://common-buy.aliyun.com/?spm=a2c4g.11186623.0.0.6c8f3481IbSHgG&commodityCode=cms_basic_public_cn&from_biz_channel=help_bill).
     * - The rate limit for a single API operation is 50 invocations per second. This limit is shared among an Alibaba Cloud account and all Resource Access Management (RAM) users under the account.
     * > If the `Throttling.User` or `Request was denied due to user flow control` message is returned when you invoke the API operation, the API operation is throttled. For more information about how to handle this issue, see [How to handle API throttling issues](https://help.aliyun.com/document_detail/2615031.html).
     * ### Precautions
     * The storage duration of cloud service monitoring data depends on the `Period` (statistical period). A larger `Period` results in sparser monitoring data and a longer storage duration. The specific relationships are as follows:
     * - If `Period` is less than 60 seconds, the storage duration is 7 days.
     * - If `Period` is 60 seconds, the storage duration is 31 days.
     * - If `Period` is greater than or equal to 300 seconds, the storage duration is 91 days.
     * ### Usage notes
     * This topic provides an example of querying the latest monitoring data of the `CPUUtilization` metric for the `acs_ecs_dashboard` cloud service. The response shows that for the instance `i-abcdefgh12****` under the account `123456789876****`, the maximum value is 100, the minimum value is 93.1, and the average value is 99.52 at a 60-second interval.
     *
     * @param request - DescribeMetricLastRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMetricLastResponse
     *
     * @param DescribeMetricLastRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeMetricLastResponse
     */
    public function describeMetricLastWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dimensions) {
            @$query['Dimensions'] = $request->dimensions;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->express) {
            @$query['Express'] = $request->express;
        }

        if (null !== $request->length) {
            @$query['Length'] = $request->length;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMetricLast',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMetricLastResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the latest monitoring data of a specified metric.
     *
     * @remarks
     * ### Limits
     * - You have a total free quota of 1,000,000 invocations per month for the DescribeMetricLast, DescribeMetricList, DescribeMetricData, and DescribeMetricTop operations. If the free quota is exhausted and you have not enabled the pay-as-you-go billing method for CloudMonitor Basic, you cannot invoke these operations in a Normal state. If you have enabled the pay-as-you-go billing method for CloudMonitor Basic, you can still invoke these operations after the free quota is exhausted. The excess invocations are automatically billed based on your usage. For more information, see [Enable pay-as-you-go billing](https://common-buy.aliyun.com/?spm=a2c4g.11186623.0.0.6c8f3481IbSHgG&commodityCode=cms_basic_public_cn&from_biz_channel=help_bill).
     * - The rate limit for a single API operation is 50 invocations per second. This limit is shared among an Alibaba Cloud account and all Resource Access Management (RAM) users under the account.
     * > If the `Throttling.User` or `Request was denied due to user flow control` message is returned when you invoke the API operation, the API operation is throttled. For more information about how to handle this issue, see [How to handle API throttling issues](https://help.aliyun.com/document_detail/2615031.html).
     * ### Precautions
     * The storage duration of cloud service monitoring data depends on the `Period` (statistical period). A larger `Period` results in sparser monitoring data and a longer storage duration. The specific relationships are as follows:
     * - If `Period` is less than 60 seconds, the storage duration is 7 days.
     * - If `Period` is 60 seconds, the storage duration is 31 days.
     * - If `Period` is greater than or equal to 300 seconds, the storage duration is 91 days.
     * ### Usage notes
     * This topic provides an example of querying the latest monitoring data of the `CPUUtilization` metric for the `acs_ecs_dashboard` cloud service. The response shows that for the instance `i-abcdefgh12****` under the account `123456789876****`, the maximum value is 100, the minimum value is 93.1, and the average value is 99.52 at a 60-second interval.
     *
     * @param request - DescribeMetricLastRequest
     *
     * @returns DescribeMetricLastResponse
     *
     * @param DescribeMetricLastRequest $request
     *
     * @return DescribeMetricLastResponse
     */
    public function describeMetricLast($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMetricLastWithOptions($request, $runtime);
    }

    /**
     * The DescribeMetricList operation queries the monitoring data of a specific metric for a cloud service.
     *
     * @remarks
     * ### Limits
     * - You have a free quota of 1 million total API calls per month for the DescribeMetricLast, DescribeMetricList, DescribeMetricData, and DescribeMetricTop operations. If you use up the free quota and have not enabled the pay-as-you-go billing method for CloudMonitor Basic, you can no longer use these API operations. If you have enabled the pay-as-you-go billing method, you can continue to use the API operations after the free quota is used up. API calls that exceed the free quota are automatically charged on a pay-as-you-go basis. For more information, see [Enable pay-as-you-go](https://common-buy.aliyun.com/?spm=a2c4g.11186623.0.0.6c8f3481IbSHgG\\&commodityCode=cms_basic_public_cn\\&from_biz_channel=help_bill).
     * - You can call each API operation up to 50 times per second. This limit is shared between an Alibaba Cloud account and its RAM users.
     * > If you receive the `Throttling.User` or `Request was denied due to user flow control` error message when you call an API operation, the API call is throttled. For more information, see [How do I resolve an API call throttling issue?](https://help.aliyun.com/document_detail/2615031.html).
     * ### Notes
     * The storage duration of monitoring data for a cloud service depends on the `Period` (statistical period). A larger `Period` value indicates that the monitoring data is less granular and is stored for a longer period. The relationship is as follows:
     * - If the value of `Period` is less than 60 seconds, the storage duration is 7 days.
     * - If the value of `Period` is 60 seconds, the storage duration is 31 days.
     * - If the value of `Period` is 300 seconds or greater, the storage duration is 91 days.
     * ### Usage notes
     * This topic provides an example of how to query the monitoring data of the `cpu_idle` metric for the `acs_ecs_dashboard` cloud service. The response shows the data for the instance `i-abcdefgh12****`, which belongs to the Alibaba Cloud account `120886317861****`. At a 60 second interval, the maximum, minimum, and average values of the metric are 100, 93.1, and 99.52, respectively.
     *
     * @param request - DescribeMetricListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMetricListResponse
     *
     * @param DescribeMetricListRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeMetricListResponse
     */
    public function describeMetricListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dimensions) {
            @$query['Dimensions'] = $request->dimensions;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->express) {
            @$query['Express'] = $request->express;
        }

        if (null !== $request->length) {
            @$query['Length'] = $request->length;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMetricList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMetricListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * The DescribeMetricList operation queries the monitoring data of a specific metric for a cloud service.
     *
     * @remarks
     * ### Limits
     * - You have a free quota of 1 million total API calls per month for the DescribeMetricLast, DescribeMetricList, DescribeMetricData, and DescribeMetricTop operations. If you use up the free quota and have not enabled the pay-as-you-go billing method for CloudMonitor Basic, you can no longer use these API operations. If you have enabled the pay-as-you-go billing method, you can continue to use the API operations after the free quota is used up. API calls that exceed the free quota are automatically charged on a pay-as-you-go basis. For more information, see [Enable pay-as-you-go](https://common-buy.aliyun.com/?spm=a2c4g.11186623.0.0.6c8f3481IbSHgG\\&commodityCode=cms_basic_public_cn\\&from_biz_channel=help_bill).
     * - You can call each API operation up to 50 times per second. This limit is shared between an Alibaba Cloud account and its RAM users.
     * > If you receive the `Throttling.User` or `Request was denied due to user flow control` error message when you call an API operation, the API call is throttled. For more information, see [How do I resolve an API call throttling issue?](https://help.aliyun.com/document_detail/2615031.html).
     * ### Notes
     * The storage duration of monitoring data for a cloud service depends on the `Period` (statistical period). A larger `Period` value indicates that the monitoring data is less granular and is stored for a longer period. The relationship is as follows:
     * - If the value of `Period` is less than 60 seconds, the storage duration is 7 days.
     * - If the value of `Period` is 60 seconds, the storage duration is 31 days.
     * - If the value of `Period` is 300 seconds or greater, the storage duration is 91 days.
     * ### Usage notes
     * This topic provides an example of how to query the monitoring data of the `cpu_idle` metric for the `acs_ecs_dashboard` cloud service. The response shows the data for the instance `i-abcdefgh12****`, which belongs to the Alibaba Cloud account `120886317861****`. At a 60 second interval, the maximum, minimum, and average values of the metric are 100, 93.1, and 99.52, respectively.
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

        return $this->describeMetricListWithOptions($request, $runtime);
    }

    /**
     * Queries the details of metrics available in CloudMonitor.
     *
     * @remarks
     * This operation is typically used together with the [DescribeMetricList](https://help.aliyun.com/document_detail/51936.html) and [DescribeMetricLast](https://help.aliyun.com/document_detail/51939.html) operations to query monitoring data.
     *
     * @param request - DescribeMetricMetaListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMetricMetaListResponse
     *
     * @param DescribeMetricMetaListRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeMetricMetaListResponse
     */
    public function describeMetricMetaListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->labels) {
            @$query['Labels'] = $request->labels;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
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
            'action' => 'DescribeMetricMetaList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMetricMetaListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of metrics available in CloudMonitor.
     *
     * @remarks
     * This operation is typically used together with the [DescribeMetricList](https://help.aliyun.com/document_detail/51936.html) and [DescribeMetricLast](https://help.aliyun.com/document_detail/51939.html) operations to query monitoring data.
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

        return $this->describeMetricMetaListWithOptions($request, $runtime);
    }

    /**
     * Queries the list of alert blacklist policies.
     *
     * @param request - DescribeMetricRuleBlackListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMetricRuleBlackListResponse
     *
     * @param DescribeMetricRuleBlackListRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeMetricRuleBlackListResponse
     */
    public function describeMetricRuleBlackListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->ids) {
            @$query['Ids'] = $request->ids;
        }

        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
        }

        if (null !== $request->isEnable) {
            @$query['IsEnable'] = $request->isEnable;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->scopeType) {
            @$query['ScopeType'] = $request->scopeType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMetricRuleBlackList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMetricRuleBlackListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of alert blacklist policies.
     *
     * @param request - DescribeMetricRuleBlackListRequest
     *
     * @returns DescribeMetricRuleBlackListResponse
     *
     * @param DescribeMetricRuleBlackListRequest $request
     *
     * @return DescribeMetricRuleBlackListResponse
     */
    public function describeMetricRuleBlackList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMetricRuleBlackListWithOptions($request, $runtime);
    }

    /**
     * Queries the number of alert rules in each state.
     *
     * @param request - DescribeMetricRuleCountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMetricRuleCountResponse
     *
     * @param DescribeMetricRuleCountRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeMetricRuleCountResponse
     */
    public function describeMetricRuleCountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = Utils::query($request->toMap());
        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMetricRuleCount',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMetricRuleCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the number of alert rules in each state.
     *
     * @param request - DescribeMetricRuleCountRequest
     *
     * @returns DescribeMetricRuleCountResponse
     *
     * @param DescribeMetricRuleCountRequest $request
     *
     * @return DescribeMetricRuleCountResponse
     */
    public function describeMetricRuleCount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMetricRuleCountWithOptions($request, $runtime);
    }

    /**
     * Query all rules in the alert rule list.
     *
     * @remarks
     * This topic provides an example on how to query all alert rules in the alert rule list under the current Alibaba Cloud account. The response shows that the alert rule list contains only one alert rule. The name of the alert rule is `Rule_01` and the ID is `applyTemplate344cfd42-0f32-4fd6-805a-88d7908a****`.
     *
     * @param request - DescribeMetricRuleListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMetricRuleListResponse
     *
     * @param DescribeMetricRuleListRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeMetricRuleListResponse
     */
    public function describeMetricRuleListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alertState) {
            @$query['AlertState'] = $request->alertState;
        }

        if (null !== $request->dimensions) {
            @$query['Dimensions'] = $request->dimensions;
        }

        if (null !== $request->enableState) {
            @$query['EnableState'] = $request->enableState;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->page) {
            @$query['Page'] = $request->page;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->ruleIds) {
            @$query['RuleIds'] = $request->ruleIds;
        }

        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMetricRuleList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMetricRuleListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Query all rules in the alert rule list.
     *
     * @remarks
     * This topic provides an example on how to query all alert rules in the alert rule list under the current Alibaba Cloud account. The response shows that the alert rule list contains only one alert rule. The name of the alert rule is `Rule_01` and the ID is `applyTemplate344cfd42-0f32-4fd6-805a-88d7908a****`.
     *
     * @param request - DescribeMetricRuleListRequest
     *
     * @returns DescribeMetricRuleListResponse
     *
     * @param DescribeMetricRuleListRequest $request
     *
     * @return DescribeMetricRuleListResponse
     */
    public function describeMetricRuleList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMetricRuleListWithOptions($request, $runtime);
    }

    /**
     * Queries the notification channels of a specified alert rule by calling the DescribeMetricRuleTargets operation.
     *
     * @remarks
     * ## Usage notes
     * This topic provides an example to query the target resources associated with the alert rule `ae06917_75a8c43178ab66****`.
     *
     * @param request - DescribeMetricRuleTargetsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMetricRuleTargetsResponse
     *
     * @param DescribeMetricRuleTargetsRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return DescribeMetricRuleTargetsResponse
     */
    public function describeMetricRuleTargetsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ruleId) {
            @$query['RuleId'] = $request->ruleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMetricRuleTargets',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMetricRuleTargetsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the notification channels of a specified alert rule by calling the DescribeMetricRuleTargets operation.
     *
     * @remarks
     * ## Usage notes
     * This topic provides an example to query the target resources associated with the alert rule `ae06917_75a8c43178ab66****`.
     *
     * @param request - DescribeMetricRuleTargetsRequest
     *
     * @returns DescribeMetricRuleTargetsResponse
     *
     * @param DescribeMetricRuleTargetsRequest $request
     *
     * @return DescribeMetricRuleTargetsResponse
     */
    public function describeMetricRuleTargets($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMetricRuleTargetsWithOptions($request, $runtime);
    }

    /**
     * Queries the details of an alert template by calling the DescribeMetricRuleTemplateAttribute operation.
     *
     * @remarks
     * This topic provides an example on how to query the details of the alert template `70****`.
     *
     * @param request - DescribeMetricRuleTemplateAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMetricRuleTemplateAttributeResponse
     *
     * @param DescribeMetricRuleTemplateAttributeRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return DescribeMetricRuleTemplateAttributeResponse
     */
    public function describeMetricRuleTemplateAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->templateId) {
            @$query['TemplateId'] = $request->templateId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMetricRuleTemplateAttribute',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMetricRuleTemplateAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of an alert template by calling the DescribeMetricRuleTemplateAttribute operation.
     *
     * @remarks
     * This topic provides an example on how to query the details of the alert template `70****`.
     *
     * @param request - DescribeMetricRuleTemplateAttributeRequest
     *
     * @returns DescribeMetricRuleTemplateAttributeResponse
     *
     * @param DescribeMetricRuleTemplateAttributeRequest $request
     *
     * @return DescribeMetricRuleTemplateAttributeResponse
     */
    public function describeMetricRuleTemplateAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMetricRuleTemplateAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries the list of alert templates.
     *
     * @remarks
     * This topic provides an example of querying alert templates. The response shows that the alert template list contains two alert templates: `ECS_Template1` and `ECS_Template2`.
     *
     * @param request - DescribeMetricRuleTemplateListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMetricRuleTemplateListResponse
     *
     * @param DescribeMetricRuleTemplateListRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DescribeMetricRuleTemplateListResponse
     */
    public function describeMetricRuleTemplateListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->history) {
            @$query['History'] = $request->history;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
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

        if (null !== $request->templateId) {
            @$query['TemplateId'] = $request->templateId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMetricRuleTemplateList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMetricRuleTemplateListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of alert templates.
     *
     * @remarks
     * This topic provides an example of querying alert templates. The response shows that the alert template list contains two alert templates: `ECS_Template1` and `ECS_Template2`.
     *
     * @param request - DescribeMetricRuleTemplateListRequest
     *
     * @returns DescribeMetricRuleTemplateListResponse
     *
     * @param DescribeMetricRuleTemplateListRequest $request
     *
     * @return DescribeMetricRuleTemplateListResponse
     */
    public function describeMetricRuleTemplateList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMetricRuleTemplateListWithOptions($request, $runtime);
    }

    /**
     * Queries the latest monitoring data of a metric for a cloud service. The data can be sorted by a specified order.
     *
     * @remarks
     * ### [](#)Limits
     * - The total free quota is 1 million calls per month for the DescribeMetricLast, DescribeMetricList, DescribeMetricData, and DescribeMetricTop operations. If the free quota is used up and CloudMonitor Basic (pay-as-you-go) is not activated, these API operations can no longer be called as expected. If you have activated CloudMonitor Basic (pay-as-you-go), these API operations can still be called even if the free quota is used up. After the free quota is used up, you are charged for the excess usage based on the pay-as-you-go billing method. For more information about how to activate CloudMonitor Basic (pay-as-you-go), see [Enable the pay-as-you-go billing method](https://common-buy.aliyun.com/?spm=a2c4g.11186623.0.0.6c8f3481IbSHgG\\&commodityCode=cms_basic_public_cn\\&from_biz_channel=help_bill).
     * - Each API operation can be called up to 10 times per second. An Alibaba Cloud account and the Resource Access Management (RAM) users within the account share the quota.
     * ### [](#)Precautions
     * The storage duration of the monitoring data of each cloud service is related to the `Period` parameter (statistical period). A larger value of the `Period` parameter indicates that the monitoring data is distributed in a larger time range and the storage duration of the monitoring data is longer. The following list describes the specific relationships:
     * - The storage duration is 7 days if the value of the `Period` parameter is less than 60 seconds.
     * - The storage duration is 31 days if the value of the `Period` parameter is 60 seconds.
     * - The storage duration is 91 days if the value of the `Period` is greater than or equal to 300 seconds.
     * ### [](#)Operation description
     * This topic provides an example on how to query the monitoring data of the `cpu_idle` metric in the last 60 seconds for Elastic Compute Service (ECS). The namespace of ECS is `acs_ecs_dashboard`. The monitoring data is sorted in descending order based on the `Average` field.
     *
     * @param request - DescribeMetricTopRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMetricTopResponse
     *
     * @param DescribeMetricTopRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DescribeMetricTopResponse
     */
    public function describeMetricTopWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dimensions) {
            @$query['Dimensions'] = $request->dimensions;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->express) {
            @$query['Express'] = $request->express;
        }

        if (null !== $request->length) {
            @$query['Length'] = $request->length;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->orderDesc) {
            @$query['OrderDesc'] = $request->orderDesc;
        }

        if (null !== $request->orderby) {
            @$query['Orderby'] = $request->orderby;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMetricTop',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMetricTopResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the latest monitoring data of a metric for a cloud service. The data can be sorted by a specified order.
     *
     * @remarks
     * ### [](#)Limits
     * - The total free quota is 1 million calls per month for the DescribeMetricLast, DescribeMetricList, DescribeMetricData, and DescribeMetricTop operations. If the free quota is used up and CloudMonitor Basic (pay-as-you-go) is not activated, these API operations can no longer be called as expected. If you have activated CloudMonitor Basic (pay-as-you-go), these API operations can still be called even if the free quota is used up. After the free quota is used up, you are charged for the excess usage based on the pay-as-you-go billing method. For more information about how to activate CloudMonitor Basic (pay-as-you-go), see [Enable the pay-as-you-go billing method](https://common-buy.aliyun.com/?spm=a2c4g.11186623.0.0.6c8f3481IbSHgG\\&commodityCode=cms_basic_public_cn\\&from_biz_channel=help_bill).
     * - Each API operation can be called up to 10 times per second. An Alibaba Cloud account and the Resource Access Management (RAM) users within the account share the quota.
     * ### [](#)Precautions
     * The storage duration of the monitoring data of each cloud service is related to the `Period` parameter (statistical period). A larger value of the `Period` parameter indicates that the monitoring data is distributed in a larger time range and the storage duration of the monitoring data is longer. The following list describes the specific relationships:
     * - The storage duration is 7 days if the value of the `Period` parameter is less than 60 seconds.
     * - The storage duration is 31 days if the value of the `Period` parameter is 60 seconds.
     * - The storage duration is 91 days if the value of the `Period` is greater than or equal to 300 seconds.
     * ### [](#)Operation description
     * This topic provides an example on how to query the monitoring data of the `cpu_idle` metric in the last 60 seconds for Elastic Compute Service (ECS). The namespace of ECS is `acs_ecs_dashboard`. The monitoring data is sorted in descending order based on the `Average` field.
     *
     * @param request - DescribeMetricTopRequest
     *
     * @returns DescribeMetricTopResponse
     *
     * @param DescribeMetricTopRequest $request
     *
     * @return DescribeMetricTopResponse
     */
    public function describeMetricTop($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMetricTopWithOptions($request, $runtime);
    }

    /**
     * Queries all metric units.
     *
     * @param request - DescribeMetricUnitListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMetricUnitListResponse
     *
     * @param DescribeMetricUnitListRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeMetricUnitListResponse
     */
    public function describeMetricUnitListWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'DescribeMetricUnitList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMetricUnitListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries all metric units.
     *
     * @param request - DescribeMetricUnitListRequest
     *
     * @returns DescribeMetricUnitListResponse
     *
     * @param DescribeMetricUnitListRequest $request
     *
     * @return DescribeMetricUnitListResponse
     */
    public function describeMetricUnitList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMetricUnitListWithOptions($request, $runtime);
    }

    /**
     * Queries the cloud services to which the resources in an application group belong and the number of resources that belong to each cloud service in the application group.
     *
     * @param request - DescribeMonitorGroupCategoriesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMonitorGroupCategoriesResponse
     *
     * @param DescribeMonitorGroupCategoriesRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DescribeMonitorGroupCategoriesResponse
     */
    public function describeMonitorGroupCategoriesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMonitorGroupCategories',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMonitorGroupCategoriesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the cloud services to which the resources in an application group belong and the number of resources that belong to each cloud service in the application group.
     *
     * @param request - DescribeMonitorGroupCategoriesRequest
     *
     * @returns DescribeMonitorGroupCategoriesResponse
     *
     * @param DescribeMonitorGroupCategoriesRequest $request
     *
     * @return DescribeMonitorGroupCategoriesResponse
     */
    public function describeMonitorGroupCategories($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMonitorGroupCategoriesWithOptions($request, $runtime);
    }

    /**
     * Queries the dynamic rules of an application group.
     *
     * @param request - DescribeMonitorGroupDynamicRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMonitorGroupDynamicRulesResponse
     *
     * @param DescribeMonitorGroupDynamicRulesRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return DescribeMonitorGroupDynamicRulesResponse
     */
    public function describeMonitorGroupDynamicRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMonitorGroupDynamicRules',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMonitorGroupDynamicRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the dynamic rules of an application group.
     *
     * @param request - DescribeMonitorGroupDynamicRulesRequest
     *
     * @returns DescribeMonitorGroupDynamicRulesResponse
     *
     * @param DescribeMonitorGroupDynamicRulesRequest $request
     *
     * @return DescribeMonitorGroupDynamicRulesResponse
     */
    public function describeMonitorGroupDynamicRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMonitorGroupDynamicRulesWithOptions($request, $runtime);
    }

    /**
     * Queries the resources in an application group.
     *
     * @param request - DescribeMonitorGroupInstanceAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMonitorGroupInstanceAttributeResponse
     *
     * @param DescribeMonitorGroupInstanceAttributeRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return DescribeMonitorGroupInstanceAttributeResponse
     */
    public function describeMonitorGroupInstanceAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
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

        if (null !== $request->total) {
            @$query['Total'] = $request->total;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMonitorGroupInstanceAttribute',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMonitorGroupInstanceAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the resources in an application group.
     *
     * @param request - DescribeMonitorGroupInstanceAttributeRequest
     *
     * @returns DescribeMonitorGroupInstanceAttributeResponse
     *
     * @param DescribeMonitorGroupInstanceAttributeRequest $request
     *
     * @return DescribeMonitorGroupInstanceAttributeResponse
     */
    public function describeMonitorGroupInstanceAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMonitorGroupInstanceAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries the resources in an application group.
     *
     * @param request - DescribeMonitorGroupInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMonitorGroupInstancesResponse
     *
     * @param DescribeMonitorGroupInstancesRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeMonitorGroupInstancesResponse
     */
    public function describeMonitorGroupInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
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
            'action' => 'DescribeMonitorGroupInstances',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMonitorGroupInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the resources in an application group.
     *
     * @param request - DescribeMonitorGroupInstancesRequest
     *
     * @returns DescribeMonitorGroupInstancesResponse
     *
     * @param DescribeMonitorGroupInstancesRequest $request
     *
     * @return DescribeMonitorGroupInstancesResponse
     */
    public function describeMonitorGroupInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMonitorGroupInstancesWithOptions($request, $runtime);
    }

    /**
     * Queries the list of alert notification pause policies for an application group.
     *
     * @param request - DescribeMonitorGroupNotifyPolicyListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMonitorGroupNotifyPolicyListResponse
     *
     * @param DescribeMonitorGroupNotifyPolicyListRequest $request
     * @param RuntimeOptions                              $runtime
     *
     * @return DescribeMonitorGroupNotifyPolicyListResponse
     */
    public function describeMonitorGroupNotifyPolicyListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->policyType) {
            @$query['PolicyType'] = $request->policyType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMonitorGroupNotifyPolicyList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMonitorGroupNotifyPolicyListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of alert notification pause policies for an application group.
     *
     * @param request - DescribeMonitorGroupNotifyPolicyListRequest
     *
     * @returns DescribeMonitorGroupNotifyPolicyListResponse
     *
     * @param DescribeMonitorGroupNotifyPolicyListRequest $request
     *
     * @return DescribeMonitorGroupNotifyPolicyListResponse
     */
    public function describeMonitorGroupNotifyPolicyList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMonitorGroupNotifyPolicyListWithOptions($request, $runtime);
    }

    /**
     * Queries the application groups.
     *
     * @remarks
     * This topic provides an example to query the application groups of the current account. The response shows that the current account has two application groups: `testGroup124` and `test123`.
     *
     * @param request - DescribeMonitorGroupsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMonitorGroupsResponse
     *
     * @param DescribeMonitorGroupsRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return DescribeMonitorGroupsResponse
     */
    public function describeMonitorGroupsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dynamicTagRuleId) {
            @$query['DynamicTagRuleId'] = $request->dynamicTagRuleId;
        }

        if (null !== $request->groupFounderTagKey) {
            @$query['GroupFounderTagKey'] = $request->groupFounderTagKey;
        }

        if (null !== $request->groupFounderTagValue) {
            @$query['GroupFounderTagValue'] = $request->groupFounderTagValue;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->includeTemplateHistory) {
            @$query['IncludeTemplateHistory'] = $request->includeTemplateHistory;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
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

        if (null !== $request->selectContactGroups) {
            @$query['SelectContactGroups'] = $request->selectContactGroups;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        if (null !== $request->types) {
            @$query['Types'] = $request->types;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMonitorGroups',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMonitorGroupsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the application groups.
     *
     * @remarks
     * This topic provides an example to query the application groups of the current account. The response shows that the current account has two application groups: `testGroup124` and `test123`.
     *
     * @param request - DescribeMonitorGroupsRequest
     *
     * @returns DescribeMonitorGroupsResponse
     *
     * @param DescribeMonitorGroupsRequest $request
     *
     * @return DescribeMonitorGroupsResponse
     */
    public function describeMonitorGroups($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMonitorGroupsWithOptions($request, $runtime);
    }

    /**
     * Queries the quotas of various resources in CloudMonitor.
     *
     * @param request - DescribeMonitorResourceQuotaAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMonitorResourceQuotaAttributeResponse
     *
     * @param DescribeMonitorResourceQuotaAttributeRequest $request
     * @param RuntimeOptions                               $runtime
     *
     * @return DescribeMonitorResourceQuotaAttributeResponse
     */
    public function describeMonitorResourceQuotaAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->showUsed) {
            @$query['ShowUsed'] = $request->showUsed;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMonitorResourceQuotaAttribute',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMonitorResourceQuotaAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the quotas of various resources in CloudMonitor.
     *
     * @param request - DescribeMonitorResourceQuotaAttributeRequest
     *
     * @returns DescribeMonitorResourceQuotaAttributeResponse
     *
     * @param DescribeMonitorResourceQuotaAttributeRequest $request
     *
     * @return DescribeMonitorResourceQuotaAttributeResponse
     */
    public function describeMonitorResourceQuotaAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMonitorResourceQuotaAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries the AccessKey ID and AccessKey secret that are required to install the CloudMonitor agent on a third-party host.
     *
     * @param request - DescribeMonitoringAgentAccessKeyRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMonitoringAgentAccessKeyResponse
     *
     * @param DescribeMonitoringAgentAccessKeyRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return DescribeMonitoringAgentAccessKeyResponse
     */
    public function describeMonitoringAgentAccessKeyWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'DescribeMonitoringAgentAccessKey',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMonitoringAgentAccessKeyResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the AccessKey ID and AccessKey secret that are required to install the CloudMonitor agent on a third-party host.
     *
     * @param request - DescribeMonitoringAgentAccessKeyRequest
     *
     * @returns DescribeMonitoringAgentAccessKeyResponse
     *
     * @param DescribeMonitoringAgentAccessKeyRequest $request
     *
     * @return DescribeMonitoringAgentAccessKeyResponse
     */
    public function describeMonitoringAgentAccessKey($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMonitoringAgentAccessKeyWithOptions($request, $runtime);
    }

    /**
     * Queries the configuration information of the CloudMonitor agent.
     *
     * @param request - DescribeMonitoringAgentConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMonitoringAgentConfigResponse
     *
     * @param DescribeMonitoringAgentConfigRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeMonitoringAgentConfigResponse
     */
    public function describeMonitoringAgentConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'DescribeMonitoringAgentConfig',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMonitoringAgentConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the configuration information of the CloudMonitor agent.
     *
     * @param request - DescribeMonitoringAgentConfigRequest
     *
     * @returns DescribeMonitoringAgentConfigResponse
     *
     * @param DescribeMonitoringAgentConfigRequest $request
     *
     * @return DescribeMonitoringAgentConfigResponse
     */
    public function describeMonitoringAgentConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMonitoringAgentConfigWithOptions($request, $runtime);
    }

    /**
     * You can call the DescribeMonitoringAgentHosts operation to query a list of all hosts, regardless of whether the CloudMonitor agent is installed.
     *
     * @param request - DescribeMonitoringAgentHostsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMonitoringAgentHostsResponse
     *
     * @param DescribeMonitoringAgentHostsRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeMonitoringAgentHostsResponse
     */
    public function describeMonitoringAgentHostsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aliyunHost) {
            @$query['AliyunHost'] = $request->aliyunHost;
        }

        if (null !== $request->hostName) {
            @$query['HostName'] = $request->hostName;
        }

        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
        }

        if (null !== $request->instanceRegionId) {
            @$query['InstanceRegionId'] = $request->instanceRegionId;
        }

        if (null !== $request->keyWord) {
            @$query['KeyWord'] = $request->keyWord;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->serialNumbers) {
            @$query['SerialNumbers'] = $request->serialNumbers;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->sysomStatus) {
            @$query['SysomStatus'] = $request->sysomStatus;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMonitoringAgentHosts',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMonitoringAgentHostsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * You can call the DescribeMonitoringAgentHosts operation to query a list of all hosts, regardless of whether the CloudMonitor agent is installed.
     *
     * @param request - DescribeMonitoringAgentHostsRequest
     *
     * @returns DescribeMonitoringAgentHostsResponse
     *
     * @param DescribeMonitoringAgentHostsRequest $request
     *
     * @return DescribeMonitoringAgentHostsResponse
     */
    public function describeMonitoringAgentHosts($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMonitoringAgentHostsWithOptions($request, $runtime);
    }

    /**
     * Call the DescribeMonitoringAgentProcesses operation to query the list of processes for a specified resource.
     *
     * @remarks
     * > Before you call this operation, you must call the CreateMonitoringAgentProcess operation to create a process monitoring task. For more information, see [CreateMonitoringAgentProcess](https://help.aliyun.com/document_detail/2513212.html).
     * This topic provides an example of how to query the list of processes for the resource i-hp3hl3cx1pbahzy8\\*\\*\\*\\*. The response shows the details of the Nginx and HTTP processes.
     *
     * @param request - DescribeMonitoringAgentProcessesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMonitoringAgentProcessesResponse
     *
     * @param DescribeMonitoringAgentProcessesRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return DescribeMonitoringAgentProcessesResponse
     */
    public function describeMonitoringAgentProcessesWithOptions($request, $runtime)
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
            'action' => 'DescribeMonitoringAgentProcesses',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMonitoringAgentProcessesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Call the DescribeMonitoringAgentProcesses operation to query the list of processes for a specified resource.
     *
     * @remarks
     * > Before you call this operation, you must call the CreateMonitoringAgentProcess operation to create a process monitoring task. For more information, see [CreateMonitoringAgentProcess](https://help.aliyun.com/document_detail/2513212.html).
     * This topic provides an example of how to query the list of processes for the resource i-hp3hl3cx1pbahzy8\\*\\*\\*\\*. The response shows the details of the Nginx and HTTP processes.
     *
     * @param request - DescribeMonitoringAgentProcessesRequest
     *
     * @returns DescribeMonitoringAgentProcessesResponse
     *
     * @param DescribeMonitoringAgentProcessesRequest $request
     *
     * @return DescribeMonitoringAgentProcessesResponse
     */
    public function describeMonitoringAgentProcesses($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMonitoringAgentProcessesWithOptions($request, $runtime);
    }

    /**
     * Queries the status of the CloudMonitor agent.
     *
     * @remarks
     * This topic describes how to query the status of the CloudMonitor agent that is installed on the `i-hp3dunahluwajv6f****` instance. The result indicates that the CloudMonitor agent is in the `running` state.
     *
     * @param request - DescribeMonitoringAgentStatusesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMonitoringAgentStatusesResponse
     *
     * @param DescribeMonitoringAgentStatusesRequest $request
     * @param RuntimeOptions                         $runtime
     *
     * @return DescribeMonitoringAgentStatusesResponse
     */
    public function describeMonitoringAgentStatusesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->hostAvailabilityTaskId) {
            @$query['HostAvailabilityTaskId'] = $request->hostAvailabilityTaskId;
        }

        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeMonitoringAgentStatuses',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMonitoringAgentStatusesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the status of the CloudMonitor agent.
     *
     * @remarks
     * This topic describes how to query the status of the CloudMonitor agent that is installed on the `i-hp3dunahluwajv6f****` instance. The result indicates that the CloudMonitor agent is in the `running` state.
     *
     * @param request - DescribeMonitoringAgentStatusesRequest
     *
     * @returns DescribeMonitoringAgentStatusesResponse
     *
     * @param DescribeMonitoringAgentStatusesRequest $request
     *
     * @return DescribeMonitoringAgentStatusesResponse
     */
    public function describeMonitoringAgentStatuses($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMonitoringAgentStatusesWithOptions($request, $runtime);
    }

    /**
     * Queries the global configurations of the CloudMonitor agent.
     *
     * @param request - DescribeMonitoringConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeMonitoringConfigResponse
     *
     * @param DescribeMonitoringConfigRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeMonitoringConfigResponse
     */
    public function describeMonitoringConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'DescribeMonitoringConfig',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeMonitoringConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the global configurations of the CloudMonitor agent.
     *
     * @param request - DescribeMonitoringConfigRequest
     *
     * @returns DescribeMonitoringConfigResponse
     *
     * @param DescribeMonitoringConfigRequest $request
     *
     * @return DescribeMonitoringConfigResponse
     */
    public function describeMonitoringConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeMonitoringConfigWithOptions($request, $runtime);
    }

    /**
     * Lists alert policies.
     *
     * @param request - DescribeNotificationStrategyListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeNotificationStrategyListResponse
     *
     * @param DescribeNotificationStrategyListRequest $request
     * @param RuntimeOptions                          $runtime
     *
     * @return DescribeNotificationStrategyListResponse
     */
    public function describeNotificationStrategyListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->page) {
            @$query['Page'] = $request->page;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->uuid) {
            @$query['Uuid'] = $request->uuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeNotificationStrategyList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeNotificationStrategyListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists alert policies.
     *
     * @param request - DescribeNotificationStrategyListRequest
     *
     * @returns DescribeNotificationStrategyListResponse
     *
     * @param DescribeNotificationStrategyListRequest $request
     *
     * @return DescribeNotificationStrategyListResponse
     */
    public function describeNotificationStrategyList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeNotificationStrategyListWithOptions($request, $runtime);
    }

    /**
     * Call the DescribeProductResourceTagKeyList operation to query all tag keys of cloud resources in a specified region.
     *
     * @param request - DescribeProductResourceTagKeyListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeProductResourceTagKeyListResponse
     *
     * @param DescribeProductResourceTagKeyListRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return DescribeProductResourceTagKeyListResponse
     */
    public function describeProductResourceTagKeyListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeProductResourceTagKeyList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeProductResourceTagKeyListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Call the DescribeProductResourceTagKeyList operation to query all tag keys of cloud resources in a specified region.
     *
     * @param request - DescribeProductResourceTagKeyListRequest
     *
     * @returns DescribeProductResourceTagKeyListResponse
     *
     * @param DescribeProductResourceTagKeyListRequest $request
     *
     * @return DescribeProductResourceTagKeyListResponse
     */
    public function describeProductResourceTagKeyList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeProductResourceTagKeyListWithOptions($request, $runtime);
    }

    /**
     * Queries the cloud services for which the initiative alert feature is enabled.
     *
     * @param request - DescribeProductsOfActiveMetricRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeProductsOfActiveMetricRuleResponse
     *
     * @param DescribeProductsOfActiveMetricRuleRequest $request
     * @param RuntimeOptions                            $runtime
     *
     * @return DescribeProductsOfActiveMetricRuleResponse
     */
    public function describeProductsOfActiveMetricRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'DescribeProductsOfActiveMetricRule',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeProductsOfActiveMetricRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the cloud services for which the initiative alert feature is enabled.
     *
     * @param request - DescribeProductsOfActiveMetricRuleRequest
     *
     * @returns DescribeProductsOfActiveMetricRuleResponse
     *
     * @param DescribeProductsOfActiveMetricRuleRequest $request
     *
     * @return DescribeProductsOfActiveMetricRuleResponse
     */
    public function describeProductsOfActiveMetricRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeProductsOfActiveMetricRuleWithOptions($request, $runtime);
    }

    /**
     * Calls the DescribeProjectMeta operation to query the list of cloud services that support time series monitoring metrics in CloudMonitor.
     *
     * @remarks
     * Obtains the information about the connected cloud services, including the description, namespace, and tags of each service.
     *
     * @param request - DescribeProjectMetaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeProjectMetaResponse
     *
     * @param DescribeProjectMetaRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DescribeProjectMetaResponse
     */
    public function describeProjectMetaWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->labels) {
            @$query['Labels'] = $request->labels;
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
            'action' => 'DescribeProjectMeta',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeProjectMetaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the DescribeProjectMeta operation to query the list of cloud services that support time series monitoring metrics in CloudMonitor.
     *
     * @remarks
     * Obtains the information about the connected cloud services, including the description, namespace, and tags of each service.
     *
     * @param request - DescribeProjectMetaRequest
     *
     * @returns DescribeProjectMetaResponse
     *
     * @param DescribeProjectMetaRequest $request
     *
     * @return DescribeProjectMetaResponse
     */
    public function describeProjectMeta($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeProjectMetaWithOptions($request, $runtime);
    }

    /**
     * Queries the details of a site monitoring task.
     *
     * @remarks
     * This topic provides an example of querying the details of the site monitoring task `cc641dff-c19d-45f3-ad0a-818a0c4f****`. The response shows that the task name is `test123`, the probe address is `https://aliyun.com`, and the carrier is `Alibaba`.
     *
     * @param request - DescribeSiteMonitorAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSiteMonitorAttributeResponse
     *
     * @param DescribeSiteMonitorAttributeRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeSiteMonitorAttributeResponse
     */
    public function describeSiteMonitorAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->includeAlert) {
            @$query['IncludeAlert'] = $request->includeAlert;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSiteMonitorAttribute',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSiteMonitorAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of a site monitoring task.
     *
     * @remarks
     * This topic provides an example of querying the details of the site monitoring task `cc641dff-c19d-45f3-ad0a-818a0c4f****`. The response shows that the task name is `test123`, the probe address is `https://aliyun.com`, and the carrier is `Alibaba`.
     *
     * @param request - DescribeSiteMonitorAttributeRequest
     *
     * @returns DescribeSiteMonitorAttributeResponse
     *
     * @param DescribeSiteMonitorAttributeRequest $request
     *
     * @return DescribeSiteMonitorAttributeResponse
     */
    public function describeSiteMonitorAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSiteMonitorAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries the fine-grained monitoring data of a task.
     *
     * @param request - DescribeSiteMonitorDataRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSiteMonitorDataResponse
     *
     * @param DescribeSiteMonitorDataRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeSiteMonitorDataResponse
     */
    public function describeSiteMonitorDataWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->length) {
            @$query['Length'] = $request->length;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->type) {
            @$query['Type'] = $request->type;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSiteMonitorData',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSiteMonitorDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the fine-grained monitoring data of a task.
     *
     * @param request - DescribeSiteMonitorDataRequest
     *
     * @returns DescribeSiteMonitorDataResponse
     *
     * @param DescribeSiteMonitorDataRequest $request
     *
     * @return DescribeSiteMonitorDataResponse
     */
    public function describeSiteMonitorData($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSiteMonitorDataWithOptions($request, $runtime);
    }

    /**
     * Retrieves the packet capture data generated during the execution of a site monitoring task.
     *
     * @param request - DescribeSiteMonitorExecutionPackageRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSiteMonitorExecutionPackageResponse
     *
     * @param DescribeSiteMonitorExecutionPackageRequest $request
     * @param RuntimeOptions                             $runtime
     *
     * @return DescribeSiteMonitorExecutionPackageResponse
     */
    public function describeSiteMonitorExecutionPackageWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->probeIp) {
            @$query['ProbeIp'] = $request->probeIp;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->transactionId) {
            @$query['TransactionId'] = $request->transactionId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSiteMonitorExecutionPackage',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSiteMonitorExecutionPackageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the packet capture data generated during the execution of a site monitoring task.
     *
     * @param request - DescribeSiteMonitorExecutionPackageRequest
     *
     * @returns DescribeSiteMonitorExecutionPackageResponse
     *
     * @param DescribeSiteMonitorExecutionPackageRequest $request
     *
     * @return DescribeSiteMonitorExecutionPackageResponse
     */
    public function describeSiteMonitorExecutionPackage($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSiteMonitorExecutionPackageWithOptions($request, $runtime);
    }

    /**
     * Queries the details of all carrier detection points by calling the DescribeSiteMonitorISPCityList operation.
     *
     * @remarks
     * This topic provides an example of how to query the details about the detection points of the carrier “Unicom” in the city of “Guiyang”.
     *
     * @param request - DescribeSiteMonitorISPCityListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSiteMonitorISPCityListResponse
     *
     * @param DescribeSiteMonitorISPCityListRequest $request
     * @param RuntimeOptions                        $runtime
     *
     * @return DescribeSiteMonitorISPCityListResponse
     */
    public function describeSiteMonitorISPCityListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->city) {
            @$query['City'] = $request->city;
        }

        if (null !== $request->IPV4) {
            @$query['IPV4'] = $request->IPV4;
        }

        if (null !== $request->IPV6) {
            @$query['IPV6'] = $request->IPV6;
        }

        if (null !== $request->isp) {
            @$query['Isp'] = $request->isp;
        }

        if (null !== $request->viewAll) {
            @$query['ViewAll'] = $request->viewAll;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSiteMonitorISPCityList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSiteMonitorISPCityListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of all carrier detection points by calling the DescribeSiteMonitorISPCityList operation.
     *
     * @remarks
     * This topic provides an example of how to query the details about the detection points of the carrier “Unicom” in the city of “Guiyang”.
     *
     * @param request - DescribeSiteMonitorISPCityListRequest
     *
     * @returns DescribeSiteMonitorISPCityListResponse
     *
     * @param DescribeSiteMonitorISPCityListRequest $request
     *
     * @return DescribeSiteMonitorISPCityListResponse
     */
    public function describeSiteMonitorISPCityList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSiteMonitorISPCityListWithOptions($request, $runtime);
    }

    /**
     * Queries the list of site monitoring tasks by calling the DescribeSiteMonitorList operation.
     *
     * @remarks
     * This topic provides an example of how to query the list of site monitoring tasks for the current account. The response shows that the current account has one site monitoring record named `HanZhou_ECS2`.
     *
     * @param request - DescribeSiteMonitorListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSiteMonitorListResponse
     *
     * @param DescribeSiteMonitorListRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DescribeSiteMonitorListResponse
     */
    public function describeSiteMonitorListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->agentGroup) {
            @$query['AgentGroup'] = $request->agentGroup;
        }

        if (null !== $request->keyword) {
            @$query['Keyword'] = $request->keyword;
        }

        if (null !== $request->page) {
            @$query['Page'] = $request->page;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->taskState) {
            @$query['TaskState'] = $request->taskState;
        }

        if (null !== $request->taskType) {
            @$query['TaskType'] = $request->taskType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSiteMonitorList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSiteMonitorListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of site monitoring tasks by calling the DescribeSiteMonitorList operation.
     *
     * @remarks
     * This topic provides an example of how to query the list of site monitoring tasks for the current account. The response shows that the current account has one site monitoring record named `HanZhou_ECS2`.
     *
     * @param request - DescribeSiteMonitorListRequest
     *
     * @returns DescribeSiteMonitorListResponse
     *
     * @param DescribeSiteMonitorListRequest $request
     *
     * @return DescribeSiteMonitorListResponse
     */
    public function describeSiteMonitorList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSiteMonitorListWithOptions($request, $runtime);
    }

    /**
     * Queries the detection logs of a one-time detection task.
     *
     * @remarks
     * Only Alibaba Cloud accounts that have activated Network Analysis and Monitoring can create one-time detection tasks.
     * This topic provides an example of querying the detection logs of the one-time detection task `afa5c3ce-f944-4363-9edb-ce919a29****`.
     *
     * @param request - DescribeSiteMonitorLogRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSiteMonitorLogResponse
     *
     * @param DescribeSiteMonitorLogRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return DescribeSiteMonitorLogResponse
     */
    public function describeSiteMonitorLogWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->browser) {
            @$query['Browser'] = $request->browser;
        }

        if (null !== $request->browserInfo) {
            @$query['BrowserInfo'] = $request->browserInfo;
        }

        if (null !== $request->city) {
            @$query['City'] = $request->city;
        }

        if (null !== $request->device) {
            @$query['Device'] = $request->device;
        }

        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->filter) {
            @$query['Filter'] = $request->filter;
        }

        if (null !== $request->isp) {
            @$query['Isp'] = $request->isp;
        }

        if (null !== $request->length) {
            @$query['Length'] = $request->length;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->taskIds) {
            @$query['TaskIds'] = $request->taskIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSiteMonitorLog',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSiteMonitorLogResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the detection logs of a one-time detection task.
     *
     * @remarks
     * Only Alibaba Cloud accounts that have activated Network Analysis and Monitoring can create one-time detection tasks.
     * This topic provides an example of querying the detection logs of the one-time detection task `afa5c3ce-f944-4363-9edb-ce919a29****`.
     *
     * @param request - DescribeSiteMonitorLogRequest
     *
     * @returns DescribeSiteMonitorLogResponse
     *
     * @param DescribeSiteMonitorLogRequest $request
     *
     * @return DescribeSiteMonitorLogResponse
     */
    public function describeSiteMonitorLog($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSiteMonitorLogWithOptions($request, $runtime);
    }

    /**
     * Calls the DescribeSiteMonitorQuota operation to query the quota and version of site monitoring.
     *
     * @param request - DescribeSiteMonitorQuotaRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSiteMonitorQuotaResponse
     *
     * @param DescribeSiteMonitorQuotaRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeSiteMonitorQuotaResponse
     */
    public function describeSiteMonitorQuotaWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'DescribeSiteMonitorQuota',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSiteMonitorQuotaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the DescribeSiteMonitorQuota operation to query the quota and version of site monitoring.
     *
     * @param request - DescribeSiteMonitorQuotaRequest
     *
     * @returns DescribeSiteMonitorQuotaResponse
     *
     * @param DescribeSiteMonitorQuotaRequest $request
     *
     * @return DescribeSiteMonitorQuotaResponse
     */
    public function describeSiteMonitorQuota($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSiteMonitorQuotaWithOptions($request, $runtime);
    }

    /**
     * Queries the average statistics of a specified metric in a specified site monitoring task.
     *
     * @remarks
     * This topic provides an example to query the average statistics of the `Availability` (availability) metric in the site monitoring task `ef4cdc8b-9dc7-43e7-810e-f950e56c****`. The response shows that the availability is `100`.
     *
     * @param request - DescribeSiteMonitorStatisticsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSiteMonitorStatisticsResponse
     *
     * @param DescribeSiteMonitorStatisticsRequest $request
     * @param RuntimeOptions                       $runtime
     *
     * @return DescribeSiteMonitorStatisticsResponse
     */
    public function describeSiteMonitorStatisticsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->timeRange) {
            @$query['TimeRange'] = $request->timeRange;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSiteMonitorStatistics',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSiteMonitorStatisticsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the average statistics of a specified metric in a specified site monitoring task.
     *
     * @remarks
     * This topic provides an example to query the average statistics of the `Availability` (availability) metric in the site monitoring task `ef4cdc8b-9dc7-43e7-810e-f950e56c****`. The response shows that the availability is `100`.
     *
     * @param request - DescribeSiteMonitorStatisticsRequest
     *
     * @returns DescribeSiteMonitorStatisticsResponse
     *
     * @param DescribeSiteMonitorStatisticsRequest $request
     *
     * @return DescribeSiteMonitorStatisticsResponse
     */
    public function describeSiteMonitorStatistics($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSiteMonitorStatisticsWithOptions($request, $runtime);
    }

    /**
     * Queries the list of detection points.
     *
     * @remarks
     * This topic provides an example that queries the details of detection points for the carrier China Unicom in Beijing.
     *
     * @param request - DescribeSyntheticProbeListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSyntheticProbeListResponse
     *
     * @param DescribeSyntheticProbeListRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return DescribeSyntheticProbeListResponse
     */
    public function describeSyntheticProbeListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->city) {
            @$query['City'] = $request->city;
        }

        if (null !== $request->idcProbe) {
            @$query['IdcProbe'] = $request->idcProbe;
        }

        if (null !== $request->ipv4) {
            @$query['Ipv4'] = $request->ipv4;
        }

        if (null !== $request->ipv6) {
            @$query['Ipv6'] = $request->ipv6;
        }

        if (null !== $request->isp) {
            @$query['Isp'] = $request->isp;
        }

        if (null !== $request->lmProbe) {
            @$query['LmProbe'] = $request->lmProbe;
        }

        if (null !== $request->mbProbe) {
            @$query['MbProbe'] = $request->mbProbe;
        }

        if (null !== $request->viewAll) {
            @$query['ViewAll'] = $request->viewAll;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSyntheticProbeList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSyntheticProbeListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of detection points.
     *
     * @remarks
     * This topic provides an example that queries the details of detection points for the carrier China Unicom in Beijing.
     *
     * @param request - DescribeSyntheticProbeListRequest
     *
     * @returns DescribeSyntheticProbeListResponse
     *
     * @param DescribeSyntheticProbeListRequest $request
     *
     * @return DescribeSyntheticProbeListResponse
     */
    public function describeSyntheticProbeList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSyntheticProbeListWithOptions($request, $runtime);
    }

    /**
     * Queries the details of system events.
     *
     * @param request - DescribeSystemEventAttributeRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSystemEventAttributeResponse
     *
     * @param DescribeSystemEventAttributeRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeSystemEventAttributeResponse
     */
    public function describeSystemEventAttributeWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->eventType) {
            @$query['EventType'] = $request->eventType;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->level) {
            @$query['Level'] = $request->level;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        if (null !== $request->searchKeywords) {
            @$query['SearchKeywords'] = $request->searchKeywords;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSystemEventAttribute',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSystemEventAttributeResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the details of system events.
     *
     * @param request - DescribeSystemEventAttributeRequest
     *
     * @returns DescribeSystemEventAttributeResponse
     *
     * @param DescribeSystemEventAttributeRequest $request
     *
     * @return DescribeSystemEventAttributeResponse
     */
    public function describeSystemEventAttribute($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSystemEventAttributeWithOptions($request, $runtime);
    }

    /**
     * Queries the number of events that occurred for each Alibaba Cloud service under the current account.
     *
     * @remarks
     * ### Background information
     * You can call the [DescribeSystemEventMetaList](https://help.aliyun.com/document_detail/114972.html) operation to obtain the Alibaba Cloud services supported by CloudMonitor and their system events.
     * ### Instructions
     * This topic provides an example on how to query the number of events that occurred for Elastic Compute Service (ECS) under the current account. The response indicates that a total of three events occurred.
     *
     * @param request - DescribeSystemEventCountRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSystemEventCountResponse
     *
     * @param DescribeSystemEventCountRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return DescribeSystemEventCountResponse
     */
    public function describeSystemEventCountWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->eventType) {
            @$query['EventType'] = $request->eventType;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->level) {
            @$query['Level'] = $request->level;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        if (null !== $request->searchKeywords) {
            @$query['SearchKeywords'] = $request->searchKeywords;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSystemEventCount',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSystemEventCountResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the number of events that occurred for each Alibaba Cloud service under the current account.
     *
     * @remarks
     * ### Background information
     * You can call the [DescribeSystemEventMetaList](https://help.aliyun.com/document_detail/114972.html) operation to obtain the Alibaba Cloud services supported by CloudMonitor and their system events.
     * ### Instructions
     * This topic provides an example on how to query the number of events that occurred for Elastic Compute Service (ECS) under the current account. The response indicates that a total of three events occurred.
     *
     * @param request - DescribeSystemEventCountRequest
     *
     * @returns DescribeSystemEventCountResponse
     *
     * @param DescribeSystemEventCountRequest $request
     *
     * @return DescribeSystemEventCountResponse
     */
    public function describeSystemEventCount($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSystemEventCountWithOptions($request, $runtime);
    }

    /**
     * Queries the histogram of system event counts by time period.
     *
     * @param request - DescribeSystemEventHistogramRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSystemEventHistogramResponse
     *
     * @param DescribeSystemEventHistogramRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return DescribeSystemEventHistogramResponse
     */
    public function describeSystemEventHistogramWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->endTime) {
            @$query['EndTime'] = $request->endTime;
        }

        if (null !== $request->eventType) {
            @$query['EventType'] = $request->eventType;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->level) {
            @$query['Level'] = $request->level;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        if (null !== $request->searchKeywords) {
            @$query['SearchKeywords'] = $request->searchKeywords;
        }

        if (null !== $request->startTime) {
            @$query['StartTime'] = $request->startTime;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeSystemEventHistogram',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSystemEventHistogramResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the histogram of system event counts by time period.
     *
     * @param request - DescribeSystemEventHistogramRequest
     *
     * @returns DescribeSystemEventHistogramResponse
     *
     * @param DescribeSystemEventHistogramRequest $request
     *
     * @return DescribeSystemEventHistogramResponse
     */
    public function describeSystemEventHistogram($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSystemEventHistogramWithOptions($request, $runtime);
    }

    /**
     * Queries the metadata of system events.
     *
     * @param request - DescribeSystemEventMetaListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeSystemEventMetaListResponse
     *
     * @param DescribeSystemEventMetaListRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return DescribeSystemEventMetaListResponse
     */
    public function describeSystemEventMetaListWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'DescribeSystemEventMetaList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeSystemEventMetaListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the metadata of system events.
     *
     * @param request - DescribeSystemEventMetaListRequest
     *
     * @returns DescribeSystemEventMetaListResponse
     *
     * @param DescribeSystemEventMetaListRequest $request
     *
     * @return DescribeSystemEventMetaListResponse
     */
    public function describeSystemEventMetaList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeSystemEventMetaListWithOptions($request, $runtime);
    }

    /**
     * Queries a list of tag keys.
     *
     * @param request - DescribeTagKeyListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeTagKeyListResponse
     *
     * @param DescribeTagKeyListRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DescribeTagKeyListResponse
     */
    public function describeTagKeyListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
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
            'action' => 'DescribeTagKeyList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeTagKeyListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of tag keys.
     *
     * @param request - DescribeTagKeyListRequest
     *
     * @returns DescribeTagKeyListResponse
     *
     * @param DescribeTagKeyListRequest $request
     *
     * @return DescribeTagKeyListResponse
     */
    public function describeTagKeyList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeTagKeyListWithOptions($request, $runtime);
    }

    /**
     * Queries the tag values for a specified tag key.
     *
     * @param request - DescribeTagValueListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeTagValueListResponse
     *
     * @param DescribeTagValueListRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return DescribeTagValueListResponse
     */
    public function describeTagValueListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->tagKey) {
            @$query['TagKey'] = $request->tagKey;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeTagValueList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeTagValueListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the tag values for a specified tag key.
     *
     * @param request - DescribeTagValueListRequest
     *
     * @returns DescribeTagValueListResponse
     *
     * @param DescribeTagValueListRequest $request
     *
     * @return DescribeTagValueListResponse
     */
    public function describeTagValueList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeTagValueListWithOptions($request, $runtime);
    }

    /**
     * Queries the list of servers with abnormal detection results.
     *
     * @param request - DescribeUnhealthyHostAvailabilityRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DescribeUnhealthyHostAvailabilityResponse
     *
     * @param DescribeUnhealthyHostAvailabilityRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return DescribeUnhealthyHostAvailabilityResponse
     */
    public function describeUnhealthyHostAvailabilityWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DescribeUnhealthyHostAvailability',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DescribeUnhealthyHostAvailabilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of servers with abnormal detection results.
     *
     * @param request - DescribeUnhealthyHostAvailabilityRequest
     *
     * @returns DescribeUnhealthyHostAvailabilityResponse
     *
     * @param DescribeUnhealthyHostAvailabilityRequest $request
     *
     * @return DescribeUnhealthyHostAvailabilityResponse
     */
    public function describeUnhealthyHostAvailability($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->describeUnhealthyHostAvailabilityWithOptions($request, $runtime);
    }

    /**
     * Disables one-click alert rules.
     *
     * @param request - DisableActiveMetricRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableActiveMetricRuleResponse
     *
     * @param DisableActiveMetricRuleRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DisableActiveMetricRuleResponse
     */
    public function disableActiveMetricRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableActiveMetricRule',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableActiveMetricRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables one-click alert rules.
     *
     * @param request - DisableActiveMetricRuleRequest
     *
     * @returns DisableActiveMetricRuleResponse
     *
     * @param DisableActiveMetricRuleRequest $request
     *
     * @return DisableActiveMetricRuleResponse
     */
    public function disableActiveMetricRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableActiveMetricRuleWithOptions($request, $runtime);
    }

    /**
     * Disables one or more event-triggered alert rules.
     *
     * @param request - DisableEventRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableEventRulesResponse
     *
     * @param DisableEventRulesRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return DisableEventRulesResponse
     */
    public function disableEventRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ruleNames) {
            @$query['RuleNames'] = $request->ruleNames;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableEventRules',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableEventRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables one or more event-triggered alert rules.
     *
     * @param request - DisableEventRulesRequest
     *
     * @returns DisableEventRulesResponse
     *
     * @param DisableEventRulesRequest $request
     *
     * @return DisableEventRulesResponse
     */
    public function disableEventRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableEventRulesWithOptions($request, $runtime);
    }

    /**
     * Disables a specified availability monitoring task.
     *
     * @param request - DisableHostAvailabilityRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableHostAvailabilityResponse
     *
     * @param DisableHostAvailabilityRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return DisableHostAvailabilityResponse
     */
    public function disableHostAvailabilityWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableHostAvailability',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableHostAvailabilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables a specified availability monitoring task.
     *
     * @param request - DisableHostAvailabilityRequest
     *
     * @returns DisableHostAvailabilityResponse
     *
     * @param DisableHostAvailabilityRequest $request
     *
     * @return DisableHostAvailabilityResponse
     */
    public function disableHostAvailability($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableHostAvailabilityWithOptions($request, $runtime);
    }

    /**
     * Disables alert rules.
     *
     * @param request - DisableMetricRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableMetricRulesResponse
     *
     * @param DisableMetricRulesRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return DisableMetricRulesResponse
     */
    public function disableMetricRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->ruleId) {
            @$query['RuleId'] = $request->ruleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableMetricRules',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableMetricRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables alert rules.
     *
     * @param request - DisableMetricRulesRequest
     *
     * @returns DisableMetricRulesResponse
     *
     * @param DisableMetricRulesRequest $request
     *
     * @return DisableMetricRulesResponse
     */
    public function disableMetricRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableMetricRulesWithOptions($request, $runtime);
    }

    /**
     * Disables one or more site monitoring tasks.
     *
     * @param request - DisableSiteMonitorsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableSiteMonitorsResponse
     *
     * @param DisableSiteMonitorsRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return DisableSiteMonitorsResponse
     */
    public function disableSiteMonitorsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->taskIds) {
            @$query['TaskIds'] = $request->taskIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DisableSiteMonitors',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return DisableSiteMonitorsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Disables one or more site monitoring tasks.
     *
     * @param request - DisableSiteMonitorsRequest
     *
     * @returns DisableSiteMonitorsResponse
     *
     * @param DisableSiteMonitorsRequest $request
     *
     * @return DisableSiteMonitorsResponse
     */
    public function disableSiteMonitors($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->disableSiteMonitorsWithOptions($request, $runtime);
    }

    /**
     * Enables one-click alert rules.
     *
     * @remarks
     * This topic provides an example of setting a threshold alert rule for the `cpu_total` metric of the instance `i-uf6j91r34rnwawoo****` in the `acs_ecs_dashboard` namespace of Elastic Compute Service (ECS). The alert contact group for the alert rule is `ECS_Group`, the alert rule name is `test123`, the alert rule ID is `a151cd6023eacee2f0978e03863cc1697c89508****`, the statistical method for the Critical level is `Average`, the comparison operator for the Critical level is `GreaterThanOrEqualToThreshold`, the threshold for the Critical level is `90`, and the alert retry count for the Critical level is `3`.
     * > On August 15, 2024, Statistics validation was added. The statistical value must be the Statistics value corresponding to the metric. For more information about how to obtain the value of this parameter, see [Alibaba Cloud service monitoring metrics](https://www.alibabacloud.com/help/en/cms/support/appendix-1-metrics).
     *
     * @param request - EnableActiveMetricRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableActiveMetricRuleResponse
     *
     * @param EnableActiveMetricRuleRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return EnableActiveMetricRuleResponse
     */
    public function enableActiveMetricRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableActiveMetricRule',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableActiveMetricRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables one-click alert rules.
     *
     * @remarks
     * This topic provides an example of setting a threshold alert rule for the `cpu_total` metric of the instance `i-uf6j91r34rnwawoo****` in the `acs_ecs_dashboard` namespace of Elastic Compute Service (ECS). The alert contact group for the alert rule is `ECS_Group`, the alert rule name is `test123`, the alert rule ID is `a151cd6023eacee2f0978e03863cc1697c89508****`, the statistical method for the Critical level is `Average`, the comparison operator for the Critical level is `GreaterThanOrEqualToThreshold`, the threshold for the Critical level is `90`, and the alert retry count for the Critical level is `3`.
     * > On August 15, 2024, Statistics validation was added. The statistical value must be the Statistics value corresponding to the metric. For more information about how to obtain the value of this parameter, see [Alibaba Cloud service monitoring metrics](https://www.alibabacloud.com/help/en/cms/support/appendix-1-metrics).
     *
     * @param request - EnableActiveMetricRuleRequest
     *
     * @returns EnableActiveMetricRuleResponse
     *
     * @param EnableActiveMetricRuleRequest $request
     *
     * @return EnableActiveMetricRuleResponse
     */
    public function enableActiveMetricRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableActiveMetricRuleWithOptions($request, $runtime);
    }

    /**
     * Enables one or more event monitoring alert rules.
     *
     * @param request - EnableEventRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableEventRulesResponse
     *
     * @param EnableEventRulesRequest $request
     * @param RuntimeOptions          $runtime
     *
     * @return EnableEventRulesResponse
     */
    public function enableEventRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ruleNames) {
            @$query['RuleNames'] = $request->ruleNames;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableEventRules',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableEventRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables one or more event monitoring alert rules.
     *
     * @param request - EnableEventRulesRequest
     *
     * @returns EnableEventRulesResponse
     *
     * @param EnableEventRulesRequest $request
     *
     * @return EnableEventRulesResponse
     */
    public function enableEventRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableEventRulesWithOptions($request, $runtime);
    }

    /**
     * Enables the specified availability monitoring task.
     *
     * @param request - EnableHostAvailabilityRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableHostAvailabilityResponse
     *
     * @param EnableHostAvailabilityRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return EnableHostAvailabilityResponse
     */
    public function enableHostAvailabilityWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableHostAvailability',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableHostAvailabilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables the specified availability monitoring task.
     *
     * @param request - EnableHostAvailabilityRequest
     *
     * @returns EnableHostAvailabilityResponse
     *
     * @param EnableHostAvailabilityRequest $request
     *
     * @return EnableHostAvailabilityResponse
     */
    public function enableHostAvailability($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableHostAvailabilityWithOptions($request, $runtime);
    }

    /**
     * Enables or disables multiple blacklist policies at a time.
     *
     * @param request - EnableMetricRuleBlackListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableMetricRuleBlackListResponse
     *
     * @param EnableMetricRuleBlackListRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return EnableMetricRuleBlackListResponse
     */
    public function enableMetricRuleBlackListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->isEnable) {
            @$query['IsEnable'] = $request->isEnable;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableMetricRuleBlackList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableMetricRuleBlackListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables or disables multiple blacklist policies at a time.
     *
     * @param request - EnableMetricRuleBlackListRequest
     *
     * @returns EnableMetricRuleBlackListResponse
     *
     * @param EnableMetricRuleBlackListRequest $request
     *
     * @return EnableMetricRuleBlackListResponse
     */
    public function enableMetricRuleBlackList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableMetricRuleBlackListWithOptions($request, $runtime);
    }

    /**
     * Enables one or more alert rules.
     *
     * @param request - EnableMetricRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableMetricRulesResponse
     *
     * @param EnableMetricRulesRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return EnableMetricRulesResponse
     */
    public function enableMetricRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->ruleId) {
            @$query['RuleId'] = $request->ruleId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableMetricRules',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableMetricRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables one or more alert rules.
     *
     * @param request - EnableMetricRulesRequest
     *
     * @returns EnableMetricRulesResponse
     *
     * @param EnableMetricRulesRequest $request
     *
     * @return EnableMetricRulesResponse
     */
    public function enableMetricRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableMetricRulesWithOptions($request, $runtime);
    }

    /**
     * Enables site monitoring tasks.
     *
     * @param request - EnableSiteMonitorsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableSiteMonitorsResponse
     *
     * @param EnableSiteMonitorsRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return EnableSiteMonitorsResponse
     */
    public function enableSiteMonitorsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->taskIds) {
            @$query['TaskIds'] = $request->taskIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'EnableSiteMonitors',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return EnableSiteMonitorsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Enables site monitoring tasks.
     *
     * @param request - EnableSiteMonitorsRequest
     *
     * @returns EnableSiteMonitorsResponse
     *
     * @param EnableSiteMonitorsRequest $request
     *
     * @return EnableSiteMonitorsResponse
     */
    public function enableSiteMonitors($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->enableSiteMonitorsWithOptions($request, $runtime);
    }

    /**
     * Retrieves the OSS pre-signed upload URL for a synthetic monitoring file and returns the file name generated by the server.
     *
     * @param request - GetSyntheticFileUploadURLRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSyntheticFileUploadURLResponse
     *
     * @param GetSyntheticFileUploadURLRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return GetSyntheticFileUploadURLResponse
     */
    public function getSyntheticFileUploadURLWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fileName) {
            @$query['FileName'] = $request->fileName;
        }

        if (null !== $request->fileType) {
            @$query['FileType'] = $request->fileType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetSyntheticFileUploadURL',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return GetSyntheticFileUploadURLResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the OSS pre-signed upload URL for a synthetic monitoring file and returns the file name generated by the server.
     *
     * @param request - GetSyntheticFileUploadURLRequest
     *
     * @returns GetSyntheticFileUploadURLResponse
     *
     * @param GetSyntheticFileUploadURLRequest $request
     *
     * @return GetSyntheticFileUploadURLResponse
     */
    public function getSyntheticFileUploadURL($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->getSyntheticFileUploadURLWithOptions($request, $runtime);
    }

    /**
     * Installs the CloudMonitor agent on a specified Alibaba Cloud host.
     *
     * @remarks
     * ## Before you begin
     * Make sure that the Cloud Assistant agent is installed on the Alibaba Cloud host. For more information about how to install the Cloud Assistant agent, see [Cloud Assistant overview](https://help.aliyun.com/document_detail/64601.html).
     * ## Background information
     * This operation applies only to Alibaba Cloud hosts, which are ECS instances.
     * The success rate of installing the CloudMonitor agent by calling this API operation is approximately 95%. If the installation fails, install the agent manually. For more information about how to install the CloudMonitor agent, see [Install and uninstall the C++ agent](https://help.aliyun.com/document_detail/183482.html).
     * ## Usage notes
     * This topic provides an example to show how to forcibly install the latest version of the CloudMonitor agent on the Alibaba Cloud host `i-m5e0k0bexac8tykr****`.
     *
     * @param request - InstallMonitoringAgentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns InstallMonitoringAgentResponse
     *
     * @param InstallMonitoringAgentRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return InstallMonitoringAgentResponse
     */
    public function installMonitoringAgentWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->force) {
            @$query['Force'] = $request->force;
        }

        if (null !== $request->installCommand) {
            @$query['InstallCommand'] = $request->installCommand;
        }

        if (null !== $request->instanceIds) {
            @$query['InstanceIds'] = $request->instanceIds;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'InstallMonitoringAgent',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return InstallMonitoringAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Installs the CloudMonitor agent on a specified Alibaba Cloud host.
     *
     * @remarks
     * ## Before you begin
     * Make sure that the Cloud Assistant agent is installed on the Alibaba Cloud host. For more information about how to install the Cloud Assistant agent, see [Cloud Assistant overview](https://help.aliyun.com/document_detail/64601.html).
     * ## Background information
     * This operation applies only to Alibaba Cloud hosts, which are ECS instances.
     * The success rate of installing the CloudMonitor agent by calling this API operation is approximately 95%. If the installation fails, install the agent manually. For more information about how to install the CloudMonitor agent, see [Install and uninstall the C++ agent](https://help.aliyun.com/document_detail/183482.html).
     * ## Usage notes
     * This topic provides an example to show how to forcibly install the latest version of the CloudMonitor agent on the Alibaba Cloud host `i-m5e0k0bexac8tykr****`.
     *
     * @param request - InstallMonitoringAgentRequest
     *
     * @returns InstallMonitoringAgentResponse
     *
     * @param InstallMonitoringAgentRequest $request
     *
     * @return InstallMonitoringAgentResponse
     */
    public function installMonitoringAgent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->installMonitoringAgentWithOptions($request, $runtime);
    }

    /**
     * Modifies the process monitoring in an application group.
     *
     * @param request - ModifyGroupMonitoringAgentProcessRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyGroupMonitoringAgentProcessResponse
     *
     * @param ModifyGroupMonitoringAgentProcessRequest $request
     * @param RuntimeOptions                           $runtime
     *
     * @return ModifyGroupMonitoringAgentProcessResponse
     */
    public function modifyGroupMonitoringAgentProcessWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alertConfig) {
            @$query['AlertConfig'] = $request->alertConfig;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->matchExpressFilterRelation) {
            @$query['MatchExpressFilterRelation'] = $request->matchExpressFilterRelation;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyGroupMonitoringAgentProcess',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyGroupMonitoringAgentProcessResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the process monitoring in an application group.
     *
     * @param request - ModifyGroupMonitoringAgentProcessRequest
     *
     * @returns ModifyGroupMonitoringAgentProcessResponse
     *
     * @param ModifyGroupMonitoringAgentProcessRequest $request
     *
     * @return ModifyGroupMonitoringAgentProcessResponse
     */
    public function modifyGroupMonitoringAgentProcess($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyGroupMonitoringAgentProcessWithOptions($request, $runtime);
    }

    /**
     * Modifies an availability monitoring task.
     *
     * @remarks
     * This topic provides an example on how to change the name of availability monitoring task `12345` in application group `123456` to `task2`.
     *
     * @param request - ModifyHostAvailabilityRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyHostAvailabilityResponse
     *
     * @param ModifyHostAvailabilityRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return ModifyHostAvailabilityResponse
     */
    public function modifyHostAvailabilityWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alertConfigEscalationList) {
            @$query['AlertConfigEscalationList'] = $request->alertConfigEscalationList;
        }

        if (null !== $request->alertConfigTargetList) {
            @$query['AlertConfigTargetList'] = $request->alertConfigTargetList;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->instanceList) {
            @$query['InstanceList'] = $request->instanceList;
        }

        if (null !== $request->taskName) {
            @$query['TaskName'] = $request->taskName;
        }

        if (null !== $request->taskScope) {
            @$query['TaskScope'] = $request->taskScope;
        }

        if (null !== $request->alertConfig) {
            @$query['AlertConfig'] = $request->alertConfig;
        }

        if (null !== $request->taskOption) {
            @$query['TaskOption'] = $request->taskOption;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyHostAvailability',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyHostAvailabilityResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies an availability monitoring task.
     *
     * @remarks
     * This topic provides an example on how to change the name of availability monitoring task `12345` in application group `123456` to `task2`.
     *
     * @param request - ModifyHostAvailabilityRequest
     *
     * @returns ModifyHostAvailabilityResponse
     *
     * @param ModifyHostAvailabilityRequest $request
     *
     * @return ModifyHostAvailabilityResponse
     */
    public function modifyHostAvailability($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyHostAvailabilityWithOptions($request, $runtime);
    }

    /**
     * Modifies the display information of a non-Alibaba Cloud host.
     *
     * @remarks
     *
     * @param request - ModifyHostInfoRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyHostInfoResponse
     *
     * @param ModifyHostInfoRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return ModifyHostInfoResponse
     */
    public function modifyHostInfoWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->hostName) {
            @$query['HostName'] = $request->hostName;
        }

        if (null !== $request->instanceId) {
            @$query['InstanceId'] = $request->instanceId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyHostInfo',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyHostInfoResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the display information of a non-Alibaba Cloud host.
     *
     * @remarks
     *
     * @param request - ModifyHostInfoRequest
     *
     * @returns ModifyHostInfoResponse
     *
     * @param ModifyHostInfoRequest $request
     *
     * @return ModifyHostInfoResponse
     */
    public function modifyHostInfo($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyHostInfoWithOptions($request, $runtime);
    }

    /**
     * Calls the ModifyHybridMonitorNamespace operation to modify a metric store.
     *
     * @remarks
     * This topic provides an example on how to change the data storage duration of the metric store `aliyun` to `cms.s1.2xlarge`. The response shows that the metric store is modified.
     *
     * @param request - ModifyHybridMonitorNamespaceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyHybridMonitorNamespaceResponse
     *
     * @param ModifyHybridMonitorNamespaceRequest $request
     * @param RuntimeOptions                      $runtime
     *
     * @return ModifyHybridMonitorNamespaceResponse
     */
    public function modifyHybridMonitorNamespaceWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->spec) {
            @$query['Spec'] = $request->spec;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyHybridMonitorNamespace',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyHybridMonitorNamespaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Calls the ModifyHybridMonitorNamespace operation to modify a metric store.
     *
     * @remarks
     * This topic provides an example on how to change the data storage duration of the metric store `aliyun` to `cms.s1.2xlarge`. The response shows that the metric store is modified.
     *
     * @param request - ModifyHybridMonitorNamespaceRequest
     *
     * @returns ModifyHybridMonitorNamespaceResponse
     *
     * @param ModifyHybridMonitorNamespaceRequest $request
     *
     * @return ModifyHybridMonitorNamespaceResponse
     */
    public function modifyHybridMonitorNamespace($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyHybridMonitorNamespaceWithOptions($request, $runtime);
    }

    /**
     * Modifies a Logstore group by calling the ModifyHybridMonitorSLSGroup operation.
     *
     * @remarks
     * This topic provides an example on how to change the Logstore in the `aliyun-project` log project in the `ap-southeast-1` region of the Logstore group `Logstore_test` to `Logstore-aliyun-all`. The response shows that the Logstore group is modified.
     *
     * @param request - ModifyHybridMonitorSLSGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyHybridMonitorSLSGroupResponse
     *
     * @param ModifyHybridMonitorSLSGroupRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ModifyHybridMonitorSLSGroupResponse
     */
    public function modifyHybridMonitorSLSGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->SLSGroupConfig) {
            @$query['SLSGroupConfig'] = $request->SLSGroupConfig;
        }

        if (null !== $request->SLSGroupDescription) {
            @$query['SLSGroupDescription'] = $request->SLSGroupDescription;
        }

        if (null !== $request->SLSGroupName) {
            @$query['SLSGroupName'] = $request->SLSGroupName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyHybridMonitorSLSGroup',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyHybridMonitorSLSGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies a Logstore group by calling the ModifyHybridMonitorSLSGroup operation.
     *
     * @remarks
     * This topic provides an example on how to change the Logstore in the `aliyun-project` log project in the `ap-southeast-1` region of the Logstore group `Logstore_test` to `Logstore-aliyun-all`. The response shows that the Logstore group is modified.
     *
     * @param request - ModifyHybridMonitorSLSGroupRequest
     *
     * @returns ModifyHybridMonitorSLSGroupResponse
     *
     * @param ModifyHybridMonitorSLSGroupRequest $request
     *
     * @return ModifyHybridMonitorSLSGroupResponse
     */
    public function modifyHybridMonitorSLSGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyHybridMonitorSLSGroupWithOptions($request, $runtime);
    }

    /**
     * Modifies the metric for Simple Log Service (SLS) logs.
     *
     * @remarks
     * This topic provides an example of changing the collection interval of the SLS log monitoring task `36****` to `15` seconds. The response indicates that the metric is successfully modified.
     *
     * @param request - ModifyHybridMonitorTaskRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyHybridMonitorTaskResponse
     *
     * @param ModifyHybridMonitorTaskRequest $request
     * @param RuntimeOptions                 $runtime
     *
     * @return ModifyHybridMonitorTaskResponse
     */
    public function modifyHybridMonitorTaskWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->attachLabels) {
            @$query['AttachLabels'] = $request->attachLabels;
        }

        if (null !== $request->collectInterval) {
            @$query['CollectInterval'] = $request->collectInterval;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->SLSProcessConfig) {
            @$query['SLSProcessConfig'] = $request->SLSProcessConfig;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->taskName) {
            @$query['TaskName'] = $request->taskName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyHybridMonitorTask',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyHybridMonitorTaskResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies the metric for Simple Log Service (SLS) logs.
     *
     * @remarks
     * This topic provides an example of changing the collection interval of the SLS log monitoring task `36****` to `15` seconds. The response indicates that the metric is successfully modified.
     *
     * @param request - ModifyHybridMonitorTaskRequest
     *
     * @returns ModifyHybridMonitorTaskResponse
     *
     * @param ModifyHybridMonitorTaskRequest $request
     *
     * @return ModifyHybridMonitorTaskResponse
     */
    public function modifyHybridMonitorTask($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyHybridMonitorTaskWithOptions($request, $runtime);
    }

    /**
     * Modifies an alert blacklist policy.
     *
     * @param request - ModifyMetricRuleBlackListRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyMetricRuleBlackListResponse
     *
     * @param ModifyMetricRuleBlackListRequest $request
     * @param RuntimeOptions                   $runtime
     *
     * @return ModifyMetricRuleBlackListResponse
     */
    public function modifyMetricRuleBlackListWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->effectiveTime) {
            @$query['EffectiveTime'] = $request->effectiveTime;
        }

        if (null !== $request->enableEndTime) {
            @$query['EnableEndTime'] = $request->enableEndTime;
        }

        if (null !== $request->enableStartTime) {
            @$query['EnableStartTime'] = $request->enableStartTime;
        }

        if (null !== $request->id) {
            @$query['Id'] = $request->id;
        }

        if (null !== $request->instances) {
            @$query['Instances'] = $request->instances;
        }

        if (null !== $request->metrics) {
            @$query['Metrics'] = $request->metrics;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->scopeType) {
            @$query['ScopeType'] = $request->scopeType;
        }

        if (null !== $request->scopeValue) {
            @$query['ScopeValue'] = $request->scopeValue;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyMetricRuleBlackList',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyMetricRuleBlackListResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies an alert blacklist policy.
     *
     * @param request - ModifyMetricRuleBlackListRequest
     *
     * @returns ModifyMetricRuleBlackListResponse
     *
     * @param ModifyMetricRuleBlackListRequest $request
     *
     * @return ModifyMetricRuleBlackListResponse
     */
    public function modifyMetricRuleBlackList($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyMetricRuleBlackListWithOptions($request, $runtime);
    }

    /**
     * Modifies an alert template.
     *
     * @remarks
     * This topic provides an example on how to modify the alert template `123456` of version `1`. In this example, the alert level is modified to `Critical`, the statistical method to `Average`, the threshold comparison operator to `GreaterThanOrEqualToThreshold`, the alert threshold to `90`, and the number of alert retries to `3`. The response indicates that the alert template is successfully modified.
     *
     * @param request - ModifyMetricRuleTemplateRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyMetricRuleTemplateResponse
     *
     * @param ModifyMetricRuleTemplateRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return ModifyMetricRuleTemplateResponse
     */
    public function modifyMetricRuleTemplateWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alertTemplates) {
            @$query['AlertTemplates'] = $request->alertTemplates;
        }

        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->restVersion) {
            @$query['RestVersion'] = $request->restVersion;
        }

        if (null !== $request->templateId) {
            @$query['TemplateId'] = $request->templateId;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyMetricRuleTemplate',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyMetricRuleTemplateResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies an alert template.
     *
     * @remarks
     * This topic provides an example on how to modify the alert template `123456` of version `1`. In this example, the alert level is modified to `Critical`, the statistical method to `Average`, the threshold comparison operator to `GreaterThanOrEqualToThreshold`, the alert threshold to `90`, and the number of alert retries to `3`. The response indicates that the alert template is successfully modified.
     *
     * @param request - ModifyMetricRuleTemplateRequest
     *
     * @returns ModifyMetricRuleTemplateResponse
     *
     * @param ModifyMetricRuleTemplateRequest $request
     *
     * @return ModifyMetricRuleTemplateResponse
     */
    public function modifyMetricRuleTemplate($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyMetricRuleTemplateWithOptions($request, $runtime);
    }

    /**
     * Modifies an application group.
     *
     * @param request - ModifyMonitorGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyMonitorGroupResponse
     *
     * @param ModifyMonitorGroupRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return ModifyMonitorGroupResponse
     */
    public function modifyMonitorGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactGroups) {
            @$query['ContactGroups'] = $request->contactGroups;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyMonitorGroup',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyMonitorGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies an application group.
     *
     * @param request - ModifyMonitorGroupRequest
     *
     * @returns ModifyMonitorGroupResponse
     *
     * @param ModifyMonitorGroupRequest $request
     *
     * @return ModifyMonitorGroupResponse
     */
    public function modifyMonitorGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyMonitorGroupWithOptions($request, $runtime);
    }

    /**
     * The ModifyMonitorGroupInstances operation modifies the resources in an application group.
     *
     * @param request - ModifyMonitorGroupInstancesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifyMonitorGroupInstancesResponse
     *
     * @param ModifyMonitorGroupInstancesRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ModifyMonitorGroupInstancesResponse
     */
    public function modifyMonitorGroupInstancesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->instances) {
            @$query['Instances'] = $request->instances;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifyMonitorGroupInstances',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifyMonitorGroupInstancesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * The ModifyMonitorGroupInstances operation modifies the resources in an application group.
     *
     * @param request - ModifyMonitorGroupInstancesRequest
     *
     * @returns ModifyMonitorGroupInstancesResponse
     *
     * @param ModifyMonitorGroupInstancesRequest $request
     *
     * @return ModifyMonitorGroupInstancesResponse
     */
    public function modifyMonitorGroupInstances($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifyMonitorGroupInstancesWithOptions($request, $runtime);
    }

    /**
     * Modifies a site monitoring task.
     *
     * @remarks
     * This operation modifies an existing site monitoring task. First, call [DescribeSiteMonitorList](https://www.alibabacloud.com/help/en/cms/cloudmonitor-1-0/developer-reference/api-cms-2019-01-01-describesitemonitorlist) to query the tasks within the target account and obtain the `TaskId`. If no task exists, use CreateSiteMonitor to create one. Before creation, call [DescribeMonitorResourceQuotaAttribute](https://www.alibabacloud.com/help/en/cms/cloudmonitor-1-0/developer-reference/api-cms-2019-01-01-describemonitorresourcequotaattribute) to verify the quota and usage of `ResourceQuota.SiteMonitorTask` and the `SuitInfo` plan details. If no quota is available for creation, adjust the plan or quota first.
     *
     * @param request - ModifySiteMonitorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ModifySiteMonitorResponse
     *
     * @param ModifySiteMonitorRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return ModifySiteMonitorResponse
     */
    public function modifySiteMonitorWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->address) {
            @$query['Address'] = $request->address;
        }

        if (null !== $request->alertIds) {
            @$query['AlertIds'] = $request->alertIds;
        }

        if (null !== $request->customSchedule) {
            @$query['CustomSchedule'] = $request->customSchedule;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->interval) {
            @$query['Interval'] = $request->interval;
        }

        if (null !== $request->intervalUnit) {
            @$query['IntervalUnit'] = $request->intervalUnit;
        }

        if (null !== $request->ispCities) {
            @$query['IspCities'] = $request->ispCities;
        }

        if (null !== $request->optionsJson) {
            @$query['OptionsJson'] = $request->optionsJson;
        }

        if (null !== $request->taskId) {
            @$query['TaskId'] = $request->taskId;
        }

        if (null !== $request->taskName) {
            @$query['TaskName'] = $request->taskName;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ModifySiteMonitor',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ModifySiteMonitorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Modifies a site monitoring task.
     *
     * @remarks
     * This operation modifies an existing site monitoring task. First, call [DescribeSiteMonitorList](https://www.alibabacloud.com/help/en/cms/cloudmonitor-1-0/developer-reference/api-cms-2019-01-01-describesitemonitorlist) to query the tasks within the target account and obtain the `TaskId`. If no task exists, use CreateSiteMonitor to create one. Before creation, call [DescribeMonitorResourceQuotaAttribute](https://www.alibabacloud.com/help/en/cms/cloudmonitor-1-0/developer-reference/api-cms-2019-01-01-describemonitorresourcequotaattribute) to verify the quota and usage of `ResourceQuota.SiteMonitorTask` and the `SuitInfo` plan details. If no quota is available for creation, adjust the plan or quota first.
     *
     * @param request - ModifySiteMonitorRequest
     *
     * @returns ModifySiteMonitorResponse
     *
     * @param ModifySiteMonitorRequest $request
     *
     * @return ModifySiteMonitorResponse
     */
    public function modifySiteMonitor($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->modifySiteMonitorWithOptions($request, $runtime);
    }

    /**
     * Activates the pay-as-you-go CloudMonitor service and returns the order ID upon successful activation.
     *
     * @deprecated OpenAPI OpenCmsService is deprecated
     *
     * @param request - OpenCmsServiceRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OpenCmsServiceResponse
     *
     * @param OpenCmsServiceRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return OpenCmsServiceResponse
     */
    public function openCmsServiceWithOptions($request, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([]);
        $params = new Params([
            'action' => 'OpenCmsService',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return OpenCmsServiceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Activates the pay-as-you-go CloudMonitor service and returns the order ID upon successful activation.
     *
     * @deprecated OpenAPI OpenCmsService is deprecated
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

        return $this->openCmsServiceWithOptions($request, $runtime);
    }

    /**
     * upsert 报警通知策略关联.
     *
     * @param request - PutAlertStrategyRelationRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutAlertStrategyRelationResponse
     *
     * @param PutAlertStrategyRelationRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return PutAlertStrategyRelationResponse
     */
    public function putAlertStrategyRelationWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->alertName) {
            @$query['AlertName'] = $request->alertName;
        }

        if (null !== $request->strategyUuid) {
            @$query['StrategyUuid'] = $request->strategyUuid;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutAlertStrategyRelation',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutAlertStrategyRelationResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * upsert 报警通知策略关联.
     *
     * @param request - PutAlertStrategyRelationRequest
     *
     * @returns PutAlertStrategyRelationResponse
     *
     * @param PutAlertStrategyRelationRequest $request
     *
     * @return PutAlertStrategyRelationResponse
     */
    public function putAlertStrategyRelation($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putAlertStrategyRelationWithOptions($request, $runtime);
    }

    /**
     * Creates or modifies an alert contact.
     *
     * @param request - PutContactRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutContactResponse
     *
     * @param PutContactRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return PutContactResponse
     */
    public function putContactWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactName) {
            @$query['ContactName'] = $request->contactName;
        }

        if (null !== $request->describe) {
            @$query['Describe'] = $request->describe;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->lang) {
            @$query['Lang'] = $request->lang;
        }

        if (null !== $request->channels) {
            @$query['Channels'] = $request->channels;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutContact',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutContactResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates or modifies an alert contact.
     *
     * @param request - PutContactRequest
     *
     * @returns PutContactResponse
     *
     * @param PutContactRequest $request
     *
     * @return PutContactResponse
     */
    public function putContact($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putContactWithOptions($request, $runtime);
    }

    /**
     * Creates or modifies an alert contact group.
     *
     * @param request - PutContactGroupRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutContactGroupResponse
     *
     * @param PutContactGroupRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return PutContactGroupResponse
     */
    public function putContactGroupWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactGroupName) {
            @$query['ContactGroupName'] = $request->contactGroupName;
        }

        if (null !== $request->contactNames) {
            @$query['ContactNames'] = $request->contactNames;
        }

        if (null !== $request->describe) {
            @$query['Describe'] = $request->describe;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->enableSubscribed) {
            @$query['EnableSubscribed'] = $request->enableSubscribed;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutContactGroup',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutContactGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates or modifies an alert contact group.
     *
     * @param request - PutContactGroupRequest
     *
     * @returns PutContactGroupResponse
     *
     * @param PutContactGroupRequest $request
     *
     * @return PutContactGroupResponse
     */
    public function putContactGroup($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putContactGroupWithOptions($request, $runtime);
    }

    /**
     * Reports monitoring data for custom events.
     *
     * @param request - PutCustomEventRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutCustomEventResponse
     *
     * @param PutCustomEventRequest $request
     * @param RuntimeOptions        $runtime
     *
     * @return PutCustomEventResponse
     */
    public function putCustomEventWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->eventInfo) {
            @$query['EventInfo'] = $request->eventInfo;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutCustomEvent',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutCustomEventResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Reports monitoring data for custom events.
     *
     * @param request - PutCustomEventRequest
     *
     * @returns PutCustomEventResponse
     *
     * @param PutCustomEventRequest $request
     *
     * @return PutCustomEventResponse
     */
    public function putCustomEvent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putCustomEventWithOptions($request, $runtime);
    }

    /**
     * Creates a custom event-triggered alert rule.
     *
     * @remarks
     * Before calling this operation, call the PutCustomEvent operation to report the monitoring data of custom events. For more information, see [PutCustomEvent](https://help.aliyun.com/document_detail/115012.html).
     *
     * @param request - PutCustomEventRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutCustomEventRuleResponse
     *
     * @param PutCustomEventRuleRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return PutCustomEventRuleResponse
     */
    public function putCustomEventRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactGroups) {
            @$query['ContactGroups'] = $request->contactGroups;
        }

        if (null !== $request->effectiveInterval) {
            @$query['EffectiveInterval'] = $request->effectiveInterval;
        }

        if (null !== $request->emailSubject) {
            @$query['EmailSubject'] = $request->emailSubject;
        }

        if (null !== $request->eventName) {
            @$query['EventName'] = $request->eventName;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->level) {
            @$query['Level'] = $request->level;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->ruleId) {
            @$query['RuleId'] = $request->ruleId;
        }

        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        if (null !== $request->threshold) {
            @$query['Threshold'] = $request->threshold;
        }

        if (null !== $request->webhook) {
            @$query['Webhook'] = $request->webhook;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutCustomEventRule',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutCustomEventRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a custom event-triggered alert rule.
     *
     * @remarks
     * Before calling this operation, call the PutCustomEvent operation to report the monitoring data of custom events. For more information, see [PutCustomEvent](https://help.aliyun.com/document_detail/115012.html).
     *
     * @param request - PutCustomEventRuleRequest
     *
     * @returns PutCustomEventRuleResponse
     *
     * @param PutCustomEventRuleRequest $request
     *
     * @return PutCustomEventRuleResponse
     */
    public function putCustomEventRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putCustomEventRuleWithOptions($request, $runtime);
    }

    /**
     * Reports custom monitoring data.
     *
     * @remarks
     * > Use the [PutHybridMonitorMetricData](https://help.aliyun.com/document_detail/383455.html) operation in Hybrid Cloud Monitoring.
     *
     * @param request - PutCustomMetricRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutCustomMetricResponse
     *
     * @param PutCustomMetricRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return PutCustomMetricResponse
     */
    public function putCustomMetricWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->metricList) {
            @$query['MetricList'] = $request->metricList;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutCustomMetric',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutCustomMetricResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Reports custom monitoring data.
     *
     * @remarks
     * > Use the [PutHybridMonitorMetricData](https://help.aliyun.com/document_detail/383455.html) operation in Hybrid Cloud Monitoring.
     *
     * @param request - PutCustomMetricRequest
     *
     * @returns PutCustomMetricResponse
     *
     * @param PutCustomMetricRequest $request
     *
     * @return PutCustomMetricResponse
     */
    public function putCustomMetric($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putCustomMetricWithOptions($request, $runtime);
    }

    /**
     * Creates an alert rule for custom monitoring.
     *
     * @remarks
     * Before calling this operation, call the PutCustomMetric operation to report custom monitoring data. For more information, see [PutCustomMetric](https://help.aliyun.com/document_detail/115004.html).
     *
     * @param request - PutCustomMetricRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutCustomMetricRuleResponse
     *
     * @param PutCustomMetricRuleRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return PutCustomMetricRuleResponse
     */
    public function putCustomMetricRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->comparisonOperator) {
            @$query['ComparisonOperator'] = $request->comparisonOperator;
        }

        if (null !== $request->contactGroups) {
            @$query['ContactGroups'] = $request->contactGroups;
        }

        if (null !== $request->effectiveInterval) {
            @$query['EffectiveInterval'] = $request->effectiveInterval;
        }

        if (null !== $request->emailSubject) {
            @$query['EmailSubject'] = $request->emailSubject;
        }

        if (null !== $request->evaluationCount) {
            @$query['EvaluationCount'] = $request->evaluationCount;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->level) {
            @$query['Level'] = $request->level;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->resources) {
            @$query['Resources'] = $request->resources;
        }

        if (null !== $request->ruleId) {
            @$query['RuleId'] = $request->ruleId;
        }

        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        if (null !== $request->silenceTime) {
            @$query['SilenceTime'] = $request->silenceTime;
        }

        if (null !== $request->statistics) {
            @$query['Statistics'] = $request->statistics;
        }

        if (null !== $request->threshold) {
            @$query['Threshold'] = $request->threshold;
        }

        if (null !== $request->webhook) {
            @$query['Webhook'] = $request->webhook;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutCustomMetricRule',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutCustomMetricRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an alert rule for custom monitoring.
     *
     * @remarks
     * Before calling this operation, call the PutCustomMetric operation to report custom monitoring data. For more information, see [PutCustomMetric](https://help.aliyun.com/document_detail/115004.html).
     *
     * @param request - PutCustomMetricRuleRequest
     *
     * @returns PutCustomMetricRuleResponse
     *
     * @param PutCustomMetricRuleRequest $request
     *
     * @return PutCustomMetricRuleResponse
     */
    public function putCustomMetricRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putCustomMetricRuleWithOptions($request, $runtime);
    }

    /**
     * Creates or modifies an event-triggered alert rule.
     *
     * @remarks
     * If the alert rule name does not exist, a new alert rule is created. If the alert rule name already exists, the existing alert rule is modified.
     * This topic provides an example of creating an event-triggered alert rule named `myRuleName` for the `ecs` Alibaba Cloud service.
     *
     * @param request - PutEventRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutEventRuleResponse
     *
     * @param PutEventRuleRequest $request
     * @param RuntimeOptions      $runtime
     *
     * @return PutEventRuleResponse
     */
    public function putEventRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['Description'] = $request->description;
        }

        if (null !== $request->eventPattern) {
            @$query['EventPattern'] = $request->eventPattern;
        }

        if (null !== $request->eventType) {
            @$query['EventType'] = $request->eventType;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        if (null !== $request->silenceTime) {
            @$query['SilenceTime'] = $request->silenceTime;
        }

        if (null !== $request->state) {
            @$query['State'] = $request->state;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutEventRule',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutEventRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates or modifies an event-triggered alert rule.
     *
     * @remarks
     * If the alert rule name does not exist, a new alert rule is created. If the alert rule name already exists, the existing alert rule is modified.
     * This topic provides an example of creating an event-triggered alert rule named `myRuleName` for the `ecs` Alibaba Cloud service.
     *
     * @param request - PutEventRuleRequest
     *
     * @returns PutEventRuleResponse
     *
     * @param PutEventRuleRequest $request
     *
     * @return PutEventRuleResponse
     */
    public function putEventRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putEventRuleWithOptions($request, $runtime);
    }

    /**
     * Adds or modifies the notification channels for a rule.
     *
     * @param request - PutEventRuleTargetsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutEventRuleTargetsResponse
     *
     * @param PutEventRuleTargetsRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return PutEventRuleTargetsResponse
     */
    public function putEventRuleTargetsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->contactParameters) {
            @$query['ContactParameters'] = $request->contactParameters;
        }

        if (null !== $request->fcParameters) {
            @$query['FcParameters'] = $request->fcParameters;
        }

        if (null !== $request->mnsParameters) {
            @$query['MnsParameters'] = $request->mnsParameters;
        }

        if (null !== $request->openApiParameters) {
            @$query['OpenApiParameters'] = $request->openApiParameters;
        }

        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        if (null !== $request->slsParameters) {
            @$query['SlsParameters'] = $request->slsParameters;
        }

        if (null !== $request->webhookParameters) {
            @$query['WebhookParameters'] = $request->webhookParameters;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutEventRuleTargets',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutEventRuleTargetsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds or modifies the notification channels for a rule.
     *
     * @param request - PutEventRuleTargetsRequest
     *
     * @returns PutEventRuleTargetsResponse
     *
     * @param PutEventRuleTargetsRequest $request
     *
     * @return PutEventRuleTargetsResponse
     */
    public function putEventRuleTargets($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putEventRuleTargetsWithOptions($request, $runtime);
    }

    /**
     * Creates or modifies a monitoring data export configuration.
     *
     * @remarks
     * > Currently, only Simple Log Service (SLS) is supported. More services will be supported for export in the future.
     *
     * @deprecated OpenAPI PutExporterOutput is deprecated
     *
     * @param request - PutExporterOutputRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutExporterOutputResponse
     *
     * @param PutExporterOutputRequest $request
     * @param RuntimeOptions           $runtime
     *
     * @return PutExporterOutputResponse
     */
    public function putExporterOutputWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->configJson) {
            @$query['ConfigJson'] = $request->configJson;
        }

        if (null !== $request->desc) {
            @$query['Desc'] = $request->desc;
        }

        if (null !== $request->destName) {
            @$query['DestName'] = $request->destName;
        }

        if (null !== $request->destType) {
            @$query['DestType'] = $request->destType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutExporterOutput',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutExporterOutputResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Creates or modifies a monitoring data export configuration.
     *
     * @remarks
     * > Currently, only Simple Log Service (SLS) is supported. More services will be supported for export in the future.
     *
     * @deprecated OpenAPI PutExporterOutput is deprecated
     *
     * @param request - PutExporterOutputRequest
     *
     * @returns PutExporterOutputResponse
     *
     * @param PutExporterOutputRequest $request
     *
     * @return PutExporterOutputResponse
     */
    public function putExporterOutput($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putExporterOutputWithOptions($request, $runtime);
    }

    /**
     * Invokes the PutExporterRule operation to create or modify export rules.
     *
     * @deprecated OpenAPI PutExporterRule is deprecated
     *
     * @param request - PutExporterRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutExporterRuleResponse
     *
     * @param PutExporterRuleRequest $request
     * @param RuntimeOptions         $runtime
     *
     * @return PutExporterRuleResponse
     */
    public function putExporterRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->describe) {
            @$query['Describe'] = $request->describe;
        }

        if (null !== $request->dstNames) {
            @$query['DstNames'] = $request->dstNames;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        if (null !== $request->targetWindows) {
            @$query['TargetWindows'] = $request->targetWindows;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutExporterRule',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutExporterRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    // Deprecated
    /**
     * Invokes the PutExporterRule operation to create or modify export rules.
     *
     * @deprecated OpenAPI PutExporterRule is deprecated
     *
     * @param request - PutExporterRuleRequest
     *
     * @returns PutExporterRuleResponse
     *
     * @param PutExporterRuleRequest $request
     *
     * @return PutExporterRuleResponse
     */
    public function putExporterRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putExporterRuleWithOptions($request, $runtime);
    }

    /**
     * Creates or modifies an alert rule in a specified application group.
     *
     * @remarks
     * This topic provides an example on how to create an alert rule for the `cpu_total` monitoring metric of the Alibaba Cloud service Elastic Computing Service server in the application group `17285****`. The alert rule ID is `123456`, the alert rule name is `Rule_test`, the alert level is `Critical`, the statistical method is `Average`, the comparison operator is `GreaterThanOrEqualToThreshold`, the threshold is `90`, and the retry count is `3`. The response shows that the alert rule is created and the alert rule ID is `123456`.
     *
     * @param request - PutGroupMetricRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutGroupMetricRuleResponse
     *
     * @param PutGroupMetricRuleRequest $request
     * @param RuntimeOptions            $runtime
     *
     * @return PutGroupMetricRuleResponse
     */
    public function putGroupMetricRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->category) {
            @$query['Category'] = $request->category;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->contactGroups) {
            @$query['ContactGroups'] = $request->contactGroups;
        }

        if (null !== $request->dimensions) {
            @$query['Dimensions'] = $request->dimensions;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->effectiveInterval) {
            @$query['EffectiveInterval'] = $request->effectiveInterval;
        }

        if (null !== $request->emailSubject) {
            @$query['EmailSubject'] = $request->emailSubject;
        }

        if (null !== $request->extraDimensionJson) {
            @$query['ExtraDimensionJson'] = $request->extraDimensionJson;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->interval) {
            @$query['Interval'] = $request->interval;
        }

        if (null !== $request->labels) {
            @$query['Labels'] = $request->labels;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->noDataPolicy) {
            @$query['NoDataPolicy'] = $request->noDataPolicy;
        }

        if (null !== $request->noEffectiveInterval) {
            @$query['NoEffectiveInterval'] = $request->noEffectiveInterval;
        }

        if (null !== $request->options) {
            @$query['Options'] = $request->options;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->ruleId) {
            @$query['RuleId'] = $request->ruleId;
        }

        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        if (null !== $request->silenceTime) {
            @$query['SilenceTime'] = $request->silenceTime;
        }

        if (null !== $request->webhook) {
            @$query['Webhook'] = $request->webhook;
        }

        if (null !== $request->escalations) {
            @$query['Escalations'] = $request->escalations;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutGroupMetricRule',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutGroupMetricRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates or modifies an alert rule in a specified application group.
     *
     * @remarks
     * This topic provides an example on how to create an alert rule for the `cpu_total` monitoring metric of the Alibaba Cloud service Elastic Computing Service server in the application group `17285****`. The alert rule ID is `123456`, the alert rule name is `Rule_test`, the alert level is `Critical`, the statistical method is `Average`, the comparison operator is `GreaterThanOrEqualToThreshold`, the threshold is `90`, and the retry count is `3`. The response shows that the alert rule is created and the alert rule ID is `123456`.
     *
     * @param request - PutGroupMetricRuleRequest
     *
     * @returns PutGroupMetricRuleResponse
     *
     * @param PutGroupMetricRuleRequest $request
     *
     * @return PutGroupMetricRuleResponse
     */
    public function putGroupMetricRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putGroupMetricRuleWithOptions($request, $runtime);
    }

    /**
     * Reports specified monitoring data to a specified metric repository in Hybrid Cloud Monitoring.
     *
     * @remarks
     * ## Before you begin
     * Make sure you have activated Hybrid Cloud Monitoring (CloudMonitor). For more information, see [Activate Hybrid Cloud Monitoring](https://help.aliyun.com/document_detail/250773.html).
     * ## Limits
     * The size of monitoring data reported in a single call cannot exceed 1 MB.
     * ## Usage notes
     * This topic provides an example to show how to report the monitoring data of the monitoring metrics `CPU_Usage` to the `default-aliyun` metric repository in Hybrid Cloud Monitoring (CloudMonitor).
     *
     * @param request - PutHybridMonitorMetricDataRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutHybridMonitorMetricDataResponse
     *
     * @param PutHybridMonitorMetricDataRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return PutHybridMonitorMetricDataResponse
     */
    public function putHybridMonitorMetricDataWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->metricList) {
            @$query['MetricList'] = $request->metricList;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutHybridMonitorMetricData',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutHybridMonitorMetricDataResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Reports specified monitoring data to a specified metric repository in Hybrid Cloud Monitoring.
     *
     * @remarks
     * ## Before you begin
     * Make sure you have activated Hybrid Cloud Monitoring (CloudMonitor). For more information, see [Activate Hybrid Cloud Monitoring](https://help.aliyun.com/document_detail/250773.html).
     * ## Limits
     * The size of monitoring data reported in a single call cannot exceed 1 MB.
     * ## Usage notes
     * This topic provides an example to show how to report the monitoring data of the monitoring metrics `CPU_Usage` to the `default-aliyun` metric repository in Hybrid Cloud Monitoring (CloudMonitor).
     *
     * @param request - PutHybridMonitorMetricDataRequest
     *
     * @returns PutHybridMonitorMetricDataResponse
     *
     * @param PutHybridMonitorMetricDataRequest $request
     *
     * @return PutHybridMonitorMetricDataResponse
     */
    public function putHybridMonitorMetricData($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putHybridMonitorMetricDataWithOptions($request, $runtime);
    }

    /**
     * Creates or modifies a log monitoring task.
     *
     * @remarks
     * This topic provides an example of creating a log monitoring task named `cpu_total`. The response shows that the log monitoring task is created and the log monitoring ID is `16****`.
     * Before you call this operation, you can call [DescribeMonitorResourceQuotaAttribute](https://www.alibabacloud.com/help/en/cms/cloudmonitor-1-0/developer-reference/api-cms-2019-01-01-describemonitorresourcequotaattribute) to query the `ResourceQuota.LogMonitor` quota and `SuitInfo` plan information of the current account. Before creating a log monitoring task, make sure that the current quota allows you to create more tasks. If the quota is insufficient, adjust the plan or quota first.
     *
     * @param request - PutLogMonitorRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutLogMonitorResponse
     *
     * @param PutLogMonitorRequest $request
     * @param RuntimeOptions       $runtime
     *
     * @return PutLogMonitorResponse
     */
    public function putLogMonitorWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aggregates) {
            @$query['Aggregates'] = $request->aggregates;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->groupbys) {
            @$query['Groupbys'] = $request->groupbys;
        }

        if (null !== $request->logId) {
            @$query['LogId'] = $request->logId;
        }

        if (null !== $request->metricExpress) {
            @$query['MetricExpress'] = $request->metricExpress;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->slsLogstore) {
            @$query['SlsLogstore'] = $request->slsLogstore;
        }

        if (null !== $request->slsProject) {
            @$query['SlsProject'] = $request->slsProject;
        }

        if (null !== $request->slsRegionId) {
            @$query['SlsRegionId'] = $request->slsRegionId;
        }

        if (null !== $request->tumblingwindows) {
            @$query['Tumblingwindows'] = $request->tumblingwindows;
        }

        if (null !== $request->unit) {
            @$query['Unit'] = $request->unit;
        }

        if (null !== $request->valueFilter) {
            @$query['ValueFilter'] = $request->valueFilter;
        }

        if (null !== $request->valueFilterRelation) {
            @$query['ValueFilterRelation'] = $request->valueFilterRelation;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutLogMonitor',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutLogMonitorResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates or modifies a log monitoring task.
     *
     * @remarks
     * This topic provides an example of creating a log monitoring task named `cpu_total`. The response shows that the log monitoring task is created and the log monitoring ID is `16****`.
     * Before you call this operation, you can call [DescribeMonitorResourceQuotaAttribute](https://www.alibabacloud.com/help/en/cms/cloudmonitor-1-0/developer-reference/api-cms-2019-01-01-describemonitorresourcequotaattribute) to query the `ResourceQuota.LogMonitor` quota and `SuitInfo` plan information of the current account. Before creating a log monitoring task, make sure that the current quota allows you to create more tasks. If the quota is insufficient, adjust the plan or quota first.
     *
     * @param request - PutLogMonitorRequest
     *
     * @returns PutLogMonitorResponse
     *
     * @param PutLogMonitorRequest $request
     *
     * @return PutLogMonitorResponse
     */
    public function putLogMonitor($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putLogMonitorWithOptions($request, $runtime);
    }

    /**
     * Adds or modifies the push channels for a specified alert rule.
     *
     * @remarks
     * ## Usage notes
     * This topic provides an example of associating the resource `acs:mns:cn-hangzhou:120886317861****:/queues/test/message` with the alert rule `ae06917_75a8c43178ab66****`. The alert trigger target ID is `1`. The response shows that the associated resource is added.
     *
     * @param request - PutMetricRuleTargetsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutMetricRuleTargetsResponse
     *
     * @param PutMetricRuleTargetsRequest $request
     * @param RuntimeOptions              $runtime
     *
     * @return PutMetricRuleTargetsResponse
     */
    public function putMetricRuleTargetsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->ruleId) {
            @$query['RuleId'] = $request->ruleId;
        }

        if (null !== $request->targets) {
            @$query['Targets'] = $request->targets;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutMetricRuleTargets',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutMetricRuleTargetsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds or modifies the push channels for a specified alert rule.
     *
     * @remarks
     * ## Usage notes
     * This topic provides an example of associating the resource `acs:mns:cn-hangzhou:120886317861****:/queues/test/message` with the alert rule `ae06917_75a8c43178ab66****`. The alert trigger target ID is `1`. The response shows that the associated resource is added.
     *
     * @param request - PutMetricRuleTargetsRequest
     *
     * @returns PutMetricRuleTargetsResponse
     *
     * @param PutMetricRuleTargetsRequest $request
     *
     * @return PutMetricRuleTargetsResponse
     */
    public function putMetricRuleTargets($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putMetricRuleTargetsWithOptions($request, $runtime);
    }

    /**
     * Creates or modifies an application group that dynamically matches instances by name. All instances that meet the matching rules are automatically added to the application group.
     *
     * @param request - PutMonitorGroupDynamicRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutMonitorGroupDynamicRuleResponse
     *
     * @param PutMonitorGroupDynamicRuleRequest $request
     * @param RuntimeOptions                    $runtime
     *
     * @return PutMonitorGroupDynamicRuleResponse
     */
    public function putMonitorGroupDynamicRuleWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->groupRules) {
            @$query['GroupRules'] = $request->groupRules;
        }

        if (null !== $request->isAsync) {
            @$query['IsAsync'] = $request->isAsync;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutMonitorGroupDynamicRule',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutMonitorGroupDynamicRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates or modifies an application group that dynamically matches instances by name. All instances that meet the matching rules are automatically added to the application group.
     *
     * @param request - PutMonitorGroupDynamicRuleRequest
     *
     * @returns PutMonitorGroupDynamicRuleResponse
     *
     * @param PutMonitorGroupDynamicRuleRequest $request
     *
     * @return PutMonitorGroupDynamicRuleResponse
     */
    public function putMonitorGroupDynamicRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putMonitorGroupDynamicRuleWithOptions($request, $runtime);
    }

    /**
     * Configures the global settings of the CloudMonitor agent.
     *
     * @param request - PutMonitoringConfigRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutMonitoringConfigResponse
     *
     * @param PutMonitoringConfigRequest $request
     * @param RuntimeOptions             $runtime
     *
     * @return PutMonitoringConfigResponse
     */
    public function putMonitoringConfigWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->autoInstall) {
            @$query['AutoInstall'] = $request->autoInstall;
        }

        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->enableInstallAgentNewECS) {
            @$query['EnableInstallAgentNewECS'] = $request->enableInstallAgentNewECS;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutMonitoringConfig',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutMonitoringConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures the global settings of the CloudMonitor agent.
     *
     * @param request - PutMonitoringConfigRequest
     *
     * @returns PutMonitoringConfigResponse
     *
     * @param PutMonitoringConfigRequest $request
     *
     * @return PutMonitoringConfigResponse
     */
    public function putMonitoringConfig($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putMonitoringConfigWithOptions($request, $runtime);
    }

    /**
     * Configures an alert rule.
     *
     * @remarks
     * This topic provides an example on how to configure the Settings for a threshold alert rule for the `cpu_total` metric of the ECS cloud server instance `i-uf6j91r34rnwawoo****` in the `acs_ecs_dashboard` namespace. The alert contact group for the alert rule is `ECS_Group`, the alert rule name is `test123`, the alert rule ID is `a151cd6023eacee2f0978e03863cc1697c89508****`, the statistical method for the Critical level is `Average`, the comparison operator for the Critical level is `GreaterThanOrEqualToThreshold`, the threshold for the Critical level is `90`, and the number of alert retries for the Critical level is `3`.
     * > On August 15, 2024, Statistics validation was added. The statistical value must match the Statistics of the corresponding metric. For more information about how to obtain the valid values for this parameter, see [Alibaba Cloud service metrics](https://www.alibabacloud.com/help/en/cms/support/appendix-1-metrics).
     *
     * @param tmpReq - PutResourceMetricRuleRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutResourceMetricRuleResponse
     *
     * @param PutResourceMetricRuleRequest $tmpReq
     * @param RuntimeOptions               $runtime
     *
     * @return PutResourceMetricRuleResponse
     */
    public function putResourceMetricRuleWithOptions($tmpReq, $runtime)
    {
        $tmpReq->validate();
        $request = new PutResourceMetricRuleShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->compositeExpression) {
            $request->compositeExpressionShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->compositeExpression, 'CompositeExpression', 'json');
        }

        if (null !== $tmpReq->prometheus) {
            $request->prometheusShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->prometheus, 'Prometheus', 'json');
        }

        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->compositeExpressionShrink) {
            @$query['CompositeExpression'] = $request->compositeExpressionShrink;
        }

        if (null !== $request->contactGroups) {
            @$query['ContactGroups'] = $request->contactGroups;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->effectiveInterval) {
            @$query['EffectiveInterval'] = $request->effectiveInterval;
        }

        if (null !== $request->emailSubject) {
            @$query['EmailSubject'] = $request->emailSubject;
        }

        if (null !== $request->interval) {
            @$query['Interval'] = $request->interval;
        }

        if (null !== $request->labels) {
            @$query['Labels'] = $request->labels;
        }

        if (null !== $request->metricName) {
            @$query['MetricName'] = $request->metricName;
        }

        if (null !== $request->namespace) {
            @$query['Namespace'] = $request->namespace;
        }

        if (null !== $request->noDataPolicy) {
            @$query['NoDataPolicy'] = $request->noDataPolicy;
        }

        if (null !== $request->noEffectiveInterval) {
            @$query['NoEffectiveInterval'] = $request->noEffectiveInterval;
        }

        if (null !== $request->period) {
            @$query['Period'] = $request->period;
        }

        if (null !== $request->prometheusShrink) {
            @$query['Prometheus'] = $request->prometheusShrink;
        }

        if (null !== $request->resources) {
            @$query['Resources'] = $request->resources;
        }

        if (null !== $request->ruleId) {
            @$query['RuleId'] = $request->ruleId;
        }

        if (null !== $request->ruleName) {
            @$query['RuleName'] = $request->ruleName;
        }

        if (null !== $request->sendOK) {
            @$query['SendOK'] = $request->sendOK;
        }

        if (null !== $request->silenceTime) {
            @$query['SilenceTime'] = $request->silenceTime;
        }

        if (null !== $request->webhook) {
            @$query['Webhook'] = $request->webhook;
        }

        if (null !== $request->escalations) {
            @$query['Escalations'] = $request->escalations;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutResourceMetricRule',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutResourceMetricRuleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Configures an alert rule.
     *
     * @remarks
     * This topic provides an example on how to configure the Settings for a threshold alert rule for the `cpu_total` metric of the ECS cloud server instance `i-uf6j91r34rnwawoo****` in the `acs_ecs_dashboard` namespace. The alert contact group for the alert rule is `ECS_Group`, the alert rule name is `test123`, the alert rule ID is `a151cd6023eacee2f0978e03863cc1697c89508****`, the statistical method for the Critical level is `Average`, the comparison operator for the Critical level is `GreaterThanOrEqualToThreshold`, the threshold for the Critical level is `90`, and the number of alert retries for the Critical level is `3`.
     * > On August 15, 2024, Statistics validation was added. The statistical value must match the Statistics of the corresponding metric. For more information about how to obtain the valid values for this parameter, see [Alibaba Cloud service metrics](https://www.alibabacloud.com/help/en/cms/support/appendix-1-metrics).
     *
     * @param request - PutResourceMetricRuleRequest
     *
     * @returns PutResourceMetricRuleResponse
     *
     * @param PutResourceMetricRuleRequest $request
     *
     * @return PutResourceMetricRuleResponse
     */
    public function putResourceMetricRule($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putResourceMetricRuleWithOptions($request, $runtime);
    }

    /**
     * Sets multiple threshold alert rules for a specified metric of a specified resource.
     *
     * @remarks
     * This topic provides an example of the Settings for a threshold alert rule for the cpu_total metric of the i-uf6j91r34rnwawoo**** instance in the acs_ecs_dashboard namespace of the Elastic Computing Service (ECS) server. The alert contact group for the alert rule is ECS_Group, the alert rule name is test123, the alert rule ID is a151cd6023eacee2f0978e03863cc1697c89508****, the statistical method for the Critical level is Average, the comparison operator for the Critical level is GreaterThanOrEqualToThreshold, the threshold for the Critical level is 90, and the alert retry count for the Critical level is 3.
     * > On August 15, 2024, Statistics validation was increased. The statistical value must match the Statistics of the corresponding metric. For more information about how to obtain the value of this parameter, see [Alibaba Cloud service monitoring metrics](https://www.alibabacloud.com/help/en/cms/support/appendix-1-metrics).
     *
     * @param request - PutResourceMetricRulesRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutResourceMetricRulesResponse
     *
     * @param PutResourceMetricRulesRequest $request
     * @param RuntimeOptions                $runtime
     *
     * @return PutResourceMetricRulesResponse
     */
    public function putResourceMetricRulesWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        if (null !== $request->dryRun) {
            @$query['DryRun'] = $request->dryRun;
        }

        if (null !== $request->rules) {
            @$query['Rules'] = $request->rules;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PutResourceMetricRules',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return PutResourceMetricRulesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets multiple threshold alert rules for a specified metric of a specified resource.
     *
     * @remarks
     * This topic provides an example of the Settings for a threshold alert rule for the cpu_total metric of the i-uf6j91r34rnwawoo**** instance in the acs_ecs_dashboard namespace of the Elastic Computing Service (ECS) server. The alert contact group for the alert rule is ECS_Group, the alert rule name is test123, the alert rule ID is a151cd6023eacee2f0978e03863cc1697c89508****, the statistical method for the Critical level is Average, the comparison operator for the Critical level is GreaterThanOrEqualToThreshold, the threshold for the Critical level is 90, and the alert retry count for the Critical level is 3.
     * > On August 15, 2024, Statistics validation was increased. The statistical value must match the Statistics of the corresponding metric. For more information about how to obtain the value of this parameter, see [Alibaba Cloud service monitoring metrics](https://www.alibabacloud.com/help/en/cms/support/appendix-1-metrics).
     *
     * @param request - PutResourceMetricRulesRequest
     *
     * @returns PutResourceMetricRulesResponse
     *
     * @param PutResourceMetricRulesRequest $request
     *
     * @return PutResourceMetricRulesResponse
     */
    public function putResourceMetricRules($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->putResourceMetricRulesWithOptions($request, $runtime);
    }

    /**
     * Removes tags.
     *
     * @param request - RemoveTagsRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveTagsResponse
     *
     * @param RemoveTagsRequest $request
     * @param RuntimeOptions    $runtime
     *
     * @return RemoveTagsResponse
     */
    public function removeTagsWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupIds) {
            @$query['GroupIds'] = $request->groupIds;
        }

        if (null !== $request->tag) {
            @$query['Tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RemoveTags',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return RemoveTagsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes tags.
     *
     * @param request - RemoveTagsRequest
     *
     * @returns RemoveTagsResponse
     *
     * @param RemoveTagsRequest $request
     *
     * @return RemoveTagsResponse
     */
    public function removeTags($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->removeTagsWithOptions($request, $runtime);
    }

    /**
     * Checks and registers the uploaded CA certificate file for site monitoring after the file is uploaded.
     *
     * @param request - ReportSyntheticFileUploadedRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ReportSyntheticFileUploadedResponse
     *
     * @param ReportSyntheticFileUploadedRequest $request
     * @param RuntimeOptions                     $runtime
     *
     * @return ReportSyntheticFileUploadedResponse
     */
    public function reportSyntheticFileUploadedWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fileName) {
            @$query['FileName'] = $request->fileName;
        }

        if (null !== $request->fileType) {
            @$query['FileType'] = $request->fileType;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ReportSyntheticFileUploaded',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return ReportSyntheticFileUploadedResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Checks and registers the uploaded CA certificate file for site monitoring after the file is uploaded.
     *
     * @param request - ReportSyntheticFileUploadedRequest
     *
     * @returns ReportSyntheticFileUploadedResponse
     *
     * @param ReportSyntheticFileUploadedRequest $request
     *
     * @return ReportSyntheticFileUploadedResponse
     */
    public function reportSyntheticFileUploaded($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->reportSyntheticFileUploadedWithOptions($request, $runtime);
    }

    /**
     * Simulates system events for cloud resources.
     *
     * @remarks
     * This operation tests whether the trigger logic of resource configurations meets expectations. It sends a test event to help you verify whether the content returned after the corresponding event triggers an alert meets expectations.
     *
     * @param request - SendDryRunSystemEventRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SendDryRunSystemEventResponse
     *
     * @param SendDryRunSystemEventRequest $request
     * @param RuntimeOptions               $runtime
     *
     * @return SendDryRunSystemEventResponse
     */
    public function sendDryRunSystemEventWithOptions($request, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->eventContent) {
            @$query['EventContent'] = $request->eventContent;
        }

        if (null !== $request->eventName) {
            @$query['EventName'] = $request->eventName;
        }

        if (null !== $request->groupId) {
            @$query['GroupId'] = $request->groupId;
        }

        if (null !== $request->product) {
            @$query['Product'] = $request->product;
        }

        $req = new OpenApiRequest([
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SendDryRunSystemEvent',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return SendDryRunSystemEventResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Simulates system events for cloud resources.
     *
     * @remarks
     * This operation tests whether the trigger logic of resource configurations meets expectations. It sends a test event to help you verify whether the content returned after the corresponding event triggers an alert meets expectations.
     *
     * @param request - SendDryRunSystemEventRequest
     *
     * @returns SendDryRunSystemEventResponse
     *
     * @param SendDryRunSystemEventRequest $request
     *
     * @return SendDryRunSystemEventResponse
     */
    public function sendDryRunSystemEvent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->sendDryRunSystemEventWithOptions($request, $runtime);
    }

    /**
     * Uninstalls the CloudMonitor agent from a third-party host.
     *
     * @remarks
     * > This API operation is not applicable to Elastic Compute Service (ECS) instances. To uninstall the agent from an ECS instance, see [Install and uninstall the CloudMonitor agent](https://help.aliyun.com/document_detail/183482.html).
     *
     * @param request - UninstallMonitoringAgentRequest
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UninstallMonitoringAgentResponse
     *
     * @param UninstallMonitoringAgentRequest $request
     * @param RuntimeOptions                  $runtime
     *
     * @return UninstallMonitoringAgentResponse
     */
    public function uninstallMonitoringAgentWithOptions($request, $runtime)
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
            'action' => 'UninstallMonitoringAgent',
            'version' => '2019-01-01',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'RPC',
            'reqBodyType' => 'formData',
            'bodyType' => 'json',
        ]);

        return UninstallMonitoringAgentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Uninstalls the CloudMonitor agent from a third-party host.
     *
     * @remarks
     * > This API operation is not applicable to Elastic Compute Service (ECS) instances. To uninstall the agent from an ECS instance, see [Install and uninstall the CloudMonitor agent](https://help.aliyun.com/document_detail/183482.html).
     *
     * @param request - UninstallMonitoringAgentRequest
     *
     * @returns UninstallMonitoringAgentResponse
     *
     * @param UninstallMonitoringAgentRequest $request
     *
     * @return UninstallMonitoringAgentResponse
     */
    public function uninstallMonitoringAgent($request)
    {
        $runtime = new RuntimeOptions([]);

        return $this->uninstallMonitoringAgentWithOptions($request, $runtime);
    }
}
