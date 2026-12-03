<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Url;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ApplyComputeQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CancelAgentChatRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CancelAgentChatResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ChatSseHeaders;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ChatSseRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ChatSseResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateComputeQuotaPlanRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateComputeQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMmsDataSourceRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMmsDataSourceResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMmsFetchMetadataJobRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMmsFetchMetadataJobResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMmsJobRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMmsJobResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMmsTimerRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateMmsTimerResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreatePackageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreatePackageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateQuotaPlanRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateQuotaRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateQuotaResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateRoleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\CreateRoleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteComputeQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteMmsDataSourceResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteMmsJobResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteMmsTimerResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteQuotaPlanRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteRoleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\DeleteRoleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetComputeEffectivePlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetComputeQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetComputeQuotaScheduleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetComputeQuotaScheduleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetConversationMessagesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetConversationMessagesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobResourceUsageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobResourceUsageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobResourceUsageShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetLogviewDownloadUrlRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetLogviewDownloadUrlResponse;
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
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetPackageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetPackageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetProgressRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetProgressResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetProjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetProjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaPlanRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaScheduleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaScheduleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaUsageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaUsageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetQuotaUsageShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetRoleAclOnObjectRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetRoleAclOnObjectResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetRoleAclResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetRolePolicyResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetRunningJobsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetRunningJobsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetRunningJobsShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetSpeedRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetSpeedResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageAmountSummaryRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageAmountSummaryResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSizeSummaryRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSizeSummaryResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSummaryComparedRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSummaryComparedResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetStorageSummaryComparedShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTableInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTableInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetTrustedProjectsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\KillJobsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\KillJobsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListArtifactsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListArtifactsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListComputeMetricsByInstanceRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListComputeMetricsByInstanceResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListComputeMetricsBySignatureRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListComputeMetricsBySignatureResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListComputeQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListConversationsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListConversationsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListFunctionsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListFunctionsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListInstancesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListInstancesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListJobInfosRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListJobInfosResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListJobMetricRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListJobMetricResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListJobSnapshotInfosRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListJobSnapshotInfosResponse;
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
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListPackagesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListProjectsRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListProjectsResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListProjectUsersResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListQuotasPlansRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListQuotasPlansResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListQuotasRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListQuotasResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListResourcesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListResourcesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListRolesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListStoragePartitionsInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListStoragePartitionsInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListStoragePartitionsInfoShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListStorageProjectsInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListStorageProjectsInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListStorageTablesInfoRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListStorageTablesInfoResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListStorageTablesInfoShrinkRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTablesRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListTablesResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListUsersByRoleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListUsersRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListUsersResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\QueryDataAnalysisGraphRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\QueryDataAnalysisGraphResponse;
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
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RespondAgentActionRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RespondAgentActionResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RetryMmsJobResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RetryMmsTaskRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RetryMmsTaskResponse;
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
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\TriggerMmsTimerRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\TriggerMmsTimerResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateComputeQuotaPlanRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateComputeQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateComputeQuotaScheduleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateComputeQuotaScheduleResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateComputeSubQuotaRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateComputeSubQuotaResponse;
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
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdatePackageRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdatePackageResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectBasicMetaRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectBasicMetaResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectDefaultQuotaRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectDefaultQuotaResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectIpWhiteListRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectIpWhiteListResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateProjectModelTierResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateQuotaPlanRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateQuotaPlanResponse;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateQuotaScheduleRequest;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\UpdateQuotaScheduleResponse;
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
     * Calls this API to use the MaxAgent intelligent service, which provides features such as product consultation, business data query, and job diagnostics for MaxCompute. The API streams the agent\\"s reasoning process, reply messages, and artifact events by using Server-Sent Events (SSE). Multiple calls with the same chatId share the same conversation context.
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
     * Calls this API to use the MaxAgent intelligent service, which provides features such as product consultation, business data query, and job diagnostics for MaxCompute. The API streams the agent\\"s reasoning process, reply messages, and artifact events by using Server-Sent Events (SSE). Multiple calls with the same chatId share the same conversation context.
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
     * Calls this API to use the MaxAgent intelligent service, which provides features such as product consultation, business data query, and job diagnostics for MaxCompute. The API streams the agent\\"s reasoning process, reply messages, and artifact events by using Server-Sent Events (SSE). Multiple calls with the same chatId share the same conversation context.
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
     * Performs a paging query to retrieve the message history of a specified session, including reply content, execution process blocks, and timelines, and optionally refreshes the status of analysis runs.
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
     * Performs a paging query to retrieve the message history of a specified session, including reply content, execution process blocks, and timelines, and optionally refreshes the status of analysis runs.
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
     * Obtains the running state data of jobs that are in the running state in a specified period of time.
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
     * Obtains the running state data of jobs that are in the running state in a specified period of time.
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
     * Performs a paging query on the list of analysis artifacts for the current account. You can filter the results by session and artifact type.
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
     * Performs a paging query on the list of analysis artifacts for the current account. You can filter the results by session and artifact type.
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
