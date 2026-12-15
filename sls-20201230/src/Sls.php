<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\SDK\Sls\V20201230\Models\ApplyConfigToMachineGroupResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CallAiToolsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CallAiToolsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ChangeResourceGroupRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ChangeResourceGroupResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ConsumerGroupHeartBeatRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ConsumerGroupHeartBeatResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ConsumerGroupUpdateCheckPointRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ConsumerGroupUpdateCheckPointResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateAgentInstanceConfigRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateAgentInstanceConfigResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateAlertRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateAlertResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateAnnotationDataSetRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateAnnotationDataSetResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateAnnotationLabelRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateAnnotationLabelResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateApiKeyRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateApiKeyResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateAzureBlobIngestionRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateAzureBlobIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateChatRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateChatResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateCnameTokenRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateCnameTokenResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateConfigRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateConfigResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateConsumerGroupRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateConsumerGroupResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateContextModelRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateContextModelResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateDashboardRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateDashboardResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateDataAgentRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateDataAgentResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateDomainRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateDomainResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateDownloadJobRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateDownloadJobResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateElasticsearchIngestionRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateElasticsearchIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateETLRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateETLResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateGCSIngestionRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateGCSIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateIndexRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateIndexResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateKafkaIngestionRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateKafkaIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateLoggingRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateLoggingResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateLogStoreRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateLogStoreResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateLogtailPipelineConfigRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateLogtailPipelineConfigResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateMachineGroupRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateMachineGroupResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateMaterializedViewRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateMaterializedViewResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateMaxComputeExportRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateMaxComputeExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateMetricStoreRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateMetricStoreResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateOSSExportRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateOSSExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateOSSHDFSExportRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateOSSHDFSExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateOSSIngestionRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateOSSIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateProjectRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateProjectResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateResourceRecordRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateResourceRecordResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateS3IngestionRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateS3IngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateSavedSearchRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateSavedSearchResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateScheduledSQLRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateScheduledSQLResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateSourceModelRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateSourceModelResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateSqlInstanceRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateSqlInstanceResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateStoreViewRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateStoreViewResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateThreadRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateThreadResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateTicketRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\CreateTicketResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteAgentInstanceConfigRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteAgentInstanceConfigResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteAgentInstanceConfigShrinkRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteAlertResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteAnnotationDataResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteAnnotationDataSetResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteAnnotationLabelResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteApiKeyRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteApiKeyResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteAzureBlobIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteCnameRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteCnameResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteCollectionPolicyRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteCollectionPolicyResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteConfigResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteConsumeProcessorResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteConsumerGroupResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteContextModelElementRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteContextModelElementResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteContextModelRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteContextModelResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteDashboardResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteDataAgentRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteDataAgentResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteDomainResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteDownloadJobResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteElasticsearchIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteETLResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteIndexResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteIngestProcessorResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteKafkaIngestionRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteKafkaIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteLoggingResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteLogsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteLogsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteLogStoreResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteLogtailPipelineConfigResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteMachineGroupResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteMaterializedViewResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteMaxComputeExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteMetricStoreResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteOSSExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteOSSHDFSExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteOSSIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteProjectPolicyResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteProjectRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteProjectResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteResourceRecordRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteResourceRecordResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteS3IngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteSavedSearchResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteScheduledSQLResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteSourceModelElementRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteSourceModelElementResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteSourceModelRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteSourceModelResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteStoreViewResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteThreadRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DeleteThreadResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DescribeRegionsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DescribeRegionsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DisableAlertResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DisableApiKeyRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\DisableApiKeyResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\DisableScheduledSQLResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\EnableAlertResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\EnableApiKeyRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\EnableApiKeyResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\EnableScheduledSQLResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetAgentInstanceConfigRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetAgentInstanceConfigResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetAgentInstanceConfigShrinkRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetAlertResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetAnnotationDataResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetAnnotationDataSetResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetAnnotationLabelResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetApiKeyRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetApiKeyResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetAppliedConfigsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetAppliedMachineGroupsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetAsyncSqlRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetAsyncSqlResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetAzureBlobIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetCheckPointRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetCheckPointResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetCnameTokenRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetCnameTokenResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetCollectionPolicyRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetCollectionPolicyResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetConfigResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetConsumeProcessorResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetContextLogsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetContextLogsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetContextModelRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetContextModelResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetCursorRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetCursorResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetCursorTimeRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetCursorTimeResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetDashboardResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetDataAgentRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetDataAgentResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetDownloadJobResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetElasticsearchIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetETLResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetGCSIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetHistogramsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetHistogramsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetIndexResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetIngestProcessorResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetJobInstanceRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetJobInstanceResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetLoggingResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetLogsHeaders;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetLogsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetLogsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetLogStoreConfigResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetLogStoreMeteringModeResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetLogStoreResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetLogsV2Headers;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetLogsV2Request;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetLogsV2Response;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetLogtailPipelineConfigResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetMachineGroupResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetMaterializedViewHeaders;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetMaterializedViewRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetMaterializedViewResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetMaxComputeExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetMetricStoreMeteringModeResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetMetricStoreResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetMLServiceResultsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetMLServiceResultsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetOSSExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetOSSHDFSExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetOSSIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetProjectLogsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetProjectLogsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetProjectPolicyResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetProjectRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetProjectResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetResourceRecordRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetResourceRecordResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetS3IngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetSavedSearchResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetScheduledSQLResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetSlsServiceResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetSourceModelStatusRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetSourceModelStatusResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetSqlInstanceResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetStoreViewIndexResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetStoreViewResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetThreadDataRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetThreadDataResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetThreadRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\GetThreadResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListAgentInstanceConfigsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListAgentInstanceConfigsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListAiToolsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListAlertsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListAlertsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListAnnotationDataRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListAnnotationDataResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListAnnotationDataSetsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListAnnotationDataSetsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListAnnotationLabelsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListAnnotationLabelsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListApiKeysRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListApiKeysResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListAzureBlobIngestionRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListAzureBlobIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListCnameRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListCnameResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListCollectionPoliciesRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListCollectionPoliciesResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListConfigRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListConfigResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListConsumeProcessorsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListConsumeProcessorsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListConsumerGroupResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListContextModelsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListContextModelsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListDashboardRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListDashboardResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListDashboardShrinkRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListDataAgentsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListDataAgentsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListDomainsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListDomainsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListDownloadJobsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListDownloadJobsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListElasticsearchIngestionsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListElasticsearchIngestionsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListETLsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListETLsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListGCSIngestionsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListGCSIngestionsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListIngestProcessorsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListIngestProcessorsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListJobInstancesRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListJobInstancesResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListLogStoresRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListLogStoresResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListLogtailPipelineConfigRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListLogtailPipelineConfigResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListMachineGroupRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListMachineGroupResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListMachinesRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListMachinesResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListMaterializedViewsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListMaterializedViewsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListMaxComputeExportsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListMaxComputeExportsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListMetricStoresRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListMetricStoresResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListNextResourceRecordRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListNextResourceRecordResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListOSSExportsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListOSSExportsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListOSSHDFSExportsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListOSSHDFSExportsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListOSSIngestionsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListOSSIngestionsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListProjectRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListProjectResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListResourceRecordRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListResourceRecordResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListS3IngestionsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListS3IngestionsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListSavedSearchRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListSavedSearchResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListScheduledSQLsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListScheduledSQLsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListShardsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListSourceModelsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListSourceModelsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListStoreViewsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListStoreViewsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListTagResourcesRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListTagResourcesResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListTagResourcesShrinkRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListThreadsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListThreadsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListThreadsShrinkRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\MergeShardRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\MergeShardResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\OpenSlsServiceResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\PullLogsHeaders;
use AlibabaCloud\SDK\Sls\V20201230\Models\PullLogsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\PullLogsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutAnnotationDataRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutAnnotationDataResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutCnameRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutCnameResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutConsumeProcessorRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutConsumeProcessorResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutIngestProcessorRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutIngestProcessorResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutLogsHeaders;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutLogsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutLogsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutLogStoreConfigRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutLogStoreConfigResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutProjectPolicyRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutProjectPolicyResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutProjectTransferAccelerationRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutProjectTransferAccelerationResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutWebtrackingRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\PutWebtrackingResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\QueryContextModelRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\QueryContextModelResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\QuerySourceModelRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\QuerySourceModelResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\RefreshTokenRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\RefreshTokenResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\RegenerateSourceModelRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\RegenerateSourceModelResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\RemoveConfigFromMachineGroupResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\SplitShardRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\SplitShardResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\StartAzureBlobIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\StartElasticsearchIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\StartETLResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\StartGCSIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\StartMaxComputeExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\StartOSSExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\StartOSSHDFSExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\StartOSSIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\StopAzureBlobIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\StopElasticsearchIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\StopETLResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\StopGCSIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\StopMaxComputeExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\StopOSSExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\StopOSSHDFSExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\StopOSSIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\SubmitAsyncSqlHeaders;
use AlibabaCloud\SDK\Sls\V20201230\Models\SubmitAsyncSqlRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\SubmitAsyncSqlResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\TagResourcesRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\TagResourcesResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UntagResourcesRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UntagResourcesResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateAgentInstanceConfigRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateAgentInstanceConfigResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateAgentInstanceConfigShrinkRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateAlertRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateAlertResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateAnnotationDataSetRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateAnnotationDataSetResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateAnnotationLabelRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateAnnotationLabelResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateApiKeyRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateApiKeyResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateAzureBlobIngestionRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateAzureBlobIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateConfigRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateConfigResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateConsumerGroupRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateConsumerGroupResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateContextModelRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateContextModelResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateDashboardRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateDashboardResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateDataAgentRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateDataAgentResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateElasticsearchIngestionRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateElasticsearchIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateETLRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateETLResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateGCSIngestionRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateGCSIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateIndexRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateIndexResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateLoggingRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateLoggingResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateLogsRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateLogsResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateLogStoreEncryptionRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateLogStoreEncryptionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateLogStoreMeteringModeRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateLogStoreMeteringModeResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateLogStoreProcessorRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateLogStoreProcessorResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateLogStoreRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateLogStoreResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateLogtailPipelineConfigRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateLogtailPipelineConfigResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateMachineGroupMachineRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateMachineGroupMachineResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateMachineGroupRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateMachineGroupResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateMaterializedViewRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateMaterializedViewResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateMaxComputeExportRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateMaxComputeExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateMetricStoreMeteringModeRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateMetricStoreMeteringModeResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateMetricStoreProcessorRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateMetricStoreProcessorResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateMetricStoreRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateMetricStoreResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateOSSExportRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateOSSExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateOSSHDFSExportRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateOSSHDFSExportResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateOSSIngestionRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateOSSIngestionResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateProjectRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateProjectResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateResourceRecordRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateResourceRecordResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateSavedSearchRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateSavedSearchResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateScheduledSQLRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateScheduledSQLResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateSqlInstanceRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateSqlInstanceResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateStoreViewRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateStoreViewResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateThreadRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpdateThreadResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpsertCollectionPolicyRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpsertCollectionPolicyResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpsertContextModelRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpsertContextModelResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpsertResourceRecordRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpsertResourceRecordResponse;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpsertSourceModelRequest;
use AlibabaCloud\SDK\Sls\V20201230\Models\UpsertSourceModelResponse;
use Darabonba\GatewaySls\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class Sls extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'Sls';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'central';
        $this->_endpointMap = [
            'cn-qingdao' => 'cn-qingdao.log.aliyuncs.com',
            'cn-beijing' => 'cn-beijing.log.aliyuncs.com',
            'cn-zhangjiakou' => 'cn-zhangjiakou.log.aliyuncs.com',
            'cn-huhehaote' => 'cn-huhehaote.log.aliyuncs.com',
            'cn-wulanchabu' => 'cn-wulanchabu.log.aliyuncs.com',
            'cn-hangzhou' => 'cn-hangzhou.log.aliyuncs.com',
            'cn-shanghai' => 'cn-shanghai.log.aliyuncs.com',
            'cn-shenzhen' => 'cn-shenzhen.log.aliyuncs.com',
            'cn-heyuan' => 'cn-heyuan.log.aliyuncs.com',
            'cn-guangzhou' => 'cn-guangzhou.log.aliyuncs.com',
            'cn-chengdu' => 'cn-chengdu.log.aliyuncs.com',
            'cn-hongkong' => 'cn-hongkong.log.aliyuncs.com',
            'ap-northeast-1' => 'ap-northeast-1.log.aliyuncs.com',
            'ap-northeast-2' => 'ap-northeast-2.log.aliyuncs.com',
            'ap-southeast-1' => 'ap-southeast-1.log.aliyuncs.com',
            'ap-southeast-3' => 'ap-southeast-3.log.aliyuncs.com',
            'ap-southeast-5' => 'ap-southeast-5.log.aliyuncs.com',
            'ap-southeast-6' => 'ap-southeast-6.log.aliyuncs.com',
            'ap-southeast-7' => 'ap-southeast-7.log.aliyuncs.com',
            'ap-southeast-8' => 'ap-southeast-8.log.aliyuncs.com',
            'sa-east-1' => 'sa-east-1.log.aliyuncs.com',
            'us-east-1' => 'us-east-1.log.aliyuncs.com',
            'us-west-1' => 'us-west-1.log.aliyuncs.com',
            'eu-west-1' => 'eu-west-1.log.aliyuncs.com',
            'eu-central-1' => 'eu-central-1.log.aliyuncs.com',
            'us-southeast-1' => 'us-southeast-1.log.aliyuncs.com',
            'me-east-1' => 'me-east-1.log.aliyuncs.com',
            'me-central-1' => 'me-central-1.log.aliyuncs.com',
            'cn-hangzhou-finance' => 'cn-hangzhou-finance.log.aliyuncs.com',
            'cn-shanghai-finance-1' => 'cn-shanghai-finance-1.log.aliyuncs.com',
            'cn-shenzhen-finance-1' => 'cn-shenzhen-finance-1.log.aliyuncs.com',
            'cn-beijing-finance-1' => 'cn-beijing-finance-1.log.aliyuncs.com',
            'cn-heyuan-acdr-1' => 'cn-heyuan-acdr-1-intranet.log.aliyuncs.com',
        ];
    }

    /**
     * Applies a Logtail configuration to a machine group.
     *
     * @remarks
     * - The Host consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - Create an AccessKey pair. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     *  An AccessKey pair for an Alibaba Cloud account provides full access to all API operations. This poses a security risk. For security reasons, we recommend that you create and use a RAM user for API access or routine O\\&M. The RAM user must have the permissions to manage Simple Log Service resources. For more information, see [Create and authorize a RAM user](https://help.aliyun.com/document_detail/47664.html).
     * - Identify the name and region of the project. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     * - Create a Logtail configuration and obtain its name. For more information, see [CreateConfig](https://help.aliyun.com/document_detail/29042.html).
     * - Create a machine group and obtain its name. For more information, see [CreateMachineGroup](https://help.aliyun.com/document_detail/29032.html).
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ApplyConfigToMachineGroupResponse
     *
     * @param string         $project
     * @param string         $machineGroup
     * @param string         $configName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ApplyConfigToMachineGroupResponse
     */
    public function applyConfigToMachineGroupWithOptions($project, $machineGroup, $configName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ApplyConfigToMachineGroup',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/machinegroups/' . $machineGroup . '/configs/' . $configName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return ApplyConfigToMachineGroupResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Applies a Logtail configuration to a machine group.
     *
     * @remarks
     * - The Host consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - Create an AccessKey pair. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     *  An AccessKey pair for an Alibaba Cloud account provides full access to all API operations. This poses a security risk. For security reasons, we recommend that you create and use a RAM user for API access or routine O\\&M. The RAM user must have the permissions to manage Simple Log Service resources. For more information, see [Create and authorize a RAM user](https://help.aliyun.com/document_detail/47664.html).
     * - Identify the name and region of the project. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     * - Create a Logtail configuration and obtain its name. For more information, see [CreateConfig](https://help.aliyun.com/document_detail/29042.html).
     * - Create a machine group and obtain its name. For more information, see [CreateMachineGroup](https://help.aliyun.com/document_detail/29032.html).
     *
     * @returns ApplyConfigToMachineGroupResponse
     *
     * @param string $project
     * @param string $machineGroup
     * @param string $configName
     *
     * @return ApplyConfigToMachineGroupResponse
     */
    public function applyConfigToMachineGroup($project, $machineGroup, $configName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->applyConfigToMachineGroupWithOptions($project, $machineGroup, $configName, $headers, $runtime);
    }

    /**
     * Invokes an observability AI tool. Tool capabilities are continuously updated. You can retrieve the currently supported capabilities by calling the tool list API.
     *
     * @remarks
     * The endpoint for this API operation can only be China (Shanghai) or Singapore.
     *
     * @param request - CallAiToolsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CallAiToolsResponse
     *
     * @param CallAiToolsRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return CallAiToolsResponse
     */
    public function callAiToolsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->params) {
            @$body['params'] = $request->params;
        }

        if (null !== $request->regionId) {
            @$body['regionId'] = $request->regionId;
        }

        if (null !== $request->toolName) {
            @$body['toolName'] = $request->toolName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CallAiTools',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/tool/call',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'string',
        ]);

        return CallAiToolsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Invokes an observability AI tool. Tool capabilities are continuously updated. You can retrieve the currently supported capabilities by calling the tool list API.
     *
     * @remarks
     * The endpoint for this API operation can only be China (Shanghai) or Singapore.
     *
     * @param request - CallAiToolsRequest
     *
     * @returns CallAiToolsResponse
     *
     * @param CallAiToolsRequest $request
     *
     * @return CallAiToolsResponse
     */
    public function callAiTools($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->callAiToolsWithOptions($request, $headers, $runtime);
    }

    /**
     * Modifies the resource group to which a project belongs.
     *
     * @param request - ChangeResourceGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ChangeResourceGroupResponse
     *
     * @param string                     $project
     * @param ChangeResourceGroupRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ChangeResourceGroupResponse
     */
    public function changeResourceGroupWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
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
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ChangeResourceGroup',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/resourcegroup',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return ChangeResourceGroupResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Modifies the resource group to which a project belongs.
     *
     * @param request - ChangeResourceGroupRequest
     *
     * @returns ChangeResourceGroupResponse
     *
     * @param string                     $project
     * @param ChangeResourceGroupRequest $request
     *
     * @return ChangeResourceGroupResponse
     */
    public function changeResourceGroup($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->changeResourceGroupWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Sends a consumer heartbeat to the server.
     *
     * @remarks
     * ### Operation description
     * - The Host consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - Consumers and the server-side establish a connection by sending heartbeats at fixed intervals. If no heartbeat is received within a specified period, the consumer is deleted.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions on all API operations, which poses high security risks. We strongly recommend that you create and use a Resource Access Management (RAM) user to invoke API operations or perform routine O&M. The Resource Access Management (RAM) user must have access permissions for Operation logs and EPS resources of Simple Log Service. For more information, see [Create a Resource Access Management (RAM) user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the project name, region, and Logstore name for the logs you want to query. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html) and [Manage Logstores](https://help.aliyun.com/document_detail/48990.html).
     * - You have obtained the consumer group name. For more information, see [ListConsumerGroup](https://help.aliyun.com/document_detail/74964.html).
     * ### Authentication resources
     * The following table lists the authorization information for this API operation. You can add this information to the Action element of a Resource Access Management (RAM) access policy statement to grant a Resource Access Management (RAM) user or RAM role the permissions to invoke this API operation.
     * | Action | Resource |
     * | :------------ | :------------ |
     * | `log:ConsumerGroupHeartBeat` | `acs:log:${regionId}:${accountId}:project/{#ProjectName}/logstore/{#LogstoreName}/consumergroup/{#ConsumerGroupName}` |
     *
     * @param request - ConsumerGroupHeartBeatRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConsumerGroupHeartBeatResponse
     *
     * @param string                        $project
     * @param string                        $logstore
     * @param string                        $consumerGroup
     * @param ConsumerGroupHeartBeatRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ConsumerGroupHeartBeatResponse
     */
    public function consumerGroupHeartBeatWithOptions($project, $logstore, $consumerGroup, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->consumer) {
            @$query['consumer'] = $request->consumer;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'ConsumerGroupHeartBeat',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/consumergroups/' . $consumerGroup . '?type=heartbeat',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'array',
        ]);

        return ConsumerGroupHeartBeatResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Sends a consumer heartbeat to the server.
     *
     * @remarks
     * ### Operation description
     * - The Host consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - Consumers and the server-side establish a connection by sending heartbeats at fixed intervals. If no heartbeat is received within a specified period, the consumer is deleted.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions on all API operations, which poses high security risks. We strongly recommend that you create and use a Resource Access Management (RAM) user to invoke API operations or perform routine O&M. The Resource Access Management (RAM) user must have access permissions for Operation logs and EPS resources of Simple Log Service. For more information, see [Create a Resource Access Management (RAM) user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the project name, region, and Logstore name for the logs you want to query. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html) and [Manage Logstores](https://help.aliyun.com/document_detail/48990.html).
     * - You have obtained the consumer group name. For more information, see [ListConsumerGroup](https://help.aliyun.com/document_detail/74964.html).
     * ### Authentication resources
     * The following table lists the authorization information for this API operation. You can add this information to the Action element of a Resource Access Management (RAM) access policy statement to grant a Resource Access Management (RAM) user or RAM role the permissions to invoke this API operation.
     * | Action | Resource |
     * | :------------ | :------------ |
     * | `log:ConsumerGroupHeartBeat` | `acs:log:${regionId}:${accountId}:project/{#ProjectName}/logstore/{#LogstoreName}/consumergroup/{#ConsumerGroupName}` |
     *
     * @param request - ConsumerGroupHeartBeatRequest
     *
     * @returns ConsumerGroupHeartBeatResponse
     *
     * @param string                        $project
     * @param string                        $logstore
     * @param string                        $consumerGroup
     * @param ConsumerGroupHeartBeatRequest $request
     *
     * @return ConsumerGroupHeartBeatResponse
     */
    public function consumerGroupHeartBeat($project, $logstore, $consumerGroup, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->consumerGroupHeartBeatWithOptions($project, $logstore, $consumerGroup, $request, $headers, $runtime);
    }

    /**
     * Updates the checkpoint of a shard for a consumer group.
     *
     * @remarks
     * - If you do not specify a consumer, you must set **forceSuccess** to **true**. Otherwise, the checkpoint cannot be updated.
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - ConsumerGroupUpdateCheckPointRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ConsumerGroupUpdateCheckPointResponse
     *
     * @param string                               $project
     * @param string                               $logstore
     * @param string                               $consumerGroup
     * @param ConsumerGroupUpdateCheckPointRequest $request
     * @param string[]                             $headers
     * @param RuntimeOptions                       $runtime
     *
     * @return ConsumerGroupUpdateCheckPointResponse
     */
    public function consumerGroupUpdateCheckPointWithOptions($project, $logstore, $consumerGroup, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->consumer) {
            @$query['consumer'] = $request->consumer;
        }

        if (null !== $request->forceSuccess) {
            @$query['forceSuccess'] = $request->forceSuccess;
        }

        $body = [];
        if (null !== $request->checkpoint) {
            @$body['checkpoint'] = $request->checkpoint;
        }

        if (null !== $request->shard) {
            @$body['shard'] = $request->shard;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ConsumerGroupUpdateCheckPoint',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/consumergroups/' . $consumerGroup . '?type=checkpoint',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return ConsumerGroupUpdateCheckPointResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the checkpoint of a shard for a consumer group.
     *
     * @remarks
     * - If you do not specify a consumer, you must set **forceSuccess** to **true**. Otherwise, the checkpoint cannot be updated.
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - ConsumerGroupUpdateCheckPointRequest
     *
     * @returns ConsumerGroupUpdateCheckPointResponse
     *
     * @param string                               $project
     * @param string                               $logstore
     * @param string                               $consumerGroup
     * @param ConsumerGroupUpdateCheckPointRequest $request
     *
     * @return ConsumerGroupUpdateCheckPointResponse
     */
    public function consumerGroupUpdateCheckPoint($project, $logstore, $consumerGroup, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->consumerGroupUpdateCheckPointWithOptions($project, $logstore, $consumerGroup, $request, $headers, $runtime);
    }

    /**
     * Creates a process-level configuration.
     *
     * @param request - CreateAgentInstanceConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAgentInstanceConfigResponse
     *
     * @param CreateAgentInstanceConfigRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return CreateAgentInstanceConfigResponse
     */
    public function createAgentInstanceConfigWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->attributes) {
            @$body['attributes'] = $request->attributes;
        }

        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->configType) {
            @$body['configType'] = $request->configType;
        }

        if (null !== $request->grayConfigs) {
            @$body['grayConfigs'] = $request->grayConfigs;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAgentInstanceConfig',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/agentinstanceconfigs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateAgentInstanceConfigResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a process-level configuration.
     *
     * @param request - CreateAgentInstanceConfigRequest
     *
     * @returns CreateAgentInstanceConfigResponse
     *
     * @param CreateAgentInstanceConfigRequest $request
     *
     * @return CreateAgentInstanceConfigResponse
     */
    public function createAgentInstanceConfig($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAgentInstanceConfigWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an alert rule in a specified project.
     *
     * @param request - CreateAlertRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAlertResponse
     *
     * @param string             $project
     * @param CreateAlertRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return CreateAlertResponse
     */
    public function createAlertWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->schedule) {
            @$body['schedule'] = $request->schedule;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAlert',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alerts',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateAlertResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates an alert rule in a specified project.
     *
     * @param request - CreateAlertRequest
     *
     * @returns CreateAlertResponse
     *
     * @param string             $project
     * @param CreateAlertRequest $request
     *
     * @return CreateAlertResponse
     */
    public function createAlert($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAlertWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a dataset.
     *
     * @remarks
     * The endpoint for this API operation can only be China (Shanghai) or Singapore.
     *
     * @param request - CreateAnnotationDataSetRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAnnotationDataSetResponse
     *
     * @param CreateAnnotationDataSetRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateAnnotationDataSetResponse
     */
    public function createAnnotationDataSetWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->datasetId) {
            @$query['datasetId'] = $request->datasetId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateAnnotationDataSet',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/annotationdataset',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateAnnotationDataSetResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a dataset.
     *
     * @remarks
     * The endpoint for this API operation can only be China (Shanghai) or Singapore.
     *
     * @param request - CreateAnnotationDataSetRequest
     *
     * @returns CreateAnnotationDataSetResponse
     *
     * @param CreateAnnotationDataSetRequest $request
     *
     * @return CreateAnnotationDataSetResponse
     */
    public function createAnnotationDataSet($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAnnotationDataSetWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a tag table.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @param request - CreateAnnotationLabelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAnnotationLabelResponse
     *
     * @param CreateAnnotationLabelRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return CreateAnnotationLabelResponse
     */
    public function createAnnotationLabelWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateAnnotationLabel',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/annotationlabel',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateAnnotationLabelResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a tag table.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @param request - CreateAnnotationLabelRequest
     *
     * @returns CreateAnnotationLabelResponse
     *
     * @param CreateAnnotationLabelRequest $request
     *
     * @return CreateAnnotationLabelResponse
     */
    public function createAnnotationLabel($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAnnotationLabelWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates an API key resource in a specified project.
     *
     * @remarks
     * ## Request description
     * - You can create up to 10 API keys in each project.
     * - The `apiKeyName` must be unique within the project and cannot be modified after creation.
     * - The `allowedStores` field cannot be empty and supports wildcard matching.
     * - The system automatically generates the plaintext of the API key upon creation. You cannot customize it.
     *
     * @param request - CreateApiKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateApiKeyResponse
     *
     * @param string              $project
     * @param CreateApiKeyRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateApiKeyResponse
     */
    public function createApiKeyWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->allowedStores) {
            @$body['allowedStores'] = $request->allowedStores;
        }

        if (null !== $request->apiKeyName) {
            @$body['apiKeyName'] = $request->apiKeyName;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateApiKey',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/apikeys',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateApiKeyResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates an API key resource in a specified project.
     *
     * @remarks
     * ## Request description
     * - You can create up to 10 API keys in each project.
     * - The `apiKeyName` must be unique within the project and cannot be modified after creation.
     * - The `allowedStores` field cannot be empty and supports wildcard matching.
     * - The system automatically generates the plaintext of the API key upon creation. You cannot customize it.
     *
     * @param request - CreateApiKeyRequest
     *
     * @returns CreateApiKeyResponse
     *
     * @param string              $project
     * @param CreateApiKeyRequest $request
     *
     * @return CreateApiKeyResponse
     */
    public function createApiKey($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createApiKeyWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates an Azure Blob import task.
     *
     * @param request - CreateAzureBlobIngestionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateAzureBlobIngestionResponse
     *
     * @param string                          $project
     * @param CreateAzureBlobIngestionRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateAzureBlobIngestionResponse
     */
    public function createAzureBlobIngestionWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->schedule) {
            @$body['schedule'] = $request->schedule;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateAzureBlobIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/azureblobingestions',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateAzureBlobIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates an Azure Blob import task.
     *
     * @param request - CreateAzureBlobIngestionRequest
     *
     * @returns CreateAzureBlobIngestionResponse
     *
     * @param string                          $project
     * @param CreateAzureBlobIngestionRequest $request
     *
     * @return CreateAzureBlobIngestionResponse
     */
    public function createAzureBlobIngestion($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createAzureBlobIngestionWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Initiates a session with a specified DataAgent and receives the replies, execution processes, and artifacts of the agent in real time through an event stream. Multiple rounds of Q&A within the same session thread share the context, which can be used to append questions in an existing conversation, reconnect to an unfinished streaming output, or terminate an ongoing reply generation.
     *
     * @remarks
     * ## Prerequisites
     * - You must first create a DataAgent and obtain the session thread ID by calling CreateThread.
     * ## Streaming response
     * - This operation is a streaming operation. The Content-Type of the response is text/event-stream. After the HTTP status code 200 is returned, events are continuously pushed until an event with the type stream_done is received.
     * - The data field of each event is an independent JSON document rather than a replacement for the entire reply. Process the events in the order of arrival: text replies are provided as incremental fragments, and the execution processes of tools and sub-agents are provided as separate message events.
     * ## Two forms of faults
     * - If a fault occurs before the first event arrives, a standard JSON fault response is returned with the corresponding HTTP status code.
     * - If a fault occurs during the streaming output procedure, an event named error is received. The data field of the event contains an error field, and the HTTP status code remains 200. The client must perform simultaneous processing for both cases.
     * ## Three usages of action
     * - create (default): Initiates a new round of conversation with messages.
     * - reconnect: Reconnects to an unfinished conversation in the current thread without messages to continue receiving the output.
     * - stop: Terminates the ongoing reply generation.
     * ## Scenarios requiring additional input
     * - When the agent requires you to confirm or supplement information, an event with the type interactive is pushed. After completing the interaction on the client side, continue the session by sending a request with the action set to create and including the interaction results.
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
            'version' => '2020-12-30',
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
     * Initiates a session with a specified DataAgent and receives the replies, execution processes, and artifacts of the agent in real time through an event stream. Multiple rounds of Q&A within the same session thread share the context, which can be used to append questions in an existing conversation, reconnect to an unfinished streaming output, or terminate an ongoing reply generation.
     *
     * @remarks
     * ## Prerequisites
     * - You must first create a DataAgent and obtain the session thread ID by calling CreateThread.
     * ## Streaming response
     * - This operation is a streaming operation. The Content-Type of the response is text/event-stream. After the HTTP status code 200 is returned, events are continuously pushed until an event with the type stream_done is received.
     * - The data field of each event is an independent JSON document rather than a replacement for the entire reply. Process the events in the order of arrival: text replies are provided as incremental fragments, and the execution processes of tools and sub-agents are provided as separate message events.
     * ## Two forms of faults
     * - If a fault occurs before the first event arrives, a standard JSON fault response is returned with the corresponding HTTP status code.
     * - If a fault occurs during the streaming output procedure, an event named error is received. The data field of the event contains an error field, and the HTTP status code remains 200. The client must perform simultaneous processing for both cases.
     * ## Three usages of action
     * - create (default): Initiates a new round of conversation with messages.
     * - reconnect: Reconnects to an unfinished conversation in the current thread without messages to continue receiving the output.
     * - stop: Terminates the ongoing reply generation.
     * ## Scenarios requiring additional input
     * - When the agent requires you to confirm or supplement information, an event with the type interactive is pushed. After completing the interaction on the client side, continue the session by sending a request with the action set to create and including the interaction results.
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
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/chat',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateChatResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Initiates a session with a specified DataAgent and receives the replies, execution processes, and artifacts of the agent in real time through an event stream. Multiple rounds of Q&A within the same session thread share the context, which can be used to append questions in an existing conversation, reconnect to an unfinished streaming output, or terminate an ongoing reply generation.
     *
     * @remarks
     * ## Prerequisites
     * - You must first create a DataAgent and obtain the session thread ID by calling CreateThread.
     * ## Streaming response
     * - This operation is a streaming operation. The Content-Type of the response is text/event-stream. After the HTTP status code 200 is returned, events are continuously pushed until an event with the type stream_done is received.
     * - The data field of each event is an independent JSON document rather than a replacement for the entire reply. Process the events in the order of arrival: text replies are provided as incremental fragments, and the execution processes of tools and sub-agents are provided as separate message events.
     * ## Two forms of faults
     * - If a fault occurs before the first event arrives, a standard JSON fault response is returned with the corresponding HTTP status code.
     * - If a fault occurs during the streaming output procedure, an event named error is received. The data field of the event contains an error field, and the HTTP status code remains 200. The client must perform simultaneous processing for both cases.
     * ## Three usages of action
     * - create (default): Initiates a new round of conversation with messages.
     * - reconnect: Reconnects to an unfinished conversation in the current thread without messages to continue receiving the output.
     * - stop: Terminates the ongoing reply generation.
     * ## Scenarios requiring additional input
     * - When the agent requires you to confirm or supplement information, an event with the type interactive is pushed. After completing the interaction on the client side, continue the session by sending a request with the action set to create and including the interaction results.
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
     * Creates or retrieves an ownership verification token for a custom domain name of a project.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - This operation is part of the upgraded custom domain name feature and is being gradually rolled out across regions. The actual availability is subject to the console display.
     * - When you bind a custom domain name to a project for the first time, you must call this operation to obtain a verification token, add a corresponding TXT record at the DNS provider of the domain name to prove domain ownership, and then call the PutCname operation to complete the binding.
     * - The token is valid for 72 hours and is stored per project and custom domain name. If you repeatedly call this operation for the same project and custom domain name within the 72-hour validity period, the system idempotently returns the same token and expiration time. If you call this operation again after the token expires, a new token is generated.
     * - If the target custom domain name is already bound to the current project, calling this operation returns a `CnameAlreadyBound` error.
     *
     * @param request - CreateCnameTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCnameTokenResponse
     *
     * @param string                  $project
     * @param CreateCnameTokenRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CreateCnameTokenResponse
     */
    public function createCnameTokenWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->cname) {
            @$body['cname'] = $request->cname;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateCnameToken',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/cname-tokens',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateCnameTokenResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates or retrieves an ownership verification token for a custom domain name of a project.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - This operation is part of the upgraded custom domain name feature and is being gradually rolled out across regions. The actual availability is subject to the console display.
     * - When you bind a custom domain name to a project for the first time, you must call this operation to obtain a verification token, add a corresponding TXT record at the DNS provider of the domain name to prove domain ownership, and then call the PutCname operation to complete the binding.
     * - The token is valid for 72 hours and is stored per project and custom domain name. If you repeatedly call this operation for the same project and custom domain name within the 72-hour validity period, the system idempotently returns the same token and expiration time. If you call this operation again after the token expires, a new token is generated.
     * - If the target custom domain name is already bound to the current project, calling this operation returns a `CnameAlreadyBound` error.
     *
     * @param request - CreateCnameTokenRequest
     *
     * @returns CreateCnameTokenResponse
     *
     * @param string                  $project
     * @param CreateCnameTokenRequest $request
     *
     * @return CreateCnameTokenResponse
     */
    public function createCnameToken($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createCnameTokenWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a Logtail configuration.
     *
     * @remarks
     * ### [](#)Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a RAM user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * - You can create up to 100 Logtail configurations in a project.
     * - The Logtail configuration is planned out. For more information, see [Logtail configurations](https://help.aliyun.com/document_detail/29058.html).
     *
     * @param request - CreateConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateConfigResponse
     *
     * @param string              $project
     * @param CreateConfigRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateConfigResponse
     */
    public function createConfigWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateConfig',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/configs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateConfigResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a Logtail configuration.
     *
     * @remarks
     * ### [](#)Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a RAM user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * - You can create up to 100 Logtail configurations in a project.
     * - The Logtail configuration is planned out. For more information, see [Logtail configurations](https://help.aliyun.com/document_detail/29058.html).
     *
     * @param request - CreateConfigRequest
     *
     * @returns CreateConfigResponse
     *
     * @param string              $project
     * @param CreateConfigRequest $request
     *
     * @return CreateConfigResponse
     */
    public function createConfig($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createConfigWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a consumer group for a Logstore.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - You can create up to 30 consumer groups for a Logstore. The name of a consumer group must be unique in a project.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - Simple Log Service provides examples of both regular log consumption and consumer group-based log consumption by using Simple Log Service SDK for Java. For more information, see [Consume log data](https://help.aliyun.com/document_detail/120035.html) and [Use consumer groups to consume data](https://help.aliyun.com/document_detail/28998.html).
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action                    | Resource                                                                                                          |
     * | :------------------------ | :---------------------------------------------------------------------------------------------------------------- |
     * | `log:CreateConsumerGroup` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#logstoreName}/consumergroup/{#ConsumerGroup}` |
     *
     * @param request - CreateConsumerGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateConsumerGroupResponse
     *
     * @param string                     $project
     * @param string                     $logstore
     * @param CreateConsumerGroupRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return CreateConsumerGroupResponse
     */
    public function createConsumerGroupWithOptions($project, $logstore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->consumerGroup) {
            @$body['consumerGroup'] = $request->consumerGroup;
        }

        if (null !== $request->order) {
            @$body['order'] = $request->order;
        }

        if (null !== $request->timeout) {
            @$body['timeout'] = $request->timeout;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateConsumerGroup',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/consumergroups',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateConsumerGroupResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a consumer group for a Logstore.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - You can create up to 30 consumer groups for a Logstore. The name of a consumer group must be unique in a project.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - Simple Log Service provides examples of both regular log consumption and consumer group-based log consumption by using Simple Log Service SDK for Java. For more information, see [Consume log data](https://help.aliyun.com/document_detail/120035.html) and [Use consumer groups to consume data](https://help.aliyun.com/document_detail/28998.html).
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action                    | Resource                                                                                                          |
     * | :------------------------ | :---------------------------------------------------------------------------------------------------------------- |
     * | `log:CreateConsumerGroup` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#logstoreName}/consumergroup/{#ConsumerGroup}` |
     *
     * @param request - CreateConsumerGroupRequest
     *
     * @returns CreateConsumerGroupResponse
     *
     * @param string                     $project
     * @param string                     $logstore
     * @param CreateConsumerGroupRequest $request
     *
     * @return CreateConsumerGroupResponse
     */
    public function createConsumerGroup($project, $logstore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createConsumerGroupWithOptions($project, $logstore, $request, $headers, $runtime);
    }

    /**
     * Creates a semantic model.
     *
     * @param request - CreateContextModelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateContextModelResponse
     *
     * @param CreateContextModelRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateContextModelResponse
     */
    public function createContextModelWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->sources) {
            @$body['sources'] = $request->sources;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateContextModel',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/context-models',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateContextModelResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a semantic model.
     *
     * @param request - CreateContextModelRequest
     *
     * @returns CreateContextModelResponse
     *
     * @param CreateContextModelRequest $request
     *
     * @return CreateContextModelResponse
     */
    public function createContextModel($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createContextModelWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a dashboard.
     *
     * @remarks
     * ### [](#)Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a RAM user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param request - CreateDashboardRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDashboardResponse
     *
     * @param string                 $project
     * @param CreateDashboardRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return CreateDashboardResponse
     */
    public function createDashboardWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateDashboard',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/dashboards',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateDashboardResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a dashboard.
     *
     * @remarks
     * ### [](#)Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a RAM user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param request - CreateDashboardRequest
     *
     * @returns CreateDashboardResponse
     *
     * @param string                 $project
     * @param CreateDashboardRequest $request
     *
     * @return CreateDashboardResponse
     */
    public function createDashboard($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDashboardWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a DataAgent and binds a RAM role for accessing resources in your account and the context models to be associated.
     *
     * @remarks
     * A DataAgent is an agent resource in Simple Log Service. It accesses data in your account by assuming the specified RAM role (roleArn) and uses the associated context models to understand your business metrics. It is used to answer natural language questions, perform analysis, and generate outputs.
     * Before you call this operation, make sure that:
     * - The RAM role specified by roleArn is authorized to be assumed by Simple Log Service. If you call this operation as a RAM user or by assuming a role, the caller must also have the ram:PassRole permission for the role.
     * - The context models to be associated have been created in the same account.
     * When you create a DataAgent in an account for the first time, Simple Log Service automatically creates the service-linked role AliyunServiceRoleForSLSSemantic for the account and activates the DataAgent service. No additional operations are required. If the caller lacks the permission to create the service-linked role, the operation returns a 401 error. In this case, the Alibaba Cloud account must grant the ram:CreateServiceLinkedRole permission before you retry.
     *
     * @param request - CreateDataAgentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDataAgentResponse
     *
     * @param CreateDataAgentRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return CreateDataAgentResponse
     */
    public function createDataAgentWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->contextModels) {
            @$body['contextModels'] = $request->contextModels;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->roleArn) {
            @$body['roleArn'] = $request->roleArn;
        }

        if (null !== $request->systemPrompt) {
            @$body['systemPrompt'] = $request->systemPrompt;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDataAgent',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/dataagents',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDataAgentResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a DataAgent and binds a RAM role for accessing resources in your account and the context models to be associated.
     *
     * @remarks
     * A DataAgent is an agent resource in Simple Log Service. It accesses data in your account by assuming the specified RAM role (roleArn) and uses the associated context models to understand your business metrics. It is used to answer natural language questions, perform analysis, and generate outputs.
     * Before you call this operation, make sure that:
     * - The RAM role specified by roleArn is authorized to be assumed by Simple Log Service. If you call this operation as a RAM user or by assuming a role, the caller must also have the ram:PassRole permission for the role.
     * - The context models to be associated have been created in the same account.
     * When you create a DataAgent in an account for the first time, Simple Log Service automatically creates the service-linked role AliyunServiceRoleForSLSSemantic for the account and activates the DataAgent service. No additional operations are required. If the caller lacks the permission to create the service-linked role, the operation returns a 401 error. In this case, the Alibaba Cloud account must grant the ram:CreateServiceLinkedRole permission before you retry.
     *
     * @param request - CreateDataAgentRequest
     *
     * @returns CreateDataAgentResponse
     *
     * @param CreateDataAgentRequest $request
     *
     * @return CreateDataAgentResponse
     */
    public function createDataAgent($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDataAgentWithOptions($request, $headers, $runtime);
    }

    /**
     * Binds a new custom domain name to a project.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @param request - CreateDomainRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDomainResponse
     *
     * @param string              $project
     * @param CreateDomainRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateDomainResponse
     */
    public function createDomainWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->domainName) {
            @$body['domainName'] = $request->domainName;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDomain',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/domains',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateDomainResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Binds a new custom domain name to a project.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @param request - CreateDomainRequest
     *
     * @returns CreateDomainResponse
     *
     * @param string              $project
     * @param CreateDomainRequest $request
     *
     * @return CreateDomainResponse
     */
    public function createDomain($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDomainWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a log download task in a specified project.
     *
     * @param request - CreateDownloadJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDownloadJobResponse
     *
     * @param string                   $project
     * @param CreateDownloadJobRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateDownloadJobResponse
     */
    public function createDownloadJobWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDownloadJob',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/downloadjobs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateDownloadJobResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a log download task in a specified project.
     *
     * @param request - CreateDownloadJobRequest
     *
     * @returns CreateDownloadJobResponse
     *
     * @param string                   $project
     * @param CreateDownloadJobRequest $request
     *
     * @return CreateDownloadJobResponse
     */
    public function createDownloadJob($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDownloadJobWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a data transformation job in a specified project.
     *
     * @param request - CreateETLRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateETLResponse
     *
     * @param string           $project
     * @param CreateETLRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return CreateETLResponse
     */
    public function createETLWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateETL',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/etls',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateETLResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a data transformation job in a specified project.
     *
     * @param request - CreateETLRequest
     *
     * @returns CreateETLResponse
     *
     * @param string           $project
     * @param CreateETLRequest $request
     *
     * @return CreateETLResponse
     */
    public function createETL($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createETLWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates an ES or OpenSearch import job.
     *
     * @param request - CreateElasticsearchIngestionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateElasticsearchIngestionResponse
     *
     * @param string                              $project
     * @param CreateElasticsearchIngestionRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return CreateElasticsearchIngestionResponse
     */
    public function createElasticsearchIngestionWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->schedule) {
            @$body['schedule'] = $request->schedule;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateElasticsearchIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/elasticsearchingestions',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateElasticsearchIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates an ES or OpenSearch import job.
     *
     * @param request - CreateElasticsearchIngestionRequest
     *
     * @returns CreateElasticsearchIngestionResponse
     *
     * @param string                              $project
     * @param CreateElasticsearchIngestionRequest $request
     *
     * @return CreateElasticsearchIngestionResponse
     */
    public function createElasticsearchIngestion($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createElasticsearchIngestionWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a GCP Cloud Storage file import job.
     *
     * @param request - CreateGCSIngestionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateGCSIngestionResponse
     *
     * @param string                    $project
     * @param CreateGCSIngestionRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateGCSIngestionResponse
     */
    public function createGCSIngestionWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateGCSIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/gcsingestions',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'any',
        ]);

        return CreateGCSIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a GCP Cloud Storage file import job.
     *
     * @param request - CreateGCSIngestionRequest
     *
     * @returns CreateGCSIngestionResponse
     *
     * @param string                    $project
     * @param CreateGCSIngestionRequest $request
     *
     * @return CreateGCSIngestionResponse
     */
    public function createGCSIngestion($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createGCSIngestionWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates an index for a specified Logstore.
     *
     * @remarks
     * The Host consists of a Project name and a Simple Log Service endpoint. You must specify the Project in the Host.
     *
     * @param request - CreateIndexRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateIndexResponse
     *
     * @param string             $project
     * @param string             $logstore
     * @param CreateIndexRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return CreateIndexResponse
     */
    public function createIndexWithOptions($project, $logstore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateIndex',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/index',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateIndexResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates an index for a specified Logstore.
     *
     * @remarks
     * The Host consists of a Project name and a Simple Log Service endpoint. You must specify the Project in the Host.
     *
     * @param request - CreateIndexRequest
     *
     * @returns CreateIndexResponse
     *
     * @param string             $project
     * @param string             $logstore
     * @param CreateIndexRequest $request
     *
     * @return CreateIndexResponse
     */
    public function createIndex($project, $logstore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createIndexWithOptions($project, $logstore, $request, $headers, $runtime);
    }

    /**
     * Creates a Kafka import task.
     *
     * @param request - CreateKafkaIngestionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateKafkaIngestionResponse
     *
     * @param string                      $project
     * @param CreateKafkaIngestionRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateKafkaIngestionResponse
     */
    public function createKafkaIngestionWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->schedule) {
            @$body['schedule'] = $request->schedule;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateKafkaIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/kafkaingestions',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'any',
        ]);

        return CreateKafkaIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a Kafka import task.
     *
     * @param request - CreateKafkaIngestionRequest
     *
     * @returns CreateKafkaIngestionResponse
     *
     * @param string                      $project
     * @param CreateKafkaIngestionRequest $request
     *
     * @return CreateKafkaIngestionResponse
     */
    public function createKafkaIngestion($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createKafkaIngestionWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a Logstore.
     *
     * @remarks
     * ### Operation description
     * - The host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the host. For more information about the format, see [API request host description](https://help.aliyun.com/document_detail/3181037.html).
     * - Create and obtain an AccessKey pair. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations. Using this AccessKey pair is highly risky. We recommend that you create and use a Resource Access Management (RAM) user to invoke API operations or perform routine O&M. The RAM user must have permissions to perform operations on Simple Log Service resources. For more information, see [Create a RAM user and grant permissions](https://help.aliyun.com/document_detail/47664.html).
     * - Identify the name and region of the project to which the logs you query belong. For more information about how to query, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     * - You can create up to 200 Logstores in a project.
     * - Logs are deleted when the log retention period reaches the data retention period that you specify.
     * ### Authorization resources
     * The following table lists the authorization information for this API operation. You can add this information to the Action element of a RAM policy statement to grant Resource Access Management (RAM) users or RAM roles the permissions to invoke this API operation.
     * |Action |Resource |
     * | :------------ | :------------ |
     * | `log:CreateLogStore` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}` |
     *
     * @param request - CreateLogStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLogStoreResponse
     *
     * @param string                $project
     * @param CreateLogStoreRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return CreateLogStoreResponse
     */
    public function createLogStoreWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->appendMeta) {
            @$body['appendMeta'] = $request->appendMeta;
        }

        if (null !== $request->autoSplit) {
            @$body['autoSplit'] = $request->autoSplit;
        }

        if (null !== $request->enableModify) {
            @$body['enableModify'] = $request->enableModify;
        }

        if (null !== $request->enableTracking) {
            @$body['enable_tracking'] = $request->enableTracking;
        }

        if (null !== $request->encryptConf) {
            @$body['encrypt_conf'] = $request->encryptConf;
        }

        if (null !== $request->hotTtl) {
            @$body['hot_ttl'] = $request->hotTtl;
        }

        if (null !== $request->infrequentAccessTTL) {
            @$body['infrequentAccessTTL'] = $request->infrequentAccessTTL;
        }

        if (null !== $request->logstoreName) {
            @$body['logstoreName'] = $request->logstoreName;
        }

        if (null !== $request->maxSplitShard) {
            @$body['maxSplitShard'] = $request->maxSplitShard;
        }

        if (null !== $request->mode) {
            @$body['mode'] = $request->mode;
        }

        if (null !== $request->processorId) {
            @$body['processorId'] = $request->processorId;
        }

        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->shardCount) {
            @$body['shardCount'] = $request->shardCount;
        }

        if (null !== $request->shardingPolicy) {
            @$body['shardingPolicy'] = $request->shardingPolicy;
        }

        if (null !== $request->telemetryType) {
            @$body['telemetryType'] = $request->telemetryType;
        }

        if (null !== $request->ttl) {
            @$body['ttl'] = $request->ttl;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateLogStore',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateLogStoreResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a Logstore.
     *
     * @remarks
     * ### Operation description
     * - The host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the host. For more information about the format, see [API request host description](https://help.aliyun.com/document_detail/3181037.html).
     * - Create and obtain an AccessKey pair. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations. Using this AccessKey pair is highly risky. We recommend that you create and use a Resource Access Management (RAM) user to invoke API operations or perform routine O&M. The RAM user must have permissions to perform operations on Simple Log Service resources. For more information, see [Create a RAM user and grant permissions](https://help.aliyun.com/document_detail/47664.html).
     * - Identify the name and region of the project to which the logs you query belong. For more information about how to query, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     * - You can create up to 200 Logstores in a project.
     * - Logs are deleted when the log retention period reaches the data retention period that you specify.
     * ### Authorization resources
     * The following table lists the authorization information for this API operation. You can add this information to the Action element of a RAM policy statement to grant Resource Access Management (RAM) users or RAM roles the permissions to invoke this API operation.
     * |Action |Resource |
     * | :------------ | :------------ |
     * | `log:CreateLogStore` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}` |
     *
     * @param request - CreateLogStoreRequest
     *
     * @returns CreateLogStoreResponse
     *
     * @param string                $project
     * @param CreateLogStoreRequest $request
     *
     * @return CreateLogStoreResponse
     */
    public function createLogStore($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createLogStoreWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates service logs for a project.
     *
     * @remarks
     * The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     *
     * @param request - CreateLoggingRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLoggingResponse
     *
     * @param string               $project
     * @param CreateLoggingRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CreateLoggingResponse
     */
    public function createLoggingWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->loggingDetails) {
            @$body['loggingDetails'] = $request->loggingDetails;
        }

        if (null !== $request->loggingProject) {
            @$body['loggingProject'] = $request->loggingProject;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateLogging',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logging',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateLoggingResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates service logs for a project.
     *
     * @remarks
     * The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     *
     * @param request - CreateLoggingRequest
     *
     * @returns CreateLoggingResponse
     *
     * @param string               $project
     * @param CreateLoggingRequest $request
     *
     * @return CreateLoggingResponse
     */
    public function createLogging($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createLoggingWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a Logtail pipeline configuration.
     *
     * @param request - CreateLogtailPipelineConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateLogtailPipelineConfigResponse
     *
     * @param string                             $project
     * @param CreateLogtailPipelineConfigRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return CreateLogtailPipelineConfigResponse
     */
    public function createLogtailPipelineConfigWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->aggregators) {
            @$body['aggregators'] = $request->aggregators;
        }

        if (null !== $request->configName) {
            @$body['configName'] = $request->configName;
        }

        if (null !== $request->flushers) {
            @$body['flushers'] = $request->flushers;
        }

        if (null !== $request->global) {
            @$body['global'] = $request->global;
        }

        if (null !== $request->inputs) {
            @$body['inputs'] = $request->inputs;
        }

        if (null !== $request->logSample) {
            @$body['logSample'] = $request->logSample;
        }

        if (null !== $request->processors) {
            @$body['processors'] = $request->processors;
        }

        if (null !== $request->task) {
            @$body['task'] = $request->task;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateLogtailPipelineConfig',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/pipelineconfigs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateLogtailPipelineConfigResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a Logtail pipeline configuration.
     *
     * @param request - CreateLogtailPipelineConfigRequest
     *
     * @returns CreateLogtailPipelineConfigResponse
     *
     * @param string                             $project
     * @param CreateLogtailPipelineConfigRequest $request
     *
     * @return CreateLogtailPipelineConfigResponse
     */
    public function createLogtailPipelineConfig($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createLogtailPipelineConfigWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a machine group.
     *
     * @remarks
     * ### Operation description
     * The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     *
     * @param request - CreateMachineGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMachineGroupResponse
     *
     * @param string                    $project
     * @param CreateMachineGroupRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateMachineGroupResponse
     */
    public function createMachineGroupWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->groupAttribute) {
            @$body['groupAttribute'] = $request->groupAttribute;
        }

        if (null !== $request->groupName) {
            @$body['groupName'] = $request->groupName;
        }

        if (null !== $request->groupType) {
            @$body['groupType'] = $request->groupType;
        }

        if (null !== $request->machineIdentifyType) {
            @$body['machineIdentifyType'] = $request->machineIdentifyType;
        }

        if (null !== $request->machineList) {
            @$body['machineList'] = $request->machineList;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateMachineGroup',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/machinegroups',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateMachineGroupResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a machine group.
     *
     * @remarks
     * ### Operation description
     * The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     *
     * @param request - CreateMachineGroupRequest
     *
     * @returns CreateMachineGroupResponse
     *
     * @param string                    $project
     * @param CreateMachineGroupRequest $request
     *
     * @return CreateMachineGroupResponse
     */
    public function createMachineGroup($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createMachineGroupWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a materialized view.
     *
     * @param request - CreateMaterializedViewRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMaterializedViewResponse
     *
     * @param string                        $project
     * @param CreateMaterializedViewRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return CreateMaterializedViewResponse
     */
    public function createMaterializedViewWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->aggIntervalMins) {
            @$body['aggIntervalMins'] = $request->aggIntervalMins;
        }

        if (null !== $request->logstore) {
            @$body['logstore'] = $request->logstore;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->originalSql) {
            @$body['originalSql'] = $request->originalSql;
        }

        if (null !== $request->shardCount) {
            @$body['shardCount'] = $request->shardCount;
        }

        if (null !== $request->startTime) {
            @$body['startTime'] = $request->startTime;
        }

        if (null !== $request->ttl) {
            @$body['ttl'] = $request->ttl;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateMaterializedView',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/materializedviews',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateMaterializedViewResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a materialized view.
     *
     * @param request - CreateMaterializedViewRequest
     *
     * @returns CreateMaterializedViewResponse
     *
     * @param string                        $project
     * @param CreateMaterializedViewRequest $request
     *
     * @return CreateMaterializedViewResponse
     */
    public function createMaterializedView($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createMaterializedViewWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a MaxCompute data shipping job.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - An AccessKey pair is created and obtained. For more information, see [Obtain an AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions for all API operations, which poses high risks. We strongly recommend that you create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have permissions to manage the Operation logs service EPS resource. For more information, see [Create a Resource Access Management (RAM) user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name and region of the project to which the logs you want to query belong are identified. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param request - CreateMaxComputeExportRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMaxComputeExportResponse
     *
     * @param string                        $project
     * @param CreateMaxComputeExportRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return CreateMaxComputeExportResponse
     */
    public function createMaxComputeExportWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateMaxComputeExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/maxcomputeexports',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateMaxComputeExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a MaxCompute data shipping job.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - An AccessKey pair is created and obtained. For more information, see [Obtain an AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions for all API operations, which poses high risks. We strongly recommend that you create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have permissions to manage the Operation logs service EPS resource. For more information, see [Create a Resource Access Management (RAM) user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name and region of the project to which the logs you want to query belong are identified. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param request - CreateMaxComputeExportRequest
     *
     * @returns CreateMaxComputeExportResponse
     *
     * @param string                        $project
     * @param CreateMaxComputeExportRequest $request
     *
     * @return CreateMaxComputeExportResponse
     */
    public function createMaxComputeExport($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createMaxComputeExportWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a Metricstore to store time series data.
     *
     * @remarks
     * A [Metricstore](https://help.aliyun.com/document_detail/171723.html) is used to store [time series data](https://help.aliyun.com/document_detail/174965.html).
     * - The Host parameter in the request syntax consists of the project name and the Simple Log Service endpoint. Specify the project in the Host parameter.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *  The AccessKey pair of an Alibaba Cloud account has permissions to call all API operations, which poses high risks. We strongly recommend that you create and use a RAM user to call API operations or perform routine O&M. The RAM user must have permissions to manage Simple Log Service resources. For more information, see [Create a RAM user and grant permissions to the RAM user](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name and region of the project to which the logs you query belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * - You can create up to 200 Logstores or Metricstores in a project.
     * - Time series data is deleted when its storage duration reaches the configured data retention period.
     * - A Logstore and a Metricstore in the same project cannot have the same name.
     *
     * @param request - CreateMetricStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMetricStoreResponse
     *
     * @param string                   $project
     * @param CreateMetricStoreRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateMetricStoreResponse
     */
    public function createMetricStoreWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->appendMeta) {
            @$body['appendMeta'] = $request->appendMeta;
        }

        if (null !== $request->autoSplit) {
            @$body['autoSplit'] = $request->autoSplit;
        }

        if (null !== $request->encryptConf) {
            @$body['encryptConf'] = $request->encryptConf;
        }

        if (null !== $request->hotTtl) {
            @$body['hot_ttl'] = $request->hotTtl;
        }

        if (null !== $request->infrequentAccessTTL) {
            @$body['infrequentAccessTTL'] = $request->infrequentAccessTTL;
        }

        if (null !== $request->maxSplitShard) {
            @$body['maxSplitShard'] = $request->maxSplitShard;
        }

        if (null !== $request->metricType) {
            @$body['metricType'] = $request->metricType;
        }

        if (null !== $request->mode) {
            @$body['mode'] = $request->mode;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->shardCount) {
            @$body['shardCount'] = $request->shardCount;
        }

        if (null !== $request->shardingPolicy) {
            @$body['shardingPolicy'] = $request->shardingPolicy;
        }

        if (null !== $request->ttl) {
            @$body['ttl'] = $request->ttl;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateMetricStore',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/metricstores',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateMetricStoreResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a Metricstore to store time series data.
     *
     * @remarks
     * A [Metricstore](https://help.aliyun.com/document_detail/171723.html) is used to store [time series data](https://help.aliyun.com/document_detail/174965.html).
     * - The Host parameter in the request syntax consists of the project name and the Simple Log Service endpoint. Specify the project in the Host parameter.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *  The AccessKey pair of an Alibaba Cloud account has permissions to call all API operations, which poses high risks. We strongly recommend that you create and use a RAM user to call API operations or perform routine O&M. The RAM user must have permissions to manage Simple Log Service resources. For more information, see [Create a RAM user and grant permissions to the RAM user](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name and region of the project to which the logs you query belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * - You can create up to 200 Logstores or Metricstores in a project.
     * - Time series data is deleted when its storage duration reaches the configured data retention period.
     * - A Logstore and a Metricstore in the same project cannot have the same name.
     *
     * @param request - CreateMetricStoreRequest
     *
     * @returns CreateMetricStoreResponse
     *
     * @param string                   $project
     * @param CreateMetricStoreRequest $request
     *
     * @return CreateMetricStoreResponse
     */
    public function createMetricStore($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createMetricStoreWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Uses LogShipper to ship logs from a Logstore to an OSS bucket.
     *
     * @param request - CreateOSSExportRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOSSExportResponse
     *
     * @param string                 $project
     * @param CreateOSSExportRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return CreateOSSExportResponse
     */
    public function createOSSExportWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateOSSExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ossexports',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateOSSExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Uses LogShipper to ship logs from a Logstore to an OSS bucket.
     *
     * @param request - CreateOSSExportRequest
     *
     * @returns CreateOSSExportResponse
     *
     * @param string                 $project
     * @param CreateOSSExportRequest $request
     *
     * @return CreateOSSExportResponse
     */
    public function createOSSExport($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createOSSExportWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates an OSS-HDFS data shipping job in a specified project.
     *
     * @param request - CreateOSSHDFSExportRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOSSHDFSExportResponse
     *
     * @param string                     $project
     * @param CreateOSSHDFSExportRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return CreateOSSHDFSExportResponse
     */
    public function createOSSHDFSExportWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateOSSHDFSExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/osshdfsexports',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateOSSHDFSExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates an OSS-HDFS data shipping job in a specified project.
     *
     * @param request - CreateOSSHDFSExportRequest
     *
     * @returns CreateOSSHDFSExportResponse
     *
     * @param string                     $project
     * @param CreateOSSHDFSExportRequest $request
     *
     * @return CreateOSSHDFSExportResponse
     */
    public function createOSSHDFSExport($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createOSSHDFSExportWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates an OSS import job in a specified project.
     *
     * @param request - CreateOSSIngestionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateOSSIngestionResponse
     *
     * @param string                    $project
     * @param CreateOSSIngestionRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateOSSIngestionResponse
     */
    public function createOSSIngestionWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->schedule) {
            @$body['schedule'] = $request->schedule;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateOSSIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ossingestions',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateOSSIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates an OSS import job in a specified project.
     *
     * @param request - CreateOSSIngestionRequest
     *
     * @returns CreateOSSIngestionResponse
     *
     * @param string                    $project
     * @param CreateOSSIngestionRequest $request
     *
     * @return CreateOSSIngestionResponse
     */
    public function createOSSIngestion($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createOSSIngestionWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a project.
     *
     * @remarks
     * - The project name must be globally unique within an Alibaba Cloud region and cannot be modified after creation.
     * - For the maximum number of projects that can be added to each Alibaba Cloud account, refer to [Basic resources](https://help.aliyun.com/document_detail/86660.html).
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
        $body = [];
        if (null !== $request->dataRedundancyType) {
            @$body['dataRedundancyType'] = $request->dataRedundancyType;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->projectName) {
            @$body['projectName'] = $request->projectName;
        }

        if (null !== $request->recycleBinEnabled) {
            @$body['recycleBinEnabled'] = $request->recycleBinEnabled;
        }

        if (null !== $request->resourceGroupId) {
            @$body['resourceGroupId'] = $request->resourceGroupId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateProject',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateProjectResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a project.
     *
     * @remarks
     * - The project name must be globally unique within an Alibaba Cloud region and cannot be modified after creation.
     * - For the maximum number of projects that can be added to each Alibaba Cloud account, refer to [Basic resources](https://help.aliyun.com/document_detail/86660.html).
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
     * Creates a resource record.
     *
     * @param request - CreateResourceRecordRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateResourceRecordResponse
     *
     * @param string                      $resourceName
     * @param CreateResourceRecordRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateResourceRecordResponse
     */
    public function createResourceRecordWithOptions($resourceName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'CreateResourceRecord',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/resources/' . $resourceName . '/records',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateResourceRecordResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a resource record.
     *
     * @param request - CreateResourceRecordRequest
     *
     * @returns CreateResourceRecordResponse
     *
     * @param string                      $resourceName
     * @param CreateResourceRecordRequest $request
     *
     * @return CreateResourceRecordResponse
     */
    public function createResourceRecord($resourceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createResourceRecordWithOptions($resourceName, $request, $headers, $runtime);
    }

    /**
     * Creates an S3 file import job.
     *
     * @param request - CreateS3IngestionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateS3IngestionResponse
     *
     * @param string                   $project
     * @param CreateS3IngestionRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateS3IngestionResponse
     */
    public function createS3IngestionWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->schedule) {
            @$body['schedule'] = $request->schedule;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateS3Ingestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/s3ingestions',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateS3IngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates an S3 file import job.
     *
     * @param request - CreateS3IngestionRequest
     *
     * @returns CreateS3IngestionResponse
     *
     * @param string                   $project
     * @param CreateS3IngestionRequest $request
     *
     * @return CreateS3IngestionResponse
     */
    public function createS3Ingestion($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createS3IngestionWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a saved search.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - Limits are imposed when you use Simple Log Service to query logs. We recommend that you specify query statements and query time ranges based on the limits. For more information, see [Log search overview](https://help.aliyun.com/document_detail/43772.html) and [Log analysis overview](https://help.aliyun.com/document_detail/53608.html).
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action                  | Resource                                                                                 |
     * | :---------------------- | :--------------------------------------------------------------------------------------- |
     * | `log:CreateSavedSearch` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/savedsearch/{#SavedSearchName}` |
     *
     * @param request - CreateSavedSearchRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSavedSearchResponse
     *
     * @param string                   $project
     * @param CreateSavedSearchRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateSavedSearchResponse
     */
    public function createSavedSearchWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->logstore) {
            @$body['logstore'] = $request->logstore;
        }

        if (null !== $request->savedsearchName) {
            @$body['savedsearchName'] = $request->savedsearchName;
        }

        if (null !== $request->searchQuery) {
            @$body['searchQuery'] = $request->searchQuery;
        }

        if (null !== $request->topic) {
            @$body['topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSavedSearch',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/savedsearches',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateSavedSearchResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a saved search.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - Limits are imposed when you use Simple Log Service to query logs. We recommend that you specify query statements and query time ranges based on the limits. For more information, see [Log search overview](https://help.aliyun.com/document_detail/43772.html) and [Log analysis overview](https://help.aliyun.com/document_detail/53608.html).
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action                  | Resource                                                                                 |
     * | :---------------------- | :--------------------------------------------------------------------------------------- |
     * | `log:CreateSavedSearch` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/savedsearch/{#SavedSearchName}` |
     *
     * @param request - CreateSavedSearchRequest
     *
     * @returns CreateSavedSearchResponse
     *
     * @param string                   $project
     * @param CreateSavedSearchRequest $request
     *
     * @return CreateSavedSearchResponse
     */
    public function createSavedSearch($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createSavedSearchWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a scheduled SQL job in a specified project.
     *
     * @param request - CreateScheduledSQLRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateScheduledSQLResponse
     *
     * @param string                    $project
     * @param CreateScheduledSQLRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateScheduledSQLResponse
     */
    public function createScheduledSQLWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->schedule) {
            @$body['schedule'] = $request->schedule;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateScheduledSQL',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/scheduledsqls',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateScheduledSQLResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a scheduled SQL job in a specified project.
     *
     * @param request - CreateScheduledSQLRequest
     *
     * @returns CreateScheduledSQLResponse
     *
     * @param string                    $project
     * @param CreateScheduledSQLRequest $request
     *
     * @return CreateScheduledSQLResponse
     */
    public function createScheduledSQL($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createScheduledSQLWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a source UModel.
     *
     * @param request - CreateSourceModelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSourceModelResponse
     *
     * @param string                   $project
     * @param CreateSourceModelRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateSourceModelResponse
     */
    public function createSourceModelWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->language) {
            @$body['language'] = $request->language;
        }

        if (null !== $request->logstores) {
            @$body['logstores'] = $request->logstores;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSourceModel',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/source-models',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateSourceModelResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a source UModel.
     *
     * @param request - CreateSourceModelRequest
     *
     * @returns CreateSourceModelResponse
     *
     * @param string                   $project
     * @param CreateSourceModelRequest $request
     *
     * @return CreateSourceModelResponse
     */
    public function createSourceModel($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createSourceModelWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * If you use Standard SQL to analyze a large volume of data, a single query may not be able to scan all logs within a specified time range, which can result in incomplete data. Adding shards improves read and write performance, but this change applies only to new data. To analyze a larger volume of data in a single query, you can enable Dedicated SQL and increase its compute resources.
     *
     * @remarks
     * *Ensure that you understand the billing methods and [pricing](https://help.aliyun.com/document_detail/223777.html) of Dedicated SQL before you use this operation.**
     *
     * @param request - CreateSqlInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateSqlInstanceResponse
     *
     * @param string                   $project
     * @param CreateSqlInstanceRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateSqlInstanceResponse
     */
    public function createSqlInstanceWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->cu) {
            @$body['cu'] = $request->cu;
        }

        if (null !== $request->useAsDefault) {
            @$body['useAsDefault'] = $request->useAsDefault;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateSqlInstance',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/sqlinstance',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateSqlInstanceResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * If you use Standard SQL to analyze a large volume of data, a single query may not be able to scan all logs within a specified time range, which can result in incomplete data. Adding shards improves read and write performance, but this change applies only to new data. To analyze a larger volume of data in a single query, you can enable Dedicated SQL and increase its compute resources.
     *
     * @remarks
     * *Ensure that you understand the billing methods and [pricing](https://help.aliyun.com/document_detail/223777.html) of Dedicated SQL before you use this operation.**
     *
     * @param request - CreateSqlInstanceRequest
     *
     * @returns CreateSqlInstanceResponse
     *
     * @param string                   $project
     * @param CreateSqlInstanceRequest $request
     *
     * @return CreateSqlInstanceResponse
     */
    public function createSqlInstance($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createSqlInstanceWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a storeview.
     *
     * @param request - CreateStoreViewRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateStoreViewResponse
     *
     * @param string                 $project
     * @param CreateStoreViewRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return CreateStoreViewResponse
     */
    public function createStoreViewWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->name) {
            @$body['name'] = $request->name;
        }

        if (null !== $request->storeType) {
            @$body['storeType'] = $request->storeType;
        }

        if (null !== $request->stores) {
            @$body['stores'] = $request->stores;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateStoreView',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/storeviews',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return CreateStoreViewResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a storeview.
     *
     * @param request - CreateStoreViewRequest
     *
     * @returns CreateStoreViewResponse
     *
     * @param string                 $project
     * @param CreateStoreViewRequest $request
     *
     * @return CreateStoreViewResponse
     */
    public function createStoreView($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createStoreViewWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates a new thread under the specified DataAgent and returns the ID of the new thread.
     *
     * @remarks
     * A thread is a continuous conversation context for a DataAgent. After creating a thread, you obtain a thread ID. You can include this ID in CreateChat to ask follow-up questions within the same context. You can create multiple threads under a single DataAgent, and the contexts of different threads are independent of each other. During creation, you can use variables to specify the Simple Log Service project and workspace that the thread focuses on, and use attributes to attach custom tags to the thread.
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
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/dataagents/' . $name . '/threads',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateThreadResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a new thread under the specified DataAgent and returns the ID of the new thread.
     *
     * @remarks
     * A thread is a continuous conversation context for a DataAgent. After creating a thread, you obtain a thread ID. You can include this ID in CreateChat to ask follow-up questions within the same context. You can create multiple threads under a single DataAgent, and the contexts of different threads are independent of each other. During creation, you can use variables to specify the Simple Log Service project and workspace that the thread focuses on, and use attributes to attach custom tags to the thread.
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
     * Creates a ticket to generate a passwordless link for sharing the query and analysis page or dashboard of Simple Log Service with other users or embedding it into a third-party system.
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
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/tickets',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateTicketResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a ticket to generate a passwordless link for sharing the query and analysis page or dashboard of Simple Log Service with other users or embedding it into a third-party system.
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
     * Deletes a process-level configuration.
     *
     * @param tmpReq - DeleteAgentInstanceConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAgentInstanceConfigResponse
     *
     * @param string                           $configType
     * @param DeleteAgentInstanceConfigRequest $tmpReq
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return DeleteAgentInstanceConfigResponse
     */
    public function deleteAgentInstanceConfigWithOptions($configType, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new DeleteAgentInstanceConfigShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->attributes) {
            $request->attributesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->attributes, 'attributes', 'json');
        }

        $query = [];
        if (null !== $request->attributesShrink) {
            @$query['attributes'] = $request->attributesShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteAgentInstanceConfig',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/agentinstanceconfigs/' . $configType . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteAgentInstanceConfigResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a process-level configuration.
     *
     * @param request - DeleteAgentInstanceConfigRequest
     *
     * @returns DeleteAgentInstanceConfigResponse
     *
     * @param string                           $configType
     * @param DeleteAgentInstanceConfigRequest $request
     *
     * @return DeleteAgentInstanceConfigResponse
     */
    public function deleteAgentInstanceConfig($configType, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAgentInstanceConfigWithOptions($configType, $request, $headers, $runtime);
    }

    /**
     * Deletes an alert rule.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAlertResponse
     *
     * @param string         $project
     * @param string         $alertName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteAlertResponse
     */
    public function deleteAlertWithOptions($project, $alertName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteAlert',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alerts/' . $alertName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteAlertResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes an alert rule.
     *
     * @returns DeleteAlertResponse
     *
     * @param string $project
     * @param string $alertName
     *
     * @return DeleteAlertResponse
     */
    public function deleteAlert($project, $alertName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAlertWithOptions($project, $alertName, $headers, $runtime);
    }

    /**
     * Deletes data in centralized data storage.
     *
     * @remarks
     * The endpoint for this API operation can only be China (Shanghai) or Singapore.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAnnotationDataResponse
     *
     * @param string         $datasetId
     * @param string         $annotationdataId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteAnnotationDataResponse
     */
    public function deleteAnnotationDataWithOptions($datasetId, $annotationdataId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteAnnotationData',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/annotationdataset/' . $datasetId . '/annotationdata/' . $annotationdataId . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteAnnotationDataResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes data in centralized data storage.
     *
     * @remarks
     * The endpoint for this API operation can only be China (Shanghai) or Singapore.
     *
     * @returns DeleteAnnotationDataResponse
     *
     * @param string $datasetId
     * @param string $annotationdataId
     *
     * @return DeleteAnnotationDataResponse
     */
    public function deleteAnnotationData($datasetId, $annotationdataId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAnnotationDataWithOptions($datasetId, $annotationdataId, $headers, $runtime);
    }

    /**
     * Deletes a dataset. You can delete a dataset only if it contains no data structures.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAnnotationDataSetResponse
     *
     * @param string         $datasetId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteAnnotationDataSetResponse
     */
    public function deleteAnnotationDataSetWithOptions($datasetId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteAnnotationDataSet',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/annotationdataset/' . $datasetId . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteAnnotationDataSetResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a dataset. You can delete a dataset only if it contains no data structures.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @returns DeleteAnnotationDataSetResponse
     *
     * @param string $datasetId
     *
     * @return DeleteAnnotationDataSetResponse
     */
    public function deleteAnnotationDataSet($datasetId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAnnotationDataSetWithOptions($datasetId, $headers, $runtime);
    }

    /**
     * Deletes a tag. Only non-built-in tags can be deleted.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAnnotationLabelResponse
     *
     * @param string         $labelId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteAnnotationLabelResponse
     */
    public function deleteAnnotationLabelWithOptions($labelId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteAnnotationLabel',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/annotationlabel/' . $labelId . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteAnnotationLabelResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a tag. Only non-built-in tags can be deleted.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @returns DeleteAnnotationLabelResponse
     *
     * @param string $labelId
     *
     * @return DeleteAnnotationLabelResponse
     */
    public function deleteAnnotationLabel($labelId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAnnotationLabelWithOptions($labelId, $headers, $runtime);
    }

    /**
     * Deletes a specified API key resource.
     *
     * @remarks
     * ## Request description
     * - This operation deletes an API key with a specified name from a project.
     * - After deletion, the API key immediately becomes invalid and can no longer be used to write data.
     * - Make the operation idempotent: return `204 No Content` even if the API key does not exist.
     *
     * @param request - DeleteApiKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteApiKeyResponse
     *
     * @param string              $project
     * @param string              $apiKeyName
     * @param DeleteApiKeyRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return DeleteApiKeyResponse
     */
    public function deleteApiKeyWithOptions($project, $apiKeyName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteApiKey',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/apikeys/' . $apiKeyName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteApiKeyResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a specified API key resource.
     *
     * @remarks
     * ## Request description
     * - This operation deletes an API key with a specified name from a project.
     * - After deletion, the API key immediately becomes invalid and can no longer be used to write data.
     * - Make the operation idempotent: return `204 No Content` even if the API key does not exist.
     *
     * @param request - DeleteApiKeyRequest
     *
     * @returns DeleteApiKeyResponse
     *
     * @param string              $project
     * @param string              $apiKeyName
     * @param DeleteApiKeyRequest $request
     *
     * @return DeleteApiKeyResponse
     */
    public function deleteApiKey($project, $apiKeyName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteApiKeyWithOptions($project, $apiKeyName, $request, $headers, $runtime);
    }

    /**
     * Deletes an Azure Blob import task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteAzureBlobIngestionResponse
     *
     * @param string         $project
     * @param string         $azureBlobIngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteAzureBlobIngestionResponse
     */
    public function deleteAzureBlobIngestionWithOptions($project, $azureBlobIngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteAzureBlobIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/azureblobingestions/' . $azureBlobIngestionName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteAzureBlobIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes an Azure Blob import task.
     *
     * @returns DeleteAzureBlobIngestionResponse
     *
     * @param string $project
     * @param string $azureBlobIngestionName
     *
     * @return DeleteAzureBlobIngestionResponse
     */
    public function deleteAzureBlobIngestion($project, $azureBlobIngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteAzureBlobIngestionWithOptions($project, $azureBlobIngestionName, $headers, $runtime);
    }

    /**
     * Deletes the custom domain name associated with a project.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - This operation is part of the upgraded custom domain name feature and is being gradually brought online in grayscale across regions. Check the console for the actual availability.
     * - After the deletion succeeds, the system will purge the attach relationship between the custom domain name and the target project, along with the hosted HTTPS certificate. The global ownership undergoes automatic release, allowing other projects to re-authenticate and attach the domain name.
     * - The deletion operation will only purge the attach relationship and certificate configurations on the Simple Log Service side. It does not automatically delete the CNAME or TXT parse records that you added at your DNS parse provider. To clean up these records, manually delete them in the corresponding DNS console.
     * - To disable HTTPS certificate hosting for a custom domain name while retaining the domain name attach relationship, invoke the PutCname operation and change the Settings of `certificateConfiguration.deleteCertificate` to `true`. You do not need to invoke this operation.
     *
     * @param request - DeleteCnameRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCnameResponse
     *
     * @param string             $project
     * @param string             $domain
     * @param DeleteCnameRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return DeleteCnameResponse
     */
    public function deleteCnameWithOptions($project, $domain, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteCname',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/cname/' . $domain . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteCnameResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes the custom domain name associated with a project.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - This operation is part of the upgraded custom domain name feature and is being gradually brought online in grayscale across regions. Check the console for the actual availability.
     * - After the deletion succeeds, the system will purge the attach relationship between the custom domain name and the target project, along with the hosted HTTPS certificate. The global ownership undergoes automatic release, allowing other projects to re-authenticate and attach the domain name.
     * - The deletion operation will only purge the attach relationship and certificate configurations on the Simple Log Service side. It does not automatically delete the CNAME or TXT parse records that you added at your DNS parse provider. To clean up these records, manually delete them in the corresponding DNS console.
     * - To disable HTTPS certificate hosting for a custom domain name while retaining the domain name attach relationship, invoke the PutCname operation and change the Settings of `certificateConfiguration.deleteCertificate` to `true`. You do not need to invoke this operation.
     *
     * @param request - DeleteCnameRequest
     *
     * @returns DeleteCnameResponse
     *
     * @param string             $project
     * @param string             $domain
     * @param DeleteCnameRequest $request
     *
     * @return DeleteCnameResponse
     */
    public function deleteCname($project, $domain, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteCnameWithOptions($project, $domain, $request, $headers, $runtime);
    }

    /**
     * Deletes a collection rule for cloud service log collection.
     *
     * @remarks
     * This operation is available only at the following endpoints: China (Shanghai), Singapore, and cn-heyuan-acdr-1 (Heyuan Chinese Automotive Compliance Cloud).
     *
     * @param request - DeleteCollectionPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCollectionPolicyResponse
     *
     * @param string                        $policyName
     * @param DeleteCollectionPolicyRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteCollectionPolicyResponse
     */
    public function deleteCollectionPolicyWithOptions($policyName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dataCode) {
            @$query['dataCode'] = $request->dataCode;
        }

        if (null !== $request->productCode) {
            @$query['productCode'] = $request->productCode;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteCollectionPolicy',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/collectionpolicy/' . $policyName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteCollectionPolicyResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a collection rule for cloud service log collection.
     *
     * @remarks
     * This operation is available only at the following endpoints: China (Shanghai), Singapore, and cn-heyuan-acdr-1 (Heyuan Chinese Automotive Compliance Cloud).
     *
     * @param request - DeleteCollectionPolicyRequest
     *
     * @returns DeleteCollectionPolicyResponse
     *
     * @param string                        $policyName
     * @param DeleteCollectionPolicyRequest $request
     *
     * @return DeleteCollectionPolicyResponse
     */
    public function deleteCollectionPolicy($policyName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteCollectionPolicyWithOptions($policyName, $request, $headers, $runtime);
    }

    /**
     * Deletes a Logtail configuration.
     *
     * @remarks
     * ### [](#)Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - If a Logtail configuration is applied to a machine group, you cannot collect data from the machine group after you delete the Logtail configuration.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a RAM user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * - The name of the required Logtail configuration is obtained. For more information, see [ListConfig](https://help.aliyun.com/document_detail/29043.html).
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteConfigResponse
     *
     * @param string         $project
     * @param string         $configName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteConfigResponse
     */
    public function deleteConfigWithOptions($project, $configName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteConfig',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/configs/' . $configName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteConfigResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a Logtail configuration.
     *
     * @remarks
     * ### [](#)Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - If a Logtail configuration is applied to a machine group, you cannot collect data from the machine group after you delete the Logtail configuration.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a RAM user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * - The name of the required Logtail configuration is obtained. For more information, see [ListConfig](https://help.aliyun.com/document_detail/29043.html).
     *
     * @returns DeleteConfigResponse
     *
     * @param string $project
     * @param string $configName
     *
     * @return DeleteConfigResponse
     */
    public function deleteConfig($project, $configName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteConfigWithOptions($project, $configName, $headers, $runtime);
    }

    /**
     * Deletes a consume processor.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteConsumeProcessorResponse
     *
     * @param string         $project
     * @param string         $processorName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteConsumeProcessorResponse
     */
    public function deleteConsumeProcessorWithOptions($project, $processorName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteConsumeProcessor',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/consumeprocessors/' . $processorName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteConsumeProcessorResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a consume processor.
     *
     * @returns DeleteConsumeProcessorResponse
     *
     * @param string $project
     * @param string $processorName
     *
     * @return DeleteConsumeProcessorResponse
     */
    public function deleteConsumeProcessor($project, $processorName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteConsumeProcessorWithOptions($project, $processorName, $headers, $runtime);
    }

    /**
     * Deletes a consumer group.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - The name of the consumer group is obtained. For more information, see [ListConsumerGroup](https://help.aliyun.com/document_detail/74964.html).
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action                    | Resource                                                                                                          |
     * | :------------------------ | :---------------------------------------------------------------------------------------------------------------- |
     * | `log:DeleteConsumerGroup` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#logstoreName}/consumergroup/{#ConsumerGroup}` |
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteConsumerGroupResponse
     *
     * @param string         $project
     * @param string         $logstore
     * @param string         $consumerGroup
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteConsumerGroupResponse
     */
    public function deleteConsumerGroupWithOptions($project, $logstore, $consumerGroup, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteConsumerGroup',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/consumergroups/' . $consumerGroup . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteConsumerGroupResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a consumer group.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - The name of the consumer group is obtained. For more information, see [ListConsumerGroup](https://help.aliyun.com/document_detail/74964.html).
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action                    | Resource                                                                                                          |
     * | :------------------------ | :---------------------------------------------------------------------------------------------------------------- |
     * | `log:DeleteConsumerGroup` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#logstoreName}/consumergroup/{#ConsumerGroup}` |
     *
     * @returns DeleteConsumerGroupResponse
     *
     * @param string $project
     * @param string $logstore
     * @param string $consumerGroup
     *
     * @return DeleteConsumerGroupResponse
     */
    public function deleteConsumerGroup($project, $logstore, $consumerGroup)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteConsumerGroupWithOptions($project, $logstore, $consumerGroup, $headers, $runtime);
    }

    /**
     * Deletes a semantic model.
     *
     * @param request - DeleteContextModelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteContextModelResponse
     *
     * @param string                    $name
     * @param DeleteContextModelRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteContextModelResponse
     */
    public function deleteContextModelWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteContextModel',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/context-models/' . $name . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteContextModelResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a semantic model.
     *
     * @param request - DeleteContextModelRequest
     *
     * @returns DeleteContextModelResponse
     *
     * @param string                    $name
     * @param DeleteContextModelRequest $request
     *
     * @return DeleteContextModelResponse
     */
    public function deleteContextModel($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteContextModelWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Deletes a single element.
     *
     * @param request - DeleteContextModelElementRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteContextModelElementResponse
     *
     * @param string                           $name
     * @param string                           $domain
     * @param string                           $kind
     * @param string                           $elementName
     * @param DeleteContextModelElementRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return DeleteContextModelElementResponse
     */
    public function deleteContextModelElementWithOptions($name, $domain, $kind, $elementName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteContextModelElement',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/context-models/' . $name . '/elements/' . $domain . '/' . $kind . '/' . $elementName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteContextModelElementResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a single element.
     *
     * @param request - DeleteContextModelElementRequest
     *
     * @returns DeleteContextModelElementResponse
     *
     * @param string                           $name
     * @param string                           $domain
     * @param string                           $kind
     * @param string                           $elementName
     * @param DeleteContextModelElementRequest $request
     *
     * @return DeleteContextModelElementResponse
     */
    public function deleteContextModelElement($name, $domain, $kind, $elementName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteContextModelElementWithOptions($name, $domain, $kind, $elementName, $request, $headers, $runtime);
    }

    /**
     * Deletes a dashboard.
     *
     * @remarks
     * ### [](#)Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a RAM user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDashboardResponse
     *
     * @param string         $project
     * @param string         $dashboardName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteDashboardResponse
     */
    public function deleteDashboardWithOptions($project, $dashboardName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDashboard',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/dashboards/' . $dashboardName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteDashboardResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a dashboard.
     *
     * @remarks
     * ### [](#)Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a RAM user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @returns DeleteDashboardResponse
     *
     * @param string $project
     * @param string $dashboardName
     *
     * @return DeleteDashboardResponse
     */
    public function deleteDashboard($project, $dashboardName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDashboardWithOptions($project, $dashboardName, $headers, $runtime);
    }

    /**
     * Deletes a specified DataAgent. After the DataAgent is deleted, its name is released and can be reused to create a new DataAgent.
     *
     * @remarks
     * ## Deletion is irreversible
     * - After deletion, the configurations of the DataAgent, such as the display name, description, system prompt, assumed RAM role, and associated context model, cannot be recovered. If you need the same configurations later, call GetDataAgent to record the current configurations before deletion.
     * ## When the DataAgent does not exist
     * - If the name in the path does not exist under the current account, the request fails and returns a resource not found error.
     *
     * @param request - DeleteDataAgentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDataAgentResponse
     *
     * @param string                 $name
     * @param DeleteDataAgentRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteDataAgentResponse
     */
    public function deleteDataAgentWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDataAgent',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/dataagents/' . $name . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDataAgentResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a specified DataAgent. After the DataAgent is deleted, its name is released and can be reused to create a new DataAgent.
     *
     * @remarks
     * ## Deletion is irreversible
     * - After deletion, the configurations of the DataAgent, such as the display name, description, system prompt, assumed RAM role, and associated context model, cannot be recovered. If you need the same configurations later, call GetDataAgent to record the current configurations before deletion.
     * ## When the DataAgent does not exist
     * - If the name in the path does not exist under the current account, the request fails and returns a resource not found error.
     *
     * @param request - DeleteDataAgentRequest
     *
     * @returns DeleteDataAgentResponse
     *
     * @param string                 $name
     * @param DeleteDataAgentRequest $request
     *
     * @return DeleteDataAgentResponse
     */
    public function deleteDataAgent($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDataAgentWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Deletes a custom domain name that is bound to a project.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDomainResponse
     *
     * @param string         $project
     * @param string         $domainName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteDomainResponse
     */
    public function deleteDomainWithOptions($project, $domainName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDomain',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/domains/' . $domainName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteDomainResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a custom domain name that is bound to a project.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @returns DeleteDomainResponse
     *
     * @param string $project
     * @param string $domainName
     *
     * @return DeleteDomainResponse
     */
    public function deleteDomain($project, $domainName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDomainWithOptions($project, $domainName, $headers, $runtime);
    }

    /**
     * Deletes a download task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDownloadJobResponse
     *
     * @param string         $project
     * @param string         $downloadJobName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteDownloadJobResponse
     */
    public function deleteDownloadJobWithOptions($project, $downloadJobName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDownloadJob',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/downloadjobs/' . $downloadJobName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteDownloadJobResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a download task.
     *
     * @returns DeleteDownloadJobResponse
     *
     * @param string $project
     * @param string $downloadJobName
     *
     * @return DeleteDownloadJobResponse
     */
    public function deleteDownloadJob($project, $downloadJobName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDownloadJobWithOptions($project, $downloadJobName, $headers, $runtime);
    }

    /**
     * Deletes a data transformation job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteETLResponse
     *
     * @param string         $project
     * @param string         $etlName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteETLResponse
     */
    public function deleteETLWithOptions($project, $etlName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteETL',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/etls/' . $etlName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteETLResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a data transformation job.
     *
     * @returns DeleteETLResponse
     *
     * @param string $project
     * @param string $etlName
     *
     * @return DeleteETLResponse
     */
    public function deleteETL($project, $etlName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteETLWithOptions($project, $etlName, $headers, $runtime);
    }

    /**
     * Deletes an Elasticsearch or OpenSearch import task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteElasticsearchIngestionResponse
     *
     * @param string         $project
     * @param string         $esIngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteElasticsearchIngestionResponse
     */
    public function deleteElasticsearchIngestionWithOptions($project, $esIngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteElasticsearchIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/elasticsearchingestions/' . $esIngestionName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteElasticsearchIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes an Elasticsearch or OpenSearch import task.
     *
     * @returns DeleteElasticsearchIngestionResponse
     *
     * @param string $project
     * @param string $esIngestionName
     *
     * @return DeleteElasticsearchIngestionResponse
     */
    public function deleteElasticsearchIngestion($project, $esIngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteElasticsearchIngestionWithOptions($project, $esIngestionName, $headers, $runtime);
    }

    /**
     * Deletes an index of a Logstore.
     *
     * @remarks
     * ### Usage notes
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteIndexResponse
     *
     * @param string         $project
     * @param string         $logstore
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteIndexResponse
     */
    public function deleteIndexWithOptions($project, $logstore, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteIndex',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/index',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteIndexResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes an index of a Logstore.
     *
     * @remarks
     * ### Usage notes
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @returns DeleteIndexResponse
     *
     * @param string $project
     * @param string $logstore
     *
     * @return DeleteIndexResponse
     */
    public function deleteIndex($project, $logstore)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteIndexWithOptions($project, $logstore, $headers, $runtime);
    }

    /**
     * Deletes an ingest processor.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteIngestProcessorResponse
     *
     * @param string         $project
     * @param string         $processorName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteIngestProcessorResponse
     */
    public function deleteIngestProcessorWithOptions($project, $processorName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteIngestProcessor',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ingestprocessors/' . $processorName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteIngestProcessorResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes an ingest processor.
     *
     * @returns DeleteIngestProcessorResponse
     *
     * @param string $project
     * @param string $processorName
     *
     * @return DeleteIngestProcessorResponse
     */
    public function deleteIngestProcessor($project, $processorName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteIngestProcessorWithOptions($project, $processorName, $headers, $runtime);
    }

    /**
     * Deletes a Kafka import task.
     *
     * @param request - DeleteKafkaIngestionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteKafkaIngestionResponse
     *
     * @param string                      $project
     * @param string                      $kafkaIngestionName
     * @param DeleteKafkaIngestionRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteKafkaIngestionResponse
     */
    public function deleteKafkaIngestionWithOptions($project, $kafkaIngestionName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteKafkaIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/kafkaingestions/' . $kafkaIngestionName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'any',
        ]);

        return DeleteKafkaIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a Kafka import task.
     *
     * @param request - DeleteKafkaIngestionRequest
     *
     * @returns DeleteKafkaIngestionResponse
     *
     * @param string                      $project
     * @param string                      $kafkaIngestionName
     * @param DeleteKafkaIngestionRequest $request
     *
     * @return DeleteKafkaIngestionResponse
     */
    public function deleteKafkaIngestion($project, $kafkaIngestionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteKafkaIngestionWithOptions($project, $kafkaIngestionName, $request, $headers, $runtime);
    }

    /**
     * Deletes a specified Logstore, including all shard data and indexes.
     *
     * @remarks
     * The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteLogStoreResponse
     *
     * @param string         $project
     * @param string         $logstore
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteLogStoreResponse
     */
    public function deleteLogStoreWithOptions($project, $logstore, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteLogStore',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteLogStoreResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a specified Logstore, including all shard data and indexes.
     *
     * @remarks
     * The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     *
     * @returns DeleteLogStoreResponse
     *
     * @param string $project
     * @param string $logstore
     *
     * @return DeleteLogStoreResponse
     */
    public function deleteLogStore($project, $logstore)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteLogStoreWithOptions($project, $logstore, $headers, $runtime);
    }

    /**
     * Deletes the service log for a specified project.
     *
     * @remarks
     * The host must be specified as a combination of the project name and the Simple Log Service endpoint.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteLoggingResponse
     *
     * @param string         $project
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteLoggingResponse
     */
    public function deleteLoggingWithOptions($project, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteLogging',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logging',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteLoggingResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes the service log for a specified project.
     *
     * @remarks
     * The host must be specified as a combination of the project name and the Simple Log Service endpoint.
     *
     * @returns DeleteLoggingResponse
     *
     * @param string $project
     *
     * @return DeleteLoggingResponse
     */
    public function deleteLogging($project)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteLoggingWithOptions($project, $headers, $runtime);
    }

    /**
     * Deletes log data from a Logstore under a specified project.
     *
     * @remarks
     * The Host is composed of the project name and the Log Service endpoint. You need to specify the project in the Host.
     *
     * @param request - DeleteLogsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteLogsResponse
     *
     * @param string            $project
     * @param string            $logstore
     * @param DeleteLogsRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return DeleteLogsResponse
     */
    public function deleteLogsWithOptions($project, $logstore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->from) {
            @$body['from'] = $request->from;
        }

        if (null !== $request->query) {
            @$body['query'] = $request->query;
        }

        if (null !== $request->rowId) {
            @$body['rowId'] = $request->rowId;
        }

        if (null !== $request->to) {
            @$body['to'] = $request->to;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteLogs',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/deletelogs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteLogsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes log data from a Logstore under a specified project.
     *
     * @remarks
     * The Host is composed of the project name and the Log Service endpoint. You need to specify the project in the Host.
     *
     * @param request - DeleteLogsRequest
     *
     * @returns DeleteLogsResponse
     *
     * @param string            $project
     * @param string            $logstore
     * @param DeleteLogsRequest $request
     *
     * @return DeleteLogsResponse
     */
    public function deleteLogs($project, $logstore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteLogsWithOptions($project, $logstore, $request, $headers, $runtime);
    }

    /**
     * Deletes a Logtail pipeline configuration.
     *
     * @remarks
     * The UK (London) region is supported. Supported regions are constantly updated.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteLogtailPipelineConfigResponse
     *
     * @param string         $project
     * @param string         $configName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteLogtailPipelineConfigResponse
     */
    public function deleteLogtailPipelineConfigWithOptions($project, $configName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteLogtailPipelineConfig',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/pipelineconfigs/' . $configName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteLogtailPipelineConfigResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a Logtail pipeline configuration.
     *
     * @remarks
     * The UK (London) region is supported. Supported regions are constantly updated.
     *
     * @returns DeleteLogtailPipelineConfigResponse
     *
     * @param string $project
     * @param string $configName
     *
     * @return DeleteLogtailPipelineConfigResponse
     */
    public function deleteLogtailPipelineConfig($project, $configName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteLogtailPipelineConfigWithOptions($project, $configName, $headers, $runtime);
    }

    /**
     * Deletes a machine group. If a Logtail collection configuration is applied to the machine group, the corresponding Logtail configuration is disassociated after the machine group is deleted.
     *
     * @remarks
     * The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMachineGroupResponse
     *
     * @param string         $project
     * @param string         $machineGroup
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteMachineGroupResponse
     */
    public function deleteMachineGroupWithOptions($project, $machineGroup, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteMachineGroup',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/machinegroups/' . $machineGroup . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteMachineGroupResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a machine group. If a Logtail collection configuration is applied to the machine group, the corresponding Logtail configuration is disassociated after the machine group is deleted.
     *
     * @remarks
     * The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     *
     * @returns DeleteMachineGroupResponse
     *
     * @param string $project
     * @param string $machineGroup
     *
     * @return DeleteMachineGroupResponse
     */
    public function deleteMachineGroup($project, $machineGroup)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteMachineGroupWithOptions($project, $machineGroup, $headers, $runtime);
    }

    /**
     * Deletes a materialized view.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMaterializedViewResponse
     *
     * @param string         $project
     * @param string         $name
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteMaterializedViewResponse
     */
    public function deleteMaterializedViewWithOptions($project, $name, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteMaterializedView',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/materializedviews/' . $name . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteMaterializedViewResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a materialized view.
     *
     * @returns DeleteMaterializedViewResponse
     *
     * @param string $project
     * @param string $name
     *
     * @return DeleteMaterializedViewResponse
     */
    public function deleteMaterializedView($project, $name)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteMaterializedViewWithOptions($project, $name, $headers, $runtime);
    }

    /**
     * Deletes a MaxCompute data shipping job.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - You have created and obtained an AccessKey pair. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions on all API operations, which poses high risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have authorization to manage Operation logs and EPS resources of Simple Log Service. For more information, see [Create a Resource Access Management (RAM) user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name and region of the project to which the logs you want to query belong. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMaxComputeExportResponse
     *
     * @param string         $project
     * @param string         $mcExportName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteMaxComputeExportResponse
     */
    public function deleteMaxComputeExportWithOptions($project, $mcExportName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteMaxComputeExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/maxcomputeexports/' . $mcExportName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteMaxComputeExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a MaxCompute data shipping job.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - You have created and obtained an AccessKey pair. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions on all API operations, which poses high risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have authorization to manage Operation logs and EPS resources of Simple Log Service. For more information, see [Create a Resource Access Management (RAM) user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name and region of the project to which the logs you want to query belong. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     *
     * @returns DeleteMaxComputeExportResponse
     *
     * @param string $project
     * @param string $mcExportName
     *
     * @return DeleteMaxComputeExportResponse
     */
    public function deleteMaxComputeExport($project, $mcExportName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteMaxComputeExportWithOptions($project, $mcExportName, $headers, $runtime);
    }

    /**
     * Deletes an existing Metricstore. When you delete a Metricstore, the metric data stored in the Metricstore and associated resources such as associated collection settings and transformation settings are also deleted.
     *
     * @remarks
     * Metricstores are used to store metric data. For more information, see [Metric data](https://help.aliyun.com/document_detail/174965.html).
     * - You must specify an existing Metricstore.
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query metric data is obtained. The information includes the name of the project to which the metric data belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * - You can create up to 200 Logstores or Metricstores in a project.
     * - Metric data is automatically deleted when the retention period of the metric data ends.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMetricStoreResponse
     *
     * @param string         $project
     * @param string         $name
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteMetricStoreResponse
     */
    public function deleteMetricStoreWithOptions($project, $name, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteMetricStore',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/metricstores/' . $name . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'none',
            'bodyType' => 'none',
        ]);

        return DeleteMetricStoreResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes an existing Metricstore. When you delete a Metricstore, the metric data stored in the Metricstore and associated resources such as associated collection settings and transformation settings are also deleted.
     *
     * @remarks
     * Metricstores are used to store metric data. For more information, see [Metric data](https://help.aliyun.com/document_detail/174965.html).
     * - You must specify an existing Metricstore.
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query metric data is obtained. The information includes the name of the project to which the metric data belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * - You can create up to 200 Logstores or Metricstores in a project.
     * - Metric data is automatically deleted when the retention period of the metric data ends.
     *
     * @returns DeleteMetricStoreResponse
     *
     * @param string $project
     * @param string $name
     *
     * @return DeleteMetricStoreResponse
     */
    public function deleteMetricStore($project, $name)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteMetricStoreWithOptions($project, $name, $headers, $runtime);
    }

    /**
     * Deletes a specified OSS data shipping job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteOSSExportResponse
     *
     * @param string         $project
     * @param string         $ossExportName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteOSSExportResponse
     */
    public function deleteOSSExportWithOptions($project, $ossExportName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteOSSExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ossexports/' . $ossExportName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteOSSExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a specified OSS data shipping job.
     *
     * @returns DeleteOSSExportResponse
     *
     * @param string $project
     * @param string $ossExportName
     *
     * @return DeleteOSSExportResponse
     */
    public function deleteOSSExport($project, $ossExportName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteOSSExportWithOptions($project, $ossExportName, $headers, $runtime);
    }

    /**
     * Deletes a specified OSS-HDFS data shipping job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteOSSHDFSExportResponse
     *
     * @param string         $project
     * @param string         $ossExportName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteOSSHDFSExportResponse
     */
    public function deleteOSSHDFSExportWithOptions($project, $ossExportName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteOSSHDFSExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/osshdfsexports/' . $ossExportName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteOSSHDFSExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a specified OSS-HDFS data shipping job.
     *
     * @returns DeleteOSSHDFSExportResponse
     *
     * @param string $project
     * @param string $ossExportName
     *
     * @return DeleteOSSHDFSExportResponse
     */
    public function deleteOSSHDFSExport($project, $ossExportName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteOSSHDFSExportWithOptions($project, $ossExportName, $headers, $runtime);
    }

    /**
     * Deletes an OSS import job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteOSSIngestionResponse
     *
     * @param string         $project
     * @param string         $ossIngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteOSSIngestionResponse
     */
    public function deleteOSSIngestionWithOptions($project, $ossIngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteOSSIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ossingestions/' . $ossIngestionName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteOSSIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes an OSS import job.
     *
     * @returns DeleteOSSIngestionResponse
     *
     * @param string $project
     * @param string $ossIngestionName
     *
     * @return DeleteOSSIngestionResponse
     */
    public function deleteOSSIngestion($project, $ossIngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteOSSIngestionWithOptions($project, $ossIngestionName, $headers, $runtime);
    }

    /**
     * Deletes a specified project.
     *
     * @remarks
     * ### Operation description
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project name in the host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     * - After a project is deleted, all log data and configuration information managed by the project are released and cannot be recovered. Proceed with caution before deleting a project to avoid data loss.
     *
     * @param request - DeleteProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteProjectResponse
     *
     * @param string               $project
     * @param DeleteProjectRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteProjectResponse
     */
    public function deleteProjectWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->forceDelete) {
            @$query['forceDelete'] = $request->forceDelete;
        }

        if (null !== $request->moveToRecycleBin) {
            @$query['moveToRecycleBin'] = $request->moveToRecycleBin;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteProject',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteProjectResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a specified project.
     *
     * @remarks
     * ### Operation description
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project name in the host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     * - After a project is deleted, all log data and configuration information managed by the project are released and cannot be recovered. Proceed with caution before deleting a project to avoid data loss.
     *
     * @param request - DeleteProjectRequest
     *
     * @returns DeleteProjectResponse
     *
     * @param string               $project
     * @param DeleteProjectRequest $request
     *
     * @return DeleteProjectResponse
     */
    public function deleteProject($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteProjectWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Deletes the authorization policy of a project.
     *
     * @remarks
     * ### Operation description
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host. For more information about the format, see [API request Host description](https://help.aliyun.com/document_detail/3181037.html).
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have access permissions for the Simple Log Service EPS resource and Operation logs. For more information, see [Create a Resource Access Management (RAM) user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name and region of the project to which the logs you want to query belong are identified. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteProjectPolicyResponse
     *
     * @param string         $project
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteProjectPolicyResponse
     */
    public function deleteProjectPolicyWithOptions($project, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteProjectPolicy',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/policy',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteProjectPolicyResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes the authorization policy of a project.
     *
     * @remarks
     * ### Operation description
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host. For more information about the format, see [API request Host description](https://help.aliyun.com/document_detail/3181037.html).
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have access permissions for the Simple Log Service EPS resource and Operation logs. For more information, see [Create a Resource Access Management (RAM) user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name and region of the project to which the logs you want to query belong are identified. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     *
     * @returns DeleteProjectPolicyResponse
     *
     * @param string $project
     *
     * @return DeleteProjectPolicyResponse
     */
    public function deleteProjectPolicy($project)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteProjectPolicyWithOptions($project, $headers, $runtime);
    }

    /**
     * Deletes resource records in batches.
     *
     * @param request - DeleteResourceRecordRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteResourceRecordResponse
     *
     * @param string                      $resourceName
     * @param DeleteResourceRecordRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteResourceRecordResponse
     */
    public function deleteResourceRecordWithOptions($resourceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ids) {
            @$query['ids'] = $request->ids;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteResourceRecord',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/resources/' . $resourceName . '/records',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteResourceRecordResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes resource records in batches.
     *
     * @param request - DeleteResourceRecordRequest
     *
     * @returns DeleteResourceRecordResponse
     *
     * @param string                      $resourceName
     * @param DeleteResourceRecordRequest $request
     *
     * @return DeleteResourceRecordResponse
     */
    public function deleteResourceRecord($resourceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteResourceRecordWithOptions($resourceName, $request, $headers, $runtime);
    }

    /**
     * Deletes an S3 import task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteS3IngestionResponse
     *
     * @param string         $project
     * @param string         $s3IngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteS3IngestionResponse
     */
    public function deleteS3IngestionWithOptions($project, $s3IngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteS3Ingestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/s3ingestions/' . $s3IngestionName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteS3IngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes an S3 import task.
     *
     * @returns DeleteS3IngestionResponse
     *
     * @param string $project
     * @param string $s3IngestionName
     *
     * @return DeleteS3IngestionResponse
     */
    public function deleteS3Ingestion($project, $s3IngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteS3IngestionWithOptions($project, $s3IngestionName, $headers, $runtime);
    }

    /**
     * Deletes a saved search.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - After you delete a saved search, it cannot be restored. Proceed with caution.
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action                  | Resource                                                                                 |
     * | :---------------------- | :--------------------------------------------------------------------------------------- |
     * | `log:DeleteSavedSearch` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/savedsearch/{#SavedSearchName}` |
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSavedSearchResponse
     *
     * @param string         $project
     * @param string         $savedsearchName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteSavedSearchResponse
     */
    public function deleteSavedSearchWithOptions($project, $savedsearchName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteSavedSearch',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/savedsearches/' . $savedsearchName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteSavedSearchResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a saved search.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - After you delete a saved search, it cannot be restored. Proceed with caution.
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action                  | Resource                                                                                 |
     * | :---------------------- | :--------------------------------------------------------------------------------------- |
     * | `log:DeleteSavedSearch` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/savedsearch/{#SavedSearchName}` |
     *
     * @returns DeleteSavedSearchResponse
     *
     * @param string $project
     * @param string $savedsearchName
     *
     * @return DeleteSavedSearchResponse
     */
    public function deleteSavedSearch($project, $savedsearchName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteSavedSearchWithOptions($project, $savedsearchName, $headers, $runtime);
    }

    /**
     * Deletes a specified scheduled query.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteScheduledSQLResponse
     *
     * @param string         $project
     * @param string         $scheduledSQLName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteScheduledSQLResponse
     */
    public function deleteScheduledSQLWithOptions($project, $scheduledSQLName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteScheduledSQL',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/scheduledsqls/' . $scheduledSQLName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteScheduledSQLResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a specified scheduled query.
     *
     * @returns DeleteScheduledSQLResponse
     *
     * @param string $project
     * @param string $scheduledSQLName
     *
     * @return DeleteScheduledSQLResponse
     */
    public function deleteScheduledSQL($project, $scheduledSQLName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteScheduledSQLWithOptions($project, $scheduledSQLName, $headers, $runtime);
    }

    /**
     * Deletes a Source UModel.
     *
     * @param request - DeleteSourceModelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSourceModelResponse
     *
     * @param string                   $project
     * @param DeleteSourceModelRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteSourceModelResponse
     */
    public function deleteSourceModelWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteSourceModel',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/source-models',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteSourceModelResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a Source UModel.
     *
     * @param request - DeleteSourceModelRequest
     *
     * @returns DeleteSourceModelResponse
     *
     * @param string                   $project
     * @param DeleteSourceModelRequest $request
     *
     * @return DeleteSourceModelResponse
     */
    public function deleteSourceModel($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteSourceModelWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Deletes a single Source UModel element.
     *
     * @param request - DeleteSourceModelElementRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteSourceModelElementResponse
     *
     * @param string                          $project
     * @param string                          $domain
     * @param string                          $kind
     * @param string                          $name
     * @param DeleteSourceModelElementRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteSourceModelElementResponse
     */
    public function deleteSourceModelElementWithOptions($project, $domain, $kind, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteSourceModelElement',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/source-models/elements/' . $domain . '/' . $kind . '/' . $name . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteSourceModelElementResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a single Source UModel element.
     *
     * @param request - DeleteSourceModelElementRequest
     *
     * @returns DeleteSourceModelElementResponse
     *
     * @param string                          $project
     * @param string                          $domain
     * @param string                          $kind
     * @param string                          $name
     * @param DeleteSourceModelElementRequest $request
     *
     * @return DeleteSourceModelElementResponse
     */
    public function deleteSourceModelElement($project, $domain, $kind, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteSourceModelElementWithOptions($project, $domain, $kind, $name, $request, $headers, $runtime);
    }

    /**
     * Deletes a specified storeview by name.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteStoreViewResponse
     *
     * @param string         $project
     * @param string         $name
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DeleteStoreViewResponse
     */
    public function deleteStoreViewWithOptions($project, $name, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteStoreView',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/storeviews/' . $name . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DeleteStoreViewResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a specified storeview by name.
     *
     * @returns DeleteStoreViewResponse
     *
     * @param string $project
     * @param string $name
     *
     * @return DeleteStoreViewResponse
     */
    public function deleteStoreView($project, $name)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteStoreViewWithOptions($project, $name, $headers, $runtime);
    }

    /**
     * Deletes a session under the specified DataAgent.
     *
     * @remarks
     * After a session is deleted, it can no longer be queried by using GetThread or GetThreadData, and it cannot be recovered. Proceed with caution. Repeatedly calling this operation on the same session does not result in an error.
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
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/dataagents/' . $name . '/threads/' . $threadId . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteThreadResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Deletes a session under the specified DataAgent.
     *
     * @remarks
     * After a session is deleted, it can no longer be queried by using GetThread or GetThreadData, and it cannot be recovered. Proceed with caution. Repeatedly calling this operation on the same session does not result in an error.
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
     * Queries the available regions.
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
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/regions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DescribeRegionsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the available regions.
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
     * Disables an alert rule.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableAlertResponse
     *
     * @param string         $project
     * @param string         $alertName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DisableAlertResponse
     */
    public function disableAlertWithOptions($project, $alertName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DisableAlert',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alerts/' . $alertName . '?action=disable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DisableAlertResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Disables an alert rule.
     *
     * @returns DisableAlertResponse
     *
     * @param string $project
     * @param string $alertName
     *
     * @return DisableAlertResponse
     */
    public function disableAlert($project, $alertName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->disableAlertWithOptions($project, $alertName, $headers, $runtime);
    }

    /**
     * Disables a specified API key to prevent it from being used to write data.
     *
     * @param request - DisableApiKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableApiKeyResponse
     *
     * @param string               $project
     * @param string               $apiKeyName
     * @param DisableApiKeyRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DisableApiKeyResponse
     */
    public function disableApiKeyWithOptions($project, $apiKeyName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DisableApiKey',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/apikeys/' . $apiKeyName . '/disable',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DisableApiKeyResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Disables a specified API key to prevent it from being used to write data.
     *
     * @param request - DisableApiKeyRequest
     *
     * @returns DisableApiKeyResponse
     *
     * @param string               $project
     * @param string               $apiKeyName
     * @param DisableApiKeyRequest $request
     *
     * @return DisableApiKeyResponse
     */
    public function disableApiKey($project, $apiKeyName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->disableApiKeyWithOptions($project, $apiKeyName, $request, $headers, $runtime);
    }

    /**
     * Disables a specified scheduled query.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DisableScheduledSQLResponse
     *
     * @param string         $project
     * @param string         $scheduledSQLName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return DisableScheduledSQLResponse
     */
    public function disableScheduledSQLWithOptions($project, $scheduledSQLName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DisableScheduledSQL',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/scheduledsqls/' . $scheduledSQLName . '?action=disable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return DisableScheduledSQLResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Disables a specified scheduled query.
     *
     * @returns DisableScheduledSQLResponse
     *
     * @param string $project
     * @param string $scheduledSQLName
     *
     * @return DisableScheduledSQLResponse
     */
    public function disableScheduledSQL($project, $scheduledSQLName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->disableScheduledSQLWithOptions($project, $scheduledSQLName, $headers, $runtime);
    }

    /**
     * Enables an alert rule.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableAlertResponse
     *
     * @param string         $project
     * @param string         $alertName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return EnableAlertResponse
     */
    public function enableAlertWithOptions($project, $alertName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'EnableAlert',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alerts/' . $alertName . '?action=enable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return EnableAlertResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Enables an alert rule.
     *
     * @returns EnableAlertResponse
     *
     * @param string $project
     * @param string $alertName
     *
     * @return EnableAlertResponse
     */
    public function enableAlert($project, $alertName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->enableAlertWithOptions($project, $alertName, $headers, $runtime);
    }

    /**
     * Enables a specified API key so that it can continue to be used to write data.
     *
     * @remarks
     * ## Request description
     * - This operation restores a specified API key from the disabled state to the enabled state.
     * - After the API key is enabled, it can continue to be used to write data.
     *
     * @param request - EnableApiKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableApiKeyResponse
     *
     * @param string              $project
     * @param string              $apiKeyName
     * @param EnableApiKeyRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return EnableApiKeyResponse
     */
    public function enableApiKeyWithOptions($project, $apiKeyName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'EnableApiKey',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/apikeys/' . $apiKeyName . '/enable',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return EnableApiKeyResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Enables a specified API key so that it can continue to be used to write data.
     *
     * @remarks
     * ## Request description
     * - This operation restores a specified API key from the disabled state to the enabled state.
     * - After the API key is enabled, it can continue to be used to write data.
     *
     * @param request - EnableApiKeyRequest
     *
     * @returns EnableApiKeyResponse
     *
     * @param string              $project
     * @param string              $apiKeyName
     * @param EnableApiKeyRequest $request
     *
     * @return EnableApiKeyResponse
     */
    public function enableApiKey($project, $apiKeyName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->enableApiKeyWithOptions($project, $apiKeyName, $request, $headers, $runtime);
    }

    /**
     * Starts the specified scheduled query.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns EnableScheduledSQLResponse
     *
     * @param string         $project
     * @param string         $scheduledSQLName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return EnableScheduledSQLResponse
     */
    public function enableScheduledSQLWithOptions($project, $scheduledSQLName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'EnableScheduledSQL',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/scheduledsqls/' . $scheduledSQLName . '?action=enable',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return EnableScheduledSQLResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Starts the specified scheduled query.
     *
     * @returns EnableScheduledSQLResponse
     *
     * @param string $project
     * @param string $scheduledSQLName
     *
     * @return EnableScheduledSQLResponse
     */
    public function enableScheduledSQL($project, $scheduledSQLName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->enableScheduledSQLWithOptions($project, $scheduledSQLName, $headers, $runtime);
    }

    /**
     * Retrieves process-level configurations.
     *
     * @param tmpReq - GetAgentInstanceConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAgentInstanceConfigResponse
     *
     * @param string                        $configType
     * @param GetAgentInstanceConfigRequest $tmpReq
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return GetAgentInstanceConfigResponse
     */
    public function getAgentInstanceConfigWithOptions($configType, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GetAgentInstanceConfigShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->attributes) {
            $request->attributesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->attributes, 'attributes', 'json');
        }

        $query = [];
        if (null !== $request->attributesShrink) {
            @$query['attributes'] = $request->attributesShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAgentInstanceConfig',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/agentinstanceconfigs/' . $configType . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAgentInstanceConfigResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves process-level configurations.
     *
     * @param request - GetAgentInstanceConfigRequest
     *
     * @returns GetAgentInstanceConfigResponse
     *
     * @param string                        $configType
     * @param GetAgentInstanceConfigRequest $request
     *
     * @return GetAgentInstanceConfigResponse
     */
    public function getAgentInstanceConfig($configType, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAgentInstanceConfigWithOptions($configType, $request, $headers, $runtime);
    }

    /**
     * Retrieves a specified alert rule.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAlertResponse
     *
     * @param string         $project
     * @param string         $alertName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetAlertResponse
     */
    public function getAlertWithOptions($project, $alertName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetAlert',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alerts/' . $alertName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAlertResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves a specified alert rule.
     *
     * @returns GetAlertResponse
     *
     * @param string $project
     * @param string $alertName
     *
     * @return GetAlertResponse
     */
    public function getAlert($project, $alertName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAlertWithOptions($project, $alertName, $headers, $runtime);
    }

    /**
     * Retrieves the data structure in the centralized data storage by using the unique identity of the data.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAnnotationDataResponse
     *
     * @param string         $datasetId
     * @param string         $annotationdataId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetAnnotationDataResponse
     */
    public function getAnnotationDataWithOptions($datasetId, $annotationdataId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetAnnotationData',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/annotationdataset/' . $datasetId . '/annotationdata/' . $annotationdataId . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAnnotationDataResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the data structure in the centralized data storage by using the unique identity of the data.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @returns GetAnnotationDataResponse
     *
     * @param string $datasetId
     * @param string $annotationdataId
     *
     * @return GetAnnotationDataResponse
     */
    public function getAnnotationData($datasetId, $annotationdataId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAnnotationDataWithOptions($datasetId, $annotationdataId, $headers, $runtime);
    }

    /**
     * Retrieves dataset information.
     *
     * @remarks
     * The endpoint for this API operation can only be China (Shanghai) or Singapore.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAnnotationDataSetResponse
     *
     * @param string         $datasetId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetAnnotationDataSetResponse
     */
    public function getAnnotationDataSetWithOptions($datasetId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetAnnotationDataSet',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/annotationdataset/' . $datasetId . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAnnotationDataSetResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves dataset information.
     *
     * @remarks
     * The endpoint for this API operation can only be China (Shanghai) or Singapore.
     *
     * @returns GetAnnotationDataSetResponse
     *
     * @param string $datasetId
     *
     * @return GetAnnotationDataSetResponse
     */
    public function getAnnotationDataSet($datasetId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAnnotationDataSetWithOptions($datasetId, $headers, $runtime);
    }

    /**
     * Retrieves a label table by label ID.
     *
     * @remarks
     * The endpoint for this API operation must be China East 2 (Shanghai) or Singapore.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAnnotationLabelResponse
     *
     * @param string         $labelId
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetAnnotationLabelResponse
     */
    public function getAnnotationLabelWithOptions($labelId, $headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetAnnotationLabel',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/annotationlabel/' . $labelId . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAnnotationLabelResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves a label table by label ID.
     *
     * @remarks
     * The endpoint for this API operation must be China East 2 (Shanghai) or Singapore.
     *
     * @returns GetAnnotationLabelResponse
     *
     * @param string $labelId
     *
     * @return GetAnnotationLabelResponse
     */
    public function getAnnotationLabel($labelId)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAnnotationLabelWithOptions($labelId, $headers, $runtime);
    }

    /**
     * Retrieves the details of a specified API key by its name.
     *
     * @remarks
     * ## Request description
     * - This API retrieves the details of a specified API key by using `apiKeyName`.
     * - The returned information includes the name, key, status, description, list of allowed logstores, creation time, and update time of the API key.
     * - `log:GetApiKey` is considered a sensitive permission. Exercise caution when calling this API.
     *
     * @param request - GetApiKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetApiKeyResponse
     *
     * @param string           $project
     * @param string           $apiKeyName
     * @param GetApiKeyRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetApiKeyResponse
     */
    public function getApiKeyWithOptions($project, $apiKeyName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetApiKey',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/apikeys/' . $apiKeyName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetApiKeyResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a specified API key by its name.
     *
     * @remarks
     * ## Request description
     * - This API retrieves the details of a specified API key by using `apiKeyName`.
     * - The returned information includes the name, key, status, description, list of allowed logstores, creation time, and update time of the API key.
     * - `log:GetApiKey` is considered a sensitive permission. Exercise caution when calling this API.
     *
     * @param request - GetApiKeyRequest
     *
     * @returns GetApiKeyResponse
     *
     * @param string           $project
     * @param string           $apiKeyName
     * @param GetApiKeyRequest $request
     *
     * @return GetApiKeyResponse
     */
    public function getApiKey($project, $apiKeyName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getApiKeyWithOptions($project, $apiKeyName, $request, $headers, $runtime);
    }

    /**
     * Queries the Logtail configurations that are applied to a machine group.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppliedConfigsResponse
     *
     * @param string         $project
     * @param string         $machineGroup
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetAppliedConfigsResponse
     */
    public function getAppliedConfigsWithOptions($project, $machineGroup, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetAppliedConfigs',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/machinegroups/' . $machineGroup . '/configs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAppliedConfigsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the Logtail configurations that are applied to a machine group.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @returns GetAppliedConfigsResponse
     *
     * @param string $project
     * @param string $machineGroup
     *
     * @return GetAppliedConfigsResponse
     */
    public function getAppliedConfigs($project, $machineGroup)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAppliedConfigsWithOptions($project, $machineGroup, $headers, $runtime);
    }

    /**
     * Queries the machine groups to which a Logtail configuration is bound.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAppliedMachineGroupsResponse
     *
     * @param string         $project
     * @param string         $configName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetAppliedMachineGroupsResponse
     */
    public function getAppliedMachineGroupsWithOptions($project, $configName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetAppliedMachineGroups',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/configs/' . $configName . '/machinegroups',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAppliedMachineGroupsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the machine groups to which a Logtail configuration is bound.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @returns GetAppliedMachineGroupsResponse
     *
     * @param string $project
     * @param string $configName
     *
     * @return GetAppliedMachineGroupsResponse
     */
    public function getAppliedMachineGroups($project, $configName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAppliedMachineGroupsWithOptions($project, $configName, $headers, $runtime);
    }

    /**
     * Retrieves the status and results of an asynchronous SQL query.
     *
     * @remarks
     * After you submit an SQL request using the SubmitAsyncSql operation, you can use this operation to poll the execution status of the request. You can set the polling interval to 1 second or longer. When the query is complete, use the GetAsyncSql operation to retrieve the results in pages.
     *
     * @param request - GetAsyncSqlRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAsyncSqlResponse
     *
     * @param string             $project
     * @param string             $queryId
     * @param GetAsyncSqlRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return GetAsyncSqlResponse
     */
    public function getAsyncSqlWithOptions($project, $queryId, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->line) {
            @$query['line'] = $request->line;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetAsyncSql',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/asyncsql/' . $queryId . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'none',
            'bodyType' => 'json',
        ]);

        return GetAsyncSqlResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the status and results of an asynchronous SQL query.
     *
     * @remarks
     * After you submit an SQL request using the SubmitAsyncSql operation, you can use this operation to poll the execution status of the request. You can set the polling interval to 1 second or longer. When the query is complete, use the GetAsyncSql operation to retrieve the results in pages.
     *
     * @param request - GetAsyncSqlRequest
     *
     * @returns GetAsyncSqlResponse
     *
     * @param string             $project
     * @param string             $queryId
     * @param GetAsyncSqlRequest $request
     *
     * @return GetAsyncSqlResponse
     */
    public function getAsyncSql($project, $queryId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAsyncSqlWithOptions($project, $queryId, $request, $headers, $runtime);
    }

    /**
     * Retrieves an Azure Blob import task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetAzureBlobIngestionResponse
     *
     * @param string         $project
     * @param string         $azureBlobIngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetAzureBlobIngestionResponse
     */
    public function getAzureBlobIngestionWithOptions($project, $azureBlobIngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetAzureBlobIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/azureblobingestions/' . $azureBlobIngestionName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetAzureBlobIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves an Azure Blob import task.
     *
     * @returns GetAzureBlobIngestionResponse
     *
     * @param string $project
     * @param string $azureBlobIngestionName
     *
     * @return GetAzureBlobIngestionResponse
     */
    public function getAzureBlobIngestion($project, $azureBlobIngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getAzureBlobIngestionWithOptions($project, $azureBlobIngestionName, $headers, $runtime);
    }

    /**
     * Queries the checkpoints of a shard from which data is consumed by a consumer group.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @param request - GetCheckPointRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCheckPointResponse
     *
     * @param string               $project
     * @param string               $logstore
     * @param string               $consumerGroup
     * @param GetCheckPointRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetCheckPointResponse
     */
    public function getCheckPointWithOptions($project, $logstore, $consumerGroup, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->shard) {
            @$query['shard'] = $request->shard;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCheckPoint',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/consumergroups/' . $consumerGroup . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'array',
        ]);

        return GetCheckPointResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the checkpoints of a shard from which data is consumed by a consumer group.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @param request - GetCheckPointRequest
     *
     * @returns GetCheckPointResponse
     *
     * @param string               $project
     * @param string               $logstore
     * @param string               $consumerGroup
     * @param GetCheckPointRequest $request
     *
     * @return GetCheckPointResponse
     */
    public function getCheckPoint($project, $logstore, $consumerGroup, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCheckPointWithOptions($project, $logstore, $consumerGroup, $request, $headers, $runtime);
    }

    /**
     * Queries the ownership verification token for a custom domain name in a project.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - This operation is part of the upgraded custom domain name feature and is being gradually rolled out across regions. Refer to the console for actual availability.
     * - This operation only queries authentication tokens that were generated by calling CreateCnameToken and are still valid. It does not automatically create new tokens.
     * - If no token has been created for the domain name, the token has exceeded the 72-hour validity period, or the token was consumed after being successfully bound, calling this operation returns a `404 CnameTokenNotFound` error.
     *
     * @param request - GetCnameTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCnameTokenResponse
     *
     * @param string               $project
     * @param GetCnameTokenRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetCnameTokenResponse
     */
    public function getCnameTokenWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->cname) {
            @$query['cname'] = $request->cname;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCnameToken',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/cname-tokens',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCnameTokenResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the ownership verification token for a custom domain name in a project.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - This operation is part of the upgraded custom domain name feature and is being gradually rolled out across regions. Refer to the console for actual availability.
     * - This operation only queries authentication tokens that were generated by calling CreateCnameToken and are still valid. It does not automatically create new tokens.
     * - If no token has been created for the domain name, the token has exceeded the 72-hour validity period, or the token was consumed after being successfully bound, calling this operation returns a `404 CnameTokenNotFound` error.
     *
     * @param request - GetCnameTokenRequest
     *
     * @returns GetCnameTokenResponse
     *
     * @param string               $project
     * @param GetCnameTokenRequest $request
     *
     * @return GetCnameTokenResponse
     */
    public function getCnameToken($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCnameTokenWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Retrieves the specified collection policy.
     *
     * @remarks
     * This operation is available only at the following endpoints: China (Shanghai), Singapore, and cn-heyuan-acdr-1 (Heyuan Chinese Automotive Compliance Cloud).
     *
     * @param request - GetCollectionPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCollectionPolicyResponse
     *
     * @param string                     $policyName
     * @param GetCollectionPolicyRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetCollectionPolicyResponse
     */
    public function getCollectionPolicyWithOptions($policyName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->dataCode) {
            @$query['dataCode'] = $request->dataCode;
        }

        if (null !== $request->productCode) {
            @$query['productCode'] = $request->productCode;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCollectionPolicy',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/collectionpolicy/' . $policyName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCollectionPolicyResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the specified collection policy.
     *
     * @remarks
     * This operation is available only at the following endpoints: China (Shanghai), Singapore, and cn-heyuan-acdr-1 (Heyuan Chinese Automotive Compliance Cloud).
     *
     * @param request - GetCollectionPolicyRequest
     *
     * @returns GetCollectionPolicyResponse
     *
     * @param string                     $policyName
     * @param GetCollectionPolicyRequest $request
     *
     * @return GetCollectionPolicyResponse
     */
    public function getCollectionPolicy($policyName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCollectionPolicyWithOptions($policyName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a Logtail configuration.
     *
     * @remarks
     * ### Operation description
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - You have created and obtained an AccessKey pair. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions for all API operations, which poses high risks. Create and use a RAM user to invoke API operations or perform routine O&M. The RAM user must have permissions to perform operations on Simple Log Service resources. For more information, see [Create a RAM user and grant permissions](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name and region of the project to which the logs you want to query belong. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     * - You have obtained the name of the Logtail configuration. For more information, see [ListConfig](https://help.aliyun.com/document_detail/29043.html).
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetConfigResponse
     *
     * @param string         $project
     * @param string         $configName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetConfigResponse
     */
    public function getConfigWithOptions($project, $configName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetConfig',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/configs/' . $configName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetConfigResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a Logtail configuration.
     *
     * @remarks
     * ### Operation description
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - You have created and obtained an AccessKey pair. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions for all API operations, which poses high risks. Create and use a RAM user to invoke API operations or perform routine O&M. The RAM user must have permissions to perform operations on Simple Log Service resources. For more information, see [Create a RAM user and grant permissions](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name and region of the project to which the logs you want to query belong. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     * - You have obtained the name of the Logtail configuration. For more information, see [ListConfig](https://help.aliyun.com/document_detail/29043.html).
     *
     * @returns GetConfigResponse
     *
     * @param string $project
     * @param string $configName
     *
     * @return GetConfigResponse
     */
    public function getConfig($project, $configName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getConfigWithOptions($project, $configName, $headers, $runtime);
    }

    /**
     * Retrieves the details of a consume processor.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetConsumeProcessorResponse
     *
     * @param string         $project
     * @param string         $processorName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetConsumeProcessorResponse
     */
    public function getConsumeProcessorWithOptions($project, $processorName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetConsumeProcessor',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/consumeprocessors/' . $processorName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetConsumeProcessorResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a consume processor.
     *
     * @returns GetConsumeProcessorResponse
     *
     * @param string $project
     * @param string $processorName
     *
     * @return GetConsumeProcessorResponse
     */
    public function getConsumeProcessor($project, $processorName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getConsumeProcessorWithOptions($project, $processorName, $headers, $runtime);
    }

    /**
     * Queries the contextual logs of a specified log.
     *
     * @remarks
     * ### Usage notes
     * - You can specify a log as the start log. The time range of a contextual query is one day before and one day after the generation time of the start log.
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - Indexes are configured before you query logs. For more information, see [Create indexes](https://help.aliyun.com/document_detail/90732.html).
     * - The values of the pack_id and pack_meta fields are obtained before you query logs. The fields are internal fields, and you can obtain the values by using the debugging feature of your browser in the Simple Log Service console.
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action                       | Resource                                                                           |
     * | :--------------------------- | :--------------------------------------------------------------------------------- |
     * | `log:GetLogStoreContextLogs` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}` |
     *
     * @param request - GetContextLogsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetContextLogsResponse
     *
     * @param string                $project
     * @param string                $logstore
     * @param GetContextLogsRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetContextLogsResponse
     */
    public function getContextLogsWithOptions($project, $logstore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->backLines) {
            @$query['back_lines'] = $request->backLines;
        }

        if (null !== $request->forwardLines) {
            @$query['forward_lines'] = $request->forwardLines;
        }

        if (null !== $request->packId) {
            @$query['pack_id'] = $request->packId;
        }

        if (null !== $request->packMeta) {
            @$query['pack_meta'] = $request->packMeta;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetContextLogs',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '?type=context_log',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetContextLogsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the contextual logs of a specified log.
     *
     * @remarks
     * ### Usage notes
     * - You can specify a log as the start log. The time range of a contextual query is one day before and one day after the generation time of the start log.
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - Indexes are configured before you query logs. For more information, see [Create indexes](https://help.aliyun.com/document_detail/90732.html).
     * - The values of the pack_id and pack_meta fields are obtained before you query logs. The fields are internal fields, and you can obtain the values by using the debugging feature of your browser in the Simple Log Service console.
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action                       | Resource                                                                           |
     * | :--------------------------- | :--------------------------------------------------------------------------------- |
     * | `log:GetLogStoreContextLogs` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}` |
     *
     * @param request - GetContextLogsRequest
     *
     * @returns GetContextLogsResponse
     *
     * @param string                $project
     * @param string                $logstore
     * @param GetContextLogsRequest $request
     *
     * @return GetContextLogsResponse
     */
    public function getContextLogs($project, $logstore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getContextLogsWithOptions($project, $logstore, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a semantic model.
     *
     * @param request - GetContextModelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetContextModelResponse
     *
     * @param string                 $name
     * @param GetContextModelRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetContextModelResponse
     */
    public function getContextModelWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetContextModel',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/context-models/' . $name . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetContextModelResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a semantic model.
     *
     * @param request - GetContextModelRequest
     *
     * @returns GetContextModelResponse
     *
     * @param string                 $name
     * @param GetContextModelRequest $request
     *
     * @return GetContextModelResponse
     */
    public function getContextModel($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getContextModelWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Retrieves the cursor corresponding to a specified time.
     *
     * @remarks
     * ### Operation description
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - You can use a cursor to obtain the position of a specific log. The relationships among the cursor, project, Logstore, and shard are as follows:
     *     - A project contains multiple Logstores.
     *     - Each Logstore contains multiple shards.
     *     - You can use a cursor to obtain the position of a specific log.
     *
     * @param request - GetCursorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCursorResponse
     *
     * @param string           $project
     * @param string           $logstore
     * @param string           $shardId
     * @param GetCursorRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetCursorResponse
     */
    public function getCursorWithOptions($project, $logstore, $shardId, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->from) {
            @$query['from'] = $request->from;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCursor',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/shards/' . $shardId . '?type=cursor',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCursorResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the cursor corresponding to a specified time.
     *
     * @remarks
     * ### Operation description
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - You can use a cursor to obtain the position of a specific log. The relationships among the cursor, project, Logstore, and shard are as follows:
     *     - A project contains multiple Logstores.
     *     - Each Logstore contains multiple shards.
     *     - You can use a cursor to obtain the position of a specific log.
     *
     * @param request - GetCursorRequest
     *
     * @returns GetCursorResponse
     *
     * @param string           $project
     * @param string           $logstore
     * @param string           $shardId
     * @param GetCursorRequest $request
     *
     * @return GetCursorResponse
     */
    public function getCursor($project, $logstore, $shardId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCursorWithOptions($project, $logstore, $shardId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the server time that corresponds to a cursor.
     *
     * @remarks
     * ### Description
     * - The host consists of a project name and a Simple Log Service endpoint. You must specify the project in the host.
     * - Create and obtain an AccessKey pair. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * An AccessKey pair that belongs to an Alibaba Cloud account has access permissions on all API operations. Using this AccessKey pair poses a high security threat. For security, we recommend that you create and use a RAM user to call API operations or perform routine operations and maintenance (O\\&M). The RAM user must be granted the permissions to perform operations on Simple Log Service resources. For more information, see [Create and authorize a RAM user](https://help.aliyun.com/document_detail/47664.html).
     * - Obtain the project name, the project\\"s region, and the logstore name. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a logstore](https://help.aliyun.com/document_detail/48990.html).
     * ### Authorization
     * The following table describes the authorization information for this operation. Add this information to the Action element of a RAM policy to grant a RAM user or RAM role the permissions to call this API operation.
     * | Action                | Resource description in an authorization policy                                    |
     * | --------------------- | ---------------------------------------------------------------------------------- |
     * | `log:GetCursorOrData` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}` |
     *
     * @param request - GetCursorTimeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCursorTimeResponse
     *
     * @param string               $project
     * @param string               $logstore
     * @param string               $shardId
     * @param GetCursorTimeRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetCursorTimeResponse
     */
    public function getCursorTimeWithOptions($project, $logstore, $shardId, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->cursor) {
            @$query['cursor'] = $request->cursor;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetCursorTime',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/shards/' . $shardId . '?type=cursor_time',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCursorTimeResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the server time that corresponds to a cursor.
     *
     * @remarks
     * ### Description
     * - The host consists of a project name and a Simple Log Service endpoint. You must specify the project in the host.
     * - Create and obtain an AccessKey pair. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * An AccessKey pair that belongs to an Alibaba Cloud account has access permissions on all API operations. Using this AccessKey pair poses a high security threat. For security, we recommend that you create and use a RAM user to call API operations or perform routine operations and maintenance (O\\&M). The RAM user must be granted the permissions to perform operations on Simple Log Service resources. For more information, see [Create and authorize a RAM user](https://help.aliyun.com/document_detail/47664.html).
     * - Obtain the project name, the project\\"s region, and the logstore name. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a logstore](https://help.aliyun.com/document_detail/48990.html).
     * ### Authorization
     * The following table describes the authorization information for this operation. Add this information to the Action element of a RAM policy to grant a RAM user or RAM role the permissions to call this API operation.
     * | Action                | Resource description in an authorization policy                                    |
     * | --------------------- | ---------------------------------------------------------------------------------- |
     * | `log:GetCursorOrData` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}` |
     *
     * @param request - GetCursorTimeRequest
     *
     * @returns GetCursorTimeResponse
     *
     * @param string               $project
     * @param string               $logstore
     * @param string               $shardId
     * @param GetCursorTimeRequest $request
     *
     * @return GetCursorTimeResponse
     */
    public function getCursorTime($project, $logstore, $shardId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCursorTimeWithOptions($project, $logstore, $shardId, $request, $headers, $runtime);
    }

    /**
     * Queries a dashboard.
     *
     * @remarks
     * ### [](#)Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a RAM user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDashboardResponse
     *
     * @param string         $project
     * @param string         $dashboardName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetDashboardResponse
     */
    public function getDashboardWithOptions($project, $dashboardName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetDashboard',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/dashboards/' . $dashboardName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDashboardResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries a dashboard.
     *
     * @remarks
     * ### [](#)Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a RAM user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @returns GetDashboardResponse
     *
     * @param string $project
     * @param string $dashboardName
     *
     * @return GetDashboardResponse
     */
    public function getDashboard($project, $dashboardName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDashboardWithOptions($project, $dashboardName, $headers, $runtime);
    }

    /**
     * Retrieves a DataAgent.
     *
     * @remarks
     * Returns the complete configuration of a single DataAgent by name, including the assumed RAM role, associated context models, and system prompt. Returns a 404 error if the DataAgent does not exist.
     *
     * @param request - GetDataAgentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDataAgentResponse
     *
     * @param string              $name
     * @param GetDataAgentRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetDataAgentResponse
     */
    public function getDataAgentWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetDataAgent',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/dataagents/' . $name . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDataAgentResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves a DataAgent.
     *
     * @remarks
     * Returns the complete configuration of a single DataAgent by name, including the assumed RAM role, associated context models, and system prompt. Returns a 404 error if the DataAgent does not exist.
     *
     * @param request - GetDataAgentRequest
     *
     * @returns GetDataAgentResponse
     *
     * @param string              $name
     * @param GetDataAgentRequest $request
     *
     * @return GetDataAgentResponse
     */
    public function getDataAgent($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDataAgentWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Retrieves the information about a download job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDownloadJobResponse
     *
     * @param string         $project
     * @param string         $downloadJobName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetDownloadJobResponse
     */
    public function getDownloadJobWithOptions($project, $downloadJobName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetDownloadJob',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/downloadjobs/' . $downloadJobName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDownloadJobResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the information about a download job.
     *
     * @returns GetDownloadJobResponse
     *
     * @param string $project
     * @param string $downloadJobName
     *
     * @return GetDownloadJobResponse
     */
    public function getDownloadJob($project, $downloadJobName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDownloadJobWithOptions($project, $downloadJobName, $headers, $runtime);
    }

    /**
     * Retrieves the configuration of a specified data transformation job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetETLResponse
     *
     * @param string         $project
     * @param string         $etlName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetETLResponse
     */
    public function getETLWithOptions($project, $etlName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetETL',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/etls/' . $etlName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetETLResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the configuration of a specified data transformation job.
     *
     * @returns GetETLResponse
     *
     * @param string $project
     * @param string $etlName
     *
     * @return GetETLResponse
     */
    public function getETL($project, $etlName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getETLWithOptions($project, $etlName, $headers, $runtime);
    }

    /**
     * Retrieves an ES/OpenSearch import task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetElasticsearchIngestionResponse
     *
     * @param string         $project
     * @param string         $esIngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetElasticsearchIngestionResponse
     */
    public function getElasticsearchIngestionWithOptions($project, $esIngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetElasticsearchIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/elasticsearchingestions/' . $esIngestionName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetElasticsearchIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves an ES/OpenSearch import task.
     *
     * @returns GetElasticsearchIngestionResponse
     *
     * @param string $project
     * @param string $esIngestionName
     *
     * @return GetElasticsearchIngestionResponse
     */
    public function getElasticsearchIngestion($project, $esIngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getElasticsearchIngestionWithOptions($project, $esIngestionName, $headers, $runtime);
    }

    /**
     * Retrieves a GCP Cloud Storage file import task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetGCSIngestionResponse
     *
     * @param string         $project
     * @param string         $gcsIngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetGCSIngestionResponse
     */
    public function getGCSIngestionWithOptions($project, $gcsIngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetGCSIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/gcsingestions/' . $gcsIngestionName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetGCSIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves a GCP Cloud Storage file import task.
     *
     * @returns GetGCSIngestionResponse
     *
     * @param string $project
     * @param string $gcsIngestionName
     *
     * @return GetGCSIngestionResponse
     */
    public function getGCSIngestion($project, $gcsIngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getGCSIngestionWithOptions($project, $gcsIngestionName, $headers, $runtime);
    }

    /**
     * Queries the distribution of logs that meet the query syntax conditions in a specified Logstore.
     *
     * @remarks
     * ### Operation description
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     *  The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high security risks. Create and use a Resource Access Management (RAM) user to invoke API operations or perform routine O&M. The RAM user must have permissions to manage Simple Log Service resources (EPS resource), such as Operation logs. For more information, see [Create a RAM user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name of the project, the region, and the name of the Logstore to which the logs belong are identified. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - Indexes are configured before you query logs. For more information, see [Create indexes](https://help.aliyun.com/document_detail/90732.html).
     * - The query parameter supports only query statements and does not support analytic statements. For more information about the detailed syntax and limits of query statements, see [Query overview](https://help.aliyun.com/document_detail/113274.html).
     * - The subinterval division method in the response of this operation is always stable. If the time range of the query request remains unchanged, the subinterval division result in the response also remains unchanged.
     * - When the number of logs involved in the query is extremely large, the Simple Log Service API cannot predict how many times this operation must be invoked to obtain the complete results. Therefore, check the progress status value in the returned result of each request to determine whether to repeatedly invoke this operation to obtain the final complete results. Each repeated invocation of this operation consumes the same number of query CUs.
     * - The latency from when a log is written to a Logstore to when the log is queried by using the GetHistograms or GetLogs operation varies based on the written log type. Simple Log Service classifies logs into the following two types based on log UNIX timestamps:
     *     - Real-time data: The time point in the log is within the range of (-180 seconds, 900 seconds] relative to the current server time. For example, if the log time is UTC 2014-09-25 12:03:00 and the server receives the log at UTC 2014-09-25 12:05:00, the log is processed as real-time data. The latency from when real-time data is written to when it can be queried in the LogSearch interface is 3 seconds.
     *     - Historical data: The time point in the log is within the range of [-7 × 86400 seconds, -180 seconds) relative to the current server time. For example, if the log time is UTC 2014-09-25 12:00:00 and the server receives the log at UTC 2014-09-25 12:05:00, the log is processed as historical data. This typically occurs in data backfill scenarios.
     *    The maximum latency from when real-time data is written to when it can be queried is 3 seconds. In 99.9% of cases, the query is completed within 1 second.
     * > Simple Log Service calculates the difference between the log time (field name: __time__) and the server receipt time (field name: __tag__:__receive_time__). If the difference is within the range of (-180 seconds, 900 seconds], the log is real-time data. If the difference is within the range of [-7 × 86400 seconds, -180 seconds), the log is historical data.
     * - Simple Log Service provides an example of using GetHistograms in the Java SDK. For more information, see [Use GetHistograms to query log distribution](https://help.aliyun.com/document_detail/462234.html).
     *
     * @param request - GetHistogramsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetHistogramsResponse
     *
     * @param string               $project
     * @param string               $logstore
     * @param GetHistogramsRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetHistogramsResponse
     */
    public function getHistogramsWithOptions($project, $logstore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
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

        if (null !== $request->topic) {
            @$query['topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetHistograms',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/index?type=histogram',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'array',
        ]);

        return GetHistogramsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the distribution of logs that meet the query syntax conditions in a specified Logstore.
     *
     * @remarks
     * ### Operation description
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     *  The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high security risks. Create and use a Resource Access Management (RAM) user to invoke API operations or perform routine O&M. The RAM user must have permissions to manage Simple Log Service resources (EPS resource), such as Operation logs. For more information, see [Create a RAM user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name of the project, the region, and the name of the Logstore to which the logs belong are identified. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - Indexes are configured before you query logs. For more information, see [Create indexes](https://help.aliyun.com/document_detail/90732.html).
     * - The query parameter supports only query statements and does not support analytic statements. For more information about the detailed syntax and limits of query statements, see [Query overview](https://help.aliyun.com/document_detail/113274.html).
     * - The subinterval division method in the response of this operation is always stable. If the time range of the query request remains unchanged, the subinterval division result in the response also remains unchanged.
     * - When the number of logs involved in the query is extremely large, the Simple Log Service API cannot predict how many times this operation must be invoked to obtain the complete results. Therefore, check the progress status value in the returned result of each request to determine whether to repeatedly invoke this operation to obtain the final complete results. Each repeated invocation of this operation consumes the same number of query CUs.
     * - The latency from when a log is written to a Logstore to when the log is queried by using the GetHistograms or GetLogs operation varies based on the written log type. Simple Log Service classifies logs into the following two types based on log UNIX timestamps:
     *     - Real-time data: The time point in the log is within the range of (-180 seconds, 900 seconds] relative to the current server time. For example, if the log time is UTC 2014-09-25 12:03:00 and the server receives the log at UTC 2014-09-25 12:05:00, the log is processed as real-time data. The latency from when real-time data is written to when it can be queried in the LogSearch interface is 3 seconds.
     *     - Historical data: The time point in the log is within the range of [-7 × 86400 seconds, -180 seconds) relative to the current server time. For example, if the log time is UTC 2014-09-25 12:00:00 and the server receives the log at UTC 2014-09-25 12:05:00, the log is processed as historical data. This typically occurs in data backfill scenarios.
     *    The maximum latency from when real-time data is written to when it can be queried is 3 seconds. In 99.9% of cases, the query is completed within 1 second.
     * > Simple Log Service calculates the difference between the log time (field name: __time__) and the server receipt time (field name: __tag__:__receive_time__). If the difference is within the range of (-180 seconds, 900 seconds], the log is real-time data. If the difference is within the range of [-7 × 86400 seconds, -180 seconds), the log is historical data.
     * - Simple Log Service provides an example of using GetHistograms in the Java SDK. For more information, see [Use GetHistograms to query log distribution](https://help.aliyun.com/document_detail/462234.html).
     *
     * @param request - GetHistogramsRequest
     *
     * @returns GetHistogramsResponse
     *
     * @param string               $project
     * @param string               $logstore
     * @param GetHistogramsRequest $request
     *
     * @return GetHistogramsResponse
     */
    public function getHistograms($project, $logstore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getHistogramsWithOptions($project, $logstore, $request, $headers, $runtime);
    }

    /**
     * Queries the index configurations of a specified Logstore.
     *
     * @remarks
     * ### Operation description
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high security risks. Create and use a Resource Access Management (RAM) user to invoke API operations or perform routine O&M. The RAM user must have the permissions to manage Operation logs and the EPS resource in Simple Log Service. For more information, see [Create a RAM user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the project name, region, and Logstore name for the logs you want to query. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html) and [Manage Logstores](https://help.aliyun.com/document_detail/48990.html).
     * ### Authentication resources
     * The following table lists the authentication resources and authorization information of this API operation. You can add this information to the Action element of a Resource Access Management (RAM) access policy statement to grant a Resource Access Management (RAM) user or a RAM role the permissions to invoke this API operation.
     * |Action |Resource description in the authorization policy |
     * | :------------ | :------------ |
     * | `log:GetIndex` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}` |
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIndexResponse
     *
     * @param string         $project
     * @param string         $logstore
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetIndexResponse
     */
    public function getIndexWithOptions($project, $logstore, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetIndex',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/index',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetIndexResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the index configurations of a specified Logstore.
     *
     * @remarks
     * ### Operation description
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high security risks. Create and use a Resource Access Management (RAM) user to invoke API operations or perform routine O&M. The RAM user must have the permissions to manage Operation logs and the EPS resource in Simple Log Service. For more information, see [Create a RAM user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the project name, region, and Logstore name for the logs you want to query. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html) and [Manage Logstores](https://help.aliyun.com/document_detail/48990.html).
     * ### Authentication resources
     * The following table lists the authentication resources and authorization information of this API operation. You can add this information to the Action element of a Resource Access Management (RAM) access policy statement to grant a Resource Access Management (RAM) user or a RAM role the permissions to invoke this API operation.
     * |Action |Resource description in the authorization policy |
     * | :------------ | :------------ |
     * | `log:GetIndex` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}` |
     *
     * @returns GetIndexResponse
     *
     * @param string $project
     * @param string $logstore
     *
     * @return GetIndexResponse
     */
    public function getIndex($project, $logstore)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getIndexWithOptions($project, $logstore, $headers, $runtime);
    }

    /**
     * Retrieves information about an ingest processor.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetIngestProcessorResponse
     *
     * @param string         $project
     * @param string         $processorName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetIngestProcessorResponse
     */
    public function getIngestProcessorWithOptions($project, $processorName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetIngestProcessor',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ingestprocessors/' . $processorName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetIngestProcessorResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves information about an ingest processor.
     *
     * @returns GetIngestProcessorResponse
     *
     * @param string $project
     * @param string $processorName
     *
     * @return GetIngestProcessorResponse
     */
    public function getIngestProcessor($project, $processorName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getIngestProcessorWithOptions($project, $processorName, $headers, $runtime);
    }

    /**
     * Retrieves a job instance.
     *
     * @remarks
     * ## Description
     * - This API operation is used to query the details of a specific node instance in a project.
     * - The `callerOwner` parameter is an optional options parameter that identifies the owner information of the invoker.
     * - Ensure that the `projectName`, `jobName`, and `instanceId` parameters are correct to obtain the expected response.
     * - This operation supports HTTP and HTTPS protocols and requires a valid AccessKey pair to authenticate.
     *
     * @param request - GetJobInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetJobInstanceResponse
     *
     * @param string                $project
     * @param string                $jobName
     * @param string                $instanceId
     * @param GetJobInstanceRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetJobInstanceResponse
     */
    public function getJobInstanceWithOptions($project, $jobName, $instanceId, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->callerOwner) {
            @$query['callerOwner'] = $request->callerOwner;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetJobInstance',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/jobs/' . $jobName . '/jobinstances/' . $instanceId . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetJobInstanceResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves a job instance.
     *
     * @remarks
     * ## Description
     * - This API operation is used to query the details of a specific node instance in a project.
     * - The `callerOwner` parameter is an optional options parameter that identifies the owner information of the invoker.
     * - Ensure that the `projectName`, `jobName`, and `instanceId` parameters are correct to obtain the expected response.
     * - This operation supports HTTP and HTTPS protocols and requires a valid AccessKey pair to authenticate.
     *
     * @param request - GetJobInstanceRequest
     *
     * @returns GetJobInstanceResponse
     *
     * @param string                $project
     * @param string                $jobName
     * @param string                $instanceId
     * @param GetJobInstanceRequest $request
     *
     * @return GetJobInstanceResponse
     */
    public function getJobInstance($project, $jobName, $instanceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getJobInstanceWithOptions($project, $jobName, $instanceId, $request, $headers, $runtime);
    }

    /**
     * Queries the details of a Logstore.
     *
     * @remarks
     * ### Operation description
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     *  The AccessKey pair of an Alibaba Cloud account has the access permissions for all API operations, which poses high security risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have the access permissions for Operation logs and the EPS resource. For more information, see [Create a Resource Access Management (RAM) user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the project name, region, and Logstore name for the logs you want to query. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html) and [Manage Logstores](https://help.aliyun.com/document_detail/48990.html).
     * ### Authentication resources
     * The following table lists the authorization information for this API operation. You can add this information to the Action element of a RAM access policy statement to grant a Resource Access Management (RAM) user or RAM role the permissions to invoke this API operation.
     * |Action | Resource |
     * | :------------ | :------------ |
     * | `log:GetLogStore` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}` |
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLogStoreResponse
     *
     * @param string         $project
     * @param string         $logstore
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetLogStoreResponse
     */
    public function getLogStoreWithOptions($project, $logstore, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetLogStore',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLogStoreResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the details of a Logstore.
     *
     * @remarks
     * ### Operation description
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     *  The AccessKey pair of an Alibaba Cloud account has the access permissions for all API operations, which poses high security risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have the access permissions for Operation logs and the EPS resource. For more information, see [Create a Resource Access Management (RAM) user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the project name, region, and Logstore name for the logs you want to query. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html) and [Manage Logstores](https://help.aliyun.com/document_detail/48990.html).
     * ### Authentication resources
     * The following table lists the authorization information for this API operation. You can add this information to the Action element of a RAM access policy statement to grant a Resource Access Management (RAM) user or RAM role the permissions to invoke this API operation.
     * |Action | Resource |
     * | :------------ | :------------ |
     * | `log:GetLogStore` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}` |
     *
     * @returns GetLogStoreResponse
     *
     * @param string $project
     * @param string $logstore
     *
     * @return GetLogStoreResponse
     */
    public function getLogStore($project, $logstore)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getLogStoreWithOptions($project, $logstore, $headers, $runtime);
    }

    /**
     * Retrieves the configuration of a Logstore.
     *
     * @remarks
     * - The `Host` in the request syntax consists of the Project name and the Log Service endpoint.
     * - An AccessKey pair is available. For more information, see [AccessKey](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey of an Alibaba Cloud account has full permissions on all APIs and poses a high security risk. Use a RAM user to make API calls or perform routine operations. Grant the RAM user the required permissions to access Log Service resources. For more information, see [Create a RAM user and grant permissions](https://help.aliyun.com/document_detail/47664.html).
     * - The Project name, region, and Logstore name are obtained. For more information, see [Manage Project](https://help.aliyun.com/document_detail/48984.html) and [Manage Logstore](https://help.aliyun.com/document_detail/48990.html).
     * ### Authorization
     * To grant a RAM user or RAM role the permission to call this operation, add the following Action to a RAM permission policy.
     * | Action                  | Resource                                                                           |
     * | :---------------------- | :--------------------------------------------------------------------------------- |
     * | `log:GetLogStoreConfig` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}` |
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLogStoreConfigResponse
     *
     * @param string         $project
     * @param string         $logstore
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetLogStoreConfigResponse
     */
    public function getLogStoreConfigWithOptions($project, $logstore, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetLogStoreConfig',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/config',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'none',
            'bodyType' => 'json',
        ]);

        return GetLogStoreConfigResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the configuration of a Logstore.
     *
     * @remarks
     * - The `Host` in the request syntax consists of the Project name and the Log Service endpoint.
     * - An AccessKey pair is available. For more information, see [AccessKey](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey of an Alibaba Cloud account has full permissions on all APIs and poses a high security risk. Use a RAM user to make API calls or perform routine operations. Grant the RAM user the required permissions to access Log Service resources. For more information, see [Create a RAM user and grant permissions](https://help.aliyun.com/document_detail/47664.html).
     * - The Project name, region, and Logstore name are obtained. For more information, see [Manage Project](https://help.aliyun.com/document_detail/48984.html) and [Manage Logstore](https://help.aliyun.com/document_detail/48990.html).
     * ### Authorization
     * To grant a RAM user or RAM role the permission to call this operation, add the following Action to a RAM permission policy.
     * | Action                  | Resource                                                                           |
     * | :---------------------- | :--------------------------------------------------------------------------------- |
     * | `log:GetLogStoreConfig` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}` |
     *
     * @returns GetLogStoreConfigResponse
     *
     * @param string $project
     * @param string $logstore
     *
     * @return GetLogStoreConfigResponse
     */
    public function getLogStoreConfig($project, $logstore)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getLogStoreConfigWithOptions($project, $logstore, $headers, $runtime);
    }

    /**
     * Queries the billing mode of a Logstore.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLogStoreMeteringModeResponse
     *
     * @param string         $project
     * @param string         $logstore
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetLogStoreMeteringModeResponse
     */
    public function getLogStoreMeteringModeWithOptions($project, $logstore, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetLogStoreMeteringMode',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/meteringmode',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLogStoreMeteringModeResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the billing mode of a Logstore.
     *
     * @returns GetLogStoreMeteringModeResponse
     *
     * @param string $project
     * @param string $logstore
     *
     * @return GetLogStoreMeteringModeResponse
     */
    public function getLogStoreMeteringMode($project, $logstore)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getLogStoreMeteringModeWithOptions($project, $logstore, $headers, $runtime);
    }

    /**
     * Queries the service log configuration of a project.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLoggingResponse
     *
     * @param string         $project
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetLoggingResponse
     */
    public function getLoggingWithOptions($project, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetLogging',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logging',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLoggingResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the service log configuration of a project.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @returns GetLoggingResponse
     *
     * @param string $project
     *
     * @return GetLoggingResponse
     */
    public function getLogging($project)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getLoggingWithOptions($project, $headers, $runtime);
    }

    /**
     * Queries log data in a specified Logstore of a specified project. This operation is deprecated. Use the GetLogsV2 operation instead.
     *
     * @remarks
     * ### Operation description
     * > Simple Log Service allows you to create scheduled SQL tasks. For more information, see [Create a scheduled SQL task](https://help.aliyun.com/document_detail/286457.html).
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/2766629.html).
     *  The AccessKey pair of an Alibaba Cloud account has access permissions on all API operations, which poses high risks. Create and use a RAM user to invoke API operations or perform routine O&M. The RAM user must have permissions to manage Simple Log Service resources, including Operation logs. For more information, see [Create a RAM user and configure authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name, region, and Logstore name of the project to which the logs you want to query belong are determined. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - Simple Log Service has limits on log queries. Design appropriate query and analytic statements, and configure appropriate query time ranges. For more information, see [Limits on log queries](https://help.aliyun.com/document_detail/43772.html) and [Limits on log analysis](https://help.aliyun.com/document_detail/53608.html).
     * - Indexes are configured before you query logs. For more information, see [Create indexes](https://help.aliyun.com/document_detail/90732.html).
     * - When the number of logs involved in a query changes significantly, the Simple Log Service API cannot predict how many times this operation must be invoked to obtain the complete results. Therefore, you must check the x-log-progress status value in the response of each request to determine whether you need to repeatedly invoke this operation to obtain the final complete results. Each repeated invocation of this operation consumes the same number of query CUs.
     * - After logs are written to a Logstore, the latency for the Simple Log Service query operations (GetHistograms and GetLogs) to retrieve the logs varies based on the log type. Simple Log Service classifies logs into the following two types based on the log UNIX timestamp:
     *      - Real-time data: The time point in the log is within the range of (current server time - 180 seconds, current server time + 900 seconds]. For example, if the log time is UTC 2014-09-25 12:03:00 and the server receives the log at UTC 2014-09-25 12:05:00, the log is processed as real-time data. This usually occurs in normal scenarios.
     *      - Historical data: The time point in the log is within the range of [current server time - 7 × 86400 seconds, current server time - 180 seconds). For example, if the log time is UTC 2014-09-25 12:00:00 and the server receives the log at UTC 2014-09-25 12:05:00, the log is processed as historical data. This usually occurs in data backfill scenarios.
     *    The latency from when real-time data is written to when it can be queried is about 3 seconds.
     * > Simple Log Service calculates the difference between the log time (field name: __time__) and the server receipt time (field name: __tag__:__receive_time__). If the difference is within the range of (-180 seconds, 900 seconds], the data is real-time data. If the difference is within the range of [-7 × 86400 seconds, -180 seconds), the data is historical data.
     * - Simple Log Service provides GetLogs query examples for Java and Python SDKs. For more information, see [Java GetLogs example](https://help.aliyun.com/document_detail/407683.html) and [Python GetLogs example](https://help.aliyun.com/document_detail/407684.html).
     * ### Authentication resources
     * The following table lists the authorization information for this API operation. You can add this information to the Action element of a RAM policy statement to grant RAM users or RAM roles the permissions to invoke this API operation.
     * |Action  | Resource in authorization policy  |
     * | :------------ | :------------ |
     * | `log:GetLogStoreLogs`  | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}`  |
     *
     * @param request - GetLogsRequest
     * @param headers - GetLogsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLogsResponse
     *
     * @param string         $project
     * @param string         $logstore
     * @param GetLogsRequest $request
     * @param GetLogsHeaders $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetLogsResponse
     */
    public function getLogsWithOptions($project, $logstore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->forward) {
            @$body['forward'] = $request->forward;
        }

        if (null !== $request->from) {
            @$body['from'] = $request->from;
        }

        if (null !== $request->highlight) {
            @$body['highlight'] = $request->highlight;
        }

        if (null !== $request->isAccurate) {
            @$body['isAccurate'] = $request->isAccurate;
        }

        if (null !== $request->line) {
            @$body['line'] = $request->line;
        }

        if (null !== $request->offset) {
            @$body['offset'] = $request->offset;
        }

        if (null !== $request->powerSql) {
            @$body['powerSql'] = $request->powerSql;
        }

        if (null !== $request->query) {
            @$body['query'] = $request->query;
        }

        if (null !== $request->reverse) {
            @$body['reverse'] = $request->reverse;
        }

        if (null !== $request->session) {
            @$body['session'] = $request->session;
        }

        if (null !== $request->to) {
            @$body['to'] = $request->to;
        }

        if (null !== $request->topic) {
            @$body['topic'] = $request->topic;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->acceptEncoding) {
            @$realHeaders['Accept-Encoding'] = '' . $headers->acceptEncoding;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetLogs',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/logs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLogsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries log data in a specified Logstore of a specified project. This operation is deprecated. Use the GetLogsV2 operation instead.
     *
     * @remarks
     * ### Operation description
     * > Simple Log Service allows you to create scheduled SQL tasks. For more information, see [Create a scheduled SQL task](https://help.aliyun.com/document_detail/286457.html).
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/2766629.html).
     *  The AccessKey pair of an Alibaba Cloud account has access permissions on all API operations, which poses high risks. Create and use a RAM user to invoke API operations or perform routine O&M. The RAM user must have permissions to manage Simple Log Service resources, including Operation logs. For more information, see [Create a RAM user and configure authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name, region, and Logstore name of the project to which the logs you want to query belong are determined. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - Simple Log Service has limits on log queries. Design appropriate query and analytic statements, and configure appropriate query time ranges. For more information, see [Limits on log queries](https://help.aliyun.com/document_detail/43772.html) and [Limits on log analysis](https://help.aliyun.com/document_detail/53608.html).
     * - Indexes are configured before you query logs. For more information, see [Create indexes](https://help.aliyun.com/document_detail/90732.html).
     * - When the number of logs involved in a query changes significantly, the Simple Log Service API cannot predict how many times this operation must be invoked to obtain the complete results. Therefore, you must check the x-log-progress status value in the response of each request to determine whether you need to repeatedly invoke this operation to obtain the final complete results. Each repeated invocation of this operation consumes the same number of query CUs.
     * - After logs are written to a Logstore, the latency for the Simple Log Service query operations (GetHistograms and GetLogs) to retrieve the logs varies based on the log type. Simple Log Service classifies logs into the following two types based on the log UNIX timestamp:
     *      - Real-time data: The time point in the log is within the range of (current server time - 180 seconds, current server time + 900 seconds]. For example, if the log time is UTC 2014-09-25 12:03:00 and the server receives the log at UTC 2014-09-25 12:05:00, the log is processed as real-time data. This usually occurs in normal scenarios.
     *      - Historical data: The time point in the log is within the range of [current server time - 7 × 86400 seconds, current server time - 180 seconds). For example, if the log time is UTC 2014-09-25 12:00:00 and the server receives the log at UTC 2014-09-25 12:05:00, the log is processed as historical data. This usually occurs in data backfill scenarios.
     *    The latency from when real-time data is written to when it can be queried is about 3 seconds.
     * > Simple Log Service calculates the difference between the log time (field name: __time__) and the server receipt time (field name: __tag__:__receive_time__). If the difference is within the range of (-180 seconds, 900 seconds], the data is real-time data. If the difference is within the range of [-7 × 86400 seconds, -180 seconds), the data is historical data.
     * - Simple Log Service provides GetLogs query examples for Java and Python SDKs. For more information, see [Java GetLogs example](https://help.aliyun.com/document_detail/407683.html) and [Python GetLogs example](https://help.aliyun.com/document_detail/407684.html).
     * ### Authentication resources
     * The following table lists the authorization information for this API operation. You can add this information to the Action element of a RAM policy statement to grant RAM users or RAM roles the permissions to invoke this API operation.
     * |Action  | Resource in authorization policy  |
     * | :------------ | :------------ |
     * | `log:GetLogStoreLogs`  | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}`  |
     *
     * @param request - GetLogsRequest
     *
     * @returns GetLogsResponse
     *
     * @param string         $project
     * @param string         $logstore
     * @param GetLogsRequest $request
     *
     * @return GetLogsResponse
     */
    public function getLogs($project, $logstore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetLogsHeaders([]);

        return $this->getLogsWithOptions($project, $logstore, $request, $headers, $runtime);
    }

    /**
     * Queries the raw log data in a specified Logstore of a project and returns the raw logs within a specified time range. The response is compressed during transmission.
     *
     * @remarks
     * - During the procedure, specify the compression method. Compression algorithms vary across different programming languages. For details, see the Accept-Encoding request parameter.
     * - For more information, see [GetLogs](https://help.aliyun.com/document_detail/2771313.html).
     * ### Authentication resources
     * The following table describes the authorization information for this API operation. You can add this information to the Action element of a RAM access policy statement to grant Resource Access Management (RAM) users or RAM roles the permissions to invoke this API operation.
     * |Action |Resource |
     * | :------------ | :------------ |
     * | `log:GetLogStoreLogs` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}` |
     *
     * @param request - GetLogsV2Request
     * @param headers - GetLogsV2Headers
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLogsV2Response
     *
     * @param string           $project
     * @param string           $logstore
     * @param GetLogsV2Request $request
     * @param GetLogsV2Headers $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetLogsV2Response
     */
    public function getLogsV2WithOptions($project, $logstore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->forward) {
            @$body['forward'] = $request->forward;
        }

        if (null !== $request->from) {
            @$body['from'] = $request->from;
        }

        if (null !== $request->highlight) {
            @$body['highlight'] = $request->highlight;
        }

        if (null !== $request->isAccurate) {
            @$body['isAccurate'] = $request->isAccurate;
        }

        if (null !== $request->line) {
            @$body['line'] = $request->line;
        }

        if (null !== $request->offset) {
            @$body['offset'] = $request->offset;
        }

        if (null !== $request->powerSql) {
            @$body['powerSql'] = $request->powerSql;
        }

        if (null !== $request->query) {
            @$body['query'] = $request->query;
        }

        if (null !== $request->reverse) {
            @$body['reverse'] = $request->reverse;
        }

        if (null !== $request->session) {
            @$body['session'] = $request->session;
        }

        if (null !== $request->to) {
            @$body['to'] = $request->to;
        }

        if (null !== $request->topic) {
            @$body['topic'] = $request->topic;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->acceptEncoding) {
            @$realHeaders['Accept-Encoding'] = '' . $headers->acceptEncoding;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'GetLogsV2',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/logs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLogsV2Response::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the raw log data in a specified Logstore of a project and returns the raw logs within a specified time range. The response is compressed during transmission.
     *
     * @remarks
     * - During the procedure, specify the compression method. Compression algorithms vary across different programming languages. For details, see the Accept-Encoding request parameter.
     * - For more information, see [GetLogs](https://help.aliyun.com/document_detail/2771313.html).
     * ### Authentication resources
     * The following table describes the authorization information for this API operation. You can add this information to the Action element of a RAM access policy statement to grant Resource Access Management (RAM) users or RAM roles the permissions to invoke this API operation.
     * |Action |Resource |
     * | :------------ | :------------ |
     * | `log:GetLogStoreLogs` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}` |
     *
     * @param request - GetLogsV2Request
     *
     * @returns GetLogsV2Response
     *
     * @param string           $project
     * @param string           $logstore
     * @param GetLogsV2Request $request
     *
     * @return GetLogsV2Response
     */
    public function getLogsV2($project, $logstore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetLogsV2Headers([]);

        return $this->getLogsV2WithOptions($project, $logstore, $request, $headers, $runtime);
    }

    /**
     * Retrieves a Logtail pipeline configuration.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetLogtailPipelineConfigResponse
     *
     * @param string         $project
     * @param string         $configName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetLogtailPipelineConfigResponse
     */
    public function getLogtailPipelineConfigWithOptions($project, $configName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetLogtailPipelineConfig',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/pipelineconfigs/' . $configName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetLogtailPipelineConfigResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves a Logtail pipeline configuration.
     *
     * @returns GetLogtailPipelineConfigResponse
     *
     * @param string $project
     * @param string $configName
     *
     * @return GetLogtailPipelineConfigResponse
     */
    public function getLogtailPipelineConfig($project, $configName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getLogtailPipelineConfigWithOptions($project, $configName, $headers, $runtime);
    }

    /**
     * Provides intelligent analysis capabilities for basic data such as logs, metrics, and traces on the Simple Log Service platform. You can invoke relevant models to directly obtain analysis results. Supported nodes include named entity recognition (NER) for log data, outlier detection for time series data, and root cause analysis of spans for high-latency trace data.
     *
     * @remarks
     * The endpoint for this API operation can only be China (Shanghai) or Singapore.
     * The following basic permissions are required:
     * ```
     * {
     *     "Version": "1",
     *     "Statement": [
     *         {
     *             "Action": [
     *                 "log:Get*"
     *             ],
     *             "Resource": [
     *                 "acs:log:*:*:mlservice/sls_builtin_*"
     *             ],
     *             "Effect": "Allow"
     *         }
     *     ]
     * }
     * ```
     *
     * @param request - GetMLServiceResultsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMLServiceResultsResponse
     *
     * @param string                     $serviceName
     * @param GetMLServiceResultsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetMLServiceResultsResponse
     */
    public function getMLServiceResultsWithOptions($serviceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->allowBuiltin) {
            @$query['allowBuiltin'] = $request->allowBuiltin;
        }

        if (null !== $request->version) {
            @$query['version'] = $request->version;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'GetMLServiceResults',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/service/' . $serviceName . '/analysis',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMLServiceResultsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Provides intelligent analysis capabilities for basic data such as logs, metrics, and traces on the Simple Log Service platform. You can invoke relevant models to directly obtain analysis results. Supported nodes include named entity recognition (NER) for log data, outlier detection for time series data, and root cause analysis of spans for high-latency trace data.
     *
     * @remarks
     * The endpoint for this API operation can only be China (Shanghai) or Singapore.
     * The following basic permissions are required:
     * ```
     * {
     *     "Version": "1",
     *     "Statement": [
     *         {
     *             "Action": [
     *                 "log:Get*"
     *             ],
     *             "Resource": [
     *                 "acs:log:*:*:mlservice/sls_builtin_*"
     *             ],
     *             "Effect": "Allow"
     *         }
     *     ]
     * }
     * ```
     *
     * @param request - GetMLServiceResultsRequest
     *
     * @returns GetMLServiceResultsResponse
     *
     * @param string                     $serviceName
     * @param GetMLServiceResultsRequest $request
     *
     * @return GetMLServiceResultsResponse
     */
    public function getMLServiceResults($serviceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMLServiceResultsWithOptions($serviceName, $request, $headers, $runtime);
    }

    /**
     * Gets the details of a machine group.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMachineGroupResponse
     *
     * @param string         $project
     * @param string         $machineGroup
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetMachineGroupResponse
     */
    public function getMachineGroupWithOptions($project, $machineGroup, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMachineGroup',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/machinegroups/' . $machineGroup . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMachineGroupResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Gets the details of a machine group.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @returns GetMachineGroupResponse
     *
     * @param string $project
     * @param string $machineGroup
     *
     * @return GetMachineGroupResponse
     */
    public function getMachineGroup($project, $machineGroup)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMachineGroupWithOptions($project, $machineGroup, $headers, $runtime);
    }

    /**
     * Retrieves a materialized view.
     *
     * @param request - GetMaterializedViewRequest
     * @param headers - GetMaterializedViewHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMaterializedViewResponse
     *
     * @param string                     $project
     * @param string                     $name
     * @param GetMaterializedViewRequest $request
     * @param GetMaterializedViewHeaders $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetMaterializedViewResponse
     */
    public function getMaterializedViewWithOptions($project, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->returnStatus) {
            @$query['returnStatus'] = $request->returnStatus;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->contentType) {
            @$realHeaders['Content-Type'] = '' . $headers->contentType;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMaterializedView',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/materializedviews/' . $name . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMaterializedViewResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves a materialized view.
     *
     * @param request - GetMaterializedViewRequest
     *
     * @returns GetMaterializedViewResponse
     *
     * @param string                     $project
     * @param string                     $name
     * @param GetMaterializedViewRequest $request
     *
     * @return GetMaterializedViewResponse
     */
    public function getMaterializedView($project, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new GetMaterializedViewHeaders([]);

        return $this->getMaterializedViewWithOptions($project, $name, $request, $headers, $runtime);
    }

    /**
     * Retrieves the information about a MaxCompute data shipping job.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have the permissions to manage the EPS resource for Operation logs. For more information, see [Create a RAM user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name and region of the project to which the logs you want to query belong. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMaxComputeExportResponse
     *
     * @param string         $project
     * @param string         $mcExportName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetMaxComputeExportResponse
     */
    public function getMaxComputeExportWithOptions($project, $mcExportName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMaxComputeExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/maxcomputeexports/' . $mcExportName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMaxComputeExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the information about a MaxCompute data shipping job.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have the permissions to manage the EPS resource for Operation logs. For more information, see [Create a RAM user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name and region of the project to which the logs you want to query belong. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     *
     * @returns GetMaxComputeExportResponse
     *
     * @param string $project
     * @param string $mcExportName
     *
     * @return GetMaxComputeExportResponse
     */
    public function getMaxComputeExport($project, $mcExportName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMaxComputeExportWithOptions($project, $mcExportName, $headers, $runtime);
    }

    /**
     * Queries a Metricstore.
     *
     * @remarks
     * A [Metricstore](https://help.aliyun.com/document_detail/171723.html) is used to store [time series data](https://help.aliyun.com/document_detail/174965.html).
     * This operation only queries the configurations of a Metricstore. To query time series data in a Metricstore, see [Query and analysis](https://help.aliyun.com/document_detail/174968.html) and [GetLogsV2](https://help.aliyun.com/document_detail/2771318.html).
     * - You must specify an existing Metricstore for this operation.
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *  The AccessKey pair of an Alibaba Cloud account has access permissions for all API operations, which poses high security risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The RAM user must have permissions to manage Simple Log Service resources, such as Operation logs and EPS resource. For more information, see [Create a RAM user and configure authorization](https://help.aliyun.com/document_detail/47664.html).
     * - Identify the name and region of the project to which the logs you query belong. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     * - You can create up to 200 Logstores or Metricstores in a project.
     * - Time series data is deleted when the data retention period expires.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMetricStoreResponse
     *
     * @param string         $project
     * @param string         $name
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetMetricStoreResponse
     */
    public function getMetricStoreWithOptions($project, $name, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMetricStore',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/metricstores/' . $name . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'none',
            'bodyType' => 'json',
        ]);

        return GetMetricStoreResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries a Metricstore.
     *
     * @remarks
     * A [Metricstore](https://help.aliyun.com/document_detail/171723.html) is used to store [time series data](https://help.aliyun.com/document_detail/174965.html).
     * This operation only queries the configurations of a Metricstore. To query time series data in a Metricstore, see [Query and analysis](https://help.aliyun.com/document_detail/174968.html) and [GetLogsV2](https://help.aliyun.com/document_detail/2771318.html).
     * - You must specify an existing Metricstore for this operation.
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *  The AccessKey pair of an Alibaba Cloud account has access permissions for all API operations, which poses high security risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The RAM user must have permissions to manage Simple Log Service resources, such as Operation logs and EPS resource. For more information, see [Create a RAM user and configure authorization](https://help.aliyun.com/document_detail/47664.html).
     * - Identify the name and region of the project to which the logs you query belong. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     * - You can create up to 200 Logstores or Metricstores in a project.
     * - Time series data is deleted when the data retention period expires.
     *
     * @returns GetMetricStoreResponse
     *
     * @param string $project
     * @param string $name
     *
     * @return GetMetricStoreResponse
     */
    public function getMetricStore($project, $name)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMetricStoreWithOptions($project, $name, $headers, $runtime);
    }

    /**
     * Queries the current billing method of a specified Metricstore.
     *
     * @remarks
     * A Metricstore supports two billing methods: [pay-by-feature](https://help.aliyun.com/document_detail/48220.html) and [pay-by-ingested-data](https://help.aliyun.com/document_detail/2365756.html).
     * - This operation requires an existing Metricstore.
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has access permissions on all API operations, which poses high risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The RAM user must have permissions to manage Simple Log Service resources. For more information, see [Create a RAM user and grant permissions to the RAM user](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the project name and region of the logs you query. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     * - Up to 200 Logstores or Metricstores can be created in a single project.
     * - Time series data is deleted after the configured data retention period expires.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMetricStoreMeteringModeResponse
     *
     * @param string         $project
     * @param string         $metricStore
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetMetricStoreMeteringModeResponse
     */
    public function getMetricStoreMeteringModeWithOptions($project, $metricStore, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetMetricStoreMeteringMode',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/metricstores/' . $metricStore . '/meteringmode',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMetricStoreMeteringModeResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the current billing method of a specified Metricstore.
     *
     * @remarks
     * A Metricstore supports two billing methods: [pay-by-feature](https://help.aliyun.com/document_detail/48220.html) and [pay-by-ingested-data](https://help.aliyun.com/document_detail/2365756.html).
     * - This operation requires an existing Metricstore.
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has access permissions on all API operations, which poses high risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The RAM user must have permissions to manage Simple Log Service resources. For more information, see [Create a RAM user and grant permissions to the RAM user](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the project name and region of the logs you query. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     * - Up to 200 Logstores or Metricstores can be created in a single project.
     * - Time series data is deleted after the configured data retention period expires.
     *
     * @returns GetMetricStoreMeteringModeResponse
     *
     * @param string $project
     * @param string $metricStore
     *
     * @return GetMetricStoreMeteringModeResponse
     */
    public function getMetricStoreMeteringMode($project, $metricStore)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMetricStoreMeteringModeWithOptions($project, $metricStore, $headers, $runtime);
    }

    /**
     * Retrieves a specified OSS data shipping job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOSSExportResponse
     *
     * @param string         $project
     * @param string         $ossExportName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetOSSExportResponse
     */
    public function getOSSExportWithOptions($project, $ossExportName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetOSSExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ossexports/' . $ossExportName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetOSSExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves a specified OSS data shipping job.
     *
     * @returns GetOSSExportResponse
     *
     * @param string $project
     * @param string $ossExportName
     *
     * @return GetOSSExportResponse
     */
    public function getOSSExport($project, $ossExportName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getOSSExportWithOptions($project, $ossExportName, $headers, $runtime);
    }

    /**
     * Retrieves the specified OSS-HDFS data shipping job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOSSHDFSExportResponse
     *
     * @param string         $project
     * @param string         $ossExportName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetOSSHDFSExportResponse
     */
    public function getOSSHDFSExportWithOptions($project, $ossExportName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetOSSHDFSExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/osshdfsexports/' . $ossExportName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetOSSHDFSExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the specified OSS-HDFS data shipping job.
     *
     * @returns GetOSSHDFSExportResponse
     *
     * @param string $project
     * @param string $ossExportName
     *
     * @return GetOSSHDFSExportResponse
     */
    public function getOSSHDFSExport($project, $ossExportName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getOSSHDFSExportWithOptions($project, $ossExportName, $headers, $runtime);
    }

    /**
     * Retrieves a specified OSS import job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetOSSIngestionResponse
     *
     * @param string         $project
     * @param string         $ossIngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetOSSIngestionResponse
     */
    public function getOSSIngestionWithOptions($project, $ossIngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetOSSIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ossingestions/' . $ossIngestionName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetOSSIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves a specified OSS import job.
     *
     * @returns GetOSSIngestionResponse
     *
     * @param string $project
     * @param string $ossIngestionName
     *
     * @return GetOSSIngestionResponse
     */
    public function getOSSIngestion($project, $ossIngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getOSSIngestionWithOptions($project, $ossIngestionName, $headers, $runtime);
    }

    /**
     * Queries the details of the specified project.
     *
     * @remarks
     * ### Operation description
     * The host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     *
     * @param request - GetProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetProjectResponse
     *
     * @param string            $project
     * @param GetProjectRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return GetProjectResponse
     */
    public function getProjectWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->crossRegion) {
            @$query['crossRegion'] = $request->crossRegion;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetProject',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetProjectResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the details of the specified project.
     *
     * @remarks
     * ### Operation description
     * The host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     *
     * @param request - GetProjectRequest
     *
     * @returns GetProjectResponse
     *
     * @param string            $project
     * @param GetProjectRequest $request
     *
     * @return GetProjectResponse
     */
    public function getProject($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getProjectWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Queries logs in a specified project. This operation is a project-level SQL query operation.
     *
     * @remarks
     * ### Operation description
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     * An Alibaba Cloud account AccessKey pair has access permissions on all API operations, which poses high risks. We strongly recommend that you create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have the permissions to manage Simple Log Service Operation logs and the EPS resource. For more information, see [Create a Resource Access Management (RAM) user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name and region of the project to which the logs belong are identified. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * - Indexes are configured before you query logs. For more information, see [Create indexes](https://help.aliyun.com/document_detail/90732.html).
     * - Simple Log Service has limits on log queries. Design appropriate query and analytic statements and use appropriate query time range Settings. For more information, see [Limits on log queries](https://help.aliyun.com/document_detail/43772.html) and [Limits on log analysis](https://help.aliyun.com/document_detail/53608.html).
     * - The query parameter is a standard SQL query statement.
     * - The Logstore to be queried is specified in the FROM clause of the query statement. You can consider a Logstore as a table in SQL.
     * - You must specify the time range to query in the SQL condition. The time range is specified by __date__ (Timestamp type) or __time__ (Integer type, in seconds).
     * ### Authentication resources
     * The following table lists the authorization information for this API operation. You can add this information to the Action element of a RAM access policy statement to grant a Resource Access Management (RAM) user or RAM role the permissions to invoke this API operation.
     * |Action | Resource |
     * | :------------ | :------------ |
     * | `log:GetProjectLogs`  | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}`  |
     *
     * @param request - GetProjectLogsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetProjectLogsResponse
     *
     * @param string                $project
     * @param GetProjectLogsRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetProjectLogsResponse
     */
    public function getProjectLogsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->powerSql) {
            @$query['powerSql'] = $request->powerSql;
        }

        if (null !== $request->query) {
            @$query['query'] = $request->query;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetProjectLogs',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'array',
        ]);

        return GetProjectLogsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries logs in a specified project. This operation is a project-level SQL query operation.
     *
     * @remarks
     * ### Operation description
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     * An Alibaba Cloud account AccessKey pair has access permissions on all API operations, which poses high risks. We strongly recommend that you create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have the permissions to manage Simple Log Service Operation logs and the EPS resource. For more information, see [Create a Resource Access Management (RAM) user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name and region of the project to which the logs belong are identified. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * - Indexes are configured before you query logs. For more information, see [Create indexes](https://help.aliyun.com/document_detail/90732.html).
     * - Simple Log Service has limits on log queries. Design appropriate query and analytic statements and use appropriate query time range Settings. For more information, see [Limits on log queries](https://help.aliyun.com/document_detail/43772.html) and [Limits on log analysis](https://help.aliyun.com/document_detail/53608.html).
     * - The query parameter is a standard SQL query statement.
     * - The Logstore to be queried is specified in the FROM clause of the query statement. You can consider a Logstore as a table in SQL.
     * - You must specify the time range to query in the SQL condition. The time range is specified by __date__ (Timestamp type) or __time__ (Integer type, in seconds).
     * ### Authentication resources
     * The following table lists the authorization information for this API operation. You can add this information to the Action element of a RAM access policy statement to grant a Resource Access Management (RAM) user or RAM role the permissions to invoke this API operation.
     * |Action | Resource |
     * | :------------ | :------------ |
     * | `log:GetProjectLogs`  | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}`  |
     *
     * @param request - GetProjectLogsRequest
     *
     * @returns GetProjectLogsResponse
     *
     * @param string                $project
     * @param GetProjectLogsRequest $request
     *
     * @return GetProjectLogsResponse
     */
    public function getProjectLogs($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getProjectLogsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Performs a query for the access policy of a project.
     *
     * @remarks
     * ### Operation description
     * - The host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the host. For more information about the format, see [Host format in API requests](https://help.aliyun.com/document_detail/3181037.html).
     * - You have created and obtained an AccessKey pair. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions for all API operations, which poses high security risks. We strongly recommend that you create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have the required authorization to manage Simple Log Service resources, such as Operation logs and EPS resource settings. For more information, see [Create a Resource Access Management (RAM) user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name and region of the project whose logs you want to query. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetProjectPolicyResponse
     *
     * @param string         $project
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetProjectPolicyResponse
     */
    public function getProjectPolicyWithOptions($project, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetProjectPolicy',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/policy',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'string',
        ]);

        return GetProjectPolicyResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Performs a query for the access policy of a project.
     *
     * @remarks
     * ### Operation description
     * - The host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the host. For more information about the format, see [Host format in API requests](https://help.aliyun.com/document_detail/3181037.html).
     * - You have created and obtained an AccessKey pair. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions for all API operations, which poses high security risks. We strongly recommend that you create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have the required authorization to manage Simple Log Service resources, such as Operation logs and EPS resource settings. For more information, see [Create a Resource Access Management (RAM) user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name and region of the project whose logs you want to query. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     *
     * @returns GetProjectPolicyResponse
     *
     * @param string $project
     *
     * @return GetProjectPolicyResponse
     */
    public function getProjectPolicy($project)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getProjectPolicyWithOptions($project, $headers, $runtime);
    }

    /**
     * Retrieves a specified resource record.
     *
     * @param request - GetResourceRecordRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetResourceRecordResponse
     *
     * @param string                   $resourceName
     * @param string                   $recordId
     * @param GetResourceRecordRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetResourceRecordResponse
     */
    public function getResourceRecordWithOptions($resourceName, $recordId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->includeSystemRecords) {
            @$query['includeSystemRecords'] = $request->includeSystemRecords;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetResourceRecord',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/resources/' . $resourceName . '/records/' . $recordId . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetResourceRecordResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves a specified resource record.
     *
     * @param request - GetResourceRecordRequest
     *
     * @returns GetResourceRecordResponse
     *
     * @param string                   $resourceName
     * @param string                   $recordId
     * @param GetResourceRecordRequest $request
     *
     * @return GetResourceRecordResponse
     */
    public function getResourceRecord($resourceName, $recordId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getResourceRecordWithOptions($resourceName, $recordId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the S3 import task information.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetS3IngestionResponse
     *
     * @param string         $project
     * @param string         $s3IngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetS3IngestionResponse
     */
    public function getS3IngestionWithOptions($project, $s3IngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetS3Ingestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/s3ingestions/' . $s3IngestionName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetS3IngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the S3 import task information.
     *
     * @returns GetS3IngestionResponse
     *
     * @param string $project
     * @param string $s3IngestionName
     *
     * @return GetS3IngestionResponse
     */
    public function getS3Ingestion($project, $s3IngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getS3IngestionWithOptions($project, $s3IngestionName, $headers, $runtime);
    }

    /**
     * Queries a saved search.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - You can call the ListSavedSearch operation to query the name of a saved search.
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action               | Resource                                                                                 |
     * | :------------------- | :--------------------------------------------------------------------------------------- |
     * | `log:GetSavedSearch` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/savedsearch/{#SavedSearchName}` |
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSavedSearchResponse
     *
     * @param string         $project
     * @param string         $savedsearchName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetSavedSearchResponse
     */
    public function getSavedSearchWithOptions($project, $savedsearchName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetSavedSearch',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/savedsearches/' . $savedsearchName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSavedSearchResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries a saved search.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - You can call the ListSavedSearch operation to query the name of a saved search.
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action               | Resource                                                                                 |
     * | :------------------- | :--------------------------------------------------------------------------------------- |
     * | `log:GetSavedSearch` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/savedsearch/{#SavedSearchName}` |
     *
     * @returns GetSavedSearchResponse
     *
     * @param string $project
     * @param string $savedsearchName
     *
     * @return GetSavedSearchResponse
     */
    public function getSavedSearch($project, $savedsearchName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSavedSearchWithOptions($project, $savedsearchName, $headers, $runtime);
    }

    /**
     * Retrieves the specified scheduled query.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetScheduledSQLResponse
     *
     * @param string         $project
     * @param string         $scheduledSQLName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetScheduledSQLResponse
     */
    public function getScheduledSQLWithOptions($project, $scheduledSQLName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetScheduledSQL',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/scheduledsqls/' . $scheduledSQLName . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetScheduledSQLResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the specified scheduled query.
     *
     * @returns GetScheduledSQLResponse
     *
     * @param string $project
     * @param string $scheduledSQLName
     *
     * @return GetScheduledSQLResponse
     */
    public function getScheduledSQL($project, $scheduledSQLName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getScheduledSQLWithOptions($project, $scheduledSQLName, $headers, $runtime);
    }

    /**
     * Call the GetSlsService operation to retrieve the activation status of Simple Log Service. The endpoint must be China (Shanghai) or Singapore.
     *
     * @remarks
     * This operation requires an AccessKey pair. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * An AccessKey pair for an Alibaba Cloud account grants full access to all APIs. This poses a high security threat. Create and use a RAM user for API access or routine operations and maintenance (O\\&M). The RAM user must have permissions to operate Simple Log Service resources. For more information, see [Create and authorize a RAM user](https://help.aliyun.com/document_detail/47664.html).
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSlsServiceResponse
     *
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetSlsServiceResponse
     */
    public function getSlsServiceWithOptions($headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetSlsService',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/slsservice',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSlsServiceResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Call the GetSlsService operation to retrieve the activation status of Simple Log Service. The endpoint must be China (Shanghai) or Singapore.
     *
     * @remarks
     * This operation requires an AccessKey pair. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * An AccessKey pair for an Alibaba Cloud account grants full access to all APIs. This poses a high security threat. Create and use a RAM user for API access or routine operations and maintenance (O\\&M). The RAM user must have permissions to operate Simple Log Service resources. For more information, see [Create and authorize a RAM user](https://help.aliyun.com/document_detail/47664.html).
     *
     * @returns GetSlsServiceResponse
     *
     * @return GetSlsServiceResponse
     */
    public function getSlsService()
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSlsServiceWithOptions($headers, $runtime);
    }

    /**
     * Queries the internal generation status.
     *
     * @param request - GetSourceModelStatusRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSourceModelStatusResponse
     *
     * @param string                      $project
     * @param GetSourceModelStatusRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return GetSourceModelStatusResponse
     */
    public function getSourceModelStatusWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetSourceModelStatus',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/source-models/status',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetSourceModelStatusResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the internal generation status.
     *
     * @param request - GetSourceModelStatusRequest
     *
     * @returns GetSourceModelStatusResponse
     *
     * @param string                      $project
     * @param GetSourceModelStatusRequest $request
     *
     * @return GetSourceModelStatusResponse
     */
    public function getSourceModelStatus($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSourceModelStatusWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Gets information about the Dedicated SQL instance of a project, such as the number of compute units (CUs) and whether the Dedicated SQL instance is enabled by default. Before you call this operation, you must create a Dedicated SQL instance by calling the CreateSqlInstance or UpdateSqlInstance operation.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetSqlInstanceResponse
     *
     * @param string         $project
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetSqlInstanceResponse
     */
    public function getSqlInstanceWithOptions($project, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetSqlInstance',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/sqlinstance',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'array',
        ]);

        return GetSqlInstanceResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Gets information about the Dedicated SQL instance of a project, such as the number of compute units (CUs) and whether the Dedicated SQL instance is enabled by default. Before you call this operation, you must create a Dedicated SQL instance by calling the CreateSqlInstance or UpdateSqlInstance operation.
     *
     * @returns GetSqlInstanceResponse
     *
     * @param string $project
     *
     * @return GetSqlInstanceResponse
     */
    public function getSqlInstance($project)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getSqlInstanceWithOptions($project, $headers, $runtime);
    }

    /**
     * Queries the configuration of a specified storeview by name.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetStoreViewResponse
     *
     * @param string         $project
     * @param string         $name
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetStoreViewResponse
     */
    public function getStoreViewWithOptions($project, $name, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetStoreView',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/storeviews/' . $name . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetStoreViewResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the configuration of a specified storeview by name.
     *
     * @returns GetStoreViewResponse
     *
     * @param string $project
     * @param string $name
     *
     * @return GetStoreViewResponse
     */
    public function getStoreView($project, $name)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getStoreViewWithOptions($project, $name, $headers, $runtime);
    }

    /**
     * Queries the indexes of a storeview by name. Only storeviews of the Logstore type are supported.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetStoreViewIndexResponse
     *
     * @param string         $project
     * @param string         $name
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetStoreViewIndexResponse
     */
    public function getStoreViewIndexWithOptions($project, $name, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetStoreViewIndex',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/storeviews/' . $name . '/index',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetStoreViewIndexResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the indexes of a storeview by name. Only storeviews of the Logstore type are supported.
     *
     * @returns GetStoreViewIndexResponse
     *
     * @param string $project
     * @param string $name
     *
     * @return GetStoreViewIndexResponse
     */
    public function getStoreViewIndex($project, $name)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getStoreViewIndexWithOptions($project, $name, $headers, $runtime);
    }

    /**
     * Queries the basic information of a specific thread under a specified DataAgent, including the title, status, associated Simple Log Service resource, version number, and time.
     *
     * @remarks
     * A thread is a continuous conversation context of a DataAgent. This operation returns only the basic information of the thread, including the title, status, custom attributes, associated Simple Log Service resources, and creation and update times. To obtain the conversation content of the thread, call GetThreadData. If the thread does not exist or has been deleted, a 404 error is returned.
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
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/dataagents/' . $name . '/threads/' . $threadId . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetThreadResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the basic information of a specific thread under a specified DataAgent, including the title, status, associated Simple Log Service resource, version number, and time.
     *
     * @remarks
     * A thread is a continuous conversation context of a DataAgent. This operation returns only the basic information of the thread, including the title, status, custom attributes, associated Simple Log Service resources, and creation and update times. To obtain the conversation content of the thread, call GetThreadData. If the thread does not exist or has been deleted, a 404 error is returned.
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
     * Retrieves the conversation data of a specified thread and returns the messages generated in each turn in chronological order with pagination.
     *
     * @remarks
     * The session data is organized in the data array by conversation turn. Each element corresponds to a turn and contains the messages generated in that turn, along with the request ID and Tracing Analysis ID of the request that initiated the turn. The message structure is consistent with the messages returned in the stream of CreateChat. You can use callId and parentCallId to revert the execute hierarchy of the agent, use contents to obtain text content, use events to track node status changes, and use tools and agents to understand the execute procedure. For long sessions, use nextToken to read the data page by page.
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
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/dataagents/' . $name . '/threads/' . $threadId . '/data',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetThreadDataResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the conversation data of a specified thread and returns the messages generated in each turn in chronological order with pagination.
     *
     * @remarks
     * The session data is organized in the data array by conversation turn. Each element corresponds to a turn and contains the messages generated in that turn, along with the request ID and Tracing Analysis ID of the request that initiated the turn. The message structure is consistent with the messages returned in the stream of CreateChat. You can use callId and parentCallId to revert the execute hierarchy of the agent, use contents to obtain text content, use events to track node status changes, and use tools and agents to understand the execute procedure. For long sessions, use nextToken to read the data page by page.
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
     * Lists process-level configurations.
     *
     * @param request - ListAgentInstanceConfigsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAgentInstanceConfigsResponse
     *
     * @param ListAgentInstanceConfigsRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return ListAgentInstanceConfigsResponse
     */
    public function listAgentInstanceConfigsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->configType) {
            @$query['configType'] = $request->configType;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAgentInstanceConfigs',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/agentinstanceconfigs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAgentInstanceConfigsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists process-level configurations.
     *
     * @param request - ListAgentInstanceConfigsRequest
     *
     * @returns ListAgentInstanceConfigsResponse
     *
     * @param ListAgentInstanceConfigsRequest $request
     *
     * @return ListAgentInstanceConfigsResponse
     */
    public function listAgentInstanceConfigs($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAgentInstanceConfigsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the list of intelligent tools provided by the cloud-native observability platform, including Copilot-related capabilities for various observability services.
     *
     * @remarks
     * The endpoint for this API operation can only be China (Shanghai) or Singapore.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAiToolsResponse
     *
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ListAiToolsResponse
     */
    public function listAiToolsWithOptions($headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListAiTools',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/tool/list',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'array',
        ]);

        return ListAiToolsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves the list of intelligent tools provided by the cloud-native observability platform, including Copilot-related capabilities for various observability services.
     *
     * @remarks
     * The endpoint for this API operation can only be China (Shanghai) or Singapore.
     *
     * @returns ListAiToolsResponse
     *
     * @return ListAiToolsResponse
     */
    public function listAiTools()
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAiToolsWithOptions($headers, $runtime);
    }

    /**
     * Lists the alert rules in a specified project.
     *
     * @param request - ListAlertsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAlertsResponse
     *
     * @param string            $project
     * @param ListAlertsRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return ListAlertsResponse
     */
    public function listAlertsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->logstore) {
            @$query['logstore'] = $request->logstore;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAlerts',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alerts',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAlertsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists the alert rules in a specified project.
     *
     * @param request - ListAlertsRequest
     *
     * @returns ListAlertsResponse
     *
     * @param string            $project
     * @param ListAlertsRequest $request
     *
     * @return ListAlertsResponse
     */
    public function listAlerts($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAlertsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists all data in centralized data storage.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @param request - ListAnnotationDataRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAnnotationDataResponse
     *
     * @param string                    $datasetId
     * @param ListAnnotationDataRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListAnnotationDataResponse
     */
    public function listAnnotationDataWithOptions($datasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAnnotationData',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/annotationdataset/' . $datasetId . '/annotationdata',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAnnotationDataResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists all data in centralized data storage.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @param request - ListAnnotationDataRequest
     *
     * @returns ListAnnotationDataResponse
     *
     * @param string                    $datasetId
     * @param ListAnnotationDataRequest $request
     *
     * @return ListAnnotationDataResponse
     */
    public function listAnnotationData($datasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAnnotationDataWithOptions($datasetId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of dataset structs.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @param request - ListAnnotationDataSetsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAnnotationDataSetsResponse
     *
     * @param ListAnnotationDataSetsRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ListAnnotationDataSetsResponse
     */
    public function listAnnotationDataSetsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAnnotationDataSets',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/annotationdataset',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAnnotationDataSetsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves a list of dataset structs.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @param request - ListAnnotationDataSetsRequest
     *
     * @returns ListAnnotationDataSetsResponse
     *
     * @param ListAnnotationDataSetsRequest $request
     *
     * @return ListAnnotationDataSetsResponse
     */
    public function listAnnotationDataSets($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAnnotationDataSetsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of tag tables.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @param request - ListAnnotationLabelsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAnnotationLabelsResponse
     *
     * @param ListAnnotationLabelsRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListAnnotationLabelsResponse
     */
    public function listAnnotationLabelsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAnnotationLabels',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/annotationlabel',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAnnotationLabelsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves a list of tag tables.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @param request - ListAnnotationLabelsRequest
     *
     * @returns ListAnnotationLabelsResponse
     *
     * @param ListAnnotationLabelsRequest $request
     *
     * @return ListAnnotationLabelsResponse
     */
    public function listAnnotationLabels($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAnnotationLabelsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries all API keys and their details in a specified project.
     *
     * @remarks
     * ## Request description
     * - You can use the `allowedStore` parameter to filter the returned API keys and return only the API keys that are allowed to write to a specified Logstore or Metricstore.
     * - If you do not specify the `allowedStore` parameter, all API keys in the project are returned.
     * - The `log:ListApiKeys` permission is considered a sensitive permission and must be granted with caution.
     *
     * @param request - ListApiKeysRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListApiKeysResponse
     *
     * @param string             $project
     * @param ListApiKeysRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListApiKeysResponse
     */
    public function listApiKeysWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->allowedStore) {
            @$query['allowedStore'] = $request->allowedStore;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListApiKeys',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/apikeys',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListApiKeysResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries all API keys and their details in a specified project.
     *
     * @remarks
     * ## Request description
     * - You can use the `allowedStore` parameter to filter the returned API keys and return only the API keys that are allowed to write to a specified Logstore or Metricstore.
     * - If you do not specify the `allowedStore` parameter, all API keys in the project are returned.
     * - The `log:ListApiKeys` permission is considered a sensitive permission and must be granted with caution.
     *
     * @param request - ListApiKeysRequest
     *
     * @returns ListApiKeysResponse
     *
     * @param string             $project
     * @param ListApiKeysRequest $request
     *
     * @return ListApiKeysResponse
     */
    public function listApiKeys($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listApiKeysWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists Azure Blob import jobs.
     *
     * @param request - ListAzureBlobIngestionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListAzureBlobIngestionResponse
     *
     * @param string                        $project
     * @param ListAzureBlobIngestionRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ListAzureBlobIngestionResponse
     */
    public function listAzureBlobIngestionWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->logstore) {
            @$query['logstore'] = $request->logstore;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListAzureBlobIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/azureblobingestions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListAzureBlobIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists Azure Blob import jobs.
     *
     * @param request - ListAzureBlobIngestionRequest
     *
     * @returns ListAzureBlobIngestionResponse
     *
     * @param string                        $project
     * @param ListAzureBlobIngestionRequest $request
     *
     * @return ListAzureBlobIngestionResponse
     */
    public function listAzureBlobIngestion($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listAzureBlobIngestionWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Queries the custom domain names bound to a project.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - This operation is part of the upgraded custom domain name feature and is being gradually rolled out across regions. Refer to the console for actual availability.
     * - This operation returns all custom domain names bound to the current project and the metadata of their hosted HTTPS certificates. The default upper limit is 10 per project. The response body is a JSON array. If no custom domain names are bound, an empty array `[]` is returned.
     * - If a custom domain name does not host an HTTPS certificate, the corresponding record does not contain the `certificate` field. This operation returns only certificate metadata and does not return the plaintext or ciphertext of the private key.
     *
     * @param request - ListCnameRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCnameResponse
     *
     * @param string           $project
     * @param ListCnameRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return ListCnameResponse
     */
    public function listCnameWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListCname',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/cname',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'array',
        ]);

        return ListCnameResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the custom domain names bound to a project.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - This operation is part of the upgraded custom domain name feature and is being gradually rolled out across regions. Refer to the console for actual availability.
     * - This operation returns all custom domain names bound to the current project and the metadata of their hosted HTTPS certificates. The default upper limit is 10 per project. The response body is a JSON array. If no custom domain names are bound, an empty array `[]` is returned.
     * - If a custom domain name does not host an HTTPS certificate, the corresponding record does not contain the `certificate` field. This operation returns only certificate metadata and does not return the plaintext or ciphertext of the private key.
     *
     * @param request - ListCnameRequest
     *
     * @returns ListCnameResponse
     *
     * @param string           $project
     * @param ListCnameRequest $request
     *
     * @return ListCnameResponse
     */
    public function listCname($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listCnameWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists the collection rules for cloud service log collection.
     *
     * @remarks
     * This operation is available only at the following service endpoints: China (Shanghai), Singapore, and cn-heyuan-acdr-1 (Heyuan Chinese Automotive Compliance Cloud).
     *
     * @param request - ListCollectionPoliciesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCollectionPoliciesResponse
     *
     * @param ListCollectionPoliciesRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ListCollectionPoliciesResponse
     */
    public function listCollectionPoliciesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->centralProject) {
            @$query['centralProject'] = $request->centralProject;
        }

        if (null !== $request->dataCode) {
            @$query['dataCode'] = $request->dataCode;
        }

        if (null !== $request->instanceId) {
            @$query['instanceId'] = $request->instanceId;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->policyName) {
            @$query['policyName'] = $request->policyName;
        }

        if (null !== $request->productCode) {
            @$query['productCode'] = $request->productCode;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCollectionPolicies',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/collectionpolicy',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListCollectionPoliciesResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists the collection rules for cloud service log collection.
     *
     * @remarks
     * This operation is available only at the following service endpoints: China (Shanghai), Singapore, and cn-heyuan-acdr-1 (Heyuan Chinese Automotive Compliance Cloud).
     *
     * @param request - ListCollectionPoliciesRequest
     *
     * @returns ListCollectionPoliciesResponse
     *
     * @param ListCollectionPoliciesRequest $request
     *
     * @return ListCollectionPoliciesResponse
     */
    public function listCollectionPolicies($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listCollectionPoliciesWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries all Logtail configurations in a project.
     *
     * @remarks
     * ### [](#)Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a RAM user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param request - ListConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListConfigResponse
     *
     * @param string            $project
     * @param ListConfigRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return ListConfigResponse
     */
    public function listConfigWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->configName) {
            @$query['configName'] = $request->configName;
        }

        if (null !== $request->logstoreName) {
            @$query['logstoreName'] = $request->logstoreName;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListConfig',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/configs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListConfigResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries all Logtail configurations in a project.
     *
     * @remarks
     * ### [](#)Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a RAM user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param request - ListConfigRequest
     *
     * @returns ListConfigResponse
     *
     * @param string            $project
     * @param ListConfigRequest $request
     *
     * @return ListConfigResponse
     */
    public function listConfig($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listConfigWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of consume processors that match the specified parameters.
     *
     * @param request - ListConsumeProcessorsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListConsumeProcessorsResponse
     *
     * @param string                       $project
     * @param ListConsumeProcessorsRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListConsumeProcessorsResponse
     */
    public function listConsumeProcessorsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->displayName) {
            @$query['displayName'] = $request->displayName;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->processorName) {
            @$query['processorName'] = $request->processorName;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListConsumeProcessors',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/consumeprocessors',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListConsumeProcessorsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves a list of consume processors that match the specified parameters.
     *
     * @param request - ListConsumeProcessorsRequest
     *
     * @returns ListConsumeProcessorsResponse
     *
     * @param string                       $project
     * @param ListConsumeProcessorsRequest $request
     *
     * @return ListConsumeProcessorsResponse
     */
    public function listConsumeProcessors($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listConsumeProcessorsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Queries all consumer groups of a specified Logstore.
     *
     * @remarks
     * ### Operation description
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high risks. Create and use a Resource Access Management (RAM) user to invoke API operations or perform routine O&M. The Resource Access Management (RAM) user must have permissions to manage the Simple Log Service EPS resource and Operation logs. For more information, see [Create a Resource Access Management (RAM) user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name of the project to which the logs you want to query belong, the region, and the name of the Logstore are determined. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * ### Authentication resources
     * The following table lists the authorization information of the API operation. You can add the information to the Action element of a RAM access policy statement to grant a Resource Access Management (RAM) user or a RAM role the permissions to invoke this API operation.
     * |Action | Resource |
     * | :------------ | :------------ |
     * | `log:ListConsumerGroup` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}/consumergroup/*` |
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListConsumerGroupResponse
     *
     * @param string         $project
     * @param string         $logstore
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ListConsumerGroupResponse
     */
    public function listConsumerGroupWithOptions($project, $logstore, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListConsumerGroup',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/consumergroups',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'array',
        ]);

        return ListConsumerGroupResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries all consumer groups of a specified Logstore.
     *
     * @remarks
     * ### Operation description
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high risks. Create and use a Resource Access Management (RAM) user to invoke API operations or perform routine O&M. The Resource Access Management (RAM) user must have permissions to manage the Simple Log Service EPS resource and Operation logs. For more information, see [Create a Resource Access Management (RAM) user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name of the project to which the logs you want to query belong, the region, and the name of the Logstore are determined. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * ### Authentication resources
     * The following table lists the authorization information of the API operation. You can add the information to the Action element of a RAM access policy statement to grant a Resource Access Management (RAM) user or a RAM role the permissions to invoke this API operation.
     * |Action | Resource |
     * | :------------ | :------------ |
     * | `log:ListConsumerGroup` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}/consumergroup/*` |
     *
     * @returns ListConsumerGroupResponse
     *
     * @param string $project
     * @param string $logstore
     *
     * @return ListConsumerGroupResponse
     */
    public function listConsumerGroup($project, $logstore)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listConsumerGroupWithOptions($project, $logstore, $headers, $runtime);
    }

    /**
     * Lists semantic models.
     *
     * @remarks
     * ## Request description
     * - This operation queries ContextModel resources under the current account and returns them in descending order of update time.
     * - Three types of filters are supported and can be combined (AND relationship): fuzzy filter by name (`name`), fuzzy filter by name, display name, or description (`keyword`), and exact reverse lookup by referenced project (`projectName`).
     * - The pagination parameter `page` starts from 1. If `page` or `size` exceeds the valid range, the server truncates it to the boundary value without returning an error.
     *
     * @param request - ListContextModelsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListContextModelsResponse
     *
     * @param ListContextModelsRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListContextModelsResponse
     */
    public function listContextModelsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->keyword) {
            @$query['keyword'] = $request->keyword;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->page) {
            @$query['page'] = $request->page;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListContextModels',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/context-models',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListContextModelsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists semantic models.
     *
     * @remarks
     * ## Request description
     * - This operation queries ContextModel resources under the current account and returns them in descending order of update time.
     * - Three types of filters are supported and can be combined (AND relationship): fuzzy filter by name (`name`), fuzzy filter by name, display name, or description (`keyword`), and exact reverse lookup by referenced project (`projectName`).
     * - The pagination parameter `page` starts from 1. If `page` or `size` exceeds the valid range, the server truncates it to the boundary value without returning an error.
     *
     * @param request - ListContextModelsRequest
     *
     * @returns ListContextModelsResponse
     *
     * @param ListContextModelsRequest $request
     *
     * @return ListContextModelsResponse
     */
    public function listContextModels($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listContextModelsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries dashboards.
     *
     * @remarks
     * ### Operation description
     * - The Host in the request syntax consists of the Project name and the Simple Log Service endpoint. You must specify the Project in the Host.
     * - An AccessKey pair has been created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     *  An Alibaba Cloud account AccessKey pair has access permissions on all API operations, which poses high security risks. We strongly recommend that you create and use a Resource Access Management (RAM) user for API access or routine O&M. The RAM user must have permissions to operate Simple Log Service EPS resources. For more information, see [Create a RAM user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have determined the name and region of the Project to which the logs you want to query belong. For information about how to query this information, see [Manage a Project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param tmpReq - ListDashboardRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDashboardResponse
     *
     * @param string               $project
     * @param ListDashboardRequest $tmpReq
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListDashboardResponse
     */
    public function listDashboardWithOptions($project, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $request = new ListDashboardShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'tags', 'json');
        }

        $query = [];
        if (null !== $request->dashboardName) {
            @$query['dashboardName'] = $request->dashboardName;
        }

        if (null !== $request->displayName) {
            @$query['displayName'] = $request->displayName;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        if (null !== $request->tagsShrink) {
            @$query['tags'] = $request->tagsShrink;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDashboard',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/dashboards',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDashboardResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries dashboards.
     *
     * @remarks
     * ### Operation description
     * - The Host in the request syntax consists of the Project name and the Simple Log Service endpoint. You must specify the Project in the Host.
     * - An AccessKey pair has been created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     *  An Alibaba Cloud account AccessKey pair has access permissions on all API operations, which poses high security risks. We strongly recommend that you create and use a Resource Access Management (RAM) user for API access or routine O&M. The RAM user must have permissions to operate Simple Log Service EPS resources. For more information, see [Create a RAM user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have determined the name and region of the Project to which the logs you want to query belong. For information about how to query this information, see [Manage a Project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param request - ListDashboardRequest
     *
     * @returns ListDashboardResponse
     *
     * @param string               $project
     * @param ListDashboardRequest $request
     *
     * @return ListDashboardResponse
     */
    public function listDashboard($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDashboardWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Queries the DataAgents under the current account, supports fuzzy filtering by keyword, and returns paginated results sorted by creation time in descending order.
     *
     * @remarks
     * ## Filtering
     * - The keyword parameter performs case-insensitive substring matching against the name, display name, or description. The % and _ characters in the search term are treated as literals, not wildcards.
     * ## Sorting and pagination
     * - Results are sorted by creation time in descending order.
     * - Pagination uses the nextToken cursor. Pass the nextToken returned in the previous response to retrieve the next page. If the response does not contain a nextToken, there are no more pages. This value is an opaque string. Do not parse or construct it.
     * - If maxResults exceeds the valid range, the server silently truncates it to the boundary value without returning an error.
     *
     * @param request - ListDataAgentsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDataAgentsResponse
     *
     * @param ListDataAgentsRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ListDataAgentsResponse
     */
    public function listDataAgentsWithOptions($request, $headers, $runtime)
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

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDataAgents',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/dataagents',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDataAgentsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the DataAgents under the current account, supports fuzzy filtering by keyword, and returns paginated results sorted by creation time in descending order.
     *
     * @remarks
     * ## Filtering
     * - The keyword parameter performs case-insensitive substring matching against the name, display name, or description. The % and _ characters in the search term are treated as literals, not wildcards.
     * ## Sorting and pagination
     * - Results are sorted by creation time in descending order.
     * - Pagination uses the nextToken cursor. Pass the nextToken returned in the previous response to retrieve the next page. If the response does not contain a nextToken, there are no more pages. This value is an opaque string. Do not parse or construct it.
     * - If maxResults exceeds the valid range, the server silently truncates it to the boundary value without returning an error.
     *
     * @param request - ListDataAgentsRequest
     *
     * @returns ListDataAgentsResponse
     *
     * @param ListDataAgentsRequest $request
     *
     * @return ListDataAgentsResponse
     */
    public function listDataAgents($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDataAgentsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the custom domain names that are bound to projects.
     *
     * @remarks
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - Only one custom domain name can be bound to each project.
     *
     * @param request - ListDomainsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDomainsResponse
     *
     * @param string             $project
     * @param ListDomainsRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListDomainsResponse
     */
    public function listDomainsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->domainName) {
            @$query['domainName'] = $request->domainName;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDomains',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/domains',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDomainsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the custom domain names that are bound to projects.
     *
     * @remarks
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - Only one custom domain name can be bound to each project.
     *
     * @param request - ListDomainsRequest
     *
     * @returns ListDomainsResponse
     *
     * @param string             $project
     * @param ListDomainsRequest $request
     *
     * @return ListDomainsResponse
     */
    public function listDomains($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDomainsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists the log download tasks in a specified project.
     *
     * @param request - ListDownloadJobsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDownloadJobsResponse
     *
     * @param string                  $project
     * @param ListDownloadJobsRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListDownloadJobsResponse
     */
    public function listDownloadJobsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->logstore) {
            @$query['logstore'] = $request->logstore;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDownloadJobs',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/downloadjobs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDownloadJobsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists the log download tasks in a specified project.
     *
     * @param request - ListDownloadJobsRequest
     *
     * @returns ListDownloadJobsResponse
     *
     * @param string                  $project
     * @param ListDownloadJobsRequest $request
     *
     * @return ListDownloadJobsResponse
     */
    public function listDownloadJobs($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDownloadJobsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists the data transformation jobs in a project.
     *
     * @param request - ListETLsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListETLsResponse
     *
     * @param string          $project
     * @param ListETLsRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return ListETLsResponse
     */
    public function listETLsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->logstore) {
            @$query['logstore'] = $request->logstore;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListETLs',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/etls',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListETLsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists the data transformation jobs in a project.
     *
     * @param request - ListETLsRequest
     *
     * @returns ListETLsResponse
     *
     * @param string          $project
     * @param ListETLsRequest $request
     *
     * @return ListETLsResponse
     */
    public function listETLs($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listETLsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists ES/OpenSearch import tasks.
     *
     * @param request - ListElasticsearchIngestionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListElasticsearchIngestionsResponse
     *
     * @param string                             $project
     * @param ListElasticsearchIngestionsRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return ListElasticsearchIngestionsResponse
     */
    public function listElasticsearchIngestionsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->logstore) {
            @$query['logstore'] = $request->logstore;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListElasticsearchIngestions',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/elasticsearchingestions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListElasticsearchIngestionsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists ES/OpenSearch import tasks.
     *
     * @param request - ListElasticsearchIngestionsRequest
     *
     * @returns ListElasticsearchIngestionsResponse
     *
     * @param string                             $project
     * @param ListElasticsearchIngestionsRequest $request
     *
     * @return ListElasticsearchIngestionsResponse
     */
    public function listElasticsearchIngestions($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listElasticsearchIngestionsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists GCP Cloud Storage file import tasks.
     *
     * @param request - ListGCSIngestionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListGCSIngestionsResponse
     *
     * @param string                   $project
     * @param ListGCSIngestionsRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListGCSIngestionsResponse
     */
    public function listGCSIngestionsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->logstore) {
            @$query['logstore'] = $request->logstore;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListGCSIngestions',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/gcsingestions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListGCSIngestionsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists GCP Cloud Storage file import tasks.
     *
     * @param request - ListGCSIngestionsRequest
     *
     * @returns ListGCSIngestionsResponse
     *
     * @param string                   $project
     * @param ListGCSIngestionsRequest $request
     *
     * @return ListGCSIngestionsResponse
     */
    public function listGCSIngestions($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listGCSIngestionsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists ingest processors that meet the specified conditions.
     *
     * @param request - ListIngestProcessorsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListIngestProcessorsResponse
     *
     * @param string                      $project
     * @param ListIngestProcessorsRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListIngestProcessorsResponse
     */
    public function listIngestProcessorsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->displayName) {
            @$query['displayName'] = $request->displayName;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->processorName) {
            @$query['processorName'] = $request->processorName;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListIngestProcessors',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ingestprocessors',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListIngestProcessorsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists ingest processors that meet the specified conditions.
     *
     * @param request - ListIngestProcessorsRequest
     *
     * @returns ListIngestProcessorsResponse
     *
     * @param string                      $project
     * @param ListIngestProcessorsRequest $request
     *
     * @return ListIngestProcessorsResponse
     */
    public function listIngestProcessors($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listIngestProcessorsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of job instances.
     *
     * @remarks
     * ## 请求说明
     * - 该接口支持通过`projectName`和`jobName`路径参数来定位具体的项目与作业。
     * - 可选查询参数包括：`callerOwner`, `state`, `offset`, `size`, `start`, `end`，用于进一步过滤或分页结果集。
     * - `offset` 和 `size` 参数用于控制返回结果的数量及起始位置，实现分页功能。
     * - `start` 和 `end` 参数允许用户按时间范围筛选实例记录。
     * - 调用者可以通过设置`state`参数来过滤特定状态下的作业实例。
     *
     * @param request - ListJobInstancesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListJobInstancesResponse
     *
     * @param string                  $project
     * @param string                  $jobName
     * @param ListJobInstancesRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListJobInstancesResponse
     */
    public function listJobInstancesWithOptions($project, $jobName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->callerOwner) {
            @$query['callerOwner'] = $request->callerOwner;
        }

        if (null !== $request->end) {
            @$query['end'] = $request->end;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        if (null !== $request->start) {
            @$query['start'] = $request->start;
        }

        if (null !== $request->state) {
            @$query['state'] = $request->state;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListJobInstances',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/jobs/' . $jobName . '/jobinstances',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListJobInstancesResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves a list of job instances.
     *
     * @remarks
     * ## 请求说明
     * - 该接口支持通过`projectName`和`jobName`路径参数来定位具体的项目与作业。
     * - 可选查询参数包括：`callerOwner`, `state`, `offset`, `size`, `start`, `end`，用于进一步过滤或分页结果集。
     * - `offset` 和 `size` 参数用于控制返回结果的数量及起始位置，实现分页功能。
     * - `start` 和 `end` 参数允许用户按时间范围筛选实例记录。
     * - 调用者可以通过设置`state`参数来过滤特定状态下的作业实例。
     *
     * @param request - ListJobInstancesRequest
     *
     * @returns ListJobInstancesResponse
     *
     * @param string                  $project
     * @param string                  $jobName
     * @param ListJobInstancesRequest $request
     *
     * @return ListJobInstancesResponse
     */
    public function listJobInstances($project, $jobName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listJobInstancesWithOptions($project, $jobName, $request, $headers, $runtime);
    }

    /**
     * Queries all Logstores or Logstores that match specific conditions in a project.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a RAM user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action              | Resource                                                             |
     * | :------------------ | :------------------------------------------------------------------- |
     * | `log:ListLogStores` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/*` |
     *
     * @param request - ListLogStoresRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListLogStoresResponse
     *
     * @param string               $project
     * @param ListLogStoresRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListLogStoresResponse
     */
    public function listLogStoresWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->logstoreName) {
            @$query['logstoreName'] = $request->logstoreName;
        }

        if (null !== $request->mode) {
            @$query['mode'] = $request->mode;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        if (null !== $request->telemetryType) {
            @$query['telemetryType'] = $request->telemetryType;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListLogStores',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListLogStoresResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries all Logstores or Logstores that match specific conditions in a project.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a RAM user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action              | Resource                                                             |
     * | :------------------ | :------------------------------------------------------------------- |
     * | `log:ListLogStores` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/*` |
     *
     * @param request - ListLogStoresRequest
     *
     * @returns ListLogStoresResponse
     *
     * @param string               $project
     * @param ListLogStoresRequest $request
     *
     * @return ListLogStoresResponse
     */
    public function listLogStores($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listLogStoresWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists the names of Logtail pipeline configurations that meet specified conditions.
     *
     * @param request - ListLogtailPipelineConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListLogtailPipelineConfigResponse
     *
     * @param string                           $project
     * @param ListLogtailPipelineConfigRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return ListLogtailPipelineConfigResponse
     */
    public function listLogtailPipelineConfigWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->configName) {
            @$query['configName'] = $request->configName;
        }

        if (null !== $request->configType) {
            @$query['configType'] = $request->configType;
        }

        if (null !== $request->logstoreName) {
            @$query['logstoreName'] = $request->logstoreName;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListLogtailPipelineConfig',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/pipelineconfigs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListLogtailPipelineConfigResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists the names of Logtail pipeline configurations that meet specified conditions.
     *
     * @param request - ListLogtailPipelineConfigRequest
     *
     * @returns ListLogtailPipelineConfigResponse
     *
     * @param string                           $project
     * @param ListLogtailPipelineConfigRequest $request
     *
     * @return ListLogtailPipelineConfigResponse
     */
    public function listLogtailPipelineConfig($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listLogtailPipelineConfigWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Queries the machine groups of a project.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @param request - ListMachineGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMachineGroupResponse
     *
     * @param string                  $project
     * @param ListMachineGroupRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListMachineGroupResponse
     */
    public function listMachineGroupWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->groupName) {
            @$query['groupName'] = $request->groupName;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMachineGroup',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/machinegroups',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMachineGroupResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the machine groups of a project.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @param request - ListMachineGroupRequest
     *
     * @returns ListMachineGroupResponse
     *
     * @param string                  $project
     * @param ListMachineGroupRequest $request
     *
     * @return ListMachineGroupResponse
     */
    public function listMachineGroup($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMachineGroupWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists the machines that are connected to Simple Log Service in a specified machine group.
     *
     * @remarks
     * The Host consists of a project name and a Simple Log Service endpoint. You must specify the project in the Host.
     *
     * @param request - ListMachinesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMachinesResponse
     *
     * @param string              $project
     * @param string              $machineGroup
     * @param ListMachinesRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListMachinesResponse
     */
    public function listMachinesWithOptions($project, $machineGroup, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMachines',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/machinegroups/' . $machineGroup . '/machines',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMachinesResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists the machines that are connected to Simple Log Service in a specified machine group.
     *
     * @remarks
     * The Host consists of a project name and a Simple Log Service endpoint. You must specify the project in the Host.
     *
     * @param request - ListMachinesRequest
     *
     * @returns ListMachinesResponse
     *
     * @param string              $project
     * @param string              $machineGroup
     * @param ListMachinesRequest $request
     *
     * @return ListMachinesResponse
     */
    public function listMachines($project, $machineGroup, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMachinesWithOptions($project, $machineGroup, $request, $headers, $runtime);
    }

    /**
     * Lists materialized views.
     *
     * @param request - ListMaterializedViewsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMaterializedViewsResponse
     *
     * @param string                       $project
     * @param ListMaterializedViewsRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListMaterializedViewsResponse
     */
    public function listMaterializedViewsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMaterializedViews',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/materializedviews',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMaterializedViewsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists materialized views.
     *
     * @param request - ListMaterializedViewsRequest
     *
     * @returns ListMaterializedViewsResponse
     *
     * @param string                       $project
     * @param ListMaterializedViewsRequest $request
     *
     * @return ListMaterializedViewsResponse
     */
    public function listMaterializedViews($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMaterializedViewsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists MaxCompute data shipping jobs.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have access permissions to manage the Simple Log Service EPS resource and Operation logs. For more information, see [Create a Resource Access Management (RAM) user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name and region of the project to which the logs you want to query belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param request - ListMaxComputeExportsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMaxComputeExportsResponse
     *
     * @param string                       $project
     * @param ListMaxComputeExportsRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListMaxComputeExportsResponse
     */
    public function listMaxComputeExportsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->logstore) {
            @$query['logstore'] = $request->logstore;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMaxComputeExports',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/maxcomputeexports',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMaxComputeExportsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists MaxCompute data shipping jobs.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have access permissions to manage the Simple Log Service EPS resource and Operation logs. For more information, see [Create a Resource Access Management (RAM) user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name and region of the project to which the logs you want to query belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param request - ListMaxComputeExportsRequest
     *
     * @returns ListMaxComputeExportsResponse
     *
     * @param string                       $project
     * @param ListMaxComputeExportsRequest $request
     *
     * @return ListMaxComputeExportsResponse
     */
    public function listMaxComputeExports($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMaxComputeExportsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Queries the list of Metricstores in a project. You can use fuzzy search to query the Metricstores by Metricstore name.
     *
     * @remarks
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query metric data is obtained. The information includes the name of the project to which the metric data belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param request - ListMetricStoresRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMetricStoresResponse
     *
     * @param string                  $project
     * @param ListMetricStoresRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListMetricStoresResponse
     */
    public function listMetricStoresWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->mode) {
            @$query['mode'] = $request->mode;
        }

        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMetricStores',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/metricstores',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'none',
            'bodyType' => 'json',
        ]);

        return ListMetricStoresResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the list of Metricstores in a project. You can use fuzzy search to query the Metricstores by Metricstore name.
     *
     * @remarks
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query metric data is obtained. The information includes the name of the project to which the metric data belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param request - ListMetricStoresRequest
     *
     * @returns ListMetricStoresResponse
     *
     * @param string                  $project
     * @param ListMetricStoresRequest $request
     *
     * @return ListMetricStoresResponse
     */
    public function listMetricStores($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMetricStoresWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists resource records using nextToken.
     *
     * @param request - ListNextResourceRecordRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListNextResourceRecordResponse
     *
     * @param string                        $resourceName
     * @param ListNextResourceRecordRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return ListNextResourceRecordResponse
     */
    public function listNextResourceRecordWithOptions($resourceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ids) {
            @$query['ids'] = $request->ids;
        }

        if (null !== $request->includeSystemRecords) {
            @$query['includeSystemRecords'] = $request->includeSystemRecords;
        }

        if (null !== $request->jsonFilterAcc) {
            @$query['jsonFilterAcc'] = $request->jsonFilterAcc;
        }

        if (null !== $request->jsonPath) {
            @$query['jsonPath'] = $request->jsonPath;
        }

        if (null !== $request->jsonPathValue) {
            @$query['jsonPathValue'] = $request->jsonPathValue;
        }

        if (null !== $request->maxResults) {
            @$query['maxResults'] = $request->maxResults;
        }

        if (null !== $request->nextToken) {
            @$query['nextToken'] = $request->nextToken;
        }

        if (null !== $request->reverse) {
            @$query['reverse'] = $request->reverse;
        }

        if (null !== $request->search) {
            @$query['search'] = $request->search;
        }

        if (null !== $request->sjson) {
            @$query['sjson'] = $request->sjson;
        }

        if (null !== $request->tag) {
            @$query['tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListNextResourceRecord',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/resources/' . $resourceName . '/next_records',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListNextResourceRecordResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists resource records using nextToken.
     *
     * @param request - ListNextResourceRecordRequest
     *
     * @returns ListNextResourceRecordResponse
     *
     * @param string                        $resourceName
     * @param ListNextResourceRecordRequest $request
     *
     * @return ListNextResourceRecordResponse
     */
    public function listNextResourceRecord($resourceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listNextResourceRecordWithOptions($resourceName, $request, $headers, $runtime);
    }

    /**
     * Lists the OSS data shipping jobs under a specified project.
     *
     * @param request - ListOSSExportsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOSSExportsResponse
     *
     * @param string                $project
     * @param ListOSSExportsRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ListOSSExportsResponse
     */
    public function listOSSExportsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->logstore) {
            @$query['logstore'] = $request->logstore;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOSSExports',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ossexports',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListOSSExportsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists the OSS data shipping jobs under a specified project.
     *
     * @param request - ListOSSExportsRequest
     *
     * @returns ListOSSExportsResponse
     *
     * @param string                $project
     * @param ListOSSExportsRequest $request
     *
     * @return ListOSSExportsResponse
     */
    public function listOSSExports($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listOSSExportsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists the OSS-HDFS data shipping jobs in a specified project.
     *
     * @param request - ListOSSHDFSExportsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOSSHDFSExportsResponse
     *
     * @param string                    $project
     * @param ListOSSHDFSExportsRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListOSSHDFSExportsResponse
     */
    public function listOSSHDFSExportsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->logstore) {
            @$query['logstore'] = $request->logstore;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOSSHDFSExports',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/osshdfsexports',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListOSSHDFSExportsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists the OSS-HDFS data shipping jobs in a specified project.
     *
     * @param request - ListOSSHDFSExportsRequest
     *
     * @returns ListOSSHDFSExportsResponse
     *
     * @param string                    $project
     * @param ListOSSHDFSExportsRequest $request
     *
     * @return ListOSSHDFSExportsResponse
     */
    public function listOSSHDFSExports($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listOSSHDFSExportsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists the OSS import jobs in a specified project.
     *
     * @param request - ListOSSIngestionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListOSSIngestionsResponse
     *
     * @param string                   $project
     * @param ListOSSIngestionsRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListOSSIngestionsResponse
     */
    public function listOSSIngestionsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->logstore) {
            @$query['logstore'] = $request->logstore;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListOSSIngestions',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ossingestions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListOSSIngestionsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists the OSS import jobs in a specified project.
     *
     * @param request - ListOSSIngestionsRequest
     *
     * @returns ListOSSIngestionsResponse
     *
     * @param string                   $project
     * @param ListOSSIngestionsRequest $request
     *
     * @return ListOSSIngestionsResponse
     */
    public function listOSSIngestions($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listOSSIngestionsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists the projects that meet the specified conditions.
     *
     * @remarks
     * ### Operation description
     * The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     *
     * @param request - ListProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListProjectResponse
     *
     * @param ListProjectRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListProjectResponse
     */
    public function listProjectWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->description) {
            @$query['description'] = $request->description;
        }

        if (null !== $request->fetchQuota) {
            @$query['fetchQuota'] = $request->fetchQuota;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->resourceGroupId) {
            @$query['resourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListProject',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListProjectResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists the projects that meet the specified conditions.
     *
     * @remarks
     * ### Operation description
     * The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     *
     * @param request - ListProjectRequest
     *
     * @returns ListProjectResponse
     *
     * @param ListProjectRequest $request
     *
     * @return ListProjectResponse
     */
    public function listProject($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listProjectWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists resource records by offset and size.
     *
     * @param request - ListResourceRecordRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListResourceRecordResponse
     *
     * @param string                    $resourceName
     * @param ListResourceRecordRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListResourceRecordResponse
     */
    public function listResourceRecordWithOptions($resourceName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->ids) {
            @$query['ids'] = $request->ids;
        }

        if (null !== $request->includeSystemRecords) {
            @$query['includeSystemRecords'] = $request->includeSystemRecords;
        }

        if (null !== $request->jsonFilterAcc) {
            @$query['jsonFilterAcc'] = $request->jsonFilterAcc;
        }

        if (null !== $request->jsonPath) {
            @$query['jsonPath'] = $request->jsonPath;
        }

        if (null !== $request->jsonPathValue) {
            @$query['jsonPathValue'] = $request->jsonPathValue;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->search) {
            @$query['search'] = $request->search;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        if (null !== $request->sjson) {
            @$query['sjson'] = $request->sjson;
        }

        if (null !== $request->tag) {
            @$query['tag'] = $request->tag;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListResourceRecord',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/resources/' . $resourceName . '/records',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListResourceRecordResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists resource records by offset and size.
     *
     * @param request - ListResourceRecordRequest
     *
     * @returns ListResourceRecordResponse
     *
     * @param string                    $resourceName
     * @param ListResourceRecordRequest $request
     *
     * @return ListResourceRecordResponse
     */
    public function listResourceRecord($resourceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listResourceRecordWithOptions($resourceName, $request, $headers, $runtime);
    }

    /**
     * Lists S3 import tasks.
     *
     * @param request - ListS3IngestionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListS3IngestionsResponse
     *
     * @param string                  $project
     * @param ListS3IngestionsRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListS3IngestionsResponse
     */
    public function listS3IngestionsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->logstore) {
            @$query['logstore'] = $request->logstore;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListS3Ingestions',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/s3ingestions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListS3IngestionsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists S3 import tasks.
     *
     * @param request - ListS3IngestionsRequest
     *
     * @returns ListS3IngestionsResponse
     *
     * @param string                  $project
     * @param ListS3IngestionsRequest $request
     *
     * @return ListS3IngestionsResponse
     */
    public function listS3Ingestions($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listS3IngestionsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Queries a list of saved searches.
     *
     * @remarks
     * ### Usage notes
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @param request - ListSavedSearchRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSavedSearchResponse
     *
     * @param string                 $project
     * @param ListSavedSearchRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListSavedSearchResponse
     */
    public function listSavedSearchWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSavedSearch',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/savedsearches',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSavedSearchResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries a list of saved searches.
     *
     * @remarks
     * ### Usage notes
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @param request - ListSavedSearchRequest
     *
     * @returns ListSavedSearchResponse
     *
     * @param string                 $project
     * @param ListSavedSearchRequest $request
     *
     * @return ListSavedSearchResponse
     */
    public function listSavedSearch($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSavedSearchWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Lists the scheduled SQL jobs in a specified project.
     *
     * @param request - ListScheduledSQLsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListScheduledSQLsResponse
     *
     * @param string                   $project
     * @param ListScheduledSQLsRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListScheduledSQLsResponse
     */
    public function listScheduledSQLsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->logstore) {
            @$query['logstore'] = $request->logstore;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListScheduledSQLs',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/scheduledsqls',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListScheduledSQLsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists the scheduled SQL jobs in a specified project.
     *
     * @param request - ListScheduledSQLsRequest
     *
     * @returns ListScheduledSQLsResponse
     *
     * @param string                   $project
     * @param ListScheduledSQLsRequest $request
     *
     * @return ListScheduledSQLsResponse
     */
    public function listScheduledSQLs($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listScheduledSQLsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Queries a list of shards in a Logstore.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListShardsResponse
     *
     * @param string         $project
     * @param string         $logstore
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return ListShardsResponse
     */
    public function listShardsWithOptions($project, $logstore, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListShards',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/shards',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'array',
        ]);

        return ListShardsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries a list of shards in a Logstore.
     *
     * @returns ListShardsResponse
     *
     * @param string $project
     * @param string $logstore
     *
     * @return ListShardsResponse
     */
    public function listShards($project, $logstore)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listShardsWithOptions($project, $logstore, $headers, $runtime);
    }

    /**
     * Queries the SourceModels in the current account.
     *
     * @remarks
     * ## Request description
     * - This operation queries cross-region SourceModel resources in the current account.
     * - It supports exact filtering by region and project name, and supports paging.
     *
     * @param request - ListSourceModelsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListSourceModelsResponse
     *
     * @param ListSourceModelsRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return ListSourceModelsResponse
     */
    public function listSourceModelsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->projectName) {
            @$query['projectName'] = $request->projectName;
        }

        if (null !== $request->regionId) {
            @$query['regionId'] = $request->regionId;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListSourceModels',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/source-models',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListSourceModelsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the SourceModels in the current account.
     *
     * @remarks
     * ## Request description
     * - This operation queries cross-region SourceModel resources in the current account.
     * - It supports exact filtering by region and project name, and supports paging.
     *
     * @param request - ListSourceModelsRequest
     *
     * @returns ListSourceModelsResponse
     *
     * @param ListSourceModelsRequest $request
     *
     * @return ListSourceModelsResponse
     */
    public function listSourceModels($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listSourceModelsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of storeviews in a project.
     *
     * @param request - ListStoreViewsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListStoreViewsResponse
     *
     * @param string                $project
     * @param ListStoreViewsRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ListStoreViewsResponse
     */
    public function listStoreViewsWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->name) {
            @$query['name'] = $request->name;
        }

        if (null !== $request->offset) {
            @$query['offset'] = $request->offset;
        }

        if (null !== $request->size) {
            @$query['size'] = $request->size;
        }

        if (null !== $request->storeType) {
            @$query['storeType'] = $request->storeType;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListStoreViews',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/storeviews',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListStoreViewsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the list of storeviews in a project.
     *
     * @param request - ListStoreViewsRequest
     *
     * @returns ListStoreViewsResponse
     *
     * @param string                $project
     * @param ListStoreViewsRequest $request
     *
     * @return ListStoreViewsResponse
     */
    public function listStoreViews($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listStoreViewsWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Queries a list of tags for one or more resources. You can query tags for resources by resource type or filter resources by tag. Each tag is a key-value pair.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html)
     * - For more information, see [Authorization rules](https://help.aliyun.com/document_detail/29049.html). The following types of resources are supported: project, Logstore, dashboard, machine group, and Logtail configuration.
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action                 | Resource                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
     * | :--------------------- | :--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
     * | `log:ListTagResources` | The resource format varies based on the resource type.-`acs:log:{#regionId}:{#accountId}:project/{#ProjectName}`-`acs:log:${regionName}:${accountId}:project/${projectName}/logstore/${logstoreName}`-`acs:log:${regionName}:${accountId}:project/${projectName}/dashboard/${dashboardName}`-`acs:log:${regionName}:${accountId}:project/${projectName}/machinegroup/${machineGroupName}`-`acs:log:${regionName}:${accountId}:project/${projectName}/logtailconfig/${logtailConfigName}` |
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

        if (null !== $tmpReq->tags) {
            $request->tagsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tags, 'tags', 'json');
        }

        $query = [];
        if (null !== $request->resourceIdShrink) {
            @$query['resourceId'] = $request->resourceIdShrink;
        }

        if (null !== $request->resourceType) {
            @$query['resourceType'] = $request->resourceType;
        }

        if (null !== $request->tagsShrink) {
            @$query['tags'] = $request->tagsShrink;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListTagResources',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/tags',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListTagResourcesResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries a list of tags for one or more resources. You can query tags for resources by resource type or filter resources by tag. Each tag is a key-value pair.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html)
     * - For more information, see [Authorization rules](https://help.aliyun.com/document_detail/29049.html). The following types of resources are supported: project, Logstore, dashboard, machine group, and Logtail configuration.
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action                 | Resource                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
     * | :--------------------- | :--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
     * | `log:ListTagResources` | The resource format varies based on the resource type.-`acs:log:{#regionId}:{#accountId}:project/{#ProjectName}`-`acs:log:${regionName}:${accountId}:project/${projectName}/logstore/${logstoreName}`-`acs:log:${regionName}:${accountId}:project/${projectName}/dashboard/${dashboardName}`-`acs:log:${regionName}:${accountId}:project/${projectName}/machinegroup/${machineGroupName}`-`acs:log:${regionName}:${accountId}:project/${projectName}/logtailconfig/${logtailConfigName}` |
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
     * Lists the threads under a specified DataAgent. Supports filtering by status and thread ID, and supports pagination.
     *
     * @remarks
     * A thread is a continuous conversation context for a DataAgent. A DataAgent can have multiple threads. This operation queries the list of threads under a specified DataAgent. You can use this operation to resume historical threads, continue unfinished conversations, or clean up unnecessary threads. Each returned thread includes information such as the creation time, update time, status, and version number. To retrieve the thread content, call GetThreadData.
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
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/dataagents/' . $name . '/threads',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListThreadsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Lists the threads under a specified DataAgent. Supports filtering by status and thread ID, and supports pagination.
     *
     * @remarks
     * A thread is a continuous conversation context for a DataAgent. A DataAgent can have multiple threads. This operation queries the list of threads under a specified DataAgent. You can use this operation to resume historical threads, continue unfinished conversations, or clean up unnecessary threads. Each returned thread includes information such as the creation time, update time, status, and version number. To retrieve the thread content, call GetThreadData.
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
     * Merges adjacent read/write shards.
     *
     * @remarks
     * ### Operation description
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host. For more information about the format, see [API request host description](https://help.aliyun.com/document_detail/3181037.html).
     * - Each shard has a range, which is an MD5 left-closed and right-open interval `[BeginKey,EndKey)`. Shard statuses include readwrite (read/write) and readonly (read-only). You can split and merge shards. For more information, see [Partition (shard)](https://help.aliyun.com/document_detail/28976.html).
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has the access permissions to all API operations, which poses high security risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have the access permissions for Operation logs and the Simple Log Service EPS resource. For more information, see [Create a RAM user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the project name, region, and Logstore name for the logs you want to query. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html) and [Manage Logstores](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - MergeShardRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns MergeShardResponse
     *
     * @param string            $project
     * @param string            $logstore
     * @param string            $shard
     * @param MergeShardRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return MergeShardResponse
     */
    public function mergeShardWithOptions($project, $logstore, $shard, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->shardCount) {
            @$query['shardCount'] = $request->shardCount;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'MergeShard',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/shards/' . $shard . '?action=merge',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'array',
        ]);

        return MergeShardResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Merges adjacent read/write shards.
     *
     * @remarks
     * ### Operation description
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host. For more information about the format, see [API request host description](https://help.aliyun.com/document_detail/3181037.html).
     * - Each shard has a range, which is an MD5 left-closed and right-open interval `[BeginKey,EndKey)`. Shard statuses include readwrite (read/write) and readonly (read-only). You can split and merge shards. For more information, see [Partition (shard)](https://help.aliyun.com/document_detail/28976.html).
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has the access permissions to all API operations, which poses high security risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have the access permissions for Operation logs and the Simple Log Service EPS resource. For more information, see [Create a RAM user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the project name, region, and Logstore name for the logs you want to query. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html) and [Manage Logstores](https://help.aliyun.com/document_detail/48990.html).
     *
     * @param request - MergeShardRequest
     *
     * @returns MergeShardResponse
     *
     * @param string            $project
     * @param string            $logstore
     * @param string            $shard
     * @param MergeShardRequest $request
     *
     * @return MergeShardResponse
     */
    public function mergeShard($project, $logstore, $shard, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->mergeShardWithOptions($project, $logstore, $shard, $request, $headers, $runtime);
    }

    /**
     * Activates Simple Log Service. You must use the endpoint for Simple Log Service only in the China (Shanghai) or Singapore region.
     *
     * @remarks
     * An AccessKey pair is required. For more information, see[AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations, which is high risk. We recommend that you create and use a RAM user to call API operations or perform routine O\\&M. The RAM user must have permissions to manage Simple Log Service resources. For more information, see[Create a RAM user and authorize the RAM user](https://help.aliyun.com/document_detail/47664.html).
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns OpenSlsServiceResponse
     *
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return OpenSlsServiceResponse
     */
    public function openSlsServiceWithOptions($headers, $runtime)
    {
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'OpenSlsService',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/slsservice',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return OpenSlsServiceResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Activates Simple Log Service. You must use the endpoint for Simple Log Service only in the China (Shanghai) or Singapore region.
     *
     * @remarks
     * An AccessKey pair is required. For more information, see[AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations, which is high risk. We recommend that you create and use a RAM user to call API operations or perform routine O\\&M. The RAM user must have permissions to manage Simple Log Service resources. For more information, see[Create a RAM user and authorize the RAM user](https://help.aliyun.com/document_detail/47664.html).
     *
     * @returns OpenSlsServiceResponse
     *
     * @return OpenSlsServiceResponse
     */
    public function openSlsService()
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->openSlsServiceWithOptions($headers, $runtime);
    }

    /**
     * Retrieves log data at a specified cursor position by calling the PullLogs operation. This operation retrieves raw logs. To query or analyze logs, use the GetLogsV2 operation.
     *
     * @remarks
     * >Warning: The OpenAPI SDK does not support this operation. Use the [Simple Log Service SDK](https://help.aliyun.com/document_detail/29063.html) instead.
     * * You must specify a shard when retrieving logs.
     * * Only data in [Protocol Buffer](https://help.aliyun.com/document_detail/29055.html) format is supported.
     * * The Host in the request syntax consists of the project name and the Simple Log Service endpoint. Specify the project in the Host.
     *
     * @param request - PullLogsRequest
     * @param headers - PullLogsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PullLogsResponse
     *
     * @param string          $project
     * @param string          $logStore
     * @param string          $shardId
     * @param PullLogsRequest $request
     * @param PullLogsHeaders $headers
     * @param RuntimeOptions  $runtime
     *
     * @return PullLogsResponse
     */
    public function pullLogsWithOptions($project, $logStore, $shardId, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->count) {
            @$query['count'] = $request->count;
        }

        if (null !== $request->cursor) {
            @$query['cursor'] = $request->cursor;
        }

        if (null !== $request->endCursor) {
            @$query['end_cursor'] = $request->endCursor;
        }

        if (null !== $request->query) {
            @$query['query'] = $request->query;
        }

        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->acceptEncoding) {
            @$realHeaders['Accept-Encoding'] = '' . $headers->acceptEncoding;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $realHeaders,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'PullLogs',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logStore . '/shards/' . $shardId . '?type=log',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'none',
            'bodyType' => 'json',
        ]);

        return PullLogsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Retrieves log data at a specified cursor position by calling the PullLogs operation. This operation retrieves raw logs. To query or analyze logs, use the GetLogsV2 operation.
     *
     * @remarks
     * >Warning: The OpenAPI SDK does not support this operation. Use the [Simple Log Service SDK](https://help.aliyun.com/document_detail/29063.html) instead.
     * * You must specify a shard when retrieving logs.
     * * Only data in [Protocol Buffer](https://help.aliyun.com/document_detail/29055.html) format is supported.
     * * The Host in the request syntax consists of the project name and the Simple Log Service endpoint. Specify the project in the Host.
     *
     * @param request - PullLogsRequest
     *
     * @returns PullLogsResponse
     *
     * @param string          $project
     * @param string          $logStore
     * @param string          $shardId
     * @param PullLogsRequest $request
     *
     * @return PullLogsResponse
     */
    public function pullLogs($project, $logStore, $shardId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new PullLogsHeaders([]);

        return $this->pullLogsWithOptions($project, $logStore, $shardId, $request, $headers, $runtime);
    }

    /**
     * Stores data in centralized data storage.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @param request - PutAnnotationDataRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutAnnotationDataResponse
     *
     * @param string                   $datasetId
     * @param PutAnnotationDataRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return PutAnnotationDataResponse
     */
    public function putAnnotationDataWithOptions($datasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->annotationdataId) {
            @$query['annotationdataId'] = $request->annotationdataId;
        }

        $body = [];
        if (null !== $request->mlDataParam) {
            @$body['mlDataParam'] = $request->mlDataParam;
        }

        if (null !== $request->rawLog) {
            @$body['rawLog'] = $request->rawLog;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PutAnnotationData',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/annotationdataset/' . $datasetId . '/annotationdata',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return PutAnnotationDataResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Stores data in centralized data storage.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @param request - PutAnnotationDataRequest
     *
     * @returns PutAnnotationDataResponse
     *
     * @param string                   $datasetId
     * @param PutAnnotationDataRequest $request
     *
     * @return PutAnnotationDataResponse
     */
    public function putAnnotationData($datasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->putAnnotationDataWithOptions($datasetId, $request, $headers, $runtime);
    }

    /**
     * Binds a custom domain name to a project, or updates the HTTPS certificate configuration for a bound custom domain name.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - This operation is part of the upgraded custom domain name feature and is being gradually brought online in grayscale across regions. For specific availability, refer to the console.
     * - **Attach a domain name for the first time**: A single project supports up to 10 custom domain names by default. A custom domain name can be attached to only one project globally. Cross-project or cross-region duplicate attachments are not supported. To migrate a domain name, invoke DeleteCname to remove the attachment from the original project first. Before the first attachment, you must invoke CreateCnameToken to obtain an authenticate token and add a TXT record for `_dnsauth.<domain>` at your DNS parse service provider. The authenticate token is automatically consumed and invalidated after the attachment succeeds.
     * - **Update the certificate for an existing domain name**: When you invoke this operation again for a custom domain name already attached to the current project, you do not need to re-authenticate DNS ownership. You can directly update or purge the HTTPS certificate configuration.
     * - **`certificateConfiguration` supports four mutually exclusive operation patterns**:
     *   - Retain existing configurations: Do not pass `certificateConfiguration`, or pass it without any operation fields and with `deleteCertificate` not set to `true`. For first-time attachments, no certificate is managed (HTTP only). For existing domain names, the existing managed certificate is retained.
     *   - Associate an Alibaba Cloud Certificate Management Service certificate: Pass only `certIdentifier`. The certificate must belong to the Alibaba Cloud account where the target project resides.
     *   - Manually upload a local certificate and private key: Pass both the `publicKey` and `privateKey` in PEM encoding. Manual upload is supported only through OpenAPI.
     *   - Purge the managed certificate (shutdown HTTPS): Pass only `"deleteCertificate": true` to purge the managed certificate and shutdown HTTPS, while retaining the attachment between the domain name and the project.
     * - **Certificate authenticate rules**: Only PEM encoding, password-free private keys and RSA or ECDSA (P-256, P-384, P-521 curves) algorithms are supported. The size of the certificate and private key must not exceed 20 KB each. The certificate must be within its validity period, and the domain name attached to the certificate (DNS SAN is authenticated first. If unavailable, Common Name is authenticated) must be an exact match for `domain` or satisfy single-level wildcard matching.
     *
     * @param request - PutCnameRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutCnameResponse
     *
     * @param string          $project
     * @param PutCnameRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return PutCnameResponse
     */
    public function putCnameWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->certificateConfiguration) {
            @$body['certificateConfiguration'] = $request->certificateConfiguration;
        }

        if (null !== $request->domain) {
            @$body['domain'] = $request->domain;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PutCname',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/cname',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return PutCnameResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Binds a custom domain name to a project, or updates the HTTPS certificate configuration for a bound custom domain name.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - This operation is part of the upgraded custom domain name feature and is being gradually brought online in grayscale across regions. For specific availability, refer to the console.
     * - **Attach a domain name for the first time**: A single project supports up to 10 custom domain names by default. A custom domain name can be attached to only one project globally. Cross-project or cross-region duplicate attachments are not supported. To migrate a domain name, invoke DeleteCname to remove the attachment from the original project first. Before the first attachment, you must invoke CreateCnameToken to obtain an authenticate token and add a TXT record for `_dnsauth.<domain>` at your DNS parse service provider. The authenticate token is automatically consumed and invalidated after the attachment succeeds.
     * - **Update the certificate for an existing domain name**: When you invoke this operation again for a custom domain name already attached to the current project, you do not need to re-authenticate DNS ownership. You can directly update or purge the HTTPS certificate configuration.
     * - **`certificateConfiguration` supports four mutually exclusive operation patterns**:
     *   - Retain existing configurations: Do not pass `certificateConfiguration`, or pass it without any operation fields and with `deleteCertificate` not set to `true`. For first-time attachments, no certificate is managed (HTTP only). For existing domain names, the existing managed certificate is retained.
     *   - Associate an Alibaba Cloud Certificate Management Service certificate: Pass only `certIdentifier`. The certificate must belong to the Alibaba Cloud account where the target project resides.
     *   - Manually upload a local certificate and private key: Pass both the `publicKey` and `privateKey` in PEM encoding. Manual upload is supported only through OpenAPI.
     *   - Purge the managed certificate (shutdown HTTPS): Pass only `"deleteCertificate": true` to purge the managed certificate and shutdown HTTPS, while retaining the attachment between the domain name and the project.
     * - **Certificate authenticate rules**: Only PEM encoding, password-free private keys and RSA or ECDSA (P-256, P-384, P-521 curves) algorithms are supported. The size of the certificate and private key must not exceed 20 KB each. The certificate must be within its validity period, and the domain name attached to the certificate (DNS SAN is authenticated first. If unavailable, Common Name is authenticated) must be an exact match for `domain` or satisfy single-level wildcard matching.
     *
     * @param request - PutCnameRequest
     *
     * @returns PutCnameResponse
     *
     * @param string          $project
     * @param PutCnameRequest $request
     *
     * @return PutCnameResponse
     */
    public function putCname($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->putCnameWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates or updates a consume processor.
     *
     * @param request - PutConsumeProcessorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutConsumeProcessorResponse
     *
     * @param string                     $project
     * @param string                     $processorName
     * @param PutConsumeProcessorRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return PutConsumeProcessorResponse
     */
    public function putConsumeProcessorWithOptions($project, $processorName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PutConsumeProcessor',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/consumeprocessors/' . $processorName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return PutConsumeProcessorResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates or updates a consume processor.
     *
     * @param request - PutConsumeProcessorRequest
     *
     * @returns PutConsumeProcessorResponse
     *
     * @param string                     $project
     * @param string                     $processorName
     * @param PutConsumeProcessorRequest $request
     *
     * @return PutConsumeProcessorResponse
     */
    public function putConsumeProcessor($project, $processorName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->putConsumeProcessorWithOptions($project, $processorName, $request, $headers, $runtime);
    }

    /**
     * Creates or modifies a write processor.
     *
     * @param request - PutIngestProcessorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutIngestProcessorResponse
     *
     * @param string                    $project
     * @param string                    $processorName
     * @param PutIngestProcessorRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return PutIngestProcessorResponse
     */
    public function putIngestProcessorWithOptions($project, $processorName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PutIngestProcessor',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ingestprocessors/' . $processorName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return PutIngestProcessorResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates or modifies a write processor.
     *
     * @param request - PutIngestProcessorRequest
     *
     * @returns PutIngestProcessorResponse
     *
     * @param string                    $project
     * @param string                    $processorName
     * @param PutIngestProcessorRequest $request
     *
     * @return PutIngestProcessorResponse
     */
    public function putIngestProcessor($project, $processorName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->putIngestProcessorWithOptions($project, $processorName, $request, $headers, $runtime);
    }

    /**
     * Modifies the configurations of a Logstore.
     *
     * @remarks
     * ### Operation description
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *  The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high risks. We strongly recommend that you create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The RAM user must have the permissions to manage Simple Log Service resources, including Operation logs and EPS resource. For more information, see [Create a RAM user and grant permissions](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name of the project to which the logs you query belong, the region, and the name of the Logstore. For information about how to query, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * ### Authentication resources
     * The following table lists the authorization information for this API operation. You can add this information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this API operation.
     * |Action | Resource |
     * | :------------ | :------------ |
     * | `log:PutLogStoreConfig` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}` |
     *
     * @param request - PutLogStoreConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutLogStoreConfigResponse
     *
     * @param string                   $project
     * @param string                   $logstore
     * @param PutLogStoreConfigRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return PutLogStoreConfigResponse
     */
    public function putLogStoreConfigWithOptions($project, $logstore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->clientIpHeaders) {
            @$body['clientIpHeaders'] = $request->clientIpHeaders;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PutLogStoreConfig',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/config',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return PutLogStoreConfigResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Modifies the configurations of a Logstore.
     *
     * @remarks
     * ### Operation description
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *  The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high risks. We strongly recommend that you create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The RAM user must have the permissions to manage Simple Log Service resources, including Operation logs and EPS resource. For more information, see [Create a RAM user and grant permissions](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name of the project to which the logs you query belong, the region, and the name of the Logstore. For information about how to query, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * ### Authentication resources
     * The following table lists the authorization information for this API operation. You can add this information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this API operation.
     * |Action | Resource |
     * | :------------ | :------------ |
     * | `log:PutLogStoreConfig` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}` |
     *
     * @param request - PutLogStoreConfigRequest
     *
     * @returns PutLogStoreConfigResponse
     *
     * @param string                   $project
     * @param string                   $logstore
     * @param PutLogStoreConfigRequest $request
     *
     * @return PutLogStoreConfigResponse
     */
    public function putLogStoreConfig($project, $logstore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->putLogStoreConfigWithOptions($project, $logstore, $request, $headers, $runtime);
    }

    /**
     * Writes log data to a specified Logstore.
     *
     * @remarks
     * > - OpenAPI SDKs do not support this operation. Use the [Simple Log Service SDK](https://help.aliyun.com/document_detail/29063.html) instead.
     * * The server checks the format of the log data written by each PutLogs request. If any log entry in the log data is not in compliance, the entire request fails and no log data is written.
     * * Only log data in [Protocol Buffers (PB) format](https://help.aliyun.com/document_detail/29055.html) is supported. The log data is presented in the form of a log group.
     * * Two modes are available for writing log data:
     *   * **Load balancing mode (LoadBalance)**: Automatically distributes the write load across all writable shards in the Logstore. This mode provides high write availability and is suitable for data consumption scenarios where strict ordering is not required. Request syntax:
     *     ```plaintext
     *     POST /logstores/logstoreName/shards/lb HTTP/1.1
     *     Authorization: LOG yourAccessKeyId:yourSignature
     *     Content-Type: application/x-protobuf
     *     Content-Length: Content Length
     *     Content-MD5: Content MD5
     *     Date: GMT Date
     *     Host: ProjectName.Endpoint
     *     x-log-apiversion: 0.6.0
     *     x-log-bodyrawsize: BodyRawSize
     *     x-log-compresstype: lz4
     *     x-log-signaturemethod: hmac-sha1
     *     <Compressed log data in PB format>
     *     ```
     *   * **Key-based shard routing mode (KeyHash)**: Adds a key field to the URL parameters to determine which shard the data is written to. This parameter is optional. If no Settings are specified, the system automatically switches to the load balancing write mode. For example, you can hash the name of a producer (such as an instance) to a specific shard to ensure that the data written to and consumed from the shard is strictly ordered. During the shard merging and splitting process, a key is strictly guaranteed to exist in only one shard at any given time. Request syntax:
     *     ```plaintext
     *     POST /logstores/logstoreName/shards/route?key=14d2f850ad6ea48e46e4547edbbb27e0
     *     Authorization: LOG yourAccessKeyId:yourSignature
     *     Content-Type: application/x-protobuf
     *     Content-Length: Content Length
     *     Content-MD5: Content MD5
     *     Date: GMT Date
     *     Host: ProjectName.Endpoint
     *     x-log-apiversion: 0.6.0
     *     x-log-bodyrawsize: BodyRawSize
     *     x-log-compresstype: lz4
     *     x-log-signaturemethod: hmac-sha1
     *     <Compressed log data in PB format>
     *     ```
     * * The maximum size of raw log data that can be written in a single PutLogs request is 10 MB. We recommend that the value part of each log entry in a log group does not exceed 1 MB. Earlier SDK versions may have different limits. Upgrade to the latest version to resolve such issues.
     * * The SDK reference provides examples of using PutLogs with SDKs such as the Java and Python SDKs.
     * PB data
     * -------------------------
     * The data fields of compressed log data in PB format are described as follows. For details, see [Data model](https://help.aliyun.com/document_detail/29054.html) and [Data encoding methods](https://help.aliyun.com/document_detail/29055.html).
     * + Log.
     * | **Parameter** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | Time | Integer | Yes | The log time. The value is a UNIX timestamp that represents the number of seconds that have elapsed since 00:00:00 UTC on January 1, 1970. |
     * | Contents | List | Yes | The list of log fields. The list must contain at least one element. For more information about the element type, see the Content table below. |
     * + Content.
     * | **Parameter** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | Key | String | Yes | The custom key name. |
     * | Value | String | Yes | The value corresponding to the custom key. |
     * + LogTag.
     * | **Parameter** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | Key | String | Yes | The custom key name. |
     * | Value | String | Yes | The value corresponding to the custom key. |
     * + LogGroup.
     * | **Parameter** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | Logs | List | Yes | The list of logs. For more information about each element, see the Log table. |
     * | Topic | String | No | The log topic. This is a custom field used to distinguish log data with different characteristics. |
     * | Source | String | No | The source of the log. For example, the IP address of the machine that generated the log. |
     * | LogTags | List | Yes | The list of log tags. For more information about each element, see LogTag. |
     *
     * @param request - PutLogsRequest
     * @param headers - PutLogsHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutLogsResponse
     *
     * @param string         $project
     * @param string         $logstore
     * @param PutLogsRequest $request
     * @param PutLogsHeaders $headers
     * @param RuntimeOptions $runtime
     *
     * @return PutLogsResponse
     */
    public function putLogsWithOptions($project, $logstore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->xLogCompresstype) {
            @$realHeaders['x-log-compresstype'] = '' . $headers->xLogCompresstype;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'PutLogs',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/shards/lb',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'protobuf',
            'bodyType' => 'none',
        ]);

        return PutLogsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Writes log data to a specified Logstore.
     *
     * @remarks
     * > - OpenAPI SDKs do not support this operation. Use the [Simple Log Service SDK](https://help.aliyun.com/document_detail/29063.html) instead.
     * * The server checks the format of the log data written by each PutLogs request. If any log entry in the log data is not in compliance, the entire request fails and no log data is written.
     * * Only log data in [Protocol Buffers (PB) format](https://help.aliyun.com/document_detail/29055.html) is supported. The log data is presented in the form of a log group.
     * * Two modes are available for writing log data:
     *   * **Load balancing mode (LoadBalance)**: Automatically distributes the write load across all writable shards in the Logstore. This mode provides high write availability and is suitable for data consumption scenarios where strict ordering is not required. Request syntax:
     *     ```plaintext
     *     POST /logstores/logstoreName/shards/lb HTTP/1.1
     *     Authorization: LOG yourAccessKeyId:yourSignature
     *     Content-Type: application/x-protobuf
     *     Content-Length: Content Length
     *     Content-MD5: Content MD5
     *     Date: GMT Date
     *     Host: ProjectName.Endpoint
     *     x-log-apiversion: 0.6.0
     *     x-log-bodyrawsize: BodyRawSize
     *     x-log-compresstype: lz4
     *     x-log-signaturemethod: hmac-sha1
     *     <Compressed log data in PB format>
     *     ```
     *   * **Key-based shard routing mode (KeyHash)**: Adds a key field to the URL parameters to determine which shard the data is written to. This parameter is optional. If no Settings are specified, the system automatically switches to the load balancing write mode. For example, you can hash the name of a producer (such as an instance) to a specific shard to ensure that the data written to and consumed from the shard is strictly ordered. During the shard merging and splitting process, a key is strictly guaranteed to exist in only one shard at any given time. Request syntax:
     *     ```plaintext
     *     POST /logstores/logstoreName/shards/route?key=14d2f850ad6ea48e46e4547edbbb27e0
     *     Authorization: LOG yourAccessKeyId:yourSignature
     *     Content-Type: application/x-protobuf
     *     Content-Length: Content Length
     *     Content-MD5: Content MD5
     *     Date: GMT Date
     *     Host: ProjectName.Endpoint
     *     x-log-apiversion: 0.6.0
     *     x-log-bodyrawsize: BodyRawSize
     *     x-log-compresstype: lz4
     *     x-log-signaturemethod: hmac-sha1
     *     <Compressed log data in PB format>
     *     ```
     * * The maximum size of raw log data that can be written in a single PutLogs request is 10 MB. We recommend that the value part of each log entry in a log group does not exceed 1 MB. Earlier SDK versions may have different limits. Upgrade to the latest version to resolve such issues.
     * * The SDK reference provides examples of using PutLogs with SDKs such as the Java and Python SDKs.
     * PB data
     * -------------------------
     * The data fields of compressed log data in PB format are described as follows. For details, see [Data model](https://help.aliyun.com/document_detail/29054.html) and [Data encoding methods](https://help.aliyun.com/document_detail/29055.html).
     * + Log.
     * | **Parameter** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | Time | Integer | Yes | The log time. The value is a UNIX timestamp that represents the number of seconds that have elapsed since 00:00:00 UTC on January 1, 1970. |
     * | Contents | List | Yes | The list of log fields. The list must contain at least one element. For more information about the element type, see the Content table below. |
     * + Content.
     * | **Parameter** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | Key | String | Yes | The custom key name. |
     * | Value | String | Yes | The value corresponding to the custom key. |
     * + LogTag.
     * | **Parameter** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | Key | String | Yes | The custom key name. |
     * | Value | String | Yes | The value corresponding to the custom key. |
     * + LogGroup.
     * | **Parameter** | **Type** | **Required** | **Description** |
     * | --- | --- | --- | --- |
     * | Logs | List | Yes | The list of logs. For more information about each element, see the Log table. |
     * | Topic | String | No | The log topic. This is a custom field used to distinguish log data with different characteristics. |
     * | Source | String | No | The source of the log. For example, the IP address of the machine that generated the log. |
     * | LogTags | List | Yes | The list of log tags. For more information about each element, see LogTag. |
     *
     * @param request - PutLogsRequest
     *
     * @returns PutLogsResponse
     *
     * @param string         $project
     * @param string         $logstore
     * @param PutLogsRequest $request
     *
     * @return PutLogsResponse
     */
    public function putLogs($project, $logstore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new PutLogsHeaders([]);

        return $this->putLogsWithOptions($project, $logstore, $request, $headers, $runtime);
    }

    /**
     * Creates a project access policy.
     *
     * @remarks
     * ### Operation description
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host. For more information about the format, see [API request Host description](https://help.aliyun.com/document_detail/3181037.html).
     * - Create and obtain an AccessKey pair. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *  The AccessKey pair of an Alibaba Cloud account has access permissions for all API operations, which poses high security risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have permissions to manage Simple Log Service EPS resources. For more information, see [Create a RAM user and grant permissions to the RAM user](https://help.aliyun.com/document_detail/47664.html).
     * - Identify the project name, region, and Logstore name for the logs you want to query. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html) and [Manage Logstores](https://help.aliyun.com/document_detail/48990.html).
     * - A project policy is an authorization policy provided by Simple Log Service. You can use a project policy to authorize other users to access specified Simple Log Service resources.
     *     - Before configuring a project policy by using policy syntax, understand the categorization of Simple Log Service actions, resources, and conditions. For more information, see [Resource Access Management](https://help.aliyun.com/document_detail/128139.html).
     *     - When configuring a project policy, if you select an anonymous account (*) for the authorized user and do not specify a condition, the project policy takes effect for all users except the project owner. If you select an anonymous account (*) for the authorized user and specify a condition, the project policy takes effect for all users, including the project owner.
     *     - You can add multiple project policies, but the total size of all project policies cannot exceed 16 KB.
     *
     * @param request - PutProjectPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutProjectPolicyResponse
     *
     * @param string                  $project
     * @param PutProjectPolicyRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return PutProjectPolicyResponse
     */
    public function putProjectPolicyWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'PutProjectPolicy',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/policy',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return PutProjectPolicyResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a project access policy.
     *
     * @remarks
     * ### Operation description
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host. For more information about the format, see [API request Host description](https://help.aliyun.com/document_detail/3181037.html).
     * - Create and obtain an AccessKey pair. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *  The AccessKey pair of an Alibaba Cloud account has access permissions for all API operations, which poses high security risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have permissions to manage Simple Log Service EPS resources. For more information, see [Create a RAM user and grant permissions to the RAM user](https://help.aliyun.com/document_detail/47664.html).
     * - Identify the project name, region, and Logstore name for the logs you want to query. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html) and [Manage Logstores](https://help.aliyun.com/document_detail/48990.html).
     * - A project policy is an authorization policy provided by Simple Log Service. You can use a project policy to authorize other users to access specified Simple Log Service resources.
     *     - Before configuring a project policy by using policy syntax, understand the categorization of Simple Log Service actions, resources, and conditions. For more information, see [Resource Access Management](https://help.aliyun.com/document_detail/128139.html).
     *     - When configuring a project policy, if you select an anonymous account (*) for the authorized user and do not specify a condition, the project policy takes effect for all users except the project owner. If you select an anonymous account (*) for the authorized user and specify a condition, the project policy takes effect for all users, including the project owner.
     *     - You can add multiple project policies, but the total size of all project policies cannot exceed 16 KB.
     *
     * @param request - PutProjectPolicyRequest
     *
     * @returns PutProjectPolicyResponse
     *
     * @param string                  $project
     * @param PutProjectPolicyRequest $request
     *
     * @return PutProjectPolicyResponse
     */
    public function putProjectPolicy($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->putProjectPolicyWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Enables or disables transfer acceleration.
     *
     * @param request - PutProjectTransferAccelerationRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutProjectTransferAccelerationResponse
     *
     * @param string                                $project
     * @param PutProjectTransferAccelerationRequest $request
     * @param string[]                              $headers
     * @param RuntimeOptions                        $runtime
     *
     * @return PutProjectTransferAccelerationResponse
     */
    public function putProjectTransferAccelerationWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->enabled) {
            @$body['enabled'] = $request->enabled;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PutProjectTransferAcceleration',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/transferacceleration',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return PutProjectTransferAccelerationResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Enables or disables transfer acceleration.
     *
     * @param request - PutProjectTransferAccelerationRequest
     *
     * @returns PutProjectTransferAccelerationResponse
     *
     * @param string                                $project
     * @param PutProjectTransferAccelerationRequest $request
     *
     * @return PutProjectTransferAccelerationResponse
     */
    public function putProjectTransferAcceleration($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->putProjectTransferAccelerationWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Writes multiple log entries in a single request by using Web Tracking.
     *
     * @remarks
     * ### Operation description
     * - Make sure that you have obtained the project name, region, and Logstore name for the logs. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - This operation is applicable to scenarios where logs are collected from web pages or clients.
     * - When you use Web Tracking to collect logs, a single request can write only one log entry. For more information, see [Use Web Tracking to collect logs](https://help.aliyun.com/document_detail/31752.html).
     * - For scenarios with a large volume of logs, you can call the PutWebTracking operation to combine multiple log entries into a single request.
     * - Before using the PutWebTracking operation to write logs, you must enable Web Tracking for the Logstore. For more information, see [Use Web Tracking to collect logs](https://help.aliyun.com/document_detail/31752.html).
     * - This operation does not support writing log data for multiple topics at the same time.
     * - Calling this operation enables anonymous write access to the Logstore over the Internet. Requests are not authenticated and do not require an AccessKey pair, which may result in dirty data.
     *
     * @param request - PutWebtrackingRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PutWebtrackingResponse
     *
     * @param string                $project
     * @param string                $logstoreName
     * @param PutWebtrackingRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return PutWebtrackingResponse
     */
    public function putWebtrackingWithOptions($project, $logstoreName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->logs) {
            @$body['__logs__'] = $request->logs;
        }

        if (null !== $request->source) {
            @$body['__source__'] = $request->source;
        }

        if (null !== $request->tags) {
            @$body['__tags__'] = $request->tags;
        }

        if (null !== $request->topic) {
            @$body['__topic__'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'PutWebtracking',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstoreName . '/track',
            'method' => 'POST',
            'authType' => 'Anonymous',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return PutWebtrackingResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Writes multiple log entries in a single request by using Web Tracking.
     *
     * @remarks
     * ### Operation description
     * - Make sure that you have obtained the project name, region, and Logstore name for the logs. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - This operation is applicable to scenarios where logs are collected from web pages or clients.
     * - When you use Web Tracking to collect logs, a single request can write only one log entry. For more information, see [Use Web Tracking to collect logs](https://help.aliyun.com/document_detail/31752.html).
     * - For scenarios with a large volume of logs, you can call the PutWebTracking operation to combine multiple log entries into a single request.
     * - Before using the PutWebTracking operation to write logs, you must enable Web Tracking for the Logstore. For more information, see [Use Web Tracking to collect logs](https://help.aliyun.com/document_detail/31752.html).
     * - This operation does not support writing log data for multiple topics at the same time.
     * - Calling this operation enables anonymous write access to the Logstore over the Internet. Requests are not authenticated and do not require an AccessKey pair, which may result in dirty data.
     *
     * @param request - PutWebtrackingRequest
     *
     * @returns PutWebtrackingResponse
     *
     * @param string                $project
     * @param string                $logstoreName
     * @param PutWebtrackingRequest $request
     *
     * @return PutWebtrackingResponse
     */
    public function putWebtracking($project, $logstoreName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->putWebtrackingWithOptions($project, $logstoreName, $request, $headers, $runtime);
    }

    /**
     * Queries the content of a semantic model by using SPL.
     *
     * @param request - QueryContextModelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QueryContextModelResponse
     *
     * @param string                   $name
     * @param QueryContextModelRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return QueryContextModelResponse
     */
    public function queryContextModelWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->query) {
            @$body['query'] = $request->query;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QueryContextModel',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/context-models/' . $name . '/query',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return QueryContextModelResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the content of a semantic model by using SPL.
     *
     * @param request - QueryContextModelRequest
     *
     * @returns QueryContextModelResponse
     *
     * @param string                   $name
     * @param QueryContextModelRequest $request
     *
     * @return QueryContextModelResponse
     */
    public function queryContextModel($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->queryContextModelWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Queries the content of a UModel by using SPL.
     *
     * @param request - QuerySourceModelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns QuerySourceModelResponse
     *
     * @param string                  $project
     * @param QuerySourceModelRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return QuerySourceModelResponse
     */
    public function querySourceModelWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->query) {
            @$body['query'] = $request->query;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'QuerySourceModel',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/source-models/query',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return QuerySourceModelResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Queries the content of a UModel by using SPL.
     *
     * @param request - QuerySourceModelRequest
     *
     * @returns QuerySourceModelResponse
     *
     * @param string                  $project
     * @param QuerySourceModelRequest $request
     *
     * @return QuerySourceModelResponse
     */
    public function querySourceModel($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->querySourceModelWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Refreshes an access token using a ticket. The access token is used to call console API operations.
     *
     * @param request - RefreshTokenRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RefreshTokenResponse
     *
     * @param RefreshTokenRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return RefreshTokenResponse
     */
    public function refreshTokenWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessTokenExpirationTime) {
            @$query['accessTokenExpirationTime'] = $request->accessTokenExpirationTime;
        }

        if (null !== $request->ticket) {
            @$query['ticket'] = $request->ticket;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'RefreshToken',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/token/refresh',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RefreshTokenResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Refreshes an access token using a ticket. The access token is used to call console API operations.
     *
     * @param request - RefreshTokenRequest
     *
     * @returns RefreshTokenResponse
     *
     * @param RefreshTokenRequest $request
     *
     * @return RefreshTokenResponse
     */
    public function refreshToken($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->refreshTokenWithOptions($request, $headers, $runtime);
    }

    /**
     * Regenerates an objective model on an ad hoc basis.
     *
     * @param request - RegenerateSourceModelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RegenerateSourceModelResponse
     *
     * @param string                       $project
     * @param RegenerateSourceModelRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return RegenerateSourceModelResponse
     */
    public function regenerateSourceModelWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->language) {
            @$body['language'] = $request->language;
        }

        if (null !== $request->logstores) {
            @$body['logstores'] = $request->logstores;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'RegenerateSourceModel',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/source-models/regenerate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RegenerateSourceModelResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Regenerates an objective model on an ad hoc basis.
     *
     * @param request - RegenerateSourceModelRequest
     *
     * @returns RegenerateSourceModelResponse
     *
     * @param string                       $project
     * @param RegenerateSourceModelRequest $request
     *
     * @return RegenerateSourceModelResponse
     */
    public function regenerateSourceModel($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->regenerateSourceModelWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Removes a Logtail configuration from a machine group.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveConfigFromMachineGroupResponse
     *
     * @param string         $project
     * @param string         $machineGroup
     * @param string         $configName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return RemoveConfigFromMachineGroupResponse
     */
    public function removeConfigFromMachineGroupWithOptions($project, $machineGroup, $configName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'RemoveConfigFromMachineGroup',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/machinegroups/' . $machineGroup . '/configs/' . $configName . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return RemoveConfigFromMachineGroupResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Removes a Logtail configuration from a machine group.
     *
     * @remarks
     * Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     *
     * @returns RemoveConfigFromMachineGroupResponse
     *
     * @param string $project
     * @param string $machineGroup
     * @param string $configName
     *
     * @return RemoveConfigFromMachineGroupResponse
     */
    public function removeConfigFromMachineGroup($project, $machineGroup, $configName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->removeConfigFromMachineGroupWithOptions($project, $machineGroup, $configName, $headers, $runtime);
    }

    /**
     * Splits a shard in the readwrite state.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - Each shard has an MD5 hash range, and each range is a left-closed, right-open interval. The interval is in the `[BeginKey,EndKey)` format. A shard can be in the readwrite or readonly state. You can split a shard and merge shards. For more information, see [Shard](https://help.aliyun.com/document_detail/28976.html).
     *
     * @param request - SplitShardRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SplitShardResponse
     *
     * @param string            $project
     * @param string            $logstore
     * @param string            $shard
     * @param SplitShardRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return SplitShardResponse
     */
    public function splitShardWithOptions($project, $logstore, $shard, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->key) {
            @$query['key'] = $request->key;
        }

        if (null !== $request->shardCount) {
            @$query['shardCount'] = $request->shardCount;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'SplitShard',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/shards/' . $shard . '?action=split',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'array',
        ]);

        return SplitShardResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Splits a shard in the readwrite state.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - Each shard has an MD5 hash range, and each range is a left-closed, right-open interval. The interval is in the `[BeginKey,EndKey)` format. A shard can be in the readwrite or readonly state. You can split a shard and merge shards. For more information, see [Shard](https://help.aliyun.com/document_detail/28976.html).
     *
     * @param request - SplitShardRequest
     *
     * @returns SplitShardResponse
     *
     * @param string            $project
     * @param string            $logstore
     * @param string            $shard
     * @param SplitShardRequest $request
     *
     * @return SplitShardResponse
     */
    public function splitShard($project, $logstore, $shard, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->splitShardWithOptions($project, $logstore, $shard, $request, $headers, $runtime);
    }

    /**
     * Starts an Azure Blob ingestion task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartAzureBlobIngestionResponse
     *
     * @param string         $project
     * @param string         $azureBlobIngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StartAzureBlobIngestionResponse
     */
    public function startAzureBlobIngestionWithOptions($project, $azureBlobIngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StartAzureBlobIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/azureblobingestions/' . $azureBlobIngestionName . '?action=START',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return StartAzureBlobIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Starts an Azure Blob ingestion task.
     *
     * @returns StartAzureBlobIngestionResponse
     *
     * @param string $project
     * @param string $azureBlobIngestionName
     *
     * @return StartAzureBlobIngestionResponse
     */
    public function startAzureBlobIngestion($project, $azureBlobIngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startAzureBlobIngestionWithOptions($project, $azureBlobIngestionName, $headers, $runtime);
    }

    /**
     * Starts the specified data transformation job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartETLResponse
     *
     * @param string         $project
     * @param string         $etlName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StartETLResponse
     */
    public function startETLWithOptions($project, $etlName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StartETL',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/etls/' . $etlName . '?action=START',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return StartETLResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Starts the specified data transformation job.
     *
     * @returns StartETLResponse
     *
     * @param string $project
     * @param string $etlName
     *
     * @return StartETLResponse
     */
    public function startETL($project, $etlName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startETLWithOptions($project, $etlName, $headers, $runtime);
    }

    /**
     * Starts an ES or OpenSearch ingestion task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartElasticsearchIngestionResponse
     *
     * @param string         $project
     * @param string         $elasticsearchIngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StartElasticsearchIngestionResponse
     */
    public function startElasticsearchIngestionWithOptions($project, $elasticsearchIngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StartElasticsearchIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/elasticsearchingestions/' . $elasticsearchIngestionName . '?action=START',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return StartElasticsearchIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Starts an ES or OpenSearch ingestion task.
     *
     * @returns StartElasticsearchIngestionResponse
     *
     * @param string $project
     * @param string $elasticsearchIngestionName
     *
     * @return StartElasticsearchIngestionResponse
     */
    public function startElasticsearchIngestion($project, $elasticsearchIngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startElasticsearchIngestionWithOptions($project, $elasticsearchIngestionName, $headers, $runtime);
    }

    /**
     * Starts a GCP Cloud Storage file import job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartGCSIngestionResponse
     *
     * @param string         $project
     * @param string         $gcsIngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StartGCSIngestionResponse
     */
    public function startGCSIngestionWithOptions($project, $gcsIngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StartGCSIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/gcsingestions/' . $gcsIngestionName . '?action=START',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'any',
        ]);

        return StartGCSIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Starts a GCP Cloud Storage file import job.
     *
     * @returns StartGCSIngestionResponse
     *
     * @param string $project
     * @param string $gcsIngestionName
     *
     * @return StartGCSIngestionResponse
     */
    public function startGCSIngestion($project, $gcsIngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startGCSIngestionWithOptions($project, $gcsIngestionName, $headers, $runtime);
    }

    /**
     * Starts a MaxCompute data shipping job.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - You have created and obtained an AccessKey pair. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions for all API operations, which poses high risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have the permissions to manage Operation logs and the EPS resource of Simple Log Service. For more information, see [Create a Resource Access Management (RAM) user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name and region of the project that contains the logs you want to query. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartMaxComputeExportResponse
     *
     * @param string         $project
     * @param string         $mcExportName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StartMaxComputeExportResponse
     */
    public function startMaxComputeExportWithOptions($project, $mcExportName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StartMaxComputeExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/maxcomputeexports/' . $mcExportName . '?action=START',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return StartMaxComputeExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Starts a MaxCompute data shipping job.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - You have created and obtained an AccessKey pair. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions for all API operations, which poses high risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must have the permissions to manage Operation logs and the EPS resource of Simple Log Service. For more information, see [Create a Resource Access Management (RAM) user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name and region of the project that contains the logs you want to query. For more information, see [Manage projects](https://help.aliyun.com/document_detail/48984.html).
     *
     * @returns StartMaxComputeExportResponse
     *
     * @param string $project
     * @param string $mcExportName
     *
     * @return StartMaxComputeExportResponse
     */
    public function startMaxComputeExport($project, $mcExportName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startMaxComputeExportWithOptions($project, $mcExportName, $headers, $runtime);
    }

    /**
     * Starts the specified OSS data shipping job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartOSSExportResponse
     *
     * @param string         $project
     * @param string         $ossExportName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StartOSSExportResponse
     */
    public function startOSSExportWithOptions($project, $ossExportName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StartOSSExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ossexports/' . $ossExportName . '?action=START',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return StartOSSExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Starts the specified OSS data shipping job.
     *
     * @returns StartOSSExportResponse
     *
     * @param string $project
     * @param string $ossExportName
     *
     * @return StartOSSExportResponse
     */
    public function startOSSExport($project, $ossExportName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startOSSExportWithOptions($project, $ossExportName, $headers, $runtime);
    }

    /**
     * Starts the specified OSS-HDFS data shipping job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartOSSHDFSExportResponse
     *
     * @param string         $project
     * @param string         $ossExportName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StartOSSHDFSExportResponse
     */
    public function startOSSHDFSExportWithOptions($project, $ossExportName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StartOSSHDFSExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/osshdfsexports/' . $ossExportName . '?action=START',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return StartOSSHDFSExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Starts the specified OSS-HDFS data shipping job.
     *
     * @returns StartOSSHDFSExportResponse
     *
     * @param string $project
     * @param string $ossExportName
     *
     * @return StartOSSHDFSExportResponse
     */
    public function startOSSHDFSExport($project, $ossExportName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startOSSHDFSExportWithOptions($project, $ossExportName, $headers, $runtime);
    }

    /**
     * Starts the specified OSS import task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StartOSSIngestionResponse
     *
     * @param string         $project
     * @param string         $ossIngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StartOSSIngestionResponse
     */
    public function startOSSIngestionWithOptions($project, $ossIngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StartOSSIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ossingestions/' . $ossIngestionName . '?action=START',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return StartOSSIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Starts the specified OSS import task.
     *
     * @returns StartOSSIngestionResponse
     *
     * @param string $project
     * @param string $ossIngestionName
     *
     * @return StartOSSIngestionResponse
     */
    public function startOSSIngestion($project, $ossIngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->startOSSIngestionWithOptions($project, $ossIngestionName, $headers, $runtime);
    }

    /**
     * Stops an AzureBlob import task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopAzureBlobIngestionResponse
     *
     * @param string         $project
     * @param string         $azureBlobIngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StopAzureBlobIngestionResponse
     */
    public function stopAzureBlobIngestionWithOptions($project, $azureBlobIngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StopAzureBlobIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/azureblobingestions/' . $azureBlobIngestionName . '?action=STOP',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return StopAzureBlobIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Stops an AzureBlob import task.
     *
     * @returns StopAzureBlobIngestionResponse
     *
     * @param string $project
     * @param string $azureBlobIngestionName
     *
     * @return StopAzureBlobIngestionResponse
     */
    public function stopAzureBlobIngestion($project, $azureBlobIngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopAzureBlobIngestionWithOptions($project, $azureBlobIngestionName, $headers, $runtime);
    }

    /**
     * Stops a specified data transformation job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopETLResponse
     *
     * @param string         $project
     * @param string         $etlName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StopETLResponse
     */
    public function stopETLWithOptions($project, $etlName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StopETL',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/etls/' . $etlName . '?action=STOP',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return StopETLResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Stops a specified data transformation job.
     *
     * @returns StopETLResponse
     *
     * @param string $project
     * @param string $etlName
     *
     * @return StopETLResponse
     */
    public function stopETL($project, $etlName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopETLWithOptions($project, $etlName, $headers, $runtime);
    }

    /**
     * Stops an ES or OpenSearch import job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopElasticsearchIngestionResponse
     *
     * @param string         $project
     * @param string         $elasticsearchIngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StopElasticsearchIngestionResponse
     */
    public function stopElasticsearchIngestionWithSSE($project, $elasticsearchIngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StopElasticsearchIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/elasticsearchingestions/' . $elasticsearchIngestionName . '?action=STOP',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);
        $sseResp = $this->callSSEApi($params, $req, $runtime);

        foreach ($sseResp as $resp) {
            if (null !== $resp->event && null !== $resp->event->data) {
                $data = json_decode($resp->event->data, true);

                yield StopElasticsearchIngestionResponse::fromMap([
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
     * Stops an ES or OpenSearch import job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopElasticsearchIngestionResponse
     *
     * @param string         $project
     * @param string         $elasticsearchIngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StopElasticsearchIngestionResponse
     */
    public function stopElasticsearchIngestionWithOptions($project, $elasticsearchIngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StopElasticsearchIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/elasticsearchingestions/' . $elasticsearchIngestionName . '?action=STOP',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return StopElasticsearchIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Stops an ES or OpenSearch import job.
     *
     * @returns StopElasticsearchIngestionResponse
     *
     * @param string $project
     * @param string $elasticsearchIngestionName
     *
     * @return StopElasticsearchIngestionResponse
     */
    public function stopElasticsearchIngestion($project, $elasticsearchIngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopElasticsearchIngestionWithOptions($project, $elasticsearchIngestionName, $headers, $runtime);
    }

    /**
     * Stops a GCP Cloud Storage file import task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopGCSIngestionResponse
     *
     * @param string         $project
     * @param string         $gcsIngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StopGCSIngestionResponse
     */
    public function stopGCSIngestionWithOptions($project, $gcsIngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StopGCSIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/gcsingestions/' . $gcsIngestionName . '?action=STOP',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'any',
        ]);

        return StopGCSIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Stops a GCP Cloud Storage file import task.
     *
     * @returns StopGCSIngestionResponse
     *
     * @param string $project
     * @param string $gcsIngestionName
     *
     * @return StopGCSIngestionResponse
     */
    public function stopGCSIngestion($project, $gcsIngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopGCSIngestionWithOptions($project, $gcsIngestionName, $headers, $runtime);
    }

    /**
     * Stops a MaxCompute data shipping job.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has the access permissions to all API operations, which poses high security risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must be granted authorization to operate Simple Log Service resources. For more information, see [Create a Resource Access Management (RAM) user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name and region of the project to which the logs belong are identified. For more information about how to query, see [Manage Project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopMaxComputeExportResponse
     *
     * @param string         $project
     * @param string         $mcExportName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StopMaxComputeExportResponse
     */
    public function stopMaxComputeExportWithOptions($project, $mcExportName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StopMaxComputeExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/maxcomputeexports/' . $mcExportName . '?action=STOP',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return StopMaxComputeExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Stops a MaxCompute data shipping job.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has the access permissions to all API operations, which poses high security risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must be granted authorization to operate Simple Log Service resources. For more information, see [Create a Resource Access Management (RAM) user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name and region of the project to which the logs belong are identified. For more information about how to query, see [Manage Project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @returns StopMaxComputeExportResponse
     *
     * @param string $project
     * @param string $mcExportName
     *
     * @return StopMaxComputeExportResponse
     */
    public function stopMaxComputeExport($project, $mcExportName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopMaxComputeExportWithOptions($project, $mcExportName, $headers, $runtime);
    }

    /**
     * Stops the specified OSS data shipping job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopOSSExportResponse
     *
     * @param string         $project
     * @param string         $ossExportName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StopOSSExportResponse
     */
    public function stopOSSExportWithOptions($project, $ossExportName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StopOSSExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ossexports/' . $ossExportName . '?action=STOP',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return StopOSSExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Stops the specified OSS data shipping job.
     *
     * @returns StopOSSExportResponse
     *
     * @param string $project
     * @param string $ossExportName
     *
     * @return StopOSSExportResponse
     */
    public function stopOSSExport($project, $ossExportName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopOSSExportWithOptions($project, $ossExportName, $headers, $runtime);
    }

    /**
     * Stops the specified OSS-HDFS data shipping job.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopOSSHDFSExportResponse
     *
     * @param string         $project
     * @param string         $ossExportName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StopOSSHDFSExportResponse
     */
    public function stopOSSHDFSExportWithOptions($project, $ossExportName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StopOSSHDFSExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/osshdfsexports/' . $ossExportName . '?action=STOP',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return StopOSSHDFSExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Stops the specified OSS-HDFS data shipping job.
     *
     * @returns StopOSSHDFSExportResponse
     *
     * @param string $project
     * @param string $ossExportName
     *
     * @return StopOSSHDFSExportResponse
     */
    public function stopOSSHDFSExport($project, $ossExportName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopOSSHDFSExportWithOptions($project, $ossExportName, $headers, $runtime);
    }

    /**
     * Stops a specified OSS import task.
     *
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopOSSIngestionResponse
     *
     * @param string         $project
     * @param string         $ossIngestionName
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return StopOSSIngestionResponse
     */
    public function stopOSSIngestionWithOptions($project, $ossIngestionName, $headers, $runtime)
    {
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'StopOSSIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ossingestions/' . $ossIngestionName . '?action=STOP',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return StopOSSIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Stops a specified OSS import task.
     *
     * @returns StopOSSIngestionResponse
     *
     * @param string $project
     * @param string $ossIngestionName
     *
     * @return StopOSSIngestionResponse
     */
    public function stopOSSIngestion($project, $ossIngestionName)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopOSSIngestionWithOptions($project, $ossIngestionName, $headers, $runtime);
    }

    /**
     * Submits an asynchronous SQL request.
     *
     * @param request - SubmitAsyncSqlRequest
     * @param headers - SubmitAsyncSqlHeaders
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SubmitAsyncSqlResponse
     *
     * @param string                $project
     * @param SubmitAsyncSqlRequest $request
     * @param SubmitAsyncSqlHeaders $headers
     * @param RuntimeOptions        $runtime
     *
     * @return SubmitAsyncSqlResponse
     */
    public function submitAsyncSqlWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $realHeaders = [];
        if (null !== $headers->commonHeaders) {
            $realHeaders = $headers->commonHeaders;
        }

        if (null !== $headers->accept) {
            @$realHeaders['Accept'] = '' . $headers->accept;
        }

        if (null !== $headers->acceptEncoding) {
            @$realHeaders['Accept-Encoding'] = '' . $headers->acceptEncoding;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $realHeaders,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'SubmitAsyncSql',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/asyncsql',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'none',
            'bodyType' => 'json',
        ]);

        return SubmitAsyncSqlResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Submits an asynchronous SQL request.
     *
     * @param request - SubmitAsyncSqlRequest
     *
     * @returns SubmitAsyncSqlResponse
     *
     * @param string                $project
     * @param SubmitAsyncSqlRequest $request
     *
     * @return SubmitAsyncSqlResponse
     */
    public function submitAsyncSql($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = new SubmitAsyncSqlHeaders([]);

        return $this->submitAsyncSqlWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Creates and adds tags to a resource. You can add tags only to projects.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html)
     * - For more information, see [Authorization rules](https://help.aliyun.com/document_detail/29049.html). The following types of resources are supported: project, Logstore, dashboard, machine group, and Logtail configuration.
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action             | Resource                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
     * | :----------------- | :--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
     * | `log:TagResources` | The resource format varies based on the resource type.-`acs:log:{#regionId}:{#accountId}:project/{#ProjectName}`-`acs:log:${regionName}:${accountId}:project/${projectName}/logstore/${logstoreName}`-`acs:log:${regionName}:${accountId}:project/${projectName}/dashboard/${dashboardName}`-`acs:log:${regionName}:${accountId}:project/${projectName}/machinegroup/${machineGroupName}`-`acs:log:${regionName}:${accountId}:project/${projectName}/logtailconfig/${logtailConfigName}` |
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

        if (null !== $request->tags) {
            @$body['tags'] = $request->tags;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'TagResources',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/tag',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return TagResourcesResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates and adds tags to a resource. You can add tags only to projects.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html)
     * - For more information, see [Authorization rules](https://help.aliyun.com/document_detail/29049.html). The following types of resources are supported: project, Logstore, dashboard, machine group, and Logtail configuration.
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action             | Resource                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
     * | :----------------- | :--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
     * | `log:TagResources` | The resource format varies based on the resource type.-`acs:log:{#regionId}:{#accountId}:project/{#ProjectName}`-`acs:log:${regionName}:${accountId}:project/${projectName}/logstore/${logstoreName}`-`acs:log:${regionName}:${accountId}:project/${projectName}/dashboard/${dashboardName}`-`acs:log:${regionName}:${accountId}:project/${projectName}/machinegroup/${machineGroupName}`-`acs:log:${regionName}:${accountId}:project/${projectName}/logtailconfig/${logtailConfigName}` |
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
     * Removes tags from the specified resources. Currently, only tags for Simple Log Service projects are supported. You can remove multiple or all tags from a single project at a time.
     *
     * @remarks
     * ### Operation description
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high risks. We strongly recommend that you create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The RAM user must have permissions to perform operations on Simple Log Service resources. For more information, see [Create a RAM user and grant permissions](https://help.aliyun.com/document_detail/47664.html).
     * - The name and region of the project to which the logs you want to query belong are determined. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * - For authentication rules, see [Authentication overview](https://help.aliyun.com/document_detail/29049.html). Supported resources include project, logstore, dashboard, machineGroup, and logtailConfig.
     * ### Authentication resources
     * The following table lists the authorization information for this API operation. You can add this information to the Action element of a RAM access policy statement to grant a RAM user or RAM role the permissions to invoke this API operation.
     * |Action | Resource format in authorization policies |
     * | :------------ | :------------ |
     * | `log:UntagResources`  |
     *  Different resource types correspond to different formats.
     *  -`acs:log:{#regionId}:{#accountId}:project/{#ProjectName}`
     *  -`acs:log:${regionName}:${accountId}:project/${projectName}/logstore/${logstoreName} `
     *  -`acs:log:${regionName}:${accountId}:project/${projectName}/dashboard/${dashboardName}`
     *  -`acs:log:${regionName}:${accountId}:project/${projectName}/machinegroup/${machineGroupName}`
     *  -`acs:log:${regionName}:${accountId}:project/${projectName}/logtailconfig/${logtailConfigName}` |
     *
     * @param request - UntagResourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UntagResourcesResponse
     *
     * @param UntagResourcesRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return UntagResourcesResponse
     */
    public function untagResourcesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->all) {
            @$body['all'] = $request->all;
        }

        if (null !== $request->resourceId) {
            @$body['resourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$body['resourceType'] = $request->resourceType;
        }

        if (null !== $request->tags) {
            @$body['tags'] = $request->tags;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UntagResources',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/untag',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UntagResourcesResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Removes tags from the specified resources. Currently, only tags for Simple Log Service projects are supported. You can remove multiple or all tags from a single project at a time.
     *
     * @remarks
     * ### Operation description
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high risks. We strongly recommend that you create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The RAM user must have permissions to perform operations on Simple Log Service resources. For more information, see [Create a RAM user and grant permissions](https://help.aliyun.com/document_detail/47664.html).
     * - The name and region of the project to which the logs you want to query belong are determined. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * - For authentication rules, see [Authentication overview](https://help.aliyun.com/document_detail/29049.html). Supported resources include project, logstore, dashboard, machineGroup, and logtailConfig.
     * ### Authentication resources
     * The following table lists the authorization information for this API operation. You can add this information to the Action element of a RAM access policy statement to grant a RAM user or RAM role the permissions to invoke this API operation.
     * |Action | Resource format in authorization policies |
     * | :------------ | :------------ |
     * | `log:UntagResources`  |
     *  Different resource types correspond to different formats.
     *  -`acs:log:{#regionId}:{#accountId}:project/{#ProjectName}`
     *  -`acs:log:${regionName}:${accountId}:project/${projectName}/logstore/${logstoreName} `
     *  -`acs:log:${regionName}:${accountId}:project/${projectName}/dashboard/${dashboardName}`
     *  -`acs:log:${regionName}:${accountId}:project/${projectName}/machinegroup/${machineGroupName}`
     *  -`acs:log:${regionName}:${accountId}:project/${projectName}/logtailconfig/${logtailConfigName}` |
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
     * Updates process-level configurations.
     *
     * @param tmpReq - UpdateAgentInstanceConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAgentInstanceConfigResponse
     *
     * @param string                           $configType
     * @param UpdateAgentInstanceConfigRequest $tmpReq
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return UpdateAgentInstanceConfigResponse
     */
    public function updateAgentInstanceConfigWithOptions($configType, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new UpdateAgentInstanceConfigShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->attributes) {
            $request->attributesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->attributes, 'attributes', 'json');
        }

        $query = [];
        if (null !== $request->attributesShrink) {
            @$query['attributes'] = $request->attributesShrink;
        }

        $body = [];
        if (null !== $request->config) {
            @$body['config'] = $request->config;
        }

        if (null !== $request->grayConfigs) {
            @$body['grayConfigs'] = $request->grayConfigs;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAgentInstanceConfig',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/agentinstanceconfigs/' . $configType . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateAgentInstanceConfigResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates process-level configurations.
     *
     * @param request - UpdateAgentInstanceConfigRequest
     *
     * @returns UpdateAgentInstanceConfigResponse
     *
     * @param string                           $configType
     * @param UpdateAgentInstanceConfigRequest $request
     *
     * @return UpdateAgentInstanceConfigResponse
     */
    public function updateAgentInstanceConfig($configType, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAgentInstanceConfigWithOptions($configType, $request, $headers, $runtime);
    }

    /**
     * Updates an alert rule.
     *
     * @param request - UpdateAlertRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAlertResponse
     *
     * @param string             $project
     * @param string             $alertName
     * @param UpdateAlertRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return UpdateAlertResponse
     */
    public function updateAlertWithOptions($project, $alertName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->schedule) {
            @$body['schedule'] = $request->schedule;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAlert',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/alerts/' . $alertName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateAlertResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates an alert rule.
     *
     * @param request - UpdateAlertRequest
     *
     * @returns UpdateAlertResponse
     *
     * @param string             $project
     * @param string             $alertName
     * @param UpdateAlertRequest $request
     *
     * @return UpdateAlertResponse
     */
    public function updateAlert($project, $alertName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAlertWithOptions($project, $alertName, $request, $headers, $runtime);
    }

    /**
     * Updates a dataset.
     *
     * @remarks
     * The endpoint for this API operation can only be China (Shanghai) or Singapore.
     *
     * @param request - UpdateAnnotationDataSetRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAnnotationDataSetResponse
     *
     * @param string                         $datasetId
     * @param UpdateAnnotationDataSetRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateAnnotationDataSetResponse
     */
    public function updateAnnotationDataSetWithOptions($datasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateAnnotationDataSet',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/annotationdataset/' . $datasetId . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateAnnotationDataSetResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates a dataset.
     *
     * @remarks
     * The endpoint for this API operation can only be China (Shanghai) or Singapore.
     *
     * @param request - UpdateAnnotationDataSetRequest
     *
     * @returns UpdateAnnotationDataSetResponse
     *
     * @param string                         $datasetId
     * @param UpdateAnnotationDataSetRequest $request
     *
     * @return UpdateAnnotationDataSetResponse
     */
    public function updateAnnotationDataSet($datasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAnnotationDataSetWithOptions($datasetId, $request, $headers, $runtime);
    }

    /**
     * Updates a tag table. When updating a tag set, only the names of the tags in the set can be updated. Other attributes cannot be updated.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @param request - UpdateAnnotationLabelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAnnotationLabelResponse
     *
     * @param UpdateAnnotationLabelRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return UpdateAnnotationLabelResponse
     */
    public function updateAnnotationLabelWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateAnnotationLabel',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ml/annotationlabel',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateAnnotationLabelResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates a tag table. When updating a tag set, only the names of the tags in the set can be updated. Other attributes cannot be updated.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai) or Singapore.
     *
     * @param request - UpdateAnnotationLabelRequest
     *
     * @returns UpdateAnnotationLabelResponse
     *
     * @param UpdateAnnotationLabelRequest $request
     *
     * @return UpdateAnnotationLabelResponse
     */
    public function updateAnnotationLabel($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAnnotationLabelWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates the resource whitelist and description of a specified API key.
     *
     * @remarks
     * ## Request notes
     * - `apiKeyName` cannot be modified.
     * - `allowedStores` cannot be empty.
     * - The update takes effect immediately.
     * - You can update the resources even if the API key is in the Disabled state.
     * - This API operation is not used to rotate the plaintext of an API key.
     *
     * @param request - UpdateApiKeyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateApiKeyResponse
     *
     * @param string              $project
     * @param string              $apiKeyName
     * @param UpdateApiKeyRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return UpdateApiKeyResponse
     */
    public function updateApiKeyWithOptions($project, $apiKeyName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->allowedStores) {
            @$body['allowedStores'] = $request->allowedStores;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateApiKey',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/apikeys/' . $apiKeyName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateApiKeyResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the resource whitelist and description of a specified API key.
     *
     * @remarks
     * ## Request notes
     * - `apiKeyName` cannot be modified.
     * - `allowedStores` cannot be empty.
     * - The update takes effect immediately.
     * - You can update the resources even if the API key is in the Disabled state.
     * - This API operation is not used to rotate the plaintext of an API key.
     *
     * @param request - UpdateApiKeyRequest
     *
     * @returns UpdateApiKeyResponse
     *
     * @param string              $project
     * @param string              $apiKeyName
     * @param UpdateApiKeyRequest $request
     *
     * @return UpdateApiKeyResponse
     */
    public function updateApiKey($project, $apiKeyName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateApiKeyWithOptions($project, $apiKeyName, $request, $headers, $runtime);
    }

    /**
     * Updates an Azure Blob ingestion task.
     *
     * @param request - UpdateAzureBlobIngestionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateAzureBlobIngestionResponse
     *
     * @param string                          $project
     * @param string                          $azureBlobIngestionName
     * @param UpdateAzureBlobIngestionRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateAzureBlobIngestionResponse
     */
    public function updateAzureBlobIngestionWithOptions($project, $azureBlobIngestionName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->schedule) {
            @$body['schedule'] = $request->schedule;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateAzureBlobIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/azureblobingestions/' . $azureBlobIngestionName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateAzureBlobIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates an Azure Blob ingestion task.
     *
     * @param request - UpdateAzureBlobIngestionRequest
     *
     * @returns UpdateAzureBlobIngestionResponse
     *
     * @param string                          $project
     * @param string                          $azureBlobIngestionName
     * @param UpdateAzureBlobIngestionRequest $request
     *
     * @return UpdateAzureBlobIngestionResponse
     */
    public function updateAzureBlobIngestion($project, $azureBlobIngestionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateAzureBlobIngestionWithOptions($project, $azureBlobIngestionName, $request, $headers, $runtime);
    }

    /**
     * Modifies a Logtail configuration.
     *
     * @remarks
     * ### [](#)Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - After you update a Logtail configuration that is applied to a machine group, the new configuration immediately takes effect.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a RAM user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * - The Logtail configuration is planned out. For more information, see [Logtail configurations](https://help.aliyun.com/document_detail/29058.html).
     *
     * @param request - UpdateConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateConfigResponse
     *
     * @param string              $project
     * @param string              $configName
     * @param UpdateConfigRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return UpdateConfigResponse
     */
    public function updateConfigWithOptions($project, $configName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateConfig',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/configs/' . $configName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateConfigResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Modifies a Logtail configuration.
     *
     * @remarks
     * ### [](#)Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - After you update a Logtail configuration that is applied to a machine group, the new configuration immediately takes effect.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a RAM user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong and the region of the project. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * - The Logtail configuration is planned out. For more information, see [Logtail configurations](https://help.aliyun.com/document_detail/29058.html).
     *
     * @param request - UpdateConfigRequest
     *
     * @returns UpdateConfigResponse
     *
     * @param string              $project
     * @param string              $configName
     * @param UpdateConfigRequest $request
     *
     * @return UpdateConfigResponse
     */
    public function updateConfig($project, $configName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateConfigWithOptions($project, $configName, $request, $headers, $runtime);
    }

    /**
     * Updates the attributes of a consumer group.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action                    | Resource                                                                                                          |
     * | :------------------------ | :---------------------------------------------------------------------------------------------------------------- |
     * | `log:UpdateConsumerGroup` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#logstoreName}/consumergroup/{#ConsumerGroup}` |
     *
     * @param request - UpdateConsumerGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateConsumerGroupResponse
     *
     * @param string                     $project
     * @param string                     $logstore
     * @param string                     $consumerGroup
     * @param UpdateConsumerGroupRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateConsumerGroupResponse
     */
    public function updateConsumerGroupWithOptions($project, $logstore, $consumerGroup, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->order) {
            @$body['order'] = $request->order;
        }

        if (null !== $request->timeout) {
            @$body['timeout'] = $request->timeout;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateConsumerGroup',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/consumergroups/' . $consumerGroup . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateConsumerGroupResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the attributes of a consumer group.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action                    | Resource                                                                                                          |
     * | :------------------------ | :---------------------------------------------------------------------------------------------------------------- |
     * | `log:UpdateConsumerGroup` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#logstoreName}/consumergroup/{#ConsumerGroup}` |
     *
     * @param request - UpdateConsumerGroupRequest
     *
     * @returns UpdateConsumerGroupResponse
     *
     * @param string                     $project
     * @param string                     $logstore
     * @param string                     $consumerGroup
     * @param UpdateConsumerGroupRequest $request
     *
     * @return UpdateConsumerGroupResponse
     */
    public function updateConsumerGroup($project, $logstore, $consumerGroup, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateConsumerGroupWithOptions($project, $logstore, $consumerGroup, $request, $headers, $runtime);
    }

    /**
     * Updates the display name, description, and referenced sources of a context model.
     *
     * @param request - UpdateContextModelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateContextModelResponse
     *
     * @param string                    $name
     * @param UpdateContextModelRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateContextModelResponse
     */
    public function updateContextModelWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->sources) {
            @$body['sources'] = $request->sources;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateContextModel',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/context-models/' . $name . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateContextModelResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the display name, description, and referenced sources of a context model.
     *
     * @param request - UpdateContextModelRequest
     *
     * @returns UpdateContextModelResponse
     *
     * @param string                    $name
     * @param UpdateContextModelRequest $request
     *
     * @return UpdateContextModelResponse
     */
    public function updateContextModel($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateContextModelWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Updates a dashboard.
     *
     * @remarks
     * ### Operation description
     * The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     *
     * @param request - UpdateDashboardRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDashboardResponse
     *
     * @param string                 $project
     * @param string                 $dashboardName
     * @param UpdateDashboardRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateDashboardResponse
     */
    public function updateDashboardWithOptions($project, $dashboardName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->attribute) {
            @$body['attribute'] = $request->attribute;
        }

        if (null !== $request->charts) {
            @$body['charts'] = $request->charts;
        }

        if (null !== $request->dashboardName) {
            @$body['dashboardName'] = $request->dashboardName;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDashboard',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/dashboards/' . $dashboardName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateDashboardResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates a dashboard.
     *
     * @remarks
     * ### Operation description
     * The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     *
     * @param request - UpdateDashboardRequest
     *
     * @returns UpdateDashboardResponse
     *
     * @param string                 $project
     * @param string                 $dashboardName
     * @param UpdateDashboardRequest $request
     *
     * @return UpdateDashboardResponse
     */
    public function updateDashboard($project, $dashboardName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDashboardWithOptions($project, $dashboardName, $request, $headers, $runtime);
    }

    /**
     * Updates the configuration of a specified DataAgent, including the display name, description, system prompt, assumed RAM role, and associated context models.
     *
     * @remarks
     * ## Full replacement, not partial update
     * - Optional fields omitted in the request body are reset to empty values instead of retaining their original values. For example, if you only want to modify the description, you must still submit the original values of displayName and systemPrompt. Otherwise, they will be cleared.
     * - Call GetDataAgent to retrieve the current configuration, modify it, and then submit the full replacement.
     * ## Required fields
     * - contextModels and roleArn are required. If they are missing, a 400 error is returned. contextModels must be associated with at least one context model.
     * ## Unmodifiable name
     * - The name in the path is only used to locate the resource and cannot be modified. To change the name, delete the DataAgent and create a new one.
     * ## PassRole permission
     * - When you call this operation as a RAM user or by assuming a role, the caller must have the ram:PassRole permission on the role specified by roleArn. Otherwise, a 401 error is returned.
     *
     * @param request - UpdateDataAgentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDataAgentResponse
     *
     * @param string                 $name
     * @param UpdateDataAgentRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateDataAgentResponse
     */
    public function updateDataAgentWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->contextModels) {
            @$body['contextModels'] = $request->contextModels;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->roleArn) {
            @$body['roleArn'] = $request->roleArn;
        }

        if (null !== $request->systemPrompt) {
            @$body['systemPrompt'] = $request->systemPrompt;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDataAgent',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/dataagents/' . $name . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDataAgentResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the configuration of a specified DataAgent, including the display name, description, system prompt, assumed RAM role, and associated context models.
     *
     * @remarks
     * ## Full replacement, not partial update
     * - Optional fields omitted in the request body are reset to empty values instead of retaining their original values. For example, if you only want to modify the description, you must still submit the original values of displayName and systemPrompt. Otherwise, they will be cleared.
     * - Call GetDataAgent to retrieve the current configuration, modify it, and then submit the full replacement.
     * ## Required fields
     * - contextModels and roleArn are required. If they are missing, a 400 error is returned. contextModels must be associated with at least one context model.
     * ## Unmodifiable name
     * - The name in the path is only used to locate the resource and cannot be modified. To change the name, delete the DataAgent and create a new one.
     * ## PassRole permission
     * - When you call this operation as a RAM user or by assuming a role, the caller must have the ram:PassRole permission on the role specified by roleArn. Otherwise, a 401 error is returned.
     *
     * @param request - UpdateDataAgentRequest
     *
     * @returns UpdateDataAgentResponse
     *
     * @param string                 $name
     * @param UpdateDataAgentRequest $request
     *
     * @return UpdateDataAgentResponse
     */
    public function updateDataAgent($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDataAgentWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Updates the configuration of a specified data transformation job and restarts it.
     *
     * @param request - UpdateETLRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateETLResponse
     *
     * @param string           $project
     * @param string           $etlName
     * @param UpdateETLRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return UpdateETLResponse
     */
    public function updateETLWithOptions($project, $etlName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateETL',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/etls/' . $etlName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateETLResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the configuration of a specified data transformation job and restarts it.
     *
     * @param request - UpdateETLRequest
     *
     * @returns UpdateETLResponse
     *
     * @param string           $project
     * @param string           $etlName
     * @param UpdateETLRequest $request
     *
     * @return UpdateETLResponse
     */
    public function updateETL($project, $etlName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateETLWithOptions($project, $etlName, $request, $headers, $runtime);
    }

    /**
     * Updates an ES or OpenSearch ingestion task.
     *
     * @param request - UpdateElasticsearchIngestionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateElasticsearchIngestionResponse
     *
     * @param string                              $project
     * @param string                              $elasticsearchIngestionName
     * @param UpdateElasticsearchIngestionRequest $request
     * @param string[]                            $headers
     * @param RuntimeOptions                      $runtime
     *
     * @return UpdateElasticsearchIngestionResponse
     */
    public function updateElasticsearchIngestionWithOptions($project, $elasticsearchIngestionName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->schedule) {
            @$body['schedule'] = $request->schedule;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateElasticsearchIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/elasticsearchingestions/' . $elasticsearchIngestionName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateElasticsearchIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates an ES or OpenSearch ingestion task.
     *
     * @param request - UpdateElasticsearchIngestionRequest
     *
     * @returns UpdateElasticsearchIngestionResponse
     *
     * @param string                              $project
     * @param string                              $elasticsearchIngestionName
     * @param UpdateElasticsearchIngestionRequest $request
     *
     * @return UpdateElasticsearchIngestionResponse
     */
    public function updateElasticsearchIngestion($project, $elasticsearchIngestionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateElasticsearchIngestionWithOptions($project, $elasticsearchIngestionName, $request, $headers, $runtime);
    }

    /**
     * Updates a GCP Cloud Storage file ingestion job.
     *
     * @param request - UpdateGCSIngestionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateGCSIngestionResponse
     *
     * @param string                    $project
     * @param string                    $gcsIngestionName
     * @param UpdateGCSIngestionRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateGCSIngestionResponse
     */
    public function updateGCSIngestionWithOptions($project, $gcsIngestionName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateGCSIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/gcsingestions/' . $gcsIngestionName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'any',
        ]);

        return UpdateGCSIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates a GCP Cloud Storage file ingestion job.
     *
     * @param request - UpdateGCSIngestionRequest
     *
     * @returns UpdateGCSIngestionResponse
     *
     * @param string                    $project
     * @param string                    $gcsIngestionName
     * @param UpdateGCSIngestionRequest $request
     *
     * @return UpdateGCSIngestionResponse
     */
    public function updateGCSIngestion($project, $gcsIngestionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateGCSIngestionWithOptions($project, $gcsIngestionName, $request, $headers, $runtime);
    }

    /**
     * Updates the index information of a Logstore.
     *
     * @remarks
     * ### Operation description
     * The Host consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     *
     * @param request - UpdateIndexRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateIndexResponse
     *
     * @param string             $project
     * @param string             $logstore
     * @param UpdateIndexRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return UpdateIndexResponse
     */
    public function updateIndexWithOptions($project, $logstore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateIndex',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/index',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateIndexResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the index information of a Logstore.
     *
     * @remarks
     * ### Operation description
     * The Host consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     *
     * @param request - UpdateIndexRequest
     *
     * @returns UpdateIndexResponse
     *
     * @param string             $project
     * @param string             $logstore
     * @param UpdateIndexRequest $request
     *
     * @return UpdateIndexResponse
     */
    public function updateIndex($project, $logstore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateIndexWithOptions($project, $logstore, $request, $headers, $runtime);
    }

    /**
     * Updates the attributes of a Logstore.
     *
     * @remarks
     * ### Operation description
     * - Before updating a Logstore, call the GetLogStore operation to obtain the current Logstore configuration. Modify the configuration as needed and pass it as parameters to the UpdateLogStore operation.
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. Specify the project in the Host.
     * - An AccessKey pair has been created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     *  An Alibaba Cloud account AccessKey pair has access permissions on all API operations. This poses a high security risk. We recommend that you create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The RAM user must have the required permissions on Simple Log Service EPS resources. For more information, see [Create a RAM user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have determined the project name, region, and Logstore name for the logs you want to query. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * Operation logs are generated when you call this operation.
     * ### Authentication resources
     * The following table lists the authorization information for this API operation. You can add the information to the Action element in a RAM access policy statement to grant a Resource Access Management (RAM) user or RAM role the permissions to invoke this API operation.
     * | Action | Resource |
     * | :------------ | :------------ |
     * | `log:UpdateLogStore`  | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}`  |
     *
     * @param request - UpdateLogStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateLogStoreResponse
     *
     * @param string                $project
     * @param string                $logstore
     * @param UpdateLogStoreRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return UpdateLogStoreResponse
     */
    public function updateLogStoreWithOptions($project, $logstore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->appendMeta) {
            @$body['appendMeta'] = $request->appendMeta;
        }

        if (null !== $request->autoSplit) {
            @$body['autoSplit'] = $request->autoSplit;
        }

        if (null !== $request->enableTracking) {
            @$body['enable_tracking'] = $request->enableTracking;
        }

        if (null !== $request->encryptConf) {
            @$body['encrypt_conf'] = $request->encryptConf;
        }

        if (null !== $request->hotTtl) {
            @$body['hot_ttl'] = $request->hotTtl;
        }

        if (null !== $request->infrequentAccessTTL) {
            @$body['infrequentAccessTTL'] = $request->infrequentAccessTTL;
        }

        if (null !== $request->logstoreName) {
            @$body['logstoreName'] = $request->logstoreName;
        }

        if (null !== $request->maxSplitShard) {
            @$body['maxSplitShard'] = $request->maxSplitShard;
        }

        if (null !== $request->mode) {
            @$body['mode'] = $request->mode;
        }

        if (null !== $request->shardCount) {
            @$body['shardCount'] = $request->shardCount;
        }

        if (null !== $request->shardingPolicy) {
            @$body['shardingPolicy'] = $request->shardingPolicy;
        }

        if (null !== $request->telemetryType) {
            @$body['telemetryType'] = $request->telemetryType;
        }

        if (null !== $request->ttl) {
            @$body['ttl'] = $request->ttl;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateLogStore',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateLogStoreResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the attributes of a Logstore.
     *
     * @remarks
     * ### Operation description
     * - Before updating a Logstore, call the GetLogStore operation to obtain the current Logstore configuration. Modify the configuration as needed and pass it as parameters to the UpdateLogStore operation.
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. Specify the project in the Host.
     * - An AccessKey pair has been created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     *  An Alibaba Cloud account AccessKey pair has access permissions on all API operations. This poses a high security risk. We recommend that you create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The RAM user must have the required permissions on Simple Log Service EPS resources. For more information, see [Create a RAM user and authorization](https://help.aliyun.com/document_detail/47664.html).
     * - You have determined the project name, region, and Logstore name for the logs you want to query. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * Operation logs are generated when you call this operation.
     * ### Authentication resources
     * The following table lists the authorization information for this API operation. You can add the information to the Action element in a RAM access policy statement to grant a Resource Access Management (RAM) user or RAM role the permissions to invoke this API operation.
     * | Action | Resource |
     * | :------------ | :------------ |
     * | `log:UpdateLogStore`  | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/logstore/{#LogstoreName}`  |
     *
     * @param request - UpdateLogStoreRequest
     *
     * @returns UpdateLogStoreResponse
     *
     * @param string                $project
     * @param string                $logstore
     * @param UpdateLogStoreRequest $request
     *
     * @return UpdateLogStoreResponse
     */
    public function updateLogStore($project, $logstore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateLogStoreWithOptions($project, $logstore, $request, $headers, $runtime);
    }

    /**
     * Updates the encryption configuration of a Logstore. You can create an encryption configuration for a Logstore, or enable or disable log encryption.
     *
     * @remarks
     * ## Limits
     * After you select an encryption mechanism for data encryption for the first time, you cannot secret key encryption mechanism. You also cannot secret key encryption algorithm or encryption type. You can only enable or disable the encryption feature by using the enable parameter.
     * For example, if you select the service key provided by Simple Log Service as the encryption mechanism for the first time, you cannot change it to Bring Your Own Key (BYOK) later.
     * ## Create an encryption configuration.
     * ### Encrypt data by using the service key provided by Simple Log Service
     * No additional operations are required. Simple Log Service manages encryption and keys.
     * When you create an encryption configuration, you must specify the enable and encryptType parameters.
     * ### Encrypt data by using Bring Your Own Key (BYOK)
     * You must create a KMS master key first. Simple Log Service uses the key provided by the user to encrypt logs.
     * When you create an encryption configuration, you must specify the enable, encryptType, and userCmkInfo parameters.
     * ## Enable or disable log encryption
     * After you create an encryption configuration for the first time, you cannot change the encryption mechanism. However, you can enable or disable log encryption by using the enable parameter.
     *
     * @param request - UpdateLogStoreEncryptionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateLogStoreEncryptionResponse
     *
     * @param string                          $project
     * @param string                          $logstore
     * @param UpdateLogStoreEncryptionRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return UpdateLogStoreEncryptionResponse
     */
    public function updateLogStoreEncryptionWithOptions($project, $logstore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->enable) {
            @$body['enable'] = $request->enable;
        }

        if (null !== $request->encryptType) {
            @$body['encryptType'] = $request->encryptType;
        }

        if (null !== $request->userCmkInfo) {
            @$body['userCmkInfo'] = $request->userCmkInfo;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateLogStoreEncryption',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/encryption',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateLogStoreEncryptionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the encryption configuration of a Logstore. You can create an encryption configuration for a Logstore, or enable or disable log encryption.
     *
     * @remarks
     * ## Limits
     * After you select an encryption mechanism for data encryption for the first time, you cannot secret key encryption mechanism. You also cannot secret key encryption algorithm or encryption type. You can only enable or disable the encryption feature by using the enable parameter.
     * For example, if you select the service key provided by Simple Log Service as the encryption mechanism for the first time, you cannot change it to Bring Your Own Key (BYOK) later.
     * ## Create an encryption configuration.
     * ### Encrypt data by using the service key provided by Simple Log Service
     * No additional operations are required. Simple Log Service manages encryption and keys.
     * When you create an encryption configuration, you must specify the enable and encryptType parameters.
     * ### Encrypt data by using Bring Your Own Key (BYOK)
     * You must create a KMS master key first. Simple Log Service uses the key provided by the user to encrypt logs.
     * When you create an encryption configuration, you must specify the enable, encryptType, and userCmkInfo parameters.
     * ## Enable or disable log encryption
     * After you create an encryption configuration for the first time, you cannot change the encryption mechanism. However, you can enable or disable log encryption by using the enable parameter.
     *
     * @param request - UpdateLogStoreEncryptionRequest
     *
     * @returns UpdateLogStoreEncryptionResponse
     *
     * @param string                          $project
     * @param string                          $logstore
     * @param UpdateLogStoreEncryptionRequest $request
     *
     * @return UpdateLogStoreEncryptionResponse
     */
    public function updateLogStoreEncryption($project, $logstore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateLogStoreEncryptionWithOptions($project, $logstore, $request, $headers, $runtime);
    }

    /**
     * Updates the metering mode of a Logstore.
     *
     * @param request - UpdateLogStoreMeteringModeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateLogStoreMeteringModeResponse
     *
     * @param string                            $project
     * @param string                            $logstore
     * @param UpdateLogStoreMeteringModeRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return UpdateLogStoreMeteringModeResponse
     */
    public function updateLogStoreMeteringModeWithOptions($project, $logstore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->meteringMode) {
            @$body['meteringMode'] = $request->meteringMode;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateLogStoreMeteringMode',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/meteringmode',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateLogStoreMeteringModeResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the metering mode of a Logstore.
     *
     * @param request - UpdateLogStoreMeteringModeRequest
     *
     * @returns UpdateLogStoreMeteringModeResponse
     *
     * @param string                            $project
     * @param string                            $logstore
     * @param UpdateLogStoreMeteringModeRequest $request
     *
     * @return UpdateLogStoreMeteringModeResponse
     */
    public function updateLogStoreMeteringMode($project, $logstore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateLogStoreMeteringModeWithOptions($project, $logstore, $request, $headers, $runtime);
    }

    /**
     * Updates the write processor associated with a Logstore.
     *
     * @param request - UpdateLogStoreProcessorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateLogStoreProcessorResponse
     *
     * @param string                         $project
     * @param string                         $logstore
     * @param UpdateLogStoreProcessorRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateLogStoreProcessorResponse
     */
    public function updateLogStoreProcessorWithOptions($project, $logstore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->processorName) {
            @$body['processorName'] = $request->processorName;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateLogStoreProcessor',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/processor',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateLogStoreProcessorResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the write processor associated with a Logstore.
     *
     * @param request - UpdateLogStoreProcessorRequest
     *
     * @returns UpdateLogStoreProcessorResponse
     *
     * @param string                         $project
     * @param string                         $logstore
     * @param UpdateLogStoreProcessorRequest $request
     *
     * @return UpdateLogStoreProcessorResponse
     */
    public function updateLogStoreProcessor($project, $logstore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateLogStoreProcessorWithOptions($project, $logstore, $request, $headers, $runtime);
    }

    /**
     * Updates the service log configurations of a project.
     *
     * @remarks
     * The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     *
     * @param request - UpdateLoggingRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateLoggingResponse
     *
     * @param string               $project
     * @param UpdateLoggingRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateLoggingResponse
     */
    public function updateLoggingWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->loggingDetails) {
            @$body['loggingDetails'] = $request->loggingDetails;
        }

        if (null !== $request->loggingProject) {
            @$body['loggingProject'] = $request->loggingProject;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateLogging',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logging',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateLoggingResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the service log configurations of a project.
     *
     * @remarks
     * The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     *
     * @param request - UpdateLoggingRequest
     *
     * @returns UpdateLoggingResponse
     *
     * @param string               $project
     * @param UpdateLoggingRequest $request
     *
     * @return UpdateLoggingResponse
     */
    public function updateLogging($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateLoggingWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Updates log data in a specified Logstore under the specified Project.
     *
     * @remarks
     * The Host consists of the Project name and the Log Service endpoint. You need to specify the Project in the Host.
     *
     * @param request - UpdateLogsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateLogsResponse
     *
     * @param string            $project
     * @param string            $logstore
     * @param UpdateLogsRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return UpdateLogsResponse
     */
    public function updateLogsWithOptions($project, $logstore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->data) {
            @$body['data'] = $request->data;
        }

        if (null !== $request->from) {
            @$body['from'] = $request->from;
        }

        if (null !== $request->query) {
            @$body['query'] = $request->query;
        }

        if (null !== $request->rowId) {
            @$body['rowId'] = $request->rowId;
        }

        if (null !== $request->to) {
            @$body['to'] = $request->to;
        }

        if (null !== $request->updateMode) {
            @$body['updateMode'] = $request->updateMode;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateLogs',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/logstores/' . $logstore . '/updatelogs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateLogsResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates log data in a specified Logstore under the specified Project.
     *
     * @remarks
     * The Host consists of the Project name and the Log Service endpoint. You need to specify the Project in the Host.
     *
     * @param request - UpdateLogsRequest
     *
     * @returns UpdateLogsResponse
     *
     * @param string            $project
     * @param string            $logstore
     * @param UpdateLogsRequest $request
     *
     * @return UpdateLogsResponse
     */
    public function updateLogs($project, $logstore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateLogsWithOptions($project, $logstore, $request, $headers, $runtime);
    }

    /**
     * Updates the Logtail pipeline configuration.
     *
     * @param request - UpdateLogtailPipelineConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateLogtailPipelineConfigResponse
     *
     * @param string                             $project
     * @param string                             $configName
     * @param UpdateLogtailPipelineConfigRequest $request
     * @param string[]                           $headers
     * @param RuntimeOptions                     $runtime
     *
     * @return UpdateLogtailPipelineConfigResponse
     */
    public function updateLogtailPipelineConfigWithOptions($project, $configName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->aggregators) {
            @$body['aggregators'] = $request->aggregators;
        }

        if (null !== $request->configName) {
            @$body['configName'] = $request->configName;
        }

        if (null !== $request->flushers) {
            @$body['flushers'] = $request->flushers;
        }

        if (null !== $request->global) {
            @$body['global'] = $request->global;
        }

        if (null !== $request->inputs) {
            @$body['inputs'] = $request->inputs;
        }

        if (null !== $request->logSample) {
            @$body['logSample'] = $request->logSample;
        }

        if (null !== $request->processors) {
            @$body['processors'] = $request->processors;
        }

        if (null !== $request->task) {
            @$body['task'] = $request->task;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateLogtailPipelineConfig',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/pipelineconfigs/' . $configName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateLogtailPipelineConfigResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the Logtail pipeline configuration.
     *
     * @param request - UpdateLogtailPipelineConfigRequest
     *
     * @returns UpdateLogtailPipelineConfigResponse
     *
     * @param string                             $project
     * @param string                             $configName
     * @param UpdateLogtailPipelineConfigRequest $request
     *
     * @return UpdateLogtailPipelineConfigResponse
     */
    public function updateLogtailPipelineConfig($project, $configName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateLogtailPipelineConfigWithOptions($project, $configName, $request, $headers, $runtime);
    }

    /**
     * Modifies the configurations of a machine group.
     *
     * @remarks
     * ### Operation description
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project name in the host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions for all API operations, which poses high security risks. Create and use a RAM user for API access or routine O&M. The RAM user must have permissions to manage Simple Log Service EPS resources. For more information, see [Create a RAM user and grant permissions](https://help.aliyun.com/document_detail/47664.html).
     * - Identify the name and region of the project to which the logs you want to query belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * ### Authentication resources
     * The following table lists the authorization information for this API operation. You can add this information to the Action element of a RAM access policy statement to grant RAM users or RAM roles the permissions to call this API operation.
     * |Action |Resource |
     * | :------------ | :------------ |
     * | `log:UpdateMachineGroup` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/machinegroup/{#MachineGroupName}` |
     *
     * @param request - UpdateMachineGroupRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMachineGroupResponse
     *
     * @param string                    $project
     * @param string                    $groupName
     * @param UpdateMachineGroupRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateMachineGroupResponse
     */
    public function updateMachineGroupWithOptions($project, $groupName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->groupAttribute) {
            @$body['groupAttribute'] = $request->groupAttribute;
        }

        if (null !== $request->groupName) {
            @$body['groupName'] = $request->groupName;
        }

        if (null !== $request->groupType) {
            @$body['groupType'] = $request->groupType;
        }

        if (null !== $request->machineIdentifyType) {
            @$body['machineIdentifyType'] = $request->machineIdentifyType;
        }

        if (null !== $request->machineList) {
            @$body['machineList'] = $request->machineList;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMachineGroup',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/machinegroups/' . $groupName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateMachineGroupResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Modifies the configurations of a machine group.
     *
     * @remarks
     * ### Operation description
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project name in the host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions for all API operations, which poses high security risks. Create and use a RAM user for API access or routine O&M. The RAM user must have permissions to manage Simple Log Service EPS resources. For more information, see [Create a RAM user and grant permissions](https://help.aliyun.com/document_detail/47664.html).
     * - Identify the name and region of the project to which the logs you want to query belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * ### Authentication resources
     * The following table lists the authorization information for this API operation. You can add this information to the Action element of a RAM access policy statement to grant RAM users or RAM roles the permissions to call this API operation.
     * |Action |Resource |
     * | :------------ | :------------ |
     * | `log:UpdateMachineGroup` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/machinegroup/{#MachineGroupName}` |
     *
     * @param request - UpdateMachineGroupRequest
     *
     * @returns UpdateMachineGroupResponse
     *
     * @param string                    $project
     * @param string                    $groupName
     * @param UpdateMachineGroupRequest $request
     *
     * @return UpdateMachineGroupResponse
     */
    public function updateMachineGroup($project, $groupName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMachineGroupWithOptions($project, $groupName, $request, $headers, $runtime);
    }

    /**
     * Modifies the machine list in a machine group by adding or removing machines.
     *
     * @remarks
     * In the request syntax, the Host consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     *
     * @param request - UpdateMachineGroupMachineRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMachineGroupMachineResponse
     *
     * @param string                           $project
     * @param string                           $machineGroup
     * @param UpdateMachineGroupMachineRequest $request
     * @param string[]                         $headers
     * @param RuntimeOptions                   $runtime
     *
     * @return UpdateMachineGroupMachineResponse
     */
    public function updateMachineGroupMachineWithOptions($project, $machineGroup, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $query = [];
        if (null !== $request->action) {
            @$query['action'] = $request->action;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => $request->body,
        ]);
        $params = new Params([
            'action' => 'UpdateMachineGroupMachine',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/machinegroups/' . $machineGroup . '/machines',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateMachineGroupMachineResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Modifies the machine list in a machine group by adding or removing machines.
     *
     * @remarks
     * In the request syntax, the Host consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     *
     * @param request - UpdateMachineGroupMachineRequest
     *
     * @returns UpdateMachineGroupMachineResponse
     *
     * @param string                           $project
     * @param string                           $machineGroup
     * @param UpdateMachineGroupMachineRequest $request
     *
     * @return UpdateMachineGroupMachineResponse
     */
    public function updateMachineGroupMachine($project, $machineGroup, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMachineGroupMachineWithOptions($project, $machineGroup, $request, $headers, $runtime);
    }

    /**
     * Updates a materialized view.
     *
     * @param request - UpdateMaterializedViewRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMaterializedViewResponse
     *
     * @param string                        $project
     * @param string                        $name
     * @param UpdateMaterializedViewRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateMaterializedViewResponse
     */
    public function updateMaterializedViewWithOptions($project, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->aggIntervalMins) {
            @$body['aggIntervalMins'] = $request->aggIntervalMins;
        }

        if (null !== $request->enable) {
            @$body['enable'] = $request->enable;
        }

        if (null !== $request->originalSql) {
            @$body['originalSql'] = $request->originalSql;
        }

        if (null !== $request->ttl) {
            @$body['ttl'] = $request->ttl;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMaterializedView',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/materializedviews/' . $name . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateMaterializedViewResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates a materialized view.
     *
     * @param request - UpdateMaterializedViewRequest
     *
     * @returns UpdateMaterializedViewResponse
     *
     * @param string                        $project
     * @param string                        $name
     * @param UpdateMaterializedViewRequest $request
     *
     * @return UpdateMaterializedViewResponse
     */
    public function updateMaterializedView($project, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMaterializedViewWithOptions($project, $name, $request, $headers, $runtime);
    }

    /**
     * Updates a MaxCompute data shipping job.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations. Using the AccessKey pair to perform operations is highly risky. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The RAM user must have permissions for Operation logs and EPS resources. For more information, see [Create a RAM user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name and region of the project to which the logs you want to query belong are determined. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param request - UpdateMaxComputeExportRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMaxComputeExportResponse
     *
     * @param string                        $project
     * @param string                        $mcExportName
     * @param UpdateMaxComputeExportRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateMaxComputeExportResponse
     */
    public function updateMaxComputeExportWithOptions($project, $mcExportName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMaxComputeExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/maxcomputeexports/' . $mcExportName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateMaxComputeExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates a MaxCompute data shipping job.
     *
     * @remarks
     * - The host consists of the project name and the Simple Log Service endpoint. You must specify the project in the host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     *   The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations. Using the AccessKey pair to perform operations is highly risky. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The RAM user must have permissions for Operation logs and EPS resources. For more information, see [Create a RAM user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name and region of the project to which the logs you want to query belong are determined. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param request - UpdateMaxComputeExportRequest
     *
     * @returns UpdateMaxComputeExportResponse
     *
     * @param string                        $project
     * @param string                        $mcExportName
     * @param UpdateMaxComputeExportRequest $request
     *
     * @return UpdateMaxComputeExportResponse
     */
    public function updateMaxComputeExport($project, $mcExportName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMaxComputeExportWithOptions($project, $mcExportName, $request, $headers, $runtime);
    }

    /**
     * Updates the configurations of an existing Metricstore. A Metricstore is used to store time series data.
     *
     * @remarks
     * A [Metricstore](https://help.aliyun.com/document_detail/171723.html) is used to store [time series data](https://help.aliyun.com/document_detail/174965.html).
     * - You must specify an existing Metricstore for this operation.
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high security risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must be granted authorization and access permissions for Operation logs and the Simple Log Service EPS resource. For more information, see [Create a Resource Access Management (RAM) user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name and region of the project to which the logs belong are identified. For more information about how to query the information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * - You can create up to 200 Logstores or Metricstores in a project.
     * - Time series data is deleted after the specified data retention period expires.
     *
     * @param request - UpdateMetricStoreRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMetricStoreResponse
     *
     * @param string                   $project
     * @param string                   $name
     * @param UpdateMetricStoreRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateMetricStoreResponse
     */
    public function updateMetricStoreWithOptions($project, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->appendMeta) {
            @$body['appendMeta'] = $request->appendMeta;
        }

        if (null !== $request->autoSplit) {
            @$body['autoSplit'] = $request->autoSplit;
        }

        if (null !== $request->encryptConf) {
            @$body['encryptConf'] = $request->encryptConf;
        }

        if (null !== $request->hotTtl) {
            @$body['hot_ttl'] = $request->hotTtl;
        }

        if (null !== $request->infrequentAccessTTL) {
            @$body['infrequentAccessTTL'] = $request->infrequentAccessTTL;
        }

        if (null !== $request->maxSplitShard) {
            @$body['maxSplitShard'] = $request->maxSplitShard;
        }

        if (null !== $request->mode) {
            @$body['mode'] = $request->mode;
        }

        if (null !== $request->shardingPolicy) {
            @$body['shardingPolicy'] = $request->shardingPolicy;
        }

        if (null !== $request->ttl) {
            @$body['ttl'] = $request->ttl;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMetricStore',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/metricstores/' . $name . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateMetricStoreResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the configurations of an existing Metricstore. A Metricstore is used to store time series data.
     *
     * @remarks
     * A [Metricstore](https://help.aliyun.com/document_detail/171723.html) is used to store [time series data](https://help.aliyun.com/document_detail/174965.html).
     * - You must specify an existing Metricstore for this operation.
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has access permissions to all API operations, which poses high security risks. Create and use a Resource Access Management (RAM) user to call API operations or perform routine O&M. The Resource Access Management (RAM) user must be granted authorization and access permissions for Operation logs and the Simple Log Service EPS resource. For more information, see [Create a Resource Access Management (RAM) user and grant authorization](https://help.aliyun.com/document_detail/47664.html).
     * - The name and region of the project to which the logs belong are identified. For more information about how to query the information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     * - You can create up to 200 Logstores or Metricstores in a project.
     * - Time series data is deleted after the specified data retention period expires.
     *
     * @param request - UpdateMetricStoreRequest
     *
     * @returns UpdateMetricStoreResponse
     *
     * @param string                   $project
     * @param string                   $name
     * @param UpdateMetricStoreRequest $request
     *
     * @return UpdateMetricStoreResponse
     */
    public function updateMetricStore($project, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMetricStoreWithOptions($project, $name, $request, $headers, $runtime);
    }

    /**
     * Updates the billing method of a specified Metricstore.
     *
     * @remarks
     * A Metricstore supports two billing methods: [pay-by-feature](https://help.aliyun.com/document_detail/48220.html) and [pay-by-ingested-data](https://help.aliyun.com/document_detail/2365756.html) (billing based on data volume).
     * - This operation requires you to specify an existing Metricstore.
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - You have created and obtained an AccessKey pair. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has access to all API operations, which poses high security risks. We strongly recommend that you create and use a RAM user to call API operations or perform routine O&M. The RAM user must be granted the permissions to manage Simple Log Service resources. For more information, see [Create a RAM user and grant permissions](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name and region of the project to which the logs you want to query belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param request - UpdateMetricStoreMeteringModeRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMetricStoreMeteringModeResponse
     *
     * @param string                               $project
     * @param string                               $metricStore
     * @param UpdateMetricStoreMeteringModeRequest $request
     * @param string[]                             $headers
     * @param RuntimeOptions                       $runtime
     *
     * @return UpdateMetricStoreMeteringModeResponse
     */
    public function updateMetricStoreMeteringModeWithOptions($project, $metricStore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->meteringMode) {
            @$body['meteringMode'] = $request->meteringMode;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMetricStoreMeteringMode',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/metricstores/' . $metricStore . '/meteringmode',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateMetricStoreMeteringModeResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the billing method of a specified Metricstore.
     *
     * @remarks
     * A Metricstore supports two billing methods: [pay-by-feature](https://help.aliyun.com/document_detail/48220.html) and [pay-by-ingested-data](https://help.aliyun.com/document_detail/2365756.html) (billing based on data volume).
     * - This operation requires you to specify an existing Metricstore.
     * - The Host in the request syntax consists of the project name and the Simple Log Service endpoint. You must specify the project in the Host.
     * - You have created and obtained an AccessKey pair. For more information, see [AccessKey pairs](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has access to all API operations, which poses high security risks. We strongly recommend that you create and use a RAM user to call API operations or perform routine O&M. The RAM user must be granted the permissions to manage Simple Log Service resources. For more information, see [Create a RAM user and grant permissions](https://help.aliyun.com/document_detail/47664.html).
     * - You have identified the name and region of the project to which the logs you want to query belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html).
     *
     * @param request - UpdateMetricStoreMeteringModeRequest
     *
     * @returns UpdateMetricStoreMeteringModeResponse
     *
     * @param string                               $project
     * @param string                               $metricStore
     * @param UpdateMetricStoreMeteringModeRequest $request
     *
     * @return UpdateMetricStoreMeteringModeResponse
     */
    public function updateMetricStoreMeteringMode($project, $metricStore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMetricStoreMeteringModeWithOptions($project, $metricStore, $request, $headers, $runtime);
    }

    /**
     * Updates the write processor associated with a MetricStore.
     *
     * @param request - UpdateMetricStoreProcessorRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateMetricStoreProcessorResponse
     *
     * @param string                            $project
     * @param string                            $metricstore
     * @param UpdateMetricStoreProcessorRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return UpdateMetricStoreProcessorResponse
     */
    public function updateMetricStoreProcessorWithOptions($project, $metricstore, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->processorName) {
            @$body['processorName'] = $request->processorName;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateMetricStoreProcessor',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/metricstores/' . $metricstore . '/processor',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateMetricStoreProcessorResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the write processor associated with a MetricStore.
     *
     * @param request - UpdateMetricStoreProcessorRequest
     *
     * @returns UpdateMetricStoreProcessorResponse
     *
     * @param string                            $project
     * @param string                            $metricstore
     * @param UpdateMetricStoreProcessorRequest $request
     *
     * @return UpdateMetricStoreProcessorResponse
     */
    public function updateMetricStoreProcessor($project, $metricstore, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateMetricStoreProcessorWithOptions($project, $metricstore, $request, $headers, $runtime);
    }

    /**
     * Updates a specified OSS data shipping job.
     *
     * @param request - UpdateOSSExportRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateOSSExportResponse
     *
     * @param string                 $project
     * @param string                 $ossExportName
     * @param UpdateOSSExportRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateOSSExportResponse
     */
    public function updateOSSExportWithOptions($project, $ossExportName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateOSSExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ossexports/' . $ossExportName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateOSSExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates a specified OSS data shipping job.
     *
     * @param request - UpdateOSSExportRequest
     *
     * @returns UpdateOSSExportResponse
     *
     * @param string                 $project
     * @param string                 $ossExportName
     * @param UpdateOSSExportRequest $request
     *
     * @return UpdateOSSExportResponse
     */
    public function updateOSSExport($project, $ossExportName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateOSSExportWithOptions($project, $ossExportName, $request, $headers, $runtime);
    }

    /**
     * Updates a specified OSS-HDFS data shipping job.
     *
     * @param request - UpdateOSSHDFSExportRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateOSSHDFSExportResponse
     *
     * @param string                     $project
     * @param string                     $ossExportName
     * @param UpdateOSSHDFSExportRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateOSSHDFSExportResponse
     */
    public function updateOSSHDFSExportWithOptions($project, $ossExportName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateOSSHDFSExport',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/osshdfsexports/' . $ossExportName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateOSSHDFSExportResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates a specified OSS-HDFS data shipping job.
     *
     * @param request - UpdateOSSHDFSExportRequest
     *
     * @returns UpdateOSSHDFSExportResponse
     *
     * @param string                     $project
     * @param string                     $ossExportName
     * @param UpdateOSSHDFSExportRequest $request
     *
     * @return UpdateOSSHDFSExportResponse
     */
    public function updateOSSHDFSExport($project, $ossExportName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateOSSHDFSExportWithOptions($project, $ossExportName, $request, $headers, $runtime);
    }

    /**
     * Updates a specified OSS import job.
     *
     * @param request - UpdateOSSIngestionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateOSSIngestionResponse
     *
     * @param string                    $project
     * @param string                    $ossIngestionName
     * @param UpdateOSSIngestionRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateOSSIngestionResponse
     */
    public function updateOSSIngestionWithOptions($project, $ossIngestionName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->schedule) {
            @$body['schedule'] = $request->schedule;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateOSSIngestion',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/ossingestions/' . $ossIngestionName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateOSSIngestionResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates a specified OSS import job.
     *
     * @param request - UpdateOSSIngestionRequest
     *
     * @returns UpdateOSSIngestionResponse
     *
     * @param string                    $project
     * @param string                    $ossIngestionName
     * @param UpdateOSSIngestionRequest $request
     *
     * @return UpdateOSSIngestionResponse
     */
    public function updateOSSIngestion($project, $ossIngestionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateOSSIngestionWithOptions($project, $ossIngestionName, $request, $headers, $runtime);
    }

    /**
     * Updates project information.
     *
     * @remarks
     * ### Usage notes
     * - The Host parameter consists of a project name and a Simple Log Service endpoint. You must specify a project in the Host parameter.
     * - Make sure that you have an AccessKey pair. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * An AccessKey pair for an Alibaba Cloud account has permissions on all API operations, which poses a high security risk. For security, we recommend that you create and use a Resource Access Management (RAM) user to make API calls or perform routine O\\&M. The RAM user must have permissions to operate on Simple Log Service resources. For more information, see [Create a RAM user and grant permissions](https://help.aliyun.com/document_detail/47664.html).
     * ### Authorization resources
     * The following table describes the authorization information for this operation. Add this information to the Action element of a RAM policy statement to grant a RAM user or RAM role the permissions to call this operation.
     * | Action              | Resource                                                  |
     * | ------------------- | --------------------------------------------------------- |
     * | `log:UpdateProject` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}` |
     *
     * @param request - UpdateProjectRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateProjectResponse
     *
     * @param string               $project
     * @param UpdateProjectRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateProjectResponse
     */
    public function updateProjectWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->recycleBinEnabled) {
            @$body['recycleBinEnabled'] = $request->recycleBinEnabled;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateProject',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateProjectResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates project information.
     *
     * @remarks
     * ### Usage notes
     * - The Host parameter consists of a project name and a Simple Log Service endpoint. You must specify a project in the Host parameter.
     * - Make sure that you have an AccessKey pair. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * An AccessKey pair for an Alibaba Cloud account has permissions on all API operations, which poses a high security risk. For security, we recommend that you create and use a Resource Access Management (RAM) user to make API calls or perform routine O\\&M. The RAM user must have permissions to operate on Simple Log Service resources. For more information, see [Create a RAM user and grant permissions](https://help.aliyun.com/document_detail/47664.html).
     * ### Authorization resources
     * The following table describes the authorization information for this operation. Add this information to the Action element of a RAM policy statement to grant a RAM user or RAM role the permissions to call this operation.
     * | Action              | Resource                                                  |
     * | ------------------- | --------------------------------------------------------- |
     * | `log:UpdateProject` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}` |
     *
     * @param request - UpdateProjectRequest
     *
     * @returns UpdateProjectResponse
     *
     * @param string               $project
     * @param UpdateProjectRequest $request
     *
     * @return UpdateProjectResponse
     */
    public function updateProject($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateProjectWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Updates a specified resource record.
     *
     * @param request - UpdateResourceRecordRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateResourceRecordResponse
     *
     * @param string                      $resourceName
     * @param string                      $recordId
     * @param UpdateResourceRecordRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateResourceRecordResponse
     */
    public function updateResourceRecordWithOptions($resourceName, $recordId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($request->body),
        ]);
        $params = new Params([
            'action' => 'UpdateResourceRecord',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/resources/' . $resourceName . '/records/' . $recordId . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateResourceRecordResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates a specified resource record.
     *
     * @param request - UpdateResourceRecordRequest
     *
     * @returns UpdateResourceRecordResponse
     *
     * @param string                      $resourceName
     * @param string                      $recordId
     * @param UpdateResourceRecordRequest $request
     *
     * @return UpdateResourceRecordResponse
     */
    public function updateResourceRecord($resourceName, $recordId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateResourceRecordWithOptions($resourceName, $recordId, $request, $headers, $runtime);
    }

    /**
     * Updates a saved search.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - Limits are imposed when you use Simple Log Service to query logs. We recommend that you specify query statements and query time ranges based on the limits. For more information, see [Log search overview](https://help.aliyun.com/document_detail/43772.html) and [Log analysis overview](https://help.aliyun.com/document_detail/53608.html).
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action                  | Resource                                                                                 |
     * | :---------------------- | :--------------------------------------------------------------------------------------- |
     * | `log:UpdateSavedSearch` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/savedsearch/{#SavedSearchName}` |
     *
     * @param request - UpdateSavedSearchRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSavedSearchResponse
     *
     * @param string                   $project
     * @param string                   $savedsearchName
     * @param UpdateSavedSearchRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateSavedSearchResponse
     */
    public function updateSavedSearchWithOptions($project, $savedsearchName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->logstore) {
            @$body['logstore'] = $request->logstore;
        }

        if (null !== $request->savedsearchName) {
            @$body['savedsearchName'] = $request->savedsearchName;
        }

        if (null !== $request->searchQuery) {
            @$body['searchQuery'] = $request->searchQuery;
        }

        if (null !== $request->topic) {
            @$body['topic'] = $request->topic;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateSavedSearch',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/savedsearches/' . $savedsearchName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateSavedSearchResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates a saved search.
     *
     * @remarks
     * ### Usage notes
     * - Host consists of a project name and a Simple Log Service endpoint. You must specify a project in Host.
     * - An AccessKey pair is created and obtained. For more information, see [AccessKey pair](https://help.aliyun.com/document_detail/29009.html).
     * The AccessKey pair of an Alibaba Cloud account has permissions on all API operations. Using these credentials to perform operations in Simple Log Service is a high-risk operation. We recommend that you use a Resource Access Management (RAM) user to call API operations or perform routine O\\&M. To create a RAM user, log on to the RAM console. Make sure that the RAM user has the management permissions on Simple Log Service resources. For more information, see [Create a RAM user and authorize the RAM user to access Simple Log Service](https://help.aliyun.com/document_detail/47664.html).
     * - The information that is required to query logs is obtained. The information includes the name of the project to which the logs belong, the region of the project, and the name of the Logstore to which the logs belong. For more information, see [Manage a project](https://help.aliyun.com/document_detail/48984.html) and [Manage a Logstore](https://help.aliyun.com/document_detail/48990.html).
     * - Limits are imposed when you use Simple Log Service to query logs. We recommend that you specify query statements and query time ranges based on the limits. For more information, see [Log search overview](https://help.aliyun.com/document_detail/43772.html) and [Log analysis overview](https://help.aliyun.com/document_detail/53608.html).
     * ### Authentication resources
     * The following table describes the authorization information that is required for this operation. You can add the information to the Action element of a RAM policy statement to grant a RAM user or a RAM role the permissions to call this operation.
     * | Action                  | Resource                                                                                 |
     * | :---------------------- | :--------------------------------------------------------------------------------------- |
     * | `log:UpdateSavedSearch` | `acs:log:{#regionId}:{#accountId}:project/{#ProjectName}/savedsearch/{#SavedSearchName}` |
     *
     * @param request - UpdateSavedSearchRequest
     *
     * @returns UpdateSavedSearchResponse
     *
     * @param string                   $project
     * @param string                   $savedsearchName
     * @param UpdateSavedSearchRequest $request
     *
     * @return UpdateSavedSearchResponse
     */
    public function updateSavedSearch($project, $savedsearchName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateSavedSearchWithOptions($project, $savedsearchName, $request, $headers, $runtime);
    }

    /**
     * Updates a specified scheduled query job.
     *
     * @param request - UpdateScheduledSQLRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateScheduledSQLResponse
     *
     * @param string                    $project
     * @param string                    $scheduledSQLName
     * @param UpdateScheduledSQLRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateScheduledSQLResponse
     */
    public function updateScheduledSQLWithOptions($project, $scheduledSQLName, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->configuration) {
            @$body['configuration'] = $request->configuration;
        }

        if (null !== $request->description) {
            @$body['description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['displayName'] = $request->displayName;
        }

        if (null !== $request->schedule) {
            @$body['schedule'] = $request->schedule;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateScheduledSQL',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/scheduledsqls/' . $scheduledSQLName . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateScheduledSQLResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates a specified scheduled query job.
     *
     * @param request - UpdateScheduledSQLRequest
     *
     * @returns UpdateScheduledSQLResponse
     *
     * @param string                    $project
     * @param string                    $scheduledSQLName
     * @param UpdateScheduledSQLRequest $request
     *
     * @return UpdateScheduledSQLResponse
     */
    public function updateScheduledSQL($project, $scheduledSQLName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateScheduledSQLWithOptions($project, $scheduledSQLName, $request, $headers, $runtime);
    }

    /**
     * When you use Standard SQL to analyze large amounts of data, a single query may not scan all logs within a specific time range, which can result in incomplete data. Although adding shards improves read and write performance, this improvement applies only to new data. To analyze more data in a single query, enable Dedicated SQL and add more compute resources.
     *
     * @remarks
     * *Before you call this operation, make sure that you understand the billing methods and [pricing](https://help.aliyun.com/document_detail/223777.html) for Dedicated SQL.**
     *
     * @param request - UpdateSqlInstanceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateSqlInstanceResponse
     *
     * @param string                   $project
     * @param UpdateSqlInstanceRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpdateSqlInstanceResponse
     */
    public function updateSqlInstanceWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->cu) {
            @$body['cu'] = $request->cu;
        }

        if (null !== $request->useAsDefault) {
            @$body['useAsDefault'] = $request->useAsDefault;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateSqlInstance',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/sqlinstance',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateSqlInstanceResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * When you use Standard SQL to analyze large amounts of data, a single query may not scan all logs within a specific time range, which can result in incomplete data. Although adding shards improves read and write performance, this improvement applies only to new data. To analyze more data in a single query, enable Dedicated SQL and add more compute resources.
     *
     * @remarks
     * *Before you call this operation, make sure that you understand the billing methods and [pricing](https://help.aliyun.com/document_detail/223777.html) for Dedicated SQL.**
     *
     * @param request - UpdateSqlInstanceRequest
     *
     * @returns UpdateSqlInstanceResponse
     *
     * @param string                   $project
     * @param UpdateSqlInstanceRequest $request
     *
     * @return UpdateSqlInstanceResponse
     */
    public function updateSqlInstance($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateSqlInstanceWithOptions($project, $request, $headers, $runtime);
    }

    /**
     * Updates the configuration of a specified storeview.
     *
     * @param request - UpdateStoreViewRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateStoreViewResponse
     *
     * @param string                 $project
     * @param string                 $name
     * @param UpdateStoreViewRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateStoreViewResponse
     */
    public function updateStoreViewWithOptions($project, $name, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->storeType) {
            @$body['storeType'] = $request->storeType;
        }

        if (null !== $request->stores) {
            @$body['stores'] = $request->stores;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateStoreView',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/storeviews/' . $name . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpdateStoreViewResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Updates the configuration of a specified storeview.
     *
     * @param request - UpdateStoreViewRequest
     *
     * @returns UpdateStoreViewResponse
     *
     * @param string                 $project
     * @param string                 $name
     * @param UpdateStoreViewRequest $request
     *
     * @return UpdateStoreViewResponse
     */
    public function updateStoreView($project, $name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateStoreViewWithOptions($project, $name, $request, $headers, $runtime);
    }

    /**
     * Modifies the title, status, and custom attributes of a specified thread under a DataAgent.
     *
     * @remarks
     * You can use this operation to modify the title, status, and custom attributes of a thread. The Simple Log Service project and workspace (variables) associated with the thread during creation cannot be modified by using this operation. The message content in the thread cannot be modified here. To query historical messages, call GetThreadData. To delete a thread, call DeleteThread.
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
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/dataagents/' . $name . '/threads/' . $threadId . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateThreadResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Modifies the title, status, and custom attributes of a specified thread under a DataAgent.
     *
     * @remarks
     * You can use this operation to modify the title, status, and custom attributes of a thread. The Simple Log Service project and workspace (variables) associated with the thread during creation cannot be modified by using this operation. The message content in the thread cannot be modified here. To query historical messages, call GetThreadData. To delete a thread, call DeleteThread.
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
     * Creates a collection rule for cloud service log collection to enable automated collection of cloud service logs.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai), Singapore, or Heyuan Dedicated Cloud for Automotive Compliance (cn-heyuan-acdr-1).
     *
     * @param request - UpsertCollectionPolicyRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpsertCollectionPolicyResponse
     *
     * @param UpsertCollectionPolicyRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpsertCollectionPolicyResponse
     */
    public function upsertCollectionPolicyWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->centralizeConfig) {
            @$body['centralizeConfig'] = $request->centralizeConfig;
        }

        if (null !== $request->centralizeEnabled) {
            @$body['centralizeEnabled'] = $request->centralizeEnabled;
        }

        if (null !== $request->dataCode) {
            @$body['dataCode'] = $request->dataCode;
        }

        if (null !== $request->dataConfig) {
            @$body['dataConfig'] = $request->dataConfig;
        }

        if (null !== $request->enabled) {
            @$body['enabled'] = $request->enabled;
        }

        if (null !== $request->policyConfig) {
            @$body['policyConfig'] = $request->policyConfig;
        }

        if (null !== $request->policyName) {
            @$body['policyName'] = $request->policyName;
        }

        if (null !== $request->productCode) {
            @$body['productCode'] = $request->productCode;
        }

        if (null !== $request->resourceDirectory) {
            @$body['resourceDirectory'] = $request->resourceDirectory;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpsertCollectionPolicy',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/collectionpolicy',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpsertCollectionPolicyResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Creates a collection rule for cloud service log collection to enable automated collection of cloud service logs.
     *
     * @remarks
     * The endpoint for this API operation can only be China East 2 (Shanghai), Singapore, or Heyuan Dedicated Cloud for Automotive Compliance (cn-heyuan-acdr-1).
     *
     * @param request - UpsertCollectionPolicyRequest
     *
     * @returns UpsertCollectionPolicyResponse
     *
     * @param UpsertCollectionPolicyRequest $request
     *
     * @return UpsertCollectionPolicyResponse
     */
    public function upsertCollectionPolicy($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->upsertCollectionPolicyWithOptions($request, $headers, $runtime);
    }

    /**
     * Writes or updates the semantic elements of a context model in batches.
     *
     * @param request - UpsertContextModelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpsertContextModelResponse
     *
     * @param string                    $name
     * @param UpsertContextModelRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpsertContextModelResponse
     */
    public function upsertContextModelWithOptions($name, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->elements) {
            @$body['elements'] = $request->elements;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpsertContextModel',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/context-models/' . $name . '/upsert',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpsertContextModelResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Writes or updates the semantic elements of a context model in batches.
     *
     * @param request - UpsertContextModelRequest
     *
     * @returns UpsertContextModelResponse
     *
     * @param string                    $name
     * @param UpsertContextModelRequest $request
     *
     * @return UpsertContextModelResponse
     */
    public function upsertContextModel($name, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->upsertContextModelWithOptions($name, $request, $headers, $runtime);
    }

    /**
     * Writes or updates resource records in batches.
     *
     * @param request - UpsertResourceRecordRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpsertResourceRecordResponse
     *
     * @param string                      $resourceName
     * @param UpsertResourceRecordRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return UpsertResourceRecordResponse
     */
    public function upsertResourceRecordWithOptions($resourceName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->records) {
            @$body['records'] = $request->records;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpsertResourceRecord',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/resources/' . $resourceName . '/records',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'none',
        ]);

        return UpsertResourceRecordResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Writes or updates resource records in batches.
     *
     * @param request - UpsertResourceRecordRequest
     *
     * @returns UpsertResourceRecordResponse
     *
     * @param string                      $resourceName
     * @param UpsertResourceRecordRequest $request
     *
     * @return UpsertResourceRecordResponse
     */
    public function upsertResourceRecord($resourceName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->upsertResourceRecordWithOptions($resourceName, $request, $headers, $runtime);
    }

    /**
     * Writes or updates UModel content in batches.
     *
     * @param request - UpsertSourceModelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpsertSourceModelResponse
     *
     * @param string                   $project
     * @param UpsertSourceModelRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return UpsertSourceModelResponse
     */
    public function upsertSourceModelWithOptions($project, $request, $headers, $runtime)
    {
        $request->validate();
        $hostMap = [];
        @$hostMap['project'] = $project;
        $body = [];
        if (null !== $request->elements) {
            @$body['elements'] = $request->elements;
        }

        $req = new OpenApiRequest([
            'hostMap' => $hostMap,
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpsertSourceModel',
            'version' => '2020-12-30',
            'protocol' => 'HTTPS',
            'pathname' => '/source-models/upsert',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpsertSourceModelResponse::fromMap($this->execute($params, $req, $runtime));
    }

    /**
     * Writes or updates UModel content in batches.
     *
     * @param request - UpsertSourceModelRequest
     *
     * @returns UpsertSourceModelResponse
     *
     * @param string                   $project
     * @param UpsertSourceModelRequest $request
     *
     * @return UpsertSourceModelResponse
     */
    public function upsertSourceModel($project, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->upsertSourceModelWithOptions($project, $request, $headers, $runtime);
    }
}
