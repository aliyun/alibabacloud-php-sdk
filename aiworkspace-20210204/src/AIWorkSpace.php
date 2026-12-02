<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AIWorkSpace\V20210204;

use AlibabaCloud\Dara\Models\RuntimeOptions;
use AlibabaCloud\Dara\Url;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\AcceptDataworksEventRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\AcceptDataworksEventResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\AddImageLabelsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\AddImageLabelsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\AddImageRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\AddImageResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\AddMemberRoleRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\AddMemberRoleResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ChangeResourceGroupRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ChangeResourceGroupResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateCodeSourceRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateCodeSourceResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateConnectionRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateConnectionResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateDatasetFileMetasRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateDatasetFileMetasResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateDatasetJobConfigRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateDatasetJobConfigResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateDatasetJobRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateDatasetJobResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateDatasetLabelsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateDatasetLabelsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateDatasetRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateDatasetResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateDatasetVersionLabelsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateDatasetVersionLabelsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateDatasetVersionRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateDatasetVersionResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateExperimentRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateExperimentResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateImageBuildRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateImageBuildResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateMemberRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateMemberResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateModelLabelsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateModelLabelsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateModelRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateModelResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateModelVersionLabelsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateModelVersionLabelsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateModelVersionRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateModelVersionResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateProductOrdersRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateProductOrdersResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreatePromptRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreatePromptResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateRunRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateRunResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateWorkspaceRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateWorkspaceResourceRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateWorkspaceResourceResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateWorkspaceResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateWorkspaceRoleRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\CreateWorkspaceRoleResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteCodeSourceRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteCodeSourceResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteConfigRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteConfigResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteConnectionRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteConnectionResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteDatasetFileMetasRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteDatasetFileMetasResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteDatasetJobConfigRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteDatasetJobConfigResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteDatasetJobRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteDatasetJobResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteDatasetLabelsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteDatasetLabelsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteDatasetRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteDatasetResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteDatasetVersionLabelsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteDatasetVersionLabelsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteDatasetVersionRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteDatasetVersionResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteExperimentLabelRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteExperimentLabelResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteExperimentRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteExperimentResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteMembersRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteMembersResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteModelLabelsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteModelLabelsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteModelRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteModelResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteModelVersionLabelsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteModelVersionLabelsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteModelVersionRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteModelVersionResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeletePromptRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeletePromptResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteRunLabelRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteRunLabelResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteRunRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteRunResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteUserConfigRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteUserConfigResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteWorkspaceRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteWorkspaceResourceRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteWorkspaceResourceResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteWorkspaceResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteWorkspaceRolesRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\DeleteWorkspaceRolesResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetCodeSourceRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetCodeSourceResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetConfigRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetConfigResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetConnectionRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetConnectionResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetDatasetFileMetaRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetDatasetFileMetaResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetDatasetFileMetasStatisticsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetDatasetFileMetasStatisticsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetDatasetJobConfigRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetDatasetJobConfigResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetDatasetJobRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetDatasetJobResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetDatasetRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetDatasetResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetDatasetVersionRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetDatasetVersionResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetDefaultWorkspaceRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetDefaultWorkspaceResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetExperimentRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetExperimentResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetImageBuildRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetImageBuildResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetImageRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetImageResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetInstanceJobRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetInstanceJobResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetMemberRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetMemberResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetModelRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetModelResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetModelVersionRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetModelVersionResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetPermissionRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetPermissionResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetPermissionShrinkRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetPromptRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetPromptResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetRunRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetRunResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetWorkspaceRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetWorkspaceResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetWorkspaceRoleRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\GetWorkspaceRoleResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListCodeSourcesRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListCodeSourcesResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListConfigsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListConfigsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListConnectionsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListConnectionsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListConnectionsShrinkRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListDatasetFileMetasRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListDatasetFileMetasResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListDatasetFileMetasShrinkRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListDatasetJobConfigsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListDatasetJobConfigsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListDatasetJobsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListDatasetJobsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListDatasetsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListDatasetsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListDatasetVersionsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListDatasetVersionsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListExperimentRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListExperimentResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListExperimentShrinkRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListFeaturesRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListFeaturesResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListImageLabelsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListImageLabelsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListImagesRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListImagesResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListMembersRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListMembersResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListModelsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListModelsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListModelsShrinkRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListModelVersionsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListModelVersionsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListPermissionsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListPermissionsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListProductsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListProductsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListPromptsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListPromptsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListQuotasRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListQuotasResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListResourcesRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListResourcesResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListRunMetricsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListRunMetricsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListRunsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListRunsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListUserConfigsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListUserConfigsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListWorkspaceRolesRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListWorkspaceRolesResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListWorkspacesRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListWorkspacesResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListWorkspaceUsersRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ListWorkspaceUsersResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\LogRunMetricsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\LogRunMetricsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\PublishCodeSourceRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\PublishCodeSourceResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\PublishDatasetRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\PublishDatasetResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\PublishImageRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\PublishImageResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\RemoveImageLabelsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\RemoveImageLabelsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\RemoveImageRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\RemoveImageResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\RemoveMemberRoleRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\RemoveMemberRoleResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\SetExperimentLabelsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\SetExperimentLabelsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\SetUserConfigsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\SetUserConfigsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\StopDatasetJobRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\StopDatasetJobResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateCodeSourceRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateCodeSourceResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateConfigRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateConfigResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateConfigsRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateConfigsResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateConnectionRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateConnectionResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateDatasetFileMetasRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateDatasetFileMetasResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateDatasetJobConfigRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateDatasetJobConfigResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateDatasetJobRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateDatasetJobResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateDatasetRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateDatasetResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateDatasetVersionRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateDatasetVersionResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateDefaultWorkspaceRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateDefaultWorkspaceResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateExperimentRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateExperimentResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateModelRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateModelResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateModelVersionRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateModelVersionResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdatePromptRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdatePromptResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateRunRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateRunResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateWorkspaceRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateWorkspaceResourceRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateWorkspaceResourceResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateWorkspaceResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateWorkspaceRoleRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\UpdateWorkspaceRoleResponse;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ValidateConnectionRequest;
use AlibabaCloud\SDK\AIWorkSpace\V20210204\Models\ValidateConnectionResponse;
use Darabonba\GatewayPop\Client;
use Darabonba\OpenApi\Models\OpenApiRequest;
use Darabonba\OpenApi\Models\Params;
use Darabonba\OpenApi\OpenApiClient;
use Darabonba\OpenApi\Utils;

class AIWorkSpace extends OpenApiClient
{
    public function __construct($config)
    {
        parent::__construct($config);
        $this->_productId = 'AIWorkSpace';
        $gatewayClient = new Client();
        $this->_spi = $gatewayClient;
        $this->_endpointRule = 'regional';
        $this->_endpointMap = [
            'ap-northeast-2-pop' => 'aiworkspace.aliyuncs.com',
            'ap-southeast-2' => 'aiworkspace.aliyuncs.com',
            'ap-southeast-5' => 'aiworkspace-vpc.ap-southeast-5.aliyuncs.com',
            'cn-beijing-finance-1' => 'aiworkspace.aliyuncs.com',
            'cn-beijing-finance-pop' => 'aiworkspace.aliyuncs.com',
            'cn-beijing-gov-1' => 'aiworkspace.aliyuncs.com',
            'cn-beijing-nu16-b01' => 'aiworkspace.aliyuncs.com',
            'cn-edge-1' => 'aiworkspace.aliyuncs.com',
            'cn-fujian' => 'aiworkspace.aliyuncs.com',
            'cn-haidian-cm12-c01' => 'aiworkspace.aliyuncs.com',
            'cn-hangzhou-bj-b01' => 'aiworkspace.aliyuncs.com',
            'cn-hangzhou-finance' => 'aiworkspace.aliyuncs.com',
            'cn-hangzhou-internal-prod-1' => 'aiworkspace.aliyuncs.com',
            'cn-hangzhou-internal-test-1' => 'aiworkspace.aliyuncs.com',
            'cn-hangzhou-internal-test-2' => 'aiworkspace.aliyuncs.com',
            'cn-hangzhou-internal-test-3' => 'aiworkspace.aliyuncs.com',
            'cn-hangzhou-test-306' => 'aiworkspace.aliyuncs.com',
            'cn-hongkong-finance-pop' => 'aiworkspace.aliyuncs.com',
            'cn-huhehaote' => 'aiworkspace.aliyuncs.com',
            'cn-huhehaote-nebula-1' => 'aiworkspace.aliyuncs.com',
            'cn-qingdao' => 'aiworkspace.aliyuncs.com',
            'cn-qingdao-nebula' => 'aiworkspace.aliyuncs.com',
            'cn-shanghai-et15-b01' => 'aiworkspace.aliyuncs.com',
            'cn-shanghai-et2-b01' => 'aiworkspace.aliyuncs.com',
            'cn-shanghai-inner' => 'aiworkspace.aliyuncs.com',
            'cn-shanghai-internal-test-1' => 'aiworkspace.aliyuncs.com',
            'cn-shenzhen-finance-1' => 'aiworkspace.aliyuncs.com',
            'cn-shenzhen-inner' => 'aiworkspace.aliyuncs.com',
            'cn-shenzhen-st4-d01' => 'aiworkspace.aliyuncs.com',
            'cn-shenzhen-su18-b01' => 'aiworkspace.aliyuncs.com',
            'cn-wuhan' => 'aiworkspace.aliyuncs.com',
            'cn-yushanfang' => 'aiworkspace.aliyuncs.com',
            'cn-zhangbei' => 'aiworkspace.aliyuncs.com',
            'cn-zhangbei-na61-b01' => 'aiworkspace.aliyuncs.com',
            'cn-zhangjiakou-na62-a01' => 'aiworkspace.aliyuncs.com',
            'cn-zhengzhou-nebula-1' => 'aiworkspace.aliyuncs.com',
            'eu-west-1' => 'aiworkspace.aliyuncs.com',
            'eu-west-1-oxs' => 'aiworkspace.aliyuncs.com',
            'me-east-1' => 'aiworkspace.aliyuncs.com',
            'rus-west-1-pop' => 'aiworkspace.aliyuncs.com',
            'cn-guangzhou' => 'aiworkspace.cn-guangzhou.aliyuncs.com	',
        ];
        $this->checkConfig($config);
        $this->_endpoint = $this->getEndpoint('aiworkspace', $this->_regionId, $this->_endpointRule, $this->_network, $this->_suffix, $this->_endpointMap, $this->_endpoint);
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
     * PAI accepts and processes system event messages from DataWorks.
     *
     * @remarks
     * This API is for internal system calls only.
     *
     * @param request - AcceptDataworksEventRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AcceptDataworksEventResponse
     *
     * @param AcceptDataworksEventRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return AcceptDataworksEventResponse
     */
    public function acceptDataworksEventWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->data) {
            @$body['Data'] = $request->data;
        }

        if (null !== $request->messageId) {
            @$body['MessageId'] = $request->messageId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AcceptDataworksEvent',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/action/acceptdataworksevent',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return AcceptDataworksEventResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * PAI accepts and processes system event messages from DataWorks.
     *
     * @remarks
     * This API is for internal system calls only.
     *
     * @param request - AcceptDataworksEventRequest
     *
     * @returns AcceptDataworksEventResponse
     *
     * @param AcceptDataworksEventRequest $request
     *
     * @return AcceptDataworksEventResponse
     */
    public function acceptDataworksEvent($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->acceptDataworksEventWithOptions($request, $headers, $runtime);
    }

    /**
     * Adds a custom image to a workspace.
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
        $body = [];
        if (null !== $request->accessibility) {
            @$body['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->imageId) {
            @$body['ImageId'] = $request->imageId;
        }

        if (null !== $request->imageUri) {
            @$body['ImageUri'] = $request->imageUri;
        }

        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->size) {
            @$body['Size'] = $request->size;
        }

        if (null !== $request->sourceId) {
            @$body['SourceId'] = $request->sourceId;
        }

        if (null !== $request->sourceType) {
            @$body['SourceType'] = $request->sourceType;
        }

        if (null !== $request->userId) {
            @$body['UserId'] = $request->userId;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddImage',
            'version' => '2021-02-04',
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
     * Adds a custom image to a workspace.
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
     * Adds labels to a specified image.
     *
     * @remarks
     * 为自定义镜像添加标签。
     * 前置条件：仅支持为自定义镜像添加标签。请先调用 AddImage 将自定义镜像添加到工作空间，再使用其返回的 ImageId 调用本接口；传入官方镜像会返回错误码 201200010（Can\\"t update official images）。
     *
     * @param request - AddImageLabelsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddImageLabelsResponse
     *
     * @param string                $ImageId
     * @param AddImageLabelsRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return AddImageLabelsResponse
     */
    public function addImageLabelsWithOptions($ImageId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'AddImageLabels',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/images/' . Url::percentEncode($ImageId) . '/labels',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return AddImageLabelsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds labels to a specified image.
     *
     * @remarks
     * 为自定义镜像添加标签。
     * 前置条件：仅支持为自定义镜像添加标签。请先调用 AddImage 将自定义镜像添加到工作空间，再使用其返回的 ImageId 调用本接口；传入官方镜像会返回错误码 201200010（Can\\"t update official images）。
     *
     * @param request - AddImageLabelsRequest
     *
     * @returns AddImageLabelsResponse
     *
     * @param string                $ImageId
     * @param AddImageLabelsRequest $request
     *
     * @return AddImageLabelsResponse
     */
    public function addImageLabels($ImageId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->addImageLabelsWithOptions($ImageId, $request, $headers, $runtime);
    }

    /**
     * Assigns a role to a member in a workspace to grant the permissions associated with the role.
     *
     * @param request - AddMemberRoleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns AddMemberRoleResponse
     *
     * @param string               $WorkspaceId
     * @param string               $MemberId
     * @param string               $RoleName
     * @param AddMemberRoleRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return AddMemberRoleResponse
     */
    public function addMemberRoleWithOptions($WorkspaceId, $MemberId, $RoleName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'AddMemberRole',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/members/' . Url::percentEncode($MemberId) . '/roles/' . Url::percentEncode($RoleName) . '',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return AddMemberRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Assigns a role to a member in a workspace to grant the permissions associated with the role.
     *
     * @param request - AddMemberRoleRequest
     *
     * @returns AddMemberRoleResponse
     *
     * @param string               $WorkspaceId
     * @param string               $MemberId
     * @param string               $RoleName
     * @param AddMemberRoleRequest $request
     *
     * @return AddMemberRoleResponse
     */
    public function addMemberRole($WorkspaceId, $MemberId, $RoleName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->addMemberRoleWithOptions($WorkspaceId, $MemberId, $RoleName, $request, $headers, $runtime);
    }

    /**
     * Changes the resource group of a specified resource.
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
        if (null !== $request->newResourceGroupId) {
            @$body['NewResourceGroupId'] = $request->newResourceGroupId;
        }

        if (null !== $request->resourceId) {
            @$body['ResourceId'] = $request->resourceId;
        }

        if (null !== $request->resourceType) {
            @$body['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ChangeResourceGroup',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/resourcegroups/action/changeresourcegroup',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ChangeResourceGroupResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Changes the resource group of a specified resource.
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
     * Creates a code configuration in PAI. You can specify a Git branch and a commit ID. After the code configuration is created, you can reference it in DLC jobs.
     *
     * @param request - CreateCodeSourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateCodeSourceResponse
     *
     * @param CreateCodeSourceRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CreateCodeSourceResponse
     */
    public function createCodeSourceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accessibility) {
            @$body['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->cloneType) {
            @$body['CloneType'] = $request->cloneType;
        }

        if (null !== $request->codeBranch) {
            @$body['CodeBranch'] = $request->codeBranch;
        }

        if (null !== $request->codeCommit) {
            @$body['CodeCommit'] = $request->codeCommit;
        }

        if (null !== $request->codeRepo) {
            @$body['CodeRepo'] = $request->codeRepo;
        }

        if (null !== $request->codeRepoAccessToken) {
            @$body['CodeRepoAccessToken'] = $request->codeRepoAccessToken;
        }

        if (null !== $request->codeRepoUserName) {
            @$body['CodeRepoUserName'] = $request->codeRepoUserName;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['DisplayName'] = $request->displayName;
        }

        if (null !== $request->mountPath) {
            @$body['MountPath'] = $request->mountPath;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateCodeSource',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/codesources',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateCodeSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a code configuration in PAI. You can specify a Git branch and a commit ID. After the code configuration is created, you can reference it in DLC jobs.
     *
     * @param request - CreateCodeSourceRequest
     *
     * @returns CreateCodeSourceResponse
     *
     * @param CreateCodeSourceRequest $request
     *
     * @return CreateCodeSourceResponse
     */
    public function createCodeSource($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createCodeSourceWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a connection to link PAI cloud services with your models, databases, and other services. This is useful for scenarios such as LangStudio and multimodal dataset retrieval.
     *
     * @param request - CreateConnectionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateConnectionResponse
     *
     * @param CreateConnectionRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CreateConnectionResponse
     */
    public function createConnectionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accessibility) {
            @$body['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->configs) {
            @$body['Configs'] = $request->configs;
        }

        if (null !== $request->connectionName) {
            @$body['ConnectionName'] = $request->connectionName;
        }

        if (null !== $request->connectionType) {
            @$body['ConnectionType'] = $request->connectionType;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->models) {
            @$body['Models'] = $request->models;
        }

        if (null !== $request->resourceMeta) {
            @$body['ResourceMeta'] = $request->resourceMeta;
        }

        if (null !== $request->secrets) {
            @$body['Secrets'] = $request->secrets;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateConnection',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/connections',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a connection to link PAI cloud services with your models, databases, and other services. This is useful for scenarios such as LangStudio and multimodal dataset retrieval.
     *
     * @param request - CreateConnectionRequest
     *
     * @returns CreateConnectionResponse
     *
     * @param CreateConnectionRequest $request
     *
     * @return CreateConnectionResponse
     */
    public function createConnection($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createConnectionWithOptions($request, $headers, $runtime);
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
     * @param CreateDatasetRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return CreateDatasetResponse
     */
    public function createDatasetWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accessibility) {
            @$body['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->accessibleRoleIdList) {
            @$body['AccessibleRoleIdList'] = $request->accessibleRoleIdList;
        }

        if (null !== $request->dataCount) {
            @$body['DataCount'] = $request->dataCount;
        }

        if (null !== $request->dataSize) {
            @$body['DataSize'] = $request->dataSize;
        }

        if (null !== $request->dataSourceType) {
            @$body['DataSourceType'] = $request->dataSourceType;
        }

        if (null !== $request->dataType) {
            @$body['DataType'] = $request->dataType;
        }

        if (null !== $request->datasetTaskRamRole) {
            @$body['DatasetTaskRamRole'] = $request->datasetTaskRamRole;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->edition) {
            @$body['Edition'] = $request->edition;
        }

        if (null !== $request->importInfo) {
            @$body['ImportInfo'] = $request->importInfo;
        }

        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        if (null !== $request->mountAccessReadWriteRoleIdList) {
            @$body['MountAccessReadWriteRoleIdList'] = $request->mountAccessReadWriteRoleIdList;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->options) {
            @$body['Options'] = $request->options;
        }

        if (null !== $request->property) {
            @$body['Property'] = $request->property;
        }

        if (null !== $request->provider) {
            @$body['Provider'] = $request->provider;
        }

        if (null !== $request->providerType) {
            @$body['ProviderType'] = $request->providerType;
        }

        if (null !== $request->sourceDatasetId) {
            @$body['SourceDatasetId'] = $request->sourceDatasetId;
        }

        if (null !== $request->sourceDatasetVersion) {
            @$body['SourceDatasetVersion'] = $request->sourceDatasetVersion;
        }

        if (null !== $request->sourceId) {
            @$body['SourceId'] = $request->sourceId;
        }

        if (null !== $request->sourceType) {
            @$body['SourceType'] = $request->sourceType;
        }

        if (null !== $request->uri) {
            @$body['Uri'] = $request->uri;
        }

        if (null !== $request->userId) {
            @$body['UserId'] = $request->userId;
        }

        if (null !== $request->userMetricsEndpoints) {
            @$body['UserMetricsEndpoints'] = $request->userMetricsEndpoints;
        }

        if (null !== $request->versionDescription) {
            @$body['VersionDescription'] = $request->versionDescription;
        }

        if (null !== $request->versionLabels) {
            @$body['VersionLabels'] = $request->versionLabels;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDataset',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets',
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
     * @param CreateDatasetRequest $request
     *
     * @return CreateDatasetResponse
     */
    public function createDataset($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDatasetWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates file metadata records for a dataset in batches.
     *
     * @param request - CreateDatasetFileMetasRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDatasetFileMetasResponse
     *
     * @param string                        $DatasetId
     * @param CreateDatasetFileMetasRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return CreateDatasetFileMetasResponse
     */
    public function createDatasetFileMetasWithOptions($DatasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->datasetFileMetas) {
            @$body['DatasetFileMetas'] = $request->datasetFileMetas;
        }

        if (null !== $request->datasetVersion) {
            @$body['DatasetVersion'] = $request->datasetVersion;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDatasetFileMetas',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/datasetfilemetas',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDatasetFileMetasResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates file metadata records for a dataset in batches.
     *
     * @param request - CreateDatasetFileMetasRequest
     *
     * @returns CreateDatasetFileMetasResponse
     *
     * @param string                        $DatasetId
     * @param CreateDatasetFileMetasRequest $request
     *
     * @return CreateDatasetFileMetasResponse
     */
    public function createDatasetFileMetas($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDatasetFileMetasWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Creates a dataset job.
     *
     * @param request - CreateDatasetJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDatasetJobResponse
     *
     * @param string                  $DatasetId
     * @param CreateDatasetJobRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CreateDatasetJobResponse
     */
    public function createDatasetJobWithOptions($DatasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->datasetVersion) {
            @$body['DatasetVersion'] = $request->datasetVersion;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->jobAction) {
            @$body['JobAction'] = $request->jobAction;
        }

        if (null !== $request->jobMode) {
            @$body['JobMode'] = $request->jobMode;
        }

        if (null !== $request->jobSpec) {
            @$body['JobSpec'] = $request->jobSpec;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDatasetJob',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/datasetjobs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDatasetJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a dataset job.
     *
     * @param request - CreateDatasetJobRequest
     *
     * @returns CreateDatasetJobResponse
     *
     * @param string                  $DatasetId
     * @param CreateDatasetJobRequest $request
     *
     * @return CreateDatasetJobResponse
     */
    public function createDatasetJob($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDatasetJobWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Creates a dataset Job configuration.
     *
     * @param request - CreateDatasetJobConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDatasetJobConfigResponse
     *
     * @param string                        $DatasetId
     * @param CreateDatasetJobConfigRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return CreateDatasetJobConfigResponse
     */
    public function createDatasetJobConfigWithOptions($DatasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->config) {
            @$body['Config'] = $request->config;
        }

        if (null !== $request->configType) {
            @$body['ConfigType'] = $request->configType;
        }

        if (null !== $request->datasetVersion) {
            @$body['DatasetVersion'] = $request->datasetVersion;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDatasetJobConfig',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/datasetjobconfigs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDatasetJobConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a dataset Job configuration.
     *
     * @param request - CreateDatasetJobConfigRequest
     *
     * @returns CreateDatasetJobConfigResponse
     *
     * @param string                        $DatasetId
     * @param CreateDatasetJobConfigRequest $request
     *
     * @return CreateDatasetJobConfigResponse
     */
    public function createDatasetJobConfig($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDatasetJobConfigWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Adds labels to a dataset.
     *
     * @remarks
     * When you call this operation, note the following:
     * - The key and value of a label must be a non-empty string with a maximum length of 128 characters.
     * - A label key cannot start with aliyun, acs, http\\://, or https\\://.
     *
     * @param request - CreateDatasetLabelsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDatasetLabelsResponse
     *
     * @param string                     $DatasetId
     * @param CreateDatasetLabelsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return CreateDatasetLabelsResponse
     */
    public function createDatasetLabelsWithOptions($DatasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDatasetLabels',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/labels',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDatasetLabelsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds labels to a dataset.
     *
     * @remarks
     * When you call this operation, note the following:
     * - The key and value of a label must be a non-empty string with a maximum length of 128 characters.
     * - A label key cannot start with aliyun, acs, http\\://, or https\\://.
     *
     * @param request - CreateDatasetLabelsRequest
     *
     * @returns CreateDatasetLabelsResponse
     *
     * @param string                     $DatasetId
     * @param CreateDatasetLabelsRequest $request
     *
     * @return CreateDatasetLabelsResponse
     */
    public function createDatasetLabels($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDatasetLabelsWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Creates a dataset version.
     *
     * @remarks
     * Creates a dataset version.
     *
     * @param request - CreateDatasetVersionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDatasetVersionResponse
     *
     * @param string                      $DatasetId
     * @param CreateDatasetVersionRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return CreateDatasetVersionResponse
     */
    public function createDatasetVersionWithOptions($DatasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataCount) {
            @$body['DataCount'] = $request->dataCount;
        }

        if (null !== $request->dataSize) {
            @$body['DataSize'] = $request->dataSize;
        }

        if (null !== $request->dataSourceType) {
            @$body['DataSourceType'] = $request->dataSourceType;
        }

        if (null !== $request->datasetTaskRamRole) {
            @$body['DatasetTaskRamRole'] = $request->datasetTaskRamRole;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->dryRun) {
            @$body['DryRun'] = $request->dryRun;
        }

        if (null !== $request->importInfo) {
            @$body['ImportInfo'] = $request->importInfo;
        }

        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        if (null !== $request->options) {
            @$body['Options'] = $request->options;
        }

        if (null !== $request->property) {
            @$body['Property'] = $request->property;
        }

        if (null !== $request->sourceId) {
            @$body['SourceId'] = $request->sourceId;
        }

        if (null !== $request->sourceType) {
            @$body['SourceType'] = $request->sourceType;
        }

        if (null !== $request->uri) {
            @$body['Uri'] = $request->uri;
        }

        if (null !== $request->userMetricsEndpoints) {
            @$body['UserMetricsEndpoints'] = $request->userMetricsEndpoints;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDatasetVersion',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/versions',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDatasetVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a dataset version.
     *
     * @remarks
     * Creates a dataset version.
     *
     * @param request - CreateDatasetVersionRequest
     *
     * @returns CreateDatasetVersionResponse
     *
     * @param string                      $DatasetId
     * @param CreateDatasetVersionRequest $request
     *
     * @return CreateDatasetVersionResponse
     */
    public function createDatasetVersion($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDatasetVersionWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Creates labels for a dataset version.
     *
     * @param request - CreateDatasetVersionLabelsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateDatasetVersionLabelsResponse
     *
     * @param string                            $DatasetId
     * @param string                            $VersionName
     * @param CreateDatasetVersionLabelsRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return CreateDatasetVersionLabelsResponse
     */
    public function createDatasetVersionLabelsWithOptions($DatasetId, $VersionName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateDatasetVersionLabels',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/versions/' . Url::percentEncode($VersionName) . '/labels',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateDatasetVersionLabelsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates labels for a dataset version.
     *
     * @param request - CreateDatasetVersionLabelsRequest
     *
     * @returns CreateDatasetVersionLabelsResponse
     *
     * @param string                            $DatasetId
     * @param string                            $VersionName
     * @param CreateDatasetVersionLabelsRequest $request
     *
     * @return CreateDatasetVersionLabelsResponse
     */
    public function createDatasetVersionLabels($DatasetId, $VersionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createDatasetVersionLabelsWithOptions($DatasetId, $VersionName, $request, $headers, $runtime);
    }

    /**
     * Creates an experiment.
     *
     * @param request - CreateExperimentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateExperimentResponse
     *
     * @param CreateExperimentRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CreateExperimentResponse
     */
    public function createExperimentWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accessibility) {
            @$body['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->artifactUri) {
            @$body['ArtifactUri'] = $request->artifactUri;
        }

        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateExperiment',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experiments',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateExperimentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates an experiment.
     *
     * @param request - CreateExperimentRequest
     *
     * @returns CreateExperimentResponse
     *
     * @param CreateExperimentRequest $request
     *
     * @return CreateExperimentResponse
     */
    public function createExperiment($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createExperimentWithOptions($request, $headers, $runtime);
    }

    /**
     * Builds a custom image based on the specified configuration. After the build succeeds, the image is added to the custom images of the current workspace.
     *
     * @remarks
     * ## Request description.
     *
     * @param request - CreateImageBuildRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateImageBuildResponse
     *
     * @param CreateImageBuildRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return CreateImageBuildResponse
     */
    public function createImageBuildWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->clientToken) {
            @$query['ClientToken'] = $request->clientToken;
        }

        $body = [];
        if (null !== $request->accessibility) {
            @$body['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->buildConfig) {
            @$body['BuildConfig'] = $request->buildConfig;
        }

        if (null !== $request->image) {
            @$body['Image'] = $request->image;
        }

        if (null !== $request->imageBuildJobName) {
            @$body['ImageBuildJobName'] = $request->imageBuildJobName;
        }

        if (null !== $request->imageBuildJobTags) {
            @$body['ImageBuildJobTags'] = $request->imageBuildJobTags;
        }

        if (null !== $request->overwriteImageTag) {
            @$body['OverwriteImageTag'] = $request->overwriteImageTag;
        }

        if (null !== $request->regionId) {
            @$body['RegionId'] = $request->regionId;
        }

        if (null !== $request->resource) {
            @$body['Resource'] = $request->resource;
        }

        if (null !== $request->targetRegistry) {
            @$body['TargetRegistry'] = $request->targetRegistry;
        }

        if (null !== $request->userVpc) {
            @$body['UserVpc'] = $request->userVpc;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateImageBuild',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/imagebuilds',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateImageBuildResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Builds a custom image based on the specified configuration. After the build succeeds, the image is added to the custom images of the current workspace.
     *
     * @remarks
     * ## Request description.
     *
     * @param request - CreateImageBuildRequest
     *
     * @returns CreateImageBuildResponse
     *
     * @param CreateImageBuildRequest $request
     *
     * @return CreateImageBuildResponse
     */
    public function createImageBuild($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createImageBuildWithOptions($request, $headers, $runtime);
    }

    /**
     * Adds one or more users to a workspace as members.
     *
     * @param request - CreateMemberRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateMemberResponse
     *
     * @param string              $WorkspaceId
     * @param CreateMemberRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreateMemberResponse
     */
    public function createMemberWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->members) {
            @$body['Members'] = $request->members;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateMember',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/members',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateMemberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds one or more users to a workspace as members.
     *
     * @param request - CreateMemberRequest
     *
     * @returns CreateMemberResponse
     *
     * @param string              $WorkspaceId
     * @param CreateMemberRequest $request
     *
     * @return CreateMemberResponse
     */
    public function createMember($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createMemberWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Creates a model, which is a collection of model versions. You must specify information such as the model name and description.
     *
     * @param request - CreateModelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateModelResponse
     *
     * @param CreateModelRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return CreateModelResponse
     */
    public function createModelWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accessibility) {
            @$body['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->domain) {
            @$body['Domain'] = $request->domain;
        }

        if (null !== $request->extraInfo) {
            @$body['ExtraInfo'] = $request->extraInfo;
        }

        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        if (null !== $request->modelDescription) {
            @$body['ModelDescription'] = $request->modelDescription;
        }

        if (null !== $request->modelDoc) {
            @$body['ModelDoc'] = $request->modelDoc;
        }

        if (null !== $request->modelName) {
            @$body['ModelName'] = $request->modelName;
        }

        if (null !== $request->modelType) {
            @$body['ModelType'] = $request->modelType;
        }

        if (null !== $request->orderNumber) {
            @$body['OrderNumber'] = $request->orderNumber;
        }

        if (null !== $request->origin) {
            @$body['Origin'] = $request->origin;
        }

        if (null !== $request->parameterSize) {
            @$body['ParameterSize'] = $request->parameterSize;
        }

        if (null !== $request->tag) {
            @$body['Tag'] = $request->tag;
        }

        if (null !== $request->task) {
            @$body['Task'] = $request->task;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateModel',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/models',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateModelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a model, which is a collection of model versions. You must specify information such as the model name and description.
     *
     * @param request - CreateModelRequest
     *
     * @returns CreateModelResponse
     *
     * @param CreateModelRequest $request
     *
     * @return CreateModelResponse
     */
    public function createModel($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createModelWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates labels for a model.
     *
     * @param request - CreateModelLabelsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateModelLabelsResponse
     *
     * @param string                   $ModelId
     * @param CreateModelLabelsRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return CreateModelLabelsResponse
     */
    public function createModelLabelsWithOptions($ModelId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateModelLabels',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/models/' . Url::percentEncode($ModelId) . '/labels',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateModelLabelsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates labels for a model.
     *
     * @param request - CreateModelLabelsRequest
     *
     * @returns CreateModelLabelsResponse
     *
     * @param string                   $ModelId
     * @param CreateModelLabelsRequest $request
     *
     * @return CreateModelLabelsResponse
     */
    public function createModelLabels($ModelId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createModelLabelsWithOptions($ModelId, $request, $headers, $runtime);
    }

    /**
     * Adds a new version to a specified model.
     *
     * @param request - CreateModelVersionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateModelVersionResponse
     *
     * @param string                    $ModelId
     * @param CreateModelVersionRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return CreateModelVersionResponse
     */
    public function createModelVersionWithOptions($ModelId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->approvalStatus) {
            @$body['ApprovalStatus'] = $request->approvalStatus;
        }

        if (null !== $request->compressionSpec) {
            @$body['CompressionSpec'] = $request->compressionSpec;
        }

        if (null !== $request->distillationSpec) {
            @$body['DistillationSpec'] = $request->distillationSpec;
        }

        if (null !== $request->evaluationSpec) {
            @$body['EvaluationSpec'] = $request->evaluationSpec;
        }

        if (null !== $request->extraInfo) {
            @$body['ExtraInfo'] = $request->extraInfo;
        }

        if (null !== $request->formatType) {
            @$body['FormatType'] = $request->formatType;
        }

        if (null !== $request->frameworkType) {
            @$body['FrameworkType'] = $request->frameworkType;
        }

        if (null !== $request->inferenceSpec) {
            @$body['InferenceSpec'] = $request->inferenceSpec;
        }

        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        if (null !== $request->metrics) {
            @$body['Metrics'] = $request->metrics;
        }

        if (null !== $request->options) {
            @$body['Options'] = $request->options;
        }

        if (null !== $request->sourceId) {
            @$body['SourceId'] = $request->sourceId;
        }

        if (null !== $request->sourceType) {
            @$body['SourceType'] = $request->sourceType;
        }

        if (null !== $request->trainingSpec) {
            @$body['TrainingSpec'] = $request->trainingSpec;
        }

        if (null !== $request->uri) {
            @$body['Uri'] = $request->uri;
        }

        if (null !== $request->versionDescription) {
            @$body['VersionDescription'] = $request->versionDescription;
        }

        if (null !== $request->versionName) {
            @$body['VersionName'] = $request->versionName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateModelVersion',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/models/' . Url::percentEncode($ModelId) . '/versions',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateModelVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a new version to a specified model.
     *
     * @param request - CreateModelVersionRequest
     *
     * @returns CreateModelVersionResponse
     *
     * @param string                    $ModelId
     * @param CreateModelVersionRequest $request
     *
     * @return CreateModelVersionResponse
     */
    public function createModelVersion($ModelId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createModelVersionWithOptions($ModelId, $request, $headers, $runtime);
    }

    /**
     * Creates labels for a model version.
     *
     * @param request - CreateModelVersionLabelsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateModelVersionLabelsResponse
     *
     * @param string                          $ModelId
     * @param string                          $VersionName
     * @param CreateModelVersionLabelsRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return CreateModelVersionLabelsResponse
     */
    public function createModelVersionLabelsWithOptions($ModelId, $VersionName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateModelVersionLabels',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/models/' . Url::percentEncode($ModelId) . '/versions/' . Url::percentEncode($VersionName) . '/labels',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateModelVersionLabelsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates labels for a model version.
     *
     * @param request - CreateModelVersionLabelsRequest
     *
     * @returns CreateModelVersionLabelsResponse
     *
     * @param string                          $ModelId
     * @param string                          $VersionName
     * @param CreateModelVersionLabelsRequest $request
     *
     * @return CreateModelVersionLabelsResponse
     */
    public function createModelVersionLabels($ModelId, $VersionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createModelVersionLabelsWithOptions($ModelId, $VersionName, $request, $headers, $runtime);
    }

    /**
     * Purchases products. Currently, only pay-as-you-go DataWorks, OSS, PAI, and MaxCompute are supported.
     *
     * @param request - CreateProductOrdersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateProductOrdersResponse
     *
     * @param CreateProductOrdersRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return CreateProductOrdersResponse
     */
    public function createProductOrdersWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->autoPay) {
            @$body['AutoPay'] = $request->autoPay;
        }

        if (null !== $request->products) {
            @$body['Products'] = $request->products;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateProductOrders',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/productorders',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateProductOrdersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Purchases products. Currently, only pay-as-you-go DataWorks, OSS, PAI, and MaxCompute are supported.
     *
     * @param request - CreateProductOrdersRequest
     *
     * @returns CreateProductOrdersResponse
     *
     * @param CreateProductOrdersRequest $request
     *
     * @return CreateProductOrdersResponse
     */
    public function createProductOrders($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createProductOrdersWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a prompt.
     *
     * @remarks
     * ## Request description.
     *
     * @param request - CreatePromptRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreatePromptResponse
     *
     * @param CreatePromptRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return CreatePromptResponse
     */
    public function createPromptWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accessibility) {
            @$body['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->frameworkContent) {
            @$body['FrameworkContent'] = $request->frameworkContent;
        }

        if (null !== $request->frameworkType) {
            @$body['FrameworkType'] = $request->frameworkType;
        }

        if (null !== $request->promptName) {
            @$body['PromptName'] = $request->promptName;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreatePrompt',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/prompts',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreatePromptResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a prompt.
     *
     * @remarks
     * ## Request description.
     *
     * @param request - CreatePromptRequest
     *
     * @returns CreatePromptResponse
     *
     * @param CreatePromptRequest $request
     *
     * @return CreatePromptResponse
     */
    public function createPrompt($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createPromptWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a run. A run belongs to an experiment and can be associated with a specific workload or executed as standalone code.
     *
     * @param request - CreateRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateRunResponse
     *
     * @param CreateRunRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return CreateRunResponse
     */
    public function createRunWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->experimentId) {
            @$body['ExperimentId'] = $request->experimentId;
        }

        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->params) {
            @$body['Params'] = $request->params;
        }

        if (null !== $request->sourceId) {
            @$body['SourceId'] = $request->sourceId;
        }

        if (null !== $request->sourceType) {
            @$body['SourceType'] = $request->sourceType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateRun',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/runs',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a run. A run belongs to an experiment and can be associated with a specific workload or executed as standalone code.
     *
     * @param request - CreateRunRequest
     *
     * @returns CreateRunResponse
     *
     * @param CreateRunRequest $request
     *
     * @return CreateRunResponse
     */
    public function createRun($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createRunWithOptions($request, $headers, $runtime);
    }

    /**
     * Creates a workspace.
     *
     * @param request - CreateWorkspaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateWorkspaceResponse
     *
     * @param CreateWorkspaceRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return CreateWorkspaceResponse
     */
    public function createWorkspaceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['DisplayName'] = $request->displayName;
        }

        if (null !== $request->envTypes) {
            @$body['EnvTypes'] = $request->envTypes;
        }

        if (null !== $request->resourceGroupId) {
            @$body['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->workspaceName) {
            @$body['WorkspaceName'] = $request->workspaceName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateWorkspace',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Creates a workspace.
     *
     * @param request - CreateWorkspaceRequest
     *
     * @returns CreateWorkspaceResponse
     *
     * @param CreateWorkspaceRequest $request
     *
     * @return CreateWorkspaceResponse
     */
    public function createWorkspace($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createWorkspaceWithOptions($request, $headers, $runtime);
    }

    /**
     * Add a resource reference to a workspace.
     *
     * @param request - CreateWorkspaceResourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateWorkspaceResourceResponse
     *
     * @param string                         $WorkspaceId
     * @param CreateWorkspaceResourceRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return CreateWorkspaceResourceResponse
     */
    public function createWorkspaceResourceWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->option) {
            @$body['Option'] = $request->option;
        }

        if (null !== $request->resources) {
            @$body['Resources'] = $request->resources;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateWorkspaceResource',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/resources',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateWorkspaceResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Add a resource reference to a workspace.
     *
     * @param request - CreateWorkspaceResourceRequest
     *
     * @returns CreateWorkspaceResourceResponse
     *
     * @param string                         $WorkspaceId
     * @param CreateWorkspaceResourceRequest $request
     *
     * @return CreateWorkspaceResourceResponse
     */
    public function createWorkspaceResource($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createWorkspaceResourceWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Adds a workspace role.
     *
     * @param request - CreateWorkspaceRoleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns CreateWorkspaceRoleResponse
     *
     * @param string                     $WorkspaceId
     * @param CreateWorkspaceRoleRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return CreateWorkspaceRoleResponse
     */
    public function createWorkspaceRoleWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->modulePermissions) {
            @$body['ModulePermissions'] = $request->modulePermissions;
        }

        if (null !== $request->roleName) {
            @$body['RoleName'] = $request->roleName;
        }

        if (null !== $request->roleType) {
            @$body['RoleType'] = $request->roleType;
        }

        if (null !== $request->userId) {
            @$body['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'CreateWorkspaceRole',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/roles',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return CreateWorkspaceRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Adds a workspace role.
     *
     * @param request - CreateWorkspaceRoleRequest
     *
     * @returns CreateWorkspaceRoleResponse
     *
     * @param string                     $WorkspaceId
     * @param CreateWorkspaceRoleRequest $request
     *
     * @return CreateWorkspaceRoleResponse
     */
    public function createWorkspaceRole($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->createWorkspaceRoleWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Deletes a code source configuration by its ID.
     *
     * @param request - DeleteCodeSourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteCodeSourceResponse
     *
     * @param string                  $CodeSourceId
     * @param DeleteCodeSourceRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteCodeSourceResponse
     */
    public function deleteCodeSourceWithOptions($CodeSourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteCodeSource',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/codesources/' . Url::percentEncode($CodeSourceId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteCodeSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a code source configuration by its ID.
     *
     * @param request - DeleteCodeSourceRequest
     *
     * @returns DeleteCodeSourceResponse
     *
     * @param string                  $CodeSourceId
     * @param DeleteCodeSourceRequest $request
     *
     * @return DeleteCodeSourceResponse
     */
    public function deleteCodeSource($CodeSourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteCodeSourceWithOptions($CodeSourceId, $request, $headers, $runtime);
    }

    /**
     * Deletes a workspace configuration.
     *
     * @param request - DeleteConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteConfigResponse
     *
     * @param string              $WorkspaceId
     * @param string              $ConfigKey
     * @param DeleteConfigRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return DeleteConfigResponse
     */
    public function deleteConfigWithOptions($WorkspaceId, $ConfigKey, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->categoryName) {
            @$query['CategoryName'] = $request->categoryName;
        }

        if (null !== $request->labels) {
            @$query['Labels'] = $request->labels;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteConfig',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/configs/' . Url::percentEncode($ConfigKey) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a workspace configuration.
     *
     * @param request - DeleteConfigRequest
     *
     * @returns DeleteConfigResponse
     *
     * @param string              $WorkspaceId
     * @param string              $ConfigKey
     * @param DeleteConfigRequest $request
     *
     * @return DeleteConfigResponse
     */
    public function deleteConfig($WorkspaceId, $ConfigKey, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteConfigWithOptions($WorkspaceId, $ConfigKey, $request, $headers, $runtime);
    }

    /**
     * Deletes a connection.
     *
     * @param request - DeleteConnectionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteConnectionResponse
     *
     * @param string                  $ConnectionId
     * @param DeleteConnectionRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteConnectionResponse
     */
    public function deleteConnectionWithOptions($ConnectionId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteConnection',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/connections/' . Url::percentEncode($ConnectionId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a connection.
     *
     * @param request - DeleteConnectionRequest
     *
     * @returns DeleteConnectionResponse
     *
     * @param string                  $ConnectionId
     * @param DeleteConnectionRequest $request
     *
     * @return DeleteConnectionResponse
     */
    public function deleteConnection($ConnectionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteConnectionWithOptions($ConnectionId, $request, $headers, $runtime);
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
     * @param string               $DatasetId
     * @param DeleteDatasetRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteDatasetResponse
     */
    public function deleteDatasetWithOptions($DatasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDataset',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '',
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
     * @param string               $DatasetId
     * @param DeleteDatasetRequest $request
     *
     * @return DeleteDatasetResponse
     */
    public function deleteDataset($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDatasetWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Deletes file metadata records from a dataset in batches.
     *
     * @param request - DeleteDatasetFileMetasRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDatasetFileMetasResponse
     *
     * @param string                        $DatasetId
     * @param DeleteDatasetFileMetasRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteDatasetFileMetasResponse
     */
    public function deleteDatasetFileMetasWithOptions($DatasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->datasetFileMetaIds) {
            @$query['DatasetFileMetaIds'] = $request->datasetFileMetaIds;
        }

        if (null !== $request->datasetVersion) {
            @$query['DatasetVersion'] = $request->datasetVersion;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDatasetFileMetas',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/datasetfilemetas',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDatasetFileMetasResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes file metadata records from a dataset in batches.
     *
     * @param request - DeleteDatasetFileMetasRequest
     *
     * @returns DeleteDatasetFileMetasResponse
     *
     * @param string                        $DatasetId
     * @param DeleteDatasetFileMetasRequest $request
     *
     * @return DeleteDatasetFileMetasResponse
     */
    public function deleteDatasetFileMetas($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDatasetFileMetasWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Deletes a dataset task.
     *
     * @param request - DeleteDatasetJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDatasetJobResponse
     *
     * @param string                  $DatasetId
     * @param string                  $DatasetJobId
     * @param DeleteDatasetJobRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteDatasetJobResponse
     */
    public function deleteDatasetJobWithOptions($DatasetId, $DatasetJobId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDatasetJob',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/datasetjobs/' . Url::percentEncode($DatasetJobId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDatasetJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a dataset task.
     *
     * @param request - DeleteDatasetJobRequest
     *
     * @returns DeleteDatasetJobResponse
     *
     * @param string                  $DatasetId
     * @param string                  $DatasetJobId
     * @param DeleteDatasetJobRequest $request
     *
     * @return DeleteDatasetJobResponse
     */
    public function deleteDatasetJob($DatasetId, $DatasetJobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDatasetJobWithOptions($DatasetId, $DatasetJobId, $request, $headers, $runtime);
    }

    /**
     * Deletes a dataset job configuration.
     *
     * @param request - DeleteDatasetJobConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDatasetJobConfigResponse
     *
     * @param string                        $DatasetId
     * @param string                        $DatasetJobConfigId
     * @param DeleteDatasetJobConfigRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return DeleteDatasetJobConfigResponse
     */
    public function deleteDatasetJobConfigWithOptions($DatasetId, $DatasetJobConfigId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDatasetJobConfig',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/datasetjobconfigs/' . Url::percentEncode($DatasetJobConfigId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDatasetJobConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a dataset job configuration.
     *
     * @param request - DeleteDatasetJobConfigRequest
     *
     * @returns DeleteDatasetJobConfigResponse
     *
     * @param string                        $DatasetId
     * @param string                        $DatasetJobConfigId
     * @param DeleteDatasetJobConfigRequest $request
     *
     * @return DeleteDatasetJobConfigResponse
     */
    public function deleteDatasetJobConfig($DatasetId, $DatasetJobConfigId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDatasetJobConfigWithOptions($DatasetId, $DatasetJobConfigId, $request, $headers, $runtime);
    }

    /**
     * Deletes labels from a dataset.
     *
     * @param request - DeleteDatasetLabelsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDatasetLabelsResponse
     *
     * @param string                     $DatasetId
     * @param DeleteDatasetLabelsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return DeleteDatasetLabelsResponse
     */
    public function deleteDatasetLabelsWithOptions($DatasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->labelKeys) {
            @$query['LabelKeys'] = $request->labelKeys;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDatasetLabels',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/labels',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDatasetLabelsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes labels from a dataset.
     *
     * @param request - DeleteDatasetLabelsRequest
     *
     * @returns DeleteDatasetLabelsResponse
     *
     * @param string                     $DatasetId
     * @param DeleteDatasetLabelsRequest $request
     *
     * @return DeleteDatasetLabelsResponse
     */
    public function deleteDatasetLabels($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDatasetLabelsWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Deletes a specified version of a dataset. This operation cannot be used to delete version v1. Version v1 is deleted with the dataset when you call the DeleteDataset operation.
     *
     * @param request - DeleteDatasetVersionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDatasetVersionResponse
     *
     * @param string                      $DatasetId
     * @param string                      $VersionName
     * @param DeleteDatasetVersionRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteDatasetVersionResponse
     */
    public function deleteDatasetVersionWithOptions($DatasetId, $VersionName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteDatasetVersion',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/versions/' . Url::percentEncode($VersionName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDatasetVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a specified version of a dataset. This operation cannot be used to delete version v1. Version v1 is deleted with the dataset when you call the DeleteDataset operation.
     *
     * @param request - DeleteDatasetVersionRequest
     *
     * @returns DeleteDatasetVersionResponse
     *
     * @param string                      $DatasetId
     * @param string                      $VersionName
     * @param DeleteDatasetVersionRequest $request
     *
     * @return DeleteDatasetVersionResponse
     */
    public function deleteDatasetVersion($DatasetId, $VersionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDatasetVersionWithOptions($DatasetId, $VersionName, $request, $headers, $runtime);
    }

    /**
     * Deletes labels from a dataset version.
     *
     * @param request - DeleteDatasetVersionLabelsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteDatasetVersionLabelsResponse
     *
     * @param string                            $DatasetId
     * @param string                            $VersionName
     * @param DeleteDatasetVersionLabelsRequest $request
     * @param string[]                          $headers
     * @param RuntimeOptions                    $runtime
     *
     * @return DeleteDatasetVersionLabelsResponse
     */
    public function deleteDatasetVersionLabelsWithOptions($DatasetId, $VersionName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->keys) {
            @$query['Keys'] = $request->keys;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteDatasetVersionLabels',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/versions/' . Url::percentEncode($VersionName) . '/labels',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteDatasetVersionLabelsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes labels from a dataset version.
     *
     * @param request - DeleteDatasetVersionLabelsRequest
     *
     * @returns DeleteDatasetVersionLabelsResponse
     *
     * @param string                            $DatasetId
     * @param string                            $VersionName
     * @param DeleteDatasetVersionLabelsRequest $request
     *
     * @return DeleteDatasetVersionLabelsResponse
     */
    public function deleteDatasetVersionLabels($DatasetId, $VersionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteDatasetVersionLabelsWithOptions($DatasetId, $VersionName, $request, $headers, $runtime);
    }

    /**
     * Deletes an experiment.
     *
     * @param request - DeleteExperimentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteExperimentResponse
     *
     * @param string                  $ExperimentId
     * @param DeleteExperimentRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteExperimentResponse
     */
    public function deleteExperimentWithOptions($ExperimentId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteExperiment',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experiments/' . Url::percentEncode($ExperimentId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteExperimentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an experiment.
     *
     * @param request - DeleteExperimentRequest
     *
     * @returns DeleteExperimentResponse
     *
     * @param string                  $ExperimentId
     * @param DeleteExperimentRequest $request
     *
     * @return DeleteExperimentResponse
     */
    public function deleteExperiment($ExperimentId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteExperimentWithOptions($ExperimentId, $request, $headers, $runtime);
    }

    /**
     * Deletes a label from an experiment.
     *
     * @param request - DeleteExperimentLabelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteExperimentLabelResponse
     *
     * @param string                       $ExperimentId
     * @param string                       $Key
     * @param DeleteExperimentLabelRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return DeleteExperimentLabelResponse
     */
    public function deleteExperimentLabelWithOptions($ExperimentId, $Key, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteExperimentLabel',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experiments/' . Url::percentEncode($ExperimentId) . '/labels/' . Url::percentEncode($Key) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteExperimentLabelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a label from an experiment.
     *
     * @param request - DeleteExperimentLabelRequest
     *
     * @returns DeleteExperimentLabelResponse
     *
     * @param string                       $ExperimentId
     * @param string                       $Key
     * @param DeleteExperimentLabelRequest $request
     *
     * @return DeleteExperimentLabelResponse
     */
    public function deleteExperimentLabel($ExperimentId, $Key, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteExperimentLabelWithOptions($ExperimentId, $Key, $request, $headers, $runtime);
    }

    /**
     * Deletes members from a workspace.
     *
     * @param request - DeleteMembersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteMembersResponse
     *
     * @param string               $WorkspaceId
     * @param DeleteMembersRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return DeleteMembersResponse
     */
    public function deleteMembersWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->memberIds) {
            @$query['MemberIds'] = $request->memberIds;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteMembers',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/members',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteMembersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes members from a workspace.
     *
     * @param request - DeleteMembersRequest
     *
     * @returns DeleteMembersResponse
     *
     * @param string               $WorkspaceId
     * @param DeleteMembersRequest $request
     *
     * @return DeleteMembersResponse
     */
    public function deleteMembers($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteMembersWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Deletes a model.
     *
     * @param request - DeleteModelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteModelResponse
     *
     * @param string             $ModelId
     * @param DeleteModelRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return DeleteModelResponse
     */
    public function deleteModelWithOptions($ModelId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteModel',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/models/' . Url::percentEncode($ModelId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteModelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a model.
     *
     * @param request - DeleteModelRequest
     *
     * @returns DeleteModelResponse
     *
     * @param string             $ModelId
     * @param DeleteModelRequest $request
     *
     * @return DeleteModelResponse
     */
    public function deleteModel($ModelId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteModelWithOptions($ModelId, $request, $headers, $runtime);
    }

    /**
     * Deletes model labels.
     *
     * @param request - DeleteModelLabelsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteModelLabelsResponse
     *
     * @param string                   $ModelId
     * @param DeleteModelLabelsRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return DeleteModelLabelsResponse
     */
    public function deleteModelLabelsWithOptions($ModelId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->labelKeys) {
            @$query['LabelKeys'] = $request->labelKeys;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteModelLabels',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/models/' . Url::percentEncode($ModelId) . '/labels',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteModelLabelsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes model labels.
     *
     * @param request - DeleteModelLabelsRequest
     *
     * @returns DeleteModelLabelsResponse
     *
     * @param string                   $ModelId
     * @param DeleteModelLabelsRequest $request
     *
     * @return DeleteModelLabelsResponse
     */
    public function deleteModelLabels($ModelId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteModelLabelsWithOptions($ModelId, $request, $headers, $runtime);
    }

    /**
     * Deletes a model version.
     *
     * @param request - DeleteModelVersionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteModelVersionResponse
     *
     * @param string                    $ModelId
     * @param string                    $VersionName
     * @param DeleteModelVersionRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return DeleteModelVersionResponse
     */
    public function deleteModelVersionWithOptions($ModelId, $VersionName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteModelVersion',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/models/' . Url::percentEncode($ModelId) . '/versions/' . Url::percentEncode($VersionName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteModelVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a model version.
     *
     * @param request - DeleteModelVersionRequest
     *
     * @returns DeleteModelVersionResponse
     *
     * @param string                    $ModelId
     * @param string                    $VersionName
     * @param DeleteModelVersionRequest $request
     *
     * @return DeleteModelVersionResponse
     */
    public function deleteModelVersion($ModelId, $VersionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteModelVersionWithOptions($ModelId, $VersionName, $request, $headers, $runtime);
    }

    /**
     * Deletes labels from a model version.
     *
     * @param request - DeleteModelVersionLabelsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteModelVersionLabelsResponse
     *
     * @param string                          $ModelId
     * @param string                          $VersionName
     * @param DeleteModelVersionLabelsRequest $request
     * @param string[]                        $headers
     * @param RuntimeOptions                  $runtime
     *
     * @return DeleteModelVersionLabelsResponse
     */
    public function deleteModelVersionLabelsWithOptions($ModelId, $VersionName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->labelKeys) {
            @$query['LabelKeys'] = $request->labelKeys;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteModelVersionLabels',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/models/' . Url::percentEncode($ModelId) . '/versions/' . Url::percentEncode($VersionName) . '/labels',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteModelVersionLabelsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes labels from a model version.
     *
     * @param request - DeleteModelVersionLabelsRequest
     *
     * @returns DeleteModelVersionLabelsResponse
     *
     * @param string                          $ModelId
     * @param string                          $VersionName
     * @param DeleteModelVersionLabelsRequest $request
     *
     * @return DeleteModelVersionLabelsResponse
     */
    public function deleteModelVersionLabels($ModelId, $VersionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteModelVersionLabelsWithOptions($ModelId, $VersionName, $request, $headers, $runtime);
    }

    /**
     * Deletes a prompt.
     *
     * @remarks
     * When you call this operation, note the following items:
     * - Tag keys and values must be non-empty strings and cannot exceed 128 characters in length.
     * - Tag keys cannot start with aliyun, acs, http://, or https://.
     *
     * @param request - DeletePromptRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeletePromptResponse
     *
     * @param string              $PromptId
     * @param DeletePromptRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return DeletePromptResponse
     */
    public function deletePromptWithOptions($PromptId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeletePrompt',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/prompts/' . Url::percentEncode($PromptId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeletePromptResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a prompt.
     *
     * @remarks
     * When you call this operation, note the following items:
     * - Tag keys and values must be non-empty strings and cannot exceed 128 characters in length.
     * - Tag keys cannot start with aliyun, acs, http://, or https://.
     *
     * @param request - DeletePromptRequest
     *
     * @returns DeletePromptResponse
     *
     * @param string              $PromptId
     * @param DeletePromptRequest $request
     *
     * @return DeletePromptResponse
     */
    public function deletePrompt($PromptId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deletePromptWithOptions($PromptId, $request, $headers, $runtime);
    }

    /**
     * Deletes a run.
     *
     * @param request - DeleteRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteRunResponse
     *
     * @param string           $RunId
     * @param DeleteRunRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return DeleteRunResponse
     */
    public function deleteRunWithOptions($RunId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteRun',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/runs/' . Url::percentEncode($RunId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a run.
     *
     * @param request - DeleteRunRequest
     *
     * @returns DeleteRunResponse
     *
     * @param string           $RunId
     * @param DeleteRunRequest $request
     *
     * @return DeleteRunResponse
     */
    public function deleteRun($RunId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteRunWithOptions($RunId, $request, $headers, $runtime);
    }

    /**
     * Deletes a label from a run.
     *
     * @param request - DeleteRunLabelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteRunLabelResponse
     *
     * @param string                $RunId
     * @param string                $Key
     * @param DeleteRunLabelRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return DeleteRunLabelResponse
     */
    public function deleteRunLabelWithOptions($RunId, $Key, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteRunLabel',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/runs/' . Url::percentEncode($RunId) . '/labels/' . Url::percentEncode($Key) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteRunLabelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a label from a run.
     *
     * @param request - DeleteRunLabelRequest
     *
     * @returns DeleteRunLabelResponse
     *
     * @param string                $RunId
     * @param string                $Key
     * @param DeleteRunLabelRequest $request
     *
     * @return DeleteRunLabelResponse
     */
    public function deleteRunLabel($RunId, $Key, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteRunLabelWithOptions($RunId, $Key, $request, $headers, $runtime);
    }

    /**
     * Deletes a user configuration.
     *
     * @param request - DeleteUserConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteUserConfigResponse
     *
     * @param string                  $CategoryName
     * @param DeleteUserConfigRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return DeleteUserConfigResponse
     */
    public function deleteUserConfigWithOptions($CategoryName, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->configKey) {
            @$query['ConfigKey'] = $request->configKey;
        }

        if (null !== $request->scope) {
            @$query['Scope'] = $request->scope;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteUserConfig',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/userconfigs/' . Url::percentEncode($CategoryName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteUserConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a user configuration.
     *
     * @param request - DeleteUserConfigRequest
     *
     * @returns DeleteUserConfigResponse
     *
     * @param string                  $CategoryName
     * @param DeleteUserConfigRequest $request
     *
     * @return DeleteUserConfigResponse
     */
    public function deleteUserConfig($CategoryName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteUserConfigWithOptions($CategoryName, $request, $headers, $runtime);
    }

    /**
     * Deletes a workspace. This operation does not release associated resources. You must release them manually.
     *
     * @param request - DeleteWorkspaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteWorkspaceResponse
     *
     * @param string                 $WorkspaceId
     * @param DeleteWorkspaceRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return DeleteWorkspaceResponse
     */
    public function deleteWorkspaceWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'DeleteWorkspace',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a workspace. This operation does not release associated resources. You must release them manually.
     *
     * @param request - DeleteWorkspaceRequest
     *
     * @returns DeleteWorkspaceResponse
     *
     * @param string                 $WorkspaceId
     * @param DeleteWorkspaceRequest $request
     *
     * @return DeleteWorkspaceResponse
     */
    public function deleteWorkspace($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteWorkspaceWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Deletes references to resources from a workspace without deleting the underlying resources.
     *
     * @param request - DeleteWorkspaceResourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteWorkspaceResourceResponse
     *
     * @param string                         $WorkspaceId
     * @param DeleteWorkspaceResourceRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return DeleteWorkspaceResourceResponse
     */
    public function deleteWorkspaceResourceWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->labels) {
            @$query['Labels'] = $request->labels;
        }

        if (null !== $request->option) {
            @$query['Option'] = $request->option;
        }

        if (null !== $request->productType) {
            @$query['ProductType'] = $request->productType;
        }

        if (null !== $request->resourceIds) {
            @$query['ResourceIds'] = $request->resourceIds;
        }

        if (null !== $request->resourceType) {
            @$query['ResourceType'] = $request->resourceType;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'DeleteWorkspaceResource',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/resources',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteWorkspaceResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes references to resources from a workspace without deleting the underlying resources.
     *
     * @param request - DeleteWorkspaceResourceRequest
     *
     * @returns DeleteWorkspaceResourceResponse
     *
     * @param string                         $WorkspaceId
     * @param DeleteWorkspaceResourceRequest $request
     *
     * @return DeleteWorkspaceResourceResponse
     */
    public function deleteWorkspaceResource($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteWorkspaceResourceWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Deletes workspace roles in batches.
     *
     * @param request - DeleteWorkspaceRolesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns DeleteWorkspaceRolesResponse
     *
     * @param string                      $WorkspaceId
     * @param DeleteWorkspaceRolesRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return DeleteWorkspaceRolesResponse
     */
    public function deleteWorkspaceRolesWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->roleIds) {
            @$body['RoleIds'] = $request->roleIds;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'DeleteWorkspaceRoles',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/roles/action/delete',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return DeleteWorkspaceRolesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes workspace roles in batches.
     *
     * @param request - DeleteWorkspaceRolesRequest
     *
     * @returns DeleteWorkspaceRolesResponse
     *
     * @param string                      $WorkspaceId
     * @param DeleteWorkspaceRolesRequest $request
     *
     * @return DeleteWorkspaceRolesResponse
     */
    public function deleteWorkspaceRoles($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->deleteWorkspaceRolesWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a code configuration.
     *
     * @param request - GetCodeSourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetCodeSourceResponse
     *
     * @param string               $CodeSourceId
     * @param GetCodeSourceRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetCodeSourceResponse
     */
    public function getCodeSourceWithOptions($CodeSourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetCodeSource',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/codesources/' . Url::percentEncode($CodeSourceId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetCodeSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a code configuration.
     *
     * @param request - GetCodeSourceRequest
     *
     * @returns GetCodeSourceResponse
     *
     * @param string               $CodeSourceId
     * @param GetCodeSourceRequest $request
     *
     * @return GetCodeSourceResponse
     */
    public function getCodeSource($CodeSourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getCodeSourceWithOptions($CodeSourceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves workspace configurations.
     *
     * @param request - GetConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetConfigResponse
     *
     * @param string           $WorkspaceId
     * @param GetConfigRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetConfigResponse
     */
    public function getConfigWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->categoryName) {
            @$query['CategoryName'] = $request->categoryName;
        }

        if (null !== $request->configKey) {
            @$query['ConfigKey'] = $request->configKey;
        }

        if (null !== $request->verbose) {
            @$query['Verbose'] = $request->verbose;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetConfig',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/config',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves workspace configurations.
     *
     * @param request - GetConfigRequest
     *
     * @returns GetConfigResponse
     *
     * @param string           $WorkspaceId
     * @param GetConfigRequest $request
     *
     * @return GetConfigResponse
     */
    public function getConfig($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getConfigWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a connection.
     *
     * @param request - GetConnectionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetConnectionResponse
     *
     * @param string               $ConnectionId
     * @param GetConnectionRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetConnectionResponse
     */
    public function getConnectionWithOptions($ConnectionId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->encryptOption) {
            @$query['EncryptOption'] = $request->encryptOption;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetConnection',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/connections/' . Url::percentEncode($ConnectionId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a connection.
     *
     * @param request - GetConnectionRequest
     *
     * @returns GetConnectionResponse
     *
     * @param string               $ConnectionId
     * @param GetConnectionRequest $request
     *
     * @return GetConnectionResponse
     */
    public function getConnection($ConnectionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getConnectionWithOptions($ConnectionId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a dataset.
     *
     * @param request - GetDatasetRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDatasetResponse
     *
     * @param string            $DatasetId
     * @param GetDatasetRequest $request
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return GetDatasetResponse
     */
    public function getDatasetWithOptions($DatasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetDataset',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDatasetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a dataset.
     *
     * @param request - GetDatasetRequest
     *
     * @returns GetDatasetResponse
     *
     * @param string            $DatasetId
     * @param GetDatasetRequest $request
     *
     * @return GetDatasetResponse
     */
    public function getDataset($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDatasetWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the metadata record of a specified file in a dataset.
     *
     * @param request - GetDatasetFileMetaRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDatasetFileMetaResponse
     *
     * @param string                    $DatasetId
     * @param string                    $DatasetFileMetaId
     * @param GetDatasetFileMetaRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return GetDatasetFileMetaResponse
     */
    public function getDatasetFileMetaWithOptions($DatasetId, $DatasetFileMetaId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->datasetVersion) {
            @$query['DatasetVersion'] = $request->datasetVersion;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDatasetFileMeta',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/datasetfilemetas/' . Url::percentEncode($DatasetFileMetaId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDatasetFileMetaResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the metadata record of a specified file in a dataset.
     *
     * @param request - GetDatasetFileMetaRequest
     *
     * @returns GetDatasetFileMetaResponse
     *
     * @param string                    $DatasetId
     * @param string                    $DatasetFileMetaId
     * @param GetDatasetFileMetaRequest $request
     *
     * @return GetDatasetFileMetaResponse
     */
    public function getDatasetFileMeta($DatasetId, $DatasetFileMetaId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDatasetFileMetaWithOptions($DatasetId, $DatasetFileMetaId, $request, $headers, $runtime);
    }

    /**
     * Retrieves statistics for metadata in a dataset.
     *
     * @param request - GetDatasetFileMetasStatisticsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDatasetFileMetasStatisticsResponse
     *
     * @param string                               $DatasetId
     * @param GetDatasetFileMetasStatisticsRequest $request
     * @param string[]                             $headers
     * @param RuntimeOptions                       $runtime
     *
     * @return GetDatasetFileMetasStatisticsResponse
     */
    public function getDatasetFileMetasStatisticsWithOptions($DatasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->aggregateBy) {
            @$query['AggregateBy'] = $request->aggregateBy;
        }

        if (null !== $request->datasetVersion) {
            @$query['DatasetVersion'] = $request->datasetVersion;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDatasetFileMetasStatistics',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/statistics/datasets/' . Url::percentEncode($DatasetId) . '/datasetfilemetas',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDatasetFileMetasStatisticsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves statistics for metadata in a dataset.
     *
     * @param request - GetDatasetFileMetasStatisticsRequest
     *
     * @returns GetDatasetFileMetasStatisticsResponse
     *
     * @param string                               $DatasetId
     * @param GetDatasetFileMetasStatisticsRequest $request
     *
     * @return GetDatasetFileMetasStatisticsResponse
     */
    public function getDatasetFileMetasStatistics($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDatasetFileMetasStatisticsWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a dataset job.
     *
     * @param request - GetDatasetJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDatasetJobResponse
     *
     * @param string               $DatasetId
     * @param string               $DatasetJobId
     * @param GetDatasetJobRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetDatasetJobResponse
     */
    public function getDatasetJobWithOptions($DatasetId, $DatasetJobId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->datasetVersion) {
            @$query['DatasetVersion'] = $request->datasetVersion;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDatasetJob',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/datasetjobs/' . Url::percentEncode($DatasetJobId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDatasetJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a dataset job.
     *
     * @param request - GetDatasetJobRequest
     *
     * @returns GetDatasetJobResponse
     *
     * @param string               $DatasetId
     * @param string               $DatasetJobId
     * @param GetDatasetJobRequest $request
     *
     * @return GetDatasetJobResponse
     */
    public function getDatasetJob($DatasetId, $DatasetJobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDatasetJobWithOptions($DatasetId, $DatasetJobId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the configuration of a dataset task.
     *
     * @param request - GetDatasetJobConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDatasetJobConfigResponse
     *
     * @param string                     $DatasetId
     * @param string                     $DatasetJobConfigId
     * @param GetDatasetJobConfigRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetDatasetJobConfigResponse
     */
    public function getDatasetJobConfigWithOptions($DatasetId, $DatasetJobConfigId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDatasetJobConfig',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/datasetjobconfigs/' . Url::percentEncode($DatasetJobConfigId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDatasetJobConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the configuration of a dataset task.
     *
     * @param request - GetDatasetJobConfigRequest
     *
     * @returns GetDatasetJobConfigResponse
     *
     * @param string                     $DatasetId
     * @param string                     $DatasetJobConfigId
     * @param GetDatasetJobConfigRequest $request
     *
     * @return GetDatasetJobConfigResponse
     */
    public function getDatasetJobConfig($DatasetId, $DatasetJobConfigId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDatasetJobConfigWithOptions($DatasetId, $DatasetJobConfigId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a specified dataset version.
     *
     * @remarks
     * Retrieves the details of a specified dataset version.
     *
     * @param request - GetDatasetVersionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDatasetVersionResponse
     *
     * @param string                   $DatasetId
     * @param string                   $VersionName
     * @param GetDatasetVersionRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return GetDatasetVersionResponse
     */
    public function getDatasetVersionWithOptions($DatasetId, $VersionName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetDatasetVersion',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/versions/' . Url::percentEncode($VersionName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDatasetVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a specified dataset version.
     *
     * @remarks
     * Retrieves the details of a specified dataset version.
     *
     * @param request - GetDatasetVersionRequest
     *
     * @returns GetDatasetVersionResponse
     *
     * @param string                   $DatasetId
     * @param string                   $VersionName
     * @param GetDatasetVersionRequest $request
     *
     * @return GetDatasetVersionResponse
     */
    public function getDatasetVersion($DatasetId, $VersionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDatasetVersionWithOptions($DatasetId, $VersionName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of the default workspace.
     *
     * @param request - GetDefaultWorkspaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetDefaultWorkspaceResponse
     *
     * @param GetDefaultWorkspaceRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return GetDefaultWorkspaceResponse
     */
    public function getDefaultWorkspaceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->verbose) {
            @$query['Verbose'] = $request->verbose;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetDefaultWorkspace',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/defaultWorkspaces',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetDefaultWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of the default workspace.
     *
     * @param request - GetDefaultWorkspaceRequest
     *
     * @returns GetDefaultWorkspaceResponse
     *
     * @param GetDefaultWorkspaceRequest $request
     *
     * @return GetDefaultWorkspaceResponse
     */
    public function getDefaultWorkspace($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getDefaultWorkspaceWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves an experiment.
     *
     * @param request - GetExperimentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetExperimentResponse
     *
     * @param string               $ExperimentId
     * @param GetExperimentRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetExperimentResponse
     */
    public function getExperimentWithOptions($ExperimentId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->verbose) {
            @$query['Verbose'] = $request->verbose;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetExperiment',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experiments/' . Url::percentEncode($ExperimentId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetExperimentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves an experiment.
     *
     * @param request - GetExperimentRequest
     *
     * @returns GetExperimentResponse
     *
     * @param string               $ExperimentId
     * @param GetExperimentRequest $request
     *
     * @return GetExperimentResponse
     */
    public function getExperiment($ExperimentId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getExperimentWithOptions($ExperimentId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of an image.
     *
     * @param request - GetImageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetImageResponse
     *
     * @param string          $ImageId
     * @param GetImageRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return GetImageResponse
     */
    public function getImageWithOptions($ImageId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->verbose) {
            @$query['Verbose'] = $request->verbose;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetImage',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/images/' . Url::percentEncode($ImageId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetImageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of an image.
     *
     * @param request - GetImageRequest
     *
     * @returns GetImageResponse
     *
     * @param string          $ImageId
     * @param GetImageRequest $request
     *
     * @return GetImageResponse
     */
    public function getImage($ImageId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getImageWithOptions($ImageId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of an image build.
     *
     * @param request - GetImageBuildRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetImageBuildResponse
     *
     * @param string               $ImageBuildId
     * @param GetImageBuildRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetImageBuildResponse
     */
    public function getImageBuildWithOptions($ImageBuildId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetImageBuild',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/imagebuilds/' . Url::percentEncode($ImageBuildId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetImageBuildResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of an image build.
     *
     * @param request - GetImageBuildRequest
     *
     * @returns GetImageBuildResponse
     *
     * @param string               $ImageBuildId
     * @param GetImageBuildRequest $request
     *
     * @return GetImageBuildResponse
     */
    public function getImageBuild($ImageBuildId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getImageBuildWithOptions($ImageBuildId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a task.
     *
     * @remarks
     * 查询异步任务（InstanceJobId）的执行状态和结果。
     * InstanceJobId 由 CreateWorkspaceRole、UpdateWorkspaceRole 等异步接口在响应字段 InstanceJobId 中返回，对应的任务类型见响应字段 Type。
     *
     * @param request - GetInstanceJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetInstanceJobResponse
     *
     * @param string                $InstanceJobId
     * @param GetInstanceJobRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return GetInstanceJobResponse
     */
    public function getInstanceJobWithOptions($InstanceJobId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetInstanceJob',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/instancejobs/' . Url::percentEncode($InstanceJobId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetInstanceJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a task.
     *
     * @remarks
     * 查询异步任务（InstanceJobId）的执行状态和结果。
     * InstanceJobId 由 CreateWorkspaceRole、UpdateWorkspaceRole 等异步接口在响应字段 InstanceJobId 中返回，对应的任务类型见响应字段 Type。
     *
     * @param request - GetInstanceJobRequest
     *
     * @returns GetInstanceJobResponse
     *
     * @param string                $InstanceJobId
     * @param GetInstanceJobRequest $request
     *
     * @return GetInstanceJobResponse
     */
    public function getInstanceJob($InstanceJobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getInstanceJobWithOptions($InstanceJobId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the members of a workspace.
     *
     * @param request - GetMemberRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetMemberResponse
     *
     * @param string           $WorkspaceId
     * @param GetMemberRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetMemberResponse
     */
    public function getMemberWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->memberId) {
            @$query['MemberId'] = $request->memberId;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetMember',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/member',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetMemberResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the members of a workspace.
     *
     * @param request - GetMemberRequest
     *
     * @returns GetMemberResponse
     *
     * @param string           $WorkspaceId
     * @param GetMemberRequest $request
     *
     * @return GetMemberResponse
     */
    public function getMember($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getMemberWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a specified model.
     *
     * @param request - GetModelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetModelResponse
     *
     * @param string          $ModelId
     * @param GetModelRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return GetModelResponse
     */
    public function getModelWithOptions($ModelId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetModel',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/models/' . Url::percentEncode($ModelId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetModelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a specified model.
     *
     * @param request - GetModelRequest
     *
     * @returns GetModelResponse
     *
     * @param string          $ModelId
     * @param GetModelRequest $request
     *
     * @return GetModelResponse
     */
    public function getModel($ModelId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getModelWithOptions($ModelId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a model version.
     *
     * @param request - GetModelVersionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetModelVersionResponse
     *
     * @param string                 $ModelId
     * @param string                 $VersionName
     * @param GetModelVersionRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return GetModelVersionResponse
     */
    public function getModelVersionWithOptions($ModelId, $VersionName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetModelVersion',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/models/' . Url::percentEncode($ModelId) . '/versions/' . Url::percentEncode($VersionName) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetModelVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a model version.
     *
     * @param request - GetModelVersionRequest
     *
     * @returns GetModelVersionResponse
     *
     * @param string                 $ModelId
     * @param string                 $VersionName
     * @param GetModelVersionRequest $request
     *
     * @return GetModelVersionResponse
     */
    public function getModelVersion($ModelId, $VersionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getModelVersionWithOptions($ModelId, $VersionName, $request, $headers, $runtime);
    }

    /**
     * Retrieves the permissions of a workspace.
     *
     * @param tmpReq - GetPermissionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPermissionResponse
     *
     * @param string               $WorkspaceId
     * @param string               $PermissionCode
     * @param GetPermissionRequest $tmpReq
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return GetPermissionResponse
     */
    public function getPermissionWithOptions($WorkspaceId, $PermissionCode, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new GetPermissionShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->labels) {
            $request->labelsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->labels, 'Labels', 'json');
        }

        $query = [];
        if (null !== $request->accessibility) {
            @$query['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->callerAccessKeyId) {
            @$query['CallerAccessKeyId'] = $request->callerAccessKeyId;
        }

        if (null !== $request->callerSecurityToken) {
            @$query['CallerSecurityToken'] = $request->callerSecurityToken;
        }

        if (null !== $request->callerType) {
            @$query['CallerType'] = $request->callerType;
        }

        if (null !== $request->callerUid) {
            @$query['CallerUid'] = $request->callerUid;
        }

        if (null !== $request->creator) {
            @$query['Creator'] = $request->creator;
        }

        if (null !== $request->labelsShrink) {
            @$query['Labels'] = $request->labelsShrink;
        }

        if (null !== $request->option) {
            @$query['Option'] = $request->option;
        }

        if (null !== $request->resource) {
            @$query['Resource'] = $request->resource;
        }

        if (null !== $request->securityToken) {
            @$query['SecurityToken'] = $request->securityToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPermission',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/permissions/' . Url::percentEncode($PermissionCode) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPermissionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the permissions of a workspace.
     *
     * @param request - GetPermissionRequest
     *
     * @returns GetPermissionResponse
     *
     * @param string               $WorkspaceId
     * @param string               $PermissionCode
     * @param GetPermissionRequest $request
     *
     * @return GetPermissionResponse
     */
    public function getPermission($WorkspaceId, $PermissionCode, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPermissionWithOptions($WorkspaceId, $PermissionCode, $request, $headers, $runtime);
    }

    /**
     * Retrieves a prompt.
     *
     * @param request - GetPromptRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetPromptResponse
     *
     * @param string           $PromptId
     * @param GetPromptRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return GetPromptResponse
     */
    public function getPromptWithOptions($PromptId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetPrompt',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/prompts/' . Url::percentEncode($PromptId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetPromptResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a prompt.
     *
     * @param request - GetPromptRequest
     *
     * @returns GetPromptResponse
     *
     * @param string           $PromptId
     * @param GetPromptRequest $request
     *
     * @return GetPromptResponse
     */
    public function getPrompt($PromptId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getPromptWithOptions($PromptId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a run.
     *
     * @param request - GetRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetRunResponse
     *
     * @param string         $RunId
     * @param GetRunRequest  $request
     * @param string[]       $headers
     * @param RuntimeOptions $runtime
     *
     * @return GetRunResponse
     */
    public function getRunWithOptions($RunId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->verbose) {
            @$query['Verbose'] = $request->verbose;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetRun',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/runs/' . Url::percentEncode($RunId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a run.
     *
     * @param request - GetRunRequest
     *
     * @returns GetRunResponse
     *
     * @param string        $RunId
     * @param GetRunRequest $request
     *
     * @return GetRunResponse
     */
    public function getRun($RunId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getRunWithOptions($RunId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the details of a workspace.
     *
     * @param request - GetWorkspaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWorkspaceResponse
     *
     * @param string              $WorkspaceId
     * @param GetWorkspaceRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return GetWorkspaceResponse
     */
    public function getWorkspaceWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->extraVerboseFields) {
            @$query['ExtraVerboseFields'] = $request->extraVerboseFields;
        }

        if (null !== $request->verbose) {
            @$query['Verbose'] = $request->verbose;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'GetWorkspace',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the details of a workspace.
     *
     * @param request - GetWorkspaceRequest
     *
     * @returns GetWorkspaceResponse
     *
     * @param string              $WorkspaceId
     * @param GetWorkspaceRequest $request
     *
     * @return GetWorkspaceResponse
     */
    public function getWorkspace($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getWorkspaceWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves workspace roles.
     *
     * @param request - GetWorkspaceRoleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns GetWorkspaceRoleResponse
     *
     * @param string                  $WorkspaceId
     * @param string                  $RoleId
     * @param GetWorkspaceRoleRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return GetWorkspaceRoleResponse
     */
    public function getWorkspaceRoleWithOptions($WorkspaceId, $RoleId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'GetWorkspaceRole',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/roles/' . Url::percentEncode($RoleId) . '',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return GetWorkspaceRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves workspace roles.
     *
     * @param request - GetWorkspaceRoleRequest
     *
     * @returns GetWorkspaceRoleResponse
     *
     * @param string                  $WorkspaceId
     * @param string                  $RoleId
     * @param GetWorkspaceRoleRequest $request
     *
     * @return GetWorkspaceRoleResponse
     */
    public function getWorkspaceRole($WorkspaceId, $RoleId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->getWorkspaceRoleWithOptions($WorkspaceId, $RoleId, $request, $headers, $runtime);
    }

    /**
     * Queries a list of code configurations with support for pagination, sorting, and conditional filtering.
     *
     * @param request - ListCodeSourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListCodeSourcesResponse
     *
     * @param ListCodeSourcesRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListCodeSourcesResponse
     */
    public function listCodeSourcesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->displayName) {
            @$query['DisplayName'] = $request->displayName;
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

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListCodeSources',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/codesources',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListCodeSourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of code configurations with support for pagination, sorting, and conditional filtering.
     *
     * @param request - ListCodeSourcesRequest
     *
     * @returns ListCodeSourcesResponse
     *
     * @param ListCodeSourcesRequest $request
     *
     * @return ListCodeSourcesResponse
     */
    public function listCodeSources($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listCodeSourcesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the list of workspace configurations.
     *
     * @param request - ListConfigsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListConfigsResponse
     *
     * @param string             $WorkspaceId
     * @param ListConfigsRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListConfigsResponse
     */
    public function listConfigsWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->categoryName) {
            @$query['CategoryName'] = $request->categoryName;
        }

        if (null !== $request->configKeys) {
            @$query['ConfigKeys'] = $request->configKeys;
        }

        if (null !== $request->labels) {
            @$query['Labels'] = $request->labels;
        }

        if (null !== $request->options) {
            @$query['Options'] = $request->options;
        }

        if (null !== $request->verbose) {
            @$query['Verbose'] = $request->verbose;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListConfigs',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/configs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListConfigsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of workspace configurations.
     *
     * @param request - ListConfigsRequest
     *
     * @returns ListConfigsResponse
     *
     * @param string             $WorkspaceId
     * @param ListConfigsRequest $request
     *
     * @return ListConfigsResponse
     */
    public function listConfigs($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listConfigsWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Queries a list of connections.
     *
     * @param tmpReq - ListConnectionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListConnectionsResponse
     *
     * @param ListConnectionsRequest $tmpReq
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListConnectionsResponse
     */
    public function listConnectionsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListConnectionsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->connectionIds) {
            $request->connectionIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->connectionIds, 'ConnectionIds', 'simple');
        }

        if (null !== $tmpReq->connectionTypes) {
            $request->connectionTypesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->connectionTypes, 'ConnectionTypes', 'simple');
        }

        if (null !== $tmpReq->modelTypes) {
            $request->modelTypesShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->modelTypes, 'ModelTypes', 'simple');
        }

        $query = [];
        if (null !== $request->accessibility) {
            @$query['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->connectionIdsShrink) {
            @$query['ConnectionIds'] = $request->connectionIdsShrink;
        }

        if (null !== $request->connectionName) {
            @$query['ConnectionName'] = $request->connectionName;
        }

        if (null !== $request->connectionTypesShrink) {
            @$query['ConnectionTypes'] = $request->connectionTypesShrink;
        }

        if (null !== $request->creator) {
            @$query['Creator'] = $request->creator;
        }

        if (null !== $request->encryptOption) {
            @$query['EncryptOption'] = $request->encryptOption;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->model) {
            @$query['Model'] = $request->model;
        }

        if (null !== $request->modelTypesShrink) {
            @$query['ModelTypes'] = $request->modelTypesShrink;
        }

        if (null !== $request->nextToken) {
            @$query['NextToken'] = $request->nextToken;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->toolCall) {
            @$query['ToolCall'] = $request->toolCall;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListConnections',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/connections',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListConnectionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries a list of connections.
     *
     * @param request - ListConnectionsRequest
     *
     * @returns ListConnectionsResponse
     *
     * @param ListConnectionsRequest $request
     *
     * @return ListConnectionsResponse
     */
    public function listConnections($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listConnectionsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the list of dataset files.
     *
     * @param tmpReq - ListDatasetFileMetasRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDatasetFileMetasResponse
     *
     * @param string                      $DatasetId
     * @param ListDatasetFileMetasRequest $tmpReq
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return ListDatasetFileMetasResponse
     */
    public function listDatasetFileMetasWithOptions($DatasetId, $tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListDatasetFileMetasShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->datasetFileMetaIds) {
            $request->datasetFileMetaIdsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->datasetFileMetaIds, 'DatasetFileMetaIds', 'simple');
        }

        if (null !== $tmpReq->queryContentTypeIncludeAny) {
            $request->queryContentTypeIncludeAnyShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->queryContentTypeIncludeAny, 'QueryContentTypeIncludeAny', 'simple');
        }

        if (null !== $tmpReq->queryFileTypeIncludeAny) {
            $request->queryFileTypeIncludeAnyShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->queryFileTypeIncludeAny, 'QueryFileTypeIncludeAny', 'simple');
        }

        if (null !== $tmpReq->queryTagsExclude) {
            $request->queryTagsExcludeShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->queryTagsExclude, 'QueryTagsExclude', 'simple');
        }

        if (null !== $tmpReq->queryTagsIncludeAll) {
            $request->queryTagsIncludeAllShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->queryTagsIncludeAll, 'QueryTagsIncludeAll', 'simple');
        }

        if (null !== $tmpReq->queryTagsIncludeAny) {
            $request->queryTagsIncludeAnyShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->queryTagsIncludeAny, 'QueryTagsIncludeAny', 'simple');
        }

        $query = [];
        if (null !== $request->datasetFileMetaIdsShrink) {
            @$query['DatasetFileMetaIds'] = $request->datasetFileMetaIdsShrink;
        }

        if (null !== $request->datasetVersion) {
            @$query['DatasetVersion'] = $request->datasetVersion;
        }

        if (null !== $request->endFileUpdateTime) {
            @$query['EndFileUpdateTime'] = $request->endFileUpdateTime;
        }

        if (null !== $request->endTagUpdateTime) {
            @$query['EndTagUpdateTime'] = $request->endTagUpdateTime;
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

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->queryContentTypeIncludeAnyShrink) {
            @$query['QueryContentTypeIncludeAny'] = $request->queryContentTypeIncludeAnyShrink;
        }

        if (null !== $request->queryExpression) {
            @$query['QueryExpression'] = $request->queryExpression;
        }

        if (null !== $request->queryFileDir) {
            @$query['QueryFileDir'] = $request->queryFileDir;
        }

        if (null !== $request->queryFileName) {
            @$query['QueryFileName'] = $request->queryFileName;
        }

        if (null !== $request->queryFileTypeIncludeAnyShrink) {
            @$query['QueryFileTypeIncludeAny'] = $request->queryFileTypeIncludeAnyShrink;
        }

        if (null !== $request->queryImage) {
            @$query['QueryImage'] = $request->queryImage;
        }

        if (null !== $request->queryTagsExcludeShrink) {
            @$query['QueryTagsExclude'] = $request->queryTagsExcludeShrink;
        }

        if (null !== $request->queryTagsIncludeAllShrink) {
            @$query['QueryTagsIncludeAll'] = $request->queryTagsIncludeAllShrink;
        }

        if (null !== $request->queryTagsIncludeAnyShrink) {
            @$query['QueryTagsIncludeAny'] = $request->queryTagsIncludeAnyShrink;
        }

        if (null !== $request->queryText) {
            @$query['QueryText'] = $request->queryText;
        }

        if (null !== $request->queryType) {
            @$query['QueryType'] = $request->queryType;
        }

        if (null !== $request->queryVideo) {
            @$query['QueryVideo'] = $request->queryVideo;
        }

        if (null !== $request->scoreThreshold) {
            @$query['ScoreThreshold'] = $request->scoreThreshold;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->startFileUpdateTime) {
            @$query['StartFileUpdateTime'] = $request->startFileUpdateTime;
        }

        if (null !== $request->startTagUpdateTime) {
            @$query['StartTagUpdateTime'] = $request->startTagUpdateTime;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->thumbnailMode) {
            @$query['ThumbnailMode'] = $request->thumbnailMode;
        }

        if (null !== $request->topK) {
            @$query['TopK'] = $request->topK;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDatasetFileMetas',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/datasetfilemetas',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDatasetFileMetasResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the list of dataset files.
     *
     * @param request - ListDatasetFileMetasRequest
     *
     * @returns ListDatasetFileMetasResponse
     *
     * @param string                      $DatasetId
     * @param ListDatasetFileMetasRequest $request
     *
     * @return ListDatasetFileMetasResponse
     */
    public function listDatasetFileMetas($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDatasetFileMetasWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Lists dataset job configurations in batches.
     *
     * @param request - ListDatasetJobConfigsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDatasetJobConfigsResponse
     *
     * @param string                       $DatasetId
     * @param ListDatasetJobConfigsRequest $request
     * @param string[]                     $headers
     * @param RuntimeOptions               $runtime
     *
     * @return ListDatasetJobConfigsResponse
     */
    public function listDatasetJobConfigsWithOptions($DatasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->configType) {
            @$query['ConfigType'] = $request->configType;
        }

        if (null !== $request->datasetVersion) {
            @$query['DatasetVersion'] = $request->datasetVersion;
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
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDatasetJobConfigs',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/datasetjobconfigs/',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDatasetJobConfigsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists dataset job configurations in batches.
     *
     * @param request - ListDatasetJobConfigsRequest
     *
     * @returns ListDatasetJobConfigsResponse
     *
     * @param string                       $DatasetId
     * @param ListDatasetJobConfigsRequest $request
     *
     * @return ListDatasetJobConfigsResponse
     */
    public function listDatasetJobConfigs($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDatasetJobConfigsWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of dataset tasks.
     *
     * @param request - ListDatasetJobsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDatasetJobsResponse
     *
     * @param string                 $DatasetId
     * @param ListDatasetJobsRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListDatasetJobsResponse
     */
    public function listDatasetJobsWithOptions($DatasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->datasetVersion) {
            @$query['DatasetVersion'] = $request->datasetVersion;
        }

        if (null !== $request->jobAction) {
            @$query['JobAction'] = $request->jobAction;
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

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->withLogs) {
            @$query['WithLogs'] = $request->withLogs;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDatasetJobs',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/datasetjobs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDatasetJobsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of dataset tasks.
     *
     * @param request - ListDatasetJobsRequest
     *
     * @returns ListDatasetJobsResponse
     *
     * @param string                 $DatasetId
     * @param ListDatasetJobsRequest $request
     *
     * @return ListDatasetJobsResponse
     */
    public function listDatasetJobs($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDatasetJobsWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of dataset versions.
     *
     * @param request - ListDatasetVersionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDatasetVersionsResponse
     *
     * @param string                     $DatasetId
     * @param ListDatasetVersionsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return ListDatasetVersionsResponse
     */
    public function listDatasetVersionsWithOptions($DatasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->labelKeys) {
            @$query['LabelKeys'] = $request->labelKeys;
        }

        if (null !== $request->labelValues) {
            @$query['LabelValues'] = $request->labelValues;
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

        if (null !== $request->properties) {
            @$query['Properties'] = $request->properties;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->sourceId) {
            @$query['SourceId'] = $request->sourceId;
        }

        if (null !== $request->sourceTypes) {
            @$query['SourceTypes'] = $request->sourceTypes;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDatasetVersions',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/versions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDatasetVersionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of dataset versions.
     *
     * @param request - ListDatasetVersionsRequest
     *
     * @returns ListDatasetVersionsResponse
     *
     * @param string                     $DatasetId
     * @param ListDatasetVersionsRequest $request
     *
     * @return ListDatasetVersionsResponse
     */
    public function listDatasetVersions($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDatasetVersionsWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the list of datasets in a specified workspace.
     *
     * @param request - ListDatasetsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListDatasetsResponse
     *
     * @param ListDatasetsRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListDatasetsResponse
     */
    public function listDatasetsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->accessibility) {
            @$query['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->dataSourceTypes) {
            @$query['DataSourceTypes'] = $request->dataSourceTypes;
        }

        if (null !== $request->dataTypes) {
            @$query['DataTypes'] = $request->dataTypes;
        }

        if (null !== $request->datasetIds) {
            @$query['DatasetIds'] = $request->datasetIds;
        }

        if (null !== $request->edition) {
            @$query['Edition'] = $request->edition;
        }

        if (null !== $request->label) {
            @$query['Label'] = $request->label;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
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

        if (null !== $request->properties) {
            @$query['Properties'] = $request->properties;
        }

        if (null !== $request->provider) {
            @$query['Provider'] = $request->provider;
        }

        if (null !== $request->shareScope) {
            @$query['ShareScope'] = $request->shareScope;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->sourceDatasetId) {
            @$query['SourceDatasetId'] = $request->sourceDatasetId;
        }

        if (null !== $request->sourceId) {
            @$query['SourceId'] = $request->sourceId;
        }

        if (null !== $request->sourceTypes) {
            @$query['SourceTypes'] = $request->sourceTypes;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListDatasets',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListDatasetsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of datasets in a specified workspace.
     *
     * @param request - ListDatasetsRequest
     *
     * @returns ListDatasetsResponse
     *
     * @param ListDatasetsRequest $request
     *
     * @return ListDatasetsResponse
     */
    public function listDatasets($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listDatasetsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of experiments.
     *
     * @param tmpReq - ListExperimentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListExperimentResponse
     *
     * @param ListExperimentRequest $tmpReq
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ListExperimentResponse
     */
    public function listExperimentWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListExperimentShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->options) {
            $request->optionsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->options, 'Options', 'json');
        }

        $query = [];
        if (null !== $request->labels) {
            @$query['Labels'] = $request->labels;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->optionsShrink) {
            @$query['Options'] = $request->optionsShrink;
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

        if (null !== $request->pageToken) {
            @$query['PageToken'] = $request->pageToken;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->verbose) {
            @$query['Verbose'] = $request->verbose;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListExperiment',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experiments',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListExperimentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of experiments.
     *
     * @param request - ListExperimentRequest
     *
     * @returns ListExperimentResponse
     *
     * @param ListExperimentRequest $request
     *
     * @return ListExperimentResponse
     */
    public function listExperiment($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listExperimentWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists attributes.
     *
     * @param request - ListFeaturesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListFeaturesResponse
     *
     * @param ListFeaturesRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListFeaturesResponse
     */
    public function listFeaturesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->names) {
            @$query['Names'] = $request->names;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListFeatures',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/features',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListFeaturesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists attributes.
     *
     * @param request - ListFeaturesRequest
     *
     * @returns ListFeaturesResponse
     *
     * @param ListFeaturesRequest $request
     *
     * @return ListFeaturesResponse
     */
    public function listFeatures($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listFeaturesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of image labels.
     *
     * @param request - ListImageLabelsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListImageLabelsResponse
     *
     * @param ListImageLabelsRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListImageLabelsResponse
     */
    public function listImageLabelsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->imageId) {
            @$query['ImageId'] = $request->imageId;
        }

        if (null !== $request->labelFilter) {
            @$query['LabelFilter'] = $request->labelFilter;
        }

        if (null !== $request->labelKeys) {
            @$query['LabelKeys'] = $request->labelKeys;
        }

        if (null !== $request->region) {
            @$query['Region'] = $request->region;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListImageLabels',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/image/labels',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListImageLabelsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of image labels.
     *
     * @param request - ListImageLabelsRequest
     *
     * @returns ListImageLabelsResponse
     *
     * @param ListImageLabelsRequest $request
     *
     * @return ListImageLabelsResponse
     */
    public function listImageLabels($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listImageLabelsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of images.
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
        if (null !== $request->accessibility) {
            @$query['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->imageUri) {
            @$query['ImageUri'] = $request->imageUri;
        }

        if (null !== $request->labels) {
            @$query['Labels'] = $request->labels;
        }

        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        if (null !== $request->options) {
            @$query['Options'] = $request->options;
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

        if (null !== $request->query) {
            @$query['Query'] = $request->query;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->verbose) {
            @$query['Verbose'] = $request->verbose;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListImages',
            'version' => '2021-02-04',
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
     * Retrieves a list of images.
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
     * Lists the members of a workspace.
     *
     * @param request - ListMembersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListMembersResponse
     *
     * @param string             $WorkspaceId
     * @param ListMembersRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListMembersResponse
     */
    public function listMembersWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->memberName) {
            @$query['MemberName'] = $request->memberName;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->roles) {
            @$query['Roles'] = $request->roles;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListMembers',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/members',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListMembersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the members of a workspace.
     *
     * @param request - ListMembersRequest
     *
     * @returns ListMembersResponse
     *
     * @param string             $WorkspaceId
     * @param ListMembersRequest $request
     *
     * @return ListMembersResponse
     */
    public function listMembers($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listMembersWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of model versions.
     *
     * @param request - ListModelVersionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListModelVersionsResponse
     *
     * @param string                   $ModelId
     * @param ListModelVersionsRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return ListModelVersionsResponse
     */
    public function listModelVersionsWithOptions($ModelId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->approvalStatus) {
            @$query['ApprovalStatus'] = $request->approvalStatus;
        }

        if (null !== $request->formatType) {
            @$query['FormatType'] = $request->formatType;
        }

        if (null !== $request->frameworkType) {
            @$query['FrameworkType'] = $request->frameworkType;
        }

        if (null !== $request->label) {
            @$query['Label'] = $request->label;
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

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->sourceId) {
            @$query['SourceId'] = $request->sourceId;
        }

        if (null !== $request->sourceType) {
            @$query['SourceType'] = $request->sourceType;
        }

        if (null !== $request->versionName) {
            @$query['VersionName'] = $request->versionName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListModelVersions',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/models/' . Url::percentEncode($ModelId) . '/versions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListModelVersionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of model versions.
     *
     * @param request - ListModelVersionsRequest
     *
     * @returns ListModelVersionsResponse
     *
     * @param string                   $ModelId
     * @param ListModelVersionsRequest $request
     *
     * @return ListModelVersionsResponse
     */
    public function listModelVersions($ModelId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listModelVersionsWithOptions($ModelId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of models.
     *
     * @param tmpReq - ListModelsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListModelsResponse
     *
     * @param ListModelsRequest $tmpReq
     * @param string[]          $headers
     * @param RuntimeOptions    $runtime
     *
     * @return ListModelsResponse
     */
    public function listModelsWithOptions($tmpReq, $headers, $runtime)
    {
        $tmpReq->validate();
        $request = new ListModelsShrinkRequest([]);
        Utils::convert($tmpReq, $request);
        if (null !== $tmpReq->conditions) {
            $request->conditionsShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->conditions, 'Conditions', 'json');
        }

        if (null !== $tmpReq->tag) {
            $request->tagShrink = Utils::arrayToStringWithSpecifiedStyle($tmpReq->tag, 'Tag', 'json');
        }

        $query = [];
        if (null !== $request->collections) {
            @$query['Collections'] = $request->collections;
        }

        if (null !== $request->conditionsShrink) {
            @$query['Conditions'] = $request->conditionsShrink;
        }

        if (null !== $request->domain) {
            @$query['Domain'] = $request->domain;
        }

        if (null !== $request->label) {
            @$query['Label'] = $request->label;
        }

        if (null !== $request->modelName) {
            @$query['ModelName'] = $request->modelName;
        }

        if (null !== $request->modelType) {
            @$query['ModelType'] = $request->modelType;
        }

        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->origin) {
            @$query['Origin'] = $request->origin;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->provider) {
            @$query['Provider'] = $request->provider;
        }

        if (null !== $request->query) {
            @$query['Query'] = $request->query;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->tagShrink) {
            @$query['Tag'] = $request->tagShrink;
        }

        if (null !== $request->task) {
            @$query['Task'] = $request->task;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListModels',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/models',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListModelsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of models.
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
        $headers = [];

        return $this->listModelsWithOptions($request, $headers, $runtime);
    }

    /**
     * Queries the permissions of a user in a workspace.
     *
     * @param request - ListPermissionsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPermissionsResponse
     *
     * @param string                 $WorkspaceId
     * @param ListPermissionsRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListPermissionsResponse
     */
    public function listPermissionsWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'ListPermissions',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/permissions',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPermissionsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Queries the permissions of a user in a workspace.
     *
     * @param request - ListPermissionsRequest
     *
     * @returns ListPermissionsResponse
     *
     * @param string                 $WorkspaceId
     * @param ListPermissionsRequest $request
     *
     * @return ListPermissionsResponse
     */
    public function listPermissions($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPermissionsWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Lists products.
     *
     * @param request - ListProductsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListProductsResponse
     *
     * @param ListProductsRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return ListProductsResponse
     */
    public function listProductsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->productCodes) {
            @$query['ProductCodes'] = $request->productCodes;
        }

        if (null !== $request->serviceCodes) {
            @$query['ServiceCodes'] = $request->serviceCodes;
        }

        if (null !== $request->verbose) {
            @$query['Verbose'] = $request->verbose;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListProducts',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/products',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListProductsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists products.
     *
     * @param request - ListProductsRequest
     *
     * @returns ListProductsResponse
     *
     * @param ListProductsRequest $request
     *
     * @return ListProductsResponse
     */
    public function listProducts($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listProductsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of prompts.
     *
     * @param request - ListPromptsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListPromptsResponse
     *
     * @param ListPromptsRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return ListPromptsResponse
     */
    public function listPromptsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->frameworkType) {
            @$query['FrameworkType'] = $request->frameworkType;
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

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListPrompts',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/prompts',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListPromptsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of prompts.
     *
     * @param request - ListPromptsRequest
     *
     * @returns ListPromptsResponse
     *
     * @param ListPromptsRequest $request
     *
     * @return ListPromptsResponse
     */
    public function listPrompts($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listPromptsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves a list of resource quotas.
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
        if (null !== $request->name) {
            @$query['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListQuotas',
            'version' => '2021-02-04',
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
     * Retrieves a list of resource quotas.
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
     * Lists the resources associated with a workspace.
     *
     * @param request - ListResourcesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListResourcesResponse
     *
     * @param ListResourcesRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return ListResourcesResponse
     */
    public function listResourcesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->groupName) {
            @$query['GroupName'] = $request->groupName;
        }

        if (null !== $request->labels) {
            @$query['Labels'] = $request->labels;
        }

        if (null !== $request->option) {
            @$query['Option'] = $request->option;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->productTypes) {
            @$query['ProductTypes'] = $request->productTypes;
        }

        if (null !== $request->quotaIds) {
            @$query['QuotaIds'] = $request->quotaIds;
        }

        if (null !== $request->resourceName) {
            @$query['ResourceName'] = $request->resourceName;
        }

        if (null !== $request->resourceTypes) {
            @$query['ResourceTypes'] = $request->resourceTypes;
        }

        if (null !== $request->verbose) {
            @$query['Verbose'] = $request->verbose;
        }

        if (null !== $request->verboseFields) {
            @$query['VerboseFields'] = $request->verboseFields;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListResources',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/resources',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListResourcesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists the resources associated with a workspace.
     *
     * @param request - ListResourcesRequest
     *
     * @returns ListResourcesResponse
     *
     * @param ListResourcesRequest $request
     *
     * @return ListResourcesResponse
     */
    public function listResources($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listResourcesWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves the list of metric records for a run.
     *
     * @param request - ListRunMetricsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRunMetricsResponse
     *
     * @param string                $RunId
     * @param ListRunMetricsRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ListRunMetricsResponse
     */
    public function listRunMetricsWithOptions($RunId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->key) {
            @$query['Key'] = $request->key;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
        }

        if (null !== $request->pageToken) {
            @$query['PageToken'] = $request->pageToken;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRunMetrics',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/runs/' . Url::percentEncode($RunId) . '/metrics',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListRunMetricsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of metric records for a run.
     *
     * @param request - ListRunMetricsRequest
     *
     * @returns ListRunMetricsResponse
     *
     * @param string                $RunId
     * @param ListRunMetricsRequest $request
     *
     * @return ListRunMetricsResponse
     */
    public function listRunMetrics($RunId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listRunMetricsWithOptions($RunId, $request, $headers, $runtime);
    }

    /**
     * Retrieves a list of runs.
     *
     * @param request - ListRunsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListRunsResponse
     *
     * @param ListRunsRequest $request
     * @param string[]        $headers
     * @param RuntimeOptions  $runtime
     *
     * @return ListRunsResponse
     */
    public function listRunsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->experimentId) {
            @$query['ExperimentId'] = $request->experimentId;
        }

        if (null !== $request->gmtCreateTime) {
            @$query['GmtCreateTime'] = $request->gmtCreateTime;
        }

        if (null !== $request->labels) {
            @$query['Labels'] = $request->labels;
        }

        if (null !== $request->maxResults) {
            @$query['MaxResults'] = $request->maxResults;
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

        if (null !== $request->pageToken) {
            @$query['PageToken'] = $request->pageToken;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->sourceId) {
            @$query['SourceId'] = $request->sourceId;
        }

        if (null !== $request->sourceType) {
            @$query['SourceType'] = $request->sourceType;
        }

        if (null !== $request->verbose) {
            @$query['Verbose'] = $request->verbose;
        }

        if (null !== $request->workspaceId) {
            @$query['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListRuns',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/runs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListRunsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves a list of runs.
     *
     * @param request - ListRunsRequest
     *
     * @returns ListRunsResponse
     *
     * @param ListRunsRequest $request
     *
     * @return ListRunsResponse
     */
    public function listRuns($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listRunsWithOptions($request, $headers, $runtime);
    }

    /**
     * Retrieves user configurations.
     *
     * @param request - ListUserConfigsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListUserConfigsResponse
     *
     * @param ListUserConfigsRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return ListUserConfigsResponse
     */
    public function listUserConfigsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->categoryNames) {
            @$query['CategoryNames'] = $request->categoryNames;
        }

        if (null !== $request->configKeys) {
            @$query['ConfigKeys'] = $request->configKeys;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListUserConfigs',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/userconfigs',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListUserConfigsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves user configurations.
     *
     * @param request - ListUserConfigsRequest
     *
     * @returns ListUserConfigsResponse
     *
     * @param ListUserConfigsRequest $request
     *
     * @return ListUserConfigsResponse
     */
    public function listUserConfigs($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listUserConfigsWithOptions($request, $headers, $runtime);
    }

    /**
     * Lists workspace roles.
     *
     * @param request - ListWorkspaceRolesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListWorkspaceRolesResponse
     *
     * @param string                    $WorkspaceId
     * @param ListWorkspaceRolesRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListWorkspaceRolesResponse
     */
    public function listWorkspaceRolesWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->order) {
            @$query['Order'] = $request->order;
        }

        if (null !== $request->pageNumber) {
            @$query['PageNumber'] = $request->pageNumber;
        }

        if (null !== $request->pageSize) {
            @$query['PageSize'] = $request->pageSize;
        }

        if (null !== $request->roleIds) {
            @$query['RoleIds'] = $request->roleIds;
        }

        if (null !== $request->roleName) {
            @$query['RoleName'] = $request->roleName;
        }

        if (null !== $request->roleType) {
            @$query['RoleType'] = $request->roleType;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->verboseFields) {
            @$query['VerboseFields'] = $request->verboseFields;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListWorkspaceRoles',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/roles',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListWorkspaceRolesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists workspace roles.
     *
     * @param request - ListWorkspaceRolesRequest
     *
     * @returns ListWorkspaceRolesResponse
     *
     * @param string                    $WorkspaceId
     * @param ListWorkspaceRolesRequest $request
     *
     * @return ListWorkspaceRolesResponse
     */
    public function listWorkspaceRoles($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listWorkspaceRolesWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Lists users who have not joined a workspace and can be added as workspace members.
     *
     * @param request - ListWorkspaceUsersRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListWorkspaceUsersResponse
     *
     * @param string                    $WorkspaceId
     * @param ListWorkspaceUsersRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ListWorkspaceUsersResponse
     */
    public function listWorkspaceUsersWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        if (null !== $request->userName) {
            @$query['UserName'] = $request->userName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListWorkspaceUsers',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/users',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListWorkspaceUsersResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Lists users who have not joined a workspace and can be added as workspace members.
     *
     * @param request - ListWorkspaceUsersRequest
     *
     * @returns ListWorkspaceUsersResponse
     *
     * @param string                    $WorkspaceId
     * @param ListWorkspaceUsersRequest $request
     *
     * @return ListWorkspaceUsersResponse
     */
    public function listWorkspaceUsers($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->listWorkspaceUsersWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Retrieves the list of workspaces in a region.
     *
     * @remarks
     * Use the Option parameter to specify different query options and retrieve different workspace-related information.
     *
     * @param request - ListWorkspacesRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ListWorkspacesResponse
     *
     * @param ListWorkspacesRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return ListWorkspacesResponse
     */
    public function listWorkspacesWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $query = [];
        if (null !== $request->fields) {
            @$query['Fields'] = $request->fields;
        }

        if (null !== $request->moduleList) {
            @$query['ModuleList'] = $request->moduleList;
        }

        if (null !== $request->option) {
            @$query['Option'] = $request->option;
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

        if (null !== $request->resourceGroupId) {
            @$query['ResourceGroupId'] = $request->resourceGroupId;
        }

        if (null !== $request->sortBy) {
            @$query['SortBy'] = $request->sortBy;
        }

        if (null !== $request->status) {
            @$query['Status'] = $request->status;
        }

        if (null !== $request->userId) {
            @$query['UserId'] = $request->userId;
        }

        if (null !== $request->verbose) {
            @$query['Verbose'] = $request->verbose;
        }

        if (null !== $request->workspaceIds) {
            @$query['WorkspaceIds'] = $request->workspaceIds;
        }

        if (null !== $request->workspaceName) {
            @$query['WorkspaceName'] = $request->workspaceName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'query' => Utils::query($query),
        ]);
        $params = new Params([
            'action' => 'ListWorkspaces',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces',
            'method' => 'GET',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ListWorkspacesResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Retrieves the list of workspaces in a region.
     *
     * @remarks
     * Use the Option parameter to specify different query options and retrieve different workspace-related information.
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
     * Records metrics for a run in batches.
     *
     * @param request - LogRunMetricsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns LogRunMetricsResponse
     *
     * @param string               $RunId
     * @param LogRunMetricsRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return LogRunMetricsResponse
     */
    public function logRunMetricsWithOptions($RunId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->metrics) {
            @$body['Metrics'] = $request->metrics;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'LogRunMetrics',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/runs/' . Url::percentEncode($RunId) . '/metrics/action/log',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return LogRunMetricsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Records metrics for a run in batches.
     *
     * @param request - LogRunMetricsRequest
     *
     * @returns LogRunMetricsResponse
     *
     * @param string               $RunId
     * @param LogRunMetricsRequest $request
     *
     * @return LogRunMetricsResponse
     */
    public function logRunMetrics($RunId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->logRunMetricsWithOptions($RunId, $request, $headers, $runtime);
    }

    /**
     * Publishes a private code source, making it public in a workspace.
     *
     * @param request - PublishCodeSourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PublishCodeSourceResponse
     *
     * @param string                   $CodeSourceId
     * @param PublishCodeSourceRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return PublishCodeSourceResponse
     */
    public function publishCodeSourceWithOptions($CodeSourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'PublishCodeSource',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/codesources/' . Url::percentEncode($CodeSourceId) . '/publish',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return PublishCodeSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Publishes a private code source, making it public in a workspace.
     *
     * @param request - PublishCodeSourceRequest
     *
     * @returns PublishCodeSourceResponse
     *
     * @param string                   $CodeSourceId
     * @param PublishCodeSourceRequest $request
     *
     * @return PublishCodeSourceResponse
     */
    public function publishCodeSource($CodeSourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->publishCodeSourceWithOptions($CodeSourceId, $request, $headers, $runtime);
    }

    /**
     * Publishes a private dataset in a workspace.
     *
     * @param request - PublishDatasetRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PublishDatasetResponse
     *
     * @param string                $DatasetId
     * @param PublishDatasetRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return PublishDatasetResponse
     */
    public function publishDatasetWithOptions($DatasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'PublishDataset',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/publish',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return PublishDatasetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Publishes a private dataset in a workspace.
     *
     * @param request - PublishDatasetRequest
     *
     * @returns PublishDatasetResponse
     *
     * @param string                $DatasetId
     * @param PublishDatasetRequest $request
     *
     * @return PublishDatasetResponse
     */
    public function publishDataset($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->publishDatasetWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Publishes an image and changes its visibility from PRIVATE to PUBLIC.
     *
     * @remarks
     * 将镜像的可见性从 PRIVATE 改为 PUBLIC。
     * - 仅支持对可见性为 PRIVATE 的镜像调用；已是 PUBLIC 的镜像无需再次发布，直接调用会返回 400 错误。
     * - 若当前工作空间没有 PRIVATE 镜像，请先调用 AddImage 添加自定义镜像（Accessibility 设为 PRIVATE），再使用其返回的 ImageId 调用本接口。
     *
     * @param request - PublishImageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns PublishImageResponse
     *
     * @param string              $ImageId
     * @param PublishImageRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return PublishImageResponse
     */
    public function publishImageWithOptions($ImageId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'PublishImage',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/images/' . Url::percentEncode($ImageId) . '/publish',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return PublishImageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Publishes an image and changes its visibility from PRIVATE to PUBLIC.
     *
     * @remarks
     * 将镜像的可见性从 PRIVATE 改为 PUBLIC。
     * - 仅支持对可见性为 PRIVATE 的镜像调用；已是 PUBLIC 的镜像无需再次发布，直接调用会返回 400 错误。
     * - 若当前工作空间没有 PRIVATE 镜像，请先调用 AddImage 添加自定义镜像（Accessibility 设为 PRIVATE），再使用其返回的 ImageId 调用本接口。
     *
     * @param request - PublishImageRequest
     *
     * @returns PublishImageResponse
     *
     * @param string              $ImageId
     * @param PublishImageRequest $request
     *
     * @return PublishImageResponse
     */
    public function publishImage($ImageId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->publishImageWithOptions($ImageId, $request, $headers, $runtime);
    }

    /**
     * Deletes an image.
     *
     * @remarks
     * 删除镜像。
     * - 仅支持删除用户自建（自定义）镜像，传入官方镜像会返回错误码 201200013。
     * - 若账号下尚无自建镜像，需先调用 AddImage 创建自定义镜像，再使用其返回的 ImageId 调用本接口。
     *
     * @param request - RemoveImageRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveImageResponse
     *
     * @param string             $ImageId
     * @param RemoveImageRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return RemoveImageResponse
     */
    public function removeImageWithOptions($ImageId, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'RemoveImage',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/images/' . Url::percentEncode($ImageId) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RemoveImageResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes an image.
     *
     * @remarks
     * 删除镜像。
     * - 仅支持删除用户自建（自定义）镜像，传入官方镜像会返回错误码 201200013。
     * - 若账号下尚无自建镜像，需先调用 AddImage 创建自定义镜像，再使用其返回的 ImageId 调用本接口。
     *
     * @param request - RemoveImageRequest
     *
     * @returns RemoveImageResponse
     *
     * @param string             $ImageId
     * @param RemoveImageRequest $request
     *
     * @return RemoveImageResponse
     */
    public function removeImage($ImageId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->removeImageWithOptions($ImageId, $request, $headers, $runtime);
    }

    /**
     * Removes a label from an image.
     *
     * @param request - RemoveImageLabelsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveImageLabelsResponse
     *
     * @param string                   $ImageId
     * @param string                   $LabelKey
     * @param RemoveImageLabelsRequest $request
     * @param string[]                 $headers
     * @param RuntimeOptions           $runtime
     *
     * @return RemoveImageLabelsResponse
     */
    public function removeImageLabelsWithOptions($ImageId, $LabelKey, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'RemoveImageLabels',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/images/' . Url::percentEncode($ImageId) . '/labels/' . Url::percentEncode($LabelKey) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RemoveImageLabelsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Removes a label from an image.
     *
     * @param request - RemoveImageLabelsRequest
     *
     * @returns RemoveImageLabelsResponse
     *
     * @param string                   $ImageId
     * @param string                   $LabelKey
     * @param RemoveImageLabelsRequest $request
     *
     * @return RemoveImageLabelsResponse
     */
    public function removeImageLabels($ImageId, $LabelKey, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->removeImageLabelsWithOptions($ImageId, $LabelKey, $request, $headers, $runtime);
    }

    /**
     * Deletes a member role.
     *
     * @param request - RemoveMemberRoleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns RemoveMemberRoleResponse
     *
     * @param string                  $WorkspaceId
     * @param string                  $MemberId
     * @param string                  $RoleName
     * @param RemoveMemberRoleRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return RemoveMemberRoleResponse
     */
    public function removeMemberRoleWithOptions($WorkspaceId, $MemberId, $RoleName, $request, $headers, $runtime)
    {
        $request->validate();
        $req = new OpenApiRequest([
            'headers' => $headers,
        ]);
        $params = new Params([
            'action' => 'RemoveMemberRole',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/members/' . Url::percentEncode($MemberId) . '/roles/' . Url::percentEncode($RoleName) . '',
            'method' => 'DELETE',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return RemoveMemberRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Deletes a member role.
     *
     * @param request - RemoveMemberRoleRequest
     *
     * @returns RemoveMemberRoleResponse
     *
     * @param string                  $WorkspaceId
     * @param string                  $MemberId
     * @param string                  $RoleName
     * @param RemoveMemberRoleRequest $request
     *
     * @return RemoveMemberRoleResponse
     */
    public function removeMemberRole($WorkspaceId, $MemberId, $RoleName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->removeMemberRoleWithOptions($WorkspaceId, $MemberId, $RoleName, $request, $headers, $runtime);
    }

    /**
     * Updates the labels of an experiment.
     *
     * @param request - SetExperimentLabelsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetExperimentLabelsResponse
     *
     * @param string                     $ExperimentId
     * @param SetExperimentLabelsRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return SetExperimentLabelsResponse
     */
    public function setExperimentLabelsWithOptions($ExperimentId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SetExperimentLabels',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experiments/' . Url::percentEncode($ExperimentId) . '/labels',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SetExperimentLabelsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the labels of an experiment.
     *
     * @param request - SetExperimentLabelsRequest
     *
     * @returns SetExperimentLabelsResponse
     *
     * @param string                     $ExperimentId
     * @param SetExperimentLabelsRequest $request
     *
     * @return SetExperimentLabelsResponse
     */
    public function setExperimentLabels($ExperimentId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->setExperimentLabelsWithOptions($ExperimentId, $request, $headers, $runtime);
    }

    /**
     * Updates user configurations.
     *
     * @param request - SetUserConfigsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns SetUserConfigsResponse
     *
     * @param SetUserConfigsRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return SetUserConfigsResponse
     */
    public function setUserConfigsWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->configs) {
            @$body['Configs'] = $request->configs;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'SetUserConfigs',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/userconfigs',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return SetUserConfigsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates user configurations.
     *
     * @param request - SetUserConfigsRequest
     *
     * @returns SetUserConfigsResponse
     *
     * @param SetUserConfigsRequest $request
     *
     * @return SetUserConfigsResponse
     */
    public function setUserConfigs($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->setUserConfigsWithOptions($request, $headers, $runtime);
    }

    /**
     * Stops a dataset Job.
     *
     * @param request - StopDatasetJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns StopDatasetJobResponse
     *
     * @param string                $DatasetId
     * @param string                $DatasetJobId
     * @param StopDatasetJobRequest $request
     * @param string[]              $headers
     * @param RuntimeOptions        $runtime
     *
     * @return StopDatasetJobResponse
     */
    public function stopDatasetJobWithOptions($DatasetId, $DatasetJobId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->datasetVersion) {
            @$body['DatasetVersion'] = $request->datasetVersion;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'StopDatasetJob',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/datasetjobs/' . Url::percentEncode($DatasetJobId) . '/action/stop',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return StopDatasetJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Stops a dataset Job.
     *
     * @param request - StopDatasetJobRequest
     *
     * @returns StopDatasetJobResponse
     *
     * @param string                $DatasetId
     * @param string                $DatasetJobId
     * @param StopDatasetJobRequest $request
     *
     * @return StopDatasetJobResponse
     */
    public function stopDatasetJob($DatasetId, $DatasetJobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->stopDatasetJobWithOptions($DatasetId, $DatasetJobId, $request, $headers, $runtime);
    }

    /**
     * Updates a code configuration.
     *
     * @param request - UpdateCodeSourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateCodeSourceResponse
     *
     * @param string                  $CodeSourceId
     * @param UpdateCodeSourceRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return UpdateCodeSourceResponse
     */
    public function updateCodeSourceWithOptions($CodeSourceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->cloneType) {
            @$body['CloneType'] = $request->cloneType;
        }

        if (null !== $request->codeBranch) {
            @$body['CodeBranch'] = $request->codeBranch;
        }

        if (null !== $request->codeCommit) {
            @$body['CodeCommit'] = $request->codeCommit;
        }

        if (null !== $request->codeRepo) {
            @$body['CodeRepo'] = $request->codeRepo;
        }

        if (null !== $request->codeRepoAccessToken) {
            @$body['CodeRepoAccessToken'] = $request->codeRepoAccessToken;
        }

        if (null !== $request->codeRepoUserName) {
            @$body['CodeRepoUserName'] = $request->codeRepoUserName;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['DisplayName'] = $request->displayName;
        }

        if (null !== $request->mountPath) {
            @$body['MountPath'] = $request->mountPath;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateCodeSource',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/codesources/' . Url::percentEncode($CodeSourceId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateCodeSourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a code configuration.
     *
     * @param request - UpdateCodeSourceRequest
     *
     * @returns UpdateCodeSourceResponse
     *
     * @param string                  $CodeSourceId
     * @param UpdateCodeSourceRequest $request
     *
     * @return UpdateCodeSourceResponse
     */
    public function updateCodeSource($CodeSourceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateCodeSourceWithOptions($CodeSourceId, $request, $headers, $runtime);
    }

    /**
     * Updates or creates workspace configurations.
     *
     * @param request - UpdateConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateConfigResponse
     *
     * @param string              $WorkspaceId
     * @param UpdateConfigRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return UpdateConfigResponse
     */
    public function updateConfigWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->categoryName) {
            @$body['CategoryName'] = $request->categoryName;
        }

        if (null !== $request->configKey) {
            @$body['ConfigKey'] = $request->configKey;
        }

        if (null !== $request->configValue) {
            @$body['ConfigValue'] = $request->configValue;
        }

        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateConfig',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/config',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates or creates workspace configurations.
     *
     * @param request - UpdateConfigRequest
     *
     * @returns UpdateConfigResponse
     *
     * @param string              $WorkspaceId
     * @param UpdateConfigRequest $request
     *
     * @return UpdateConfigResponse
     */
    public function updateConfig($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateConfigWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Updates or creates workspace configurations in batches.
     *
     * @param request - UpdateConfigsRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateConfigsResponse
     *
     * @param string               $WorkspaceId
     * @param UpdateConfigsRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateConfigsResponse
     */
    public function updateConfigsWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->configs) {
            @$body['Configs'] = $request->configs;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateConfigs',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/configs',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateConfigsResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates or creates workspace configurations in batches.
     *
     * @param request - UpdateConfigsRequest
     *
     * @returns UpdateConfigsResponse
     *
     * @param string               $WorkspaceId
     * @param UpdateConfigsRequest $request
     *
     * @return UpdateConfigsResponse
     */
    public function updateConfigs($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateConfigsWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Updates the connection configuration.
     *
     * @param request - UpdateConnectionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateConnectionResponse
     *
     * @param string                  $ConnectionId
     * @param UpdateConnectionRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return UpdateConnectionResponse
     */
    public function updateConnectionWithOptions($ConnectionId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->configs) {
            @$body['Configs'] = $request->configs;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->models) {
            @$body['Models'] = $request->models;
        }

        if (null !== $request->secrets) {
            @$body['Secrets'] = $request->secrets;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateConnection',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/connections/' . Url::percentEncode($ConnectionId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the connection configuration.
     *
     * @param request - UpdateConnectionRequest
     *
     * @returns UpdateConnectionResponse
     *
     * @param string                  $ConnectionId
     * @param UpdateConnectionRequest $request
     *
     * @return UpdateConnectionResponse
     */
    public function updateConnection($ConnectionId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateConnectionWithOptions($ConnectionId, $request, $headers, $runtime);
    }

    /**
     * Updates the properties of a dataset, such as its name and description.
     *
     * @param request - UpdateDatasetRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDatasetResponse
     *
     * @param string               $DatasetId
     * @param UpdateDatasetRequest $request
     * @param string[]             $headers
     * @param RuntimeOptions       $runtime
     *
     * @return UpdateDatasetResponse
     */
    public function updateDatasetWithOptions($DatasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accessibility) {
            @$body['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->accessibleRoleIdList) {
            @$body['AccessibleRoleIdList'] = $request->accessibleRoleIdList;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->edition) {
            @$body['Edition'] = $request->edition;
        }

        if (null !== $request->mountAccessReadWriteRoleIdList) {
            @$body['MountAccessReadWriteRoleIdList'] = $request->mountAccessReadWriteRoleIdList;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->options) {
            @$body['Options'] = $request->options;
        }

        if (null !== $request->sharingConfig) {
            @$body['SharingConfig'] = $request->sharingConfig;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDataset',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDatasetResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the properties of a dataset, such as its name and description.
     *
     * @param request - UpdateDatasetRequest
     *
     * @returns UpdateDatasetResponse
     *
     * @param string               $DatasetId
     * @param UpdateDatasetRequest $request
     *
     * @return UpdateDatasetResponse
     */
    public function updateDataset($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDatasetWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Updates the file metadata records of a dataset in batches.
     *
     * @param request - UpdateDatasetFileMetasRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDatasetFileMetasResponse
     *
     * @param string                        $DatasetId
     * @param UpdateDatasetFileMetasRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateDatasetFileMetasResponse
     */
    public function updateDatasetFileMetasWithOptions($DatasetId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->datasetFileMetas) {
            @$body['DatasetFileMetas'] = $request->datasetFileMetas;
        }

        if (null !== $request->datasetVersion) {
            @$body['DatasetVersion'] = $request->datasetVersion;
        }

        if (null !== $request->tagJobId) {
            @$body['TagJobId'] = $request->tagJobId;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDatasetFileMetas',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/datasetfilemetas',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDatasetFileMetasResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the file metadata records of a dataset in batches.
     *
     * @param request - UpdateDatasetFileMetasRequest
     *
     * @returns UpdateDatasetFileMetasResponse
     *
     * @param string                        $DatasetId
     * @param UpdateDatasetFileMetasRequest $request
     *
     * @return UpdateDatasetFileMetasResponse
     */
    public function updateDatasetFileMetas($DatasetId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDatasetFileMetasWithOptions($DatasetId, $request, $headers, $runtime);
    }

    /**
     * Updates a dataset task.
     *
     * @param request - UpdateDatasetJobRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDatasetJobResponse
     *
     * @param string                  $DatasetId
     * @param string                  $DatasetJobId
     * @param UpdateDatasetJobRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return UpdateDatasetJobResponse
     */
    public function updateDatasetJobWithOptions($DatasetId, $DatasetJobId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->datasetVersion) {
            @$body['DatasetVersion'] = $request->datasetVersion;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDatasetJob',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/datasetjobs/' . Url::percentEncode($DatasetJobId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDatasetJobResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a dataset task.
     *
     * @param request - UpdateDatasetJobRequest
     *
     * @returns UpdateDatasetJobResponse
     *
     * @param string                  $DatasetId
     * @param string                  $DatasetJobId
     * @param UpdateDatasetJobRequest $request
     *
     * @return UpdateDatasetJobResponse
     */
    public function updateDatasetJob($DatasetId, $DatasetJobId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDatasetJobWithOptions($DatasetId, $DatasetJobId, $request, $headers, $runtime);
    }

    /**
     * Updates a dataset job configuration.
     *
     * @param request - UpdateDatasetJobConfigRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDatasetJobConfigResponse
     *
     * @param string                        $DatasetId
     * @param string                        $DatasetJobConfigId
     * @param UpdateDatasetJobConfigRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateDatasetJobConfigResponse
     */
    public function updateDatasetJobConfigWithOptions($DatasetId, $DatasetJobConfigId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->config) {
            @$body['Config'] = $request->config;
        }

        if (null !== $request->configType) {
            @$body['ConfigType'] = $request->configType;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDatasetJobConfig',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/datasetjobconfigs/' . Url::percentEncode($DatasetJobConfigId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDatasetJobConfigResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a dataset job configuration.
     *
     * @param request - UpdateDatasetJobConfigRequest
     *
     * @returns UpdateDatasetJobConfigResponse
     *
     * @param string                        $DatasetId
     * @param string                        $DatasetJobConfigId
     * @param UpdateDatasetJobConfigRequest $request
     *
     * @return UpdateDatasetJobConfigResponse
     */
    public function updateDatasetJobConfig($DatasetId, $DatasetJobConfigId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDatasetJobConfigWithOptions($DatasetId, $DatasetJobConfigId, $request, $headers, $runtime);
    }

    /**
     * Updates the information of a specified dataset version.
     *
     * @remarks
     * Updates the information of a specified dataset version.
     *
     * @param request - UpdateDatasetVersionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDatasetVersionResponse
     *
     * @param string                      $DatasetId
     * @param string                      $VersionName
     * @param UpdateDatasetVersionRequest $request
     * @param string[]                    $headers
     * @param RuntimeOptions              $runtime
     *
     * @return UpdateDatasetVersionResponse
     */
    public function updateDatasetVersionWithOptions($DatasetId, $VersionName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->dataCount) {
            @$body['DataCount'] = $request->dataCount;
        }

        if (null !== $request->dataSize) {
            @$body['DataSize'] = $request->dataSize;
        }

        if (null !== $request->datasetTaskRamRole) {
            @$body['DatasetTaskRamRole'] = $request->datasetTaskRamRole;
        }

        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->options) {
            @$body['Options'] = $request->options;
        }

        if (null !== $request->userMetricsEndpoints) {
            @$body['UserMetricsEndpoints'] = $request->userMetricsEndpoints;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDatasetVersion',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/datasets/' . Url::percentEncode($DatasetId) . '/versions/' . Url::percentEncode($VersionName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDatasetVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the information of a specified dataset version.
     *
     * @remarks
     * Updates the information of a specified dataset version.
     *
     * @param request - UpdateDatasetVersionRequest
     *
     * @returns UpdateDatasetVersionResponse
     *
     * @param string                      $DatasetId
     * @param string                      $VersionName
     * @param UpdateDatasetVersionRequest $request
     *
     * @return UpdateDatasetVersionResponse
     */
    public function updateDatasetVersion($DatasetId, $VersionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDatasetVersionWithOptions($DatasetId, $VersionName, $request, $headers, $runtime);
    }

    /**
     * Sets a workspace as the default workspace.
     *
     * @param request - UpdateDefaultWorkspaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateDefaultWorkspaceResponse
     *
     * @param UpdateDefaultWorkspaceRequest $request
     * @param string[]                      $headers
     * @param RuntimeOptions                $runtime
     *
     * @return UpdateDefaultWorkspaceResponse
     */
    public function updateDefaultWorkspaceWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateDefaultWorkspace',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/defaultWorkspaces',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateDefaultWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Sets a workspace as the default workspace.
     *
     * @param request - UpdateDefaultWorkspaceRequest
     *
     * @returns UpdateDefaultWorkspaceResponse
     *
     * @param UpdateDefaultWorkspaceRequest $request
     *
     * @return UpdateDefaultWorkspaceResponse
     */
    public function updateDefaultWorkspace($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateDefaultWorkspaceWithOptions($request, $headers, $runtime);
    }

    /**
     * Updates an experiment.
     *
     * @param request - UpdateExperimentRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateExperimentResponse
     *
     * @param string                  $ExperimentId
     * @param UpdateExperimentRequest $request
     * @param string[]                $headers
     * @param RuntimeOptions          $runtime
     *
     * @return UpdateExperimentResponse
     */
    public function updateExperimentWithOptions($ExperimentId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accessibility) {
            @$body['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateExperiment',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/experiments/' . Url::percentEncode($ExperimentId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateExperimentResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates an experiment.
     *
     * @param request - UpdateExperimentRequest
     *
     * @returns UpdateExperimentResponse
     *
     * @param string                  $ExperimentId
     * @param UpdateExperimentRequest $request
     *
     * @return UpdateExperimentResponse
     */
    public function updateExperiment($ExperimentId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateExperimentWithOptions($ExperimentId, $request, $headers, $runtime);
    }

    /**
     * Updates the basic configuration of a model.
     *
     * @param request - UpdateModelRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateModelResponse
     *
     * @param string             $ModelId
     * @param UpdateModelRequest $request
     * @param string[]           $headers
     * @param RuntimeOptions     $runtime
     *
     * @return UpdateModelResponse
     */
    public function updateModelWithOptions($ModelId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->accessibility) {
            @$body['Accessibility'] = $request->accessibility;
        }

        if (null !== $request->domain) {
            @$body['Domain'] = $request->domain;
        }

        if (null !== $request->extraInfo) {
            @$body['ExtraInfo'] = $request->extraInfo;
        }

        if (null !== $request->modelDescription) {
            @$body['ModelDescription'] = $request->modelDescription;
        }

        if (null !== $request->modelDoc) {
            @$body['ModelDoc'] = $request->modelDoc;
        }

        if (null !== $request->modelName) {
            @$body['ModelName'] = $request->modelName;
        }

        if (null !== $request->modelType) {
            @$body['ModelType'] = $request->modelType;
        }

        if (null !== $request->orderNumber) {
            @$body['OrderNumber'] = $request->orderNumber;
        }

        if (null !== $request->origin) {
            @$body['Origin'] = $request->origin;
        }

        if (null !== $request->parameterSize) {
            @$body['ParameterSize'] = $request->parameterSize;
        }

        if (null !== $request->task) {
            @$body['Task'] = $request->task;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateModel',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/models/' . Url::percentEncode($ModelId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateModelResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the basic configuration of a model.
     *
     * @param request - UpdateModelRequest
     *
     * @returns UpdateModelResponse
     *
     * @param string             $ModelId
     * @param UpdateModelRequest $request
     *
     * @return UpdateModelResponse
     */
    public function updateModel($ModelId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateModelWithOptions($ModelId, $request, $headers, $runtime);
    }

    /**
     * Updates a model version.
     *
     * @param request - UpdateModelVersionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateModelVersionResponse
     *
     * @param string                    $ModelId
     * @param string                    $VersionName
     * @param UpdateModelVersionRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return UpdateModelVersionResponse
     */
    public function updateModelVersionWithOptions($ModelId, $VersionName, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->approvalStatus) {
            @$body['ApprovalStatus'] = $request->approvalStatus;
        }

        if (null !== $request->compressionSpec) {
            @$body['CompressionSpec'] = $request->compressionSpec;
        }

        if (null !== $request->distillationSpec) {
            @$body['DistillationSpec'] = $request->distillationSpec;
        }

        if (null !== $request->evaluationSpec) {
            @$body['EvaluationSpec'] = $request->evaluationSpec;
        }

        if (null !== $request->extraInfo) {
            @$body['ExtraInfo'] = $request->extraInfo;
        }

        if (null !== $request->inferenceSpec) {
            @$body['InferenceSpec'] = $request->inferenceSpec;
        }

        if (null !== $request->metrics) {
            @$body['Metrics'] = $request->metrics;
        }

        if (null !== $request->options) {
            @$body['Options'] = $request->options;
        }

        if (null !== $request->sourceId) {
            @$body['SourceId'] = $request->sourceId;
        }

        if (null !== $request->sourceType) {
            @$body['SourceType'] = $request->sourceType;
        }

        if (null !== $request->trainingSpec) {
            @$body['TrainingSpec'] = $request->trainingSpec;
        }

        if (null !== $request->versionDescription) {
            @$body['VersionDescription'] = $request->versionDescription;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateModelVersion',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/models/' . Url::percentEncode($ModelId) . '/versions/' . Url::percentEncode($VersionName) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateModelVersionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates a model version.
     *
     * @param request - UpdateModelVersionRequest
     *
     * @returns UpdateModelVersionResponse
     *
     * @param string                    $ModelId
     * @param string                    $VersionName
     * @param UpdateModelVersionRequest $request
     *
     * @return UpdateModelVersionResponse
     */
    public function updateModelVersion($ModelId, $VersionName, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateModelVersionWithOptions($ModelId, $VersionName, $request, $headers, $runtime);
    }

    /**
     * Update a prompt.
     *
     * @remarks
     * ## Request description
     *
     * @param request - UpdatePromptRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdatePromptResponse
     *
     * @param string              $PromptId
     * @param UpdatePromptRequest $request
     * @param string[]            $headers
     * @param RuntimeOptions      $runtime
     *
     * @return UpdatePromptResponse
     */
    public function updatePromptWithOptions($PromptId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->frameworkContent) {
            @$body['FrameworkContent'] = $request->frameworkContent;
        }

        if (null !== $request->frameworkType) {
            @$body['FrameworkType'] = $request->frameworkType;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdatePrompt',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/prompts/' . Url::percentEncode($PromptId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdatePromptResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Update a prompt.
     *
     * @remarks
     * ## Request description
     *
     * @param request - UpdatePromptRequest
     *
     * @returns UpdatePromptResponse
     *
     * @param string              $PromptId
     * @param UpdatePromptRequest $request
     *
     * @return UpdatePromptResponse
     */
    public function updatePrompt($PromptId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updatePromptWithOptions($PromptId, $request, $headers, $runtime);
    }

    /**
     * Updates the details of a run.
     *
     * @param request - UpdateRunRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateRunResponse
     *
     * @param string           $RunId
     * @param UpdateRunRequest $request
     * @param string[]         $headers
     * @param RuntimeOptions   $runtime
     *
     * @return UpdateRunResponse
     */
    public function updateRunWithOptions($RunId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        if (null !== $request->name) {
            @$body['Name'] = $request->name;
        }

        if (null !== $request->params) {
            @$body['Params'] = $request->params;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateRun',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/runs/' . Url::percentEncode($RunId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateRunResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the details of a run.
     *
     * @param request - UpdateRunRequest
     *
     * @returns UpdateRunResponse
     *
     * @param string           $RunId
     * @param UpdateRunRequest $request
     *
     * @return UpdateRunResponse
     */
    public function updateRun($RunId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateRunWithOptions($RunId, $request, $headers, $runtime);
    }

    /**
     * Updates the name and description of a workspace.
     *
     * @param request - UpdateWorkspaceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateWorkspaceResponse
     *
     * @param string                 $WorkspaceId
     * @param UpdateWorkspaceRequest $request
     * @param string[]               $headers
     * @param RuntimeOptions         $runtime
     *
     * @return UpdateWorkspaceResponse
     */
    public function updateWorkspaceWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->description) {
            @$body['Description'] = $request->description;
        }

        if (null !== $request->displayName) {
            @$body['DisplayName'] = $request->displayName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateWorkspace',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateWorkspaceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the name and description of a workspace.
     *
     * @param request - UpdateWorkspaceRequest
     *
     * @returns UpdateWorkspaceResponse
     *
     * @param string                 $WorkspaceId
     * @param UpdateWorkspaceRequest $request
     *
     * @return UpdateWorkspaceResponse
     */
    public function updateWorkspace($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateWorkspaceWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Updates the resources of a workspace.
     *
     * @param request - UpdateWorkspaceResourceRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateWorkspaceResourceResponse
     *
     * @param string                         $WorkspaceId
     * @param UpdateWorkspaceResourceRequest $request
     * @param string[]                       $headers
     * @param RuntimeOptions                 $runtime
     *
     * @return UpdateWorkspaceResourceResponse
     */
    public function updateWorkspaceResourceWithOptions($WorkspaceId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->groupName) {
            @$body['GroupName'] = $request->groupName;
        }

        if (null !== $request->isDefault) {
            @$body['IsDefault'] = $request->isDefault;
        }

        if (null !== $request->labels) {
            @$body['Labels'] = $request->labels;
        }

        if (null !== $request->productType) {
            @$body['ProductType'] = $request->productType;
        }

        if (null !== $request->resourceIds) {
            @$body['ResourceIds'] = $request->resourceIds;
        }

        if (null !== $request->resourceType) {
            @$body['ResourceType'] = $request->resourceType;
        }

        if (null !== $request->spec) {
            @$body['Spec'] = $request->spec;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateWorkspaceResource',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/resources',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateWorkspaceResourceResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the resources of a workspace.
     *
     * @param request - UpdateWorkspaceResourceRequest
     *
     * @returns UpdateWorkspaceResourceResponse
     *
     * @param string                         $WorkspaceId
     * @param UpdateWorkspaceResourceRequest $request
     *
     * @return UpdateWorkspaceResourceResponse
     */
    public function updateWorkspaceResource($WorkspaceId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateWorkspaceResourceWithOptions($WorkspaceId, $request, $headers, $runtime);
    }

    /**
     * Updates the workspace role.
     *
     * @param request - UpdateWorkspaceRoleRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns UpdateWorkspaceRoleResponse
     *
     * @param string                     $WorkspaceId
     * @param string                     $RoleId
     * @param UpdateWorkspaceRoleRequest $request
     * @param string[]                   $headers
     * @param RuntimeOptions             $runtime
     *
     * @return UpdateWorkspaceRoleResponse
     */
    public function updateWorkspaceRoleWithOptions($WorkspaceId, $RoleId, $request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->modulePermissions) {
            @$body['ModulePermissions'] = $request->modulePermissions;
        }

        if (null !== $request->roleName) {
            @$body['RoleName'] = $request->roleName;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'UpdateWorkspaceRole',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/workspaces/' . Url::percentEncode($WorkspaceId) . '/roles/' . Url::percentEncode($RoleId) . '',
            'method' => 'PUT',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return UpdateWorkspaceRoleResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Updates the workspace role.
     *
     * @param request - UpdateWorkspaceRoleRequest
     *
     * @returns UpdateWorkspaceRoleResponse
     *
     * @param string                     $WorkspaceId
     * @param string                     $RoleId
     * @param UpdateWorkspaceRoleRequest $request
     *
     * @return UpdateWorkspaceRoleResponse
     */
    public function updateWorkspaceRole($WorkspaceId, $RoleId, $request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->updateWorkspaceRoleWithOptions($WorkspaceId, $RoleId, $request, $headers, $runtime);
    }

    /**
     * Validates a connection.
     *
     * @param request - ValidateConnectionRequest
     * @param headers - map
     * @param runtime - runtime options for this request RuntimeOptions
     *
     * @returns ValidateConnectionResponse
     *
     * @param ValidateConnectionRequest $request
     * @param string[]                  $headers
     * @param RuntimeOptions            $runtime
     *
     * @return ValidateConnectionResponse
     */
    public function validateConnectionWithOptions($request, $headers, $runtime)
    {
        $request->validate();
        $body = [];
        if (null !== $request->configs) {
            @$body['Configs'] = $request->configs;
        }

        if (null !== $request->connectionId) {
            @$body['ConnectionId'] = $request->connectionId;
        }

        if (null !== $request->connectionType) {
            @$body['ConnectionType'] = $request->connectionType;
        }

        if (null !== $request->secrets) {
            @$body['Secrets'] = $request->secrets;
        }

        if (null !== $request->validateType) {
            @$body['ValidateType'] = $request->validateType;
        }

        if (null !== $request->workspaceId) {
            @$body['WorkspaceId'] = $request->workspaceId;
        }

        $req = new OpenApiRequest([
            'headers' => $headers,
            'body' => Utils::parseToMap($body),
        ]);
        $params = new Params([
            'action' => 'ValidateConnection',
            'version' => '2021-02-04',
            'protocol' => 'HTTPS',
            'pathname' => '/api/v1/connections/validate',
            'method' => 'POST',
            'authType' => 'AK',
            'style' => 'ROA',
            'reqBodyType' => 'json',
            'bodyType' => 'json',
        ]);

        return ValidateConnectionResponse::fromMap($this->callApi($params, $req, $runtime));
    }

    /**
     * Validates a connection.
     *
     * @param request - ValidateConnectionRequest
     *
     * @returns ValidateConnectionResponse
     *
     * @param ValidateConnectionRequest $request
     *
     * @return ValidateConnectionResponse
     */
    public function validateConnection($request)
    {
        $runtime = new RuntimeOptions([]);
        $headers = [];

        return $this->validateConnectionWithOptions($request, $headers, $runtime);
    }
}
